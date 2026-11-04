<?php
/**
 * Title: Mobile Menu
 * Slug: cop/menu-mobile
 * Description: Off-canvas mobile nav content, used via the Navigation block's Ollie Menu Designer "Mobile Menu" setting (mobileMenuSlug).
 * Categories: ollie/menu
 * Keywords: menu, mobile, off-canvas
 * Block Types: core/template-part/menu
 * Post Types: wp_template
 * Inserter: false
 *
 * Replaces core's native off-canvas rendering (nested wp:navigation-submenu
 * content), which has a WordPress core Interactivity API bug: submenus
 * initialize already-expanded the instant the overlay opens, regardless of
 * the navigation block's openSubmenusOnClick setting — confirmed directly
 * (not assumed) by testing both contexts. Ollie Menu Designer's
 * mobileMenuSlug mechanism (see inc/blocks.php's sibling,
 * omd-mobile-menu-filter.php in the plugin) swaps in this template part's
 * content wholesale instead, so the three expandable groups below use
 * plain <details>/<summary> — closed by default, native click AND
 * keyboard (Enter/Space) support, zero custom JS, same links as the
 * desktop dropdowns in patterns/header.php.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:html -->
<div class="cop-mobile-nav">
	<a class="cop-mobile-nav__link" href="<?php echo esc_url( home_url( '/teams/' ) ); ?>"><?php esc_html_e( 'Teams', 'my-ollie-child' ); ?></a>

	<details class="cop-mobile-nav__group">
		<summary class="cop-mobile-nav__link"><?php esc_html_e( 'Schedule', 'my-ollie-child' ); ?><?php echo cop_icon( 'chevron-down', 16, 'cop-mobile-nav__chevron' ); ?></summary>
		<div class="cop-mobile-nav__sublist">
			<a href="<?php echo esc_url( home_url( '/bracket/' ) ); ?>"><?php esc_html_e( 'Brackets', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/scores/' ) ); ?>"><?php esc_html_e( 'Scores & Stats', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>"><?php esc_html_e( 'Past Results', 'my-ollie-child' ); ?></a>
		</div>
	</details>

	<details class="cop-mobile-nav__group">
		<summary class="cop-mobile-nav__link"><?php esc_html_e( 'Recruits', 'my-ollie-child' ); ?><?php echo cop_icon( 'chevron-down', 16, 'cop-mobile-nav__chevron' ); ?></summary>
		<div class="cop-mobile-nav__sublist">
			<a href="<?php echo esc_url( home_url( '/recruits/commitments/' ) ); ?>"><?php esc_html_e( 'Commitments', 'my-ollie-child' ); ?></a>
		</div>
	</details>

	<details class="cop-mobile-nav__group">
		<summary class="cop-mobile-nav__link"><?php esc_html_e( 'Visit', 'my-ollie-child' ); ?><?php echo cop_icon( 'chevron-down', 16, 'cop-mobile-nav__chevron' ); ?></summary>
		<div class="cop-mobile-nav__sublist">
			<a href="<?php echo esc_url( home_url( '/visit/hotels/' ) ); ?>"><?php esc_html_e( 'Hotels', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/visit/directions/' ) ); ?>"><?php esc_html_e( 'Directions', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/visit/coaches-scouts/' ) ); ?>"><?php esc_html_e( 'Coaches & Scouts', 'my-ollie-child' ); ?></a>
		</div>
	</details>

	<details class="cop-mobile-nav__group">
		<summary class="cop-mobile-nav__link"><?php esc_html_e( 'About', 'my-ollie-child' ); ?><?php echo cop_icon( 'chevron-down', 16, 'cop-mobile-nav__chevron' ); ?></summary>
		<div class="cop-mobile-nav__sublist">
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'History', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/#alumni' ) ); ?>"><?php esc_html_e( 'Where are they now', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/board-of-directors/' ) ); ?>"><?php esc_html_e( 'Board of Directors', 'my-ollie-child' ); ?></a>
		</div>
	</details>
</div>
<!-- /wp:html -->
