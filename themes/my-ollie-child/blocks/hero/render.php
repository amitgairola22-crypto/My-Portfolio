<?php
/**
 * Homepage hero — two different designs selected by tournament phase,
 * both decompiled from the 06-standalone bundle (confirmed by serving
 * handoff/06-standalone/ and opening each standalone page directly, not
 * just reading source):
 *
 * - Preseason: CountdownHero from ui_kits/site-desktop/HomeAlt.jsx —
 *   confirmed as "03 Homepage - Preseason.html"'s actual lead section
 *   (HomePreseason.jsx composes CountdownHero → FieldFormat →
 *   SponsorRibbon → PresentingBand → SponsorWall). Single-column,
 *   centered, countdown tiles, "Future NBA on display" title, merged
 *   "28 programs · 5 series" + "Defending champion" tags inline.
 * - In-tournament / recap: HomeHero.jsx — confirmed as "01 Desktop
 *   Site.html"'s composed default homepage lead section. Two-column,
 *   left-aligned, "City of Palms / Classic" title, no countdown, a
 *   separate "Defending champion" result panel on the right.
 *
 * Countdown tiles only render in the preseason phase — once
 * tournament_start passes they'd freeze at 00:00:00:00 and the caption
 * would still say "counting down", which is nonsensical mid-tournament.
 *
 * "Defending champion: Paul VI Catholic (Va.), beat Stepinac 57–53" is
 * the prototype's own literal text in both designs. Per user instruction
 * (2026-10-09) kept as-is pending client confirmation — neither the
 * client's real site's Past Winners page nor Client Assets/Donnie
 * Information/cop 2025 how they finished.pdf confirms this specific
 * result (both schools ARE real 2025 Traditional Bracket participants
 * per that PDF, just not the confirmed champion/score). See
 * [[reference_real_site]].
 *
 * Panel content now reads from cop_2025_championship() (inc/template-tags.php),
 * 2026-10-24 — same result, same fallback text, but editable in wp-admin
 * instead of hardcoded here. Fields live on Site Settings → Last Year tab
 * (not the `/year/2025/` page — tried that first, but moved per user
 * decision since this data never actually renders on that page itself,
 * only here and on the homepage's Last Year's Championship card; Site
 * Settings is also where that card's own rankings/leaders sidebar fields
 * already live, so one screen covers the whole section now). See
 * blocks/last-year-championship/render.php, which reads the same fields.
 */

defined( 'ABSPATH' ) || exit;

$cop_year_id = get_field( 'current_year', 'option' );

$cop_team_posts = get_posts( array(
	'post_type'      => 'cop_team',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'tax_query'      => $cop_year_id ? array( array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $cop_year_id,
	) ) : array(),
) );

$cop_program_count = 0;
$cop_series_seen   = array();
foreach ( $cop_team_posts as $p ) {
	$slugs = wp_get_object_terms( $p->ID, 'cop_series', array( 'fields' => 'slugs' ) );
	if ( $slugs ) {
		$cop_program_count++;
		$cop_series_seen[ $slugs[0] ] = true;
	}
}

$cop_milestone   = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label  = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
$cop_tickets_url = home_url( '/tickets/' );
$cop_phase       = cop_current_phase();

