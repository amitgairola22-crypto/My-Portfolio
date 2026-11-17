<?php
defined( 'ABSPATH' ) || exit;

/* -----------------------------------------------------------------------
   Tournament Admin — Option 1 (Lean)
   Two new screens: score entry + box-score entry.
   Teams and Bracket deep-link to the native WP list screens.
----------------------------------------------------------------------- */

add_action( 'admin_menu', 'cop_ta_register_menu' );
function cop_ta_register_menu() {
	add_menu_page(
		'Tournament Admin',
		'Tournament Admin',
		'edit_posts',
		'cop-tournament-admin',
		'cop_ta_page',
		'dashicons-chart-line',
		3
	);
}

add_action( 'admin_enqueue_scripts', 'cop_ta_enqueue' );
function cop_ta_enqueue( $hook ) {
	if ( $hook !== 'toplevel_page_cop-tournament-admin' ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'cop-tokens',
		$uri . '/assets/css/tokens.css',
		array(),
		filemtime( $dir . '/assets/css/tokens.css' )
	);
	wp_enqueue_style(
		'cop-tournament-admin',
		$uri . '/assets/css/tournament-admin.css',
		array( 'cop-tokens' ),
		filemtime( $dir . '/assets/css/tournament-admin.css' )
	);
	wp_enqueue_script(
		'cop-tournament-admin',
		$uri . '/assets/js/tournament-admin.js',
		array(),
		filemtime( $dir . '/assets/js/tournament-admin.js' ),
		true
	);
	wp_localize_script( 'cop-tournament-admin', 'COP_TA', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'cop_tournament_admin' ),
	) );
}

/* -----------------------------------------------------------------------
   Main page router
----------------------------------------------------------------------- */
function cop_ta_page() {
	$tab    = sanitize_key( $_GET['tab']  ?? '' );
	$game   = absint( $_GET['game']       ?? 0 );
	$side   = in_array( $_GET['side'] ?? '', array( 'home', 'away' ), true )
	          ? $_GET['side'] : 'home';

	echo '<div class="cop-ta" data-theme="dark">';
	cop_ta_header( $tab );

	if ( $tab === 'score' && $game ) {
		cop_ta_score_entry( $game );
	} elseif ( $tab === 'score' ) {
		cop_ta_score_list();
	} elseif ( $tab === 'box' && $game ) {
		cop_ta_box_entry( $game, $side );
	} elseif ( $tab === 'box' ) {
		cop_ta_box_list();
	} else {
		cop_ta_hub();
	}

	echo '</div>';
}

/* -----------------------------------------------------------------------
   Header bar
----------------------------------------------------------------------- */
function cop_ta_header( string $tab ) {
	$back_url = admin_url( 'admin.php?page=cop-tournament-admin' );
	$show_back = $tab !== '';
	?>
	<div class="cop-ta__bar">
		<span class="cop-ta__brand">Tournament Admin</span>
		<?php if ( $show_back ) : ?>
			<a href="<?php echo esc_url( $back_url ); ?>" class="cop-ta__back-btn">
				&#8592; Back to dashboard
			</a>
		<?php endif; ?>
		<span class="cop-ta__user">
			<?php echo esc_html( wp_get_current_user()->display_name ); ?>
		</span>
	</div>
	<?php
}

