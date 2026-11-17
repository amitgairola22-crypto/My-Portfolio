<?php
defined( 'ABSPATH' ) || exit;

/*
 * Inline front-end text editing for logged-in editors.
 *
 * Usage in patterns / blocks:
 *   echo cop_text( 'my_key', 'Default copy here.' );
 *
 * Edit mode is per-user, stored in user meta (cop_inline_edit_enabled).
 * Default = OFF so no accidental edits on login.
 * Toggle via the "✏ Edit Mode" button in the front-end admin bar.
 *
 * Security:
 *   - Spans always rendered for edit_posts users; JS controls editability.
 *   - Save/reset AJAX require nonce + edit_posts capability.
 *   - All saved values pass through wp_kses_post().
 */

/* ── Helpers ────────────────────────────────────────────────────────── */

function cop_text_allowed_tags(): array {
	return array(
		'a'      => array( 'href' => true, 'title' => true, 'target' => true, 'rel' => true ),
		'br'     => array(),
		'em'     => array(),
		'strong' => array(),
		'span'   => array( 'class' => true ),
	);
}

/** Returns true when the current user has enabled inline editing. */
function cop_is_edit_mode(): bool {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		return false;
	}
	return (bool) get_user_meta( get_current_user_id(), 'cop_inline_edit_enabled', true );
}

/**
 * Returns the stored text override for $key, or $default.
 * Logged-in editors always get a <span data-cop-key> wrapper;
 * whether that span becomes contenteditable is controlled by JS + edit mode.
 */
function cop_text( string $key, string $default = '' ): string {
	$key = sanitize_key( $key );
	if ( $key === '' ) {
		return wp_kses_post( $default );
	}

	$stored = get_option( 'cop_text_' . $key );
	$value  = ( $stored !== false && $stored !== '' ) ? $stored : $default;
	$safe   = wp_kses_post( $value );

	if ( ! is_admin() && current_user_can( 'edit_posts' ) ) {
		return '<span class="cop-editable" data-cop-key="' . esc_attr( $key ) . '">' . $safe . '</span>';
	}

	return $safe;
}

/* ── Enqueue assets (front end, editors only) ───────────────────────── */
add_action( 'wp_enqueue_scripts', 'cop_inline_edit_enqueue' );
function cop_inline_edit_enqueue(): void {
	if ( ! current_user_can( 'edit_posts' ) || is_admin() ) return;

	$uri = get_stylesheet_directory_uri();
	$dir = get_stylesheet_directory();

	wp_enqueue_style(
		'cop-inline-edit',
		$uri . '/assets/css/inline-edit.css',
		array( 'cop-tokens' ),
		filemtime( $dir . '/assets/css/inline-edit.css' )
	);
	wp_enqueue_script(
		'cop-inline-edit',
		$uri . '/assets/js/inline-edit.js',
		array(),
		filemtime( $dir . '/assets/js/inline-edit.js' ),
		true
	);
	wp_enqueue_script(
		'cop-inline-edit-rows',
		$uri . '/assets/js/inline-edit-rows.js',
		array( 'cop-inline-edit' ),
		filemtime( $dir . '/assets/js/inline-edit-rows.js' ),
		true
	);
	wp_localize_script( 'cop-inline-edit', 'COP_EDIT', array(
		'ajax_url'  => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'cop_inline_edit' ),
		'edit_mode' => cop_is_edit_mode(),
	) );
}

/* ── Admin bar toggle (front end only) ──────────────────────────────── */
add_action( 'admin_bar_menu', 'cop_edit_mode_admin_bar', 100 );
function cop_edit_mode_admin_bar( WP_Admin_Bar $bar ): void {
	if ( is_admin() || ! current_user_can( 'edit_posts' ) ) return;

	$on = cop_is_edit_mode();

	$bar->add_node( array(
		'id'    => 'cop-edit-mode',
		'title' => '<span class="cop-ab-toggle ' . ( $on ? 'is-on' : 'is-off' ) . '" id="cop-ab-toggle">'
		         . '<span class="cop-ab-toggle__track"><span class="cop-ab-toggle__thumb"></span></span>'
		         . '<span class="cop-ab-toggle__label">' . ( $on ? 'Editing ON' : 'Editing OFF' ) . '</span>'
		         . '</span>',
		'href'  => '#',
		'meta'  => array( 'title' => 'Toggle inline text editing on/off' ),
	) );
}

