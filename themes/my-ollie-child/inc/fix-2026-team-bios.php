<?php
/**
 * One-time, admin-click-triggered migration: replaces 19 of the 28 seeded
 * 2026 team "At a glance" bios with the literal, complete text from the
 * client's own "2026 team bios SUNDAY UPDATE.pdf" (project root). The
 * original seed (from the decompiled prototype's field-2026.js) had
 * silently condensed these 19 bios — dropping player stat lines, "at
 * [prior school]" attributions, and in several cases entire sentences
 * (e.g. Montverde's "Hometown Hero" sentence, Dynamic Prep's whole
 * Jermaine O'Neal NBA-career paragraph, Calvary Christian's six-player
 * "new arrivals" sentence). The other 9 teams (Bartlett, Carter, Columbus,
 * Fleming Island, Greensboro Day, Providence, Boca Ciega, Coatesville,
 * Bishop Verot) were already verified byte-for-byte exact against the PDF
 * and are left untouched here.
 *
 * Verified against this exact PDF, sentence by sentence, on 2026-10-19.
 * Writes to the live DB, so it waits for a manual admin click rather than
 * auto-running on deploy — same pattern as every earlier content
 * migration in this theme (seed-2026-field.php / fix-2026-teams-games.php
 * / migrate-create-recruits-pages.php / migrate-2026-bracket-fix.php).
 * Self-destructs after a successful run: removes its own require_once
 * line from functions.php and deletes this file.
 *
 * Target text below is plain (straight quotes); it's run through
 * wptexturize() before storing/comparing, matching how every other team's
 * long_bio is actually stored raw (confirmed by inspecting an untouched
 * team directly — raw storage already contains literal &#8217; entities,
 * i.e. the original seed wrote pre-texturized HTML, not plain text).
 * A first version of this migration compared the raw stored value against
 * a plain-quote string and never matched anything on production as a
 * result — this version fixes that by texturizing both sides before
 * comparing.
 *
 * Idempotent: a team is only updated if its current (raw) long_bio
 * doesn't already equal the texturized target — already-correct teams
 * are skipped and logged, never rewritten.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = wp_create_nonce( 'cop_fix_2026_bios' );
	$url   = admin_url( 'admin-post.php?action=cop_fix_2026_bios&_wpnonce=' . $nonce );
	echo '<div class="notice notice-warning"><p><strong>City of Palms:</strong> one-time migration ready — replaces 19 condensed team bios with the literal text from the client\'s 2026 team bios PDF. <a class="button button-primary" href="' . esc_url( $url ) . '">Run migration</a></p></div>';
} );

add_action( 'admin_post_cop_fix_2026_bios', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'cop_fix_2026_bios' ) ) {
		wp_die( 'Not authorized.' );
	}

	$fixes = array(
		'calvary-christian-hs' => "<p>One of Florida's top programs makes its third City of Palms appearance under coach Cilk McSweeney, having finished fifth in both previous trips. The Eagles' fortunes this time will revolve around the most explosive, must-watch point guard in the Class of 2027, 6-0 SR Cayden Daughtry (26.5 ppg, 5.2 apg, 4.5 rpg, 2.7 steals), who went nuclear while driving Calvary Christian to its state-title repeat. He followed that up with a scintillating spring/summer, leading the Nike EYBL circuit in scoring (25.6 ppg), ranking third in assists (6.0 apg) and powering the Florida Rebels to the championship of July's prestigious Peach Jam in Augusta, Ga. Whether Calvary can match or exceed its past City of Palms success depends upon a bevy of new arrivals: 6-1 SR James Nowells (18.3 ppg, 5.4 rpg, 1.8 apg), 6-6 JR Alex Jenkins (18.3 ppg, 6.2 rpg at Pine Crest), 6-10 JR Anthony Goring (SPIRE Academy OH), 6-7 JR Rukai Bethel (5.0 ppg, 7 rpg at Southeastern Prep), 6-4 JR Reggie Hayes (12.6 ppg, 4.4 rpg, 2.4 apg at Port St. Lucie Centennial) and 6-3 JR Lunden Knights (18.6 ppg, 3.4 rpg at Chaminade-Madonna). Calvary played a dual schedule, competing in high school games while also appearing in Atlanta's Overtime Elite league, then obliterated its seven postseason opponents by nearly 34 points per game and smashed The Villages 87-51 in the finale.</p>",
		'img-academy' => "<p>A City of Palms staple, IMG Academy makes its seventh appearance in 11 years (and 11th overall since 2003), but the ultimate prize has eluded the Ascenders, who have one runner-up and three third-place finishes in Fort Myers. That could change in 2026, as first-year head coach Jackson Johnson has quickly assembled an embarrassment of riches in Bradenton after taking the reins from longtime boss Sean McAloon. No fewer than eight players have top-100 national rankings, ranging from 6-6 SR Jordan Page (19.8 ppg, 9.9 rpg at Raleigh Broughton NC) and 6-6 SR Josh Leonard (22.3 ppg, 12.9 rpg, 2.8 steals, 2.5 apg at Florence Wilson SC) to 2028 bigs 6-10 JR Bentley Lusakueno (15.1 ppg, 6.4 rpg, 1.9 blocks at Woodward Academy GA) and returning 7-3 JR Dylan Betts (12.3 ppg, 8.7 on the EYBL summer circuit), or from 6-5 SR Lucai Anderson (21.3 ppg, 4.9 rpg at Lubbock Trinity Christian TX) and 6-5 JR Will Brunson (22.6 ppg, 8.4 rpg, 3.5 apg at Rutgers Prep NJ) to Australian breakout star 7-2 JR Yahya Basaran (15.7 ppg, 10.7 rpg, earning MVP honors at the 18U Asia Cup) who has burst onto the international scene in recent months from the NBA Global Academy/Centre of Excellence. Another newcomer is 6-5 SR Abdul-Malik Olajuwon (21.7 ppg, 7.1 rpg, 3.0 apg at Fort Bend Clements TX), the son of Hall of Famer Hakeem Olajuwon.</p>",
		'la-lumiere-school' => "<p>Coach Patrick Holmes' EYBL Scholastic League power makes its second City of Palms appearance in three years – and its third overall since 2014. Returning 6-3 SR Devin Cleveland (9.5 ppg, 2.0 apg while shooting 47 percent from 3-point range against elite competition) will join forces with Indiana commit 6-4 SR Chase Branham (21.5 ppg, 3.6 rpg, 3.1 apg, 2.2 steals at Logan-Rogersville MO) and 6-2 SR Joshua Tyson (16.3 ppg, 3.8 apg, 3.7 rpg, 2 steals at Lakota West OH, on 63 percent shooting) to form one of the nation's most dangerous backcourts. Branham guided Logan-Rogersville (29-3) to its first Missouri state championship since 1982. Other new arrivals include 6-5 SR Kingston Thomas (14.6 ppg, 5.7 rpg at East Lansing MI), University of San Diego commit 6-9 SR Jeffrey Hassan (15.2 ppg, 11.4 rpg, 4.8 blocks at Maple Park Kaneland IL) and Australian import 6-11 SR Alex Mabbott and 6-4 SR Connor Brown (21.5 ppg, 12.7 rpg, 2.0 blocks at North Farmington MI), as well as two French prospects that include 6-7 JR Mathias Fabien. La Lumiere's debut game at the City of Palms was a 61-46 win over Austria's DC Timberwolves in the 2014 Signature Series.</p>",
		'lehigh-senior-hs' => "<p>The \"local school\" honored with an invitation to this year's 16-team Traditional Bracket, head coach B.J. Edwards' team will have its hands full in one of the deepest City of Palms fields in recent memory. But the Lightning does feature a pair of possible Div. I-level recruits in 5-11 JR Deo Downs (14.6 ppg, 4.9 apg, 4.2 rpg, 3.1 steals) and 6-8 SR Timothy Thurman (13.8 ppg, 9.4 rpg, 3.5 blocks). Downs exploded for a season-high 26 points in a resounding 72-45 blowout of Sarasota Riverview in the Class 7A-District 12 playoffs; Thurman has emerged as one of SW Florida's top shot blockers, and had a 12/15 double-double in a win over Gateway Charter. Other contributors include 6-5 SR Malachii Russ (10.3 ppg, 6.3 rpg) and 6-1 SR David Swanson (4.3 ppg, 3.2 rpg). Edwards (80-30 in four years at Lehigh) is a certified local legend who starred for the Lightning from 2010-14, leaving as his school's all-time leading scorer and earning Florida 6A Player of the Year honors.</p>",
		'millennium-hs' => "<p>There are high expectations in the Valley of the Sun, as coach Rich Thornton's squad was tabbed in April as MaxPreps' \"Way-Too-Early\" No. 1 team (excluding academies) in the nation. McDonald's All-American Cameron Holmes has left the building, but the other four starters are all returning – five-star prospect 6-4 SR Adan Diggs (22.5 ppg, 8 rpg, 4.0 apg, 3.0 steals), 6-7 JR Trey McKinney, 6-1 SR Adrian Higuera and 6-6 SR D.J. Spencer. Diggs' MVP performance powered Millennium to the Iolani Classic championship in December and he erupted for 33 points in the Tigers' heart-wrenching 66-64 loss to St. Mary's in the Open Division semifinals. McKinney dropped 23 points in a 61-43 win over Christ The King (N.Y.) in the HoopHall Classic.</p>",
		'montverde-academy' => "<p>The nation's most decorated program during the past decade-and-a-half turned the page when six-time WCAC Coach of the Year Steve Turner arrived last season, but the results were the same – a massive conquest of Prolific Prep to win the City of Palms Signature Series, a first-place regular season finish in the EYBL Scholastic League's East Division and a runner-up finish in the season-ending Chipotle Nationals. Long established as a \"team builder,\" Turner has carefully assembled a new group around decorated returning guards 6-3 SR Oneal Delancy (13.9 ppg, 3.9 rpg, 1.4 apg) and 5-9 SR Javion Tyndale (6.9 ppg, 4.1 apg), headlined by Canada's top-ranked recruit, 6-7 JR Isaiah \"Hollywood\" Hamilton (21.2 ppg, 6.2 rpg, 3 steals at Toronto Crestwood ON), 6-6 JR Xavier Skipworth (Potomac Bullis MD) and promising 6-10 JR Joel Patrick (5.5 ppg, 8.2 rpg, 2.9 blocks at St. Joseph-Metuchen NJ). Delancy, a Houston pledge, is a two-time winner of the COP's \"Hometown Hero\" award, given to the player who writes the best essay in the souvenir program. Turner guided Gonzaga (Washington, D.C.) to a 525-182 record and eight national Fab 50 rankings over 21 seasons; his Eagles are a record 41-6 in their 14 previous appearances with six Traditional titles and one Signature crown, including a 20-game winning streak that was ended by Miami Columbus 59-57 in the 2024 final.</p>",
		'riviera-prep' => "<p>The previously low-profile South Miami school has exploded into a national contender under the tutelage of head coach Anthony Shahbaz, winning three consecutive state championships from 2023-25. Now, Riviera Prep makes its debut in the Traditional Bracket (the Bulldogs were 1-1 in the 2023 Sunshine Series). The current group includes 6-9 SR Jeremy Jenkins, who returns from a year in the Atlanta-based Overtime Elite program and was the team's leading scorer during the third state-title run, and Wake Forest recruit 6-4 SR Quincy Douby (17.2 ppg, 4.6 rpg, 3.6 apg). There are other high-profile newcomers, headlined by three-level scorer 6-1 SR C.J. Westbrook (23.6 ppg, 2.7 rpg, 2.4 apg at St. Thomas Aquinas) and 6-5 SR Anthony Walcott (14.1 ppg, 6.8 rpg at Pines Charter), both state champions last year, along with a collection of yet-to-be-revealed international prospects.</p>",
		'st-frances-academy' => "<p>One of the Northeast's proudest programs, \"Chase Street\" makes its fourth City of Palms appearance, but its first in the 16-team Traditional Bracket since 2009, fresh off winning its 12th Baltimore Catholic League (BCL) championship. The undisputed leader of Coach Nick Myles' latest group will be 6-1 SR Terence Jones III (17 ppg), who scored 19 points in the 67-55 BCL title-game win over Our Lady of Mount Carmel at Reitz Arena and had a season-high 25 in 66-60 victory against Calvin Coolidge in the Capital City National Showcase, which also marked Myles' 400th win. But there are some intriguing transfer arrivals in 6-8 JR Dazmir Giles (7.6 ppg, 6.2 rpg, 2.7 steals at Baltimore Overlea), point guard SR Camontae Griffin, Jr. (4.0 ppg, 2.8 rpg, 3.3 apg at Gillion Academy) – who is back in Baltimore after playing in last year's City of Palms – and Jerrell Hurt (Richmond Henrico VA).</p>",
		'sarasota-hs' => "<p>Sarasota's original public high school has compiled a 98-19 record during coach B.J. Ivey's four seasons and nearly ended Miami Columbus' dynasty in a 53-50 loss in the 7A final at UNF – the Sailors' first title-game appearance in the 104-year history of the FHSAA playoffs. Ivey returns most of that group, led by Illinois State commit 6-0 SR Johnny Lackaff (23.4 ppg, 3.8 rpg, 3.1 apg), 6-3 SR Isaiah Jenkins (8.0 ppg, 4.5 rpg, 2.8 apg) and 6-5 JR Greg Dauer (9.3 ppg, 3.5 rpg). Lackaff returned from a nine-game absence in January and promptly dropped 35 points against rival Booker, then torched Columbus for 27 (including five 3-pointers) in the state-title game. An X-factor will be the maturation of 6-6 SOPH Liam Lackaff (4.1 ppg, 2.2 rpg). Ivey's teams at Riverview were 173-53 and won six district titles from 2010-19, falling to Coral Springs 61-57 in the Class 8A state-title game in 2016.</p>",
		'thomas-jefferson-hs' => "<p>Long-time City of Palms fans still rave about the fight that Lawrence \"Bud\" Pollard's squad displayed in its 91-90 loss to eventual national champion Chino Hills (Calif.) in a 2015 first-round game, and this team is built from the same mold, with athletic guards and suffocating defensive pressure. They might not be household names, but new arrival 6-2 SR Dylan Hickman (18.1 ppg at Uniondale), 6-0 SR Kenneth Moore (9.6 ppg, 4.4 rpg) and 5-10 SR Paris Roots (7.5 ppg), along with transfers 6-2 SR Justin Rodriguez (Carnarsie) and 6-1 SOPH Ed Cota, Jr. (9.2 ppg, 4.3 apg at Charlotte Olympic NC), will all play prominent roles. Hickman was named MVP as Jefferson beat Eagle Academy-Bronx to win the month-long (August) Smartball tournament in Harlem. Up front, the Wave will rely upon breakout sleeper 6-6 JR Zion Austin and 6-5 JR Kamari Johnson. Jefferson went on in 2015-16 to celebrate its first PSAL title in 62 years, beating Lincoln 90-61 at Madison Square Garden, and won again in 2025 before bowing to Eagle-Bronx in last season's semifinals.</p>",
		'dynamic-prep' => "<p>Dynamic Prep is probably best-known for its fifth-year sideline boss, Jermaine O'Neal, who averaged 13.2 points and 7.2 rebounds for seven teams during an 18-year NBA career. But as the academy's founder and head coach, he has kept his team in the national-title conversation. Dynamic's expected showpiece, consensus No. 1 recruit Marcus Spears, Jr., reclassified and is off to the University of Texas, allowing a solid recruiting class to take center stage – five-star 2028 transfers 6-8 JR Benjamin Berrouet (20.5 ppg, 12.7 rpg at McKinney Boyd TX), Overtime Elite arrivals 6-6 JR Blaze Johnson and Arizona State-bound 6-7 SR Howard Williams, and Maryland commit 6-3 SR Payton Jones (20.1 ppg, 5.1 rpg, 3 apg, 2.3 steals at Beaumont United TX). Berrouet powered Latvia to its first-ever FIBA U16 EuroBasket championship, averaging 23.5 points and 15 rebounds, the tournament's most efficient numbers since 2006 (Ricky Rubio). O'Neal, the 17th overall pick in the 1996 NBA Draft as a prep-to-pro out of Columbia Eau Claire (S.C.), blossomed into a six-time All-Star and the NBA's Most Improved Player in 2001-02. Two years later, he finished third in the MVP voting and averaged a career-high 24.3 points the following season.</p>",
		'prolific-prep' => "<p>Whether spending his winters in Florida (last year's new home) or Napa Valley, head coach Ryan Bernardi produces the same results – having won Grind Session World Championships in all four of his seasons in charge. This year's Crew will be among the favorites to make it five after a return trip to Fort Myers for the most star-studded COP Signature Series ever. A historic rim-protecting unit will pair bouncy SIAA Regional tournament MVP 6-11 SR Lewis Uvwo (11.0 ppg, 9.4 rpg and a staggering 6.0 blocks per game at the prestigious Nike EYBL Peach Jam in July) with transfer 7-0 JR Bamba Touray (IMG Academy), while crafty left-hander 6-4 SR Nasir Anderson (13 ppg, 8 apg, 5 rpg, 4 steals) returns to play an even more prominent role. There is an array of other high-major options at Bernardi's disposal, including well-traveled transfer 6-7 SR Malachi Jordan (17.3 ppg for Dream City Christian in EYBL Scholastic play), 6-1 JR Machai White (13.5 ppg, 2.8 apg, 2.8 rpg for Brewster Academy in EYBL Scholastic), 6-5 SR Braxton Keathley (33.2 ppg, 9.0 rpg, 4.7 apg at Martin County KY) and returning 6-7 SOPH Draydne McDaniel.</p>",
		'southeastern-prep' => "<p>SEPA burst into prominence a year ago after hiring David Peavy (172-31 and four state titles in six seasons at Duncanville, Texas) as its head coach, and now eyes even higher goals, powered by 6-3 SR Beckham Black (16.4 ppg, 9.6 apg, 5.4 rpg), the brother of Orlando Magic guard Anthony Black, and 6-10 SR C.J. Rosser (16.7 ppg, 6.7 rpg), who are both consensus national top-3 seniors. The Falcons juggled lineups throughout much of the season, but still scored wins over Montverde Academy, IMG Academy and Riviera Prep, before putting together a 15-game winning streak that ended only with a 68-63 loss to Prolific Prep – despite Black's 16 points and 11 rebounds – in the Grind Session World Championship final at the Owensboro (Ky.) Sportscenter. Another highly regarded prospect is 6-5 SR Marri Wesley.</p>",
		'spire-academy' => "<p>Hall of Fame coach Kevin Boyle (902-171 overall), entering his second season at SPIRE after relocating from Montverde Academy, makes his record 21st appearance at the City of Palms Classic – and, as you'd assume, he has assembled a talented roster that includes three top-15 seniors and a top-5 sophomore. The main attractions are 6-5 SR King Gibson (15.0 ppg, 3.7 apg, 3.4 rpg in EYBL Scholastic League play), who followed his coach to Ohio a year ago, along with transfers 6-8 SR Moussa Kamissoko (12.2 ppg, 6.3 rpg, 2.5 apg in EYBL Scholastic at Long Island Lutheran), 5-11 SR Micah Gordon (24.7 ppg, 5.3 rpg, 5.1 apg, 2.9 steals at Plainfield NJ) and 6-10 SOPH Miguel Sousa, who played two years for Valencia BC, one of the top professional basketball clubs in Spain's Liga ACB. Depth abounds, led by Houston verbal 6-1 SR Darrell Davis and 6-9 SR Charles Chienggan Pur, as well as imports 6-5 JR Marceles Duncan (16.5 ppg, 6.0 rpg at Aurora Rangeview CO) and 6-4 SOPH David Johnson (Oak Hill Academy). Boyle (363-34 in 14 years at Montverde, with seven Chipotle Nationals and BallisLife FAB 50 crowns) is an unprecedented 59-14 at the City of Palms and is 7-7 in COP championship games (6-2 with the Eagles). He did not claim the first-place trophy, though, until his 10th trip to Fort Myers with Elizabeth St. Patrick (N.J.), in 2010.</p>",
		'eagles-landing-christian-acad' => "<p>The nation's No. 1-ranked player in his class, 6-7 SR A.J. Williams (31.8 ppg, 12.7 rpg, 5.4 blocks), was a dominating force from beginning to end last winter, from a 34-point, 15-rebound effort in the season opener to a 53/18 line in ELCA's 90-76 victory over Union Grove in the 4A-Region 2 championship game. He has since reclassified to become the nation's No. 5 senior – and head coach Loyd Andretti loaded up with offseason reinforcements, notably 6-9 JR Peter Julius (15 ppg, 11 rpg at Mt. Bethel Christian) and 6-3 JR Culen Browne (28 ppg at The Wilson Academy). Another big man, N.C. State recruit 6-11 SR Jamil Robinson, made the move from Dutchtown to ELCA a year ago, but was sidelined by a broken foot.</p>",
		'madison-ridgeland-academy' => "<p>MRA begins a new era under first-year head coach Harper Hudnall, after the retirement of Richard Duease, who spent 44 years at the school and is the nation's all-time, third-winningest coach (1,293-452). Of course, the Patriots' showpiece remains 6-9 JR Erick Dampier, Jr. (15.9 ppg, 13.1 rpg, 2.7 apg, 2.7 blocks), whose combination of power and finesse make him one of America's most coveted prospects. He is the son of former 16-year NBA veteran Erick Dampier. Other contributors include three-year starter 6-2 SR Jack Dalton (9.2 ppg, 4.1 rpg) and reliable guard 6-2 JR Caeden Harvey (10.3 ppg, 2.6 apg, 53-percent shooter). Madison-Ridgeland closed with 19 consecutive wins after suffering both of its losses during a four-day span in late December, beating Jackson Academy 65-53 in the MAIS title game behind Dampier's 25 points, 12 boards and eight blocks.</p>",
		'aubrey-rogers-hs' => "<p>The fourth-year public school was the first to open its doors in Collier County in 19 years, and makes it City of Palms debut under head coach Anthony Bonner, who played six seasons in the NBA after becoming Saint Louis University's all-time leading scorer and leading legendary Vashon High to two of its 16 state championships since 1971. His son, transfer 6-8 SR Brock Bass-Bonner (20.1 ppg, 9.4 rpg in 14 games at Naples First Baptist), is SW Florida's top recruit and one of ESPN.com's top 144 seniors nationally, and will receive support from 6-9 Dean Carnevale (0.9 ppg, 1.9 rpg at Oasis).</p>",
		'cape-coral-hs' => "<p>Coach Charley Cipriani's squad made an unexpected City of Palms appearance last December, stepping in on less than a week's notice to play Owasso (Okla.) in a Challenge Round game on the tournament's final day. Now, the Seahawks are the opening act, led by returning 6-3 JR Jiovanni Legros (11.6 ppg, 5.3 rpg, 2.4 apg) and transfer 6-4 SOPH Jayden Labbe (7.8 ppg, 5.4 rpg at Oasis). Cape Coral is 12-18 in 12 City of Palms Classics, but hadn't played a tournament game in 20 years until last season.</p>",
		'palmetto-ridge-hs' => "<p>One of Collier County's easternmost public high schools has quietly built a solid program under its sixth-year head coach, John Solak (94-40 with three district titles at Ridge, 32-46 in three seasons at Cypress Lake). This year's Bears, while still very young, will rely heavily upon returning starter 6-2 JR Eugene McCray (13.0 ppg, 4.3 rpg, 3.5 apg), along with impact arrivals 5-10 SOPH Corban Copeland (15.9 ppg, 4.1 rpg, 3.4 apg for 1A regional finalist Donohue Catholic) and his younger brother, 5-7 FRESH Blaise Copeland (6.0 ppg, 1.5 apg at Donohue).</p>",
	);

	$log = array();

	foreach ( $fixes as $slug => $target_plain ) {
		$team = get_page_by_path( $slug, OBJECT, 'cop_team' );
		if ( ! $team ) {
			$log[] = "$slug: TEAM NOT FOUND, skipped";
			continue;
		}
		$target  = wptexturize( $target_plain );
		$current = get_field( 'long_bio', $team->ID, false );
		if ( $current === $target ) {
			$log[] = "{$team->post_title}: already correct, skipped";
		} else {
			update_field( 'long_bio', $target, $team->ID );
			$log[] = "{$team->post_title}: bio replaced with literal PDF text (was " . strlen( $current ) . " chars, now " . strlen( $target ) . ")";
		}
	}

	// Self-destruct: drop the require_once line from functions.php, delete this file.
	$functions_file = get_stylesheet_directory() . '/functions.php';
	$contents       = file_get_contents( $functions_file );
	$needle         = "require_once get_stylesheet_directory() . '/inc/fix-2026-team-bios.php';";
	if ( false !== strpos( $contents, $needle ) ) {
		$contents = str_replace( "\n" . $needle, '', $contents );
		$contents = str_replace( $needle, '', $contents );
		file_put_contents( $functions_file, $contents );
		$log[] = 'Removed require_once from functions.php.';
	}
	$self = __FILE__;
	register_shutdown_function( function () use ( $self ) {
		@unlink( $self );
	} );

	wp_die(
		'<h1>City of Palms team bio fix complete</h1><ul style="margin-left:20px;list-style:disc;">'
			. implode( '', array_map( function ( $line ) {
				return '<li>' . esc_html( $line ) . '</li>';
			}, $log ) )
			. '</ul><p><a href="' . esc_url( admin_url() ) . '" class="button button-primary">Return to dashboard</a></p>',
		'Migration complete',
		array( 'response' => 200 )
	);
} );
