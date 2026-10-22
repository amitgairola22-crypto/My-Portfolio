<?php
/**
 * Title: Page — About
 * Slug: cop/page-about
 * Description: The /about/ page body, structurally decompiled from ui_kits/site-desktop/AboutScreen.jsx (hero + "by the numbers" + history). Per [[feedback_no_assumed_content]], the prototype's own COP_ABOUT data object (about-data.js) was NOT used as-is here — it's dated Nov. 4, 2024 (87 NBA players, "52nd annual") and this site is the 53rd annual/2026 edition. Instead:
 * - The "by the numbers" draft figures are the client's real `Client Assets/Donnie Information/2025 city of palms draft history.pdf` — specifically only its own printed summary sentence (230 picks since 1982, 148 first-round, 71 top-10) plus a hand-verified list of the 9 real No. 1 overall picks. The PDF's full 230-row table was deliberately NOT transcribed: its text layer has a confirmed column-misalignment bug (e.g. a blank "ceremonial"/no-name row shifts the Team column down by one for the rest of that block — caught because it put John Wall on "Detroit Pistons" and Anthony Bennett on "New Orleans Pelicans", both wrong). A full, correct alumni roster needs either a cleaned re-export of that PDF or manual row-by-row verification — real work, and it's already the dedicated, CPT-backed scope of page-alumni.html / Phase 7 ("Alumni & Legacy, three honor rolls"), not this page.
 * - The year-by-year champions list is pulled live from the client's real site, https://201a3d20-9a35-448d-a7ec-e110b5d41052.express.conves.io/history/past-winners/ (see [[reference_real_site]]) — 1973 through 2024, including the genuine 2020 cancellation and the one real tie year (1996, two champions).
 * - The prototype's narrative timeline ("Triple-overtime final", "Moves to Christmas week", etc.) was dropped entirely — none of those specific claims could be verified against a real source, so nothing was invented in their place.
 * - "Where are they now" tab added 2026-10-19 (user request, matching a separate design mockup they'd made): a History / Where are they now tab pair, the second tab reusing the prototype's own NBA-alumni card data (window.COP_ABOUT.alumni / alsoPlayedHere, decompiled from handoff/06-standalone/01 Desktop Site.html) verbatim. Per explicit user instruction this data was used as-is despite being dated Nov. 4, 2024 and not independently re-verified against the client's real site — which, checked for comparison, turns out to have a completely different "Where Are They Now?" concept (a 127-row table of CURRENT COLLEGE rosters by conference, not NBA alumni cards). User was shown this discrepancy and explicitly chose the prototype's NBA-card version anyway. Tab switching is plain JS (assets/js/page-about.js), same hidden-attribute pattern as blocks/schedule-table/view.js's day tabs.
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

/* NBA alumni, verbatim from the prototype's own window.COP_ABOUT.alumni —
 * see the file doc comment above for sourcing/accuracy caveats. */
$cop_alumni = array(
	array( 'name' => 'Bam Adebayo', 'school' => 'High Point Christian', 'state' => 'N.C.', 'team' => 'Miami Heat', 'conf' => 'East' ),
	array( 'name' => 'Cole Anthony', 'school' => 'Archbishop Molloy', 'state' => 'N.Y.', 'team' => 'Orlando Magic', 'conf' => 'East' ),
	array( 'name' => 'LaMelo Ball', 'school' => 'Chino Hills', 'state' => 'Calif.', 'team' => 'Charlotte Hornets', 'conf' => 'East', 'roy' => '2020–21' ),
	array( 'name' => 'Lonzo Ball', 'school' => 'Chino Hills', 'state' => 'Calif.', 'team' => 'Chicago Bulls', 'conf' => 'East' ),
	array( 'name' => 'Paolo Banchero', 'school' => "Seattle O'Dea", 'state' => 'Wash.', 'team' => 'Orlando Magic', 'conf' => 'East', 'first' => 'No. 1 pick, 2022', 'roy' => '2022–23' ),
	array( 'name' => 'Scottie Barnes', 'school' => 'University School / Montverde', 'state' => 'Fla.', 'team' => 'Toronto Raptors', 'conf' => 'East' ),
	array( 'name' => 'R.J. Barrett', 'school' => 'Montverde Academy', 'state' => 'Fla.', 'team' => 'Toronto Raptors', 'conf' => 'East' ),
	array( 'name' => 'Malik Beasley', 'school' => 'Alpharetta St. Francis', 'state' => 'Ga.', 'team' => 'Detroit Pistons', 'conf' => 'East' ),
	array( 'name' => 'Jaylen Brown', 'school' => 'Marietta Wheeler', 'state' => 'Ga.', 'team' => 'Boston Celtics', 'conf' => 'East' ),
	array( 'name' => 'Jared Butler', 'school' => 'Riverside Academy', 'state' => 'La.', 'team' => 'Washington Wizards', 'conf' => 'East' ),
);

