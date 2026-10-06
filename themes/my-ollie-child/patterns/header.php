<?php
/**
 * Title: Site Header
 * Slug: cop/header
 * Description: Primary site header — wordmark, tournament dates, nav, ticket CTA.
 * Categories: header
 * Keywords: header, nav, logo
 * Viewport Width: 1500
 * Block Types: core/template-part/header
 * Post Types: wp_template
 * Inserter: false
 *
 * Markup, copy and every size/spacing/color value below are taken verbatim
 * from the approved prototype's own component source — ui_kits/site-desktop/
 * SiteHeader.jsx, decompiled out of handoff/05-standalone/1 · Desktop Site
 * (open me).html — not eyeballed off a screenshot. Nav icons are Lucide
 * (ISC), the same icon set and version (0.469.0) the prototype uses; see
 * assets/icons/LICENSE.txt.
 */

defined( 'ABSPATH' ) || exit;

$cop_tickets_url = function_exists( 'get_field' ) ? get_field( 'tickets_url', 'option' ) : '';
$cop_tickets_href = $cop_tickets_url ?: home_url( '/tickets/' );
$cop_logo_src     = get_stylesheet_directory_uri() . '/assets/images/logo-crest-sponsored.webp';
$cop_icons        = get_stylesheet_directory_uri() . '/assets/icons';

$cop_ticket_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>';
$cop_search_svg = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"cop-header"} -->
<header class="wp-block-group alignfull cop-header" data-theme="dark">
	<div class="cop-bar">

		<a class="cop-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="cop-logo" src="<?php echo esc_url( $cop_logo_src ); ?>" alt="City of Palms Classic" height="80" />
			<span class="cop-wordmark">City of Palms<span class="cop-wordmark__accent"> Classic</span>
				<span class="cop-subline">50 years &middot; Dec 18&ndash;23, 2026 &middot; Fort Myers</span>
			</span>
		</a>

		<!-- wp:navigation {"openSubmenusOnClick":false,"overlayMenu":"mobile","icon":"menu","className":"cop-nav"} -->
			<!-- wp:navigation-submenu {"label":"Schedule","type":"custom","url":"/scores/"} -->
				<!-- wp:navigation-link {"label":"Brackets","type":"custom","url":"/bracket/"} /-->
				<!-- wp:navigation-link {"label":"Scores & Stats","type":"custom","url":"/scores/"} /-->
				<!-- wp:navigation-link {"label":"Past Results","type":"custom","url":"/year/2025/"} /-->
			<!-- /wp:navigation-submenu -->
			<!-- wp:navigation-link {"label":"Teams","type":"custom","url":"/teams/"} /-->
			<!-- wp:navigation-submenu {"label":"Recruits","type":"custom","url":"/recruits/"} -->
				<!-- wp:navigation-link {"label":"Commitments","type":"custom","url":"/recruits/commitments/"} /-->
			<!-- /wp:navigation-submenu -->
			<!-- wp:navigation-link {"label":"Visit","type":"custom","url":"/visit/"} /-->
			<!-- wp:navigation-link {"label":"News","type":"custom","url":"/news/"} /-->
			<!-- wp:navigation-submenu {"label":"About","type":"custom","url":"/about/"} -->
				<!-- wp:navigation-link {"label":"History","type":"custom","url":"/about/"} /-->
				<!-- wp:navigation-link {"label":"Where are they now","type":"custom","url":"/alumni/"} /-->
			<!-- /wp:navigation-submenu -->
		<!-- /wp:navigation -->

		<span class="cop-actions">
			<button type="button" class="cop-iconbtn" aria-label="Search"><?php echo $cop_search_svg; // phpcs:ignore -- static trusted SVG ?></button>
			<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_href ); ?>"><?php echo $cop_ticket_svg; // phpcs:ignore -- static trusted SVG ?><?php esc_html_e( 'Tickets', 'my-ollie-child' ); ?></a>
		</span>

	</div>
</header>
<!-- /wp:group -->
