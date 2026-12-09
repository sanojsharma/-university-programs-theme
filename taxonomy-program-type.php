<?php
/**
 * /programmes/{type}: programs of one type, with the filter.
 *
 * @package University_Theme
 */

get_header();
get_template_part( 'template-parts/programmes-page', null, array( 'type' => get_queried_object()->slug ) );
get_footer();