<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_diag_patterns'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorised.' );

	$registry = WP_Block_Patterns_Registry::get_instance();
	$all      = $registry->get_all_registered();

	$cop = array_filter( $all, fn( $p ) => str_starts_with( $p['name'], 'cop/' ) );

	header( 'Content-Type: text/plain; charset=utf-8' );
	echo "Registered COP patterns:\n";
	foreach ( $cop as $p ) {
		echo "  {$p['name']}\n";
	}

	// Try to render the tournament pattern
	echo "\n--- Rendering cop/home-tournament ---\n";
	$rendered = do_blocks( '<!-- wp:pattern {"slug":"cop/home-tournament"} /-->' );
	echo "Output length: " . strlen( $rendered ) . " chars\n";
	echo substr( $rendered, 0, 300 ) . "\n";

	exit;
} );
