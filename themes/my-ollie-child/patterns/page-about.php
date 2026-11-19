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

$cop_number_one_picks = cop_rows( 'picks', array(
	array( 'name' => 'Kwame Brown', 'year' => '2001', 'school' => 'Glynn Academy (Brunswick, Ga.)' ),
	array( 'name' => 'John Wall', 'year' => '2010', 'school' => 'Word of God Christian Academy (Raleigh, N.C.)' ),
	array( 'name' => 'Anthony Bennett', 'year' => '2013', 'school' => 'Findlay Prep (Henderson, Nev.)' ),
	array( 'name' => 'Andrew Wiggins', 'year' => '2014', 'school' => 'Huntington Prep (W.Va.)' ),
	array( 'name' => 'Ben Simmons', 'year' => '2016', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Deandre Ayton', 'year' => '2018', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Cade Cunningham', 'year' => '2021', 'school' => 'Montverde Academy (Fla.)' ),
	array( 'name' => 'Paolo Banchero', 'year' => '2022', 'school' => "Seattle O'Dea (Wash.)" ),
	array( 'name' => 'Cooper Flagg', 'year' => '2026', 'school' => 'Montverde Academy (Fla.)' ),
) );

$cop_champions = cop_rows( 'champions', array(
	array( 'year' => '1973', 'team' => 'Immokalee (Fla.)',                      'record' => '3-0' ),
	array( 'year' => '1974', 'team' => 'Fort Myers (Fla.)',                      'record' => '4-0' ),
	array( 'year' => '1975', 'team' => 'Belle Glade Glades Central (Fla.)',      'record' => '4-0' ),
	array( 'year' => '1976', 'team' => 'Pompano Beach High (Fla.)',              'record' => '4-0' ),
	array( 'year' => '1977', 'team' => 'Pompano Beach High (Fla.)',              'record' => '4-0' ),
	array( 'year' => '1978', 'team' => 'Okeechobee (Fla.)',                      'record' => '3-0' ),
	array( 'year' => '1979', 'team' => 'Fort Myers Cypress Lake (Fla.)',         'record' => '3-0' ),
	array( 'year' => '1980', 'team' => 'Fort Myers Cypress Lake (Fla.)',         'record' => '4-0' ),
	array( 'year' => '1981', 'team' => 'Fort Myers Cypress Lake (Fla.)',         'record' => '4-0' ),
	array( 'year' => '1982', 'team' => 'Fort Myers (Fla.)',                      'record' => '4-0' ),
	array( 'year' => '1983', 'team' => 'Fort Myers Cypress Lake (Fla.)',         'record' => '3-0' ),
	array( 'year' => '1984', 'team' => 'Fort Myers Cypress Lake (Fla.)',         'record' => '4-0' ),
	array( 'year' => '1985', 'team' => 'Fort Myers (Fla.)',                      'record' => '4-0' ),
	array( 'year' => '1986', 'team' => 'Jacksonville Forrest (Fla.)',            'record' => '4-0' ),
	array( 'year' => '1987', 'team' => 'Miami Jackson (Fla.)',                   'record' => '4-0' ),
	array( 'year' => '1988', 'team' => 'Miami Carol City (Fla.)',                'record' => '4-0' ),
	array( 'year' => '1989', 'team' => 'Falls Church Flint Hill (Va.)',          'record' => '4-0' ),
	array( 'year' => '1990', 'team' => 'St. Petersburg Gibbs (Fla.)',            'record' => '4-0' ),
	array( 'year' => '1991', 'team' => 'Miami Senior (Fla.)',                    'record' => '4-0' ),
	array( 'year' => '1992', 'team' => 'Washington Dunbar (D.C.)',               'record' => '4-0' ),
	array( 'year' => '1993', 'team' => 'Los Angeles Crenshaw (Calif.)',          'record' => '4-0' ),
	array( 'year' => '1994', 'team' => 'New Orleans St. Augustine (La.)',        'record' => '4-0' ),
	array( 'year' => '1995', 'team' => 'Compton Dominguez (Calif.)',             'record' => '4-0' ),
	array( 'year' => '1996', 'team' => 'Lexington Catholic (Ky.)',               'record' => '3-0' ),
	array( 'year' => '1996', 'team' => 'Miami Senior (Fla.)',                    'record' => '3-0' ),
	array( 'year' => '1997', 'team' => 'Baton Rouge Parkview Baptist (La.)',     'record' => '4-0' ),
	array( 'year' => '1998', 'team' => 'Georgetown Scott County (Ky.)',          'record' => '4-0' ),
	array( 'year' => '1999', 'team' => 'Louisville Ballard (Ky.)',               'record' => '4-0' ),
	array( 'year' => '2000', 'team' => 'Los Angeles Westchester (Calif.)',       'record' => '5-0' ),
	array( 'year' => '2001', 'team' => 'Los Angeles Westchester (Calif.)',       'record' => '4-0' ),
	array( 'year' => '2002', 'team' => 'Manhattan Rice (N.Y.)',                  'record' => '4-0' ),
	array( 'year' => '2003', 'team' => 'Los Angeles Westchester (Calif.)',       'record' => '5-0' ),
	array( 'year' => '2004', 'team' => 'Niagara Falls (N.Y.)',                   'record' => '4-0' ),
	array( 'year' => '2005', 'team' => 'Nashville Brentwood Academy (Tenn.)',    'record' => '4-0' ),
	array( 'year' => '2006', 'team' => 'Santa Ana Mater Dei (Calif.)',           'record' => '5-0' ),
	array( 'year' => '2007', 'team' => "Newark St. Benedict's (N.J.)",           'record' => '4-0' ),
	array( 'year' => '2008', 'team' => 'Santa Ana Mater Dei (Calif.)',           'record' => '5-0' ),
	array( 'year' => '2009', 'team' => 'Paterson Catholic (N.J.)',               'record' => '4-0' ),
	array( 'year' => '2010', 'team' => 'Elizabeth St. Patrick (N.J.)',           'record' => '3-0' ),
	array( 'year' => '2011', 'team' => 'Plano Prestonwood Christian (Texas)',    'record' => '4-0' ),
	array( 'year' => '2012', 'team' => 'Montverde Academy (Fla.)',               'record' => '4-0' ),
	array( 'year' => '2013', 'team' => 'Montverde Academy (Fla.)',               'record' => '4-0' ),
	array( 'year' => '2014', 'team' => 'Marietta Wheeler (Ga.)',                 'record' => '4-0' ),
	array( 'year' => '2015', 'team' => 'Chino Hills (Calif.)',                   'record' => '4-0' ),
	array( 'year' => '2016', 'team' => 'Montverde Academy (Fla.)',               'record' => '3-0' ),
	array( 'year' => '2017', 'team' => 'Davie University School (Fla.)',         'record' => '4-0' ),
	array( 'year' => '2018', 'team' => 'Powder Springs McEachern (Ga.)',         'record' => '4-0' ),
	array( 'year' => '2019', 'team' => 'Montverde Academy (Fla.)',               'record' => '4-0' ),
	array( 'year' => '2020', 'team' => '',                                       'record' => '' ),
	array( 'year' => '2021', 'team' => 'Montverde Academy (Fla.)',               'record' => '4-0' ),
	array( 'year' => '2022', 'team' => 'Philadelphia Imhotep (Pa.)',             'record' => '4-0' ),
	array( 'year' => '2023', 'team' => 'Montverde Academy (Fla.)',               'record' => '4-0' ),
	array( 'year' => '2024', 'team' => 'Miami Columbus (Fla.)',                  'record' => '4-0' ),
) );

