<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package University_Theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'university-theme' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-header__top container">
			<div class="site-header__brand">
				<?php university_theme_logo(); ?>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'university-theme' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__bars" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'university-theme' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav><!-- #site-navigation -->

			<?php if ( get_theme_mod( 'university_theme_show_apply_button', true ) ) : ?>
				<button
					type="button"
					class="button button--primary site-header__apply"
					aria-haspopup="dialog"
					aria-controls="lead-form-modal"
					data-track="<?php echo program_track_attr( 'button', 'apply-now', 'header', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
				><?php esc_html_e( 'Apply Now', 'university-theme' ); ?></button>
			<?php endif; ?>
		</div>

		<div class="site-header__bar">
			<div class="container site-header__bar-inner">
				<?php
				wp_nav_menu(
					array(
						'theme_location'       => 'menu-utility',
						'container'            => 'nav',
						'container_aria_label' => __( 'Partner sites', 'university-theme' ),
						'menu_class'           => 'site-header__utility',
						'depth'                => 1,
						'fallback_cb'          => false,
					)
				);
				?>
			</div>
		</div>
	</header><!-- #masthead -->
