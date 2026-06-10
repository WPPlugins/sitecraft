<?php

/**
 * Ajax functionality.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Ajax;

use SiteCraft\Core\Sanitizer;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Ajax class.
 */
class Ajax {

  /**
   * Instance.
   *
   * @var Ajax
   */
  private static $instance = null;

  /**
   * Get instance.
   *
   * @return Ajax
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
    // Widget toggle.
    add_action('wp_ajax_sitecraft_toggle_widget', [$this, 'toggle_widget']);

    // Extension toggle.
    add_action('wp_ajax_sitecraft_toggle_extension', [$this, 'toggle_extension']);

    // Integration toggle.
    add_action('wp_ajax_sitecraft_toggle_integration', [$this, 'toggle_integration']);

    // Category toggle.
    add_action('wp_ajax_sitecraft_toggle_category', [$this, 'toggle_category']);

    // Bulk save settings
    add_action('wp_ajax_sitecraft_save_items', [$this, 'save_items']);

    // Settings toggle.
    add_action('wp_ajax_sitecraft_save_advanced_settings', [$this, 'save_advanced_settings']);

    // Export settings
    add_action('wp_ajax_sitecraft_export_settings', [$this, 'export_settings']);

    // Import settings
    add_action('wp_ajax_sitecraft_import_settings', [$this, 'import_settings']);

    // Reset settings
    add_action('wp_ajax_sitecraft_reset_settings', [$this, 'reset_settings']);
  }

  /**
   * Toggle widget.
   */
  public function toggle_widget() {
    // Verify nonce.
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check user capability.
    if (! current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get posted data.
    $widget_key = isset($_POST['widget']) ? sanitize_text_field(wp_unslash($_POST['widget'])) : '';
    $is_enabled = isset($_POST['enabled']) ? filter_var(wp_unslash($_POST['enabled']),  FILTER_VALIDATE_BOOLEAN)  : false;

    if (empty($widget_key)) {
      wp_send_json_error(['message' => __('Invalid widget key.', 'sitecraft')]);
    }

    // Get current settings.
    $settings = \SiteCraft\sitecraft_get_settings();

    // Update widget status.
    if ($is_enabled) {
      if (! in_array($widget_key, $settings['enabled_widgets'], true)) {
        $settings['enabled_widgets'][] = $widget_key;
      }
    } else {
      $settings['enabled_widgets'] = array_diff($settings['enabled_widgets'], [$widget_key]);
      $settings['enabled_widgets'] = array_values($settings['enabled_widgets']); // Reindex
    }

    // Save settings.
    $updated = update_option('sitecraft_settings', $settings);

    if ($updated) {
      wp_send_json_success([
        'message'  => __('Widget toggled successfully!', 'sitecraft'),
        'settings' => $settings,
      ]);
    } else {
      wp_send_json_error(['message' => __('Failed to toggle widget.', 'sitecraft')]);
    }
  }

  /**
   * Toggle extension.
   */
  public function toggle_extension() {
    // Verify nonce.
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check user capability.
    if (! current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get posted data.
    $extension_key = isset($_POST['extension']) ? sanitize_text_field(wp_unslash($_POST['extension'])) : '';
    $is_enabled = isset($_POST['enabled']) ? filter_var(wp_unslash($_POST['enabled']),  FILTER_VALIDATE_BOOLEAN)  : false;

    if (empty($extension_key)) {
      wp_send_json_error(['message' => __('Invalid extension key.', 'sitecraft')]);
    }

    // Get current settings.
    $settings = \SiteCraft\sitecraft_get_settings();

    // Ensure enabled_extensions exists
    if (!isset($settings['enabled_extensions'])) {
      $settings['enabled_extensions'] = [];
    }

    // Update extension status.
    if ($is_enabled) {
      if (! in_array($extension_key, $settings['enabled_extensions'], true)) {
        $settings['enabled_extensions'][] = $extension_key;
      }
    } else {
      $settings['enabled_extensions'] = array_diff($settings['enabled_extensions'], [$extension_key]);
      $settings['enabled_extensions'] = array_values($settings['enabled_extensions']);
    }

    // Save settings.
    $updated = update_option('sitecraft_settings', $settings);

    if ($updated) {
      wp_send_json_success([
        'message'  => __('Extension toggled successfully!', 'sitecraft'),
        'settings' => $settings,
      ]);
    } else {
      wp_send_json_error(['message' => __('Failed to toggle extension.', 'sitecraft')]);
    }
  }

  /**
   * Toggle integration.
   */
  public function toggle_integration() {
    // Verify nonce.
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check user capability.
    if (! current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get posted data.
    $integration_key = isset($_POST['integration']) ? sanitize_text_field(wp_unslash($_POST['integration'])) : '';
    $is_enabled = isset($_POST['enabled']) ? filter_var(wp_unslash($_POST['enabled']),  FILTER_VALIDATE_BOOLEAN)  : false;

    if (empty($integration_key)) {
      wp_send_json_error(['message' => __('Invalid integration key.', 'sitecraft')]);
    }

    // Get current settings.
    $settings = \SiteCraft\sitecraft_get_settings();

    // Ensure enabled_integrations exists
    if (!isset($settings['enabled_integrations'])) {
      $settings['enabled_integrations'] = [];
    }

    // Update integration status.
    if ($is_enabled) {
      if (! in_array($integration_key, $settings['enabled_integrations'], true)) {
        $settings['enabled_integrations'][] = $integration_key;
      }
    } else {
      $settings['enabled_integrations'] = array_diff($settings['enabled_integrations'], [$integration_key]);
      $settings['enabled_integrations'] = array_values($settings['enabled_integrations']);
    }

    // Save settings.
    $updated = update_option('sitecraft_settings', $settings);

    if ($updated) {
      wp_send_json_success([
        'message'  => __('Integration toggled successfully!', 'sitecraft'),
        'settings' => $settings,
      ]);
    } else {
      wp_send_json_error(['message' => __('Failed to toggle integration.', 'sitecraft')]);
    }
  }

  /**
   * Toggle category.
   */
  public function toggle_category() {
    // Verify nonce.
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check user capability.
    if (! current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get posted data.
    $category_key = isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : '';
    $type         = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'widgets';
    $is_enabled = isset($_POST['enabled']) ? filter_var(wp_unslash($_POST['enabled']),  FILTER_VALIDATE_BOOLEAN)  : false;

    if (empty($category_key)) {
      wp_send_json_error(['message' => __('Invalid category key.', 'sitecraft')]);
    }

    // Get config and settings.
    $config   = \SiteCraft\sitecraft_get_config();
    $settings = \SiteCraft\sitecraft_get_settings();

    // Determine settings key
    $settings_key = '';
    if ('widgets' === $type) {
      $settings_key = 'enabled_widgets';
    } elseif ('extensions' === $type) {
      $settings_key = 'enabled_extensions';
    } elseif ('integrations' === $type) {
      $settings_key = 'enabled_integrations';
    }

    if (empty($settings_key)) {
      wp_send_json_error(['message' => __('Invalid item type.', 'sitecraft')]);
    }

    // Ensure settings key exists
    if (!isset($settings[$settings_key])) {
      $settings[$settings_key] = [];
    }

    // Get items in this category
    $category_items = [];
    if (isset($config[$type]['elements'][$category_key]['elements'])) {
      $category_items = array_keys($config[$type]['elements'][$category_key]['elements']);
    }

    if (empty($category_items)) {
      wp_send_json_error(['message' => __('No items found in this category.', 'sitecraft')]);
    }

    // Update settings based on type
    if ($is_enabled) {
      // Enable all items in category
      $settings[$settings_key] = array_unique(array_merge($settings[$settings_key], $category_items));
    } else {
      // Disable all items in category
      $settings[$settings_key] = array_diff($settings[$settings_key], $category_items);
      $settings[$settings_key] = array_values($settings[$settings_key]);
    }

    // Save settings.
    $updated = update_option('sitecraft_settings', $settings);

    if ($updated) {
      wp_send_json_success([
        'message'  => __('Category toggled successfully!', 'sitecraft'),
        'settings' => $settings,
      ]);
    } else {
      wp_send_json_error(['message' => __('Failed to toggle category.', 'sitecraft')]);
    }
  }

  /**
   * Save items
   */
  public function save_items() {
    // Verify nonce - with proper error response
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token. Please refresh the page.', 'sitecraft')]);
    }

    // Check permissions
    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Insufficient permissions.', 'sitecraft')]);
    }

    // Get and sanitize data
    $item_type = isset($_POST['item_type']) ? sanitize_key(wp_unslash($_POST['item_type'])) : '';

    // FIXED: Use correct sanitization function
    $items = [];
    if (isset($_POST['items']) && is_array($_POST['items'])) {
      $items = array_map(
        'sanitize_key',
        wp_unslash($_POST['items'])
      );
    }

    if (empty($item_type)) {
      wp_send_json_error(['message' => __('Invalid item type.', 'sitecraft')]);
    }

    // Get current settings
    $settings = get_option('sitecraft_settings', []);

    // Define allowed item types and their corresponding settings keys
    $allowed_types = [
      'widgets' => 'enabled_widgets',
      'extensions' => 'enabled_extensions',
      'integrations' => 'enabled_integrations'
    ];

    // Check if item type is allowed
    if (!array_key_exists($item_type, $allowed_types)) {
      wp_send_json_error(['message' => __('Invalid item type specified.', 'sitecraft')]);
    }

    $settings_key = $allowed_types[$item_type];

    // Update enabled items
    $settings[$settings_key] = $items;

    // Save to database
    $updated = update_option('sitecraft_settings', $settings);

    if ($updated) {
      wp_send_json_success([
        'message' => sprintf(
          /* translators: %s: display type */
          __('%s settings saved successfully!', 'sitecraft'),
          ucfirst($item_type)
        ),
        'count' => count($items),
        'type' => $item_type
      ]);
    } else {
      // Check if settings are the same (no update needed)
      $current_settings = get_option('sitecraft_settings', []);
      if (isset($current_settings[$settings_key]) && $current_settings[$settings_key] === $items) {
        wp_send_json_success([
          'message' => __('No changes detected.', 'sitecraft'),
          'count' => count($items),
          'type' => $item_type
        ]);
      } else {
        wp_send_json_error(['message' => __('Failed to save settings. Please try again.', 'sitecraft')]);
      }
    }
  }


  /**
   * Save advanced settings 
   */
  public function save_advanced_settings() {
    // Verify nonce
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check permissions
    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get posted data
    $posted_settings = isset($_POST['settings']) && is_array($_POST['settings']) ? wp_unslash($_POST['settings']) : [];  // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized via custom Sanitizer::sanitize_array().

    if (empty($posted_settings)) {
      wp_send_json_error(['message' => __('No settings provided.', 'sitecraft')]);
    }

    // Get config to validate settings
    $config = \SiteCraft\sitecraft_get_config();
    $advanced_config = $config['advanced']['elements'] ?? [];

    // Build allowed settings list from config
    $allowed_settings = [];
    foreach ($advanced_config as $category) {
      foreach ($category['elements'] as $key => $setting) {
        $allowed_settings[$key] = [
          'is_pro' => !empty($setting['is_pro']),
          'has_submenu' => !empty($setting['has_submenu']),
          'submenu_slug' => $setting['submenu_slug'] ?? '',
          'submenu_title' => $setting['submenu_title'] ?? '',
        ];
      }
    }

    // Sanitize settings
    $sanitized_settings = [];
    foreach ($posted_settings as $key => $value) {
      $key = sanitize_key($key);

      if (!array_key_exists($key, $allowed_settings)) {
        continue;
      }

      if ($allowed_settings[$key]['is_pro'] && !\SiteCraft\sitecraft_is_pro_active()) {
        wp_send_json_error([
          'message' => sprintf(
            /* translators: %s: display key */
            __('%s is a Pro feature. Please upgrade to enable.', 'sitecraft'),
            $key
          )
        ]);
      }

      $sanitized_settings[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    // Get current settings
    $current_settings = get_option('sitecraft_settings', []);

    // Ensure advanced_settings exists
    if (!isset($current_settings['advanced_settings'])) {
      $current_settings['advanced_settings'] = [];
    }

    // Merge settings
    $current_settings['advanced_settings'] = array_merge(
      $current_settings['advanced_settings'],
      $sanitized_settings
    );

    // Save to database
    $updated = update_option('sitecraft_settings', $current_settings);

    if ($updated) {
      // Prepare submenu states for JS
      $submenus = [];
      foreach ($sanitized_settings as $key => $enabled) {
        if ($allowed_settings[$key]['has_submenu']) {
          $submenus[$key] = [
            'slug' => $allowed_settings[$key]['submenu_slug'],
            'title' => $allowed_settings[$key]['submenu_title'],
            'enabled' => $enabled
          ];
        }
      }

      wp_send_json_success([
        'message' => __('Advanced settings saved successfully!', 'sitecraft'),
        'settings' => $sanitized_settings,
        'submenus' => $submenus,
        'timestamp' => current_time('timestamp')
      ]);
    } else {
      // Check if settings are the same (no change)
      $current_advanced = $current_settings['advanced_settings'];
      $no_change = true;
      foreach ($sanitized_settings as $key => $value) {
        if (!isset($current_advanced[$key]) || $current_advanced[$key] !== $value) {
          $no_change = false;
          break;
        }
      }

      if ($no_change) {
        wp_send_json_success([
          'message' => __('No changes detected.', 'sitecraft'),
          'settings' => $sanitized_settings
        ]);
      } else {
        wp_send_json_error(['message' => __('Failed to save settings.', 'sitecraft')]);
      }
    }
  }


  /**
   * Export settings
   */
  public function export_settings() {
    // Verify nonce
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check permissions
    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get export options
    $export_widgets = isset($_POST['export_widgets']) && $_POST['export_widgets'] === 'true';
    $export_extensions = isset($_POST['export_extensions']) && $_POST['export_extensions'] === 'true';
    $export_integrations = isset($_POST['export_integrations']) && $_POST['export_integrations'] === 'true';
    $export_advanced = isset($_POST['export_advanced']) && $_POST['export_advanced'] === 'true';

    // Get current settings
    $settings = \SiteCraft\sitecraft_get_settings();

    // Build export data
    $export_data = [
      'version' => SITECRAFT_VERSION,
      'date' => current_time('mysql'),
      'site_url' => home_url(),
      'settings' => []
    ];

    if ($export_widgets) {
      $export_data['settings']['enabled_widgets'] = $settings['enabled_widgets'];
    }

    if ($export_extensions) {
      $export_data['settings']['enabled_extensions'] = $settings['enabled_extensions'];
    }

    if ($export_integrations) {
      $export_data['settings']['enabled_integrations'] = $settings['enabled_integrations'];
    }

    if ($export_advanced) {
      $export_data['settings']['advanced_settings'] = $settings['advanced_settings'];
    }

    // Generate filename
    $filename = 'sitecraft-settings-' . wp_date('Y-m-d-His') . '.json';

    wp_send_json_success([
      'message' => __('Export ready!', 'sitecraft'),
      'data' => $export_data,
      'filename' => $filename
    ]);
  }


  /**
   * Import settings
   */
  public function import_settings() {
    // Verify nonce
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check permissions
    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get import data
    $raw_data = isset($_POST['import_data']) ? wp_unslash($_POST['import_data']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON input, sanitized after decoding.
    $decoded  = json_decode($raw_data, true);

    if (!is_array($decoded) || !isset($decoded['settings']) || !is_array($decoded['settings'])) {
      wp_send_json_error(['message' => __('Invalid import file.', 'sitecraft')]);
    }

    // Strict whitelist for settings
    $allowed_settings_keys = [
      'enabled_widgets',
      'enabled_extensions',
      'enabled_integrations',
      'advanced_settings',
    ];

    $clean_settings = [];

    foreach ($decoded['settings'] as $key => $value) {
      $key = sanitize_key($key);

      if (!in_array($key, $allowed_settings_keys, true)) {
        continue;
      }

      if (is_array($value)) {
        $clean_settings[$key] = array_map(function ($item) {
          return is_array($item)
            ? array_map('sanitize_text_field', $item)
            : sanitize_text_field($item);
        }, $value);
      } else {
        $clean_settings[$key] = sanitize_text_field($value);
      }
    }

    // Import toggles
    $import_widgets      = isset($_POST['import_widgets']) && $_POST['import_widgets'] === 'true';
    $import_extensions   = isset($_POST['import_extensions']) && $_POST['import_extensions'] === 'true';
    $import_integrations = isset($_POST['import_integrations']) && $_POST['import_integrations'] === 'true';
    $import_advanced     = isset($_POST['import_advanced']) && $_POST['import_advanced'] === 'true';

    // Get current settings
    $current_settings = get_option('sitecraft_settings', []);

    // Merge safely
    if ($import_widgets && isset($clean_settings['enabled_widgets'])) {
      $current_settings['enabled_widgets'] = $clean_settings['enabled_widgets'];
    }

    if ($import_extensions && isset($clean_settings['enabled_extensions'])) {
      $current_settings['enabled_extensions'] = $clean_settings['enabled_extensions'];
    }

    if ($import_integrations && isset($clean_settings['enabled_integrations'])) {
      $current_settings['enabled_integrations'] = $clean_settings['enabled_integrations'];
    }

    if ($import_advanced && isset($clean_settings['advanced_settings'])) {
      $current_settings['advanced_settings'] = $clean_settings['advanced_settings'];
    }

    // Save
    $updated = update_option('sitecraft_settings', $current_settings);

    if ($updated) {
      wp_send_json_success([
        'message'  => __('Settings imported successfully!', 'sitecraft'),
        'settings' => $current_settings,
      ]);
    }

    wp_send_json_error(['message' => __('Failed to import settings.', 'sitecraft')]);
  }


  /**
   * Reset all settings based on config defaults
   */
  public function reset_settings() {
    // Verify nonce
    if (!check_ajax_referer('sitecraft_admin_nonce', 'nonce', false)) {
      wp_send_json_error(['message' => __('Invalid security token.', 'sitecraft')]);
    }

    // Check permissions
    if (!current_user_can('manage_options')) {
      wp_send_json_error(['message' => __('Permission denied.', 'sitecraft')]);
    }

    // Get confirmed flag
    $confirmed = isset($_POST['confirmed']) && $_POST['confirmed'] === 'true';

    if (!$confirmed) {
      wp_send_json_error(['message' => __('Please confirm the reset action.', 'sitecraft')]);
    }

    // Get config to determine default states
    $config = \SiteCraft\sitecraft_get_config();

    // ===== BUILD DEFAULTS FROM CONFIG =====

    // Widgets: Only enable those with is_active = true in config
    $default_widgets = [];
    if (!empty($config['widgets']['elements'])) {
      foreach ($config['widgets']['elements'] as $category) {
        if (!empty($category['elements'])) {
          foreach ($category['elements'] as $widget_key => $widget) {
            // Only enable if is_active is true in config
            if (!empty($widget['is_active'])) {
              $default_widgets[] = $widget_key ?? false;
            }
          }
        }
      }
    }

    // Extensions: Only enable those with is_active = true in config
    $default_extensions = [];
    if (!empty($config['extensions']['elements'])) {
      foreach ($config['extensions']['elements'] as $category) {
        if (!empty($category['elements'])) {
          foreach ($category['elements'] as $ext_key => $extension) {
            // Only enable if is_active is true in config
            if (!empty($extension['is_active'])) {
              $default_extensions[] = $ext_key ?? false;
            }
          }
        }
      }
    }

    // Integrations: Only enable those with is_active = true in config
    $default_integrations = [];
    if (!empty($config['integrations']['elements'])) {
      foreach ($config['integrations']['elements'] as $category) {
        if (!empty($category['elements'])) {
          foreach ($category['elements'] as $int_key => $integration) {
            // Only enable if is_active is true in config
            if (!empty($integration['is_active'])) {
              $default_integrations[] = $int_key ?? false;
            }
          }
        }
      }
    }

    // Advanced Settings: Use is_active from config
    $default_advanced = [];
    if (!empty($config['advanced']['elements'])) {
      foreach ($config['advanced']['elements'] as $category) {
        if (!empty($category['elements'])) {
          foreach ($category['elements'] as $key => $setting) {
            $default_advanced[$key] = $setting['is_active'] ?? false;
          }
        }
      }
    }

    // Build defaults array
    $defaults = [
      'enabled_widgets'     => $default_widgets,
      'enabled_extensions'  => $default_extensions,
      'enabled_integrations' => $default_integrations,
      'advanced_settings'   => $default_advanced,
    ];

    // Save defaults
    $reset = update_option('sitecraft_settings', $defaults);

    if ($reset) {
      wp_send_json_success([
        'message' => __('All settings have been reset to defaults.', 'sitecraft'),
        'settings' => $defaults
      ]);
    } else {
      wp_send_json_error(['message' => __('Failed to reset settings.', 'sitecraft')]);
    }
  }
}
