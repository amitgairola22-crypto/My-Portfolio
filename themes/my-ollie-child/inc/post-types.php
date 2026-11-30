<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'sfp_register_post_types' );
function sfp_register_post_types() {

	register_post_type( 'sfp_project', array(
		'label'        => 'Projects',
		'labels'       => array(
			'singular_name' => 'Project',
			'add_new_item'  => 'Add New Project',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'projects' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
		'menu_icon'    => 'dashicons-portfolio',
	) );

	register_post_type( 'sfp_tech', array(
		'label'        => 'Technologies',
		'labels'       => array(
			'singular_name' => 'Technology',
			'add_new_item'  => 'Add New Technology',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'technologies' ),
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'menu_icon'    => 'dashicons-code-standards',
	) );

	register_post_type( 'sfp_testimonial', array(
		'label'        => 'Testimonials',
		'labels'       => array(
			'singular_name' => 'Testimonial',
			'add_new_item'  => 'Add New Testimonial',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'testimonials' ),
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'    => 'dashicons-format-quote',
	) );

	register_post_type( 'sfp_service', array(
		'label'        => 'Services',
		'labels'       => array(
			'singular_name' => 'Service',
			'add_new_item'  => 'Add New Service',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'services' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'menu_icon'    => 'dashicons-admin-tools',
	) );
}
