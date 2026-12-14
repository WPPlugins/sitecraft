<?php

/**
 * Main plugin class.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Core;

use SiteCraft\Admin\Admin;
use SiteCraft\Assets\Assets;
use SiteCraft\Ajax\Ajax;
use SiteCraft\Elementor\Elementor_Manager;
use SiteCraft\Builder\Theme_Builder;
use SiteCraft\Template_Library\Template_Library;
use SiteCraft\Fonts\Custom_Fonts;
use SiteCraft\Icons\Custom_Icons;
use SiteCraft\PostTypes\Post_Types;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Plugin class.
 */
final class Plugin {

  /**
   * Instance.
   *
   * @var Plugin
   */
  private static $instance = null;

  /**
   * Get instance.
   *
   * @return Plugin
   */
  public static function instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  private function __construct() {
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    add_action('plugins_loaded', [$this, 'on_plugins_loaded'], 0);
    add_action('admin_init', [$this, 'redirect_after_activation']);

    register_activation_hook(SITECRAFT_FILE, [$this, 'activate']);
    register_deactivation_hook(SITECRAFT_FILE, [$this, 'deactivate']);
  }

  /**
   * On plugins loaded.
   */
  public function on_plugins_loaded() {
    // Check if Elementor is active.
    if (! did_action('elementor/loaded')) {
      add_action('admin_menu', [$this, 'register_requirements_page']);
      add_action('admin_notices', [$this, 'missing_elementor_notice']);
      return;
    }

    // Check minimum Elementor version.
    if (! version_compare(ELEMENTOR_VERSION, '3.16.0', '>=')) {
      add_action('admin_menu', [$this, 'register_requirements_page']);
      add_action('admin_notices', [$this, 'minimum_elementor_version_notice']);
      return;
    }

    // Initialize core components.
    $this->init_components();
  }

  /**
   * Initialize plugin components.
   */
  private function init_components() {
    Admin::instance();
    Assets::instance();
    Ajax::instance();

    if (did_action('elementor/loaded')) {
      Elementor_Manager::instance();
      Theme_Builder::get_instance();
      Template_Library::instance();

      if (\SiteCraft\sitecraft_is_advanced_enabled('enable_custom_fonts')) {
        Custom_Fonts::instance();
      }

      if (\SiteCraft\sitecraft_is_advanced_enabled('enable_custom_icons')) {
        Custom_Icons::instance();
      }

      if (\SiteCraft\sitecraft_is_advanced_enabled('enable_post_types')) {
        Post_Types::instance();
      }
    }
  }

