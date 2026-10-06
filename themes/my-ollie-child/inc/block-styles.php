<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'cop_register_block_styles' );
function cop_register_block_styles() {
	register_block_style( 'core/button', array(
		'name'  => 'cop-gold',
		'label' => 'Gold (CTA)',
	) );
}
