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
