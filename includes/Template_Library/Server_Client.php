<?php

/**
 * Library server client.
 *
 * Talks to the SiteCraft template server, or to local mock fixtures in development.
 * Only called when a user opens the library or inserts a template.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Server_Client class.
 */
class Server_Client {

  /**
   * Default server API base.
   */
  const DEFAULT_API_URL = 'https://templates.themeshala.com/wp-json/sitecraft-library/v1';

  /**
   * Whether mock fixtures are used instead of the server.
   *
   * On when SITECRAFT_LIBRARY_MOCK is true, or when the .dev marker file and the
   * fixtures exist and no SITECRAFT_LIBRARY_URL is defined.
   *
   * @return bool
   */
  public static function is_mock() {
    if (defined('SITECRAFT_LIBRARY_MOCK')) {
      return (bool) SITECRAFT_LIBRARY_MOCK;
    }

    if (defined('SITECRAFT_LIBRARY_URL')) {
      return false;
    }

    return file_exists(SITECRAFT_PATH . '.dev') && is_dir(self::fixtures_dir());
  }

  /**
   * Fixtures directory.
   *
   * @return string
   */
  private static function fixtures_dir() {
    return SITECRAFT_PATH . 'tests/fixtures/library/';
  }

  /**
   * API base URL.
   *
   * @return string
   */
  private static function api_url() {
    $url = defined('SITECRAFT_LIBRARY_URL') ? SITECRAFT_LIBRARY_URL : self::DEFAULT_API_URL;
    return untrailingslashit(esc_url_raw($url));
  }

  /**
   * List templates.
   *
   * @param array $args type, category, search, tier, page, per_page.
   * @return array|\WP_Error
   */
  public static function get_templates($args) {
    if (self::is_mock()) {
      $data          = self::mock_templates($args);
      $data['items'] = self::clean_preview_urls(self::filter_formats($data['items']));
      return $data;
    }

    self::check_manifest();
    $data = self::remote_get('/templates', $args);

    if (is_wp_error($data)) {
      return $data;
    }

    if (!isset($data['items']) || !is_array($data['items'])) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    $data['items'] = self::clean_preview_urls(self::filter_formats($data['items']));
    return $data;
  }

  /**
   * Keep a `preview_url` only if it points at our own server (https, allowed host).
   * The editor loads it in a sandboxed iframe, and only after the user opens a preview.
   *
   * @param array $items Template meta items.
   * @return array
   */
  public static function clean_preview_urls($items) {
    foreach ($items as &$item) {
      if (empty($item['preview_url']) || !is_string($item['preview_url'])) {
        $item['preview_url'] = '';
        continue;
      }

      $url = esc_url_raw($item['preview_url']);

      // Local mock previews are served by this site (development only).
      if (self::is_mock() && 0 === strpos($url, home_url('/')) && false !== strpos($url, Mock_Preview::QUERY_VAR . '=')) {
        $item['preview_url'] = $url;
        continue;
      }

      $item['preview_url'] = (0 === strpos($url, 'https://') && self::host_is_allowed((string) wp_parse_url($url, PHP_URL_HOST))) ? $url : '';
    }
    unset($item);

    return $items;
  }

  /**
   * Is the host one of ours (the server host, its subdomains, or a filtered extra)?
   *
   * @param string $host Host.
   * @return bool
   */
  public static function host_is_allowed($host) {
    $host = strtolower($host);

    foreach (self::allowed_image_hosts() as $allowed) {
      $allowed = strtolower($allowed);

      if ($host === $allowed || substr($host, -strlen('.' . $allowed)) === '.' . $allowed) {
        return true;
      }
    }

    return false;
  }

  /**
   * Mock preview URL (development): this site renders the fixture with Elementor (see Mock_Preview).
   *
   * @param int $id Template ID.
   * @return string
   */
  private static function mock_preview_url($id) {
    return Mock_Preview::url($id);
  }

  /**
   * Raw fixture payload for the mock preview (no license check: previews are public).
   *
   * @param int $id Template ID.
   * @return array|null
   */
  public static function get_mock_payload($id) {
    return self::is_mock() ? self::read_fixture('templates/' . absint($id) . '.json') : null;
  }

