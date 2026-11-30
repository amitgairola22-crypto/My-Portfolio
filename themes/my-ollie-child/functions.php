<?php

require_once get_stylesheet_directory() . '/inc/post-types.php';
require_once get_stylesheet_directory() . '/inc/taxonomies.php';
require_once get_stylesheet_directory() . '/inc/acf-options.php';
require_once get_stylesheet_directory() . '/inc/block-styles.php';
require_once get_stylesheet_directory() . '/inc/template-tags.php';
require_once get_stylesheet_directory() . '/inc/blocks.php';
require_once get_stylesheet_directory() . '/inc/rest-api.php';
require_once get_stylesheet_directory() . '/inc/meta-tags.php';
require_once get_stylesheet_directory() . '/inc/blog-posts.php';

// Ollie's woocommerce compatibility calls get_all_registered() at init/999
// on every request — including admin — which executes every theme pattern PHP
// file via output buffering. Remove it for admin requests only.
add_action( 'init', function () {
	if ( is_admin() ) {
		remove_action( 'init', 'Ollie\unregister_ollie_woocommerce_patterns', 999 );
	}
}, 1 );

/**
 * One-time migration: replace contact page content with email button (no form).
 */
add_action( 'init', 'sfp_set_contact_email_button', 15 );
function sfp_set_contact_email_button() {
	if ( get_option( 'sfp_contact_email_btn_v1' ) ) {
		return;
	}

	$page = get_page_by_path( 'contact' );
	if ( ! $page ) {
		return;
	}

	$email = get_option( 'options_contact_email', 'amitgairola20@gmail.com' );
	$email = $email ?: 'amitgairola20@gmail.com';

	$content = '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Get in touch</h1><!-- /wp:heading -->

<!-- wp:paragraph --><p>Have a WordPress project, a performance problem, or an automation workflow to build? Drop me an email — I reply within one business day.</p><!-- /wp:paragraph -->

<!-- wp:html -->
<a class="sfp-email-btn" href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>

<ul class="sfp-contact-info">
	<li><a href="https://in.linkedin.com/in/amit-gairola-10509035b" target="_blank" rel="noopener noreferrer">LinkedIn — in/amit-gairola</a></li>
	<li><a href="https://github.com/amitgairola22-crypto" target="_blank" rel="noopener noreferrer">GitHub — amitgairola22-crypto</a></li>
</ul>
<!-- /wp:html -->';

	wp_update_post( array(
		'ID'           => $page->ID,
		'post_content' => $content,
	) );

	update_option( 'sfp_contact_email_btn_v1', '1' );
}

/**
 * One-time migration: rewrite services page to use the unified sfp-page-header.
 */
add_action( 'init', 'sfp_set_services_page_header', 15 );
function sfp_set_services_page_header() {
	if ( get_option( 'sfp_services_header_v1' ) ) {
		return;
	}

	$page = get_page_by_path( 'services' );
	if ( ! $page ) {
		return;
	}

	$content = '<!-- wp:html -->
<div class="sfp-page-header alignfull">
	<div class="sfp-page-header__inner">
		<p class="sfp-page-header__eyebrow">What I offer</p>
		<h1 class="sfp-page-header__title">Services</h1>
		<p class="sfp-page-header__lead">End-to-end WordPress development — from custom themes and plugins to REST API integrations and AI-powered automation workflows.</p>
	</div>
</div>
<!-- /wp:html -->

<!-- wp:sfp/services-grid /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|xx-large","left":"var:preset|spacing|large"}}}} -->
<div class="wp-block-group">
<!-- wp:heading --><h2 class="wp-block-heading">How engagements work</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Projects begin with a short discovery call to scope requirements and agree on deliverables. I provide fixed-price quotes for well-defined work, and time-and-materials rates for exploratory or ongoing projects.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>All project work includes version-controlled source code, deployment documentation, and a 30-day post-launch support window.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a conversation</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->';

	wp_update_post( array(
		'ID'           => $page->ID,
		'post_content' => $content,
	) );

	update_option( 'sfp_services_header_v1', '1' );
}

