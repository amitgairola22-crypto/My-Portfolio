<?php
/**
 * ScoreTicker — decompiled from components/data/ScoreTicker.jsx (entry
 * 645fd72d in the 06-standalone Desktop Site bundle).
 *
 * Queries the most recent games (live first, then final, then upcoming)
 * and renders a horizontal-scroll strip of compact score tiles.
 * Empty during preseason (no live or final games exist yet).
 *
 * Data attributes on each tile are hooks for view.js, which polls
 * /wp-json/cop/v1/ticker every 25 s and updates the DOM in-place.
 */

defined( 'ABSPATH' ) || exit;

$limit = max( 1, min( 20, (int) ( $attributes['limit'] ?? 12 ) ) );

/* ── Query: live games first, then final (most recent), then upcoming ── */
$year_option = get_field( 'current_year', 'option' );
$tax_q = $year_option ? array( array(
	'taxonomy' => 'cop_year',
	'field'    => 'term_id',
	'terms'    => (int) $year_option,
) ) : array();

$all = get_posts( array(
	'post_type'      => 'cop_game',
	'posts_per_page' => 50,
	'post_status'    => 'publish',
	'orderby'        => 'meta_value_num',
	'meta_key'       => 'game_number',
	'order'          => 'DESC',
	'tax_query'      => $tax_q,
) );

if ( ! $all ) return;

$live_games  = array();
$final_games = array();
$sched_games = array();

foreach ( $all as $g ) {
	$s = get_field( 'status', $g->ID ) ?: 'scheduled';
	if ( $s === 'in_progress' )      $live_games[]  = $g;
	elseif ( $s === 'final' )         $final_games[] = $g;
	else                              $sched_games[] = $g;
}

$sched_games = array_reverse( $sched_games );

$games = array_slice(
	array_merge( $live_games, $final_games, $sched_games ),
	0,
	$limit
);

if ( ! $games ) return;

// "Updated at" timestamp — shown on initial render, updated by view.js
$tz         = new DateTimeZone( 'America/New_York' );
$now        = new DateTime( 'now', $tz );
$updated_at = $now->format( 'g:i A' ) . ' ET';

// Radio icon SVG — always in the DOM, shown/hidden via CSS on the tile class
$radio_icon = cop_icon( 'radio', 9 );
?>
<div class="cop-score-strip-container">

<div class="cop-score-strip"
     role="list"
     aria-label="Game scores"
     data-endpoint="<?php echo esc_url( rest_url( 'cop/v1/ticker' ) ); ?>">

<?php foreach ( $games as $game ) :
	$gid    = $game->ID;
	$status = get_field( 'status', $gid ) ?: 'scheduled';
	$teams  = cop_get_teams( $gid );

	$home_id    = $teams['home'] ?? null;
	$away_id    = $teams['away'] ?? null;
	$home_score = get_field( 'home_score', $gid );
	$away_score = get_field( 'away_score', $gid );
	$tipoff_raw = get_field( 'tipoff',     $gid );
	$period     = get_field( 'period',     $gid );
	$clock      = get_field( 'clock',      $gid );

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
		$home_abbr = cop_matchup_label( $gid ) ?: '?';
	}

	$home_winner = false;
	$away_winner = false;
	if ( $status === 'final' && $home_score !== null && $away_score !== null ) {
		$home_winner = (int) $home_score > (int) $away_score;
		$away_winner = ! $home_winner;
	}

	$is_live = $status === 'in_progress';
	if ( $is_live ) {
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

	$tile_teams = array(
		array( 'side' => 'home', 'abbr' => $home_abbr, 'score' => $home_score, 'winner' => $home_winner ),
		array( 'side' => 'away', 'abbr' => $away_abbr, 'score' => $away_score, 'winner' => $away_winner ),
	);
?>
	<a class="cop-score-tile cop-score-tile--<?php echo esc_attr( $is_live ? 'live' : $status ); ?>"
	   href="<?php echo esc_url( get_permalink( $gid ) ); ?>"
	   role="listitem"
	   data-game-id="<?php echo esc_attr( $gid ); ?>"
	   data-status="<?php echo esc_attr( $status ); ?>">

		<span class="cop-score-tile__status<?php echo $is_live ? ' cop-score-tile__status--live' : ''; ?>"
		      data-field="status-label">
			<?php echo $radio_icon; // phpcs:ignore — always in DOM, CSS shows/hides ?>
			<span class="cop-score-tile__status-text"><?php echo esc_html( $status_label ); ?></span>
		</span>

		<?php foreach ( $tile_teams as $t ) : ?>
			<span class="cop-score-tile__row" data-side="<?php echo esc_attr( $t['side'] ); ?>">
				<span class="cop-score-tile__name<?php echo $t['winner'] ? ' cop-score-tile__name--winner' : ''; ?>"
				      data-field="name"
				      <?php if ( ! $t['winner'] && ( $home_winner || $away_winner ) ) echo 'data-dim="1"'; ?>>
					<?php echo esc_html( $t['abbr'] ); ?>
				</span>
				<span class="cop-score-tile__score<?php echo $t['winner'] ? ' cop-score-tile__score--winner' : ''; ?>"
				      data-field="score"
				      <?php if ( ! $t['winner'] && ( $home_winner || $away_winner ) ) echo 'data-dim="1"'; ?>>
					<?php echo $t['score'] !== null && $t['score'] !== '' ? esc_html( $t['score'] ) : '–'; ?>
				</span>
			</span>
		<?php endforeach; ?>

	</a>
<?php endforeach; ?>
</div>

<div class="cop-score-strip__meta" aria-live="polite">
	<span class="cop-score-strip__updated" data-updated="<?php echo esc_attr( $updated_at ); ?>">
		Updated <?php echo esc_html( $updated_at ); ?>
	</span>
</div>

</div>
