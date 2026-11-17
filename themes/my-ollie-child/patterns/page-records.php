<?php
/**
 * Title: Page — Records
 * Slug: cop/page-records
 * Description: The /records/ page — tournament all-time records driven by the
 *   "Records" tab in COP Settings (record_categories repeater). The same data
 *   also appears in the Records tab on /about/. Add categories and entries in
 *   wp-admin → COP Settings → Records.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location  = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';
$cop_records   = get_field( 'record_categories', 'option' );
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

		<?php if ( $cop_records ) : ?>
			<?php foreach ( $cop_records as $cop_cat ) : ?>
				<div class="cop-records__category">
					<h2 class="cop-records__cat-heading"><?php echo esc_html( $cop_cat['heading'] ); ?></h2>
					<?php if ( ! empty( $cop_cat['entries'] ) ) : ?>
						<div class="cop-records__table">
							<?php foreach ( $cop_cat['entries'] as $cop_entry ) : ?>
								<div class="cop-records__row">
									<span class="cop-records__holder"><?php echo esc_html( $cop_entry['holder'] ); ?></span>
									<span class="cop-records__value"><?php echo esc_html( $cop_entry['value'] ); ?></span>
									<?php if ( ! empty( $cop_entry['detail'] ) ) : ?>
										<span class="cop-records__detail"><?php echo esc_html( $cop_entry['detail'] ); ?></span>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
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
