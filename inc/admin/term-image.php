<?php
/**
 * Featured image for Program Types (Programs > Program Types).
 *
 * Stored as term meta `program_type_image` (attachment ID) and used for the
 * cards in the home page "Our Programmes" section.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the term meta so it is typed, sanitized and visible in REST.
 */
function university_theme_register_term_image_meta() {
	register_term_meta(
		'program-type',
		'program_type_image',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => function () {
				return current_user_can( 'manage_categories' );
			},
		)
	);
}
add_action( 'init', 'university_theme_register_term_image_meta' );

/**
 * Image picker markup shared by the Add and Edit screens.
 *
 * @param int $image_id Current attachment ID.
 */
function university_theme_term_image_field( $image_id ) {
	wp_nonce_field( 'university_theme_term_image', 'university_theme_term_image_nonce' );
	?>
	<div class="ut-term-image" data-term-image>
		<input type="hidden" name="program_type_image" value="<?php echo esc_attr( $image_id ? $image_id : '' ); ?>" data-term-image-input>
		<div class="ut-term-image__preview" data-term-image-preview>
			<?php
			if ( $image_id ) {
				echo wp_get_attachment_image( $image_id, 'medium', false, array( 'style' => 'max-width:300px;height:auto;display:block;margin-bottom:8px;' ) );
			}
			?>
		</div>
		<button type="button" class="button" data-term-image-select><?php esc_html_e( 'Set featured image', 'university-theme' ); ?></button>
		<button type="button" class="button-link-delete" data-term-image-remove <?php echo $image_id ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove image', 'university-theme' ); ?></button>
	</div>
	<p class="description"><?php esc_html_e( 'Shown on this type\'s card in the home page "Our Programmes" section. Landscape, about 1360 × 724 px. If empty, the newest programme of this type with a featured image is used.', 'university-theme' ); ?></p>
	<?php
}

/**
 * Field on Programs > Program Types (Add New form).
 */
function university_theme_term_image_add_field() {
	?>
	<div class="form-field term-image-wrap">
		<label><?php esc_html_e( 'Featured image', 'university-theme' ); ?></label>
		<?php university_theme_term_image_field( 0 ); ?>
	</div>
	<?php
}
add_action( 'program-type_add_form_fields', 'university_theme_term_image_add_field' );

/**
 * Field on the Edit Program Type screen.
 *
 * @param WP_Term $term Term being edited.
 */
function university_theme_term_image_edit_field( $term ) {
	?>
	<tr class="form-field term-image-wrap">
		<th scope="row"><label><?php esc_html_e( 'Featured image', 'university-theme' ); ?></label></th>
		<td><?php university_theme_term_image_field( absint( get_term_meta( $term->term_id, 'program_type_image', true ) ) ); ?></td>
	</tr>
	<?php
}
add_action( 'program-type_edit_form_fields', 'university_theme_term_image_edit_field' );

/**
 * Save the image: nonce + capability check, and only real image attachments.
 *
 * @param int $term_id Term ID.
 */
function university_theme_save_term_image( $term_id ) {
	if ( ! isset( $_POST['university_theme_term_image_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['university_theme_term_image_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'university_theme_term_image' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}

	$image_id = isset( $_POST['program_type_image'] ) ? absint( $_POST['program_type_image'] ) : 0;

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		update_term_meta( $term_id, 'program_type_image', $image_id );
	} else {
		delete_term_meta( $term_id, 'program_type_image' );
	}
}
add_action( 'created_program-type', 'university_theme_save_term_image' );
add_action( 'edited_program-type', 'university_theme_save_term_image' );

/**
 * Load the media modal and the picker script on the Program Types screens only.
 *
 * @param string $hook_suffix Admin page.
 */
function university_theme_term_image_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'edit-tags.php', 'term.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'program-type' !== $screen->taxonomy ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'university-theme-term-image',
		get_template_directory_uri() . '/js/admin-term-image.js',
		array( 'media-editor' ),
		(string) filemtime( get_template_directory() . '/js/admin-term-image.js' ),
		true
	);
	wp_localize_script(
		'university-theme-term-image',
		'universityThemeTermImage',
		array(
			'title'  => __( 'Programme type image', 'university-theme' ),
			'button' => __( 'Use this image', 'university-theme' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'university_theme_term_image_assets' );

/**
 * Image column in the Program Types list.
 *
 * @param string[] $columns Columns.
 * @return string[]
 */
function university_theme_term_image_column( $columns ) {
	$checkbox = isset( $columns['cb'] ) ? array( 'cb' => $columns['cb'] ) : array();
	unset( $columns['cb'] );

	return $checkbox + array( 'program_type_image' => __( 'Image', 'university-theme' ) ) + $columns;
}
add_filter( 'manage_edit-program-type_columns', 'university_theme_term_image_column' );

/**
 * Print the Image column.
 *
 * @param string $content Column HTML.
 * @param string $column  Column key.
 * @param int    $term_id Term ID.
 * @return string
 */
function university_theme_term_image_column_content( $content, $column, $term_id ) {
	if ( 'program_type_image' !== $column ) {
		return $content;
	}

	$image_id = absint( get_term_meta( $term_id, 'program_type_image', true ) );

	return $image_id ? wp_get_attachment_image( $image_id, array( 80, 45 ) ) : '—';
}
add_filter( 'manage_program-type_custom_column', 'university_theme_term_image_column_content', 10, 3 );

/**
 * Image for a programme type card: the type's own image, else the featured
 * image of its newest programme that has one, else 0.
 *
 * @param WP_Term $term Program type.
 * @return int Attachment ID.
 */
function university_theme_program_type_image_id( $term ) {
	$image_id = absint( get_term_meta( $term->term_id, 'program_type_image', true ) );

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		return $image_id;
	}

	$with_image = get_posts(
		array(
			'post_type'      => 'program',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One small query per type, only when no type image is set.
				array(
					'taxonomy' => 'program-type',
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				),
			),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Only programmes with a featured image.
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
			),
		)
	);

	return $with_image ? (int) get_post_thumbnail_id( $with_image[0] ) : 0;
}
