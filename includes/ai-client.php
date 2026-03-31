<?php
/**
 * AI Client functions for Writing Style Post Generator.
 *
 * @package writing-style-post-generator
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Initialize any plugin functionality
 *
 * @return void
 */
function writing_style_post_generator_init() {
    if ( class_exists( 'WordPress\AI_Client\AI_Client' ) ) {
        \WordPress\AI_Client\AI_Client::init();
    }
}

/**
 * Set a custom request timeout for the AI Client.
 *
 * @return int
 */
function writing_style_post_generator_set_request_timeout() {
    return 120;
}
