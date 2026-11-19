<?php
/**
 * Team detail — single-cop_team template block. Chrome (hero band, back
 * button, badge, meta line, section rhythm) is transcribed from the
 * prototype's ui_kits/site-desktop/TeamDetail.jsx (decompiled per
 * [[technique_decompile_prototype_bundles]]). The prototype's demo-only
 * elements that need data we don't have — player headshots, recruit
 * stats/rank/commit chips, a "classic appearances" numbers sidebar, a
 * roster-request CTA — are left out rather than invented, per
 * [[feedback_no_assumed_content]].
 */

defined( 'ABSPATH' ) || exit;

$id          = get_the_ID() ?: get_queried_object_id();
$city        = get_field( 'city',        $id );
$nickname    = get_field( 'nickname',    $id );
$record      = get_field( 'record',      $id );
$note        = get_field( 'note',        $id );
$coach       = get_field( 'coach_name',  $id );
$long_bio    = get_field( 'long_bio',    $id );
$is_local    = get_field( 'is_local',    $id );
$top_players = get_field( 'top_players', $id );
$logo        = get_field( 'logo',        $id );
$hero_image  = get_field( 'hero_image',  $id );

$series_terms = wp_get_object_terms( $id, 'cop_series', array( 'fields' => 'all' ) );
$series_name  = ( $series_terms && ! is_wp_error( $series_terms ) ) ? $series_terms[0]->name : '';

$title     = get_the_title( $id );
$logo_src  = is_array( $logo ) ? ( $logo['url'] ?? '' ) : (string) $logo;
if ( ! $logo_src ) {
	$post_obj = get_post( $id );
	if ( $post_obj ) {
		foreach ( array( 'jpg', 'png', 'svg' ) as $_ext ) {
			$_bundled = get_theme_file_path( "assets/images/team-logos/{$post_obj->post_name}.{$_ext}" );
			if ( file_exists( $_bundled ) ) {
				$logo_src = get_theme_file_uri( "assets/images/team-logos/{$post_obj->post_name}.{$_ext}" );
				break;
			}
		}
	}
}
$hero_src  = is_array( $hero_image ) ? ( $hero_image['url'] ?? '' ) : '';
$monogram  = cop_gc_monogram( $title );
$games     = cop_team_games( $id );
$has_body  = $long_bio || $top_players;

$hero_style = $hero_src
	? sprintf( 'background-image:url(%s)', esc_url( $hero_src ) )
	: '';
