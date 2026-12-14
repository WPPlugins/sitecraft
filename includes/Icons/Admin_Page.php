<?php

/**
 * Custom Icons admin screen.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Icons;

use SiteCraft\Admin\Library_Page;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Admin page class.
 */
class Admin_Page extends Library_Page {

  /**
   * Icon store.
   *
   * @var Custom_Icons
   */
  private $icons;

  /**
   * Constructor.
   *
   * @param Custom_Icons $icons Icon store.
   */
  public function __construct(Custom_Icons $icons) {
    $this->icons = $icons;
    $this->init_page(['icons_upload', 'icons_rename', 'icons_trash', 'icons_restore', 'icons_delete']);
  }

  protected function slug() {
    return 'sitecraft-icons';
  }

  protected function title() {
    return __('Custom Icons', 'sitecraft');
  }

  /**
   * The packs, or the Trash.
   */
  protected function render_content() {
    $sets    = $this->icons->get_sets();
    $trashed = $this->icons->query_sets('trash');
    $trash   = $this->is_trash_view();

    $this->print_tabs(__('All Packs', 'sitecraft'), count($sets), count($trashed), $trash);

    if ($trash) {
      $this->print_trash($trashed);
      return;
    }

    $this->print_upload();
    $this->print_help(! $sets);

    foreach ($sets as $id => $set) {
      $this->print_set($id, $set);
    }
  }

  /**
   * Upload area. Dropping or choosing a zip uploads it at once.
   */
  private function print_upload() {
    $this->open_form('icons_upload', [], ['data-sc-zip-form' => '']);
    ?>
      <div class="sc-library__card">
        <div class="sc-library__dropzone" data-sc-zipzone>
          <span class="dashicons dashicons-upload"></span>
          <strong><?php esc_html_e('Drop your icon pack (.zip) here', 'sitecraft'); ?></strong>
          <span><?php esc_html_e('The zip exactly as downloaded from IcoMoon or Fontello. No need to unpack it.', 'sitecraft'); ?></span>
          <div class="sc-library__sources">
            <input type="text" name="label" maxlength="64" placeholder="<?php esc_attr_e('Pack name (optional)', 'sitecraft'); ?>" aria-label="<?php esc_attr_e('Pack name (optional)', 'sitecraft'); ?>">
            <label class="sc-btn sc-btn-primary">
              <?php esc_html_e('Choose zip', 'sitecraft'); ?>
              <input type="file" class="screen-reader-text" name="pack" accept=".zip" data-sc-zip>
            </label>
          </div>
          <small>
            <?php
            /* translators: %s: file size */
            echo esc_html(sprintf(__('Up to %s. It uploads as soon as you choose it.', 'sitecraft'), size_format(min(Icon_Pack::MAX_ZIP_SIZE, wp_max_upload_size()))));
            ?>
          </small>
        </div>
      </div>
    </form>
    <?php
  }

  /**
   * How to get a pack.
   *
   * @param bool $open Show the steps expanded.
   */
  private function print_help($open) {
    $guides = [
      [
        'name'  => 'IcoMoon',
        'url'   => 'https://icomoon.io/app/',
        'link'  => __('Open the IcoMoon app', 'sitecraft'),
        'steps' => [
          __('Use the classic app at the link below. SiteCraft does not support downloads from the new beta app yet.', 'sitecraft'),
          __('Select icons from its library, or import your own SVG files.', 'sitecraft'),
          __('Choose “Generate Font”, then “Download”.', 'sitecraft'),
          __('Drop the downloaded zip above.', 'sitecraft'),
        ],
      ],
      [
        'name'  => 'Fontello',
        'url'   => 'https://fontello.com/',
        'link'  => __('Open Fontello', 'sitecraft'),
        'steps' => [
          __('Click the icons you want, or drag your own SVG files onto the page.', 'sitecraft'),
          __('Type a name in the box next to the download button.', 'sitecraft'),
          __('Click “Download webfont”.', 'sitecraft'),
          __('Drop the downloaded zip above.', 'sitecraft'),
        ],
      ],
    ];
    ?>
    <details class="sc-library__help" <?php echo $open ? 'open' : ''; ?>>
      <summary><?php esc_html_e('How to get an icon pack', 'sitecraft'); ?></summary>
      <div class="sc-library__guides">
        <?php foreach ($guides as $guide) : ?>
          <div class="sc-library__card">
            <h2><?php echo esc_html($guide['name']); ?></h2>
            <ol>
              <?php foreach ($guide['steps'] as $step) : ?>
                <li><?php echo esc_html($step); ?></li>
              <?php endforeach; ?>
            </ol>
            <p><a class="sc-btn sc-btn-secondary" href="<?php echo esc_url($guide['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($guide['link']); ?> <span class="dashicons dashicons-external" aria-hidden="true"></span></a></p>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="description"><?php esc_html_e('Only need one or two icons? Elementor’s icon picker can upload a single SVG, with no pack needed.', 'sitecraft'); ?></p>
    </details>
    <?php
  }

