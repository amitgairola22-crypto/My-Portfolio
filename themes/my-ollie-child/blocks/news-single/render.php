<?php
defined( 'ABSPATH' ) || exit;

$id = get_the_ID() ?: get_queried_object_id();
if ( ! $id ) {
	return;
}

$title    = get_the_title( $id );
$date     = get_the_date( '', $id );
$content  = apply_filters( 'the_content', get_post_field( 'post_content', $id ) );
$cats     = get_the_category( $id );
$hero_src = get_the_post_thumbnail_url( $id, 'large' );
?>
<div class="sfp-news-single">

	<section class="sfp-news-single__hero<?php echo $hero_src ? ' sfp-news-single__hero--photo' : ''; ?>"
	         <?php if ( $hero_src ) printf( 'style="background-image:url(%s)"', esc_attr( esc_url( $hero_src ) ) ); // phpcs:ignore ?>>
		<span class="sfp-news-single__hero-overlay" aria-hidden="true"></span>
		<div class="sfp-news-single__hero-inner">
			<a class="sfp-news-single__back" href="<?php echo esc_url( home_url( '/articles/' ) ); ?>">
				<?php echo sfp_icon( 'chevron-left', 14 ); // phpcs:ignore ?>
				<?php esc_html_e( 'Articles', 'my-ollie-child' ); ?>
			</a>
			<?php if ( $cats ) : ?>
				<span class="sfp-news-single__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
			<?php endif; ?>
			<h1 class="sfp-news-single__title"><?php echo esc_html( $title ); ?></h1>
			<span class="sfp-news-single__date"><?php echo esc_html( $date ); ?></span>
		</div>
	</section>

	<section class="sfp-news-single__body">
		<div class="sfp-news-single__container">
			<div class="sfp-news-single__content">
				<?php echo wp_kses_post( $content ); ?>
			</div>
		</div>
	</section>

</div>
