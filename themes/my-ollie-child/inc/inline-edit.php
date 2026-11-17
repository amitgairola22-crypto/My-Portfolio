<?php
defined( 'ABSPATH' ) || exit;

/*
 * Inline front-end text editing for logged-in editors.
 *
 * Usage in patterns / blocks:
 *   echo cop_text( 'my_key', 'Default copy here.' );
 *
 * How it works:
 *   - cop_text() stores overrides in wp_options keyed cop_text_{key}.
 *   - On the front end, when a user with edit_posts is viewing, each
 *     cop_text() call wraps its output in <span data-cop-key="…">.
 *   - inline-edit.js finds those spans, makes them contenteditable, and
 *     shows a fixed Save bar on first change.
 *   - Saving POSTs all changed values via AJAX → cop_ajax_save_text().
 *   - On next page load cop_text() returns the stored override.
 *
 * Security:
 *   - Assets only enqueued for edit_posts users on the front end.
 *   - AJAX handler requires nonce + edit_posts capability.
 *   - All saved values pass through wp_kses() with a narrow allow-list.
 */

/* ── Helper: allowed HTML tags for editable strings ────────────────── */
function cop_text_allowed_tags(): array {
	return array(
		'a'      => array( 'href' => true, 'title' => true, 'target' => true, 'rel' => true ),
		'br'     => array(),
		'em'     => array(),
		'strong' => array(),
		'span'   => array( 'class' => true ),
	);
}

/**
 * Returns the stored override for $key, or $default if none is saved.
 * When a logged-in editor views the front end the value is wrapped in
 * <span data-cop-key="…"> so inline-edit.js can make it editable.
 *
 * @param string $key     Stable identifier, e.g. 'about_hero_lede'. Use
 *                        sanitize_key() format: lowercase, underscores only.
 * @param string $default Raw HTML default. Allowed tags: strong, em, a, br, span[class].
 * @return string         Safe HTML ready to echo.
 */
function cop_text( string $key, string $default = '' ): string {
	$key = sanitize_key( $key );
	if ( $key === '' ) {
		return wp_kses_post( $default );
	}

	$stored = get_option( 'cop_text_' . $key );
	// Use stored value if present; fall back to hardcoded default.
	// wp_kses_post() on display: trusted post-level HTML, prevents XSS from
	// stored values without mangling plain text like "NBA" (custom wp_kses()
	// allowlists with 'a' entries trigger a KSES parser quirk on bare capitals).
	$value = ( $stored !== false && $stored !== '' ) ? $stored : $default;
	$safe  = wp_kses_post( $value );

	if ( ! is_admin() && current_user_can( 'edit_posts' ) ) {
		return '<span class="cop-editable" data-cop-key="' . esc_attr( $key ) . '">' . $safe . '</span>';
	}

	return $safe;
}

/* ── Enqueue assets on the front end for editors only ───────────────── */
add_action( 'wp_enqueue_scripts', 'cop_inline_edit_enqueue' );
function cop_inline_edit_enqueue(): void {
	if ( ! current_user_can( 'edit_posts' ) ) return;
	if ( is_admin() ) return;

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
	wp_localize_script( 'cop-inline-edit', 'COP_EDIT', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'cop_inline_edit' ),
	) );
}

/* ── AJAX: save one or more text overrides ───────────────────────────── */
add_action( 'wp_ajax_cop_save_text', 'cop_ajax_save_text' );
function cop_ajax_save_text(): void {
	check_ajax_referer( 'cop_inline_edit', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$raw = $_POST['changes'] ?? array();
	if ( ! is_array( $raw ) ) {
		wp_send_json_error( 'Invalid payload.' );
	}

	$saved = array();
	foreach ( $raw as $k => $v ) {
		$k = sanitize_key( (string) $k );
		if ( $k === '' ) continue;
		$v = wp_kses( (string) $v, cop_text_allowed_tags() );
		update_option( 'cop_text_' . $k, $v, false ); // autoload=false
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

	$k = sanitize_key( $_POST['key'] ?? '' );
	if ( $k === '' ) {
		wp_send_json_error( 'Missing key.' );
	}

	delete_option( 'cop_text_' . $k );
	wp_send_json_success( array( 'reset' => $k ) );
}
