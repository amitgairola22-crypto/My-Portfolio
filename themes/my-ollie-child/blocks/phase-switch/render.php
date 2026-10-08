<?php
/**
 * The front page's only content block: picks the current homepage pattern
 * via cop_home_pattern_slug() (see inc/homepage-switch.php) and renders it.
 *
 * Rather than relying on wp:pattern (which can silently fail in some WP
 * versions), we directly include the PHP pattern file and pass its output
 * through do_blocks(). This is the same mechanism that makes all other
 * PHP patterns in this theme work reliably.
 */

defined( 'ABSPATH' ) || exit;

$cop_slug = function_exists( 'cop_home_pattern_slug' ) ? cop_home_pattern_slug() : 'cop/home-preseason';

// Convert 'cop/home-preseason' → 'home-preseason.php'
$file_name = str_replace( 'cop/', '', $cop_slug ) . '.php';
$file_path = get_stylesheet_directory() . '/patterns/' . $file_name;

if ( file_exists( $file_path ) ) {
	ob_start();
	include $file_path;
	$content = ob_get_clean();
	echo do_blocks( $content ); // phpcs:ignore
} else {
	// Fallback: try wp:pattern (may or may not work in this WP version)
	echo do_blocks( '<!-- wp:pattern {"slug":"' . esc_attr( $cop_slug ) . '"} /-->' ); // phpcs:ignore
}
