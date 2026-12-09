<?php

/**
 * Click tracking.
 *
 * POST programs/v1/track REST route, payload validation and the
 * JSON Lines log writer (uploads/logs/).
 *
 * @package University_Theme
 */

defined('ABSPATH') || exit;

/** 
 * @param string $event     'link' or 'button'.
 * @param string $label     Short label, turned into a slug (e.g. 'apply-now').
 * @param string $section   Section name (e.g. 'programme-overview').
 * @param string $component UI component (e.g. 'componentLink').
 * @return string Escaped JSON, safe to print inside an HTML attribute.
 */
function program_track_attr($event, $label, $section, $component)
{
    $event = in_array($event, array('link', 'button'), true) ? $event : 'link';

    $payload = array(
        'type' => 'click',
        'event' => $event,
        $event => array(
            'label' => sanitize_title($label),
        ),
        'content_data' => array(
            'sectionName' => sanitize_text_field($section),
            'uiComponent' => sanitize_text_field($component),
        ),
    );

    return esc_attr(wp_json_encode($payload));
}
