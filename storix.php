<?php
/**
 * Plugin Name: Storix
 * Plugin URI: https://github.com/ihavri/storix
 * Description: Modular story plugin for WordPress.
 * Version: 1.0.0
 * Author: ihavri
 * Text Domain: storix
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STORIX_VERSION', '1.0.0' );
define( 'STORIX_FILE', __FILE__ );
define( 'STORIX_PATH', plugin_dir_path( __FILE__ ) );
define( 'STORIX_URL', plugin_dir_url( __FILE__ ) );
define( 'STORIX_BASENAME', plugin_basename( __FILE__ ) );

$autoload_file = STORIX_PATH . 'vendor/autoload.php';

if ( file_exists( $autoload_file ) && is_readable( $autoload_file ) ) {
	require_once $autoload_file;
}

add_action(
	'plugins_loaded',
	static function () {
		if ( class_exists( \Storix\Core\Plugin::class ) ) {
			\Storix\Core\Plugin::instance()->boot();
		}
	}
);