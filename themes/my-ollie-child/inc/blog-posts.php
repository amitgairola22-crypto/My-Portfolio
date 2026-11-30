<?php
defined( 'ABSPATH' ) || exit;

/**
 * One-time seeder: create 5 blog posts and 2 categories.
 * Uses version key sfp_blog_v1 so it only runs once.
 */
add_action( 'init', 'sfp_seed_blog_posts', 15 );
function sfp_seed_blog_posts(): void {

	if ( get_option( 'sfp_blog_v1' ) ) {
		return;
	}

	// ── Categories ────────────────────────────────────────────────────
	$cat_wp = sfp_get_or_create_category( 'WordPress Development', 'wordpress-development' );
	$cat_au = sfp_get_or_create_category( 'Automation', 'automation' );

	// ── Posts ─────────────────────────────────────────────────────────
	$posts = array(

		// ── Post 1 ────────────────────────────────────────────────────
		array(
			'slug'    => 'headless-wordpress-astro-why-i-switched',
			'title'   => 'Why I Switched to Headless WordPress + Astro — And What I Learned',
			'excerpt' => 'After years of building traditional WordPress sites, I tried decoupling the backend from the frontend. Here\'s what actually changed, what surprised me, and when you should (and shouldn\'t) make the switch.',
			'date'    => '2026-11-10 09:00:00',
			'cats'    => array( $cat_wp ),
			'content' => <<<'EOT'
<!-- wp:paragraph -->
<p>A client came to me with a problem that felt simple: their WordPress site loaded in 4.2 seconds on mobile. Good design, solid content, clean theme — just slow. After the usual fixes (caching, image compression, CDN), I was still stuck at 2.1 seconds. Good enough for most projects, but not what they needed. That problem pushed me toward headless WordPress, and what I found there changed how I think about building sites.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">What headless WordPress actually means</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Headless WordPress means you keep WordPress for what it's genuinely good at — the admin interface, the content editor, media management, CPTs, ACF fields — and serve the public-facing website through a completely separate frontend. WordPress becomes an API layer. Your frontend framework (in this case, Astro) fetches content from the REST API and renders it into HTML.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The "head" in headless is the browser-facing layer: the HTML, the design, the user experience. When you decouple that from WordPress and hand it to a framework built specifically for frontend performance, you get different — and usually better — results on the metrics that matter.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Where traditional WordPress hits its ceiling</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Standard WordPress generates pages by running PHP on every request. It queries the database, runs all the hooks from your theme and plugins, assembles the HTML, and sends it back. This works fine for most sites. But when you need consistent sub-two-second loads on slow mobile connections with cold cache, you're fighting the architecture itself.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Even well-optimised traditional WordPress sites have overhead you can't engineer away: PHP execution time, MySQL query time, the WordPress bootstrap process itself. You can cache the final HTML, but the first user after a cache expiry gets the full dynamic render. On shared hosting or underpowered servers, that's a real problem.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Why I chose Astro over React or Next.js</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I'd looked at headless WordPress with React before. The appeal was obvious, but the complexity felt out of proportion for most client projects. A React SPA means client-side rendering, state management, and either a heavy Next.js setup or accepting poor SEO without server-side rendering.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Astro takes a fundamentally different position. It generates static HTML at build time and ships zero JavaScript by default. The home page becomes a plain HTML file sitting on a CDN. When a user requests it, they get a pre-built document from a server near them — no PHP, no database, no server round-trip at all.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>When you need interactivity — a filterable project list, a contact form — Astro's "islands architecture" lets you drop in a React or Svelte component for just that part. Everything else stays pure HTML. You pay the JavaScript cost only where you actually need it.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">What actually changed for that client</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>After migrating to headless WordPress with Astro deployed to Cloudflare Pages, the mobile Lighthouse score went from 54 to 96. Time to First Byte dropped from 1.4 seconds to under 100ms. Largest Contentful Paint — the Core Web Vitals metric Google weights most heavily — went from 4.1 seconds to 0.8 seconds.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The client's content team noticed nothing different. They write in WordPress, publish the same way. The only visible change on their end was a build notification after they hit "Publish." The invisible change was their readers getting the page in under a second, every time, from anywhere in the world.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">When it makes sense (and when it doesn't)</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Headless WordPress with Astro isn't universal. The build step — where Astro fetches all content from the API and generates HTML — means content changes don't go live instantly. Publish a post and it takes 30 seconds to a few minutes to rebuild and redeploy. For a news site publishing breaking updates, that delay is a real constraint.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>It makes sense when: performance is a primary business requirement, content changes happen on a timescale of hours rather than seconds, and you want your infrastructure costs to drop significantly. CDN hosting is a fraction of the cost of a managed PHP server.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>If you're building a portfolio, a business site, or an agency property where "fast and always available" matters more than real-time publishing, the combination of WordPress's editorial experience and Astro's static delivery is genuinely difficult to beat.</p>
<!-- /wp:paragraph -->
EOT,
		),

		// ── Post 2 ────────────────────────────────────────────────────
		array(
			'slug'    => 'custom-wordpress-rest-api-endpoints',
			'title'   => 'Building Custom WordPress REST API Endpoints — A Practical Guide',
			'excerpt' => 'Most WordPress developers use the REST API to read posts. The real power is in writing your own endpoints — custom data models, authentication, and response shapes that work exactly how your frontend needs.',
			'date'    => '2026-10-25 09:00:00',
			'cats'    => array( $cat_wp ),
			'content' => <<<'EOT'
<!-- wp:paragraph -->
<p>Most WordPress developers have at least heard of the REST API. Many have used it to fetch posts from the front end. But the part that actually changes what you can build — writing your own custom endpoints — doesn't get nearly as much attention. Here's how to do it properly, with real code.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Why custom endpoints matter</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>WordPress's built-in REST routes give you access to posts, pages, users, and taxonomies. That covers a lot of ground. But when you're building a headless frontend or a third-party integration, you usually need data shaped differently than the defaults provide — or data from multiple sources combined into a single response.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>A custom endpoint lets you define exactly what data it returns, how it's structured, what authentication it requires, and what it accepts as input. You're not constrained by the built-in routes' response format or query limitations.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">The basic structure: register_rest_route()</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every custom REST endpoint in WordPress is registered with <code>register_rest_route()</code> inside a callback on the <code>rest_api_init</code> action. Here's a minimal working example:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>add_action( 'rest_api_init', function () {
    register_rest_route( 'myplugin/v1', '/stats', array(
        'methods'             => 'GET',
        'callback'            => 'my_get_stats',
        'permission_callback' => '__return_true', // public endpoint
    ) );
} );

function my_get_stats( WP_REST_Request $request ): WP_REST_Response {
    $data = array(
        'projects' => wp_count_posts( 'sfp_project' )->publish,
        'articles' => wp_count_posts( 'post' )->publish,
    );
    return new WP_REST_Response( $data, 200 );
}</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>That registers <code>GET /wp-json/myplugin/v1/stats</code>. Hit it in a browser or with <code>fetch()</code> and you get a JSON response back.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Authentication: when and how</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Not every endpoint needs authentication. Public data — blog post listings, project titles, public stats — can use <code>__return_true</code> as the permission callback. For anything sensitive or write-based, you need to verify who's asking.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><li><strong>Application Passwords</strong> (built into WordPress 5.6+) — users generate a password in their profile, clients send it as HTTP Basic auth. Best for server-to-server integrations.</li><li><strong>Nonce authentication</strong> — works for logged-in users on the same domain. Useful for admin AJAX replacements.</li><li><strong>JWT tokens</strong> — via a plugin, best for mobile apps and SPAs where you need short-lived stateless tokens.</li></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>For most headless builds where the frontend fetches public content at build time, no authentication is needed at all. The build process reads the API, generates HTML, and deploys. The end user never touches the API.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Validating input</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>If your endpoint accepts parameters, validate everything through the <code>args</code> array in <code>register_rest_route()</code>:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>'args' => array(
    'per_page' => array(
        'default'           => 10,
        'sanitize_callback' => 'absint',
        'validate_callback' => function ( $val ) {
            return $val > 0 && $val <= 100;
        },
    ),
    'category' => array(
        'sanitize_callback' => 'sanitize_text_field',
    ),
),</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>Now <code>$request->get_param('per_page')</code> is guaranteed to be a positive integer under 100. You can trust it without additional checks in your callback.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Returning errors properly</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Return <code>WP_Error</code> objects for error conditions. The REST API automatically converts them to properly formatted JSON error responses with the correct HTTP status code:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>if ( ! $post_id ) {
    return new WP_Error(
        'not_found',
        'The requested resource was not found.',
        array( 'status' => 404 )
    );
}</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>Register your routes under a versioned namespace (<code>myplugin/v1</code>) from the start. When you need to change the response shape later, you can add a <code>/v2</code> namespace without breaking existing clients. It's the kind of discipline that saves real headaches once an API is in production use.</p>
<!-- /wp:paragraph -->
EOT,
		),

		// ── Post 3 ────────────────────────────────────────────────────
		array(
			'slug'    => 'wordpress-n8n-automation-workflows',
			'title'   => '5 WordPress Automations I Built With n8n (And Why I\'ll Never Go Back)',
			'excerpt' => 'I\'ve replaced hours of manual admin work with n8n workflows that run automatically — contact form to CRM, post published to Slack, weekly site health reports. Here\'s exactly how each one is built.',
			'date'    => '2026-10-08 09:00:00',
			'cats'    => array( $cat_au ),
			'content' => <<<'EOT'
<!-- wp:paragraph -->
<p>I used to spend about two hours each week on tasks that weren't really tasks — copying form submission data into a spreadsheet, sending "post is live" Slack messages, manually checking if scheduled posts had actually published. Work about work. The kind of thing that isn't important enough to hire for but irritating enough that it distracts from actual development.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>n8n changed that. It's an open-source workflow automation tool that connects services through a visual interface, with the option to drop down to JavaScript or Python when you need custom logic. I self-host it alongside client WordPress installations and it's become a standard part of how I deliver projects.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">How n8n connects to WordPress</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>n8n has a built-in WordPress node that wraps the REST API. You give it your site URL and an Application Password (generated in WordPress user settings), and it can read posts, create content, and update metadata. For custom post types and ACF fields, you use the HTTP Request node to hit your own custom REST endpoints directly.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Automation 1: Contact form → CRM + Slack</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>When someone submits a contact form, three things happen automatically: the data goes into a CRM (HubSpot or a Notion database, depending on the client), a formatted summary appears in the team's Slack channel, and an autoresponse email goes to the sender. Zero manual steps.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The trigger is a webhook. The form sends a POST request to an n8n webhook URL on submission — Gravity Forms, WPForms, and Contact Form 7 all support this. n8n routes the data to each destination. If the CRM request fails, n8n retries it and sends an alert. No data gets lost silently.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Automation 2: Post published → Slack + social draft</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>When a WordPress post transitions to "published," a webhook fires. n8n catches it, formats the post title, URL, and excerpt, sends a Slack message to the content team, and creates a draft social post in a connected Buffer or Notion queue. The content team doesn't need to monitor publishing — they get notified and already have a draft social post ready to edit.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Automation 3: Weekly site health digest</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every Monday morning at 8am, n8n runs a scheduled workflow that hits the WordPress REST API for basic metrics — draft count, recently modified posts, any pending user registrations — and sends a formatted digest to the site owner. It takes about five minutes to build and replaces a standing "how's the site?" Slack message that nobody actually sent consistently.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Automation 4: New project → invoice draft</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>When a custom post type entry for a new project is created in WordPress, n8n creates a draft invoice in an accounting tool (FreshBooks or Wave) pre-populated with the project name and client details from ACF fields. The account manager gets a Slack message with a link to review and send the invoice. The entire back-office workflow is initiated by a single WordPress publish action.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Automation 5: User registration → welcome sequence</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>For membership sites or any WordPress installation with user registration, n8n can listen for new user registrations via webhook and trigger a welcome email sequence, add the user to a Mailchimp or ActiveCampaign list with custom tags, and log the registration in a reporting spreadsheet. All without any dedicated email marketing plugin — just the core WordPress registration event and n8n routing the data.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">The practical point</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>None of these automations is complicated to build once you understand the pattern: WordPress fires a webhook, n8n receives it, routes the data, and calls whatever APIs need to know about it. Setup time for each is an hour or two. The return on that time is measured in years of saved manual work.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>If you're managing WordPress sites professionally and not using some form of automation for repetitive operations, you're leaving time on the table. n8n is a low-barrier way to start — self-hostable, free for most use cases, and genuinely fun to work with.</p>
<!-- /wp:paragraph -->
EOT,
		),

		// ── Post 4 ────────────────────────────────────────────────────
		array(
			'slug'    => 'wordpress-performance-lighthouse-100',
			'title'   => 'How I Optimized a WordPress Site to Score 97 on Google Lighthouse',
			'excerpt' => 'A client\'s site was scoring 54 on mobile PageSpeed. After a focused performance sprint, it hit 97. Here\'s exactly what I changed, in the order I changed it, and which steps made the biggest difference.',
			'date'    => '2026-09-22 09:00:00',
			'cats'    => array( $cat_wp ),
			'content' => <<<'EOT'
<!-- wp:paragraph -->
<p>Google's PageSpeed Insights uses Lighthouse under the hood, and while a perfect score is never the goal in itself, it's a useful proxy for "this site loads fast and doesn't do anything annoying." The techniques that push a site toward 100 are the same ones that meaningfully reduce bounce rate and improve Core Web Vitals — the signals Google uses for ranking. Here's the actual sequence of changes I made on a real client project, from 54 to 97 on mobile.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Start with a real audit, not a template checklist</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Before touching anything, run Lighthouse in Chrome DevTools on a throttled mobile connection (Slow 4G is the useful preset). Read the Opportunities and Diagnostics sections carefully. The order of impact varies by site — don't apply a generic fix list. On this project, the top three opportunities were image format and sizing, render-blocking resources, and unused JavaScript. That's what I addressed first, in that order.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Images: the single biggest win on most sites</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The homepage hero was a 2.4MB JPEG uploaded at full camera resolution. After converting to WebP with Imagify and serving it at the rendered width (not full-resolution), it dropped to 340KB. Properly sizing images for their rendered dimensions and adding <code>loading="lazy"</code> to below-fold images contributed nearly 20 Lighthouse points on its own.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>For custom image output in theme templates, using <code>wp_get_attachment_image()</code> instead of hardcoded <code>img</code> tags gets you WordPress's native responsive image markup — srcset with multiple sizes, correct dimensions, and lazy loading — for free.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Render-blocking resources</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Google fonts were loading synchronously in the head. Switching to <code>font-display: swap</code> in the Google Fonts URL parameters removed the render block. For plugin stylesheets that weren't needed above the fold, I moved their load to the footer or deregistered them on pages where they weren't used. Query Monitor is invaluable for identifying which plugin loads what on which page.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>JavaScript: every plugin that loads a script globally when it only needs to be on specific pages is a performance liability. Conditional dequeuing based on <code>is_page()</code> or post type checks is tedious work but adds up quickly. WooCommerce scripts on a blog post, contact form scripts on the homepage — these are common culprits.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Caching properly</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Full-page caching is non-negotiable. Without it, every WordPress request triggers a full PHP and MySQL cycle. With a page cache, repeat visitors get a pre-built HTML file, the same as a static site. WP Rocket handles page cache, browser cache, database optimisation, and CSS/JS minification in one panel.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Set long browser cache expiry headers for static assets. Images, fonts, and CSS that don't change should be cached for a year or more. WordPress's default is nothing on most hosting configurations. Adding proper <code>Cache-Control</code> headers either via .htaccess or through WP Rocket's browser cache settings is a few minutes of work with real measurable impact.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">The Core Web Vitals that actually moved the score</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Largest Contentful Paint (LCP)</strong> — usually the hero image or main heading. For the hero image, adding <code>fetchpriority="high"</code> to the img tag so the browser prioritises it over other resources moved LCP from 4.1 to 1.9 seconds on its own. If your LCP element is loaded via CSS <code>background-image</code>, switch it to an <code>img</code> element — browsers can't preload background images.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Cumulative Layout Shift (CLS)</strong> — elements moving around after page load. The most common culprits are images without explicit width/height attributes and fonts loading and swapping. Add dimensions to every image. It's unglamorous work but it eliminates CLS almost entirely on content sites.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Interaction to Next Paint (INP)</strong> — primarily affected by heavy JavaScript on the main thread. Deferring non-critical scripts and removing plugins with large JS bundles that you don't actually need addresses most INP issues on content sites.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Measure on Google's PageSpeed Insights rather than local Lighthouse — mobile scores from Google's servers reflect real-world conditions better than a throttled laptop simulation. The numbers from PSI are what actually matter for search ranking.</p>
<!-- /wp:paragraph -->
EOT,
		),

		// ── Post 5 ────────────────────────────────────────────────────
		array(
			'slug'    => 'wordpress-plugin-oop-php',
			'title'   => 'PHP OOP for WordPress Plugins — Stop Writing Code You\'ll Regret in Six Months',
			'excerpt' => 'Procedural WordPress code scales until it doesn\'t. Here\'s how I structure plugins using classes, namespaces, and dependency injection — in a way that\'s testable, maintainable, and not a nightmare to inherit.',
			'date'    => '2026-09-05 09:00:00',
			'cats'    => array( $cat_wp ),
			'content' => <<<'EOT'
<!-- wp:paragraph -->
<p>WordPress core was largely built with procedural PHP, and most tutorials still teach it that way: a functions.php file, a bunch of <code>add_action()</code> calls, global variables passed between functions. It works. For small projects it's fine. But somewhere around 500 lines of procedural plugin code, things start to get hard to reason about. Functions with similar names. Unclear dependencies. Side effects that happen because of load order.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Here's the structure I use for every serious plugin I build. Not a theoretical exercise — this is the pattern that's survived code reviews, team handoffs, and the experience of opening your own code six months later.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">The basic plugin class</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every plugin I build starts with a main class that owns the plugin's lifecycle. The main plugin file — the one with the Plugin Name: header — does almost nothing except instantiate this class:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>// my-plugin.php (main plugin file)
require_once plugin_dir_path( __FILE__ ) . 'includes/class-my-plugin.php';
add_action( 'plugins_loaded', array( My_Plugin::class, 'get_instance' ) );

// includes/class-my-plugin.php
class My_Plugin {
    private static ?My_Plugin $instance = null;
    private string $version = '1.0.0';

    private function __construct() {
        $this->init_hooks();
    }

    public static function get_instance(): My_Plugin {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function init_hooks(): void {
        add_action( 'init', array( $this, 'register_post_types' ) );
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_filter( 'the_content', array( $this, 'filter_content' ) );
    }
}</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>The singleton pattern ensures the plugin initialises once. All hooks are registered in one place (<code>init_hooks</code>), so you can see the entire plugin's behaviour at a glance without grepping through multiple files.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Using namespaces to avoid collisions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>PHP namespaces let you name your classes whatever makes sense without worrying about conflicts with other plugins. Add a namespace declaration at the top of each file:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>namespace MyPlugin\Core;

class Plugin {
    // your code here
}

// In the main plugin file:
use MyPlugin\Core\Plugin;
add_action( 'plugins_loaded', array( Plugin::class, 'get_instance' ) );</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>Now your class can be named "Plugin" without conflicting with any other plugin that also has a class called Plugin. The namespace is your unique identifier. It also makes autoloading with Composer's PSR-4 standard trivially simple.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Separating concerns with sub-classes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>When the main class gets complex, split it. Admin functionality in an Admin class. Front-end output in a Frontend class. REST API endpoints in an Api class. The main plugin class instantiates these and passes them any shared dependencies:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>private function init_hooks(): void {
    $assets = new Assets_Loader( $this->version );
    $admin  = new Admin( $assets );
    $api    = new REST_API();

    add_action( 'admin_enqueue_scripts', array( $admin, 'enqueue_scripts' ) );
    add_action( 'rest_api_init',         array( $api,   'register_routes'  ) );
}</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p>Each class has a single responsibility. The Admin class doesn't know about the REST API. The REST_API class doesn't touch the admin. When a bug appears in admin behaviour, you open one file. When you want to extend the API, you open one file. This sounds obvious but it's a significant difference in practice once a plugin gets past a few hundred lines.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Why this matters for maintenance</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The real argument for OOP in WordPress isn't elegance — it's the experience of opening a plugin six months after you wrote it and being able to understand it in ten minutes instead of an hour. Procedural code that works fine is still harder to navigate at scale. You end up grepping for function names, following a trail of add_action calls, and hoping nothing was added under a confusingly similar name.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>OOP forces you to think about structure upfront. That thinking pays back every time someone — including you — has to work inside that code later. For anything beyond a simple snippet, it's worth the small initial overhead of setting up a proper class structure from day one.</p>
<!-- /wp:paragraph -->
EOT,
		),

	); // end $posts array

	// ── Insert posts ──────────────────────────────────────────────────
	foreach ( $posts as $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'post' ) ) {
			continue; // already exists
		}

		$post_id = wp_insert_post( array(
			'post_title'    => $p['title'],
			'post_name'     => $p['slug'],
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => $p['content'],
			'post_status'   => 'publish',
			'post_type'     => 'post',
			'post_date'     => $p['date'],
			'post_date_gmt' => get_gmt_from_date( $p['date'] ),
		) );

		if ( $post_id && ! is_wp_error( $post_id ) && ! empty( $p['cats'] ) ) {
			wp_set_post_categories( $post_id, $p['cats'], false );
		}
	}

	update_option( 'sfp_blog_v1', '1' );
}

