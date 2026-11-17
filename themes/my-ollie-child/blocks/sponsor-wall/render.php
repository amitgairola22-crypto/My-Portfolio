<?php
/**
 * SponsorWall, decompiled from ui_kits/site-desktop/HomeAlt.jsx. Logos and
 * order come from the seeded cop_sponsor posts (cop_sponsor_tier:
 * supporting), not hardcoded — see [[feedback_no_assumed_content]].
 * PresentingBand (the GEICO "Presented by" strip) is deliberately
 * omitted: there is no confirmed 2026 presenting sponsor, and GEICO was
 * the branding already replaced site-wide with the 50th-anniversary logo.
 */

defined( 'ABSPATH' ) || exit;

$cop_supporting = get_posts( array(
	'post_type'      => 'cop_sponsor',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'tax_query'      => array( array(
		'taxonomy' => 'cop_sponsor_tier',
		'field'    => 'slug',
		'terms'    => 'supporting',
	) ),
) );
?>
<section class="cop-wall" id="sponsors">
	<div class="cop-wall__container">
		<?php
		cop_section_header( array(
			'eyebrow'      => cop_text( 'sponsor_wall_eyebrow', 'Thank you' ),
			'icon'         => 'handshake',
			'title'        => cop_text( 'sponsor_wall_title', 'Our partners' ),
			'action_label' => cop_text( 'sponsor_wall_action', 'All sponsors' ),
			'action_href'  => home_url( '/sponsors/#our-sponsors' ),
		) );
		?>

		<div class="cop-wall__grid">
			<?php foreach ( $cop_supporting as $p ) :
				$logo = get_field( 'logo', $p->ID );
				$url  = get_field( 'url', $p->ID );
				if ( ! $logo ) {
					continue;
				}
				$img = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $logo['url'] ), esc_attr( $p->post_title ) );
				?>
				<div class="cop-wall__tile" title="<?php echo esc_attr( $p->post_title ); ?>">
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $img; ?></a>
					<?php else : ?>
						<?php echo $img; ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="cop-wall__cta">
			<div class="cop-wall__cta-copy">
				<span class="cop-wall__cta-kicker"><?php echo cop_text( 'sponsor_wall_cta_kicker', 'Join our team' ); ?></span>
				<h2 class="cop-wall__cta-title"><a href="<?php echo esc_url( home_url( '/sponsors/' ) ); ?>"><?php echo cop_text( 'sponsor_wall_cta_title', 'Become a sponsor' ); ?></a></h2>
				<p class="cop-wall__cta-text"><?php echo cop_text( 'sponsor_wall_cta_text', 'The Classic draws national coverage &#8212; ESPN, USA Today, MaxPreps &#8212; plus a week of local radio and broadcast promotion. Start an exclusive partnership with the #1 high school basketball tournament in the country.' ); ?></p>
				<div class="cop-wall__cta-actions">
					<a class="cop-btn-gold" href="<?php echo esc_url( home_url( '/wp-content/uploads/2026/11/2026SponsorshipDeck.pdf' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo cop_icon( 'file-text', 16 ); ?> Sponsorship deck</a>
					<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Talk to us <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
				</div>
			</div>
			<div class="cop-wall__cta-image">
				<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/sponsor-wall-cta.jpg' ); ?>" alt="Fans courtside at the City of Palms Classic" loading="lazy" />
			</div>
		</div>
	</div>
</section>
