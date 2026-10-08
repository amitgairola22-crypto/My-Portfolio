<?php
/**
 * One-time fix: Fleming Island HS — set confirmed field values.
 *
 * Confirmed by client 2026-10-08:
 *   short_name = Fleming Island
 *   nickname   = Golden Eagles  (gap analysis flagged "Eagles" from contact
 *                sheet vs "Golden Eagles" from bracket; bracket is correct)
 *   city       = Orange Park, Fla. (bracket sheet value; contact sheet had
 *                "Fleming Island, FL" which the client did not confirm)
 *
 * Trigger: wp-admin/?cop_fix_fleming=1 (admin only). Self-destructs.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_fix_fleming'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorised.' );

	$posts = get_posts( array(
		'post_type'      => 'cop_team',
		'posts_per_page' => 5,
		'post_status'    => 'publish',
		'meta_query'     => array( array(
			'key'   => 'short_name',
			'value' => 'Fleming Island',
		) ),
	) );

	if ( ! $posts ) {
		// Fallback: search by title.
		$posts = get_posts( array(
			'post_type'      => 'cop_team',
			'posts_per_page' => 5,
			'post_status'    => 'publish',
			's'              => 'Fleming Island',
		) );
	}

	if ( ! $posts ) wp_die( 'Fleming Island HS post not found.' );

	$log = array();
	foreach ( $posts as $p ) {
		$old_nick = get_field( 'nickname', $p->ID );
		$old_city = get_field( 'city',     $p->ID );
		$old_sn   = get_field( 'short_name', $p->ID );

		update_post_meta( $p->ID, 'short_name',  'Fleming Island' );
		update_post_meta( $p->ID, 'nickname',    'Golden Eagles' );
		update_post_meta( $p->ID, 'city',        'Orange Park, Fla.' );

		$log[] = sprintf(
			'Post %d (%s): short_name %s→%s | nickname %s→%s | city %s→%s',
			$p->ID, esc_html( $p->post_title ),
			esc_html( $old_sn   ?: '—' ), 'Fleming Island',
			esc_html( $old_nick ?: '—' ), 'Golden Eagles',
			esc_html( $old_city ?: '—' ), 'Orange Park, Fla.'
		);
	}

	// Self-destruct.
	$fp = get_stylesheet_directory() . '/functions.php';
	$fc = file_get_contents( $fp );
	$ln = "\nrequire_once get_stylesheet_directory() . '/inc/fix-fleming-island.php';";
	file_put_contents( $fp, str_replace( $ln, '', $fc ) );
	unlink( __FILE__ );

	header( 'Content-Type: text/plain; charset=utf-8' );
	echo implode( "\n", $log ) . "\n\nDone. Script self-destructed.";
	exit;
} );
