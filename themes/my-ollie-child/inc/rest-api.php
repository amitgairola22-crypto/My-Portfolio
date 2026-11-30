<?php
defined( 'ABSPATH' ) || exit;

/*
 * Public REST API endpoints (all read-only, no auth required):
 *   GET /wp-json/sfp/v1/projects        → all published projects
 *   GET /wp-json/sfp/v1/projects/<id>   → single project
 *   GET /wp-json/sfp/v1/stats           → portfolio summary stats
 *   GET /wp-json/sfp/v1/settings        → public site settings
 */

add_action( 'rest_api_init', 'sfp_rest_register_routes' );
function sfp_rest_register_routes() {

	register_rest_route( 'sfp/v1', '/projects', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sfp_rest_projects',
		'permission_callback' => '__return_true',
		'args'                => array(
			'category' => array( 'type' => 'string', 'default' => '' ),
			'stack'    => array( 'type' => 'string', 'default' => '' ),
			'featured' => array( 'type' => 'boolean', 'default' => false ),
		),
	) );

	register_rest_route( 'sfp/v1', '/projects/(?P<id>\d+)', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sfp_rest_single_project',
		'permission_callback' => '__return_true',
		'args'                => array(
			'id' => array( 'validate_callback' => function( $v ) { return is_numeric( $v ); } ),
		),
	) );

	register_rest_route( 'sfp/v1', '/stats', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sfp_rest_stats',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( 'sfp/v1', '/settings', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sfp_rest_settings',
		'permission_callback' => '__return_true',
	) );
}

function sfp_rest_projects( WP_REST_Request $request ): WP_REST_Response {
	$tax_query = array();

	if ( $request['category'] ) {
		$tax_query[] = array(
			'taxonomy' => 'sfp_project_category',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $request['category'] ),
		);
	}
	if ( $request['stack'] ) {
		$tax_query[] = array(
			'taxonomy' => 'sfp_stack',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $request['stack'] ),
		);
	}

	$meta_query = array();
	if ( $request['featured'] ) {
		$meta_query[] = array(
			'key'   => 'featured',
			'value' => '1',
		);
	}

	$posts = get_posts( array(
		'post_type'      => 'sfp_project',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'tax_query'      => $tax_query ?: array(),
		'meta_query'     => $meta_query ?: array(),
	) );

	$projects = array_map( 'sfp_format_project', $posts );

	return new WP_REST_Response( array(
		'total'    => count( $projects ),
		'projects' => $projects,
	), 200 );
}

function sfp_rest_single_project( WP_REST_Request $request ): WP_REST_Response {
	$id   = (int) $request['id'];
	$post = get_post( $id );

	if ( ! $post || $post->post_type !== 'sfp_project' || $post->post_status !== 'publish' ) {
		return new WP_REST_Response( array( 'message' => 'Not found' ), 404 );
	}

	return new WP_REST_Response( sfp_format_project( $post, true ), 200 );
}

function sfp_format_project( WP_Post $post, bool $full = false ): array {
	$id  = $post->ID;
	$out = array(
		'id'          => $id,
		'slug'        => $post->post_name,
		'title'       => get_the_title( $id ),
		'excerpt'     => get_the_excerpt( $post ),
		'url'         => get_permalink( $id ),
		'featured'    => (bool) get_field( 'featured', $id ),
		'live_url'    => get_field( 'live_url', $id ) ?: '',
		'repo_url'    => get_field( 'repo_url', $id ) ?: '',
		'year'        => (int) ( get_field( 'project_year', $id ) ?: gmdate( 'Y' ) ),
		'stack'       => wp_get_post_terms( $id, 'sfp_stack', array( 'fields' => 'names' ) ) ?: array(),
		'categories'  => wp_get_post_terms( $id, 'sfp_project_category', array( 'fields' => 'names' ) ) ?: array(),
		'thumbnail'   => '',
	);

	$thumb = get_post_thumbnail_id( $id );
	if ( $thumb ) {
		$img  = wp_get_attachment_image_src( $thumb, 'large' );
		if ( $img ) $out['thumbnail'] = $img[0];
	}

	if ( $full ) {
		$out['content'] = apply_filters( 'the_content', $post->post_content );
		$out['gallery'] = sfp_project_gallery( $id );
	}

	return $out;
}

function sfp_project_gallery( int $id ): array {
	$gallery = get_field( 'gallery', $id );
	if ( ! $gallery || ! is_array( $gallery ) ) return array();
	return array_map( function( $img ) {
		return array(
			'url' => is_array( $img ) ? ( $img['url'] ?? '' ) : (string) $img,
			'alt' => is_array( $img ) ? ( $img['alt'] ?? '' ) : '',
		);
	}, $gallery );
}

function sfp_rest_stats( WP_REST_Request $request ): WP_REST_Response {
	$project_count = wp_count_posts( 'sfp_project' )->publish ?? 0;
	$post_count    = wp_count_posts( 'post' )->publish ?? 0;
	$stack_count   = wp_count_terms( array( 'taxonomy' => 'sfp_stack' ) );

	return new WP_REST_Response( array(
		'projects'      => (int) $project_count,
		'articles'      => (int) $post_count,
		'technologies'  => is_wp_error( $stack_count ) ? 0 : (int) $stack_count,
	), 200 );
}

function sfp_rest_settings( WP_REST_Request $request ): WP_REST_Response {
	$name     = function_exists( 'get_field' ) ? get_field( 'developer_name', 'option' ) : '';
	$tagline  = function_exists( 'get_field' ) ? get_field( 'tagline', 'option' ) : '';
	$bio      = function_exists( 'get_field' ) ? get_field( 'bio', 'option' ) : '';
	$location = function_exists( 'get_field' ) ? get_field( 'location', 'option' ) : '';
	$email    = function_exists( 'get_field' ) ? get_field( 'contact_email', 'option' ) : '';
	$social   = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();

	return new WP_REST_Response( array(
		'name'     => $name    ?: 'Developer Name',
		'tagline'  => $tagline ?: 'Build the web. Own the stack.',
		'bio'      => $bio     ?: '',
		'location' => $location ?: '',
		'email'    => $email   ?: '',
		'social'   => is_array( $social ) ? $social : array(),
		'site_url' => home_url(),
	), 200 );
}