/**
 * Fix main query post type for custom taxonomy archives.
 * archive.html has postType:"post" hardcoded in the wp:query block; even with
 * inherit:true some WP versions still apply it. This corrects the main query
 * before the template runs so the right posts are returned.
 */
add_action( 'pre_get_posts', 'sfp_fix_taxonomy_archive_query' );
function sfp_fix_taxonomy_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_tax( 'sfp_stack' ) || $query->is_tax( 'sfp_project_category' ) ) {
		$query->set( 'post_type', 'sfp_project' );
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
}

/**
 * One-time migration: increase bottom padding on services page and use sfp-btn-brand on the CTA.
 */
add_action( 'init', 'sfp_fix_services_bottom', 15 );
function sfp_fix_services_bottom() {
	if ( get_option( 'sfp_services_bottom_v1' ) ) {
		return;
	}

	$page = get_page_by_path( 'services' );
	if ( ! $page ) {
		return;
	}

	$content = '<!-- wp:html -->
<div class="sfp-page-header alignfull">
	<div class="sfp-page-header__inner">
		<p class="sfp-page-header__eyebrow">What I offer</p>
		<h1 class="sfp-page-header__title">Services</h1>
		<p class="sfp-page-header__lead">End-to-end WordPress development — from custom themes and plugins to REST API integrations and AI-powered automation workflows.</p>
	</div>
</div>
<!-- /wp:html -->

<!-- wp:sfp/services-grid /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|xxxx-large","left":"var:preset|spacing|large"}}}} -->
<div class="wp-block-group">
<!-- wp:heading --><h2 class="wp-block-heading">How engagements work</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Projects begin with a short discovery call to scope requirements and agree on deliverables. I provide fixed-price quotes for well-defined work, and time-and-materials rates for exploratory or ongoing projects.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>All project work includes version-controlled source code, deployment documentation, and a 30-day post-launch support window.</p><!-- /wp:paragraph -->
<!-- wp:html -->
<a class="sfp-btn-brand" href="/contact/">Start a conversation</a>
<!-- /wp:html -->
</div>
<!-- /wp:group -->';

	wp_update_post( array(
		'ID'           => $page->ID,
		'post_content' => $content,
	) );

	update_option( 'sfp_services_bottom_v1', '1' );
}

add_action( 'wp_head', 'sfp_font_preconnect', 1 );
function sfp_font_preconnect() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

add_action( 'wp_enqueue_scripts', 'sfp_enqueue_tokens', 5 );
function sfp_enqueue_tokens() {
	wp_enqueue_style(
		'sfp-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'sfp-tokens',
		get_stylesheet_directory_uri() . '/assets/css/tokens.css',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'sfp-site-chrome',
		get_stylesheet_directory_uri() . '/assets/css/site-chrome.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/site-chrome.css' )
	);

	wp_enqueue_style(
		'sfp-homepage',
		get_stylesheet_directory_uri() . '/assets/css/homepage.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/homepage.css' )
	);

	wp_enqueue_style(
		'sfp-page-about',
		get_stylesheet_directory_uri() . '/assets/css/page-about.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-about.css' )
	);

	wp_enqueue_style(
		'sfp-page-projects',
		get_stylesheet_directory_uri() . '/assets/css/page-projects.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-projects.css' )
	);

	wp_enqueue_style(
		'sfp-page-contact',
		get_stylesheet_directory_uri() . '/assets/css/page-contact.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-contact.css' )
	);

	wp_enqueue_style(
		'sfp-page-news',
		get_stylesheet_directory_uri() . '/assets/css/page-news.css',
		array( 'sfp-tokens' ),
		filemtime( get_stylesheet_directory() . '/assets/css/page-news.css' )
	);

	wp_enqueue_script(
		'sfp-site-header',
		get_stylesheet_directory_uri() . '/assets/js/site-header.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/site-header.js' ),
		true
	);

	wp_enqueue_script(
		'sfp-scroll-reveal',
		get_stylesheet_directory_uri() . '/assets/js/scroll-reveal.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/scroll-reveal.js' ),
		true
	);

	// GSAP + ScrollTrigger from CDN
	wp_enqueue_script(
		'gsap',
		'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
		array(),
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'gsap-scrolltrigger',
		'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
		array( 'gsap' ),
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'sfp-gsap-animations',
		get_stylesheet_directory_uri() . '/assets/js/gsap-animations.js',
		array( 'gsap', 'gsap-scrolltrigger' ),
		filemtime( get_stylesheet_directory() . '/assets/js/gsap-animations.js' ),
		true
	);
}

