<?php
/**
 * Lead form popup.
 *
 * Frontend-only enquiry form: validated in the browser, nothing is sent to
 * the server. Opened by any button with aria-controls="lead-form-modal"
 * (the header "Apply now" and the program page "Enquire now").
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Customizer: Lead form > Privacy policy page.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function university_theme_lead_form_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'university_theme_lead_form',
		array(
			'title'    => __( 'Apply Now & lead form', 'university-theme' ),
			'priority' => 160,
		)
	);

	$wp_customize->add_setting(
		'university_theme_show_apply_button',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => 'university_theme_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'university_theme_show_apply_button',
		array(
			'label'       => __( 'Show the "Apply Now" button in the header', 'university-theme' ),
			'description' => __( 'Programme pages keep their own "Enquire now" button.', 'university-theme' ),
			'section'     => 'university_theme_lead_form',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'university_theme_privacy_page',
		array(
			'type'              => 'theme_mod',
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'university_theme_privacy_page',
		array(
			'label'       => __( 'Privacy policy page', 'university-theme' ),
			'description' => __( 'Linked from the consent text in the enquiry form.', 'university-theme' ),
			'section'     => 'university_theme_lead_form',
			'type'        => 'dropdown-pages',
		)
	);
}
add_action( 'customize_register', 'university_theme_lead_form_customizer' );

/**
 * Privacy policy URL: the page chosen in the Customizer, else WordPress's own
 * privacy page (Settings > Privacy), else empty.
 *
 * @return string
 */
function university_theme_privacy_url() {
	$page_id = absint( get_theme_mod( 'university_theme_privacy_page', 0 ) );

	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return get_permalink( $page_id );
	}

	return get_privacy_policy_url();
}

/**
 * Options for the simple dropdowns.
 *
 * @return array[] Keyed by field name: value => label.
 */
function university_theme_lead_form_options() {
	return array(
		'enquiring_as' => array(
			'student'    => __( 'A prospective student', 'university-theme' ),
			'parent'     => __( 'A parent or guardian', 'university-theme' ),
			'counsellor' => __( 'An education agent or counsellor', 'university-theme' ),
		),
		'country'      => array(
			'IN' => __( 'India', 'university-theme' ),
		),
		'city'         => array(
			'delhi'     => __( 'Delhi', 'university-theme' ),
			'mumbai'    => __( 'Mumbai', 'university-theme' ),
			'bengaluru' => __( 'Bengaluru', 'university-theme' ),
			'hyderabad' => __( 'Hyderabad', 'university-theme' ),
			'chennai'   => __( 'Chennai', 'university-theme' ),
			'kolkata'   => __( 'Kolkata', 'university-theme' ),
			'pune'      => __( 'Pune', 'university-theme' ),
			'ahmedabad' => __( 'Ahmedabad', 'university-theme' ),
			'jaipur'    => __( 'Jaipur', 'university-theme' ),
		),
	);
}

/**
 * Print the popup once, at the end of every page.
 */
function university_theme_print_lead_form() {
	get_template_part( 'template-parts/lead-form-modal' );
}
add_action( 'wp_footer', 'university_theme_print_lead_form' );
