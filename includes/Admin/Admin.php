<?php

/**
 * Admin dashboard.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Admin;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Admin class.
 */
class Admin {

  /**
   * Instance.
   *
   * @var Admin
   */
  private static $instance = null;

  /**
   * Template path
   *
   * @var string
   */
  private $template_path = SITECRAFT_ADMIN_PATH . 'views/';

  /**
   * Get instance.
   *
   * @return Admin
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
    add_action('admin_menu', [$this, 'sitecraft_register_admin_pages']);
    add_filter('plugin_action_links_' . SITECRAFT_BASENAME, [$this, 'add_action_links']);

    // Add modern header to Theme Builder page
    add_action('admin_head', [$this, 'add_theme_builder_header']);
  }

  /**
   * Add admin menu pages.
   */
  public function sitecraft_register_admin_pages() {

    // Main menu page.
    add_menu_page(
      __('SiteCraft', 'sitecraft'),
      __('SiteCraft', 'sitecraft'),
      'manage_options',
      'sitecraft',
      [$this, 'render_dashboard'],
      $this->get_menu_icon(),
      4
    );

    $sub_menus = [];

    // Dashboard submenu (same as main).
    $sub_menus[] = [
      'sitecraft',
      __('Dashboard', 'sitecraft'),
      __('Dashboard', 'sitecraft'),
      'manage_options',
      'sitecraft',
      [$this, 'render_dashboard'],
    ];


    // ========== DYNAMIC SUBMENUS FROM FLAT ADVANCED SETTINGS ==========
    $config = \SiteCraft\sitecraft_get_config();
    $settings = \SiteCraft\sitecraft_get_settings();
    $advanced_settings = $settings['advanced_settings'] ?? [];

    if (!empty($config['advanced']['elements'])) {
      foreach ($config['advanced']['elements'] as $category) {
        if (!empty($category['elements'])) {
          foreach ($category['elements'] as $key => $setting) {
            // Check if this setting has a submenu AND is enabled
            $has_submenu = !empty($setting['has_submenu']);
            $is_enabled = !empty($advanced_settings[$key]);
            $is_pro = !empty($setting['is_pro']);

            // Only register submenu if:
            // 1. Setting has submenu defined
            // 2. Setting is enabled
            // 3. Not a pro feature OR pro is active
            if ($has_submenu && $is_enabled) {
              if ($is_pro && !\SiteCraft\sitecraft_is_pro_active()) {
                continue; // Skip pro submenus if pro not active
              }

              $sub_menus[] = [
                'sitecraft',
                $setting['submenu_title'] ?? $setting['label'],
                $setting['submenu_title'] ?? $setting['label'],
                'manage_options',
                $setting['submenu_slug'],
                [$this, $setting['submenu_callback']],
                $setting['submenu_position'] ?? 10
              ];
            }
          }
        }
      }
    }

    $sub_menus = apply_filters('sitecraft_admin_sub_menus', $sub_menus);

    foreach ($sub_menus as $sub_menu) {
      add_submenu_page(...$sub_menu);
    }
  }

  /**
   * Get menu icon.
   *
   * @return string
   */
  private function get_menu_icon() {
    return SITECRAFT_ASSETS_URL . 'images/admin/dashboard-icon.svg';
  }


  /**
   * Render dashboard page.
   */
  public function render_dashboard() {
    require_once $this->template_path . 'dashboard.php';
  }

  /**
   * Render dashboard page.
   */
  public function render_cpt_builder() {
    require_once $this->template_path . 'cpt-builder.php';
  }

  /**
   * Render dashboard page.
   */
  public function render_custom_fonts() {
    require_once $this->template_path . 'custom-fonts.php';
  }


  /**
   * Theme Builder custom header
   */
  public function add_theme_builder_header() {
    // Only add header on the sc_theme_builder post type edit page
    $screen = get_current_screen();
    if (! $screen || $screen->post_type !== 'sc_theme_builder' || $screen->base !== 'edit') {
      return;
    } ?>
    <script>
      jQuery(document).ready(function($) {
        // Find the wrap div and add our header
        var $wrap = $('.wrap');
        if ($wrap.length) {
          // Remove the default h1 title
          $wrap.find('h1.wp-heading-inline').hide();

          // Add our modern header
          var headerHtml = `
            <div class="sitecraft_header" style="margin: -10px -20px 15px -22px;">
              <div class="sitecraft_header_inner">
                <div class="sitecraft_header_logo">
                  <div class="logo_img">
                    <img src="<?php echo esc_url(SITECRAFT_ASSETS_URL . 'images/admin/admin-logo.svg'); ?>" alt="SiteCraft">
                  </div>
                  <h1 class="title"><?php esc_html_e('Theme Builder', 'sitecraft'); ?></h1>
                </div>

                <div class="sc_header_right">
                  <a href="<?php echo esc_url(admin_url('post-new.php?post_type=sc_theme_builder')); ?>" class="sc-btn sc-btn-primary sc-builder-action">
                    <i class="dashicons dashicons-plus"></i>
                    <?php esc_html_e('Add New Layout', 'sitecraft'); ?>
                  </a>
                </div>
              </div>
            </div>`;

          // Insert the header at the beginning of the wrap
          $wrap.prepend(headerHtml);
        }
      });
    </script>

    <style>
      .post-type-sc_theme_builder .page-title-action,
      #screen-options-link-wrap {
        display: none !important;
      }
    </style>
<?php }


  /**
   * Add plugin action links.
   *
   * @param array $links Links array.
   * @return array
   */
  public function add_action_links($links) {
    $settings_link = sprintf(
      '<a href="%s">%s</a>',
      admin_url('admin.php?page=sitecraft'),
      __('Settings', 'sitecraft')
    );

    array_unshift($links, $settings_link);

    return $links;
  }
}
