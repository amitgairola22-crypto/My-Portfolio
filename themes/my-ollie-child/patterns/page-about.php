<?php
/**
 * Title: Page — About
 * Slug: cop/page-about
 * Description: The /about/ page body, structurally decompiled from ui_kits/site-desktop/AboutScreen.jsx (hero + "by the numbers" + history). Per [[feedback_no_assumed_content]], the prototype's own COP_ABOUT data object (about-data.js) was NOT used as-is here — it's dated Nov. 4, 2024 (87 NBA players, "52nd annual") and this site is the 53rd annual/2026 edition. Instead:
 * - The "by the numbers" draft figures are the client's real `Client Assets/Donnie Information/2025 city of palms draft history.pdf` — specifically only its own printed summary sentence (230 picks since 1982, 148 first-round, 71 top-10) plus a hand-verified list of the 9 real No. 1 overall picks. The PDF's full 230-row table was deliberately NOT transcribed: its text layer has a confirmed column-misalignment bug (e.g. a blank "ceremonial"/no-name row shifts the Team column down by one for the rest of that block — caught because it put John Wall on "Detroit Pistons" and Anthony Bennett on "New Orleans Pelicans", both wrong). A full, correct alumni roster needs either a cleaned re-export of that PDF or manual row-by-row verification — real work, and it's already the dedicated, CPT-backed scope of page-alumni.html / Phase 7 ("Alumni & Legacy, three honor rolls"), not this page.
 * - The year-by-year champions list is pulled live from the client's real site, https://201a3d20-9a35-448d-a7ec-e110b5d41052.express.conves.io/history/past-winners/ (see [[reference_real_site]]) — 1973 through 2024, including the genuine 2020 cancellation and the one real tie year (1996, two champions).
 * - The prototype's narrative timeline ("Triple-overtime final", "Moves to Christmas week", etc.) was dropped entirely — none of those specific claims could be verified against a real source, so nothing was invented in their place.
 * Categories:
 * Viewport Width: 1200
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$cop_milestone  = get_field( 'milestone', 'option' ) ?: '53rd Annual';
$cop_date_label = get_field( 'date_label', 'option' ) ?: 'Dec. 18–23, 2026';
$cop_location   = get_field( 'location_label', 'option' ) ?: 'Fort Myers, Florida';

$cop_number_one_picks = array(
	array( 'name' => 'Kwame Brown', 'year' => '2001', 'school' => 'Glynn Academy (Brunswick, Ga.)' ),
	array( 'name' => 'John Wall', 'year' => '2010', 'school' => 'Word of God Christian Academy (Raleigh, N.C.)' ),
	array( 'name' => 'Anthony Bennett', 'year' => '2013', 'school' => 'Findlay Prep (Henderson, Nev.)' ),
	array( 'name' => 'Andrew Wiggins', 'year' => '2014', 'school' => 'Huntington Prep (W.Va.)' ),
	array( 'name' => 'Ben Simmons', 'year' => '2016', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Deandre Ayton', 'year' => '2018', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Cade Cunningham', 'year' => '2021', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Paolo Banchero', 'year' => '2022', 'school' => "Seattle O'Dea (Wash.)" ),
	array( 'name' => 'Cooper Flagg', 'year' => '2026', 'school' => 'Montverde Academy (Fla.)' ),
);

$cop_champions = array(
	array( '1973', 'Immokalee (Fla.)', '3-0' ),
	array( '1974', 'Fort Myers (Fla.)', '4-0' ),
	array( '1975', 'Belle Glade Glades Central (Fla.)', '4-0' ),
	array( '1976', 'Pompano Beach High (Fla.)', '4-0' ),
	array( '1977', 'Pompano Beach High (Fla.)', '4-0' ),
	array( '1978', 'Okeechobee (Fla.)', '3-0' ),
	array( '1979', 'Fort Myers Cypress Lake (Fla.)', '3-0' ),
	array( '1980', 'Fort Myers Cypress Lake (Fla.)', '4-0' ),
	array( '1981', 'Fort Myers Cypress Lake (Fla.)', '4-0' ),
	array( '1982', 'Fort Myers (Fla.)', '4-0' ),
	array( '1983', 'Fort Myers Cypress Lake (Fla.)', '3-0' ),
	array( '1984', 'Fort Myers Cypress Lake (Fla.)', '4-0' ),
	array( '1985', 'Fort Myers (Fla.)', '4-0' ),
	array( '1986', 'Jacksonville Forrest (Fla.)', '4-0' ),
	array( '1987', 'Miami Jackson (Fla.)', '4-0' ),
	array( '1988', 'Miami Carol City (Fla.)', '4-0' ),
	array( '1989', 'Falls Church Flint Hill (Va.)', '4-0' ),
	array( '1990', 'St. Petersburg Gibbs (Fla.)', '4-0' ),
	array( '1991', 'Miami Senior (Fla.)', '4-0' ),
	array( '1992', 'Washington Dunbar (D.C.)', '4-0' ),
	array( '1993', 'Los Angeles Crenshaw (Calif.)', '4-0' ),
	array( '1994', 'New Orleans St. Augustine (La.)', '4-0' ),
	array( '1995', 'Compton Dominguez (Calif.)', '4-0' ),
	array( '1996', 'Lexington Catholic (Ky.)', '3-0' ),
	array( '1996', 'Miami Senior (Fla.)', '3-0' ),
	array( '1997', 'Baton Rouge Parkview Baptist (La.)', '4-0' ),
	array( '1998', 'Georgetown Scott County (Ky.)', '4-0' ),
	array( '1999', 'Louisville Ballard (Ky.)', '4-0' ),
	array( '2000', 'Los Angeles Westchester (Calif.)', '5-0' ),
	array( '2001', 'Los Angeles Westchester (Calif.)', '4-0' ),
	array( '2002', 'Manhattan Rice (N.Y.)', '4-0' ),
	array( '2003', 'Los Angeles Westchester (Calif.)', '5-0' ),
	array( '2004', 'Niagara Falls (N.Y.)', '4-0' ),
	array( '2005', 'Nashville Brentwood Academy (Tenn.)', '4-0' ),
	array( '2006', 'Santa Ana Mater Dei (Calif.)', '5-0' ),
	array( '2007', "Newark St. Benedict's (N.J.)", '4-0' ),
	array( '2008', 'Santa Ana Mater Dei (Calif.)', '5-0' ),
	array( '2009', 'Paterson Catholic (N.J.)', '4-0' ),
	array( '2010', 'Elizabeth St. Patrick (N.J.)', '3-0' ),
	array( '2011', 'Plano Prestonwood Christian (Texas)', '4-0' ),
	array( '2012', 'Montverde Academy (Fla.)', '4-0' ),
	array( '2013', 'Montverde Academy (Fla.)', '4-0' ),
	array( '2014', 'Marietta Wheeler (Ga.)', '4-0' ),
	array( '2015', 'Chino Hills (Calif.)', '4-0' ),
	array( '2016', 'Montverde Academy (Fla.)', '3-0' ),
	array( '2017', 'Davie University School (Fla.)', '4-0' ),
	array( '2018', 'Powder Springs McEachern (Ga.)', '4-0' ),
	array( '2019', 'Montverde Academy (Fla.)', '4-0' ),
	array( '2020', null, null ),
	array( '2021', 'Montverde Academy (Fla.)', '4-0' ),
	array( '2022', 'Philadelphia Imhotep (Pa.)', '4-0' ),
	array( '2023', 'Montverde Academy (Fla.)', '4-0' ),
	array( '2024', 'Miami Columbus (Fla.)', '4-0' ),
);
?>
<section class="cop-about-hero">
	<div class="cop-about-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-about-hero__title">Five decades of<br /><span>the next ones</span></h1>
		<p class="cop-about-hero__lede">Before the draft calls their names, they come through Fort Myers. The Classic has sent 230 players to the NBA draft since 1982 — nine of them the No. 1 overall pick.</p>
	</div>
</section>

<section class="cop-about">
	<div class="cop-about__container">

		<?php cop_section_header( array( 'eyebrow' => 'The record', 'title' => 'By the numbers' ) ); ?>
		<div class="cop-about-nums">
			<div class="cop-about-num">
				<span class="cop-about-num__big">230</span>
				<span class="cop-about-num__label">NBA draft picks</span>
				<span class="cop-about-num__note">Since 1982 — 148 in the first round, 71 inside the top 10.</span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big">9</span>
				<span class="cop-about-num__label">No. 1 overall picks</span>
				<span class="cop-about-num__note">Brown '01, Wall '10, Bennett '13, Wiggins '14, Simmons '16, Ayton '18, Cunningham '21, Banchero '22, Flagg '26.</span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big">6</span>
				<span class="cop-about-num__label">Montverde Academy titles</span>
				<span class="cop-about-num__note">Most all-time — 2012, '13, '16, '19, '21, '23.</span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big"><?php echo esc_html( preg_replace( '/[^0-9A-Za-z]/', '', $cop_milestone ) ); ?></span>
				<span class="cop-about-num__label">Annual tournament in 2026</span>
				<span class="cop-about-num__note">First played in 1973; the 2020 Classic was canceled.</span>
			</div>
		</div>

		<?php cop_section_header( array( 'eyebrow' => 'No. 1 overall', 'title' => 'Nine top picks' ) ); ?>
		<div class="cop-about-picks">
			<?php foreach ( $cop_number_one_picks as $p ) : ?>
				<div class="cop-about-pick">
					<?php echo cop_icon( 'trophy', 16, 'cop-about-pick__icon' ); ?>
					<div class="cop-about-pick__text">
						<span class="cop-about-pick__name"><?php echo esc_html( $p['name'] ); ?> <span class="cop-about-pick__year"><?php echo esc_html( $p['year'] ); ?></span></span>
						<span class="cop-about-pick__school"><?php echo esc_html( $p['school'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php cop_section_header( array( 'eyebrow' => 'Every champion since 1973', 'title' => 'The Classic, year by year' ) ); ?>
		<div class="cop-about-champs">
			<?php foreach ( $cop_champions as $c ) :
				list( $year, $team, $record ) = $c;
				?>
				<?php if ( $team ) : ?>
					<div class="cop-about-champ">
						<span class="cop-about-champ__year"><?php echo esc_html( $year ); ?></span>
						<span class="cop-about-champ__team"><?php echo esc_html( $team ); ?></span>
						<span class="cop-about-champ__record"><?php echo esc_html( $record ); ?></span>
					</div>
				<?php else : ?>
					<div class="cop-about-champ cop-about-champ--canceled">
						<span class="cop-about-champ__year"><?php echo esc_html( $year ); ?></span>
						<span class="cop-about-champ__team">Tournament canceled (COVID-19)</span>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<div class="cop-about-cta">
			<?php echo cop_icon( 'users', 20, 'cop-about-cta__icon' ); ?>
			<div class="cop-about-cta__text">
				<span class="cop-about-cta__title">The full alumni archive</span>
				<span class="cop-about-cta__note">All-tournament teams, retired numbers and the complete NBA draft list are being verified for the Alumni &amp; Legacy page.</span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/alumni/' ) ); ?>">Alumni &amp; Legacy <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>

	</div>
</section>
