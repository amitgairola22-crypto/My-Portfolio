<?php
/**
 * ONE-TIME migration: fills in short_name/is_local on the 28 already-seeded
 * 2026 teams, seeds the 24 remaining Classic-week games (14 already exist),
 * and seeds the Premiere (14 teams / 7 games).
 *
 * Source: handoff/03-prototype/desktop/field-2026.js and premiere-2026.js,
 * recovered from the approved prototype's own bundled source (see memory
 * "technique-decompile-prototype-bundles" / project_build_status.md) — the
 * same files template-map.md names as the intended seed source. Values
 * below are a straight transcription (JS -> PHP array), not re-derived.
 *
 * Safety: does nothing until an admin deliberately clicks the "Run" button
 * in the admin notice below (no auto-run on page load — this writes to the
 * live database). Guarded by the 'cop_seed_2026_field_done' option so it
 * can't double-run. On success it deletes itself: removes its own
 * require_once line from functions.php and unlinks this file. (On Windows/
 * XAMPP, unlinking a file PHP is mid-executing can fail silently — the
 * option-flag guard still prevents a re-run either way. Convesio is Linux,
 * where this works cleanly.)
 */

defined( 'ABSPATH' ) || exit;

// Existing cop_team post_name (seeded in Phase 2, from the two client PDFs)
// -> field-2026.js slug. Verified by hand against both the live DB and the
// prototype data — all 28 are the same real school on both sides, titles
// just differ in how they abbreviate (e.g. "St. Frances Academy" here vs.
// "Saint Frances Academy (Md.)" in the field file).
$cop_team_slug_map = array(
	'aubrey-rogers-hs'              => 'aubrey-rogers',
	'bartlett-hs'                   => 'bartlett',
	'bishop-verot-hs'               => 'bishop-verot',
	'boca-ciega-hs'                 => 'boca-ciega',
	'calvary-christian-hs'          => 'calvary',
	'cape-coral-hs'                 => 'cape-coral',
	'carter-hs'                     => 'carter',
	'coatesville-hs'                => 'coatesville',
	'columbus-hs'                   => 'columbus',
	'dynamic-prep'                  => 'dynamic-prep',
	'eagles-landing-christian-acad' => 'eagles-landing',
	'fleming-island-hs'             => 'fleming-island',
	'greensboro-day-school'         => 'greensboro-day',
	'img-academy'                   => 'img',
	'la-lumiere-school'             => 'la-lumiere',
	'lehigh-senior-hs'              => 'lehigh',
	'madison-ridgeland-academy'     => 'madison-ridgeland',
	'millennium-hs'                 => 'millennium',
	'montverde-academy'             => 'montverde',
	'palmetto-ridge-hs'             => 'palmetto-ridge',
	'prolific-prep'                 => 'prolific-prep',
	'providence-school'             => 'providence',
	'riviera-prep'                  => 'riviera-prep',
	'sarasota-hs'                   => 'sarasota',
	'southeastern-prep'             => 'southeastern-prep',
	'spire-academy'                 => 'spire',
	'st-frances-academy'            => 'st-frances',
	'thomas-jefferson-hs'           => 'thomas-jefferson',
);

