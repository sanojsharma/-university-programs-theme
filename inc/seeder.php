<?php
/**
 * Sample data seeder.
 *
 * Creates 10 sample programs (5 Undergraduate, 5 Postgraduate), each with a
 * featured image, content, academic year, duration and content sections.
 * Safe to run more than once: programs that already exist (by title) are
 * skipped, and seed images are imported only once.
 *
 * Run it either way:
 * - WP-CLI: wp programs seed (see inc/cli.php)
 * - Admin:  Tools > Seed Programs (administrators only)
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample program data.
 *
 * @return array[] List of programs.
 */
function university_theme_seed_data() {
	return array(
		array(
			'title'    => 'BSc Computer Science',
			'type'     => 'undergraduate',
			'year'     => '2025-26',
			'duration' => '3 Years',
			'excerpt'  => 'Build strong foundations in programming, algorithms and software engineering.',
		),
		array(
			'title'    => 'BA English Literature',
			'type'     => 'undergraduate',
			'year'     => '2025-26',
			'duration' => '3 Years',
			'excerpt'  => 'Explore literature from Shakespeare to the present day and sharpen your critical writing.',
		),
		array(
			'title'    => 'BBA Business Administration',
			'type'     => 'undergraduate',
			'year'     => '2025-26',
			'duration' => '3 Years',
			'excerpt'  => 'Learn how organisations work, from finance and marketing to leadership.',
		),
		array(
			'title'    => 'BSc Psychology',
			'type'     => 'undergraduate',
			'year'     => '2025-26',
			'duration' => '3 Years',
			'excerpt'  => 'Understand human behaviour through research methods, cognition and development.',
		),
		array(
			'title'    => 'BEng Mechanical Engineering',
			'type'     => 'undergraduate',
			'year'     => '2025-26',
			'duration' => '4 Years',
			'excerpt'  => 'Design, analyse and build mechanical systems with hands-on lab projects.',
		),
		array(
			'title'    => 'MSc Data Science',
			'type'     => 'postgraduate',
			'year'     => '2025-26',
			'duration' => '1 Year',
			'excerpt'  => 'Turn data into decisions with statistics, machine learning and data engineering.',
		),
		array(
			'title'    => 'MBA',
			'type'     => 'postgraduate',
			'year'     => '2025-26',
			'duration' => '2 Years',
			'excerpt'  => 'Develop strategic leadership skills for senior management roles.',
		),
		array(
			'title'    => 'MA International Relations',
			'type'     => 'postgraduate',
			'year'     => '2025-26',
			'duration' => '1 Year',
			'excerpt'  => 'Analyse global politics, diplomacy and international security.',
		),
		array(
			'title'    => 'MSc Artificial Intelligence',
			'type'     => 'postgraduate',
			'year'     => '2025-26',
			'duration' => '1 Year',
			'excerpt'  => 'Study deep learning, natural language processing and responsible AI.',
		),
		array(
			'title'    => 'MEd Education Leadership',
			'type'     => 'postgraduate',
			'year'     => '2025-26',
			'duration' => '2 Years',
			'excerpt'  => 'Lead change in schools and learning organisations.',
		),
	);
}

/**
 * Run the seeder.
 *
 * @return array {
 *     @type int      $created  Programs created.
 *     @type int      $skipped  Programs skipped because they already exist.
 *     @type string[] $messages One line per program.
 * }
 */
