<?php
/**
 * Path to the Title — a condensed, homepage-scoped view of just the Classic
 * Championship Bracket's main title line (First Round → Quarterfinal →
 * Semifinal → Championship → Champion). Reuses the exact same real
 * game_number topology already verified in blocks/bracket-tree/render.php
 * (games 2,3,4,5,7,8,11,12 → 15,16,21,24 → 31,32 → 38) — not a second data
 * source, same 12 games. Semifinal numbers updated 2026-10-17 (31,32, was
 * 30,31) per the client's schedule renumbering — see bracket-tree's own
 * header comment.
 *
 * Decompiled in spirit from the prototype's "Path to the Title" section
 * (eyebrow "2025 Classic Bracket · published games only", confirmed live
 * in handoff/06-standalone/01 Desktop Site.html) — but unlike the
 * prototype's fictional 2025 demo data, this one is genuinely real end to
 * end: every slot is a real cop/game-card reading real 2026 game data, so
 * it renders mostly unresolved ("Gm N winner vs Gm M winner") right now in
 * preseason — correctly, since no games have been played yet — and fills
 * in on its own as real games get scored during the tournament.
 *
 * Full-width, no sidebar — confirmed by viewing the prototype live (not
 * just the React source) that "Path to the Title" has no companion
 * sidebar; the "2025 Final Rankings / Game Leaders" sidebar actually sits
 * next to the earlier "Last Year's Championship" section instead (see
 * blocks/last-year-championship/render.php). An earlier version of this
 * file incorrectly paired that sidebar with this section — reverted
 * 2026-10-12 per user correction ("match it according to prototype").
 */

defined( 'ABSPATH' ) || exit;

function cop_ptt_slot( $game_number ) {
	echo do_blocks( '<!-- wp:cop/game-card {"game_number":' . (int) $game_number . ',"size":"compact"} /-->' ); // phpcs:ignore
}

$cop_year_id    = get_field( 'current_year', 'option' );
$cop_year_term  = $cop_year_id ? get_term( $cop_year_id, 'cop_year' ) : null;
$cop_year_label = $cop_year_term ? esc_html( $cop_year_term->name ) : '2026';

$cop_champion_name = null;
$cop_champion_game = cop_game_by_number( 38 );
if ( $cop_champion_game && get_field( 'status', $cop_champion_game->ID ) === 'final' ) {
	$cop_teams      = cop_get_teams( $cop_champion_game->ID );
	$cop_home_score = get_field( 'home_score', $cop_champion_game->ID );
	$cop_away_score = get_field( 'away_score', $cop_champion_game->ID );
	if ( $cop_teams['home'] && $cop_teams['away'] && $cop_home_score !== null && $cop_away_score !== null && (int) $cop_home_score !== (int) $cop_away_score ) {
		$cop_winner_id      = (int) $cop_home_score > (int) $cop_away_score ? $cop_teams['home'] : $cop_teams['away'];
		$cop_champion_name  = get_field( 'short_name', $cop_winner_id ) ?: get_the_title( $cop_winner_id );
	}
}
?>
<section class="cop-path-title">
	<div class="cop-path-title__container">
		<?php cop_section_header( array(
			'eyebrow'      => $cop_year_label . ' ' . cop_text( 'path_title_eyebrow', 'Classic Bracket · published games only' ),
			'icon'         => 'trophy',
			'title'        => cop_text( 'path_title_title', 'Path to the Title' ),
			'action_label' => cop_text( 'path_title_action', 'Full bracket' ),
			'action_href'  => home_url( '/bracket/' ),
		) ); ?>

		<div class="cop-bracket-group__row">
			<div class="cop-bracket">
				<div class="cop-bracket__round">
					<span class="cop-bracket__round-label">First Round</span>
					<div class="cop-bracket__round-slots">
						<div class="cop-bracket__pair"><?php cop_ptt_slot( 3 ); cop_ptt_slot( 4 ); ?></div>
						<div class="cop-bracket__pair"><?php cop_ptt_slot( 5 ); cop_ptt_slot( 2 ); ?></div>
						<div class="cop-bracket__pair"><?php cop_ptt_slot( 11 ); cop_ptt_slot( 7 ); ?></div>
						<div class="cop-bracket__pair"><?php cop_ptt_slot( 8 ); cop_ptt_slot( 12 ); ?></div>
					</div>
				</div>
				<div class="cop-bracket__round">
					<span class="cop-bracket__round-label">Quarterfinal</span>
					<div class="cop-bracket__round-slots">
						<?php cop_ptt_slot( 15 ); cop_ptt_slot( 16 ); cop_ptt_slot( 21 ); cop_ptt_slot( 24 ); ?>
					</div>
				</div>
				<div class="cop-bracket__round">
					<span class="cop-bracket__round-label">Semifinal</span>
					<div class="cop-bracket__round-slots">
						<?php cop_ptt_slot( 31 ); cop_ptt_slot( 32 ); ?>
					</div>
				</div>
				<div class="cop-bracket__round">
					<span class="cop-bracket__round-label">Championship</span>
					<div class="cop-bracket__round-slots">
						<?php cop_ptt_slot( 38 ); ?>
					</div>
				</div>
			</div>
			<div class="cop-bracket-aside">
				<span class="cop-bracket__round-label">Champion</span>
				<div class="cop-path-title__champion<?php echo $cop_champion_name ? '' : ' cop-path-title__champion--pending'; ?>">
					<?php echo cop_icon( 'trophy', 28, 'cop-path-title__champion-icon' ); ?>
					<span class="cop-path-title__champion-name"><?php echo esc_html( $cop_champion_name ?: 'TBD' ); ?></span>
				</div>
			</div>
		</div>

		<p class="cop-path-title__note"><?php echo cop_text( 'path_to_title_note', 'Bars show published results only &#8212; a team appears in a later round because it actually won. Pairings that haven&#8217;t been played yet show the feed description until both results are in.' ); ?></p>
	</div>
</section>
