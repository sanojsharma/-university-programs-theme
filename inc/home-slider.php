<?php
/**
 * Home page slider: "Slides" custom post type (Figma 2001:404).
 *
 * Each slide uses core fields so editors need no training:
 * - Title          → slide heading
 * - Excerpt        → slide paragraph
 * - Featured image → background photo
 * - Order          → Page Attributes > Order (lowest first)
 * plus one meta field, the arrow link URL (`slide_link_url`).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the home_slide post type (admin only, no public URLs).
 */
function university_theme_register_slide_cpt() {
	register_post_type(
		'home_slide',
		array(
			'labels'              => array(
				'name'                  => __( 'Slides', 'university-theme' ),
				'singular_name'         => __( 'Slide', 'university-theme' ),
				'menu_name'             => __( 'Home Slides', 'university-theme' ),
				'add_new'               => __( 'Add New Slide', 'university-theme' ),
				'add_new_item'          => __( 'Add New Slide', 'university-theme' ),
				'edit_item'             => __( 'Edit Slide', 'university-theme' ),
				'new_item'              => __( 'New Slide', 'university-theme' ),
				'all_items'             => __( 'All Slides', 'university-theme' ),
				'search_items'          => __( 'Search Slides', 'university-theme' ),
				'not_found'             => __( 'No slides found.', 'university-theme' ),
				'featured_image'        => __( 'Slide image', 'university-theme' ),
				'set_featured_image'    => __( 'Set slide image', 'university-theme' ),
				'remove_featured_image' => __( 'Remove slide image', 'university-theme' ),
				'use_featured_image'    => __( 'Use as slide image', 'university-theme' ),
			),
			'description'         => __( 'Slides for the home page hero slider.', 'university-theme' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-images-alt2',
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
		)
	);

	register_post_meta(
		'home_slide',
		'slide_link_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'university_theme_register_slide_cpt' );

/**
 * Add the "Slide link" box to the slide edit screen.
 */
function university_theme_slide_meta_box() {
	add_meta_box(
		'university-theme-slide-link',
		__( 'Slide link', 'university-theme' ),
		'university_theme_render_slide_meta_box',
		'home_slide',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'university_theme_slide_meta_box' );

/**
 * Render the "Slide link" box.
 *
 * @param WP_Post $post Current slide.
 */
function university_theme_render_slide_meta_box( $post ) {
	wp_nonce_field( 'university_theme_save_slide', 'university_theme_slide_nonce' );
	$url = get_post_meta( $post->ID, 'slide_link_url', true );
	?>
	<p>
		<label for="university-theme-slide-link-url"><strong><?php esc_html_e( 'Link URL', 'university-theme' ); ?></strong></label>
	</p>
	<input
		type="url"
		id="university-theme-slide-link-url"
		name="slide_link_url"
		class="widefat"
		value="<?php echo esc_attr( $url ); ?>"
		placeholder="<?php echo esc_attr( home_url( '/programmes/' ) ); ?>"
	>
	<p class="description">
		<?php esc_html_e( 'Optional. Adds the yellow arrow link after the slide text. The slide heading is the Title, the text is the Excerpt and the photo is the Slide image. Use Page Attributes > Order to sort slides (lowest first).', 'university-theme' ); ?>
	</p>
	<?php
}

/**
 * Save the slide link: nonce, autosave and capability checks, then sanitize.
 *
 * @param int $post_id Slide ID.
 */
function university_theme_save_slide_meta( $post_id ) {
	if ( ! isset( $_POST['university_theme_slide_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['university_theme_slide_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'university_theme_save_slide' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url = isset( $_POST['slide_link_url'] ) ? esc_url_raw( wp_unslash( $_POST['slide_link_url'] ) ) : '';

	if ( $url ) {
		update_post_meta( $post_id, 'slide_link_url', $url );
	} else {
		delete_post_meta( $post_id, 'slide_link_url' );
	}
}
add_action( 'save_post_home_slide', 'university_theme_save_slide_meta' );

/**
 * Admin list: show the image and order so editors can see the slider at a glance.
 *
 * @param string[] $columns Column labels.
 * @return string[]
 */
function university_theme_slide_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['slide_image'] = __( 'Image', 'university-theme' );
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['menu_order'] = __( 'Order', 'university-theme' );
		}
	}

	return $new;
}
add_filter( 'manage_home_slide_posts_columns', 'university_theme_slide_columns' );

/**
 * Print the custom column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Slide ID.
 */
function university_theme_slide_column_content( $column, $post_id ) {
	if ( 'slide_image' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 80, 45 ) );
	} elseif ( 'menu_order' === $column ) {
		echo absint( get_post_field( 'menu_order', $post_id ) );
	}
}
add_action( 'manage_home_slide_posts_custom_column', 'university_theme_slide_column_content', 10, 2 );

/**
 * Published slides in display order.
 *
 * @return WP_Post[]
 */
function university_theme_get_slides() {
	return get_posts(
		array(
			'post_type'      => 'home_slide',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}
