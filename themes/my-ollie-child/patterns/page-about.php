<?php
/**
 * Title: About — Full Page
 * Slug: sfp/page-about
 * Description: Complete About page for Amit Gairola.
 * Categories: pages
 * Viewport Width: 1500
 * Post Types: wp_template
 * Inserter: false
 */

defined( 'ABSPATH' ) || exit;

$sfp_name      = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
$sfp_role      = function_exists( 'get_field' ) ? ( get_field( 'developer_title', 'option' ) ?: 'PHP & WordPress Developer' ) : 'PHP & WordPress Developer';
$sfp_location  = function_exists( 'get_field' ) ? ( get_field( 'location', 'option' ) ?: 'Chandigarh, India' ) : 'Chandigarh, India';
$sfp_available = 'Open to new projects';
$sfp_contact   = home_url( '/contact/' );
$sfp_work      = home_url( '/projects/' );
?>
<!-- wp:html -->
<section class="sfp-about-hero alignfull">
	<div class="sfp-about-hero__inner">

		<p class="sfp-eyebrow sfp-about-eyebrow">About</p>

		<h1 class="sfp-about-hero__headline">
			<?php echo esc_html( $sfp_name ); ?><br>
			<span class="sfp-about-hero__role"><?php echo esc_html( $sfp_role ); ?></span>
		</h1>

		<p class="sfp-about-hero__lead">PHP &amp; WordPress Developer at Digital Suntech, building custom themes, plugins, REST APIs, and AI-powered automation workflows. Several years of hands-on experience across full-stack web development, performance optimisation, and DevOps.</p>

		<div class="sfp-about-stats" role="list">
			<div class="sfp-about-stat" role="listitem">
				<span class="sfp-about-stat__value">5+</span>
				<span class="sfp-about-stat__label">Years building</span>
			</div>
			<div class="sfp-about-stat sfp-about-stat--divider" role="listitem">
				<span class="sfp-about-stat__value">50+</span>
				<span class="sfp-about-stat__label">Projects shipped</span>
			</div>
			<div class="sfp-about-stat sfp-about-stat--divider" role="listitem">
				<span class="sfp-about-stat__value">120+</span>
				<span class="sfp-about-stat__label">Skills &amp; tools</span>
			</div>
			<div class="sfp-about-stat sfp-about-stat--divider" role="listitem">
				<span class="sfp-about-stat__value">Open</span>
				<span class="sfp-about-stat__label">For new work</span>
			</div>
		</div>

	</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sfp-about-bio alignfull">
	<div class="sfp-about-bio__inner">

		<div class="sfp-about-bio__content">

			<div class="sfp-about-bio__text">
				<h2 class="sfp-about-section-title">The story so far</h2>

				<p>I started with WordPress out of necessity — I needed websites that worked the way I wanted, and WordPress gave me the control to make that happen. What started as theme customisation grew into deep PHP development: custom plugins, REST APIs, database design, and eventually the full headless architecture I work in today.</p>

				<p>Over the years I've built for a wide range of clients — from small businesses needing their first performant website to organisations requiring complex custom plugins, API integrations, and automated workflows. Each project sharpened a different skill: WordPress internals, security hardening, CI/CD pipelines, Python automation, or connecting WordPress to third-party platforms via webhooks and APIs.</p>

				<p>Right now my focus is on the intersection of WordPress and automation: headless CMS builds with Astro or React frontends, n8n workflow automation that connects WordPress to business tools, and AI-powered integrations using the Model Context Protocol. I believe the best WordPress development isn't just about writing PHP — it's about understanding the whole system from server to client to business process.</p>
			</div>

			<aside class="sfp-about-bio__card" aria-label="Quick facts">
				<ul class="sfp-about-card-list">
					<li class="sfp-about-card-item">
						<span class="sfp-about-card-item__key">Status</span>
						<span class="sfp-about-card-item__val sfp-about-card-item__val--available"><?php echo esc_html( $sfp_available ); ?></span>
					</li>
					<li class="sfp-about-card-item">
						<span class="sfp-about-card-item__key">Location</span>
						<span class="sfp-about-card-item__val"><?php echo esc_html( $sfp_location ); ?></span>
					</li>
					<li class="sfp-about-card-item">
						<span class="sfp-about-card-item__key">Company</span>
						<span class="sfp-about-card-item__val">Digital Suntech</span>
					</li>
					<li class="sfp-about-card-item">
						<span class="sfp-about-card-item__key">Specialty</span>
						<span class="sfp-about-card-item__val">WordPress &amp; PHP</span>
					</li>
					<li class="sfp-about-card-item">
						<span class="sfp-about-card-item__key">Stack</span>
						<span class="sfp-about-card-item__val sfp-mono">PHP · WP · REST · n8n</span>
					</li>
				</ul>
				<a class="sfp-btn-brand sfp-about-card-cta" href="<?php echo esc_url( $sfp_contact ); ?>">Start a project</a>
			</aside>

		</div>
	</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sfp-about-expertise alignfull">
	<div class="sfp-about-expertise__inner">

		<header class="sfp-section-header">
			<div class="sfp-section-header__text">
				<p class="sfp-section-header__eyebrow">Expertise</p>
				<h2 class="sfp-section-header__title">What I build</h2>
			</div>
		</header>

		<div class="sfp-about-cards">

			<article class="sfp-about-card" data-reveal data-reveal-delay="1">
				<div class="sfp-about-card__icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
				</div>
				<h3 class="sfp-about-card__title">WordPress Development</h3>
				<p class="sfp-about-card__body">Custom block themes, child themes, Gutenberg blocks, ACF-powered architectures, CPTs, and Full Site Editing. From pixel-perfect Figma-to-WordPress conversions to production-ready headless CMS backends.</p>
				<ul class="sfp-about-card__tags">
					<li class="sfp-tag">Block Themes</li>
					<li class="sfp-tag">ACF</li>
					<li class="sfp-tag">Gutenberg</li>
					<li class="sfp-tag">Elementor</li>
				</ul>
			</article>

			<article class="sfp-about-card" data-reveal data-reveal-delay="2">
				<div class="sfp-about-card__icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
				</div>
				<h3 class="sfp-about-card__title">PHP &amp; REST APIs</h3>
				<p class="sfp-about-card__body">Custom WordPress plugins with OOP PHP, bespoke REST API endpoints, OAuth 2.0 integrations, webhook listeners, and third-party API connections — all with security-first development practices.</p>
				<ul class="sfp-about-card__tags">
					<li class="sfp-tag">OOP PHP</li>
					<li class="sfp-tag">REST API</li>
					<li class="sfp-tag">MySQL</li>
					<li class="sfp-tag">Webhooks</li>
				</ul>
			</article>

			<article class="sfp-about-card" data-reveal data-reveal-delay="3">
				<div class="sfp-about-card__icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
				</div>
				<h3 class="sfp-about-card__title">AI &amp; Automation</h3>
				<p class="sfp-about-card__body">n8n workflow automation connecting WordPress to CRMs, email platforms, and Slack. Python-based security monitoring, MCP integrations, and AI-powered agents for content and business operations.</p>
				<ul class="sfp-about-card__tags">
					<li class="sfp-tag">n8n</li>
					<li class="sfp-tag">Python</li>
					<li class="sfp-tag">MCP</li>
					<li class="sfp-tag">CI/CD</li>
				</ul>
			</article>

		</div>
	</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sfp-about-principles alignfull">
	<div class="sfp-about-principles__inner">

		<header class="sfp-section-header">
			<div class="sfp-section-header__text">
				<p class="sfp-section-header__eyebrow">Approach</p>
				<h2 class="sfp-section-header__title">How I work</h2>
			</div>
		</header>

		<ol class="sfp-about-principles__list">

			<li class="sfp-about-principle" data-reveal>
				<span class="sfp-about-principle__num" aria-hidden="true">01</span>
				<div class="sfp-about-principle__body">
					<h3 class="sfp-about-principle__title">Discovery before development</h3>
					<p>Every project starts by understanding the content model, the business logic, and the user. A well-designed ACF schema or REST endpoint saves weeks of refactoring. I ask questions before writing a single line of PHP.</p>
				</div>
			</li>

			<li class="sfp-about-principle" data-reveal data-reveal-delay="1">
				<span class="sfp-about-principle__num" aria-hidden="true">02</span>
				<div class="sfp-about-principle__body">
					<h3 class="sfp-about-principle__title">Security and performance by default</h3>
					<p>WordPress security is not an afterthought — it is baked into every plugin, every endpoint, and every deployment. Performance is measured, not assumed. A 95+ PageSpeed score is a baseline, not a stretch goal.</p>
				</div>
			</li>

			<li class="sfp-about-principle" data-reveal data-reveal-delay="2">
				<span class="sfp-about-principle__num" aria-hidden="true">03</span>
				<div class="sfp-about-principle__body">
					<h3 class="sfp-about-principle__title">Documentation ships with the code</h3>
					<p>Every project includes a README covering local setup, deployment steps, and content editor guidance. Code that isn't documented is code that only one person can maintain — and that person might be future-you six months from now.</p>
				</div>
			</li>

		</ol>
	</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sfp-about-stack alignfull">
	<div class="sfp-about-stack__inner">

		<p class="sfp-eyebrow sfp-about-stack__label">Current stack</p>

		<ul class="sfp-about-stack__list" aria-label="Technologies">
			<li><span class="sfp-tag sfp-tag--brand sfp-mono">WordPress</span></li>
			<li><span class="sfp-tag sfp-tag--brand sfp-mono">PHP 8.x</span></li>
			<li><span class="sfp-tag sfp-mono">REST API</span></li>
			<li><span class="sfp-tag sfp-mono">Astro</span></li>
			<li><span class="sfp-tag sfp-mono">JavaScript</span></li>
			<li><span class="sfp-tag sfp-mono">React</span></li>
			<li><span class="sfp-tag sfp-mono">MySQL</span></li>
			<li><span class="sfp-tag sfp-mono">Tailwind CSS</span></li>
			<li><span class="sfp-tag sfp-mono">n8n</span></li>
			<li><span class="sfp-tag sfp-mono">Python</span></li>
			<li><span class="sfp-tag sfp-mono">GitHub Actions</span></li>
			<li><span class="sfp-tag sfp-mono">Linux</span></li>
			<li><span class="sfp-tag sfp-mono">Figma</span></li>
			<li><span class="sfp-tag sfp-mono">Elementor</span></li>
		</ul>

	</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sfp-about-cta alignfull">
	<div class="sfp-about-cta__inner">

		<p class="sfp-eyebrow sfp-about-cta__eyebrow">What's next</p>
		<h2 class="sfp-about-cta__headline">Let's build something that works.</h2>
		<p class="sfp-about-cta__sub">Available for custom WordPress projects, plugin development, REST API integrations, and automation workflows. If you need careful engineering — not just code that works today, but a system that holds up — let's talk.</p>

		<div class="sfp-about-cta__actions">
			<a class="sfp-btn-brand" href="<?php echo esc_url( $sfp_contact ); ?>">Get in touch</a>
			<a class="sfp-btn-ghost" href="<?php echo esc_url( $sfp_work ); ?>">See my work</a>
		</div>

	</div>
</section>
<!-- /wp:html -->
