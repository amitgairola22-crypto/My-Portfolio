<?php
/**
 * One-time, admin-click-triggered migration: creates the "Year" parent
 * page and its "2025" child page (patterns/page-year-2025.php,
 * templates/page-year-2025.html), giving the long-dead /year/2025/
 * "Past Results" nav link (header.php, menu-mobile.php) somewhere to go.
 *
 * Two real WordPress routing quirks hit and fixed while building this
 * locally, both handled here so production doesn't rediscover them:
 * 1. wp_insert_post() refuses a purely-numeric page slug ("2025") and
 *    silently appends "-2" (ambiguity with `?page_id=`) — fixed by
 *    forcing post_name via $wpdb directly after insert.
 * 2. Even with the literal slug forced, WordPress's default page routing
 *    treats a purely-numeric trailing path segment as `?page=N`
 *    pagination of the parent page and 301-redirects away from it. Fixed
 *    separately in inc/taxonomies.php with an explicit top-priority
 *    rewrite rule pinned to this page's ID — this migration's job is
 *    only to create the pages themselves and clear caches so that rule
 *    (already in code, ships with this same deploy) finds the page.
 *
 * Also renamed the cop_year taxonomy's rewrite slug 'year' -> 'tournament-year'
 * in the same inc/taxonomies.php (ships as a plain code change, not part of
 * this migration) — it was colliding with this page's /year/ base and
 * 404'ing the whole thing before any of the above was even reachable.
 *
 * Writes to the live DB, so it waits for a manual admin click rather than
 * auto-running on deploy — same pattern as every earlier content
 * migration in this theme. Self-destructs after a successful run.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_create_year_2025_page' );
	$url   = admin_url( 'admin-post.php?action=cop_create_year_2025_page&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — creates the /year/2025/ "Past Results" page. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_create_year_2025_page', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_create_year_2025_page' ) ) {
		wp_die( 'Not authorized.' );
	}

	global $wpdb;
	$log = array();

	$make_page = function ( $title, $slug, $template, $parent_id ) use ( $wpdb, &$log ) {
		$existing = get_posts( array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_parent'    => $parent_id,
			'posts_per_page' => 1,
			'post_status'    => 'any',
		) );
		if ( $existing ) {
			$id = $existing[0]->ID;
			$log[] = "$title: already exists (ID $id)";
		} else {
			$id = wp_insert_post( array(
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_parent' => $parent_id,
			) );
			// wp_insert_post() auto-appends "-2" to a purely-numeric slug
			// (ambiguity with ?page_id=) — force the literal slug directly.
			if ( ctype_digit( (string) $slug ) ) {
				$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => $id ) );
				clean_post_cache( $id );
			}
			$log[] = "$title: created (ID $id)";
		}
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		return $id;
	};

	$year_id  = $make_page( 'Year', 'year', '', 0 );
	$y2025_id = $make_page( '2025', '2025', 'page-year-2025', $year_id );

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}
	$log[] = 'Pattern cache cleared.';

	// inc/taxonomies.php's own init-time closure registers the /year/2025/
	// rewrite rule by looking the page up — but 'init' already ran earlier
	// in *this* request, before the page existed, so that registration
	// missed it. Register it again explicitly, right here, before flushing,
	// so the persisted rewrite_rules option actually includes it (confirmed
	// by testing: without this, the page 301-redirects to /year/ instead of
	// rendering, even right after creation).
	add_rewrite_rule( '^year/2025/?$', 'index.php?page_id=' . $y2025_id, 'top' );
	delete_option( 'rewrite_rules' );
	flush_rewrite_rules();
	$log[] = 'Rewrite rules flushed (picks up the taxonomy slug rename and the new /year/2025/ rewrite rule).';

	$log[] = 'Final URL: ' . get_permalink( $y2025_id );

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/create-year-2025-page.php';";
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

	wp_die(
		'<h1>City of Palms Year/2025 page created</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
