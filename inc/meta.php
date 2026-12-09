<?php

/**
 * Program meta registration.
 * academic_year, duration, apply_url and content_sections (repeater).
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

function university_theme_register_program_meta() {
	$common = array(
		'single'        => true,
		'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
			return current_user_can( 'edit_post', $post_id );
		},
	);

	register_post_meta(
		'program',
		'academic_year',
		array_merge(
			$common,
			array(
				'type'              => 'string',
				'description'       => __( 'Academic year, e.g. 2025-26.', 'university-theme' ),
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest'      => true,
				'default'           => '',
			)
		)
	);

	register_post_meta(
		'program',
		'duration',
		array_merge(
			$common,
			array(
				'type'              => 'string',
				'description'       => __( 'Program duration, e.g. 3 Years.', 'university-theme' ),
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest'      => true,
				'default'           => '',
			)
		)
	);

	register_post_meta(
		'program',
		'apply_url',
		array_merge(
			$common,
			array(
				'type'              => 'string',
				'description'       => __( 'External application URL.', 'university-theme' ),
				'sanitize_callback' => 'esc_url_raw',
				'show_in_rest'      => true,
				'default'           => '',
			)
		)
	);

	register_post_meta(
		'program',
		'content_sections',
		array_merge(
			$common,
			array(
				'type'              => 'array',
				'description'       => __( 'Repeater: content sections.', 'university-theme' ),
				'sanitize_callback' => 'university_theme_sanitize_content_sections',
				'default'           => array(),
				// Arrays need a schema so the REST API knows the shape.
				'show_in_rest'      => array(
					'schema' => array(
						'type'  => 'array',
						'items' => array(
							'type'                 => 'object',
							'additionalProperties' => false,
							'properties'           => array(
								'title'       => array( 'type' => 'string' ),
								'description' => array( 'type' => 'string' ),
								'image_id'    => array( 'type' => 'integer' ),
							),
						),
					),
				),
			)
		)
	);
}
add_action( 'init', 'university_theme_register_program_meta' );


/**
 * Clean the content sections repeater: keep known keys only,
 * sanitize each value, drop rows without a title.
 *
 * @param mixed $sections Raw value.
 * @return array Clean list of sections.
 */
function university_theme_sanitize_content_sections( $sections ) {
	if ( ! is_array( $sections ) ) {
		return array();
	}

	$clean = array();

	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}

		$title = isset( $section['title'] ) ? sanitize_text_field( $section['title'] ) : '';

		if ( '' === $title ) {
			continue;
		}

		$image_id = isset( $section['image_id'] ) ? absint( $section['image_id'] ) : 0;

		$clean[] = array(
			'title'       => $title,
			'description' => isset( $section['description'] ) ? wp_kses_post( $section['description'] ) : '',
			// Only keep the ID if it really is an image.
			'image_id'    => ( $image_id && wp_attachment_is_image( $image_id ) ) ? $image_id : 0,
		);
	}

	return array_values( $clean ); // Re-index 0, 1, 2...
}
