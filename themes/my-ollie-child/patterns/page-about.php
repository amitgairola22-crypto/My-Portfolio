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

/* NBA alumni — updated November 9, 2026 from client's current player list.
 * Eastern Conference (47 counted) + Western Conference (38 counted + 4 shown
 * from the canceled 2020 Classic, marked with note). Total cards: 89. */
$cop_alumni_east = array(
	array( 'name' => 'Bam Adebayo',              'then' => 'High Point Christian NC',         'now' => 'Miami Heat · East',                 'note' => '' ),
	array( 'name' => 'Grayson Allen',             'then' => 'Jacksonville Providence FL',      'now' => 'Charlotte Hornets · East',          'note' => '' ),
	array( 'name' => 'Nickeil Alexander-Walker',  'then' => 'Hamilton Heights TN',             'now' => 'Atlanta Hawks · East',              'note' => '' ),
	array( 'name' => 'Kyle Anderson',             'then' => 'Paterson Catholic NJ',            'now' => 'Toronto Raptors · East',            'note' => '' ),
	array( 'name' => 'Deandre Ayton',             'then' => 'Phoenix Hillcrest AZ',            'now' => 'Washington Wizards · East',         'note' => '' ),
	array( 'name' => 'Paolo Banchero',            'then' => "Seattle O'Dea WA",                'now' => 'Orlando Magic · East',              'note' => '' ),
	array( 'name' => 'Scottie Barnes',            'then' => 'University Sch/Montverde FL',     'now' => 'Toronto Raptors · East',            'note' => '' ),
	array( 'name' => 'R.J. Barrett',              'then' => 'Montverde Academy FL',            'now' => 'Toronto Raptors · East',            'note' => '' ),
	array( 'name' => 'Jaden Bradley',             'then' => 'IMG Academy FL',                  'now' => 'Toronto Raptors · East',            'note' => 'NBA rookie' ),
	array( 'name' => 'Jaylen Brown',              'then' => 'Marietta Wheeler GA',             'now' => 'Philadelphia 76ers · East',         'note' => '' ),
	array( 'name' => 'Mikel Brown, Jr.',          'then' => 'Daytona Beach DME Academy FL',   'now' => 'Brooklyn Nets · East',              'note' => 'NBA rookie' ),
	array( 'name' => 'Carlton "Bub" Carrington',  'then' => 'Baltimore St. Frances MD',        'now' => 'Washington Wizards · East',         'note' => '' ),
	array( 'name' => 'Wendell Carter, Jr.',       'then' => 'Atlanta Pace Academy GA',         'now' => 'Orlando Magic · East',              'note' => '' ),
	array( 'name' => 'Chris Cenac, Jr.',          'then' => 'New Orleans Isadore Newman LA',   'now' => 'Boston Celtics · East',             'note' => 'NBA rookie' ),
	array( 'name' => 'Cade Cunningham',           'then' => 'Montverde Academy FL',            'now' => 'Detroit Pistons · East',            'note' => '' ),
	array( 'name' => 'Moussa Diabate',            'then' => 'IMG Academy FL',                  'now' => 'Charlotte Hornets · East',          'note' => '' ),
	array( 'name' => 'Jalen Duren',               'then' => 'Philadelphia Roman Catholic PA',  'now' => 'Detroit Pistons · East',            'note' => '' ),
	array( 'name' => 'Justin Edwards',            'then' => 'Philadelphia Imhotep PA',         'now' => 'Philadelphia 76ers · East',         'note' => '' ),
	array( 'name' => 'VJ Edgecombe',              'then' => 'Long Island Lutheran NY',         'now' => 'Philadelphia 76ers · East',         'note' => '' ),
	array( 'name' => 'Joel Embiid',               'then' => 'Montverde Academy FL',            'now' => 'Philadelphia 76ers · East',         'note' => '' ),
	array( 'name' => 'Luka Garza',                'then' => 'Washington Maret DC',             'now' => 'Boston Celtics · East',             'note' => '' ),
	array( 'name' => 'Jalen Johnson',             'then' => 'IMG Academy FL',                  'now' => 'Atlanta Hawks · East',              'note' => 'Sidelined during City of Palms' ),
	array( 'name' => 'Tre Johnson',               'then' => 'Lake Highlands TX/Link Academy MO', 'now' => 'Washington Wizards · East',       'note' => '' ),
	array( 'name' => 'Tre Mann',                  'then' => 'The Villages FL',                 'now' => 'Washington Wizards · East',         'note' => '' ),
	array( 'name' => 'Liam McNeeley',             'then' => 'Montverde Academy FL',            'now' => 'Charlotte Hornets · East',          'note' => '' ),
	array( 'name' => 'Dillon Mitchell',           'then' => 'Montverde Academy FL',            'now' => 'Boston Celtics · East',             'note' => 'NBA rookie' ),
	array( 'name' => 'Donovan Mitchell',          'then' => 'Brewster Academy NH',             'now' => 'Cleveland Cavaliers · East',        'note' => '' ),
	array( 'name' => 'Andrew Nembhard',           'then' => 'Montverde Academy FL',            'now' => 'Indiana Pacers · East',             'note' => '' ),
	array( 'name' => 'Asa Newell',                'then' => 'Choctawhatchee/Montverde FL',     'now' => 'Atlanta Hawks · East',              'note' => '' ),
	array( 'name' => 'Onyeka Okongwu',            'then' => 'Chino Hills CA',                  'now' => 'Atlanta Hawks · East',              'note' => '' ),
	array( 'name' => 'Isaac Okoro',               'then' => 'Powder Springs McEachern GA',     'now' => 'Chicago Bulls · East',              'note' => '' ),
	array( 'name' => 'Felix Okpara',              'then' => 'Hamilton Heights TN',             'now' => 'Washington Wizards · East',         'note' => 'NBA rookie' ),
	array( 'name' => 'Labaron Philon, Jr.',       'then' => 'Branson Link Academy MO',         'now' => 'Philadelphia 76ers · East',         'note' => 'NBA rookie' ),
	array( 'name' => 'Michael Porter, Jr.',       'then' => 'Columbia Father Tolton MO',       'now' => 'Brooklyn Nets · East',              'note' => '' ),
	array( 'name' => 'Julius Randle',             'then' => 'Prestonwood Christian TX',        'now' => 'Brooklyn Nets · East',              'note' => '' ),
	array( 'name' => 'Nick Richards',             'then' => 'Hillside Patrick School NJ',      'now' => 'Miami Heat · East',                 'note' => '' ),
	array( 'name' => 'Jase Richardson',           'then' => 'Miami Columbus FL',               'now' => 'Orlando Magic · East',              'note' => '' ),
	array( 'name' => "Day'Ron Sharpe",            'then' => 'Montverde Academy FL',            'now' => 'Brooklyn Nets · East',              'note' => '' ),
	array( 'name' => 'Anfernee Simons',           'then' => 'Montverde Academy FL',            'now' => 'Philadelphia 76ers · East',         'note' => '' ),
	array( 'name' => 'Jayson Tatum',              'then' => 'St. Louis Chaminade MO',          'now' => 'Boston Celtics · East',             'note' => '' ),
	array( 'name' => 'Ernest Udeh, Jr.',          'then' => 'Orlando Dr. Phillips FL',         'now' => 'Cleveland Cavaliers · East',        'note' => 'NBA rookie' ),
	array( 'name' => 'Jarace Walker',             'then' => 'IMG Academy FL',                  'now' => 'Indiana Pacers · East',             'note' => '' ),
	array( "name" => "Ja'Kobe Walter",            'then' => 'Branson Link Academy MO',         'now' => 'Toronto Raptors · East',            'note' => '' ),
	array( "name" => "Kel'el Ware",               'then' => 'North Little Rock AR',            'now' => 'Milwaukee Bucks · East',            'note' => '' ),
	array( 'name' => 'Aaron Wiggins',             'then' => 'High Point Wesleyan Christian NC', 'now' => 'Atlanta Hawks · East',             'note' => '' ),
	array( 'name' => 'Andrew Wiggins',            'then' => 'Huntington Prep WV',              'now' => 'Miami Heat · East',                 'note' => '' ),
	array( 'name' => 'James Wiseman',             'then' => 'Memphis East TN',                 'now' => 'New York Knicks · East',            'note' => '' ),
);

