<?php

/**
 * Template helpers.
 * page titles and other helpers used by the templates.
 *
 * @package University_Theme
 */

defined('ABSPATH') || exit;

/**
 * Program types in display order (Undergraduate first).
 *
 * @param bool $hide_empty Skip types without programs.
 * @return WP_Term[]
 */
function university_theme_get_program_types($hide_empty = true)
{
    $terms = get_terms(
        array(
            'taxonomy'   => 'program-type',
            'hide_empty' => $hide_empty,
            'orderby'    => 'term_id', // Default terms are created Undergraduate first.
            'order'      => 'ASC',
        )
    );

    return is_wp_error($terms) ? array() : $terms;
}

/**
 * The program type of a program (first one if several).
 *
 * @param int $post_id Program ID.
 * @return WP_Term|null
 */
function university_theme_get_program_type($post_id)
{
    $terms = get_the_terms($post_id, 'program-type');

    return ($terms && ! is_wp_error($terms)) ? $terms[0] : null;
}

/**
 * Programs of one type, sorted by title.
 *
 * @param WP_Term $term Program type.
 * @return WP_Query
 */
function university_theme_get_programs_by_type($term)
{
    return new WP_Query(
        array(
            'post_type'      => 'program',
            'posts_per_page' => 100,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'no_found_rows'  => true,
            'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Needed to group by type.
                array(
                    'taxonomy' => 'program-type',
                    'field'    => 'term_id',
                    'terms'    => $term->term_id,
                ),
            ),
        )
    );
}

/**
 * Contextual page titles for programme pages.
 *
 * @param array $parts Title parts.
 * @return array
 */
function university_theme_programme_titles($parts)
{
    if (is_post_type_archive('program')) {
        $parts['title'] = __('Programmes', 'university-theme');
    } elseif (is_tax('program-type')) {
        /* translators: %s: program type, e.g. Undergraduate. */
        $parts['title'] = sprintf(__('%s Programmes', 'university-theme'), single_term_title('', false));
    } elseif (is_singular('program')) {
        $type = university_theme_get_program_type(get_queried_object_id());
        if ($type) {
            $parts['title'] = get_the_title() . ' – ' . $type->name;
        }
    }

    return $parts;
}
add_filter('document_title_parts', 'university_theme_programme_titles');

/**
 * Breadcrumb trail for the current page.
 *
 * @return array[] Items with 'label' and 'url' (empty url = current page).
 */
function university_theme_get_breadcrumbs()
{
    $items = array(
        array(
            'label' => __('Home', 'university-theme'),
            'url'   => home_url('/'),
        ),
    );

    $archive = array(
        'label' => __('Programmes', 'university-theme'),
        'url'   => get_post_type_archive_link('program'),
    );

    if (is_post_type_archive('program')) {
        $archive['url'] = '';
        $items[]        = $archive;
    } elseif (is_tax('program-type')) {
        $items[] = $archive;
        $items[] = array(
            'label' => single_term_title('', false),
            'url'   => '',
        );
    } elseif (is_singular('program')) {
        $items[] = $archive;
        $type    = university_theme_get_program_type(get_queried_object_id());
        if ($type) {
            $items[] = array(
                'label' => $type->name,
                'url'   => get_term_link($type),
            );
        }
        $items[] = array(
            'label' => get_the_title(),
            'url'   => '',
        );
    }

    return $items;
}


/**
 * Print a program card. Usable on any page, no shortcode needed.
 *
 * @param int   $post_id Program ID.
 * @param array $args {
 *     Optional.
 *
 *     @type string $section Tracking section name. Default 'programme-listing'.
 *     @type string $heading Heading tag for the title: h2, h3 or h4. Default 'h3'.
 * }
 */
function program_card($post_id, $args = array())
{
    $args = wp_parse_args(
        $args,
        array(
            'section' => 'programme-listing',
            'heading' => 'h3',
        )
    );

    $args['post_id'] = absint($post_id);

    get_template_part('template-parts/program-card', null, $args);
}

/**
 * Other programs of the same type.
 *
 * @param int $post_id Current program ID.
 * @param int $limit   How many to return.
 * @return int[] Program IDs.
 */
function university_theme_get_related_programs($post_id, $limit = 3)
{
    $type = university_theme_get_program_type($post_id);

    if (! $type) {
        return array();
    }

    return get_posts(
        array(
            'post_type'      => 'program',
            'posts_per_page' => $limit,
            'post__not_in'   => array($post_id), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Small, fixed query.
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
            'no_found_rows'  => true,
            'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Same type only.
                array(
                    'taxonomy' => 'program-type',
                    'field'    => 'term_id',
                    'terms'    => $type->term_id,
                ),
            ),
        )
    );
}

/**
 * Apply URL for a program: its own meta, or the enquiry area as a fallback.
 *
 * @param int $post_id Program ID.
 * @return string
 */
function university_theme_get_apply_url($post_id)
{
    $url = get_post_meta($post_id, 'apply_url', true);

    return $url ? $url : get_permalink($post_id) . '#enquire';
}


/**
 * Heading for a programmes listing.
 *
 * @param string $type 'all' or a program type slug.
 * @return string
 */
function university_theme_programmes_heading($type)
{
    if ('all' === $type) {
        return __('Programmes', 'university-theme');
    }

    $term = get_term_by('slug', $type, 'program-type');
    return $term ? sprintf(__('%s Programmes', 'university-theme'), $term->name) : __('Programmes', 'university-theme');
}

/**
 * Print the programme cards for a listing and return how many were printed.
 *
 * 'all' prints one group per program type, each with an h2 heading.
 * A type slug prints a single grid. Used by the page templates and the
 * REST endpoint, so the markup is always the same.
 *
 * @param string $type 'all' or a program type slug.
 * @return int Number of programs printed.
 */
function university_theme_render_programmes($type = 'all')
{
    $count = 0;

    if ('all' === $type) {
        foreach (university_theme_get_program_types() as $term) {
            $programs = university_theme_get_programs_by_type($term)->posts;

            if (! $programs) {
                continue;
            }

            $count += count($programs);
?>
            <section class="programmes__group" aria-labelledby="type-<?php echo esc_attr($term->slug); ?>">
                <h2 id="type-<?php echo esc_attr($term->slug); ?>" class="programmes__group-title"><?php echo esc_html($term->name); ?></h2>
                <div class="program-grid">
                    <?php
                    foreach ($programs as $program) {
                        program_card($program->ID);
                    }
                    ?>
                </div>
            </section>
<?php
        }

        return $count;
    }

    $term = get_term_by('slug', $type, 'program-type');

    if (! $term) {
        return 0;
    }

    $programs = university_theme_get_programs_by_type($term)->posts;

    if ($programs) {
        echo '<div class="program-grid">';
        foreach ($programs as $program) {
            program_card($program->ID, array('heading' => 'h2'));
        }
        echo '</div>';
    }

    return count($programs);
}

/**
 * Print the site logo: Customizer logo if set, theme logo otherwise.
 */
function university_theme_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a class="site-logo" href="%1$s" rel="home"><img src="%2$s" width="781" height="321" alt="%3$s"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_template_directory_uri() . '/assets/images/logo-reverse.png' ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}
