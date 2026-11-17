<?php
/**
 * FieldFormat — "Five series, six days" overview section.
 * Decompiled from ui_kits/site-desktop/HomePreseason.jsx (42f51f19 in the
 * 06-standalone bundle). Sits between SponsorRibbon and TheField.
 * Series counts are live from the DB; blurb/day are verbatim from field-2026.js.
 */

defined( 'ABSPATH' ) || exit;

$cop_series_meta = array(
	'classic'   => array(
		'name'  => 'Classic Bracket',
		'blurb' => cop_text( 'field_classic_blurb', 'The 16-team single-elimination championship bracket.' ),
		'day'   => '',
	),
	'signature' => array(
		'name'  => 'Signature Series',
		'blurb' => cop_text( 'field_signature_blurb', 'Four national prep programs in a standalone bracket.' ),
		'day'   => '',
	),
	'sunshine'  => array(
		'name'  => 'Sunshine Series',
		'blurb' => cop_text( 'field_sunshine_blurb', 'Four-team series alongside the main draw.' ),
		'day'   => '',
	),
	'tipoff'    => array(
		'name'  => 'COP Tipoff',
		'blurb' => cop_text( 'field_tipoff_blurb', 'Opening-day local matchup.' ),
		'day'   => cop_text( 'field_tipoff_day', 'Friday, Dec. 18' ),
	),
	'thimlar'   => array(
		'name'  => 'Thimlar Tribute',
		'blurb' => cop_text( 'field_thimlar_blurb', 'Tribute game honoring Southwest Florida basketball.' ),
		'day'   => cop_text( 'field_thimlar_day', 'Sunday, Dec. 20' ),
	),
);
$cop_series_order = array( 'classic', 'signature', 'sunshine', 'tipoff', 'thimlar' );

$cop_year_id = get_field( 'current_year', 'option' );

// Count teams per series (same query pattern as team-grid block).
$cop_team_posts = get_posts( array(
	'post_type'      => 'cop_team',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'fields'         => 'ids',
	'tax_query'      => $cop_year_id ? array( array(
		'taxonomy' => 'cop_year',
		'field'    => 'term_id',
		'terms'    => (int) $cop_year_id,
	) ) : array(),
) );

$cop_counts = array();
$cop_total  = 0;
foreach ( $cop_team_posts as $pid ) {
	$slugs = wp_get_object_terms( $pid, 'cop_series', array( 'fields' => 'slugs' ) );
	if ( $slugs ) {
		$s = $slugs[0];
		$cop_counts[ $s ] = ( $cop_counts[ $s ] ?? 0 ) + 1;
		$cop_total++;
	}
}

$cop_year_term = $cop_year_id ? get_term( $cop_year_id, 'cop_year' ) : null;
$cop_year_label = $cop_year_term ? esc_html( $cop_year_term->name ) : '2026';
?>
<section class="cop-format-section">
	<div class="cop-format-inner">
		<?php
		cop_section_header( array(
			'eyebrow'      => cop_text( 'field_format_eyebrow_prefix', 'The' ) . ' ' . $cop_year_label . ' ' . cop_text( 'field_format_eyebrow_suffix', 'field' ) . ' · ' . $cop_total . ' ' . cop_text( 'field_format_eyebrow_programs', 'programs' ),
			'title'        => cop_text( 'field_format_title', 'Five series, six days' ),
			'action_label' => cop_text( 'field_format_action', 'All teams' ),
			'action_href'  => home_url( '/teams/' ),
		) );
		?>

		<div class="cop-format-grid">
			<?php foreach ( $cop_series_order as $slug ) :
				$meta  = $cop_series_meta[ $slug ];
				$count = $cop_counts[ $slug ] ?? 0;
				$gold  = ( 'classic' === $slug );
				?>
				<a class="cop-format-card<?php echo $gold ? ' cop-format-card--gold' : ''; ?>" href="<?php echo esc_url( home_url( '/bracket/#bracket-' . $slug ) ); ?>">
					<span class="cop-format-card__label"><?php echo $meta['day'] ? $meta['day'] : 'Series'; // cop_text() already sanitised ?></span>
					<span class="cop-format-card__name"><?php echo esc_html( $meta['name'] ); ?></span>
					<span class="cop-format-card__count<?php echo $gold ? ' cop-format-card__count--gold' : ''; ?>"><?php echo (int) $count; ?></span>
					<span class="cop-format-card__blurb"><?php echo $meta['blurb']; // cop_text() already sanitised ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="cop-format-footer">
			<?php
			cop_tag( get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026', 'calendar' );
			cop_tag( cop_text( 'field_format_venue', 'Suncoast Credit Union Arena' ), 'map-pin' );
			?>
			<span class="cop-format-footnote"><?php echo cop_text( 'field_format_footnote', 'See every matchup in the full schedule.' ); ?></span>
		</div>
	</div>
</section>
