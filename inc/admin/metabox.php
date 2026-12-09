<?php

/**
 * Program details metabox.
 *
 * src/admin/, admin asset enqueue, and the save handler
 * (nonce, capability check, validation, sanitization).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Program details metabox.
 */
function university_theme_add_program_metabox() {
	add_meta_box(
		'university-theme-program-details',
		__( 'Program details', 'university-theme' ),
		'university_theme_render_program_metabox',
		'program',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_program', 'university_theme_add_program_metabox' );

/**
 * Collect the saved meta in the shape React expects.
 *
 * @param int $post_id Program ID.
 * @return array
 */
function university_theme_get_program_details( $post_id ) {
	$sections = get_post_meta( $post_id, 'content_sections', true );
	$sections = is_array( $sections ) ? $sections : array();

	foreach ( $sections as $i => $section ) {
		$image_id                    = isset( $section['image_id'] ) ? absint( $section['image_id'] ) : 0;
		$sections[ $i ]['image_url'] = $image_id
			? (string) wp_get_attachment_image_url( $image_id, 'thumbnail' )
			: '';
	}

	return array(
		'academic_year'    => (string) get_post_meta( $post_id, 'academic_year', true ),
		'duration'         => (string) get_post_meta( $post_id, 'duration', true ),
		'apply_url'        => (string) get_post_meta( $post_id, 'apply_url', true ),
		'content_sections' => $sections,
	);
}


/**
 * Render the metabox: React root + nonce.
 *
 * @param WP_Post $post Current program.
 */
function university_theme_render_program_metabox( $post ) {
	wp_nonce_field( 'university_theme_save_program', 'university_theme_program_nonce' );
	?>
	<div
		id="program-details-root"
		class="program-details"
		data-initial="<?php echo esc_attr( wp_json_encode( university_theme_get_program_details( $post->ID ) ) ); ?>">
		<p><?php esc_html_e( 'Loading program details…', 'university-theme' ); ?></p>
	</div>
	<?php
}

/**
 * Load the metabox app on the program edit screens only.
 *
 * @param string $hook Current admin page.
 */
function university_theme_program_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	if ( ! university_theme_register_build_script( 'university-theme-admin', 'admin/index' ) ) {
		return; // Build missing: run npm run build.
	}

	wp_enqueue_media();
	wp_enqueue_script( 'university-theme-admin' );
	wp_enqueue_style( 'university-theme-admin' );
	wp_set_script_translations( 'university-theme-admin', 'university-theme' );
}
add_action( 'admin_enqueue_scripts', 'university_theme_program_admin_assets' );

/**
 * Save the metabox data.
 *
 * @param int $post_id Program ID.
 */
function university_theme_save_program_details( $post_id ) {
	// 1. Nonce.
	if ( ! isset( $_POST['university_theme_program_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['university_theme_program_nonce'] ) ), 'university_theme_save_program' ) ) {
		return;
	}

	// 2-3. Autosave and revisions.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	// 4. Capability.
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// 5. Data.
	if ( ! isset( $_POST['program_details'] ) ) {
		return;
	}

	// Decoded JSON is validated field by field below.
	$data = json_decode( wp_unslash( $_POST['program_details'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON, sanitized per field below.

	if ( ! is_array( $data ) ) {
		return;
	}

	// Academic year: must look like 2025-26, otherwise keep the old value.
	$year = isset( $data['academic_year'] ) ? sanitize_text_field( $data['academic_year'] ) : '';
	if ( '' === $year || preg_match( '/^\d{4}-\d{2}$/', $year ) ) {
		update_post_meta( $post_id, 'academic_year', $year );
	}

	// Duration: plain text, max 50 characters.
	$duration = isset( $data['duration'] ) ? sanitize_text_field( $data['duration'] ) : '';
	update_post_meta( $post_id, 'duration', mb_substr( $duration, 0, 50 ) );

	// Apply URL: valid URL or empty.
	$apply_url = isset( $data['apply_url'] ) ? esc_url_raw( $data['apply_url'] ) : '';
	update_post_meta( $post_id, 'apply_url', $apply_url );

	// Content sections: max 20 rows; the sanitize_callback in meta.php cleans each row.
	$sections = isset( $data['content_sections'] ) && is_array( $data['content_sections'] )
		? array_slice( $data['content_sections'], 0, 20 )
		: array();
	update_post_meta( $post_id, 'content_sections', $sections );
}
add_action( 'save_post_program', 'university_theme_save_program_details' );
