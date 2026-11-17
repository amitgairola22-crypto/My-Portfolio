<?php
/**
 * Creates the /records/ page on first admin load if it doesn't exist,
 * and assigns the page-records template to it.
 * Idempotent — checks slug before acting.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', 'cop_maybe_create_records_page' );
function cop_maybe_create_records_page(): void {
	$existing = get_page_by_path( 'records' );
	if ( $existing ) {
		// Page exists — make sure the template is assigned.
		if ( get_post_meta( $existing->ID, '_wp_page_template', true ) !== 'page-records' ) {
			update_post_meta( $existing->ID, '_wp_page_template', 'page-records' );
		}
		return;
	}

	$page_id = wp_insert_post( array(
		'post_title'  => 'Records',
		'post_name'   => 'records',
		'post_status' => 'publish',
		'post_type'   => 'page',
		'post_author' => get_current_user_id(),
	) );

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-records' );
		// Clear pattern cache so the new template renders immediately.
		$theme = wp_get_theme();
		$theme->delete_pattern_cache();
		if ( $theme->parent() ) {
			$theme->parent()->delete_pattern_cache();
		}
		flush_rewrite_rules();
	}
}
