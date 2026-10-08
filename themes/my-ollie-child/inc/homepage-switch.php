<?php
/**
 * Homepage phase switch — ported from handoff/04-wordpress/homepage-switch.php.
 * cop_current_phase() logic is unchanged; only the routing mechanism differs,
 * since this is a block (FSE) theme rather than a classic PHP-template one:
 * `templates/front-page.html` contains a single `cop/phase-switch` dynamic
 * block instead of calling get_template_part().
 *
 * Phases: preseason (live mid-October+, no scores/draw) · in_tournament
 * (the six competition days, scores-led) · recap (post-final). Only the
 * preseason homepage pattern (cop/home-preseason) exists so far — in_tournament
 * and recap fall back to it until Phase 5 of the build guide.
 */

defined( 'ABSPATH' ) || exit;

function cop_current_phase() {
	$override = function_exists( 'get_field' ) ? get_field( 'homepage_phase', 'option' ) : '';
	if ( $override && 'auto' !== $override ) {
		return $override;
	}

	$tz    = new DateTimeZone( 'America/New_York' );
	$now   = new DateTime( 'now', $tz );
	$start = get_field( 'tournament_start', 'option' );
	$end   = get_field( 'tournament_end', 'option' );

	if ( ! $start || ! $end ) {
		return 'preseason';
	}

	$start = new DateTime( $start . ' 00:00:00', $tz );
	$end   = new DateTime( $end . ' 23:59:59', $tz );

	if ( $now < $start ) {
		return 'preseason';
	}
	if ( $now > $end ) {
		return 'recap';
	}
	return 'in_tournament';
}

/**
 * Which home pattern a phase maps to. in_tournament/recap aren't built yet
 * (Phase 5 of the build guide) — they fall back to preseason rather than
 * rendering nothing.
 */
function cop_home_pattern_slug() {
	$map = array(
		'preseason'     => 'cop/home-preseason',
		'in_tournament' => 'cop/home-tournament',
		'recap'         => 'cop/home-preseason',
	);
	$phase = cop_current_phase();
	return isset( $map[ $phase ] ) ? $map[ $phase ] : 'cop/home-preseason';
}

add_filter( 'body_class', function ( $classes ) {
	$phase = cop_current_phase();
	$classes[] = 'cop-phase-' . $phase;
	return $classes;
} );

/**
 * Inject the score-strip above the header on every page during the
 * tournament phase. wp_body_open fires immediately after <body> — before
 * any template output, so the strip sits above the sticky header.
 */
add_action( 'wp_body_open', function () {
	if ( cop_current_phase() !== 'in_tournament' ) return;
	echo render_block( array(
		'blockName'  => 'cop/score-strip',
		'attrs'      => array( 'limit' => 12 ),
		'attributes' => array( 'limit' => 12 ),
	) );
} );

/**
 * Cache guard: the phase flips on a date boundary, so a full-page cache will
 * happily serve a preseason homepage on day one of the tournament. Purge on
 * the boundary and whenever the override changes.
 */
add_action( 'acf/save_post', function ( $post_id ) {
	if ( 'options' === $post_id && function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}
}, 20 );
