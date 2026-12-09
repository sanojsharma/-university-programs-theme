<?php

/**
 * Register the Program custom post type.
 */
function university_theme_register_program_cpt() {
	$labels = array(
		'name'               => _x( 'Programs', 'post type general name', 'university-theme' ),
		'singular_name'      => _x( 'Program', 'post type singular name', 'university-theme' ),
		'add_new_item'       => __( 'Add New Program', 'university-theme' ),
		'edit_item'          => __( 'Edit Program', 'university-theme' ),
		'new_item'           => __( 'New Program', 'university-theme' ),
		'view_item'          => __( 'View Program', 'university-theme' ),
		'all_items'          => __( 'All Programs', 'university-theme' ),
		'search_items'       => __( 'Search Programs', 'university-theme' ),
		'not_found'          => __( 'No programs found.', 'university-theme' ),
		'not_found_in_trash' => __( 'No programs found in Trash.', 'university-theme' ),
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'show_in_rest' => true, // Block editor + REST API
		'has_archive'  => 'programmes',
		'rewrite'      => array(
			'slug'       => 'programmes',
			'with_front' => false,
		),
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	);

	register_post_type( 'program', $args );
}

add_action( 'init', 'university_theme_register_program_cpt' );


/**
 * Register the hierarchical Program Type taxonomy.
 */
function university_theme_register_program_type_taxonomy() {
	$labels = array(
		'name'          => _x( 'Program Types', 'taxonomy general name', 'university-theme' ),
		'singular_name' => _x( 'Program Type', 'taxonomy singular name', 'university-theme' ),
		'all_items'     => __( 'All Program Types', 'university-theme' ),
		'edit_item'     => __( 'Edit Program Type', 'university-theme' ),
		'add_new_item'  => __( 'Add New Program Type', 'university-theme' ),
		'search_items'  => __( 'Search Program Types', 'university-theme' ),
	);

	register_taxonomy(
		'program-type',
		'program',
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'university_theme_register_program_type_taxonomy' );

/**
 * One-time setup when the theme is activated:
 * create the default program types and flush rewrite rules.
 */
function university_theme_activate() {
	// On this request, init may not have run our registrations yet.
	university_theme_register_program_cpt();
	university_theme_register_program_type_taxonomy();

	$default_terms = array(
		'undergraduate' => __( 'Undergraduate', 'university-theme' ),
		'postgraduate'  => __( 'Postgraduate', 'university-theme' ),
	);

	foreach ( $default_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term( $name, 'program-type', array( 'slug' => $slug ) );
		}
	}

	// Rebuild permalink rules so /programmes URLs work. Only here, never on init.
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'university_theme_activate' );
