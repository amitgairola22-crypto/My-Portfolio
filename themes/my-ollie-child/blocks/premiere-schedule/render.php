<?php
/**
 * PremiereSchedule — the 7-game City of Palms Premiere card list. The
 * Premiere is a separate one-day event from the Classic (Sat, Dec. 12 at
 * Bishop Verot HS, a week before the Classic's Suncoast Arena week), per
 * the literal `2026 premiere schedule.pdf` client file — see
 * [[project_build_status]]. Follows the same chrome as blocks/team-grid
 * (cop_section_header + cop_tag footer) rather than a prototype pixel
 * match, since no prototype design exists for this page.
 */

defined( 'ABSPATH' ) || exit;

$games = get_posts( array(
	'post_type'      => 'cop_premiere_game',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'meta_value_num',
	'meta_key'       => 'game_number',
	'order'          => 'ASC',
) );
?>
<section class="cop-field cop-premiere-schedule">
	<div class="cop-field__container">
		<?php
		cop_section_header( array(
			'eyebrow' => cop_text( 'premiere_eyebrow', '8th Annual' ) . ' · ' . count( $games ) . ' ' . cop_text( 'premiere_eyebrow_games', 'games' ),
			'icon'    => 'star',
			'title'   => cop_text( 'premiere_title', 'City of Palms Premiere' ),
		) );
		?>

		<?php if ( $games ) : ?>
			<div class="cop-premiere-schedule__list">
				<?php foreach ( $games as $g ) :
					echo wp_kses_post( render_block( array(
						'blockName'  => 'cop/game-card',
						'attrs'      => array( 'game_id' => $g->ID, 'size' => 'list' ),
						'attributes' => array( 'game_id' => $g->ID, 'size' => 'list' ),
					) ) );
				endforeach; ?>
			</div>
		<?php else : ?>
			<p class="cop-schedule-empty"><?php echo cop_text( 'premiere_empty', 'No Premiere games scheduled yet.' ); ?></p>
		<?php endif; ?>

		<div class="cop-field__footer">
			<?php
			cop_tag( cop_text( 'premiere_date', 'Saturday, Dec. 12, 2026' ), 'calendar' );
			cop_tag( cop_text( 'premiere_venue', 'Bishop Verot High School' ), 'map-pin' );
			?>
			<span class="cop-field__footnote"><?php echo cop_text( 'premiere_footnote', 'Five programs also play in the Classic the following week.' ); ?></span>
		</div>
	</div>
</section>
