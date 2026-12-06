<?php

/**
 * Elementor manager.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Elementor;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Elementor_Manager class.
 */
class Elementor_Manager {

  /**
   * Instance.
   *
   * @var Elementor_Manager
   */
  private static $instance = null;

  /**
   * Get instance.
   *
   * @return Elementor_Manager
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
    // Register custom category
    add_action('elementor/elements/categories_registered', [$this, 'sitecraft_register_categories']);

    // Register Widgets
    add_action('elementor/widgets/register', [$this, 'sitecraft_register_widgets']);

    // Enqueue Editor Styles
    add_action('elementor/editor/after_enqueue_styles', [$this, 'sitecraft_editor_enqueue_styles']);

    // Enqueue Editor Scripts
    add_action('elementor/editor/after_enqueue_scripts', [$this, 'sitecraft_editor_enqueue_scripts']);

    // Register Frontend Styles
    add_action('elementor/frontend/after_register_styles', [$this, 'sitecraft_frontend_register_styles']);

    // Register Frontend Scripts
    add_action('elementor/frontend/after_register_scripts', [$this, 'sitecraft_frontend_register_scripts']);

    // Load all necessary extensions for Elementor
    $this->sitecraft_load_extensions();
  }

  /**
   * Register widget categories.
   *
   * @param object $elements_manager Elements manager.
   */
  public function sitecraft_register_categories($elements_manager) {
    $elements_manager->add_category(
      'sitecraft-general',
      [
        'title' => esc_html__('SiteCraft', 'sitecraft'),
        'icon'  => 'sc-icon sci-widget',
      ]
    );
    $elements_manager->add_category(
      'sitecraft-hf',
      [
        'title' => esc_html__('SiteCraft Header & Footer', 'sitecraft'),
        'icon'  => 'sc-icon sci-widget',
      ]
    );
    $elements_manager->add_category(
      'sitecraft-archive',
      [
        'title' => esc_html__('SiteCraft Archive', 'sitecraft'),
        'icon'  => 'sc-icon sci-widget',
      ]
    );
    $elements_manager->add_category(
      'sitecraft-search',
      [
        'title' => esc_html__('SiteCraft Search', 'sitecraft'),
        'icon'  => 'sc-icon sci-widget',
      ]
    );
    $elements_manager->add_category(
      'sitecraft-single',
      [
        'title' => esc_html__('SiteCraft Single', 'sitecraft'),
        'icon'  => 'sc-icon sci-widget',
      ]
    );
  }

  /**
   * Register widgets.
   *
   * @param object $widgets_manager Widgets manager.
   */
  public function sitecraft_register_widgets($widgets_manager) {
    $widgets = \SiteCraft\sitecraft_get_widgets();

    foreach ($widgets as $widget_key => $widget_data) {
      // Skip if widget is disabled.
      if (!\SiteCraft\sitecraft_is_widget_enabled($widget_key)) {
        continue;
      }

      // Skip pro widgets if pro is not active.
      if (!empty($widget_data['is_pro']) && !\SiteCraft\sitecraft_is_pro_active()) {
        continue;
      }

      // Skip upcoming widgets.
      if (!empty($widget_data['is_upcoming'])) {
        continue;
      }

      // Check dependencies.
      if (!empty($widget_data['dependencies']) && !\SiteCraft\sitecraft_check_dependencies($widget_data['dependencies'])) {
        continue;
      }

      // Get widget class name.
      $class_name = $this->get_widget_class_name($widget_key);

      // Check if widget class exists.
      $widget_file = SITECRAFT_PATH . 'includes/Elementor/Widgets/' . $class_name . '.php';
      if (!file_exists($widget_file)) {
        continue;
      }

      // Include widget file.
      require_once $widget_file;

      // Get full class name with namespace.
      $full_class_name = __NAMESPACE__ . '\\Widgets\\' . $class_name;

      // Register widget.
      if (class_exists($full_class_name)) {
        $widgets_manager->register(new $full_class_name());
      }
    }
  }

  /**
   * Get widget class name from widget key.
   *
   * @param string $widget_key Widget key.
   * @return string
   */
  private function get_widget_class_name($widget_key) {
    // Convert widget-key to Widget_Key.
    $parts = explode('-', $widget_key);
    $parts = array_map('ucfirst', $parts);
    return implode('_', $parts);
  }

