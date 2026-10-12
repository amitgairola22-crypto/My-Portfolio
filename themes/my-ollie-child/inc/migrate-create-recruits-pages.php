<?php
/**
 * One-time, admin-click-triggered migration: creates the /recruits/,
 * /recruits/commitments/, and /watch/ pages (and wires their page
 * templates) on whichever WordPress install this runs on. Writes to the
 * live DB, so it deliberately waits for a manual admin click rather than
 * auto-running on deploy — same pattern as the earlier
 * seed-2026-field.php / fix-2026-teams-games.php migrations. Self-destructs
 * after a successful run: removes its own require_once line from
 * functions.php and deletes this file.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_create_recruits_pages' );
	$url   = admin_url( 'admin-post.php?action=cop_create_recruits_pages&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — creates the /recruits/, /recruits/commitments/, and /watch/ pages. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_create_recruits_pages', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_create_recruits_pages' ) ) {
		wp_die( 'Not authorized.' );
	}

	$log = array();

	$make_page = function ( $title, $slug, $template, $parent_id = 0 ) use ( &$log ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing && (int) $existing->post_parent === (int) $parent_id ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
			$log[] = "Exists, template set: $slug (ID {$existing->ID})";
			return $existing->ID;
		}

		$id = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_parent'  => $parent_id,
			'post_content' => '',
		) );

		if ( is_wp_error( $id ) ) {
			$log[] = "ERROR creating $slug: " . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, '_wp_page_template', $template );
		$log[] = "Created: $slug (ID $id), template=$template, parent=$parent_id";
		return $id;
	};

	$recruits_id = $make_page( 'Recruits', 'recruits', 'page-recruits', 0 );
	$make_page( 'Commitments', 'commitments', 'page-commitments', $recruits_id );
	$make_page( 'Watch', 'watch', 'page-watch', 0 );

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}
	$log[] = 'Pattern cache cleared.';

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-create-recruits-pages.php';";
	if ( false !== strpos( $contents, $needle ) ) {
		$contents = str_replace( "\n" . $needle, '', $contents );
		$contents = str_replace( $needle, '', $contents );
		file_put_contents( $functions_file, $contents );
		$log[] = 'Removed require_once from functions.php.';
	}
	$self = __FILE__;
	register_shutdown_function( function () use ( $self ) {
		@unlink( $self );
	} );

	// Self-destruct removes this file's own admin_notices hook before any
	// later page load fires, so a redirect-and-show-notice pattern never
	// actually displays anything — render the confirmation directly, now,
	// in this same request, instead.
	wp_die(
		'<h1>City of Palms migration complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
