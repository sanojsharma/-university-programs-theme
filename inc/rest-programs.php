<?php

/**
 * Programs REST endpoints.
 * the Interactivity API filter.
 *
 * @package University_Theme
 */

defined('ABSPATH') || exit;

/**
 * GET /wp-json/programs/v1/list?type=all|{type-slug}
 *
 * Returns the rendered cards for the filter. Public and read-only:
 * it only exposes published programs that are already on the site.
 */
function university_theme_register_programmes_route()
{
    register_rest_route(
        'programs/v1',
        '/list',
        array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'university_theme_rest_list_programmes',
            'permission_callback' => '__return_true',
            'args'                => array(
                'type' => array(
                    'type'              => 'string',
                    'default'           => 'all',
                    'sanitize_callback' => 'sanitize_title',
                    'validate_callback' => 'university_theme_is_valid_programme_type',
                ),
            ),
        )
    );
}
add_action('rest_api_init', 'university_theme_register_programmes_route');

/**
 * Only 'all' or an existing program type slug is allowed.
 *
 * @param mixed $value Requested type.
 * @return bool
 */
function university_theme_is_valid_programme_type($value)
{
    $value = sanitize_title((string) $value);

    return 'all' === $value || (bool) term_exists($value, 'program-type');
}

/**
 * Build the filter response.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function university_theme_rest_list_programmes($request)
{
    $type = $request->get_param('type');

    ob_start();
    $count = university_theme_render_programmes($type);
    $html  = ob_get_clean();

    $heading = university_theme_programmes_heading($type);

    return rest_ensure_response(
        array(
            'type'          => $type,
            'count'         => $count,
            'heading'       => $heading,
            'documentTitle' => $heading . ' – ' . get_bloginfo('name'),
            'html'          => $html,
        )
    );
}
