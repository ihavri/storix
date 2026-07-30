<?php
/**
 * Plugin Name: Storix
 * Description: A modular story plugin for WordPress and WooCommerce.
 * Version: 1.0.0
 * Author: Havri
 * Text Domain: storix
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autoload = __DIR__ . '/vendor/autoload.php';

if ( file_exists( $autoload ) ) {
	require_once $autoload;
}

add_action( 'plugins_loaded', function () {
	if ( class_exists( \Storix\Core\Plugin::class ) ) {
		\Storix\Core\Plugin::instance()->boot();
	}
} );