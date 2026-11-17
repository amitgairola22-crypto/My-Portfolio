<?php
/**
 * TicketsBand, decompiled from ui_kits/site-desktop/HomePreseason.jsx.
 * Tier name/price/note come from the ACF ticket_tiers repeater (option
 * "Tickets" tab), not hardcoded — see [[feedback_no_assumed_content]].
 */

defined( 'ABSPATH' ) || exit;

$cop_tiers        = get_field( 'ticket_tiers', 'option' ) ?: array();
$cop_advance      = get_field( 'advance_sales', 'option' );
$cop_single_onsale = get_field( 'single_day_onsale', 'option' );
$cop_tickets_url  = home_url( '/tickets/' );
?>
<section class="cop-tickets">
	<div class="cop-tickets__container">
		<div class="cop-tickets-band">
			<div class="cop-tickets-band__copy">
				<span class="cop-tickets-band__kicker"><?php echo cop_text( 'tickets_band_kicker', 'On sale now' ); ?></span>
				<h2 class="cop-tickets-band__title"><?php echo cop_text( 'tickets_band_title', 'Get your seats' ); ?></h2>
				<p class="cop-tickets-band__text">
					<?php if ( $cop_advance ) : ?>
						Advance sales run <?php echo esc_html( $cop_advance ); ?>.
					<?php endif; ?>
					<?php if ( $cop_single_onsale ) : ?>
						Single-day tickets go on sale <?php echo esc_html( $cop_single_onsale ); ?> —
					<?php endif; ?>
					<?php echo cop_text( 'tickets_band_text_suffix', 'the six-day pass is the only way to guarantee every session.' ); ?>
				</p>
				<div class="cop-tickets-band__actions">
					<a class="cop-btn-gold" href="<?php echo esc_url( $cop_tickets_url ); ?>"><?php echo cop_icon( 'ticket', 16 ); ?> Buy tickets</a>
					<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/visit/hotels/' ) ); ?>">Group &amp; hospitality <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
				</div>
			</div>
			<div class="cop-tickets-band__rows">
				<?php foreach ( $cop_tiers as $i => $t ) : ?>
					<div class="cop-tickets-band__row">
						<div class="cop-tickets-band__row-text">
							<span class="cop-tickets-band__row-label"><?php echo esc_html( $t['name'] ); ?></span>
							<?php if ( $t['note'] ) : ?>
								<span class="cop-tickets-band__row-note"><?php echo esc_html( $t['note'] ); ?></span>
							<?php endif; ?>
						</div>
						<span class="cop-tickets-band__row-price"><?php echo esc_html( $t['price'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
