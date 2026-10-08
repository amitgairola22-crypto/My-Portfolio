<?php
/**
 * Small shared presentational helpers reused across homepage sections
 * (and future pages) — SectionHeader/Tag/Icon match the design system's
 * own components/core/*.jsx, decompiled out of the approved prototype.
 * See [[technique_decompile_prototype_bundles]] in project memory.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline an icon SVG from assets/icons/ by name. Icons are Lucide (ISC);
 * see assets/icons/LICENSE.txt. Cached per-request so repeated calls for
 * the same icon don't re-read the file.
 */
function cop_icon( $name, $size = 16, $class = '' ) {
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
	if ( ! $svg ) {
		return '';
	}

	$svg = preg_replace( '/width="24"/', 'width="' . (int) $size . '"', $svg, 1 );
	$svg = preg_replace( '/height="24"/', 'height="' . (int) $size . '"', $svg, 1 );
	if ( $class ) {
		// Append to the lucide-static source's own `class="lucide lucide-x"`
		// rather than inserting a second `class` attribute — the source's
		// `<svg\n  class="..."` (attributes on their own lines, not
		// `<svg class=`) meant an earlier version of this that matched
		// `<svg ` literally never actually matched anything.
		$svg = preg_replace( '/class="([^"]*)"/', 'class="$1 ' . esc_attr( $class ) . '"', $svg, 1 );
	}
	return $svg;
}

/**
 * The chyron section header used by every homepage section: eyebrow (with
 * optional icon), title, and an optional action link on the right.
 */
function cop_section_header( $args ) {
	$args = wp_parse_args( $args, array(
		'eyebrow'      => '',
		'icon'         => '',
		'title'        => '',
		'action_label' => '',
		'action_href'  => '',
		'action_icon'  => 'chevron-right',
		'level'        => 2,
	) );

	$tag = 'h' . (int) $args['level'];
	?>
	<div class="cop-section-header">
		<div class="cop-section-header__text">
			<?php if ( $args['eyebrow'] ) : ?>
				<div class="cop-section-header__eyebrow">
					<?php if ( $args['icon'] ) echo cop_icon( $args['icon'], 11 ); // phpcs:ignore ?>
					<span><?php echo esc_html( $args['eyebrow'] ); ?></span>
				</div>
			<?php endif; ?>
			<<?php echo esc_html( $tag ); ?> class="cop-section-header__title"><?php echo esc_html( $args['title'] ); ?></<?php echo esc_html( $tag ); ?>>
		</div>
		<?php if ( $args['action_label'] && $args['action_href'] ) : ?>
			<a class="cop-btn-ghost cop-section-header__action" href="<?php echo esc_url( $args['action_href'] ); ?>">
				<?php echo esc_html( $args['action_label'] ); ?>
				<?php echo cop_icon( $args['action_icon'], 14 ); // phpcs:ignore ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Small rounded-pill tag, e.g. "28 programs · 5 series" in the hero.
 */
function cop_tag( $label, $icon = '', $tone = 'neutral' ) {
	?>
	<span class="cop-tag cop-tag--<?php echo esc_attr( $tone ); ?>">
		<?php if ( $icon ) echo cop_icon( $icon, 11 ); // phpcs:ignore ?>
		<?php echo esc_html( $label ); ?>
	</span>
	<?php
}
