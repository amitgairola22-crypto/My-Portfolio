<?php
/**
 * Title: Homepage — Preseason
 * Slug: cop/home-preseason
 * Description: The preseason homepage composition — hero/countdown, gold sponsor ribbon, the field, watch list, plan-your-trip, tickets, partner wall.
 * Categories:
 * Viewport Width: 1500
 * Post Types: wp_template
 * Inserter: false
 *
 * Section order is PreseasonHome's own composition in
 * ui_kits/site-desktop/HomePreseason.jsx: CountdownHero, SponsorRibbon,
 * TheField, WatchList, PlanYourTrip, TicketsBand, PresentingBand,
 * SponsorWall. PresentingBand (the GEICO "Presented by" strip) is
 * deliberately dropped — see blocks/sponsor-wall/render.php. Every section
 * is its own self-contained dynamic block (real data in, no InnerBlocks
 * needed), so this pattern is just the block sequence.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cop/hero /-->

<!-- wp:cop/sponsor-ribbon /-->

<!-- wp:cop/field-format /-->

<!-- wp:cop/team-grid /-->

<!-- wp:cop/watch-list /-->

<!-- wp:cop/plan-your-trip /-->

<!-- wp:cop/tickets-band /-->

<!-- wp:cop/presenting-band /-->

<!-- wp:cop/sponsor-wall /-->