  /**
   * Enqueue editor styles.
   */
  public function sitecraft_editor_enqueue_styles() {
    wp_enqueue_style('sitecraft-elementor-editor', SITECRAFT_ASSETS_URL . 'css/editor/el-editor.min.css', [], SITECRAFT_VERSION);

    // elementor editor icons
    wp_enqueue_style('sitecraft-editor-icons', SITECRAFT_ASSETS_URL . 'css/icons/admin-icons.min.css', [], SITECRAFT_VERSION);
  }

  /**
   * Enqueue editor scripts.
   */
  public function sitecraft_editor_enqueue_scripts() {
    wp_enqueue_script('sitecraft-elementor-editor', SITECRAFT_ASSETS_URL . 'js/editor/el-editor.min.js', ['jquery', 'elementor-editor'], SITECRAFT_VERSION, true);

    // Localize editor data.
    wp_localize_script(
      'sitecraft-editor',
      'sitecraftEditor',
      [
        'isPro'    => \SiteCraft\sitecraft_is_pro_active(),
        'widgets'  => \SiteCraft\sitecraft_get_widgets(),
        'settings' => \SiteCraft\sitecraft_get_settings(),
      ]
    );
  }

  /**
   * Register Frontend Styles
   */
  public function sitecraft_frontend_register_styles() {
    foreach (self::get_library_styles() as $key => $style) {
      wp_register_style($style['handler'], SITECRAFT_LIB_URL . $style['src'], $style['dep'], $style['version'], $style['media']);
    }

    foreach (self::get_widget_styles() as $key => $style) {
      wp_register_style($style['handler'], SITECRAFT_ASSETS_URL . 'css/' . $style['src'], $style['dep'], $style['version'], $style['media']);
    }
  }

  /**
   * Register Frontend Scripts
   */
  public function sitecraft_frontend_register_scripts() {
    foreach (self::get_library_scripts() as $key => $script) {
      wp_register_script($script['handler'], SITECRAFT_LIB_URL . $script['src'], $script['dep'], $script['version'], $script['arg']);
    }

    foreach (self::get_widget_scripts() as $key => $script) {
      wp_register_script($script['handler'], SITECRAFT_ASSETS_URL . 'js/' . $script['src'], $script['dep'], $script['version'], $script['arg']);
    }
  }

  /**
   * Dynamically load all extensions
   */
  public function sitecraft_load_extensions() {
    $extensions = \SiteCraft\sitecraft_get_extensions();
    $settings   = \SiteCraft\sitecraft_get_settings();

    foreach ($extensions as $ext_key => $extension) {
      // Skip if not enabled.
      if (!in_array($ext_key, $settings['enabled_extensions'], true)) {
        continue;
      }

      // Skip pro extensions.
      if (!empty($extension['is_pro']) && !\SiteCraft\sitecraft_is_pro_active()) {
        continue;
      }

      // Skip upcoming.
      if (!empty($extension['is_upcoming'])) {
        continue;
      }

      // load extension by type
      switch ($extension['type']) {
        case 'elementor-extension':
          $this->load_elementor_extension($ext_key);
          break;

        case 'site-settings':
          $this->load_site_settings_extension($ext_key);
          break;

        default:
          $this->load_elementor_extension($ext_key);
          break;
      }
    }
  }

  /**
   * Load Elementor extensions
   */
  private function load_elementor_extension($extension_key) {
    $class_name = $this->get_extension_class_name($extension_key);

    if (class_exists($class_name)) {
      new $class_name();
    }
  }

  /**
   * Load Site Settings extensions
   */
  private function load_site_settings_extension($extension_key) {
    // Hook into Elementor's kit registration
    add_action('elementor/kit/register_tabs', function ($base) use ($extension_key) {
      $class_name = $this->get_extension_class_name($extension_key);

      if (class_exists($class_name)) {
        $tab_id = 'sc-' . str_replace('_', '-', $extension_key);

        $base->register_tab($tab_id, $class_name);
      }
    });
  }


  /**
   * Get class name for extension
   */
  public static function get_extension_class_name($extension_key) {
    // Convert kebab-case to PascalCase
    $class_name = 'Sc_' . str_replace(['-', '_'], ' ', $extension_key);
    $class_name = ucwords($class_name);
    $class_name = str_replace(' ', '_', $class_name);

    return "\\SiteCraft\\Extensions\\{$class_name}";
  }

