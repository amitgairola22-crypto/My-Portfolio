<?php
/**
 * Title: Page — Commitments
 * Slug: cop/page-commitments
 * Description: The /recruits/commitments/ page body. Table rows now come from the `commitments` ACF repeater on the Site Settings options page (Settings → Site Settings → Commitments tab — added per user request, 2026-10-12), so the list is editable in wp-admin without a code change. If that repeater is empty, falls back to the literal 39-row list below — the client's own real, currently-published "Commitments & Signings" page as of this writing — https://201a3d20-9a35-448d-a7ec-e110b5d41052.express.conves.io/about/commitments/ (see [[reference_real_site]]), fetched and the table parsed directly from its HTML, not retyped from memory. Per [[feedback_no_assumed_content]]: that page's own `dateModified` is 2025-11-20, i.e. this was the real site's most recently published commitments class (the 2025 signing period) at the time it was pulled — labeled honestly as "as of Nov. 19, 2025" rather than presented as 2026-specific. The as-of date is itself ACF-editable (`commitments_asof`) so whoever updates the table can update the date alongside it. Deliberately NOT cross-referenced against this project's own 28 seeded 2026 teams (a high-school-name string match risks false positives/negatives) — kept as a clean standalone reproduction of the source.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone     = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_commits_acf   = get_field( 'commitments', 'option' );
$cop_commits_asof  = get_field( 'commitments_asof', 'option' ) ?: 'Nov. 19, 2025';

$cop_commits_fallback = array(
	array( '7-0', 'SR', 'Adonis Ratliff', 'Archbishop Stepinac (N.Y.)', 'USC' ),
	array( '7-0', 'SR', 'Darius Ratliff', 'Archbishop Stepinac (N.Y.)', 'USC' ),
	array( '6-11', 'SR', 'Marcis Ponder', 'Gillion Academy (Va.)', 'Florida State' ),
	array( '6-10', 'SR', 'Aliou Dioum', 'CIA-Bella Vista (Ariz.)', 'West Virginia' ),
	array( '6-9', 'SR', 'Davion Adkins', 'Prolific Prep (Fla.)', 'Kansas' ),
	array( '6-9', 'SR', 'Ladarius Givan', 'Petersburg (Va.)', 'Mississippi State' ),
	array( '6-9', 'SR', 'Alex Smith', 'Prolific Prep (Fla.)', 'Ohio State' ),
	array( '6-8', 'SR', 'Latrell Allmond', 'Petersburg (Va.)', 'Oklahoma St.' ),
	array( '6-8', 'SR', 'T.J. Crumble', 'Long Island Lutheran (N.Y.)', 'North Texas' ),
	array( '6-8', 'SR', 'Caleb Gaskins', 'Miami Columbus (Fla.)', 'Miami' ),
	array( '6-7', 'SR', 'Collin Paul', 'Calvary Christian (Fla.)', 'Florida State' ),
	array( '6-7', 'SR', 'Dylan Perry', 'Archbishop Stepinac (N.Y.)', 'Monmouth' ),
	array( '6-6', 'SR', 'Jayden Hodge', 'Montverde Academy (Fla.)', 'Northwestern' ),
	array( '6-6', 'SR', 'Vaughn Karvala', 'CIA-Bella Vista (Ariz.)', 'Indiana' ),
	array( '6-6', 'SR', 'Jalen Montonati', 'Owasso (Okla.)', 'Oklahoma St.' ),
	array( '6-6', 'SR', 'Kevin Thomas', 'Montverde Academy (Fla.)', 'LSU' ),
	array( '6-6', 'SR', 'Abdou Toure', 'West Haven-Notre Dame (Conn.)', 'Arkansas' ),
	array( '6-5', 'SR', 'Kayden Allen', 'Long Island Lutheran (N.Y.)', 'Cincinnati' ),
	array( '6-5', 'SR', 'Dionycius Bakare', 'CIA-Bella Vista (Ariz.)', 'California' ),
	array( '6-5', 'SR', 'Ethan Bevis', 'The Villages (Fla.)', 'Air Force' ),
	array( '6-5', 'SR', 'Herly Brutus', 'The Villages (Fla.)', 'LSU' ),
	array( '6-5', 'SR', 'Jasiah Jervis', 'Archbishop Stepinac (N.Y.)', 'Michigan St.' ),
	array( '6-5', 'SR', 'Landon Krygier', 'West Haven-Notre Dame (Conn.)', 'Fairfield' ),
	array( '6-5', 'SR', 'Colben Landrew', 'Marietta Wheeler (Ga.)', 'UConn' ),
	array( '6-4', 'SR', 'Willie Burnett III', 'Gillion Academy (Va.)', 'Mississippi St.' ),
	array( '6-4', 'SR', 'Cello Jackson', 'Miami Columbus (Fla.)', 'Memphis' ),
	array( '6-4', 'SR', 'Amare James', 'Marietta Wheeler (Ga.)', 'Clemson' ),
	array( '6-4', 'SR', 'Latief Lorenzano-White', 'Philadelphia Imhotep (Pa.)', 'Drexel' ),
	array( '6-4', 'SR', 'Aaron McGee', 'Gillion Academy (Va.)', 'Arkansas St.' ),
	array( '6-4', 'SR', 'Prince-Alexander Moody', 'Bishop McNamara (Md.)', 'Indiana' ),
	array( '6-4', 'SR', 'Felipe Quinones', 'Miami Columbus (Fla.)', 'Florida Atlantic' ),
	array( '6-3', 'SR', 'Quentin Coleman', 'St. Louis Principia (Mo.)', 'Wake Forest' ),
	array( '6-3', 'SR', 'Hassan Koureissi', 'Archbishop Stepinac (N.Y.)', 'Fordham' ),
	array( '6-3', 'SR', 'Dhani Miller', 'Montverde Academy (Fla.)', 'Kent State' ),
	array( '6-3', 'SR', 'Boden Williams', 'Owasso (Okla.)', 'Oral Roberts' ),
	array( '6-2', 'SR', 'Marcus Johnson', 'Garfield Heights (Ohio)', 'South Carolina' ),
	array( '6-1', 'SR', 'Jordan Dill', 'Philadelphia Imhotep (Pa.)', 'Lemoyne' ),
	array( '5-11', 'SR', 'Lawrence Brown', 'Chantilly Paul VI (Va.)', 'Florida Gulf Coast' ),
	array( '5-11', 'SR', 'Miles Sadler', 'CIA-Bella Vista (Ariz.)', 'West Virginia' ),
);

$cop_commits = $cop_commits_acf
	? array_map( function ( $row ) {
		return array( $row['height'], $row['class_year'], $row['player_name'], $row['high_school'], $row['college'] );
	}, $cop_commits_acf )
	: $cop_commits_fallback;
?>
<section class="cop-commitments-hero">
	<div class="cop-commitments-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · Fort Myers, Florida' ); ?></span>
		</div>
		<h1 class="cop-commitments-hero__title">Commitments<br /><span>&amp; signings</span></h1>
		<p class="cop-commitments-hero__lede"><?php echo (int) count( $cop_commits ); ?> Division I signings/commitments, as of <?php echo esc_html( $cop_commits_asof ); ?> — the tournament's own national commitments tracker.</p>
		<p class="cop-commitments-hero__disclaimer">All commitments are verbal until November of senior year and, therefore, are non-binding.</p>
	</div>
</section>

<section class="cop-commitments">
	<div class="cop-commitments__container">
		<div class="cop-commitments__table-wrap">
			<table class="cop-commitments__table">
				<thead>
					<tr>
						<th>Height</th>
						<th>Class</th>
						<th>Player</th>
						<th>High school</th>
						<th>College</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $cop_commits as $c ) :
						list( $height, $class_year, $name, $school, $college ) = $c;
						?>
						<tr>
							<td class="cop-commitments__height"><?php echo esc_html( $height ); ?></td>
							<td class="cop-commitments__class"><?php echo esc_html( $class_year ); ?></td>
							<td class="cop-commitments__name"><?php echo esc_html( $name ); ?></td>
							<td class="cop-commitments__school"><?php echo esc_html( $school ); ?></td>
							<td class="cop-commitments__college"><?php echo esc_html( $college ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="cop-recruits-cta">
			<?php echo cop_icon( 'star', 20, 'cop-recruits-cta__icon' ); ?>
			<div class="cop-recruits-cta__text">
				<span class="cop-recruits-cta__title">Top players in the 2026 field</span>
				<span class="cop-recruits-cta__note">Each program's own recruit list for this year's Classic, Signature, Sunshine, Tipoff and Thimlar brackets.</span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/recruits/' ) ); ?>">Recruits <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>
	</div>
</section>
