<?php

/**
 * Assets management.
 *
 * @package SiteCraft
 */

namespace TSCraft\Assets;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Assets class.
 */
class Assets {

  /**
   * Instance.
   *
   * @var Assets
   */
  private static $instance = null;

  /**
   * Get instance.
   *
   * @return Assets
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
    add_action('wp_enqueue_scripts', [$this, 'tscraft_enqueue_frontend_assets']);
    add_action('admin_enqueue_scripts', [$this, 'tscraft_enqueue_admin_assets']);
  }

  /**
   * Enqueue frontend assets.
   */
  public function tscraft_enqueue_frontend_assets() {
    // Main frontend CSS.
    wp_enqueue_style(
      'tscraft-frontend',
      TSCRAFT_ASSETS_URL . 'css/frontend/sc-frontend.min.css',
      [],
      TSCRAFT_VERSION
    );

    // Main frontend JS.
    wp_enqueue_script(
      'tscraft-frontend',
      TSCRAFT_ASSETS_URL . 'js/frontend/sc-frontend.min.js',
      ['jquery'],
      TSCRAFT_VERSION,
      true
    );

    // Localize script.
    wp_localize_script(
      'tscraft-frontend',
      'sitecraftData',
      [
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('tscraft_nonce'),
        'isRTL'    => is_rtl(),
        'settings' => \TSCraft\tscraft_get_settings(),
        'isPro'    => \TSCraft\tscraft_is_pro_active(),
        'libUrl' => TSCRAFT_LIB_URL,
      ]
    );

    // thread comments
    if (is_singular() && comments_open() && get_option('thread_comments')) {
      wp_enqueue_script('comment-reply');
    }
  }

  /**
   * Enqueue admin assets.
   *
   * @param string $hook Current admin page hook.
   */
  public function tscraft_enqueue_admin_assets($hook) {
    // Admin CSS
    wp_enqueue_style(
      'tscraft-admin',
      TSCRAFT_ASSETS_URL . 'css/admin/admin.min.css',
      [],
      TSCRAFT_VERSION
    );

    // Admin icons css
    wp_enqueue_style(
      'tscraft-admin-icons',
      TSCRAFT_ASSETS_URL . 'css/icons/admin-icons.min.css',
      [],
      TSCRAFT_VERSION
    );

    // Admin JS
    wp_enqueue_script(
      'tscraft-admin',
      TSCRAFT_ASSETS_URL . 'js/admin/admin.min.js',
      ['jquery'],
      TSCRAFT_VERSION,
      true
    );

    // Only on SiteCraft admin pages.
    if (! $this->is_tscraft_page($hook)) {
      return;
    }

    // Admin CSS.
    wp_enqueue_style(
      'tscraft-nice-select',
      TSCRAFT_ASSETS_URL . 'css/admin/nice-select.min.css',
      [],
      TSCRAFT_VERSION
    );
    wp_enqueue_style(
      'tscraft-dashboard',
      TSCRAFT_ASSETS_URL . 'css/admin/dashboard.min.css',
      [],
      TSCRAFT_VERSION
    );

    // Admin JS.
    wp_enqueue_script(
      'tscraft-nice-select',
      TSCRAFT_ASSETS_URL . 'js/admin/nice-select.min.js',
      ['jquery'],
      TSCRAFT_VERSION,
      true
    );
    wp_enqueue_script(
      'tscraft-dashboard',
      TSCRAFT_ASSETS_URL . 'js/admin/dashboard.min.js',
      ['jquery'],
      TSCRAFT_VERSION,
      true
    );

    // Advanced settings JS - only on settings tab
    wp_enqueue_script(
      'tscraft-advance-settings',
      TSCRAFT_ASSETS_URL . 'js/admin/advance-settings.min.js',
      ['jquery', 'tscraft-dashboard'],
      TSCRAFT_VERSION,
      true
    );

    // Localize script.
    wp_localize_script(
      'tscraft-dashboard',
      'sitecraftAdmin',
      [
        'ajax_url'   => admin_url('admin-ajax.php'),
        'nonce'      => wp_create_nonce('tscraft_admin_nonce'),
        'isPro'      => \TSCraft\tscraft_is_pro_active(),
        'i18n'         => [
          'saved'            => __('Settings saved successfully!', 'sitecraft'),
          'saving'           => __('Saving...', 'sitecraft'),
          'error'            => __('Failed to save settings. Please try again.', 'sitecraft'),
          'noChanges'  => __('No changes to save', 'sitecraft'),
          'proFeature'       => __('This is a Pro feature. Please upgrade to enable.', 'sitecraft'),
          'noResults'        => __('No items found', 'sitecraft'),
          'tryDifferent'     => __('Try different keywords', 'sitecraft'),
          'clearSearch'      => __('Clear Search', 'sitecraft'),
          'searchResults'  => __('Found {count} results', 'sitecraft'),
          'clearSearch'    => __('Clear search', 'sitecraft'),

          // Import/Export/Reset
          'exportSuccess' => __('Settings exported successfully!', 'sitecraft'),
          'exportError'   => __('Export failed. Please try again.', 'sitecraft'),
          'importSuccess' => __('Settings imported successfully!', 'sitecraft'),
          'importError'   => __('Import failed. Please try again.', 'sitecraft'),
          'resetSuccess'  => __('Settings reset to defaults!', 'sitecraft'),
          'resetError'    => __('Reset failed. Please try again.', 'sitecraft'),
          'confirmReset'  => __('Are you absolutely sure? This will reset ALL settings and cannot be undone.', 'sitecraft'),
          'selectFile'    => __('Please select a JSON file.', 'sitecraft'),
          'invalidFile'   => __('Invalid JSON file.', 'sitecraft'),
        ],
      ]
    );
  }

  /**
   * Check if current page is SiteCraft admin page.
   *
   * @param string $hook Current admin page hook.
   * @return bool
   */
  private function is_tscraft_page($hook) {
    $tscraft_pages = [
      'toplevel_page_sitecraft',
      'tscraft_page_tscraft-upgrade',
    ];

    return in_array($hook, $tscraft_pages, true);
  }
}
