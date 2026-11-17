<?php
/**
 * Title: Page — Year 2025
 * Slug: cop/page-year-2025
 * Description: The /year/2025/ page body ("Past Results" in the header/mobile nav — a real, previously-dead link, see patterns/header.php and menu-mobile.php). No prototype design exists for this page. Content is the client's own "cop 2025 how they finished.pdf" (project root / Client Assets), transcribed literally per [[feedback_no_assumed_content]]: all 26 real 2025-field teams across the four brackets (Traditional 16, Signature 4, Sunshine 4, Thimlar 2), each with its real final season record and the one-line note on how that team's own STATE tournament ended. Important distinction, deliberately preserved rather than blurred: this PDF documents each team's post-City-of-Palms STATE season result, not the City of Palms tournament's own game-by-game scores or bracket outcome — "COP Signature Series champion" (Montverde Academy) and "COP Sunshine Series champion" (Notre Dame HS) are the only two lines in the source that name a real 2025 City of Palms champion; the source never names a 2025 Traditional/Classic bracket champion. Nothing here fills, or tries to fill, the still-open "2025 Traditional champion" / full COP 2025 game-by-game "Results" grid gap flagged in blocks/last-year-championship/render.php — a different, still-missing kind of data (real scores), not duplicated or guessed here.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_location  = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$cop_brackets = array(
	array(
		'label' => 'Traditional Bracket',
		'teams' => array(
			array( 'Bartlett HS', 'Bartlett, Tenn.', '35-4', 'TSSAA Class 4A state champion' ),
			array( 'Paul VI Catholic HS', 'Chantilly, Va.', '33-3', 'WCAC & VISAA Div. I state champion' ),
			array( 'Principia HS', 'St. Louis, Mo.', '29-2', 'MSHSAA Class 3 state champion' ),
			array( 'Wheeler HS', 'Marietta, Ga.', '27-6', 'GHSA Class 7A state champion' ),
			array( 'Archbishop Stepinac HS', 'White Plains, N.Y.', '26-5', 'CHSAA Class AA & "Undisputed" NYC champion' ),
			array( 'Columbus HS', 'Miami, Fla.', '26-6', 'FHSAA Class 7A state champion' ),
			array( 'Calvary Christian HS', 'Fort Lauderdale, Fla.', '24-1', 'FHSAA Class 3A state champion' ),
			array( 'Petersburg HS', 'Petersburg, Va.', '22-4', 'VHSL Class 3 state champion' ),
			array( 'Imhotep Charter', 'Philadelphia, Pa.', '25-7', 'Public League champion, PIAA Class 6A state runner-up' ),
			array( 'Sarasota HS', 'Sarasota, Fla.', '25-7', 'FHSAA Class 7A state runner-up' ),
			array( 'The Villages HS', 'The Villages, Fla.', '24-8', 'FHSAA Class 3A state runner-up' ),
			array( 'Owasso HS', 'Tulsa, Okla.', '24-6', 'OSSAA Class 6A state semifinalist' ),
			array( 'St. John Bosco HS', 'Bellflower, Calif.', '24-10', 'CIF Division I state semifinalist' ),
			array( 'Garfield Heights HS', 'Garfield Heights, Ohio', '18-7', 'OHSAA Division III-Region 9 semifinalist' ),
			array( 'Long Island Lutheran', 'Brookville, N.Y.', '12-12', 'EYBL Scholastic East Division fifth-place' ),
			array( 'Bishop McNamara HS', 'Forestville, Md.', '14-20', 'Maryland Private School semifinalist, WCAC quarterfinalist' ),
		),
	),
	array(
		'label' => 'Signature Series',
		'teams' => array(
			array( 'Prolific Prep', 'Fort Lauderdale, Fla.', '38-4', 'Grind Session World champion' ),
			array( 'CIA-Bella Vista', 'Phoenix, Ariz.', '24-4', 'Chipotle National champion, EYBL Scholastic League champion' ),
			array( 'Montverde Academy', 'Montverde, Fla.', '23-7', 'Chipotle National runner-up, COP Signature Series champion' ),
			array( 'Gillion Academy', 'Springfield, Va.', '20-11', 'Grind Session World quarterfinalist' ),
		),
	),
	array(
		'label' => 'Sunshine Series',
		'teams' => array(
			array( 'St. Thomas Aquinas HS', 'Fort Lauderdale, Fla.', '28-4', 'FHSAA Class 6A state champion' ),
			array( 'Victory Christian Academy', 'Lakeland, Fla.', '25-7', 'FHSAA Class 1A state runner-up' ),
			array( 'Notre Dame HS', 'West Haven, Conn.', '22-4', 'CIAC Div. I state semifinalist, COP Sunshine Series champion' ),
			array( 'Olympia HS', 'Orlando, Fla.', '17-12', 'FHSAA Class 7A-Reg. 2 runner-up' ),
		),
	),
	array(
		'label' => 'Thimlar Tribute',
		'teams' => array(
			array( 'Barron Collier HS', 'Naples, Fla.', '12-14', 'FHSAA Class 4A-Reg. 4 quarterfinalist' ),
			array( 'Bishop Verot HS', 'Fort Myers, Fla.', '11-17', 'FHSAA Class 3A-Reg. 3 quarterfinalist' ),
		),
	),
);

$cop_team_count = 0;
foreach ( $cop_brackets as $b ) {
	$cop_team_count += count( $b['teams'] );
}
?>
<section class="cop-year-hero">
	<div class="cop-year-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-year-hero__title"><?php echo cop_text( 'year25_hero_title', 'How they finished<br /><span>2025</span>' ); ?></h1>
		<p class="cop-year-hero__lede"><?php echo cop_text( 'year25_hero_lede', 'The ' . (int) $cop_team_count . ' programs that made up last year\'s field, and how each one\'s season ended after Fort Myers.' ); ?></p>
		<p class="cop-year-hero__disclaimer"><?php echo cop_text( 'year25_hero_disclaimer', 'These are each team\'s own state-tournament results for the 2024&#8211;25 season, not City of Palms game scores &#8212; the tournament\'s own 2025 game-by-game results aren\'t published anywhere this project has access to.' ); ?></p>
	</div>
</section>

<section class="cop-year">
	<div class="cop-year__container">
		<?php foreach ( $cop_brackets as $bracket ) : ?>
			<div class="cop-year__bracket">
				<?php cop_section_header( array( 'title' => $bracket['label'] ) ); ?>
				<div class="cop-year__teams">
					<?php foreach ( $bracket['teams'] as $t ) :
						list( $name, $city, $record, $note ) = $t;
						?>
						<div class="cop-year__team">
							<div class="cop-year__team-head">
								<span class="cop-year__team-name"><?php echo esc_html( $name ); ?></span>
								<span class="cop-year__team-record"><?php echo esc_html( $record ); ?></span>
							</div>
							<span class="cop-year__team-city"><?php echo esc_html( $city ); ?></span>
							<span class="cop-year__team-note"><?php echo esc_html( $note ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