  /**
   * One set card.
   *
   * @param int   $id  Set post ID.
   * @param array $set Set data.
   */
  private function print_set($id, array $set) {
    $prefix = Custom_Icons::prefix($set['slug']);

    wp_enqueue_style($prefix, Custom_Icons::css_url($set), [], $set['version']);
    ?>
    <div class="sc-library__card sc-library__pack">
      <div class="sc-library__head">
        <h2>
          <?php echo esc_html($set['label']); ?>
          <span class="sc-library__count">
            <?php
            /* translators: %d: number of icons */
            echo esc_html(sprintf(_n('%d icon', '%d icons', count($set['icons']), 'sitecraft'), count($set['icons'])));
            echo empty($set['source']) ? '' : esc_html(' · ' . $set['source']);
            ?>
          </span>
        </h2>
        <input type="search" data-sc-icon-search placeholder="<?php esc_attr_e('Search icons', 'sitecraft'); ?>" aria-label="<?php esc_attr_e('Search icons', 'sitecraft'); ?>">
      </div>

      <ul class="sc-library__icons">
        <?php foreach (array_keys($set['icons']) as $name) : ?>
          <li data-name="<?php echo esc_attr($name); ?>">
            <button type="button" data-sc-copy="<?php echo esc_attr($prefix . ' ' . $prefix . '__' . $name); ?>" title="<?php esc_attr_e('Copy CSS class', 'sitecraft'); ?>">
              <i class="<?php echo esc_attr($prefix . ' ' . $prefix . '__' . $name); ?>" aria-hidden="true"></i>
              <span data-copied="<?php esc_attr_e('Copied', 'sitecraft'); ?>"><?php echo esc_html($name); ?></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="sc-library__foot">
        <?php $this->open_form('icons_rename', ['set_id' => $id]); ?>
          <input type="text" name="label" value="<?php echo esc_attr($set['label']); ?>" maxlength="64" aria-label="<?php esc_attr_e('Pack name', 'sitecraft'); ?>" required>
          <button type="submit" class="button"><?php esc_html_e('Rename', 'sitecraft'); ?></button>
        </form>

        <?php $this->open_form('icons_upload', ['set_id' => $id], ['data-sc-zip-form' => '']); ?>
          <label class="button" title="<?php esc_attr_e('Upload a new download of this pack. Icons already on pages keep working if their names are unchanged.', 'sitecraft'); ?>">
            <?php esc_html_e('Replace zip', 'sitecraft'); ?>
            <input type="file" class="screen-reader-text" name="pack" accept=".zip" data-sc-zip>
          </label>
        </form>

        <?php $this->open_form('icons_trash', ['set_id' => $id]); ?>
          <button type="submit" class="button-link button-link-delete"><?php esc_html_e('Move to Trash', 'sitecraft'); ?></button>
        </form>
      </div>
    </div>
    <?php
  }

  /**
   * Packs in the Trash.
   *
   * @param array $sets Trashed sets.
   */
  private function print_trash(array $sets) {
    if (! $sets) {
      echo '<div class="sc-library__card sc-library__empty"><p>' . esc_html__('The Trash is empty.', 'sitecraft') . '</p></div>';
      return;
    }

    foreach ($sets as $id => $set) :
      ?>
      <div class="sc-library__card sc-library__font">
        <div class="sc-library__font-main">
          <h2><?php echo esc_html($set['label']); ?></h2>
          <p class="description"><?php esc_html_e('Its icons do not show on pages while it is in the Trash.', 'sitecraft'); ?></p>
        </div>
        <div class="sc-library__actions">
          <?php $this->open_form('icons_restore', ['set_id' => $id]); ?>
            <button type="submit" class="button button-primary"><?php esc_html_e('Restore', 'sitecraft'); ?></button>
          </form>
          <?php $this->open_form('icons_delete', ['set_id' => $id], ['data-sc-confirm' => __('Delete this icon pack and its files permanently?', 'sitecraft')]); ?>
            <button type="submit" class="button-link button-link-delete"><?php esc_html_e('Delete permanently', 'sitecraft'); ?></button>
          </form>
        </div>
      </div>
      <?php
    endforeach;
  }

