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
 *
 * Markup, copy and every size/spacing/color value below are taken verbatim
 * from the approved prototype's own component source — ui_kits/site-desktop/
 * SiteHeader.jsx (SiteFooter is defined in the same file), decompiled out of
 * handoff/05-standalone/1 · Desktop Site (open me).html — not eyeballed off
 * a screenshot. The prototype's own footer links are all href="#" (it's a
 * single-bundle demo); below they point at the real destinations this build
 * already has — that's the one deliberate deviation, visual markup is exact.
 * Social icons are Lucide (ISC); see assets/icons/LICENSE.txt. Social URLs
 * (2026-10-22) are the real profiles, fetched directly from the client's
 * live site footer (cityofpalmsclassic.com/news/) — previously href="#"
 * placeholders since no real URLs existed anywhere in the handoff docs.
 */

defined( 'ABSPATH' ) || exit;

$cop_logo_src = get_stylesheet_directory_uri() . '/assets/images/logo-50th.webp';
$cop_location = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$cop_columns = array(
	array(
		'heading' => __( 'Tournament', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( 'Schedule', 'my-ollie-child' ), 'href' => '/bracket/' ),
			array( 'label' => __( 'Scores & Stats', 'my-ollie-child' ), 'href' => '/scores/' ),
			array( 'label' => __( 'Brackets', 'my-ollie-child' ), 'href' => '/bracket/' ),
			array( 'label' => __( 'Past results', 'my-ollie-child' ), 'href' => '/year/2025/' ),
		),
	),
	array(
		'heading' => __( 'Teams', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( '2026 teams', 'my-ollie-child' ), 'href' => '/teams/' ),
			array( 'label' => __( 'Commitments', 'my-ollie-child' ), 'href' => '/recruits/commitments/' ),
			array( 'label' => __( 'Rosters', 'my-ollie-child' ), 'href' => '/teams/' ),
			array( 'label' => __( 'Records', 'my-ollie-child' ), 'href' => '/about/#alumni' ),
		),
	),
	array(
		'heading' => __( 'About', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( 'History', 'my-ollie-child' ), 'href' => '/about/' ),
			array( 'label' => __( 'Sponsors', 'my-ollie-child' ), 'href' => '/sponsors/' ),
			array( 'label' => __( 'Media inquiries', 'my-ollie-child' ), 'href' => '/about/#media' ),
			array( 'label' => __( 'Volunteer', 'my-ollie-child' ), 'href' => '/volunteer-and-internship-opportunities/' ),
		),
	),
);

$cop_social = array(
	'facebook'  => 'https://www.facebook.com/cityofpalmsclassicbasketballtournament',
	'instagram' => 'https://www.instagram.com/cityofpalmsclassic/',
	'twitter'   => 'https://twitter.com/CityOfPalmsBKB',
	'youtube'   => 'https://www.youtube.com/user/cityofpalmsbkb/videos',
);
?>
<!-- Plain wp:html, not wp:group — see patterns/header.php for why (this
markup can't round-trip through a Group block's attributes, so a wp:group
wrapper gets flagged "invalid content" / Attempt Recovery in the editor,
and clicking that would regenerate-and-wipe this whole footer). No nested
dynamic blocks in here, so unlike the header this doesn't need splitting. -->
<!-- wp:html -->
<footer class="cop-footer alignfull" data-theme="dark">

	<div class="cop-footer-grid">
		<div class="cop-footer-brand">
			<img src="<?php echo esc_url( $cop_logo_src ); ?>" alt="City of Palms Classic" height="72" />
			<p><?php echo esc_html( sprintf(
				/* translators: %s: location label, e.g. "Fort Myers, Florida" */
				__( 'Suncoast Credit Union Arena, Florida SouthWestern State College · %s. Presented by Classic Basketball Inc.', 'my-ollie-child' ),
				$cop_location
			) ); ?></p>
		</div>

		<?php foreach ( $cop_columns as $cop_col ) : ?>
		<div class="cop-footer-col">
			<div class="cop-footer-col__heading"><?php echo esc_html( $cop_col['heading'] ); ?></div>
			<div class="cop-footer-col__links">
				<?php foreach ( $cop_col['links'] as $cop_link ) : ?>
					<a href="<?php echo esc_url( $cop_link['href'] ); ?>"><?php echo esc_html( $cop_link['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="cop-footer-legal-wrap">
		<div class="cop-footer-legal">
			<span class="cop-footer-copyright"><?php echo esc_html( sprintf( __( '© %s City of Palms Classic. All rights reserved.', 'my-ollie-child' ), gmdate( 'Y' ) ) ); ?></span>
			<span class="cop-footer-social">
				<?php foreach ( $cop_social as $cop_service => $cop_social_url ) :
					$cop_icon_file = get_stylesheet_directory() . '/assets/icons/' . $cop_service . '.svg';
					if ( ! file_exists( $cop_icon_file ) ) {
						continue;
					}
					$cop_svg = file_get_contents( $cop_icon_file );
					$cop_svg = preg_replace( '/<!--.*?-->/s', '', $cop_svg );
					$cop_svg = preg_replace( '/width="24"/', 'width="16"', $cop_svg, 1 );
					$cop_svg = preg_replace( '/height="24"/', 'height="16"', $cop_svg, 1 );
					?>
					<a href="<?php echo esc_url( $cop_social_url ); ?>" aria-label="<?php echo esc_attr( ucfirst( $cop_service ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $cop_svg; // phpcs:ignore -- static trusted SVG ?></a>
				<?php endforeach; ?>
			</span>
		</div>
	</div>

</footer>
<!-- /wp:html -->
