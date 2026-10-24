<?php
/**
 * Title: Homepage — In Tournament
 * Slug: cop/home-tournament
 * Description: The in-tournament homepage — score strip, Five Series field, last year's championship, path to the title.
 * Categories:
 * Viewport Width: 1500
 * Post Types: wp_template
 * Inserter: false
 *
 * Pure block markup (like home-preseason.php) — no PHP-generated HTML —
 * so do_blocks() processes every block correctly.
 * Section order mirrors the live prototype's default composed homepage
 * (HomeHero → ScoreTicker → FieldFormat → results content — confirmed by
 * opening handoff/06-standalone/01 Desktop Site.html directly, not just
 * reading HomeScreen.jsx's own source, which doesn't include HomeHero):
 * Hero, ScoreStrip, FieldFormat, LastYearChampionship, PathToTitle.
 *
 * Standalone ScheduleTable section removed 2026-10-24, same session as
 * the gap-tightening fix below — user asked to remove "the bottom
 * schedule widget" once the nested compact schedule (inside
 * LastYearChampionship, see blocks/last-year-championship/render.php) was
 * already showing real day-by-day games there. `cop/schedule-table`
 * itself is untouched and still used elsewhere (that nested instance, and
 * `templates/page-scores.html`'s `/scores/` page) — only this page's
 * second, full, unlimited copy of it is gone. The in-tournament homepage
 * no longer has a full all-games schedule section at all; `/scores/` via
 * the nav is the real "see everything" destination now.
 *
 * Order corrected 2026-10-24 — user caught that the sidebar (paired with
 * LastYearChampionship) was sitting two sections lower than the
 * prototype's real position. HomeScreen.jsx's actual composed order is
 * ScoreTicker → FieldFormat → [championship card + sidebar] → Path to the
 * Title — nothing sits between FieldFormat and the sidebar section there.
 * Moved LastYearChampionship immediately after FieldFormat to match that
 * adjacency.
 *
 * FeaturedGame removed entirely 2026-10-24, same session, per direct user
 * request ("Featured game / City of Palms Classic section should be not
 * there"). It was a real-data addition this build had that the prototype
 * never did (the prototype's only "current game" card is LastYearChampionship's,
 * using its 2025 demo data) — kept as a separate section after the
 * 2026-10-24 AskUserQuestion, then cut once seen live. `blocks/featured-game/`
 * is now unreferenced anywhere in the theme — left in place rather than
 * deleted, since removing it from this page was the actual request; revisit
 * if it should be deleted as an orphan block too.
 *
 * ScoreStrip placement corrected 2026-10-24: an earlier session (2026-10-09)
 * had it rendered globally, above the header on every page, via a
 * wp_body_open hook in inc/homepage-switch.php — reasoned at the time as a
 * deliberate "persistent ticker" enhancement. Decompiling the real
 * ScoreTicker/HomeScreen source (tournament-645fd72d.js) and re-checking
 * the live prototype directly showed this was wrong on two counts: the
 * ticker only ever appears once, embedded in HomeScreen's own render tree
 * right after the hero and before FieldFormat — never site-wide, never
 * above the header (wp_body_open fires before the header template part
 * even renders, so the old placement didn't match visually either). User
 * confirmed (AskUserQuestion) to fix this to match: removed the
 * wp_body_open hook entirely, placed `cop/score-strip` directly here
 * instead.
 *
 * LastYearChampionship + PathToTitle (added 2026-10-12, user request)
 * sit where the prototype's real composed homepage actually has them —
 * confirmed by opening the live prototype, not just reading source,
 * after an earlier pass got the sidebar pairing wrong. The "2025 Final
 * Rankings / Game Leaders" sidebar sits beside LastYearChampionship, not
 * beside the bracket — see blocks/last-year-championship/render.php's
 * own doc comment for the full correction history and why that sidebar
 * is a designed placeholder rather than real or fabricated data.
 *
 * SponsorWall ("Our partners" grid + "Become a sponsor"/"Join our team"
 * CTA) and SponsorRibbon ("Gold Sponsors" logo strip) both removed per
 * user request, 2026-10-12 — not wanted on the in-tournament homepage
 * specifically. Both still present on home-preseason.php.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cop/hero /-->

<!-- wp:cop/score-strip /-->

<!-- wp:cop/field-format /-->

<!-- wp:cop/last-year-championship /-->

<!-- wp:cop/path-to-title /-->