$cop_also_played_here = array( 'LaMarcus Aldridge', 'Cade Cunningham', 'Joel Embiid', 'Cooper Flagg', 'Shai Gilgeous-Alexander', 'Kyrie Irving', 'Joe Johnson', 'Kevin Love', 'Julius Randle', 'Jayson Tatum', 'John Wall', 'Andrew Wiggins', 'Ben Simmons', 'DeAndre Ayton', 'Kwame Brown', 'Tyreke Evans' );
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

		<div class="cop-about-tabs" role="tablist">
			<button type="button" class="cop-about-tab cop-about-tab--active" data-tab="history" role="tab" aria-selected="true">History</button>
			<button type="button" class="cop-about-tab" data-tab="alumni" role="tab" aria-selected="false">Where are they now <span class="cop-about-tab__count"><?php echo (int) count( $cop_alumni ); ?></span></button>
		</div>

		<div class="cop-about-panel" data-tab="history">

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
				<span class="cop-about-num__big"><?php echo esc_html( preg_replace( '/[^0-9A-Za-z ]/', '', $cop_milestone ) ); ?></span>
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
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/about/#alumni' ) ); ?>">Alumni &amp; Legacy <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>

		</div>

		<div class="cop-about-panel" data-tab="alumni" hidden>

			<?php cop_section_header( array( 'eyebrow' => 'NBA alumni', 'title' => 'Where are they now' ) ); ?>
			<p class="cop-about-alumni-lede">As of Nov. 4, 2024, 87 former Classic players were on NBA rosters — close to one in every five players in the league. Each card shows the school that brought them to Fort Myers and where they play now.</p>

			<div class="cop-alumni-search">
				<?php echo cop_icon( 'search', 16, 'cop-alumni-search__icon' ); ?>
				<input type="text" class="cop-alumni-search__input" placeholder="Find an alum, school or team" aria-label="Find an alum, school or team" />
			</div>

			<div class="cop-alumni-grid">
				<?php foreach ( $cop_alumni as $a ) :
					$search_text = esc_attr( strtolower( $a['name'] . ' ' . $a['school'] . ' ' . $a['team'] ) );
					?>
					<div class="cop-alumni-card" data-search="<?php echo $search_text; ?>">
						<?php if ( ! empty( $a['first'] ) || ! empty( $a['roy'] ) ) : ?>
							<div class="cop-alumni-card__badges">
								<?php if ( ! empty( $a['first'] ) ) : ?><span class="cop-alumni-card__badge"><?php echo esc_html( $a['first'] ); ?></span><?php endif; ?>
								<?php if ( ! empty( $a['roy'] ) ) : ?><span class="cop-alumni-card__badge">ROY <?php echo esc_html( $a['roy'] ); ?></span><?php endif; ?>
							</div>
						<?php endif; ?>
						<span class="cop-alumni-card__name"><?php echo esc_html( $a['name'] ); ?></span>
						<div class="cop-alumni-card__row">
							<span class="cop-alumni-card__kicker">Then</span>
							<span class="cop-alumni-card__value"><?php echo esc_html( $a['school'] . ' (' . $a['state'] . ')' ); ?></span>
						</div>
						<div class="cop-alumni-card__row">
							<span class="cop-alumni-card__kicker">Now</span>
							<span class="cop-alumni-card__value"><?php echo esc_html( $a['team'] . ' · ' . $a['conf'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="cop-alumni-also">
				<span class="cop-alumni-also__title">Also played here</span>
				<p class="cop-alumni-also__note">Named by the tournament and CBS Sports as Classic alumni; current club not in our data, so they're listed without one rather than guessed.</p>
				<p class="cop-alumni-also__list"><?php echo esc_html( implode( ' · ', $cop_also_played_here ) ); ?></p>
			</div>

		</div>

	</div>
</section>

<section class="cop-about-contact">
	<div class="cop-about-contact__container">

		<div class="cop-about-cta" id="media">
			<?php echo cop_icon( 'mail', 20, 'cop-about-cta__icon' ); ?>
			<div class="cop-about-cta__text">
				<span class="cop-about-cta__title">Media inquiries</span>
				<span class="cop-about-cta__note">For press credentials, interviews and media requests, contact Donnie.</span>
			</div>
			<a class="cop-btn-secondary" href="mailto:donnie@cityofpalmsclassic.com">donnie@cityofpalmsclassic.com</a>
		</div>

	</div>
</section>
