<?php
/**
 * ONE-TIME production repair: the previous migration
 * (inc/seed-2026-field.php) ran against Convesio before the 28 Classic
 * teams existed there (they only ever lived in the local XAMPP database —
 * see project memory). Result: 0 of 28 teams were created, 14 of the 38
 * games got created with empty home_team/away_team and title "? vs ?",
 * and 5 Premiere teams that should have reused a Classic team record got
 * created as standalone duplicates instead.
 *
 * This script creates the 28 teams (full data below, pulled from the local
 * XAMPP DB where Phase 2's real seed lives — title, city, record,
 * nickname, note, coach, long bio, top_players repeater, series+year
 * taxonomy), repairs the 14 broken games by setting their home_team/
 * away_team now that the teams exist, and merges the 5 duplicate Premiere
 * teams into the real Classic team records (repoints their
 * cop_premiere_game references, then trashes the duplicate).
 *
 * Same safety pattern as before: does nothing until an admin deliberately
 * clicks "Run" (writes to the live DB), guarded against double-run, prints
 * its own report, then deletes itself + its require_once line.
 */

defined( 'ABSPATH' ) || exit;

$cop_full_teams = array(
	array(
		'post_name'=>base64_decode('YmFydGxldHQtaHM='),
		'post_title'=>base64_decode('QmFydGxldHQgSFM='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('QmFydGxldHQ='),
		'nickname'=>base64_decode('UGFudGhlcnM='),
		'city'=>base64_decode('QmFydGxldHQsIFRlbm4u'),
		'record'=>base64_decode('MzXigJM0'),
		'note'=>base64_decode('VFNTQUEgQ2xhc3MgNEEgc3RhdGUgY2hhbXBpb24='),
		'is_local'=>false,
		'coach_name'=>base64_decode('RGlvbiBSZWFs'),
		'long_bio'=>base64_decode('PHA+T25lIG9mIHRoZSBWb2x1bnRlZXIgU3RhdGUmIzgyMTc7cyBwcm91ZGVzdCBwcm9ncmFtcyB1bmRlciAxMnRoLXllYXIgaGVhZCBjb2FjaCBEaW9uIFJlYWwgKDQ3Ny0xNTUgaW4gMjIgeWVhcnMgb3ZlcmFsbCBhdCBzaXggaGlnaCBzY2hvb2xzIGluIFRlbm5lc3NlZSwgQXJrYW5zYXMgYW5kIElsbGlub2lzKSByZXR1cm5zIHRvIEZvcnQgTXllcnMsIGFmdGVyIHR1cm5pbmcgbGFzdCB5ZWFyJiM4MjE3O3MgZm91cnRoLXBsYWNlIENpdHkgb2YgUGFsbXMgZmluaXNoIGludG8gQmFydGxldHQmIzgyMTc7cyBmaXJzdCBzdGF0ZSBjaGFtcGlvbnNoaXAgaW4gMjUgeWVhcnMuIEEgeW91bmcgbnVjbGV1cyByZXR1cm5zIGludGFjdCDigJMgc3RhdGUgdG91cm5hbWVudCBNVlAgNi03IFNSIER5bGFuIEpvbmVzICgxNi4xIHBwZywgNC4zIHJwZyksIDYtMCBKUiBCcmF5bG9uIFdpbGxpYW1zICgxNC4wIHBwZywgMy42IHJwZywgMy40IGFwZykgYW5kIDYtNiBKUiBELkouIE9rb3RoICgxMy4zIHBwZywgNS4xIHJwZykg4oCTIGFuZCBpcyBqb2luZWQgYnkgaGlnaGx5IHRvdXRlZCB0cmFuc2ZlciA2LTYgU1IgQW50b25pbyBNY0dhdWdoZXkgKFN0LiBHZW9yZ2UmIzgyMTc7cyBQcmVwKS4gVGhlIFBhbnRoZXJzIGFyZSAyNzctNjMgaW4gUmVhbCYjODIxNztzIHBhc3QgbmluZSBzZWFzb25zIHdpdGggdGhyZWUgRmluYWwgRm91ciBhcHBlYXJhbmNlcywgYW5kIGVuZGVkIGxhc3Qgc2Vhc29uIG9uIGFuIDE4LWdhbWUgd2lubmluZyBzdHJlYWssIGluY2x1ZGluZyB2aWN0b3JpZXMgb3ZlciBCcmVudHdvb2QgNjUtNTYsIEtub3h2aWxsZSBCZWFyZGVuIDcxLTYxIGFuZCBXYWxrZXIgVmFsbGV5IDY5LTQ3IGF0IHRoZSBDbGFzcyA0QSBGaW5hbHMgaW4gTXVyZnJlZXNib3JvLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('RHlsYW4gSm9uZXM='),'player_meta'=>base64_decode('Ni03IFNS'),'player_note'=>base64_decode('RVNQTi0zNSwgMjQ3U3BvcnRzLTQw')),array('player_name'=>base64_decode('RC5KLiBPa290aA=='),'player_meta'=>base64_decode('Ni02IEpS'),'player_note'=>base64_decode('RVNQTi0zMSwgMjQ3U3BvcnRzLTIy')),array('player_name'=>base64_decode('QnJheWxvbiBXaWxsaWFtcw=='),'player_meta'=>base64_decode('Ni0wIEpS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('QW50b25pbyBNY0dhdWdoZXk='),'player_meta'=>base64_decode('Ni02IFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('Y2FsdmFyeS1jaHJpc3RpYW4taHM='),
		'post_title'=>base64_decode('Q2FsdmFyeSBDaHJpc3RpYW4gSFM='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('Q2FsdmFyeQ=='),
		'nickname'=>base64_decode('RWFnbGVz'),
		'city'=>base64_decode('Rm9ydCBMYXVkZXJkYWxlLCBGbGEu'),
		'record'=>base64_decode('MjTigJMx'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgM0Egc3RhdGUgY2hhbXBpb24='),
		'is_local'=>false,
		'coach_name'=>base64_decode('Q2lsayBNY1N3ZWVuZXk='),
		'long_bio'=>base64_decode('PHA+T25lIG9mIEZsb3JpZGEmIzgyMTc7cyB0b3AgcHJvZ3JhbXMgbWFrZXMgaXRzIHRoaXJkIENpdHkgb2YgUGFsbXMgYXBwZWFyYW5jZSB1bmRlciBjb2FjaCBDaWxrIE1jU3dlZW5leSwgaGF2aW5nIGZpbmlzaGVkIGZpZnRoIGluIGJvdGggcHJldmlvdXMgdHJpcHMuIFRoZSBFYWdsZXMmIzgyMTc7IGZvcnR1bmVzIHRoaXMgdGltZSB3aWxsIHJldm9sdmUgYXJvdW5kIHRoZSBtb3N0IGV4cGxvc2l2ZSwgbXVzdC13YXRjaCBwb2ludCBndWFyZCBpbiB0aGUgQ2xhc3Mgb2YgMjAyNywgNi0wIFNSIENheWRlbiBEYXVnaHRyeSAoMjYuNSBwcGcsIDUuMiBhcGcsIDQuNSBycGcsIDIuNyBzdGVhbHMpLCB3aG8gd2VudCBudWNsZWFyIHdoaWxlIGRyaXZpbmcgQ2FsdmFyeSBDaHJpc3RpYW4gdG8gaXRzIHN0YXRlLXRpdGxlIHJlcGVhdC4gSGUgZm9sbG93ZWQgdGhhdCB1cCB3aXRoIGEgc2NpbnRpbGxhdGluZyBzcHJpbmcvc3VtbWVyLCBsZWFkaW5nIHRoZSBOaWtlIEVZQkwgY2lyY3VpdCBpbiBzY29yaW5nICgyNS42IHBwZyksIHJhbmtpbmcgdGhpcmQgaW4gYXNzaXN0cyAoNi4wIGFwZykgYW5kIHBvd2VyaW5nIHRoZSBGbG9yaWRhIFJlYmVscyB0byB0aGUgY2hhbXBpb25zaGlwIG9mIEp1bHkmIzgyMTc7cyBwcmVzdGlnaW91cyBQZWFjaCBKYW0gaW4gQXVndXN0YSwgR2EuIENhbHZhcnkgcGxheWVkIGEgZHVhbCBzY2hlZHVsZSwgY29tcGV0aW5nIGluIGhpZ2ggc2Nob29sIGdhbWVzIHdoaWxlIGFsc28gYXBwZWFyaW5nIGluIEF0bGFudGEmIzgyMTc7cyBPdmVydGltZSBFbGl0ZSBsZWFndWUsIHRoZW4gb2JsaXRlcmF0ZWQgaXRzIHNldmVuIHBvc3RzZWFzb24gb3Bwb25lbnRzIGJ5IG5lYXJseSAzNCBwb2ludHMgcGVyIGdhbWUgYW5kIHNtYXNoZWQgVGhlIFZpbGxhZ2VzIDg3LTUxIGluIHRoZSBmaW5hbGUuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('Q2F5ZGVuIERhdWdodHJ5'),'player_meta'=>base64_decode('Ni0wIEpS'),'player_note'=>base64_decode('RVNQTi00LCAyNDdTcG9ydHMtMw==')),array('player_name'=>base64_decode('SmFtZXMgTm93ZWxscw=='),'player_meta'=>base64_decode('Ni0xIFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('Y2FydGVyLWhz'),
		'post_title'=>base64_decode('Q2FydGVyIEhT'),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('Q2FydGVy'),
		'nickname'=>base64_decode('Q293Ym95cw=='),
		'city'=>base64_decode('RGFsbGFzLCBUZXhhcw=='),
		'record'=>base64_decode('MzLigJM2'),
		'note'=>base64_decode('VUlMIENsYXNzIDRBLURpdi4gMiBzdGF0ZSBjaGFtcGlvbg=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('THluZG9uIExvdmU='),
		'long_bio'=>base64_decode('PHA+VW5kZXIgaGVhZCBjb2FjaCBMeW5kb24gTG92ZSwgdGhlIERhbGxhcyBJU0QgcG93ZXJob3VzZSBoYXMgYnVpbHQgYW4gZWxpdGUgY3VsdHVyZSBhbmQgaGFzIG1hc3NpdmUgZXhwZWN0YXRpb25zIGZvciB0aGUgMjAyNi0yNyBzZWFzb24gYWZ0ZXIgcmVlbGluZyBvZmYgMjUgY29uc2VjdXRpdmUgd2lucyBhbmQgY2xhaW1pbmcgdGhlIHNjaG9vbCYjODIxNztzIGZpcnN0LWV2ZXIgc3RhdGUgdGl0bGUuIFRoZSBiYWNrY291cnQgbGVhZGVyc2hpcCBjb21lcyBmcm9tIDYtMyBTUiBBbWVyaW9uIEh1bnRlciAoMjQgcHBnLCA2IGFwZykgYW5kIDYtMSBTUiBMYW5kZW4gJiM4MjIwO0ZhdHMmIzgyMjE7IEhpZ2dzICgxMiBwcGcsIDYgYXBnKSwgYnV0IENhcnRlciBhbHNvIGhhcyBhIHBhaXIgb2YgdGFsZW50ZWQgYmlncyBpbiBsZW5ndGh5IDYtMTAgU1Igd2luZyBTaGFxZXJlIEtpenplZSBhbmQgcmltLXByb3RlY3RpbmcgNi0xMCBTUiBUZXJyZWxsIEphY2tzb24gKDE0IHBwZywgMTEgcnBnKS4gVGhlIENvd2JveXMmIzgyMTc7IGhvbGlkYXkgdHJpcCB0byB0aGUgVGFya2FuaWFuIENsYXNzaWMgaW4gTGFzIFZlZ2FzIGVuZGVkIGluIGFuIDAtNCBkaXNhc3RlciwgbWFya2VkIGJ5IGJsb3dvdXQgbG9zc2VzIHRvIE9yZW0gKFV0YWgpIGFuZCBCaXNob3AgR29ybWFuIChOZXYuKSwgYnV0IHRoZXkgbmV2ZXIgbG9zdCBhZ2FpbiDigJMgZG9taW5hdGluZyBMYSBNYXJxdWUgNjctNDEgaW4gdGhlIHN0YXRlIGZpbmFsIGF0IFNhbiBBbnRvbmlvLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('U2hhcWVyZSBLaXp6ZWU='),'player_meta'=>base64_decode('Ni0xMCBTUg=='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('VGVycmVsbCBKYWNrc29u'),'player_meta'=>base64_decode('Ni0xMCBKUg=='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('QW1hcmlvbiBIdW50ZXI='),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('Y29sdW1idXMtaHM='),
		'post_title'=>base64_decode('Q29sdW1idXMgSFM='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('Q29sdW1idXM='),
		'nickname'=>base64_decode('RXhwbG9yZXJz'),
		'city'=>base64_decode('TWlhbWksIEZsYS4='),
		'record'=>base64_decode('MjbigJM2'),
		'note'=>base64_decode('Rml2ZS10aW1lIHJlaWduaW5nIEZIU0FBIENsYXNzIDdBIHN0YXRlIGNoYW1waW9u'),
		'is_local'=>false,
		'coach_name'=>base64_decode('Sm9yZ2UgTWlsbw=='),
		'long_bio'=>base64_decode('PHA+Q29sdW1idXMgY29udGludWVkIGl0cyBoaXN0b3JpYyBydWxlIG92ZXIgRmxvcmlkYSYjODIxNztzIGxhcmdlc3QgY2xhc3NpZmljYXRpb24sIGV2ZW4gYWZ0ZXIgdGhlIGRlcGFydHVyZSBvZiB0aGUgQm9vemVyIHR3aW5zIChDYW1lcm9uICYjMDM4OyBDYXlkZW4pIHRvIER1a2UgYW5kIGZvcm1lciBjb2FjaCBBbmRyZXcgTW9yYW4gdG8gdGhlIFVuaXZlcnNpdHkgb2YgTWlhbWksIGhvbGRpbmcgb2ZmIFNhcmFzb3RhIDUzLTUwIHRvIGVhcm4gaXRzIHJlY29yZCBmaWZ0aC1zdHJhaWdodCBzdGF0ZSB0aXRsZS4gU2Vjb25kLXllYXIgaGVhZCBjb2FjaCBKb3JnZSBNaWxvIG5vdyBoYXMgYnVpbHQgYW4gdW5wcmVjZWRlbnRlZCBmcm9udCBsaW5lLCBhcyByZXR1cm5pbmcgNy0wIFNSIEFrb2wgTnlvayAoNi43IHBwZywgNS4wIHJwZywgMS41IGJsb2NrcykgaXMgam9pbmVkIGJ5IEN6ZWNoIFJlcHVibGljIHRyYW5zZmVycyA3LTIgSlIgTWFydGluIFNpYmFsIGFuZCA3LTEgSlIgTWFydGluIFNpbWtvLiBCdXQgdGhlIGZpcmVwb3dlciB3aWxsIGNvbWUgZnJvbSBhIHBhaXIgb2YgbmF0aW9uYWxseS10b3V0ZWQgdW5kZXJjbGFzc21lbiwgaGlnaC1wcm9maWxlIHRyYW5zZmVyIDYtMyBKUiBUYWkgQmVsbCAoMzMuNSBwcGcsIDcuNSBycGcsIDUuMSBhcGcsIDQuMCBzdGVhbHMgYXQgTWlhbWkgTWF0ZXIgTGFrZXMpIGFuZCA2LTcgU09QSCBDYXlkZW4gR2Fza2lucyAoMTAuMyBwcGcsIDUuMSBycGcgYXMgYSBmcmVzaG1hbikuIFRoZSBFeHBsb3JlcnMgYXJlIDExLTQgZHVyaW5nIHRoZSBwYXN0IGZpdmUgQ2l0eSBvZiBQYWxtcywgYmVhdGluZyBzZXZlbi10aW1lIGNoYW1waW9uIE1vbnR2ZXJkZSBBY2FkZW15IDU5LTU3IHRvIHdpbiB0aGUgMjAyNCB0b3VybmFtZW50IHRpdGxlLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('QWtvbCBOeW9r'),'player_meta'=>base64_decode('Ny0wIFNS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTEwMQ==')),array('player_name'=>base64_decode('VGFpIEJlbGw='),'player_meta'=>base64_decode('Ni0zIEpS'),'player_note'=>base64_decode('RVNQTi0yMCwgMjQ3U3BvcnRzLTI3')),array('player_name'=>base64_decode('TWFydGluIFNpYmFs'),'player_meta'=>base64_decode('Ny0yIEpS'),'player_note'=>base64_decode('RVNQTi0zMiwgMjQ3U3BvcnRzLTI1')),array('player_name'=>base64_decode('TWFydGluIFNpbWtv'),'player_meta'=>base64_decode('Ny0xIEpS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTQ4')),array('player_name'=>base64_decode('Q2F5ZGVuIEdhc2tpbnM='),'player_meta'=>base64_decode('Ni03IFNPUEg='),'player_note'=>base64_decode('RVNQTi01'))),
	),
	array(
		'post_name'=>base64_decode('ZmxlbWluZy1pc2xhbmQtaHM='),
		'post_title'=>base64_decode('RmxlbWluZyBJc2xhbmQgSFM='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('RmxlbWluZyBJc2xhbmQ='),
		'nickname'=>base64_decode('R29sZGVuIEVhZ2xlcw=='),
		'city'=>base64_decode('T3JhbmdlIFBhcmssIEZsYS4='),
		'record'=>base64_decode('MjPigJM5'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgNUEgc3RhdGUgcnVubmVyLXVw'),
		'is_local'=>false,
		'coach_name'=>base64_decode('VHJhYXZpcyBDaGFuZGxlcg=='),
		'long_bio'=>base64_decode('PHA+VGhlIHNob3ctc3RvcHBpbmcgZHluYW1pYyBkdW8gb2YgQXJpem9uYSBTdGF0ZSByZWNydWl0IDYtNyBTUiBDYXJzb24gQ3Jhd2ZvcmQgKDE3LjIgcHBnLCA5LjggcnBnLCAyLjUgc3RlYWxzKSBhbmQgcmFwaWRseS1lbWVyZ2luZyA2LTEwIFNPUEggSmFsaWwgSGlsbCAoNy4wIHBwZywgNi4yIHJwZywgMi4zIGJsb2NrcykgcG93ZXJlZCBGbGVtaW5nIElzbGFuZCB0byBpdHMgZmlyc3Qgc3RhdGUtdGl0bGUgZ2FtZSBhcHBlYXJhbmNlIHNpbmNlIDIwMTksIGFuZCBzaG91bGQga2VlcCBoZWFkIGNvYWNoIFRyYWF2aXMgQ2hhbmRsZXImIzgyMTc7cyBzcXVhZCBpbiB0aGUgbWl4IGZvciBhIHNwb3QgaW4gdGhpcyBzZWFzb24mIzgyMTc7cyBuZXcgZWlnaHQtdGVhbSBPcGVuIERpdmlzaW9uLiBDcmF3Zm9yZCDigJMgYSBzdGFydGVyIGZvciB0aGUgRmxvcmlkYSBSZWJlbHMmIzgyMTc7IDE3VSBQZWFjaCBKYW0gY2hhbXBpb25zIG92ZXIgdGhlIHN1bW1lciDigJMgbm90Y2hlZCAxNCBkb3VibGUtZG91YmxlcyBkdXJpbmcgaGlzIGp1bmlvciBjYW1wYWlnbiwgYnV0IHRoZSBzZWFzb24mIzgyMTc7cyBkZWZpbmluZyBtb21lbnQgY2FtZSBvbiBGZWIuIDIxLCB3aGVuIGhlIGV4cGxvZGVkIGZvciBhIHNjaG9vbC1yZWNvcmQgNTAgcG9pbnRzIGluIGFuIDg1LTY0IGJsb3dvdXQgb2YgUGVuc2Fjb2xhIFdhc2hpbmd0b24gaW4gdGhlIDVBLVJlZy4gMSBzZW1pZmluYWxzLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('Q2Fyc29uIENyYXdmb3Jk'),'player_meta'=>base64_decode('Ni03IFNS'),'player_note'=>base64_decode('QXJpem9uYSBTdC4gLyBFU1BOLTQ2LCAyNDdTcG9ydHMtNjk=')),array('player_name'=>base64_decode('SmFsaWwgSGlsbA=='),'player_meta'=>base64_decode('Ni0xMCBTT1BI'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('Z3JlZW5zYm9yby1kYXktc2Nob29s'),
		'post_title'=>base64_decode('R3JlZW5zYm9ybyBEYXkgU2Nob29s'),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('R3JlZW5zYm9ybyBEYXk='),
		'nickname'=>base64_decode('QmVuZ2Fscw=='),
		'city'=>base64_decode('R3JlZW5zYm9ybywgTi5DLg=='),
		'record'=>base64_decode('MzbigJMy'),
		'note'=>base64_decode('TkNJU0FBIENsYXNzIDNBIHN0YXRlIGNoYW1waW9u'),
		'is_local'=>false,
		'coach_name'=>base64_decode('RnJlZGR5IEpvaG5zb24='),
		'long_bio'=>base64_decode('PHA+TGVnZW5kYXJ5IGhlYWQgY29hY2ggRnJlZGR5IEpvaG5zb24gKDEsMjU3LTMzNSBkdXJpbmcgYSA0OS15ZWFyIGNhcmVlcikgbWFrZXMgaGlzIHNlY29uZCB0cmlwIHRvIHRoZSBDaXR5IG9mIFBhbG1zLCBlbnRlcmluZyB0aGlzIHNlYXNvbiBhcyB0aGUgZmlmdGgtd2lubmluZ2VzdCBjb2FjaCBpbiBoaWdoIHNjaG9vbCBiYXNrZXRiYWxsIGhpc3RvcnkgKENPUCBIYWxsIG9mIEZhbWVyIEdhcnkgTWNLbmlnaHQgaXMgc2Vjb25kKS4gSm9obnNvbiBoYXMgZ3VpZGVkIEdyZWVuc2Jvcm8gRGF5IHRvIDE0IHN0YXRlIGNoYW1waW9uc2hpcHMgaW4gMjIgdGl0bGUtZ2FtZSBhcHBlYXJhbmNlcywgd2hpbGUgYmFnZ2luZyAzMCBjb25mZXJlbmNlIGNyb3ducyBhbG9uZyB0aGUgd2F5LiBCdXQgdGhpcyBncm91cCBjb3VsZCByYW5rIGFtb25nIGhpcyBiZXN0LCB3aXRoIGEgcGFpciBvZiBNYXhQcmVwcyBBbGwtQW1lcmljYW5zIOKAkyA2LTEgSlIgTWljYWggR3VudGVyICgxNy4wIHBwZywgNC4wIGFwZywgMi41IHN0ZWFscykgYW5kIDYtOSBTT1BIIEdyYW50IER1Z2dpbnMgKDEwLjUgcHBnLCA4LjggcnBnLCAyLjUgYXBnKSDigJMgcmVhZHkgZm9yIGEganVtcCB0byB0aGUgbmV4dCBsZXZlbC4gVGhlIEJlbmdhbHMgd29uIHRoZWlyIGZpbmFsIDE3IGdhbWVzLCBpbmNsdWRpbmcgYSA2OS01OSB3aW4gb3ZlciBJTUcgQWNhZGVteSBvbiBEZWMuIDMwIGFuZCBhbiBpbXByZXNzaXZlIDYyLTM0IHJvdXQgb2YgQ29uY29yZCBBY2FkZW15IGluIHRoZSBOQ0lTQUEgQ2xhc3MgM0EgZmluYWwuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('TWljYWggR3VudGVy'),'player_meta'=>base64_decode('Ni0xIEpS'),'player_note'=>base64_decode('RVNQTi01OSwgMjQ3U3BvcnRzLTY0')),array('player_name'=>base64_decode('R3JhbnQgRHVnZ2lucw=='),'player_meta'=>base64_decode('Ni05IFNPUEg='),'player_note'=>base64_decode('RVNQTi05'))),
	),
	array(
		'post_name'=>base64_decode('aW1nLWFjYWRlbXk='),
		'post_title'=>base64_decode('SU1HIEFjYWRlbXk='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('SU1H'),
		'nickname'=>base64_decode('QXNjZW5kZXJz'),
		'city'=>base64_decode('QnJhZGVudG9uLCBGbGEu'),
		'record'=>base64_decode('MjDigJM5'),
		'note'=>base64_decode(''),
		'is_local'=>false,
		'coach_name'=>base64_decode('SmFja3NvbiBKb2huc29u'),
		'long_bio'=>base64_decode('PHA+QSBDaXR5IG9mIFBhbG1zIHN0YXBsZSwgSU1HIEFjYWRlbXkgbWFrZXMgaXRzIHNldmVudGggYXBwZWFyYW5jZSBpbiAxMSB5ZWFycyAoYW5kIDExdGggb3ZlcmFsbCBzaW5jZSAyMDAzKSwgYnV0IHRoZSB1bHRpbWF0ZSBwcml6ZSBoYXMgZWx1ZGVkIHRoZSBBc2NlbmRlcnMsIHdobyBoYXZlIG9uZSBydW5uZXItdXAgYW5kIHRocmVlIHRoaXJkLXBsYWNlIGZpbmlzaGVzIGluIEZvcnQgTXllcnMuIFRoYXQgY291bGQgY2hhbmdlIGluIDIwMjYsIGFzIGZpcnN0LXllYXIgaGVhZCBjb2FjaCBKYWNrc29uIEpvaG5zb24gaGFzIHF1aWNrbHkgYXNzZW1ibGVkIGFuIGVtYmFycmFzc21lbnQgb2YgcmljaGVzIGluIEJyYWRlbnRvbiBhZnRlciB0YWtpbmcgdGhlIHJlaW5zIGZyb20gbG9uZ3RpbWUgYm9zcyBTZWFuIE1jQWxvb24uIE5vIGZld2VyIHRoYW4gZWlnaHQgcGxheWVycyBoYXZlIHRvcC0xMDAgbmF0aW9uYWwgcmFua2luZ3MsIHJhbmdpbmcgZnJvbSA2LTYgU1IgSm9yZGFuIFBhZ2UgKDE5LjggcHBnLCA5LjkgcnBnIGF0IFJhbGVpZ2ggQnJvdWdodG9uIE5DKSBhbmQgNi02IFNSIEpvc2ggTGVvbmFyZCAoMjIuMyBwcGcsIDEyLjkgcnBnLCAyLjggc3RlYWxzLCAyLjUgYXBnIGF0IEZsb3JlbmNlIFdpbHNvbiBTQykgdG8gMjAyOCBiaWdzIDYtMTAgSlIgQmVudGxleSBMdXNha3Vlbm8gYW5kIHJldHVybmluZyA3LTMgSlIgRHlsYW4gQmV0dHMsIG9yIGZyb20gNi01IFNSIEx1Y2FpIEFuZGVyc29uIGFuZCA2LTUgSlIgV2lsbCBCcnVuc29uIHRvIEF1c3RyYWxpYW4gYnJlYWtvdXQgc3RhciA3LTIgSlIgWWFoeWEgQmFzYXJhbi4gQW5vdGhlciBuZXdjb21lciBpcyA2LTUgU1IgQWJkdWwtTWFsaWsgT2xhanV3b24sIHRoZSBzb24gb2YgSGFsbCBvZiBGYW1lciBIYWtlZW0gT2xhanV3b24uPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('Sm9yZGFuIFBhZ2U='),'player_meta'=>base64_decode('Ni02IFNS'),'player_note'=>base64_decode('RVNQTi0xNCwgMjQ3U3BvcnRzLTEw')),array('player_name'=>base64_decode('Sm9zaCBMZW9uYXJk'),'player_meta'=>base64_decode('Ni02IFNS'),'player_note'=>base64_decode('RVNQTi00MCwgMjQ3U3BvcnRzLTI4')),array('player_name'=>base64_decode('QWJkdWwtTWFsaWsgT2xhanV3b24='),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode('RVNQTi01NywgMjQ3U3BvcnRzLTg3')),array('player_name'=>base64_decode('THVjYWkgQW5kZXJzb24='),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode('RVNQTi03NSwgMjQ3U3BvcnRzLTg0')),array('player_name'=>base64_decode('QmVudGxleSBMdXNha3Vlbm8='),'player_meta'=>base64_decode('Ni0xMCBKUg=='),'player_note'=>base64_decode('RVNQTi0xMiwgMjQ3U3BvcnRzLTY=')),array('player_name'=>base64_decode('RHlsYW4gQmV0dHM='),'player_meta'=>base64_decode('Ny0zIEpS'),'player_note'=>base64_decode('RVNQTi0yMiwgMjQ3U3BvcnRzLTEw')),array('player_name'=>base64_decode('V2lsbCBCcnVuc29u'),'player_meta'=>base64_decode('Ni01IEpS'),'player_note'=>base64_decode('RVNQTi0zNCwgMjQ3U3BvcnRzLTE5')),array('player_name'=>base64_decode('UXVlbnRpbiBNb3NieQ=='),'player_meta'=>base64_decode('Ni0yIEpS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTc2')),array('player_name'=>base64_decode('WWFoeWEgQmFzYXJhbg=='),'player_meta'=>base64_decode('Ny0yIEpS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('bGEtbHVtaWVyZS1zY2hvb2w='),
		'post_title'=>base64_decode('TGEgTHVtaWVyZSBTY2hvb2w='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('TGEgTHVtaWVyZQ=='),
		'nickname'=>base64_decode('TGFrZXJz'),
		'city'=>base64_decode('TGEgUG9ydGUsIEluZC4='),
		'record'=>base64_decode('MjXigJM1'),
		'note'=>base64_decode('VC0ybmQgaW4gRVlCTCBTY2hvbGFzdGljIExlYWd1ZSBFYXN0IERpdmlzaW9u'),
		'is_local'=>false,
		'coach_name'=>base64_decode('UGF0cmljayBIb2xtZXM='),
		'long_bio'=>base64_decode('PHA+Q29hY2ggUGF0cmljayBIb2xtZXMmIzgyMTc7IEVZQkwgU2Nob2xhc3RpYyBMZWFndWUgcG93ZXIgbWFrZXMgaXRzIHNlY29uZCBDaXR5IG9mIFBhbG1zIGFwcGVhcmFuY2UgaW4gdGhyZWUgeWVhcnMg4oCTIGFuZCBpdHMgdGhpcmQgb3ZlcmFsbCBzaW5jZSAyMDE0LiBSZXR1cm5pbmcgNi0zIFNSIERldmluIENsZXZlbGFuZCAoOS41IHBwZywgMi4wIGFwZyB3aGlsZSBzaG9vdGluZyA0NyBwZXJjZW50IGZyb20gMy1wb2ludCByYW5nZSBhZ2FpbnN0IGVsaXRlIGNvbXBldGl0aW9uKSB3aWxsIGpvaW4gZm9yY2VzIHdpdGggSW5kaWFuYSBjb21taXQgNi00IFNSIENoYXNlIEJyYW5oYW0gKDIxLjUgcHBnLCAzLjYgcnBnLCAzLjEgYXBnLCAyLjIgc3RlYWxzKSBhbmQgNi0yIFNSIEpvc2h1YSBUeXNvbiAoMTYuMyBwcGcsIDMuOCBhcGcsIDMuNyBycGcsIDIgc3RlYWxzLCBvbiA2MyBwZXJjZW50IHNob290aW5nKSB0byBmb3JtIG9uZSBvZiB0aGUgbmF0aW9uJiM4MjE3O3MgbW9zdCBkYW5nZXJvdXMgYmFja2NvdXJ0cy4gT3RoZXIgbmV3IGFycml2YWxzIGluY2x1ZGUgNi01IFNSIEtpbmdzdG9uIFRob21hcywgVW5pdmVyc2l0eSBvZiBTYW4gRGllZ28gY29tbWl0IDYtOSBTUiBKZWZmcmV5IEhhc3NhbiwgQXVzdHJhbGlhbiBpbXBvcnQgNi0xMSBTUiBBbGV4IE1hYmJvdHQgYW5kIDYtNCBTUiBDb25ub3IgQnJvd24sIGFzIHdlbGwgYXMgdHdvIEZyZW5jaCBwcm9zcGVjdHMgaW5jbHVkaW5nIDYtNyBKUiBNYXRoaWFzIEZhYmllbi4gTGEgTHVtaWVyZSYjODIxNztzIGRlYnV0IGdhbWUgYXQgdGhlIENpdHkgb2YgUGFsbXMgd2FzIGEgNjEtNDYgd2luIG92ZXIgQXVzdHJpYSYjODIxNztzIERDIFRpbWJlcndvbHZlcyBpbiB0aGUgMjAxNCBTaWduYXR1cmUgU2VyaWVzLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('RGV2aW4gQ2xldmVsYW5k'),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode('RVNQTi0yOSwgMjQ3U3BvcnRzLTMw')),array('player_name'=>base64_decode('Q2hhc2UgQnJhbmhhbQ=='),'player_meta'=>base64_decode('Ni00IFNS'),'player_note'=>base64_decode('SW5kaWFuYSAvIEVTUE4tMzIsIDI0N1Nwb3J0cy0yNA==')),array('player_name'=>base64_decode('Sm9zaHVhIFR5c29u'),'player_meta'=>base64_decode('Ni0yIFNS'),'player_note'=>base64_decode('RVNQTi02NCwgMjQ3U3BvcnRzLTQy')),array('player_name'=>base64_decode('Q29ubm9yIEJyb3du'),'player_meta'=>base64_decode('Ni00IFNS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('SmVmZnJleSBIYXNzYW4='),'player_meta'=>base64_decode('Ni05IFNS'),'player_note'=>base64_decode('U2FuIERpZWdv')),array('player_name'=>base64_decode('S2luZ3N0b24gVGhvbWFz'),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('bGVoaWdoLXNlbmlvci1ocw=='),
		'post_title'=>base64_decode('TGVoaWdoIFNlbmlvciBIUw=='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('TGVoaWdo'),
		'nickname'=>base64_decode('TGlnaHRuaW5n'),
		'city'=>base64_decode('TGVoaWdoIEFjcmVzLCBGbGEu'),
		'record'=>base64_decode('MjPigJM1'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgN0EtUmVnLiAzIHF1YXJ0ZXJmaW5hbGlzdA=='),
		'is_local'=>true,
		'coach_name'=>base64_decode('Qi5KLiBFZHdhcmRz'),
		'long_bio'=>base64_decode('PHA+VGhlICYjODIyMDtsb2NhbCBzY2hvb2wmIzgyMjE7IGhvbm9yZWQgd2l0aCBhbiBpbnZpdGF0aW9uIHRvIHRoaXMgeWVhciYjODIxNztzIDE2LXRlYW0gVHJhZGl0aW9uYWwgQnJhY2tldCwgaGVhZCBjb2FjaCBCLkouIEVkd2FyZHMmIzgyMTc7IHRlYW0gd2lsbCBoYXZlIGl0cyBoYW5kcyBmdWxsIGluIG9uZSBvZiB0aGUgZGVlcGVzdCBDaXR5IG9mIFBhbG1zIGZpZWxkcyBpbiByZWNlbnQgbWVtb3J5LiBCdXQgdGhlIExpZ2h0bmluZyBkb2VzIGZlYXR1cmUgYSBwYWlyIG9mIHBvc3NpYmxlIERpdi4gSS1sZXZlbCByZWNydWl0cyBpbiA1LTExIEpSIERlbyBEb3ducyAoMTQuNiBwcGcsIDQuOSBhcGcsIDQuMiBycGcsIDMuMSBzdGVhbHMpIGFuZCA2LTggU1IgVGltb3RoeSBUaHVybWFuICgxMy44IHBwZywgOS40IHJwZywgMy41IGJsb2NrcykuIERvd25zIGV4cGxvZGVkIGZvciBhIHNlYXNvbi1oaWdoIDI2IHBvaW50cyBpbiBhIHJlc291bmRpbmcgNzItNDUgYmxvd291dCBvZiBTYXJhc290YSBSaXZlcnZpZXcgaW4gdGhlIENsYXNzIDdBLURpc3RyaWN0IDEyIHBsYXlvZmZzOyBUaHVybWFuIGhhcyBlbWVyZ2VkIGFzIG9uZSBvZiBTVyBGbG9yaWRhJiM4MjE3O3MgdG9wIHNob3QgYmxvY2tlcnMuIEVkd2FyZHMgKDgwLTMwIGluIGZvdXIgeWVhcnMgYXQgTGVoaWdoKSBpcyBhIGNlcnRpZmllZCBsb2NhbCBsZWdlbmQgd2hvIHN0YXJyZWQgZm9yIHRoZSBMaWdodG5pbmcgZnJvbSAyMDEwLTE0LCBsZWF2aW5nIGFzIGhpcyBzY2hvb2wmIzgyMTc7cyBhbGwtdGltZSBsZWFkaW5nIHNjb3JlciBhbmQgZWFybmluZyBGbG9yaWRhIDZBIFBsYXllciBvZiB0aGUgWWVhciBob25vcnMuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('VGltb3RoeSBUaHVybWFu'),'player_meta'=>base64_decode('Ni04IFNS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('RGVvIERvd25z'),'player_meta'=>base64_decode('NS0xMSBKUg=='),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('bWlsbGVubml1bS1ocw=='),
		'post_title'=>base64_decode('TWlsbGVubml1bSBIUw=='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('TWlsbGVubml1bQ=='),
		'nickname'=>base64_decode('VGlnZXJz'),
		'city'=>base64_decode('R29vZHllYXIsIEFyaXou'),
		'record'=>base64_decode('MjTigJM0'),
		'note'=>base64_decode('QUlBIE9wZW4gRGl2aXNpb24gc3RhdGUgcnVubmVyLXVw'),
		'is_local'=>false,
		'coach_name'=>base64_decode('UmljaCBUaG9ybnRvbg=='),
		'long_bio'=>base64_decode('PHA+VGhlcmUgYXJlIGhpZ2ggZXhwZWN0YXRpb25zIGluIHRoZSBWYWxsZXkgb2YgdGhlIFN1biwgYXMgY29hY2ggUmljaCBUaG9ybnRvbiYjODIxNztzIHNxdWFkIHdhcyB0YWJiZWQgaW4gQXByaWwgYXMgTWF4UHJlcHMmIzgyMTc7ICYjODIyMDtXYXktVG9vLUVhcmx5JiM4MjIxOyBOby4gMSB0ZWFtIChleGNsdWRpbmcgYWNhZGVtaWVzKSBpbiB0aGUgbmF0aW9uLiBNY0RvbmFsZCYjODIxNztzIEFsbC1BbWVyaWNhbiBDYW1lcm9uIEhvbG1lcyBoYXMgbGVmdCB0aGUgYnVpbGRpbmcsIGJ1dCB0aGUgb3RoZXIgZm91ciBzdGFydGVycyBhcmUgYWxsIHJldHVybmluZyDigJMgZml2ZS1zdGFyIHByb3NwZWN0IDYtNCBTUiBBZGFuIERpZ2dzICgyMi41IHBwZywgOCBycGcsIDQuMCBhcGcsIDMuMCBzdGVhbHMpLCA2LTcgSlIgVHJleSBNY0tpbm5leSwgNi0xIFNSIEFkcmlhbiBIaWd1ZXJhIGFuZCA2LTYgU1IgRC5KLiBTcGVuY2VyLiBEaWdncyYjODIxNzsgTVZQIHBlcmZvcm1hbmNlIHBvd2VyZWQgTWlsbGVubml1bSB0byB0aGUgSW9sYW5pIENsYXNzaWMgY2hhbXBpb25zaGlwIGluIERlY2VtYmVyIGFuZCBoZSBlcnVwdGVkIGZvciAzMyBwb2ludHMgaW4gdGhlIFRpZ2VycyYjODIxNzsgaGVhcnQtd3JlbmNoaW5nIDY2LTY0IGxvc3MgdG8gU3QuIE1hcnkmIzgyMTc7cyBpbiB0aGUgT3BlbiBEaXZpc2lvbiBzZW1pZmluYWxzLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('QWRhbiBEaWdncw=='),'player_meta'=>base64_decode('Ni00IFNS'),'player_note'=>base64_decode('RVNQTi03LCAyNDdTcG9ydHMtNg==')),array('player_name'=>base64_decode('VHJleSBNY0tpbm5leQ=='),'player_meta'=>base64_decode('Ni03IEpS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTg3'))),
	),
	array(
		'post_name'=>base64_decode('bW9udHZlcmRlLWFjYWRlbXk='),
		'post_title'=>base64_decode('TW9udHZlcmRlIEFjYWRlbXk='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('TW9udHZlcmRl'),
		'nickname'=>base64_decode('RWFnbGVz'),
		'city'=>base64_decode('TW9udHZlcmRlLCBGbGEu'),
		'record'=>base64_decode('MjPigJM3'),
		'note'=>base64_decode('Q2hpcG90bGUgTmF0aW9uYWxzIHJ1bm5lci11cCAvIDctdGltZSBDaXR5IG9mIFBhbG1zIGNoYW1waW9u'),
		'is_local'=>false,
		'coach_name'=>base64_decode('U3RldmUgVHVybmVy'),
		'long_bio'=>base64_decode('PHA+VGhlIG5hdGlvbiYjODIxNztzIG1vc3QgZGVjb3JhdGVkIHByb2dyYW0gZHVyaW5nIHRoZSBwYXN0IGRlY2FkZS1hbmQtYS1oYWxmIHR1cm5lZCB0aGUgcGFnZSB3aGVuIHNpeC10aW1lIFdDQUMgQ29hY2ggb2YgdGhlIFllYXIgU3RldmUgVHVybmVyIGFycml2ZWQgbGFzdCBzZWFzb24sIGJ1dCB0aGUgcmVzdWx0cyB3ZXJlIHRoZSBzYW1lIOKAkyBhIG1hc3NpdmUgY29ucXVlc3Qgb2YgUHJvbGlmaWMgUHJlcCB0byB3aW4gdGhlIENpdHkgb2YgUGFsbXMgU2lnbmF0dXJlIFNlcmllcywgYSBmaXJzdC1wbGFjZSByZWd1bGFyIHNlYXNvbiBmaW5pc2ggaW4gdGhlIEVZQkwgU2Nob2xhc3RpYyBMZWFndWUmIzgyMTc7cyBFYXN0IERpdmlzaW9uIGFuZCBhIHJ1bm5lci11cCBmaW5pc2ggaW4gdGhlIHNlYXNvbi1lbmRpbmcgQ2hpcG90bGUgTmF0aW9uYWxzLiBUdXJuZXIgaGFzIGNhcmVmdWxseSBhc3NlbWJsZWQgYSBuZXcgZ3JvdXAgYXJvdW5kIGRlY29yYXRlZCByZXR1cm5pbmcgZ3VhcmRzIDYtMyBTUiBPbmVhbCBEZWxhbmN5ICgxMy45IHBwZywgMy45IHJwZywgMS40IGFwZykgYW5kIDUtOSBTUiBKYXZpb24gVHluZGFsZSAoNi45IHBwZywgNC4xIGFwZyksIGhlYWRsaW5lZCBieSBDYW5hZGEmIzgyMTc7cyB0b3AtcmFua2VkIHJlY3J1aXQsIDYtNyBKUiBJc2FpYWggJiM4MjIwO0hvbGx5d29vZCYjODIyMTsgSGFtaWx0b24gKDIxLjIgcHBnLCA2LjIgcnBnLCAzIHN0ZWFscyksIDYtNiBKUiBYYXZpZXIgU2tpcHdvcnRoIGFuZCBwcm9taXNpbmcgNi0xMCBKUiBKb2VsIFBhdHJpY2suIFR1cm5lciBndWlkZWQgR29uemFnYSAoV2FzaGluZ3RvbiwgRC5DLikgdG8gYSA1MjUtMTgyIHJlY29yZCBhbmQgZWlnaHQgbmF0aW9uYWwgRmFiIDUwIHJhbmtpbmdzIG92ZXIgMjEgc2Vhc29uczsgaGlzIEVhZ2xlcyBhcmUgYSByZWNvcmQgNDEtNiBpbiB0aGVpciAxNCBwcmV2aW91cyBhcHBlYXJhbmNlcyB3aXRoIHNpeCBUcmFkaXRpb25hbCB0aXRsZXMgYW5kIG9uZSBTaWduYXR1cmUgY3Jvd24uPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('T25lYWwgRGVsYW5jeQ=='),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode('SG91c3RvbiAvIEVTUE4tMzYsIDI0N1Nwb3J0cy00Mw==')),array('player_name'=>base64_decode('SmF2aW9uIFR5bmRhbGU='),'player_meta'=>base64_decode('NS05IFNS'),'player_note'=>base64_decode('RVNQTi00OCwgMjQ3U3BvcnRzLTY2')),array('player_name'=>base64_decode('SXNhaWFoIEhhbWlsdG9u'),'player_meta'=>base64_decode('Ni03IEpS'),'player_note'=>base64_decode('RVNQTi0xNiwgMjQ3U3BvcnRzLTM=')),array('player_name'=>base64_decode('WGF2aWVyIFNraXB3b3J0aA=='),'player_meta'=>base64_decode('Ni02IEpS'),'player_note'=>base64_decode('RVNQTi0xNywgMjQ3U3BvcnRzLTI0')),array('player_name'=>base64_decode('Sm9lbCBQYXRyaWNr'),'player_meta'=>base64_decode('Ni0xMCBKUg=='),'player_note'=>base64_decode('MjQ3U3BvcnRzLTc4')),array('player_name'=>base64_decode('QnJhY2V5IE1hcmtsZXk='),'player_meta'=>base64_decode('Ni04IFNPUEg='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('SmF5bGVuIFNoZXBoZXJk'),'player_meta'=>base64_decode('Ni0zIFNPUEg='),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('cHJvdmlkZW5jZS1zY2hvb2w='),
		'post_title'=>base64_decode('UHJvdmlkZW5jZSBTY2hvb2w='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('UHJvdmlkZW5jZQ=='),
		'nickname'=>base64_decode('U3RhbGxpb25z'),
		'city'=>base64_decode('SmFja3NvbnZpbGxlLCBGbGEu'),
		'record'=>base64_decode('MjnigJMz'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgMkEgc3RhdGUgY2hhbXBpb24='),
		'is_local'=>false,
		'coach_name'=>base64_decode('SmltIE1hcnRpbg=='),
		'long_bio'=>base64_decode('PHA+RG9uJiM4MjE3O3QgbGV0IHZldGVyYW4gaGVhZCBjb2FjaCBKaW0gTWFydGluICg2NjMtMTQ3IGluIDI2IHNlYXNvbnMgYXQgUHJvdmlkZW5jZSwgd2l0aCBmb3VyIHN0YXRlIHRpdGxlcykgZm9vbCB5b3UgaW50byBiZWxpZXZpbmcgdGhpcyBpcyBhbiAmIzgyMjA7dW5kZXItdGhlLXJhZGFyJiM4MjIxOyB0ZWFtLiBOb3Qgd2hlbiB5b3UgY29uc2lkZXIgdGhlIFN0YWxsaW9ucyYjODIxNzsgdW5tYXRjaGVkIGNoZW1pc3RyeSBhbmQgY29hY2hpbmcg4oCTIG5vdCB0byBtZW50aW9uIHRoZWlyIHVuYmVhdGVuIHJlY29yZCBpbiB3aW50ZXIsIHNwcmluZywgc3VtbWVyIGFuZCBmYWxsIHdoZW4gRnVybWFuLWJvdW5kIDYtOCBTUiBOb2xhbiBOZWxzb24gKDEzLjUgcHBnLCAxMC45IHJwZykgaXMgb24gdGhlIHJvc3Rlci4gSGUgZGVwYXJ0ZWQgZm9yIFNQSVJFIEFjYWRlbXkgbGFzdCBmYWxsLCBidXQgcmV0dXJuZWQgZm9yIHRoZSBsYXN0IDEzIGdhbWVzIGFzIFByb3ZpZGVuY2Ugd29uIGl0cyBmaW5hbCAxNyB0byBnaXZlIEphY2tzb252aWxsZSBpdHMgZmlyc3Qgc3RhdGUgY2hhbXBpb25zaGlwIGluIGEgZGVjYWRlLiBSZXR1cm5pbmcgc2NvcmluZyBndWFyZCA2LTMgSlIgV2lsbGlhbSBTdGV3YXJ0ICgxNC41IHBwZywgNi4xIHJwZykgaXMgYSBtYWpvciBzbGVlcGVyIGluIHRoZSAyMDI4IHJlY3J1aXRpbmcgY2xhc3MsIGFuZCA2LTIgU1IgUnlhbiBHb3JudG8gKDEyLjEgcHBnKSBpcyBoZWFkZWQgZm9yIERpdi4gSUkgU3QuIExlby4gTmVsc29uIGhhZCAxOCBwb2ludHMgYW5kIDEzIGJvYXJkcyBpbiBhIDUxLTQzIHdpbiBvdmVyIE1pYW1pIENvdW50cnkgRGF5IGluIHRoZSBDbGFzcyAyQSB0aXRsZSBnYW1lLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('Tm9sYW4gTmVsc29u'),'player_meta'=>base64_decode('Ni04IFNS'),'player_note'=>base64_decode('RnVybWFu')),array('player_name'=>base64_decode('V2lsbGlhbSBTdGV3YXJ0'),'player_meta'=>base64_decode('Ni0zIEpS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('cml2aWVyYS1wcmVw'),
		'post_title'=>base64_decode('Uml2aWVyYSBQcmVw'),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('Uml2aWVyYSBQcmVw'),
		'nickname'=>base64_decode('QnVsbGRvZ3M='),
		'city'=>base64_decode('TWlhbWksIEZsYS4='),
		'record'=>base64_decode('MTnigJMxMA=='),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgMkEtUmVnLiA0IHJ1bm5lci11cA=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('QW50aG9ueSBTaGFoYmF6'),
		'long_bio'=>base64_decode('PHA+VGhlIHByZXZpb3VzbHkgbG93LXByb2ZpbGUgU291dGggTWlhbWkgc2Nob29sIGhhcyBleHBsb2RlZCBpbnRvIGEgbmF0aW9uYWwgY29udGVuZGVyIHVuZGVyIHRoZSB0dXRlbGFnZSBvZiBoZWFkIGNvYWNoIEFudGhvbnkgU2hhaGJheiwgd2lubmluZyB0aHJlZSBjb25zZWN1dGl2ZSBzdGF0ZSBjaGFtcGlvbnNoaXBzIGZyb20gMjAyMy0yNS4gTm93LCBSaXZpZXJhIFByZXAgbWFrZXMgaXRzIGRlYnV0IGluIHRoZSBUcmFkaXRpb25hbCBCcmFja2V0ICh0aGUgQnVsbGRvZ3Mgd2VyZSAxLTEgaW4gdGhlIDIwMjMgU3Vuc2hpbmUgU2VyaWVzKS4gVGhlIGN1cnJlbnQgZ3JvdXAgaW5jbHVkZXMgNi05IFNSIEplcmVteSBKZW5raW5zLCB3aG8gcmV0dXJucyBmcm9tIGEgeWVhciBpbiB0aGUgQXRsYW50YS1iYXNlZCBPdmVydGltZSBFbGl0ZSBwcm9ncmFtIGFuZCB3YXMgdGhlIHRlYW0mIzgyMTc7cyBsZWFkaW5nIHNjb3JlciBkdXJpbmcgdGhlIHRoaXJkIHN0YXRlLXRpdGxlIHJ1biwgYW5kIFdha2UgRm9yZXN0IHJlY3J1aXQgNi00IFNSIFF1aW5jeSBEb3VieSAoMTcuMiBwcGcsIDQuNiBycGcsIDMuNiBhcGcpLiBUaGVyZSBhcmUgb3RoZXIgaGlnaC1wcm9maWxlIG5ld2NvbWVycywgaGVhZGxpbmVkIGJ5IHRocmVlLWxldmVsIHNjb3JlciA2LTEgU1IgQy5KLiBXZXN0YnJvb2sgKDIzLjYgcHBnLCAyLjcgcnBnLCAyLjQgYXBnKSBhbmQgNi01IFNSIEFudGhvbnkgV2FsY290dCAoMTQuMSBwcGcsIDYuOCBycGcpLCBib3RoIHN0YXRlIGNoYW1waW9ucyBsYXN0IHllYXIsIGFsb25nIHdpdGggYSBjb2xsZWN0aW9uIG9mIHlldC10by1iZS1yZXZlYWxlZCBpbnRlcm5hdGlvbmFsIHByb3NwZWN0cy48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('SmVyZW15IEplbmtpbnM='),'player_meta'=>base64_decode('Ni05IFNS'),'player_note'=>base64_decode('RVNQTi01MywgMjQ3U3BvcnRzLTc1')),array('player_name'=>base64_decode('UXVpbmN5IERvdWJ5'),'player_meta'=>base64_decode('Ni00IFNS'),'player_note'=>base64_decode('V2FrZSBGb3Jlc3QgLyBFU1BOLTkwLCAyNDdTcG9ydHMtMTA0')),array('player_name'=>base64_decode('QW50aG9ueSBXYWxjb3R0'),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTEzMg==')),array('player_name'=>base64_decode('Qy5KLiBXZXN0YnJvb2s='),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('c2FyYXNvdGEtaHM='),
		'post_title'=>base64_decode('U2FyYXNvdGEgSFM='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('U2FyYXNvdGE='),
		'nickname'=>base64_decode('U2FpbG9ycw=='),
		'city'=>base64_decode('U2FyYXNvdGEsIEZsYS4='),
		'record'=>base64_decode('MjXigJM3'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgN0Egc3RhdGUgcnVubmVyLXVw'),
		'is_local'=>false,
		'coach_name'=>base64_decode('Qi5KLiBJdmV5'),
		'long_bio'=>base64_decode('PHA+U2FyYXNvdGEmIzgyMTc7cyBvcmlnaW5hbCBwdWJsaWMgaGlnaCBzY2hvb2wgaGFzIGNvbXBpbGVkIGEgOTgtMTkgcmVjb3JkIGR1cmluZyBjb2FjaCBCLkouIEl2ZXkmIzgyMTc7cyBmb3VyIHNlYXNvbnMgYW5kIG5lYXJseSBlbmRlZCBNaWFtaSBDb2x1bWJ1cyYjODIxNzsgZHluYXN0eSBpbiBhIDUzLTUwIGxvc3MgaW4gdGhlIDdBIGZpbmFsIGF0IFVORiDigJMgdGhlIFNhaWxvcnMmIzgyMTc7IGZpcnN0IHRpdGxlLWdhbWUgYXBwZWFyYW5jZSBpbiB0aGUgMTA0LXllYXIgaGlzdG9yeSBvZiB0aGUgRkhTQUEgcGxheW9mZnMuIEl2ZXkgcmV0dXJucyBtb3N0IG9mIHRoYXQgZ3JvdXAsIGxlZCBieSBJbGxpbm9pcyBTdGF0ZSBjb21taXQgNi0wIFNSIEpvaG5ueSBMYWNrYWZmICgyMy40IHBwZywgMy44IHJwZywgMy4xIGFwZyksIDYtMyBTUiBJc2FpYWggSmVua2lucyAoOC4wIHBwZywgNC41IHJwZywgMi44IGFwZykgYW5kIDYtNSBKUiBHcmVnIERhdWVyICg5LjMgcHBnLCAzLjUgcnBnKS4gTGFja2FmZiByZXR1cm5lZCBmcm9tIGEgbmluZS1nYW1lIGFic2VuY2UgaW4gSmFudWFyeSBhbmQgcHJvbXB0bHkgZHJvcHBlZCAzNSBwb2ludHMgYWdhaW5zdCByaXZhbCBCb29rZXIsIHRoZW4gdG9yY2hlZCBDb2x1bWJ1cyBmb3IgMjcgKGluY2x1ZGluZyBmaXZlIDMtcG9pbnRlcnMpIGluIHRoZSBzdGF0ZS10aXRsZSBnYW1lLiBBbiBYLWZhY3RvciB3aWxsIGJlIHRoZSBtYXR1cmF0aW9uIG9mIDYtNiBTT1BIIExpYW0gTGFja2FmZi48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('Sm9obm55IExhY2thZmY='),'player_meta'=>base64_decode('Ni0wIFNS'),'player_note'=>base64_decode('SWxsaW5vaXMgU3RhdGU=')),array('player_name'=>base64_decode('SXNhaWFoIEplbmtpbnM='),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('TGlhbSBMYWNrYWZm'),'player_meta'=>base64_decode('Ni02IFNPUEg='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('R3JlZyBEYXVlcg=='),'player_meta'=>base64_decode('Ni01IEpS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('c3QtZnJhbmNlcy1hY2FkZW15'),
		'post_title'=>base64_decode('U3QuIEZyYW5jZXMgQWNhZGVteQ=='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('U3QuIEZyYW5jZXM='),
		'nickname'=>base64_decode('UGFudGhlcnM='),
		'city'=>base64_decode('QmFsdGltb3JlLCBNZC4='),
		'record'=>base64_decode('MzbigJM3'),
		'note'=>base64_decode('TUlBQSBDbGFzcyBBIHN0YXRlIHJ1bm5lci11cCAvIEJDTCBjaXR5IGNoYW1waW9u'),
		'is_local'=>false,
		'coach_name'=>base64_decode('TmljayBNeWxlcw=='),
		'long_bio'=>base64_decode('PHA+T25lIG9mIHRoZSBOb3J0aGVhc3QmIzgyMTc7cyBwcm91ZGVzdCBwcm9ncmFtcywgJiM4MjIwO0NoYXNlIFN0cmVldCYjODIyMTsgbWFrZXMgaXRzIGZvdXJ0aCBDaXR5IG9mIFBhbG1zIGFwcGVhcmFuY2UsIGJ1dCBpdHMgZmlyc3QgaW4gdGhlIDE2LXRlYW0gVHJhZGl0aW9uYWwgQnJhY2tldCBzaW5jZSAyMDA5LCBmcmVzaCBvZmYgd2lubmluZyBpdHMgMTJ0aCBCYWx0aW1vcmUgQ2F0aG9saWMgTGVhZ3VlIChCQ0wpIGNoYW1waW9uc2hpcC4gVGhlIHVuZGlzcHV0ZWQgbGVhZGVyIG9mIENvYWNoIE5pY2sgTXlsZXMmIzgyMTc7IGxhdGVzdCBncm91cCB3aWxsIGJlIDYtMSBTUiBUZXJlbmNlIEpvbmVzIElJSSAoMTcgcHBnKSwgd2hvIHNjb3JlZCAxOSBwb2ludHMgaW4gdGhlIDY3LTU1IEJDTCB0aXRsZS1nYW1lIHdpbiBvdmVyIE91ciBMYWR5IG9mIE1vdW50IENhcm1lbCBhdCBSZWl0eiBBcmVuYSBhbmQgaGFkIGEgc2Vhc29uLWhpZ2ggMjUgaW4gYSA2Ni02MCB2aWN0b3J5IGFnYWluc3QgQ2FsdmluIENvb2xpZGdlLCB3aGljaCBhbHNvIG1hcmtlZCBNeWxlcyYjODIxNzsgNDAwdGggd2luLiBCdXQgdGhlcmUgYXJlIHNvbWUgaW50cmlndWluZyB0cmFuc2ZlciBhcnJpdmFscyBpbiA2LTggSlIgRGF6bWlyIEdpbGVzLCBwb2ludCBndWFyZCBTUiBDYW1vbnRhZSBHcmlmZmluLCBKci4g4oCTIHdobyBpcyBiYWNrIGluIEJhbHRpbW9yZSBhZnRlciBwbGF5aW5nIGluIGxhc3QgeWVhciYjODIxNztzIENpdHkgb2YgUGFsbXMg4oCTIGFuZCBKZXJyZWxsIEh1cnQuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('VGVyZW5jZSBKb25lcyBJSUk='),'player_meta'=>base64_decode('Ni0xIFNS'),'player_note'=>base64_decode('RVNQTi04NSwgMjQ3U3BvcnRzLTcz'))),
	),
	array(
		'post_name'=>base64_decode('dGhvbWFzLWplZmZlcnNvbi1ocw=='),
		'post_title'=>base64_decode('VGhvbWFzIEplZmZlcnNvbiBIUw=='),
		'series'=>array(base64_decode('Y2xhc3NpYw==')),
		'short_name'=>base64_decode('VGhvbWFzIEplZmZlcnNvbg=='),
		'nickname'=>base64_decode('T3JhbmdlIFdhdmU='),
		'city'=>base64_decode('QnJvb2tseW4sIE4uWS4='),
		'record'=>base64_decode('MjDigJMxMA=='),
		'note'=>base64_decode('TllDIFBTQUwgY2l0eSBzZW1pZmluYWxpc3Q='),
		'is_local'=>false,
		'coach_name'=>base64_decode('TGF3cmVuY2UgIkJ1ZCIgUG9sbGFyZA=='),
		'long_bio'=>base64_decode('PHA+TG9uZy10aW1lIENpdHkgb2YgUGFsbXMgZmFucyBzdGlsbCByYXZlIGFib3V0IHRoZSBmaWdodCB0aGF0IExhd3JlbmNlICYjODIyMDtCdWQmIzgyMjE7IFBvbGxhcmQmIzgyMTc7cyBzcXVhZCBkaXNwbGF5ZWQgaW4gaXRzIDkxLTkwIGxvc3MgdG8gZXZlbnR1YWwgbmF0aW9uYWwgY2hhbXBpb24gQ2hpbm8gSGlsbHMgKENhbGlmLikgaW4gYSAyMDE1IGZpcnN0LXJvdW5kIGdhbWUsIGFuZCB0aGlzIHRlYW0gaXMgYnVpbHQgZnJvbSB0aGUgc2FtZSBtb2xkLCB3aXRoIGF0aGxldGljIGd1YXJkcyBhbmQgc3VmZm9jYXRpbmcgZGVmZW5zaXZlIHByZXNzdXJlLiBUaGV5IG1pZ2h0IG5vdCBiZSBob3VzZWhvbGQgbmFtZXMsIGJ1dCBuZXcgYXJyaXZhbCA2LTIgU1IgRHlsYW4gSGlja21hbiAoMTguMSBwcGcpLCA2LTAgU1IgS2VubmV0aCBNb29yZSAoOS42IHBwZywgNC40IHJwZykgYW5kIDUtMTAgU1IgUGFyaXMgUm9vdHMgKDcuNSBwcGcpLCBhbG9uZyB3aXRoIHRyYW5zZmVycyA2LTIgU1IgSnVzdGluIFJvZHJpZ3VleiBhbmQgNi0xIFNPUEggRWQgQ290YSwgSnIuICg5LjIgcHBnLCA0LjMgYXBnKSwgd2lsbCBhbGwgcGxheSBwcm9taW5lbnQgcm9sZXMuIFVwIGZyb250LCB0aGUgV2F2ZSB3aWxsIHJlbHkgdXBvbiBicmVha291dCBzbGVlcGVyIDYtNiBKUiBaaW9uIEF1c3RpbiBhbmQgNi01IEpSIEthbWFyaSBKb2huc29uLiBKZWZmZXJzb24gd2VudCBvbiBpbiAyMDE1LTE2IHRvIGNlbGVicmF0ZSBpdHMgZmlyc3QgUFNBTCB0aXRsZSBpbiA2MiB5ZWFycywgYmVhdGluZyBMaW5jb2xuIDkwLTYxIGF0IE1hZGlzb24gU3F1YXJlIEdhcmRlbiwgYW5kIHdvbiBhZ2FpbiBpbiAyMDI1IGJlZm9yZSBib3dpbmcgdG8gRWFnbGUtQnJvbnggaW4gbGFzdCBzZWFzb24mIzgyMTc7cyBzZW1pZmluYWxzLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('WmlvbiBBdXN0aW4='),'player_meta'=>base64_decode('Ni02IEpS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('SnVzdGluIFJvZHJpZ3Vleg=='),'player_meta'=>base64_decode('Ni0yIFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('ZHluYW1pYy1wcmVw'),
		'post_title'=>base64_decode('RHluYW1pYyBQcmVw'),
		'series'=>array(base64_decode('c2lnbmF0dXJl')),
		'short_name'=>base64_decode('RHluYW1pYyBQcmVw'),
		'nickname'=>base64_decode(''),
		'city'=>base64_decode('RGFsbGFzLCBUZXhhcw=='),
		'record'=>base64_decode('NDHigJM5'),
		'note'=>base64_decode('Q2hpcG90bGUgTmF0aW9uYWxzIHJ1bm5lci11cA=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('SmVybWFpbmUgTydOZWFs'),
		'long_bio'=>base64_decode('PHA+RHluYW1pYyBQcmVwIGlzIHByb2JhYmx5IGJlc3Qta25vd24gZm9yIGl0cyBmaWZ0aC15ZWFyIHNpZGVsaW5lIGJvc3MsIEplcm1haW5lIE8mIzgyMTc7TmVhbCwgd2hvIGF2ZXJhZ2VkIDEzLjIgcG9pbnRzIGFuZCA3LjIgcmVib3VuZHMgZm9yIHNldmVuIHRlYW1zIGR1cmluZyBhbiAxOC15ZWFyIE5CQSBjYXJlZXIuIEJ1dCBhcyB0aGUgYWNhZGVteSYjODIxNztzIGZvdW5kZXIgYW5kIGhlYWQgY29hY2gsIGhlIGhhcyBrZXB0IGhpcyB0ZWFtIGluIHRoZSBuYXRpb25hbC10aXRsZSBjb252ZXJzYXRpb24uIER5bmFtaWMmIzgyMTc7cyBleHBlY3RlZCBzaG93cGllY2UsIGNvbnNlbnN1cyBOby4gMSByZWNydWl0IE1hcmN1cyBTcGVhcnMsIEpyLiwgcmVjbGFzc2lmaWVkIGFuZCBpcyBvZmYgdG8gdGhlIFVuaXZlcnNpdHkgb2YgVGV4YXMsIGFsbG93aW5nIGEgc29saWQgcmVjcnVpdGluZyBjbGFzcyB0byB0YWtlIGNlbnRlciBzdGFnZSDigJMgZml2ZS1zdGFyIDIwMjggdHJhbnNmZXIgNi04IEpSIEJlbmphbWluIEJlcnJvdWV0ICgyMC41IHBwZywgMTIuNyBycGcpLCBPdmVydGltZSBFbGl0ZSBhcnJpdmFsIDYtNiBKUiBCbGF6ZSBKb2huc29uIGFuZCBBcml6b25hIFN0YXRlLWJvdW5kIDYtNyBTUiBIb3dhcmQgV2lsbGlhbXMsIGFuZCBNYXJ5bGFuZCBjb21taXQgNi0zIFNSIFBheXRvbiBKb25lcyAoMjAuMSBwcGcsIDUuMSBycGcsIDMgYXBnLCAyLjMgc3RlYWxzKS4gQmVycm91ZXQgcG93ZXJlZCBMYXR2aWEgdG8gaXRzIGZpcnN0LWV2ZXIgRklCQSBVMTYgRXVyb0Jhc2tldCBjaGFtcGlvbnNoaXAsIGF2ZXJhZ2luZyAyMy41IHBvaW50cyBhbmQgMTUgcmVib3VuZHMuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('SG93YXJkIFdpbGxpYW1z'),'player_meta'=>base64_decode('Ni03IFNS'),'player_note'=>base64_decode('QXJpem9uYSBTdC4gLyBFU1BOLTU1LCAyNDdTcG9ydHMtNTM=')),array('player_name'=>base64_decode('UGF5dG9uIEpvbmVz'),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode('TWFyeWxhbmQgLyBFU1BOLTY3LCAyNDdTcG9ydHMtMzc=')),array('player_name'=>base64_decode('QmVuamFtaW4gQmVycm91ZXQ='),'player_meta'=>base64_decode('Ni04IEpS'),'player_note'=>base64_decode('RVNQTi00LCAyNDdTcG9ydHMtMjE=')),array('player_name'=>base64_decode('QmxhemUgSm9obnNvbg=='),'player_meta'=>base64_decode('Ni02IEpS'),'player_note'=>base64_decode('RVNQTi0xNSwgMjQ3U3BvcnRzLTE1'))),
	),
	array(
		'post_name'=>base64_decode('cHJvbGlmaWMtcHJlcA=='),
		'post_title'=>base64_decode('UHJvbGlmaWMgUHJlcA=='),
		'series'=>array(base64_decode('c2lnbmF0dXJl')),
		'short_name'=>base64_decode('UHJvbGlmaWMgUHJlcA=='),
		'nickname'=>base64_decode('Q3Jldw=='),
		'city'=>base64_decode('Rm9ydCBMYXVkZXJkYWxlLCBGbGEu'),
		'record'=>base64_decode('MzjigJM0'),
		'note'=>base64_decode('Q2hpcG90bGUgTmF0aW9uYWxzIHF1YXJ0ZXJmaW5hbGlzdCAvIENPUCBTaWduYXR1cmUgU2VyaWVzIHJ1bm5lci11cA=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('UnlhbiBCZXJuYXJkaQ=='),
		'long_bio'=>base64_decode('PHA+V2hldGhlciBzcGVuZGluZyBoaXMgd2ludGVycyBpbiBGbG9yaWRhIG9yIE5hcGEgVmFsbGV5LCBoZWFkIGNvYWNoIFJ5YW4gQmVybmFyZGkgcHJvZHVjZXMgdGhlIHNhbWUgcmVzdWx0cyDigJMgaGF2aW5nIHdvbiBHcmluZCBTZXNzaW9uIFdvcmxkIENoYW1waW9uc2hpcHMgaW4gYWxsIGZvdXIgb2YgaGlzIHNlYXNvbnMgaW4gY2hhcmdlLiBUaGlzIHllYXImIzgyMTc7cyBDcmV3IHdpbGwgYmUgYW1vbmcgdGhlIGZhdm9yaXRlcyB0byBtYWtlIGl0IGZpdmUgYWZ0ZXIgYSByZXR1cm4gdHJpcCB0byBGb3J0IE15ZXJzIGZvciB0aGUgbW9zdCBzdGFyLXN0dWRkZWQgQ09QIFNpZ25hdHVyZSBTZXJpZXMgZXZlci4gQSBoaXN0b3JpYyByaW0tcHJvdGVjdGluZyB1bml0IHdpbGwgcGFpciBib3VuY3kgU0lBQSBSZWdpb25hbCB0b3VybmFtZW50IE1WUCA2LTExIFNSIExld2lzIFV2d28gKDExLjAgcHBnLCA5LjQgcnBnIGFuZCBhIHN0YWdnZXJpbmcgNi4wIGJsb2NrcyBwZXIgZ2FtZSBhdCB0aGUgTmlrZSBFWUJMIFBlYWNoIEphbSkgd2l0aCB0cmFuc2ZlciA3LTAgSlIgQmFtYmEgVG91cmF5IChJTUcgQWNhZGVteSksIHdoaWxlIGNyYWZ0eSBsZWZ0LWhhbmRlciA2LTQgU1IgTmFzaXIgQW5kZXJzb24gKDEzIHBwZywgOCBhcGcsIDUgcnBnLCA0IHN0ZWFscykgcmV0dXJucyB0byBwbGF5IGFuIGV2ZW4gbW9yZSBwcm9taW5lbnQgcm9sZS4gVGhlcmUgaXMgYW4gYXJyYXkgb2Ygb3RoZXIgaGlnaC1tYWpvciBvcHRpb25zLCBpbmNsdWRpbmcgNi03IFNSIE1hbGFjaGkgSm9yZGFuLCA2LTEgSlIgTWFjaGFpIFdoaXRlLCA2LTUgU1IgQnJheHRvbiBLZWF0aGxleSAoMzMuMiBwcGcsIDkuMCBycGcsIDQuNyBhcGcpIGFuZCByZXR1cm5pbmcgNi03IFNPUEggRHJheWRuZSBNY0RhbmllbC48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('TGV3aXMgVXZ3bw=='),'player_meta'=>base64_decode('Ni0xMSBTUg=='),'player_note'=>base64_decode('RVNQTi02LCAyNDdTcG9ydHMtNw==')),array('player_name'=>base64_decode('TmFzaXIgQW5kZXJzb24='),'player_meta'=>base64_decode('Ni00IFNS'),'player_note'=>base64_decode('RVNQTi0xMSwgMjQ3U3BvcnRzLTg=')),array('player_name'=>base64_decode('TWFsYWNoaSBKb3JkYW4='),'player_meta'=>base64_decode('Ni03IFNS'),'player_note'=>base64_decode('RVNQTi0xNiwgMjQ3U3BvcnRzLTIz')),array('player_name'=>base64_decode('QmFtYmEgVG91cmF5'),'player_meta'=>base64_decode('Ny0wIEpS'),'player_note'=>base64_decode('RVNQTi0zLCAyNDdTcG9ydHMtNQ==')),array('player_name'=>base64_decode('TWFjaGFpIFdoaXRl'),'player_meta'=>base64_decode('Ni0xIEpS'),'player_note'=>base64_decode('RVNQTi0yMSwgMjQ3U3BvcnRzLTE3')),array('player_name'=>base64_decode('RHJheWRuZSBNY0RhbmllbA=='),'player_meta'=>base64_decode('Ni03IFNPUEg='),'player_note'=>base64_decode('RVNQTi0y')),array('player_name'=>base64_decode('QnJheHRvbiBLZWF0aGxleQ=='),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('c291dGhlYXN0ZXJuLXByZXA='),
		'post_title'=>base64_decode('U291dGhlYXN0ZXJuIFByZXA='),
		'series'=>array(base64_decode('c2lnbmF0dXJl')),
		'short_name'=>base64_decode('U291dGhlYXN0ZXJu'),
		'nickname'=>base64_decode('RmFsY29ucw=='),
		'city'=>base64_decode('T3JsYW5kbywgRmxhLg=='),
		'record'=>base64_decode('NDHigJM5'),
		'note'=>base64_decode('R3JpbmQgU2Vzc2lvbiBOYXRpb25hbCBydW5uZXItdXA='),
		'is_local'=>false,
		'coach_name'=>base64_decode('RGF2aWQgUGVhdnk='),
		'long_bio'=>base64_decode('PHA+U0VQQSBidXJzdCBpbnRvIHByb21pbmVuY2UgYSB5ZWFyIGFnbyBhZnRlciBoaXJpbmcgRGF2aWQgUGVhdnkgKDE3Mi0zMSBhbmQgZm91ciBzdGF0ZSB0aXRsZXMgaW4gc2l4IHNlYXNvbnMgYXQgRHVuY2FudmlsbGUsIFRleGFzKSBhcyBpdHMgaGVhZCBjb2FjaCwgYW5kIG5vdyBleWVzIGV2ZW4gaGlnaGVyIGdvYWxzLCBwb3dlcmVkIGJ5IDYtMyBTUiBCZWNraGFtIEJsYWNrICgxNi40IHBwZywgOS42IGFwZywgNS40IHJwZyksIHRoZSBicm90aGVyIG9mIE9ybGFuZG8gTWFnaWMgZ3VhcmQgQW50aG9ueSBCbGFjaywgYW5kIDYtMTAgU1IgQy5KLiBSb3NzZXIgKDE2LjcgcHBnLCA2LjcgcnBnKSwgd2hvIGFyZSBib3RoIGNvbnNlbnN1cyBuYXRpb25hbCB0b3AtMyBzZW5pb3JzLiBUaGUgRmFsY29ucyBqdWdnbGVkIGxpbmV1cHMgdGhyb3VnaG91dCBtdWNoIG9mIHRoZSBzZWFzb24sIGJ1dCBzdGlsbCBzY29yZWQgd2lucyBvdmVyIE1vbnR2ZXJkZSBBY2FkZW15LCBJTUcgQWNhZGVteSBhbmQgUml2aWVyYSBQcmVwLCBiZWZvcmUgcHV0dGluZyB0b2dldGhlciBhIDE1LWdhbWUgd2lubmluZyBzdHJlYWsgdGhhdCBlbmRlZCBvbmx5IHdpdGggYSA2OC02MyBsb3NzIHRvIFByb2xpZmljIFByZXAg4oCTIGRlc3BpdGUgQmxhY2smIzgyMTc7cyAxNiBwb2ludHMgYW5kIDExIHJlYm91bmRzIOKAkyBpbiB0aGUgR3JpbmQgU2Vzc2lvbiBXb3JsZCBDaGFtcGlvbnNoaXAgZmluYWwuIEFub3RoZXIgaGlnaGx5IHJlZ2FyZGVkIHByb3NwZWN0IGlzIDYtNSBTUiBNYXJyaSBXZXNsZXkuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('QmVja2hhbSBCbGFjaw=='),'player_meta'=>base64_decode('Ni0zIFNS'),'player_note'=>base64_decode('RVNQTi0xLCAyNDdTcG9ydHMtMQ==')),array('player_name'=>base64_decode('Qy5KLiBSb3NzZXI='),'player_meta'=>base64_decode('Ni0xMCBTUg=='),'player_note'=>base64_decode('RVNQTi0zLCAyNDdTcG9ydHMtMg==')),array('player_name'=>base64_decode('TWFycmkgV2VzbGV5'),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode('RVNQTi03MCwgMjQ3U3BvcnRzLTgx'))),
	),
	array(
		'post_name'=>base64_decode('c3BpcmUtYWNhZGVteQ=='),
		'post_title'=>base64_decode('U1BJUkUgQWNhZGVteQ=='),
		'series'=>array(base64_decode('c2lnbmF0dXJl')),
		'short_name'=>base64_decode('U1BJUkU='),
		'nickname'=>base64_decode(''),
		'city'=>base64_decode('R2VuZXZhLCBPaGlv'),
		'record'=>base64_decode('MjnigJM1'),
		'note'=>base64_decode('Q2hpcG90bGUgTmF0aW9uYWxzIHF1YXJ0ZXJmaW5hbGlzdA=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('S2V2aW4gQm95bGU='),
		'long_bio'=>base64_decode('PHA+SGFsbCBvZiBGYW1lIGNvYWNoIEtldmluIEJveWxlICg5MDItMTcxIG92ZXJhbGwpLCBlbnRlcmluZyBoaXMgc2Vjb25kIHNlYXNvbiBhdCBTUElSRSBhZnRlciByZWxvY2F0aW5nIGZyb20gTW9udHZlcmRlIEFjYWRlbXksIG1ha2VzIGhpcyByZWNvcmQgMjFzdCBhcHBlYXJhbmNlIGF0IHRoZSBDaXR5IG9mIFBhbG1zIENsYXNzaWMg4oCTIGFuZCwgYXMgeW91JiM4MjE3O2QgYXNzdW1lLCBoZSBoYXMgYXNzZW1ibGVkIGEgdGFsZW50ZWQgcm9zdGVyIHRoYXQgaW5jbHVkZXMgdGhyZWUgdG9wLTE1IHNlbmlvcnMgYW5kIGEgdG9wLTUgc29waG9tb3JlLiBUaGUgbWFpbiBhdHRyYWN0aW9ucyBhcmUgNi01IFNSIEtpbmcgR2lic29uICgxNS4wIHBwZywgMy43IGFwZywgMy40IHJwZyksIGFsb25nIHdpdGggdHJhbnNmZXJzIDYtOCBTUiBNb3Vzc2EgS2FtaXNzb2tvLCA1LTExIFNSIE1pY2FoIEdvcmRvbiAoMjQuNyBwcGcsIDUuMyBycGcsIDUuMSBhcGcsIDIuOSBzdGVhbHMpIGFuZCA2LTEwIFNPUEggTWlndWVsIFNvdXNhLCB3aG8gcGxheWVkIHR3byB5ZWFycyBmb3IgVmFsZW5jaWEgQkMgaW4gU3BhaW4mIzgyMTc7cyBMaWdhIEFDQi4gRGVwdGggYWJvdW5kcywgbGVkIGJ5IEhvdXN0b24gdmVyYmFsIDYtMSBTUiBEYXJyZWxsIERhdmlzIGFuZCA2LTkgU1IgQ2hhcmxlcyBDaGllbmdnYW4gUHVyLiBCb3lsZSAoMzYzLTM0IGluIDE0IHllYXJzIGF0IE1vbnR2ZXJkZSkgaXMgYW4gdW5wcmVjZWRlbnRlZCA1OS0xNCBhdCB0aGUgQ2l0eSBvZiBQYWxtcyBhbmQgaXMgNy03IGluIENPUCBjaGFtcGlvbnNoaXAgZ2FtZXMuPC9wPgo='),
		'top_players'=>array(array('player_name'=>base64_decode('S2luZyBHaWJzb24='),'player_meta'=>base64_decode('Ni01IFNS'),'player_note'=>base64_decode('RVNQTi0xMywgMjQ3U3BvcnRzLTE2')),array('player_name'=>base64_decode('TW91c3NhIEthbWlzc29rbw=='),'player_meta'=>base64_decode('Ni04IFNS'),'player_note'=>base64_decode('RVNQTi0xNSwgMjQ3U3BvcnRzLTE5')),array('player_name'=>base64_decode('TWljYWggR29yZG9u'),'player_meta'=>base64_decode('NS0xMSBTUg=='),'player_note'=>base64_decode('RVNQTi0zMCwgMjQ3U3BvcnRzLTMz')),array('player_name'=>base64_decode('RGFycmVsbCBEYXZpcw=='),'player_meta'=>base64_decode('Ni0xIFNS'),'player_note'=>base64_decode('SG91c3RvbiAvIEVTUE4tNjEsIDI0N1Nwb3J0cy0zMQ==')),array('player_name'=>base64_decode('Q2hhcmxlcyBDaGllbmdnYW4gUHVy'),'player_meta'=>base64_decode('Ni05IFNS'),'player_note'=>base64_decode('RVNQTi04Nw==')),array('player_name'=>base64_decode('RGF2aWQgSm9obnNvbg=='),'player_meta'=>base64_decode('Ni00IFNPUEg='),'player_note'=>base64_decode('RVNQTi00')),array('player_name'=>base64_decode('TWFyY2VsZXMgRHVuY2Fu'),'player_meta'=>base64_decode('Ni01IEpS'),'player_note'=>base64_decode('MjQ3U3BvcnRzLTgy'))),
	),
	array(
		'post_name'=>base64_decode('Ym9jYS1jaWVnYS1ocw=='),
		'post_title'=>base64_decode('Qm9jYSBDaWVnYSBIUw=='),
		'series'=>array(base64_decode('c3Vuc2hpbmU=')),
		'short_name'=>base64_decode('Qm9jYSBDaWVnYQ=='),
		'nickname'=>base64_decode('UGlyYXRlcw=='),
		'city'=>base64_decode('U3QuIFBldGVyc2J1cmcsIEZsYS4='),
		'record'=>base64_decode('MTjigJMxMQ=='),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgNEEgc3RhdGUgc2VtaWZpbmFsaXN0'),
		'is_local'=>false,
		'coach_name'=>base64_decode('TWFycXVlbCBDYXNvbg=='),
		'long_bio'=>base64_decode('PHA+Qm9jYSBDaWVnYSBtaWdodCBqdXN0IGJlIHRoZSBtb3N0IGVudGVydGFpbmluZyB0ZWFtIGluIHRoZSBzdGF0ZSwgYXMgaGVyYWxkZWQgdHJhbnNmZXIgNi01IEpSIE5pamF1biBIYXJyaXMgKDIyLjcgcHBnLCA5LjQgcnBnLCAyLjIgYXBnLCAyLjMgc3RlYWxzKSBoYXMgam9pbmVkIGZvcmNlcyB3aXRoIGhlYWQgY29hY2ggTWFycXVlbCBDYXNvbiYjODIxNztzIHByb2dyYW0sIGNvbWluZyBvZmYgaXRzIGZpcnN0IEZpbmFsIEZvdXIgYXBwZWFyYW5jZSBpbiAyNCB5ZWFycy4gSGFycmlzJiM4MjE3OyBhcnJpdmFsIGluc3RhbnRseSBjcmVhdGVzIGEgJiM4MjIwO1Nob3d0aW1lJiM4MjIxOyBzY2VuYXJpbyB3aXRoIHJldHVybmluZyBzdGFyIDYtNiBTUiBBbnRob255IEJyb3duICgyMS40IHBwZywgNi41IHJwZywgMy41IGFwZywgMi4wIHN0ZWFscykgYW5kIGdpdmVzIHRoZSBQaXJhdGVzIGEgbmVhcmx5LXVuc3RvcHBhYmxlIGFiaWxpdHkgdG8gYXR0YWNrIHRoZSByaW0uIEFub3RoZXIga2V5IHJldHVybmluZyBjb250cmlidXRvciBpcyA1LTkgSlIgTWF0dGhldyBDYWJhc3NhICg5LjUgcHBnKS4gQnJvd24mIzgyMTc7cyAzNC1wb2ludCBwZXJmb3JtYW5jZSBwb3dlcmVkIEJvY2EgQ2llZ2EmIzgyMTc7cyBzZWNvbmQtaGFsZiBjb21lYmFjayBpbiBhIDYxLTU4IHVwc2V0IG9mIEdpYmJzIGluIHRoZSA0QS1SZWdpb24gMyBjaGFtcGlvbnNoaXAgZ2FtZS48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('QW50aG9ueSBCcm93bg=='),'player_meta'=>base64_decode('Ni02IFNS'),'player_note'=>base64_decode('RVNQTi05Mw==')),array('player_name'=>base64_decode('TmlqYXVuIEhhcnJpcw=='),'player_meta'=>base64_decode('Ni01IEpS'),'player_note'=>base64_decode('RVNQTi00MiwgMjQ3U3BvcnRzLTUy'))),
	),
	array(
		'post_name'=>base64_decode('Y29hdGVzdmlsbGUtaHM='),
		'post_title'=>base64_decode('Q29hdGVzdmlsbGUgSFM='),
		'series'=>array(base64_decode('c3Vuc2hpbmU=')),
		'short_name'=>base64_decode('Q29hdGVzdmlsbGU='),
		'nickname'=>base64_decode('UmVkIFJhaWRlcnM='),
		'city'=>base64_decode('Q29hdGVzdmlsbGUsIFBhLg=='),
		'record'=>base64_decode('MjPigJM4'),
		'note'=>base64_decode('UElBQSBDbGFzcyA2QSBzdGF0ZSByb3VuZCBvZiAzMg=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('Sm9obiBBbGxlbg=='),
		'long_bio'=>base64_decode('PHA+VGhlIHVsdGltYXRlICYjODIyMDtIb21ldG93biBIZXJvJiM4MjIxOyByZXNpZGVzIGFib3V0IDQwIG1pbGVzIHdlc3Qgb2YgUGhpbGFkZWxwaGlhLiBUaGF0JiM4MjE3O3Mgd2hlcmUgNi02IEpSIENvbHRvbiBIaWxsZXIgKDIzLjcgcHBnLCA2LjYgcnBnLCAzLjIgYXBnLCAzLjEgc3RlYWxzKSwgYSA0MC1wb2ludCB0aHJlYXQgZXZlcnkgdGltZSBoZSB0YWtlcyB0aGUgY291cnQsIGhhcyB0cmFuc2Zvcm1lZCBDb2F0ZXN2aWxsZSBpbnRvIGEgbXVzdC1zZWUgc3RvcCBmb3IgY29sbGVnZSBjb2FjaGVzIOKAkyB3aXRoIER1a2UsIEZsb3JpZGEsIEthbnNhcywgTm9ydGggQ2Fyb2xpbmEgYW5kIEtlbnR1Y2t5IGFsbCBpbiBob3QgcHVyc3VpdC4gSGlsbGVyIGVydXB0ZWQgZm9yIGEgY2FyZWVyLWhpZ2ggNDAgcG9pbnRzIGluIHRoZSBSZWQgUmFpZGVycyYjODIxNzsgOTAtNzkgT1QgdmljdG9yeSBvdmVyIEJpc2hvcCBTaGFuYWhhbiBpbiB0aGUgQ2hlcy1Nb250IExlYWd1ZSBjaGFtcGlvbnNoaXAgZ2FtZSBhbmQgbGVkIGhlYWQgY29hY2ggSm9obiBBbGxlbiYjODIxNztzIHNxdWFkIHRvIGEgRGlzdHJpY3QgMSBydW5uZXItdXAgZmluaXNoLiBBIGhhbGYtZG96ZW4gb3Igc28gaG9sZG92ZXJzIGZyb20gbGFzdCB5ZWFyIHNob3VsZCBiZSBiYWNrLCBpbmNsdWRpbmcgNi0yIFNSIEphaGxpbCBUaGVkZm9yZCwgNi0yIEpSIFlhc2lyIFR1cm5lciwgNS0xMSBTUiBKYWhtYWFkIFdpbGxpYW1zLCA2LTIgU1IgS2V2aW4gTm9ybWFuLCBhbmQgNi00IFNSIFBhcmlzIFBhcmtlci48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('Q29sdG9uIEhpbGxlcg=='),'player_meta'=>base64_decode('Ni02IEpS'),'player_note'=>base64_decode('RVNQTi0yLCAyNDdTcG9ydHMtMg=='))),
	),
	array(
		'post_name'=>base64_decode('ZWFnbGVzLWxhbmRpbmctY2hyaXN0aWFuLWFjYWQ='),
		'post_title'=>base64_decode('RWFnbGUncyBMYW5kaW5nIENocmlzdGlhbiBBY2FkLg=='),
		'series'=>array(base64_decode('c3Vuc2hpbmU=')),
		'short_name'=>base64_decode('RWFnbGUncyBMYW5kaW5n'),
		'nickname'=>base64_decode('Q2hhcmdlcnM='),
		'city'=>base64_decode('TWNEb25vdWdoLCBHYS4='),
		'record'=>base64_decode('MTnigJMxMg=='),
		'note'=>base64_decode('R0hTQSBDbGFzcyA0QSBRdWFkIDEgc2VtaWZpbmFsaXN0IC8gQ2xhc3MgNEEtUmVnaW9uIDIgY2hhbXBpb24='),
		'is_local'=>false,
		'coach_name'=>base64_decode('TG95ZCBBbmRyZXR0aQ=='),
		'long_bio'=>base64_decode('PHA+VGhlIG5hdGlvbiYjODIxNztzIE5vLiAxLXJhbmtlZCBwbGF5ZXIgaW4gaGlzIGNsYXNzLCA2LTcgU1IgQS5KLiBXaWxsaWFtcyAoMzEuOCBwcGcsIDEyLjcgcnBnLCA1LjQgYmxvY2tzKSwgd2FzIGEgZG9taW5hdGluZyBmb3JjZSBmcm9tIGJlZ2lubmluZyB0byBlbmQgbGFzdCB3aW50ZXIsIGZyb20gYSAzNC1wb2ludCwgMTUtcmVib3VuZCBlZmZvcnQgaW4gdGhlIHNlYXNvbiBvcGVuZXIgdG8gYSA1My8xOCBsaW5lIGluIEVMQ0EmIzgyMTc7cyA5MC03NiB2aWN0b3J5IG92ZXIgVW5pb24gR3JvdmUgaW4gdGhlIDRBLVJlZ2lvbiAyIGNoYW1waW9uc2hpcCBnYW1lLiBIZSBoYXMgc2luY2UgcmVjbGFzc2lmaWVkIHRvIGJlY29tZSB0aGUgbmF0aW9uJiM4MjE3O3MgTm8uIDUgc2VuaW9yIOKAkyBhbmQgaGVhZCBjb2FjaCBMb3lkIEFuZHJldHRpIGxvYWRlZCB1cCB3aXRoIG9mZnNlYXNvbiByZWluZm9yY2VtZW50cywgbm90YWJseSA2LTkgSlIgUGV0ZXIgSnVsaXVzICgxNSBwcGcsIDExIHJwZykgYW5kIDYtMyBKUiBDdWxlbiBCcm93bmUgKDI4IHBwZykuIEFub3RoZXIgYmlnIG1hbiwgTi5DLiBTdGF0ZSByZWNydWl0IDYtMTEgU1IgSmFtaWwgUm9iaW5zb24sIG1hZGUgdGhlIG1vdmUgZnJvbSBEdXRjaHRvd24gdG8gRUxDQSBhIHllYXIgYWdvLCBidXQgd2FzIHNpZGVsaW5lZCBieSBhIGJyb2tlbiBmb290LjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('QS5KLiBXaWxsaWFtcw=='),'player_meta'=>base64_decode('Ni03IFNS'),'player_note'=>base64_decode('RVNQTi01LCAyNDdTcG9ydHMtNQ==')),array('player_name'=>base64_decode('SmFtaWwgUm9iaW5zb24='),'player_meta'=>base64_decode('Ni0xMSBTUg=='),'player_note'=>base64_decode('Ti5DLiBTdGF0ZQ==')),array('player_name'=>base64_decode('UGV0ZXIgSnVsaXVz'),'player_meta'=>base64_decode('Ni05IEpS'),'player_note'=>base64_decode('RVNQTi01NCwgMjQ3U3BvcnRzLTU2')),array('player_name'=>base64_decode('Q3VsZW4gQnJvd25l'),'player_meta'=>base64_decode('Ni0z'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('bWFkaXNvbi1yaWRnZWxhbmQtYWNhZGVteQ=='),
		'post_title'=>base64_decode('TWFkaXNvbi1SaWRnZWxhbmQgQWNhZGVteQ=='),
		'series'=>array(base64_decode('c3Vuc2hpbmU=')),
		'short_name'=>base64_decode('TWFkaXNvbi1SaWRnZWxhbmQ='),
		'nickname'=>base64_decode('UGF0cmlvdHM='),
		'city'=>base64_decode('TWFkaXNvbiwgTWlzcy4='),
		'record'=>base64_decode('MzfigJMy'),
		'note'=>base64_decode('TUFJUyBNaWQtU291dGggb3ZlcmFsbCBjaGFtcGlvbg=='),
		'is_local'=>false,
		'coach_name'=>base64_decode('SGFycGVyIEh1ZG5hbGw='),
		'long_bio'=>base64_decode('PHA+TVJBIGJlZ2lucyBhIG5ldyBlcmEgdW5kZXIgZmlyc3QteWVhciBoZWFkIGNvYWNoIEhhcnBlciBIdWRuYWxsLCBhZnRlciB0aGUgcmV0aXJlbWVudCBvZiBSaWNoYXJkIER1ZWFzZSwgd2hvIHNwZW50IDQ0IHllYXJzIGF0IHRoZSBzY2hvb2wgYW5kIGlzIHRoZSBuYXRpb24mIzgyMTc7cyBhbGwtdGltZSwgdGhpcmQtd2lubmluZ2VzdCBjb2FjaCAoMSwyOTMtNDUyKS4gT2YgY291cnNlLCB0aGUgUGF0cmlvdHMmIzgyMTc7IHNob3dwaWVjZSByZW1haW5zIDYtOSBKUiBFcmljayBEYW1waWVyLCBKci4gKDE1LjkgcHBnLCAxMy4xIHJwZywgMi43IGFwZywgMi43IGJsb2NrcyksIHdob3NlIGNvbWJpbmF0aW9uIG9mIHBvd2VyIGFuZCBmaW5lc3NlIG1ha2UgaGltIG9uZSBvZiBBbWVyaWNhJiM4MjE3O3MgbW9zdCBjb3ZldGVkIHByb3NwZWN0cy4gSGUgaXMgdGhlIHNvbiBvZiBmb3JtZXIgMTYteWVhciBOQkEgdmV0ZXJhbiBFcmljayBEYW1waWVyLiBPdGhlciBjb250cmlidXRvcnMgaW5jbHVkZSB0aHJlZS15ZWFyIHN0YXJ0ZXIgNi0yIFNSIEphY2sgRGFsdG9uICg5LjIgcHBnLCA0LjEgcnBnKSBhbmQgcmVsaWFibGUgZ3VhcmQgNi0yIEpSIENhZWRlbiBIYXJ2ZXkgKDEwLjMgcHBnLCAyLjYgYXBnLCA1My1wZXJjZW50IHNob290ZXIpLiBNYWRpc29uLVJpZGdlbGFuZCBjbG9zZWQgd2l0aCAxOSBjb25zZWN1dGl2ZSB3aW5zLCBiZWF0aW5nIEphY2tzb24gQWNhZGVteSA2NS01MyBpbiB0aGUgTUFJUyB0aXRsZSBnYW1lIGJlaGluZCBEYW1waWVyJiM4MjE3O3MgMjUgcG9pbnRzLCAxMiBib2FyZHMgYW5kIGVpZ2h0IGJsb2Nrcy48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('RXJpY2sgRGFtcGllciwgSnIu'),'player_meta'=>base64_decode('Ni05IEpS'),'player_note'=>base64_decode('RVNQTi01LCAyNDdTcG9ydHMtOA==')),array('player_name'=>base64_decode('SmFjayBEYWx0b24='),'player_meta'=>base64_decode('Ni0yIFNS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('Q2FlZGVuIEhhcnZleQ=='),'player_meta'=>base64_decode('Ni0yIEpS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('Y2FwZS1jb3JhbC1ocw=='),
		'post_title'=>base64_decode('Q2FwZSBDb3JhbCBIUw=='),
		'series'=>array(base64_decode('dGlwb2Zm')),
		'short_name'=>base64_decode('Q2FwZSBDb3JhbA=='),
		'nickname'=>base64_decode('U2VhaGF3a3M='),
		'city'=>base64_decode('Q2FwZSBDb3JhbCwgRmxhLg=='),
		'record'=>base64_decode('MjPigJM1'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgNUEtUmVnLiAzIHF1YXJ0ZXJmaW5hbGlzdA=='),
		'is_local'=>true,
		'coach_name'=>base64_decode('Q2hhcmxleSBDaXByaWFuaQ=='),
		'long_bio'=>base64_decode('PHA+Q29hY2ggQ2hhcmxleSBDaXByaWFuaSYjODIxNztzIHNxdWFkIG1hZGUgYW4gdW5leHBlY3RlZCBDaXR5IG9mIFBhbG1zIGFwcGVhcmFuY2UgbGFzdCBEZWNlbWJlciwgc3RlcHBpbmcgaW4gb24gbGVzcyB0aGFuIGEgd2VlayYjODIxNztzIG5vdGljZSB0byBwbGF5IE93YXNzbyAoT2tsYS4pIGluIGEgQ2hhbGxlbmdlIFJvdW5kIGdhbWUgb24gdGhlIHRvdXJuYW1lbnQmIzgyMTc7cyBmaW5hbCBkYXkuIE5vdywgdGhlIFNlYWhhd2tzIGFyZSB0aGUgb3BlbmluZyBhY3QsIGxlZCBieSByZXR1cm5pbmcgNi0zIEpSIEppb3Zhbm5pIExlZ3JvcyAoMTEuNiBwcGcsIDUuMyBycGcsIDIuNCBhcGcpIGFuZCB0cmFuc2ZlciA2LTQgU09QSCBKYXlkZW4gTGFiYmUgKDcuOCBwcGcsIDUuNCBycGcpLiBDYXBlIENvcmFsIGlzIDEyLTE4IGluIDEyIENpdHkgb2YgUGFsbXMgQ2xhc3NpY3MsIGJ1dCBoYWRuJiM4MjE3O3QgcGxheWVkIGEgdG91cm5hbWVudCBnYW1lIGluIDIwIHllYXJzIHVudGlsIGxhc3Qgc2Vhc29uLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('SmlvdmFubmkgTGVncm9z'),'player_meta'=>base64_decode('Ni0zIEpS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('SmF5ZGVuIExhYmJl'),'player_meta'=>base64_decode('Ni00IFNPUEg='),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('cGFsbWV0dG8tcmlkZ2UtaHM='),
		'post_title'=>base64_decode('UGFsbWV0dG8gUmlkZ2UgSFM='),
		'series'=>array(base64_decode('dGlwb2Zm')),
		'short_name'=>base64_decode('UGFsbWV0dG8gUmlkZ2U='),
		'nickname'=>base64_decode('QmVhcnM='),
		'city'=>base64_decode('TmFwbGVzLCBGbGEu'),
		'record'=>base64_decode('MTnigJM5'),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgNkEtUmVnLiAzIHF1YXJ0ZXJmaW5hbGlzdA=='),
		'is_local'=>true,
		'coach_name'=>base64_decode('Sm9obiBTb2xhaw=='),
		'long_bio'=>base64_decode('PHA+T25lIG9mIENvbGxpZXIgQ291bnR5JiM4MjE3O3MgZWFzdGVybm1vc3QgcHVibGljIGhpZ2ggc2Nob29scyBoYXMgcXVpZXRseSBidWlsdCBhIHNvbGlkIHByb2dyYW0gdW5kZXIgaXRzIHNpeHRoLXllYXIgaGVhZCBjb2FjaCwgSm9obiBTb2xhayAoOTQtNDAgd2l0aCB0aHJlZSBkaXN0cmljdCB0aXRsZXMgYXQgUmlkZ2UsIDMyLTQ2IGluIHRocmVlIHNlYXNvbnMgYXQgQ3lwcmVzcyBMYWtlKS4gVGhpcyB5ZWFyJiM4MjE3O3MgQmVhcnMsIHdoaWxlIHN0aWxsIHZlcnkgeW91bmcsIHdpbGwgcmVseSBoZWF2aWx5IHVwb24gcmV0dXJuaW5nIHN0YXJ0ZXIgNi0yIEpSIEV1Z2VuZSBNY0NyYXkgKDEzLjAgcHBnLCA0LjMgcnBnLCAzLjUgYXBnKSwgYWxvbmcgd2l0aCBpbXBhY3QgYXJyaXZhbHMgNS0xMCBTT1BIIENvcmJhbiBDb3BlbGFuZCAoMTUuOSBwcGcsIDQuMSBycGcsIDMuNCBhcGcpIGFuZCBoaXMgeW91bmdlciBicm90aGVyLCA1LTcgRlJFU0ggQmxhaXNlIENvcGVsYW5kICg2LjAgcHBnLCAxLjUgYXBnKS48L3A+Cg=='),
		'top_players'=>array(array('player_name'=>base64_decode('RXVnZW5lIE1jQ3JheQ=='),'player_meta'=>base64_decode('Ni0yIEpS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('Q29yYmluIENvcGVsYW5k'),'player_meta'=>base64_decode('NS0xMCBTT1BI'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('YXVicmV5LXJvZ2Vycy1ocw=='),
		'post_title'=>base64_decode('QXVicmV5IFJvZ2VycyBIUw=='),
		'series'=>array(base64_decode('dGhpbWxhcg==')),
		'short_name'=>base64_decode('QXVicmV5IFJvZ2Vycw=='),
		'nickname'=>base64_decode('UGF0cmlvdHM='),
		'city'=>base64_decode('TmFwbGVzLCBGbGEu'),
		'record'=>base64_decode('MTTigJMxNA=='),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgNEEtUmVnLiA0IHF1YXJ0ZXJmaW5hbGlzdA=='),
		'is_local'=>true,
		'coach_name'=>base64_decode('QW50aG9ueSBCb25uZXI='),
		'long_bio'=>base64_decode('PHA+VGhlIGZvdXJ0aC15ZWFyIHB1YmxpYyBzY2hvb2wgd2FzIHRoZSBmaXJzdCB0byBvcGVuIGl0cyBkb29ycyBpbiBDb2xsaWVyIENvdW50eSBpbiAxOSB5ZWFycywgYW5kIG1ha2VzIGl0cyBDaXR5IG9mIFBhbG1zIGRlYnV0IHVuZGVyIGhlYWQgY29hY2ggQW50aG9ueSBCb25uZXIsIHdobyBwbGF5ZWQgc2l4IHNlYXNvbnMgaW4gdGhlIE5CQSBhZnRlciBiZWNvbWluZyBTYWludCBMb3VpcyBVbml2ZXJzaXR5JiM4MjE3O3MgYWxsLXRpbWUgbGVhZGluZyBzY29yZXIgYW5kIGxlYWRpbmcgbGVnZW5kYXJ5IFZhc2hvbiBIaWdoIHRvIHR3byBvZiBpdHMgMTYgc3RhdGUgY2hhbXBpb25zaGlwcyBzaW5jZSAxOTcxLiBIaXMgc29uLCB0cmFuc2ZlciA2LTggU1IgQnJvY2sgQmFzcy1Cb25uZXIgKDIwLjEgcHBnLCA5LjQgcnBnIGluIDE0IGdhbWVzKSwgaXMgU1cgRmxvcmlkYSYjODIxNztzIHRvcCByZWNydWl0IGFuZCBvbmUgb2YgRVNQTi5jb20mIzgyMTc7cyB0b3AgMTQ0IHNlbmlvcnMgbmF0aW9uYWxseSwgYW5kIHdpbGwgcmVjZWl2ZSBzdXBwb3J0IGZyb20gNi05IERlYW4gQ2FybmV2YWxlLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('QnJvY2sgQmFzcy1Cb25uZXI='),'player_meta'=>base64_decode('Ni04IFNS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('RGVhbiBDYXJuZXZhbGU='),'player_meta'=>base64_decode('Ni05IFNS'),'player_note'=>base64_decode(''))),
	),
	array(
		'post_name'=>base64_decode('YmlzaG9wLXZlcm90LWhz'),
		'post_title'=>base64_decode('QmlzaG9wIFZlcm90IEhT'),
		'series'=>array(base64_decode('dGhpbWxhcg==')),
		'short_name'=>base64_decode('QmlzaG9wIFZlcm90'),
		'nickname'=>base64_decode('VmlraW5ncw=='),
		'city'=>base64_decode('Rm9ydCBNeWVycywgRmxhLg=='),
		'record'=>base64_decode('MTHigJMxNw=='),
		'note'=>base64_decode('RkhTQUEgQ2xhc3MgM0EtUmVnLiAzIHF1YXJ0ZXJmaW5hbGlzdCAvIHRocmVlLXRpbWUgVGhpbWxhciBUcmlidXRlIGNoYW1waW9u'),
		'is_local'=>true,
		'coach_name'=>base64_decode('TWF0dCBIZXJ0aW5n'),
		'long_bio'=>base64_decode('PHA+VGhlIHRocmVlLXRpbWUgcmVpZ25pbmcgVGhpbWxhciBUcmlidXRlIGNoYW1waW9uIHJldHVybnMgdG8gZGVmZW5kIHRoZSB0cm9waHksIGJvYXN0aW5nIHNvbWUgc2l6ZSAoYWx0aG91Z2ggaW5qdXJlZCA2LTggU09QSCBEZWUgRmxldGNoZXImIzgyMTc7cyAxMi41IHBwZyAmIzAzODsgNy44IHJwZyBhcmUgbWlzc2luZyB1bnRpbCBhdCBsZWFzdCBKYW51YXJ5KSBhbmQgZXhwZXJpZW5jZS4gSW4gdGhlIG1lYW50aW1lLCBoZWFkIGNvYWNoIE1hdHQgSGVydGluZyAoNTE3LTMzMSBpbiAzMCBzZWFzb25zLCAyNyBvZiB0aGVtIGF0IEJpc2hvcCBWZXJvdCkgY2FuIGxlYW4gb24gaGlzIHRocmVlIG90aGVyIHJldHVybmluZyBzdGFydGVycyDigJMgNi00IEpSIEp1bGl1cyBDYWxpeHRlICgxMCBwcGcsIDcuNCBycGcpLCA2LTYgU09QSCBLeW1hbmkgTml4b24gKDggcHBnLCA1IHJwZykgYW5kIDYtMiBTUiBBcnJpZSBEYXZpcyAoOCBwcGcsIDIuNSBycGcpLiBUaGUgVmlraW5ncyB3ZXJlIDQtNDAgaW4gMjQgQ2l0eSBvZiBQYWxtcyBhcHBlYXJhbmNlcyBmcm9tIDE5NzMtMjAxMywgYnV0IGhhdmUgYmVhdGVuIEZvcnQgTXllcnMgNTgtMzksIENoYXJsb3R0ZSA1OS00MyBhbmQgQmFycm9uIENvbGxpZXIgNzUtNTQgaW4gdGhlIHBhc3QgdGhyZWUgVGhpbWxhciBUcmlidXRlIGdhbWVzLjwvcD4K'),
		'top_players'=>array(array('player_name'=>base64_decode('RGVlIEZsZXRjaGVy'),'player_meta'=>base64_decode('Ni04IFNPUEg='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('S3ltYW5pIE5peG9u'),'player_meta'=>base64_decode('Ni02IFNPUEg='),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('QXJyaWUgRGF2aXMsIEpyLg=='),'player_meta'=>base64_decode('Ni0yIEpS'),'player_note'=>base64_decode('')),array('player_name'=>base64_decode('SnVsaXVzIENhbGl4dGU='),'player_meta'=>base64_decode('Ni00IEpS'),'player_note'=>base64_decode(''))),
	),
);
// The 14 games that got created on production with empty home/away because
// the team lookup failed. Keyed by game_number (which WAS set correctly).
$cop_broken_games = array(
	1  => array( 'home' => 'cape-coral-hs', 'away' => 'palmetto-ridge-hs' ),
	2  => array( 'home' => 'providence-school', 'away' => 'st-frances-academy' ),
	3  => array( 'home' => 'calvary-christian-hs', 'away' => 'thomas-jefferson-hs' ),
	4  => array( 'home' => 'lehigh-senior-hs', 'away' => 'greensboro-day-school' ),
	5  => array( 'home' => 'montverde-academy', 'away' => 'fleming-island-hs' ),
	7  => array( 'home' => 'sarasota-hs', 'away' => 'la-lumiere-school' ),
	8  => array( 'home' => 'bartlett-hs', 'away' => 'riviera-prep' ),
	9  => array( 'home' => 'boca-ciega-hs', 'away' => 'coatesville-hs' ),
	10 => array( 'home' => 'eagles-landing-christian-acad', 'away' => 'madison-ridgeland-academy' ),
	11 => array( 'home' => 'columbus-hs', 'away' => 'millennium-hs' ),
	12 => array( 'home' => 'img-academy', 'away' => 'carter-hs' ),
	17 => array( 'home' => 'bishop-verot-hs', 'away' => 'aubrey-rogers-hs' ),
	22 => array( 'home' => 'prolific-prep', 'away' => 'dynamic-prep' ),
	23 => array( 'home' => 'southeastern-prep', 'away' => 'spire-academy' ),
);

// The 5 Premiere teams that should be the SAME record as a Classic team.
// 'premiere_title' is the exact post_title the duplicate was created with;
// 'classic_post_name' is the real team's post_name (now being created above).
$cop_premiere_merge = array(
	array( 'premiere_title' => 'Lehigh Senior HS (Fla.)', 'classic_post_name' => 'lehigh-senior-hs' ),
	array( 'premiere_title' => 'Sarasota HS (Fla.)', 'classic_post_name' => 'sarasota-hs' ),
	array( 'premiere_title' => 'Bishop Verot HS (Fla.)', 'classic_post_name' => 'bishop-verot-hs' ),
	array( 'premiere_title' => 'Cape Coral HS (Fla.)', 'classic_post_name' => 'cape-coral-hs' ),
	array( 'premiere_title' => 'Aubrey Rogers HS (Fla.)', 'classic_post_name' => 'aubrey-rogers-hs' ),
);

add_action( 'admin_notices', 'cop_fix_2026_admin_notice' );
function cop_fix_2026_admin_notice() {
	if ( get_option( 'cop_fix_2026_teams_games_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=cop_run_fix_2026' ), 'cop_run_fix_2026' );
	echo '<div class="notice notice-error"><p><strong>City of Palms 2026 repair available.</strong> ';
	echo 'Creates the 28 Classic teams that failed to create last time, fixes the 14 games that got created with no home/away team, and merges the 5 duplicate Premiere teams into the real Classic team records. Runs once, reports exactly what it did, then removes itself from the theme.</p><p>';
	echo '<a href="' . esc_url( $url ) . '" class="button button-primary" onclick="return confirm(\'Run the 2026 repair now? This writes to the live database and cannot be undone by clicking again.\');">Run repair</a>';
	echo '</p></div>';
}

add_action( 'admin_post_cop_run_fix_2026', 'cop_run_fix_2026' );
function cop_run_fix_2026() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'cop_run_fix_2026' );

	if ( get_option( 'cop_fix_2026_teams_games_done' ) ) {
		wp_die( 'Already run — see the option cop_fix_2026_teams_games_done for the prior log.' );
	}

	set_time_limit( 180 );

	global $cop_full_teams, $cop_broken_games, $cop_premiere_merge;

	$log = array();
	$year_term = get_term_by( 'slug', '2026', 'cop_year' );

	// ---- 1. Create the 28 missing teams (idempotent: skip if it somehow already exists) ----
	$slug_to_id = array();
	foreach ( $cop_full_teams as $t ) {
		$existing = get_page_by_path( $t['post_name'], OBJECT, 'cop_team' );
		if ( $existing ) {
			$slug_to_id[ $t['post_name'] ] = $existing->ID;
			$log[] = "team {$t['post_name']}: already exists as post {$existing->ID}, skipped create";
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'   => 'cop_team',
			'post_status' => 'publish',
			'post_title'  => $t['post_title'],
			'post_name'   => $t['post_name'],
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$log[] = "FAILED to create team {$t['post_name']}: " . ( is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error' );
			continue;
		}

		update_field( 'short_name', $t['short_name'], $post_id );
		update_field( 'nickname', $t['nickname'], $post_id );
		update_field( 'city', $t['city'], $post_id );
		update_field( 'record', $t['record'], $post_id );
		update_field( 'note', $t['note'], $post_id );
		update_field( 'is_local', $t['is_local'], $post_id );
		update_field( 'coach_name', $t['coach_name'], $post_id );
		update_field( 'long_bio', $t['long_bio'], $post_id );
		update_field( 'top_players', $t['top_players'], $post_id );

		if ( ! empty( $t['series'] ) ) {
			wp_set_object_terms( $post_id, $t['series'], 'cop_series', false );
		}
		if ( $year_term ) {
			wp_set_object_terms( $post_id, (int) $year_term->term_id, 'cop_year', false );
		}

		$slug_to_id[ $t['post_name'] ] = $post_id;
		$log[] = "team {$t['post_name']}: CREATED post {$post_id} ({$t['post_title']})";
	}

	// ---- 2. Fix the 14 broken games ----
	$games = get_posts( array( 'post_type' => 'cop_game', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
	$games_by_number = array();
	foreach ( $games as $gp ) {
		$n = get_field( 'game_number', $gp->ID );
		if ( $n ) {
			$games_by_number[ (int) $n ] = $gp->ID;
		}
	}

	foreach ( $cop_broken_games as $n => $pair ) {
		if ( ! isset( $games_by_number[ $n ] ) ) {
			$log[] = "game #{$n}: no post found with this game_number — skipped";
			continue;
		}
		$post_id = $games_by_number[ $n ];

		$current_home = get_field( 'home_team', $post_id );
		if ( $current_home ) {
			$log[] = "game #{$n} (post {$post_id}): already has a home_team set — left untouched, not re-fixed";
			continue;
		}

		$home_id = isset( $slug_to_id[ $pair['home'] ] ) ? $slug_to_id[ $pair['home'] ] : null;
		$away_id = isset( $slug_to_id[ $pair['away'] ] ) ? $slug_to_id[ $pair['away'] ] : null;

		if ( ! $home_id || ! $away_id ) {
			$log[] = "game #{$n} (post {$post_id}): FAILED — couldn't resolve team id(s) for {$pair['home']}/{$pair['away']}";
			continue;
		}

		update_field( 'home_team', $home_id, $post_id );
		update_field( 'away_team', $away_id, $post_id );
		wp_update_post( array(
			'ID'         => $post_id,
			'post_title' => get_the_title( $home_id ) . ' vs ' . get_the_title( $away_id ),
		) );

		$log[] = "game #{$n} (post {$post_id}): FIXED — home={$home_id}, away={$away_id}";
	}

	// ---- 3. Merge the 5 duplicate Premiere teams into the real Classic teams ----
	foreach ( $cop_premiere_merge as $m ) {
		$dup = get_page_by_title( $m['premiere_title'], OBJECT, 'cop_team' );
		$real_id = isset( $slug_to_id[ $m['classic_post_name'] ] ) ? $slug_to_id[ $m['classic_post_name'] ] : null;

		if ( ! $dup ) {
			$log[] = "merge {$m['premiere_title']}: no duplicate post found — nothing to merge";
			continue;
		}
		if ( ! $real_id ) {
			$log[] = "merge {$m['premiere_title']}: FAILED — real team {$m['classic_post_name']} not found";
			continue;
		}

		$premiere_games = get_posts( array(
			'post_type'      => 'cop_premiere_game',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
		) );

		$repointed = 0;
		foreach ( $premiere_games as $pg ) {
			$h = get_field( 'home_team', $pg->ID );
			$a = get_field( 'away_team', $pg->ID );
			$hid = is_object( $h ) ? $h->ID : $h;
			$aid = is_object( $a ) ? $a->ID : $a;

			if ( $hid == $dup->ID ) {
				update_field( 'home_team', $real_id, $pg->ID );
				$repointed++;
			}
			if ( $aid == $dup->ID ) {
				update_field( 'away_team', $real_id, $pg->ID );
				$repointed++;
			}
		}

		wp_trash_post( $dup->ID );
		$log[] = "merge {$m['premiere_title']} (post {$dup->ID}) -> {$m['classic_post_name']} (post {$real_id}): repointed {$repointed} premiere_game reference(s), trashed duplicate";
	}

	update_option( 'cop_fix_2026_teams_games_done', array(
		'when' => current_time( 'mysql' ),
		'log'  => $log,
	) );

	$self_destruct_ok = cop_fix_2026_self_destruct();

	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><meta charset="utf-8"><title>2026 repair — done</title>';
	echo '<body style="font:14px/1.5 -apple-system,sans-serif;max-width:860px;margin:40px auto;padding:0 20px">';
	echo '<h1>2026 team/game repair complete</h1>';
	echo '<p>' . count( $log ) . ' line(s) below. Self-cleanup ' . ( $self_destruct_ok ? 'succeeded — this file and its require_once line are gone.' : 'did <strong>not</strong> fully succeed — the option flag still prevents a re-run, but you should manually delete inc/fix-2026-teams-games.php and its require_once line from functions.php.' ) . '</p>';
	echo '<pre style="background:#f3f3f3;padding:16px;white-space:pre-wrap">' . esc_html( implode( "\n", $log ) ) . '</pre>';
	echo '<p><a href="' . esc_url( admin_url() ) . '">&larr; Back to wp-admin</a></p>';
	echo '</body>';
	exit;
}

function cop_fix_2026_self_destruct() {
	$theme_dir      = get_stylesheet_directory();
	$functions_file = $theme_dir . '/functions.php';
	$this_file      = $theme_dir . '/inc/fix-2026-teams-games.php';
	$needle         = "require_once get_stylesheet_directory() . '/inc/fix-2026-teams-games.php';";
	$functions_ok   = true;
	$file_ok        = true;

	if ( file_exists( $functions_file ) && is_writable( $functions_file ) ) {
		$contents = file_get_contents( $functions_file );
		if ( false !== strpos( $contents, $needle ) ) {
			$contents = str_replace( $needle . "\n", '', $contents );
			$contents = str_replace( $needle, '', $contents );
			$functions_ok = ( false !== file_put_contents( $functions_file, $contents ) );
		}
	} else {
		$functions_ok = false;
	}

	if ( file_exists( $this_file ) ) {
		$file_ok = @unlink( $this_file );
	}

	return $functions_ok && $file_ok;
}
