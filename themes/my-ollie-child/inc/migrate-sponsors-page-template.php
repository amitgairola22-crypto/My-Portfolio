<?php
/**
 * One-time migration: assign the page-sponsors template to the /sponsors/ page
 * and clear the pattern cache so the new page-sponsors-header pattern registers.
 *
 * Admin-click-triggered, not auto-run. Self-destructing.
 */

add_action( 'admin_notices', 'cop_sponsors_template_migration_notice' );
function cop_sponsors_template_migration_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = get_page_by_path( 'sponsors' );
	if ( ! $page || get_post_meta( $page->ID, '_wp_page_template', true ) === 'page-sponsors' ) {
		return;
	}
	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=cop_run_sponsors_template_migration' ),
		'cop_sponsors_template_migration'
	);
	echo '<div class="notice notice-warning"><p><strong>Sponsors page migration ready:</strong> ';
	echo 'assigns the new <em>page-sponsors</em> template (adds "Our sponsors" logo section above the packages). ';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary">Run now</a> ';
	echo '&mdash; runs once, then removes itself.</p></div>';
}

add_action( 'admin_post_cop_run_sponsors_template_migration', 'cop_run_sponsors_template_migration' );
function cop_run_sponsors_template_migration() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cop_sponsors_template_migration' ) ) {
		wp_die( 'Not allowed.' );
	}

	$page = get_page_by_path( 'sponsors' );
	if ( ! $page ) {
		wp_die( 'Sponsors page (slug "sponsors") not found.' );
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-sponsors' );

	$theme = wp_get_theme();
	$theme->delete_pattern_cache();
	if ( $theme->parent() ) {
		$theme->parent()->delete_pattern_cache();
	}

	cop_sponsors_template_migration_self_destruct();

	wp_die(
		'<p><strong>Done.</strong> Sponsors page (ID ' . (int) $page->ID . ') now uses the <em>page-sponsors</em> template — the "Our sponsors" logo section will appear above the packages.</p>' .
		'<p>Migration code removed. <a href="' . esc_url( home_url( '/sponsors/' ) ) . '" target="_blank">View /sponsors/</a></p>',
		'Migration complete',
		array( 'back_link' => true )
	);
}

function cop_sponsors_template_migration_self_destruct() {
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$needle         = "require_once get_stylesheet_directory() . '/inc/migrate-sponsors-page-template.php';\n";
	$contents = file_get_contents( $functions_file );
	if ( $contents !== false && strpos( $contents, $needle ) !== false ) {
		file_put_contents( $functions_file, str_replace( $needle, '', $contents ) );
	}
	@unlink( __FILE__ ); // phpcs:ignore
}
