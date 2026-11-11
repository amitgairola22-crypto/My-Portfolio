<?php
/**
 * Title: Page — Sponsors header
 * Slug: cop/page-sponsors-header
 * Description: "Our sponsors" logo section at the top of /sponsors/, above the packages.
 *   Renders Gold (official tier) and Partner (supporting tier) logos. No CTA — that
 *   lives in cop/sponsor-wall on the homepage. Anchored #our-sponsors per W19.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_gold = get_posts( array(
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

$cop_partners = get_posts( array(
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
<div id="our-sponsors">

	<?php if ( $cop_gold ) : ?>
		<section class="cop-sponsors-page-header cop-sponsors-page-header--dark" data-theme="dark">
			<div class="cop-sponsors-page-header__container">
				<span class="cop-sponsors-page-header__group-label">Gold Sponsors</span>
				<div class="cop-sponsors-page-header__logos cop-sponsors-page-header__logos--gold">
					<?php foreach ( $cop_gold as $p ) :
						$logo = get_field( 'logo', $p->ID );
						$url  = get_field( 'url', $p->ID );
						if ( ! $logo ) continue;
						$img = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $logo['url'] ), esc_attr( $p->post_title ) );
						?>
						<div class="cop-sponsors-page-header__tile" title="<?php echo esc_attr( $p->post_title ); ?>">
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $img; ?></a>
							<?php else : ?>
								<?php echo $img; ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $cop_partners ) : ?>
		<section class="cop-sponsors-page-header cop-sponsors-page-header--light" data-theme="light">
			<div class="cop-sponsors-page-header__container">
				<span class="cop-sponsors-page-header__group-label">Partners</span>
				<div class="cop-sponsors-page-header__logos">
					<?php foreach ( $cop_partners as $p ) :
						$logo = get_field( 'logo', $p->ID );
						$url  = get_field( 'url', $p->ID );
						if ( ! $logo ) continue;
						$img = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $logo['url'] ), esc_attr( $p->post_title ) );
						?>
						<div class="cop-sponsors-page-header__tile" title="<?php echo esc_attr( $p->post_title ); ?>">
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $img; ?></a>
							<?php else : ?>
								<?php echo $img; ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</div>
