<?php
/**
 * SponsorRibbon, decompiled from ui_kits/site-desktop/HomeAlt.jsx (reused
 * by PreseasonHome, placed directly beneath the hero). Logos/order come
 * from the seeded cop_sponsor posts (cop_sponsor_tier: official), not
 * hardcoded.
 */

defined( 'ABSPATH' ) || exit;

$cop_official = get_posts( array(
	'post_type'      => 'cop_sponsor',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'tax_query'      => array( array(
		'taxonomy' => 'cop_sponsor_tier',
		'field'    => 'slug',
		'terms'    => 'official',
	) ),
) );
?>
<section class="cop-ribbon" data-theme="dark">
	<div class="cop-ribbon__container">
		<span class="cop-ribbon__label"><?php echo cop_text( 'ribbon_label', 'Gold<br />sponsors' ); ?></span>
		<div class="cop-ribbon__logos">
			<?php foreach ( $cop_official as $p ) :
				$logo = get_field( 'logo', $p->ID );
				$url  = get_field( 'url', $p->ID );
				if ( ! $logo ) {
					continue;
				}
				$img = sprintf( '<img src="%s" alt="%s" title="%s" loading="lazy" />', esc_url( $logo['url'] ), esc_attr( $p->post_title ), esc_attr( $p->post_title ) );
				?>
				<?php if ( $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>" class="cop-ribbon__logo-link" target="_blank" rel="noopener noreferrer"><?php echo $img; ?></a>
				<?php else : ?>
					<?php echo $img; ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