  /**
   * Add a pack, or replace the files of an existing one.
   */
  protected function handle_icons_upload() {
    $set_id = absint($this->post_text('set_id'));
    $set    = $set_id ? $this->get_posted_set() : null;

    // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- Nonce checked in check_request(); only the temp path, size and error code are used.
    $file = $_FILES['pack'] ?? null;

    if (! $file || UPLOAD_ERR_OK !== $file['error'] || $file['size'] > Icon_Pack::MAX_ZIP_SIZE || ! is_uploaded_file($file['tmp_name'])) {
      $this->fail(__('Choose a zip file of up to 5 MB.', 'sitecraft'));
    }

    $pack = Icon_Pack::read($file['tmp_name']);

    if (is_wp_error($pack)) {
      $this->fail($pack->get_error_message());
    }

    if ($set) {
      $label = $set['label'];
      $slug  = $set['slug'];
    } else {
      $label = $this->post_text('label');
      $label = $label ? $label : sanitize_text_field($pack['name']);
      $label = $label ? $label : sanitize_text_field(pathinfo(sanitize_file_name($file['name']), PATHINFO_FILENAME));
      $slug  = trim(str_replace('_', '-', sanitize_title($label)), '-');
      $slug  = preg_match('/^[a-z0-9\-]+$/', $slug) ? $slug : 'set-' . substr(md5($label), 0, 8);

      foreach ($this->icons->get_sets() as $existing) {
        if ($existing['slug'] === $slug) {
          $this->fail(__('A pack with this name already exists. Use “Replace zip” on it, or choose another name.', 'sitecraft'));
        }
      }

      foreach ($this->icons->query_sets('trash') as $existing) {
        if ($existing['slug'] === $slug) {
          $this->fail(__('A pack with this name is in the Trash. Restore it, or delete it permanently first.', 'sitecraft'));
        }
      }
    }

    $meta = $this->icons->write_files($slug, $pack);

    if (is_wp_error($meta)) {
      if (! $set) {
        $this->icons->delete_files($slug);
      }
      $this->fail($meta->get_error_message());
    }

    if (! $set) {
      $set_id = wp_insert_post([
        'post_type'   => Custom_Icons::POST_TYPE,
        'post_status' => 'publish',
        'post_title'  => $label,
      ], true);

      if (is_wp_error($set_id)) {
        $this->icons->delete_files($slug);
        $this->fail($set_id->get_error_message());
      }
    }

    update_post_meta($set_id, Custom_Icons::META, $meta);
    $this->changed();

    /* translators: 1: pack name 2: number of icons */
    $this->succeed(sprintf(__('%1$s saved with %2$d icons.', 'sitecraft'), $label, count($meta['icons'])));
  }

  /**
   * Change the label. CSS classes stay the same.
   */
  protected function handle_icons_rename() {
    $this->get_posted_set();
    $label = $this->post_text('label');

    if ('' === $label) {
      $this->fail(__('Enter a name.', 'sitecraft'));
    }

    wp_update_post([
      'ID'         => absint($this->post_text('set_id')),
      'post_title' => $label,
    ]);
    $this->changed();
    $this->succeed(__('Renamed.', 'sitecraft'));
  }

  /**
   * Move a set to the Trash. Its files stay.
   */
  protected function handle_icons_trash() {
    $set = $this->get_posted_set();

    wp_trash_post(absint($this->post_text('set_id')));
    $this->changed();
    /* translators: %s: pack name */
    $this->succeed(sprintf(__('%s moved to the Trash.', 'sitecraft'), $set['label']));
  }

  /**
   * Bring a set back from the Trash.
   */
  protected function handle_icons_restore() {
    $id = $this->get_trashed_id();

    wp_untrash_post($id);
    // WordPress restores as a draft.
    wp_publish_post($id);
    $this->changed();
    $this->succeed(__('Icon pack restored.', 'sitecraft'));
  }

  /**
   * Delete a trashed set for good.
   */
  protected function handle_icons_delete() {
    $this->return_args = ['view' => 'trash'];

    wp_delete_post($this->get_trashed_id(), true);
    $this->changed();
    $this->succeed(__('Icon pack deleted permanently.', 'sitecraft'));
  }

  /**
   * ID of the trashed set the form refers to.
   *
   * @return int
   */
  private function get_trashed_id() {
    $id = absint($this->post_text('set_id'));

    if (! isset($this->icons->query_sets('trash')[$id])) {
      $this->fail(__('Icon pack not found in the Trash.', 'sitecraft'));
    }

    return $id;
  }

  /**
   * The set the form refers to.
   *
   * @return array
   */
  private function get_posted_set() {
    $sets = $this->icons->get_sets();
    $id   = absint($this->post_text('set_id'));

    if (! isset($sets[$id])) {
      $this->fail(__('Icon pack not found.', 'sitecraft'));
    }

    return $sets[$id];
  }

  /**
   * Refresh caches after a change.
   */
  private function changed() {
    $this->icons->flush();
    self::clear_elementor_cache();
  }
}