/**
 * One-time seeder: download copyright-free featured images (Unsplash License)
 * and attach them as post thumbnails.
 *
 * WHY we bypass media_sideload_image():
 *   That function uses a regex requiring the URL to end with .jpg/.png BEFORE
 *   the query string. Unsplash URLs have no file extension in the path
 *   (/photo-abc123, not /photo.jpg), so it always returns "Invalid image URL".
 *
 * Instead we use wp_remote_get() to fetch the bytes, write the file directly
 * into wp-uploads, then call wp_insert_attachment(). No admin-context required.
 *
 * Photo credits (Unsplash License — free for any use, no attribution required):
 *   - 1517694712202-14dd9538aa97: Fotis Fotopoulos — laptop with code
 *   - 1461749280684-dccba630e2f6: Jefferson Santos — IDE with colourful code
 *   - 1555066931-4365d14bab8c:   Ilya Pavlov — code editor
 *   - 1550439062-609e1531270e:   Taylor Vick — server infrastructure
 *   - 1542831371-29b0f74f9713:   Luca Bravo — laptop showing code
 */
add_action( 'init', 'sfp_seed_blog_images', 20 );
function sfp_seed_blog_images(): void {

	// v2 key — resets after the broken v1 run that left no images
	if ( get_option( 'sfp_blog_images_v2' ) ) {
		return;
	}

	if ( ! get_option( 'sfp_blog_v1' ) ) {
		return; // posts must exist first
	}

	$post_images = array(

		'headless-wordpress-astro-why-i-switched' => array(
			'url'      => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&h=630&fit=crop&q=80&auto=format',
			'filename' => 'headless-wordpress-astro.jpg',
			'alt'      => 'Laptop screen showing HTML and JavaScript code — headless WordPress and Astro development',
		),

		'custom-wordpress-rest-api-endpoints' => array(
			'url'      => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&h=630&fit=crop&q=80&auto=format',
			'filename' => 'wordpress-rest-api.jpg',
			'alt'      => 'Colourful code on a monitor — building custom WordPress REST API endpoints',
		),

		'wordpress-n8n-automation-workflows' => array(
			'url'      => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&h=630&fit=crop&q=80&auto=format',
			'filename' => 'wordpress-n8n-automation.jpg',
			'alt'      => 'Code editor with syntax highlighting — WordPress and n8n workflow automation',
		),

		'wordpress-performance-lighthouse-100' => array(
			'url'      => 'https://images.unsplash.com/photo-1550439062-609e1531270e?w=1200&h=630&fit=crop&q=80&auto=format',
			'filename' => 'wordpress-performance-lighthouse.jpg',
			'alt'      => 'Server infrastructure in a data centre — WordPress performance optimisation and Lighthouse scoring',
		),

		'wordpress-plugin-oop-php' => array(
			'url'      => 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=1200&h=630&fit=crop&q=80&auto=format',
			'filename' => 'wordpress-php-oop-plugin.jpg',
			'alt'      => 'Laptop screen showing PHP code — object-oriented WordPress plugin development',
		),

	);

	foreach ( $post_images as $slug => $img ) {

		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post instanceof WP_Post ) {
			continue;
		}

		if ( has_post_thumbnail( $post->ID ) ) {
			continue;
		}

		$attachment_id = sfp_fetch_and_attach_image(
			$img['url'],
			$post->ID,
			$img['filename'],
			$img['alt']
		);

		if ( $attachment_id > 0 ) {
			set_post_thumbnail( $post->ID, $attachment_id );
		}
	}

	update_option( 'sfp_blog_images_v2', '1' );
}

