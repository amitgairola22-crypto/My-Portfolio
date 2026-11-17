<?php
/**
 * PlanYourTrip, decompiled from ui_kits/site-desktop/HomePreseason.jsx.
 * The "Where to stay" card's own copy ("hotel partners... announced in
 * October") is itself the honest pending state for hotel info — see
 * [[feedback_no_assumed_content]] — so it is reproduced verbatim rather
 * than replaced with an invented hotel list.
 */

defined( 'ABSPATH' ) || exit;

$cop_location = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$cop_trip = array(
	array(
		'key'   => 'getting',
		'icon'  => 'plane',
		'title' => 'Getting here',
		'lines' => array(
			'Southwest Florida International (RSW) &#8212; about 20 minutes from the arena.',
			'I-75 and US-41 both reach the Florida SouthWestern State College campus.',
			'Rideshare and taxi drop-off at the arena&#8217;s main entrance.',
		),
	),
	array(
		'key'   => 'hotel',
		'icon'  => 'bed',
		'title' => 'Where to stay',
		'lines' => array(
			'Official tournament hotel partners and room-block rates are available on our <a href="/visit/hotels/">Hotels page</a>.',
			'Team and media blocks are held through the tournament office.',
			'Downtown Fort Myers, Gulf Coast Town Center and the beaches are all within 30 minutes.',
		),
	),
	array(
		'key'   => 'arena',
		'icon'  => 'map-pin',
		'title' => 'The arena',
		'lines' => array(
			'Suncoast Credit Union Arena, ' . esc_html( $cop_location ) . '.',
			'On the Florida SouthWestern State College campus &#8212; on-site parking.',
			'Doors open 60 minutes before the day&#8217;s first tip.',
		),
	),
	array(
		'key'   => 'while',
		'icon'  => 'sun',
		'title' => "While you&#8217;re here",
		'lines' => array(
			'The Beaches of Fort Myers &amp; Sanibel &#8212; Gulf beaches 30 minutes west.',
			'Doc Ford&#8217;s Rum Bar &amp; Grille and Broadway Palm Dinner Theatre, both tournament partners.',
			'HeadPinz Entertainment Center for teams and families between games.',
		),
	),
);
?>
<section class="cop-trip">
	<div class="cop-trip__container">
		<?php
		cop_section_header( array(
			'eyebrow'      => 'Six days in Southwest Florida',
			'icon'         => 'map',
			'title'        => 'Plan your trip',
			'action_label' => 'Visitor guide',
			'action_href'  => home_url( '/visit/' ),
		) );
		?>

		<div class="cop-trip__grid">
			<?php foreach ( $cop_trip as $c ) : ?>
				<article class="cop-trip__card">
					<?php echo cop_icon( $c['icon'], 22, 'cop-trip__icon' ); ?>
					<h3 class="cop-trip__title"><?php echo cop_text( 'trip_' . $c['key'] . '_title', $c['title'] ); ?></h3>
					<ul class="cop-trip__list">
						<?php foreach ( $c['lines'] as $i => $line ) : ?>
							<li><?php echo cop_text( 'trip_' . $c['key'] . '_line' . ( $i + 1 ), $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
