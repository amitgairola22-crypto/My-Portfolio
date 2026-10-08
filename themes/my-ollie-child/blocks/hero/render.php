<?php
/**
 * CountdownHero, decompiled from ui_kits/site-desktop/HomeAlt.jsx (reused
 * by PreseasonHome). Wraps the countdown tiles block; programs/series
 * counts are computed from the real field, not copied from the prototype's
 * own hardcoded "28 programs · 5 series" string.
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

$cop_milestone  = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
$cop_tickets_url = get_field( 'tickets_url', 'option' ) ?: '#';
?>
<section class="cop-hero">
	<div class="cop-hero__bg">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-preseason.webp' ); ?>" alt="" />
	</div>
	<div class="cop-hero__scrim" aria-hidden="true"></div>
	<div class="cop-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label . ' · Fort Myers' ); ?></span>
			<span class="cop-hero__kicker-line"></span>
		</div>

		<h1 class="cop-hero__title">Future <span>NBA</span><br />on display</h1>

		<p class="cop-hero__lede">Fifty years of the nation's #1 high school basketball tournament. Twenty-eight programs return to Suncoast Credit Union Arena December 18–23 — six days, five series, one championship.</p>

		<?php echo do_blocks( '<!-- wp:cop/countdown /-->' ); // phpcs:ignore ?>

		<div class="cop-hero__actions">
			<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo cop_icon( 'ticket', 16 ); ?> Get tickets</a>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/schedule/2025-results/' ) ); ?>">2025 results <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
			<a class="cop-btn-ghost cop-btn-ghost--lg" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>"><?php echo cop_icon( 'tv', 16 ); ?> How to watch</a>
		</div>

		<div class="cop-hero__tags">
			<?php
			cop_tag( $cop_program_count . ' programs · ' . count( $cop_series_seen ) . ' series', 'users' );
			cop_tag( 'Defending champion: Paul VI Catholic (Va.)', 'trophy' );
			cop_tag( 'Suncoast Credit Union Arena', 'map-pin' );
			cop_tag( 'ESPN2', 'tv', 'broadcast' );
			cop_tag( 'NBA TV', 'tv', 'broadcast' );
			?>
		</div>
	</div>
</section>
