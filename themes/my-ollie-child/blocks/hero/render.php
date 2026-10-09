<?php
/**
 * Homepage hero — decompiled from ui_kits/site-desktop/HomeHero.jsx
 * (entry 645fd72d in the 06-standalone Desktop Site bundle; confirmed
 * live by serving handoff/06-standalone/ and opening
 * "01 Desktop Site.html" directly — HomeHero isn't called from within
 * HomeScreen.jsx's own source, so it wasn't obvious from source alone
 * that it's the real composed homepage's lead section). Two-column
 * layout: brand copy + CTAs + tags on the left, a "Defending champion"
 * result panel on the right. Used on both home-preseason.php and
 * home-tournament.php.
 *
 * Countdown tiles (a later addition, not in HomeHero.jsx) only make
 * sense pre-tournament — skipped outside the preseason phase rather
 * than showing a frozen/zeroed countdown once tournament_start passes.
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
foreach ( $cop_team_posts as $p ) {
	$slugs = wp_get_object_terms( $p->ID, 'cop_series', array( 'fields' => 'slugs' ) );
	if ( $slugs ) {
		$cop_program_count++;
	}
}

$cop_milestone    = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label   = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
$cop_tickets_url  = get_field( 'tickets_url', 'option' ) ?: '#';
?>
<section class="cop-hero">
	<div class="cop-hero__bg">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-preseason.webp' ); ?>" alt="" />
	</div>
	<div class="cop-hero__scrim" aria-hidden="true"></div>
	<div class="cop-hero__bottom-fade" aria-hidden="true"></div>
	<div class="cop-hero__inner">
		<div class="cop-hero__main">
			<div class="cop-hero__kicker">
				<span class="cop-hero__kicker-line"></span>
				<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label ); ?></span>
			</div>

			<h1 class="cop-hero__title">City of Palms<br /><span>Classic</span></h1>

			<p class="cop-hero__lede">Twenty-eight of the nation's best high school programs meet in Fort Myers for six days of basketball at Suncoast Credit Union Arena.</p>

			<?php if ( cop_current_phase() === 'preseason' ) : ?>
				<?php echo do_blocks( '<!-- wp:cop/countdown /-->' ); // phpcs:ignore ?>
			<?php endif; ?>

			<div class="cop-hero__actions">
				<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo cop_icon( 'ticket', 16 ); ?> Get tickets</a>
				<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/scores/' ) ); ?>">Full schedule <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
				<a class="cop-btn-ghost cop-btn-ghost--lg" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>"><?php echo cop_icon( 'tv', 16 ); ?> How to watch</a>
			</div>

			<div class="cop-hero__tags">
				<?php
				cop_tag( $cop_date_label, 'calendar' );
				cop_tag( $cop_program_count . ' programs', 'users' );
				cop_tag( 'Fort Myers, Fla.', 'map-pin' );
				cop_tag( 'ESPN2', 'tv', 'broadcast' );
				cop_tag( 'NBA TV', 'tv', 'broadcast' );
				?>
			</div>
		</div>

		<aside class="cop-hero__panel">
			<div class="cop-hero__panel-eyebrow">Defending champion · 2025</div>
			<div class="cop-hero__panel-body">
				<?php echo cop_icon( 'trophy', 30 ); // phpcs:ignore ?>
				<div class="cop-hero__panel-text">
					<span class="cop-hero__panel-team">Paul VI Catholic HS (Va.)</span>
					<span class="cop-hero__panel-note">Beat Stepinac 57–53 in the final</span>
				</div>
			</div>
			<div class="cop-hero__panel-actions">
				<a class="cop-btn-gold" href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>">Championship box score</a>
				<a class="cop-btn-secondary" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer">Tickets for 2026</a>
			</div>
		</aside>
	</div>
</section>
