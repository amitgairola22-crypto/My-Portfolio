<?php
/**
 * TheField — the 28-team grid with a series filter, decompiled from
 * ui_kits/site-desktop/HomePreseason.jsx. Chip labels/order and the card's
 * left-border accent logic (gold for Classic, accent-red for local teams,
 * default otherwise) are the prototype's own, not invented.
 */

defined( 'ABSPATH' ) || exit;

$cop_series_short = array(
	'classic'   => 'Classic',
	'signature' => 'Signature',
	'sunshine'  => 'Sunshine',
	'tipoff'    => 'Tipoff',
	'thimlar'   => 'Thimlar',
);
$cop_series_order = array( 'classic', 'signature', 'sunshine', 'tipoff', 'thimlar' );

$cop_year_id = get_field( 'current_year', 'option' );

$cop_team_posts = get_posts( array(
	'post_type'      => 'cop_team',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
	'tax_query'      => $cop_year_id ? array( array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $cop_year_id,
	) ) : array(),
) );

$cop_teams = array();
foreach ( $cop_team_posts as $p ) {
	$cop_series_terms = wp_get_object_terms( $p->ID, 'cop_series', array( 'fields' => 'slugs' ) );
	$cop_series_slug  = $cop_series_terms ? $cop_series_terms[0] : '';
	// Skip Premiere-only teams (no Classic-week series assigned) — this grid is the Classic field.
	if ( ! $cop_series_slug ) {
		continue;
	}
	$cop_teams[] = array(
		'id'         => $p->ID,
		'short_name' => get_field( 'short_name', $p->ID ) ?: $p->post_title,
		'city'       => get_field( 'city', $p->ID ),
		'record'     => get_field( 'record', $p->ID ),
		'note'       => get_field( 'note', $p->ID ),
		'is_local'   => (bool) get_field( 'is_local', $p->ID ),
		'series'     => $cop_series_slug,
		'logo'       => get_field( 'logo', $p->ID ),
	);
}

// Sort: series order first (classic → signature → sunshine → tipoff → thimlar),
// then alphabetically by short_name within each group — matches the prototype.
usort( $cop_teams, function ( $a, $b ) use ( $cop_series_order ) {
	$ai = array_search( $a['series'], $cop_series_order, true );
	$bi = array_search( $b['series'], $cop_series_order, true );
	if ( $ai !== $bi ) {
		return $ai - $bi;
	}
	return strcasecmp( $a['short_name'], $b['short_name'] );
} );

$cop_counts = array();
foreach ( $cop_teams as $t ) {
	$cop_counts[ $t['series'] ] = ( $cop_counts[ $t['series'] ] ?? 0 ) + 1;
}

$cop_states = array();
// "13 states" in the eyebrow is counted from the real city/state strings we have.
foreach ( $cop_teams as $t ) {
	if ( preg_match( '/,\s*([^,]+)\.?$/', (string) $t['city'], $m ) ) {
		$cop_states[ trim( $m[1], '.' ) ] = true;
	}
}
$cop_state_count = count( $cop_states );

$cop_year_term = $cop_year_id ? get_term( $cop_year_id, 'cop_year' ) : null;
?>
<section class="cop-field">
	<div class="cop-field__container">
		<?php
		cop_section_header( array(
			'eyebrow'      => cop_text( 'team_grid_eyebrow_prefix', 'The' ) . ' ' . ( $cop_year_term ? esc_html( $cop_year_term->name ) : '2026' ) . ' ' . cop_text( 'team_grid_eyebrow_suffix', 'field' ) . ' · ' . count( $cop_teams ) . ' ' . cop_text( 'team_grid_eyebrow_programs', 'programs' ) . ' · ' . $cop_state_count . ' ' . cop_text( 'team_grid_eyebrow_states', 'states' ),
			'icon'         => 'users',
			'title'        => cop_text( 'team_grid_title', 'Who&#8217;s coming to Fort Myers' ),
			'action_label' => cop_text( 'team_grid_action', 'Team pages' ),
			'action_href'  => home_url( '/teams/' ),
		) );
		?>

		<div class="cop-field__chips">
			<button type="button" class="cop-field__chip is-active" data-series="all">All <?php echo (int) count( $cop_teams ); ?></button>
			<?php foreach ( $cop_series_order as $cop_slug ) :
				if ( empty( $cop_counts[ $cop_slug ] ) ) {
					continue;
				}
				?>
				<button type="button" class="cop-field__chip" data-series="<?php echo esc_attr( $cop_slug ); ?>"><?php echo esc_html( $cop_series_short[ $cop_slug ] ); ?> <?php echo (int) $cop_counts[ $cop_slug ]; ?></button>
			<?php endforeach; ?>
		</div>

		<div class="cop-field__grid">
			<?php foreach ( $cop_teams as $t ) : ?>
				<a class="cop-field__card" href="<?php echo esc_url( get_permalink( $t['id'] ) ); ?>" data-series="<?php echo esc_attr( $t['series'] ); ?>" data-local="<?php echo $t['is_local'] ? '1' : '0'; ?>">
					<span class="cop-field__eyebrow"><?php echo esc_html( $cop_series_short[ $t['series'] ] ?? $t['series'] ); ?><?php echo $t['is_local'] ? ' · Local' : ''; ?></span>
					<div class="cop-field__name-row">
					<?php
					$cop_logo_url = '';
					$cop_logo     = $t['logo'] ?? null;
					if ( $cop_logo && is_array( $cop_logo ) ) $cop_logo_url = $cop_logo['url'] ?? '';
					elseif ( $cop_logo ) $cop_logo_url = (string) $cop_logo;
					if ( ! $cop_logo_url ) {
						$cop_post = get_post( $t['id'] );
						if ( $cop_post ) {
							foreach ( array( 'jpg', 'png', 'svg' ) as $cop_ext ) {
								$cop_bundled = get_theme_file_path( "assets/images/team-logos/{$cop_post->post_name}.{$cop_ext}" );
								if ( file_exists( $cop_bundled ) ) {
									$cop_logo_url = get_theme_file_uri( "assets/images/team-logos/{$cop_post->post_name}.{$cop_ext}" );
									break;
								}
							}
						}
					}
					?>
					<div class="cop-field__logo-slot">
						<?php if ( $cop_logo_url ) : ?>
							<img src="<?php echo esc_url( $cop_logo_url ); ?>" alt="<?php echo esc_attr( $t['short_name'] . ' logo' ); ?>" loading="lazy" />
						<?php else : ?>
							<span class="cop-field__logo-mono"><?php echo esc_html( cop_gc_monogram( $t['short_name'] ) ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="cop-field__name"><?php echo esc_html( $t['short_name'] ); ?></h3>
					</div>
					<span class="cop-field__meta"><?php echo esc_html( $t['city'] ); ?> · <span class="cop-field__record"><?php echo esc_html( $t['record'] ); ?></span></span>
					<?php if ( $t['note'] ) : ?>
						<span class="cop-field__note"><?php echo esc_html( $t['note'] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="cop-field__footer">
			<?php
			cop_tag( get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026', 'calendar' );
			cop_tag( cop_text( 'team_grid_venue', 'Suncoast Credit Union Arena' ), 'map-pin' );
			?>
			<span class="cop-field__footnote"><?php echo cop_text( 'team_grid_footnote', 'Records are 2025&#8211;26.' ); ?></span>
		</div>
	</div>
</section>
