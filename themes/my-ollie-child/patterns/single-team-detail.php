<?php
/**
 * Title: Team Detail
 * Slug: cop/single-team-detail
 * Description: Team profile rendered from ACF fields — used by single-cop_team.html.
 * Categories:
 * Inserter: false
 * Post Types: cop_team
 */

defined( 'ABSPATH' ) || exit;

$id         = get_the_ID();
$short_name = get_field( 'short_name', $id )  ?: get_the_title();
$city       = get_field( 'city', $id );
$nickname   = get_field( 'nickname', $id );
$record     = get_field( 'record', $id );
$accolade   = get_field( 'accolade', $id );
$coach      = get_field( 'coach_name', $id );
$bio        = get_field( 'bio', $id );
$is_local   = get_field( 'is_local', $id );
$top_players = get_field( 'top_players', $id );

$series_terms = wp_get_object_terms( $id, 'cop_series', array( 'fields' => 'all' ) );
$series_name  = $series_terms && ! is_wp_error( $series_terms ) ? $series_terms[0]->name : '';
?>
<div class="cop-team-detail">

	<header class="cop-team-detail__header">
		<div class="cop-team-detail__meta">
			<?php if ( $series_name ) : ?>
				<span class="cop-eyebrow"><?php echo esc_html( $series_name ); ?></span>
			<?php endif; ?>
			<?php if ( $is_local ) : ?>
				<span class="cop-tag cop-tag--accent">Local</span>
			<?php endif; ?>
		</div>
		<h1 class="cop-page__title"><?php echo esc_html( get_the_title() ); ?></h1>
		<div class="cop-team-detail__sub">
			<?php if ( $city ) : ?>
				<span class="cop-team-detail__city"><?php echo esc_html( $city ); ?></span>
			<?php endif; ?>
			<?php if ( $nickname ) : ?>
				<span class="cop-team-detail__nickname"><?php echo esc_html( $nickname ); ?></span>
			<?php endif; ?>
			<?php if ( $record ) : ?>
				<span class="cop-team-detail__record"><?php echo esc_html( $record ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $accolade ) : ?>
			<p class="cop-team-detail__accolade"><?php echo esc_html( $accolade ); ?></p>
		<?php endif; ?>
		<?php if ( $coach ) : ?>
			<p class="cop-team-detail__coach">Coach: <?php echo esc_html( $coach ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( $bio ) : ?>
		<div class="cop-team-detail__bio">
			<?php echo wp_kses_post( wpautop( $bio ) ); ?>
		</div>
	<?php endif; ?>

	<?php if ( $top_players ) : ?>
		<div class="cop-team-detail__players">
			<h2 class="cop-team-detail__players-title">Key Players</h2>
			<ul class="cop-team-detail__players-list">
				<?php foreach ( $top_players as $p ) : ?>
					<li class="cop-team-detail__player">
						<span class="cop-team-detail__player-name"><?php echo esc_html( $p['player_name'] ?? '' ); ?></span>
						<?php if ( ! empty( $p['position'] ) ) : ?>
							<span class="cop-team-detail__player-pos"><?php echo esc_html( $p['position'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $p['class_year'] ) ) : ?>
							<span class="cop-team-detail__player-year"><?php echo esc_html( $p['class_year'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

</div>
