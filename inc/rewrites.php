<?php

/**
 * Frontend routing.
 *
 * and /programmes/{program}, term_link filter, slug collision guards,
 * rewrite flush on theme activation and on program-type term changes.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;


function university_theme_add_rewrite_rules() {
	add_rewrite_rule( '^programmes/?$', 'index.php?post_type=program', 'top' );
	add_rewrite_rule( '^programmes/([^/]+)/?$', 'index.php?programme_slug=$matches[1]', 'top' );
}

add_action( 'init', 'university_theme_add_rewrite_rules' );

/**
 * Make WordPress keep our custom query var.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function university_theme_query_vars( $vars ) {
	$vars[] = 'programme_slug';
	return $vars;
}

add_filter( 'query_vars', 'university_theme_query_vars' );

/**
 * Turn /programmes/{slug} into the right query.
 *
 * @param array $query_vars Parsed query vars.
 * @return array
 */
function university_theme_resolve_programme_slug( $query_vars ) {
	$slug = $query_vars['programme_slug'];

	if ( empty( $slug ) ) {
		return $query_vars;
	}

	$slug = sanitize_title( $slug );
	unset( $query_vars['programme_slug'] );

	if ( term_exists( $slug, 'program-type' ) ) {
		$query_vars['program-type'] = $slug;
	} else {
		$query_vars['post_type'] = 'program';
		$query_vars['program']   = $slug;
		$query_vars['name']      = $slug;
	}

	return $query_vars;
}

add_filter( 'request', 'university_theme_resolve_programme_slug' );

/**
 * Program type links point to /programmes/{term}/.
 *
 * @param string  $url      Default term URL.
 * @param WP_Term $term     Term.
 * @param string  $taxonomy Taxonomy.
 * @return string
 */
function university_theme_program_type_link( $url, $term, $taxonomy ) {
	if ( 'program-type' !== $taxonomy ) {
		return $url;
	}

	return home_url( user_trailingslashit( 'programmes/' . $term->slug ) );
}
add_filter( 'term_link', 'university_theme_program_type_link', 10, 3 );

/**
 * Slugs a program may never use: program type slugs and reserved words.
 *
 * @return string[]
 */
function university_theme_reserved_programme_slugs() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	$terms = is_wp_error( $terms ) ? array() : $terms;

	return array_merge( $terms, array( 'page', 'feed' ) );
}

/**
 * Program slugs never match a program type slug: add -2, -3...
 *
 * @param string $slug      Proposed unique slug.
 * @param int    $post_id   Post ID.
 * @param string $status    Post status.
 * @param string $post_type Post type.
 * @return string
 */
function university_theme_unique_program_slug( $slug, $post_id, $status, $post_type ) {
	if ( 'program' !== $post_type ) {
		return $slug;
	}

	$reserved = university_theme_reserved_programme_slugs();
	$base     = $slug;
	$suffix   = 2;

	while ( in_array( $slug, $reserved, true ) ) {
		$slug = $base . '-' . $suffix;
		++$suffix;
	}

	return $slug;
}
add_filter( 'wp_unique_post_slug', 'university_theme_unique_program_slug', 10, 4 );

/**
 * Block new program types whose slug is already used by a program.
 *
 * @param string|WP_Error $term     Term name.
 * @param string          $taxonomy Taxonomy.
 * @param array           $args     Term args (may hold 'slug').
 * @return string|WP_Error
 */
function university_theme_block_colliding_term( $term, $taxonomy, $args = array() ) {
	if ( 'program-type' !== $taxonomy || is_wp_error( $term ) ) {
		return $term;
	}

	$slug = ! empty( $args['slug'] ) ? sanitize_title( $args['slug'] ) : sanitize_title( $term );

	if ( get_page_by_path( $slug, OBJECT, 'program' ) ) {
		return new WP_Error(
			'programme_slug_taken',
			__( 'A program already uses this slug. Choose a different slug for the program type.', 'university-theme' )
		);
	}

	return $term;
}
add_filter( 'pre_insert_term', 'university_theme_block_colliding_term', 10, 3 );

/**
 * Show every program on the archive pages, sorted by title.
 *
 * @param WP_Query $query Query.
 */
function university_theme_program_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'program' ) || $query->is_tax( 'program-type' ) ) {
		$query->set( 'posts_per_page', 100 );
		$query->set_error_handler( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}

add_action( 'pre_get_posts', 'university_theme_program_queries' );
