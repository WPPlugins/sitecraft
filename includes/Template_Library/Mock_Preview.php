<?php

/**
 * Development preview page.
 *
 * Until the real server exists, "live preview" needs a page that renders a fixture with the
 * full Elementor frontend. This answers `/?sitecraft_library_preview={id}` itself (early on
 * template_redirect, so it never depends on permalinks, the 404 template or page routing).
 * Only active in mock mode, for logged-in editors.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Mock_Preview class.
 */
class Mock_Preview {

  const QUERY_VAR = 'sitecraft_library_preview';

  /**
   * Hook in.
   */
  public function __construct() {
    add_action('template_redirect', [$this, 'maybe_render'], 0);
  }

  /**
   * Preview URL of a template.
   *
   * @param int $id Template ID.
   * @return string
   */
  public static function url($id) {
    return add_query_arg(self::QUERY_VAR, (int) $id, home_url('/'));
  }

  /**
   * Render the preview page and stop, when asked for.
   */
  public function maybe_render() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only development page, capability checked below.
    if (!isset($_GET[self::QUERY_VAR])) {
      return;
    }

    // Read-only development page: a logged-in editor is enough (a nonce would expire while the editor stays open).
    if (!Server_Client::is_mock() || !current_user_can('edit_posts')) {
      wp_die(esc_html__('This preview is not available. Open it again from the library.', 'sitecraft'), '', ['response' => 403]);
    }

    $id      = absint(wp_unslash($_GET[self::QUERY_VAR])); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $payload = Server_Client::get_mock_payload($id);

    if (!$payload || empty($payload['content']) || !class_exists('\Elementor\Plugin')) {
      wp_die(esc_html__('Template not found.', 'sitecraft'), '', ['response' => 404]);
    }

    $post_id = $this->get_post_id($payload['content']);

    if (!$post_id) {
      wp_die(esc_html__('Could not create the preview.', 'sitecraft'), '', ['response' => 500]);
    }

    global $post;
    // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- rendering one post outside the loop.
    $post = get_post($post_id);
    setup_postdata($post);

    // No admin bar inside the preview frame.
    add_filter('show_admin_bar', '__return_false');

    status_header(200);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');

    $content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($post_id, true);
    ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <?php wp_head(); ?>
</head>
<body <?php body_class('elementor-default elementor-page'); ?>>
  <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output. ?>
  <?php wp_footer(); ?>
  <script>
    // Tell the library window that the page is really up (the iframe "load" event also fires for error pages).
    window.addEventListener('load', function () {
      setTimeout(function () {
        if (window.parent !== window) {
          window.parent.postMessage({ sitecraftPreview: 'ready', id: <?php echo (int) $id; ?> }, '*');
        }
      }, 400);
    });
  </script>
</body>
</html>
    <?php
    exit;
  }

  /**
   * One private page holds whichever fixture is being previewed.
   *
   * @param array $content Elementor elements.
   * @return int Post ID, 0 on failure.
   */
  private function get_post_id($content) {
    $post_id = (int) get_option('sitecraft_tl_mock_preview_post');

    if (!$post_id || 'page' !== get_post_type($post_id) || 'trash' === get_post_status($post_id)) {
      $post_id = wp_insert_post([
        'post_type'   => 'page',
        'post_status' => 'private',
        'post_title'  => 'SiteCraft library preview (development)',
      ]);

      if (is_wp_error($post_id) || !$post_id) {
        return 0;
      }

      update_option('sitecraft_tl_mock_preview_post', $post_id, false);
    }

    if ('private' !== get_post_status($post_id)) {
      wp_update_post(['ID' => $post_id, 'post_status' => 'private']);
    }

    update_post_meta($post_id, '_elementor_edit_mode', 'builder');
    update_post_meta($post_id, '_elementor_template_type', 'wp-page');
    update_post_meta($post_id, '_elementor_version', ELEMENTOR_VERSION);
    update_post_meta($post_id, '_elementor_data', wp_slash(wp_json_encode($content)));
    delete_post_meta($post_id, '_elementor_css');

    return (int) $post_id;
  }
}