// "53rd Annual" (the kicker's ordinal form) -> "53 years" (the preseason
// lede's cardinal form, matching HomeAlt.jsx's "Fifty years of..."
// structure with the real figure substituted for its hardcoded "Fifty").
$cop_milestone_years = preg_match( '/\d+/', $cop_milestone, $m ) ? $m[0] . ' years' : $cop_milestone;
?>
<section class="cop-hero<?php echo $cop_phase === 'preseason' ? '' : ' cop-hero--split'; ?>">
	<div class="cop-hero__bg">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-preseason.webp' ); ?>" alt="" />
	</div>
	<div class="cop-hero__scrim" aria-hidden="true"></div>

	<?php if ( $cop_phase === 'preseason' ) : ?>

		<div class="cop-hero__container">
			<div class="cop-hero__kicker">
				<span class="cop-hero__kicker-line"></span>
				<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label . ' · Fort Myers' ); ?></span>
				<span class="cop-hero__kicker-line"></span>
			</div>

			<h1 class="cop-hero__title"><?php echo cop_text( 'hero_preseason_title', 'Future <span>NBA</span><br />on display' ); ?></h1>

			<p class="cop-hero__lede"><?php echo cop_text( 'hero_preseason_lede', esc_html( ucfirst( $cop_milestone_years ) ) . ' of the nation\'s #1 high school basketball tournament. Twenty-eight programs return to Suncoast Credit Union Arena December 18&#8211;23 &#8212; six days, five series, one championship.' ); ?></p>

			<?php echo do_blocks( '<!-- wp:cop/countdown /-->' ); // phpcs:ignore ?>

			<div class="cop-hero__actions">
				<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_url ); ?>"><?php echo cop_icon( 'ticket', 16 ); ?> Get tickets</a>
				<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>">2025 results <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
				<div class="cop-hero__watch-cta">
					<a class="cop-btn-ghost cop-btn-ghost--lg" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>"><?php echo cop_icon( 'tv', 16 ); ?> How to watch</a>
					<span class="cop-hero__watch-note"><?php echo cop_text( 'hero_watch_note', 'Some games will be available to watch. We&#8217;ll provide more details as we get closer to the start of the tournament.' ); ?></span>
				</div>
			</div>

			<div class="cop-hero__tags">
				<?php
				cop_tag( $cop_program_count . ' programs · ' . count( $cop_series_seen ) . ' series', 'users' );
				cop_tag( cop_text( 'hero_preseason_defending_champ', 'Defending champion: Paul VI Catholic (Va.)' ), 'trophy' );
				cop_tag( cop_text( 'hero_preseason_venue', 'Suncoast Credit Union Arena' ), 'map-pin' );
				cop_tag( cop_text( 'hero_preseason_broadcast_1', 'ESPN2' ), 'tv', 'broadcast' );
				cop_tag( cop_text( 'hero_preseason_broadcast_2', 'NBA TV' ), 'tv', 'broadcast' );
				?>
			</div>
		</div>

	<?php else : ?>

		<div class="cop-hero__bottom-fade" aria-hidden="true"></div>
		<div class="cop-hero__inner">
			<div class="cop-hero__main">
				<div class="cop-hero__kicker">
					<span class="cop-hero__kicker-line"></span>
					<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label ); ?></span>
				</div>

				<h1 class="cop-hero__title"><?php echo cop_text( 'hero_tournament_title', 'City of Palms<br /><span>Classic</span>' ); ?></h1>

				<p class="cop-hero__lede"><?php echo cop_text( 'hero_tournament_lede', 'Twenty-eight of the nation\'s best high school programs meet in Fort Myers for six days of basketball at Suncoast Credit Union Arena.' ); ?></p>

				<div class="cop-hero__actions">
					<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_url ); ?>"><?php echo cop_icon( 'ticket', 16 ); ?> Get tickets</a>
					<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/scores/' ) ); ?>">Full schedule <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
					<div class="cop-hero__watch-cta">
					<a class="cop-btn-ghost cop-btn-ghost--lg" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>"><?php echo cop_icon( 'tv', 16 ); ?> How to watch</a>
					<span class="cop-hero__watch-note"><?php echo cop_text( 'hero_watch_note', 'Some games will be available to watch. We&#8217;ll provide more details as we get closer to the start of the tournament.' ); ?></span>
				</div>
				</div>

				<div class="cop-hero__tags">
					<?php
					cop_tag( $cop_date_label, 'calendar' );
					cop_tag( $cop_program_count . ' ' . cop_text( 'hero_tournament_programs_label', 'programs' ), 'users' );
					cop_tag( cop_text( 'hero_tournament_location', 'Fort Myers, Fla.' ), 'map-pin' );
					cop_tag( cop_text( 'hero_tournament_broadcast_1', 'ESPN2' ), 'tv', 'broadcast' );
					cop_tag( cop_text( 'hero_tournament_broadcast_2', 'NBA TV' ), 'tv', 'broadcast' );
					?>
				</div>
			</div>

			<?php $cop_y25 = cop_2025_championship(); ?>
			<aside class="cop-hero__panel">
				<div class="cop-hero__panel-eyebrow"><?php echo cop_text( 'hero_panel_eyebrow', 'Defending champion · 2025' ); ?></div>
				<div class="cop-hero__panel-body">
					<?php echo cop_icon( 'trophy', 30 ); // phpcs:ignore ?>
					<div class="cop-hero__panel-text">
						<span class="cop-hero__panel-team"><?php echo esc_html( $cop_y25['y25_champion_name'] ); ?></span>
						<span class="cop-hero__panel-note">Beat <?php echo esc_html( $cop_y25['y25_runner_up_short_name'] ); ?> <?php echo esc_html( $cop_y25['y25_champion_score'] ); ?>&ndash;<?php echo esc_html( $cop_y25['y25_runner_up_score'] ); ?> in the final</span>
					</div>
				</div>
				<div class="cop-hero__panel-actions">
					<a class="cop-btn-gold" href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>">Championship box score</a>
					<a class="cop-btn-secondary" href="<?php echo esc_url( $cop_tickets_url ); ?>">Tickets for 2026</a>
				</div>
			</aside>
		</div>

	<?php endif; ?>
</section>