add_action( 'after_setup_theme', 'sfp_add_editor_tokens' );
function sfp_add_editor_tokens() {
	add_editor_style( 'assets/css/tokens.css' );
}

add_action( 'wp_enqueue_scripts', 'sfp_enqueue_styles' );
function sfp_enqueue_styles() {
	wp_enqueue_style(
		'ollie-parent-style',
		get_template_directory_uri() . '/style.css'
	);

	wp_enqueue_style(
		'my-ollie-child-style',
		get_stylesheet_uri(),
		array( 'ollie-parent-style', 'sfp-tokens' ),
		wp_get_theme()->get( 'Version' )
	);
}

function sfp_disable_comments_post_types_support() {
	$post_types = get_post_types();
	foreach ( $post_types as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}
add_action( 'admin_init', 'sfp_disable_comments_post_types_support' );

add_filter( 'comments_open', '__return_false', 20, 2 );
add_filter( 'pings_open', '__return_false', 20, 2 );
add_filter( 'comments_array', function( $comments ) { return array(); }, 10, 2 );

add_action( 'admin_menu', function() {
	remove_menu_page( 'edit-comments.php' );
} );

add_action( 'admin_init', function() {
	global $pagenow;
	if ( $pagenow === 'edit-comments.php' ) {
		wp_redirect( admin_url() );
		exit;
	}
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
} );

add_action( 'init', function() {
	if ( is_admin_bar_showing() ) {
		remove_action( 'admin_bar_menu', 'wp_admin_bar_comments_menu', 60 );
	}
} );

/**
 * One-time setup: create all portfolio pages with content if they don't exist.
 */
add_action( 'init', 'sfp_create_pages', 15 );
function sfp_create_pages() {
	if ( get_option( 'sfp_pages_created_v1' ) ) {
		return;
	}

	$pages = array(

		array(
			'slug'     => 'about',
			'title'    => 'About',
			'template' => 'page-about',
			'content'  => '<!-- wp:group {"className":"sfp-about-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}}} -->
<div class="wp-block-group sfp-about-hero">
<!-- wp:heading {"level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"800","textTransform":"uppercase","letterSpacing":"-0.01em"}}} --><h1 class="wp-block-heading">Building fast,<br>scalable websites.</h1><!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","lineHeight":"1.7"},"color":{"text":"var(--text-secondary)"}}} --><p style="color:var(--text-secondary);font-size:17px;line-height:1.7">I\'m a full-stack developer specialising in headless WordPress and modern JavaScript frameworks. I work with startups, agencies, and established businesses to design and build performant, maintainable web experiences — from architecture through to deployment.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:sfp/tech-stack /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:heading --><h2 class="wp-block-heading">Background</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>I started building websites over a decade ago, initially with classic PHP themes and jQuery-heavy frontends. Over time I gravitated toward the architecture patterns that make large sites actually maintainable: decoupled CMS backends, typed APIs, and static-first frontends. Today my stack of choice is <strong>headless WordPress</strong> as the content layer and <strong>Astro</strong> for the frontend — fast by default, flexible when it needs to be.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>When I\'m not writing code I\'m writing about it. I publish articles here on headless CMS patterns, Astro tips, and performance optimisation.</p><!-- /wp:paragraph -->

<!-- wp:heading --><h2 class="wp-block-heading">How I work</h2><!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<li><strong>Discovery first</strong> — I start every project by understanding the content model and delivery requirements before touching code.</li>
<li><strong>API-first design</strong> — the WordPress REST API or WPGraphQL endpoint is defined and tested before the frontend is scaffolded.</li>
<li><strong>Performance as a feature</strong> — Lighthouse 95+ is a baseline, not a stretch goal.</li>
<li><strong>Documentation by default</strong> — every project ships with a README covering local setup, deployment, and content editor guidance.</li>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->',
		),

		array(
			'slug'     => 'services',
			'title'    => 'Services',
			'template' => '',
			'content'  => '<!-- wp:group {"className":"sfp-page-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|large"}}}} -->
<div class="wp-block-group sfp-page-hero">
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Services</h1><!-- /wp:heading -->
<!-- wp:paragraph --><p>End-to-end web development — from content architecture and WordPress setup through to a production-ready Astro frontend. Available for project-based contracts and ongoing retainers.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:sfp/services-grid /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:heading --><h2 class="wp-block-heading">How engagements work</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Projects typically begin with a short discovery call to scope requirements and agree on deliverables. I provide a fixed-price quote for well-defined work, and a time-and-materials rate for exploratory or ongoing projects.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>All project work includes version-controlled source code, deployment documentation, and a 30-day post-launch support window.</p><!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a conversation</a></div><!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		),

		array(
			'slug'     => 'articles',
			'title'    => 'Articles',
			'template' => 'page-articles',
			'content'  => '',
		),

		array(
			'slug'     => 'contact',
			'title'    => 'Contact',
			'template' => 'page-contact',
			'content'  => '<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|large"}}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Get in touch</h1><!-- /wp:heading -->
<!-- wp:paragraph --><p>Have a project in mind, a question about my work, or just want to say hello? Fill in the form and I\'ll get back to you within one business day.</p><!-- /wp:paragraph -->

<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">What to include</h2><!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<li>A brief description of what you want to build or fix</li>
<li>Your expected timeline and budget range (even a rough figure helps)</li>
<li>Any existing site, design files, or repo you can share</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Other ways to reach me</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>You can also find me on <a href="https://github.com/">GitHub</a> and <a href="https://linkedin.com/">LinkedIn</a>. For urgent matters, email is fastest.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		),

		array(
			'slug'     => 'projects',
			'title'    => 'Projects',
			'template' => 'page-projects',
			'content'  => '',
		),

	);

	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_title'   => $p['title'],
			'post_name'    => $p['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => $p['content'],
		) );
		if ( $post_id && ! is_wp_error( $post_id ) && $p['template'] ) {
			update_post_meta( $post_id, '_wp_page_template', $p['template'] );
		}
	}

	// Set a sample blog post so the articles page isn't empty
	if ( ! get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1 ) ) ) {
		wp_insert_post( array(
			'post_title'   => 'Hello from StackForge',
			'post_name'    => 'hello-from-stackforge',
			'post_status'  => 'publish',
			'post_type'    => 'post',
			'post_excerpt' => 'A quick introduction to this portfolio and how the headless WordPress + Astro stack works.',
			'post_content' => '<!-- wp:paragraph --><p>Welcome to StackForge — a developer portfolio built on headless WordPress and Astro. This is a sample article. Replace it with your own writing about web development, your projects, or anything you want to share.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>The Articles section is powered by WordPress posts, fetched and rendered by Astro at build time. Add new posts in the WordPress admin and they\'ll appear here automatically after the next build.</p><!-- /wp:paragraph -->',
		) );
	}

	// Seed sample projects so the homepage and /projects/ archive aren't empty
	$sample_projects = array(
		array(
			'title'   => 'Headless WordPress + Astro Starter',
			'slug'    => 'headless-wp-astro-starter',
			'excerpt' => 'A production-ready starter kit pairing a headless WordPress backend with an Astro static frontend. Features typed REST API helpers, automatic image optimisation, and a one-command local dev setup.',
			'year'    => gmdate( 'Y' ),
			'stack'   => array( 'WordPress', 'Astro', 'TypeScript', 'Tailwind CSS' ),
		),
		array(
			'title'   => 'Portfolio CMS Theme',
			'slug'    => 'portfolio-cms-theme',
			'excerpt' => 'A full-site-editing WordPress block theme built for developer portfolios. Custom post types for projects, services, and testimonials with a clean REST API layer ready for any frontend.',
			'year'    => gmdate( 'Y' ),
			'stack'   => array( 'WordPress', 'PHP', 'CSS', 'Block Editor' ),
		),
		array(
			'title'   => 'React Component Library',
			'slug'    => 'react-component-library',
			'excerpt' => 'An accessible, design-token-driven component library built in React and TypeScript. Published to npm with Storybook documentation and 100% test coverage.',
			'year'    => (string) ( (int) gmdate( 'Y' ) - 1 ),
			'stack'   => array( 'React', 'TypeScript', 'Storybook', 'Vitest' ),
		),
	);

	foreach ( $sample_projects as $proj ) {
		$existing = get_page_by_path( $proj['slug'], OBJECT, 'sfp_project' );
		if ( $existing ) continue;

		$pid = wp_insert_post( array(
			'post_title'   => $proj['title'],
			'post_name'    => $proj['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'sfp_project',
			'post_excerpt' => $proj['excerpt'],
			'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $proj['excerpt'] ) . '</p><!-- /wp:paragraph -->',
			'menu_order'   => 0,
		) );

		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'project_year', $proj['year'] );
			update_post_meta( $pid, 'featured', '1' );
			foreach ( $proj['stack'] as $tag ) {
				wp_set_object_terms( $pid, $tag, 'sfp_stack', true );
			}
		}
	}

	update_option( 'sfp_pages_created_v1', '1' );
}

