<?php
defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', 'cop_register_options_page' );
function cop_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title' => 'Site Settings',
		'menu_title' => 'COP Settings',
		'menu_slug'  => 'cop-settings',
		'capability' => 'manage_options',
		'redirect'   => false,
	) );
}