$cop_field_teams = array(
	'bartlett' => array( 'short_name' => 'Bartlett', 'is_local' => false ),
	'calvary' => array( 'short_name' => 'Calvary', 'is_local' => false ),
	'carter' => array( 'short_name' => 'Carter', 'is_local' => false ),
	'columbus' => array( 'short_name' => 'Columbus', 'is_local' => false ),
	'fleming-island' => array( 'short_name' => 'Fleming Island', 'is_local' => false ),
	'greensboro-day' => array( 'short_name' => 'Greensboro Day', 'is_local' => false ),
	'img' => array( 'short_name' => 'IMG', 'is_local' => false ),
	'la-lumiere' => array( 'short_name' => 'La Lumiere', 'is_local' => false ),
	'lehigh' => array( 'short_name' => 'Lehigh', 'is_local' => true ),
	'millennium' => array( 'short_name' => 'Millennium', 'is_local' => false ),
	'montverde' => array( 'short_name' => 'Montverde', 'is_local' => false ),
	'providence' => array( 'short_name' => 'Providence', 'is_local' => false ),
	'riviera-prep' => array( 'short_name' => 'Riviera Prep', 'is_local' => false ),
	'sarasota' => array( 'short_name' => 'Sarasota', 'is_local' => false ),
	'st-frances' => array( 'short_name' => 'St. Frances', 'is_local' => false ),
	'thomas-jefferson' => array( 'short_name' => 'Thomas Jefferson', 'is_local' => false ),
	'dynamic-prep' => array( 'short_name' => 'Dynamic Prep', 'is_local' => false ),
	'prolific-prep' => array( 'short_name' => 'Prolific Prep', 'is_local' => false ),
	'southeastern-prep' => array( 'short_name' => 'Southeastern', 'is_local' => false ),
	'spire' => array( 'short_name' => 'SPIRE', 'is_local' => false ),
	'boca-ciega' => array( 'short_name' => 'Boca Ciega', 'is_local' => false ),
	'coatesville' => array( 'short_name' => 'Coatesville', 'is_local' => false ),
	'eagles-landing' => array( 'short_name' => 'Eagle\'s Landing', 'is_local' => false ),
	'madison-ridgeland' => array( 'short_name' => 'Madison-Ridgeland', 'is_local' => false ),
	'cape-coral' => array( 'short_name' => 'Cape Coral', 'is_local' => true ),
	'palmetto-ridge' => array( 'short_name' => 'Palmetto Ridge', 'is_local' => true ),
	'aubrey-rogers' => array( 'short_name' => 'Aubrey Rogers', 'is_local' => true ),
	'bishop-verot' => array( 'short_name' => 'Bishop Verot', 'is_local' => true ),
);

