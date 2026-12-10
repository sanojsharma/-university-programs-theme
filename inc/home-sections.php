<?php
/**
 * Home page sections: Customizer > Home page.
 *
 * - Our Programmes (Figma 2001:550): on/off + heading. Cards are built
 *   automatically from every Program Type term (name, description, link).
 * - Careers and Employability (Figma 2001:535): on/off, title, text, image,
 *   button text and link.
 *
 * The hero slider has its own post type (inc/home-slider.php).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function university_theme_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Default text for the home settings, so the template and Customizer agree.
 *
 * @return array<string, mixed>
 */
function university_theme_home_defaults() {
	return array(
		'university_theme_home_programmes_enabled' => true,
		'university_theme_home_programmes_title'   => __( 'Our Programmes', 'university-theme' ),
		'university_theme_home_careers_enabled'    => true,
		'university_theme_home_careers_title'      => __( 'Careers and Employability', 'university-theme' ),
		'university_theme_home_careers_text'       => '',
		'university_theme_home_careers_image'      => 0,
		'university_theme_home_careers_button'     => __( 'See More', 'university-theme' ),
		'university_theme_home_careers_url'        => '',
	);
}

/**
 * Read a home setting with its default.
 *
 * @param string $key Setting ID.
 * @return mixed
 */
function university_theme_home_mod( $key ) {
	$defaults = university_theme_home_defaults();

	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register the Home page panel, its sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function university_theme_home_customizer( $wp_customize ) {
	$defaults = university_theme_home_defaults();

	$wp_customize->add_panel(
		'university_theme_home',
		array(
			'title'       => __( 'Home page', 'university-theme' ),
			'description' => __( 'Sections on the front page. Slides are managed under Home Slides in the admin menu.', 'university-theme' ),
			'priority'    => 150,
		)
	);

	// Our Programmes.
	$wp_customize->add_section(
		'university_theme_home_programmes',
		array(
			'title'       => __( 'Our Programmes', 'university-theme' ),
			'description' => __( 'One card per programme type (Programs > Program Types): the name is the card title, the description is the card text and the image is the type\'s Featured image (or, if empty, the newest programme of that type).', 'university-theme' ),
			'panel'       => 'university_theme_home',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_programmes_enabled',
		array(
			'default'           => $defaults['university_theme_home_programmes_enabled'],
			'sanitize_callback' => 'university_theme_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_programmes_enabled',
		array(
			'label'   => __( 'Show this section on the home page', 'university-theme' ),
			'section' => 'university_theme_home_programmes',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_programmes_title',
		array(
			'default'           => $defaults['university_theme_home_programmes_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_programmes_title',
		array(
			'label'   => __( 'Heading', 'university-theme' ),
			'section' => 'university_theme_home_programmes',
			'type'    => 'text',
		)
	);

	// Careers and Employability.
	$wp_customize->add_section(
		'university_theme_home_careers',
		array(
			'title' => __( 'Careers and Employability', 'university-theme' ),
			'panel' => 'university_theme_home',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_enabled',
		array(
			'default'           => $defaults['university_theme_home_careers_enabled'],
			'sanitize_callback' => 'university_theme_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_careers_enabled',
		array(
			'label'   => __( 'Show this section on the home page', 'university-theme' ),
			'section' => 'university_theme_home_careers',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_title',
		array(
			'default'           => $defaults['university_theme_home_careers_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_careers_title',
		array(
			'label'   => __( 'Title', 'university-theme' ),
			'section' => 'university_theme_home_careers',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_text',
		array(
			'default'           => $defaults['university_theme_home_careers_text'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_careers_text',
		array(
			'label'       => __( 'Paragraph', 'university-theme' ),
			'description' => __( 'Leave a blank line between paragraphs.', 'university-theme' ),
			'section'     => 'university_theme_home_careers',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_image',
		array(
			'default'           => $defaults['university_theme_home_careers_image'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'university_theme_home_careers_image',
			array(
				'label'       => __( 'Image', 'university-theme' ),
				'description' => __( 'Landscape image, about 1400 × 785 px. Add alt text in the Media Library.', 'university-theme' ),
				'section'     => 'university_theme_home_careers',
				'mime_type'   => 'image',
			)
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_button',
		array(
			'default'           => $defaults['university_theme_home_careers_button'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_careers_button',
		array(
			'label'   => __( 'Button text', 'university-theme' ),
			'section' => 'university_theme_home_careers',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'university_theme_home_careers_url',
		array(
			'default'           => $defaults['university_theme_home_careers_url'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'university_theme_home_careers_url',
		array(
			'label'       => __( 'Button link', 'university-theme' ),
			'description' => __( 'The button is hidden when this is empty.', 'university-theme' ),
			'section'     => 'university_theme_home_careers',
			'type'        => 'url',
		)
	);
}
add_action( 'customize_register', 'university_theme_home_customizer' );

/**
 * Card data for the Our Programmes section: one entry per programme type.
 *
 * The image is the type's own featured image (Programs > Program Types),
 * else the newest programme of that type with a featured image.
 *
 * @return array<int, array{term: WP_Term, url: string, image_id: int}>
 */
function university_theme_home_programme_types() {
	$cards = array();

	foreach ( university_theme_get_program_types( false ) as $term ) {
		$url = get_term_link( $term );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		$cards[] = array(
			'term'     => $term,
			'url'      => $url,
			'image_id' => university_theme_program_type_image_id( $term ),
		);
	}

	return $cards;
}
