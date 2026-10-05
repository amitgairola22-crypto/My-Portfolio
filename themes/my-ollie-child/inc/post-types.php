<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'cop_register_post_types' );
function cop_register_post_types() {

	register_post_type( 'cop_team', array(
		'label'        => 'Teams',
		'labels'       => array(
			'singular_name' => 'Team',
			'add_new_item'  => 'Add New Team',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'teams' ),
		'supports'     => array( 'title', 'thumbnail', 'editor', 'revisions' ),
		'menu_icon'    => 'dashicons-groups',
	) );

	register_post_type( 'cop_game', array(
		'label'        => 'Games',
		'labels'       => array(
			'singular_name' => 'Game',
			'add_new_item'  => 'Add New Game',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'games' ),
		'supports'     => array( 'title', 'revisions' ),
		'menu_icon'    => 'dashicons-calendar-alt',
	) );

	register_post_type( 'cop_premiere_game', array(
		'label'        => 'Premiere Games',
		'labels'       => array(
			'singular_name' => 'Premiere Game',
			'add_new_item'  => 'Add New Premiere Game',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'premiere' ),
		'supports'     => array( 'title', 'revisions' ),
		'menu_icon'    => 'dashicons-star-filled',
	) );

	register_post_type( 'cop_player', array(
		'label'        => 'Players',
		'labels'       => array(
			'singular_name' => 'Player',
			'add_new_item'  => 'Add New Player',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'players' ),
		'supports'     => array( 'title', 'thumbnail', 'editor' ),
		'menu_icon'    => 'dashicons-businessperson',
	) );

	register_post_type( 'cop_sponsor', array(
		'label'        => 'Sponsors',
		'labels'       => array(
			'singular_name' => 'Sponsor',
			'add_new_item'  => 'Add New Sponsor',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'sponsors' ),
		'supports'     => array( 'title', 'thumbnail' ),
		'menu_icon'    => 'dashicons-megaphone',
	) );

	register_post_type( 'cop_partner', array(
		'label'        => 'Partners',
		'labels'       => array(
			'singular_name' => 'Partner',
			'add_new_item'  => 'Add New Partner',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'partners' ),
		'supports'     => array( 'title', 'thumbnail' ),
		'menu_icon'    => 'dashicons-admin-multisite',
	) );

	register_post_type( 'cop_alum', array(
		'label'        => 'Alumni',
		'labels'       => array(
			'singular_name' => 'Alum',
			'add_new_item'  => 'Add New Alum',
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'alumni' ),
		'supports'     => array( 'title', 'thumbnail' ),
		'menu_icon'    => 'dashicons-awards',
	) );
}