  /**
   * Hide templates in a data format this Elementor cannot use (v4 = atomic elements).
   *
   * @param array $items Template meta items.
   * @return array
   */
  public static function filter_formats($items) {
    if (Importer::supports_atomic()) {
      return $items;
    }

    return array_values(array_filter($items, function ($item) {
      return !isset($item['format']) || 'v4' !== $item['format'];
    }));
  }

  /**
   * Check the server manifest (real server only).
   */
  private static function check_manifest() {
    if (!self::is_mock()) {
      Cache::maybe_check_manifest(self::api_url() . '/manifest', self::headers());
    }
  }

  /**
   * Request headers.
   *
   * @return array
   */
  private static function headers() {
    return array_merge(
      [
        'Accept'         => 'application/json',
        'X-SC-Version'   => SITECRAFT_VERSION,
        'X-SC-Elementor' => defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : '',
        'X-SC-Lang'      => get_locale(),
      ],
      License::get_auth_headers()
    );
  }

  /**
   * Hosts images may be downloaded from: our server, its subdomains, plus a filter.
   *
   * @return string[]
   */
  public static function allowed_image_hosts() {
    $host  = (string) wp_parse_url(self::api_url(), PHP_URL_HOST);
    $parts = explode('.', $host);
    $base  = count($parts) > 2 ? implode('.', array_slice($parts, -2)) : $host;

    /**
     * Filter hosts that library images may be imported from (the host and its subdomains).
     *
     * @param string[] $hosts Hosts.
     */
    return (array) apply_filters('sitecraft_template_library_image_hosts', array_filter([$base]));
  }

  /**
   * List kits (bundles of pages).
   *
   * @param array $args search, tier, page, per_page.
   * @return array|\WP_Error
   */
  public static function get_kits($args) {
    if (self::is_mock()) {
      $data  = self::read_fixture('kits.json');
      $items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];
      $tier  = isset($args['tier']) ? $args['tier'] : '';
      $q     = isset($args['search']) ? strtolower($args['search']) : '';

      $items = array_values(array_filter($items, function ($item) use ($tier, $q) {
        if ($tier && 'all' !== $tier && $item['tier'] !== $tier) {
          return false;
        }
        return !$q || false !== strpos(strtolower($item['title']), $q);
      }));

      return self::mock_paginate($items, $args);
    }

    self::check_manifest();
    $data = self::remote_get('/kits', $args);

    if (is_wp_error($data)) {
      return $data;
    }

