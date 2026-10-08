<?php
/**
 * One-time seed: create the static WordPress pages that the custom page
 * templates attach to. Idempotent — skips any page whose slug already exists.
 *
 * Trigger: wp-admin/?cop_seed_pages=1 (admin only). Self-destructs.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_seed_pages'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorised.' );

	$pages = array(
		array( 'title' => 'Scores',          'slug' => 'scores',   'template' => 'page-scores'   ),
		array( 'title' => 'Bracket',         'slug' => 'bracket',  'template' => 'page-bracket'  ),
		array( 'title' => 'Tickets',         'slug' => 'tickets',  'template' => 'page-tickets'  ),
		array( 'title' => 'About',           'slug' => 'about',    'template' => 'page-about'    ),
		array( 'title' => 'Alumni & Legacy', 'slug' => 'alumni',   'template' => 'page-alumni'   ),
	);

	$log = array();
	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'], OBJECT, 'page' );
		if ( $existing ) {
			$log[] = "SKIP: /{$p['slug']}/ already exists (ID {$existing->ID})";
			continue;
		}
		$id = wp_insert_post( array(
			'post_title'  => $p['title'],
			'post_name'   => $p['slug'],
			'post_status' => 'publish',
			'post_type'   => 'page',
			'post_author' => 1,
		) );
		if ( is_wp_error( $id ) ) {
			$log[] = "ERROR: /{$p['slug']}/ — " . $id->get_error_message();
			continue;
		}
		// Assign the custom page template
		update_post_meta( $id, '_wp_page_template', $p['template'] );
		$log[] = "OK: /{$p['slug']}/ created (ID {$id}), template={$p['template']}";
	}

	// Self-destruct
	$fp = get_stylesheet_directory() . '/functions.php';
	$fc = file_get_contents( $fp );
	$ln = "\nrequire_once get_stylesheet_directory() . '/inc/seed-pages.php';";
	file_put_contents( $fp, str_replace( $ln, '', $fc ) );
	unlink( __FILE__ );

	header( 'Content-Type: text/plain; charset=utf-8' );
	echo implode( "\n", $log ) . "\n\nDone. Script self-destructed.";
	exit;
} );
