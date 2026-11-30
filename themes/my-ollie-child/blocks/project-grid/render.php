<?php
defined( 'ABSPATH' ) || exit;

$sfp_featured = ! empty( $attributes['featured'] );
$sfp_limit    = isset( $attributes['limit'] ) ? (int) $attributes['limit'] : 0;

$sfp_meta_query = array();
if ( $sfp_featured ) {
	$sfp_meta_query[] = array(
		'key'   => 'featured',
		'value' => '1',
	);
}

$sfp_posts = get_posts( array(
	'post_type'      => 'sfp_project',
	'posts_per_page' => $sfp_limit ?: -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'meta_query'     => $sfp_meta_query ?: array(),
) );

if ( empty( $sfp_posts ) ) {
	return;
}

$sfp_eyebrow = $sfp_featured ? __( '// Selected Work', 'my-ollie-child' ) : __( '// All Projects', 'my-ollie-child' );
$sfp_title   = $sfp_featured ? __( 'Projects', 'my-ollie-child' ) : __( 'All Work', 'my-ollie-child' );
?>
<section class="sfp-work-list alignfull">
	<div class="sfp-work-list__inner">

		<header class="sfp-work-list__header">
			<div>
				<p class="sfp-work-list__eyebrow"><?php echo esc_html( $sfp_eyebrow ); ?></p>
				<h2 class="sfp-work-list__title"><?php echo esc_html( $sfp_title ); ?></h2>
			</div>
			<?php if ( $sfp_featured ) : ?>
			<a class="sfp-work-list__all" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">
				<?php esc_html_e( 'All projects', 'my-ollie-child' ); ?> →
			</a>
			<?php endif; ?>
		</header>

		<div class="sfp-work-list__rows">
			<?php foreach ( $sfp_posts as $sfp_index => $sfp_post ) :
				$sfp_id    = $sfp_post->ID;
				$sfp_stack = wp_get_post_terms( $sfp_id, 'sfp_stack', array( 'fields' => 'names' ) );
				$sfp_year  = get_field( 'project_year', $sfp_id );
				$sfp_num   = str_pad( $sfp_index + 1, 2, '0', STR_PAD_LEFT );
			?>
			<a
				class="sfp-work-row"
				href="<?php echo esc_url( get_permalink( $sfp_id ) ); ?>"
				>
				<span class="sfp-work-row__num" aria-hidden="true"><?php echo esc_html( $sfp_num ); ?></span>

				<div class="sfp-work-row__info">
					<h3 class="sfp-work-row__title"><?php echo esc_html( get_the_title( $sfp_id ) ); ?></h3>
					<?php if ( ! empty( $sfp_stack ) ) : ?>
					<p class="sfp-work-row__stack">
						<?php echo esc_html( implode( ' · ', array_slice( $sfp_stack, 0, 5 ) ) ); ?>
					</p>
					<?php endif; ?>
				</div>

				<?php if ( $sfp_year ) : ?>
				<span class="sfp-work-row__year"><?php echo esc_html( $sfp_year ); ?></span>
				<?php endif; ?>

				<span class="sfp-work-row__arrow" aria-hidden="true">→</span>
			</a>
			<?php endforeach; ?>
		</div>

	</div>
</section>
