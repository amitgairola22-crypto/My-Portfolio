<?php
defined( 'ABSPATH' ) || exit;

/**
 * Shared presentational helpers for StackForge Portfolio templates and blocks.
 */

/**
 * Inline an SVG icon from assets/icons/ by name. Icons are Lucide (ISC).
 * Cached per-request so repeated calls for the same icon don't re-read the file.
 */
function sfp_icon( $name, $size = 16, $class = '' ) {
	static $cache = array();

	if ( ! isset( $cache[ $name ] ) ) {
		$file = get_stylesheet_directory() . '/assets/icons/' . $name . '.svg';
		if ( ! file_exists( $file ) ) {
			$cache[ $name ] = '';
		} else {
			$svg = file_get_contents( $file );
			$svg = preg_replace( '/<!--.*?-->/s', '', $svg );
			$cache[ $name ] = trim( $svg );
		}
	}

	$svg = $cache[ $name ];
	if ( ! $svg ) return '';

	$svg = preg_replace( '/width="24"/', 'width="' . (int) $size . '"', $svg, 1 );
	$svg = preg_replace( '/height="24"/', 'height="' . (int) $size . '"', $svg, 1 );
	if ( $class ) {
		$svg = preg_replace( '/class="([^"]*)"/', 'class="$1 ' . esc_attr( $class ) . '"', $svg, 1 );
	}
	return $svg;
}

/**
 * Reusable section header: eyebrow label, title, optional action link.
 */
function sfp_section_header( $args ) {
	$args = wp_parse_args( $args, array(
		'eyebrow'      => '',
		'icon'         => '',
		'title'        => '',
		'action_label' => '',
		'action_href'  => '',
		'action_icon'  => 'arrow-right',
		'level'        => 2,
	) );

	$tag = 'h' . (int) $args['level'];
	?>
	<div class="sfp-section-header">
		<div class="sfp-section-header__text">
			<?php if ( $args['eyebrow'] ) : ?>
				<div class="sfp-section-header__eyebrow">
					<?php if ( $args['icon'] ) echo sfp_icon( $args['icon'], 11 ); // phpcs:ignore ?>
					<span><?php echo wp_kses_post( $args['eyebrow'] ); ?></span>
				</div>
			<?php endif; ?>
			<<?php echo esc_html( $tag ); ?> class="sfp-section-header__title"><?php echo wp_kses_post( $args['title'] ); ?></<?php echo esc_html( $tag ); ?>>
		</div>
		<?php if ( $args['action_label'] && $args['action_href'] ) : ?>
			<a class="sfp-btn-ghost sfp-section-header__action" href="<?php echo esc_url( $args['action_href'] ); ?>">
				<?php echo wp_kses_post( $args['action_label'] ); ?>
				<?php if ( $args['action_icon'] ) echo sfp_icon( $args['action_icon'], 14 ); // phpcs:ignore ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Small rounded-pill tag, e.g. a tech stack badge.
 */
function sfp_tag( $label, $icon = '', $tone = 'neutral' ) {
	?>
	<span class="sfp-tag sfp-tag--<?php echo esc_attr( $tone ); ?>">
		<?php if ( $icon ) echo sfp_icon( $icon, 11 ); // phpcs:ignore ?>
		<?php echo wp_kses_post( $label ); ?>
	</span>
	<?php
}

/**
 * Retrieve an ACF options-page field value with a fallback default.
 */
function sfp_text( $field_key, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) return $default;
	$value = get_field( $field_key, 'option' );
	return ( $value !== null && $value !== '' ) ? $value : $default;
}
