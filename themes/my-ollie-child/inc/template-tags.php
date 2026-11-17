<?php
/**
 * Small shared presentational helpers reused across homepage sections
 * (and future pages) — SectionHeader/Tag/Icon match the design system's
 * own components/core/*.jsx, decompiled out of the approved prototype.
 * See [[technique_decompile_prototype_bundles]] in project memory.
 */

defined( 'ABSPATH' ) || exit;

/* ── GameCard helpers (used by blocks/game-card/render.php) ── */

/**
 * Generate a 2-letter monogram from a school name, filtering common words.
 * Matches the prototype's monogram() function in GameCard.jsx.
 */
function cop_gc_monogram( $name ) {
	$drop  = '/^(hs|high|school|academy|charter|catholic|prep|the|of|at|christian)$/i';
	$name  = preg_replace( '/\(.*?\)/', '', (string) $name );
	$name  = preg_replace( '/[.,]/', '', $name );
	$words = array_values( array_filter( preg_split( '/\s+/', trim( $name ) ), function ( $w ) use ( $drop ) {
		return $w !== '' && ! preg_match( $drop, $w );
	} ) );
	if ( ! $words ) return '—';
	return implode( '', array_map( function ( $w ) {
		return mb_strtoupper( mb_substr( $w, 0, 1 ) );
	}, array_slice( $words, 0, 2 ) ) );
}

/**
 * Extract ACF fields from a cop_team post as an array.
 */
function cop_gc_team_data( $post_id ) {
	if ( ! $post_id ) return array();
	return array(
		'name'       => get_the_title( $post_id ),
		'short_name' => get_field( 'short_name', $post_id ),
		'city'       => get_field( 'city',       $post_id ),
		'record'     => get_field( 'record',     $post_id ),
		'seed'       => get_field( 'seed',       $post_id ),
		'logo'       => get_field( 'logo',       $post_id ),
		'is_local'   => get_field( 'is_local',   $post_id ),
		'permalink'  => get_permalink( $post_id ),
	);
}

/**
 * Render the logo slot for a game-card team row.
 * Shows the team logo image, or a monogram tile as fallback.
 */
function cop_gc_logo_slot( $team, $size_key ) {
	$box = array( 'hero' => 56, 'list' => 40, 'compact' => 20 );
	$px  = $box[ $size_key ] ?? 40;
	$src = '';
	$logo = $team['logo'] ?? null;
	if ( $logo ) {
		$src = is_array( $logo ) ? ( $logo['url'] ?? '' ) : (string) $logo;
	}
	if ( $src ) {
		printf(
			'<div class="cop-game-card__logo" style="width:%1$dpx;height:%1$dpx"><img src="%2$s" alt="%3$s" loading="lazy" decoding="async" style="width:100%%;height:100%%;object-fit:contain"></div>',
			$px, esc_url( $src ), esc_attr( $team['name'] ?? '' )
		);
	} else {
		$mono = cop_gc_monogram( $team['name'] ?? '' );
		printf(
			'<div class="cop-game-card__logo cop-game-card__logo--mono" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx">%3$s</div>',
			$px, max( 8, (int) round( $px * 0.36 ) ), esc_html( $mono )
		);
	}
}

/**
 * Render a score span for a game-card team row.
 */
function cop_gc_score( $score, $status, $emphasis, $size_key ) {
	if ( $status === 'scheduled' || $score === null || $score === '' ) return;
	$sz = array( 'hero' => 48, 'list' => 30, 'compact' => 14 );
	$px = $sz[ $size_key ] ?? 30;
	printf(
		'<span class="cop-game-card__score cop-game-card__score--%s" style="font-size:%dpx">%s</span>',
		esc_attr( $emphasis ), $px, esc_html( $score )
	);
}

/**
 * Render a full team row inside a game card.
 */
function cop_gc_team_row( $team, $score, $size_key, $emphasis, $status ) {
	if ( ! $team ) { ?>
		<div class="cop-game-card__team cop-game-card__team--empty">
			<span class="cop-game-card__name cop-game-card__name--pending">TBD</span>
		</div>
		<?php return;
	}
	$dim       = $status === 'final' && $emphasis === 'none';
	$show_meta = $size_key !== 'compact';
	$name      = $size_key === 'compact'
		? mb_strtoupper( $team['short_name'] ?: $team['name'] )
		: $team['name'];

	$state = '';
	if ( preg_match( '/^(.*?)\s*(\([^()]*\))\s*$/', $team['name'] ?? '', $m ) ) {
		$state = $m[2];
	}
	$meta_parts = array();
	if ( $show_meta && $size_key === 'hero' && $state ) $meta_parts[] = $state;
	if ( $team['record'] ) $meta_parts[] = $team['record'];
	if ( $show_meta && $size_key !== 'hero' && $team['city'] ) $meta_parts[] = $team['city'];
	$meta = implode( ' · ', array_filter( $meta_parts ) );
	?>
	<div class="cop-game-card__team cop-game-card__team--<?php echo esc_attr( $emphasis ); ?>"
	     style="opacity:<?php echo $dim ? '0.6' : '1'; ?>">
		<?php cop_gc_logo_slot( $team, $size_key ); ?>
		<?php if ( ( $team['seed'] ?? null ) && $size_key !== 'compact' ) : ?>
			<span class="cop-game-card__seed"><?php echo esc_html( $team['seed'] ); ?></span>
		<?php endif; ?>
		<div class="cop-game-card__name-wrap">
			<span class="cop-game-card__name"><?php echo esc_html( $name ); ?></span>
			<?php if ( $show_meta && $meta ) : ?>
				<span class="cop-game-card__meta"><?php echo esc_html( $meta ); ?></span>
			<?php endif; ?>
		</div>
		<?php cop_gc_score( $score, $status, $emphasis, $size_key ); ?>
	</div>
	<?php
}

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
 *
 * Pass `action_icon => ''` to render the action link as plain text with no
 * trailing chevron — matches the decompiled SectionHeader.jsx call sites
 * that pass no `iconRight` at all (e.g. HomeScreen.jsx's "All teams"
 * action, vs. "2025 results" which does have one). Not just cosmetic: in
 * a narrow container the icon (14px + 6px gap) is real width taken from
 * the title/eyebrow's available space on the same flex row, which is what
 * caused the sidebar's "2025 Final rankings" / "Last Year's Ranked Teams"
 * to wrap more than the prototype (2026-10-24 fix).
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
					<span><?php echo wp_kses_post( $args['eyebrow'] ); ?></span>
				</div>
			<?php endif; ?>
			<<?php echo esc_html( $tag ); ?> class="cop-section-header__title"><?php echo wp_kses_post( $args['title'] ); ?></<?php echo esc_html( $tag ); ?>>
		</div>
		<?php if ( $args['action_label'] && $args['action_href'] ) : ?>
			<a class="cop-btn-ghost cop-section-header__action" href="<?php echo esc_url( $args['action_href'] ); ?>">
				<?php echo wp_kses_post( $args['action_label'] ); ?>
				<?php if ( $args['action_icon'] ) echo cop_icon( $args['action_icon'], 14 ); // phpcs:ignore ?>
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
 * All published cop_game IDs this team plays in, current tournament year,
 * sorted by game_number. Resolves derived (feed-based) games too — not just
 * games with a direct home_team/away_team relationship — by running every
 * game through cop_get_teams() and matching on team ID. Cheap at this scale
 * (one tournament year is ~38 games).
 */
