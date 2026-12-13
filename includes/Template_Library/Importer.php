<?php

/**
 * Template importer.
 *
 * Validates and prepares an Elementor template payload before the editor inserts it.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Importer class.
 */
class Importer {

  /**
   * Maximum nesting depth of elements.
   */
  const MAX_DEPTH = 30;

  /**
   * Maximum number of elements in one template.
   */
  const MAX_ELEMENTS = 2000;

  /**
   * Elements counted while walking.
   *
   * @var int
   */
  private static $count = 0;

  /**
   * Prepare a payload for insertion.
   *
   * @param array $payload Payload from the server.
   * @return array|\WP_Error {content, page_settings, warnings}
   */
  public static function prepare($payload) {
    if (!is_array($payload) || empty($payload['content']) || !is_array($payload['content'])) {
      return new \WP_Error('sitecraft_library_invalid_template', __('This template is not valid.', 'sitecraft'), ['status' => 422]);
    }

    self::$count = 0;
    $content     = self::walk($payload['content'], 1);

    if (is_wp_error($content)) {
      return $content;
    }

    $warnings = self::get_warnings($payload);

    // Elementor 4: bring atomic elements to the installed Elementor's data format.
    $content = self::migrate_atomic($content);

    // Copy images into the Media Library (setting, on by default).
    if (self::should_import_images()) {
      $failed = 0;
      $content = self::import_images($content, $failed);

      if ($failed) {
        $warnings[] = __('Some images could not be imported and still load from the SiteCraft server.', 'sitecraft');
      }
    }

    return [
      'content'       => $content,
      'page_settings' => isset($payload['page_settings']) && is_array($payload['page_settings']) ? $payload['page_settings'] : new \stdClass(),
      'warnings'      => $warnings,
    ];
  }

  /**
   * Does this Elementor know atomic (v4) elements?
   *
   * @return bool
   */
  public static function supports_atomic() {
    return class_exists('\Elementor\Modules\AtomicWidgets\PropTypeMigrations\Migrations_Orchestrator');
  }

  /**
   * Convert atomic elements with Elementor's own migrations. Templates without atomic
   * elements are left alone; any failure keeps the data as it came.
   *
   * @param array $content Elements.
   * @return array
   */
  private static function migrate_atomic($content) {
    $orchestrator = '\Elementor\Modules\AtomicWidgets\PropTypeMigrations\Migrations_Orchestrator';

    if (!self::supports_atomic() || !method_exists($orchestrator, 'make') || !preg_match('/"(elType|widgetType)":"e-/', (string) wp_json_encode($content))) {
      return $content;
    }

    try {
      // Entity 0 is never stored as "already migrated", so the data is always checked.
      $orchestrator::make()->migrate($content, 0, 'sitecraft_template_import', '__return_null');
    } catch (\Throwable $e) {
      return $content;
    }

    return $content;
  }

  /**
   * Is image import on (setting) and allowed for this user?
   *
   * @return bool
   */
  private static function should_import_images() {
    $enabled = \SiteCraft\sitecraft_is_advanced_enabled('template_library_import_images') && current_user_can('upload_files');

    /**
     * Filter whether library images are copied into the Media Library.
     *
     * @param bool $enabled Current state.
     */
    return (bool) apply_filters('sitecraft_template_library_import_images', $enabled);
  }

  /**
   * Download images used by the template into the Media Library.
   *
   * Limits: our own hosts only, 5 MB and a real image type each, 40 images and 20 seconds
   * per insert. Anything that fails or exceeds a limit keeps its remote URL.
   *
   * @param array $content Elements.
   * @param int   $failed  Number of images left remote (by reference).
   * @return array
   */
  private static function import_images($content, &$failed) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $state = ['count' => 0, 'start' => microtime(true), 'done' => [], 'failed' => 0];
    $content = self::walk_images($content, $state);
    $failed  = $state['failed'];