// All 38 games. The 14 that already exist (matched by home+away team pair)
// only get game_number + the cop_round term applied — their existing
// home/away/tipoff/status are left untouched. The other 24 are created.
$cop_field_games = array(
	1 => array('date'=>'2026-12-18','tipoff'=>'2026-12-18 13:30:00','series'=>'tipoff','round'=>'series-game','status'=>'scheduled','home'=>'cape-coral','away'=>'palmetto-ridge','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>'City of Palms Tipoff'),
	2 => array('date'=>'2026-12-18','tipoff'=>'2026-12-18 15:30:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'providence','away'=>'st-frances','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	3 => array('date'=>'2026-12-18','tipoff'=>'2026-12-18 17:15:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'calvary','away'=>'thomas-jefferson','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	4 => array('date'=>'2026-12-18','tipoff'=>'2026-12-18 19:00:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'lehigh','away'=>'greensboro-day','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	5 => array('date'=>'2026-12-18','tipoff'=>'2026-12-18 20:45:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'montverde','away'=>'fleming-island','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	6 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 10:30:00','series'=>'classic','round'=>'consolation','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>2,'result'=>'loser'),'feedAway'=>array('gm'=>4,'result'=>'loser'),'matchupLabel'=>'Gm 2 loser vs. Gm 4 loser','tv'=>false,'label'=>null),
	7 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 12:15:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'sarasota','away'=>'la-lumiere','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	8 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 14:00:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'bartlett','away'=>'riviera-prep','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	9 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 15:45:00','series'=>'sunshine','round'=>'series-game','status'=>'scheduled','home'=>'boca-ciega','away'=>'coatesville','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	10 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 17:30:00','series'=>'sunshine','round'=>'series-game','status'=>'scheduled','home'=>'eagles-landing','away'=>'madison-ridgeland','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	11 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 19:15:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'columbus','away'=>'millennium','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	12 => array('date'=>'2026-12-19','tipoff'=>'2026-12-19 21:00:00','series'=>'classic','round'=>'first-round','status'=>'scheduled','home'=>'img','away'=>'carter','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	13 => array('date'=>'2026-12-20','tipoff'=>'2026-12-20 11:00:00','series'=>'classic','round'=>'consolation','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>3,'result'=>'loser'),'feedAway'=>array('gm'=>5,'result'=>'loser'),'matchupLabel'=>'Gm 3 loser vs. Gm 5 loser','tv'=>false,'label'=>null),
	14 => array('date'=>'2026-12-20','tipoff'=>'2026-12-20 12:45:00','series'=>'classic','round'=>'consolation','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>11,'result'=>'loser'),'feedAway'=>array('gm'=>7,'result'=>'loser'),'matchupLabel'=>'Gm 11 loser vs. Gm 7 loser','tv'=>false,'label'=>null),
	15 => array('date'=>'2026-12-20','tipoff'=>'2026-12-20 14:30:00','series'=>'classic','round'=>'quarterfinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>3,'result'=>'winner'),'feedAway'=>array('gm'=>4,'result'=>'winner'),'matchupLabel'=>'Gm 3 winner vs. Gm 4 winner','tv'=>false,'label'=>null),
	16 => array('date'=>'2026-12-20','tipoff'=>'2026-12-20 16:15:00','series'=>'classic','round'=>'quarterfinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>5,'result'=>'winner'),'feedAway'=>array('gm'=>2,'result'=>'winner'),'matchupLabel'=>'Gm 5 winner vs. Gm 2 winner','tv'=>false,'label'=>null),
	17 => array('date'=>'2026-12-20','tipoff'=>'2026-12-20 20:20:00','series'=>'thimlar','round'=>'series-game','status'=>'scheduled','home'=>'bishop-verot','away'=>'aubrey-rogers','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>'Hugh Thimlar Tribute'),
	18 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 10:30:00','series'=>'classic','round'=>'consolation','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>8,'result'=>'loser'),'feedAway'=>array('gm'=>12,'result'=>'loser'),'matchupLabel'=>'Gm 8 loser vs. Gm 12 loser','tv'=>false,'label'=>null),
	19 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 12:10:00','series'=>'sunshine','round'=>'third-place','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>10,'result'=>'loser'),'feedAway'=>array('gm'=>9,'result'=>'loser'),'matchupLabel'=>'Gm 10 loser vs. Gm 9 loser','tv'=>false,'label'=>'Sunshine Series Third Place'),
	20 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 13:50:00','series'=>'sunshine','round'=>'championship','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>9,'result'=>'winner'),'feedAway'=>array('gm'=>10,'result'=>'winner'),'matchupLabel'=>'Gm 9 winner vs. Gm 10 winner','tv'=>false,'label'=>'Sunshine Series Championship'),
	21 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 15:30:00','series'=>'classic','round'=>'quarterfinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>11,'result'=>'winner'),'feedAway'=>array('gm'=>7,'result'=>'winner'),'matchupLabel'=>'Gm 11 winner vs. Gm 7 winner','tv'=>false,'label'=>null),
	22 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 17:15:00','series'=>'signature','round'=>'semifinal','status'=>'scheduled','home'=>'prolific-prep','away'=>'dynamic-prep','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	23 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 19:00:00','series'=>'signature','round'=>'semifinal','status'=>'scheduled','home'=>'southeastern-prep','away'=>'spire','feedHome'=>null,'feedAway'=>null,'matchupLabel'=>null,'tv'=>false,'label'=>null),
	24 => array('date'=>'2026-12-21','tipoff'=>'2026-12-21 20:45:00','series'=>'classic','round'=>'quarterfinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>8,'result'=>'winner'),'feedAway'=>array('gm'=>12,'result'=>'winner'),'matchupLabel'=>'Gm 8 winner vs. Gm 12 winner','tv'=>false,'label'=>null),
	25 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 10:00:00','series'=>'classic','round'=>'challenge','status'=>'pending','home'=>null,'away'=>null,'feedHome'=>null,'feedAway'=>null,'matchupLabel'=>'0-2 team TBA vs. 0-2 team TBA','tv'=>false,'label'=>null),
	26 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 11:40:00','series'=>'classic','round'=>'consolation-semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>6,'result'=>'winner'),'feedAway'=>array('gm'=>13,'result'=>'winner'),'matchupLabel'=>'Gm 6 winner vs. Gm 13 winner','tv'=>false,'label'=>null),
	27 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 13:20:00','series'=>'classic','round'=>'consolation-semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>14,'result'=>'winner'),'feedAway'=>array('gm'=>18,'result'=>'winner'),'matchupLabel'=>'Gm 14 winner vs. Gm 18 winner','tv'=>false,'label'=>null),
	28 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 15:00:00','series'=>'classic','round'=>'fifth-place-semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>16,'result'=>'loser'),'feedAway'=>array('gm'=>15,'result'=>'loser'),'matchupLabel'=>'Gm 16 loser vs. Gm 15 loser','tv'=>false,'label'=>null),
	29 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 16:40:00','series'=>'classic','round'=>'fifth-place-semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>21,'result'=>'loser'),'feedAway'=>array('gm'=>24,'result'=>'loser'),'matchupLabel'=>'Gm 21 loser vs. Gm 24 loser','tv'=>false,'label'=>null),
	30 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 19:00:00','series'=>'classic','round'=>'semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>16,'result'=>'winner'),'feedAway'=>array('gm'=>15,'result'=>'winner'),'matchupLabel'=>'Gm 16 winner vs. Gm 15 winner','tv'=>true,'label'=>null),
	31 => array('date'=>'2026-12-22','tipoff'=>'2026-12-22 21:00:00','series'=>'classic','round'=>'semifinal','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>21,'result'=>'winner'),'feedAway'=>array('gm'=>24,'result'=>'winner'),'matchupLabel'=>'Gm 21 winner vs. Gm 24 winner','tv'=>true,'label'=>null),
	32 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 09:30:00','series'=>'classic','round'=>'challenge','status'=>'pending','home'=>null,'away'=>null,'feedHome'=>null,'feedAway'=>null,'matchupLabel'=>'0-2 team TBA vs. 0-2 team TBA','tv'=>false,'label'=>null),
	33 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 11:10:00','series'=>'classic','round'=>'consolation-championship','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>26,'result'=>'winner'),'feedAway'=>array('gm'=>27,'result'=>'winner'),'matchupLabel'=>'Gm 26 winner vs. Gm 27 winner','tv'=>false,'label'=>null),
	34 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 12:50:00','series'=>'classic','round'=>'fifth-place-championship','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>28,'result'=>'winner'),'feedAway'=>array('gm'=>29,'result'=>'winner'),'matchupLabel'=>'Gm 28 winner vs. Gm 29 winner','tv'=>false,'label'=>null),
	35 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 14:30:00','series'=>'signature','round'=>'third-place','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>23,'result'=>'loser'),'feedAway'=>array('gm'=>22,'result'=>'loser'),'matchupLabel'=>'Gm 23 loser vs. Gm 22 loser','tv'=>false,'label'=>'Signature Series Third Place'),
	36 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 16:15:00','series'=>'classic','round'=>'third-place','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>31,'result'=>'loser'),'feedAway'=>array('gm'=>30,'result'=>'loser'),'matchupLabel'=>'Gm 31 loser vs. Gm 30 loser','tv'=>false,'label'=>'Third-Place Final'),
	37 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 19:00:00','series'=>'signature','round'=>'championship','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>22,'result'=>'winner'),'feedAway'=>array('gm'=>23,'result'=>'winner'),'matchupLabel'=>'Gm 22 winner vs. Gm 23 winner','tv'=>true,'label'=>'Signature Series Championship'),
	38 => array('date'=>'2026-12-23','tipoff'=>'2026-12-23 21:00:00','series'=>'classic','round'=>'championship','status'=>'scheduled','home'=>null,'away'=>null,'feedHome'=>array('gm'=>30,'result'=>'winner'),'feedAway'=>array('gm'=>31,'result'=>'winner'),'matchupLabel'=>'Gm 30 winner vs. Gm 31 winner','tv'=>true,'label'=>'City of Palms Championship'),
);