?>
<div class="cop-team-detail">

	<section class="cop-team-detail__hero<?php echo $hero_src ? ' cop-team-detail__hero--photo' : ''; ?>"
	         <?php if ( $hero_style ) printf( 'style="%s"', esc_attr( $hero_style ) ); ?>>
		<span class="cop-team-detail__hero-overlay" aria-hidden="true"></span>
		<div class="cop-team-detail__hero-inner">
			<a class="cop-team-detail__back" href="<?php echo esc_url( get_post_type_archive_link( 'cop_team' ) ); ?>">
				<?php echo cop_icon( 'chevron-left', 14 ); // phpcs:ignore ?>
				All teams
			</a>
			<div class="cop-team-detail__hero-row">
				<?php if ( $logo_src ) : ?>
					<img class="cop-team-detail__badge cop-team-detail__badge--logo" src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( $title . ' logo' ); ?>">
				<?php else : ?>
					<span class="cop-team-detail__badge" aria-hidden="true"><?php echo esc_html( $monogram ); ?></span>
				<?php endif; ?>
				<div class="cop-team-detail__hero-text">
					<?php if ( $series_name || $is_local ) : ?>
						<div class="cop-team-detail__chips">
							<?php if ( $series_name ) : ?>
								<span class="cop-tag cop-tag--gold"><?php echo esc_html( $series_name ); ?></span>
							<?php endif; ?>
							<?php if ( $is_local ) : ?>
								<span class="cop-tag cop-tag--neutral">Southwest Florida</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<h1 class="cop-team-detail__title"><?php echo esc_html( $title ); ?></h1>
					<div class="cop-team-detail__meta-line">
						<?php if ( $city ) : ?>
							<span class="cop-team-detail__meta-item">
								<?php echo cop_icon( 'map-pin', 14 ); // phpcs:ignore ?>
								<?php echo esc_html( $city ); ?>
							</span>
						<?php endif; ?>
						<?php if ( $record ) : ?>
							<span class="cop-team-detail__meta-sep">·</span>
							<span><?php echo esc_html( $record ); ?></span>
						<?php endif; ?>
						<?php if ( $coach ) : ?>
							<span class="cop-team-detail__meta-sep">·</span>
							<span>Coach <?php echo esc_html( $coach ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( $note ) : ?>
						<p class="cop-team-detail__note"><?php echo esc_html( $note ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<div class="cop-team-detail__body">

		<?php if ( $long_bio ) : ?>
			<?php cop_section_header( array(
				'eyebrow' => $nickname ? $nickname . ' ' . cop_text( 'team_detail_bio_eyebrow_suffix', 'at a glance' ) : cop_text( 'team_detail_bio_eyebrow_fallback', 'Program notes' ),
				'title'   => cop_text( 'team_detail_bio_title', 'About the program' ),
			) ); ?>
			<div class="cop-team-detail__bio"><?php echo wp_kses_post( $long_bio ); ?></div>
		<?php endif; ?>

		<?php if ( $top_players ) : ?>
			<?php cop_section_header( array(
				'eyebrow' => cop_text( 'team_detail_players_eyebrow', 'Top recruits' ),
				'icon'    => 'star',
				'title'   => cop_text( 'team_detail_players_title', 'Watch these players' ),
			) ); ?>
			<div class="cop-team-detail__players">
				<?php foreach ( $top_players as $i => $p ) :
					$pname = $p['player_name'] ?? '';
					$pmeta = implode( ' · ', array_filter( array( $p['player_meta'] ?? '', $p['player_note'] ?? '' ) ) );
				?>
					<div class="cop-team-detail__player-row">
						<span class="cop-team-detail__player-name"><?php echo esc_html( $pname ); ?></span>
						<?php if ( $pmeta ) : ?>
							<span class="cop-team-detail__player-meta"><?php echo esc_html( $pmeta ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php cop_section_header( array(
			'eyebrow' => cop_text( 'team_detail_schedule_eyebrow', 'Schedule' ),
			'title'   => cop_text( 'team_detail_schedule_title', 'Games this tournament' ),
		) ); ?>
		<?php if ( $games ) : ?>
			<div class="cop-team-detail__games">
				<?php foreach ( $games as $gid ) :
					echo wp_kses_post( render_block( array(
						'blockName'  => 'cop/game-card',
						'attrs'      => array( 'game_id' => $gid, 'size' => 'list' ),
						'attributes' => array( 'game_id' => $gid, 'size' => 'list' ),
					) ) );
				endforeach; ?>
			</div>
		<?php else : ?>
			<p class="cop-team-detail__empty"><?php echo cop_text( 'team_detail_games_empty', 'No published games for this team yet.' ); ?></p>
		<?php endif; ?>

		<?php if ( ! $has_body ) : ?>
			<div class="cop-team-detail__pending">
				<span class="cop-eyebrow"><?php echo cop_text( 'team_detail_pending_eyebrow', 'Profile pending' ); ?></span>
				<span class="cop-team-detail__pending-title"><?php echo cop_text( 'team_detail_pending_title', 'Not yet published' ); ?></span>
				<p><?php echo esc_html( $title ); ?> has no roster, record or scouting copy in our data yet. This page is built and will fill in the moment the tournament supplies them.</p>
			</div>
		<?php endif; ?>

	</div>
</div>
