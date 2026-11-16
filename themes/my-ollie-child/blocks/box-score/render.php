<?php
/**
 * Box Score block — public stats table for a finalized cop_game post.
 * Reads _cop_box_home / _cop_box_away written by the Tournament Admin.
 * Only renders when game status = 'final'.
 * Both team panels are rendered server-side; view.js toggles visibility.
 */

defined( 'ABSPATH' ) || exit;

$game_id = get_the_ID();
if ( ! $game_id ) return;

$status = get_field( 'status', $game_id );
if ( ! in_array( $status, array( 'final', 'in_progress' ), true ) ) return;

$teams   = cop_get_teams( $game_id );
$home_id = $teams['home'] ?? null;
$away_id = $teams['away'] ?? null;
$home    = $home_id ? cop_gc_team_data( $home_id ) : array();
$away    = $away_id ? cop_gc_team_data( $away_id ) : array();

$home_abbr = $home['short_name'] ?? $home['name'] ?? 'Home';
$away_abbr = $away['short_name'] ?? $away['name'] ?? 'Away';

$home_rows = get_post_meta( $game_id, '_cop_box_home', true );
$away_rows = get_post_meta( $game_id, '_cop_box_away', true );
$home_rows = is_array( $home_rows ) ? $home_rows : array();
$away_rows = is_array( $away_rows ) ? $away_rows : array();

// Don't render the section at all if neither side has data yet.
if ( empty( $home_rows ) && empty( $away_rows ) ) return;

$cols = array(
	'num' => '#',
	'min' => 'MIN',
	'fg'  => 'FG',
	'tp'  => '3PT',
	'ft'  => 'FT',
	'or'  => 'OR',
	'dr'  => 'DR',
	'reb' => 'REB',
	'pf'  => 'PF',
	'fd'  => 'FD',
	'pts' => 'PTS',
	'ast' => 'AST',
	'to'  => 'TO',
	'stl' => 'STL',
	'blk' => 'BLK',
	'ba'  => 'BA',
	'pm'  => '+/-',
);
$numeric = array( 'min', 'pts', 'reb', 'ast', 'stl', 'blk', 'to', 'pf', 'or', 'dr', 'fd', 'ba', 'pm' );

$game_number = get_field( 'game_number', $game_id );
$away_score  = (int) get_field( 'away_score', $game_id );
$home_score  = (int) get_field( 'home_score', $game_id );

function cop_bs_totals( array $rows, array $numeric_cols ): array {
	$totals = array();
	foreach ( $numeric_cols as $k ) {
		$totals[ $k ] = array_sum( array_column( $rows, $k ) );
	}
	return $totals;
}

function cop_bs_panel( array $rows, string $abbr, string $side, array $cols, array $numeric, bool $hidden ): void {
	$totals = cop_bs_totals( $rows, $numeric );
	?>
	<div class="cop-box-score__panel" data-side="<?php echo esc_attr( $side ); ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
		<?php if ( empty( $rows ) ) : ?>
			<div class="cop-box-score__pending">
				<?php echo esc_html( $abbr ); ?> stats haven't been entered yet.
			</div>
		<?php else : ?>
			<div class="cop-box-score__scroll">
				<table class="cop-box-score__table">
					<thead>
						<tr>
							<th class="cop-box-score__th cop-box-score__th--player">Player</th>
							<?php foreach ( $cols as $key => $label ) : ?>
								<th class="cop-box-score__th"><?php echo esc_html( $label ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) : ?>
							<tr class="cop-box-score__row">
								<td class="cop-box-score__td cop-box-score__td--player">
									<?php echo esc_html( $row['player'] ?? '' ); ?>
								</td>
								<?php foreach ( $cols as $key => $label ) :
									$val = $row[ $key ] ?? '';
									$is_num = in_array( $key, $numeric, true );
								?>
									<td class="cop-box-score__td<?php echo $is_num ? ' cop-box-score__td--num' : ''; ?>">
										<?php echo esc_html( $val !== '' ? $val : '—' ); ?>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
					<tfoot>
						<tr class="cop-box-score__totals">
							<td class="cop-box-score__td cop-box-score__td--totals-label">Totals</td>
							<?php foreach ( $cols as $key => $label ) :
								$is_num = in_array( $key, $numeric, true );
							?>
								<td class="cop-box-score__td cop-box-score__td--total<?php echo $is_num ? ' cop-box-score__td--num' : ''; ?>">
									<?php echo $is_num ? esc_html( $totals[ $key ] ?? 0 ) : '—'; ?>
								</td>
							<?php endforeach; ?>
						</tr>
					</tfoot>
				</table>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
?>

<section class="cop-box-score" data-active="away">

	<div class="cop-box-score__header">
		<div class="cop-box-score__header-left">
			<span class="cop-eyebrow">Box Score</span>
			<?php if ( $game_number ) : ?>
				<h2 class="cop-box-score__title">
					Game <?php echo esc_html( $game_number ); ?>
					<span class="cop-box-score__scores">
						<?php echo esc_html( $away_abbr ); ?> <?php echo esc_html( $away_score ); ?>
						<span class="cop-box-score__dash">–</span>
						<?php echo esc_html( $home_score ); ?> <?php echo esc_html( $home_abbr ); ?>
					</span>
				</h2>
			<?php endif; ?>
		</div>
		<div class="cop-box-score__toggle" role="tablist">
			<button class="cop-box-score__toggle-btn is-active"
			        data-target="away" role="tab"
			        aria-selected="true">
				<?php echo esc_html( $away_abbr ); ?>
			</button>
			<button class="cop-box-score__toggle-btn"
			        data-target="home" role="tab"
			        aria-selected="false">
				<?php echo esc_html( $home_abbr ); ?>
			</button>
		</div>
	</div>

	<?php cop_bs_panel( $away_rows, $away_abbr, 'away', $cols, $numeric, false ); ?>
	<?php cop_bs_panel( $home_rows, $home_abbr, 'home', $cols, $numeric, true ); ?>

</section>