// 5 of 14 reuse an existing Classic cop_team via team_ref; the other 9 are new.
$cop_premiere_teams = array(
	array('slug'=>'north-port','name'=>'North Port HS (Fla.)','short_name'=>'North Port','city'=>'North Port, Fla.','team_ref'=>null),
	array('slug'=>'gulf-coast','name'=>'Gulf Coast HS (Fla.)','short_name'=>'Gulf Coast','city'=>'Naples, Fla.','team_ref'=>null),
	array('slug'=>'cardinal-mooney','name'=>'Cardinal Mooney HS (Fla.)','short_name'=>'Cardinal Mooney','city'=>'Sarasota, Fla.','team_ref'=>null),
	array('slug'=>'community-school-naples','name'=>'Community School of Naples (Fla.)','short_name'=>'Community Sch. of Naples','city'=>'Naples, Fla.','team_ref'=>null),
	array('slug'=>'lehigh','name'=>'Lehigh Senior HS (Fla.)','short_name'=>'Lehigh','city'=>'Lehigh Acres, Fla.','team_ref'=>'lehigh'),
	array('slug'=>'plant','name'=>'Plant HS (Fla.)','short_name'=>'Plant','city'=>'Tampa, Fla.','team_ref'=>null),
	array('slug'=>'sarasota','name'=>'Sarasota HS (Fla.)','short_name'=>'Sarasota','city'=>'Sarasota, Fla.','team_ref'=>'sarasota'),
	array('slug'=>'the-villages','name'=>'The Villages Charter HS (Fla.)','short_name'=>'The Villages','city'=>'The Villages, Fla.','team_ref'=>null),
	array('slug'=>'charlotte','name'=>'Charlotte HS (Fla.)','short_name'=>'Charlotte','city'=>'Punta Gorda, Fla.','team_ref'=>null),
	array('slug'=>'sickles','name'=>'Sickles HS (Fla.)','short_name'=>'Sickles','city'=>'Tampa, Fla.','team_ref'=>null),
	array('slug'=>'bishop-verot','name'=>'Bishop Verot HS (Fla.)','short_name'=>'Bishop Verot','city'=>'Fort Myers, Fla.','team_ref'=>'bishop-verot'),
	array('slug'=>'mariner','name'=>'Mariner HS (Fla.)','short_name'=>'Mariner','city'=>'Cape Coral, Fla.','team_ref'=>null),
	array('slug'=>'cape-coral','name'=>'Cape Coral HS (Fla.)','short_name'=>'Cape Coral','city'=>'Cape Coral, Fla.','team_ref'=>'cape-coral'),
	array('slug'=>'aubrey-rogers','name'=>'Aubrey Rogers HS (Fla.)','short_name'=>'Aubrey Rogers','city'=>'Naples, Fla.','team_ref'=>'aubrey-rogers'),
);

