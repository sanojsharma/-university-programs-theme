<?php

/**
 * Click tracking.
 *
 * POST programs/v1/track REST route, payload validation and the
 * JSON Lines log writer (uploads/logs/).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string $event     'link' or 'button'.
 * @param string $label     Short label, turned into a slug (e.g. 'apply-now').
 * @param string $section   Section name (e.g. 'programme-overview').
 * @param string $component UI component (e.g. 'componentLink').
 * @return string Escaped JSON, safe to print inside an HTML attribute.
 */
function program_track_attr( $event, $label, $section, $component ) {
	$event = in_array( $event, array( 'link', 'button' ), true ) ? $event : 'link';

	$payload = array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => sanitize_title( $label ),
		),
		'content_data' => array(
			'sectionName' => sanitize_text_field( $section ),
			'uiComponent' => sanitize_text_field( $component ),
		),
	);

	return esc_attr( wp_json_encode( $payload ) );
}

/**
 * POST /wp-json/programs/v1/track
 *
 * Public on purpose: visitors are logged out, and sendBeacon() cannot send a
 * nonce header. Protection comes from a body size limit, strict validation
 * (unknown keys dropped), and a per-visitor rate limit on a hashed IP.
 */
function university_theme_register_track_route() {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'university_theme_rest_track',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'university_theme_register_track_route' );

/**
 * Receive one click event, validate it and append it to the log.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function university_theme_rest_track( $request ) {
	$body = $request->get_body();

	// 1. Size: a real payload is ~200 bytes.
	if ( strlen( $body ) > 2048 ) {
		return new WP_Error( 'track_too_large', 'Payload too large.', array( 'status' => 413 ) );
	}

	// 2. Rate limit.
	if ( university_theme_track_rate_limited() ) {
		return new WP_Error( 'track_rate_limited', 'Too many requests.', array( 'status' => 429 ) );
	}

	// 3. Well-formed JSON object.
	$data = json_decode( $body, true );
	if ( ! is_array( $data ) ) {
		return new WP_Error( 'track_malformed', 'Malformed JSON.', array( 'status' => 400 ) );
	}

	// 4. Strict validation; returns a clean payload with unknown keys dropped.
	$payload = university_theme_validate_track_payload( $data );
	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	// 5. Append to the log.
	$entry = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => university_theme_track_page_url( $request ),
		'payload'   => $payload,
	);

	if ( ! university_theme_write_track_log( $entry ) ) {
		return new WP_Error( 'track_write_failed', 'Could not write the log.', array( 'status' => 500 ) );
	}

	return new WP_REST_Response( null, 204 );
}

/**
 * Validate a click payload and rebuild it from allowed keys only.
 *
 * @param array $data Decoded JSON.
 * @return array|WP_Error Clean payload, or an error (HTTP 422).
 */
function university_theme_validate_track_payload( $data ) {
	$invalid = function ( $message ) {
		return new WP_Error( 'track_invalid', $message, array( 'status' => 422 ) );
	};

	if ( ! isset( $data['type'] ) || 'click' !== $data['type'] ) {
		return $invalid( 'type must be "click".' );
	}

	$allowed_events = array( 'link', 'button' );
	$event          = isset( $data['event'] ) ? $data['event'] : '';
	if ( ! is_string( $event ) || ! in_array( $event, $allowed_events, true ) ) {
		return $invalid( 'event must be one of: link, button.' );
	}

	// The label object is keyed by the event: { "link": { "label": "..." } }.
	$label = isset( $data[ $event ]['label'] ) ? $data[ $event ]['label'] : '';
	if ( ! is_string( $label ) || '' === $label || strlen( $label ) > 60 || sanitize_title( $label ) !== $label ) {
		return $invalid( 'label must be a short slug.' );
	}

	$content = isset( $data['content_data'] ) && is_array( $data['content_data'] ) ? $data['content_data'] : array();
	$clean   = array();

	foreach ( array( 'sectionName', 'uiComponent' ) as $key ) {
		$value = isset( $content[ $key ] ) ? $content[ $key ] : '';
		if ( ! is_string( $value ) ) {
			return $invalid( "content_data.$key must be a string." );
		}
		$value = sanitize_text_field( $value );
		if ( '' === $value || strlen( $value ) > 60 ) {
			return $invalid( "content_data.$key is required (max 60 characters)." );
		}
		$clean[ $key ] = $value;
	}

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array( 'label' => $label ),
		'content_data' => $clean,
	);
}