/**
 * One-time fix: remove ALL constrained layout attributes from the services page
 * bottom group so WordPress stops generating a hashed auto-centering rule.
 * Uses str_replace (not regex) to reliably catch every attribute ordering.
 * Uses a v3 key so it re-runs even if earlier versions already set their flags.
 */
add_action( 'init', 'sfp_fix_services_content', 17 );
function sfp_fix_services_content() {
	if ( get_option( 'sfp_services_content_fixed_v3' ) ) {
		return;
	}

	$page = get_page_by_path( 'services' );
	if ( ! $page ) {
		return;
	}

	$content = $page->post_content;

	// Strip every variant of the constrained layout attribute that may have
	// been stored — with or without contentSize, with leading or trailing comma.
	$search = array(
		',"layout":{"type":"constrained","contentSize":"680px"}',
		',"layout":{"type":"constrained"}',
		'"layout":{"type":"constrained","contentSize":"680px"},',
		'"layout":{"type":"constrained"},',
		',"layout":{"contentSize":"680px","type":"constrained"}',
		'"layout":{"contentSize":"680px","type":"constrained"},',
	);
	$content = str_replace( $search, '', $content );

	wp_update_post( array(
		'ID'           => $page->ID,
		'post_content' => $content,
	) );

	update_option( 'sfp_services_content_fixed_v3', '1' );
}

