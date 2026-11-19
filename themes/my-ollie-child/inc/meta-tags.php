<?php
defined( 'ABSPATH' ) || exit;

/**
 * Fallback meta tags for pattern-rendered pages.
 *
 * Fires only when Yoast SEO is not active. Once Yoast is installed it
 * defines WPSEO_VERSION and this entire function short-circuits — Yoast
 * then owns all meta output for every page including these.
 *
 * Pages backed by Gutenberg post_content (Records, Board of Directors, etc.)
 * are intentionally excluded: Yoast's per-page panel covers those.
 */
add_action( 'wp_head', 'cop_meta_tags', 2 );
function cop_meta_tags(): void {

	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}

	$site  = 'City of Palms Classic';
	$title = '';
	$desc  = '';

	if ( is_front_page() ) {
		$title = 'City of Palms Classic — Fort Myers, Florida';
		$desc  = 'The premier national high school basketball tournament, held every December in Fort Myers, Florida. 53rd annual in 2026.';

	} elseif ( is_page( 'about' ) ) {
		$title = 'About — ' . $site;
		$desc  = 'Five decades of the next ones. The Classic has sent 230 players to the NBA Draft since 1982 — nine of them the No. 1 overall pick.';

	} elseif ( is_page( 'board-of-directors' ) ) {
		$title = 'Board of Directors — ' . $site;
		$desc  = 'Meet the Board of Directors of the City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_page( 'bracket' ) ) {
		$title = '2026 Bracket — ' . $site;
		$desc  = 'The 2026 City of Palms Classic bracket — Classic championship, Signature Series, Sunshine Series, Tipoff and Thimlar Tribute.';

	} elseif ( is_page( 'scores' ) ) {
		$title = 'Scores & Schedule — ' . $site . ' 2026';
		$desc  = 'Full schedule and live scores for the 2026 City of Palms Classic, Dec. 18–23 in Fort Myers, Florida.';

	} elseif ( is_page( 'tickets' ) ) {
		$title = 'Tickets — ' . $site . ' 2026';
		$desc  = 'Buy tickets for the 2026 City of Palms Classic — single-day passes, 6-day passes and championship packages at FSW Arena.';

	} elseif ( is_page( 'teams' ) ) {
		$title = '2026 Teams — ' . $site;
		$desc  = 'The 28 teams competing in the 2026 City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_page( 'watch' ) ) {
		$title = 'Watch — ' . $site . ' 2026';
		$desc  = 'Watch the 2026 City of Palms Classic — the Classic championship and Signature Series championship on ESPN2.';

	} elseif ( is_page( 'recruits' ) ) {
		$title = 'Recruits — ' . $site . ' 2026';
		$desc  = 'Top college basketball recruits competing at the 2026 City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_page( 'commitments' ) ) {
		$title = 'Commitments — ' . $site;
		$desc  = 'Division I commitments and signings from players who competed at the City of Palms Classic.';

	} elseif ( is_page( 'sponsors' ) ) {
		$title = 'Sponsors — ' . $site;
		$desc  = 'Sponsors and sponsorship opportunities for the City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_page( 'contact' ) ) {
		$title = 'Contact — ' . $site;
		$desc  = 'Contact the City of Palms Classic organization in Fort Myers, Florida.';

	} elseif ( is_page( 'visit' ) ) {
		$title = 'Visit Fort Myers — ' . $site;
		$desc  = 'Plan your trip to the City of Palms Classic — hotels, directions and arena information for FSW Arena in Fort Myers.';

	} elseif ( is_page( 'hotels' ) ) {
		$title = 'Hotels — ' . $site;
		$desc  = 'Official hotel room blocks near the City of Palms Classic at FSW Arena, Fort Myers, Florida.';

	} elseif ( is_page( 'directions' ) ) {
		$title = 'Directions — ' . $site;
		$desc  = 'Directions to the City of Palms Classic at FSW Arena, 13351 FSW Lane, Fort Myers, FL 33919.';

	} elseif ( is_page( 'coaches-scouts' ) ) {
		$title = 'Coaches & Scouts — ' . $site;
		$desc  = 'Credential registration for coaches, scouts and agents attending the City of Palms Classic in Fort Myers.';

	} elseif ( is_page( 'volunteer-and-internship-opportunities' ) ) {
		$title = 'Volunteer & Internships — ' . $site;
		$desc  = 'Volunteer and internship opportunities at the City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_page( '2025' ) ) {
		$title = '2025 Results — ' . $site;
		$desc  = 'How the 26 teams from the 2025 City of Palms Classic finished their seasons.';

	} elseif ( is_singular( 'cop_team' ) ) {
		$bio   = get_field( 'team_bio' );
		$title = get_the_title() . ' — ' . $site . ' 2026';
		$desc  = $bio
			? wp_trim_words( wp_strip_all_tags( $bio ), 25, '' )
			: get_the_title() . ' competes in the 2026 City of Palms Classic in Fort Myers, Florida.';

	} elseif ( is_singular( 'cop_game' ) ) {
		$title = get_the_title() . ' — ' . $site . ' 2026';
		$desc  = get_the_title() . ' — 2026 City of Palms Classic, Fort Myers, Florida.';

	} else {
		return;
	}

	$desc  = esc_attr( wp_strip_all_tags( $desc ) );
	$title = esc_attr( $title );
	$url   = esc_url( get_permalink() ?: home_url( '/' ) );

	echo "\n<!-- City of Palms meta -->\n";
	echo '<meta name="description" content="' . $desc . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site ) . '">' . "\n";
	echo '<meta property="og:title" content="' . $title . '">' . "\n";
	echo '<meta property="og:description" content="' . $desc . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:url" content="' . $url . '">' . "\n";
	echo '<meta name="twitter:card" content="summary">' . "\n";
	echo '<meta name="twitter:title" content="' . $title . '">' . "\n";
	echo '<meta name="twitter:description" content="' . $desc . '">' . "\n";
	echo "<!-- /City of Palms meta -->\n";
}
