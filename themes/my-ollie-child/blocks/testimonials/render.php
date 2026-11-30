<?php
defined( 'ABSPATH' ) || exit;

$sfp_testimonials = get_posts( array(
	'post_type'      => 'sfp_testimonial',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );

if ( empty( $sfp_testimonials ) ) {
	return;
}
?>
<section class="sfp-testimonials alignfull">
	<div class="sfp-testimonials__inner">
		<?php sfp_section_header( array(
			'eyebrow' => __( 'What clients say', 'my-ollie-child' ),
			'title'   => __( 'Testimonials', 'my-ollie-child' ),
		) ); ?>

		<div class="sfp-testimonials__grid">
			<?php foreach ( $sfp_testimonials as $sfp_ti => $sfp_t ) :
				$sfp_id     = $sfp_t->ID;
				$sfp_quote  = get_field( 'quote', $sfp_id ) ?: get_the_excerpt( $sfp_t );
				$sfp_author = get_field( 'author_name', $sfp_id ) ?: get_the_title( $sfp_t );
				$sfp_role   = get_field( 'author_role', $sfp_id ) ?: '';
				$sfp_co     = get_field( 'company', $sfp_id ) ?: '';
				$sfp_avatar = get_post_thumbnail_id( $sfp_id );
				$sfp_av_src = $sfp_avatar ? wp_get_attachment_image_src( $sfp_avatar, 'thumbnail' ) : null;
				$sfp_delay  = ( $sfp_ti % 3 ) + 1;
			?>
			<blockquote class="sfp-testimonial-card" data-reveal data-reveal-delay="<?php echo esc_attr( $sfp_delay ); ?>">
				<p class="sfp-testimonial-card__quote"><?php echo wp_kses_post( $sfp_quote ); ?></p>
				<footer class="sfp-testimonial-card__attribution">
					<?php if ( $sfp_av_src ) : ?>
					<img class="sfp-testimonial-card__avatar" src="<?php echo esc_url( $sfp_av_src[0] ); ?>" alt="<?php echo esc_attr( $sfp_author ); ?>" width="40" height="40" loading="lazy" />
					<?php endif; ?>
					<div class="sfp-testimonial-card__byline">
						<cite class="sfp-testimonial-card__name"><?php echo esc_html( $sfp_author ); ?></cite>
						<?php if ( $sfp_role || $sfp_co ) : ?>
						<span class="sfp-testimonial-card__role"><?php echo esc_html( implode( ', ', array_filter( array( $sfp_role, $sfp_co ) ) ) ); ?></span>
						<?php endif; ?>
					</div>
				</footer>
			</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>
