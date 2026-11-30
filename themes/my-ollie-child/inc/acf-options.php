<?php
defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', 'sfp_register_options_page' );
function sfp_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title' => 'Portfolio Settings',
		'menu_title' => 'Portfolio Settings',
		'menu_slug'  => 'sfp-settings',
		'capability' => 'manage_options',
		'redirect'   => false,
	) );
}
