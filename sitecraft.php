<?php

/**
 * Plugin Name: SiteCraft - Elementor Addons with Widgets & Extensions
 * Plugin URI:https://themeshala.com/sitecraft/
 * Description: Elementor Addons with Widgets & Extensions
 * Version: 1.0.0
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
function tsc_check_requirements() {
  $min_php = '7.4';
  $min_wp  = '5.8';

  if (version_compare(PHP_VERSION, $min_php, '<')) {
    add_action('admin_notices', 'tsc_min_php_notice');
    return false;
  }

  if (version_compare(get_bloginfo('version'), $min_wp, '<')) {
    add_action('admin_notices', 'tsc_min_wp_notice');
    return false;
  }

  return true;
}

/**
 * Minimum PHP version notice.
 */
function tsc_min_php_notice() {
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
function tsc_min_wp_notice() {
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
if (! tsc_check_requirements()) {
  return;
}

/**
 * Define plugin constants.
 */
define('TSC_VERSION', '1.0.0');
define('TSC_FILE', __FILE__);
define('TSC_PATH', plugin_dir_path(TSC_FILE));
define('TSC_URL', plugin_dir_url(TSC_FILE));
define('TSC_BASENAME', plugin_basename(TSC_FILE));
define('TSC_ASSETS_URL', TSC_URL . 'assets/');
define('TSC_LIB_URL', TSC_URL . 'assets/lib/');
define('TSC_ADMIN_PATH', TSC_PATH . 'includes/Admin/');
define('TSC_ELEMENTOR_PATH', TSC_PATH . 'includes/Elementor/');

/**
 * Load Composer autoloader.
 */
$autoloader = TSC_PATH . 'vendor/autoload.php';

if (file_exists($autoloader)) {
  require_once $autoloader;
} else {
  add_action('admin_notices', 'tsc_missing_autoloader_notice');
  return;
}

/**
 * Load plugin configuration.
 */
$config_file = TSC_PATH . 'config.php';

if (file_exists($config_file)) {
  require_once $config_file;
}

/**
 * Initialize plugin.
 */
if (class_exists('SiteCraft\Core\Plugin')) {
  SiteCraft\Core\Plugin::instance();
} else {
  add_action('admin_notices', 'tsc_missing_plugin_class_notice');
}

/**
 * Missing autoloader notice.
 */
function tsc_missing_autoloader_notice() {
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
function tsc_missing_plugin_class_notice() {
  $message = esc_html__('SiteCraft plugin class not found. Please reinstall the plugin.', 'sitecraft');
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}
