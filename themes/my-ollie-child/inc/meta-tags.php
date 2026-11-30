<?php
defined( 'ABSPATH' ) || exit;

/**
 * SEO meta output: canonical, description, Open Graph, Twitter Card, JSON-LD.
 * Short-circuits when Yoast SEO is active — it handles all meta output.
 */
add_action( 'wp_head', 'sfp_meta_tags', 2 );
function sfp_meta_tags(): void {

	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}

	$site_name = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
	$title     = '';
	$desc      = '';
	$og_type   = 'website';
	$robots    = 'index, follow';
	$img_url   = '';

	if ( is_front_page() ) {
		$title = $site_name . ' — PHP & WordPress Developer';
		$desc  = 'Custom WordPress development: headless CMS builds, Astro frontends, REST APIs & n8n workflow automation. Based in Chandigarh, India.';

	} elseif ( is_page( 'about' ) ) {
		$title = 'About ' . $site_name . ' — PHP & WordPress Developer';
		$desc  = 'Background, skills, and expertise of a WordPress developer specialising in headless CMS, REST APIs, Astro, and automation workflows.';

	} elseif ( is_page( 'projects' ) ) {
		$title = 'Projects — ' . $site_name;
		$desc  = 'Real-world WordPress projects: custom themes, headless CMS builds, CI/CD pipelines, REST API integrations, and automation workflows.';

	} elseif ( is_page( 'services' ) ) {
		$title = 'Services — ' . $site_name;
		$desc  = 'WordPress development services including headless CMS + Astro builds, custom plugins, REST APIs, performance optimisation, and n8n automation.';

	} elseif ( is_page( 'contact' ) ) {
		$title = 'Get in Touch — ' . $site_name;
		$desc  = 'Start a conversation about your next WordPress project — custom development, headless builds, or automation workflows.';

	} elseif ( is_singular( 'sfp_project' ) ) {
		$og_type = 'article';
		$excerpt = get_the_excerpt();
		$title   = get_the_title() . ' — ' . $site_name;
		$desc    = $excerpt ?: get_the_title();
		if ( has_post_thumbnail() ) {
			$img_url = (string) get_the_post_thumbnail_url( null, 'large' );
		}

	} elseif ( is_home() || ( is_archive() && ! is_tax() ) ) {
		$title = 'Articles — ' . $site_name;
		$desc  = 'Writing about WordPress development, PHP, headless CMS, Astro, REST APIs, and automation — practical guides from real project experience.';

	} elseif ( is_tax() ) {
		$term  = get_queried_object();
		$title = ( $term instanceof WP_Term ? $term->name : '' ) . ' Articles — ' . $site_name;
		$desc  = 'Articles about ' . ( $term instanceof WP_Term ? $term->name : 'this topic' ) . ' by ' . $site_name . '.';

	} elseif ( is_single() ) {
		$og_type = 'article';
		$excerpt = get_the_excerpt();
		$title   = get_the_title() . ' — ' . $site_name;
		$desc    = $excerpt ?: '';
		if ( has_post_thumbnail() ) {
			$img_url = (string) get_the_post_thumbnail_url( null, 'large' );
		}

	} elseif ( is_search() ) {
		$robots = 'noindex, follow';
		$title  = 'Search Results — ' . $site_name;

	} elseif ( is_404() ) {
		$robots = 'noindex, follow';
		$title  = 'Page Not Found — ' . $site_name;

	} else {
		return;
	}

	// Sanitise
	$desc    = esc_attr( wp_strip_all_tags( wp_trim_words( $desc, 32, '…' ) ) );
	$title   = esc_attr( wp_strip_all_tags( $title ) );
	$url     = esc_url( get_permalink() ?: home_url( '/' ) );
	$img_url = $img_url ? esc_url( $img_url ) : '';

	echo "\n";

	// Robots directive
	echo '<meta name="robots" content="' . esc_attr( $robots ) . '">' . "\n";

	// Canonical — prevents duplicate-content penalties from paginated/filtered URLs
	echo '<link rel="canonical" href="' . $url . '">' . "\n";

	// Meta description
	if ( $desc ) {
		echo '<meta name="description" content="' . $desc . '">' . "\n";
	}

	// Open Graph
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:url" content="' . $url . '">' . "\n";
	if ( $title ) {
		echo '<meta property="og:title" content="' . $title . '">' . "\n";
	}
	if ( $desc ) {
		echo '<meta property="og:description" content="' . $desc . '">' . "\n";
	}
	if ( $img_url ) {
		echo '<meta property="og:image" content="' . $img_url . '">' . "\n";
		echo '<meta property="og:image:width" content="1200">' . "\n";
		echo '<meta property="og:image:height" content="630">' . "\n";
	}

	// Twitter Card
	$card_type = $img_url ? 'summary_large_image' : 'summary';
	echo '<meta name="twitter:card" content="' . esc_attr( $card_type ) . '">' . "\n";
	if ( $title ) {
		echo '<meta name="twitter:title" content="' . $title . '">' . "\n";
	}
	if ( $desc ) {
		echo '<meta name="twitter:description" content="' . $desc . '">' . "\n";
	}
	if ( $img_url ) {
		echo '<meta name="twitter:image" content="' . $img_url . '">' . "\n";
	}

	// JSON-LD Structured Data
	sfp_output_json_ld( $og_type, $title );
}

/**
 * Output JSON-LD structured data:
 * - Person schema on the homepage
 * - Article schema on standard blog post single pages
 */
function sfp_output_json_ld( string $og_type, string $title ): void {
	$name     = function_exists( 'get_field' ) ? ( get_field( 'developer_name', 'option' ) ?: 'Amit Gairola' ) : 'Amit Gairola';
	$home_url = home_url( '/' );
	$schema   = null;

	if ( is_front_page() ) {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Person',
			'name'     => $name,
			'url'      => $home_url,
			'jobTitle' => 'PHP & WordPress Developer',
			'worksFor' => array(
				'@type' => 'Organization',
				'name'  => 'Digital Suntech',
				'url'   => 'https://digitalsuntech.com',
			),
			'address'  => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Chandigarh',
				'addressCountry'  => 'IN',
			),
			'sameAs'   => array(
				'https://in.linkedin.com/in/amit-gairola-10509035b',
				'https://github.com/amitgairola22-crypto',
			),
			'knowsAbout' => array(
				'WordPress', 'PHP', 'REST API', 'Astro', 'Headless CMS',
				'n8n', 'CI/CD', 'JavaScript', 'MySQL',
			),
		);

	} elseif ( $og_type === 'article' && is_single() && get_post_type() === 'post' ) {
		$post_id  = get_the_ID();
		$pub_date = get_the_date( 'c', $post_id );
		$mod_date = get_the_modified_date( 'c', $post_id );
		$img_url  = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';

		$schema = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => html_entity_decode( $title, ENT_QUOTES ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => $name,
				'url'   => $home_url,
			),
			'publisher'        => array(
				'@type' => 'Person',
				'name'  => $name,
				'url'   => $home_url,
			),
			'datePublished'    => $pub_date,
			'dateModified'     => $mod_date,
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => esc_url( get_permalink() ),
			),
		);
		if ( $img_url ) {
			$schema['image'] = esc_url( $img_url );
		}
	}

	if ( $schema ) {
		echo '<script type="application/ld+json">'
			. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
			. '</script>' . "\n";
	}
}