/**
 * Allow 60 events per minute per visitor. The IP is hashed and never stored.
 *
 * @return bool True when the visitor is over the limit.
 */
function university_theme_track_rate_limited() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ut_track_' . substr( wp_hash( $ip . gmdate( 'YmdHi' ) ), 0, 20 );

	$count = (int) get_transient( $key );

	if ( $count >= 60 ) {
		return true;
	}

	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

	return false;
}

/**
 * Path of the page the click happened on: Referer header, same site only,
 * path only (no domain, no query string).
 *
 * @param WP_REST_Request $request Request.
 * @return string
 */
function university_theme_track_page_url( $request ) {
	$referer = (string) $request->get_header( 'referer' );

	if ( '' === $referer || wp_parse_url( $referer, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		return '';
	}

	$path = wp_parse_url( $referer, PHP_URL_PATH );

	return $path ? esc_url_raw( $path ) : '/';
}

/**
 * Full path of today's log file.
 *
 * Default: wp-content/uploads/logs/data-track-YYYY-MM-DD.log
 * Change it with: add_filter( 'programs_track_log_path', fn( $path ) => '/somewhere/else.log' );
 *
 * @return string
 */
function university_theme_track_log_path() {
	$uploads = wp_upload_dir( null, false );
	$path    = trailingslashit( $uploads['basedir'] ) . 'logs/data-track-' . gmdate( 'Y-m-d' ) . '.log';

	return (string) apply_filters( 'programs_track_log_path', $path );
}

/**
 * Create the log folder if needed and block web access to it.
 *
 * @param string $dir Folder path.
 * @return bool True if the folder exists and is writable.
 */
function university_theme_prepare_log_dir( $dir ) {
	if ( ! wp_mkdir_p( $dir ) ) {
		return false;
	}

	// Apache: deny everything. (Nginx needs a server rule; see README.)
	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Small local file.
	}

	// Stop directory listing on any server.
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Small local file.
	}

	return wp_is_writable( $dir );
}

/**
 * Append one event as a JSON line, with an exclusive lock.
 *
 * @param array $entry Log entry.
 * @return bool True on success.
 */
function university_theme_write_track_log( $entry ) {
	$path = university_theme_track_log_path();

	if ( ! university_theme_prepare_log_dir( dirname( $path ) ) ) {
		error_log( 'University theme: tracking log folder is not writable: ' . dirname( $path ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Report write failures to the server log.
		return false;
	}

	$line    = wp_json_encode( $entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . PHP_EOL;
	$written = file_put_contents( $path, $line, FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Append with LOCK_EX; WP_Filesystem has no locking append.

	if ( false === $written ) {
		error_log( 'University theme: could not write tracking log: ' . $path ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Report write failures to the server log.
		return false;
	}

	return true;
}

/**
 * Bonus: delete tracking logs older than 30 days, once a day.
 */
function university_theme_schedule_log_cleanup() {
	if ( ! wp_next_scheduled( 'university_theme_cleanup_logs' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'university_theme_cleanup_logs' );
	}
}
add_action( 'after_switch_theme', 'university_theme_schedule_log_cleanup' );

/**
 * Stop the schedule when the theme is switched off.
 */
function university_theme_unschedule_log_cleanup() {
	wp_clear_scheduled_hook( 'university_theme_cleanup_logs' );
}
add_action( 'switch_theme', 'university_theme_unschedule_log_cleanup' );

/**
 * Remove data-track-*.log files older than 30 days.
 */
function university_theme_cleanup_logs() {
	$dir   = dirname( university_theme_track_log_path() );
	$files = glob( $dir . '/data-track-*.log' );

	foreach ( (array) $files as $file ) {
		if ( filemtime( $file ) < time() - 30 * DAY_IN_SECONDS ) {
			wp_delete_file( $file );
		}
	}
}
add_action( 'university_theme_cleanup_logs', 'university_theme_cleanup_logs' );
