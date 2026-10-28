<?php
/**
 * One-time migration: restructure the Directions page ('directions' slug,
 * child of 'visit') into a two-column layout — directions text on the
 * left, map on the right — using a native Gutenberg Columns block
 * (50%/50% width set on the block itself, editable in the block editor,
 * not CSS). Every heading/paragraph/list-item/map-embed value is
 * transcribed verbatim from the existing content.
 *
 * Also removes a stray inline `<style data-wp-block-html="css">` block
 * found in the live page's current content (an old one-off hack styling
 * .cop-map-embed inline, capping the map at max-width:600px) — it isn't
 * in the theme-authored version of this content and would conflict with
 * the new column layout (clamping the map narrower than its 50% column).
 * The theme's own site-chrome.css now owns this styling.
 *
 * Admin-click-triggered, not auto-run. Self-destructing: removes its own
 * require_once line from functions.php and deletes this file on success.
 */

add_action( 'admin_notices', 'cop_directions_columns_migration_notice' );
function cop_directions_columns_migration_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = cop_directions_columns_migration_find_page();
	if ( ! $page || strpos( $page->post_content, 'cop-directions-columns' ) !== false ) {
		return;
	}
	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=cop_run_directions_columns_migration' ),
		'cop_directions_columns_migration'
	);
	echo '<div class="notice notice-warning"><p><strong>Directions page migration ready:</strong> ';
	echo 'restructures the Directions page into a two-column layout (text left, map right) using a native Gutenberg Columns block. ';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary">Run migration now</a> ';
	echo '&mdash; edits the live Directions page content once, then this notice and the migration code remove themselves.</p></div>';
}

add_action( 'admin_post_cop_run_directions_columns_migration', 'cop_run_directions_columns_migration' );
function cop_run_directions_columns_migration() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cop_directions_columns_migration' ) ) {
		wp_die( 'Not allowed.' );
	}

	$page = cop_directions_columns_migration_find_page();
	if ( ! $page ) {
		wp_die( 'Directions page (slug "directions") not found — nothing to migrate.' );
	}

	$content = <<<'CONTENT'
<!-- wp:columns {"className":"cop-directions-columns"} -->
<div class="wp-block-columns cop-directions-columns">

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">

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

</div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">

<!-- wp:html -->
<div class="cop-map-embed"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7138.078958987131!2d-81.89105435944545!3d26.550999575563058!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88db3fecd700be45%3A0xb267c9599aae1d1e!2sFlorida+SouthWestern+State+College+-+Lee+Campus!5e0!3m2!1sen!2sus!4v1459342387237" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map to Suncoast Credit Union Arena"></iframe></div>
<!-- /wp:html -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
CONTENT;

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

	cop_directions_columns_migration_self_destruct();

	wp_safe_redirect( admin_url( 'edit.php?post_type=page&cop_directions_migrated=1' ) );
	exit;
}

/**
 * get_page_by_path() doesn't reliably match a leaf slug for a child page
 * in every environment (confirmed: returned null locally for this exact
 * 'directions' slug even though the page exists under 'visit') — use a
 * plain slug lookup instead, which isn't path/hierarchy-sensitive.
 */
function cop_directions_columns_migration_find_page() {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => 'directions',
			'post_status'    => 'publish',
			'numberposts'    => 1,
			'no_found_rows'  => true,
		)
	);
	return $pages ? $pages[0] : null;
}

function cop_directions_columns_migration_self_destruct() {
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$needle         = "require_once get_stylesheet_directory() . '/inc/update-directions-columns-2026.php';\n";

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
	if ( isset( $_GET['cop_directions_migrated'] ) && current_user_can( 'manage_options' ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Directions page migrated to the two-column layout.</p></div>';
	}
} );
