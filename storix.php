<?php
/**
 * Plugin Name: Storix
 * Plugin URI:  https://github.com/ihavri/storix
 * Description: Modular story management plugin for WordPress and WooCommerce.
 * Version:     1.0.0
 * Author:      Havri
 * Text Domain: storix
 * Domain Path: /languages
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'STORIX_VERSION', '1.0.0' );
define( 'STORIX_FILE', __FILE__ );
define( 'STORIX_PATH', plugin_dir_path( STORIX_FILE ) );
define( 'STORIX_URL', plugin_dir_url( STORIX_FILE ) );

if ( file_exists( STORIX_PATH . 'vendor/autoload.php' ) ) {
    require_once STORIX_PATH . 'vendor/autoload.php';
}

if ( class_exists( 'Storix\Core\Plugin' ) ) {
    \Storix\Core\Plugin::instance()->boot();
}