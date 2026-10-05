<?php

add_action( 'wp_enqueue_scripts', 'my_ollie_child_enqueue_styles' );
function my_ollie_child_enqueue_styles() {
	wp_enqueue_style(
		'ollie-parent-style',
		get_template_directory_uri() . '/style.css'
	);

	wp_enqueue_style(
		'my-ollie-child-style',
		get_stylesheet_uri(),
		array( 'ollie-parent-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
