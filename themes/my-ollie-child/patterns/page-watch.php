<?php
/**
 * Title: Page — Watch
 * Slug: cop/page-watch
 * Description: The /watch/ page body (the hero's "How to watch" CTA target — see blocks/hero/render.php). No prototype design exists for this page. Per [[feedback_no_assumed_content]]: the "nationally televised" list below is real and live — it queries the already-seeded `is_televised` flag on cop_game, which [[project_build_status]] confirms matches the client's real schedule's own "/TV" notation on games 31, 32, 37 and 38 (renumbered 2026-10-17; was 30/31/37/38 before the client's second-Challenge-Round-game schedule update). As of the 2026-10-17 schedule PDF, games 37 (Signature Series Championship) and 38 (City of Palms Championship) are explicitly marked "/ESPN2" in the official schedule — a real, confirmed 2026 network, not historical context anymore. Games 31/32 (the semifinals) are still only marked generic "/TV" with no network named. Hero title/lede/CTA-label/broadcast-note are editable per-page via `acf-json/group_cop_hero_watch.json` (Pages → Watch → edit screen) — added per user request, 2026-10-12 — update the broadcast note here once a 2026 network is announced for the semifinals too.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location  = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

// Patterns are evaluated eagerly during the 'init' hook (confirmed via
// WP_Block_Patterns_Registry::get_all_registered(), called on every
// request by Ollie's own woocommerce-pattern filter) — before the main
// query runs, so get_queried_object_id()/get_the_ID() are unreliable
// here (always 0 at that point). Look this page up by its own fixed
// slug instead, which works regardless of request timing.
$cop_page              = get_page_by_path( 'watch' );
$cop_page_id           = $cop_page ? $cop_page->ID : 0;
$cop_hero_title1       = get_field( 'hero_title_line1', $cop_page_id ) ?: 'How to';
$cop_hero_title2       = get_field( 'hero_title_line2', $cop_page_id ) ?: 'watch';
$cop_hero_lede         = get_field( 'hero_lede', $cop_page_id ) ?: 'The fullest way to see the Classic is from inside Suncoast Credit Union Arena. A handful of marquee games also air nationally.';
$cop_hero_cta_label    = get_field( 'cta_label', $cop_page_id ) ?: 'Get tickets';
$cop_hero_broadcast    = get_field( 'broadcast_note', $cop_page_id ) ?: "The Signature Series Championship and the City of Palms Championship air nationally on ESPN2. Both semifinal games are also nationally televised; their network will be announced closer to the event.";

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
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-watch-hero__title"><?php echo esc_html( $cop_hero_title1 ); ?><br /><span><?php echo esc_html( $cop_hero_title2 ); ?></span></h1>
		<p class="cop-watch-hero__lede"><?php echo esc_html( $cop_hero_lede ); ?></p>
		<a class="cop-btn-gold cop-watch-hero__cta" href="<?php echo esc_url( home_url( '/tickets/' ) ); ?>"><?php echo cop_icon( 'ticket', 16 ); ?> <?php echo esc_html( $cop_hero_cta_label ); ?></a>
	</div>
</section>

<section class="cop-watch">
	<div class="cop-watch__container">
		<?php cop_section_header( array(
			'eyebrow' => count( $cop_tv_games ) . ' ' . cop_text( 'watch_section_eyebrow_suffix', 'games' ),
			'icon'    => 'tv',
			'title'   => cop_text( 'watch_section_title', 'Nationally televised' ),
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
			<p class="cop-watch__note"><?php echo esc_html( $cop_hero_broadcast ); ?></p>
		<?php else : ?>
			<p class="cop-schedule-empty"><?php echo cop_text( 'watch_empty', 'No nationally televised games announced yet.' ); ?></p>
		<?php endif; ?>

		<div class="cop-recruits-cta">
			<?php echo cop_icon( 'map-pin', 20, 'cop-recruits-cta__icon' ); ?>
			<div class="cop-recruits-cta__text">
				<span class="cop-recruits-cta__title"><?php echo cop_text( 'watch_arena_title', 'Suncoast Credit Union Arena' ); ?></span>
				<span class="cop-recruits-cta__note"><?php echo cop_text( 'watch_arena_note', 'Every game of the Classic, Signature, Sunshine, Tipoff and Thimlar brackets is played live, in person, all six days.' ); ?></span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/scores/' ) ); ?>">Full schedule <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>
	</div>
</section>