  /**
   * Redirect after activation.
   */
  public function redirect_after_activation() {
    // Check if we should redirect.
    if (! get_transient('sitecraft_activation_redirect')) {
      return;
    }

    // Delete the transient.
    delete_transient('sitecraft_activation_redirect');

    // Bail if activating from network or doing bulk activation.
    $activate_multi = isset($_GET['activate-multi']) ? sanitize_text_field(wp_unslash($_GET['activate-multi'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
    if (is_network_admin() || ! empty($activate_multi)) {
      return;
    }

    // Redirect to dashboard.
    wp_safe_redirect(admin_url('admin.php?page=sitecraft'));
    exit;
  }

  /**
   * Plugin activation.
   */
  public function activate() {
    // Set default options.
    if (! get_option('sitecraft_settings')) {
      $defaults = [
        'enabled_widgets'     => array_keys(\SiteCraft\sitecraft_get_widgets()),
        'enabled_extensions'  => [],
        'enabled_integrations' => [],
        'advanced_settings' => [],
      ];
      update_option('sitecraft_settings', $defaults);
    }

    // Set redirect flag.
    if (get_transient('sitecraft_activation_redirect')) {
      delete_transient('sitecraft_activation_redirect');

      if (!isset($_GET['activate-multi'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
        wp_safe_redirect(admin_url('admin.php?page=sitecraft'));
        exit;
      }
    }

    // Flush rewrite rules.
    flush_rewrite_rules();
  }

  /**
   * Plugin deactivation.
   */
  public function deactivate() {
    flush_rewrite_rules();
  }

  /**
   * Register Requirements Page
   */
  public function register_requirements_page() {
    // assets
    Assets::instance();

    // register admin menu
    add_menu_page(
      __('SiteCraft', 'sitecraft'),
      __('SiteCraft', 'sitecraft'),
      'manage_options',
      'sitecraft',
      [$this, 'render_requirements_page'],
      SITECRAFT_ASSETS_URL . 'images/admin/dashboard-icon.svg',
      4
    );
  }

  /**
   * Render Requirements Page
   */
  public function render_requirements_page() {
    printf('<div class="wrap"><h1>%s</h1></div>', esc_html__('SiteCraft', 'sitecraft'));
  }

  /**
   * Missing Elementor notice.
   */
  public function missing_elementor_notice() {
    if (! current_user_can('activate_plugins')) {
      return;
    }

    $plugin_slug = 'elementor';
    $plugin_file = 'elementor/elementor.php';

    // Check if Elementor is installed but not active.
    if (file_exists(WP_PLUGIN_DIR . '/' . $plugin_file)) {
      $button_text = __('Activate Elementor', 'sitecraft');
      $button_link = wp_nonce_url(
        add_query_arg(
          [
            'action' => 'activate',
            'plugin' => $plugin_file,
          ],
          admin_url('plugins.php')
        ),
        'activate-plugin_' . $plugin_file
      );

      $message = sprintf(
        /* translators: 1: Plugin name 2: Elementor */
        esc_html__('%1$s requires %2$s to be activated. Please activate %2$s to continue.', 'sitecraft'),
        '<strong>' . esc_html__('SiteCraft', 'sitecraft') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'sitecraft') . '</strong>'
      );
    } else {
      $button_text = __('Install Elementor', 'sitecraft');
      $button_link = wp_nonce_url(
        add_query_arg(
          [
            'action' => 'install-plugin',
            'plugin' => $plugin_slug,
          ],
          admin_url('update.php')
        ),
        'install-plugin_' . $plugin_slug
      );

      $message = sprintf(
        /* translators: 1: Plugin name 2: Elementor */
        esc_html__('%1$s requires %2$s to be installed and activated. Please install %2$s to continue.', 'sitecraft'),
        '<strong>' . esc_html__('SiteCraft', 'sitecraft') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'sitecraft') . '</strong>'
      );
    }

    printf(
      '<div class="notice notice-error is-dismissible"><p>%s</p><p><a href="%s" class="button-primary">%s</a></p></div>',
      wp_kses_post($message),
      esc_url($button_link),
      esc_html($button_text)
    );
  }

  /**
   * Minimum Elementor version notice.
   */
  public function minimum_elementor_version_notice() {
    if (! current_user_can('update_plugins')) {
      return;
    }

    $message = sprintf(
      /* translators: 1: Plugin name 2: Elementor 3: Required Elementor version 4: Current Elementor version */
      esc_html__('%1$s requires %2$s version %3$s or higher. You are running version %4$s. Please update Elementor.', 'sitecraft'),
      '<strong>' . esc_html__('SiteCraft', 'sitecraft') . '</strong>',
      '<strong>' . esc_html__('Elementor', 'sitecraft') . '</strong>',
      '3.0.0',
      ELEMENTOR_VERSION
    );

    $update_link = wp_nonce_url(
      self_admin_url('update.php?action=upgrade-plugin&plugin=elementor/elementor.php'),
      'upgrade-plugin_elementor/elementor.php'
    );

    printf(
      '<div class="notice notice-warning is-dismissible"><p>%s</p><p><a href="%s" class="button-primary">%s</a></p></div>',
      wp_kses_post($message),
      esc_url($update_link),
      esc_html__('Update Elementor', 'sitecraft')
    );
  }
}
