<?php
/**
 * One-time, admin-click-triggered migration: creates the "Visit" section
 * (parent landing page + Hotels / Directions / Coaches & Scouts children),
 * giving the long-dead /visit/ nav link somewhere to go and closing out
 * the header/menu-mobile submenu added alongside this migration.
 *
 * Unlike every other custom page in this theme, these three are NOT
 * patterns/page-*.php + templates/page-*.html pairs — per explicit user
 * request, they're ordinary WordPress pages with real content in their
 * own post_content, using the theme's default page template (Ollie's own
 * template-page-centered pattern), so tournament staff can edit them
 * directly in the block editor without touching code. Confirmed this
 * actually works as real, editable Gutenberg blocks (not just HTML that
 * happens to render) by opening the Hotels page in wp-admin after
 * creating it locally — parses clean, no "invalid content" warning.
 *
 * Content is the client's own real, live visitor-info pages, fetched and
 * transcribed literally (names, addresses, rates, phone numbers, booking
 * links) rather than invented, per [[feedback_no_assumed_content]]:
 * - https://cityofpalmsclassic.com/visitors/hotels-2026/
 * - https://cityofpalmsclassic.com/visitors/directions/
 * - https://cityofpalmsclassic.com/visitors/coaches/
 *
 * Writes to the live DB, so it waits for a manual admin click rather than
 * auto-running on deploy — same pattern as every earlier content
 * migration in this theme. Self-destructs after a successful run.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_create_visit_pages' );
	$url   = admin_url( 'admin-post.php?action=cop_create_visit_pages&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — creates the Visit / Hotels / Directions / Coaches &amp; Scouts pages. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_create_visit_pages', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_create_visit_pages' ) ) {
		wp_die( 'Not authorized.' );
	}

	function cop_hotel_block( $name, $address, $rate, $url, $phone_note = '' ) {
		$addr_line = esc_html( $address );
		$rate_line = 'Friends &amp; Family rate: ' . esc_html( $rate ) . '/night';
		if ( $phone_note ) {
			$rate_line .= ' &middot; ' . esc_html( $phone_note );
		}
		return
			"<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . esc_html( $name ) . "</h3>\n<!-- /wp:heading -->\n\n" .
			"<!-- wp:paragraph -->\n<p>$addr_line</p>\n<!-- /wp:paragraph -->\n\n" .
			"<!-- wp:paragraph -->\n<p>$rate_line</p>\n<!-- /wp:paragraph -->\n\n" .
			"<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"is-style-cop-gold\"} -->\n<div class=\"wp-block-button is-style-cop-gold\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( $url ) . "\" target=\"_blank\" rel=\"noopener noreferrer\">Book now</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n" .
			"<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->\n\n";
	}

	$hotels_content = "<!-- wp:paragraph -->\n<p>2026 tournament hotel partners. Rates are a limited Friends &amp; Family block — book directly through each hotel's own link.</p>\n<!-- /wp:paragraph -->\n\n";

	$hotels_content .= cop_hotel_block( 'Luminary Hotel & Co.', '2200 Edwards Drive, Downtown Fort Myers, FL 33901', '$239.00', 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1776445350830&key=GRP&app=resvlink&_branch_match_id=1536813872363269960&_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi3OyczLts9MsTU0NzczMTE1NjWwMDZQy06ttHUPClBLLCiwLUotLgOpUqsrSk1LLSrKzEuPTyrKLy9OLbJ1zijKz00FAJEBASNgAAAA' );
	$hotels_content .= cop_hotel_block( 'Hilton Garden Inn', '12600 University Drive, Fort Myers, FL 33907', '$129.00', 'https://www.hilton.com/en/book/reservation/rooms/?ctyhocn=TPAFMGI&arrivalDate=2026-12-17&departureDate=2026-12-24&groupCode=90I&room1NumAdults=1&cid=OM,WW,HILTONLINK,EN,DirectLink' );
	$hotels_content .= cop_hotel_block( 'Holiday Inn Express – Airport', '14567 Global Pkwy, Fort Myers, FL 33913', '$119.00', 'https://www.ihg.com/holidayinnexpress/hotels/us/en/find-hotels/select-roomrate?fromRedirect=true&qSrt=sBR&qSlH=FMYTA&qRms=1&qAdlt=1&qCiD=19&qCiMy=112026&qCoD=24&qCoMy=112026&qGrpCd=CFF&setPMCookies=true&qSHBrC=EX&qDest=14567%20Global%20Parkway,%20Fort%20Myers,%20FL,%20US&showApp=true&adjustMonth=false&srb_u=1&qRmFltr=' );
	$hotels_content .= cop_hotel_block( 'TownePlace Suites', '8445 Dani Drive, Fort Myers, FL 33966', '$119.00', 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1776278611741&key=GRP&app=resvlink&_branch_match_id=1536813872363269960&_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi3OyczLts9MsTU0NzczMrcwMzQ0NzFUy06ttHUPClBLLCiwLUotLgOpUqsrSk1LLSrKzEuPTyrKLy9OLbJ1zijKz00FABM60h1gAAAA', 'or call (239) 689-5385 ext. 604' );
	$hotels_content .= cop_hotel_block( 'Double Tree by Hilton', '13051 Bell Tower Dr., Fort Myers, FL 33907', '$129.00', 'https://www.hilton.com/en/attend-my-event/fmybtdt-91d-a79441c6-1094-4dad-b9e5-fa3b05d47d6d/', 'or call (239) 482-2900' );
	$hotels_content .= cop_hotel_block( 'Hampton Inn DT Fort Myers', '2151 Johnson St., Downtown Fort Myers, FL 33901', '$129.00', 'https://www.hilton.com/en/book/reservation/flexibledates/?ctyhocn=RSWFRHX&arrivalDate=2026-09-21&departureDate=2026-09-22&room1NumAdults=1' );
	$hotels_content .= cop_hotel_block( 'Courtyard by Marriott', '4455 Metro Parkway, Fort Myers, FL 33916', '$84.00', 'https://www.marriott.com/event-reservations/reservation-link.mi?id=1784841253612&key=GRP&app=resvlink&_branch_match_id=1536813872363269960&_branch_referrer=H4sIAAAAAAAAA8soKSkottLXTywo0MtNLCrKzC8p0UvOz9UvSi0uy0wtN7LPTLE1NLcwsTAxNDI1NjM0UstOrbR1DwpQSywosAWpysnMy1arK0pNSy0qysxLj08qyi8vTi2ydc4oys9NBQA5s6mcYQAAAA%3D%3D' );
	$hotels_content .= cop_hotel_block( 'Hampton Inn Fort Myers Beach', '11281 Summerlin Square, Fort Myers Beach, FL 33931', '$119.00', 'https://www.hilton.com/en/book/reservation/rooms/?ctyhocn=FMYHSHX&arrivalDate=2026-12-17&departureDate=2026-12-24&groupCode=CHH90S&room1NumAdults=1&cid=OM,WW,HILTONLINK,EN,DirectLink' );

	$hotels_content .= "<!-- wp:heading {\"level\":2} -->\n<h2 class=\"wp-block-heading\">Recommended car rental</h2>\n<!-- /wp:heading -->\n\n";
	$hotels_content .= "<!-- wp:paragraph -->\n<p>Enterprise Rent-A-Car &middot; 855-266-9289</p>\n<!-- /wp:paragraph -->\n\n";
	$hotels_content .= "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"is-style-cop-gold\"} -->\n<div class=\"wp-block-button is-style-cop-gold\"><a class=\"wp-block-button__link wp-element-button\" href=\"https://elink.enterprise.com/en/24/06/city-of-palms-fan-account.html\" target=\"_blank\" rel=\"noopener noreferrer\">Discounted rate</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n";

	$directions_content = <<<'HTML'
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Tournament location</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>All games are played at <strong>Suncoast Credit Union Arena</strong>, on the campus of Florida SouthWestern State College (FSW).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>13351 FSW Lane<br>Fort Myers, FL 33919</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Directions from I-75</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Turn west onto Colonial Blvd. (exit 136) &#8212; go 7.7 miles</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Turn left at Summerlin Rd. &#8212; go 3.0 miles</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Turn right at FSW Drive</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
HTML;

	$coaches_content = <<<'HTML'
<!-- wp:paragraph -->
<p>Visiting coaches and scouts are encouraged to check in at our Coaches &amp; Scouts table to the left of the arena entrance. Credit card payment will be available. Please do not go to the box office window.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Two options of purchase</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Tournament Pass &#8212; Courtside, $250.</strong> Personnel will receive credentials indicating they purchased an event pass. Limited to 2nd-row courtside.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Single Day (in stands) &#8212; $100 per day.</strong> Personnel who purchase single-day passes will not receive credentials but will still sit in the designated coaches/scout section.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>Rosters and player evaluation sheets will be available upon arrival.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Coaches hotel</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Luminary Hotel &amp; Co., a Marriott Autograph Collection hotel.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Registration</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-cop-gold"} -->
<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="https://form.jotform.com/262714616525155" target="_blank" rel="noopener noreferrer">NBA Scout Registration 2026</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://form.jotform.com/262714231672151" target="_blank" rel="noopener noreferrer">Coach and Agent Registration 2026</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Questions?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>DeShonda Mayo</strong>, Director of Team Relations<br><a href="mailto:deshonda@cityofpalmsclassic.com">deshonda@cityofpalmsclassic.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Mary Schaack</strong>, Executive Director<br><a href="mailto:mary@cityofpalmsclassic.com">mary@cityofpalmsclassic.com</a></p>
<!-- /wp:paragraph -->
HTML;

	$visit_content = <<<'HTML'
<!-- wp:paragraph -->
<p>Everything you need for your trip to Fort Myers &#8212; where to stay, how to get to the arena, and information for visiting coaches and scouts.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-cop-gold"} -->
<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="/visit/hotels/">Hotels</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-cop-gold"} -->
<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="/visit/directions/">Directions</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-cop-gold"} -->
<div class="wp-block-button is-style-cop-gold"><a class="wp-block-button__link wp-element-button" href="/visit/coaches-scouts/">Coaches &amp; Scouts</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
HTML;

	$log = array();

	$make_page = function ( $title, $slug, $content, $parent_id ) use ( &$log ) {
		$existing = get_posts( array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_parent'    => $parent_id,
			'posts_per_page' => 1,
			'post_status'    => 'any',
		) );
		if ( $existing ) {
			$id = $existing[0]->ID;
			wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
			$log[] = "$title: already existed (ID $id), content refreshed";
		} else {
			$id = wp_insert_post( array(
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_parent'  => $parent_id,
				'post_content' => $content,
			) );
			$log[] = "$title: created (ID $id)";
		}
		return $id;
	};

	$visit_id = $make_page( 'Visit', 'visit', $visit_content, 0 );
	$make_page( 'Hotels', 'hotels', $hotels_content, $visit_id );
	$make_page( 'Directions', 'directions', $directions_content, $visit_id );
	$make_page( 'Coaches & Scouts', 'coaches-scouts', $coaches_content, $visit_id );

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}
	$log[] = 'Pattern cache cleared.';

	flush_rewrite_rules();
	$log[] = 'Rewrite rules flushed.';

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/create-visit-pages.php';";
	if ( false !== strpos( $contents, $needle ) ) {
		$contents = str_replace( "\n" . $needle, '', $contents );
		$contents = str_replace( $needle, '', $contents );
		file_put_contents( $functions_file, $contents );
		$log[] = 'Removed require_once from functions.php.';
	}
	$self = __FILE__;
	register_shutdown_function( function () use ( $self ) {
		@unlink( $self );
	} );

	wp_die(
		'<h1>City of Palms Visit pages created</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
