<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'sfp_register_taxonomies' );
function sfp_register_taxonomies() {

	register_taxonomy( 'sfp_project_category', array( 'sfp_project', 'post' ), array(
		'label'        => 'Project Category',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'project-category' ),
	) );

	register_taxonomy( 'sfp_tech_category', array( 'sfp_tech' ), array(
		'label'        => 'Tech Category',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'tech-category' ),
	) );

	register_taxonomy( 'sfp_stack', array( 'sfp_project' ), array(
		'label'        => 'Tech Stack',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'stack' ),
	) );
}

add_action( 'admin_init', 'sfp_seed_terms' );
function sfp_seed_terms() {

	$project_categories = array(
		'web-development'    => 'Web Development',
		'headless-cms'       => 'Headless CMS',
		'ecommerce'          => 'E-Commerce',
		'mobile'             => 'Mobile',
		'open-source'        => 'Open Source',
	);
	foreach ( $project_categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'sfp_project_category' ) ) {
			wp_insert_term( $name, 'sfp_project_category', array( 'slug' => $slug ) );
		}
	}

	$tech_categories = array(
		'frontend'   => 'Frontend',
		'backend'    => 'Backend',
		'cms'        => 'CMS',
		'tooling'    => 'Tooling',
		'cloud'      => 'Cloud & DevOps',
	);
	foreach ( $tech_categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'sfp_tech_category' ) ) {
			wp_insert_term( $name, 'sfp_tech_category', array( 'slug' => $slug ) );
		}
	}
}
