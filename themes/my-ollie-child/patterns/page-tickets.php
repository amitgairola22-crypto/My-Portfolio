<?php
/**
 * Title: Page — Tickets
 * Slug: cop/page-tickets
 * Description: The /tickets/ page body, decompiled from ui_kits/site-desktop/TicketsScreen.jsx. Every price, date, phone number and policy here is that component's own literal content — its own comment says it is transcribed from the published cityofpalmsclassic.com/tickets page, nothing invented. Purchase itself happens off-site at the FSW Arena box office (evenue), so this page's job is picking a pass and handing off cleanly, same as the source.
 *
 * Pass prices/pricing cards are editable via the "ticket_passes" ACF repeater
 * on WP Admin → Site Settings → Tickets (separate from the simpler
 * "ticket_tiers" repeater, which only feeds the homepage Tickets Band). The
 * literal TicketsScreen.jsx values are kept here only as the fallback shown
 * when that repeater is empty, so the page is never blank.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_tickets_url    = get_field( 'tickets_url', 'option' ) ?: '#';
$cop_milestone       = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label      = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
$cop_location        = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';
$cop_prohibited_url  = 'https://www.fswarena.com/prohibited-items/';

$cop_passes_fallback = array(
	array(
		'name'     => '6-Day Pass',
		'price'    => '$200',
		'unit'     => 'any seat',
		'featured' => true,
		'includes' => array( 'All six days of the tournament', 'Any seat in the arena', 'Best value per game' ),
		'note'     => 'On sale June 6',
		'cta'      => 'Buy 6-day pass',
	),
	array(
		'name'     => '3-Day Championship Pass',
		'price'    => '$105',
		'unit'     => 'per pass',
		'featured' => false,
		'includes' => array( 'December 21–23', 'Semifinals', 'Championship game' ),
		'note'     => 'On sale June 6',
		'cta'      => 'Buy championship pass',
	),
	array(
		'name'     => 'Student Ticket',
		'price'    => '$15',
		'unit'     => 'advance',
		'featured' => false,
		'includes' => array( 'Valid student ID required', '$10 day of game at the arena box office', 'Box office purchase only' ),
		'note'     => 'Box office only — not sold online',
		'cta'      => null,
	),
	array(
		'name'     => 'Single Day Tickets',
		'price'    => '$35–$40',
		'unit'     => 'per day',
		'featured' => false,
		'includes' => array( 'Day 1–4: $35', 'Day 5–6: $40', 'On sale September 14, 2026' ),
		'note'     => 'On sale Sept 14',
		'cta'      => null,
	),
);

$cop_passes_acf = get_field( 'ticket_passes', 'option' );
if ( is_array( $cop_passes_acf ) && ! empty( $cop_passes_acf ) ) {
	$cop_passes = array_map( function ( $row ) {
		return array(
			'name'     => $row['name'] ?? '',
			'price'    => $row['price'] ?? '',
			'unit'     => $row['unit'] ?? '',
			'featured' => ! empty( $row['featured'] ),
			'includes' => array_filter( array_map( function ( $line ) {
				return $line['line'] ?? '';
			}, $row['includes'] ?: array() ) ),
			'note'     => $row['note'] ?? '',
			'cta'      => $row['cta'] ?: null,
		);
	}, $cop_passes_acf );
} else {
	$cop_passes = $cop_passes_fallback;
}

$cop_ways = cop_rows( 'ways', array(
	array(
		'icon'   => 'globe',
		'title'  => 'Online',
		'body'   => 'Through the <a href="' . esc_url( $cop_tickets_url ) . '" target="_blank" rel="noopener noreferrer">FSW Arena ticket office</a>. Advance tickets are available June 16 through December 17.',
		'action' => 'Buy online',
	),
	array(
		'icon'   => 'phone',
		'title'  => 'By phone',
		'body'   => 'Box office at 239-481-4849 or 1-800-440-7469.',
		'action' => '',
	),
	array(
		'icon'   => 'building',
		'title'  => 'In person',
		'body'   => 'Suncoast Credit Union Arena box office starting November 1, or the Barbara B Mann box office.',
		'action' => '',
	),
	array(
		'icon'   => 'graduation-cap',
		'title'  => 'Students, day of game',
		'body'   => '$10 student tickets at the arena box office on game day with valid ID. Price does not include box office processing fee.',
		'action' => '',
	),
) );

$cop_bags = cop_rows( 'bags', array(
	array( 'item' => 'Clear plastic, vinyl or PVC bags no larger than 12″ × 6″ × 12″' ),
	array( 'item' => 'One-gallon clear plastic freezer bag (Ziploc or similar)' ),
	array( 'item' => 'Small clutch bags about the size of a hand, up to 4.5″ × 6.5″, with or without a strap — allowed alongside one clear bag' ),
	array( 'item' => 'Medically necessary items, after inspection' ),
) );
?>
<section class="cop-tix">
	<div class="cop-tix__container">

		<div class="cop-tix-head-wrap">
			<div class="cop-hero__kicker">
				<span class="cop-hero__kicker-line"></span>
				<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label ); ?></span>
			</div>
			<div class="cop-tix-head">
				<div class="cop-tix-head__copy">
					<h1 class="cop-tix-head__title"><?php echo cop_text( 'tickets_page_title', 'Tickets' ); ?></h1>
					<p class="cop-tix-head__lede"><?php echo cop_text( 'tickets_hero_lede', 'December 18&#8211;23, 2026 at Suncoast Credit Union Arena in Fort Myers. Passes cover all six days or the championship weekend of December 21&#8211;23; single-day tickets go on sale September 14.' ); ?></p>
				</div>
				<div class="cop-tix-card cop-tix-card--inset cop-tix-onsale">
					<span class="cop-tix-label"><?php echo cop_text( 'tickets_onsale_label', 'On sale' ); ?></span>
					<div class="cop-tix-onsale__row"><?php echo cop_icon( 'calendar', 14, 'cop-tix-onsale__icon' ); ?><span><strong>June 6</strong> — 6-day and championship passes</span></div>
					<div class="cop-tix-onsale__row"><?php echo cop_icon( 'globe', 14, 'cop-tix-onsale__icon' ); ?><span><strong>June 16</strong> — <a href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer">online sales open</a></span></div>
					<div class="cop-tix-onsale__row"><?php echo cop_icon( 'ticket', 14, 'cop-tix-onsale__icon' ); ?><span><strong>Sept 14</strong> — single-day tickets</span></div>
					<div class="cop-tix-onsale__row"><?php echo cop_icon( 'clock', 14, 'cop-tix-onsale__icon' ); ?><span><strong>Dec 17</strong> — last day for advance tickets</span></div>
				</div>
			</div>
		</div>

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'tickets_passes_eyebrow', 'Choose a pass' ), 'title' => cop_text( 'tickets_passes_title', 'Passes &amp; pricing' ) ) ); ?>

		<div class="cop-tix-passes">
			<?php foreach ( $cop_passes as $p ) : ?>
				<div class="cop-tix-card cop-tix-pass<?php echo $p['featured'] ? ' cop-tix-pass--featured' : ''; ?>">
					<div class="cop-tix-pass__head">
						<div class="cop-tix-pass__name-row">
							<span class="cop-tix-pass__name"><?php echo esc_html( $p['name'] ); ?></span>
							<?php if ( $p['featured'] ) : ?><?php cop_tag( cop_text( 'tickets_best_value', 'Best value' ), '', 'gold' ); ?><?php endif; ?>
						</div>
						<div class="cop-tix-pass__price-row">
							<span class="cop-tix-pass__price<?php echo $p['price'] === 'TBA' ? ' cop-tix-pass__price--tba' : ''; ?>"><?php echo esc_html( $p['price'] ); ?></span>
							<?php if ( $p['unit'] ) : ?><span class="cop-tix-label"><?php echo esc_html( $p['unit'] ); ?></span><?php endif; ?>
						</div>
					</div>
					<div class="cop-tix-pass__includes">
						<?php foreach ( $p['includes'] as $i ) : ?>
							<div class="cop-tix-pass__item"><?php echo cop_icon( 'check', 13, 'cop-tix-pass__check' ); ?><span><?php echo esc_html( $i ); ?></span></div>
						<?php endforeach; ?>
					</div>
					<div class="cop-tix-pass__foot">
						<?php if ( $p['cta'] ) : ?>
							<a class="<?php echo $p['featured'] ? 'cop-btn-gold' : 'cop-btn-secondary'; ?> cop-tix-pass__cta" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $p['cta'] ); ?> <?php echo cop_icon( 'arrow-up-right', 14 ); ?></a>
						<?php endif; ?>
						<span class="cop-tix-label"><?php echo esc_html( $p['note'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="cop-tix-card cop-tix-parking">
			<?php echo cop_icon( 'car', 20, 'cop-tix-parking__icon' ); ?>
			<div class="cop-tix-parking__text">
				<span class="cop-tix-parking__title"><?php echo cop_text( 'tickets_parking_title', 'Parking pass' ); ?></span>
				<span class="cop-tix-parking__note"><?php echo cop_text( 'tickets_parking_note', '$60 plus a $6 service charge. Sold separately unless noted with your pass.' ); ?></span>
			</div>
			<a class="cop-btn-secondary cop-btn--sm cop-tix-parking__cta" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer">Add parking <?php echo cop_icon( 'arrow-up-right', 13 ); ?></a>
		</div>

		<div class="cop-tix-ways-panel" data-theme="light">
			<?php cop_section_header( array( 'eyebrow' => cop_text( 'tickets_ways_eyebrow', 'Four ways to buy' ), 'title' => cop_text( 'tickets_ways_title', 'How to get tickets' ) ) ); ?>
			<div class="cop-tix-ways"
			     data-cop-rows="ways"
			     data-cop-schema='[{"name":"icon","label":"Icon"},{"name":"title","label":"Title"},{"name":"body","label":"Body"},{"name":"action","label":"Button label"}]'>
				<?php foreach ( $cop_ways as $idx => $w ) : ?>
					<div class="cop-tix-card cop-tix-way" data-cop-row-index="<?php echo $idx; ?>">
						<span class="cop-tix-way__icon"><?php echo cop_icon( $w['icon'], 18 ); ?></span>
						<div class="cop-tix-way__body">
							<div class="cop-tix-way__head"><span class="cop-tix-way__title" data-cop-field="title"><?php echo esc_html( $w['title'] ); ?></span></div>
							<p class="cop-tix-way__text" data-cop-field="body"><?php echo wp_kses_post( $w['body'] ); ?></p>
							<?php if ( $w['action'] ) : ?>
								<a class="cop-btn-ghost cop-tix-way__action" href="<?php echo esc_url( $cop_tickets_url ); ?>" target="_blank" rel="noopener noreferrer"><span data-cop-field="action"><?php echo esc_html( $w['action'] ); ?></span> <?php echo cop_icon( 'arrow-up-right', 14 ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="cop-tix-card cop-tix-hours">
				<?php echo cop_icon( 'clock', 18 ); ?>
				<span><strong>Box office hours</strong> <span class="cop-tix-hours__sep">|</span> <?php echo cop_text( 'tickets_boxoffice_hours', 'Tuesday to Friday, 10 a.m. to 5 p.m. &#8212; and one hour before the first game each day.' ); ?></span>
			</div>
		</div>

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'tickets_seating_eyebrow', 'Suncoast Credit Union Arena' ), 'title' => cop_text( 'tickets_seating_title', 'Where you&#8217;ll sit' ) ) ); ?>
		<div class="cop-tix-seating">
			<div class="cop-tix-card cop-tix-seating__chart">
				<span class="cop-tix-seating__placeholder">Arena seating chart<br />coming when the tournament office provides one</span>
			</div>
			<div class="cop-tix-seating__side">
				<div class="cop-tix-card cop-tix-arena">
					<span class="cop-tix-label"><?php echo cop_text( 'tickets_arena_label', 'The arena' ); ?></span>
					<span class="cop-tix-arena__name"><?php echo cop_text( 'tickets_arena_name', 'Suncoast Credit Union Arena' ); ?></span>
					<span class="cop-tix-arena__addr">Florida SouthWestern State College<br /><?php echo esc_html( $cop_location ); ?></span>
					<div class="cop-tix-arena__tags">
						<?php cop_tag( cop_text( 'tickets_arena_directions', 'Directions' ), 'map-pin' ); ?>
						<?php cop_tag( cop_text( 'tickets_arena_hotels', 'Hotels' ), 'bed' ); ?>
					</div>
				</div>
				<div class="cop-tix-card cop-tix-help">
					<span class="cop-tix-label"><?php echo cop_text( 'tickets_help_label', 'Need help buying?' ); ?></span>
					<span class="cop-tix-help__text"><?php echo cop_text( 'tickets_help_text', 'Mary Schaack can walk you through the purchase process.' ); ?></span>
					<a class="cop-tix-help__row" href="mailto:mary@cityofpalmsclassic.com"><?php echo cop_icon( 'mail', 13, 'cop-tix-help__icon' ); ?>mary@cityofpalmsclassic.com</a>
					<span class="cop-tix-help__row"><?php echo cop_icon( 'phone', 13, 'cop-tix-help__icon' ); ?>(815) 210-5182</span>
				</div>
			</div>
		</div>

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'tickets_bags_eyebrow', 'Before you arrive' ), 'title' => cop_text( 'tickets_bags_title', 'Clear bag policy' ) ) ); ?>
		<div class="cop-tix-card cop-tix-bagpolicy">
			<div class="cop-tix-bagpolicy__warn">
				<?php echo cop_icon( 'triangle-alert', 18, 'cop-tix-bagpolicy__warn-icon' ); ?>
				<p><?php echo cop_text( 'tickets_bagpolicy_text', 'The arena enforces a clear bag policy and <strong>will not allow entry</strong> if it is not followed. Fans are strongly encouraged not to bring bags at all.' ); ?></p>
			</div>
			<div class="cop-tix-bags"
			     data-cop-rows="bags"
			     data-cop-schema='[{"name":"item","label":"Allowed bag"}]'>
				<?php foreach ( $cop_bags as $idx => $b ) : ?>
					<div class="cop-tix-bags__item" data-cop-row-index="<?php echo $idx; ?>"><?php echo cop_icon( 'check', 13, 'cop-tix-bags__check' ); ?><span data-cop-field="item"><?php echo esc_html( $b['item'] ?? $b ); ?></span></div>
				<?php endforeach; ?>
			</div>
			<a class="cop-btn-ghost cop-tix-bagpolicy__link" href="<?php echo esc_url( $cop_prohibited_url ); ?>" target="_blank" rel="noopener noreferrer">Full list of prohibited items <?php echo cop_icon( 'arrow-up-right', 14 ); ?></a>
		</div>

		<div class="cop-tix-card cop-tix-email" data-theme="light">
			<div class="cop-tix-email__copy">
				<span class="cop-tix-email__title"><?php echo cop_text( 'tickets_email_title', 'Stay informed' ); ?></span>
				<p><?php echo cop_text( 'tickets_email_lede', "Single-day pricing, on-sale reminders and the bracket draw, sent when they&#8217;re announced." ); ?></p>
			</div>
			<div class="cop-tix-email__form">
				<?php
				// Real signup form (Gravity Forms, installed on production — not present
				// on local XAMPP, hence the existence guard). Replaces the earlier
				// static, non-functional email input that had nowhere to actually submit.
				if ( shortcode_exists( 'gravityform' ) ) {
					echo do_shortcode( '[gravityform id="1" title="false" description="false"]' );
				} else {
					echo '<p class="cop-tix-email__pending">Sign-up form loads once Gravity Forms is active on this environment.</p>';
				}
				?>
			</div>
		</div>

	</div>
</section>
