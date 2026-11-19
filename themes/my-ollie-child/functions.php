<?php

require_once get_stylesheet_directory() . '/inc/post-types.php';
require_once get_stylesheet_directory() . '/inc/taxonomies.php';
require_once get_stylesheet_directory() . '/inc/acf-options.php';
require_once get_stylesheet_directory() . '/inc/block-styles.php';
require_once get_stylesheet_directory() . '/inc/template-tags.php';
require_once get_stylesheet_directory() . '/inc/blocks.php';
require_once get_stylesheet_directory() . '/inc/homepage-switch.php';
require_once get_stylesheet_directory() . '/inc/update-hotels-grid-2026.php';
require_once get_stylesheet_directory() . '/inc/update-directions-columns-2026.php';
require_once get_stylesheet_directory() . '/inc/migrate-sponsors-page-template.php';
require_once get_stylesheet_directory() . '/inc/tournament-admin.php';
require_once get_stylesheet_directory() . '/inc/rest-api.php';
require_once get_stylesheet_directory() . '/inc/inline-edit.php';
require_once get_stylesheet_directory() . '/inc/create-records-page.php';
require_once get_stylesheet_directory() . '/inc/meta-tags.php';

// Ollie's woocommerce compatibility calls get_all_registered() at init/999
// on every request — including admin — which executes every theme pattern PHP
// file via output buffering. In admin this serves no purpose and corrupts state
// that some plugin admin UIs (confirmed: Gravity Forms) depend on. Remove it
// for admin requests only; frontend pattern scanning is unaffected.
add_action( 'init', function () {
	if ( is_admin() ) {
		remove_action( 'init', 'Ollie\unregister_ollie_woocommerce_patterns', 999 );
	}
}, 1 );

// The imported 2015-2021 News archive (122 real posts from the client's
// old blog) has old social-media/video links scattered through it — any
// that are now dead or slow would otherwise let WordPress's oEmbed
// discovery hang the whole page render up to PHP's max_execution_time
// (confirmed: hit exactly this, a 120s fatal error, loading one such
// post locally on 2026-10-19). Capping the HTTP timeout here makes a
// dead embed fail fast instead.
add_filter( 'oembed_remote_get_args', function ( $args ) {
	$args['timeout'] = 5;
	return $args;
} );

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

	wp_enqueue_style(
		'cop-homepage',
		get_stylesheet_directory_uri() . '/assets/css/homepage.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/homepage.css' )
	);

	wp_enqueue_style(
		'cop-page-tickets',
		get_stylesheet_directory_uri() . '/assets/css/page-tickets.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-tickets.css' )
	);

	wp_enqueue_style(
		'cop-page-about',
		get_stylesheet_directory_uri() . '/assets/css/page-about.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-about.css' )
	);

	wp_enqueue_style(
		'cop-page-bracket',
		get_stylesheet_directory_uri() . '/assets/css/page-bracket.css',
		array( 'cop-tokens', 'cop-homepage' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-bracket.css' )
	);

	wp_enqueue_style(
		'cop-page-recruits',
		get_stylesheet_directory_uri() . '/assets/css/page-recruits.css',
		array( 'cop-tokens', 'cop-homepage' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-recruits.css' )
	);

	wp_enqueue_style(
		'cop-page-game',
		get_stylesheet_directory_uri() . '/assets/css/page-game.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-game.css' )
	);

	wp_enqueue_style(
		'cop-page-news',
		get_stylesheet_directory_uri() . '/assets/css/page-news.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-news.css' )
	);

	wp_enqueue_style(
		'cop-page-contact',
		get_stylesheet_directory_uri() . '/assets/css/page-contact.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-contact.css' )
	);

	wp_enqueue_style(
		'cop-page-board',
		get_stylesheet_directory_uri() . '/assets/css/page-board.css',
		array( 'cop-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-board.css' )
	);

	wp_enqueue_script(
		'cop-page-about',
		get_stylesheet_directory_uri() . '/assets/js/page-about.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/page-about.js' ),
		true
	);

	wp_enqueue_script(
		'cop-site-header',
		get_stylesheet_directory_uri() . '/assets/js/site-header.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/site-header.js' ),
		true
	);
}

add_action( 'after_setup_theme', 'cop_add_editor_tokens' );
function cop_add_editor_tokens() {
	add_editor_style( 'assets/css/tokens.css' );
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
