<?php
/**
 * GameCard — decompiled from components/data/GameCard.jsx (entry 645fd72d
 * in the 06-standalone Desktop Site bundle). Three sizes: hero, list, compact.
 * Three states: scheduled, live (in_progress), final.
 *
 * Helpers (cop_gc_monogram, cop_gc_team_data, cop_gc_logo_slot, cop_gc_score,
 * cop_gc_team_row) live in inc/template-tags.php so they are defined once per
 * request regardless of how many game cards render on a page.
 *
 * Team row order (2026-10-17 fix): home renders first/top, away second/
 * bottom — matches the client's official schedule PDF convention ("home
 * team is team on left"). Confirmed broken on production (Game 1: Cape
 * Coral is home but was rendering second/bottom, under Palmetto Ridge)
 * before this fix.
 */

defined( 'ABSPATH' ) || exit;

/* ── Resolve game post ── */
$size    = in_array( $attributes['size'] ?? 'list', array( 'hero', 'list', 'compact' ), true )
         ? $attributes['size'] : 'list';
$game_id = (int) ( $attributes['game_id'] ?? 0 );

if ( ! $game_id && ! empty( $attributes['game_number'] ) ) {
	$r = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'meta_query'     => array( array(
			'key'   => 'game_number',
			'value' => (int) $attributes['game_number'],
			'type'  => 'NUMERIC',
		) ),
	) );
	if ( $r ) $game_id = $r[0]->ID;
}

if ( ! $game_id ) $game_id = get_the_ID();
if ( ! $game_id ) return;

$is_premiere = get_post_type( $game_id ) === 'cop_premiere_game';

/* ── ACF fields ── */
$game_number = get_field( 'game_number', $game_id );
$acf_status  = get_field( 'status',      $game_id ) ?: 'scheduled';
$home_score  = get_field( 'home_score',  $game_id );
$away_score  = get_field( 'away_score',  $game_id );
$tipoff_raw  = get_field( 'tipoff',      $game_id );
$period      = get_field( 'period',      $game_id );
$clock       = get_field( 'clock',       $game_id );
$is_televised = get_field( 'is_televised', $game_id );
$court       = get_field( 'court',       $game_id );

// Map ACF status → display status
$status = $acf_status;
if ( $acf_status === 'in_progress' ) $status = 'live';
if ( in_array( $acf_status, array( 'postponed', 'pending' ), true ) ) $status = 'scheduled';

/* ── Resolved teams ── */
$teams   = cop_get_teams( $game_id );
$home_id = $teams['home'] ?? null;
$away_id = $teams['away'] ?? null;
$matchup = cop_matchup_label( $game_id );

$home = $home_id ? cop_gc_team_data( $home_id ) : array();
$away = $away_id ? cop_gc_team_data( $away_id ) : array();

/* ── Winner flags ── */
$home_winner = false;
$away_winner = false;
if ( $status === 'final' && $home_score !== null && $away_score !== null ) {
	$home_winner = (int) $home_score > (int) $away_score;
	$away_winner = (int) $away_score > (int) $home_score;
}

/* ── Series / round — cop_series/cop_round aren't registered for
   cop_premiere_game (it's a separate one-day event, not a Classic-week
   series), so Premiere games get a static label instead of a taxonomy
   lookup. ── */
if ( $is_premiere ) {
	$series_name = $series_short = 'Premiere';
} else {
	$series_terms = wp_get_object_terms( $game_id, 'cop_series', array( 'fields' => 'all' ) );
	$series_name  = ( $series_terms && ! is_wp_error( $series_terms ) ) ? $series_terms[0]->name : '';
	$series_short = ( $series_terms && ! is_wp_error( $series_terms ) ) ? $series_terms[0]->slug : '';
}
$series_label = $size === 'hero' ? $series_name : ( $series_short ?: $series_name );

$round_terms = wp_get_object_terms( $game_id, 'cop_round', array( 'fields' => 'all' ) );
$round_name  = ( $round_terms && ! is_wp_error( $round_terms ) ) ? $round_terms[0]->name : '';