/* NBA alumni — updated November 9, 2026 from client's current player list.
 * Eastern Conference (47 counted) + Western Conference (38 counted + 4 shown
 * from the canceled 2020 Classic, marked with note). Total cards: 89. */
$cop_alumni_east = cop_rows( 'alumni_east', array(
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
) );

$cop_alumni_west = cop_rows( 'alumni_west', array(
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
) );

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

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'about_numbers_eyebrow', 'The record' ), 'title' => cop_text( 'about_numbers_title', 'By the numbers' ) ) ); ?>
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

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'about_picks_eyebrow', 'No. 1 overall' ), 'title' => cop_text( 'about_picks_title', 'Nine top picks' ) ) ); ?>
		<div class="cop-about-picks"
		     data-cop-rows="picks"
		     data-cop-schema='[{"name":"name","label":"Player"},{"name":"year","label":"Draft Year"},{"name":"school","label":"School"}]'>
			<?php foreach ( $cop_number_one_picks as $idx => $p ) : ?>
				<div class="cop-about-pick" data-cop-row-index="<?php echo $idx; ?>">
					<?php echo cop_icon( 'trophy', 16, 'cop-about-pick__icon' ); ?>
					<div class="cop-about-pick__text">
						<span class="cop-about-pick__name"><span data-cop-field="name"><?php echo esc_html( $p['name'] ); ?></span> <span class="cop-about-pick__year" data-cop-field="year"><?php echo esc_html( $p['year'] ); ?></span></span>
						<span class="cop-about-pick__school" data-cop-field="school"><?php echo esc_html( $p['school'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php cop_section_header( array( 'eyebrow' => cop_text( 'about_champs_eyebrow', 'Every champion since 1973' ), 'title' => cop_text( 'about_champs_title', 'The Classic, year by year' ) ) ); ?>
		<div class="cop-about-champs"
		     data-cop-rows="champions"
		     data-cop-schema='[{"name":"year","label":"Year"},{"name":"team","label":"Champion"},{"name":"record","label":"Record"}]'>
			<?php foreach ( $cop_champions as $idx => $c ) :
				$year   = $c['year']   ?? '';
				$team   = $c['team']   ?? '';
				$record = $c['record'] ?? '';
				?>
				<?php if ( $team ) : ?>
					<div class="cop-about-champ" data-cop-row-index="<?php echo $idx; ?>">
						<span class="cop-about-champ__year" data-cop-field="year"><?php echo esc_html( $year ); ?></span>
						<span class="cop-about-champ__team" data-cop-field="team"><?php echo esc_html( $team ); ?></span>
						<span class="cop-about-champ__record" data-cop-field="record"><?php echo esc_html( $record ); ?></span>
					</div>
				<?php else : ?>
					<div class="cop-about-champ cop-about-champ--canceled" data-cop-row-index="<?php echo $idx; ?>">
						<span class="cop-about-champ__year" data-cop-field="year"><?php echo esc_html( $year ); ?></span>
						<span class="cop-about-champ__team" data-cop-field="team">Tournament canceled (COVID-19)</span>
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

		<div class="cop-about-panel" id="alumni" data-tab="alumni" hidden>

			<?php cop_section_header( array( 'eyebrow' => cop_text( 'about_alumni_eyebrow', 'NBA alumni' ), 'title' => cop_text( 'about_alumni_title', 'Where are they now' ) ) ); ?>
			<p class="cop-about-alumni-lede"><?php echo cop_text( 'about_alumni_lede_1', 'As of November 2026, 85 former City of Palms Classic players are on NBA rosters: 47 in the Eastern Conference and 38 in the Western Conference.' ); ?></p>
			<p class="cop-about-alumni-lede"><?php echo cop_text( 'about_alumni_lede_2', 'Each card shows the school that brought them to Fort Myers and where they play now.' ); ?></p>

			<div class="cop-alumni-search">
				<?php echo cop_icon( 'search', 16, 'cop-alumni-search__icon' ); ?>
				<input type="text" class="cop-alumni-search__input" placeholder="Find an alum, school or team" aria-label="Find an alum, school or team" />
			</div>

			<?php
			$cop_alumni_groups = array(
				array( 'key' => 'alumni_east', 'heading' => cop_text( 'about_conf_east_heading', 'Eastern Conference (47)' ), 'players' => $cop_alumni_east ),
				array( 'key' => 'alumni_west', 'heading' => cop_text( 'about_conf_west_heading', 'Western Conference (38)' ), 'players' => $cop_alumni_west ),
			);
			$cop_alumni_schema = '[{"name":"name","label":"Player"},{"name":"then","label":"Then (school)"},{"name":"now","label":"Now (team)"},{"name":"note","label":"Note"}]';
			foreach ( $cop_alumni_groups as $cop_group ) : ?>
				<div class="cop-alumni-conf">
					<h3 class="cop-alumni-conf__heading"><?php echo $cop_group['heading']; // already sanitised by cop_text() ?></h3>
					<div class="cop-alumni-grid"
					     data-cop-rows="<?php echo esc_attr( $cop_group['key'] ); ?>"
					     data-cop-schema="<?php echo esc_attr( $cop_alumni_schema ); ?>">
						<?php foreach ( $cop_group['players'] as $idx => $a ) :
							$search_text = esc_attr( strtolower( $a['name'] . ' ' . $a['then'] . ' ' . $a['now'] ) );
							?>
							<div class="cop-alumni-card" data-search="<?php echo $search_text; ?>" data-cop-row-index="<?php echo $idx; ?>">
								<span class="cop-alumni-card__name" data-cop-field="name"><?php echo esc_html( $a['name'] ); ?></span>
								<div class="cop-alumni-card__row">
									<span class="cop-alumni-card__kicker">Then</span>
									<span class="cop-alumni-card__value" data-cop-field="then"><?php echo esc_html( $a['then'] ); ?></span>
								</div>
								<div class="cop-alumni-card__row">
									<span class="cop-alumni-card__kicker">Now</span>
									<span class="cop-alumni-card__value" data-cop-field="now"><?php echo esc_html( $a['now'] ); ?></span>
								</div>
								<?php if ( $a['note'] ) : ?>
									<span class="cop-alumni-card__note" data-cop-field="note"><?php echo esc_html( $a['note'] ); ?></span>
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

		<div class="cop-about-panel cop-about-panel--records" id="records" data-tab="records" hidden>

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
