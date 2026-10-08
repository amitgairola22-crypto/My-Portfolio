<?php
/**
 * One-time seed: populate derived-matchup fields on all 24 non-seeded games.
 *
 * 22 games are derived (participants resolved from earlier results).
 * 2 games (25, 32) are genuinely pending — "0-2 team TBA".
 *
 * Feed data sourced from game slugs using the confirmed "away vs home"
 * slug convention (same as game 17: Aubrey Rogers=away, Bishop Verot=home).
 * Idempotent — safe to re-run; always overwrites with the canonical values.
 *
 * Trigger: wp-admin/?cop_seed_derived=1 (admin only). Self-destructs.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_seed_derived'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorised.' );

	// game_number => array( away_game#, away_result, home_game#, home_result, label )
	$derived = array(
		6  => array( 2,  'loser',  4,  'loser',  'Gm 2 loser vs Gm 4 loser' ),
		13 => array( 3,  'loser',  5,  'loser',  'Gm 3 loser vs Gm 5 loser' ),
		14 => array( 11, 'loser',  7,  'loser',  'Gm 11 loser vs Gm 7 loser' ),
		15 => array( 3,  'winner', 4,  'winner', 'Gm 3 winner vs Gm 4 winner' ),
		16 => array( 5,  'winner', 2,  'winner', 'Gm 5 winner vs Gm 2 winner' ),
		18 => array( 8,  'loser',  12, 'loser',  'Gm 8 loser vs Gm 12 loser' ),
		19 => array( 10, 'loser',  9,  'loser',  'Gm 10 loser vs Gm 9 loser' ),
		20 => array( 9,  'winner', 10, 'winner', 'Gm 9 winner vs Gm 10 winner' ),
		21 => array( 11, 'winner', 7,  'winner', 'Gm 11 winner vs Gm 7 winner' ),
		24 => array( 8,  'winner', 12, 'winner', 'Gm 8 winner vs Gm 12 winner' ),
		26 => array( 6,  'winner', 13, 'winner', 'Gm 6 winner vs Gm 13 winner' ),
		27 => array( 14, 'winner', 18, 'winner', 'Gm 14 winner vs Gm 18 winner' ),
		28 => array( 16, 'loser',  15, 'loser',  'Gm 16 loser vs Gm 15 loser' ),
		29 => array( 21, 'loser',  24, 'loser',  'Gm 21 loser vs Gm 24 loser' ),
		30 => array( 16, 'winner', 15, 'winner', 'Gm 16 winner vs Gm 15 winner' ),
		31 => array( 21, 'winner', 24, 'winner', 'Gm 21 winner vs Gm 24 winner' ),
		33 => array( 26, 'winner', 27, 'winner', 'Gm 26 winner vs Gm 27 winner' ),
		34 => array( 28, 'winner', 29, 'winner', 'Gm 28 winner vs Gm 29 winner' ),
		35 => array( 23, 'loser',  22, 'loser',  'Gm 23 loser vs Gm 22 loser' ),
		36 => array( 31, 'loser',  30, 'loser',  'Gm 31 loser vs Gm 30 loser' ),
		37 => array( 22, 'winner', 23, 'winner', 'Gm 22 winner vs Gm 23 winner' ),
		38 => array( 30, 'winner', 31, 'winner', 'Gm 30 winner vs Gm 31 winner' ),
	);

	// Games 25 and 32 are genuinely pending — no feed, just a label.
	$pending = array( 25, 32 );

	$log = array();

	// Helper: find a game post by game_number.
	$find = function ( $n ) {
		$r = get_posts( array(
			'post_type'      => 'cop_game',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'meta_query'     => array( array(
				'key'   => 'game_number',
				'value' => (int) $n,
				'type'  => 'NUMERIC',
			) ),
		) );
		return $r ? $r[0] : null;
	};

	foreach ( $derived as $gn => $data ) {
		list( $away_gn, $away_res, $home_gn, $home_res, $label ) = $data;
		$game = $find( $gn );
		if ( ! $game ) {
			$log[] = "MISSING: game #{$gn} not found";
			continue;
		}
		update_field( 'is_derived',        1,        $game->ID );
		update_field( 'feed_away_game',    $away_gn, $game->ID );
		update_field( 'feed_away_result',  $away_res, $game->ID );
		update_field( 'feed_home_game',    $home_gn, $game->ID );
		update_field( 'feed_home_result',  $home_res, $game->ID );
		update_field( 'matchup_label',     $label,   $game->ID );
		$log[] = "OK: game #{$gn} (post {$game->ID}) — {$label}";
	}

	foreach ( $pending as $gn ) {
		$game = $find( $gn );
		if ( ! $game ) {
			$log[] = "MISSING: game #{$gn} not found";
			continue;
		}
		update_field( 'status',         'pending',      $game->ID );
		update_field( 'matchup_label',  '0-2 team TBA', $game->ID );
		$log[] = "OK: game #{$gn} (post {$game->ID}) — pending, 0-2 team TBA";
	}

	// Self-destruct.
	$fp = get_stylesheet_directory() . '/functions.php';
	$fc = file_get_contents( $fp );
	$ln = "\nrequire_once get_stylesheet_directory() . '/inc/seed-derived-games.php';";
	file_put_contents( $fp, str_replace( $ln, '', $fc ) );
	unlink( __FILE__ );

	header( 'Content-Type: text/plain; charset=utf-8' );
	echo implode( "\n", $log ) . "\n\nDone. Script self-destructed.";
	exit;
} );
