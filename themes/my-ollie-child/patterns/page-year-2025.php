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

$cop_teams_schema = '[{"name":"name","label":"School"},{"name":"city","label":"City"},{"name":"record","label":"Record"},{"name":"note","label":"Season result"}]';

$cop_brackets = array(
	array(
		'key'   => 'year25_traditional',
		'label' => cop_text( 'year25_bracket_traditional', 'Traditional Bracket' ),
		'teams' => cop_rows( 'year25_traditional', array(
			array( 'name' => 'Bartlett HS',           'city' => 'Bartlett, Tenn.',        'record' => '35-4',  'note' => 'TSSAA Class 4A state champion' ),
			array( 'name' => 'Paul VI Catholic HS',   'city' => 'Chantilly, Va.',          'record' => '33-3',  'note' => 'WCAC & VISAA Div. I state champion' ),
			array( 'name' => 'Principia HS',           'city' => 'St. Louis, Mo.',          'record' => '29-2',  'note' => 'MSHSAA Class 3 state champion' ),
			array( 'name' => 'Wheeler HS',             'city' => 'Marietta, Ga.',           'record' => '27-6',  'note' => 'GHSA Class 7A state champion' ),
			array( 'name' => 'Archbishop Stepinac HS','city' => 'White Plains, N.Y.',      'record' => '26-5',  'note' => 'CHSAA Class AA & "Undisputed" NYC champion' ),
			array( 'name' => 'Columbus HS',            'city' => 'Miami, Fla.',             'record' => '26-6',  'note' => 'FHSAA Class 7A state champion' ),
			array( 'name' => 'Calvary Christian HS',  'city' => 'Fort Lauderdale, Fla.',   'record' => '24-1',  'note' => 'FHSAA Class 3A state champion' ),
			array( 'name' => 'Petersburg HS',          'city' => 'Petersburg, Va.',         'record' => '22-4',  'note' => 'VHSL Class 3 state champion' ),
			array( 'name' => 'Imhotep Charter',        'city' => 'Philadelphia, Pa.',       'record' => '25-7',  'note' => 'Public League champion, PIAA Class 6A state runner-up' ),
			array( 'name' => 'Sarasota HS',            'city' => 'Sarasota, Fla.',          'record' => '25-7',  'note' => 'FHSAA Class 7A state runner-up' ),
			array( 'name' => 'The Villages HS',        'city' => 'The Villages, Fla.',      'record' => '24-8',  'note' => 'FHSAA Class 3A state runner-up' ),
			array( 'name' => 'Owasso HS',              'city' => 'Tulsa, Okla.',            'record' => '24-6',  'note' => 'OSSAA Class 6A state semifinalist' ),
			array( 'name' => 'St. John Bosco HS',      'city' => 'Bellflower, Calif.',      'record' => '24-10', 'note' => 'CIF Division I state semifinalist' ),
			array( 'name' => 'Garfield Heights HS',    'city' => 'Garfield Heights, Ohio',  'record' => '18-7',  'note' => 'OHSAA Division III-Region 9 semifinalist' ),
			array( 'name' => 'Long Island Lutheran',   'city' => 'Brookville, N.Y.',        'record' => '12-12', 'note' => 'EYBL Scholastic East Division fifth-place' ),
			array( 'name' => 'Bishop McNamara HS',     'city' => 'Forestville, Md.',        'record' => '14-20', 'note' => 'Maryland Private School semifinalist, WCAC quarterfinalist' ),
		) ),
	),
	array(
		'key'   => 'year25_signature',
		'label' => cop_text( 'year25_bracket_signature', 'Signature Series' ),
		'teams' => cop_rows( 'year25_signature', array(
			array( 'name' => 'Prolific Prep',      'city' => 'Fort Lauderdale, Fla.', 'record' => '38-4',  'note' => 'Grind Session World champion' ),
			array( 'name' => 'CIA-Bella Vista',    'city' => 'Phoenix, Ariz.',         'record' => '24-4',  'note' => 'Chipotle National champion, EYBL Scholastic League champion' ),
			array( 'name' => 'Montverde Academy',  'city' => 'Montverde, Fla.',        'record' => '23-7',  'note' => 'Chipotle National runner-up, COP Signature Series champion' ),
			array( 'name' => 'Gillion Academy',    'city' => 'Springfield, Va.',       'record' => '20-11', 'note' => 'Grind Session World quarterfinalist' ),
		) ),
	),
	array(
		'key'   => 'year25_sunshine',
		'label' => cop_text( 'year25_bracket_sunshine', 'Sunshine Series' ),
		'teams' => cop_rows( 'year25_sunshine', array(
			array( 'name' => 'St. Thomas Aquinas HS',    'city' => 'Fort Lauderdale, Fla.', 'record' => '28-4',  'note' => 'FHSAA Class 6A state champion' ),
			array( 'name' => 'Victory Christian Academy','city' => 'Lakeland, Fla.',         'record' => '25-7',  'note' => 'FHSAA Class 1A state runner-up' ),
			array( 'name' => 'Notre Dame HS',             'city' => 'West Haven, Conn.',      'record' => '22-4',  'note' => 'CIAC Div. I state semifinalist, COP Sunshine Series champion' ),
			array( 'name' => 'Olympia HS',                'city' => 'Orlando, Fla.',          'record' => '17-12', 'note' => 'FHSAA Class 7A-Reg. 2 runner-up' ),
		) ),
	),
	array(
		'key'   => 'year25_thimlar',
		'label' => cop_text( 'year25_bracket_thimlar', 'Thimlar Tribute' ),
		'teams' => cop_rows( 'year25_thimlar', array(
			array( 'name' => 'Barron Collier HS', 'city' => 'Naples, Fla.',     'record' => '12-14', 'note' => 'FHSAA Class 4A-Reg. 4 quarterfinalist' ),
			array( 'name' => 'Bishop Verot HS',   'city' => 'Fort Myers, Fla.', 'record' => '11-17', 'note' => 'FHSAA Class 3A-Reg. 3 quarterfinalist' ),
		) ),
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
				<div class="cop-year__teams"
				     data-cop-rows="<?php echo esc_attr( $bracket['key'] ); ?>"
				     data-cop-schema="<?php echo esc_attr( $cop_teams_schema ); ?>">
					<?php foreach ( $bracket['teams'] as $idx => $t ) : ?>
						<div class="cop-year__team" data-cop-row-index="<?php echo $idx; ?>">
							<div class="cop-year__team-head">
								<span class="cop-year__team-name" data-cop-field="name"><?php echo esc_html( $t['name'] ); ?></span>
								<span class="cop-year__team-record" data-cop-field="record"><?php echo esc_html( $t['record'] ); ?></span>
							</div>
							<span class="cop-year__team-city" data-cop-field="city"><?php echo esc_html( $t['city'] ); ?></span>
							<span class="cop-year__team-note" data-cop-field="note"><?php echo esc_html( $t['note'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
