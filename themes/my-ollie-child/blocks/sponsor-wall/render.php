<?php
/**
 * SponsorRibbon + SponsorWall, decompiled from
 * ui_kits/site-desktop/HomeAlt.jsx. Logos, tiers and order come from the
 * seeded cop_sponsor posts (cop_sponsor_tier: official/supporting), not
 * hardcoded — see [[feedback_no_assumed_content]]. PresentingBand (the
 * GEICO "Presented by" strip) is deliberately omitted: there is no
 * confirmed 2026 presenting sponsor, and GEICO was the branding already
 * replaced site-wide with the 50th-anniversary logo.
 */

defined( 'ABSPATH' ) || exit;

function cop_get_sponsors_by_tier( $tier_slug ) {
	$posts = get_posts( array(
		'post_type'      => 'cop_sponsor',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'tax_query'      => array( array(
			'taxonomy' => 'cop_sponsor_tier',
			'field'    => 'slug',
			'terms'    => $tier_slug,
		) ),
	) );

	$out = array();
	foreach ( $posts as $p ) {
		$logo = get_field( 'logo', $p->ID );
		if ( ! $logo ) {
			continue;
		}
		$out[] = array(
			'name' => $p->post_title,
			'url'  => get_field( 'url', $p->ID ),
			'logo' => $logo,
		);
	}
	return $out;
}

$cop_official   = cop_get_sponsors_by_tier( 'official' );
$cop_supporting = cop_get_sponsors_by_tier( 'supporting' );
?>
<section class="cop-ribbon" data-theme="dark">
	<div class="cop-ribbon__container">
		<span class="cop-ribbon__label">Gold<br />sponsors</span>
		<div class="cop-ribbon__logos">
			<?php foreach ( $cop_official as $s ) :
				$img = sprintf( '<img src="%s" alt="%s" title="%s" loading="lazy" />', esc_url( $s['logo']['url'] ), esc_attr( $s['name'] ), esc_attr( $s['name'] ) );
				?>
				<?php if ( $s['url'] ) : ?>
					<a href="<?php echo esc_url( $s['url'] ); ?>" class="cop-ribbon__logo-link"><?php echo $img; ?></a>
				<?php else : ?>
					<?php echo $img; ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="cop-wall">
	<div class="cop-wall__container">
		<?php
		cop_section_header( array(
			'eyebrow'      => 'Thank you',
			'icon'         => 'handshake',
			'title'        => 'Our partners',
			'action_label' => 'All sponsors',
			'action_href'  => home_url( '/sponsors/' ),
		) );
		?>

		<div class="cop-wall__grid">
			<?php foreach ( $cop_supporting as $s ) :
				$img = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $s['logo']['url'] ), esc_attr( $s['name'] ) );
				?>
				<div class="cop-wall__tile" title="<?php echo esc_attr( $s['name'] ); ?>">
					<?php if ( $s['url'] ) : ?>
						<a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo $img; ?></a>
					<?php else : ?>
						<?php echo $img; ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="cop-wall__cta">
			<div class="cop-wall__cta-copy">
				<span class="cop-wall__cta-kicker">Join our team</span>
				<h2 class="cop-wall__cta-title">Become a sponsor</h2>
				<p class="cop-wall__cta-text">The Classic draws national coverage — ESPN, USA Today, MaxPreps — plus a week of local radio and broadcast promotion. Start an exclusive partnership with the #1 high school basketball tournament in the country.</p>
				<div class="cop-wall__cta-actions">
					<a class="cop-btn-gold" href="<?php echo esc_url( home_url( '/sponsors/deck/' ) ); ?>"><?php echo cop_icon( 'file-text', 16 ); ?> Sponsorship deck</a>
					<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk to us <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
				</div>
			</div>
			<div class="cop-img-placeholder cop-wall__cta-image">
				<span>Drop a crowd or courtside signage photo<br />1200×800 or larger</span>
			</div>
		</div>
	</div>
</section>
