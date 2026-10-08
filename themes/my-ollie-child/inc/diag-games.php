<?php
/**
 * Diagnostic: dump all cop_game posts with home_team, away_team, tipoff.
 * Trigger: wp-admin/?cop_diag_games=1 (admin only). Self-removes after output.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['cop_diag_games'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorised.' );

	$games = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'meta_value_num',
		'meta_key'       => 'game_number',
		'order'          => 'ASC',
	) );

	$rows = array();
	foreach ( $games as $g ) {
		$gn      = get_field( 'game_number', $g->ID );
		$home_id = get_field( 'home_team', $g->ID );
		$away_id = get_field( 'away_team', $g->ID );
		$tipoff  = get_field( 'tipoff', $g->ID );
		$rows[]  = array(
			'id'      => $g->ID,
			'slug'    => $g->post_name,
			'title'   => $g->post_title,
			'gn'      => $gn,
			'home'    => $home_id ? get_the_title( $home_id ) . ' (' . $home_id . ')' : '—',
			'home_id' => $home_id,
			'away'    => $away_id ? get_the_title( $away_id ) . ' (' . $away_id . ')' : '—',
			'away_id' => $away_id,
			'tipoff'  => $tipoff,
		);
	}

	// Self-remove
	$fp = get_stylesheet_directory() . '/functions.php';
	$fc = file_get_contents( $fp );
	$line = "\nrequire_once get_stylesheet_directory() . '/inc/diag-games.php';";
	file_put_contents( $fp, str_replace( $line, '', $fc ) );
	unlink( __FILE__ );

	header( 'Content-Type: text/plain; charset=utf-8' );
	echo "game_post_id\tgame_slug\tgame_number\thome_team\thome_id\taway_team\taway_id\ttipoff\n";
	foreach ( $rows as $r ) {
		printf( "%d\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n",
			$r['id'], $r['slug'], $r['gn'],
			$r['home'], $r['home_id'],
			$r['away'], $r['away_id'],
			$r['tipoff']
		);
	}
	exit;
} );
