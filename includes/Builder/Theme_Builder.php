<?php

/**
 * Theme Builder Class
 *
 * Handles theme builder functionality for SiteCraft plugin
 *
 * @package SiteCraft
 * @since 1.0.1
 */

namespace SiteCraft\Builder;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Modules\Library\Documents\Library_Document;
use Elementor\Plugin as ElementorPlugin;

/**
 * Theme Builder Class
 *
 * Main class for handling theme builder functionality including headers,
 * footers, archives, singles, and block templates.
 */
class Theme_Builder {
  /**
   * Post type for templates
   */
  const POST_TYPE = 'sc_theme_builder';

  /**
   * Meta key for template type
   */
  const META_TYPE = '_sc_theme_builder_type';

  /**
   * Meta key for template conditions
   */
  const META_CONDITIONS = '_sc_theme_builder_conditions';

  /**
   * Singleton instance
   */
  private static $instance = null;

  /**
   * Get singleton instance
   */
  public static function get_instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor
   */
  private function __construct() {
    $this->init_hooks();
  }

  /**
   * Initialize all hooks
   */
  private function init_hooks() {
    // Core initialization
    add_action('init', [$this, 'register_post_type']);
    add_action('admin_menu', [$this, 'add_admin_menu']);

    // Admin UI
    add_filter('views_edit-' . self::POST_TYPE, [$this, 'render_template_tabs']);
    add_filter('parse_query', [$this, 'filter_templates_by_type']);
    add_action('manage_' . self::POST_TYPE . '_posts_columns', [$this, 'add_custom_columns']);
    add_action('manage_' . self::POST_TYPE . '_posts_custom_column', [$this, 'render_custom_columns'], 10, 2);
    add_action('admin_footer', [$this, 'render_edit_popup']);
    add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);

    // AJAX handlers
    add_action('wp_ajax_sc_save_template', [$this, 'ajax_save_template']);
    add_action('wp_ajax_sc_get_template', [$this, 'ajax_get_template']);
    add_action('wp_ajax_sc_search_posts', [$this, 'ajax_search_posts']);
    add_action('wp_ajax_sc_search_taxonomies', [$this, 'ajax_search_taxonomies']);
    add_action('wp_ajax_sc_get_post_title', [$this, 'ajax_get_post_title']);
    add_action('wp_ajax_sc_get_term_name', [$this, 'ajax_get_term_name']);

    // Frontend rendering
    add_filter('template_include', [$this, 'load_template'], 20);
    add_filter('body_class', [$this, 'add_body_classes']);

    // Templates are not public pages: hide them from visitors, sitemaps and REST
    add_action('template_redirect', [$this, 'block_public_template_view'], 1);
    add_filter('wp_sitemaps_post_types', [$this, 'exclude_from_sitemap']);
    add_filter('wpseo_sitemap_exclude_post_type', [$this, 'exclude_from_yoast_sitemap'], 10, 2);
    add_filter('rest_pre_dispatch', [$this, 'restrict_rest_access'], 10, 3);

    // Header & Footer overrides
    add_action('get_header', [$this, 'override_header']);
    add_action('get_footer', [$this, 'override_footer']);
    add_action('sc_header_content', [$this, 'render_header']);
    add_action('sc_footer_content', [$this, 'render_footer']);

    // Archive & Single content
    add_action('sc_archive_content', [$this, 'render_archive']);
    add_action('sc_single_content', [$this, 'render_single']);

