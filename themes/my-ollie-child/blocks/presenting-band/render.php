<?php
/**
 * PresentingBand — decompiled from HomePreseason.jsx (entry b4d42d00 in
 * the 06-standalone preseason bundle). Sits between TicketsBand and
 * SponsorWall.
 *
 * Logo: the presenting-tier cop_sponsor's logo if one is set; otherwise
 * falls back to the crest logo already in assets/images/.
 * Text: verbatim from the prototype — static editorial, not DB-driven.
 */

defined( 'ABSPATH' ) || exit;

// Resolve presenting sponsor logo from DB.
$presenting = get_posts( array(
	'post_type'      => 'cop_sponsor',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'tax_query'      => array( array(
		'taxonomy' => 'cop_sponsor_tier',
		'field'    => 'slug',
		'terms'    => 'presenting',
	) ),
) );

$logo_src = '';
$logo_alt = 'City of Palms Classic';

if ( $presenting ) {
	$logo_field = get_field( 'logo', $presenting[0]->ID );
	if ( $logo_field ) {
		$logo_src = is_array( $logo_field ) ? ( $logo_field['url'] ?? '' ) : $logo_field;
		$logo_alt = $presenting[0]->post_title;
	}
}

// Fallback to the 50th anniversary logo already in assets.
if ( ! $logo_src ) {
	$logo_src = get_stylesheet_directory_uri() . '/assets/images/logo-50th.webp';
	$logo_alt = 'City of Palms Classic';
}

$icon = cop_icon( 'handshake', 18 );
?>
<section class="cop-presenting-band" data-theme="dark">
	<div class="cop-presenting-band__inner">
		<span class="cop-presenting-band__label"><?php echo cop_text( 'presenting_band_label', 'Presented by' ); ?></span>
		<img
			src="<?php echo esc_url( $logo_src ); ?>"
			alt="<?php echo esc_attr( $logo_alt ); ?>"
			class="cop-presenting-band__logo"
			loading="lazy"
			decoding="async"
		/>
		<span class="cop-presenting-band__pitch">
			<?php if ( $icon ) echo $icon; // phpcs:ignore ?>
			<?php echo cop_text( 'presenting_band_pitch', 'Court signage, broadcast inventory and hospitality packages available for 2026' ); ?>
		</span>
	</div>
</section>
