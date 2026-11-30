<?php
defined( 'ABSPATH' ) || exit;

$sfp_services = get_posts( array(
	'post_type'      => 'sfp_service',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );

// Fallback static services before CPTs are populated
$sfp_fallback = array(
	array(
		'title' => 'WordPress Development',
		'icon'  => 'layout-template',
		'desc'  => 'Custom themes, child themes, plugins, CPTs, ACF fields, Gutenberg blocks, and Full Site Editing — built to your exact spec.',
	),
	array(
		'title' => 'PHP & REST API Development',
		'icon'  => 'plug',
		'desc'  => 'Custom REST API endpoints, third-party integrations, webhook pipelines, and OOP PHP backends that scale reliably.',
	),
	array(
		'title' => 'Performance Optimization',
		'icon'  => 'gauge',
		'desc'  => 'Core Web Vitals audits, caching strategy, image pipelines, and CDN integration to hit Lighthouse 95+ scores.',
	),
	array(
		'title' => 'WordPress Security & Maintenance',
		'icon'  => 'shield',
		'desc'  => 'Malware removal, file integrity checks, security hardening, SSL configuration, and ongoing site maintenance.',
	),
	array(
		'title' => 'AI & n8n Workflow Automation',
		'icon'  => 'zap',
		'desc'  => 'Automated workflows connecting WordPress to CRM, email marketing, and third-party apps via n8n and AI agents.',
	),
	array(
		'title' => 'CI/CD & Deployment',
		'icon'  => 'git-branch',
		'desc'  => 'GitHub Actions pipelines, SSH-based deployment, staging environments, and automated testing for WordPress projects.',
	),
	array(
		'title' => 'Headless WordPress + Astro',
		'icon'  => 'layers',
		'desc'  => 'Decoupled architecture with WordPress as a headless CMS and Astro for the frontend — blazing-fast static sites with a familiar WP content workflow.',
	),
);
?>
<section class="sfp-services-grid alignfull">
	<div class="sfp-services-grid__inner">
		<?php sfp_section_header( array(
			'eyebrow'      => __( 'What I offer', 'my-ollie-child' ),
			'title'        => __( 'Services', 'my-ollie-child' ),
			'action_label' => __( 'Get in touch', 'my-ollie-child' ),
			'action_href'  => home_url( '/contact/' ),
		) ); ?>

		<div class="sfp-services-grid__cards">
			<?php if ( ! empty( $sfp_services ) ) :
				foreach ( $sfp_services as $sfp_si => $sfp_svc ) :
					$sfp_desc = get_the_excerpt( $sfp_svc );
					$sfp_icon_name = get_field( 'icon', $sfp_svc->ID ) ?: 'star';
					$sfp_delay = ( $sfp_si % 3 ) + 1;
			?>
			<div class="sfp-service-card">
				<div class="sfp-service-card__icon"><?php echo sfp_icon( $sfp_icon_name, 24 ); // phpcs:ignore ?></div>
				<h3 class="sfp-service-card__title"><?php echo esc_html( get_the_title( $sfp_svc ) ); ?></h3>
				<?php if ( $sfp_desc ) : ?>
				<p class="sfp-service-card__desc"><?php echo esc_html( $sfp_desc ); ?></p>
				<?php endif; ?>
			</div>
			<?php endforeach;
			else :
				foreach ( $sfp_fallback as $sfp_fi => $sfp_svc ) :
					$sfp_delay = ( $sfp_fi % 3 ) + 1; ?>
			<div class="sfp-service-card">
				<div class="sfp-service-card__icon"><?php echo sfp_icon( $sfp_svc['icon'], 24 ); // phpcs:ignore ?></div>
				<h3 class="sfp-service-card__title"><?php echo esc_html( $sfp_svc['title'] ); ?></h3>
				<p class="sfp-service-card__desc"><?php echo esc_html( $sfp_svc['desc'] ); ?></p>
			</div>
			<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>