/**
 * One-time global fix: strip ALL contentSize attributes from group blocks
 * across every page. contentSize makes WordPress inject hashed
 * "max-width + margin:auto !important" rules inline, centering sections.
 * Width is owned by sfp-page-wrap in CSS — block attributes must not set it.
 */
add_action( 'init', 'sfp_strip_all_content_size', 14 );
function sfp_strip_all_content_size() {
	if ( get_option( 'sfp_content_size_stripped_v2' ) ) {
		return;
	}

	$pages = get_posts( array(
		'post_type'      => 'page',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'fields'         => 'ids',
	) );

	foreach ( $pages as $page_id ) {
		$post    = get_post( $page_id );
		$content = $post->post_content;
		$original = $content;

		// Pass 1: strip "contentSize":"…" in any attribute position.
		if ( strpos( $content, 'contentSize' ) !== false ) {
			$content = preg_replace(
				'/,\s*"contentSize"\s*:\s*"[^"]*"(?=\s*[,}])|\s*"contentSize"\s*:\s*"[^"]*",?\s*/',
				'',
				$content
			);
		}

		// Pass 2 is intentionally omitted. Changing "type":"constrained" via
		// regex is too broad — it corrupts nested block JSON (e.g. the sfp/tech-stack
		// block attributes). The remaining centering from constrained layout without
		// contentSize is handled by overriding --wp--style--global--content-size
		// to container-max on .sfp-page-wrap (site-chrome.css), which makes the
		// hash rule's max-width equal the container width so margin:auto has no effect.

		if ( $content !== $original ) {
			wp_update_post( array(
				'ID'           => $page_id,
				'post_content' => $content,
			) );
		}
	}

	update_option( 'sfp_content_size_stripped_v2', '1' );
}

