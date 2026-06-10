<?php

/**
 * Plugin Name: SiteCraft
 * Plugin URI:https://themeshala.com/sitecraft/
 * Description: Elementor Addons with Widgets & Extensions
 * Version: 1.0.3
 * Author: ThemeShala
 * Author URI: https://themeshala.com
 * Text Domain: sitecraft
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * 
 * Tested up to: 7.0
 * Elementor tested up to: 4.1
 * Elementor Pro tested up to: 4.1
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
function sitecraft_check_requirements() {
  $min_php = '7.4';
  $min_wp  = '6.0';

  if (version_compare(PHP_VERSION, $min_php, '<')) {
    add_action('admin_notices', 'sitecraft_min_php_notice');
    return false;
  }

  if (version_compare(get_bloginfo('version'), $min_wp, '<')) {
    add_action('admin_notices', 'sitecraft_min_wp_notice');
    return false;
  }

  return true;
}

/**
 * Minimum PHP version notice.
 */
function sitecraft_min_php_notice() {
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
function sitecraft_min_wp_notice() {
  $message = sprintf(
    /* translators: 1: Plugin name 2: Required WordPress version 3: Current WordPress version */
    esc_html__('%1$s requires WordPress version %2$s or higher. You are running version %3$s. Please upgrade WordPress.', 'sitecraft'),
    '<strong>SiteCraft</strong>',
    '6.0',
    get_bloginfo('version')
  );
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

// Check requirements before loading.
if (! sitecraft_check_requirements()) {
  return;
}

/**
 * Define plugin constants.
 */
define('SITECRAFT_FILE', __FILE__);
define('SITECRAFT_PATH', plugin_dir_path(SITECRAFT_FILE));
define('SITECRAFT_URL', plugin_dir_url(SITECRAFT_FILE));
define('SITECRAFT_BASENAME', plugin_basename(SITECRAFT_FILE));
define('SITECRAFT_ASSETS_URL', SITECRAFT_URL . 'assets/');
define('SITECRAFT_LIB_URL', SITECRAFT_URL . 'assets/lib/');
define('SITECRAFT_ADMIN_PATH', SITECRAFT_PATH . 'includes/Admin/');
define('SITECRAFT_ELEMENTOR_PATH', SITECRAFT_PATH . 'includes/Elementor/');
define('SITECRAFT_DOCS_BASE_URL', 'https://sitecraft.themeshala.com/docs/');

// Version with debug support.
if (file_exists(plugin_dir_path(__FILE__) . '.dev')) {
  define('SITECRAFT_VERSION', '1.0.3-' . time());
} else {
  define('SITECRAFT_VERSION', '1.0.3');
}

/**
 * Load Composer autoloader.
 */
$autoloader = SITECRAFT_PATH . 'vendor/autoload.php';

if (file_exists($autoloader)) {
  require_once $autoloader;
} else {
  add_action('admin_notices', 'sitecraft_missing_autoloader_notice');
  return;
}

/**
 * Load plugin configuration.
 */
$config_file = SITECRAFT_PATH . 'config.php';

if (file_exists($config_file)) {
  require_once $config_file;
}

/**
 * Initialize plugin.
 */
if (class_exists('SiteCraft\Core\Plugin')) {
  SiteCraft\Core\Plugin::instance();
} else {
  add_action('admin_notices', 'sitecraft_missing_plugin_class_notice');
}

/**
 * Missing autoloader notice.
 */
function sitecraft_missing_autoloader_notice() {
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
function sitecraft_missing_plugin_class_notice() {
  $message = esc_html__('SiteCraft plugin class not found. Please reinstall the plugin.', 'sitecraft');
  printf('<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}
