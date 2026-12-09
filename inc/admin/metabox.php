<?php

/**
 * Program details metabox.
 *
 * src/admin/, admin asset enqueue, and the save handler
 * (nonce, capability check, validation, sanitization).
 *
 * @package University_Theme
 */

defined('ABSPATH') || exit;

function university_theme_add_program_metabox()
{
    add_meta_box(
        'university-theme-program-details',
        __('Program details', 'university-theme'),
        'university_theme_render_program_metabox',
        'program',
        'normal',
        'high'
    );

    add_action('add_meta_boxes_program', 'university_theme_add_program_metabox');
}

/**
 * Collect the saved meta in the shape React expects.
 *
 * @param int $post_id Program ID.
 * @return array
 */

function university_theme_get_program_details($post_id)
{
    $sections = get_post_meta($post_id, 'content_sections', true);
    $sections = is_array($sections) ? $sections : array();

    foreach ($sections as $i => $section) {
        $image_id = isset($section['image_id']) ? absint($section['image_id']) : 0;
        $sections[$i]['image_url'] = $image_id
            ? (string) wp_get_attachment_image_url($image_id, 'thumbnail')
            : '';
    }

    return array(
        'academic_year'    => (string) get_post_meta($post_id, 'academic_year', true),
        'duration'         => (string) get_post_meta($post_id, 'duration', true),
        'apply_url'        => (string) get_post_meta($post_id, 'apply_url', true),
        'content_sections' => $sections,
    );
}


/**
 * Render the metabox: React root + nonce.
 *
 * @param WP_Post $post Current program.
 */

function university_theme_render_program_metabox($post)
{
    wp_nonce_field('university_theme_save_program', 'university_theme_program_nonce');
?>
    <div
        id="program-details-root"
        class="program-details"
        data-initial="<?php echo esc_attr(wp_json_encode(university_theme_get_program_details($post->ID))); ?>">
        <p><?php esc_html_e('Loading program details…', 'university-theme'); ?></p>
    </div>
<?php
}