/**
 * One-time fix: add horizontal gutter padding to the bottom "How Engagements
 * Work" group so its left edge matches the hero section above it.
 * The hero gets 32px left padding from .sfp-page-hero (page-projects.css).
 * The bottom group has no class, so it gets 0 — text sits 32px further left.
 * Fix: inject padding-left/right matching --gutter-desktop (var:preset|spacing|large = sp-4 = 32px).
 */
add_action( 'init', 'sfp_fix_services_gutter', 19 );
function sfp_fix_services_gutter() {
	if ( get_option( 'sfp_services_gutter_v1' ) ) {
		return;
	}

	$page = get_page_by_path( 'services' );
	if ( ! $page ) {
		return;
	}

	$content = $page->post_content;

	// The bottom group currently stores only top+bottom padding. Add left+right
	// to match the gutter the hero group gets via .sfp-page-hero CSS.
	$old = '"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}';
	$new = '"padding":{"top":"var:preset|spacing|xx-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|xx-large","left":"var:preset|spacing|large"}';
	$content = str_replace( $old, $new, $content );

	wp_update_post( array(
		'ID'           => $page->ID,
		'post_content' => $content,
	) );

	update_option( 'sfp_services_gutter_v1', '1' );
}

/**
 * One-time fix: Services page was created with an inline h1 that duplicates
 * the template's wp:post-title. Assign it page-no-title so the template
 * doesn't add a second title, and do the same for any page whose content
 * already opens with its own h1.
 */
add_action( 'init', 'sfp_fix_page_titles', 16 );
function sfp_fix_page_titles() {
	if ( get_option( 'sfp_page_titles_fixed_v1' ) ) {
		return;
	}

	// Pages that have an inline h1 in their content AND use the generic
	// page.html template → switch them to page-no-title so the template
	// doesn't prepend a second post-title block.
	$slugs = array( 'services' );
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			update_post_meta( $page->ID, '_wp_page_template', 'page-no-title' );
		}
	}

	update_option( 'sfp_page_titles_fixed_v1', '1' );
}

/**
 * One-time migration: replace generic sample projects with real portfolio projects.
 * Deletes the three placeholder slugs seeded in sfp_pages_created_v1 and inserts
 * the eight real projects from the portfolio.
 */
