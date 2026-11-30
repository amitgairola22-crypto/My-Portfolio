<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'sfp_register_blocks' );
function sfp_register_blocks() {
	$blocks_dir = get_stylesheet_directory() . '/blocks';
	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}
	foreach ( glob( $blocks_dir . '/*', GLOB_ONLYDIR ) as $dir ) {
		if ( file_exists( $dir . '/block.json' ) ) {
			register_block_type( $dir );
		}
	}
}
