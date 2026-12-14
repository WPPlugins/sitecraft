<?php

/**
 * Custom Fonts admin screen.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Fonts;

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
   * Font store.
   *
   * @var Custom_Fonts
   */
  private $fonts;

  /**
   * Uploads of this request that were already in the library.
   *
   * @var int
   */
  private $reused = 0;

  /**
   * Constructor.
   *
   * @param Custom_Fonts $fonts Font store.
   */
  public function __construct(Custom_Fonts $fonts) {
    $this->fonts = $fonts;
    $this->init_page(['font_save', 'font_trash', 'font_restore', 'font_delete']);
  }

  protected function slug() {
    return 'sitecraft-fonts';
  }

  protected function title() {
    return __('Custom Fonts', 'sitecraft');
  }

  /**
   * Also load the Media Library picker.
   *
   * @param string $hook Current admin page hook.
   */
  public function enqueue_assets($hook) {
    parent::enqueue_assets($hook);

    if ('sitecraft_page_' . $this->slug() === $hook) {
      wp_enqueue_media();
    }
  }

  protected function header_action() {
    return [__('Add New Font', 'sitecraft'), $this->url(['font' => 'new'])];
  }

  /**
   * The font list, or the editor for one font.
   */
  protected function render_content() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only selects which screen to show.
    $current = isset($_GET['font']) ? sanitize_key(wp_unslash($_GET['font'])) : '';

    if ('new' === $current) {
      $this->print_editor('', ['id' => 0, 'variants' => [], 'everywhere' => false]);
      return;
    }

    foreach ($this->fonts->get_families() as $family => $data) {
      if ((int) $current === $data['id']) {
        $this->print_face($family);
        $this->print_editor($family, $data);
        return;
      }
    }

    $trash = $this->is_trash_view();

    $this->print_tabs(__('All Fonts', 'sitecraft'), count($this->fonts->get_families()), count($this->fonts->get_posts_by_status('trash')), $trash);

    if ($trash) {
      $this->print_trash();
    } else {
      $this->print_list();
    }
  }

  /**
   * Fonts in the Trash.
   */
  private function print_trash() {
    $posts = $this->fonts->get_posts_by_status('trash');

    if (! $posts) {
      echo '<div class="sc-library__card sc-library__empty"><p>' . esc_html__('The Trash is empty.', 'sitecraft') . '</p></div>';
      return;
    }

    foreach ($posts as $post) :
      ?>
      <div class="sc-library__card sc-library__font">
        <div class="sc-library__aa">Aa</div>
        <div class="sc-library__font-main">
          <h2><?php echo esc_html($post->post_title); ?></h2>
          <p class="description"><?php esc_html_e('Not offered in Elementor while it is in the Trash.', 'sitecraft'); ?></p>
        </div>
        <div class="sc-library__actions">
          <?php $this->open_form('font_restore', ['font_id' => $post->ID]); ?>
            <button type="submit" class="button button-primary"><?php esc_html_e('Restore', 'sitecraft'); ?></button>
          </form>
          <?php $this->open_form('font_delete', ['font_id' => $post->ID], ['data-sc-confirm' => __('Delete this font permanently? Files uploaded for it are removed from the Media Library. Files you picked from the library stay.', 'sitecraft')]); ?>
            <button type="submit" class="button-link button-link-delete"><?php esc_html_e('Delete permanently', 'sitecraft'); ?></button>
          </form>
        </div>
      </div>
      <?php
    endforeach;
  }

  /**
   * Print the @font-face rules of a family for the previews.
   *
   * @param string $family Family name.
   */
  private function print_face($family) {
    // The family name is restricted by sanitize_family() and the URLs are escaped when built.
    echo '<style>' . wp_strip_all_tags($this->fonts->get_font_face_css($family)) . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  }

  /**
   * All fonts.
   */
  private function print_list() {
    $families = $this->fonts->get_families();

    if (! $families) :
      ?>
      <div class="sc-library__card sc-library__empty">
        <p class="sc-library__aa">Aa</p>
        <h2><?php esc_html_e('No fonts yet', 'sitecraft'); ?></h2>
        <p><?php esc_html_e('Upload your own fonts, then pick them in any Elementor typography control.', 'sitecraft'); ?></p>
        <p><a class="button button-primary" href="<?php echo esc_url($this->url(['font' => 'new'])); ?>"><?php esc_html_e('Add new font', 'sitecraft'); ?></a></p>
      </div>
      <?php
      return;
    endif;
    ?>
    <p>
      <label class="screen-reader-text" for="sc-font-preview-text"><?php esc_html_e('Preview text', 'sitecraft'); ?></label>
      <input type="text" id="sc-font-preview-text" class="sc-library__text" data-sc-preview-input value="<?php esc_attr_e('The quick brown fox jumps over the lazy dog', 'sitecraft'); ?>">
    </p>
    <?php
    foreach ($families as $family => $data) :
      $this->print_face($family);
      $edit  = $this->url(['font' => $data['id']]);
      $first = $data['variants']['400-normal'] ?? reset($data['variants']);
      $style = $first ? sprintf('font-family:"%s";font-weight:%d;font-style:%s', $family, $first['weight'], $first['style']) : '';
      ?>
      <div class="sc-library__card sc-library__font">
        <div class="sc-library__aa" style="<?php echo esc_attr($style); ?>">Aa</div>
        <div class="sc-library__font-main">
          <h2><a href="<?php echo esc_url($edit); ?>"><?php echo esc_html($family); ?></a></h2>
          <p class="sc-library__sample" data-sc-preview style="<?php echo esc_attr($style); ?>">
            <?php esc_html_e('The quick brown fox jumps over the lazy dog', 'sitecraft'); ?>
          </p>
          <p class="sc-library__tags">
            <?php foreach ($data['variants'] as $variant) : ?>
              <span><?php echo esc_html($variant['weight'] . ('italic' === $variant['style'] ? ' ' . __('Italic', 'sitecraft') : '')); ?></span>
            <?php endforeach; ?>
            <?php if ($data['everywhere']) : ?>
              <span class="is-accent"><?php esc_html_e('Every page', 'sitecraft'); ?></span>
            <?php endif; ?>
          </p>
        </div>
        <div class="sc-library__actions">
          <a class="button" href="<?php echo esc_url($edit); ?>"><?php esc_html_e('Edit', 'sitecraft'); ?></a>
          <?php $this->print_trash_form($data['id']); ?>
        </div>
      </div>
      <?php
    endforeach;
  }

  /**
   * "Move to Trash" button of a family.
   *
   * @param int $font_id Family post ID.
   */
  private function print_trash_form($font_id) {
    $this->open_form('font_trash', ['font_id' => $font_id]);
    ?>
      <button type="submit" class="button-link button-link-delete"><?php esc_html_e('Move to Trash', 'sitecraft'); ?></button>
    </form>
    <?php
  }

  /**
   * Editor of one family.
   *
   * @param string $family Family name, empty for a new font.
   * @param array  $data   Family data.
   */
  private function print_editor($family, array $data) {
    $variants = $data['variants'];
    ?>
    <a class="sc-library__back" href="<?php echo esc_url($this->url()); ?>">
      <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
      <?php esc_html_e('All Fonts', 'sitecraft'); ?>
    </a>

    <?php
    $this->open_form('font_save', ['font_id' => $data['id']], [
      'id'                => 'sc-font-form',
      'data-sc-font-form' => '',
      'data-max-files'    => (int) ini_get('max_file_uploads'),
      'data-max-size'     => Custom_Fonts::MAX_FILE_SIZE,
      'data-max-total'    => (int) wp_convert_hr_to_bytes((string) ini_get('post_max_size')),
    ]);
    ?>
    <div class="sc-library__editor">
      <div class="sc-library__main">
        <div class="sc-library__card">
          <label class="sc-library__label" for="sc-font-family"><?php esc_html_e('Font family name', 'sitecraft'); ?></label>
          <?php if ($data['id']) : ?>
            <input type="text" id="sc-font-family" class="sc-library__name" value="<?php echo esc_attr($family); ?>" readonly>
            <p class="description"><?php esc_html_e('The name cannot change, because your pages refer to the font by it.', 'sitecraft'); ?></p>
          <?php else : ?>
            <input type="text" id="sc-font-family" class="sc-library__name" name="family" maxlength="64" required placeholder="<?php esc_attr_e('Filled in from your files, e.g. Brand Sans', 'sitecraft'); ?>">
          <?php endif; ?>

          <div class="sc-library__dropzone" data-sc-dropzone>
            <span class="dashicons dashicons-upload"></span>
            <strong><?php esc_html_e('Drop your font files here', 'sitecraft'); ?></strong>
            <span><?php esc_html_e('Add a whole family at once. Weight and style are read from the file names.', 'sitecraft'); ?></span>
            <div class="sc-library__sources">
              <label class="sc-btn sc-btn-secondary">
                <?php esc_html_e('Upload files', 'sitecraft'); ?>
                <input type="file" class="screen-reader-text" accept=".woff2,.woff,.ttf,.otf" multiple data-sc-bulk>
              </label>
              <button type="button" class="sc-btn sc-btn-secondary" data-sc-library data-title="<?php esc_attr_e('Choose font files', 'sitecraft'); ?>" data-button="<?php esc_attr_e('Use these files', 'sitecraft'); ?>">
                <?php esc_html_e('Choose from Media Library', 'sitecraft'); ?>
              </button>
            </div>
            <small>
              <?php
              /* translators: 1: file size 2: number of files */
              echo esc_html(sprintf(__('WOFF2, WOFF, TTF or OTF. Up to %1$s per file and %2$d files per save.', 'sitecraft'), size_format(min(Custom_Fonts::MAX_FILE_SIZE, wp_max_upload_size())), (int) ini_get('max_file_uploads')));
              ?>
            </small>
          </div>
          <div class="sc-library__message" data-sc-message role="status" aria-live="polite"></div>
        </div>

        <div class="sc-library__toolbar">
          <input type="text" class="sc-library__text" data-sc-preview-input aria-label="<?php esc_attr_e('Preview text', 'sitecraft'); ?>" value="<?php esc_attr_e('The quick brown fox jumps over the lazy dog', 'sitecraft'); ?>">
          <input type="range" min="14" max="72" value="32" data-sc-preview-size aria-label="<?php esc_attr_e('Preview size', 'sitecraft'); ?>">
        </div>

        <div data-sc-variants data-next="<?php echo esc_attr(max(1, count($variants))); ?>">
          <?php
          $index = 0;
          foreach ($variants as $key => $variant) {
            $this->print_variant($index++, $family, $key, $variant);
          }

          if (! $variants) {
            $this->print_variant(0, $family);
          }
          ?>
        </div>

        <button type="button" class="sc-library__add" data-sc-add-variant>+ <?php esc_html_e('Add variation', 'sitecraft'); ?></button>

        <template data-sc-variant-template>
          <?php $this->print_variant('__i__', $family); ?>
        </template>
      </div>

      <div class="sc-library__side">
        <div class="sc-library__card">
          <h2><?php esc_html_e('Settings', 'sitecraft'); ?></h2>
          <label class="sc-library__switch">
            <input type="checkbox" name="everywhere" value="1" <?php checked($data['everywhere']); ?>>
            <span><?php esc_html_e('Load on every page', 'sitecraft'); ?></span>
          </label>
          <p class="description"><?php esc_html_e('Only needed to use the font in your own CSS. Elementor loads it by itself.', 'sitecraft'); ?></p>
          <p><button type="submit" class="sc-btn sc-btn-primary"><?php echo esc_html($data['id'] ? __('Save font', 'sitecraft') : __('Add font', 'sitecraft')); ?></button></p>
          <?php if ($data['id']) : ?>
            <p class="sc-library__trash"><button type="submit" form="sc-trash-form" class="button-link button-link-delete"><?php esc_html_e('Move to Trash', 'sitecraft'); ?></button></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    </form>
    <?php
    if ($data['id']) {
      $this->open_form('font_trash', ['font_id' => $data['id']], ['id' => 'sc-trash-form']);
      echo '</form>';
    }
  }

  /**
   * One variation card.
   *
   * @param int|string $index   Row number, or a placeholder in the template.
   * @param string     $family  Family name.
   * @param string     $key     Key of a stored variant.
   * @param array      $variant Stored variant.
   */
  private function print_variant($index, $family, $key = '', array $variant = []) {
    $name    = 'variants[' . $index . ']';
    $weight  = $variant['weight'] ?? 400;
    $style   = $variant['style'] ?? 'normal';
    $labels  = [
      100 => __('Thin', 'sitecraft'),
      200 => __('Extra Light', 'sitecraft'),
      300 => __('Light', 'sitecraft'),
      400 => __('Regular', 'sitecraft'),
      500 => __('Medium', 'sitecraft'),
      600 => __('Semi Bold', 'sitecraft'),
      700 => __('Bold', 'sitecraft'),
      800 => __('Extra Bold', 'sitecraft'),
      900 => __('Black', 'sitecraft'),
    ];
    $preview = $key ? sprintf('font-family:"%s";font-weight:%d;font-style:%s', $family, $weight, $style) : '';
    ?>
    <div class="sc-library__card sc-library__variant" data-sc-variant data-key="<?php echo esc_attr($key); ?>">
      <input type="hidden" name="<?php echo esc_attr($name); ?>[original]" value="<?php echo esc_attr($key); ?>">
      <div class="sc-library__variant-head">
        <select name="<?php echo esc_attr($name); ?>[weight]" aria-label="<?php esc_attr_e('Weight', 'sitecraft'); ?>" data-sc-weight>
          <?php foreach ($labels as $value => $label) : ?>
            <option value="<?php echo esc_attr($value); ?>" <?php selected($weight, $value); ?>><?php echo esc_html($value . ' – ' . $label); ?></option>
          <?php endforeach; ?>
        </select>
        <select name="<?php echo esc_attr($name); ?>[style]" aria-label="<?php esc_attr_e('Style', 'sitecraft'); ?>" data-sc-style>
          <option value="normal" <?php selected($style, 'normal'); ?>><?php esc_html_e('Normal', 'sitecraft'); ?></option>
          <option value="italic" <?php selected($style, 'italic'); ?>><?php esc_html_e('Italic', 'sitecraft'); ?></option>
        </select>
        <button type="button" class="sc-library__remove" data-sc-remove-variant aria-label="<?php esc_attr_e('Remove variation', 'sitecraft'); ?>">
          <span class="dashicons dashicons-trash"></span>
        </button>
      </div>

      <p class="sc-library__sample" data-sc-preview style="<?php echo esc_attr($preview); ?>">
        <?php esc_html_e('The quick brown fox jumps over the lazy dog', 'sitecraft'); ?>
      </p>

      <div class="sc-library__slots">
        <?php foreach (array_keys(Custom_Fonts::FORMATS) as $format) : ?>
          <?php
          $attachment = $variant['files'][$format] ?? 0;
          $file       = $attachment ? wp_basename((string) get_attached_file($attachment)) : '';
          ?>
          <div class="sc-library__slot<?php echo $file ? ' is-filled' : ''; ?>" data-sc-slot="<?php echo esc_attr($format); ?>" data-stored="<?php echo esc_attr($file); ?>">
            <label class="sc-library__pick">
              <b><?php echo esc_html(strtoupper($format)); ?></b>
              <span data-sc-file data-empty="<?php esc_attr_e('Add file', 'sitecraft'); ?>" title="<?php echo esc_attr($file); ?>"><?php echo esc_html($file ? $file : __('Add file', 'sitecraft')); ?></span>
              <input type="file" class="screen-reader-text" name="<?php echo esc_attr('file_' . $index . '_' . $format); ?>" accept=".<?php echo esc_attr($format); ?>" data-sc-input>
            </label>
            <button type="button" class="sc-library__from" data-sc-library data-format="<?php echo esc_attr($format); ?>" data-title="<?php esc_attr_e('Choose a font file', 'sitecraft'); ?>" data-button="<?php esc_attr_e('Use this file', 'sitecraft'); ?>" aria-label="<?php
            /* translators: %s: file format */
            echo esc_attr(sprintf(__('Choose a %s file from the Media Library', 'sitecraft'), strtoupper($format)));
            ?>" title="<?php esc_attr_e('Media Library', 'sitecraft'); ?>"><span class="dashicons dashicons-admin-media" aria-hidden="true"></span></button>
            <input type="hidden" name="<?php echo esc_attr($name . '[library][' . $format . ']'); ?>" data-sc-picked disabled>
            <button type="button" class="sc-library__clear" data-sc-clear aria-label="<?php
            /* translators: %s: file format */
            echo esc_attr(sprintf(__('Remove %s file', 'sitecraft'), strtoupper($format)));
            ?>">&times;</button>
            <input type="hidden" name="<?php echo esc_attr($name); ?>[remove][]" value="<?php echo esc_attr($format); ?>" data-sc-removed disabled>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
  }

  /**
   * Create or update a family from the editor.
   */
  protected function handle_font_save() {
    $font_id = absint($this->post_text('font_id'));

    if ($font_id) {
      $font = $this->get_posted_font();

      if ('publish' !== $font->post_status) {
        $this->fail(__('Restore this font from the Trash before editing it.', 'sitecraft'));
      }

      $family            = $font->post_title;
      $this->return_args = ['font' => $font->ID];
    } else {
      $this->return_args = ['font' => 'new'];
      $family            = Custom_Fonts::sanitize_family($this->post_text('family'));

      if ('' === $family) {
        $this->fail(__('Enter a family name using letters, numbers, spaces, hyphens or underscores.', 'sitecraft'));
      }

      foreach (array_keys($this->fonts->get_families()) as $existing) {
        if (0 === strcasecmp($existing, $family)) {
          $this->fail(__('A font with this name already exists. Edit it to add variations.', 'sitecraft'));
        }
      }

      foreach ($this->fonts->get_posts_by_status('trash') as $trashed) {
        if (0 === strcasecmp($trashed->post_title, $family)) {
          $this->fail(__('A font with this name is in the Trash. Restore it, or delete it permanently first.', 'sitecraft'));
        }
      }
    }

    // Everything is checked before anything is stored or deleted.
    $old  = $font_id ? get_post_meta($font_id, Custom_Fonts::META_VARIANTS, true) : [];
    $plan = $this->read_plan(is_array($old) ? $old : []);

    if (! $plan) {
      $this->fail($font_id
        ? __('Keep at least one variation with a file, or delete the font.', 'sitecraft')
        : __('Choose at least one font file.', 'sitecraft'));
    }

    if (! $font_id) {
      $font_id = wp_insert_post([
        'post_type'   => Custom_Fonts::POST_TYPE,
        'post_status' => 'publish',
        'post_title'  => $family,
      ], true);

      if (is_wp_error($font_id)) {
        $this->fail($font_id->get_error_message());
      }
    }

    $error = $this->store_plan($font_id, $family, is_array($old) ? $old : [], $plan);

    if ($error) {
      if ('new' === $this->return_args['font']) {
        wp_delete_post($font_id, true);
      }
      $this->fail($error);
    }

    update_post_meta($font_id, Custom_Fonts::META_EVERYWHERE, $this->post_text('everywhere') ? 1 : 0);

    $this->return_args = ['font' => $font_id];
    $this->changed();
    /* translators: %s: font family */
    $message = sprintf(__('%s saved.', 'sitecraft'), $family);

    if ($this->reused) {
      $message .= ' ' . sprintf(
        /* translators: %d: number of files */
        _n('%d file was already in the Media Library and was reused.', '%d files were already in the Media Library and were reused.', $this->reused, 'sitecraft'),
        $this->reused
      );
    }

    $this->succeed($message);
  }

  /**
   * Move a family to the Trash. Its files stay.
   */
  protected function handle_font_trash() {
    $font = $this->get_posted_font();

    wp_trash_post($font->ID);
    $this->changed();
    /* translators: %s: font family */
    $this->succeed(sprintf(__('%s moved to the Trash.', 'sitecraft'), $font->post_title));
  }

  /**
   * Bring a family back from the Trash.
   */
  protected function handle_font_restore() {
    $font = $this->get_posted_font();

    if ('trash' === $font->post_status) {
      wp_untrash_post($font->ID);
      // WordPress restores as a draft.
      wp_publish_post($font->ID);
      $this->changed();
    }

    /* translators: %s: font family */
    $this->succeed(sprintf(__('%s restored.', 'sitecraft'), $font->post_title));
  }

  /**
   * Delete a trashed family for good.
   */
  protected function handle_font_delete() {
    $font = $this->get_posted_font();

    $this->return_args = ['view' => 'trash'];

    if ('trash' !== $font->post_status) {
      $this->fail(__('Move the font to the Trash first.', 'sitecraft'));
    }

    wp_delete_post($font->ID, true);
    $this->changed();
    $this->succeed(__('Font deleted permanently.', 'sitecraft'));
  }

  /**
   * The family the form refers to.
   *
   * @return \WP_Post
   */
  private function get_posted_font() {
    $post = get_post(absint($this->post_text('font_id')));

    if (! $post || Custom_Fonts::POST_TYPE !== $post->post_type) {
      $this->fail(__('Font not found.', 'sitecraft'));
    }

    return $post;
  }

  /**
   * Work out the variants the editor asks for.
   *
   * @param array $old Stored variants.
   * @return array Variant key => [weight, style, keep => format => attachment ID, upload => format => $_FILES entry].
   */
  private function read_plan(array $old) {
    $plan = [];
    $seen = [];

    // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- Nonce checked in check_request(); each value is validated below.
    $rows    = isset($_POST['variants']) && is_array($_POST['variants']) ? wp_unslash($_POST['variants']) : [];
    $deleted = isset($_POST['deleted']) && is_array($_POST['deleted']) ? array_map('sanitize_key', wp_unslash($_POST['deleted'])) : [];

    foreach ($rows as $index => $row) {
      $index    = absint($index);
      $weight   = absint($row['weight'] ?? 0);
      $style    = 'italic' === ($row['style'] ?? '') ? 'italic' : 'normal';
      $original = sanitize_key($row['original'] ?? '');

      if ($weight < 100 || $weight > 900 || $weight % 100) {
        continue;
      }

      $keep = $old[$original]['files'] ?? [];

      foreach ((array) ($row['remove'] ?? []) as $format) {
        unset($keep[sanitize_key($format)]);
      }

      $upload = [];

      foreach (array_keys(Custom_Fonts::FORMATS) as $format) {
        $picked = absint($row['library'][$format] ?? 0);

        if ($picked) {
          $path = 'attachment' === get_post_type($picked) ? (string) get_attached_file($picked) : '';

          if (! $path || ! self::is_font_file($path, $format)) {
            /* translators: %s: format */
            $this->fail(sprintf(__('The file chosen from the Media Library is not a %s font.', 'sitecraft'), strtoupper($format)));
          }

          $keep[$format] = $picked;
        }

        $file = $_FILES['file_' . $index . '_' . $format] ?? null;

        if (! $file || UPLOAD_ERR_NO_FILE === $file['error']) {
          continue;
        }

        $label = sanitize_file_name($file['name']);

        if (UPLOAD_ERR_OK !== $file['error'] || $file['size'] > Custom_Fonts::MAX_FILE_SIZE) {
          /* translators: %s: file name */
          $this->fail(sprintf(__('%s could not be uploaded or is larger than 5 MB.', 'sitecraft'), $label));
        }

        if (! self::is_font_file($file['tmp_name'], $format)) {
          /* translators: 1: file name 2: format */
          $this->fail(sprintf(__('%1$s is not a %2$s font.', 'sitecraft'), $label, strtoupper($format)));
        }

        $upload[$format] = $file;
        unset($keep[$format]);
      }

      $seen[$original] = true;

      // A card without any file is dropped.
      if (! $keep && ! $upload) {
        continue;
      }

      $key = $weight . '-' . $style;

      if (isset($plan[$key])) {
        $this->fail(__('Two variations have the same weight and style.', 'sitecraft'));
      }

      $plan[$key] = compact('weight', 'style', 'keep', 'upload');
    }
    // phpcs:enable

    // A stored variant the form did not mention stays, unless it was removed.
    foreach ($old as $key => $variant) {
      if (isset($seen[$key]) || in_array($key, $deleted, true)) {
        continue;
      }

      if (isset($plan[$key])) {
        $this->fail(__('Two variations have the same weight and style.', 'sitecraft'));
      }

      $plan[$key] = [
        'weight' => $variant['weight'],
        'style'  => $variant['style'],
        'keep'   => $variant['files'],
        'upload' => [],
      ];
    }

    return $plan;
  }

  /**
   * Check the first bytes of a file against its extension.
   *
   * @param string $path      File path.
   * @param string $extension Lower-case extension.
   * @return bool
   */
  public static function is_font_file($path, $extension) {
    if (! is_readable($path)) {
      return false;
    }

    return self::has_signature((string) file_get_contents($path, false, null, 0, 4), $extension); // phpcs:ignore WordPress.WP.AlternativeFunctions -- local uploaded file.
  }

  /**
   * Whether four leading bytes belong to the given font format.
   *
   * @param string $head      First four bytes.
   * @param string $extension Lower-case extension.
   * @return bool
   */
  public static function has_signature($head, $extension) {
    $signatures = [
      'woff2' => ['wOF2'],
      'woff'  => ['wOFF'],
      'ttf'   => ["\x00\x01\x00\x00", 'true', 'OTTO'],
      'otf'   => ['OTTO', "\x00\x01\x00\x00"],
    ];

    return isset($signatures[$extension]) && in_array($head, $signatures[$extension], true);
  }

  /**
   * Move the new files into the uploads folder, save the variants, then delete unused files.
   *
   * @param int    $font_id Family post ID.
   * @param string $family  Family name.
   * @param array  $old     Stored variants.
   * @param array  $plan    Result of read_plan().
   * @return string Error message, or an empty string.
   */
  private function store_plan($font_id, $family, array $old, array $plan) {
    require_once ABSPATH . 'wp-admin/includes/file.php';

    $slug     = sanitize_title($family);
    $slug     = preg_match('/^[a-z0-9\-_]+$/', $slug) ? $slug : 'font-' . $font_id;
    $variants = [];
    $added    = [];

    foreach ($plan as $key => $variant) {
      $files = $variant['keep'];

      foreach ($variant['upload'] as $extension => $file) {
        $existing = $this->fonts->find_same_file($file['tmp_name'], $extension);

        if ($existing) {
          $files[$extension] = $existing;
          ++$this->reused;
          continue;
        }

        $file['name'] = sprintf('%s-%s.%s', $slug, $key, $extension);

        // The content was checked in read_plan(); WordPress has no reliable MIME test for fonts.
        $moved = wp_handle_upload($file, ['test_form' => false, 'test_type' => false]);

        if (isset($moved['error'])) {
          $this->fonts->release_files($font_id, $added);
          return $moved['error'];
        }

        $attachment_id = wp_insert_attachment([
          'post_title'     => $family . ' ' . $key . ' ' . $extension,
          'post_mime_type' => 'font/' . $extension,
          'post_status'    => 'inherit',
        ], $moved['file'], $font_id, true);

        if (is_wp_error($attachment_id)) {
          wp_delete_file($moved['file']);
          $this->fonts->release_files($font_id, $added);
          return $attachment_id->get_error_message();
        }

        $files[$extension] = $attachment_id;
        $added[]           = $attachment_id;
      }

      $variants[$key] = [
        'weight' => $variant['weight'],
        'style'  => $variant['style'],
        'files'  => $files,
      ];
    }

    ksort($variants);
    update_post_meta($font_id, Custom_Fonts::META_VARIANTS, $variants);

    $used = [];
    foreach ($variants as $variant) {
      $used = array_merge($used, array_values($variant['files']));
    }

    foreach ($old as $variant) {
      $this->fonts->release_files($font_id, array_diff($variant['files'], $used));
    }

    return '';
  }

  /**
   * Refresh caches after the list of fonts or files changed.
   */
  private function changed() {
    $this->fonts->flush();
    self::clear_elementor_cache();
  }
}
