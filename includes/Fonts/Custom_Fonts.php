<?php

/**
 * Custom Fonts: stored families, @font-face output and Elementor integration.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Fonts;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Custom Fonts class.
 */
class Custom_Fonts {

  const POST_TYPE       = 'sc_font';
  const META_VARIANTS   = '_sc_font_variants';
  const META_EVERYWHERE = '_sc_font_everywhere';
  const GROUP           = 'sitecraft-custom';
  const MAX_FILE_SIZE   = 5242880; // 5 MB.

  /**
   * File formats in the order browsers should try them.
   *
   * @var array Extension => CSS format() name.
   */
  const FORMATS = [
    'woff2' => 'woff2',
    'woff'  => 'woff',
    'ttf'   => 'truetype',
    'otf'   => 'opentype',
  ];

  /**
   * Instance.
   *
   * @var Custom_Fonts
   */
  private static $instance = null;

  /**
   * Families cached for this request.
   *
   * @var array|null
   */
  private $families = null;

  /**
   * Families whose @font-face was already printed.
   *
   * @var array
   */
  private $printed = [];

  /**
   * Get instance.
   *
   * @return Custom_Fonts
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
    add_action('before_delete_post', [$this, 'release_font_files']);

    // Late, so a family uploaded here stays ours when another plugin registers the same name.
    add_filter('elementor/fonts/groups', [$this, 'register_group'], 100);
    add_filter('elementor/fonts/additional_fonts', [$this, 'register_fonts'], 100);
    add_action('elementor/fonts/print_font_links/' . self::GROUP, [$this, 'enqueue_family']);

    // The editor preview needs every family, so a newly picked one shows at once.
    add_action('elementor/preview/enqueue_styles', [$this, 'enqueue_all']);
    add_action('wp_enqueue_scripts', [$this, 'enqueue_everywhere']);

    if (is_admin()) {
      new Admin_Page($this);
    }
  }

  /**
   * Register the private post type that stores a family.
   */
  public function register_post_type() {
    register_post_type(self::POST_TYPE, [
      'label'        => __('Custom Fonts', 'sitecraft'),
      'public'       => false,
      'show_ui'      => false,
      'show_in_rest' => false,
      'rewrite'      => false,
      'query_var'    => false,
      'supports'     => ['title'],
    ]);
  }

  /**
   * All stored families.
   *
   * @return array Family name => [id, variants, everywhere].
   */
  public function get_families() {
    if (null !== $this->families) {
      return $this->families;
    }

    $this->families = [];

    $posts = get_posts([
      'post_type'      => self::POST_TYPE,
      'post_status'    => 'publish',
      'posts_per_page' => -1,
      'orderby'        => 'title',
      'order'          => 'ASC',
    ]);

    foreach ($posts as $post) {
      $variants = get_post_meta($post->ID, self::META_VARIANTS, true);

      $this->families[$post->post_title] = [
        'id'         => $post->ID,
        'variants'   => is_array($variants) ? $variants : [],
        'everywhere' => (bool) get_post_meta($post->ID, self::META_EVERYWHERE, true),
      ];
    }

    return $this->families;
  }

  /**
   * Forget the cached families after a change.
   */
  public function flush() {
    $this->families = null;
  }

  /**
   * Font files of the Media Library, for spotting a re-upload.
   *
   * @var string[]
   */
  const MIME_TYPES = [
    'font/woff2', 'font/woff', 'font/ttf', 'font/otf', 'font/sfnt',
    'application/font-woff', 'application/font-woff2', 'application/x-font-woff',
    'application/x-font-ttf', 'application/x-font-otf', 'application/font-sfnt', 'application/vnd.ms-opentype',
  ];

  /**
   * IDs of families in the Trash or published.
   *
   * @param string $status Post status.
   * @return \WP_Post[]
   */
  public function get_posts_by_status($status) {
    return get_posts([
      'post_type'      => self::POST_TYPE,
      'post_status'    => $status,
      'posts_per_page' => -1,
      'orderby'        => 'title',
      'order'          => 'ASC',
    ]);
  }

  /**
   * An existing Media Library file with exactly the same content.
   *
   * @param string $path      File to look for.
   * @param string $extension Lower-case extension.
   * @return int Attachment ID, or 0.
   */
  public function find_same_file($path, $extension) {
    $size = filesize($path);
    $hash = md5_file($path);
    $ids  = get_posts([
      'post_type'      => 'attachment',
      'post_status'    => 'inherit',
      'post_mime_type' => self::MIME_TYPES,
      'posts_per_page' => -1,
      'fields'         => 'ids',
      'orderby'        => 'ID',
      'order'          => 'ASC',
    ]);

    foreach ($ids as $id) {
      $existing = get_attached_file($id);

      if ($existing && strtolower(pathinfo($existing, PATHINFO_EXTENSION)) === $extension
        && is_readable($existing) && filesize($existing) === $size && md5_file($existing) === $hash) {
        return $id;
      }
    }

    return 0;
  }

