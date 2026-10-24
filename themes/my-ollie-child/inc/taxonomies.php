<?php
defined( 'ABSPATH' ) || exit;

/**
 * Keep the "2025" child-of-"Year" page's slug literally "2025" forever,
 * not just at creation. Found and fixed 2026-10-24: WordPress's
 * uniqueness check (`wp_unique_post_slug()`) runs on *every* save through
 * wp-admin, not only when a post is first created — and it always
 * auto-suffixes a purely-numeric page slug (to '2025-2') to avoid
 * ambiguity with `?page_id=N`/`?p=N` query vars, regardless of whether
 * the "conflict" is the post itself being re-saved. The original
 * migration script (now deleted, see [[project_build_status]]) only
 * forced the slug once via a direct $wpdb update right after insert —
 * that held until the very first time anyone edited the page in the
 * block editor and clicked Save, which silently reverted it to '2025-2'.
 * That broke every `get_page_by_path('year/2025')` lookup in the theme
 * (this file's own custom rewrite-rule registration below, plus
 * cop_2025_championship() in inc/template-tags.php) — the page kept
 * rendering fine regardless, only because of the *already-cached*
 * rewrite rule routing directly by page_id, which doesn't care about the
 * current slug at all. Identified by parent+slug rather than a hardcoded
 * post ID, so this works the same on production (a different ID there)
 * without edits.
 */
add_filter( 'wp_unique_post_slug', function ( $slug, $post_ID, $post_status, $post_type, $post_parent, $original_slug ) {
	if ( 'page' === $post_type && '2025' === $original_slug ) {
		$parent_slug = $post_parent ? get_post_field( 'post_name', $post_parent ) : '';
		if ( 'year' === $parent_slug ) {
			return '2025';
		}
	}
	return $slug;
}, 10, 6 );

add_action( 'init', 'cop_register_taxonomies' );
function cop_register_taxonomies() {

	register_taxonomy( 'cop_year', array( 'cop_team', 'cop_game', 'cop_premiere_game', 'cop_player', 'post', 'cop_sponsor', 'cop_alum' ), array(
		'label'        => 'Tournament Year',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		// Was 'year' — collided with the real /year/2025/ "Past Results" page
		// (patterns/page-year-2025.php): WP's taxonomy rewrite rule for a
		// term archive under that base matched first and 404'd, since no
		// cop_year term with slug "2025" exists (this taxonomy is only ever
		// used for internal tax_query filtering — its own archive URL isn't
		// linked anywhere in the theme, confirmed by grep before renaming).
		'rewrite'      => array( 'slug' => 'tournament-year' ),
	) );

	register_taxonomy( 'cop_series', array( 'cop_team', 'cop_game' ), array(
		'label'        => 'Series',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'series' ),
	) );

	register_taxonomy( 'cop_round', array( 'cop_game' ), array(
		'label'        => 'Round',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'round' ),
	) );

	register_taxonomy( 'cop_sponsor_tier', array( 'cop_sponsor' ), array(
		'label'        => 'Sponsor Tier',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'sponsor-tier' ),
	) );

	// The /year/2025/ "Past Results" page (patterns/page-year-2025.php, a
	// child of the "Year" page) needs an explicit top-priority rewrite
	// rule: WordPress's default page routing treats a purely-numeric
	// trailing path segment as `?page=N` pagination of the parent page,
	// not as a literal child-page slug, and 301-redirects it away —
	// confirmed by testing (get_page_by_path alone 301'd to /year/).
	// Pinning it straight to this page's ID sidesteps that ambiguity.
	$cop_year_2025_page = get_page_by_path( 'year/2025' );
	if ( $cop_year_2025_page ) {
		add_rewrite_rule( '^year/2025/?$', 'index.php?page_id=' . $cop_year_2025_page->ID, 'top' );
	}
}

/**
 * Term seeding. Idempotent (term_exists guards each insert) and runs on
 * admin_init rather than theme switch/activation, since child themes have
 * no reliable one-time "activated" hook the way plugins do.
 */
add_action( 'admin_init', 'cop_seed_terms' );
function cop_seed_terms() {

	if ( ! term_exists( '2026', 'cop_year' ) ) {
		wp_insert_term( '2026', 'cop_year', array( 'slug' => '2026' ) );
	}

	$series_terms = array(
		'classic'   => 'Classic',
		'signature' => 'Signature Series',
		'sunshine'  => 'Sunshine Series',
		'tipoff'    => 'City of Palms Tipoff',
		'thimlar'   => 'Thimlar Tribute',
	);
	foreach ( $series_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'cop_series' ) ) {
			wp_insert_term( $name, 'cop_series', array( 'slug' => $slug ) );
		}
	}

	// Content-model.md says "eleven terms" in prose but enumerates twelve.
	// Registering the full enumerated list rather than guessing which to drop.
	$round_terms = array(
		'first-round'               => 'First Round',
		'quarterfinal'              => 'Quarterfinal',
		'semifinal'                 => 'Semifinal',
		'championship'              => 'Championship',
		'third-place'               => 'Third Place',
		'consolation'               => 'Consolation',
		'consolation-semifinal'     => 'Consolation Semifinal',
		'consolation-championship'  => 'Consolation Championship',
		'fifth-place-semifinal'     => 'Fifth Place Semifinal',
		'fifth-place-championship'  => 'Fifth Place Championship',
		'challenge'                 => 'Challenge',
		'series-game'               => 'Series Game',
	);
	foreach ( $round_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'cop_round' ) ) {
			wp_insert_term( $name, 'cop_round', array( 'slug' => $slug ) );
		}
	}

	$sponsor_tier_terms = array(
		'presenting' => 'Presenting',
		'official'   => 'Official',
		'supporting' => 'Supporting',
	);
	foreach ( $sponsor_tier_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'cop_sponsor_tier' ) ) {
			wp_insert_term( $name, 'cop_sponsor_tier', array( 'slug' => $slug ) );
		}
	}
}
