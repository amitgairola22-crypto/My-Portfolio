<?php
/**
 * One-time, admin-click-triggered migration: creates the /recruits/,
 * /recruits/commitments/, and /watch/ pages (and wires their page
 * templates), and seeds the `commitments` ACF repeater on the Site
 * Settings options page (so the Commitments table is wp-admin-editable
 * from the start rather than silently relying on patterns/page-commitments.php's
 * hardcoded fallback), on whichever WordPress install this runs on.
 * Writes to the live DB, so it deliberately waits for a manual admin
 * click rather than auto-running on deploy — same pattern as the earlier
 * seed-2026-field.php / fix-2026-teams-games.php migrations. Self-destructs
 * after a successful run: removes its own require_once line from
 * functions.php and deletes this file.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_create_recruits_pages' );
	$url   = admin_url( 'admin-post.php?action=cop_create_recruits_pages&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — creates the /recruits/, /recruits/commitments/, and /watch/ pages, and seeds the Commitments table (Site Settings → Commitments) if it\'s empty. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_create_recruits_pages', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_create_recruits_pages' ) ) {
		wp_die( 'Not authorized.' );
	}

	$log = array();

	$make_page = function ( $title, $slug, $template, $parent_id = 0 ) use ( &$log ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing && (int) $existing->post_parent === (int) $parent_id ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
			$log[] = "Exists, template set: $slug (ID {$existing->ID})";
			return $existing->ID;
		}

		$id = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_parent'  => $parent_id,
			'post_content' => '',
		) );

		if ( is_wp_error( $id ) ) {
			$log[] = "ERROR creating $slug: " . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, '_wp_page_template', $template );
		$log[] = "Created: $slug (ID $id), template=$template, parent=$parent_id";
		return $id;
	};

	$recruits_id = $make_page( 'Recruits', 'recruits', 'page-recruits', 0 );
	$make_page( 'Commitments', 'commitments', 'page-commitments', $recruits_id );
	$make_page( 'Watch', 'watch', 'page-watch', 0 );

	if ( get_field( 'commitments', 'option' ) ) {
		$log[] = 'Commitments table already has data — left untouched.';
	} else {
		$commits = array(
			array( '7-0', 'SR', 'Adonis Ratliff', 'Archbishop Stepinac (N.Y.)', 'USC' ),
			array( '7-0', 'SR', 'Darius Ratliff', 'Archbishop Stepinac (N.Y.)', 'USC' ),
			array( '6-11', 'SR', 'Marcis Ponder', 'Gillion Academy (Va.)', 'Florida State' ),
			array( '6-10', 'SR', 'Aliou Dioum', 'CIA-Bella Vista (Ariz.)', 'West Virginia' ),
			array( '6-9', 'SR', 'Davion Adkins', 'Prolific Prep (Fla.)', 'Kansas' ),
			array( '6-9', 'SR', 'Ladarius Givan', 'Petersburg (Va.)', 'Mississippi State' ),
			array( '6-9', 'SR', 'Alex Smith', 'Prolific Prep (Fla.)', 'Ohio State' ),
			array( '6-8', 'SR', 'Latrell Allmond', 'Petersburg (Va.)', 'Oklahoma St.' ),
			array( '6-8', 'SR', 'T.J. Crumble', 'Long Island Lutheran (N.Y.)', 'North Texas' ),
			array( '6-8', 'SR', 'Caleb Gaskins', 'Miami Columbus (Fla.)', 'Miami' ),
			array( '6-7', 'SR', 'Collin Paul', 'Calvary Christian (Fla.)', 'Florida State' ),
			array( '6-7', 'SR', 'Dylan Perry', 'Archbishop Stepinac (N.Y.)', 'Monmouth' ),
			array( '6-6', 'SR', 'Jayden Hodge', 'Montverde Academy (Fla.)', 'Northwestern' ),
			array( '6-6', 'SR', 'Vaughn Karvala', 'CIA-Bella Vista (Ariz.)', 'Indiana' ),
			array( '6-6', 'SR', 'Jalen Montonati', 'Owasso (Okla.)', 'Oklahoma St.' ),
			array( '6-6', 'SR', 'Kevin Thomas', 'Montverde Academy (Fla.)', 'LSU' ),
			array( '6-6', 'SR', 'Abdou Toure', 'West Haven-Notre Dame (Conn.)', 'Arkansas' ),
			array( '6-5', 'SR', 'Kayden Allen', 'Long Island Lutheran (N.Y.)', 'Cincinnati' ),
			array( '6-5', 'SR', 'Dionycius Bakare', 'CIA-Bella Vista (Ariz.)', 'California' ),
			array( '6-5', 'SR', 'Ethan Bevis', 'The Villages (Fla.)', 'Air Force' ),
			array( '6-5', 'SR', 'Herly Brutus', 'The Villages (Fla.)', 'LSU' ),
			array( '6-5', 'SR', 'Jasiah Jervis', 'Archbishop Stepinac (N.Y.)', 'Michigan St.' ),
			array( '6-5', 'SR', 'Landon Krygier', 'West Haven-Notre Dame (Conn.)', 'Fairfield' ),
			array( '6-5', 'SR', 'Colben Landrew', 'Marietta Wheeler (Ga.)', 'UConn' ),
			array( '6-4', 'SR', 'Willie Burnett III', 'Gillion Academy (Va.)', 'Mississippi St.' ),
			array( '6-4', 'SR', 'Cello Jackson', 'Miami Columbus (Fla.)', 'Memphis' ),
			array( '6-4', 'SR', 'Amare James', 'Marietta Wheeler (Ga.)', 'Clemson' ),
			array( '6-4', 'SR', 'Latief Lorenzano-White', 'Philadelphia Imhotep (Pa.)', 'Drexel' ),
			array( '6-4', 'SR', 'Aaron McGee', 'Gillion Academy (Va.)', 'Arkansas St.' ),
			array( '6-4', 'SR', 'Prince-Alexander Moody', 'Bishop McNamara (Md.)', 'Indiana' ),
			array( '6-4', 'SR', 'Felipe Quinones', 'Miami Columbus (Fla.)', 'Florida Atlantic' ),
			array( '6-3', 'SR', 'Quentin Coleman', 'St. Louis Principia (Mo.)', 'Wake Forest' ),
			array( '6-3', 'SR', 'Hassan Koureissi', 'Archbishop Stepinac (N.Y.)', 'Fordham' ),
			array( '6-3', 'SR', 'Dhani Miller', 'Montverde Academy (Fla.)', 'Kent State' ),
			array( '6-3', 'SR', 'Boden Williams', 'Owasso (Okla.)', 'Oral Roberts' ),
			array( '6-2', 'SR', 'Marcus Johnson', 'Garfield Heights (Ohio)', 'South Carolina' ),
			array( '6-1', 'SR', 'Jordan Dill', 'Philadelphia Imhotep (Pa.)', 'Lemoyne' ),
			array( '5-11', 'SR', 'Lawrence Brown', 'Chantilly Paul VI (Va.)', 'Florida Gulf Coast' ),
			array( '5-11', 'SR', 'Miles Sadler', 'CIA-Bella Vista (Ariz.)', 'West Virginia' ),
		);

		$rows = array_map( function ( $c ) {
			return array(
				'height'      => $c[0],
				'class_year'  => $c[1],
				'player_name' => $c[2],
				'high_school' => $c[3],
				'college'     => $c[4],
			);
		}, $commits );

		update_field( 'commitments', $rows, 'option' );
		update_field( 'commitments_asof', 'Nov. 19, 2025', 'option' );
		$log[] = 'Seeded commitments table: ' . count( $rows ) . ' rows.';
	}

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}
	$log[] = 'Pattern cache cleared.';

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-create-recruits-pages.php';";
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

	// Self-destruct removes this file's own admin_notices hook before any
	// later page load fires, so a redirect-and-show-notice pattern never
	// actually displays anything — render the confirmation directly, now,
	// in this same request, instead.
	wp_die(
		'<h1>City of Palms migration complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
