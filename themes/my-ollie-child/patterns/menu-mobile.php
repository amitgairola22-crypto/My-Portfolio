<?php
/**
 * Title: Mobile Menu
 * Slug: sfp/menu-mobile
 * Description: Off-canvas mobile nav content.
 * Categories: hidden
 * Viewport Width: 390
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:html -->
<div class="sfp-mobile-nav">
	<a class="sfp-mobile-nav__link" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Work', 'my-ollie-child' ); ?></a>

	<a class="sfp-mobile-nav__link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'my-ollie-child' ); ?></a>

	<a class="sfp-mobile-nav__link" href="<?php echo esc_url( home_url( '/articles/' ) ); ?>"><?php esc_html_e( 'Articles', 'my-ollie-child' ); ?></a>

	<details class="sfp-mobile-nav__group">
		<summary class="sfp-mobile-nav__link"><?php esc_html_e( 'About', 'my-ollie-child' ); ?><?php echo sfp_icon( 'chevron-down', 16, 'sfp-mobile-nav__chevron' ); ?></summary>
		<div class="sfp-mobile-nav__sublist">
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Background', 'my-ollie-child' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/#stack' ) ); ?>"><?php esc_html_e( 'Stack', 'my-ollie-child' ); ?></a>
		</div>
	</details>

	<a class="sfp-mobile-nav__link sfp-mobile-nav__link--cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Hire me', 'my-ollie-child' ); ?></a>
</div>
<!-- /wp:html -->
