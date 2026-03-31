<?php
/**
 * Admin UI functions for Writing Style Post Generator.
 *
 * @package writing-style-post-generator
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Writing Style Post Generator Tools submenu page.
 *
 * @return void
 */
function writing_style_post_generator_register_tools_submenu() {
	add_submenu_page(
		'tools.php',
		'Writing Style Post Generator',
		'Writing Style Post Generator',
		'manage_options',
		'writing-style-post-generator-tools',
		'writing_style_post_generator_tools_page_callback'
	);
}

/**
 * Render the Writing Style Post Generator Tools page.
 *
 * @return void
 */
function writing_style_post_generator_tools_page_callback() {
	printf(
		'<div class="wrap" id="writing-style-post-generator-app">%s</div>',
		esc_html__( 'Loading…', 'writing-style-post-generator' )
	);
}

/**
 * Enqueue Editor assets.
 */
function writing_style_post_generator_admin_enqueue_scripts() {
	$screen = get_current_screen();

	if ( 'tools_page_writing-style-post-generator-tools' !== $screen->id ) {
		return;
	}

    wp_enqueue_script( 'wp-ai-client' );

    // Should be removed once 7.0 is released.
    wp_enqueue_script_module( '@wordpress/core-abilities' );
    wp_enqueue_script_module( '@wordpress/abilities' );

    $asset_file = include plugin_dir_path( __DIR__ ) . 'build/index.asset.php';

    wp_enqueue_script_module(
        'writing-style-post-generator-script',
        plugins_url( 'build/index.js', __DIR__ ),
        array( '@wordpress/abilities' ),
        $asset_file['version'],
    );

    wp_enqueue_style(
        'writing-style-post-generator-style',
        plugins_url( 'build/style-index.css', __DIR__ ),
        array(),
        $asset_file['version'],
    );
}
