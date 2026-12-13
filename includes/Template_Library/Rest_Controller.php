<?php

/**
 * Library REST routes (the editor talks to these, never to the server directly).
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Rest_Controller class.
 */
class Rest_Controller {

  const NAMESPACE_V1 = 'sitecraft/v1';

  /**
   * Register routes.
   */
  public function register_routes() {
    register_rest_route(self::NAMESPACE_V1, '/library/templates', [
      'methods'             => \WP_REST_Server::READABLE,
      'callback'            => [$this, 'get_templates'],
      'permission_callback' => [$this, 'can_use_library'],
      'args'                => [
        'type'     => ['type' => 'string', 'enum' => ['page', 'section', 'kit'], 'default' => 'section'],
        'category' => ['type' => 'string', 'sanitize_callback' => 'sanitize_key'],
        'search'   => ['type' => 'string', 'sanitize_callback' => 'sanitize_text_field'],
        'tier'     => ['type' => 'string', 'enum' => ['all', 'free', 'pro'], 'default' => 'all'],
        'include'  => ['type' => 'string', 'sanitize_callback' => [__CLASS__, 'sanitize_ids']],
        'page'     => ['type' => 'integer', 'default' => 1, 'minimum' => 1, 'sanitize_callback' => 'absint'],
        'per_page' => ['type' => 'integer', 'default' => 24, 'minimum' => 1, 'maximum' => 48, 'sanitize_callback' => 'absint'],
      ],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/kits', [
      'methods'             => \WP_REST_Server::READABLE,
      'callback'            => [$this, 'get_kits'],
      'permission_callback' => [$this, 'can_use_library'],
      'args'                => [
        'search'   => ['type' => 'string', 'sanitize_callback' => 'sanitize_text_field'],
        'tier'     => ['type' => 'string', 'enum' => ['all', 'free', 'pro'], 'default' => 'all'],
        'page'     => ['type' => 'integer', 'default' => 1, 'minimum' => 1, 'sanitize_callback' => 'absint'],
        'per_page' => ['type' => 'integer', 'default' => 24, 'minimum' => 1, 'maximum' => 48, 'sanitize_callback' => 'absint'],
      ],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/kits/(?P<id>\d+)', [
      'methods'             => \WP_REST_Server::READABLE,
      'callback'            => [$this, 'get_kit'],
      'permission_callback' => [$this, 'can_use_library'],
      'args'                => ['id' => ['type' => 'integer', 'sanitize_callback' => 'absint']],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/refresh', [
      'methods'             => \WP_REST_Server::CREATABLE,
      'callback'            => [$this, 'refresh'],
      'permission_callback' => [$this, 'can_use_library'],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/categories', [
      'methods'             => \WP_REST_Server::READABLE,
      'callback'            => [$this, 'get_categories'],
      'permission_callback' => [$this, 'can_use_library'],
      'args'                => [
        'type' => ['type' => 'string', 'enum' => ['page', 'section'], 'default' => 'section'],
      ],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/favorites/(?P<id>\d+)', [
      'methods'             => \WP_REST_Server::CREATABLE,
      'callback'            => [$this, 'set_favorite'],
      'permission_callback' => [$this, 'can_use_library'],
      'args'                => [
        'id'       => ['type' => 'integer', 'sanitize_callback' => 'absint'],
        'favorite' => ['type' => 'boolean', 'default' => true],
      ],
    ]);

    register_rest_route(self::NAMESPACE_V1, '/library/import/(?P<id>\d+)', [
      'methods'             => \WP_REST_Server::CREATABLE,
      'callback'            => [$this, 'import_template'],
      'permission_callback' => [$this, 'can_import'],
      'args'                => [
        'id'      => ['type' => 'integer', 'sanitize_callback' => 'absint'],
        'post_id' => ['type' => 'integer', 'default' => 0, 'sanitize_callback' => 'absint'],
      ],
    ]);
  }

  /**
   * Comma separated IDs to a clean comma separated string.
   *
   * @param string $value Raw value.
   * @return string
   */
  public static function sanitize_ids($value) {
    return implode(',', array_filter(array_map('absint', explode(',', (string) $value))));
  }

