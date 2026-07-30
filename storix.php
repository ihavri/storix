<?php
/**
 * Plugin Name: Storix
 * Plugin URI:  https://github.com/ihavri/storix
 * Description: Modular story management plugin for WordPress.
 * Version:     1.0.0
 * Author:      Havri
 * Text Domain: storix
 * Domain Path: /languages
 */

defined('ABSPATH') || exit;

define('STORIX_FILE', __FILE__);
define('STORIX_PATH', plugin_dir_path(__FILE__));
define('STORIX_URL', plugin_dir_url(__FILE__));

$autoload = STORIX_PATH . 'vendor/autoload.php';

if (is_readable($autoload)) {
    require_once $autoload;
}

Storix\Core\Plugin::instance()->boot();