<?php

/**
 * Custom Icons: stored packs, their generated CSS and Elementor integration.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Icons;

use WP_Error;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Custom Icons class.
 */
class Custom_Icons {

  const POST_TYPE = 'sc_icon_set';
  const META      = '_sc_icon_set';
  const FOLDER    = 'sitecraft-icons';

  /**
   * Instance.
   *
   * @var Custom_Icons
   */
  private static $instance = null;

  /**
   * Sets cached for this request.
   *
   * @var array|null
   */
  private $sets = null;

  /**
   * Get instance.
   *
   * @return Custom_Icons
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
    add_action('init', [$this, 'register_post_type']);
    // Also covers WordPress emptying the Trash on its own.
    add_action('before_delete_post', [$this, 'delete_set_files']);
    add_filter('elementor/icons_manager/additional_tabs', [$this, 'register_tabs']);

    if (is_admin()) {
      new Admin_Page($this);
    }
  }

  /**
   * Register the private post type that stores a set.
   */
  public function register_post_type() {
    register_post_type(self::POST_TYPE, [
      'label'        => __('Custom Icons', 'sitecraft'),
      'public'       => false,
      'show_ui'      => false,
      'show_in_rest' => false,
      'rewrite'      => false,
      'query_var'    => false,
      'supports'     => ['title'],
    ]);
  }

  /**
   * All sets in use.
   *
   * @return array Post ID => [label, slug, source, icons, formats, version].
   */
  public function get_sets() {
    if (null === $this->sets) {
      $this->sets = $this->query_sets('publish');
    }

    return $this->sets;
  }

  /**
   * Sets with one post status.
   *
   * @param string $status Post status.
   * @return array
   */
  public function query_sets($status) {
    $sets  = [];
    $posts = get_posts([
      'post_type'      => self::POST_TYPE,
      'post_status'    => $status,
      'posts_per_page' => -1,
      'orderby'        => 'title',
      'order'          => 'ASC',
    ]);

    foreach ($posts as $post) {
      $meta = get_post_meta($post->ID, self::META, true);

      if (is_array($meta) && ! empty($meta['slug'])) {
        $sets[$post->ID] = ['label' => $post->post_title] + $meta;
      }
    }

    return $sets;
  }

  /**
   * Remove the files of a set that is being deleted for good.
   *
   * @param int $post_id Post ID.
   */
  public function delete_set_files($post_id) {
    if (self::POST_TYPE !== get_post_type($post_id)) {
      return;
    }

    $meta = get_post_meta($post_id, self::META, true);

    if (! empty($meta['slug'])) {
      $this->delete_files($meta['slug']);
    }
  }

  /**
   * Forget the cached sets after a change.
   */
  public function flush() {
    $this->sets = null;
  }

  /**
   * CSS class of a set. An icon is "{prefix} {prefix}__{name}".
   *
   * The slug comes from the pack name, not a database ID, so content moved to
   * another site keeps working when the same pack is uploaded there.
   *
   * @param string $slug Set slug.
   * @return string
   */
  public static function prefix($slug) {
    return 'scicons-' . $slug;
  }

  /**
   * Folder of a set.
   *
   * @param string $slug Set slug.
   * @return array [dir, url]
   */
  public static function location($slug) {
    $uploads = wp_upload_dir();
    $path    = '/' . self::FOLDER . '/' . $slug;

    return [$uploads['basedir'] . $path, set_url_scheme($uploads['baseurl'] . $path)];
  }

  /**
   * URL of a set's stylesheet.
   *
   * @param array $set Set data.
   * @return string
   */
  public static function css_url(array $set) {
    return self::location($set['slug'])[1] . '/icons.css';
  }

  /**
   * Add one library per set to Elementor's icon picker.
   *
   * @param array $tabs Icon libraries.
   * @return array
   */
  public function register_tabs($tabs) {
    foreach ($this->get_sets() as $set) {
      $prefix = self::prefix($set['slug']);

      $tabs[$prefix] = [
        'name'          => $prefix,
        'label'         => $set['label'],
        'url'           => self::css_url($set),
        'enqueue'       => [],
        'prefix'        => $prefix . '__',
        'displayPrefix' => $prefix,
        'labelIcon'     => 'eicon-star',
        'ver'           => $set['version'],
        'icons'         => array_map('strval', array_keys($set['icons'])),
        'native'        => false,
      ];
    }

    return $tabs;
  }

  /**
   * Write the fonts and our own stylesheet for a set.
   *
   * @param string $slug Set slug.
   * @param array  $pack Result of Icon_Pack::read().
   * @return array|WP_Error Meta to store.
   */
  public function write_files($slug, array $pack) {
    list($dir) = self::location($slug);

    if (! wp_mkdir_p($dir)) {
      return new WP_Error('sc_icons', __('The uploads folder is not writable.', 'sitecraft'));
    }

    $version = (string) time();
    $files   = ['index.php' => "<?php\n// Silence is golden.\n"];
    $formats = ['woff2' => 'woff2', 'woff' => 'woff', 'ttf' => 'truetype'];
    $sources = [];

    foreach ($formats as $extension => $format) {
      if (isset($pack['fonts'][$extension])) {
        $files['font.' . $extension] = $pack['fonts'][$extension];
        $sources[]                   = sprintf('url("font.%s?v=%s") format("%s")', $extension, $version, $format);
      }
    }

    $prefix = self::prefix($slug);
    $css    = sprintf('@font-face{font-family:"%s";src:%s;font-weight:normal;font-style:normal;font-display:block;}', $prefix, implode(',', $sources));
    $css   .= sprintf(
      '.%1$s{display:inline-block;font-family:"%1$s"!important;font-style:normal;font-weight:normal;font-variant:normal;text-transform:none;line-height:1;speak:never;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}',
      $prefix
    );

    foreach ($pack['icons'] as $name => $code) {
      $css .= sprintf('.%s__%s:before{content:"\\%x";}', $prefix, $name, $code);
    }

    $files['icons.css'] = $css;

    // Remove fonts of an earlier upload that this pack does not have.
    foreach (array_keys($formats) as $extension) {
      wp_delete_file($dir . '/font.' . $extension);
    }

    foreach ($files as $name => $content) {
      // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- files we generate inside uploads.
      if (false === file_put_contents($dir . '/' . $name, $content)) {
        return new WP_Error('sc_icons', __('The uploads folder is not writable.', 'sitecraft'));
      }
    }

    return [
      'slug'    => $slug,
      'source'  => $pack['source'] ?? '',
      'icons'   => $pack['icons'],
      'formats' => array_keys($pack['fonts']),
      'version' => $version,
    ];
  }

  /**
   * Delete the files of a set.
   *
   * @param string $slug Set slug.
   */
  public function delete_files($slug) {
    if (! preg_match('/^[a-z0-9\-]+$/', $slug)) {
      return;
    }

    list($dir) = self::location($slug);

    foreach (['icons.css', 'index.php', 'font.woff2', 'font.woff', 'font.ttf'] as $name) {
      wp_delete_file($dir . '/' . $name);
    }

    if (is_dir($dir)) {
      rmdir($dir); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- our own empty folder.
    }
  }
}
