<?php

/**
 * Shared base for the upload screens (Custom Fonts, Custom Icons).
 *
 * @package SiteCraft
 */

namespace SiteCraft\Admin;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Library page class: submenu, assets, request checks and notices.
 */
abstract class Library_Page {

  /**
   * Admin page slug.
   *
   * @return string
   */
  abstract protected function slug();

  /**
   * Page and menu title.
   *
   * @return string
   */
  abstract protected function title();

  /**
   * Print the page body.
   */
  abstract protected function render_content();

  /**
   * Button shown in the header.
   *
   * @return array|null [label, url]
   */
  protected function header_action() {
    return null;
  }

  /**
   * URL of this screen.
   *
   * @param array $args Query arguments.
   * @return string
   */
  protected function url(array $args = []) {
    return add_query_arg($args, admin_url('admin.php?page=' . $this->slug()));
  }

  /**
   * Query arguments to return to after the current action.
   *
   * @var array
   */
  protected $return_args = [];

  /**
   * Hook the menu, assets and form handlers.
   *
   * @param string[] $actions Form actions; each one maps to a method `handle_{action}`.
   */
  protected function init_page(array $actions) {
    add_action('admin_menu', [$this, 'add_menu'], 11);
    add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);

    foreach ($actions as $action) {
      add_action('admin_post_sitecraft_' . $action, function () use ($action) {
        $this->check_request('sitecraft_' . $action);
        $this->{'handle_' . $action}();
        $this->redirect();
      });
    }
  }

  /**
   * Add the submenu under SiteCraft.
   */
  public function add_menu() {
    add_submenu_page('sitecraft', $this->title(), $this->title(), 'manage_options', $this->slug(), [$this, 'render']);
  }

  /**
   * Load assets on this screen only.
   *
   * @param string $hook Current admin page hook.
   */
  public function enqueue_assets($hook) {
    if ('sitecraft_page_' . $this->slug() !== $hook) {
      return;
    }

    wp_enqueue_style('sitecraft-library-page', SITECRAFT_ASSETS_URL . 'css/admin/library-page.min.css', [], SITECRAFT_VERSION);
    wp_enqueue_script('sitecraft-library-page', SITECRAFT_ASSETS_URL . 'js/admin/library-page.min.js', ['jquery'], SITECRAFT_VERSION, true);
  }

  /**
   * Render the screen.
   */
  public function render() {
    if (! current_user_can('manage_options')) {
      return;
    }
    ?>
    <div class="wrap sc-library">
      <?php // Same header as the Theme Builder screen (see Admin::add_theme_builder_header()). ?>
      <div class="sitecraft_header">
        <div class="sitecraft_header_inner">
          <div class="sitecraft_header_logo">
            <div class="logo_img">
              <img src="<?php echo esc_url(SITECRAFT_ASSETS_URL . 'images/admin/admin-logo.svg'); ?>" alt="SiteCraft">
            </div>
            <h1 class="title"><?php echo esc_html($this->title()); ?></h1>
          </div>

          <?php $action = $this->header_action(); ?>
          <?php if ($action) : ?>
            <div class="sc_header_right">
              <a href="<?php echo esc_url($action[1]); ?>" class="sc-btn sc-btn-primary">
                <i class="dashicons dashicons-plus"></i>
                <?php echo esc_html($action[0]); ?>
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <hr class="wp-header-end">

      <div class="sc-library__content">
        <?php
        $this->print_notice();
        $this->render_content();
        ?>
      </div>
    </div>
    <?php
  }

  /**
   * "All" and "Trash" links, shown once something is in the Trash.
   *
   * @param string $all_label   Label of the first link.
   * @param int    $all_count   Items in use.
   * @param int    $trash_count Items in the Trash.
   * @param bool   $trash       Whether the Trash is shown.
   */
  protected function print_tabs($all_label, $all_count, $trash_count, $trash) {
    if (! $trash_count && ! $trash) {
      return;
    }
    ?>
    <nav class="sc-library__tabs">
      <a href="<?php echo esc_url($this->url()); ?>" <?php echo $trash ? '' : 'class="is-current" aria-current="page"'; ?>>
        <?php echo esc_html($all_label); ?> <span><?php echo esc_html($all_count); ?></span>
      </a>
      <a href="<?php echo esc_url($this->url(['view' => 'trash'])); ?>" <?php echo $trash ? 'class="is-current" aria-current="page"' : ''; ?>>
        <?php esc_html_e('Trash', 'sitecraft'); ?> <span><?php echo esc_html($trash_count); ?></span>
      </a>
    </nav>
    <?php
  }

  /**
   * Whether the Trash view was asked for.
   *
   * @return bool
   */
  protected function is_trash_view() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only selects which screen to show.
    return isset($_GET['view']) && 'trash' === sanitize_key(wp_unslash($_GET['view']));
  }

  /**
   * Print the opening tag and hidden fields of a form.
   *
   * @param string $action Action name without the prefix.
   * @param array  $hidden Hidden fields.
   * @param array  $attrs  Extra form attributes.
   */
  protected function open_form($action, array $hidden = [], array $attrs = []) {
    $action = 'sitecraft_' . $action;
    $url    = add_query_arg('action', $action, admin_url('admin-post.php'));

    printf('<form method="post" action="%s" enctype="multipart/form-data"', esc_url($url));

    foreach ($attrs as $name => $value) {
      printf(' %s="%s"', esc_attr($name), esc_attr($value));
    }

    echo '>';

    wp_nonce_field($action);

    foreach ($hidden as $name => $value) {
      printf('<input type="hidden" name="%s" value="%s">', esc_attr($name), esc_attr($value));
    }
  }

  /**
   * Capability, size and nonce checks for a form submission.
   *
   * @param string $action Nonce action.
   */
  private function check_request($action) {
    if (! current_user_can('manage_options')) {
      wp_die(esc_html__('Permission denied.', 'sitecraft'), '', ['response' => 403]);
    }

    // A body over post_max_size arrives empty, without a nonce to check.
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only tests for an empty request.
    if (empty($_POST) && ! empty($_SERVER['CONTENT_LENGTH'])) {
      $this->fail(sprintf(
        /* translators: %s: size limit */
        __('The upload is larger than the server allows (%s).', 'sitecraft'),
        size_format(wp_max_upload_size())
      ));
    }

    check_admin_referer($action);
  }

  /**
   * Store a success message.
   *
   * @param string $message Message.
   */
  protected function succeed($message) {
    set_transient($this->notice_key(), ['success', $message], MINUTE_IN_SECONDS);
  }

  /**
   * Store an error message and go back to the screen.
   *
   * @param string $message Message.
   */
  protected function fail($message) {
    set_transient($this->notice_key(), ['error', $message], MINUTE_IN_SECONDS);
    $this->redirect();
  }

  /**
   * Go back to the screen.
   */
  private function redirect() {
    wp_safe_redirect($this->url($this->return_args));
    exit;
  }

  /**
   * Transient key of the current user's notice.
   *
   * @return string
   */
  private function notice_key() {
    return 'sitecraft_notice_' . get_current_user_id();
  }

  /**
   * Show and clear the stored notice.
   */
  private function print_notice() {
    $notice = get_transient($this->notice_key());

    if (! is_array($notice)) {
      return;
    }

    delete_transient($this->notice_key());

    printf('<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr($notice[0]), esc_html($notice[1]));
  }

  /**
   * Read a submitted text field. Only call from a handler, after the nonce check.
   *
   * @param string $key Field name.
   * @return string
   */
  protected function post_text($key) {
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked in check_request().
    return isset($_POST[$key]) && is_scalar($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
  }

  /**
   * Clear Elementor's generated CSS so changes show on the next page load.
   */
  public static function clear_elementor_cache() {
    if (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->files_manager) {
      \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
  }
}
