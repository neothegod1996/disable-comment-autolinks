<?php
/**
 * Plugin Name: Disable Comment Autolinks
 * Plugin URI: https://carlosmr.com
 * Description: Stop automatic plain-text URL linking in standard comment output.
 * Version: 0.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: disable-comment-autolinks
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_dca_load_textdomain', 0 );

function cmr_dca_load_textdomain() {
    load_plugin_textdomain( 'disable-comment-autolinks', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'init', 'cmr_dca_remove_autolinks', 20 );

function cmr_dca_remove_autolinks() {
    remove_filter( 'comment_text', 'make_clickable', 9 );
}
