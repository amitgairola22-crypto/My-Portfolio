<?php
defined( 'ABSPATH' ) || exit;

$sfp_name    = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
$sfp_role    = function_exists( 'get_field' ) ? ( get_field( 'hero_role', 'option' ) ?: 'PHP & WordPress Developer' ) : 'PHP & WordPress Developer';
$sfp_heading = function_exists( 'get_field' ) ? ( get_field( 'hero_heading', 'option' ) ?: 'Building WordPress<br>Solutions That Scale.' ) : 'Building WordPress<br>Solutions That Scale.';
$sfp_sub     = function_exists( 'get_field' ) ? ( get_field( 'hero_subtext', 'option' ) ?: 'Custom themes, plugins, REST APIs &amp; AI-powered workflows. PHP &amp; WordPress Developer at Digital Suntech, Chandigarh.' ) : 'Custom themes, plugins, REST APIs &amp; AI-powered workflows. PHP &amp; WordPress Developer at Digital Suntech, Chandigarh.';
$sfp_cta1_label = function_exists( 'get_field' ) ? ( get_field( 'hero_cta1_label', 'option' ) ?: 'View my work' ) : 'View my work';
$sfp_cta1_href  = function_exists( 'get_field' ) ? ( get_field( 'hero_cta1_href', 'option' ) ?: '/projects/' ) : '/projects/';
$sfp_cta2_label = function_exists( 'get_field' ) ? ( get_field( 'hero_cta2_label', 'option' ) ?: 'Get in touch' ) : 'Get in touch';
$sfp_cta2_href  = function_exists( 'get_field' ) ? ( get_field( 'hero_cta2_href', 'option' ) ?: '/contact/' ) : '/contact/';

$sfp_tags_raw = function_exists( 'get_field' ) ? get_field( 'hero_tags', 'option' ) : array();
if ( ! $sfp_tags_raw ) {
	$sfp_tags_raw = array(
		array( 'label' => 'WordPress',  'icon' => '' ),
		array( 'label' => 'PHP',        'icon' => '' ),
		array( 'label' => 'Astro',      'icon' => '' ),
		array( 'label' => 'REST API',   'icon' => '' ),
		array( 'label' => 'Gutenberg',  'icon' => '' ),
		array( 'label' => 'n8n',        'icon' => '' ),
		array( 'label' => 'CI/CD',      'icon' => '' ),
	);
}
// Split name for typographic treatment + GSAP letter reveal
$sfp_name_parts = explode( ' ', trim( $sfp_name ), 2 );
$sfp_first_name = $sfp_name_parts[0] ?? $sfp_name;
$sfp_last_name  = $sfp_name_parts[1] ?? '';

