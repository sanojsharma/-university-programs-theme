<?php
/**
 * Footer contact details and social links (Customizer > Footer).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Social networks shown in the footer, keyed by setting suffix.
 *
 * Icons live in assets/images/icon-{key}.svg (exported from Figma, Font Awesome Free, CC BY 4.0).
 *
 * @return array<string, array{label: string, width: int, height: int}> Key => label and icon size.
 */
function university_theme_social_networks() {
	return array(
		'x'         => array(
			'label'  => __( 'X', 'university-theme' ),
			'width'  => 31,
			'height' => 36,
		),
		'instagram' => array(
			'label'  => __( 'Instagram', 'university-theme' ),
			'width'  => 36,
			'height' => 36,
		),
		'linkedin'  => array(
			'label'  => __( 'LinkedIn', 'university-theme' ),
			'width'  => 35,
			'height' => 35,
		),
	);
}

/**
 * Register the Footer section and its settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function university_theme_footer_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'university_theme_footer',
		array(
			'title'    => __( 'Footer', 'university-theme' ),
			'priority' => 160,
		)
	);

	$wp_customize->add_setting(
		'university_theme_footer_address',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_footer_address',
		array(
			'label'   => __( 'Address', 'university-theme' ),
			'section' => 'university_theme_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'university_theme_footer_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'university_theme_footer_phone',
		array(
			'label'   => __( 'Telephone', 'university-theme' ),
			'section' => 'university_theme_footer',
			'type'    => 'text',
		)
	);

	foreach ( university_theme_social_networks() as $key => $network ) {
		$wp_customize->add_setting(
			'university_theme_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'university_theme_social_' . $key,
			array(
				/* translators: %s: social network name. */
				'label'   => sprintf( __( '%s URL', 'university-theme' ), $network['label'] ),
				'section' => 'university_theme_footer',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'university_theme_footer_customizer' );
