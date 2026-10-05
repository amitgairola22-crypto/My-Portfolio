<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'cop_register_taxonomies' );
function cop_register_taxonomies() {

	register_taxonomy( 'cop_year', array( 'cop_team', 'cop_game', 'cop_premiere_game', 'cop_player', 'post', 'cop_sponsor', 'cop_alum' ), array(
		'label'        => 'Tournament Year',
		'public'       => true,
		'show_in_rest' => true,
		'hierarchical' => false,
		'rewrite'      => array( 'slug' => 'year' ),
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