$cop_premiere_games = array(
	1 => array('tipoff'=>'2026-12-12 10:20:00','home'=>'north-port','away'=>'gulf-coast','status'=>'scheduled'),
	2 => array('tipoff'=>'2026-12-12 12:00:00','home'=>'cardinal-mooney','away'=>'community-school-naples','status'=>'scheduled'),
	3 => array('tipoff'=>'2026-12-12 13:40:00','home'=>'lehigh','away'=>'plant','status'=>'scheduled'),
	4 => array('tipoff'=>'2026-12-12 15:20:00','home'=>'sarasota','away'=>'the-villages','status'=>'scheduled'),
	5 => array('tipoff'=>'2026-12-12 17:00:00','home'=>'charlotte','away'=>'sickles','status'=>'scheduled'),
	6 => array('tipoff'=>'2026-12-12 18:40:00','home'=>'bishop-verot','away'=>'mariner','status'=>'scheduled'),
	7 => array('tipoff'=>'2026-12-12 20:20:00','home'=>'cape-coral','away'=>'aubrey-rogers','status'=>'scheduled'),
);

add_action( 'admin_notices', 'cop_seed_2026_admin_notice' );
function cop_seed_2026_admin_notice() {
	if ( get_option( 'cop_seed_2026_field_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=cop_run_seed_2026' ), 'cop_run_seed_2026' );
	echo '<div class="notice notice-warning"><p><strong>City of Palms 2026 field/draw import available.</strong> ';
	echo 'Fills in short name + local-team flag on the 28 seeded teams, adds the 24 remaining Classic-week games (14 already exist and won\'t be duplicated), and seeds the Premiere (14 teams, 7 games). Runs once, reports exactly what it did, then removes itself from the theme.</p><p>';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary" onclick="return confirm(\'Run the one-time 2026 field/draw import now? This writes to the live database and cannot be undone by clicking again.\');">Run one-time import</a>';
	echo '</p></div>';
}

add_action( 'admin_post_cop_run_seed_2026', 'cop_run_seed_2026' );
function cop_run_seed_2026() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'cop_run_seed_2026' );

	if ( get_option( 'cop_seed_2026_field_done' ) ) {
		wp_die( 'Already run — see the option cop_seed_2026_field_done for the prior log.' );
	}

	set_time_limit( 180 );

	global $cop_team_slug_map, $cop_field_teams, $cop_field_games, $cop_premiere_teams, $cop_premiere_games;

	$log = array();

	// ---- 1. Existing 28 teams: short_name + is_local ----
	$slug_to_id = array();
	foreach ( $cop_team_slug_map as $post_name => $field_slug ) {
		$post = get_page_by_path( $post_name, OBJECT, 'cop_team' );
		if ( ! $post ) {
			$log[] = "MISSING expected team (post_name={$post_name}) — skipped";
			continue;
		}
		$slug_to_id[ $field_slug ] = $post->ID;
		if ( isset( $cop_field_teams[ $field_slug ] ) ) {
			update_field( 'short_name', $cop_field_teams[ $field_slug ]['short_name'], $post->ID );
			update_field( 'is_local', $cop_field_teams[ $field_slug ]['is_local'], $post->ID );
			$log[] = "team #{$post->ID} ({$post_name}): short_name/is_local set";
		}
	}

	$year_term = get_term_by( 'slug', '2026', 'cop_year' );

	// ---- 2. Games: match the 14 existing by home+away pair; create the rest ----
	$existing_games   = get_posts( array( 'post_type' => 'cop_game', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
	$existing_by_pair = array();
	foreach ( $existing_games as $gp ) {
		$h   = get_field( 'home_team', $gp->ID );
		$a   = get_field( 'away_team', $gp->ID );
		$hid = is_object( $h ) ? $h->ID : $h;
		$aid = is_object( $a ) ? $a->ID : $a;
		if ( $hid && $aid ) {
			$existing_by_pair[ $hid . '-' . $aid ] = $gp->ID;
		}
	}

	foreach ( $cop_field_games as $n => $g ) {
		$home_id = ( $g['home'] && isset( $slug_to_id[ $g['home'] ] ) ) ? $slug_to_id[ $g['home'] ] : null;
		$away_id = ( $g['away'] && isset( $slug_to_id[ $g['away'] ] ) ) ? $slug_to_id[ $g['away'] ] : null;

		$match_id = null;
		if ( $home_id && $away_id ) {
			if ( isset( $existing_by_pair[ $home_id . '-' . $away_id ] ) ) {
				$match_id = $existing_by_pair[ $home_id . '-' . $away_id ];
			} elseif ( isset( $existing_by_pair[ $away_id . '-' . $home_id ] ) ) {
				$match_id = $existing_by_pair[ $away_id . '-' . $home_id ];
				$log[]    = "game #{$n}: home/away are SWAPPED vs. what's already seeded (post {$match_id}) — left as-is, only tagged";
			}
		}

		if ( $match_id ) {
			$existing_tipoff = get_field( 'tipoff', $match_id );
			if ( $existing_tipoff && $g['tipoff'] && trim( (string) $existing_tipoff ) !== trim( $g['tipoff'] ) ) {
				$log[] = "CONFLICT game #{$n} (post {$match_id}): already-seeded tipoff={$existing_tipoff} vs. field-2026 tipoff={$g['tipoff']} — NOT overwritten, review manually";
			}
			update_field( 'game_number', $n, $match_id );
			wp_set_object_terms( $match_id, $g['round'], 'cop_round', false );
			if ( $year_term ) {
				wp_set_object_terms( $match_id, (int) $year_term->term_id, 'cop_year', false );
			}
			$log[] = "game #{$n}: matched existing post {$match_id}, set game_number + round";
			continue;
		}

		$title = $g['matchupLabel']
			? $g['matchupLabel']
			: ( ( $home_id ? get_the_title( $home_id ) : '?' ) . ' vs ' . ( $away_id ? get_the_title( $away_id ) : '?' ) );

		$post_id = wp_insert_post( array(
			'post_type'   => 'cop_game',
			'post_status' => 'publish',
			'post_title'  => $title,
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$log[] = "FAILED to create game #{$n}: " . ( is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error' );
			continue;
		}

		update_field( 'game_number', $n, $post_id );
		update_field( 'status', $g['status'], $post_id );
		if ( $home_id ) {
			update_field( 'home_team', $home_id, $post_id );
		}
		if ( $away_id ) {
			update_field( 'away_team', $away_id, $post_id );
		}
		$is_derived = (bool) ( $g['feedHome'] || $g['feedAway'] );
		update_field( 'is_derived', $is_derived, $post_id );
		if ( $g['feedHome'] ) {
			update_field( 'feed_home_game', $g['feedHome']['gm'], $post_id );
			update_field( 'feed_home_result', $g['feedHome']['result'], $post_id );
		}
		if ( $g['feedAway'] ) {
			update_field( 'feed_away_game', $g['feedAway']['gm'], $post_id );
			update_field( 'feed_away_result', $g['feedAway']['result'], $post_id );
		}
		if ( $g['matchupLabel'] ) {
			update_field( 'matchup_label', $g['matchupLabel'], $post_id );
		}
		if ( $g['tipoff'] ) {
			update_field( 'tipoff', $g['tipoff'], $post_id );
		}
		if ( $g['label'] ) {
			update_field( 'game_label', $g['label'], $post_id );
		}
		update_field( 'is_televised', (bool) $g['tv'], $post_id );

		wp_set_object_terms( $post_id, $g['series'], 'cop_series', false );
		wp_set_object_terms( $post_id, $g['round'], 'cop_round', false );
		if ( $year_term ) {
			wp_set_object_terms( $post_id, (int) $year_term->term_id, 'cop_year', false );
		}

		$log[] = "game #{$n}: CREATED post {$post_id} ({$title})";
	}

	// ---- 3. Premiere teams: reuse 5 via team_ref, create the other 9 ----
	$premiere_slug_to_id = array();
	foreach ( $cop_premiere_teams as $pt ) {
		if ( $pt['team_ref'] && isset( $slug_to_id[ $pt['team_ref'] ] ) ) {
			$premiere_slug_to_id[ $pt['slug'] ] = $slug_to_id[ $pt['team_ref'] ];
			$log[]                              = "premiere team {$pt['slug']}: reused existing team post {$slug_to_id[ $pt['team_ref'] ]}";
			continue;
		}

		$existing = get_page_by_title( $pt['name'], OBJECT, 'cop_team' );
		if ( $existing ) {
			$premiere_slug_to_id[ $pt['slug'] ] = $existing->ID;
			$log[]                              = "premiere team {$pt['slug']}: already exists as post {$existing->ID}, reused";
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'   => 'cop_team',
			'post_status' => 'publish',
			'post_title'  => $pt['name'],
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$log[] = "FAILED to create premiere team {$pt['slug']}: " . ( is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error' );
			continue;
		}

		update_field( 'short_name', $pt['short_name'], $post_id );
		update_field( 'city', $pt['city'], $post_id );
		if ( $year_term ) {
			wp_set_object_terms( $post_id, (int) $year_term->term_id, 'cop_year', false );
		}
		$premiere_slug_to_id[ $pt['slug'] ] = $post_id;
		$log[]                              = "premiere team {$pt['slug']}: CREATED post {$post_id} ({$pt['name']})";
	}

	// ---- 4. Premiere games: all 7 are new ----
	foreach ( $cop_premiere_games as $n => $g ) {
		$home_id = isset( $premiere_slug_to_id[ $g['home'] ] ) ? $premiere_slug_to_id[ $g['home'] ] : null;
		$away_id = isset( $premiere_slug_to_id[ $g['away'] ] ) ? $premiere_slug_to_id[ $g['away'] ] : null;
		$title   = ( $home_id ? get_the_title( $home_id ) : $g['home'] ) . ' vs ' . ( $away_id ? get_the_title( $away_id ) : $g['away'] );

		$post_id = wp_insert_post( array(
			'post_type'   => 'cop_premiere_game',
			'post_status' => 'publish',
			'post_title'  => $title,
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$log[] = "FAILED to create premiere game #{$n}: " . ( is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error' );
			continue;
		}

		update_field( 'game_number', $n, $post_id );
		update_field( 'status', $g['status'], $post_id );
		if ( $home_id ) {
			update_field( 'home_team', $home_id, $post_id );
		}
		if ( $away_id ) {
			update_field( 'away_team', $away_id, $post_id );
		}
		update_field( 'tipoff', $g['tipoff'], $post_id );
		if ( $year_term ) {
			wp_set_object_terms( $post_id, (int) $year_term->term_id, 'cop_year', false );
		}

		$log[] = "premiere game #{$n}: CREATED post {$post_id} ({$title})";
	}

	update_option( 'cop_seed_2026_field_done', array(
		'when' => current_time( 'mysql' ),
		'log'  => $log,
	) );

	$self_destruct_ok = cop_seed_2026_self_destruct();

	// Print the report directly rather than redirecting, since this file
	// (and the admin notice that would otherwise show it) may no longer
	// exist by the time a redirected request comes back in.
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><meta charset="utf-8"><title>2026 field import — done</title>';
	echo '<body style="font:14px/1.5 -apple-system,sans-serif;max-width:860px;margin:40px auto;padding:0 20px">';
	echo '<h1>2026 field/draw import complete</h1>';
	echo '<p>' . count( $log ) . ' line(s) below. Self-cleanup ' . ( $self_destruct_ok ? 'succeeded — this file and its require_once line are gone.' : 'did <strong>not</strong> fully succeed (filesystem permissions?) — the option flag still prevents a re-run, but you should manually delete inc/seed-2026-field.php and its require_once line from functions.php.' ) . '</p>';
	echo '<pre style="background:#f3f3f3;padding:16px;white-space:pre-wrap">' . esc_html( implode( "\n", $log ) ) . '</pre>';
	echo '<p><a href="' . esc_url( admin_url() ) . '">&larr; Back to wp-admin</a></p>';
	echo '</body>';
	exit;
}

function cop_seed_2026_self_destruct() {
	$theme_dir       = get_stylesheet_directory();
	$functions_file  = $theme_dir . '/functions.php';
	$this_file       = $theme_dir . '/inc/seed-2026-field.php';
	$needle          = "require_once get_stylesheet_directory() . '/inc/seed-2026-field.php';";
	$functions_ok    = true;
	$file_ok         = true;

	if ( file_exists( $functions_file ) && is_writable( $functions_file ) ) {
		$contents = file_get_contents( $functions_file );
		if ( false !== strpos( $contents, $needle ) ) {
			$contents = str_replace( $needle . "\n", '', $contents );
			$contents = str_replace( $needle, '', $contents );
			$functions_ok = ( false !== file_put_contents( $functions_file, $contents ) );
		}
	} else {
		$functions_ok = false;
	}

	if ( file_exists( $this_file ) ) {
		$file_ok = @unlink( $this_file );
	}

	return $functions_ok && $file_ok;
}