  /**
   * Function library_styles
   */
  private static function get_library_styles() {
    return [
      'glightbox' => [
        'handler' => 'glightbox',
        'src'     => 'glightbox/glightbox.min.css',
        'dep'     => [],
        'version' => '3.2.0',
        'media'   => 'all',
      ],
    ];
  }

  /**
   * Function library_scripts
   */
  private static function get_library_scripts() {
    return [
      'glightbox' => [
        'handler' => 'glightbox',
        'src'     => 'glightbox/glightbox.min.js',
        'dep'     => [],
        'version' => '3.2.0',
        'arg'     => true,
      ],
    ];
  }

  /**
   * Function widget_style
   */
  private static function get_widget_styles() {
    return [
      'nav-menu'      => [
        'handler' => 'sc-nav-menu',
        'src'     => 'widgets/nav-menu.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'post-grid'      => [
        'handler' => 'sc-post-grid',
        'src'     => 'widgets/post-grid.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'post-comments'         => [
        'handler' => 'sc-post-comments',
        'src'     => 'widgets/post-comments.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'post-meta'         => [
        'handler' => 'sc-post-meta',
        'src'     => 'widgets/post-meta.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'breadcrumbs'         => [
        'handler' => 'sc-breadcrumbs',
        'src'     => 'widgets/breadcrumbs.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'author-box'         => [
        'handler' => 'sc-author-box',
        'src'     => 'widgets/author-box.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'social-share'         => [
        'handler' => 'sc-socials-share',
        'src'     => 'widgets/social-share.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'search-form'         => [
        'handler' => 'sc-search-form',
        'src'     => 'widgets/search-form.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'image-gallery' => [
        'handler' => 'sc-image-gallery',
        'src'     => 'widgets/image-gallery.min.css',
        'dep'     => ['elementor-frontend'],
        'version' => false,
        'media'   => 'all',
      ],
      'team'          => [
        'handler' => 'sc-team',
        'src'     => 'widgets/team.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'video-popup'   => [
        'handler' => 'sc-video-popup',
        'src'     => 'widgets/video-popup.min.css',
        'dep'     => ['glightbox'],
        'version' => false,
        'media'   => 'all',
      ],
      'testimonials-grid'         => [
        'handler' => 'sc-testimonials-grid',
        'src'     => 'widgets/testimonials-grid.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'accordion'         => [
        'handler' => 'sc-accordion',
        'src'     => 'widgets/accordion.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'icon-box'         => [
        'handler' => 'sc-icon-box',
        'src'     => 'widgets/icon-box.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'counter'         => [
        'handler' => 'sc-counter',
        'src'     => 'widgets/counter.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
      'countdown'         => [
        'handler' => 'sc-countdown',
        'src'     => 'widgets/countdown.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
    ];
  }

  /**
   * Function widget_scripts
   */
  private static function get_widget_scripts() {
    return [
      'nav-menu'      => [
        'handler' => 'sc-nav-menu',
        'src'     => 'widgets/nav-menu.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
      'search-form'          => [
        'handler' => 'sc-search-form',
        'src'     => 'widgets/search-form.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
      'image-gallery' => [
        'handler' => 'sc-image-gallery',
        'src'     => 'widgets/image-gallery.min.js',
        'dep'     => ['jquery', 'elementor-frontend'],
        'version' => false,
        'arg'     => true,
      ],
      'video-popup'   => [
        'handler' => 'sc-video-popup',
        'src'     => 'widgets/video-popup.min.js',
        'dep'     => ['glightbox'],
        'version' => false,
        'arg'     => true,
      ],
      'contact-form-7'          => [
        'handler' => 'sc-contact-form-7',
        'src'     => 'widgets/contact-form-7.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
      'accordion'          => [
        'handler' => 'sc-accordion',
        'src'     => 'widgets/accordion.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
      'counter'          => [
        'handler' => 'sc-counter',
        'src'     => 'widgets/counter.min.js',
        'dep'     => ['jquery-numerator'],
        'version' => false,
        'arg'     => true,
      ],
      'countdown' => [
        'handler' => 'sc-countdown',
        'src'     => 'widgets/countdown.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
    ];
  }
}