function cop_team_games( $team_id ) {
	static $cache = array();
	$team_id = (int) $team_id;
	if ( isset( $cache[ $team_id ] ) ) return $cache[ $team_id ];

	$year_option = get_field( 'current_year', 'option' );
	$tax_q = array();
	if ( $year_option ) {
		$tax_q[] = array(
			'taxonomy' => 'cop_year',
			'field'    => 'term_id',
			'terms'    => (int) $year_option,
		);
	}
	$all_games = get_posts( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'meta_value_num',
		'meta_key'       => 'game_number',
		'order'          => 'ASC',
		'tax_query'      => $tax_q ?: array(),
	) );

	$matches = array();
	foreach ( $all_games as $game ) {
		$teams = cop_get_teams( $game->ID );
		if ( (int) ( $teams['home'] ?? 0 ) === $team_id || (int) ( $teams['away'] ?? 0 ) === $team_id ) {
			$matches[] = $game->ID;
		}
	}
	$cache[ $team_id ] = $matches;
	return $matches;
}

/**
 * Small rounded-pill tag, e.g. "28 programs · 5 series" in the hero.
 */
function cop_tag( $label, $icon = '', $tone = 'neutral' ) {
	?>
	<span class="cop-tag cop-tag--<?php echo esc_attr( $tone ); ?>">
		<?php if ( $icon ) echo cop_icon( $icon, 11 ); // phpcs:ignore ?>
		<?php echo wp_kses_post( $label ); ?>
	</span>
	<?php
}

/**
 * The 2025 City of Palms Championship result — one place both
 * blocks/hero/render.php's "Defending champion" panel and
 * blocks/last-year-championship/render.php's championship card read from,
 * instead of each hardcoding the same text separately (which is how this
 * started: the exact same "Paul VI Catholic HS (Va.) beat Archbishop
 * Stepinac HS (N.Y.), 57–53" text lived duplicated in both files with no
 * edit path at all).
 *
 * Fields live on Site Settings → Last Year tab (group_cop_settings.json,
 * `y25_*` field names), alongside the rankings/leaders fields for the
 * same homepage section. Originally put on the `/year/2025/` page's own
 * edit screen instead — moved here 2026-10-24 per user decision: this
 * data only ever renders on the homepage, never on that page itself, so
 * Site Settings is both more consistent (same screen as its sidebar
 * neighbors) and more discoverable than a page that doesn't actually show
 * it. (That page-level version also inadvertently exposed a real bug,
 * since fixed and left in place as a safeguard — see
 * [[project_build_status]]: wp_unique_post_slug() breaks the `/year/2025/`
 * page's slug on every wp-admin save, not just at creation.)
 *
 * Request-scoped cache — this gets called from two different blocks on
 * the same homepage render.
 */
function cop_2025_championship() {
	static $result = null;
	if ( null !== $result ) {
		return $result;
	}

	$defaults = array(
		'y25_game_number'          => 37,
		'y25_game_date_label'      => 'Day 6, Tuesday, Dec 23',
		'y25_broadcast'            => 'ESPN2',
		'y25_champion_name'        => 'Paul VI Catholic HS (Va.)',
		'y25_champion_monogram'    => 'PV',
		'y25_champion_city'        => 'Chantilly, Va.',
		'y25_champion_score'       => 57,
		'y25_runner_up_name'       => 'Archbishop Stepinac HS (N.Y.)',
		'y25_runner_up_monogram'   => 'AS',
		'y25_runner_up_city'       => 'White Plains, N.Y.',
		'y25_runner_up_score'      => 53,
		'y25_runner_up_short_name' => 'Stepinac',
	);

	$result = array();
	foreach ( $defaults as $key => $fallback ) {
		$value = get_field( $key, 'option' );
		$result[ $key ] = ( $value !== null && $value !== '' ) ? $value : $fallback;
	}
	return $result;
}
