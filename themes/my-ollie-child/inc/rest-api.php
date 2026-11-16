<?php
defined( 'ABSPATH' ) || exit;

/* -----------------------------------------------------------------------
   City of Palms — public REST API
   GET /wp-json/cop/v1/ticker  → all current-year games, live-first order.
   Polled by the score-strip view.js every 25 s during tournament mode.
   Headers force no-cache so Convesio's full-page cache never serves stale
   scores to the JS client.
----------------------------------------------------------------------- */

add_action( 'rest_api_init', 'cop_rest_register_routes' );
function cop_rest_register_routes() {
	register_rest_route( 'cop/v1', '/ticker', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'cop_rest_ticker',
		'permission_callback' => '__return_true',
	) );
}

function cop_rest_ticker( WP_REST_Request $request ): WP_REST_Response {
	$year_option = get_field( 'current_year', 'option' );
	$tax_q = $year_option ? array( array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $year_option,
	) ) : array();

	$posts = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'meta_value_num',
		'meta_key'       => 'game_number',
		'order'          => 'ASC',
		'tax_query'      => $tax_q,
	) );

	$games = array();
	foreach ( $posts as $post ) {
		$id     = $post->ID;
		$status = get_field( 'status', $id ) ?: 'scheduled';

		$teams   = cop_get_teams( $id );
		$home_id = $teams['home'] ?? null;
		$away_id = $teams['away'] ?? null;

		$home_score = get_field( 'home_score', $id );
		$away_score = get_field( 'away_score', $id );
		$period     = get_field( 'period',     $id );
		$clock      = get_field( 'clock',      $id );
		$tipoff_raw = get_field( 'tipoff',     $id );

		$home_abbr = '';
		$away_abbr = '';
		if ( $home_id ) {
			$sn = get_field( 'short_name', $home_id );
			$home_abbr = mb_strtoupper( $sn ?: get_the_title( $home_id ) );
		}
		if ( $away_id ) {
			$sn = get_field( 'short_name', $away_id );
			$away_abbr = mb_strtoupper( $sn ?: get_the_title( $away_id ) );
		}
		if ( ! $home_abbr && ! $away_abbr ) {
			$home_abbr = cop_matchup_label( $id ) ?: '—';
		}

		$home_winner = false;
		$away_winner = false;
		if ( $status === 'final' && $home_score !== null && $away_score !== null ) {
			$home_winner = (int) $home_score > (int) $away_score;
			$away_winner = ! $home_winner;
		}

		// Status label for the ticker tile
		if ( $status === 'in_progress' ) {
			$status_label = $period ? 'Q' . $period . ( $clock ? ' ' . $clock : '' ) : 'LIVE';
		} elseif ( $status === 'final' ) {
			$status_label = 'FINAL';
		} else {
			$tipoff_display = '';
			if ( $tipoff_raw ) {
				$dt = false;
				foreach ( array( 'd/m/Y g:i a', 'Y-m-d H:i:s', 'Y-m-d H:i' ) as $fmt ) {
					$dt = DateTime::createFromFormat( $fmt, $tipoff_raw, new DateTimeZone( 'America/New_York' ) );
					if ( $dt ) break;
				}
				if ( $dt ) $tipoff_display = $dt->format( 'g:i A' );
			}
			$status_label = $tipoff_display ?: '—';
		}

		$games[] = array(
			'id'           => $id,
			'game_number'  => (int) get_field( 'game_number', $id ),
			'status'       => $status,
			'status_label' => $status_label,
			'home_score'   => $home_score !== null && $home_score !== '' ? (int) $home_score : null,
			'away_score'   => $away_score !== null && $away_score !== '' ? (int) $away_score : null,
			'home_abbr'    => $home_abbr,
			'away_abbr'    => $away_abbr,
			'home_winner'  => $home_winner,
			'away_winner'  => $away_winner,
		);
	}

	$tz  = new DateTimeZone( 'America/New_York' );
	$now = new DateTime( 'now', $tz );

	$response = new WP_REST_Response( array(
		'updated_at'       => $now->format( 'g:i A' ) . ' ET',
		'updated_at_epoch' => $now->getTimestamp(),
		'games'            => $games,
	), 200 );

	// Force no-cache so Convesio / CDN never serves a stale snapshot
	$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
	$response->header( 'Pragma',        'no-cache' );
	$response->header( 'Expires',       '0' );

	return $response;
}
