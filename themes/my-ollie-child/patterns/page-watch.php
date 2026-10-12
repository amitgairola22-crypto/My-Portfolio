<?php
/**
 * Title: Page — Watch
 * Slug: cop/page-watch
 * Description: The /watch/ page body (the hero's "How to watch" CTA target — see blocks/hero/render.php). No prototype design exists for this page. Per [[feedback_no_assumed_content]]: the "nationally televised" list below is real and live — it queries the already-seeded `is_televised` flag on cop_game, which [[project_build_status]] confirms matches the client's real schedule's own "/TV" notation on games 30, 31, 37 and 38. What is deliberately NOT stated as fact is a 2026 broadcast network/channel: checked the client's real live site (see [[reference_real_site]]) and found it publishes a dedicated page per televised game each year titled "Game N (ESPN2) – DAY" (confirmed real for 2025's games 36/37, e.g. /games/game-37-2025/), but no equivalent 2026 page exists yet (checked /games/game-30-2026/ through game-38-2026/, all 404) — so ESPN2 is kept here only as verified historical context ("has aired on"), never asserted as this year's channel.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';

$cop_tv_games = get_posts( array(
	'post_type'      => 'cop_game',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_key'       => 'is_televised',
	'meta_value'     => '1',
) );
usort( $cop_tv_games, function ( $a, $b ) {
	return (int) get_field( 'game_number', $a->ID ) - (int) get_field( 'game_number', $b->ID );
} );
?>
<section class="cop-watch-hero">
	<div class="cop-watch-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · Fort Myers, Florida' ); ?></span>
		</div>
		<h1 class="cop-watch-hero__title">How to<br /><span>watch</span></h1>
		<p class="cop-watch-hero__lede">The fullest way to see the Classic is from inside Suncoast Credit Union Arena. A handful of marquee games also air nationally.</p>
		<a class="cop-btn-gold cop-watch-hero__cta" href="<?php echo esc_url( get_field( 'tickets_url', 'option' ) ?: home_url( '/tickets/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo cop_icon( 'ticket', 16 ); ?> Get tickets</a>
	</div>
</section>

<section class="cop-watch">
	<div class="cop-watch__container">
		<?php cop_section_header( array(
			'eyebrow' => count( $cop_tv_games ) . ' games',
			'icon'    => 'tv',
			'title'   => 'Nationally televised',
		) ); ?>

		<?php if ( $cop_tv_games ) : ?>
			<div class="cop-watch__list">
				<?php foreach ( $cop_tv_games as $g ) :
					echo wp_kses_post( render_block( array(
						'blockName'  => 'cop/game-card',
						'attrs'      => array( 'game_id' => $g->ID, 'size' => 'list' ),
						'attributes' => array( 'game_id' => $g->ID, 'size' => 'list' ),
					) ) );
				endforeach; ?>
			</div>
			<p class="cop-watch__note">Broadcast partner and channel for 2026 will be announced closer to the event. In past editions, the Classic's nationally televised games have aired on ESPN2.</p>
		<?php else : ?>
			<p class="cop-schedule-empty">No nationally televised games announced yet.</p>
		<?php endif; ?>

		<div class="cop-recruits-cta">
			<?php echo cop_icon( 'map-pin', 20, 'cop-recruits-cta__icon' ); ?>
			<div class="cop-recruits-cta__text">
				<span class="cop-recruits-cta__title">Suncoast Credit Union Arena</span>
				<span class="cop-recruits-cta__note">Every game of the Classic, Signature, Sunshine, Tipoff and Thimlar brackets is played live, in person, all six days.</span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/scores/' ) ); ?>">Full schedule <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>
	</div>
</section>
