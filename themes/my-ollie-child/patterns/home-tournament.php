<?php
/**
 * Title: Homepage — In Tournament
 * Slug: cop/home-tournament
 * Description: The in-tournament homepage — score strip, Five Series field, featured game, day schedule, sponsors.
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
 * Hero, FieldFormat, FeaturedGame, ScheduleTable, LastYearChampionship,
 * PathToTitle. ScoreTicker isn't placed here:
 * inc/homepage-switch.php's wp_body_open hook already renders
 * cop/score-strip above the header on every page during the tournament
 * phase, homepage included. Placing it again here duplicated it (two
 * identical ticker rows stacked right under each other) only on the
 * homepage, since that's the one page where both the global hook and
 * this pattern both ran.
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

<!-- wp:cop/field-format /-->

<!-- wp:cop/featured-game /-->

<!-- wp:cop/schedule-table /-->

<!-- wp:cop/last-year-championship /-->

<!-- wp:cop/path-to-title /-->
