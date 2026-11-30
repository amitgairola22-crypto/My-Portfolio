<?php
/**
 * Title: Site Footer
 * Slug: sfp/footer
 * Description: Site footer — wordmark, nav columns, social links, legal bar.
 * Categories: footer
 * Keywords: footer, nav, links
 * Viewport Width: 1500
 * Block Types: core/template-part/footer
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$sfp_dev_name = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
$sfp_bio      = function_exists( 'get_field' ) ? ( get_field( 'footer_bio', 'option' ) ?: '' ) : '';
$sfp_bio      = $sfp_bio ?: 'PHP &amp; WordPress Developer at Digital Suntech. Building custom themes, plugins, REST APIs, and AI-powered automation workflows. Based in Chandigarh, India.';

$sfp_columns = array(
	array(
		'heading' => __( 'Work', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( 'Projects', 'my-ollie-child' ),   'href' => '/projects/' ),
			array( 'label' => __( 'Services', 'my-ollie-child' ),   'href' => '/services/' ),
			array( 'label' => __( 'Case Studies', 'my-ollie-child' ),'href' => '/projects/' ),
		),
	),
	array(
		'heading' => __( 'Learn', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( 'Articles', 'my-ollie-child' ),    'href' => '/articles/' ),
			array( 'label' => __( 'Resources', 'my-ollie-child' ),   'href' => '/resources/' ),
			array( 'label' => __( 'Stack', 'my-ollie-child' ),       'href' => '/about/#stack' ),
		),
	),
	array(
		'heading' => __( 'Connect', 'my-ollie-child' ),
		'links'   => array(
			array( 'label' => __( 'About', 'my-ollie-child' ),    'href' => '/about/' ),
			array( 'label' => __( 'Contact', 'my-ollie-child' ),  'href' => '/contact/' ),
			array( 'label' => __( 'LinkedIn', 'my-ollie-child' ), 'href' => 'https://in.linkedin.com/in/amit-gairola-10509035b' ),
			array( 'label' => __( 'GitHub', 'my-ollie-child' ),   'href' => 'https://github.com/amitgairola22-crypto' ),
		),
	),
);

$sfp_social = function_exists( 'get_field' ) ? ( get_field( 'social_links', 'option' ) ?: array() ) : array();
// Merge with defaults so the footer always has at least placeholder keys
$sfp_social_defaults = array(
	'github'   => '',
	'linkedin' => '',
	'twitter'  => '',
);
if ( is_array( $sfp_social ) ) {
	$sfp_social_merged = array_merge( $sfp_social_defaults, $sfp_social );
} else {
	$sfp_social_merged = $sfp_social_defaults;
}
?>
<!-- wp:html -->
<footer class="sfp-footer alignfull" data-theme="dark">

	<div class="sfp-footer-grid">
		<div class="sfp-footer-brand">
			<div class="sfp-footer-logo">
				<svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="36" height="36" rx="8" fill="#2563EB"/><text x="50%" y="50%" dy="0.36em" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="14" fill="white" letter-spacing="-0.5">AG</text></svg>
				<span class="sfp-footer-wordmark"><?php echo esc_html( $sfp_dev_name ); ?></span>
			</div>
			<p><?php echo esc_html( $sfp_bio ); ?></p>
		</div>

		<?php foreach ( $sfp_columns as $sfp_col ) : ?>
		<div class="sfp-footer-col">
			<div class="sfp-footer-col__heading"><?php echo esc_html( $sfp_col['heading'] ); ?></div>
			<div class="sfp-footer-col__links">
				<?php foreach ( $sfp_col['links'] as $sfp_link ) : ?>
					<a href="<?php echo esc_url( $sfp_link['href'] ); ?>"><?php echo esc_html( $sfp_link['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="sfp-footer-legal-wrap">
		<div class="sfp-footer-legal">
			<span class="sfp-footer-copyright"><?php echo esc_html( sprintf( __( '© %s %s. All rights reserved.', 'my-ollie-child' ), gmdate( 'Y' ), $sfp_dev_name ) ); ?></span>
			<span class="sfp-footer-social">
				<?php foreach ( $sfp_social_merged as $sfp_service => $sfp_url ) :
					if ( empty( $sfp_url ) ) continue;
					$sfp_icon_file = get_stylesheet_directory() . '/assets/icons/' . $sfp_service . '.svg';
					if ( ! file_exists( $sfp_icon_file ) ) continue;
					$sfp_svg = file_get_contents( $sfp_icon_file );
					$sfp_svg = preg_replace( '/<!--.*?-->/s', '', $sfp_svg );
					$sfp_svg = preg_replace( '/width="24"/', 'width="16"', $sfp_svg, 1 );
					$sfp_svg = preg_replace( '/height="24"/', 'height="16"', $sfp_svg, 1 );
					?>
					<a href="<?php echo esc_url( $sfp_url ); ?>" aria-label="<?php echo esc_attr( ucfirst( $sfp_service ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $sfp_svg; // phpcs:ignore ?></a>
				<?php endforeach; ?>
			</span>
		</div>
	</div>

</footer>
<!-- /wp:html -->
