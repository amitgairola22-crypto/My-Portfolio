<?php
defined( 'ABSPATH' ) || exit;

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$sfp_articles_query = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
) );
?>
<div class="sfp-page-header alignfull">
	<div class="sfp-page-header__inner">
		<p class="sfp-page-header__eyebrow"><?php esc_html_e( 'Writing', 'my-ollie-child' ); ?></p>
		<h1 class="sfp-page-header__title"><?php esc_html_e( 'Articles & notes', 'my-ollie-child' ); ?></h1>
		<p class="sfp-page-header__lead"><?php esc_html_e( 'Thoughts on WordPress development, PHP, automation, and building reliable web systems.', 'my-ollie-child' ); ?></p>
	</div>
</div>

<section class="sfp-news alignfull">
	<div class="sfp-news__inner">
		<?php if ( $sfp_articles_query->have_posts() ) : ?>
			<div class="sfp-news__grid">
				<?php while ( $sfp_articles_query->have_posts() ) : $sfp_articles_query->the_post(); ?>
					<article class="sfp-news-card">
						<a class="sfp-news-card__media" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'sfp-news-card__image', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<div class="sfp-news-card__image sfp-news-card__image--fallback" aria-hidden="true"></div>
							<?php endif; ?>
						</a>
						<div class="sfp-news-card__body">
							<?php
							$sfp_cats = get_the_category();
							if ( $sfp_cats ) : ?>
								<span class="sfp-news-card__cat"><?php echo esc_html( $sfp_cats[0]->name ); ?></span>
							<?php endif; ?>
							<h2 class="sfp-news-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<span class="sfp-news-card__date"><?php echo esc_html( get_the_date() ); ?></span>
							<p class="sfp-news-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			$sfp_links = paginate_links( array(
				'total'     => $sfp_articles_query->max_num_pages,
				'current'   => $paged,
				'prev_text' => sfp_icon( 'chevron-left', 14 ) . ' Newer',
				'next_text' => 'Older ' . sfp_icon( 'chevron-right', 14 ),
				'type'      => 'array',
			) );
			if ( $sfp_links ) : ?>
				<nav class="sfp-news-pagination" aria-label="<?php esc_attr_e( 'Articles pagination', 'my-ollie-child' ); ?>">
					<?php foreach ( $sfp_links as $link ) : ?>
						<?php echo wp_kses_post( str_replace( 'page-numbers', 'sfp-news-pagination__link', $link ) ); ?>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

		<?php else : ?>
			<p class="sfp-news__empty"><?php esc_html_e( 'No articles yet — check back soon.', 'my-ollie-child' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
