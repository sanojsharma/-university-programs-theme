<?php

/**
 * Frontend routing.
 *
 * and /programmes/{program}, term_link filter, slug collision guards,
 * rewrite flush on theme activation and on program-type term changes.
 *
 * @package University_Theme
 */

defined('ABSPATH') || exit;


function university_theme_add_rewrite_rules()
{
    add_rewrite_rule('^programmes/?$', 'index.php?post_type=program', 'top');
    add_rewrite_rule('^programmes/([^/]+)/?$', 'index.php?programme_slug=$matches[1]', 'top');
}

add_action('init', 'university_theme_add_rewrite_rules');

/**
 * Make WordPress keep our custom query var.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */

function university_theme_query_vars($vars)
{
    $vars[] = 'programme_slug';
    return $vars;
}

add_filter('query_vars', 'university_theme_query_vars');

/**
 * Turn /programmes/{slug} into the right query.
 * @param array $query_vars Parsed query vars.
 * @return array
 */

function university_theme_resolve_programme_slug($query_vars)
{
    $slug = $query_vars['programme_slug'];

    if (empty($slug)) {
        return $query_vars;
    }

    $slug = sanitize_title($slug);
    unset($query_vars['programme_slug']);

    if (term_exists($slug, 'program-type')) {
        $query_vars['program-type'] = $slug;
    } else {
        $query_vars['post_type'] = 'program';
        $query_vars['program']   = $slug;
        $query_vars['name']      = $slug;
    }

    return $query_vars;
}

add_filter('request', 'university_theme_resolve_programme_slug');
