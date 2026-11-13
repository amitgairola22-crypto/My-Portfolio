<?php
/**
 * Bracket tree — the real 38-game feed graph, not a decompile.
 *
 * BracketTree.jsx (ui_kits/site-desktop) only ever handles a generic 8-team/
 * 4-game demo shape (`D.bracket.r1.slice(0, 4)`, a hardcoded BAR*3+CHAMP
 * width) and draws its connector lines with a ResizeObserver + measured DOM
 * rects — a client-side React technique this server-rendered PHP theme has
 * no equivalent for, and the wrong shape anyway: our real tournament is a
 * 16-team Classic bracket with its own consolation/fifth-place/challenge
 * branches, PLUS two separate 4-team Series brackets (Sunshine, Signature),
 * PLUS two standalone single games (Tipoff, Thimlar Tribute) — nothing like
 * BracketTree.jsx's one simple 8-team tree.
 *
 * The real topology below comes straight from this project's own already-
 * seeded, already-verified feed fields (feed_home_game/feed_away_game on
 * every derived game — see cop_get_teams()/cop_resolve_feed() in
 * inc/template-tags.php), independently cross-checked against the client's
 * real `Client Assets/Received Files to Organize/2026 game-by-game
 * schedule.pdf` in an earlier session (see [[project_build_status]]).
 * Renumbered 2026-10-17 per a newer root-level copy of that same PDF: the
 * client moved the second Challenge Round game from Wednesday to Tuesday,
 * shifting games 26-32's numbers up by one (consolation/fifth-place semis
 * and the main semis all moved); 33-38 kept their numbers but now draw
 * from the shifted game numbers.
 * Games 25 and 26 ("Challenge Round") are deliberately NOT part of a tree —
 * they're seeded as pending/0-2-team-TBA placeholders with no feed fields
 * at all, since "which two 0-2 teams" isn't a single-game result the feed
 * resolver can determine.
 *
 * Each slot reuses the already-built cop/game-card block (size=compact) —
 * it already handles resolved teams, the pending matchup-label fallback,
 * scores and status, so a bracket slot is just that block placed in a
 * bracket-shaped layout, not a new component.
 */

defined( 'ABSPATH' ) || exit;

function cop_bt_slot( $game_number ) {
	echo do_blocks( '<!-- wp:cop/game-card {"game_number":' . (int) $game_number . ',"size":"compact"} /-->' ); // phpcs:ignore
}

/**
 * One bracket group: a row of round columns, each a label + slots.
 * $rounds = array( array( 'label' => 'First Round', 'pairs' => array( array(3,4), array(5,2), ... ) ), ... )
 * A round whose entries are plain ints (not pairs) renders one slot per entry.
 */
function cop_bt_group( $title, $rounds, $aside = null, $id = null ) {
	?>
	<div class="cop-bracket-group"<?php echo $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?>>
		<h3 class="cop-bracket-group__title"><?php echo esc_html( $title ); ?></h3>
		<div class="cop-bracket-group__row">
			<div class="cop-bracket">
				<?php foreach ( $rounds as $round ) : ?>
					<div class="cop-bracket__round">
						<span class="cop-bracket__round-label"><?php echo esc_html( $round['label'] ); ?></span>
						<div class="cop-bracket__round-slots">
							<?php foreach ( $round['games'] as $g ) : ?>
								<?php if ( is_array( $g ) ) : ?>
									<div class="cop-bracket__pair">
										<?php foreach ( $g as $n ) cop_bt_slot( $n ); ?>
									</div>
								<?php else : ?>
									<?php cop_bt_slot( $g ); ?>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( $aside ) : ?>
				<div class="cop-bracket-aside">
					<span class="cop-bracket__round-label"><?php echo esc_html( $aside['label'] ); ?></span>
					<?php cop_bt_slot( $aside['game'] ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
?>
<div class="cop-bracket-tree">

	<?php
	// First round order: Montverde/FI (slot 1) first, IMG/Dallas Carter (slot 8) last — per Appendix E.
	// QF order matches the new first-round pairing: game 16 (SUN 4:15, fed by slots 1+2) beside pair 1,
	// game 15 (SUN 2:30, fed by slots 3+4) beside pair 2.
	cop_bt_group( 'Classic — Championship Bracket', array(
		array( 'label' => 'First Round', 'games' => array( array( 2, 5 ), array( 3, 4 ), array( 11, 7 ), array( 8, 12 ) ) ),
		array( 'label' => 'Quarterfinal', 'games' => array( 16, 15, 21, 24 ) ),
		array( 'label' => 'Semifinal', 'games' => array( 31, 32 ) ),
		array( 'label' => 'Championship', 'games' => array( 38 ) ),
	), array( 'label' => 'Third place', 'game' => 36 ), 'bracket-classic' );

	cop_bt_group( 'Classic — Consolation Bracket', array(
		array( 'label' => 'Round 1', 'games' => array( array( 6, 13 ), array( 14, 18 ) ) ),
		array( 'label' => 'Semifinal', 'games' => array( 27, 28 ) ),
		array( 'label' => 'Championship', 'games' => array( 33 ) ),
	) );

	cop_bt_group( 'Classic — Fifth Place Bracket', array(
		array( 'label' => 'Semifinal', 'games' => array( 29, 30 ) ),
		array( 'label' => 'Championship', 'games' => array( 34 ) ),
	) );
	?>

	<div class="cop-bracket-group">
		<h3 class="cop-bracket-group__title">Classic — Challenge Round</h3>
		<p class="cop-bracket-group__note">Fills with the two teams that finish 0–2 in pool play — not resolvable until both results are in.</p>
		<div class="cop-bracket__round-slots cop-bracket__round-slots--inline">
			<?php cop_bt_slot( 25 ); ?>
			<?php cop_bt_slot( 26 ); ?>
		</div>
	</div>

	<?php
	cop_bt_group( 'Sunshine Series', array(
		array( 'label' => 'Semifinal', 'games' => array( 9, 10 ) ),
		array( 'label' => 'Championship', 'games' => array( 20 ) ),
	), array( 'label' => 'Third place', 'game' => 19 ), 'bracket-sunshine' );

	cop_bt_group( 'Signature Series', array(
		array( 'label' => 'Semifinal', 'games' => array( 22, 23 ) ),
		array( 'label' => 'Championship', 'games' => array( 37 ) ),
	), array( 'label' => 'Third place', 'game' => 35 ), 'bracket-signature' );
	?>

	<div class="cop-bracket-group" id="bracket-tipoff">
		<h3 class="cop-bracket-group__title">COP Tipoff</h3>
		<div class="cop-bracket__round-slots cop-bracket__round-slots--inline">
			<?php cop_bt_slot( 1 ); ?>
		</div>
	</div>

	<div class="cop-bracket-group" id="bracket-thimlar">
		<h3 class="cop-bracket-group__title">Thimlar Tribute</h3>
		<div class="cop-bracket__round-slots cop-bracket__round-slots--inline">
			<?php cop_bt_slot( 17 ); ?>
		</div>
	</div>

</div>
