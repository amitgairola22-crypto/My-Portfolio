<?php
/**
 * ScheduleTable — DayStrip tabs + 2-column game grid.
 * Decompiled from HomeScreen.jsx (DayStrip + cop-games grid, entry
 * 69357250 in the 06-standalone Desktop Site bundle).
 *
 * All games are rendered server-side grouped by day; view.js toggles
 * visibility on tab click so no REST round-trip is needed.
 *
 * `limit` (per-day game cap) and `id_prefix` (element-id namespacing)
 * added 2026-10-24 so this same block can be rendered twice on the
 * in-tournament homepage — once compact (nested in
 * blocks/last-year-championship/render.php, matching the prototype's own
 * "Results" placement there) and once in full (this block's normal
 * standalone placement lower on the page). view.js already scopes tab
 * clicks per `.cop-schedule-table` instance via querySelectorAll, so the
 * two instances don't interfere functionally — id_prefix only avoids
 * literal duplicate `id`/`aria-controls` attributes between the two.
 */

defined( 'ABSPATH' ) || exit;

$series_slug = sanitize_key( $attributes['series_slug'] ?? '' );
$limit       = max( 0, (int) ( $attributes['limit'] ?? 0 ) );
$id_prefix   = sanitize_html_class( $attributes['id_prefix'] ?? '' );

/* ── Query games for current year ── */
$year_option = get_field( 'current_year', 'option' );
$tax_q = array();
if ( $year_option ) {
	$tax_q[] = array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $year_option,
	);
}
if ( $series_slug ) {
	$tax_q[] = array(
		'taxonomy' => 'cop_series',
		'field'    => 'slug',
		'terms'    => $series_slug,
	);
}

$all_games = get_posts( array(
	'post_type'      => 'cop_game',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'meta_value_num',
	'meta_key'       => 'game_number',
	'order'          => 'ASC',
	'tax_query'      => $tax_q ?: array(),
) );

if ( ! $all_games ) {
	echo '<p class="cop-schedule-empty">No games scheduled yet.</p>';
	return;
}

/* ── Group games by date (from tipoff field) ── */
$days_map  = array(); // 'YYYY-MM-DD' => array of post IDs
$day_meta  = array(); // 'YYYY-MM-DD' => array( weekday, date_num, has_live )

foreach ( $all_games as $game ) {
	$tipoff = get_field( 'tipoff', $game->ID );
	$status = get_field( 'status', $game->ID ) ?: 'scheduled';
	$ymd    = '';
	if ( $tipoff ) {
		$dt = false;
		foreach ( array( 'd/m/Y g:i a', 'Y-m-d H:i:s', 'Y-m-d H:i' ) as $fmt ) {
			$dt = DateTime::createFromFormat( $fmt, $tipoff, new DateTimeZone( 'America/New_York' ) );
			if ( $dt ) break;
		}
		if ( $dt ) $ymd = $dt->format( 'Y-m-d' );
	}
	if ( ! $ymd ) $ymd = '0000-00-00'; // ungrouped
	$days_map[ $ymd ][] = $game->ID;
	if ( ! isset( $day_meta[ $ymd ] ) && $dt ?? false ) {
		$day_meta[ $ymd ] = array(
			'weekday'  => $dt->format( 'D' ),
			'date_num' => $dt->format( 'j' ),
			'has_live' => false,
		);
	}
	if ( $status === 'in_progress' && isset( $day_meta[ $ymd ] ) ) {
		$day_meta[ $ymd ]['has_live'] = true;
	}
}

ksort( $days_map );
unset( $days_map['0000-00-00'] ); // drop games with no parseable tipoff
$sorted_days = array_keys( $days_map );
$active_day  = $sorted_days[0] ?? '';

// Prefer today's date if it's a game day
$today = ( new DateTime( 'now', new DateTimeZone( 'America/New_York' ) ) )->format( 'Y-m-d' );
if ( isset( $days_map[ $today ] ) ) $active_day = $today;

// Prefer the day with live games (overrides today/first-day defaults)
foreach ( $sorted_days as $ymd ) {
	if ( ! empty( $day_meta[ $ymd ]['has_live'] ) ) {
		$active_day = $ymd;
		break;
	}
}
?>

<div class="cop-schedule-table" data-active="<?php echo esc_attr( $active_day ); ?>">

	<?php /* ── DayStrip tabs ── */ ?>
	<div class="cop-day-strip" role="tablist" aria-label="Tournament days">
		<?php foreach ( $sorted_days as $ymd ) :
			$meta = $day_meta[ $ymd ] ?? array( 'weekday' => '?', 'date_num' => '?', 'has_live' => false );
			$on   = $ymd === $active_day;
		?>
			<button
				class="cop-day-tab<?php echo $on ? ' cop-day-tab--active' : ''; ?>"
				data-day="<?php echo esc_attr( $ymd ); ?>"
				role="tab"
				aria-selected="<?php echo $on ? 'true' : 'false'; ?>"
				aria-controls="cop-day-panel-<?php echo esc_attr( $id_prefix . $ymd ); ?>"
				<?php if ( $on ) echo 'aria-current="date"'; ?>
			>
				<span class="cop-day-tab__weekday"><?php echo esc_html( $meta['weekday'] ); ?></span>
				<span class="cop-day-tab__date"><?php echo esc_html( $meta['date_num'] ); ?></span>
				<?php if ( $meta['has_live'] ) : ?>
					<span class="cop-day-tab__live" aria-hidden="true"></span>
				<?php endif; ?>
			</button>
		<?php endforeach; ?>
	</div>

	<?php /* ── Day panels ── */ ?>
	<?php foreach ( $sorted_days as $ymd ) :
		$game_ids = $days_map[ $ymd ];
		if ( $limit ) {
			$game_ids = array_slice( $game_ids, 0, $limit );
		}
		$hidden   = $ymd !== $active_day;
	?>
		<div
			class="cop-day-panel"
			id="cop-day-panel-<?php echo esc_attr( $id_prefix . $ymd ); ?>"
			data-day="<?php echo esc_attr( $ymd ); ?>"
			role="tabpanel"
			<?php if ( $hidden ) echo 'hidden'; ?>
		>
			<div class="cop-games-grid">
				<?php foreach ( $game_ids as $gid ) :
					echo wp_kses_post( render_block( array(
						'blockName'  => 'cop/game-card',
						'attrs'      => array( 'game_id' => $gid, 'size' => 'list' ),
						'attributes' => array( 'game_id' => $gid, 'size' => 'list' ),
					) ) );
				endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>

</div>