/* Add admin-bar CSS inline so it loads even without the front-end stylesheet. */
add_action( 'wp_enqueue_scripts', 'cop_edit_toggle_admin_bar_style' );
function cop_edit_toggle_admin_bar_style(): void {
	if ( ! current_user_can( 'edit_posts' ) || is_admin() ) return;
	$on = cop_is_edit_mode();
	wp_add_inline_style( 'admin-bar', '
#wp-admin-bar-cop-edit-mode > .ab-item { display:flex; align-items:center; gap:0; padding:0 8px; }
#wp-admin-bar-cop-edit-mode > .ab-item:hover { background:rgba(255,255,255,.07) !important; }
.cop-ab-toggle { display:flex; align-items:center; gap:7px; cursor:pointer; user-select:none; }
.cop-ab-toggle__track {
	position:relative; width:32px; height:18px; border-radius:9px;
	background:' . ( $on ? '#E0A72C' : '#555' ) . ';
	transition:background .2s;
	flex-shrink:0;
}
.cop-ab-toggle__thumb {
	position:absolute; top:3px; width:12px; height:12px; border-radius:50%;
	background:#fff; transition:left .2s;
	left:' . ( $on ? '17px' : '3px' ) . ';
}
.cop-ab-toggle__label { font-size:12px; color:' . ( $on ? '#E0A72C' : '#aaa' ) . '; white-space:nowrap; }
	' );
}

/* ── AJAX: toggle edit mode for current user ────────────────────────── */
add_action( 'wp_ajax_cop_toggle_edit_mode', 'cop_ajax_toggle_edit_mode' );
function cop_ajax_toggle_edit_mode(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$current = (bool) get_user_meta( get_current_user_id(), 'cop_inline_edit_enabled', true );
	$new     = ! $current;
	update_user_meta( get_current_user_id(), 'cop_inline_edit_enabled', $new );

	wp_send_json_success( array( 'edit_mode' => $new ) );
}

/* ── AJAX: save one or more text overrides ───────────────────────────── */
add_action( 'wp_ajax_cop_save_text', 'cop_ajax_save_text' );
function cop_ajax_save_text(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$raw = wp_unslash( $_POST['changes'] ?? array() );
	if ( ! is_array( $raw ) ) {
		wp_send_json_error( 'Invalid payload.' );
	}

	$saved = array();
	foreach ( $raw as $k => $v ) {
		$k = sanitize_key( (string) $k );
		if ( $k === '' ) continue;
		$v = wp_kses( (string) $v, cop_text_allowed_tags() );
		update_option( 'cop_text_' . $k, $v, false );
		$saved[] = $k;
	}

	wp_send_json_success( array( 'saved' => $saved, 'count' => count( $saved ) ) );
}

/* ── AJAX: reset a single key to its hard-coded default ─────────────── */
add_action( 'wp_ajax_cop_reset_text', 'cop_ajax_reset_text' );
function cop_ajax_reset_text(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$k = sanitize_key( wp_unslash( $_POST['key'] ?? '' ) );
	if ( $k === '' ) {
		wp_send_json_error( 'Missing key.' );
	}

	delete_option( 'cop_text_' . $k );
	wp_send_json_success( array( 'reset' => $k ) );
}

/* ════════════════════════════════════════════════════════════════════════
 * ROW ARRAYS — structured array editing (extends the text system)
 * Usage in patterns:
 *   $my_array = cop_rows( 'my_key', $my_default_array );
 * Then on the container element add:
 *   data-cop-rows="my_key"
 *   data-cop-schema='[{"name":"year","label":"Year"},{"name":"team","label":"Team"}]'
 * ════════════════════════════════════════════════════════════════════════ */

/**
 * Returns the stored row array for $key, or $default if none saved yet.
 * Data is stored as JSON in wp_options under cop_rows_{key}.
 */
function cop_rows( string $key, array $default ): array {
	$key    = sanitize_key( $key );
	$stored = get_option( 'cop_rows_' . $key );
	if ( $stored === false || $stored === '' ) {
		return $default;
	}
	$decoded = json_decode( $stored, true );
	return is_array( $decoded ) ? $decoded : $default;
}

/* ── AJAX: save a full row array ─────────────────────────────────────── */
add_action( 'wp_ajax_cop_save_rows', 'cop_ajax_save_rows' );
function cop_ajax_save_rows(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$key  = sanitize_key( $_POST['key'] ?? '' );
	$raw  = $_POST['rows'] ?? '';

	if ( $key === '' ) {
		wp_send_json_error( 'Missing key.' );
	}
	if ( ! is_string( $raw ) || $raw === '' ) {
		wp_send_json_error( 'Missing rows.' );
	}

	$rows = json_decode( wp_unslash( $raw ), true );
	if ( ! is_array( $rows ) ) {
		wp_send_json_error( 'Invalid JSON.' );
	}

	/* Sanitize every field value in every row.
	   wp_kses_post() allows safe HTML (links, em, strong, br) — needed
	   for fields like cop_ways body that contain anchor tags. */
	$clean = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) continue;
		$clean_row = array();
		foreach ( $row as $field => $val ) {
			$clean_row[ sanitize_key( (string) $field ) ] = wp_kses_post( (string) $val );
		}
		$clean[] = $clean_row;
	}

	update_option( 'cop_rows_' . $key, wp_json_encode( $clean ), false );
	wp_send_json_success( array( 'key' => $key, 'count' => count( $clean ) ) );
}

/* ── AJAX: reset a row array to its PHP default ──────────────────────── */
add_action( 'wp_ajax_cop_reset_rows', 'cop_ajax_reset_rows' );
function cop_ajax_reset_rows(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$key = sanitize_key( $_POST['key'] ?? '' );
	if ( $key === '' ) {
		wp_send_json_error( 'Missing key.' );
	}

	delete_option( 'cop_rows_' . $key );
	wp_send_json_success( array( 'reset' => $key ) );
}