add_action( 'init', 'sfp_seed_real_projects', 15 );
function sfp_seed_real_projects() {
	if ( get_option( 'sfp_real_projects_v1' ) ) {
		return;
	}

	// Remove the original placeholder projects
	$old_slugs = array( 'headless-wp-astro-starter', 'portfolio-cms-theme', 'react-component-library' );
	foreach ( $old_slugs as $slug ) {
		$old = get_page_by_path( $slug, OBJECT, 'sfp_project' );
		if ( $old ) {
			wp_delete_post( $old->ID, true );
		}
	}

	$projects = array(
		array(
			'title'    => 'Custom WordPress Child Theme Development',
			'slug'     => 'custom-wordpress-child-theme',
			'excerpt'  => 'A fully custom child theme built on a base WordPress theme with tailored templates, custom block styles, and FSE-ready patterns for a maintainable site architecture.',
			'year'     => '2025',
			'stack'    => array( 'WordPress', 'PHP', 'CSS3', 'Gutenberg', 'FSE' ),
			'featured' => '1',
			'order'    => 1,
		),
		array(
			'title'    => 'ACF-Powered Dynamic Website Architecture',
			'slug'     => 'acf-powered-dynamic-website',
			'excerpt'  => 'Architected a flexible content system using Advanced Custom Fields, custom post types, and taxonomies — giving editors full control without coupling the design to any plugin.',
			'year'     => '2025',
			'stack'    => array( 'WordPress', 'PHP', 'ACF', 'Custom Post Types', 'MySQL' ),
			'featured' => '1',
			'order'    => 2,
		),
		array(
			'title'    => 'WordPress CI/CD Deployment with GitHub Actions',
			'slug'     => 'wordpress-cicd-github-actions',
			'excerpt'  => 'Automated the full deployment pipeline — lint, test, and push to production via SSH and Rsync on every merge to main, eliminating manual FTP deployments entirely.',
			'year'     => '2025',
			'stack'    => array( 'GitHub Actions', 'CI/CD', 'WordPress', 'SSH', 'Rsync' ),
			'featured' => '1',
			'order'    => 3,
		),
		array(
			'title'    => 'Python-Based WordPress Security & Monitoring Application',
			'slug'     => 'python-wordpress-security-monitor',
			'excerpt'  => 'A Flask application that monitors WordPress installations for file integrity changes, malware signatures, and plugin vulnerabilities with email and webhook alerting.',
			'year'     => '2024',
			'stack'    => array( 'Python', 'Flask', 'WordPress REST API', 'MySQL', 'Security' ),
			'featured' => '0',
			'order'    => 4,
		),
		array(
			'title'    => 'n8n WordPress Workflow Automation',
			'slug'     => 'n8n-wordpress-workflow-automation',
			'excerpt'  => 'Designed multi-step automation workflows connecting WordPress to CRM, email marketing, and Slack — cutting manual content ops by 80% with zero custom server code.',
			'year'     => '2025',
			'stack'    => array( 'n8n', 'WordPress REST API', 'Webhooks', 'AI Agents' ),
			'featured' => '0',
			'order'    => 5,
		),
		array(
			'title'    => 'High-Performance WordPress Architecture & Static Delivery',
			'slug'     => 'high-performance-wordpress-architecture',
			'excerpt'  => 'Rebuilt a high-traffic site\'s caching layer, image pipeline, and CDN configuration to achieve Google Core Web Vitals passing scores and sub-1.5 s LCP.',
			'year'     => '2024',
			'stack'    => array( 'WordPress', 'PHP', 'CDN', 'Performance Optimization', 'Core Web Vitals' ),
			'featured' => '0',
			'order'    => 6,
		),
		array(
			'title'    => 'Elementor Website Development',
			'slug'     => 'elementor-website-development',
			'excerpt'  => 'Developed a full business website in Elementor with custom dynamic widgets, ACF integration, and performance optimizations delivering sub-2 s load times.',
			'year'     => '2024',
			'stack'    => array( 'WordPress', 'Elementor', 'ACF', 'CSS3', 'JavaScript' ),
			'featured' => '0',
			'order'    => 7,
		),
		array(
			'title'    => 'Custom WordPress REST API Integrations',
			'slug'     => 'custom-wordpress-rest-api-integrations',
			'excerpt'  => 'Built custom REST API endpoints and bidirectional integrations connecting WordPress with payment processors, CRMs, and data platforms using secure token-based auth.',
			'year'     => '2025',
			'stack'    => array( 'WordPress REST API', 'PHP', 'JSON', 'Webhooks', 'API Authentication' ),
			'featured' => '0',
			'order'    => 8,
		),
	);

	foreach ( $projects as $proj ) {
		$existing = get_page_by_path( $proj['slug'], OBJECT, 'sfp_project' );
		if ( $existing ) {
			continue;
		}

		$pid = wp_insert_post( array(
			'post_title'   => $proj['title'],
			'post_name'    => $proj['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'sfp_project',
			'post_excerpt' => $proj['excerpt'],
			'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $proj['excerpt'] ) . '</p><!-- /wp:paragraph -->',
			'menu_order'   => $proj['order'],
		) );

		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'project_year', $proj['year'] );
			update_post_meta( $pid, 'featured', $proj['featured'] );
			foreach ( $proj['stack'] as $tag ) {
				wp_set_object_terms( $pid, $tag, 'sfp_stack', true );
			}
		}
	}

	update_option( 'sfp_real_projects_v1', '1' );
}

