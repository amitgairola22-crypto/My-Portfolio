<?php
/**
 * One-time migration: restructure the Hotels page ('hotels' slug) content
 * into a two-column card grid (cop-hotel-grid / cop-hotel-card), matching
 * the local XAMPP copy. Every address/rate/booking-link below is
 * transcribed verbatim from the live page's existing content — nothing
 * added, removed, or reworded, only the wrapping block markup changes.
 *
 * Admin-click-triggered, not auto-run (this edits live post_content).
 * Self-destructing: on a successful run it removes its own require_once
 * line from functions.php and deletes this file.
 */

add_action( 'admin_notices', 'cop_hotels_grid_migration_notice' );
function cop_hotels_grid_migration_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = get_page_by_path( 'hotels' );
	if ( ! $page || strpos( $page->post_content, 'cop-hotel-grid' ) !== false ) {
		return;
	}
	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=cop_run_hotels_grid_migration' ),
		'cop_hotels_grid_migration'
	);
	echo '<div class="notice notice-warning"><p><strong>Hotels page migration ready:</strong> ';
	echo 'restructures the Hotels page into a two-column card grid (matches the header width fix). ';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary">Run migration now</a> ';
	echo '&mdash; edits the live Hotels page content once, then this notice and the migration code remove themselves.</p></div>';
}

