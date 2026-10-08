<?php
/**
 * One-time fix: Columbus nickname Crusaders → Explorers.
 *
 * The gap analysis (handoff/06-standalone/09 2026 Content Gap Analysis.html)
 * flags a conflict between two source files: the bracket sheet says Crusaders,
 * the contact sheet says Explorers. The gap analysis explicitly states the
 * contact sheet is authoritative. Christopher Columbus HS, Miami — Explorers.
 *
 * Trigger: wp-admin → visit any page with ?cop_fix_columbus=1 while logged in
 * as an administrator.
 *
 * Self-destructs on success: removes its own require_once line from
 * functions.php and deletes this file.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_fix_columbus'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorised.' );
	}

	// Find Christopher Columbus HS by post_name.
	$post = get_page_by_path( 'christopher-columbus-hs', OBJECT, 'cop_team' );

	if ( ! $post ) {
		// Try alternate slugs in case it was seeded differently.
		$results = get_posts( array(
			'post_type'      => 'cop_team',
			'posts_per_page' => 5,
			's'              => 'Columbus',
			'post_status'    => 'publish',
		) );
		$post = $results ? $results[0] : null;
	}

	if ( ! $post ) {
		wp_die( 'Columbus team post not found. Check the post slug.' );
	}

	$old = get_field( 'nickname', $post->ID );
	update_field( 'nickname', 'Explorers', $post->ID );
	$new = get_field( 'nickname', $post->ID );

	// Self-destruct: remove require_once line from functions.php, delete this file.
	$functions_path = get_stylesheet_directory() . '/functions.php';
	$functions      = file_get_contents( $functions_path );
	$this_require   = "require_once get_stylesheet_directory() . '/inc/fix-columbus-nickname.php';";
	if ( strpos( $functions, $this_require ) !== false ) {
		file_put_contents( $functions_path, str_replace( "\n" . $this_require, '', $functions ) );
	}
	$self = get_stylesheet_directory() . '/inc/fix-columbus-nickname.php';
	if ( file_exists( $self ) ) {
		unlink( $self );
	}

	wp_die(
		sprintf(
			'<p><strong>Done.</strong> Post ID %d (%s): nickname changed from <code>%s</code> to <code>%s</code>.</p><p>Script has self-destructed.</p>',
			$post->ID,
			esc_html( $post->post_title ),
			esc_html( $old ?: '(empty)' ),
			esc_html( $new )
		)
	);
} );
