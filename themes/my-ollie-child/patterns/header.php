<?php
/**
 * Title: Site Header
 * Slug: sfp/header
 * Description: Primary site header — wordmark, nav links, contact CTA.
 * Categories: header
 * Keywords: header, nav, logo
 * Viewport Width: 1500
 * Block Types: core/template-part/header
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$sfp_cta_href    = home_url( '/contact/' );
$sfp_search_svg  = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
$sfp_dev_name    = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
$sfp_tagline_opt = function_exists( 'get_field' ) ? get_field( 'header_tagline', 'option' ) : '';
$sfp_tagline     = $sfp_tagline_opt ?: 'PHP&nbsp;&amp;&nbsp;WordPress&nbsp;Developer';

// Inline SVG logo mark — AG monogram for Amit Gairola
$sfp_logo_svg = '<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="36" height="36" rx="8" fill="#2563EB"/><text x="50%" y="50%" dy="0.36em" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="14" fill="white" letter-spacing="-0.5">AG</text></svg>';
?>
<!-- wp:html -->
<header class="sfp-header alignfull">
	<div class="sfp-bar">

		<a class="sfp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo $sfp_logo_svg; // phpcs:ignore -- static trusted SVG ?>
			<span class="sfp-wordmark">
				<span class="sfp-wordmark__title"><?php echo esc_html( $sfp_dev_name ); ?></span>
				<span class="sfp-subline"><?php echo wp_kses_post( $sfp_tagline ); ?></span>
			</span>
		</a>
<!-- /wp:html -->

		<!-- wp:navigation {"openSubmenusOnClick":false,"overlayMenu":"mobile","icon":"menu","className":"sfp-nav","mobileMenuSlug":"menu-mobile","mobileMenuBreakpointEnabled":true,"mobileMenuBreakpoint":1280} -->
			<!-- wp:navigation-link {"label":"Work","type":"custom","url":"/projects/"} /-->
			<!-- wp:navigation-link {"label":"Services","type":"custom","url":"/services/"} /-->
			<!-- wp:navigation-link {"label":"Articles","type":"custom","url":"/articles/"} /-->
			<!-- wp:navigation-link {"label":"About","type":"custom","url":"/about/"} /-->
		<!-- /wp:navigation -->

<!-- wp:html -->
		<span class="sfp-actions">
			<span class="sfp-search">
				<button type="button" class="sfp-iconbtn sfp-search__toggle" aria-label="Search" aria-haspopup="true" aria-expanded="false" aria-controls="sfp-search-panel"><?php echo $sfp_search_svg; // phpcs:ignore ?></button>
				<form class="sfp-search__panel" id="sfp-search-panel" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search" hidden>
					<input class="sfp-search__input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search…', 'my-ollie-child' ); ?>" aria-label="<?php esc_attr_e( 'Search the site', 'my-ollie-child' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
					<button type="submit" class="sfp-search__submit" aria-label="<?php esc_attr_e( 'Submit search', 'my-ollie-child' ); ?>"><?php echo $sfp_search_svg; // phpcs:ignore ?></button>
				</form>
			</span>
			<a class="sfp-btn-brand" href="<?php echo esc_url( $sfp_cta_href ); ?>"><?php esc_html_e( 'Hire me', 'my-ollie-child' ); ?></a>
		</span>

	</div>
</header>
<!-- /wp:html -->
