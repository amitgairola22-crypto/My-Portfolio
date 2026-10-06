<?php
/**
 * WatchList — decompiled from ui_kits/site-desktop/HomePreseason.jsx. Six
 * prospect slots, editable via the "Watch List" tab on Site Settings
 * (watch_list_prospects repeater) — any slot with no row, or a row with no
 * Name, falls back to the prototype's own honest "Name pending" placeholder
 * rather than inventing anything. Plus six real "Program to Watch" cards —
 * the prototype's own hand-picked slugs, not a guess.
 */

defined( 'ABSPATH' ) || exit;

$cop_watch_prospects = get_field( 'watch_list_prospects', 'option' ) ?: array();

$cop_watch_program_slugs = array( 'greensboro-day-school', 'bartlett-hs', 'madison-ridgeland-academy', 'st-frances-academy', 'montverde-academy', 'dynamic-prep' );

$cop_watch_programs = array();
foreach ( $cop_watch_program_slugs as $cop_slug ) {
	$p = get_page_by_path( $cop_slug, OBJECT, 'cop_team' );
	if ( $p ) {
		$cop_watch_programs[] = array(
			'short_name' => get_field( 'short_name', $p->ID ) ?: $p->post_title,
			'record'     => get_field( 'record', $p->ID ),
			'note'       => get_field( 'note', $p->ID ),
		);
	}
}
?>
<section class="cop-watch" data-theme="dark">
	<div class="cop-watch__container">
		<?php
		cop_section_header( array(
			'eyebrow'      => 'Scouting the Classic',
			'icon'         => 'star',
			'title'        => 'Who to watch',
			'action_label' => 'Recruiting coverage',
			'action_href'  => home_url( '/recruits/commitments/' ),
		) );
		?>

		<div class="cop-watch__grid">
			<?php for ( $n = 1; $n <= 6; $n++ ) :
				$cop_p    = isset( $cop_watch_prospects[ $n - 1 ] ) ? $cop_watch_prospects[ $n - 1 ] : null;
				$cop_name = $cop_p ? trim( (string) $cop_p['name'] ) : '';
				?>
				<div class="cop-watch__card">
					<div class="cop-watch__photo">
						<?php if ( $cop_name && ! empty( $cop_p['headshot']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $cop_p['headshot']['url'] ); ?>" alt="<?php echo esc_attr( $cop_name ); ?>" loading="lazy" />
						<?php else : ?>
							<span class="cop-watch__photo-placeholder">Prospect <?php echo (int) $n; ?> headshot<br />900×1200 portrait</span>
						<?php endif; ?>
					</div>
					<div class="cop-watch__card-body">
						<span class="cop-watch__no">No. <?php echo (int) $n; ?></span>
						<?php if ( $cop_name ) : ?>
							<span class="cop-watch__name cop-watch__name--filled"><?php echo esc_html( $cop_name ); ?></span>
							<span class="cop-watch__pos"><?php echo esc_html( implode( ' · ', array_filter( array( $cop_p['position'], $cop_p['class_year'], $cop_p['school'] ) ) ) ); ?></span>
						<?php else : ?>
							<span class="cop-watch__name">Name pending</span>
							<span class="cop-watch__pos">Position · Class · School</span>
						<?php endif; ?>
					</div>
				</div>
			<?php endfor; ?>
		</div>

		<p class="cop-watch__caption">The 2026 prospect watch list — top recruits, classes and commitments — publishes in November. Cards fill from the tournament's list.</p>

		<div class="cop-watch__programs">
			<?php foreach ( $cop_watch_programs as $t ) : ?>
				<div class="cop-watch__program-card">
					<span class="cop-watch__program-kicker">Program to watch</span>
					<span class="cop-watch__program-name"><?php echo esc_html( $t['short_name'] ); ?> <span class="cop-watch__program-record"><?php echo esc_html( $t['record'] ); ?></span></span>
					<?php if ( $t['note'] ) : ?>
						<span class="cop-watch__program-note"><?php echo esc_html( $t['note'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
