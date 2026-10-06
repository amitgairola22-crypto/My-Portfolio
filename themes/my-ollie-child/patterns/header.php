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
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone    = function_exists( 'get_field' ) ? get_field( 'milestone', 'option' ) : '';
$cop_date_label   = function_exists( 'get_field' ) ? get_field( 'date_label', 'option' ) : '';
$cop_tickets_url  = function_exists( 'get_field' ) ? get_field( 'tickets_url', 'option' ) : '';

$cop_tagline = trim( implode( ' · ', array_filter( array(
	$cop_milestone ?: '50 Years',
	$cop_date_label ?: 'Dec 18–23, 2026',
	'Fort Myers',
) ) ) );

$cop_tickets_href = $cop_tickets_url ?: home_url( '/tickets/' );
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"cop-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0px"}},"border":{"bottom":{"color":"var:preset|color|border-dark","width":"1px"},"top":[],"right":[],"left":[]}},"backgroundColor":"base","textColor":"main","layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull cop-header has-main-color has-base-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--border-dark);border-bottom-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)">

	<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
	<div class="wp-block-group alignwide">

		<!-- wp:group {"metadata":{"name":"Brand"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">

			<!-- wp:site-logo {"width":40,"shouldSyncIcon":false} /-->

			<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"center"}} -->
			<div class="wp-block-group">

				<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var:preset|font-family|display","fontWeight":"700","textTransform":"uppercase","lineHeight":"var:custom|line-height|none"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
				<p class="has-medium-font-size" style="margin-top:0;margin-bottom:0;font-family:var(--wp--preset--font-family--display);font-weight:700;line-height:var(--wp--custom--line-height--none);text-transform:uppercase">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none;color:inherit">City of Palms <span class="cop-wordmark__accent"><?php esc_html_e( 'Classic', 'my-ollie-child' ); ?></span></a>
				</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"cop-tagline","textColor":"secondary","fontSize":"x-small","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
				<p class="cop-tagline has-secondary-color has-text-color has-x-small-font-size" style="margin-top:0;margin-bottom:0"><?php echo esc_html( $cop_tagline ); ?></p>
				<!-- /wp:paragraph -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"metadata":{"name":"Actions"},"style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">

			<!-- wp:navigation {"openSubmenusOnClick":true,"overlayMenu":"mobile","icon":"menu","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"fontSize":"small"} -->
				<!-- wp:navigation-submenu {"label":"Schedule","type":"custom","url":"#"} -->
					<!-- wp:navigation-link {"label":"Brackets","type":"custom","url":"/bracket/"} /-->
					<!-- wp:navigation-link {"label":"Scores & Stats","type":"custom","url":"/scores/"} /-->
					<!-- wp:navigation-link {"label":"Past Results","type":"custom","url":"/year/2025/"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-link {"label":"Teams","type":"custom","url":"/teams/"} /-->
				<!-- wp:navigation-submenu {"label":"Recruits","type":"custom","url":"#"} -->
					<!-- wp:navigation-link {"label":"Commitments","type":"custom","url":"/recruits/commitments/"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-link {"label":"Visit","type":"custom","url":"/visit/"} /-->
				<!-- wp:navigation-link {"label":"News","type":"custom","url":"/news/"} /-->
				<!-- wp:navigation-submenu {"label":"About","type":"custom","url":"/about/"} -->
					<!-- wp:navigation-link {"label":"History","type":"custom","url":"/about/"} /-->
					<!-- wp:navigation-link {"label":"Alumni & Legacy","type":"custom","url":"/alumni/"} /-->
				<!-- /wp:navigation-submenu -->
			<!-- /wp:navigation -->

			<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"","width":100,"widthUnit":"%","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true} /-->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"0"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-cop-gold"} -->
				<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $cop_tickets_href ); ?>"><?php esc_html_e( 'Tickets', 'my-ollie-child' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
