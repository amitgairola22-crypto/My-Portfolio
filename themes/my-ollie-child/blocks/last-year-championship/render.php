<?php
/**
 * Last Year's Championship — the 2025 City of Palms Championship recap
 * card, paired with a rankings/game-leaders sidebar. Decompiled from the
 * prototype's real composed homepage (confirmed live in
 * handoff/06-standalone/01 Desktop Site.html, not just HomeScreen.jsx's
 * source) — this section sits directly above "Path to the Title" there,
 * with the sidebar beside it, not beside the bracket (an earlier pass
 * incorrectly paired the sidebar with blocks/path-to-title/render.php —
 * corrected 2026-10-12 per user instruction to match the prototype).
 *
 * The championship result itself ("Paul VI Catholic HS (Va.) beat
 * Archbishop Stepinac HS (N.Y.), 57–53") is the prototype's own literal
 * content — the exact same text already used in blocks/hero/render.php's
 * "Defending champion" panel, kept there per explicit user decision on
 * 2026-10-09 (see [[project_build_status]] / [[reference_real_site]] for
 * the full verification history: both schools are confirmed real 2025
 * participants, the result itself was never independently confirmed
 * elsewhere, and the user chose to keep the prototype's literal text
 * rather than substitute a different verified year). This section is the
 * same already-approved content in its full card form, not new content.
 *
 * There is no 2025 `cop_game` post in this project's database (only 2026
 * is seeded), so — unlike every other game card on this site — this one
 * is necessarily static markup, not a cop/game-card reading real data.
 *
 * The sidebar's first two cards (national rankings + per-player game
 * leaders) are a designed "not yet available" placeholder, not fabricated
 * content — see blocks/path-to-title/render.php's doc comment for why
 * neither piece is buildable with real data yet (no ranking-service
 * source, no box-score data model). Per [[feedback_no_assumed_content]],
 * same spirit as other honest-pending states already on this site
 * (Tickets page seating chart, Plan Your Trip hotel-partners line).
 *
 * Third sidebar card ("Watch / Broadcast") added 2026-10-24 — found
 * missing during a pixel-match pass against the decompiled HomeScreen.jsx
 * (tournament-645fd72d.js, the same source as everything else in this
 * file). Unlike the first two, this one needed no placeholder reasoning:
 * its content (ESPN2/NBATV/YouTube @NBA tags, "Broadcast partners for
 * 2026 are confirmed closer to tip-off.") is the prototype's own literal
 * honest-pending copy, reproduced as-is. Links to the site's own real
 * `/watch/` page (built 2026-10-12) instead of the prototype's dead
 * button.
 *
 * Nested "Results"/Schedule grid added 2026-10-24, same session — user
 * flagged a ~430px dead-space gap below this section (championship card:
 * 251px vs. the now-3-card sidebar: 683px). Root cause: the real
 * HomeScreen.jsx pairs this sidebar with BOTH the championship card AND a
 * DayStrip-driven "Results" games grid in the same left column (that's
 * what naturally makes its left column as tall as the sidebar) — this
 * build had split that second piece out into its own full-width
 * cop/schedule-table section further down the page instead. Renders the
 * same cop/schedule-table block here with `id_prefix='lc-'` (avoids
 * literal duplicate element ids — see blocks/schedule-table/render.php's
 * doc comment; no longer load-bearing for uniqueness since the standalone
 * full instance was removed from this page the same session, but kept
 * since it's harmless and this block can still appear more than once
 * across the site).
 *
 * Initially shipped with `limit=2` (tuned by measuring real rendered
 * heights so this section's two columns landed close to even — the
 * prototype's own demo caps its equivalent nested grid at 6, but real
 * GameCard rows here measure 184.5px each, taller than the demo's, so 6
 * games overshot the sidebar by as much as the gap originally undershot
 * it). User asked immediately after to drop the cap entirely — these are
 * real tournament games, not a layout filler, and whichever day has the
 * most games should show all of them. `limit` is no longer passed (block
 * default 0 = unlimited), so a busy day (e.g. 5 Classic first-round games
 * on Dec 18) will again make this column taller than the sidebar — a
 * known, accepted tradeoff now, not a bug to re-fix.
 * Labeled "Schedule" rather than the prototype's literal "Results" —
 * these are our real, mostly-unplayed 2026 games, not a past tournament's
 * final results, so "Results" would misdescribe them.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="cop-last-champ">
	<div class="cop-last-champ__container">
		<?php cop_section_header( array(
			'eyebrow'      => '2025 Final · Day 6, Tuesday, Dec 23',
			'icon'         => 'trophy',
			'title'        => "Last Year's Championship",
			'action_label' => '2025 Results',
			'action_href'  => home_url( '/year/2025/' ),
		) ); ?>

		<div class="cop-last-champ__layout">
			<div class="cop-last-champ__left">
			<div class="cop-last-champ__card">
				<div class="cop-last-champ__tags">
					<?php
					cop_tag( 'City of Palms Championship', '', 'gold' );
					cop_tag( 'Game 37' );
					cop_tag( 'ESPN2', 'tv', 'broadcast' );
					?>
					<span class="cop-last-champ__status"><?php echo cop_icon( 'flag', 12 ); ?> Final</span>
				</div>

				<div class="cop-last-champ__team">
					<span class="cop-last-champ__team-logo">AS</span>
					<span class="cop-last-champ__team-info">
						<span class="cop-last-champ__team-name">Archbishop Stepinac HS (N.Y.)</span>
						<span class="cop-last-champ__team-city">White Plains, N.Y.</span>
					</span>
					<span class="cop-last-champ__team-score">53</span>
				</div>
				<div class="cop-last-champ__team cop-last-champ__team--winner">
					<span class="cop-last-champ__team-logo">PV</span>
					<span class="cop-last-champ__team-info">
						<span class="cop-last-champ__team-name">Paul VI Catholic HS (Va.)</span>
						<span class="cop-last-champ__team-city">Chantilly, Va.</span>
					</span>
					<span class="cop-last-champ__team-score">57</span>
				</div>

				<div class="cop-last-champ__footer">
					<span>Championship</span>
					<a href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>">Box score <?php echo cop_icon( 'chevron-right', 13 ); ?></a>
				</div>
			</div>

			<div class="cop-last-champ__results">
				<?php cop_section_header( array(
					'eyebrow' => '2026 Classic Bracket',
					'title'   => 'Schedule',
				) ); ?>
				<?php echo render_block( array(
					'blockName'  => 'cop/schedule-table',
					'attrs'      => array( 'id_prefix' => 'lc-' ),
					'attributes' => array( 'id_prefix' => 'lc-' ),
				) ); // phpcs:ignore -- render_block output of our own block, not wrapping in wp_kses_post since it would strip the day-tab buttons' role/aria-*/data-* attributes that view.js depends on. ?>
			</div>
			</div>

			<aside class="cop-last-champ__sidebar">
				<div class="cop-last-champ__placeholder">
					<?php echo cop_icon( 'star', 20, 'cop-last-champ__placeholder-icon' ); ?>
					<span class="cop-last-champ__placeholder-eyebrow">National rankings</span>
					<span class="cop-last-champ__placeholder-title">Not yet published</span>
					<p class="cop-last-champ__placeholder-text">No national ranking service has published final standings for this field yet. They'll appear here once one is released.</p>
				</div>
				<div class="cop-last-champ__placeholder">
					<?php echo cop_icon( 'users', 20, 'cop-last-champ__placeholder-icon' ); ?>
					<span class="cop-last-champ__placeholder-eyebrow">Game leaders</span>
					<span class="cop-last-champ__placeholder-title">Box scores coming soon</span>
					<p class="cop-last-champ__placeholder-text">Player-by-player stats will appear here once the tournament begins recording box scores for each game.</p>
				</div>
				<div class="cop-last-champ__placeholder">
					<?php echo cop_icon( 'tv', 20, 'cop-last-champ__placeholder-icon' ); ?>
					<span class="cop-last-champ__placeholder-eyebrow">Watch</span>
					<span class="cop-last-champ__placeholder-title">Broadcast</span>
					<div class="cop-last-champ__watch-tags">
						<?php
						cop_tag( 'ESPN2', 'tv', 'broadcast' );
						cop_tag( 'NBATV', 'tv', 'broadcast' );
						cop_tag( 'YouTube @NBA', 'youtube', 'broadcast' );
						?>
					</div>
					<p class="cop-last-champ__placeholder-text">Broadcast partners for 2026 are confirmed closer to tip-off.</p>
					<a class="cop-last-champ__watch-btn" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>">Full broadcast schedule</a>
				</div>
			</aside>
		</div>
	</div>
</section>
