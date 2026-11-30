<?php
/**
 * Title: Homepage — Portfolio
 * Slug: sfp/home-portfolio
 * Description: The main portfolio homepage — hero, featured projects, tech stack, services, testimonials.
 * Categories:
 * Viewport Width: 1500
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
$sfp_name  = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
$sfp_email = function_exists( 'get_field' ) ? ( get_field( 'contact_email', 'option' ) ?: 'digitalsuntech121@gmail.com' ) : 'digitalsuntech121@gmail.com';
$sfp_li    = '';
$sfp_gh    = '';
$sfp_social = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();
if ( is_array( $sfp_social ) ) {
	$sfp_li = $sfp_social['linkedin'] ?? '';
	$sfp_gh = $sfp_social['github']   ?? '';
}
$sfp_li = $sfp_li ?: 'https://in.linkedin.com/in/amit-gairola-10509035b';
$sfp_gh = $sfp_gh ?: 'https://github.com/amitgairola22-crypto';
?>
<!-- wp:sfp/hero /-->

<!-- wp:html -->
<section class="sfp-astro-spotlight alignfull">
	<div class="sfp-astro-spotlight__inner">

		<div class="sfp-astro-spotlight__text">
			<p class="sfp-astro-spotlight__eyebrow">// Headless architecture</p>
			<h2 class="sfp-astro-spotlight__headline">WordPress backend.<br><span>Astro frontend.</span></h2>
			<p class="sfp-astro-spotlight__desc">Use WordPress as a powerful headless CMS — manage content the familiar way — while Astro delivers the frontend as a blazing-fast static site. Best-in-class content workflow meets near-zero JavaScript overhead.</p>
			<div class="sfp-astro-spotlight__actions">
				<a class="sfp-btn-brand" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Start a headless project</a>
				<a class="sfp-astro-spotlight__link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">See all services →</a>
			</div>
		</div>

		<div class="sfp-astro-spotlight__visual" aria-hidden="true">
			<div class="sfp-astro-flow">
				<div class="sfp-astro-flow__node sfp-astro-flow__node--wp">
					<span class="sfp-astro-flow__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
					</span>
					<span class="sfp-astro-flow__label">WordPress CMS</span>
					<span class="sfp-astro-flow__sub">Content &amp; media</span>
				</div>
				<div class="sfp-astro-flow__arrow" aria-hidden="true">
					<svg width="40" height="16" viewBox="0 0 40 16" fill="none"><path d="M0 8h34M28 2l6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
					<span class="sfp-astro-flow__arrow-label">REST API</span>
				</div>
				<div class="sfp-astro-flow__node sfp-astro-flow__node--astro">
					<span class="sfp-astro-flow__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
					</span>
					<span class="sfp-astro-flow__label">Astro Frontend</span>
					<span class="sfp-astro-flow__sub">Static · Fast · Modern</span>
				</div>
			</div>
			<ul class="sfp-astro-spotlight__benefits">
				<li>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
					Zero JS by default — ships only what it needs
				</li>
				<li>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
					Lighthouse 100 scores out of the box
				</li>
				<li>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
					Familiar WP admin for content editors
				</li>
				<li>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
					Deploy to any CDN — Vercel, Netlify, Cloudflare
				</li>
			</ul>
		</div>

	</div>
</section>
<!-- /wp:html -->

<!-- wp:sfp/project-grid {"featured":true} /-->

<!-- wp:sfp/tech-stack /-->

<!-- wp:sfp/services-grid /-->

<!-- wp:sfp/testimonials /-->

<!-- wp:html -->
<section class="sfp-home-contact alignfull">
	<div class="sfp-home-contact__inner">

		<p class="sfp-eyebrow sfp-home-contact__eyebrow">// Available for projects</p>

		<h2 class="sfp-home-contact__headline">Let's Build<br>Something.</h2>

		<p class="sfp-home-contact__sub">Have a WordPress project, a performance problem, or an automation challenge?<br>Reach out and let's see what we can build together.</p>

		<a class="sfp-home-contact__email" href="mailto:<?php echo esc_attr( $sfp_email ); ?>"><?php echo esc_html( $sfp_email ); ?></a>

		<nav class="sfp-home-contact__social" aria-label="Social links">
			<a href="<?php echo esc_url( $sfp_li ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
			<span aria-hidden="true">·</span>
			<a href="<?php echo esc_url( $sfp_gh ); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
		</nav>

	</div>
</section>
<!-- /wp:html -->
