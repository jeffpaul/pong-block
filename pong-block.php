<?php
/**
 * Plugin Name:       Pong Block
 * Plugin URI:        https://github.com/jeffpaul/pong-block
 * Description:       Adds a playable, accessible Pong game to your posts and pages. Customize difficulty, color scheme, and controls for the ultimate classic game experience.
 * Requires at least: 6.9
 * Requires PHP:      8.1
 * Version:           0.1.2
 * Author:            Jeffrey Paul
 * Author URI:        https://jeffpaul.com
 * License:           GPL-2.0-or-later
 * License URI:       https://spdx.org/licenses/GPL-2.0-or-later.html
 * Text Domain:       pong-block
 *
 * @package           Pong Block
 */

// Useful global constants.
define( 'PONG_BLOCK_VERSION', '0.1.2' );

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block using the metadata loaded from the `block.json` file.
 * Behind the scenes, it registers also all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://developer.wordpress.org/reference/functions/register_block_type/
 */
function pong_block_init() {
	if ( ! file_exists( __DIR__ . '/build/block.json' ) ) {
		return;
	}
	$block_type = register_block_type( __DIR__ . '/build/' );
	if ( ! $block_type ) {
		return;
	}

	// The view script reads `wp.i18n` at runtime instead of importing it, so
	// it has no `wp-i18n` dependency of its own. Setting its translations
	// adds that dependency and loads the strings on the front end.
	foreach ( $block_type->view_script_handles as $handle ) {
		wp_set_script_translations( $handle, 'pong-block' );
	}
}
add_action( 'init', 'pong_block_init' );

