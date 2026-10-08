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
 * Section order mirrors HomeScreen.jsx: ScoreTicker, FieldFormat,
 * FeaturedGame, ScheduleTable, SponsorRibbon, SponsorWall.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cop/score-strip /-->

<!-- wp:cop/field-format /-->

<!-- wp:cop/featured-game /-->

<!-- wp:cop/schedule-table /-->

<!-- wp:cop/sponsor-ribbon /-->

<!-- wp:cop/sponsor-wall /-->