/**
 * One-time migration: set site title and contact email from portfolio identity.
 */
add_action( 'init', 'sfp_set_identity', 15 );
function sfp_set_identity() {
	if ( get_option( 'sfp_identity_v1' ) ) {
		return;
	}

	update_option( 'blogname', 'Amit Gairola | PHP & WordPress Developer' );
	update_option( 'options_contact_email', 'amitgairola20@gmail.com' );

	update_option( 'sfp_identity_v1', '1' );
}

/**
 * One-time reset: delete all saved wp_navigation and wp_template_part posts
 * so WordPress falls back to the theme files rather than serving the old
 * tournament site's stored navigation with its original domain URLs.
 * Runs once, marks itself done via an option.
 */
add_action( 'init', 'sfp_reset_saved_templates', 20 );
function sfp_reset_saved_templates() {
	if ( get_option( 'sfp_templates_reset_v1' ) ) {
		return;
	}

	// Delete all saved navigations — the inline nav in patterns/header.php
	// is the source of truth; there is no "correct" saved nav to preserve.
	$nav_posts = get_posts( array(
		'post_type'      => 'wp_navigation',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	) );
	foreach ( $nav_posts as $id ) {
		wp_delete_post( $id, true );
	}

	// Delete saved template parts (header, footer, menu-mobile).
	// WordPress will fall back to the theme's parts/*.html files.
	$part_posts = get_posts( array(
		'post_type'      => 'wp_template_part',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	) );
	foreach ( $part_posts as $id ) {
		wp_delete_post( $id, true );
	}

	update_option( 'sfp_templates_reset_v1', '1' );
}

/**
 * Robots.txt — proper directives served via WordPress's generated robots.txt
 * (only active when no physical robots.txt file exists at the site root).
 */
add_filter( 'robots_txt', 'sfp_robots_txt', 10, 2 );
function sfp_robots_txt( string $output, bool $public ): string {
	if ( ! $public ) {
		return $output;
	}
	return "User-agent: *\n"
		. "Allow: /wp-content/uploads/\n"
		. "Disallow: /wp-admin/\n"
		. "Disallow: /wp-login.php\n"
		. "Disallow: /?s=\n"
		. "Disallow: /xmlrpc.php\n"
		. "\nSitemap: " . esc_url( home_url( '/wp-sitemap.xml' ) ) . "\n";
}

/**
 * Sitemap — remove CPTs that have no useful public single pages.
 * sfp_tech, sfp_testimonial, and sfp_service are UI components, not articles.
 */
add_filter( 'wp_sitemaps_post_types', 'sfp_sitemap_post_types' );
function sfp_sitemap_post_types( array $post_types ): array {
	unset( $post_types['sfp_tech'] );
	unset( $post_types['sfp_testimonial'] );
	unset( $post_types['sfp_service'] );
	return $post_types;
}