    return $content;
  }

  /**
   * Find {url, id} image values anywhere in the data and import them.
   *
   * @param mixed $node  Data.
   * @param array $state Shared state.
   * @return mixed
   */
  private static function walk_images($node, &$state) {
    if (!is_array($node)) {
      return $node;
    }

    if (isset($node['url']) && is_string($node['url']) && self::is_importable_image($node['url'])) {
      $url = $node['url'];

      if (!array_key_exists($url, $state['done'])) {
        $state['done'][$url] = self::sideload($url, $state);

        if (!$state['done'][$url]) {
          $state['failed']++;
        }
      }

      if ($state['done'][$url]) {
        $node['url'] = $state['done'][$url]['url'];
        $node['id']  = $state['done'][$url]['id'];
      }
    }

    foreach ($node as $key => $value) {
      if (is_array($value)) {
        $node[$key] = self::walk_images($value, $state);
      }
    }

    return $node;
  }

  /**
   * Is this an image URL on one of our hosts (and not already on this site)?
   *
   * @param string $url URL.
   * @return bool
   */
  private static function is_importable_image($url) {
    if (!preg_match('#^https://#i', $url) || !preg_match('/\.(jpe?g|png|gif|webp)(\?.*)?$/i', $url)) {
      return false;
    }

    $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));

    if (!$host || $host === strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST))) {
      return false;
    }

    return Server_Client::host_is_allowed($host);
  }

  /**
   * Download one image into the Media Library (reusing an earlier import of the same URL).
   *
   * @param string $url   Image URL.
   * @param array  $state Shared state (limits).
   * @return array|null {id, url} or null.
   */
  private static function sideload($url, &$state) {
    $existing = get_posts([
      'post_type'      => 'attachment',
      'post_status'    => 'inherit',
      'meta_key'       => '_sc_source_url', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
      'meta_value'     => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
      'posts_per_page' => 1,
      'fields'         => 'ids',
    ]);

    if ($existing) {
      return ['id' => (int) $existing[0], 'url' => wp_get_attachment_url($existing[0])];
    }

    if ($state['count'] >= 40 || (microtime(true) - $state['start']) > 20) {
      return null;
    }

    $state['count']++;
    // download_url() takes no request arguments, so set the user agent through the filter.
    $hide_site = function ($args) {
      $args['user-agent'] = Server_Client::user_agent();
      return $args;
    };
    add_filter('http_request_args', $hide_site);
    $tmp = download_url($url, 15);
    remove_filter('http_request_args', $hide_site);

    if (is_wp_error($tmp)) {
      return null;
    }

    $name = sanitize_file_name(wp_basename((string) wp_parse_url($url, PHP_URL_PATH)));
    $type = wp_check_filetype_and_ext($tmp, $name);

    if (filesize($tmp) > 5 * MB_IN_BYTES || empty($type['type']) || 0 !== strpos($type['type'], 'image/')) {
      wp_delete_file($tmp);
      return null;
    }

    $id = media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], 0);

    if (is_wp_error($id)) {
      wp_delete_file($tmp);
      return null;
    }

    update_post_meta($id, '_sc_source_url', esc_url_raw($url));

    return ['id' => (int) $id, 'url' => wp_get_attachment_url($id)];
  }

  /**
   * Walk elements: limit size, regenerate IDs, sanitize.
   *
   * @param array $elements Elements.
   * @param int   $depth    Current depth.
   * @return array|\WP_Error
   */
  private static function walk($elements, $depth) {
    if ($depth > self::MAX_DEPTH) {
      return new \WP_Error('sitecraft_library_invalid_template', __('This template is too deeply nested.', 'sitecraft'), ['status' => 422]);
    }

    $result = [];

    foreach ($elements as $element) {
      if (!is_array($element) || empty($element['elType'])) {
        continue;
      }

      if (++self::$count > self::MAX_ELEMENTS) {
        return new \WP_Error('sitecraft_library_invalid_template', __('This template is too large.', 'sitecraft'), ['status' => 422]);
      }

      $element['id'] = self::new_id();

      if (!isset($element['settings']) || !is_array($element['settings'])) {
        $element['settings'] = [];
      }

      // Users without unfiltered_html must not gain script execution through a template.
      if (!current_user_can('unfiltered_html') && isset($element['widgetType']) && 'html' === $element['widgetType'] && isset($element['settings']['html'])) {
        $element['settings']['html'] = wp_kses_post($element['settings']['html']);
      }

      $children = isset($element['elements']) && is_array($element['elements']) ? $element['elements'] : [];
      $children = self::walk($children, $depth + 1);

      if (is_wp_error($children)) {
        return $children;
      }

      $element['elements'] = $children;
      $result[]            = $element;
    }

    return $result;
  }

  /**
   * New element ID.
   *
   * @return string
   */
  private static function new_id() {
    if (class_exists('\Elementor\Utils') && method_exists('\Elementor\Utils', 'generate_random_string')) {
      return \Elementor\Utils::generate_random_string();
    }

    return substr(md5(wp_generate_uuid4()), 0, 7);
  }

  /**
   * Compatibility warnings (missing widgets, Elementor Pro).
   *
   * @param array $payload Payload with optional meta.
   * @return array List of messages.
   */
  private static function get_warnings($payload) {
    $warnings = [];
    $meta     = isset($payload['meta']) && is_array($payload['meta']) ? $payload['meta'] : [];

    if (!empty($meta['requires']['elementor_pro']) && !defined('ELEMENTOR_PRO_VERSION')) {
      $warnings[] = __('This template uses Elementor Pro features, which are not active on this site.', 'sitecraft');
    }

    if (!empty($meta['required_widgets']) && is_array($meta['required_widgets']) && class_exists('\Elementor\Plugin')) {
      $widgets_manager = \Elementor\Plugin::$instance->widgets_manager;
      $missing         = [];

      foreach ($meta['required_widgets'] as $widget) {
        if (!$widgets_manager->get_widget_types($widget)) {
          $missing[] = sanitize_text_field($widget);
        }
      }

      if ($missing) {
        /* translators: %s: comma separated widget names */
        $warnings[] = sprintf(__('Some widgets used by this template are not available: %s.', 'sitecraft'), implode(', ', $missing));
      }
    }

    return $warnings;
  }
}
