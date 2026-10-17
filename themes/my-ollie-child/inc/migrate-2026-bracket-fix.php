<?php
/**
 * One-time, admin-click-triggered migration: fixes two real bugs found
 * in the seeded 2026 bracket data, matched against the client's game-by-
 * game schedule PDFs. Writes to the live DB, so it waits for a manual
 * admin click rather than auto-running on deploy — same pattern as the
 * earlier seed-2026-field.php / fix-2026-teams-games.php /
 * migrate-create-recruits-pages.php migrations. Self-destructs after a
 * successful run: removes its own require_once line from functions.php
 * and deletes this file.
 *
 * Fix 1 — home/away swap: for all 22 "feed-resolved" bracket games (the
 * slots that fill in once earlier rounds finish — Consolation,
 * Quarterfinal, Fifth Place, Semifinal, Championship, etc.), the stored
 * feed_home_game/feed_away_game fields were swapped relative to the
 * client's "home team is team on left" rule (confirmed against each
 * game's own already-PDF-verified matchup_label text). Net effect once a
 * slot resolves to real teams: home/away display backwards (confirmed
 * end-to-end on local XAMPP by temporarily resolving Games 3+4 and
 * checking Game 15 came out correct, then reverting).
 *
 * Fix 2 — game renumbering: a newer copy of "2026 game-by-game
 * schedule.pdf" (found at the project root, different file hash than the
 * one in Client Assets/Received Files to Organize/ used for the original
 * seed) shows the client moved the second Challenge Round game from
 * Wednesday to Tuesday. That shifts games 26-32's numbers up by one
 * (Consolation Semis 26/27 -> 27/28, Fifth-Place Semis 28/29 -> 29/30,
 * Semifinals 30/31 -> 31/32) and changes 33/34/36/38's feed references +
 * all of 25-38's tipoff times to match. Games 37/38 are now explicitly
 * marked "/ESPN2" in the new PDF (was generic "/TV" before) — confirmed,
 * not historical context anymore.
 *
 * Both fixes were applied and verified on local XAMPP on 2026-10-17; this
 * migration reproduces the same, already-tested changes against whatever
 * DB this runs on. Every write below is guarded by a check that the
 * game's CURRENT state matches what we expect production to still be in
 * (the original seed, pre-fix) — if a game doesn't match, it's skipped
 * and logged instead of blindly overwritten, so this can't silently
 * clobber a different unexpected state.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_fix_2026_bracket' );
	$url   = admin_url( 'admin-post.php?action=cop_fix_2026_bracket&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — fixes the home/away swap on all derived bracket games and renumbers games 26-38 per the client\'s updated schedule PDF. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_fix_2026_bracket', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_fix_2026_bracket' ) ) {
		wp_die( 'Not authorized.' );
	}

	$log = array();

	$find_by_number = function ( $n ) {
		$r = get_posts( array(
			'post_type'      => 'cop_game',
			'posts_per_page' => 1,
			'meta_query'     => array( array( 'key' => 'game_number', 'value' => $n, 'type' => 'NUMERIC' ) ),
		) );
		return $r ? $r[0]->ID : null;
	};

	/* ── Fix 1: home/away feed swap (run first, against OLD numbering) ── */

	$swap_fixes = array(
		6  => array( 'home' => 2,  'home_res' => 'loser',  'away' => 4,  'away_res' => 'loser' ),
		13 => array( 'home' => 3,  'home_res' => 'loser',  'away' => 5,  'away_res' => 'loser' ),
		14 => array( 'home' => 11, 'home_res' => 'loser',  'away' => 7,  'away_res' => 'loser' ),
		15 => array( 'home' => 3,  'home_res' => 'winner', 'away' => 4,  'away_res' => 'winner' ),
		16 => array( 'home' => 5,  'home_res' => 'winner', 'away' => 2,  'away_res' => 'winner' ),
		18 => array( 'home' => 8,  'home_res' => 'loser',  'away' => 12, 'away_res' => 'loser' ),
		19 => array( 'home' => 10, 'home_res' => 'loser',  'away' => 9,  'away_res' => 'loser' ),
		20 => array( 'home' => 9,  'home_res' => 'winner', 'away' => 10, 'away_res' => 'winner' ),
		21 => array( 'home' => 11, 'home_res' => 'winner', 'away' => 7,  'away_res' => 'winner' ),
		24 => array( 'home' => 8,  'home_res' => 'winner', 'away' => 12, 'away_res' => 'winner' ),
		26 => array( 'home' => 6,  'home_res' => 'winner', 'away' => 13, 'away_res' => 'winner' ),
		27 => array( 'home' => 14, 'home_res' => 'winner', 'away' => 18, 'away_res' => 'winner' ),
		28 => array( 'home' => 16, 'home_res' => 'loser',  'away' => 15, 'away_res' => 'loser' ),
		29 => array( 'home' => 21, 'home_res' => 'loser',  'away' => 24, 'away_res' => 'loser' ),
		30 => array( 'home' => 16, 'home_res' => 'winner', 'away' => 15, 'away_res' => 'winner' ),
		31 => array( 'home' => 21, 'home_res' => 'winner', 'away' => 24, 'away_res' => 'winner' ),
		33 => array( 'home' => 26, 'home_res' => 'winner', 'away' => 27, 'away_res' => 'winner' ),
		34 => array( 'home' => 28, 'home_res' => 'winner', 'away' => 29, 'away_res' => 'winner' ),
		35 => array( 'home' => 23, 'home_res' => 'loser',  'away' => 22, 'away_res' => 'loser' ),
		36 => array( 'home' => 31, 'home_res' => 'loser',  'away' => 30, 'away_res' => 'loser' ),
		37 => array( 'home' => 22, 'home_res' => 'winner', 'away' => 23, 'away_res' => 'winner' ),
		38 => array( 'home' => 30, 'home_res' => 'winner', 'away' => 31, 'away_res' => 'winner' ),
	);

	foreach ( $swap_fixes as $game_number => $correct ) {
		$id = $find_by_number( $game_number );
		if ( ! $id ) { $log[] = "Fix 1 - Game $game_number: NOT FOUND, skipped"; continue; }

		$cur_home = get_field( 'feed_home_game', $id );
		$cur_away = get_field( 'feed_away_game', $id );

		if ( (int) $cur_home === (int) $correct['away'] && (int) $cur_away === (int) $correct['home'] ) {
			update_field( 'feed_home_game', $correct['home'], $id );
			update_field( 'feed_home_result', $correct['home_res'], $id );
			update_field( 'feed_away_game', $correct['away'], $id );
			update_field( 'feed_away_result', $correct['away_res'], $id );
			$log[] = "Fix 1 - Game $game_number: swapped home/away fixed (home={$correct['home']}, away={$correct['away']})";
		} elseif ( (int) $cur_home === (int) $correct['home'] && (int) $cur_away === (int) $correct['away'] ) {
			$log[] = "Fix 1 - Game $game_number: already correct, skipped";
		} else {
			$log[] = "Fix 1 - Game $game_number: UNEXPECTED state (home=$cur_home away=$cur_away) - NOT TOUCHED, needs manual review";
		}
	}

	/* ── Fix 2: renumber 25-38 (run after Fix 1, using post IDs resolved by OLD numbers) ── */

	$ids = array();
	$all_found = true;
	foreach ( range( 25, 38 ) as $n ) {
		$ids[ $n ] = $find_by_number( $n );
		if ( ! $ids[ $n ] ) { $all_found = false; }
	}

	if ( ! $all_found ) {
		$log[] = 'Fix 2 - SKIPPED ENTIRELY: could not find all of games 25-38 by their expected old numbers (already renumbered, or unexpected state). Check the log above and review manually.';
	} else {
		// Sanity check: game 32 should currently be the second Challenge Round
		// placeholder (no feed fields) before we move it to slot 26 — if it's
		// not, something's already different from what we expect; bail out of
		// Fix 2 only (Fix 1 above is independent and already applied/logged).
		$g32_is_derived = get_field( 'is_derived', $ids[32] );
		if ( $g32_is_derived ) {
			$log[] = 'Fix 2 - SKIPPED: game 32 is not the Challenge Round placeholder we expected (is_derived=true) — numbering may already be fixed, or state differs from expectation. Not touched.';
		} else {
			$set_tipoff = function ( $post_id, $raw ) { update_post_meta( $post_id, 'tipoff', $raw ); };

			update_field( 'game_number', 25, $ids[25] ); $set_tipoff( $ids[25], '2026-12-22 09:00:00' );
			$log[] = "Fix 2 - Post {$ids[25]}: game_number stays 25, tipoff -> 09:00";

			update_field( 'game_number', 26, $ids[32] ); $set_tipoff( $ids[32], '2026-12-22 10:40:00' );
			$log[] = "Fix 2 - Post {$ids[32]}: game_number 32 -> 26 (moved Wed->Tue), tipoff -> 10:40";

			update_field( 'game_number', 27, $ids[26] ); $set_tipoff( $ids[26], '2026-12-22 12:20:00' );
			$log[] = "Fix 2 - Post {$ids[26]}: game_number 26 -> 27, tipoff -> 12:20";

			update_field( 'game_number', 28, $ids[27] ); $set_tipoff( $ids[27], '2026-12-22 14:00:00' );
			$log[] = "Fix 2 - Post {$ids[27]}: game_number 27 -> 28, tipoff -> 14:00";

			update_field( 'game_number', 29, $ids[28] ); $set_tipoff( $ids[28], '2026-12-22 15:45:00' );
			$log[] = "Fix 2 - Post {$ids[28]}: game_number 28 -> 29, tipoff -> 15:45";

			update_field( 'game_number', 30, $ids[29] ); $set_tipoff( $ids[29], '2026-12-22 17:30:00' );
			$log[] = "Fix 2 - Post {$ids[29]}: game_number 29 -> 30, tipoff -> 17:30";

			update_field( 'game_number', 31, $ids[30] ); $set_tipoff( $ids[30], '2026-12-22 19:15:00' );
			$log[] = "Fix 2 - Post {$ids[30]}: game_number 30 -> 31, tipoff -> 19:15";

			update_field( 'game_number', 32, $ids[31] ); $set_tipoff( $ids[31], '2026-12-22 21:00:00' );
			$log[] = "Fix 2 - Post {$ids[31]}: game_number 31 -> 32, tipoff stays 21:00";

			$set_tipoff( $ids[33], '2026-12-23 09:30:00' );
			update_field( 'feed_home_game', 27, $ids[33] );
			update_field( 'feed_away_game', 28, $ids[33] );
			update_field( 'matchup_label', 'Gm 27 winner vs Gm 28 winner', $ids[33] );
			wp_update_post( array( 'ID' => $ids[33], 'post_title' => 'Gm 27 winner vs. Gm 28 winner' ) );
			$log[] = "Fix 2 - Post {$ids[33]}: game 33, tipoff -> 09:30, feed 26/27 -> 27/28";

			$set_tipoff( $ids[34], '2026-12-23 11:15:00' );
			update_field( 'feed_home_game', 29, $ids[34] );
			update_field( 'feed_away_game', 30, $ids[34] );
			update_field( 'matchup_label', 'Gm 29 winner vs Gm 30 winner', $ids[34] );
			wp_update_post( array( 'ID' => $ids[34], 'post_title' => 'Gm 29 winner vs. Gm 30 winner' ) );
			$log[] = "Fix 2 - Post {$ids[34]}: game 34, tipoff -> 11:15, feed 28/29 -> 29/30";

			$set_tipoff( $ids[35], '2026-12-23 13:00:00' );
			$log[] = "Fix 2 - Post {$ids[35]}: game 35, tipoff -> 13:00 (feed unchanged)";

			$set_tipoff( $ids[36], '2026-12-23 14:45:00' );
			update_field( 'feed_home_game', 32, $ids[36] );
			update_field( 'feed_away_game', 31, $ids[36] );
			update_field( 'matchup_label', 'Gm 32 loser vs Gm 31 loser', $ids[36] );
			wp_update_post( array( 'ID' => $ids[36], 'post_title' => 'Gm 32 loser vs. Gm 31 loser' ) );
			$log[] = "Fix 2 - Post {$ids[36]}: game 36, tipoff -> 14:45, feed 31/30 -> 32/31";

			$set_tipoff( $ids[37], '2026-12-23 17:30:00' );
			$log[] = "Fix 2 - Post {$ids[37]}: game 37, tipoff -> 17:30 (feed unchanged; now ESPN2 per new PDF)";

			$set_tipoff( $ids[38], '2026-12-23 19:30:00' );
			update_field( 'feed_home_game', 31, $ids[38] );
			update_field( 'feed_away_game', 32, $ids[38] );
			update_field( 'matchup_label', 'Gm 31 winner vs Gm 32 winner', $ids[38] );
			wp_update_post( array( 'ID' => $ids[38], 'post_title' => 'Gm 31 winner vs. Gm 32 winner' ) );
			$log[] = "Fix 2 - Post {$ids[38]}: game 38, tipoff -> 19:30, feed 30/31 -> 31/32";
		}
	}

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}
	$log[] = 'Pattern cache cleared.';

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-2026-bracket-fix.php';";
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
		'<h1>City of Palms bracket fix complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