/**
 * Download a remote image, save it to wp-uploads, register it as a
 * media-library attachment, and return the attachment ID.
 *
 * Works without GD/Imagick — no thumbnail generation needed; the original
 * file is used as-is for featured-image display.
 */
function sfp_fetch_and_attach_image( string $url, int $post_id, string $filename, string $alt ): int {

	// 1. Fetch image bytes via WordPress HTTP API (uses cURL when available)
	$response = wp_remote_get( $url, array(
		'timeout'   => 30,
		'sslverify' => false,
	) );

	if ( is_wp_error( $response ) ) {
		return 0;
	}

	if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return 0;
	}

	$body = wp_remote_retrieve_body( $response );
	if ( empty( $body ) ) {
		return 0;
	}

	// 2. Write to the current month's upload folder
	$upload    = wp_upload_dir();
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$file_path = trailingslashit( $upload['path'] ) . $filename;
	$file_url  = trailingslashit( $upload['url'] )  . $filename;

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	if ( false === file_put_contents( $file_path, $body ) ) {
		return 0;
	}

	// 3. Register as a WordPress attachment (no admin includes required)
	$attachment_id = wp_insert_attachment(
		array(
			'guid'           => $file_url,
			'post_mime_type' => 'image/jpeg',
			'post_title'     => sanitize_text_field( ucwords( str_replace( '-', ' ', pathinfo( $filename, PATHINFO_FILENAME ) ) ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$file_path,
		$post_id,
		true  // wp_error on failure
	);

	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $file_path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return 0;
	}

	// 4. Generate metadata — getimagesize() works without GD/Imagick so we
	//    at least get correct dimensions; thumbnail generation is skipped if
	//    no image editor is available, which is fine for display purposes.
	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}
	$meta = wp_generate_attachment_metadata( $attachment_id, $file_path );
	if ( ! empty( $meta ) ) {
		wp_update_attachment_metadata( $attachment_id, $meta );
	}

	// 5. Alt text
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );

	return (int) $attachment_id;
}

/**
 * Get a category term ID, creating it if it doesn't exist.
 */
function sfp_get_or_create_category( string $name, string $slug ): int {
	$existing = get_category_by_slug( $slug );
	if ( $existing ) {
		return (int) $existing->term_id;
	}
	$result = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	if ( is_wp_error( $result ) ) {
		return 0;
	}
	return (int) $result['term_id'];
}
