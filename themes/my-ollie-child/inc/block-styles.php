<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'sfp_register_block_styles' );
function sfp_register_block_styles() {
	register_block_style( 'core/button', array(
		'name'  => 'sfp-brand',
		'label' => 'Brand (CTA)',
	) );
	register_block_style( 'core/button', array(
		'name'  => 'sfp-ghost',
		'label' => 'Ghost',
	) );
}
