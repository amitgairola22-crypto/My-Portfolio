<?php
/**
 * Title: Page — Bracket
 * Slug: cop/page-bracket
 * Description: The /bracket/ page — intro + the full cop/bracket-tree block. See blocks/bracket-tree/render.php for why this isn't a BracketTree.jsx decompile (that component only ever handles a generic 8-team demo shape; the real tournament's bracket topology is reconstructed from this project's own seeded feed-graph data instead).
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone  = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
?>
<section class="cop-bracket-page">
	<div class="cop-bracket-page__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_date_label ); ?></span>
		</div>
		<h1 class="cop-bracket-page__title">Bracket</h1>
		<p class="cop-bracket-page__lede">All 38 Classic games, plus the Sunshine and Signature Series — tap any slot to open that game. Games without drawn teams yet show who they're waiting on (e.g. "Gm 3 winner vs. Gm 4 winner") and fill in automatically once the feeding game is final.</p>

		<?php echo do_blocks( '<!-- wp:cop/bracket-tree /-->' ); // phpcs:ignore ?>
	</div>
</section>