function university_theme_seed_programs() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';

	$result = array(
		'created'  => 0,
		'skipped'  => 0,
		'messages' => array(),
	);

	// Make sure the program types exist.
	$types = array(
		'undergraduate' => __( 'Undergraduate', 'university-theme' ),
		'postgraduate'  => __( 'Postgraduate', 'university-theme' ),
	);
	foreach ( $types as $slug => $name ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term( $name, 'program-type', array( 'slug' => $slug ) );
		}
	}

	$images = glob( get_template_directory() . '/assets/seed/*.jpg' );
	$images = $images ? $images : array();

	foreach ( university_theme_seed_data() as $index => $program ) {
		$existing = get_posts(
			array(
				'post_type'      => 'program',
				'title'          => $program['title'],
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( $existing ) {
			++$result['skipped'];
			/* translators: %s: program title. */
			$result['messages'][] = sprintf( __( 'Skipped (already exists): %s', 'university-theme' ), $program['title'] );
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'program',
				'post_status'  => 'publish',
				'post_title'   => $program['title'],
				'post_excerpt' => $program['excerpt'],
				'post_content' => university_theme_seed_content( $program ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			$result['messages'][] = $post_id->get_error_message();
			continue;
		}

		wp_set_object_terms( $post_id, $program['type'], 'program-type' );

		$image_id = 0;
		if ( $images ) {
			$image_id = university_theme_seed_image( $images[ $index % count( $images ) ] );
			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}
		}

		update_post_meta( $post_id, 'academic_year', $program['year'] );
		update_post_meta( $post_id, 'duration', $program['duration'] );
		update_post_meta( $post_id, 'apply_url', '' );
		update_post_meta(
			$post_id,
			'content_sections',
			array(
				array(
					'title'       => __( 'Course overview', 'university-theme' ),
					'description' => sprintf(
						/* translators: %s: program title. */
						__( 'The %s program combines core modules with optional specialisms, taught through lectures, seminars and practical projects.', 'university-theme' ),
						$program['title']
					),
					'image_id'    => $image_id,
				),
				array(
					'title'       => __( 'Entry requirements', 'university-theme' ),
					'description' => __( 'Applicants are assessed on prior qualifications, a personal statement and, where relevant, an interview.', 'university-theme' ),
					'image_id'    => 0,
				),
				array(
					'title'       => __( 'Career prospects', 'university-theme' ),
					'description' => __( 'Graduates go on to roles in industry, the public sector and further study.', 'university-theme' ),
					'image_id'    => 0,
				),
			)
		);

		++$result['created'];
		/* translators: %s: program title. */
		$result['messages'][] = sprintf( __( 'Created: %s', 'university-theme' ), $program['title'] );
	}

	return $result;
}

/**
 * Main content for a sample program.
 *
 * @param array $program Program data.
 * @return string Block markup.
 */
function university_theme_seed_content( $program ) {
	return '<!-- wp:paragraph --><p>' . esc_html( $program['excerpt'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'This is sample content created by the theme seeder. Replace it with the real program description.', 'university-theme' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Import a seed image into the media library once and return its ID.
 *
 * The source file name is stored in meta so the same image is reused on
 * later runs instead of being imported again.
 *
 * @param string $file Absolute path to the image in assets/seed/.
 * @return int Attachment ID, or 0 on failure.
 */
function university_theme_seed_image( $file ) {
	$name = basename( $file );

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_university_theme_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off seeding.
			'meta_value'     => $name, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off seeding.
		)
	);

	if ( $existing ) {
		return (int) $existing[0];
	}

	$upload = wp_upload_bits( $name, null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.

	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype      = wp_check_filetype( $upload['file'] );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'],
			'post_title'     => __( 'Sample program image', 'university-theme' ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', __( 'Students on campus', 'university-theme' ) );
	update_post_meta( $attachment_id, '_university_theme_seed_file', $name );

	return (int) $attachment_id;
}

/**
 * Admin page: Tools > Seed Programs.
 */
function university_theme_seed_admin_menu() {
	add_management_page(
		__( 'Seed Programs', 'university-theme' ),
		__( 'Seed Programs', 'university-theme' ),
		'manage_options',
		'university-theme-seed',
		'university_theme_seed_admin_page'
	);
}
add_action( 'admin_menu', 'university_theme_seed_admin_menu' );

/**
 * Render the seeder admin page.
 */
function university_theme_seed_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$result = get_transient( 'university_theme_seed_result_' . get_current_user_id() );
	delete_transient( 'university_theme_seed_result_' . get_current_user_id() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Seed Programs', 'university-theme' ); ?></h1>

		<?php if ( is_array( $result ) ) : ?>
			<div class="notice notice-success">
				<p>
					<?php
					printf(
						/* translators: 1: created count, 2: skipped count. */
						esc_html__( 'Done: %1$d created, %2$d skipped.', 'university-theme' ),
						(int) $result['created'],
						(int) $result['skipped']
					);
					?>
				</p>
				<ul>
					<?php foreach ( $result['messages'] as $message ) : ?>
						<li><?php echo esc_html( $message ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Creates 10 sample programs (5 Undergraduate, 5 Postgraduate) with featured images and meta. Existing programs with the same title are skipped.', 'university-theme' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="university_theme_seed">
			<?php wp_nonce_field( 'university_theme_seed' ); ?>
			<?php submit_button( __( 'Seed programs', 'university-theme' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the seeder form submission.
 */
function university_theme_seed_admin_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'university-theme' ), 403 );
	}

	check_admin_referer( 'university_theme_seed' );

	set_transient( 'university_theme_seed_result_' . get_current_user_id(), university_theme_seed_programs(), MINUTE_IN_SECONDS );

	wp_safe_redirect( admin_url( 'tools.php?page=university-theme-seed' ) );
	exit;
}
add_action( 'admin_post_university_theme_seed', 'university_theme_seed_admin_handle' );
