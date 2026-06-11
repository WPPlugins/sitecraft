<?php

/**
 * Plugin Name: SiteCraft
 * Plugin URI:https://themeshala.com/sitecraft/
 * Description: Elementor Addons with Widgets & Extensions
 * Version: 1.0.2
 * Author: ThemeShala
 * Author URI: https://themeshala.com
 * Text Domain: sitecraft
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * 
 * Tested up to: 6.9
 * Elementor tested up to: 4.0
 * Elementor Pro tested up to: 4.0
 * 
 * @package SiteCraft
 */

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Minimum requirements check.
 */
function tscraft_check_requirements() {
  $min_php = '7.4';
  $min_wp  = '5.8';

  if (version_compare(PHP_VERSION, $min_php, '<')) {
    add_action('admin_notices', 'tscraft_min_php_notice');
    return false;
  }

  if (version_compare(get_bloginfo('version'), $min_wp, '<')) {
    add_action('admin_notices', 'tscraft_min_wp_notice');
    return false;
  }

  return true;
}

/**
 * Minimum PHP version notice.
 */
function tscraft_min_php_notice() {
  $message = sprintf(
    /* translators: 1: Plugin name 2: Required PHP version 3: Current PHP version */
    esc_html__('%1$s requires PHP version %2$s or higher. You are running version %3$s. Please upgrade PHP.', 'sitecraft'),
    '<strong>SiteCraft</strong>',
    '7.4',
    PHP_VERSION
  );
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

/**
 * Minimum WordPress version notice.
 */
function tscraft_min_wp_notice() {
  $message = sprintf(
    /* translators: 1: Plugin name 2: Required WordPress version 3: Current WordPress version */
    esc_html__('%1$s requires WordPress version %2$s or higher. You are running version %3$s. Please upgrade WordPress.', 'sitecraft'),
    '<strong>SiteCraft</strong>',
    '5.8',
    get_bloginfo('version')
  );
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

// Check requirements before loading.
if (! tscraft_check_requirements()) {
  return;
}

/**
 * Define plugin constants.
 */
define('TSCRAFT_VERSION', '1.0.2');
define('TSCRAFT_FILE', __FILE__);
define('TSCRAFT_PATH', plugin_dir_path(TSCRAFT_FILE));
define('TSCRAFT_URL', plugin_dir_url(TSCRAFT_FILE));
define('TSCRAFT_BASENAME', plugin_basename(TSCRAFT_FILE));
define('TSCRAFT_ASSETS_URL', TSCRAFT_URL . 'assets/');
define('TSCRAFT_LIB_URL', TSCRAFT_URL . 'assets/lib/');
define('TSCRAFT_ADMIN_PATH', TSCRAFT_PATH . 'includes/Admin/');
define('TSCRAFT_ELEMENTOR_PATH', TSCRAFT_PATH . 'includes/Elementor/');

/**
 * Load Composer autoloader.
 */
$autoloader = TSCRAFT_PATH . 'vendor/autoload.php';

if (file_exists($autoloader)) {
  require_once $autoloader;
} else {
  add_action('admin_notices', 'tscraft_missing_autoloader_notice');
  return;
}

/**
 * Load plugin configuration.
 */
$config_file = TSCRAFT_PATH . 'config.php';

if (file_exists($config_file)) {
  require_once $config_file;
}

/**
 * Initialize plugin.
 */
if (class_exists('TSCraft\Core\Plugin')) {
  TSCraft\Core\Plugin::instance();
} else {
  add_action('admin_notices', 'tscraft_missing_plugin_class_notice');
}

/**
 * Missing autoloader notice.
 */
function tscraft_missing_autoloader_notice() {
  $message = sprintf(
    /* translators: %s: composer install command */
    esc_html__('SiteCraft dependencies are missing. Please run %s in the plugin directory.', 'sitecraft'),
    '<code>composer install</code>'
  );
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

/**
 * Missing plugin class notice.
 */
function tscraft_missing_plugin_class_notice() {
  $message = esc_html__('SiteCraft plugin class not found. Please reinstall the plugin.', 'sitecraft');
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}
