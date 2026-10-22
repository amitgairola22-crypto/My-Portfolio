<?php
/**
 * One-time, admin-click-triggered migration: 9 of the 122 imported News
 * posts (migrate-2026-news-import.php) carried literal HTML-entity text
 * in post_title (e.g. "McDonald&#8217;s" instead of "McDonald's") rather
 * than the decoded character — a pre-existing defect in the local
 * archive the import was sourced from, confirmed against the live
 * cityofpalmsclassic.com REST API on 2026-10-22. It happens to render
 * correctly on the frontend today (browsers decode the raw entity in
 * unescaped HTML output), but the stored title data itself is wrong and
 * is fragile wherever the raw field gets escaped or re-encoded (REST
 * API, JSON-LD, etc). Same self-destruct pattern as the other one-time
 * migrations in this theme.
 *
 * Idempotent: looks the post up by slug, decodes its current title, and
 * only writes if the decoded value differs from what's stored.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_fix_2026_news_titles' );
	$url   = admin_url( 'admin-post.php?action=cop_fix_2026_news_titles&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — decodes literal HTML-entity text (&amp;#8217; etc.) in 9 News post titles. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_fix_2026_news_titles', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_fix_2026_news_titles' ) ) {
		wp_die( 'Not authorized.' );
	}

	$slugs = array(
		'mcdonalds-all-american-rosters-released',
		'july-hoops-history-isaiah-austin',
		'2019-eybl-sessions-1-2-highlights',
		'mceacherns-sharife-cooper-wins-the-usa-today-all-usa-boys-basketball-player-of-the-year',
		'hoops-history-the-first-mcdonalds-all-american-stacey-poole-sr',
		'city-of-palms-classic-always-delivers-top-talent-espn-top-100-2018',
		'first-look-who-might-fill-the-field-of-the-2018-city-of-palms-classic',
		'city-of-palms-chicago-whitney-young-takes-down-lebron-james-alma-mater',
		'england-head-coach-pays-tribute-to-harlows-rising-basketball-star-josh-steel-after-usa-success',
	);

	$log = array();

	foreach ( $slugs as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post ) {
			$log[] = "\"$slug\": NOT FOUND, skipped";
			continue;
		}
		$old = $post->post_title;
		$new = html_entity_decode( $old, ENT_QUOTES, 'UTF-8' );
		if ( $old === $new ) {
			$log[] = "\"$slug\": already correct, skipped";
			continue;
		}
		wp_update_post( array( 'ID' => $post->ID, 'post_title' => $new ) );
		$log[] = "\"$slug\": fixed (\"$old\" -> \"$new\")";
	}

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-2026-fix-news-titles.php';";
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
		'<h1>City of Palms news title fix complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