add_action( 'admin_post_cop_run_hotels_grid_migration', 'cop_run_hotels_grid_migration' );
function cop_run_hotels_grid_migration() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cop_hotels_grid_migration' ) ) {
		wp_die( 'Not allowed.' );
	}

	$page = get_page_by_path( 'hotels' );
	if ( ! $page ) {
		wp_die( 'Hotels page (slug "hotels") not found — nothing to migrate.' );
	}

	$hotels = array(
		array(
			'name'    => 'Luminary Hotel &amp; Co.',
			'address' => '2200 Edwards Drive, Downtown Fort Myers, FL 33901',
			'rate'    => 'Friends &amp; Family rate: $239.00/night',
			'href'    => 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1776445350830&#038;key=GRP&#038;app=resvlink&#038;_branch_match_id=1536813872363269960&#038;_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi3OyczLts9MsTU0NzczMTE1NjWwMDZQy06ttHUPClBLLCiwLUotLgOpUqsrSk1LLSrKzEuPTyrKLy9OLbJ1zijKz00FAJEBASNgAAAA',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Hilton Garden Inn',
			'address' => '12600 University Drive, Fort Myers, FL 33907',
			'rate'    => 'Friends &amp; Family rate: $129.00/night',
			'href'    => 'https://www.hilton.com/en/book/reservation/rooms/?ctyhocn=TPAFMGI&#038;arrivalDate=2026-12-17&#038;departureDate=2026-12-24&#038;groupCode=90I&#038;room1NumAdults=1&#038;cid=OM,WW,HILTONLINK,EN,DirectLink',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Holiday Inn Express &#8211; Airport',
			'address' => '14567 Global Pkwy, Fort Myers, FL 33913',
			'rate'    => 'Friends &amp; Family rate: $119.00/night',
			'href'    => 'https://www.ihg.com/holidayinnexpress/hotels/us/en/find-hotels/select-roomrate?fromRedirect=true&#038;qSrt=sBR&#038;qSlH=FMYTA&#038;qRms=1&#038;qAdlt=1&#038;qCiD=19&#038;qCiMy=112026&#038;qCoD=24&#038;qCoMy=112026&#038;qGrpCd=CFF&#038;setPMCookies=true&#038;qSHBrC=EX&#038;qDest=14567%20Global%20Parkway,%20Fort%20Myers,%20FL,%20US&#038;showApp=true&#038;adjustMonth=false&#038;srb_u=1&#038;qRmFltr=',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'TownePlace Suites',
			'address' => '8445 Dani Drive, Fort Myers, FL 33966',
			'rate'    => 'Friends &amp; Family rate: $119.00/night &middot; or call (239) 689-5385 ext. 604',
			'href'    => 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1776278611741&#038;key=GRP&#038;app=resvlink&#038;_branch_match_id=1536813872363269960&#038;_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi3OyczLts9MsTU0NzczMrcwMzQ0NzFUy06ttHUPClBLLCiwLUotLgOpUqsrSk1LLSrKzEuPTyrKLy9OLbJ1zijKz00FABM60h1gAAAA',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Double Tree by Hilton',
			'address' => '13051 Bell Tower Dr., Fort Myers, FL 33907',
			'rate'    => 'Friends &amp; Family rate: $129.00/night &middot; or call (239) 482-2900',
			'href'    => 'https://www.hilton.com/en/attend-my-event/fmybtdt-91d-a79441c6-1094-4dad-b9e5-fa3b05d47d6d/',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Hampton Inn DT Fort Myers',
			'address' => '2151 Johnson St., Downtown Fort Myers, FL 33901',
			'rate'    => 'Friends &amp; Family rate: $129.00/night',
			'href'    => 'https://www.hilton.com/en/book/reservation/flexibledates/?ctyhocn=RSWFRHX&#038;arrivalDate=2026-09-21&#038;departureDate=2026-09-22&#038;room1NumAdults=1',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Courtyard by Marriott',
			'address' => '4455 Metro Parkway, Fort Myers, FL 33916',
			'rate'    => 'Friends &amp; Family rate: $84.00/night',
			'href'    => 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1784841253612&#038;key=GRP&#038;app=resvlink&#038;_branch_match_id=1536813872363269960&#038;_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi0uy0wtN7LPTLE1NLcwsTAxNDI1NjM0UstOrbR1DwpQSywosAWpysnMy1arK0pNSy0qysxLj08qyi8vTi2ydc4oys9NBQA5s6mcYQAAAA%3D%3D',
			'cta'     => 'Book now',
		),
		array(
			'name'    => 'Hampton Inn Fort Myers Beach',
			'address' => '11281 Summerlin Square, Fort Myers Beach, FL 33931',
			'rate'    => 'Friends &amp; Family rate: $119.00/night',
			'href'    => 'https://www.hilton.com/en/book/reservation/rooms/?ctyhocn=FMYHSHX&#038;arrivalDate=2026-12-17&#038;departureDate=2026-12-24&#038;groupCode=CHH90S&#038;room1NumAdults=1&#038;cid=OM,WW,HILTONLINK,EN,DirectLink',
			'cta'     => 'Book now',
		),
	);

	$cards = '';
	foreach ( $hotels as $h ) {
		$cards .= '<!-- wp:group {"className":"cop-hotel-card","layout":{"type":"default"}} -->' . "\n";
		$cards .= '<div class="wp-block-group cop-hotel-card"><!-- wp:heading {"level":3} -->' . "\n";
		$cards .= '<h3 class="wp-block-heading">' . $h['name'] . '</h3>' . "\n";
		$cards .= '<!-- /wp:heading -->' . "\n\n";
		$cards .= '<!-- wp:paragraph -->' . "\n";
		$cards .= '<p>' . $h['address'] . '</p>' . "\n";
		$cards .= '<!-- /wp:paragraph -->' . "\n\n";
		$cards .= '<!-- wp:paragraph -->' . "\n";
		$cards .= '<p>' . $h['rate'] . '</p>' . "\n";
		$cards .= '<!-- /wp:paragraph -->' . "\n\n";
		$cards .= '<!-- wp:buttons -->' . "\n";
		$cards .= '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-cop-gold"} -->' . "\n";
		$cards .= '<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="' . $h['href'] . '" target="_blank" rel="noopener noreferrer">' . $h['cta'] . '</a></div>' . "\n";
		$cards .= '<!-- /wp:button --></div>' . "\n";
		$cards .= '<!-- /wp:buttons --></div>' . "\n";
		$cards .= '<!-- /wp:group -->' . "\n\n";
	}

	$content  = '<!-- wp:paragraph -->' . "\n";
	$content .= "<p>2026 tournament hotel partners. Rates are a limited Friends &amp; Family block — book directly through each hotel's own link.</p>\n";
	$content .= '<!-- /wp:paragraph -->' . "\n\n";
	$content .= '<!-- wp:group {"className":"cop-hotel-grid","layout":{"type":"grid","columnCount":2}} -->' . "\n";
	$content .= '<div class="wp-block-group cop-hotel-grid">' . "\n";
	$content .= $cards;
	$content .= '</div>' . "\n";
	$content .= '<!-- /wp:group -->' . "\n\n";
	$content .= '<!-- wp:heading {"level":2} -->' . "\n";
	$content .= '<h2 class="wp-block-heading">Recommended car rental</h2>' . "\n";
	$content .= '<!-- /wp:heading -->' . "\n\n";
	$content .= '<!-- wp:paragraph -->' . "\n";
	$content .= '<p>Enterprise Rent-A-Car &middot; 855-266-9289</p>' . "\n";
	$content .= '<!-- /wp:paragraph -->' . "\n\n";
	$content .= '<!-- wp:buttons -->' . "\n";
	$content .= '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-cop-gold"} -->' . "\n";
	$content .= '<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="https://elink.enterprise.com/en/24/06/city-of-palms-fan-account.html" target="_blank" rel="noopener noreferrer">Discounted rate</a></div>' . "\n";
	$content .= '<!-- /wp:button --></div>' . "\n";
	$content .= '<!-- /wp:buttons -->';

	kses_remove_filters();
	$result = wp_update_post(
		array(
			'ID'           => $page->ID,
			'post_content' => $content,
		),
		true
	);
	kses_init_filters();

	if ( is_wp_error( $result ) ) {
		wp_die( 'Migration failed: ' . esc_html( $result->get_error_message() ) );
	}

	cop_hotels_grid_migration_self_destruct();

	wp_safe_redirect( admin_url( 'edit.php?post_type=page&cop_hotels_migrated=1' ) );
	exit;
}

function cop_hotels_grid_migration_self_destruct() {
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$needle         = "require_once get_stylesheet_directory() . '/inc/update-hotels-grid-2026.php';\n";

	$contents = file_get_contents( $functions_file );
	if ( $contents !== false && strpos( $contents, $needle ) !== false ) {
		file_put_contents( $functions_file, str_replace( $needle, '', $contents ) );
	}

	// phpcs:ignore WordPress.PHP.NoSilencedErrors -- best-effort; if the
	// filesystem won't allow self-delete the require_once line above is
	// already gone, so this file is just inert leftover, not a problem.
	@unlink( __FILE__ );
}

add_action( 'admin_notices', function () {
	if ( isset( $_GET['cop_hotels_migrated'] ) && current_user_can( 'manage_options' ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Hotels page migrated to the two-column grid layout.</p></div>';
	}
} );
