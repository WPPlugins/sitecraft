<?php

/**
 * Post Type Builder: stored definitions and their registration.
 *
 * Definitions live in one option, `sitecraft_post_types`. No post type is
 * needed to describe post types, and nothing here ever deletes the posts or
 * terms of a definition that is removed.
 *
 * @package SiteCraft
 */

namespace SiteCraft\PostTypes;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Post Types class.
 */
class Post_Types {

  const OPTION     = 'sitecraft_post_types';
  const OPTION_SIG = 'sitecraft_post_types_rules';

  const MAX_KEY_POST_TYPE = 20;
  const MAX_KEY_TAXONOMY  = 32;

  /**
   * Features a post type can support.
   *
   * @var string[]
   */
  const SUPPORTS = ['title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments', 'trackbacks', 'revisions', 'custom-fields', 'page-attributes', 'post-formats'];

  /**
   * Instance.
   *
   * @var Post_Types
   */
  private static $instance = null;

  /**
   * Definitions cached for this request.
   *
   * @var array|null
   */
  private $data = null;

  /**
   * Keys of the post types registered from our definitions.
   *
   * @var string[]
   */
  private $registered = [];

  /**
   * Get instance.
   *
   * @return Post_Types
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
    // Early, so Theme Builder and Elementor see the types when they read the registry.
    add_action('init', [$this, 'register_all'], 5);
    // Last, for chosen taxonomies that other plugins register after ours.
    add_action('init', [$this, 'attach_taxonomies'], 999);
    // Late, once every other plugin has registered its own rules.
    add_action('init', [$this, 'maybe_flush_rewrite_rules'], 99);

    if (is_admin()) {
      new Admin_Page($this);
    }
  }

  /**
   * ============================================================
   * STORAGE
   * ============================================================
   */

  /**
   * All stored definitions.
   *
   * @return array [post_types => [key => def], taxonomies => [key => def]]
   */
  public function get_data() {
    if (null !== $this->data) {
      return $this->data;
    }

    $stored = get_option(self::OPTION, []);
    $stored = is_array($stored) ? $stored : [];

    $this->data = [
      'post_types' => isset($stored['post_types']) && is_array($stored['post_types']) ? $stored['post_types'] : [],
      'taxonomies' => isset($stored['taxonomies']) && is_array($stored['taxonomies']) ? $stored['taxonomies'] : [],
    ];

    return $this->data;
  }

  /**
   * Stored post types.
   *
   * @return array Key => definition.
   */
  public function get_post_types() {
    $data = $this->get_data();
    return $data['post_types'];
  }

  /**
   * Stored taxonomies.
   *
   * @return array Key => definition.
   */
  public function get_taxonomies() {
    $data = $this->get_data();
    return $data['taxonomies'];
  }

  /**
   * One stored definition.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param string $key  Key.
   * @return array|null
   */
  public function get($kind, $key) {
    $items = 'taxonomy' === $kind ? $this->get_taxonomies() : $this->get_post_types();
    return isset($items[$key]) ? $items[$key] : null;
  }

  /**
   * Store the definitions.
   *
   * @param array $data [post_types => [], taxonomies => []].
   */
  public function save_data(array $data) {
    $this->data = [
      'post_types' => isset($data['post_types']) ? $data['post_types'] : [],
      'taxonomies' => isset($data['taxonomies']) ? $data['taxonomies'] : [],
    ];

    update_option(self::OPTION, $this->data);
  }

  /**
   * Add or replace a definition.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param array  $def  Sanitized definition.
   */
  public function put($kind, array $def) {
    $data = $this->get_data();
    $bag  = 'taxonomy' === $kind ? 'taxonomies' : 'post_types';

    $data[$bag][$def['key']] = $def;
    $this->save_data($data);
  }

  /**
   * Remove a definition. Posts and terms stay in the database.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param string $key  Key.
   */
  public function remove($kind, $key) {
    $data = $this->get_data();
    $bag  = 'taxonomy' === $kind ? 'taxonomies' : 'post_types';

    unset($data[$bag][$key]);
    $this->save_data($data);
  }