    if (!isset($data['items']) || !is_array($data['items'])) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    return $data;
  }

  /**
   * Get one kit with its pages (template meta, no payloads).
   *
   * @param int $id Kit ID.
   * @return array|\WP_Error
   */
  public static function get_kit($id) {
    $id = absint($id);

    if (self::is_mock()) {
      $kits = self::read_fixture('kits.json');
      $kit  = null;

      foreach ((isset($kits['items']) ? $kits['items'] : []) as $item) {
        if ((int) $item['id'] === $id) {
          $kit = $item;
          break;
        }
      }

      if (!$kit) {
        return new \WP_Error('sitecraft_library_not_found', __('Kit not found.', 'sitecraft'), ['status' => 404]);
      }

      $list  = self::read_fixture('templates.json');
      $pages = array_values(array_filter(isset($list['items']) ? $list['items'] : [], function ($item) use ($id) {
        return isset($item['kit_id']) && (int) $item['kit_id'] === $id && 'page' === $item['type'];
      }));

      $kit['thumbnail'] = self::mock_asset_url($kit['thumbnail']);
      $kit['pages']     = array_map(function ($page) {
        $page['thumbnail']   = self::mock_asset_url($page['thumbnail']);
        $page['preview_url'] = self::mock_preview_url($page['id']);
        return $page;
      }, $pages);

      return $kit;
    }

    $data = self::remote_get('/kits/' . $id, []);

    if (is_wp_error($data)) {
      return $data;
    }

    if (!isset($data['pages']) || !is_array($data['pages'])) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    $data['pages'] = self::clean_preview_urls($data['pages']);
    return $data;
  }

  /**
   * List categories.
   *
   * @param array $args type.
   * @return array|\WP_Error
   */
  public static function get_categories($args) {
    if (self::is_mock()) {
      $data  = self::read_fixture('categories.json');
      $items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];
      $type  = isset($args['type']) ? $args['type'] : '';

      $items = array_values(array_filter($items, function ($item) use ($type) {
        return !$type || (isset($item['type']) && $item['type'] === $type);
      }));

      return ['items' => $items];
    }

    $data = self::remote_get('/categories', $args);

    if (is_wp_error($data)) {
      return $data;
    }

    if (!isset($data['items']) || !is_array($data['items'])) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    return $data;
  }

  /**
   * Get one template: its meta plus the Elementor payload.
   *
   * Pro templates are refused unless pro is unlocked. The server does the same check;
   * the mock mirrors it.
   *
   * @param int $id Template ID.
   * @return array|\WP_Error
   */
  public static function get_template($id) {
    $id = absint($id);

    if (self::is_mock()) {
      $list = self::read_fixture('templates.json');
      $meta = null;

      foreach ((isset($list['items']) ? $list['items'] : []) as $item) {
        if (isset($item['id']) && (int) $item['id'] === $id) {
          $meta = $item;
          break;
        }
      }

      $payload = $meta ? self::read_fixture('templates/' . $id . '.json') : null;

      if (!$meta || !is_array($payload)) {
        return new \WP_Error('sitecraft_library_not_found', __('Template not found.', 'sitecraft'), ['status' => 404]);
      }

      if (isset($meta['tier']) && 'pro' === $meta['tier'] && !License::is_pro_unlocked()) {
        return new \WP_Error('license_required', __('This is a pro template. Get SiteCraft Pro to insert it.', 'sitecraft'), ['status' => 403]);
      }

      $payload['meta'] = $meta;
      return $payload;
    }

    $cached = Cache::get_payload($id);

    if ($cached) {
      return $cached;
    }

    // Payloads are never kept in the list cache: pro ones depend on the license.
    $data = self::remote_get('/templates/' . $id, [], false);

    if (is_wp_error($data)) {
      return $data;
    }

    if (empty($data['content']) || !is_array($data['content'])) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    if (isset($data['meta']['format']) && 'v4' === $data['meta']['format'] && !Importer::supports_atomic()) {
      return new \WP_Error('sitecraft_library_unsupported', __('This template needs a newer version of Elementor.', 'sitecraft'), ['status' => 422]);
    }

    // Only free templates are cached (one hour).
    if (!isset($data['meta']['tier']) || 'pro' !== $data['meta']['tier']) {
      Cache::set_payload($id, $data);
    }

    return $data;
  }

  /**
   * WordPress puts the site address in its default user agent; ours must not.
   */
  public static function user_agent() {
    return 'SiteCraft/' . SITECRAFT_VERSION;
  }

  /**
   * GET from the server, through the cache.
   *
   * @param string $path  Route, starting with a slash.
   * @param array  $args  Query arguments.
   * @param bool   $cache Use the list cache (fresh 12 h, revalidated with ETag, stale on error).
   * @return array|\WP_Error
   */
  private static function remote_get($path, $args, $cache = true) {
    $args  = array_filter($args, function ($value) {
      return '' !== $value && null !== $value;
    });
    $key   = Cache::key($path, $args);
    $entry = $cache ? Cache::get($key) : false;

    if ($entry && Cache::is_fresh($entry)) {
      return $entry['data'];
    }

    $headers = self::headers();

    if ($entry && !empty($entry['etag'])) {
      $headers['If-None-Match'] = $entry['etag'];
    }

    $response = wp_remote_get(add_query_arg($args, self::api_url() . $path), [
      'timeout'    => 15,
      'user-agent' => self::user_agent(),
      'headers'    => $headers,
    ]);

    $code = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);

    // Server not reachable or failing: show the last copy we have.
    if ((0 === $code || $code >= 500) && $entry) {
      return $entry['data'];
    }

    if (0 === $code) {
      return new \WP_Error('sitecraft_library_unreachable', __('Could not reach the template server. Please try again later.', 'sitecraft'), ['status' => 502]);
    }

    if (304 === $code && $entry) {
      Cache::set($key, $entry['data'], $entry['etag']);
      return $entry['data'];
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);

    if ($code < 200 || $code >= 300) {
      $error_code = is_array($data) && !empty($data['code']) ? sanitize_key($data['code']) : 'sitecraft_library_error';
      $message    = is_array($data) && !empty($data['message']) ? sanitize_text_field($data['message']) : __('The template server returned an error.', 'sitecraft');
      $status     = in_array($code, [403, 404, 429], true) ? $code : 502;
      return new \WP_Error($error_code, $message, ['status' => $status]);
    }

    if (!is_array($data)) {
      return new \WP_Error('sitecraft_library_bad_response', __('The template server sent an unexpected response.', 'sitecraft'), ['status' => 502]);
    }

    if ($cache) {
      Cache::set($key, $data, (string) wp_remote_retrieve_header($response, 'etag'));
    }

    return $data;
  }

  /**
   * Read a JSON fixture.
   *
   * @param string $file Path inside the fixtures directory.
   * @return array|null
   */
  private static function read_fixture($file) {
    $path = self::fixtures_dir() . $file;

    if (!file_exists($path)) {
      return null;
    }

    // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local fixture.
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? $data : null;
  }

  /**
   * Mock list endpoint, same shape as the real server.
   *
   * @param array $args Query arguments.
   * @return array
   */
  private static function mock_templates($args) {
    $data  = self::read_fixture('templates.json');
    $items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];

    $type     = isset($args['type']) ? $args['type'] : '';
    $category = isset($args['category']) ? $args['category'] : '';
    $tier     = isset($args['tier']) ? $args['tier'] : '';
    $search   = isset($args['search']) ? strtolower($args['search']) : '';
    $include  = !empty($args['include']) ? array_map('intval', explode(',', $args['include'])) : [];

    $items = array_values(array_filter($items, function ($item) use ($type, $category, $tier, $search, $include) {
      if ($include && !in_array((int) $item['id'], $include, true)) {
        return false;
      }
      if ($type && (!isset($item['type']) || $item['type'] !== $type)) {
        return false;
      }
      if ($category && (!isset($item['categories']) || !in_array($category, $item['categories'], true))) {
        return false;
      }
      if ($tier && 'all' !== $tier && (!isset($item['tier']) || $item['tier'] !== $tier)) {
        return false;
      }
      if ($search && false === strpos(strtolower($item['title'] . ' ' . implode(' ', isset($item['tags']) ? $item['tags'] : [])), $search)) {
        return false;
      }
      return true;
    }));

    return self::mock_paginate($items, $args);
  }

  /**
   * Paginate mock items and make thumbnail URLs absolute.
   *
   * @param array $items Items.
   * @param array $args  page, per_page.
   * @return array
   */
  private static function mock_paginate($items, $args) {
    $per_page    = max(1, (int) (isset($args['per_page']) ? $args['per_page'] : 24));
    $page        = max(1, (int) (isset($args['page']) ? $args['page'] : 1));
    $total       = count($items);
    $total_pages = max(1, (int) ceil($total / $per_page));
    $items       = array_slice($items, ($page - 1) * $per_page, $per_page);

    foreach ($items as &$item) {
      if (!empty($item['thumbnail'])) {
        $item['thumbnail'] = self::mock_asset_url($item['thumbnail']);
      }
      if (isset($item['type']) && 'kit' !== $item['type']) {
        $item['preview_url'] = self::mock_preview_url($item['id']);
      }
    }
    unset($item);

    return [
      'items'       => $items,
      'total'       => $total,
      'total_pages' => $total_pages,
      'page'        => $page,
    ];
  }

  /**
   * Absolute URL of a fixture asset.
   *
   * @param string $path Relative path or URL.
   * @return string
   */
  private static function mock_asset_url($path) {
    return 0 === strpos($path, 'http') ? $path : SITECRAFT_URL . 'tests/fixtures/library/' . ltrim($path, '/');
  }
}
