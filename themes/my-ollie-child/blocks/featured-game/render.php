<?php
/**
 * Featured Game — hero-size game card for the tournament homepage.
 * Priority: live game → most recent final → Classic Championship (gm 37) → game #1.
 */

defined( 'ABSPATH' ) || exit;

$year_option = get_field( 'current_year', 'option' );
$tax_q = $year_option ? array( array(
	'taxonomy' => 'cop_year',
	'field'    => 'term_id',
	'terms'    => (int) $year_option,
) ) : array();

$featured_id = null;

foreach ( array( 'in_progress', 'final' ) as $try_status ) {
	if ( $featured_id ) break;
	$r = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'orderby'        => 'meta_value_num',
		'meta_key'       => 'game_number',
		'order'          => 'DESC',
		'tax_query'      => $tax_q,
		'meta_query'     => array( array( 'key' => 'status', 'value' => $try_status ) ),
	) );
	if ( $r ) $featured_id = $r[0]->ID;
}

// Fallback: game #37 (Championship), else first game
if ( ! $featured_id ) {
	foreach ( array( 37, 1 ) as $gn ) {
		$r = get_posts( array(
			'post_type'      => 'cop_game',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'meta_query'     => array( array( 'key' => 'game_number', 'value' => $gn, 'type' => 'NUMERIC' ) ),
		) );
		if ( $r ) { $featured_id = $r[0]->ID; break; }
	}
}

if ( ! $featured_id ) return;

$eyebrow = 'Featured game';
$status  = get_field( 'status', $featured_id );
if ( $status === 'in_progress' ) $eyebrow = 'Live now';
elseif ( $status === 'final' )   $eyebrow = 'Final';
?>
<section class="cop-tournament-featured">
	<div class="cop-tournament-featured__inner">
		<?php cop_section_header( array(
			'eyebrow' => $eyebrow,
			'icon'    => $status === 'final' ? 'trophy' : 'clock',
			'title'   => 'City of Palms Classic',
			'level'   => 2,
		) ); ?>
		<?php echo render_block( array(
			'blockName'  => 'cop/game-card',
			'attrs'      => array( 'game_id' => $featured_id, 'size' => 'hero' ),
			'attributes' => array( 'game_id' => $featured_id, 'size' => 'hero' ),
		) ); // phpcs:ignore ?>
	</div>
</section>
