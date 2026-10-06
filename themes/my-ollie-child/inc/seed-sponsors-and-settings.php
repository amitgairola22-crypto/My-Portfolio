<?php
/**
 * ONE-TIME production seed: the preseason-homepage build (this round)
 * created 21 cop_sponsor posts (5 official/"gold", 16 supporting/"partner",
 * logos sideloaded from cityofpalms.b-cdn.net — the same CDN already used
 * for the live site's real sponsor images, not invented) and a handful of
 * ACF "COP — Site Settings" option values (milestone, dates, ticket
 * pricing) in the local XAMPP database. Like every seed before it,
 * database content never deploys with the theme — see project memory —
 * so this script carries that same data to Convesio.
 *
 * Idempotent by design (not just by a one-shot flag): every sponsor is
 * looked up by its deterministic slug before insert, so a crashed/retried
 * run can't create duplicates, and every option is a plain overwrite with
 * the same canonical value either way. Does nothing until an admin
 * deliberately clicks "Run", reports exactly what it did, then removes
 * itself from the theme.
 */

defined( 'ABSPATH' ) || exit;

// Tier term slug => CDN source, in the exact order the approved prototype
// (ui_kits/site-desktop/HomeAlt.jsx: GOLD_SPONSORS / PARTNERS) displays them.
$cop_sponsor_seed = array(
	// official ("Gold sponsors" ribbon)
	array( 'tier' => 'official', 'order' => 1, 'title' => 'Attorney Joe North · The North Law Firm', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2023/05/attorney_joe_north_logo.svg' ),
	array( 'tier' => 'official', 'order' => 2, 'title' => 'Lee Health', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2025/10/LeeHealth2025_Gold.webp' ),
	array( 'tier' => 'official', 'order' => 3, 'title' => 'Lennar', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2025/10/Lennar_Gold.webp' ),
	array( 'tier' => 'official', 'order' => 4, 'title' => 'Edison National Bank', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2025/10/Edison2025_Gold.webp' ),
	array( 'tier' => 'official', 'order' => 5, 'title' => 'Fort Myers · Lee County Sports Development', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2025/10/FM_LeeCountySports_Gold.webp' ),
	// supporting ("Our partners" wall)
	array( 'tier' => 'supporting', 'order' => 1, 'title' => 'Nike', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2015/03/sponsor-nike-300x107.png' ),
	array( 'tier' => 'supporting', 'order' => 2, 'title' => 'MaxPreps', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2015/03/sponsor-maxpreps-300x87.png' ),
	array( 'tier' => 'supporting', 'order' => 3, 'title' => 'Arthrex', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2025/01/LG1-00001-en-US_B_Arthrex-–-Making-People-Better_Logo_Titanium_RGB-300x132.png' ),
	array( 'tier' => 'supporting', 'order' => 4, 'title' => 'Bank of America', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2024/08/BankofAmerica2024-300x32.png' ),
	array( 'tier' => 'supporting', 'order' => 5, 'title' => 'Millennium Physician Group', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2021/10/Millennium-10-21-300x93.png' ),
	array( 'tier' => 'supporting', 'order' => 6, 'title' => 'Chapman Insurance Group', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2024/08/Chapman2024-300x75.png' ),
	array( 'tier' => 'supporting', 'order' => 7, 'title' => 'First Horizon', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2022/02/First-Horizon-Logo.png' ),
	array( 'tier' => 'supporting', 'order' => 8, 'title' => 'HeadPinz Entertainment Center', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2019/05/HeadPinz-2-300x111.png' ),
	array( 'tier' => 'supporting', 'order' => 9, 'title' => "Doc Ford's Rum Bar & Grille", 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2021/06/docfords-logo-300x130.png' ),
	array( 'tier' => 'supporting', 'order' => 10, 'title' => 'Marquis Wealth Management Group', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2015/03/logo-marquis-300x101.png' ),
	array( 'tier' => 'supporting', 'order' => 11, 'title' => 'Broadway Palm Dinner Theatre', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2015/03/broadway-palm-dinner-theatre-300x68.jpg' ),
	array( 'tier' => 'supporting', 'order' => 12, 'title' => 'Palm City Iron Works', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2021/10/PalmCityIronworks-MainLogo-300x113.png' ),
	array( 'tier' => 'supporting', 'order' => 13, 'title' => 'Busey Wealth Management', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2018/11/WM_New-300x56.jpg' ),
	array( 'tier' => 'supporting', 'order' => 14, 'title' => 'The Beaches of Fort Myers & Sanibel', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2024/08/VCB-300x132.png' ),
	array( 'tier' => 'supporting', 'order' => 15, 'title' => 'SWFL YMCA', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2015/03/logo-ymca-300x228.png' ),
	array( 'tier' => 'supporting', 'order' => 16, 'title' => 'Sideline Interactive', 'src' => 'https://cityofpalms.b-cdn.net/wp-content/uploads/2023/03/sideline-horz-300x70.png' ),
);

$cop_settings_seed = array(
	'milestone'         => '50 Years',
	'date_label'        => 'Dec. 18–23, 2026',
	'tournament_start'  => '2026-12-18', // ACF date_picker raw storage format (Y-m-d)
	'tournament_end'    => '2026-12-23',
	'tickets_url'       => 'https://fswarena.evenue.net/events/CITY',
	'advance_sales'     => 'June 16 – December 17, 2026',
	'single_day_onsale' => 'September 14, 2026',
);

$cop_ticket_tiers_seed = array(
	array( 'name' => 'Six-Day Pass', 'price' => '$200', 'on_sale' => 'June 6, 2026', 'note' => 'Any seat in the arena' ),
	array( 'name' => 'Championship Pass', 'price' => '$105', 'on_sale' => 'June 6, 2026', 'note' => 'Dec. 21–23 — quarterfinals through the championship' ),
	array( 'name' => 'Student', 'price' => '$15', 'on_sale' => '', 'note' => 'Box office only, valid student ID required' ),
);

add_action( 'admin_notices', 'cop_seed_sponsors_admin_notice' );
function cop_seed_sponsors_admin_notice() {
	if ( get_option( 'cop_seed_sponsors_settings_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=cop_run_seed_sponsors' ), 'cop_run_seed_sponsors' );
	echo '<div class="notice notice-error"><p><strong>City of Palms preseason-homepage data seed available.</strong> ';
	echo 'Creates the 21 sponsor logos (5 gold, 16 partner) and sets the site-settings tournament/ticket options used by the new preseason homepage. Safe to run even if some of this already exists — each sponsor is matched by slug and skipped if present. Runs once, reports exactly what it did, then removes itself from the theme.</p><p>';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary" onclick="return confirm(\'Run the sponsor/settings seed now? This writes to the live database and cannot be undone by clicking again.\');">Run seed</a>';
	echo '</p></div>';
}

add_action( 'admin_post_cop_run_seed_sponsors', 'cop_run_seed_sponsors' );
function cop_run_seed_sponsors() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'cop_run_seed_sponsors' );

	if ( get_option( 'cop_seed_sponsors_settings_done' ) ) {
		wp_die( 'Already run — see the option cop_seed_sponsors_settings_done for the prior log.' );
	}

	set_time_limit( 300 );
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	global $cop_sponsor_seed, $cop_settings_seed, $cop_ticket_tiers_seed;

	$log = array();

	// ---- 1. Sponsors ----
	foreach ( $cop_sponsor_seed as $s ) {
		$slug     = sanitize_title( $s['title'] );
		$existing = get_page_by_path( $slug, OBJECT, 'cop_sponsor' );

		if ( $existing ) {
			$log[] = "sponsor {$s['title']}: already exists as post {$existing->ID}, skipped";
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'   => 'cop_sponsor',
			'post_status' => 'publish',
			'post_title'  => $s['title'],
			'post_name'   => $slug,
			'menu_order'  => $s['order'],
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$log[] = "FAILED to create sponsor {$s['title']}: " . ( is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error' );
			continue;
		}

		$is_svg = ( 'svg' === strtolower( pathinfo( $s['src'], PATHINFO_EXTENSION ) ) );
		if ( $is_svg ) {
			add_filter( 'upload_mimes', 'cop_seed_allow_svg_mime' );
			$tmp = download_url( $s['src'] );
			if ( is_wp_error( $tmp ) ) {
				$log[] = "sponsor {$s['title']}: logo download FAILED — " . $tmp->get_error_message();
				remove_filter( 'upload_mimes', 'cop_seed_allow_svg_mime' );
				continue;
			}
			$file_array = array( 'name' => basename( $s['src'] ), 'tmp_name' => $tmp );
			$attachment_id = media_handle_sideload( $file_array, $post_id );
			remove_filter( 'upload_mimes', 'cop_seed_allow_svg_mime' );
			if ( is_wp_error( $attachment_id ) ) {
				@unlink( $tmp );
				$log[] = "sponsor {$s['title']}: logo sideload FAILED — " . $attachment_id->get_error_message();
				continue;
			}
		} else {
			$attachment_id = media_sideload_image( $s['src'], $post_id, $s['title'], 'id' );
			if ( is_wp_error( $attachment_id ) ) {
				$log[] = "sponsor {$s['title']}: logo sideload FAILED — " . $attachment_id->get_error_message();
				continue;
			}
		}

		update_field( 'logo', $attachment_id, $post_id );
		wp_set_object_terms( $post_id, $s['tier'], 'cop_sponsor_tier', false );

		$log[] = "sponsor {$s['title']}: CREATED post {$post_id}, tier={$s['tier']}, order={$s['order']}, logo attachment {$attachment_id}";
	}

	// ---- 2. Site settings options ----
	foreach ( $cop_settings_seed as $field => $value ) {
		update_field( $field, $value, 'option' );
		$log[] = "option {$field}: set to \"{$value}\"";
	}

	update_field( 'ticket_tiers', $cop_ticket_tiers_seed, 'option' );
	$log[] = 'option ticket_tiers: set (' . count( $cop_ticket_tiers_seed ) . ' tiers)';

	// current_year's value is a cop_year TERM ID, which is not guaranteed to
	// match between the local and production databases — resolve it by slug.
	$year_term = get_term_by( 'slug', '2026', 'cop_year' );
	if ( $year_term ) {
		update_field( 'current_year', $year_term->term_id, 'option' );
		$log[] = "option current_year: set to term {$year_term->term_id} (slug 2026)";
	} else {
		$log[] = 'option current_year: FAILED — no cop_year term with slug "2026" found';
	}

	update_option( 'cop_seed_sponsors_settings_done', array(
		'when' => current_time( 'mysql' ),
		'log'  => $log,
	) );

	$self_destruct_ok = cop_seed_sponsors_self_destruct();

	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><meta charset="utf-8"><title>Sponsor/settings seed — done</title>';
	echo '<body style="font:14px/1.5 -apple-system,sans-serif;max-width:860px;margin:40px auto;padding:0 20px">';
	echo '<h1>Sponsor &amp; settings seed complete</h1>';
	echo '<p>' . count( $log ) . ' line(s) below. Self-cleanup ' . ( $self_destruct_ok ? 'succeeded — this file and its require_once line are gone.' : 'did <strong>not</strong> fully succeed — the option flag still prevents a re-run, but you should manually delete inc/seed-sponsors-and-settings.php and its require_once line from functions.php.' ) . '</p>';
	echo '<pre style="background:#f3f3f3;padding:16px;white-space:pre-wrap">' . esc_html( implode( "\n", $log ) ) . '</pre>';
	echo '<p><a href="' . esc_url( admin_url() ) . '">&larr; Back to wp-admin</a></p>';
	echo '</body>';
	exit;
}

function cop_seed_allow_svg_mime( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}

function cop_seed_sponsors_self_destruct() {
	$theme_dir      = get_stylesheet_directory();
	$functions_file = $theme_dir . '/functions.php';
	$this_file      = $theme_dir . '/inc/seed-sponsors-and-settings.php';
	$needle         = "require_once get_stylesheet_directory() . '/inc/seed-sponsors-and-settings.php';";
	$functions_ok   = true;
	$file_ok        = true;

	if ( file_exists( $functions_file ) && is_writable( $functions_file ) ) {
		$contents = file_get_contents( $functions_file );
		if ( false !== strpos( $contents, $needle ) ) {
			$contents     = str_replace( $needle . "\n", '', $contents );
			$contents     = str_replace( $needle, '', $contents );
			$functions_ok = ( false !== file_put_contents( $functions_file, $contents ) );
		}
	} else {
		$functions_ok = false;
	}

	if ( file_exists( $this_file ) ) {
		$file_ok = @unlink( $this_file );
	}

	return $functions_ok && $file_ok;
}
