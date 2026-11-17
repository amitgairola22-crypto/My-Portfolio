<?php
/**
 * Title: Page — Recruits
 * Slug: cop/page-recruits
 * Description: The /recruits/ page body. No prototype design exists for this page (same situation as the Premiere pages) — follows the site's own established chrome (cop_section_header + card grid) instead of a pixel match. Content is literal, already-seeded 2026 data: each of the 28 Classic-week programs' own `top_players` repeater on cop_team (the tournament's own "TOP PLAYERS" list per team, from the client PDFs — see [[project_build_status]]), grouped by series the same way blocks/team-grid/render.php does. Per [[feedback_no_assumed_content]], deliberately does NOT use the separate cop_player CPT (no posts have been seeded there yet) and does NOT attempt a "national recruiting rankings" framing this project has no real source for — that's the adjacent /recruits/commitments/ page instead. Hero title/lede are editable per-page via `acf-json/group_cop_hero_recruits.json` (Pages → Recruits → edit screen) — added per user request, 2026-10-12 — falling back to the text below (and the lede's live player/team counts) when left blank.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location  = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$cop_series_short = array(
	'classic'   => 'Classic',
	'signature' => 'Signature',
	'sunshine'  => 'Sunshine',
	'tipoff'    => 'Tipoff',
	'thimlar'   => 'Thimlar',
);
$cop_series_order = array( 'classic', 'signature', 'sunshine', 'tipoff', 'thimlar' );

$cop_year_id = get_field( 'current_year', 'option' );

$cop_team_posts = get_posts( array(
	'post_type'      => 'cop_team',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
	'tax_query'      => $cop_year_id ? array( array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $cop_year_id,
	) ) : array(),
) );

$cop_teams = array();
foreach ( $cop_team_posts as $p ) {
	$top_players = get_field( 'top_players', $p->ID );
	if ( ! $top_players ) {
		continue;
	}
	$cop_series_terms = wp_get_object_terms( $p->ID, 'cop_series', array( 'fields' => 'slugs' ) );
	$cop_series_slug  = $cop_series_terms ? $cop_series_terms[0] : '';
	if ( ! $cop_series_slug ) {
		continue;
	}
	$cop_teams[] = array(
		'id'          => $p->ID,
		'short_name'  => get_field( 'short_name', $p->ID ) ?: $p->post_title,
		'series'      => $cop_series_slug,
		'top_players' => $top_players,
		'permalink'   => get_permalink( $p->ID ),
	);
}

usort( $cop_teams, function ( $a, $b ) use ( $cop_series_order ) {
	$ai = array_search( $a['series'], $cop_series_order, true );
	$bi = array_search( $b['series'], $cop_series_order, true );
	if ( $ai !== $bi ) {
		return $ai - $bi;
	}
	return strcasecmp( $a['short_name'], $b['short_name'] );
} );

$cop_player_count = 0;
foreach ( $cop_teams as $t ) {
	$cop_player_count += count( $t['top_players'] );
}

// Patterns are evaluated eagerly during the 'init' hook (confirmed via
// WP_Block_Patterns_Registry::get_all_registered(), called on every
// request by Ollie's own woocommerce-pattern filter) — before the main
// query runs, so get_queried_object_id()/get_the_ID() are unreliable
// here (always 0 at that point). Look this page up by its own fixed
// slug instead, which works regardless of request timing.
$cop_page        = get_page_by_path( 'recruits' );
$cop_page_id     = $cop_page ? $cop_page->ID : 0;
$cop_hero_title1 = get_field( 'hero_title_line1', $cop_page_id ) ?: 'Who to watch';
$cop_hero_title2 = get_field( 'hero_title_line2', $cop_page_id ) ?: 'in the 2026 field';
$cop_hero_lede   = get_field( 'hero_lede', $cop_page_id ) ?: sprintf(
	"Every program's own list of top players, as submitted for the 2026 Classic, Signature, Sunshine, Tipoff and Thimlar brackets — %d names across %d teams.",
	$cop_player_count,
	count( $cop_teams )
);
?>
<section class="cop-recruits-hero">
	<div class="cop-recruits-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-recruits-hero__title"><?php echo esc_html( $cop_hero_title1 ); ?><br /><span><?php echo esc_html( $cop_hero_title2 ); ?></span></h1>
		<p class="cop-recruits-hero__lede"><?php echo esc_html( $cop_hero_lede ); ?></p>
	</div>
</section>

<section class="cop-recruits">
	<div class="cop-recruits__container">
		<?php cop_section_header( array(
			'eyebrow' => cop_text( 'recruits_section_eyebrow', 'The 2026 field' ),
			'icon'    => 'star',
			'title'   => cop_text( 'recruits_section_title', 'Top players by team' ),
		) ); ?>

		<?php if ( $cop_teams ) : ?>
			<div class="cop-recruits__teams">
				<?php foreach ( $cop_teams as $t ) : ?>
					<article class="cop-recruits__team">
						<div class="cop-recruits__team-head">
							<span class="cop-recruits__team-series"><?php echo esc_html( $cop_series_short[ $t['series'] ] ?? $t['series'] ); ?></span>
							<h3 class="cop-recruits__team-name"><a href="<?php echo esc_url( $t['permalink'] ); ?>"><?php echo esc_html( $t['short_name'] ); ?></a></h3>
						</div>
						<div class="cop-recruits__players">
							<?php foreach ( $t['top_players'] as $p ) :
								$pname = $p['player_name'] ?? '';
								$pmeta = implode( ' · ', array_filter( array( $p['player_meta'] ?? '', $p['player_note'] ?? '' ) ) );
								?>
								<div class="cop-recruits__player">
									<span class="cop-recruits__player-name"><?php echo esc_html( $pname ); ?></span>
									<?php if ( $pmeta ) : ?>
										<span class="cop-recruits__player-meta"><?php echo esc_html( $pmeta ); ?></span>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="cop-schedule-empty"><?php echo cop_text( 'recruits_empty', 'No team recruit lists published yet.' ); ?></p>
		<?php endif; ?>

		<div class="cop-recruits-cta">
			<?php echo cop_icon( 'graduation-cap', 20, 'cop-recruits-cta__icon' ); ?>
			<div class="cop-recruits-cta__text">
				<span class="cop-recruits-cta__title"><?php echo cop_text( 'recruits_cta_title', 'Division I commitments &amp; signings' ); ?></span>
				<span class="cop-recruits-cta__note"><?php echo cop_text( 'recruits_cta_note', "The tournament&#8217;s own national commitments tracker &#8212; every senior who has signed or verbally committed." ); ?></span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/recruits/commitments/' ) ); ?>">Commitments <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>
	</div>
</section>