/* -----------------------------------------------------------------------
   Hub: 4 tiles
----------------------------------------------------------------------- */
function cop_ta_hub() {
	$tiles = array(
		array(
			'key'   => 'score',
			'title' => 'Update a score',
			'body'  => "Today's games. Enter the result and mark it final.",
			'url'   => admin_url( 'admin.php?page=cop-tournament-admin&tab=score' ),
			'accent'=> 'var(--accent-500)',
		),
		array(
			'key'   => 'box',
			'title' => 'Enter a box score',
			'body'  => 'Player stat lines for a live or finalized game.',
			'url'   => admin_url( 'admin.php?page=cop-tournament-admin&tab=box' ),
			'accent'=> 'var(--gold-500)',
		),
		array(
			'key'   => 'teams',
			'title' => 'Teams',
			'body'  => 'Add or edit school details, photos, players.',
			'url'   => admin_url( 'edit.php?post_type=cop_team' ),
			'accent'=> 'var(--gold-600)',
		),
		array(
			'key'   => 'bracket',
			'title' => 'Bracket &amp; games',
			'body'  => 'Schedule, matchups, feeds — the draw.',
			'url'   => admin_url( 'edit.php?post_type=cop_game' ),
			'accent'=> 'var(--gold-600)',
		),
	);
	?>
	<div class="cop-ta__wrap">
		<h1 class="cop-ta__h1">Tournament Admin</h1>
		<p class="cop-ta__lede">Everything you need is on this screen.</p>
		<div class="cop-ta__tiles">
			<?php foreach ( $tiles as $t ) : ?>
				<a href="<?php echo esc_url( $t['url'] ); ?>"
				   class="cop-ta__tile"
				   style="border-left-color:<?php echo esc_attr( $t['accent'] ); ?>">
					<span class="cop-ta__tile-title"><?php echo wp_kses_post( $t['title'] ); ?></span>
					<span class="cop-ta__tile-body"><?php echo esc_html( $t['body'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="cop-ta__notice">
			<strong>Nothing here can break the website.</strong>
			Every change is saved and published from this screen. If you are not sure, leave it blank.
		</div>
	</div>
	<?php
}

/* -----------------------------------------------------------------------
   Score list — games tipping off today
----------------------------------------------------------------------- */
function cop_ta_score_list() {
	$games = cop_ta_query_games_today();
	$back  = admin_url( 'admin.php?page=cop-tournament-admin' );
	?>
	<div class="cop-ta__wrap">
		<a href="<?php echo esc_url( $back ); ?>" class="cop-ta__text-back">&#8592; Dashboard</a>
		<h1 class="cop-ta__h1">Today's games</h1>
		<p class="cop-ta__lede">Today's games and any game currently in progress are shown here.</p>
		<?php if ( empty( $games ) ) : ?>
			<p class="cop-ta__empty">No games scheduled for today and no games currently in progress.</p>
		<?php else : ?>
			<div class="cop-ta__game-list">
				<?php foreach ( $games as $g ) :
					$url = admin_url( 'admin.php?page=cop-tournament-admin&tab=score&game=' . $g['id'] );
					$status_label = cop_ta_status_label( $g['status'] );
				?>
					<a href="<?php echo esc_url( $url ); ?>" class="cop-ta__game-row">
						<span class="cop-ta__game-info">
							<span class="cop-ta__game-tag"><?php
							if ( $g['status'] === 'final' ) {
								echo 'Final';
							} elseif ( $g['status'] === 'in_progress' ) {
								echo 'Live';
							} else {
								echo esc_html( $g['tipoff_display'] );
							}
						?></span>
							<span class="cop-ta__game-matchup"><?php echo esc_html( $g['away_abbr'] ); ?> <span class="cop-ta__vs">v</span> <?php echo esc_html( $g['home_abbr'] ); ?></span>
							<span class="cop-ta__game-meta"><?php echo esc_html( $g['series'] ); ?> · Game <?php echo esc_html( $g['game_no'] ); ?></span>
						</span>
						<span class="cop-ta__game-score"><?php echo esc_html( $g['away_score'] ); ?>–<?php echo esc_html( $g['home_score'] ); ?></span>
						<span class="cop-ta__game-arrow">›</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/* -----------------------------------------------------------------------
   Score entry for a single game
----------------------------------------------------------------------- */
function cop_ta_score_entry( int $game_id ) {
	$g    = cop_ta_game_data( $game_id );
	$back = admin_url( 'admin.php?page=cop-tournament-admin&tab=score' );
	if ( ! $g ) {
		echo '<div class="cop-ta__wrap"><p class="cop-ta__empty">Game not found.</p></div>';
		return;
	}
	$statuses = array(
		'scheduled'   => 'Not started',
		'in_progress' => 'In progress',
		'final'       => 'Final',
	);
	?>
	<div class="cop-ta__wrap">
		<a href="<?php echo esc_url( $back ); ?>" class="cop-ta__text-back">&#8592; Today's games</a>
		<h1 class="cop-ta__h1"><?php echo esc_html( $g['away_abbr'] ); ?> v <?php echo esc_html( $g['home_abbr'] ); ?></h1>
		<p class="cop-ta__lede">Game <?php echo esc_html( $g['game_no'] ); ?> · <?php echo esc_html( $g['series'] ); ?></p>

		<form id="cop-score-form" class="cop-ta__score-form"
		      data-game="<?php echo esc_attr( $game_id ); ?>">

			<div class="cop-ta__score-cards">
				<?php foreach ( array( 'away', 'home' ) as $side ) :
					$abbr  = $g[ $side . '_abbr' ];
					$score = intval( $g[ $side . '_score' ] );
					$name  = $g[ $side . '_name' ];
				?>
					<div class="cop-ta__score-card">
						<div class="cop-ta__score-card-label"><?php echo esc_html( $abbr ); ?></div>
						<div class="cop-ta__score-card-subname"><?php echo esc_html( $name ); ?></div>
						<input
							type="number"
							class="cop-ta__score-input"
							name="<?php echo esc_attr( $side ); ?>_score"
							value="<?php echo esc_attr( $score ); ?>"
							min="0"
							inputmode="numeric"
							data-side="<?php echo esc_attr( $side ); ?>"
						/>
						<div class="cop-ta__bump-row">
							<button type="button" class="cop-ta__bump" data-side="<?php echo esc_attr( $side ); ?>" data-n="1">+1</button>
							<button type="button" class="cop-ta__bump" data-side="<?php echo esc_attr( $side ); ?>" data-n="2">+2</button>
							<button type="button" class="cop-ta__bump" data-side="<?php echo esc_attr( $side ); ?>" data-n="3">+3</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="cop-ta__status-row">
				<span class="cop-ta__section-label">Status</span>
				<div class="cop-ta__status-btns">
					<?php foreach ( $statuses as $val => $label ) : ?>
						<button type="button"
						        class="cop-ta__status-btn<?php echo $g['status'] === $val ? ' is-active' : ''; ?>"
						        data-status="<?php echo esc_attr( $val ); ?>">
							<?php echo esc_html( $label ); ?>
						</button>
					<?php endforeach; ?>
				</div>
				<input type="hidden" name="status" id="cop-status-input"
				       value="<?php echo esc_attr( $g['status'] ); ?>" />
			</div>

			<div class="cop-ta__save-row">
				<button type="submit" id="cop-save-btn" class="cop-ta__save-btn">Save</button>
				<span id="cop-save-msg" class="cop-ta__save-msg"></span>
				<a href="<?php echo esc_url( get_permalink( $game_id ) ); ?>" target="_blank" rel="noopener" class="cop-ta__view-btn">
					&#8599; View on site
				</a>
			</div>

		</form>

		<?php if ( $g['status'] === 'final' ) : ?>
			<div class="cop-ta__box-cta">
				<strong>Game is final.</strong>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=cop-tournament-admin&tab=box&game=' . $game_id ) ); ?>" class="cop-ta__box-cta-link">Enter the box score ›</a>
			</div>
		<?php endif; ?>

		<div class="cop-ta__notice">
			<strong>If a score needs correcting:</strong> type the right score and save again. The site always shows the last thing you saved.
		</div>
	</div>
	<?php
}

/* -----------------------------------------------------------------------
   Box score list — finalized games
----------------------------------------------------------------------- */
function cop_ta_box_list() {
	$games = cop_ta_query_games_final();
	$back  = admin_url( 'admin.php?page=cop-tournament-admin' );
	?>
	<div class="cop-ta__wrap">
		<a href="<?php echo esc_url( $back ); ?>" class="cop-ta__text-back">&#8592; Dashboard</a>
		<h1 class="cop-ta__h1">Box scores</h1>
		<p class="cop-ta__lede">Live and finalized games are listed here.</p>
		<?php if ( empty( $games ) ) : ?>
			<p class="cop-ta__empty">No live or finalized games yet.</p>
		<?php else : ?>
			<div class="cop-ta__game-list">
				<?php foreach ( $games as $g ) :
					$url = admin_url( 'admin.php?page=cop-tournament-admin&tab=box&game=' . $g['id'] );
					$has_home = ! empty( get_post_meta( $g['id'], '_cop_box_home', true ) );
					$has_away = ! empty( get_post_meta( $g['id'], '_cop_box_away', true ) );
				?>
					<a href="<?php echo esc_url( $url ); ?>" class="cop-ta__game-row">
						<span class="cop-ta__game-info">
							<span class="cop-ta__game-tag"><?php echo $g['status'] === 'in_progress' ? 'Live' : 'Final'; ?></span>
							<span class="cop-ta__game-matchup"><?php echo esc_html( $g['away_abbr'] ); ?> <span class="cop-ta__vs">v</span> <?php echo esc_html( $g['home_abbr'] ); ?></span>
							<span class="cop-ta__game-meta">Game <?php echo esc_html( $g['game_no'] ); ?> · <?php echo esc_html( $g['series'] ); ?></span>
						</span>
						<span class="cop-ta__game-score"><?php echo esc_html( $g['away_score'] ); ?>–<?php echo esc_html( $g['home_score'] ); ?></span>
						<span class="cop-ta__box-status">
							<?php echo $has_away ? '✓' : '·'; ?> Away
							<?php echo $has_home ? '✓' : '·'; ?> Home
						</span>
						<span class="cop-ta__game-arrow">›</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/* -----------------------------------------------------------------------
   Box score entry for one game + side
----------------------------------------------------------------------- */
function cop_ta_box_entry( int $game_id, string $side ) {
	$g = cop_ta_game_data( $game_id );
	if ( ! $g ) {
		echo '<div class="cop-ta__wrap"><p class="cop-ta__empty">Game not found.</p></div>';
		return;
	}

	$back     = admin_url( 'admin.php?page=cop-tournament-admin&tab=box' );
	$flip_url = admin_url( 'admin.php?page=cop-tournament-admin&tab=box&game=' . $game_id . '&side=' . ( $side === 'home' ? 'away' : 'home' ) );

	$meta_key = '_cop_box_' . $side;
	$saved    = get_post_meta( $game_id, $meta_key, true );
	$rows     = ( $saved && is_array( $saved ) ) ? $saved : array();

	$team_abbr = $side === 'home' ? $g['home_abbr'] : $g['away_abbr'];
	$team_name = $side === 'home' ? $g['home_name'] : $g['away_name'];

	$cols = array(
		'num'  => '#',
		'min'  => 'MIN',
		'fg'   => 'FG',
		'tp'   => '3PT',
		'ft'   => 'FT',
		'or'   => 'OR',
		'dr'   => 'DR',
		'reb'  => 'REB',
		'pf'   => 'PF',
		'fd'   => 'FD',
		'pts'  => 'PTS',
		'ast'  => 'AST',
		'to'   => 'TO',
		'stl'  => 'STL',
		'blk'  => 'BLK',
		'ba'   => 'BA',
		'pm'   => '+/-',
	);
	$numeric_cols = array( 'min', 'pts', 'reb', 'ast', 'stl', 'blk', 'to', 'pf', 'or', 'dr', 'fd', 'ba', 'pm' );
	?>
	<div class="cop-ta__wrap cop-ta__wrap--wide">
		<a href="<?php echo esc_url( $back ); ?>" class="cop-ta__text-back">&#8592; Box scores</a>
		<h1 class="cop-ta__h1"><?php echo esc_html( $g['away_abbr'] ); ?> v <?php echo esc_html( $g['home_abbr'] ); ?></h1>

		<div class="cop-ta__side-toggle">
			<?php foreach ( array( 'away', 'home' ) as $s ) :
				$s_abbr = $s === 'home' ? $g['home_abbr'] : $g['away_abbr'];
				$s_url  = admin_url( 'admin.php?page=cop-tournament-admin&tab=box&game=' . $game_id . '&side=' . $s );
			?>
				<a href="<?php echo esc_url( $s_url ); ?>"
				   class="cop-ta__side-btn<?php echo $side === $s ? ' is-active' : ''; ?>">
					<?php echo esc_html( $s_abbr ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<form id="cop-box-form" class="cop-ta__box-form"
		      data-game="<?php echo esc_attr( $game_id ); ?>"
		      data-side="<?php echo esc_attr( $side ); ?>">

			<div class="cop-ta__box-scroll">
				<table class="cop-ta__box-table" id="cop-box-table">
					<thead>
						<tr>
							<th class="cop-ta__box-th cop-ta__box-th--player">Player</th>
							<?php foreach ( $cols as $key => $label ) : ?>
								<th class="cop-ta__box-th"><?php echo esc_html( $label ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody id="cop-box-tbody">
						<?php foreach ( $rows as $i => $row ) : ?>
							<tr class="cop-ta__box-row" data-row="<?php echo esc_attr( $i ); ?>">
								<td class="cop-ta__box-td cop-ta__box-td--player">
									<input type="text" class="cop-ta__box-cell cop-ta__box-cell--name"
									       name="rows[<?php echo $i; ?>][player]"
									       value="<?php echo esc_attr( $row['player'] ?? '' ); ?>"
									       placeholder="Player name" />
								</td>
								<?php foreach ( $cols as $key => $label ) : ?>
									<td class="cop-ta__box-td">
										<input type="<?php echo in_array( $key, $numeric_cols ) ? 'number' : 'text'; ?>"
										       class="cop-ta__box-cell<?php echo in_array( $key, $numeric_cols ) ? ' is-numeric' : ''; ?>"
										       name="rows[<?php echo $i; ?>][<?php echo esc_attr( $key ); ?>]"
										       value="<?php echo esc_attr( $row[ $key ] ?? '' ); ?>"
										       min="0"
										       inputmode="<?php echo in_array( $key, $numeric_cols ) ? 'numeric' : 'text'; ?>"
										/>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
						<?php if ( empty( $rows ) ) : ?>
							<tr class="cop-ta__box-row" data-row="0">
								<td class="cop-ta__box-td cop-ta__box-td--player">
									<input type="text" class="cop-ta__box-cell cop-ta__box-cell--name"
									       name="rows[0][player]" value="" placeholder="Player name" />
								</td>
								<?php foreach ( $cols as $key => $label ) : ?>
									<td class="cop-ta__box-td">
										<input type="<?php echo in_array( $key, $numeric_cols ) ? 'number' : 'text'; ?>"
										       class="cop-ta__box-cell<?php echo in_array( $key, $numeric_cols ) ? ' is-numeric' : ''; ?>"
										       name="rows[0][<?php echo esc_attr( $key ); ?>]"
										       value=""
										       min="0"
										       inputmode="<?php echo in_array( $key, $numeric_cols ) ? 'numeric' : 'text'; ?>"
										/>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endif; ?>
					</tbody>
					<tfoot>
						<tr class="cop-ta__box-totals" id="cop-box-totals">
							<td class="cop-ta__box-td cop-ta__box-td--totals-label">Totals</td>
							<?php foreach ( $cols as $key => $label ) : ?>
								<td class="cop-ta__box-td cop-ta__box-td--total"
								    data-col="<?php echo esc_attr( $key ); ?>">
									<?php if ( in_array( $key, $numeric_cols ) ) : ?>
										<span class="cop-ta__total-val" data-col="<?php echo esc_attr( $key ); ?>">0</span>
									<?php else : ?>
										—
									<?php endif; ?>
								</td>
							<?php endforeach; ?>
						</tr>
					</tfoot>
				</table>
			</div>

			<div class="cop-ta__box-actions">
				<button type="button" id="cop-add-player" class="cop-ta__add-btn">+ Add player</button>
				<button type="submit" id="cop-box-save-btn" class="cop-ta__save-btn">Publish box score</button>
				<span id="cop-box-save-msg" class="cop-ta__save-msg"></span>
				<a href="<?php echo esc_url( get_permalink( $game_id ) ); ?>" target="_blank" rel="noopener" class="cop-ta__view-btn">
					&#8599; View on site
				</a>
			</div>

		</form>

		<div class="cop-ta__notice">
			<strong>A partial box score is fine.</strong>
			Save what you have — the game page shows stats that exist and a note for the rest.
		</div>
	</div>

	<script>
	document.addEventListener('DOMContentLoaded', function() {
		if (typeof COP_TA_BOX_COLS !== 'undefined') return;
		window.COP_TA_BOX_COLS = <?php echo json_encode( array_keys( $cols ) ); ?>;
		window.COP_TA_NUMERIC_COLS = <?php echo json_encode( $numeric_cols ); ?>;
	});
	</script>
	<?php
}

/* -----------------------------------------------------------------------
   Data helpers
----------------------------------------------------------------------- */

/**
 * Parse a tipoff string in any of the two formats ACF uses.
 * Returns a DateTime in ET, or null if unparseable.
 */
function cop_ta_parse_tipoff( string $raw ): ?DateTime {
	if ( $raw === '' ) return null;
	$tz = new DateTimeZone( 'America/New_York' );
	foreach ( array( 'd/m/Y g:i a', 'Y-m-d H:i:s', 'Y-m-d H:i' ) as $fmt ) {
		$dt = DateTime::createFromFormat( $fmt, $raw, $tz );
		if ( $dt !== false ) return $dt;
	}
	return null;
}

/** Human-readable time for display in game rows, e.g. "3:30 PM". */
function cop_ta_format_tipoff( string $raw ): string {
	$dt = cop_ta_parse_tipoff( $raw );
	return $dt ? $dt->format( 'g:i A' ) : $raw;
}

function cop_ta_query_games_today(): array {
	$tz    = new DateTimeZone( 'America/New_York' );
	$today = ( new DateTime( 'now', $tz ) )->format( 'Y-m-d' );

	// Fetch all published games — tournament has ~50 games, PHP filter is fine.
	$all = new WP_Query( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'fields'         => 'ids',
	) );

	$in_progress = array();
	$today_ids   = array();

	foreach ( $all->posts as $id ) {
		$status = get_post_meta( $id, 'status', true );
		if ( $status === 'in_progress' ) {
			$in_progress[] = $id;
			continue; // always include regardless of date
		}
		$dt = cop_ta_parse_tipoff( (string) get_post_meta( $id, 'tipoff', true ) );
		if ( $dt && $dt->format( 'Y-m-d' ) === $today ) {
			$today_ids[] = $id;
		}
	}

	// Live games first, then today's scheduled/final; deduplicated.
	$ids = array_values( array_unique( array_merge( $in_progress, $today_ids ) ) );

	// Sort by tipoff ASC; games with no parseable tipoff go last.
	usort( $ids, function( $a, $b ) {
		$ta = cop_ta_parse_tipoff( (string) get_post_meta( $a, 'tipoff', true ) );
		$tb = cop_ta_parse_tipoff( (string) get_post_meta( $b, 'tipoff', true ) );
		if ( ! $ta && ! $tb ) return 0;
		if ( ! $ta ) return 1;
		if ( ! $tb ) return -1;
		return $ta->getTimestamp() <=> $tb->getTimestamp();
	} );

	$posts = array_map( 'get_post', $ids );
	return cop_ta_map_games( array_filter( $posts ) );
}

function cop_ta_query_games_final(): array {
	$query = new WP_Query( array(
		'post_type'      => 'cop_game',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'fields'         => 'ids',
		'meta_query'     => array(
			array(
				'key'     => 'status',
				'value'   => array( 'in_progress', 'final' ),
				'compare' => 'IN',
			),
		),
	) );

	$ids = $query->posts;

	// Sort by tipoff DESC (most recent game first) using the multi-format parser.
	usort( $ids, function( $a, $b ) {
		$ta = cop_ta_parse_tipoff( (string) get_post_meta( $a, 'tipoff', true ) );
		$tb = cop_ta_parse_tipoff( (string) get_post_meta( $b, 'tipoff', true ) );
		if ( ! $ta && ! $tb ) return 0;
		if ( ! $ta ) return 1;
		if ( ! $tb ) return -1;
		return $tb->getTimestamp() <=> $ta->getTimestamp(); // DESC
	} );

	$posts = array_map( 'get_post', $ids );
	return cop_ta_map_games( array_filter( $posts ) );
}

function cop_ta_map_games( array $posts ): array {
	$out = array();
	foreach ( $posts as $post ) {
		$out[] = cop_ta_game_data( $post->ID );
	}
	return array_filter( $out );
}

function cop_ta_game_data( int $id ): ?array {
	$post = get_post( $id );
	if ( ! $post || $post->post_type !== 'cop_game' ) {
		return null;
	}

	$teams = cop_get_teams( $id );

	$away_id   = $teams['away'] ?? 0;
	$home_id   = $teams['home'] ?? 0;
	$away_data = $away_id ? cop_gc_team_data( $away_id ) : array();
	$home_data = $home_id ? cop_gc_team_data( $home_id ) : array();

	$tipoff_raw = get_field( 'tipoff', $id ) ?? '';

	return array(
		'id'             => $id,
		'title'          => get_the_title( $id ),
		'game_no'        => get_field( 'game_number', $id ) ?? '',
		'series'         => get_field( 'series', $id ) ?? '',
		'tipoff'         => $tipoff_raw,
		'tipoff_display' => cop_ta_format_tipoff( $tipoff_raw ),
		'status'         => get_field( 'status', $id ) ?? 'scheduled',
		'away_score' => (int) ( get_field( 'away_score', $id ) ?? 0 ),
		'home_score' => (int) ( get_field( 'home_score', $id ) ?? 0 ),
		'away_abbr'  => $away_data['short_name'] ?? $away_data['name'] ?? '—',
		'home_abbr'  => $home_data['short_name'] ?? $home_data['name'] ?? '—',
		'away_name'  => $away_data['name'] ?? '',
		'home_name'  => $home_data['name'] ?? '',
	);
}

function cop_ta_status_label( string $status ): string {
	$map = array(
		'scheduled'   => 'Scheduled',
		'pending'     => 'Pending',
		'in_progress' => 'In progress',
		'final'       => 'Final',
		'postponed'   => 'Postponed',
	);
	return $map[ $status ] ?? ucfirst( $status );
}

/* -----------------------------------------------------------------------
   AJAX: save score
----------------------------------------------------------------------- */
add_action( 'wp_ajax_cop_save_score', 'cop_ajax_save_score' );
function cop_ajax_save_score() {
	check_ajax_referer( 'cop_tournament_admin', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$game_id    = absint( $_POST['game_id']     ?? 0 );
	$away_score = absint( $_POST['away_score']  ?? 0 );
	$home_score = absint( $_POST['home_score']  ?? 0 );
	$status     = sanitize_key( $_POST['status'] ?? 'scheduled' );

	$allowed_statuses = array( 'scheduled', 'pending', 'in_progress', 'final', 'postponed' );
	if ( ! in_array( $status, $allowed_statuses, true ) ) {
		wp_send_json_error( 'Invalid status.' );
	}

	$post = get_post( $game_id );
	if ( ! $post || $post->post_type !== 'cop_game' ) {
		wp_send_json_error( 'Game not found.' );
	}

	update_field( 'away_score', $away_score, $game_id );
	update_field( 'home_score', $home_score, $game_id );
	update_field( 'status',     $status,     $game_id );

	wp_send_json_success( array(
		'away_score' => $away_score,
		'home_score' => $home_score,
		'status'     => $status,
		'saved_at'   => current_time( 'g:i A' ),
	) );
}

/* -----------------------------------------------------------------------
   AJAX: save box score
----------------------------------------------------------------------- */
add_action( 'wp_ajax_cop_save_box', 'cop_ajax_save_box' );
function cop_ajax_save_box() {
	check_ajax_referer( 'cop_tournament_admin', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied.', 403 );
	}

	$game_id = absint( $_POST['game_id'] ?? 0 );
	$side    = in_array( $_POST['side'] ?? '', array( 'home', 'away' ), true )
	           ? $_POST['side'] : '';

	if ( ! $game_id || ! $side ) {
		wp_send_json_error( 'Missing parameters.' );
	}

	$post = get_post( $game_id );
	if ( ! $post || $post->post_type !== 'cop_game' ) {
		wp_send_json_error( 'Game not found.' );
	}

	$raw_rows = $_POST['rows'] ?? array();
	if ( ! is_array( $raw_rows ) ) {
		wp_send_json_error( 'Invalid rows data.' );
	}

	$allowed_keys = array( 'player', 'num', 'min', 'pts', 'reb', 'ast', 'fg', 'tp', 'ft', 'stl', 'blk', 'to', 'pf', 'or', 'dr', 'fd', 'ba', 'pm' );
	$numeric_keys = array( 'min', 'pts', 'reb', 'ast', 'stl', 'blk', 'to', 'pf', 'or', 'dr', 'fd', 'ba', 'pm' );

	$rows = array();
	foreach ( $raw_rows as $raw ) {
		if ( ! is_array( $raw ) ) continue;
		$player_name = sanitize_text_field( $raw['player'] ?? '' );
		if ( $player_name === '' ) continue;
		$row = array( 'player' => $player_name );
		foreach ( $allowed_keys as $k ) {
			if ( $k === 'player' ) continue;
			$row[ $k ] = in_array( $k, $numeric_keys )
				? intval( $raw[ $k ] ?? 0 )
				: sanitize_text_field( $raw[ $k ] ?? '' );
		}
		$rows[] = $row;
	}

	update_post_meta( $game_id, '_cop_box_' . $side, $rows );

	wp_send_json_success( array(
		'rows'     => $rows,
		'saved_at' => current_time( 'g:i A' ),
	) );
}