    // Shortcode
    add_shortcode('sitecraft_block', [$this, 'render_block_shortcode']);
  }

  /**
   * ============================================================
   * POST TYPE REGISTRATION
   * ============================================================
   */

  /**
   * Register custom post type for templates
   */
  public function register_post_type() {
    $labels = [
      'name'               => esc_html_x('Theme Builder', 'post type general name', 'sitecraft'),
      'singular_name'      => esc_html_x('Template', 'post type singular name', 'sitecraft'),
      'menu_name'          => esc_html__('Theme Builder', 'sitecraft'),
      'name_admin_bar'     => esc_html__('Theme Builder', 'sitecraft'),
      'all_items'          => esc_html__('Templates', 'sitecraft'),
      'add_new_item'       => esc_html__('Add New Template', 'sitecraft'),
      'add_new'            => esc_html__('Add New', 'sitecraft'),
      'new_item'           => esc_html__('New Template', 'sitecraft'),
      'edit_item'          => esc_html__('Edit Template', 'sitecraft'),
      'update_item'        => esc_html__('Update Template', 'sitecraft'),
      'view_item'          => esc_html__('View Template', 'sitecraft'),
      'search_items'       => esc_html__('Search Templates', 'sitecraft'),
      'not_found'          => esc_html__('No templates found', 'sitecraft'),
      'not_found_in_trash' => esc_html__('No templates found in trash', 'sitecraft'),
    ];

    $args = [
      'labels'              => $labels,
      'public'              => true,
      'publicly_queryable'  => true,
      'show_ui'             => true,
      'show_in_menu'        => false,
      'show_in_admin_bar'   => false,
      'show_in_nav_menus'   => false,
      'show_in_rest'        => true,
      'rest_base'           => self::POST_TYPE,
      'supports'            => ['title', 'elementor'],
      'hierarchical'        => false,
      'has_archive'         => false,
      'rewrite'             => false,
      'query_var'           => false,
      'exclude_from_search' => true,
      'can_export'          => true,
      'capability_type'     => 'post',
      'capabilities'        => [
        'edit_post'          => 'edit_theme_options',
        'read_post'          => 'edit_theme_options',
        'delete_post'        => 'edit_theme_options',
        'edit_posts'         => 'edit_theme_options',
        'edit_others_posts'  => 'edit_theme_options',
        'delete_posts'       => 'edit_theme_options',
        'publish_posts'      => 'edit_theme_options',
        'read_private_posts' => 'edit_theme_options',
      ],
    ];

    register_post_type(self::POST_TYPE, $args);
  }


  /**
   * Add admin menu under SiteCraft
   */
  public function add_admin_menu() {
    if (!\SiteCraft\sitecraft_is_advanced_enabled('enable_theme_builder')) {
      return;
    }

    add_submenu_page(
      'sitecraft',
      esc_html__('Theme Builder', 'sitecraft'),
      esc_html__('Theme Builder', 'sitecraft'),
      'edit_theme_options',
      'edit.php?post_type=' . self::POST_TYPE
    );
  }

  /**
   * ============================================================
   * TEMPLATE TYPE DEFINITIONS
   * ============================================================
   */

  /**
   * Get available template types
   */
  public static function get_template_types() {
    $types = [
      'header'  => [
        'label'    => esc_html__('Header', 'sitecraft'),
        'priority' => 10,
      ],
      'footer'  => [
        'label'    => esc_html__('Footer', 'sitecraft'),
        'priority' => 20,
      ],
      'archive' => [
        'label'    => esc_html__('Archive / 404 / Search', 'sitecraft'),
        'priority' => 30,
      ],
      'single'  => [
        'label'    => esc_html__('Single Post', 'sitecraft'),
        'priority' => 40,
      ],
      'block'   => [
        'label'    => esc_html__('Block', 'sitecraft'),
        'priority' => 50,
      ],
    ];

    return apply_filters('sitecraft_template_types', $types);
  }

  /**
   * Get condition location options for header/footer
   */
  public static function get_condition_locations_hf() {
    $post_types = get_post_types(['public' => true], 'objects');

    $locations = [
      'basic' => [
        'label' => esc_html__('Basic', 'sitecraft'),
        'value' => [
          'global'    => esc_html__('Entire Website', 'sitecraft'),
          'singulars' => esc_html__('All Singulars', 'sitecraft'),
          'archives'  => esc_html__('All Archives', 'sitecraft'),
        ],
      ],
      'special' => [
        'label' => esc_html__('Special Pages', 'sitecraft'),
        'value' => [
          '404'    => esc_html__('404 Page', 'sitecraft'),
          'search' => esc_html__('Search Page', 'sitecraft'),
          'blog'   => esc_html__('Blog Page', 'sitecraft'),
          'front'  => esc_html__('Front Page', 'sitecraft'),
          'date'   => esc_html__('Date Archive', 'sitecraft'),
          'author' => esc_html__('Author Archive', 'sitecraft'),
        ],
      ],
    ];

    // Add WooCommerce shop if active
    if (class_exists('WooCommerce')) {
      $locations['special']['value']['product_archive'] = esc_html__('Shop Page', 'sitecraft');
    }

    // Add custom post types
    foreach ($post_types as $post_type) {
      if ($post_type->name === 'page') {
        $locations['pages'] = [
          'label' => esc_html__('Pages', 'sitecraft'),
          'value' => [
            'all_page' => esc_html__('All Pages', 'sitecraft'),
          ],
        ];
      } elseif (!in_array($post_type->name, [self::POST_TYPE, 'attachment'])) {
        $locations[$post_type->name] = [
          'label' => $post_type->label,
          'value' => [
            /* translators: %s: post type name */
            $post_type->name . '_archive'  => sprintf(esc_html__('%s Archive', 'sitecraft'), $post_type->label),
            /* translators: %s: post type name */
            $post_type->name . '_singular' => sprintf(esc_html__('%s Singular', 'sitecraft'), $post_type->label),
          ],
        ];
      }
    }

    // Add specific targeting
    $locations['specific'] = [
      'label' => esc_html__('Specific Targeting', 'sitecraft'),
      'value' => [
        'specific_posts' => esc_html__('Specific Pages / Posts', 'sitecraft'),
        'specific_terms' => esc_html__('Specific Taxonomies', 'sitecraft'),
      ],
    ];

    return apply_filters('sitecraft_condition_locations_hf', $locations);
  }

  /**
   * Get condition location options for archive
   */
  public static function get_condition_locations_archive() {
    $post_types = get_post_types(['public' => true], 'objects');

    $locations = [
      'basic' => [
        'label' => esc_html__('Basic', 'sitecraft'),
        'value' => [
          'archives' => esc_html__('All Archives', 'sitecraft'),
        ],
      ],
      'special' => [
        'label' => esc_html__('Special Pages', 'sitecraft'),
        'value' => [
          '404'    => esc_html__('404 Page', 'sitecraft'),
          'search' => esc_html__('Search Page', 'sitecraft'),
          'blog'   => esc_html__('Blog Page', 'sitecraft'),
          'date'   => esc_html__('Date Archive', 'sitecraft'),
          'author' => esc_html__('Author Archive', 'sitecraft'),
        ],
      ],
    ];

    // Add custom post type archives
    foreach ($post_types as $post_type) {
      if (!in_array($post_type->name, [self::POST_TYPE, 'page', 'post', 'attachment'])) {
        $locations[$post_type->name] = [
          'label' => $post_type->label,
          'value' => [
            /* translators: %s: post type name */
            $post_type->name . '_archive' => sprintf(esc_html__('%s Archive', 'sitecraft'), $post_type->label),
          ],
        ];
      }
    }

    // Add specific targeting
    $locations['specific'] = [
      'label' => esc_html__('Specific Targeting', 'sitecraft'),
      'value' => [
        'specific_terms' => esc_html__('Specific Taxonomies', 'sitecraft'),
      ],
    ];

    return apply_filters('sitecraft_condition_locations_archive', $locations);
  }

  /**
   * Get condition location options for single
   */
  public static function get_condition_locations_single() {
    $post_types = get_post_types(['public' => true], 'objects');

    $locations = [
      'basic' => [
        'label' => esc_html__('Basic', 'sitecraft'),
        'value' => [
          'singulars' => esc_html__('All Singulars', 'sitecraft'),
        ],
      ],
    ];

    // Add custom post type singles
    foreach ($post_types as $post_type) {
      if (!in_array($post_type->name, [self::POST_TYPE, 'attachment'])) {
        $locations[$post_type->name] = [
          'label' => $post_type->label,
          'value' => [
            /* translators: %s: post type name */
            $post_type->name . '_singular' => sprintf(esc_html__('%s Singular', 'sitecraft'), $post_type->label),
          ],
        ];
      }
    }

    return apply_filters('sitecraft_condition_locations_single', $locations);
  }

  /**
   * ============================================================
   * ADMIN UI METHODS
   * ============================================================
   */

  /**
   * Render template type tabs
   */
  public function render_template_tabs($views) {
    $current_type = isset($_GET['template_type']) ? sanitize_key($_GET['template_type']) : '';
?>
    <div class="nav-tab-wrapper sc-template-tabs">
      <a class="nav-tab <?php echo empty($current_type) ? 'nav-tab-active' : ''; ?>"
        href="edit.php?post_type=<?php echo esc_attr(self::POST_TYPE); ?>">
        <?php esc_html_e('All', 'sitecraft'); ?>
      </a>
      <?php foreach (self::get_template_types() as $key => $type) : ?>
        <a class="nav-tab <?php echo $current_type === $key ? 'nav-tab-active' : ''; ?>"
          href="edit.php?post_type=<?php echo esc_attr(self::POST_TYPE); ?>&template_type=<?php echo esc_attr($key); ?>">
          <?php echo esc_html($type['label']); ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php
    return $views;
  }

  /**
   * Filter templates by type in admin list
   */
  public function filter_templates_by_type($query) {
    if (!is_admin() || !$query->is_main_query() || self::POST_TYPE !== $query->get('post_type')) {
      return;
    }

    $template_type = isset($_GET['template_type']) ? sanitize_key($_GET['template_type']) : '';

    if (!empty($template_type) && $template_type !== 'all') {
      $query->set('meta_key', self::META_TYPE);
      $query->set('meta_value', $template_type);
      $query->set('meta_compare', '=');
    }
  }

  /**
   * Add custom columns to template list table
   */
  public function add_custom_columns($columns) {
    $date_column = $columns['date'];
    unset($columns['date']);

    $columns['type']   = esc_html__('Type', 'sitecraft');
    $columns['status'] = esc_html__('Display Rules', 'sitecraft');
    $columns['date']   = $date_column;

    return $columns;
  }

  /**
   * Render custom column content
   */
  public function render_custom_columns($column_name, $post_id) {
    $template_type = get_post_meta($post_id, self::META_TYPE, true);
    $types = self::get_template_types();

    if ($column_name === 'type') {
      echo isset($types[$template_type]) ? esc_html($types[$template_type]['label']) : '-';
    }

    if ($column_name === 'status') {
      if ($template_type === 'block') {
        $this->render_block_column_content($post_id);
      } else {
        $this->render_conditions_summary($post_id);
      }
    }
  }

  /**
   * Render block template column content
   */
  private function render_block_column_content($post_id) {
    echo '<div class="post-status">';
    echo '<strong>' . esc_html__('Shortcode:', 'sitecraft') . '</strong> ';
    echo '<code class="sc-shortcode-copy" data-shortcode=\'[sitecraft_block id="' . esc_attr($post_id) . '"]\' title="' . esc_attr__('Click to copy shortcode', 'sitecraft') . '">';
    echo '[sitecraft_block id="' . esc_attr($post_id) . '"]';
    echo '</code>';
    echo '<span class="sc-copy-feedback"></span>';
    echo '</div>';
  }

  /**
   * Render conditions summary for admin column
   */
  private function render_conditions_summary($post_id) {
    $conditions_json = get_post_meta($post_id, self::META_CONDITIONS, true);
    $conditions = !empty($conditions_json) ? json_decode($conditions_json, true) : [];

    if (empty($conditions)) {
      echo '<em class="sc-no-rules">' . esc_html__('No display rules set', 'sitecraft') . '</em>';
      return;
    }

    $includes = [];
    $excludes = [];

    foreach ($conditions as $condition) {
      $type = isset($condition['type']) ? $condition['type'] : 'include';
      if ($type === 'exclude') {
        $excludes[] = $condition;
      } else {
        $includes[] = $condition;
      }
    }

    if (!empty($includes)) {
      echo '<div class="sc-conditions-summary">';
      echo '<strong>' . esc_html__('Display:', 'sitecraft') . '</strong> ';
      $this->render_condition_labels($includes);
      echo '</div>';
    }

    if (!empty($excludes)) {
      echo '<div class="sc-conditions-summary">';
      echo '<strong>' . esc_html__('Exclude:', 'sitecraft') . '</strong> ';
      $this->render_condition_labels($excludes);
      echo '</div>';
    }
  }

  /**
   * Render condition labels for summary
   */
  private function render_condition_labels($conditions) {
    $labels = [];
    foreach ($conditions as $condition) {
      $label = $this->get_condition_label($condition);
      if ($label) {
        $labels[] = $label;
      }
    }
    echo wp_kses_post(implode(', ', $labels));
  }

  /**
   * Get human-readable condition label
   */
  private function get_condition_label($condition) {
    $location = isset($condition['location']) ? $condition['location'] : '';
    $specific_ids = isset($condition['specific_ids']) ? $condition['specific_ids'] : [];

    // Handle specific posts
    if ($location === 'specific_posts' && !empty($specific_ids)) {
      $titles = [];
      foreach ($specific_ids as $post_id) {
        $post = get_post($post_id);
        if ($post) {
          $titles[] = $post->post_title;
        }
      }
      return implode(', ', array_slice($titles, 0, 3)) . (count($titles) > 3 ? ' <span class="sc-more-count">(+' . (count($titles) - 3) . ' more)</span>' : '');
    }

    // Handle specific terms
    if ($location === 'specific_terms' && !empty($specific_ids)) {
      $names = [];
      foreach ($specific_ids as $term_key) {
        $parts = explode('|', $term_key);
        if (count($parts) === 2) {
          $term = get_term($parts[1], $parts[0]);
          if ($term && !is_wp_error($term)) {
            $names[] = $term->name;
          }
        }
      }
      return implode(', ', array_slice($names, 0, 3)) . (count($names) > 3 ? ' <span class="sc-more-count">(+' . (count($names) - 3) . ' more)</span>' : '');
    }

    // Handle general locations
    $labels = [
      'global'           => esc_html__('Entire Site', 'sitecraft'),
      'singulars'        => esc_html__('All Singulars', 'sitecraft'),
      'archives'         => esc_html__('All Archives', 'sitecraft'),
      'all_page'         => esc_html__('All Pages', 'sitecraft'),
      '404'              => esc_html__('404 Page', 'sitecraft'),
      'search'           => esc_html__('Search Page', 'sitecraft'),
      'blog'             => esc_html__('Blog Page', 'sitecraft'),
      'front'            => esc_html__('Front Page', 'sitecraft'),
      'date'             => esc_html__('Date Archive', 'sitecraft'),
      'author'           => esc_html__('Author Archive', 'sitecraft'),
      'product_archive'  => esc_html__('Shop Page', 'sitecraft'),
    ];

    if (isset($labels[$location])) {
      return $labels[$location];
    }

    // Handle custom post type locations
    $parts = explode('_', $location);
    $type = array_pop($parts);
    $post_type = implode('_', $parts);

    $post_type_obj = get_post_type_object($post_type);
    if ($post_type_obj) {
      return $type === 'archive'
        /* translators: %s: post type name */
        ? sprintf(esc_html__('%s Archive', 'sitecraft'), $post_type_obj->label)
        /* translators: %s: post type name */
        : sprintf(esc_html__('%s Singular', 'sitecraft'), $post_type_obj->label);
    }

    return str_replace(['_', '-'], ' ', ucfirst($location));
  }

  /**
   * ============================================================
   * FRONTEND RENDERING METHODS
   * ============================================================
   */

  /**
   * Load custom template file
   */
  public function load_template($template) {
    if (is_embed() || $this->is_elementor_preview()) {
      return $template;
    }

    $default_file = $this->get_default_template_file();

    if ($default_file) {
      $template = SITECRAFT_PATH . 'includes/Builder/templates/' . $default_file;
    }

    return $template;
  }

  /**
   * Whether the Elementor editor is previewing the current page. Its own
   * template must load then, or the editor cannot find the content area.
   */
  private function is_elementor_preview() {
    return class_exists('\Elementor\Plugin')
      && ElementorPlugin::instance()->preview->is_preview_mode();
  }

  /**
   * Whether the Theme Builder is switched on in settings
   */
  private function is_enabled() {
    return (bool) \SiteCraft\sitecraft_is_advanced_enabled('enable_theme_builder');
  }

  /**
   * Show a 404 to visitors who open a template by its own URL
   */
  public function block_public_template_view() {
    if (!is_singular(self::POST_TYPE) || current_user_can('edit_theme_options')) {
      return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
  }

  /**
   * Keep templates out of the WordPress sitemap
   */
  public function exclude_from_sitemap($post_types) {
    unset($post_types[self::POST_TYPE]);
    return $post_types;
  }

  /**
   * Keep templates out of the Yoast sitemap
   */
  public function exclude_from_yoast_sitemap($excluded, $post_type) {
    return self::POST_TYPE === $post_type ? true : $excluded;
  }

  /**
   * Only theme editors may read templates over the REST API
   */
  public function restrict_rest_access($result, $server, $request) {
    $route = '/wp/v2/' . self::POST_TYPE;

    if (0 !== strpos($request->get_route(), $route) || current_user_can('edit_theme_options')) {
      return $result;
    }

    return new \WP_Error(
      'sitecraft_rest_forbidden',
      esc_html__('Sorry, you are not allowed to view templates.', 'sitecraft'),
      ['status' => rest_authorization_required_code()]
    );
  }

  /**
   * Get default template file name based on current page
   */
  private function get_default_template_file() {
    if (is_singular() && $this->has_active_template('single')) {
      return 'single.php';
    }

    if ((is_archive() || is_home() || is_search() || is_404()) && $this->has_active_template('archive')) {
      return 'archive.php';
    }

    return false;
  }

  /**
   * Check if template type is active
   */
  public function has_active_template($type) {
    $template_id = $this->get_active_template_id($type);
    return $template_id ? $template_id : false;
  }

  /**
   * Get active template ID based on conditions
   */
  public function get_active_template_id($type) {
    if (!$this->is_enabled()) {
      return false;
    }

    // Newest first, so the newest template wins a tie.
    $templates = get_posts([
      'post_type'      => self::POST_TYPE,
      'fields'         => 'ids',
      'posts_per_page' => -1,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'meta_query'     => [
        [
          'key'   => self::META_TYPE,
          'value' => $type,
        ],
      ],
    ]);

    $best_id    = false;
    $best_score = 0;

    foreach ($templates as $template_id) {
      $conditions_json = get_post_meta($template_id, self::META_CONDITIONS, true);
      if (empty($conditions_json)) {
        continue;
      }

      $score = $this->get_conditions_score(json_decode($conditions_json, true));
      if ($score > $best_score) {
        $best_id    = $template_id;
        $best_score = $score;
      }
    }

    return $best_id;
  }

  /**
   * Score how specifically the conditions match the current page.
   * 0 means they do not match; a higher number beats a lower one.
   */
  private function get_conditions_score($conditions) {
    if (!is_array($conditions)) {
      return 0;
    }

    // Check exclusions first
    foreach ($conditions as $condition) {
      if (isset($condition['type']) && $condition['type'] === 'exclude') {
        if ($this->check_condition_match($condition)) {
          return 0;
        }
      }
    }

    // Keep the most specific matching inclusion
    $score = 0;
    foreach ($conditions as $condition) {
      if (!isset($condition['type']) || $condition['type'] === 'include') {
        if ($this->check_condition_match($condition)) {
          $location = isset($condition['location']) ? $condition['location'] : '';
          $score = max($score, $this->get_location_score($location));
        }
      }
    }

    return $score;
  }

  /**
   * Specificity of a condition location
   */
  private function get_location_score($location) {
    switch ($location) {
      case 'specific_posts':
        return 100;
      case 'specific_terms':
        return 90;
      case '404':
      case 'search':
      case 'front':
      case 'blog':
      case 'date':
      case 'author':
      case 'product_archive':
        return 80;
      case 'singulars':
      case 'archives':
        return 40;
      case 'global':
        return 10;
      default:
        // All pages, or one post type's archive or single.
        return 60;
    }
  }

  /**
   * Check if a single condition matches
   */
  private function check_condition_match($condition) {
    $location = isset($condition['location']) ? $condition['location'] : '';
    $specific_ids = isset($condition['specific_ids']) ? $condition['specific_ids'] : [];

    // Global condition
    if ($location === 'global') {
      return !is_singular(self::POST_TYPE);
    }

    // Specific posts/pages
    if ($location === 'specific_posts' && !empty($specific_ids) && is_singular()) {
      return in_array(get_the_ID(), array_map('intval', $specific_ids));
    }

    // Specific taxonomies
    if ($location === 'specific_terms' && !empty($specific_ids) && (is_tax() || is_category() || is_tag())) {
      $queried_object = get_queried_object();
      if (isset($queried_object->term_id, $queried_object->taxonomy)) {
        $current_key = $queried_object->taxonomy . '|' . $queried_object->term_id;
        return in_array($current_key, $specific_ids);
      }
    }

    // Special pages
    $special_pages = [
      '404'    => 'is_404',
      'search' => 'is_search',
      'front'  => 'is_front_page',
      'blog'   => 'is_home',
      'date'   => 'is_date',
      'author' => 'is_author',
    ];

    if (isset($special_pages[$location]) && $special_pages[$location]()) {
      return true;
    }

    // WooCommerce shop
    if ($location === 'product_archive' && function_exists('is_shop') && is_shop()) {
      return true;
    }

    // Archives
    if (is_archive()) {
      if ($location === 'archives') {
        return true;
      }

      foreach ($this->get_archive_post_types() as $post_type) {
        if ($location === $post_type . '_archive') {
          return true;
        }
      }
    }

    // Singulars
    if (is_singular()) {
      if ($location === 'singulars') {
        return get_post_type() !== self::POST_TYPE;
      }

      if ($location === 'all_page' && get_post_type() === 'page') {
        return true;
      }

      $custom_single = get_post_type() . '_singular';
      if ($location === $custom_single) {
        return true;
      }
    }

    return false;
  }

  /**
   * Post types the current archive belongs to, also when it has no posts yet.
   *
   * @return string[]
   */
  private function get_archive_post_types() {
    if (is_post_type_archive()) {
      return array_filter((array) get_query_var('post_type'));
    }

    $post_type = get_post_type();

    if ($post_type) {
      return [$post_type];
    }

    if (is_category() || is_tag() || is_tax()) {
      $term     = get_queried_object();
      $taxonomy = isset($term->taxonomy) ? get_taxonomy($term->taxonomy) : false;

      return $taxonomy ? (array) $taxonomy->object_type : [];
    }

    return [];
  }

  /**
   * Render Elementor template content
   */
  public static function render_template_content($template_id) {
    if (!class_exists('\Elementor\Plugin')) {
      return '';
    }

    try {
      $document = ElementorPlugin::instance()->documents->get($template_id);

      if ($document && $document->is_built_with_elementor()) {
        return ElementorPlugin::instance()->frontend->get_builder_content_for_display($template_id, true);
      }

      // Fallback for non-Elementor content
      $content = get_post_field('post_content', $template_id);
      $content = apply_filters('the_content', $content);
      return str_replace(']]>', ']]&gt;', $content);
    } catch (\Exception $e) {
      return '';
    }
  }

  /**
   * ============================================================
   * HEADER & FOOTER METHODS
   * ============================================================
   */

  /**
   * Override theme header
   */
  public function override_header($name) {
    if (!$this->has_active_template('header')) {
      return;
    }

    require_once SITECRAFT_PATH . 'includes/Builder/templates/header.php';

    remove_all_actions('wp_head');
    ob_start();
    locate_template(['header.php'], true);
    ob_get_clean();
  }

  /**
   * Override theme footer
   */
  public function override_footer($name) {
    if (!$this->has_active_template('footer')) {
      return;
    }

    require_once SITECRAFT_PATH . 'includes/Builder/templates/footer.php';

    remove_all_actions('wp_footer');
    ob_start();
    locate_template(['footer.php'], true);
    ob_get_clean();
  }

  /**
   * Render header template
   */
  public function render_header() {
    $template_id = $this->get_active_template_id('header');
    if ($template_id) {
      // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML rendered by Elementor.
      echo self::render_template_content($template_id);
    }
  }

  /**
   * Render footer template
   */
  public function render_footer() {
    $template_id = $this->get_active_template_id('footer');
    if ($template_id) {
      // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML rendered by Elementor.
      echo self::render_template_content($template_id);
    }
  }

  /**
   * Render archive template
   */
  public function render_archive() {
    $template_id = $this->get_active_template_id('archive');
    if ($template_id) {
      // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML rendered by Elementor.
      echo self::render_template_content($template_id);
    }
  }

  /**
   * Render single template
   */
  public function render_single() {
    $template_id = $this->get_active_template_id('single');
    if ($template_id) {
      // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML rendered by Elementor.
      echo self::render_template_content($template_id);
    }
  }

  /**
   * Add body classes for Elementor templates
   */
  public function add_body_classes($classes) {
    $types = ['single', 'archive'];

    foreach ($types as $type) {
      $template_id = $this->has_active_template($type);
      if ($template_id) {
        $classes[] = 'elementor-page-' . $template_id;
      }
    }

    return $classes;
  }

  /**
   * ============================================================
   * BLOCK SHORTCODE
   * ============================================================
   */

  /**
   * Render block shortcode
   */
  public function render_block_shortcode($atts) {
    $atts = shortcode_atts(['id' => ''], $atts, 'sitecraft_block');
    $block_id = intval($atts['id']);

    if (!$block_id || !$this->is_enabled()) {
      return '';
    }

    $post = get_post($block_id);
    if (!$post || $post->post_type !== self::POST_TYPE || 'publish' !== $post->post_status || post_password_required($post)) {
      return '';
    }

    $template_type = get_post_meta($block_id, self::META_TYPE, true);
    if ($template_type !== 'block') {
      return '';
    }

    // Check display conditions for block
    $conditions_json = get_post_meta($block_id, self::META_CONDITIONS, true);
    if (!empty($conditions_json)) {
      $conditions = json_decode($conditions_json, true);
      if (!$this->get_conditions_score($conditions)) {
        return '';
      }
    }

    return self::render_template_content($block_id);
  }

  /**
   * ============================================================
   * ADMIN ASSETS
   * ============================================================
   */

  /**
   * Enqueue admin assets
   */
  public function enqueue_admin_assets($hook) {
    global $post_type;

    if ($post_type !== self::POST_TYPE) {
      return;
    }

    // CSS
    wp_enqueue_style('sc-select2', SITECRAFT_ASSETS_URL . 'lib/select2/select2.min.css', [], '4.1.0');
    wp_enqueue_style('sc-theme-builder', SITECRAFT_ASSETS_URL . 'css/admin/theme-builder.min.css', [], SITECRAFT_VERSION);

    // JS
    wp_enqueue_script('sc-select2', SITECRAFT_ASSETS_URL . 'lib/select2/select2.min.js', ['jquery'], '4.1.0', true);
    wp_enqueue_script('sc-theme-builder', SITECRAFT_ASSETS_URL . 'js/admin/theme-builder.min.js', ['jquery', 'wp-util'], SITECRAFT_VERSION, true);

    // Localize script
    wp_localize_script('sc-theme-builder', 'SiteCraftBuilderData', [
      'ajaxurl'         => admin_url('admin-ajax.php'),
      'nonce'           => wp_create_nonce('sc_builder_nonce'),
      'adminURL'        => admin_url(),
      'locations_hf'    => self::get_condition_locations_hf(),
      'locations_archive' => self::get_condition_locations_archive(),
      'locations_single' => self::get_condition_locations_single(),
      'template_types'  => self::get_template_types(),
      'labels'          => [
        'title'       => esc_html__('Template Name', 'sitecraft'),
        'type'        => esc_html__('Template Type', 'sitecraft'),
        'shortcode'   => esc_html__('Shortcode', 'sitecraft'),
        'display'     => esc_html__('Display Rules', 'sitecraft'),
        'exclude'     => esc_html__('Exclusion Rules', 'sitecraft'),
        'save'        => esc_html__('Save Settings', 'sitecraft'),
        'saving'      => esc_html__('Saving...', 'sitecraft'),
        'saved'       => esc_html__('Saved!', 'sitecraft'),
        'edit_elementor' => esc_html__('Edit with Elementor', 'sitecraft'),
      ],
    ]);
  }

  /**
   * ============================================================
   * AJAX HANDLERS
   * ============================================================
   */

  /**
   * AJAX: Save template
   */
  public function ajax_save_template() {
    $this->verify_ajax_request();

    $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
    $template_id = isset($_POST['template_id']) ? intval($_POST['template_id']) : 0;
    $template_type = isset($_POST['template_type']) ? sanitize_key($_POST['template_type']) : '';
    $conditions = isset($_POST['conditions']) ? json_decode(stripslashes($_POST['conditions']), true) : [];

    if (empty($title) || empty($template_type)) {
      wp_send_json_error(['message' => esc_html__('Missing required fields', 'sitecraft')]);
    }

    $data = [
      'title'      => $title,
      'type'       => $template_type,
      'conditions' => $conditions,
    ];

    if ($template_id) {
      $this->update_template($template_id, $data);
    } else {
      $this->create_template($data);
    }
  }

  /**
   * Create new template
   */
  private function create_template($data) {
    $post_id = wp_insert_post([
      'post_type'   => self::POST_TYPE,
      'post_status' => 'publish',
      'post_title'  => $data['title'],
    ]);

    if (!$post_id) {
      wp_send_json_error(['message' => esc_html__('Failed to create template', 'sitecraft')]);
    }

    update_post_meta($post_id, self::META_TYPE, $data['type']);

    // Save conditions if they exist
    if (!empty($data['conditions'])) {
      update_post_meta($post_id, self::META_CONDITIONS, json_encode($data['conditions']));
    }

    update_post_meta($post_id, '_elementor_edit_mode', 'builder');
    update_post_meta($post_id, '_wp_page_template', 'elementor_canvas');

    wp_send_json_success([
      'message' => esc_html__('Template created successfully', 'sitecraft'),
      'id'      => $post_id,
    ]);
  }

  /**
   * Update existing template
   */
  private function update_template($post_id, $data) {
    wp_update_post([
      'ID'         => $post_id,
      'post_title' => $data['title'],
    ]);

    update_post_meta($post_id, self::META_TYPE, $data['type']);

    if (!empty($data['conditions'])) {
      update_post_meta($post_id, self::META_CONDITIONS, json_encode($data['conditions']));
    } else {
      delete_post_meta($post_id, self::META_CONDITIONS);
    }

    wp_send_json_success([
      'message' => esc_html__('Template updated successfully', 'sitecraft'),
      'id'      => $post_id,
    ]);
  }

  /**
   * AJAX: Get template data
   */
  public function ajax_get_template() {
    $this->verify_ajax_request();

    $template_id = isset($_POST['template_id']) ? intval($_POST['template_id']) : 0;

    if (!$template_id) {
      wp_send_json_error(['message' => esc_html__('Invalid template ID', 'sitecraft')]);
    }

    $post = get_post($template_id);
    if (!$post) {
      wp_send_json_error(['message' => esc_html__('Template not found', 'sitecraft')]);
    }

    $conditions_json = get_post_meta($template_id, self::META_CONDITIONS, true);
    $conditions = !empty($conditions_json) ? json_decode($conditions_json, true) : [];

    // Process conditions to get readable names for specific IDs
    if (!empty($conditions)) {
      foreach ($conditions as &$condition) {
        if (isset($condition['specific_ids']) && !empty($condition['specific_ids'])) {
          if (isset($condition['location']) && $condition['location'] === 'specific_terms') {
            $processed_ids = array();
            foreach ($condition['specific_ids'] as $taxonomy_key) {
              $parts = explode('|', $taxonomy_key);
              if (count($parts) === 2) {
                $taxonomy = $parts[0];
                $term_id = intval($parts[1]);
                $term = get_term($term_id, $taxonomy);
                if ($term && !is_wp_error($term)) {
                  $taxonomy_obj = get_taxonomy($taxonomy);
                  $processed_ids[$taxonomy_key] = $term->name . ' (' . $taxonomy_obj->label . ')';
                } else {
                  $processed_ids[$taxonomy_key] = $taxonomy_key;
                }
              }
            }
            $condition['specific_ids_data'] = $processed_ids;
          } else if (isset($condition['location']) && $condition['location'] === 'specific_posts') {
            $processed_ids = array();
            foreach ($condition['specific_ids'] as $post_id) {
              $post = get_post($post_id);
              if ($post) {
                $processed_ids[$post_id] = $post->post_title;
              } else {
                $processed_ids[$post_id] = 'Post #' . $post_id;
              }
            }
            $condition['specific_ids_data'] = $processed_ids;
          }
        }
      }
    }

    wp_send_json_success([
      'title'      => $post->post_title,
      'type'       => get_post_meta($template_id, self::META_TYPE, true),
      'conditions' => $conditions,
    ]);
  }

  /**
   * AJAX: Search posts for condition selection
   */
  public function ajax_search_posts() {
    $this->verify_ajax_request();

    $search = isset($_POST['q']) ? sanitize_text_field(wp_unslash($_POST['q'])) : '';
    $results = [];

    $post_types = get_post_types(['public' => true], 'objects');
    unset($post_types[self::POST_TYPE]);

    foreach ($post_types as $post_type) {
      $posts = get_posts([
        's'              => $search,
        'post_type'      => $post_type->name,
        'posts_per_page' => 10,
      ]);

      if (!empty($posts)) {
        $items = [];
        foreach ($posts as $post) {
          $items[] = [
            'id'   => $post->ID,
            'text' => $post->post_title,
          ];
        }
        $results[] = [
          'text'     => $post_type->label,
          'children' => $items,
        ];
      }
    }

    wp_send_json($results);
  }

  /**
   * AJAX: Search taxonomies for condition selection
   */
  public function ajax_search_taxonomies() {
    $this->verify_ajax_request();

    $search = isset($_POST['q']) ? sanitize_text_field(wp_unslash($_POST['q'])) : '';
    $results = [];

    $taxonomies = get_taxonomies(['public' => true], 'objects');
    unset($taxonomies['post_format'], $taxonomies['nav_menu']);

    foreach ($taxonomies as $taxonomy) {
      $terms = get_terms([
        'taxonomy'   => $taxonomy->name,
        'search'     => $search,
        'hide_empty' => false,
        'number'     => 10,
      ]);

      if (!empty($terms) && !is_wp_error($terms)) {
        $items = [];
        foreach ($terms as $term) {
          $items[] = [
            'id'   => $taxonomy->name . '|' . $term->term_id,
            'text' => $term->name,
          ];
        }
        $results[] = [
          'text'     => $taxonomy->label,
          'children' => $items,
        ];
      }
    }

    wp_send_json($results);
  }

  /**
   * AJAX: Get post title by ID
   */
  public function ajax_get_post_title() {
    $this->verify_ajax_request();

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $post = get_post($post_id);

    if ($post) {
      wp_send_json_success(['title' => $post->post_title]);
    }

    wp_send_json_error(['message' => esc_html__('Post not found', 'sitecraft')]);
  }

  /**
   * AJAX: Get term name by taxonomy and term ID
   */
  public function ajax_get_term_name() {
    $this->verify_ajax_request();

    $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
    $term_id = isset($_POST['term_id']) ? intval($_POST['term_id']) : 0;

    $term = get_term($term_id, $taxonomy);

    if ($term && !is_wp_error($term)) {
      wp_send_json_success(['name' => $term->name]);
    }

    wp_send_json_error(['message' => esc_html__('Term not found', 'sitecraft')]);
  }

  /**
   * Verify AJAX request security
   */
  private function verify_ajax_request() {
    if (!current_user_can('edit_theme_options')) {
      wp_send_json_error(['message' => esc_html__('Unauthorized', 'sitecraft')]);
    }

    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'sc_builder_nonce')) {
      wp_send_json_error(['message' => esc_html__('Security check failed', 'sitecraft')]);
    }
  }

  /**
   * Render edit popup template
   */
  public function render_edit_popup() {
    global $post_type;

    if ($post_type !== self::POST_TYPE) {
      return;
    }
  ?>
    <script type="text/template" id="tmpl-sc-builder-popup">
      <div class="sc-builder-popup-area">
        <div class="sc-builder-popup-overlay"></div>
                <div class="sc-builder-popup">
                    <div class="sc-builder-popup-header">
                        <h3 class="sc-builder-popup-title"><?php esc_html_e('Template Settings', 'sitecraft'); ?></h3>
                        
                        <button class="sc-builder-popup-close">
                           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                          class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                          </svg>
                        </button>
                    </div>

                    <div class="sc-builder-popup-body">
                        <!-- name -->
                        <div class="sc-form-field">
                            <label><?php esc_html_e('Template Name', 'sitecraft'); ?></label>
                            <input type="text" id="sc-template-title" class="sc-form-input" placeholder="<?php esc_attr_e('Enter template name', 'sitecraft'); ?>">
                        </div>
                        
                        <!-- type -->
                        <div class="sc-form-field">
                            <label><?php esc_html_e('Template Type', 'sitecraft'); ?></label>
                            <select id="sc-template-type" class="sc-form-select">
                                <option value=""><?php esc_html_e('Select Type', 'sitecraft'); ?></option>
                                <# _.each(data.template_types, function(type, key) { #>
                                    <option value="{{key}}">{{type.label}}</option>
                                <# }); #>
                            </select>
                        </div>
                        
                        <!-- shortcode -->
                        <div class="sc-form-field sc-block-shortcode-field hidden">
                            <label><?php esc_html_e('Shortcode', 'sitecraft'); ?></label>

                            <div class="sc-shortcode-display">
                              <input type="text" id="sc-block-shortcode" class="sc-form-input" onfocus="this.select();" readonly>
                              <p class="description"><?php esc_html_e('Copy this shortcode and paste anywhere to display this block.', 'sitecraft'); ?></p>
                            </div>
                        </div>
                        
                        <!-- condition -->
                        <div class="sc-conditions-wrapper hidden">
                            <div class="sc-form-field">
                                <label><?php esc_html_e('Display Rules', 'sitecraft'); ?></label>
                                <div class="sc-conditions-wrap-inner">
                                  <div id="sc-include-conditions" class="sc-conditions-list"></div>
                                  <button type="button" class="button sc-add-condition" data-type="include"><?php esc_html_e('Add Display Rule', 'sitecraft'); ?></button>
                                </div>
                            </div>
                            
                            <div class="sc-form-field">
                                <label><?php esc_html_e('Exclusion Rules', 'sitecraft'); ?></label>
                                <div class="sc-conditions-wrap-inner">
                                  <div id="sc-exclude-conditions" class="sc-conditions-list"></div>
                                  <button type="button" class="button sc-add-condition" data-type="exclude"><?php esc_html_e('Add Exclusion Rule', 'sitecraft'); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sc-builder-popup-footer">
                      <div class="sc-builder-footer-button-group">
                        <button type="button" id="sc-edit-elementor" class="button sc-edit-elementor"><?php esc_html_e('Edit with Elementor', 'sitecraft'); ?></button>
                        <button type="button" id="sc-save-template" class="button button-primary sc-save-template"><?php esc_html_e('Save Settings', 'sitecraft'); ?></button>
                      </div>
                    </div>
                </div>
            </div>
        </script>

    <script type="text/template" id="tmpl-sc-condition-row">
      <div class="sc-condition-row" data-type="{{data.type}}" data-index="{{data.index}}">
        <div class="sc-condition-controls">
            <select class="sc-condition-location" name="condition-location-{{ data.index }}">
                <option value=""><?php esc_html_e('Select Location', 'sitecraft'); ?></option>
                <# _.each(data.locations, function(group, group_key) { #>
                    <optgroup label="{{group.label}}">
                        <# _.each(group.value, function(label, value) { #>
                            <option value="{{value}}">{{label}}</option>
                        <# }); #>
                    </optgroup>
                <# }); #>
            </select>
            <div class="sc-condition-specifics hidden">
                <select class="sc-specific-select" name="condition-specific-{{ data.index }}" multiple="multiple"></select>
            </div>
        </div>
        <button class="sc-remove-condition" title="<?php esc_attr_e('Remove', 'sitecraft'); ?>">
          <span class="dashicons dashicons-dismiss"></span>
        </button>
      </div>
    </script>
<?php
  }
}
