<?php
/**
 * Title: Site Footer
 * Slug: cop/footer
 * Description: Site footer — wordmark, venue address, nav columns, legal bar.
 * Categories: footer
 * Keywords: footer, nav, links
 * Viewport Width: 1500
 * Block Types: core/template-part/footer
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"cop-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0px"},"blockGap":"var:preset|spacing|x-large"},"elements":{"link":{"color":{"text":"var:preset|color|main"}}}},"backgroundColor":"base","textColor":"main","layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull cop-footer has-main-color has-base-background-color has-text-color has-background has-link-color" style="margin-top:0px;padding-top:var(--wp--preset--spacing--xx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xx-large);padding-left:var(--wp--preset--spacing--medium)">

	<!-- wp:columns {"metadata":{"name":"Footer Columns"},"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|x-large","left":"var:preset|spacing|x-large"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column {"width":"33%"} -->
		<div class="wp-block-column" style="flex-basis:33%">

			<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var:preset|font-family|display","fontWeight":"700","textTransform":"uppercase","lineHeight":"var:custom|line-height|none"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|small"}}},"fontSize":"base"} -->
			<p class="has-base-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--small);font-family:var(--wp--preset--font-family--display);font-weight:700;line-height:var(--wp--custom--line-height--none);text-transform:uppercase">City of Palms <span class="cop-wordmark__accent"><?php esc_html_e( 'Classic', 'my-ollie-child' ); ?></span></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><?php esc_html_e( 'Suncoast Credit Union Arena, Florida SouthWestern State College · Fort Myers, Florida. Presented by Classic Basketball Inc.', 'my-ollie-child' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:column -->

		<!-- wp:column {"metadata":{"name":"Nav Column"},"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:paragraph {"className":"cop-eyebrow","textColor":"primary","fontSize":"x-small","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"var(--ls-eyebrow)"}}} -->
			<p class="cop-eyebrow has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:var(--ls-eyebrow);text-transform:uppercase"><?php esc_html_e( 'Tournament', 'my-ollie-child' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"textColor":"secondary","fontSize":"small","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-secondary-color has-text-color has-small-font-size">
				<!-- wp:paragraph --><p><a href="/scores/"><?php esc_html_e( 'Schedule', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/scores/"><?php esc_html_e( 'Scores & Stats', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/bracket/"><?php esc_html_e( 'Brackets', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/year/2025/"><?php esc_html_e( 'Past Results', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"metadata":{"name":"Nav Column"},"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:paragraph {"className":"cop-eyebrow","textColor":"primary","fontSize":"x-small","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"var(--ls-eyebrow)"}}} -->
			<p class="cop-eyebrow has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:var(--ls-eyebrow);text-transform:uppercase"><?php esc_html_e( 'Teams', 'my-ollie-child' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"textColor":"secondary","fontSize":"small","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-secondary-color has-text-color has-small-font-size">
				<!-- wp:paragraph --><p><a href="/teams/"><?php esc_html_e( '2026 Teams', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/recruits/commitments/"><?php esc_html_e( 'Commitments', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/teams/"><?php esc_html_e( 'Rosters', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/alumni/"><?php esc_html_e( 'Records', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"metadata":{"name":"Nav Column"},"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:paragraph {"className":"cop-eyebrow","textColor":"primary","fontSize":"x-small","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"var(--ls-eyebrow)"}}} -->
			<p class="cop-eyebrow has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:var(--ls-eyebrow);text-transform:uppercase"><?php esc_html_e( 'About', 'my-ollie-child' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"textColor":"secondary","fontSize":"small","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-secondary-color has-text-color has-small-font-size">
				<!-- wp:paragraph --><p><a href="/about/"><?php esc_html_e( 'History', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/about/#sponsors"><?php esc_html_e( 'Sponsors', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/about/#media"><?php esc_html_e( 'Media Inquiries', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p><a href="/about/#volunteer"><?php esc_html_e( 'Volunteer', 'my-ollie-child' ); ?></a></p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","className":"is-style-separator-thin","backgroundColor":"border-dark"} -->
	<hr class="wp-block-separator alignwide has-text-color has-border-dark-color has-alpha-channel-opacity has-border-dark-background-color has-background is-style-separator-thin"/>
	<!-- /wp:separator -->

	<!-- wp:group {"metadata":{"name":"Footer Legal"},"align":"wide","className":"cop-footer-meta","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide cop-footer-meta">

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php echo esc_html( sprintf( __( '© %s City of Palms Classic. All rights reserved.', 'my-ollie-child' ), gmdate( 'Y' ) ) ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:social-links {"iconColor":"base","iconColorValue":"#171410","iconBackgroundColor":"main","iconBackgroundColorValue":"#ffffff","className":"is-style-default","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|small","left":"var:preset|spacing|small"}}},"layout":{"type":"flex","justifyContent":"right"}} -->
		<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
			<!-- wp:social-link {"url":"#","service":"facebook"} /-->
			<!-- wp:social-link {"url":"#","service":"instagram"} /-->
			<!-- wp:social-link {"url":"#","service":"twitter"} /-->
			<!-- wp:social-link {"url":"#","service":"youtube"} /-->
		</ul>
		<!-- /wp:social-links -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
