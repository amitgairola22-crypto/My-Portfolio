<?php
/**
 * The /news/ index — a real import of the client's live blog
 * (cityofpalmsclassic.com, 122 posts, 2015–2021), see
 * [[technique_decompile_prototype_bundles]]-adjacent one-off CLI import
 * script (not committed to the theme, per [[workflow_theme_dev]]). No
 * prototype design exists for this page, so it follows the site's own
 * established card-grid chrome.
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location  = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$cop_news_query = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
) );
?>
<section class="cop-news-hero">
	<div class="cop-news-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-news-hero__title">News<br /><span>&amp; updates</span></h1>
		<p class="cop-news-hero__lede">Tournament announcements, alumni spotlights and history from the City of Palms Classic.</p>
	</div>
</section>

<section class="cop-news">
	<div class="cop-news__container">
		<?php if ( $cop_news_query->have_posts() ) : ?>
			<div class="cop-news__grid">
				<?php while ( $cop_news_query->have_posts() ) : $cop_news_query->the_post(); ?>
					<article class="cop-news-card">
						<a class="cop-news-card__media" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'cop-news-card__image', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<img class="cop-news-card__image cop-news-card__image--fallback" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/cop-classic-logo.png' ); ?>" alt="City of Palms Classic" loading="lazy" />
							<?php endif; ?>
						</a>
						<div class="cop-news-card__body">
							<?php
							$cop_cats = get_the_category();
							if ( $cop_cats ) :
								?>
								<span class="cop-news-card__cat"><?php echo esc_html( $cop_cats[0]->name ); ?></span>
							<?php endif; ?>
							<h2 class="cop-news-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<span class="cop-news-card__date"><?php echo esc_html( get_the_date() ); ?></span>
							<p class="cop-news-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			$cop_links = paginate_links( array(
				'total'     => $cop_news_query->max_num_pages,
				'current'   => $paged,
				'prev_text' => cop_icon( 'chevron-left', 14 ) . ' Newer',
				'next_text' => 'Older ' . cop_icon( 'chevron-right', 14 ),
				'type'      => 'array',
			) );
			if ( $cop_links ) :
				?>
				<nav class="cop-news-pagination" aria-label="News pagination">
					<?php foreach ( $cop_links as $link ) : ?>
						<?php echo wp_kses_post( str_replace( 'page-numbers', 'cop-news-pagination__link', $link ) ); ?>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

		<?php else : ?>
			<p class="cop-schedule-empty">No news posts yet.</p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
