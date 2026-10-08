<?php
/**
 * Small shared presentational helpers reused across homepage sections
 * (and future pages) — SectionHeader/Tag/Icon match the design system's
 * own components/core/*.jsx, decompiled out of the approved prototype.
 * See [[technique_decompile_prototype_bundles]] in project memory.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline an icon SVG from assets/icons/ by name. Icons are Lucide (ISC);
 * see assets/icons/LICENSE.txt. Cached per-request so repeated calls for
 * the same icon don't re-read the file.
 */
function cop_icon( $name, $size = 16, $class = '' ) {
	static $cache = array();

	if ( ! isset( $cache[ $name ] ) ) {
		$file = get_stylesheet_directory() . '/assets/icons/' . $name . '.svg';
		if ( ! file_exists( $file ) ) {
			$cache[ $name ] = '';
		} else {
			$svg = file_get_contents( $file );
			$svg = preg_replace( '/<!--.*?-->/s', '', $svg );
			$cache[ $name ] = trim( $svg );
		}
	}

	$svg = $cache[ $name ];
	if ( ! $svg ) {
		return '';
	}

	$svg = preg_replace( '/width="24"/', 'width="' . (int) $size . '"', $svg, 1 );
	$svg = preg_replace( '/height="24"/', 'height="' . (int) $size . '"', $svg, 1 );
	if ( $class ) {
		// Append to the lucide-static source's own `class="lucide lucide-x"`
		// rather than inserting a second `class` attribute — the source's
		// `<svg\n  class="..."` (attributes on their own lines, not
		// `<svg class=`) meant an earlier version of this that matched
		// `<svg ` literally never actually matched anything.
		$svg = preg_replace( '/class="([^"]*)"/', 'class="$1 ' . esc_attr( $class ) . '"', $svg, 1 );
	}
	return $svg;
}

/**
 * The chyron section header used by every homepage section: eyebrow (with
 * optional icon), title, and an optional action link on the right.
 */
function cop_section_header( $args ) {
	$args = wp_parse_args( $args, array(
		'eyebrow'      => '',
		'icon'         => '',
		'title'        => '',
		'action_label' => '',
		'action_href'  => '',
		'action_icon'  => 'chevron-right',
		'level'        => 2,
	) );

	$tag = 'h' . (int) $args['level'];
	?>
	<div class="cop-section-header">
		<div class="cop-section-header__text">
			<?php if ( $args['eyebrow'] ) : ?>
				<div class="cop-section-header__eyebrow">
					<?php if ( $args['icon'] ) echo cop_icon( $args['icon'], 11 ); // phpcs:ignore ?>
					<span><?php echo esc_html( $args['eyebrow'] ); ?></span>
				</div>
			<?php endif; ?>
			<<?php echo esc_html( $tag ); ?> class="cop-section-header__title"><?php echo esc_html( $args['title'] ); ?></<?php echo esc_html( $tag ); ?>>
		</div>
		<?php if ( $args['action_label'] && $args['action_href'] ) : ?>
			<a class="cop-btn-ghost cop-section-header__action" href="<?php echo esc_url( $args['action_href'] ); ?>">
				<?php echo esc_html( $args['action_label'] ); ?>
				<?php echo cop_icon( $args['action_icon'], 14 ); // phpcs:ignore ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Look up a cop_game post by game_number. Request-scoped cache so the
 * resolver doesn't hammer the DB when called repeatedly in a page render.
 */
function cop_game_by_number( $number ) {
	static $cache = array();
	$n = (int) $number;
	if ( array_key_exists( $n, $cache ) ) return $cache[ $n ];
	$posts      = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'meta_query'     => array( array(
			'key'   => 'game_number',
			'value' => $n,
			'type'  => 'NUMERIC',
		) ),
	) );
	$cache[ $n ] = $posts ? $posts[0] : null;
	return $cache[ $n ];
}

/**
 * Given a source game post ID and 'winner'|'loser', return the team
 * post ID once that game is final — or null if it hasn't finished yet.
 */
function cop_resolve_feed( $source_id, $result ) {
	if ( get_field( 'status', $source_id ) !== 'final' ) return null;
	$home_score = (int) get_field( 'home_score', $source_id );
	$away_score = (int) get_field( 'away_score', $source_id );
	if ( $home_score === $away_score ) return null;
	$home_wins = $home_score > $away_score;
	$home      = get_field( 'home_team', $source_id );
	$away      = get_field( 'away_team', $source_id );
	return ( $result === 'winner' )
		? ( $home_wins ? $home : $away )
		: ( $home_wins ? $away : $home );
}

/**
 * Get resolved home/away team IDs for any game — works for both
 * directly-seeded and derived games. Callers don't need to know which.
 *
 * Returns array( 'home' => int|null, 'away' => int|null ).
 */
function cop_get_teams( $game_id ) {
	if ( ! get_field( 'is_derived', $game_id ) ) {
		return array(
			'home' => get_field( 'home_team', $game_id ),
			'away' => get_field( 'away_team', $game_id ),
		);
	}
	$home = $away = null;
	$home_num = get_field( 'feed_home_game', $game_id );
	$home_res = get_field( 'feed_home_result', $game_id );
	if ( $home_num ) {
		$src = cop_game_by_number( $home_num );
		if ( $src ) $home = cop_resolve_feed( $src->ID, $home_res );
	}
	$away_num = get_field( 'feed_away_game', $game_id );
	$away_res = get_field( 'feed_away_result', $game_id );
	if ( $away_num ) {
		$src = cop_game_by_number( $away_num );
		if ( $src ) $away = cop_resolve_feed( $src->ID, $away_res );
	}
	return compact( 'home', 'away' );
}

/**
 * Human-readable matchup string shown until feeds resolve, e.g.
 * "Gm 2 loser vs Gm 4 loser". Returns the stored matchup_label if
 * present; falls back to auto-composing from the feed fields.
 */
function cop_matchup_label( $game_id ) {
	$label = get_field( 'matchup_label', $game_id );
	if ( $label ) return $label;
	$away_num = get_field( 'feed_away_game', $game_id );
	$away_res = get_field( 'feed_away_result', $game_id );
	$home_num = get_field( 'feed_home_game', $game_id );
	$home_res = get_field( 'feed_home_result', $game_id );
	if ( ! $away_num || ! $home_num ) return '';
	return sprintf( 'Gm %d %s vs Gm %d %s', $away_num, $away_res, $home_num, $home_res );
}

/**
 * Small rounded-pill tag, e.g. "28 programs · 5 series" in the hero.
 */
function cop_tag( $label, $icon = '', $tone = 'neutral' ) {
	?>
	<span class="cop-tag cop-tag--<?php echo esc_attr( $tone ); ?>">
		<?php if ( $icon ) echo cop_icon( $icon, 11 ); // phpcs:ignore ?>
		<?php echo esc_html( $label ); ?>
	</span>
	<?php
}
