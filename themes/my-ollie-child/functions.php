<?php

require_once get_stylesheet_directory() . '/inc/post-types.php';
require_once get_stylesheet_directory() . '/inc/taxonomies.php';
require_once get_stylesheet_directory() . '/inc/acf-options.php';
require_once get_stylesheet_directory() . '/inc/block-styles.php';
require_once get_stylesheet_directory() . '/inc/template-tags.php';
require_once get_stylesheet_directory() . '/inc/blocks.php';
require_once get_stylesheet_directory() . '/inc/homepage-switch.php';
require_once get_stylesheet_directory() . '/inc/seed-sponsors-and-settings.php';

add_action( 'wp_enqueue_scripts', 'cop_enqueue_tokens', 5 );
function cop_enqueue_tokens() {
	wp_enqueue_style(
		'cop-tokens',
		get_stylesheet_directory_uri() . '/assets/css/tokens.css',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'cop-site-chrome',
		get_stylesheet_directory_uri() . '/assets/css/site-chrome.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/site-chrome.css' )
	);

	if ( is_front_page() ) {
		wp_enqueue_style(
			'cop-homepage',
			get_stylesheet_directory_uri() . '/assets/css/homepage.css',
			array( 'cop-tokens' ),
			filemtime( get_stylesheet_directory() . '/assets/css/homepage.css' )
		);
	}
}

add_action( 'after_setup_theme', 'cop_add_editor_tokens' );
function cop_add_editor_tokens() {
	add_editor_style( 'assets/css/tokens.css' );
	add_editor_style( 'assets/css/site-chrome.css' );
}

add_action( 'wp_enqueue_scripts', 'cop_enqueue_styles' );
function cop_enqueue_styles() {
	wp_enqueue_style(
		'ollie-parent-style',
		get_template_directory_uri() . '/style.css'
	);

	wp_enqueue_style(
		'my-ollie-child-style',
		get_stylesheet_uri(),
		array( 'ollie-parent-style', 'cop-tokens' ),
		wp_get_theme()->get( 'Version' )
	);
}
