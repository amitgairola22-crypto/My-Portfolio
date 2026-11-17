<?php
/**
 * Title: Page — Records
 * Slug: cop/page-records
 * Description: The /records/ page — tournament all-time records driven by the
 *   Gutenberg post content of the /records/ WP page. Edit in wp-admin → Pages → Records.
 *   The same content also appears in the Records tab on /about/.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone    = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location     = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';
$cop_records_page = get_page_by_path( 'records' );
?>
<section class="cop-records-hero">
	<div class="cop-records-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-records-hero__title"><?php echo cop_text( 'records_hero_title', 'Tournament<br /><span>records</span>' ); ?></h1>
		<p class="cop-records-hero__lede"><?php echo cop_text( 'records_hero_lede', 'All-time records from more than five decades of City of Palms Classic basketball.' ); ?></p>
	</div>
</section>

<section class="cop-records-body">
	<div class="cop-records-body__container">

		<?php if ( $cop_records_page && ! empty( trim( $cop_records_page->post_content ) ) ) : ?>
			<?php echo apply_filters( 'the_content', $cop_records_page->post_content ); ?>
		<?php else : ?>
			<p class="cop-schedule-empty">Records are being compiled. Check back soon.</p>
		<?php endif; ?>

		<div class="cop-records-cta">
			<?php echo cop_icon( 'history', 20, 'cop-records-cta__icon' ); ?>
			<div class="cop-records-cta__text">
				<span class="cop-records-cta__title"><?php echo cop_text( 'records_cta_title', 'Full tournament history' ); ?></span>
				<span class="cop-records-cta__note"><?php echo cop_text( 'records_cta_note', 'Every champion since 1973, plus alumni now in the NBA.' ); ?></span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>

	</div>
</section>
