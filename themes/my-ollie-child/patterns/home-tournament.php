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
 * Hero, FieldFormat, FeaturedGame, ScheduleTable, SponsorRibbon,
 * SponsorWall. ScoreTicker isn't placed here: inc/homepage-switch.php's
 * wp_body_open hook already renders cop/score-strip above the header on
 * every page during the tournament phase, homepage included. Placing it
 * again here duplicated it (two identical ticker rows stacked right
 * under each other) only on the homepage, since that's the one page
 * where both the global hook and this pattern both ran.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cop/hero /-->

<!-- wp:cop/field-format /-->

<!-- wp:cop/featured-game /-->

<!-- wp:cop/schedule-table /-->

<!-- wp:cop/sponsor-ribbon /-->

<!-- wp:cop/sponsor-wall /-->
