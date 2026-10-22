<?php
/**
 * Single news/blog post view — templates/single.html. Content itself is
 * the real, imported client article (title/body/date/category/image
 * all transcribed verbatim from cityofpalmsclassic.com via its own
 * REST API during the one-off local import), not invented.
 */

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
<div class="cop-news-single">

	<section class="cop-news-single__hero<?php echo $hero_src ? ' cop-news-single__hero--photo' : ''; ?>"
	         <?php if ( $hero_src ) printf( 'style="background-image:url(%s)"', esc_attr( esc_url( $hero_src ) ) ); // phpcs:ignore ?>>
		<span class="cop-news-single__hero-overlay" aria-hidden="true"></span>
		<div class="cop-news-single__hero-inner">
			<a class="cop-news-single__back" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">
				<?php echo cop_icon( 'chevron-left', 14 ); // phpcs:ignore ?>
				News
			</a>
			<?php if ( $cats ) : ?>
				<span class="cop-news-single__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
			<?php endif; ?>
			<h1 class="cop-news-single__title"><?php echo esc_html( $title ); ?></h1>
			<span class="cop-news-single__date"><?php echo esc_html( $date ); ?></span>
		</div>
	</section>

	<section class="cop-news-single__body">
		<div class="cop-news-single__container">
			<div class="cop-news-single__content">
				<?php echo wp_kses_post( $content ); ?>
			</div>
		</div>
	</section>

</div>
