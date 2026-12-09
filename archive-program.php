<?php
/**
 * /programmes: all programs, grouped by program type, with the filter.
 *
 * @package University_Theme
 */

get_header();
get_template_part( 'template-parts/programmes-page', null, array( 'type' => 'all' ) );
get_footer();