/* ── Tipoff display ── */
$tipoff_display        = '';
$tipoff_display_compact = '';
$date_display          = '';
if ( $tipoff_raw ) {
	$dt = false;
	foreach ( array( 'd/m/Y g:i a', 'Y-m-d H:i:s', 'Y-m-d H:i' ) as $fmt ) {
		$dt = DateTime::createFromFormat( $fmt, $tipoff_raw, new DateTimeZone( 'America/New_York' ) );
		if ( $dt ) break;
	}
	if ( $dt ) {
		$tipoff_display         = $dt->format( 'g:i A' ) . ' ET';
		$tipoff_display_compact = strtoupper( $dt->format( 'D' ) ) . ' ' . $tipoff_display;
		$date_display           = $dt->format( 'D, M j' );
	} else {
		$tipoff_display         = $tipoff_raw;
		$tipoff_display_compact = $tipoff_raw;
	}
}

/* ── Footer text ── */
$footer_parts = array();
if ( $size !== 'hero' && $game_number ) $footer_parts[] = 'Game ' . $game_number;
if ( $round_name ) $footer_parts[] = $round_name;
$footer_lead = implode( ' · ', $footer_parts );

/* ── Footer action label (matches GameCard.jsx's ACTION map) ── */
$action_label = array(
	'scheduled' => 'Preview',
	'live'      => 'Follow',
	'final'     => 'Box Score',
)[ $status ] ?? 'Preview';

/* ── Big tipoff-time split for scheduled list/hero cards ── */
$time_big    = '';
$time_suffix = '';
if ( $tipoff_display ) {
	$time_big = trim( preg_replace( '/\s*(AM|PM).*$/i', '', $tipoff_display ) );
	$time_suffix = preg_match( '/(AM|PM)\s*\w*/i', $tipoff_display, $m ) ? $m[0] : 'ET';
}

/* ── Venue line (hero only) — the Premiere is a separate one-day event at
   a different venue than Classic week (Bishop Verot HS vs. Suncoast
   Arena), per the literal premiere schedule PDF — see
   [[project_build_status]]. Neither venue is a per-game field value;
   both are the single fixed venue for their respective event. ── */
$venue_line = $is_premiere
	? 'Bishop Verot High School · Fort Myers, Fla.'
	: 'Suncoast Credit Union Arena · Fort Myers, Fla.';
if ( $court ) $venue_line .= ' · Court ' . $court;

/* ── CSS classes ── */
$cls = implode( ' ', array_filter( array(
	'cop-game-card',
	"cop-game-card--{$size}",
	"cop-game-card--{$status}",
	$status === 'live' ? 'cop-game-card--live' : '',
) ) );

