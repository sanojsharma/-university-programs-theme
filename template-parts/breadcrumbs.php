<?php

/**
 * Breadcrumbs.
 *
 * @package University_Theme
 */

$university_theme_crumbs = university_theme_get_breadcrumbs();

if (count($university_theme_crumbs) < 2) {
    return;
}
?>
<nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'university-theme'); ?>">
    <ol class="breadcrumbs__list">
        <?php foreach ($university_theme_crumbs as $university_theme_crumb) : ?>
            <li class="breadcrumbs__item">
                <?php if ($university_theme_crumb['url']) : ?>
                    <a
                        href="<?php echo esc_url($university_theme_crumb['url']); ?>"
                        data-track="<?php echo program_track_attr('link', $university_theme_crumb['label'], 'breadcrumb', 'componentBreadcrumb'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). 
                                    ?>"><?php echo esc_html($university_theme_crumb['label']); ?></a>
                <?php else : ?>
                    <span aria-current="page"><?php echo esc_html($university_theme_crumb['label']); ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>