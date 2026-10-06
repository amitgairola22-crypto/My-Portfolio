<?php
/**
 * The front page's only content block: picks the current homepage pattern
 * via cop_home_pattern_slug() (see inc/homepage-switch.php) and renders
 * it. Keeping this as a dynamic block — rather than a fixed wp:pattern
 * reference in templates/front-page.html — is what lets the homepage
 * actually change when the tournament phase changes.
 */

defined( 'ABSPATH' ) || exit;

$cop_slug = function_exists( 'cop_home_pattern_slug' ) ? cop_home_pattern_slug() : 'cop/home-preseason';

echo do_blocks( '<!-- wp:pattern {"slug":"' . esc_attr( $cop_slug ) . '"} /-->' ); // phpcs:ignore
