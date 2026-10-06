<?php
/**
 * Countdown tiles. Target is the real first tip-off (game #1's `tipoff`
 * field, set during the 2026 field import) rather than a guessed time, so
 * this stays accurate if the schedule ever shifts — falls back to the
 * ACF options `tournament_start` date at a nominal early-afternoon tip if
 * no games are seeded yet.
 */

defined( 'ABSPATH' ) || exit;

$cop_tz = new DateTimeZone( 'America/New_York' );

$cop_target = null;
$cop_first_game = get_posts( array(
	'post_type'      => 'cop_game',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
	'meta_key'       => 'game_number',
	'orderby'        => 'meta_value_num',
	'order'          => 'ASC',
) );
if ( $cop_first_game ) {
	// `false` for the format arg returns ACF's raw stored value
	// ("Y-m-d H:i:s") instead of the "18/12/2026 1:45 pm" display format.
	$cop_tipoff = get_field( 'tipoff', $cop_first_game[0]->ID, false );
	if ( $cop_tipoff ) {
		$cop_target = DateTime::createFromFormat( 'Y-m-d H:i:s', $cop_tipoff, $cop_tz );
	}
}
if ( ! $cop_target ) {
	$cop_start = get_field( 'tournament_start', 'option' );
	$cop_target = $cop_start ? new DateTime( $cop_start . ' 13:00:00', $cop_tz ) : new DateTime( '2026-12-18 13:00:00', $cop_tz );
}

$cop_now = new DateTime( 'now', $cop_tz );
$cop_diff_seconds = max( 0, $cop_target->getTimestamp() - $cop_now->getTimestamp() );
$cop_d = floor( $cop_diff_seconds / 86400 );
$cop_h = floor( $cop_diff_seconds / 3600 ) % 24;
$cop_m = floor( $cop_diff_seconds / 60 ) % 60;
$cop_s = $cop_diff_seconds % 60;

$cop_units = array(
	array( 'Days', $cop_d ),
	array( 'Hours', $cop_h ),
	array( 'Minutes', $cop_m ),
	array( 'Seconds', $cop_s ),
);

$cop_caption = 'Counting down to opening tip · ' . $cop_target->format( 'l, F j, Y' );
?>
<div class="cop-countdown" data-target="<?php echo esc_attr( $cop_target->format( 'c' ) ); ?>">
	<div class="cop-countdown__tiles">
		<?php foreach ( $cop_units as $cop_unit ) : ?>
			<div class="cop-countdown__tile">
				<span class="cop-countdown__value" data-unit="<?php echo esc_attr( strtolower( $cop_unit[0] ) ); ?>"><?php echo esc_html( str_pad( (string) $cop_unit[1], 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="cop-countdown__label"><?php echo esc_html( $cop_unit[0] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<p class="cop-countdown__caption"><?php echo esc_html( $cop_caption ); ?></p>
</div>
