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
 * is necessarily hand-built markup, not a cop/game-card reading a real
 * post. It's no longer hardcoded text, though: as of 2026-10-24 it reads
 * `cop_2025_championship()` (inc/template-tags.php), which pulls from ACF
 * fields (`y25_*`) on Site Settings → Last Year tab — same fields
 * blocks/hero/render.php's "Defending champion" panel now reads too, so
 * there's one edit location instead of two duplicated hardcoded copies.
 * (Briefly lived on the `/year/2025/` page's own edit screen instead —
 * moved here same day, since this data never actually renders on that
 * page, only on the homepage, same as this section's own rankings/leaders
 * sidebar fields below.) The literal text is unchanged (it's the ACF
 * fields' default/fallback value), so nothing visibly changed — only
 * where it's editable did.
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
 *
 * Sidebar rebuilt to match the prototype's real markup, 2026-10-24 — user
 * flagged font sizes and missing "inner boxes" after the gap/order fixes
 * above. First pass had crammed icon+eyebrow+title+paragraph into one
 * bordered `--n-100` box per card; measured the live prototype's actual
 * DOM/computed styles directly (devtools-equivalent via
 * getComputedStyle(), not guessed from the decompiled inline styles alone
 * — those are only the base; theme.json/global CSS still cascades on top)
 * and found a materially different structure:
 * - The sidebar titles ("Last year's ranked teams" etc.) are h3 at
 *   `var(--fs-display-lg)` = **30px**, bold, uppercase, Saira Condensed —
 *   same size as every other section title on the page (SectionHeader's
 *   font-size doesn't change with `level`, only the semantic tag does).
 *   The old build used a bespoke 16px span — roughly half scale.
 * - Each item is actually TWO separate pieces: a SectionHeader (eyebrow +
 *   title + bottom border, no box of its own — exactly
 *   `cop_section_header()`, already used everywhere else on this site)
 *   sitting directly on the aside's own cream background, followed by a
 *   separate white **Card** box below it (`background:#fff`,
 *   `border:1px solid rgba(11,10,8,.1)`, `border-radius:6px`, a real drop
 *   shadow) holding the actual content. The old build had neither the
 *   SectionHeader split nor the white inner card — just one flat cream
 *   box per item, which is what read as "no inner boxes."
 * - The aside itself measures 340px wide (not 300), with 24px padding and
 *   28px gap between the three groups (not 16).
 * - The "ALL TEAMS" / "Full broadcast schedule" buttons' computed styles
 *   matched this theme's own existing `.cop-btn-ghost` / `.cop-btn-secondary`
 *   classes exactly, confirming these are the same primitives used
 *   site-wide — just rendered inside a light-theme context.
 * Fixed by giving the aside `data-theme="light"` (literally what the
 * prototype's own aside has) and reusing `cop_section_header()` +
 * `.cop-btn-secondary` + the existing `.cop-tag` classes as-is — all of
 * them already read `var(--surface-card)`, `var(--border-subtle)`,
 * `var(--text-primary)`, etc., which tokens.css's `[data-theme="light"]`
 * block already redefines to the exact measured values (confirmed:
 * `--surface-card` → `#fff`, `--border-subtle` → `rgba(11,10,8,.1)`,
 * `--radius-md` → `6px`, `--shadow-card` → the exact measured box-shadow)
 * — no new hardcoded color values needed, just the right cascade context.
 * Only new CSS is the generic `.cop-last-champ__box` wrapper (the white
 * card shell) and its padding-size modifiers.
 *
 * National Rankings / Game Leaders filled with the prototype's literal
 * demo content, 2026-10-24, per direct user request ("copy the exact
 * headings and demo data"). Unlike every other place this project uses
 * prototype content, this is NOT a verified-real substitute — no national
 * ranking service has published standings for this field, and this
 * project doesn't record box scores, so "Wheeler HS #1" and "Caleb
 * Gaskins 23/11" are the prototype's own fictional demo numbers
 * (D.teamRanks / D.boxHome in tournament-645fd72d.js), presented here as
 * placeholder content, not a real 2025 result. Per the user's explicit
 * ask for an editable path, both now read from new ACF repeaters
 * (`last_year_rankings`, `last_year_leaders` + `last_year_leaders_team`,
 * Site Settings → Last Year tab) seeded with this literal demo data as
 * the fallback — same ACF-with-literal-fallback pattern as
 * `ticket_passes`/`commitments` elsewhere in this project. Replacing the
 * demo rows with real data (or clearing the repeater back to empty)
 * reverts each card to its honest "not yet published"/"coming soon"
 * message — the fallback only fires when the field is genuinely empty.
 */

defined( 'ABSPATH' ) || exit;

/* ── Last Year's Championship sidebar: rankings + game leaders ──
   ACF-editable with the prototype's literal demo data as fallback. */
$cop_ly_rankings = get_field( 'last_year_rankings', 'option' );
if ( ! $cop_ly_rankings ) {
	$cop_ly_rankings = array(
		array( 'rank' => 1, 'team' => 'Wheeler HS (Ga.)', 'location' => 'Marietta, Ga.' ),
		array( 'rank' => 2, 'team' => 'Paul VI Catholic HS (Va.)', 'location' => 'Chantilly, Va.' ),
		array( 'rank' => 3, 'team' => 'Petersburg HS (Va.)', 'location' => 'Petersburg, Va.' ),
		array( 'rank' => 4, 'team' => 'Columbus HS (Fla.)', 'location' => 'Miami, Fla.' ),
	);
}

$cop_ly_leaders_team = get_field( 'last_year_leaders_team', 'option' ) ?: 'Columbus HS';
$cop_ly_leaders       = get_field( 'last_year_leaders', 'option' );
if ( ! $cop_ly_leaders ) {
	$cop_ly_leaders = array(
		array( 'player' => 'Caleb Gaskins', 'pts' => 23, 'reb' => 11 ),
		array( 'player' => 'Marcellous "Cello" Jackson', 'pts' => 16, 'reb' => 4 ),
		array( 'player' => 'Felipe Quinones', 'pts' => 12, 'reb' => 3 ),
		array( 'player' => 'Jeremiah Hammond', 'pts' => 11, 'reb' => 2 ),
	);
}
$cop_y25 = cop_2025_championship();
?>
<section class="cop-last-champ">
	<div class="cop-last-champ__container">
		<?php cop_section_header( array(
			'eyebrow'      => cop_text( 'last_champ_eyebrow', '2025 Final' ) . ' · ' . $cop_y25['y25_game_date_label'],
			'icon'         => 'trophy',
			'title'        => cop_text( 'last_champ_title', 'Last Year&#8217;s Championship' ),
			'action_label' => cop_text( 'last_champ_action', '2025 Results' ),
			'action_href'  => home_url( '/year/2025/' ),
		) ); ?>

		<div class="cop-last-champ__layout">
			<div class="cop-last-champ__left">
			<div class="cop-last-champ__card">
				<div class="cop-last-champ__tags">
					<?php
					cop_tag( cop_text( 'last_champ_tag', 'City of Palms Championship' ), '', 'gold' );
					cop_tag( 'Game ' . $cop_y25['y25_game_number'] );
					cop_tag( $cop_y25['y25_broadcast'], 'tv', 'broadcast' );
					?>
					<span class="cop-last-champ__status"><?php echo cop_icon( 'flag', 12 ); ?> Final</span>
				</div>

				<div class="cop-last-champ__team">
					<span class="cop-last-champ__team-logo"><?php echo esc_html( $cop_y25['y25_runner_up_monogram'] ); ?></span>
					<span class="cop-last-champ__team-info">
						<span class="cop-last-champ__team-name"><?php echo esc_html( $cop_y25['y25_runner_up_name'] ); ?></span>
						<span class="cop-last-champ__team-city"><?php echo esc_html( $cop_y25['y25_runner_up_city'] ); ?></span>
					</span>
					<span class="cop-last-champ__team-score"><?php echo esc_html( $cop_y25['y25_runner_up_score'] ); ?></span>
				</div>
				<div class="cop-last-champ__team cop-last-champ__team--winner">
					<span class="cop-last-champ__team-logo"><?php echo esc_html( $cop_y25['y25_champion_monogram'] ); ?></span>
					<span class="cop-last-champ__team-info">
						<span class="cop-last-champ__team-name"><?php echo esc_html( $cop_y25['y25_champion_name'] ); ?></span>
						<span class="cop-last-champ__team-city"><?php echo esc_html( $cop_y25['y25_champion_city'] ); ?></span>
					</span>
					<span class="cop-last-champ__team-score"><?php echo esc_html( $cop_y25['y25_champion_score'] ); ?></span>
				</div>

				<div class="cop-last-champ__footer">
					<span>Championship</span>
					<a href="<?php echo esc_url( home_url( '/year/2025/' ) ); ?>">Box score <?php echo cop_icon( 'chevron-right', 13 ); ?></a>
				</div>
			</div>

			<div class="cop-last-champ__results">
				<?php cop_section_header( array(
					'eyebrow' => cop_text( 'last_champ_schedule_eyebrow', '2026 Classic Bracket' ),
					'title'   => cop_text( 'last_champ_schedule_title', 'Schedule' ),
				) ); ?>
				<?php echo render_block( array(
					'blockName'  => 'cop/schedule-table',
					'attrs'      => array( 'id_prefix' => 'lc-' ),
					'attributes' => array( 'id_prefix' => 'lc-' ),
				) ); // phpcs:ignore -- render_block output of our own block, not wrapping in wp_kses_post since it would strip the day-tab buttons' role/aria-*/data-* attributes that view.js depends on. ?>
			</div>
			</div>

			<aside class="cop-last-champ__sidebar" data-theme="light">
				<div class="cop-last-champ__group">
					<?php cop_section_header( array(
						'eyebrow'      => '2025 Final rankings',
						'icon'         => 'star',
						'title'        => "Last Year's Ranked Teams",
						'level'        => 3,
						'action_label' => 'All teams',
						'action_href'  => home_url( '/year/2025/' ),
						'action_icon'  => '', // matches the prototype's own "All teams" call, which passes no iconRight — saves real width on this narrow sidebar, see cop_section_header()'s doc comment.
					) ); ?>
					<div class="cop-last-champ__box">
						<?php foreach ( $cop_ly_rankings as $cop_rank ) : ?>
							<div class="cop-last-champ__rankrow">
								<span class="cop-last-champ__rank-num"><?php echo esc_html( $cop_rank['rank'] ); ?></span>
								<span class="cop-last-champ__rank-info">
									<span class="cop-last-champ__rank-team"><?php echo esc_html( $cop_rank['team'] ); ?></span>
									<?php if ( ! empty( $cop_rank['location'] ) ) : ?>
										<span class="cop-last-champ__rank-loc"><?php echo esc_html( $cop_rank['location'] ); ?></span>
									<?php endif; ?>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="cop-last-champ__group">
					<?php cop_section_header( array(
						'eyebrow' => 'Game 26 leaders',
						'icon'    => 'users',
						'title'   => $cop_ly_leaders_team,
						'level'   => 3,
					) ); ?>
					<div class="cop-last-champ__box cop-last-champ__box--sm">
						<table class="cop-last-champ__table">
							<thead>
								<tr>
									<th>Player</th>
									<th class="cop-last-champ__table-num">PTS</th>
									<th class="cop-last-champ__table-num">REB</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $cop_ly_leaders as $cop_i => $cop_leader ) : ?>
									<tr<?php echo 0 === $cop_i ? ' class="cop-last-champ__table-row--highlight"' : ''; ?>>
										<td><?php echo esc_html( $cop_leader['player'] ); ?></td>
										<td class="cop-last-champ__table-num"><?php echo esc_html( $cop_leader['pts'] ); ?></td>
										<td class="cop-last-champ__table-num"><?php echo esc_html( $cop_leader['reb'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>

				<div class="cop-last-champ__group">
					<?php cop_section_header( array(
						'eyebrow' => 'Watch',
						'icon'    => 'tv',
						'title'   => 'Broadcast',
						'level'   => 3,
					) ); ?>
					<div class="cop-last-champ__box cop-last-champ__box--md">
						<div class="cop-last-champ__watch-tags">
							<?php
							cop_tag( 'ESPN2', 'tv', 'broadcast' );
							cop_tag( 'NBATV', 'tv', 'broadcast' );
							cop_tag( 'YouTube @NBA', 'youtube', 'broadcast' );
							?>
						</div>
						<p class="cop-last-champ__box-text"><?php echo cop_text( 'last_champ_broadcast_note', 'Broadcast partners for 2026 are confirmed closer to tip-off.' ); ?></p>
						<a class="cop-btn-secondary cop-last-champ__watch-btn" href="<?php echo esc_url( home_url( '/watch/' ) ); ?>">Full broadcast schedule</a>
					</div>
				</div>
			</aside>
		</div>
	</div>
</section>