// Build letter spans for GSAP reveal — guard against redeclaration
if ( ! function_exists( 'sfp_letter_spans' ) ) {
function sfp_letter_spans( $word ) {
	$output = '';
	$chars  = function_exists( 'mb_str_split' ) ? mb_str_split( $word ) : str_split( $word );
	$i      = 0;
	foreach ( $chars as $char ) {
		if ( $char === ' ' ) {
			$output .= '<span class="sfp-hero__letter sfp-hero__letter--space" aria-hidden="true">&nbsp;</span>';
		} else {
			// --i drives the CSS stagger delay when GSAP is absent
			$output .= '<span class="sfp-hero__letter" aria-hidden="true" style="--i:' . $i . '">' . esc_html( $char ) . '</span>';
			$i++;
		}
	}
	return $output;
}
} // end if !function_exists
?>
<section class="sfp-hero alignfull">
	<div class="sfp-hero__inner">
		<div class="sfp-hero__content">

			<p class="sfp-hero__eyebrow">
				<?php echo esc_html( $sfp_role ); ?>
			</p>

			<h1 class="sfp-hero__heading sfp-display" aria-label="<?php echo esc_attr( $sfp_name ); ?>">
				<span class="sfp-hero__word">
					<?php echo sfp_letter_spans( $sfp_first_name ); // phpcs:ignore -- output escaped inside ?>
				</span>
				<?php if ( $sfp_last_name ) : ?><br>
				<strong>
					<span class="sfp-hero__word">
						<?php echo sfp_letter_spans( $sfp_last_name ); // phpcs:ignore ?>
					</span>
				</strong>
				<?php endif; ?>
			</h1>

			<div class="sfp-hero__meta">
				<span class="sfp-hero__role-label">PHP &amp; WordPress Developer</span>
				<span class="sfp-hero__meta-sep" aria-hidden="true"></span>
				<span class="sfp-hero__location-label">Chandigarh, India</span>
			</div>

			<p class="sfp-hero__sub"><?php echo wp_kses_post( $sfp_sub ); ?></p>

			<div class="sfp-hero__actions">
				<a class="sfp-btn-brand" href="<?php echo esc_url( home_url( $sfp_cta1_href ) ); ?>"><?php echo esc_html( $sfp_cta1_label ); ?></a>
				<a class="sfp-btn-ghost" href="<?php echo esc_url( home_url( $sfp_cta2_href ) ); ?>"><?php echo esc_html( $sfp_cta2_label ); ?></a>
			</div>

			<div class="sfp-hero__tags">
				<?php foreach ( $sfp_tags_raw as $sfp_t ) : ?>
					<span class="sfp-tag"><?php echo esc_html( $sfp_t['label'] ); ?></span>
				<?php endforeach; ?>
			</div>

		</div>

		<div class="sfp-hero__visual" aria-hidden="true">
			<!-- Energy rings — animated via GSAP on scroll, clipped by hero overflow:hidden -->
			<div class="sfp-hero__rings" aria-hidden="true">
				<div class="sfp-hero__ring sfp-hero__ring--1"></div>
				<div class="sfp-hero__ring sfp-hero__ring--2"></div>
				<div class="sfp-hero__ring sfp-hero__ring--3"></div>
			</div>
			<div class="sfp-hero__code-window">
				<div class="sfp-hero__code-bar">
					<span class="sfp-hero__dot sfp-hero__dot--red"></span>
					<span class="sfp-hero__dot sfp-hero__dot--yellow"></span>
					<span class="sfp-hero__dot sfp-hero__dot--green"></span>
					<span class="sfp-hero__code-filename">developer.php</span>
				</div>
				<pre class="sfp-hero__code sfp-mono"><code><span class="sfp-code__tag">&lt;?php</span>

<span class="sfp-code__kw">class</span> <span class="sfp-code__prop">Developer</span> {
  <span class="sfp-code__kw">public</span> <span class="sfp-code__kw">string</span> <span class="sfp-code__prop">$name</span>      = <span class="sfp-code__str">'<?php echo esc_html( $sfp_name ); ?>'</span>;
  <span class="sfp-code__kw">public</span> <span class="sfp-code__kw">string</span> <span class="sfp-code__prop">$company</span>   = <span class="sfp-code__str">'Digital Suntech'</span>;
  <span class="sfp-code__kw">public</span> <span class="sfp-code__kw">string</span> <span class="sfp-code__prop">$location</span>  = <span class="sfp-code__str">'Chandigarh, IN'</span>;
  <span class="sfp-code__kw">public</span> <span class="sfp-code__kw">bool</span>   <span class="sfp-code__prop">$available</span> = <span class="sfp-code__bool">true</span>;

  <span class="sfp-code__kw">public</span> <span class="sfp-code__kw">array</span> <span class="sfp-code__prop">$stack</span> = [
    <span class="sfp-code__str">'WordPress'</span>, <span class="sfp-code__str">'PHP'</span>, <span class="sfp-code__str">'Astro'</span>,
    <span class="sfp-code__str">'REST API'</span>, <span class="sfp-code__str">'JavaScript'</span>, <span class="sfp-code__str">'n8n'</span>,
  ];

  <span class="sfp-code__kw">public function</span> <span class="sfp-code__prop">hire</span>(): <span class="sfp-code__kw">string</span> {
    <span class="sfp-code__kw">return</span> <span class="sfp-code__str">'amitgairola20@gmail.com'</span>;
  }
}</code></pre>
			</div>
		</div>
	</div>

	<!-- Scroll indicator — fades out as user scrolls -->
	<div class="sfp-hero__scroll-hint" aria-hidden="true">
		<div class="sfp-hero__scroll-mouse">
			<div class="sfp-hero__scroll-wheel"></div>
		</div>
		<span class="sfp-hero__scroll-label">Scroll</span>
	</div>

</section>
