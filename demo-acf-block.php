<?php
/**
 * Plugin Name: Demo ACF Block
 * Description: Teaching plugin that registers a minimal ACF Block API v3 block.
 * Version: 0.1.0
 * Author: George Stephanis
 * Requires at least: 6.6
 * Requires PHP: 7.4
 *
 * @package DemoACFBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register our demo block from block.json metadata.
 *
 * Why metadata registration?
 * - WordPress treats block.json as the canonical source of block settings.
 * - ACF Block API v3 settings can live beside normal block settings in "acf".
 * - This keeps the registration readable for beginners.
 */
function demo_acf_block_register_blocks() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		// ACF must be active for the "acf" key in block.json to be meaningful.
		return;
	}

	register_block_type( __DIR__ . '/blocks/basic-acf-demo' );
}
add_action( 'init', 'demo_acf_block_register_blocks' );