  /**
   * Delete the files a family no longer needs.
   *
   * Only files uploaded for this family are deleted. A file that another family
   * also uses is handed over to it, and files picked from the library stay.
   *
   * @param int   $font_id     Family post ID.
   * @param int[] $attachments Attachment IDs.
   */
  public function release_files($font_id, array $attachments) {
    $others = get_posts([
      'post_type'      => self::POST_TYPE,
      'post_status'    => ['publish', 'draft', 'pending', 'private', 'trash'],
      'posts_per_page' => -1,
      'exclude'        => [$font_id],
      'fields'         => 'ids',
    ]);

    foreach ($attachments as $attachment_id) {
      if ((int) wp_get_post_parent_id($attachment_id) !== (int) $font_id) {
        continue;
      }

      foreach ($others as $other) {
        if (in_array((int) $attachment_id, $this->file_ids($other), true)) {
          wp_update_post(['ID' => $attachment_id, 'post_parent' => $other]);
          continue 2;
        }
      }

      wp_delete_attachment($attachment_id, true);
    }
  }

  /**
   * Release the files of a family that is being deleted for good.
   *
   * @param int $post_id Post ID.
   */
  public function release_font_files($post_id) {
    if (self::POST_TYPE === get_post_type($post_id)) {
      $this->release_files($post_id, $this->file_ids($post_id));
    }
  }

  /**
   * Every attachment a family uses.
   *
   * @param int $font_id Family post ID.
   * @return int[]
   */
  private function file_ids($font_id) {
    $variants = get_post_meta($font_id, self::META_VARIANTS, true);
    $ids      = [];

    foreach (is_array($variants) ? $variants : [] as $variant) {
      $ids = array_merge($ids, array_map('intval', array_values($variant['files'])));
    }

    return $ids;
  }

  /**
   * Keep only characters that are safe inside a quoted CSS family name.
   *
   * @param string $name Raw name.
   * @return string
   */
  public static function sanitize_family($name) {
    $name = preg_replace('/[^\p{L}\p{N} _\-]+/u', '', (string) $name);
    $name = trim(preg_replace('/\s+/u', ' ', (string) $name));

    return function_exists('mb_substr') ? mb_substr($name, 0, 64) : substr($name, 0, 64);
  }

  /**
   * Add our group to Elementor's font control.
   *
   * @param array $groups Font groups.
   * @return array
   */
  public function register_group($groups) {
    if (! $this->get_families()) {
      return $groups;
    }

    return [self::GROUP => __('SiteCraft Custom Fonts', 'sitecraft')] + $groups;
  }

  /**
   * Add our families to Elementor's font list.
   *
   * @param array $fonts Family name => group.
   * @return array
   */
  public function register_fonts($fonts) {
    foreach ($this->get_families() as $family => $data) {
      if ($data['variants']) {
        $fonts[$family] = self::GROUP;
      }
    }

    return $fonts;
  }

  /**
   * Build the @font-face rules of one family.
   *
   * @param string $family Family name.
   * @return string
   */
  public function get_font_face_css($family) {
    $families = $this->get_families();
    $family   = self::sanitize_family($family);
    $css      = '';

    if (! isset($families[$family])) {
      return $css;
    }

    foreach ($families[$family]['variants'] as $variant) {
      $sources = [];

      foreach (self::FORMATS as $extension => $format) {
        if (empty($variant['files'][$extension])) {
          continue;
        }

        $url = wp_get_attachment_url($variant['files'][$extension]);

        if ($url) {
          $sources[] = sprintf('url("%s") format("%s")', str_replace(['"', '<'], ['%22', '%3C'], esc_url_raw(set_url_scheme($url))), $format);
        }
      }

      if (! $sources) {
        continue;
      }

      $css .= sprintf(
        '@font-face{font-family:"%s";font-style:%s;font-weight:%d;font-display:swap;src:%s;}',
        $family,
        'italic' === $variant['style'] ? 'italic' : 'normal',
        (int) $variant['weight'],
        implode(',', $sources)
      );
    }

    return $css;
  }

  /**
   * Load the @font-face rules of one family on the current page.
   *
   * @param string $family Family name.
   */
  public function enqueue_family($family) {
    if (isset($this->printed[$family])) {
      return;
    }

    $css = $this->get_font_face_css($family);

    if (! $css) {
      return;
    }

    $this->printed[$family] = true;

    $handle = 'sitecraft-font-' . md5($family);

    wp_register_style($handle, false, [], SITECRAFT_VERSION);
    wp_enqueue_style($handle);
    wp_add_inline_style($handle, $css);
  }

  /**
   * Load every family. The browser only downloads the files a page actually uses.
   */
  public function enqueue_all() {
    foreach (array_keys($this->get_families()) as $family) {
      $this->enqueue_family($family);
    }
  }

  /**
   * Load the families marked "load on every page", for use in theme or custom CSS.
   */
  public function enqueue_everywhere() {
    foreach ($this->get_families() as $family => $data) {
      if ($data['everywhere']) {
        $this->enqueue_family($family);
      }
    }
  }
}