  /**
   * Favorite template IDs of a user.
   *
   * @param int $user_id User ID (0 = current).
   * @return int[]
   */
  public static function get_favorites($user_id = 0) {
    $favorites = get_user_meta($user_id ? $user_id : get_current_user_id(), 'sitecraft_tl_favorites', true);
    return is_array($favorites) ? array_values(array_map('absint', $favorites)) : [];
  }

  /**
   * POST /library/favorites/{id}: add or remove a favorite (stored on this site only).
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response
   */
  public function set_favorite($request) {
    $id        = (int) $request->get_param('id');
    $favorites = array_diff(self::get_favorites(), [$id]);

    if ($request->get_param('favorite')) {
      $favorites[] = $id;
    }

    $favorites = array_slice(array_values(array_unique($favorites)), -500);
    update_user_meta(get_current_user_id(), 'sitecraft_tl_favorites', $favorites);

    return rest_ensure_response(['favorites' => $favorites]);
  }

  /**
   * Permission: browse the library.
   *
   * @return bool
   */
  public function can_use_library() {
    return current_user_can('edit_posts');
  }

  /**
   * Permission: import into a post.
   *
   * @param \WP_REST_Request $request Request.
   * @return bool
   */
  public function can_import($request) {
    $post_id = (int) $request->get_param('post_id');

    if ($post_id) {
      return current_user_can('edit_post', $post_id);
    }

    return current_user_can('edit_posts');
  }

  /**
   * GET /library/templates
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response|\WP_Error
   */
  public function get_templates($request) {
    $result = Server_Client::get_templates([
      'type'     => $request->get_param('type'),
      'category' => $request->get_param('category'),
      'search'   => $request->get_param('search'),
      'tier'     => Template_Library::show_pro() ? $request->get_param('tier') : 'free',
      'include'  => $request->get_param('include'),
      'page'     => $request->get_param('page'),
      'per_page' => $request->get_param('per_page'),
    ]);

    return is_wp_error($result) ? $result : rest_ensure_response($result);
  }

  /**
   * GET /library/kits
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response|\WP_Error
   */
  public function get_kits($request) {
    $result = Server_Client::get_kits([
      'search'   => $request->get_param('search'),
      'tier'     => Template_Library::show_pro() ? $request->get_param('tier') : 'free',
      'page'     => $request->get_param('page'),
      'per_page' => $request->get_param('per_page'),
    ]);

    return is_wp_error($result) ? $result : rest_ensure_response($result);
  }

  /**
   * GET /library/kits/{id}
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response|\WP_Error
   */
  public function get_kit($request) {
    $result = Server_Client::get_kit($request->get_param('id'));

    if (!is_wp_error($result) && !Template_Library::show_pro() && !empty($result['pages'])) {
      $result['pages'] = array_values(array_filter($result['pages'], function ($page) {
        return !isset($page['tier']) || 'pro' !== $page['tier'];
      }));
    }
    return is_wp_error($result) ? $result : rest_ensure_response($result);
  }

  /**
   * POST /library/refresh: drop cached lists ("Sync library").
   *
   * @return \WP_REST_Response
   */
  public function refresh() {
    Cache::flush();
    return rest_ensure_response(['ok' => true]);
  }

  /**
   * GET /library/categories
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response|\WP_Error
   */
  public function get_categories($request) {
    $result = Server_Client::get_categories(['type' => $request->get_param('type')]);
    return is_wp_error($result) ? $result : rest_ensure_response($result);
  }

  /**
   * POST /library/import/{id}
   *
   * @param \WP_REST_Request $request Request.
   * @return \WP_REST_Response|\WP_Error
   */
  public function import_template($request) {
    $payload = Server_Client::get_template($request->get_param('id'));

    if (is_wp_error($payload)) {
      return $payload;
    }

    $prepared = Importer::prepare($payload);

    return is_wp_error($prepared) ? $prepared : rest_ensure_response($prepared);
  }
}