$home_emph = $home_winner ? 'winner' : ( $away_winner ? 'none' : 'neutral' );
$away_emph = $away_winner ? 'winner' : ( $home_winner ? 'none' : 'neutral' );
?>
<a class="<?php echo esc_attr( $cls ); ?>"
   href="<?php echo esc_url( get_permalink( $game_id ) ); ?>"
   data-game-id="<?php echo esc_attr( $game_id ); ?>">

	<?php if ( $status === 'live' ) : ?>
		<span class="cop-game-card__rail" aria-hidden="true"></span>
	<?php endif; ?>

	<?php /* ── COMPACT layout ── */ ?>
	<?php if ( $size === 'compact' ) : ?>
		<div class="cop-game-card__teams">
			<?php cop_gc_team_row( $home ?: null, $home_score, 'compact', $home_emph, $status ); ?>
			<?php cop_gc_team_row( $away ?: null, $away_score, 'compact', $away_emph, $status ); ?>
		</div>
		<div class="cop-game-card__compact-time">
			<?php if ( $status === 'live' ) : ?>
				<span class="cop-game-card__live-flag">
					<?php echo esc_html( $period ? 'Q' . $period : 'LIVE' ); ?>
					<?php if ( $clock ) echo ' ' . esc_html( $clock ); ?>
				</span>
			<?php elseif ( $status === 'final' ) : ?>
				<span class="cop-game-card__final">Final</span>
			<?php else : ?>
				<span class="cop-game-card__tipoff"><?php echo esc_html( $tipoff_display_compact ); ?></span>
			<?php endif; ?>
		</div>

	<?php /* ── LIST / HERO layout ── */ ?>
	<?php else : ?>

		<div class="cop-game-card__header">
			<div class="cop-game-card__header-left">
				<?php if ( $series_label ) : ?>
					<span class="cop-tag cop-tag--gold"><?php echo esc_html( $series_label ); ?></span>
				<?php endif; ?>
				<?php if ( $game_number && $size === 'hero' ) : ?>
					<span class="cop-game-card__game-num">Game <?php echo esc_html( $game_number ); ?></span>
				<?php endif; ?>
				<?php if ( $is_televised ) : ?>
					<span class="cop-tag cop-tag--broadcast"><?php echo cop_icon( 'tv', 11 ); // phpcs:ignore ?>TV</span>
				<?php endif; ?>
			</div>
			<div class="cop-game-card__state">
				<?php if ( $status === 'live' ) : ?>
					<span class="cop-game-card__live-flag">
						<?php echo cop_icon( 'circle', 9 ); // phpcs:ignore ?>
						<?php echo esc_html( $period ? 'Q' . $period : 'LIVE' ); ?>
						<?php if ( $clock ) echo ' · ' . esc_html( $clock ); ?>
					</span>
				<?php elseif ( $status === 'final' ) : ?>
					<span class="cop-game-card__final-flag">
						<?php echo cop_icon( 'flag', 11 ); // phpcs:ignore ?>
						Final
					</span>
				<?php else : ?>
					<span class="cop-game-card__sched-flag">
						<?php echo cop_icon( 'clock', 11 ); // phpcs:ignore ?>
						<?php if ( $date_display ) echo esc_html( $date_display ) . ' · '; ?>
						<?php echo esc_html( $tipoff_display ); ?>
					</span>
				<?php endif; ?>
			</div>
		</div>

		<?php $has_teams = $away || $home || ! $matchup; ?>

		<?php if ( $size === 'hero' && ( $date_display || $venue_line ) ) : ?>
			<div class="cop-game-card__venue-row">
				<?php if ( $date_display ) : ?>
					<span class="cop-game-card__venue-item">
						<?php echo cop_icon( 'calendar-days', 12 ); // phpcs:ignore ?>
						<?php echo esc_html( $date_display ); ?><?php if ( $tipoff_display ) echo ' · ' . esc_html( $tipoff_display ); ?>
					</span>
				<?php endif; ?>
				<span class="cop-game-card__venue-item">
					<?php echo cop_icon( 'map-pin', 12 ); // phpcs:ignore ?>
					<?php echo esc_html( $venue_line ); ?>
				</span>
			</div>
		<?php endif; ?>

		<div class="cop-game-card__teams-row">
			<div class="cop-game-card__teams">
				<?php if ( ! $away && ! $home && $matchup ) : ?>
					<div class="cop-game-card__matchup-label"><?php echo esc_html( $matchup ); ?></div>
				<?php else : ?>
					<?php cop_gc_team_row( $home ?: null, $home_score, $size, $home_emph, $status ); ?>
					<?php cop_gc_team_row( $away ?: null, $away_score, $size, $away_emph, $status ); ?>
				<?php endif; ?>
			</div>
			<?php if ( $status === 'scheduled' && $has_teams && $time_big ) : ?>
				<div class="cop-game-card__time-col">
					<span class="cop-game-card__time-big"><?php echo esc_html( $time_big ); ?></span>
					<span class="cop-game-card__time-suffix"><?php echo esc_html( $time_suffix ); ?></span>
				</div>
			<?php endif; ?>
		</div>

		<div class="cop-game-card__footer">
			<span class="cop-game-card__footer-left">
				<?php if ( $footer_lead ) : ?>
					<span class="cop-game-card__footer-lead"><?php echo esc_html( $footer_lead ); ?></span>
				<?php endif; ?>
			</span>
			<span class="cop-game-card__action">
				<?php echo esc_html( $action_label ); ?>
				<?php echo cop_icon( 'chevron-right', $size === 'hero' ? 15 : 13 ); // phpcs:ignore ?>
			</span>
		</div>

	<?php endif; ?>
</a>
