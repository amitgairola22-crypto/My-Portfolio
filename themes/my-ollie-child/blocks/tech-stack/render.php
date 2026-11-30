<?php
defined( 'ABSPATH' ) || exit;

$sfp_categories = get_terms( array(
	'taxonomy'   => 'sfp_tech_category',
	'hide_empty' => true,
	'orderby'    => 'menu_order',
	'order'      => 'ASC',
) );

if ( is_wp_error( $sfp_categories ) || empty( $sfp_categories ) ) {
	// Render placeholder groups if no data yet
	$sfp_categories = array();
}

// Fallback static data shown before real CPTs are populated
$sfp_fallback = array(
	'WordPress'      => array( 'WordPress', 'Custom Themes', 'Custom Plugins', 'ACF', 'Gutenberg / FSE', 'Elementor' ),
	'Frameworks'     => array( 'Astro', 'React', 'Tailwind CSS', 'Alpine.js' ),
	'Frontend'       => array( 'HTML5', 'CSS3', 'JavaScript (ES6+)', 'jQuery', 'Bootstrap', 'Figma' ),
	'Backend'        => array( 'PHP (OOP)', 'MySQL', 'REST APIs', 'AJAX', 'WordPress REST API' ),
	'Automation'     => array( 'n8n', 'Python', 'Flask', 'AI Agents', 'Webhooks' ),
	'DevOps & Tools' => array( 'Git', 'GitHub Actions', 'CI/CD', 'XAMPP', 'SSH' ),
);
?>
<section class="sfp-tech-stack alignfull">
	<div class="sfp-tech-stack__inner">
		<?php sfp_section_header( array(
			'eyebrow' => __( 'Tools of the trade', 'my-ollie-child' ),
			'title'   => __( 'Stack', 'my-ollie-child' ),
		) ); ?>

		<div class="sfp-tech-stack__groups">
			<?php if ( ! empty( $sfp_categories ) ) :
				foreach ( $sfp_categories as $sfp_cat ) :
					$sfp_techs = get_posts( array(
						'post_type'      => 'sfp_tech',
						'posts_per_page' => -1,
						'post_status'    => 'publish',
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
						'tax_query'      => array( array(
							'taxonomy' => 'sfp_tech_category',
							'field'    => 'term_id',
							'terms'    => $sfp_cat->term_id,
						) ),
					) );
					if ( empty( $sfp_techs ) ) continue;
			?>
			<div class="sfp-tech-group">
				<h3 class="sfp-tech-group__label sfp-eyebrow"><?php echo esc_html( $sfp_cat->name ); ?></h3>
				<ul class="sfp-tech-group__list">
					<?php foreach ( $sfp_techs as $sfp_tech ) :
						$sfp_logo = get_post_thumbnail_id( $sfp_tech->ID );
						$sfp_logo_src = $sfp_logo ? wp_get_attachment_image_src( $sfp_logo, 'thumbnail' ) : null;
					?>
					<li class="sfp-tech-item">
						<?php if ( $sfp_logo_src ) : ?>
						<img class="sfp-tech-item__logo" src="<?php echo esc_url( $sfp_logo_src[0] ); ?>" alt="<?php echo esc_attr( get_the_title( $sfp_tech ) ); ?>" width="20" height="20" loading="lazy" />
						<?php endif; ?>
						<span class="sfp-tech-item__name"><?php echo esc_html( get_the_title( $sfp_tech ) ); ?></span>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach;
			else :
				// Fallback: render static placeholder data
				foreach ( $sfp_fallback as $sfp_cat_name => $sfp_items ) : ?>
			<div class="sfp-tech-group">
				<h3 class="sfp-tech-group__label sfp-eyebrow"><?php echo esc_html( $sfp_cat_name ); ?></h3>
				<ul class="sfp-tech-group__list">
					<?php foreach ( $sfp_items as $sfp_item ) : ?>
					<li class="sfp-tech-item">
						<span class="sfp-tech-item__name"><?php echo esc_html( $sfp_item ); ?></span>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>