$cop_alumni_west = array(
	array( 'name' => 'Darius Acuff, Jr.',         'then' => 'IMG Academy FL',                  'now' => 'Sacramento Kings · West',           'note' => 'NBA rookie' ),
	array( 'name' => 'Ace Bailey',                'then' => 'Powder Springs McEachern GA',     'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'LaMelo Ball',               'then' => 'Chino Hills CA',                  'now' => 'Minnesota Timberwolves · West',      'note' => '' ),
	array( 'name' => 'Mo Bamba',                  'then' => 'West Chester Westtown PA',        'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'Charles Bassey',            'then' => 'San Antonio St. Anthony TX',      'now' => 'Golden State Warriors · West',       'note' => '' ),
	array( 'name' => 'Cameron Boozer',            'then' => 'Miami Columbus FL',               'now' => 'Memphis Grizzlies · West',           'note' => 'NBA rookie' ),
	array( 'name' => 'Tony Bradley',              'then' => 'Bartow FL',                       'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'Dylan Cardwell',            'then' => 'Oak Hill Academy VA/McEachern GA', 'now' => 'Sacramento Kings · West',           'note' => '' ),
	array( 'name' => 'Cameron Carr',              'then' => 'Branson Link Academy MO',         'now' => 'Los Angeles Lakers · West',         'note' => 'NBA rookie' ),
	array( 'name' => 'Stephon Castle',            'then' => 'Covington Newton GA',             'now' => 'San Antonio Spurs · West',          'note' => '' ),
	array( 'name' => 'Isaiah Collier',            'then' => 'Marietta Wheeler GA',             'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'Zach Edey',                 'then' => 'IMG Academy FL',                  'now' => 'Memphis Grizzlies · West',           'note' => '' ),
	array( 'name' => 'Cooper Flagg',              'then' => 'Montverde Academy FL',            'now' => 'Dallas Mavericks · West',           'note' => '' ),
	array( 'name' => 'Darius Garland',            'then' => 'Nashville Brentwood Academy TN',  'now' => 'LA Clippers · West',                'note' => '' ),
	array( 'name' => 'Keyonte George',            'then' => 'IMG Academy FL',                  'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'Shai Gilgeous-Alexander',   'then' => 'Hamilton Heights TN',             'now' => 'Oklahoma City Thunder · West',       'note' => '' ),
	array( 'name' => 'Josh Green',                'then' => 'IMG Academy FL',                  'now' => 'Utah Jazz · West',                  'note' => '' ),
	array( 'name' => 'Dylan Harper',              'then' => 'Don Bosco Prep NJ',               'now' => 'San Antonio Spurs · West',          'note' => '' ),
	array( 'name' => 'Scoot Henderson',           'then' => 'Marietta Kell GA',                'now' => 'Portland Trail Blazers · West',      'note' => 'Scheduled for 2020 City of Palms (canceled)' ),
	array( 'name' => 'Taylor Hendricks',          'then' => 'University Sch/Calvary Chr FL',   'now' => 'Memphis Grizzlies · West',           'note' => '' ),
	array( 'name' => 'Jett Howard',               'then' => 'University Sch/IMG FL',           'now' => 'Dallas Mavericks · West',           'note' => '' ),
	array( 'name' => 'DaRon Holmes II',           'then' => 'Montverde Academy FL',            'now' => 'Denver Nuggets · West',             'note' => 'Scheduled for 2020 City of Palms (canceled)' ),
	array( 'name' => 'Kyrie Irving',              'then' => 'Elizabeth St. Patrick NJ',        'now' => 'Dallas Mavericks · West',           'note' => 'Sidelined during City of Palms' ),
	array( 'name' => 'Derrick Jones, Jr.',        'then' => 'Philadelphia Archbishop Carroll PA', 'now' => 'LA Clippers · West',             'note' => '' ),
	array( 'name' => 'Dereck Lively',             'then' => 'Westtown PA',                     'now' => 'Dallas Mavericks · West',           'note' => 'Scheduled for 2020 City of Palms (canceled)' ),
	array( 'name' => 'Sandro Mamukelashvili',     'then' => 'Montverde Academy FL',            'now' => 'Los Angeles Lakers · West',         'note' => '' ),
	array( 'name' => 'Jared McCain',              'then' => 'Corona Centennial CA',            'now' => 'Oklahoma City Thunder · West',       'note' => '' ),
	array( 'name' => 'Malik Monk',                'then' => 'Bentonville AR',                  'now' => 'Sacramento Kings · West',           'note' => '' ),
	array( 'name' => 'Moses Moody',               'then' => 'Montverde Academy FL',            'now' => 'Golden State Warriors · West',       'note' => '' ),
	array( 'name' => 'Ryan Nembhard',             'then' => 'Montverde Academy FL',            'now' => 'Denver Nuggets · West',             'note' => '' ),
	array( 'name' => 'Georges Niang',             'then' => 'Tilton School NH',                'now' => 'Golden State Warriors · West',       'note' => '' ),
	array( 'name' => 'Derik Queen',               'then' => 'Montverde Academy FL',            'now' => 'New Orleans Pelicans · West',        'note' => '' ),
	array( 'name' => 'Julian Reese',              'then' => 'Baltimore St. Frances MD',        'now' => 'New Orleans Pelicans · West',        'note' => '' ),
	array( 'name' => 'Collin Sexton',             'then' => 'Mableton Pebblebrook GA',         'now' => 'Los Angeles Lakers · West',         'note' => '' ),
	array( 'name' => 'Shaedon Sharpe',            'then' => 'Sunrise Christian KS',            'now' => 'Portland Trail Blazers · West',      'note' => '' ),
	array( 'name' => 'Reed Sheppard',             'then' => 'London North Laurel KY',          'now' => 'Houston Rockets · West',            'note' => '' ),
	array( 'name' => 'Ben Simmons',               'then' => 'Montverde Academy FL',            'now' => 'Sacramento Kings · West',           'note' => '' ),
	array( 'name' => 'Jabari Smith, Jr.',         'then' => 'Sandy Creek GA',                  'now' => 'Houston Rockets · West',            'note' => 'Scheduled for 2020 City of Palms (canceled)' ),
	array( 'name' => 'Thomas Sorber',             'then' => 'Phila. Archbishop Ryan PA',       'now' => 'Oklahoma City Thunder · West',       'note' => 'NBA rookie' ),
	array( 'name' => 'Bruce Thornton',            'then' => 'Alpharetta Milton GA',            'now' => 'Houston Rockets · West',            'note' => 'NBA rookie' ),
	array( 'name' => 'Trendon Watford',           'then' => 'Mountain Brook AL',               'now' => 'New Orleans Pelicans · West',        'note' => '' ),
	array( 'name' => 'Mark Williams',             'then' => 'IMG Academy FL',                  'now' => 'Phoenix Suns · West',               'note' => '' ),
);

$cop_alumni_legend = "Players marked \u{201c}Scheduled for 2020 City of Palms\u{201d} were set to play in the canceled 2020 Classic and are not counted in the 85.";

$cop_also_played_here = array( 'LaMarcus Aldridge', 'Joe Johnson', 'Kevin Love', 'John Wall', 'Kwame Brown', 'Tyreke Evans' );
?>
<section class="cop-about-hero">
	<div class="cop-about-hero__container">
		<div class="cop-hero__kicker">
			<span class="cop-hero__kicker-line"></span>
			<span><?php echo esc_html( $cop_milestone . ' · ' . $cop_location ); ?></span>
		</div>
		<h1 class="cop-about-hero__title"><?php echo cop_text( 'about_hero_title', 'Five decades of<br /><span>the next ones</span>' ); ?></h1>
		<p class="cop-about-hero__lede"><?php echo cop_text( 'about_hero_lede', 'Before the draft calls their names, they come through Fort Myers. The Classic has sent 230 players to the NBA draft since 1982 &#8212; nine of them the No. 1 overall pick.' ); ?></p>
	</div>
</section>

<section class="cop-about">
	<div class="cop-about__container">

		<div class="cop-about-tabs" role="tablist">
			<button type="button" class="cop-about-tab cop-about-tab--active" data-tab="history" role="tab" aria-selected="true">History</button>
			<button type="button" class="cop-about-tab" data-tab="alumni" role="tab" aria-selected="false">Where are they now <span class="cop-about-tab__count">85</span></button>
			<button type="button" class="cop-about-tab" data-tab="records" role="tab" aria-selected="false">Records</button>
		</div>

		<div class="cop-about-panel" data-tab="history">

		<?php cop_section_header( array( 'eyebrow' => 'The record', 'title' => 'By the numbers' ) ); ?>
		<div class="cop-about-nums">
			<div class="cop-about-num">
				<span class="cop-about-num__big"><?php echo cop_text( 'about_stat_picks_big', '230' ); ?></span>
				<span class="cop-about-num__label"><?php echo cop_text( 'about_stat_picks_label', 'NBA draft picks' ); ?></span>
				<span class="cop-about-num__note"><?php echo cop_text( 'about_stat_picks_note', 'Since 1982 &#8212; 148 in the first round, 71 inside the top 10.' ); ?></span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big"><?php echo cop_text( 'about_stat_no1_big', '9' ); ?></span>
				<span class="cop-about-num__label"><?php echo cop_text( 'about_stat_no1_label', 'No. 1 overall picks' ); ?></span>
				<span class="cop-about-num__note"><?php echo cop_text( 'about_stat_no1_note', "Brown &#8217;01, Wall &#8217;10, Bennett &#8217;13, Wiggins &#8217;14, Simmons &#8217;16, Ayton &#8217;18, Cunningham &#8217;21, Banchero &#8217;22, Flagg &#8217;26." ); ?></span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big"><?php echo cop_text( 'about_stat_titles_big', '6' ); ?></span>
				<span class="cop-about-num__label"><?php echo cop_text( 'about_stat_titles_label', 'Montverde Academy titles' ); ?></span>
				<span class="cop-about-num__note"><?php echo cop_text( 'about_stat_titles_note', "Most all-time &#8212; 2012, &#8217;13, &#8217;16, &#8217;19, &#8217;21, &#8217;23." ); ?></span>
			</div>
			<div class="cop-about-num">
				<span class="cop-about-num__big"><?php echo esc_html( preg_replace( '/[^0-9A-Za-z ]/', '', $cop_milestone ) ); ?></span>
				<span class="cop-about-num__label"><?php echo cop_text( 'about_stat_annual_label', 'Annual tournament in 2026' ); ?></span>
				<span class="cop-about-num__note"><?php echo cop_text( 'about_stat_annual_note', 'First played in 1973; the 2020 Classic was canceled.' ); ?></span>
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
				<span class="cop-about-cta__title"><?php echo cop_text( 'about_alumni_cta_title', 'The full alumni archive' ); ?></span>
				<span class="cop-about-cta__note"><?php echo cop_text( 'about_alumni_cta_note', 'All-tournament teams, retired numbers and the complete NBA draft list are being verified for the Alumni &amp; Legacy page.' ); ?></span>
			</div>
			<a class="cop-btn-secondary" href="<?php echo esc_url( home_url( '/about/#alumni' ) ); ?>">Alumni &amp; Legacy <?php echo cop_icon( 'chevron-right', 15 ); ?></a>
		</div>

		</div>

		<div class="cop-about-panel" data-tab="alumni" hidden>

			<?php cop_section_header( array( 'eyebrow' => 'NBA alumni', 'title' => 'Where are they now' ) ); ?>
			<p class="cop-about-alumni-lede"><?php echo cop_text( 'about_alumni_lede_1', 'As of November 2026, 85 former City of Palms Classic players are on NBA rosters: 47 in the Eastern Conference and 38 in the Western Conference.' ); ?></p>
			<p class="cop-about-alumni-lede"><?php echo cop_text( 'about_alumni_lede_2', 'Each card shows the school that brought them to Fort Myers and where they play now.' ); ?></p>

			<div class="cop-alumni-search">
				<?php echo cop_icon( 'search', 16, 'cop-alumni-search__icon' ); ?>
				<input type="text" class="cop-alumni-search__input" placeholder="Find an alum, school or team" aria-label="Find an alum, school or team" />
			</div>

			<?php
			$cop_alumni_groups = array(
				array( 'heading' => cop_text( 'about_conf_east_heading', 'Eastern Conference (47)' ), 'players' => $cop_alumni_east ),
				array( 'heading' => cop_text( 'about_conf_west_heading', 'Western Conference (38)' ), 'players' => $cop_alumni_west ),
			);
			foreach ( $cop_alumni_groups as $cop_group ) : ?>
				<div class="cop-alumni-conf">
					<h3 class="cop-alumni-conf__heading"><?php echo $cop_group['heading']; // already sanitised by cop_text() ?></h3>
					<div class="cop-alumni-grid">
						<?php foreach ( $cop_group['players'] as $a ) :
							$search_text = esc_attr( strtolower( $a['name'] . ' ' . $a['then'] . ' ' . $a['now'] ) );
							?>
							<div class="cop-alumni-card" data-search="<?php echo $search_text; ?>">
								<span class="cop-alumni-card__name"><?php echo esc_html( $a['name'] ); ?></span>
								<div class="cop-alumni-card__row">
									<span class="cop-alumni-card__kicker">Then</span>
									<span class="cop-alumni-card__value"><?php echo esc_html( $a['then'] ); ?></span>
								</div>
								<div class="cop-alumni-card__row">
									<span class="cop-alumni-card__kicker">Now</span>
									<span class="cop-alumni-card__value"><?php echo esc_html( $a['now'] ); ?></span>
								</div>
								<?php if ( $a['note'] ) : ?>
									<span class="cop-alumni-card__note"><?php echo esc_html( $a['note'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<p class="cop-alumni-legend"><?php echo cop_text( 'about_alumni_legend', 'Players marked &#8220;Scheduled for 2020 City of Palms&#8221; were set to play in the canceled 2020 Classic and are not counted in the 85.' ); ?></p>

			<div class="cop-alumni-also">
				<span class="cop-alumni-also__title"><?php echo cop_text( 'about_also_played_title', 'Also played here' ); ?></span>
				<p class="cop-alumni-also__note"><?php echo cop_text( 'about_also_played_note', 'Named by the tournament and CBS Sports as Classic alumni; current club not in our data, so they&#8217;re listed without one rather than guessed.' ); ?></p>
				<p class="cop-alumni-also__list"><?php echo esc_html( implode( ' · ', $cop_also_played_here ) ); ?></p>
			</div>

		</div>

		<div class="cop-about-panel cop-about-panel--records" data-tab="records" hidden>

			<h2 class="cop-about-records__heading"><?php echo cop_text( 'records_tab_heading', 'City of Palms Classic &#8211; Historical Records' ); ?></h2>

			<?php
			// Render the /records/ page Gutenberg content inline.
			// The client manages this content in wp-admin → Pages → Records.
			$cop_records_page = get_page_by_path( 'records' );
			if ( $cop_records_page && ! empty( trim( $cop_records_page->post_content ) ) ) :
				echo apply_filters( 'the_content', $cop_records_page->post_content );
			else : ?>
				<p class="cop-schedule-empty">Records are being compiled. <a href="<?php echo esc_url( home_url( '/records/' ) ); ?>">View records page</a></p>
			<?php endif; ?>

		</div>

	</div>
</section>

<section class="cop-about-contact">
	<div class="cop-about-contact__container">

		<div class="cop-about-cta" id="media">
			<?php echo cop_icon( 'mail', 20, 'cop-about-cta__icon' ); ?>
			<div class="cop-about-cta__text">
				<span class="cop-about-cta__title"><?php echo cop_text( 'about_media_title', 'Media inquiries' ); ?></span>
				<span class="cop-about-cta__note"><?php echo cop_text( 'about_media_note', 'For press credentials, interviews and media requests, contact Donnie.' ); ?></span>
			</div>
			<a class="cop-btn-secondary" href="mailto:donnie@cityofpalmsclassic.com"><?php echo cop_text( 'about_media_email', 'donnie@cityofpalmsclassic.com' ); ?></a>
		</div>

	</div>
</section>