  /**
   * Number of items stored under a post type, whatever their status.
   *
   * @param string $key Post type key.
   * @return int
   */
  public function count_posts($key) {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- wp_count_posts() reports nothing for a post type that is switched off.
    return (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s AND post_status IN ('publish', 'draft', 'pending', 'private', 'future')", $key));
  }

  /**
   * Number of terms stored under a taxonomy, registered or not.
   *
   * @param string $key Taxonomy key.
   * @return int
   */
  public function count_terms($key) {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Terms of an unregistered taxonomy cannot be counted another way.
    return (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s", $key));
  }

  /**
   * ============================================================
   * DEFAULTS
   * ============================================================
   */

  /**
   * Default post type definition.
   *
   * @return array
   */
  public static function post_type_defaults() {
    return [
      'key'                 => '',
      'singular'            => '',
      'plural'              => '',
      'description'         => '',
      'active'              => true,
      'icon'                => 'dashicons-admin-post',
      'supports'            => ['title', 'editor', 'thumbnail'],
      'taxonomies'          => [],
      'hierarchical'        => false,
      'elementor'           => true,
      'public'              => true,
      'publicly_queryable'  => true,
      'exclude_from_search' => false,
      'show_in_nav_menus'   => true,
      'has_archive'         => true,
      'archive_slug'        => '',
      'rewrite'             => 'key',
      'rewrite_slug'        => '',
      'with_front'          => true,
      'capability_type'     => 'post',
      'show_in_menu'        => true,
      'menu_position'       => '',
      'show_in_admin_bar'   => true,
      'can_export'          => true,
      'delete_with_user'    => false,
      'show_in_rest'        => true,
      'rest_base'           => '',
      'labels'              => [],
    ];
  }

  /**
   * Default taxonomy definition.
   *
   * @return array
   */
  public static function taxonomy_defaults() {
    return [
      'key'               => '',
      'singular'          => '',
      'plural'            => '',
      'description'       => '',
      'active'            => true,
      'post_types'        => [],
      'hierarchical'      => true,
      'public'            => true,
      'show_ui'           => true,
      'show_in_menu'      => true,
      'show_in_nav_menus' => true,
      'show_admin_column' => true,
      'show_in_quick_edit' => true,
      'show_tagcloud'     => true,
      'rewrite'           => 'key',
      'rewrite_slug'      => '',
      'with_front'        => true,
      'hierarchical_urls' => true,
      'default_term'      => '',
      'sort'              => false,
      'show_in_rest'      => true,
      'rest_base'         => '',
      'labels'            => [],
    ];
  }

  /**
   * Label keys a definition may override, with the field's help text.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @return array Label key => title.
   */
  public static function label_fields($kind) {
    if ('taxonomy' === $kind) {
      return [
        'menu_name'                  => __('Menu name', 'sitecraft'),
        'all_items'                  => __('All items', 'sitecraft'),
        'add_new_item'               => __('Add new item', 'sitecraft'),
        'edit_item'                  => __('Edit item', 'sitecraft'),
        'update_item'                => __('Update item', 'sitecraft'),
        'view_item'                  => __('View item', 'sitecraft'),
        'new_item_name'              => __('New item name', 'sitecraft'),
        'parent_item'                => __('Parent item', 'sitecraft'),
        'search_items'               => __('Search items', 'sitecraft'),
        'not_found'                  => __('Not found text', 'sitecraft'),
        'separate_items_with_commas' => __('Separate with commas', 'sitecraft'),
        'choose_from_most_used'      => __('Choose from most used', 'sitecraft'),
      ];
    }

    return [
      'menu_name'          => __('Menu name', 'sitecraft'),
      'all_items'          => __('All items', 'sitecraft'),
      'add_new'            => __('Add new', 'sitecraft'),
      'add_new_item'       => __('Add new item', 'sitecraft'),
      'edit_item'          => __('Edit item', 'sitecraft'),
      'new_item'           => __('New item', 'sitecraft'),
      'view_item'          => __('View item', 'sitecraft'),
      'view_items'         => __('View items', 'sitecraft'),
      'search_items'       => __('Search items', 'sitecraft'),
      'not_found'          => __('Not found text', 'sitecraft'),
      'not_found_in_trash' => __('Not found in Trash text', 'sitecraft'),
      'archives'           => __('Archives', 'sitecraft'),
      'featured_image'     => __('Featured image', 'sitecraft'),
      'set_featured_image' => __('Set featured image', 'sitecraft'),
    ];
  }

  /**
   * Labels generated from the singular and plural names.
   *
   * @param string $kind     'post_type' or 'taxonomy'.
   * @param string $singular Singular name.
   * @param string $plural   Plural name.
   * @return array
   */
  public static function generated_labels($kind, $singular, $plural) {
    $s = '' !== $singular ? $singular : __('Item', 'sitecraft');
    $p = '' !== $plural ? $plural : __('Items', 'sitecraft');
    $l = function_exists('mb_strtolower') ? mb_strtolower($p) : strtolower($p);

    if ('taxonomy' === $kind) {
      return [
        'name'                       => $p,
        'singular_name'              => $s,
        'menu_name'                  => $p,
        'all_items'                  => sprintf(
          /* translators: %s: plural name */
          __('All %s', 'sitecraft'),
          $p
        ),
        'add_new_item'               => sprintf(
          /* translators: %s: singular name */
          __('Add New %s', 'sitecraft'),
          $s
        ),
        'edit_item'                  => sprintf(
          /* translators: %s: singular name */
          __('Edit %s', 'sitecraft'),
          $s
        ),
        'update_item'                => sprintf(
          /* translators: %s: singular name */
          __('Update %s', 'sitecraft'),
          $s
        ),
        'view_item'                  => sprintf(
          /* translators: %s: singular name */
          __('View %s', 'sitecraft'),
          $s
        ),
        'new_item_name'              => sprintf(
          /* translators: %s: singular name */
          __('New %s Name', 'sitecraft'),
          $s
        ),
        'parent_item'                => sprintf(
          /* translators: %s: singular name */
          __('Parent %s', 'sitecraft'),
          $s
        ),
        'search_items'               => sprintf(
          /* translators: %s: plural name */
          __('Search %s', 'sitecraft'),
          $p
        ),
        'not_found'                  => sprintf(
          /* translators: %s: lowercase plural name */
          __('No %s found.', 'sitecraft'),
          $l
        ),
        'separate_items_with_commas' => sprintf(
          /* translators: %s: lowercase plural name */
          __('Separate %s with commas', 'sitecraft'),
          $l
        ),
        'choose_from_most_used'      => sprintf(
          /* translators: %s: lowercase plural name */
          __('Choose from the most used %s', 'sitecraft'),
          $l
        ),
      ];
    }

    return [
      'name'               => $p,
      'singular_name'      => $s,
      'menu_name'          => $p,
      'name_admin_bar'     => $s,
      'all_items'          => sprintf(
        /* translators: %s: plural name */
        __('All %s', 'sitecraft'),
        $p
      ),
      'add_new'            => __('Add New', 'sitecraft'),
      'add_new_item'       => sprintf(
        /* translators: %s: singular name */
        __('Add New %s', 'sitecraft'),
        $s
      ),
      'edit_item'          => sprintf(
        /* translators: %s: singular name */
        __('Edit %s', 'sitecraft'),
        $s
      ),
      'new_item'           => sprintf(
        /* translators: %s: singular name */
        __('New %s', 'sitecraft'),
        $s
      ),
      'view_item'          => sprintf(
        /* translators: %s: singular name */
        __('View %s', 'sitecraft'),
        $s
      ),
      'view_items'         => sprintf(
        /* translators: %s: plural name */
        __('View %s', 'sitecraft'),
        $p
      ),
      'search_items'       => sprintf(
        /* translators: %s: plural name */
        __('Search %s', 'sitecraft'),
        $p
      ),
      'not_found'          => sprintf(
        /* translators: %s: lowercase plural name */
        __('No %s found.', 'sitecraft'),
        $l
      ),
      'not_found_in_trash' => sprintf(
        /* translators: %s: lowercase plural name */
        __('No %s found in Trash.', 'sitecraft'),
        $l
      ),
      'archives'           => sprintf(
        /* translators: %s: singular name */
        __('%s Archives', 'sitecraft'),
        $s
      ),
      'featured_image'     => __('Featured image', 'sitecraft'),
      'set_featured_image' => __('Set featured image', 'sitecraft'),
    ];
  }

  /**
   * ============================================================
   * VALIDATION
   * ============================================================
   */

  /**
   * Keys WordPress and common plugins already use.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @return string[]
   */
  private function reserved_keys($kind) {
    $query_vars = [
      'attachment', 'attachment_id', 'author', 'author_name', 'calendar', 'cat', 'category_name', 'comments_popup', 'cpage', 'day', 'debug', 'embed', 'error', 'exact', 'feed', 'fields', 'hour', 'link_category', 'm', 'minute', 'monthnum', 'more', 'name', 'nav_menu', 'nonce', 'nopaging', 'offset', 'order', 'orderby', 'p', 'page', 'paged', 'pagename', 'pb', 'perm', 'post', 'post_format', 'post_mime_type', 'post_status', 'post_tag', 'post_type', 'posts', 'posts_per_archive_page', 'posts_per_page', 'preview', 'robots', 's', 'search', 'second', 'sentence', 'showposts', 'static', 'status', 'subpost', 'subpost_id', 'tag', 'taxonomy', 'tb', 'term', 'terms', 'theme', 'title', 'type', 'types', 'w', 'withcomments', 'withoutcomments', 'year',
    ];

    if ('taxonomy' === $kind) {
      $reserved = array_merge($query_vars, ['category', 'wp_theme', 'wp_template_part_area', 'wp_pattern_category', 'product_cat', 'product_tag', 'product_type', 'product_shipping_class']);
    } else {
      $reserved = array_merge($query_vars, ['revision', 'nav_menu_item', 'custom_css', 'customize_changeset', 'oembed_cache', 'user_request', 'wp_block', 'wp_template', 'wp_template_part', 'wp_global_styles', 'wp_navigation', 'wp_font_family', 'wp_font_face', 'wp_pattern', 'product', 'product_variation', 'shop_order', 'shop_coupon', 'elementor_library', 'e-floating-buttons', 'e-landing-page']);
    }

    return (array) apply_filters('sitecraft_post_types_reserved_keys', $reserved, $kind);
  }

  /**
   * Check a key for a new definition.
   *
   * @param string $kind     'post_type' or 'taxonomy'.
   * @param string $key      Sanitized key.
   * @param string $original Key being edited, empty for a new definition.
   * @return true|\WP_Error
   */
  public function validate_key($kind, $key, $original = '') {
    $max = 'taxonomy' === $kind ? self::MAX_KEY_TAXONOMY : self::MAX_KEY_POST_TYPE;

    if ('' === $key) {
      return new \WP_Error('sc_key', __('Enter a key using lowercase letters, numbers, dashes or underscores.', 'sitecraft'));
    }

    if (strlen($key) > $max) {
      return new \WP_Error('sc_key', sprintf(
        /* translators: %d: maximum length */
        __('The key can have up to %d characters.', 'sitecraft'),
        $max
      ));
    }

    if ($key === $original) {
      return true;
    }

    if (in_array($key, $this->reserved_keys($kind), true) || 0 === strpos($key, 'wp_') || 0 === strpos($key, 'sc_') || 0 === strpos($key, 'sitecraft')) {
      return new \WP_Error('sc_key', sprintf(
        /* translators: %s: key */
        __('“%s” is reserved by WordPress or SiteCraft. Pick another key.', 'sitecraft'),
        $key
      ));
    }

    // Both kinds use the key as their URL query variable, so it has to be
    // free among post types and taxonomies alike.
    $taken = [
      'post_type' => isset($this->get_post_types()[$key]) || post_type_exists($key),
      'taxonomy'  => isset($this->get_taxonomies()[$key]) || taxonomy_exists($key),
    ];

    foreach ($taken as $type => $exists) {
      if ($exists) {
        return new \WP_Error('sc_key', sprintf(
          /* translators: 1: "post type" or "taxonomy", 2: key */
          __('A %1$s with the key “%2$s” already exists.', 'sitecraft'),
          'taxonomy' === $type ? __('taxonomy', 'sitecraft') : __('post type', 'sitecraft'),
          $key
        ));
      }
    }

    return true;
  }

  /**
   * Read a flag from raw input.
   *
   * @param array  $raw     Raw input.
   * @param array  $default Defaults.
   * @param string $name    Field.
   * @param bool   $partial Whether a missing field keeps its default (imports) or counts as off (forms).
   * @return bool
   */
  private function flag(array $raw, array $default, $name, $partial) {
    if (! array_key_exists($name, $raw)) {
      return $partial ? (bool) $default[$name] : false;
    }

    return ! empty($raw[$name]) && 'false' !== $raw[$name] && '0' !== $raw[$name];
  }

  /**
   * Read a text field from raw input.
   *
   * @param array  $raw     Raw input.
   * @param array  $default Defaults.
   * @param string $name    Field.
   * @return string
   */
  private function text(array $raw, array $default, $name) {
    return isset($raw[$name]) && is_scalar($raw[$name]) ? sanitize_text_field((string) $raw[$name]) : (string) $default[$name];
  }

  /**
   * Keep the label overrides that are known and not empty.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param mixed  $raw  Raw labels.
   * @return array
   */
  private function sanitize_labels($kind, $raw) {
    $labels = [];

    if (! is_array($raw)) {
      return $labels;
    }

    foreach (array_keys(self::label_fields($kind)) as $name) {
      if (isset($raw[$name]) && is_scalar($raw[$name])) {
        $value = sanitize_text_field((string) $raw[$name]);

        if ('' !== $value) {
          $labels[$name] = $value;
        }
      }
    }

    return $labels;
  }

  /**
   * Sanitize a slug that may contain slashes, such as "shop/items".
   *
   * @param string $slug Raw slug.
   * @return string
   */
  private function sanitize_slug($slug) {
    $parts = array_filter(array_map('sanitize_title', explode('/', trim($slug, '/'))), 'strlen');
    return implode('/', $parts);
  }

  /**
   * Sanitize a post type definition.
   *
   * @param array  $raw      Raw input (already unslashed).
   * @param string $original Key being edited, empty for a new definition.
   * @param bool   $partial  True for imports and presets, where a missing field keeps its default.
   * @return array|\WP_Error
   */
  public function sanitize_post_type(array $raw, $original = '', $partial = false) {
    $d   = self::post_type_defaults();
    $key = '' !== $original ? $original : sanitize_key(isset($raw['key']) && is_scalar($raw['key']) ? (string) $raw['key'] : '');

    $valid = $this->validate_key('post_type', $key, $original);
    if (is_wp_error($valid)) {
      return $valid;
    }

    $singular = $this->text($raw, $d, 'singular');
    $plural   = $this->text($raw, $d, 'plural');

    if ('' === $singular || '' === $plural) {
      return new \WP_Error('sc_name', __('Enter both the singular and the plural name.', 'sitecraft'));
    }

    $supports = isset($raw['supports']) && is_array($raw['supports']) ? array_values(array_intersect(self::SUPPORTS, array_map('strval', $raw['supports']))) : ($partial ? $d['supports'] : []);

    $taxonomies = [];
    if (isset($raw['taxonomies']) && is_array($raw['taxonomies'])) {
      $taxonomies = array_values(array_unique(array_filter(array_map('sanitize_key', array_map('strval', $raw['taxonomies'])))));
    }

    $icon = isset($raw['icon']) && is_scalar($raw['icon']) ? sanitize_html_class((string) $raw['icon']) : $d['icon'];
    if (! preg_match('/^dashicons-[a-z0-9-]+$/', $icon)) {
      $icon = $d['icon'];
    }

    $rewrite = isset($raw['rewrite']) && in_array($raw['rewrite'], ['key', 'custom', 'none'], true) ? $raw['rewrite'] : $d['rewrite'];
    $caps    = isset($raw['capability_type']) && in_array($raw['capability_type'], ['post', 'page'], true) ? $raw['capability_type'] : $d['capability_type'];

    $menu_position = '';
    if (isset($raw['menu_position']) && is_numeric($raw['menu_position'])) {
      $menu_position = max(1, min(100, (int) $raw['menu_position']));
    }

    $def = [
      'key'                 => $key,
      'singular'            => $singular,
      'plural'              => $plural,
      'description'         => $this->text($raw, $d, 'description'),
      'active'              => $this->flag($raw, $d, 'active', $partial),
      'icon'                => $icon,
      'supports'            => $supports,
      'taxonomies'          => $taxonomies,
      'hierarchical'        => $this->flag($raw, $d, 'hierarchical', $partial),
      'elementor'           => $this->flag($raw, $d, 'elementor', $partial),
      'public'              => $this->flag($raw, $d, 'public', $partial),
      'publicly_queryable'  => $this->flag($raw, $d, 'publicly_queryable', $partial),
      'exclude_from_search' => $this->flag($raw, $d, 'exclude_from_search', $partial),
      'show_in_nav_menus'   => $this->flag($raw, $d, 'show_in_nav_menus', $partial),
      'has_archive'         => $this->flag($raw, $d, 'has_archive', $partial),
      'archive_slug'        => isset($raw['archive_slug']) && is_scalar($raw['archive_slug']) ? $this->sanitize_slug((string) $raw['archive_slug']) : '',
      'rewrite'             => $rewrite,
      'rewrite_slug'        => isset($raw['rewrite_slug']) && is_scalar($raw['rewrite_slug']) ? $this->sanitize_slug((string) $raw['rewrite_slug']) : '',
      'with_front'          => $this->flag($raw, $d, 'with_front', $partial),
      'capability_type'     => $caps,
      'show_in_menu'        => $this->flag($raw, $d, 'show_in_menu', $partial),
      'menu_position'       => $menu_position,
      'show_in_admin_bar'   => $this->flag($raw, $d, 'show_in_admin_bar', $partial),
      'can_export'          => $this->flag($raw, $d, 'can_export', $partial),
      'delete_with_user'    => $this->flag($raw, $d, 'delete_with_user', $partial),
      'show_in_rest'        => $this->flag($raw, $d, 'show_in_rest', $partial),
      'rest_base'           => isset($raw['rest_base']) && is_scalar($raw['rest_base']) ? sanitize_key((string) $raw['rest_base']) : '',
      'labels'              => $this->sanitize_labels('post_type', isset($raw['labels']) ? $raw['labels'] : []),
    ];

    if ('custom' === $def['rewrite'] && '' === $def['rewrite_slug']) {
      $def['rewrite'] = 'key';
    }

    return $def;
  }

  /**
   * Sanitize a taxonomy definition.
   *
   * @param array  $raw      Raw input (already unslashed).
   * @param string $original Key being edited, empty for a new definition.
   * @param bool   $partial  True for imports and presets.
   * @return array|\WP_Error
   */
  public function sanitize_taxonomy(array $raw, $original = '', $partial = false) {
    $d   = self::taxonomy_defaults();
    $key = '' !== $original ? $original : sanitize_key(isset($raw['key']) && is_scalar($raw['key']) ? (string) $raw['key'] : '');

    $valid = $this->validate_key('taxonomy', $key, $original);
    if (is_wp_error($valid)) {
      return $valid;
    }

    $singular = $this->text($raw, $d, 'singular');
    $plural   = $this->text($raw, $d, 'plural');

    if ('' === $singular || '' === $plural) {
      return new \WP_Error('sc_name', __('Enter both the singular and the plural name.', 'sitecraft'));
    }

    $post_types = [];
    if (isset($raw['post_types']) && is_array($raw['post_types'])) {
      $post_types = array_values(array_unique(array_filter(array_map('sanitize_key', array_map('strval', $raw['post_types'])))));
    }

    $rewrite = isset($raw['rewrite']) && in_array($raw['rewrite'], ['key', 'custom', 'none'], true) ? $raw['rewrite'] : $d['rewrite'];

    $def = [
      'key'                => $key,
      'singular'           => $singular,
      'plural'             => $plural,
      'description'        => $this->text($raw, $d, 'description'),
      'active'             => $this->flag($raw, $d, 'active', $partial),
      'post_types'         => $post_types,
      'hierarchical'       => $this->flag($raw, $d, 'hierarchical', $partial),
      'public'             => $this->flag($raw, $d, 'public', $partial),
      'show_ui'            => $this->flag($raw, $d, 'show_ui', $partial),
      'show_in_menu'       => $this->flag($raw, $d, 'show_in_menu', $partial),
      'show_in_nav_menus'  => $this->flag($raw, $d, 'show_in_nav_menus', $partial),
      'show_admin_column'  => $this->flag($raw, $d, 'show_admin_column', $partial),
      'show_in_quick_edit' => $this->flag($raw, $d, 'show_in_quick_edit', $partial),
      'show_tagcloud'      => $this->flag($raw, $d, 'show_tagcloud', $partial),
      'rewrite'            => $rewrite,
      'rewrite_slug'       => isset($raw['rewrite_slug']) && is_scalar($raw['rewrite_slug']) ? $this->sanitize_slug((string) $raw['rewrite_slug']) : '',
      'with_front'         => $this->flag($raw, $d, 'with_front', $partial),
      'hierarchical_urls'  => $this->flag($raw, $d, 'hierarchical_urls', $partial),
      'default_term'       => $this->text($raw, $d, 'default_term'),
      'sort'               => $this->flag($raw, $d, 'sort', $partial),
      'show_in_rest'       => $this->flag($raw, $d, 'show_in_rest', $partial),
      'rest_base'          => isset($raw['rest_base']) && is_scalar($raw['rest_base']) ? sanitize_key((string) $raw['rest_base']) : '',
      'labels'             => $this->sanitize_labels('taxonomy', isset($raw['labels']) ? $raw['labels'] : []),
    ];

    if ('custom' === $def['rewrite'] && '' === $def['rewrite_slug']) {
      $def['rewrite'] = 'key';
    }

    return $def;
  }

  /**
   * ============================================================
   * REGISTRATION
   * ============================================================
   */

  /**
   * Arguments for register_post_type().
   *
   * @param array $def Definition.
   * @return array
   */
  public function post_type_args(array $def) {
    $def    = array_merge(self::post_type_defaults(), $def);
    $labels = array_merge(self::generated_labels('post_type', $def['singular'], $def['plural']), $def['labels']);

    $supports = $def['supports'];
    if ($def['elementor']) {
      $supports[] = 'elementor';
    }

    $args = [
      'labels'              => $labels,
      'description'         => $def['description'],
      'public'              => $def['public'],
      'publicly_queryable'  => $def['publicly_queryable'],
      'exclude_from_search' => $def['exclude_from_search'],
      'show_ui'             => true,
      'show_in_menu'        => $def['show_in_menu'],
      'show_in_nav_menus'   => $def['show_in_nav_menus'],
      'show_in_admin_bar'   => $def['show_in_admin_bar'],
      'show_in_rest'        => $def['show_in_rest'],
      'menu_icon'           => $def['icon'],
      'hierarchical'        => $def['hierarchical'],
      'supports'            => $supports ? $supports : false,
      'taxonomies'          => $def['taxonomies'],
      'can_export'          => $def['can_export'],
      'delete_with_user'    => $def['delete_with_user'],
      'capability_type'     => $def['capability_type'],
      'query_var'           => true,
    ];

    if ('' !== $def['menu_position']) {
      $args['menu_position'] = (int) $def['menu_position'];
    }

    if ($def['show_in_rest'] && '' !== $def['rest_base']) {
      $args['rest_base'] = $def['rest_base'];
    }

    $slug = self::rewrite_slug($def);

    if ($def['has_archive']) {
      $args['has_archive'] = '' !== $def['archive_slug'] ? $def['archive_slug'] : true;
    } else {
      $args['has_archive'] = false;
    }

    if ('none' === $def['rewrite']) {
      $args['rewrite']   = false;
      $args['query_var'] = $def['publicly_queryable'] ? true : false;
    } else {
      $args['rewrite'] = [
        'slug'       => $slug,
        'with_front' => $def['with_front'],
      ];
    }

    return apply_filters('sitecraft_post_type_args', $args, $def);
  }

  /**
   * Arguments for register_taxonomy().
   *
   * @param array $def Definition.
   * @return array
   */
  public function taxonomy_args(array $def) {
    $def    = array_merge(self::taxonomy_defaults(), $def);
    $labels = array_merge(self::generated_labels('taxonomy', $def['singular'], $def['plural']), $def['labels']);

    $args = [
      'labels'             => $labels,
      'description'        => $def['description'],
      'hierarchical'       => $def['hierarchical'],
      'public'             => $def['public'],
      'show_ui'            => $def['show_ui'],
      'show_in_menu'       => $def['show_in_menu'],
      'show_in_nav_menus'  => $def['show_in_nav_menus'],
      'show_admin_column'  => $def['show_admin_column'],
      'show_in_quick_edit' => $def['show_in_quick_edit'],
      'show_tagcloud'      => $def['show_tagcloud'],
      'show_in_rest'       => $def['show_in_rest'],
      'query_var'          => true,
      'sort'               => $def['sort'],
    ];

    if ($def['show_in_rest'] && '' !== $def['rest_base']) {
      $args['rest_base'] = $def['rest_base'];
    }

    if ('' !== $def['default_term']) {
      $args['default_term'] = ['name' => $def['default_term']];
    }

    if ('none' === $def['rewrite']) {
      $args['rewrite'] = false;
    } else {
      $args['rewrite'] = [
        'slug'         => self::rewrite_slug($def),
        'with_front'   => $def['with_front'],
        'hierarchical' => $def['hierarchical'] && $def['hierarchical_urls'],
      ];
    }

    return apply_filters('sitecraft_taxonomy_args', $args, $def);
  }

  /**
   * URL base of a definition.
   *
   * @param array $def Definition.
   * @return string
   */
  public static function rewrite_slug(array $def) {
    if ('custom' === $def['rewrite'] && '' !== $def['rewrite_slug']) {
      return $def['rewrite_slug'];
    }

    return str_replace('_', '-', $def['key']);
  }

  /**
   * Register every active definition.
   */
  public function register_all() {
    foreach ($this->get_taxonomies() as $key => $def) {
      if (empty($def['active']) || taxonomy_exists($key)) {
        continue;
      }

      $def = array_merge(self::taxonomy_defaults(), $def, ['key' => $key]);
      register_taxonomy($key, array_values($def['post_types']), $this->taxonomy_args($def));
    }

    foreach ($this->get_post_types() as $key => $def) {
      if (empty($def['active']) || post_type_exists($key)) {
        continue;
      }

      $def = array_merge(self::post_type_defaults(), $def, ['key' => $key]);
      register_post_type($key, $this->post_type_args($def));
      $this->registered[] = $key;
    }
  }

  /**
   * register_post_type() silently drops a taxonomy that does not exist yet,
   * so attach the chosen ones again once the others are registered.
   */
  public function attach_taxonomies() {
    foreach ($this->registered as $key) {
      $def = $this->get('post_type', $key);

      foreach (isset($def['taxonomies']) ? (array) $def['taxonomies'] : [] as $taxonomy) {
        register_taxonomy_for_object_type($taxonomy, $key);
      }
    }
  }

  /**
   * Rewrite rules depend on every active definition, so rebuild them once
   * after any of them changes, not on every request.
   */
  public function maybe_flush_rewrite_rules() {
    $active = [];

    foreach (['post_types', 'taxonomies'] as $bag) {
      foreach ($this->get_data()[$bag] as $key => $def) {
        if (! empty($def['active'])) {
          $active[$bag][$key] = $def;
        }
      }
    }

    $signature = md5((string) wp_json_encode($active));

    if (get_option(self::OPTION_SIG) === $signature) {
      return;
    }

    flush_rewrite_rules(false);
    update_option(self::OPTION_SIG, $signature);
  }

  /**
   * ============================================================
   * EXPORT
   * ============================================================
   */

  /**
   * PHP that registers a definition without SiteCraft.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param array  $def  Definition.
   * @return string
   */
  public function export_php($kind, array $def) {
    $def = array_merge('taxonomy' === $kind ? self::taxonomy_defaults() : self::post_type_defaults(), $def);

    if ('taxonomy' === $kind) {
      $args = $this->taxonomy_args($def);
      $code = "register_taxonomy( '" . $def['key'] . "', " . $this->export_value(array_values($def['post_types']), 1) . ', ' . $this->export_value($args, 1) . " );\n";
    } else {
      $args = $this->post_type_args($def);
      $code = "register_post_type( '" . $def['key'] . "', " . $this->export_value($args, 1) . " );\n";
    }

    return "add_action( 'init', function () {\n  " . trim(str_replace("\n", "\n  ", $code)) . "\n} );\n";
  }

  /**
   * Format a value as short-array PHP.
   *
   * @param mixed $value  Value.
   * @param int   $indent Nesting level.
   * @return string
   */
  private function export_value($value, $indent = 0) {
    if (is_bool($value)) {
      return $value ? 'true' : 'false';
    }

    if (is_int($value) || is_float($value)) {
      return (string) $value;
    }

    if (is_array($value)) {
      if (! $value) {
        return '[]';
      }

      $pad  = str_repeat('  ', $indent + 1);
      $end  = str_repeat('  ', $indent);
      $list = array_keys($value) === range(0, count($value) - 1);
      $rows = [];

      foreach ($value as $k => $v) {
        $rows[] = $pad . ($list ? '' : $this->export_value((string) $k) . ' => ') . $this->export_value($v, $indent + 1);
      }

      return "[\n" . implode(",\n", $rows) . ",\n" . $end . ']';
    }

    return "'" . str_replace(['\\', "'"], ['\\\\', "\\'"], (string) $value) . "'";
  }

  /**
   * ============================================================
   * PRESETS
   * ============================================================
   */

  /**
   * Ready-made post types with their taxonomies.
   *
   * @return array Id => [title, description, icon, post_types, taxonomies].
   */
  public static function presets() {
    $presets = [
      'portfolio'    => [
        'title'       => __('Portfolio', 'sitecraft'),
        'description' => __('Projects with categories and tags.', 'sitecraft'),
        'icon'        => 'dashicons-portfolio',
        'post_types'  => [
          ['key' => 'project', 'singular' => 'Project', 'plural' => 'Projects', 'icon' => 'dashicons-portfolio', 'supports' => ['title', 'editor', 'thumbnail', 'excerpt'], 'rewrite' => 'custom', 'rewrite_slug' => 'portfolio'],
        ],
        'taxonomies'  => [
          ['key' => 'project_category', 'singular' => 'Project Category', 'plural' => 'Project Categories', 'post_types' => ['project'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'project-category'],
          ['key' => 'project_tag', 'singular' => 'Project Tag', 'plural' => 'Project Tags', 'post_types' => ['project'], 'hierarchical' => false, 'rewrite' => 'custom', 'rewrite_slug' => 'project-tag'],
        ],
      ],
      'team'         => [
        'title'       => __('Team', 'sitecraft'),
        'description' => __('Team members grouped by department.', 'sitecraft'),
        'icon'        => 'dashicons-groups',
        'post_types'  => [
          ['key' => 'team_member', 'singular' => 'Team Member', 'plural' => 'Team', 'icon' => 'dashicons-groups', 'supports' => ['title', 'editor', 'thumbnail'], 'rewrite' => 'custom', 'rewrite_slug' => 'team'],
        ],
        'taxonomies'  => [
          ['key' => 'team_department', 'singular' => 'Department', 'plural' => 'Departments', 'post_types' => ['team_member'], 'hierarchical' => true],
        ],
      ],
      'testimonials' => [
        'title'       => __('Testimonials', 'sitecraft'),
        'description' => __('Customer quotes, shown with a widget rather than on their own pages.', 'sitecraft'),
        'icon'        => 'dashicons-format-quote',
        'post_types'  => [
          ['key' => 'testimonial', 'singular' => 'Testimonial', 'plural' => 'Testimonials', 'icon' => 'dashicons-format-quote', 'supports' => ['title', 'editor', 'thumbnail'], 'has_archive' => false, 'publicly_queryable' => false, 'exclude_from_search' => true],
        ],
        'taxonomies'  => [],
      ],
      'events'       => [
        'title'       => __('Events', 'sitecraft'),
        'description' => __('Events with an archive and categories.', 'sitecraft'),
        'icon'        => 'dashicons-calendar-alt',
        'post_types'  => [
          ['key' => 'event', 'singular' => 'Event', 'plural' => 'Events', 'icon' => 'dashicons-calendar-alt', 'supports' => ['title', 'editor', 'thumbnail', 'excerpt']],
        ],
        'taxonomies'  => [
          ['key' => 'event_category', 'singular' => 'Event Category', 'plural' => 'Event Categories', 'post_types' => ['event'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'event-category'],
        ],
      ],
      'faq'          => [
        'title'       => __('FAQ', 'sitecraft'),
        'description' => __('Questions and answers by topic.', 'sitecraft'),
        'icon'        => 'dashicons-editor-help',
        'post_types'  => [
          ['key' => 'faq', 'singular' => 'FAQ', 'plural' => 'FAQs', 'icon' => 'dashicons-editor-help', 'supports' => ['title', 'editor'], 'has_archive' => false],
        ],
        'taxonomies'  => [
          ['key' => 'faq_topic', 'singular' => 'Topic', 'plural' => 'Topics', 'post_types' => ['faq'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'faq-topic'],
        ],
      ],
      'services'     => [
        'title'       => __('Services', 'sitecraft'),
        'description' => __('What you offer, with categories.', 'sitecraft'),
        'icon'        => 'dashicons-admin-tools',
        'post_types'  => [
          ['key' => 'service', 'singular' => 'Service', 'plural' => 'Services', 'icon' => 'dashicons-admin-tools', 'supports' => ['title', 'editor', 'thumbnail', 'excerpt']],
        ],
        'taxonomies'  => [
          ['key' => 'service_category', 'singular' => 'Service Category', 'plural' => 'Service Categories', 'post_types' => ['service'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'service-category'],
        ],
      ],
      'properties'   => [
        'title'       => __('Real estate', 'sitecraft'),
        'description' => __('Properties with a type and a location.', 'sitecraft'),
        'icon'        => 'dashicons-admin-home',
        'post_types'  => [
          ['key' => 'property', 'singular' => 'Property', 'plural' => 'Properties', 'icon' => 'dashicons-admin-home', 'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author']],
        ],
        'taxonomies'  => [
          ['key' => 'property_type', 'singular' => 'Property Type', 'plural' => 'Property Types', 'post_types' => ['property'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'property-type'],
          ['key' => 'property_location', 'singular' => 'Location', 'plural' => 'Locations', 'post_types' => ['property'], 'hierarchical' => true, 'rewrite' => 'custom', 'rewrite_slug' => 'property-location'],
        ],
      ],
    ];

    return apply_filters('sitecraft_post_type_presets', $presets);
  }
}
