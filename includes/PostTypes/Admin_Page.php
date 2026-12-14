<?php

/**
 * Post Type Builder admin screen.
 *
 * @package SiteCraft
 */

namespace SiteCraft\PostTypes;

use SiteCraft\Admin\Library_Page;
use SiteCraft\Builder\Theme_Builder;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Admin page class.
 */
class Admin_Page extends Library_Page {

  /**
   * Store.
   *
   * @var Post_Types
   */
  private $store;

  /**
   * Constructor.
   *
   * @param Post_Types $store Definition store.
   */
  public function __construct(Post_Types $store) {
    $this->store = $store;
    $this->init_page([
      'pt_save',
      'pt_delete',
      'pt_toggle',
      'pt_duplicate',
      'pt_design',
      'pt_preset',
      'pt_import',
      'pt_export',
    ]);
  }

  protected function slug() {
    return 'sitecraft-post-types';
  }

  protected function title() {
    return __('CPT Builder', 'sitecraft');
  }

  /**
   * Load the screen's own assets too.
   *
   * @param string $hook Current admin page hook.
   */
  public function enqueue_assets($hook) {
    parent::enqueue_assets($hook);

    if ('sitecraft_page_' . $this->slug() !== $hook) {
      return;
    }

    wp_enqueue_style('sitecraft-post-types', SITECRAFT_ASSETS_URL . 'css/admin/post-types.min.css', ['sitecraft-library-page'], SITECRAFT_VERSION);
    wp_enqueue_script('sitecraft-post-types', SITECRAFT_ASSETS_URL . 'js/admin/post-types.min.js', ['jquery'], SITECRAFT_VERSION, true);
    global $wp_rewrite;

    wp_localize_script('sitecraft-post-types', 'sitecraftPostTypes', [
      'home'    => trailingslashit(home_url()),
      'front'   => ltrim($wp_rewrite->front, '/'),
      'pretty'  => (bool) get_option('permalink_structure'),
      // %S and %P stand for the names; a lowercased %p marks a lowercase plural.
      'labels'  => [
        'post_type' => Post_Types::generated_labels('post_type', '%S', '%P'),
        'taxonomy'  => Post_Types::generated_labels('taxonomy', '%S', '%P'),
      ],
      'items'   => [__('Item', 'sitecraft'), __('Items', 'sitecraft')],
      'icons'   => self::icons(),
      'example' => __('sample', 'sitecraft'),
    ]);
  }

  /**
   * ============================================================
   * ROUTING
   * ============================================================
   */

  /**
   * Current tab.
   *
   * @return string post-types, taxonomies, presets or tools.
   */
  private function current_tab() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only selects which screen to show.
    $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'post-types';
    return in_array($tab, ['post-types', 'taxonomies', 'presets', 'tools'], true) ? $tab : 'post-types';
  }

  /**
   * The key being edited, or "new".
   *
   * @return string Empty for the list.
   */
  private function current_edit() {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only selects which screen to show.
    return isset($_GET['edit']) ? sanitize_key(wp_unslash($_GET['edit'])) : '';
  }

  protected function header_action() {
    $tab = $this->current_tab();

    if ('' !== $this->current_edit()) {
      return null;
    }

    if ('taxonomies' === $tab) {
      return [__('Add New Taxonomy', 'sitecraft'), $this->url(['tab' => 'taxonomies', 'edit' => 'new'])];
    }

    if ('post-types' === $tab) {
      return [__('Add New Post Type', 'sitecraft'), $this->url(['edit' => 'new'])];
    }

    return null;
  }

  /**
   * The list, or an editor.
   */
  protected function render_content() {
    $tab  = $this->current_tab();
    $edit = $this->current_edit();

    if ('' !== $edit && in_array($tab, ['post-types', 'taxonomies'], true)) {
      if ('taxonomies' === $tab) {
        $this->print_taxonomy_editor($edit);
      } else {
        $this->print_post_type_editor($edit);
      }
      return;
    }

    $this->print_nav($tab);
    $this->print_section_head($tab);

    switch ($tab) {
      case 'taxonomies':
        $this->print_taxonomy_list();
        break;
      case 'presets':
        $this->print_presets();
        break;
      case 'tools':
        $this->print_tools();
        break;
      default:
        $this->print_post_type_list();
    }
  }

  /**
   * Top navigation.
   *
   * @param string $current Current tab.
   */
  private function print_nav($current) {
    $tabs = [
      'post-types' => [__('Post Types', 'sitecraft'), count($this->store->get_post_types()), 'dashicons-admin-post'],
      'taxonomies' => [__('Taxonomies', 'sitecraft'), count($this->store->get_taxonomies()), 'dashicons-tag'],
      'presets'    => [__('Presets', 'sitecraft'), null, 'dashicons-screenoptions'],
      'tools'      => [__('Import / Export', 'sitecraft'), null, 'dashicons-database'],
    ];
    ?>
    <nav class="sc-pt__nav" aria-label="<?php esc_attr_e('CPT Builder sections', 'sitecraft'); ?>">
      <?php foreach ($tabs as $slug => $tab) : ?>
        <a href="<?php echo esc_url($this->url('post-types' === $slug ? [] : ['tab' => $slug])); ?>" <?php echo $slug === $current ? 'class="is-current" aria-current="page"' : ''; ?>>
          <span class="dashicons <?php echo esc_attr($tab[2]); ?>" aria-hidden="true"></span>
          <?php echo esc_html($tab[0]); ?>
          <?php if (null !== $tab[1]) : ?>
            <span><?php echo esc_html($tab[1]); ?></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php
  }

  /**
   * Title, short explanation and totals of a tab.
   *
   * @param string $tab Current tab.
   */
  private function print_section_head($tab) {
    $sections = [
      'post-types' => [__('Post Types', 'sitecraft'), __('Content types of your own, such as projects, team members or events.', 'sitecraft'), $this->store->get_post_types()],
      'taxonomies' => [__('Taxonomies', 'sitecraft'), __('Categories and tags that group the items of your post types.', 'sitecraft'), $this->store->get_taxonomies()],
      'presets'    => [__('Presets', 'sitecraft'), __('One click creates a post type with its taxonomies. You can change everything afterwards.', 'sitecraft'), []],
      'tools'      => [__('Import / Export', 'sitecraft'), __('Move your setup to another site, or keep it as plain PHP.', 'sitecraft'), []],
    ];

    list($title, $text, $items) = $sections[$tab];
    $active = count(array_filter($items, function ($item) {
      return ! empty($item['active']);
    }));
    ?>
    <div class="sc-pt__head">
      <div>
        <h2><?php echo esc_html($title); ?></h2>
        <p><?php echo esc_html($text); ?></p>
      </div>
      <?php if ($items) : ?>
        <ul class="sc-pt__stats">
          <li><b><?php echo esc_html(number_format_i18n(count($items))); ?></b> <?php esc_html_e('total', 'sitecraft'); ?></li>
          <li class="is-on"><b><?php echo esc_html(number_format_i18n($active)); ?></b> <?php esc_html_e('active', 'sitecraft'); ?></li>
        </ul>
      <?php endif; ?>
    </div>
    <?php
  }

  /**
   * ============================================================
   * LISTS
   * ============================================================
   */

  /**
   * All post types.
   */
  private function print_post_type_list() {
    $items = $this->store->get_post_types();

    if (! $items) {
      $this->print_empty(
        'dashicons-admin-post',
        __('No post types yet', 'sitecraft'),
        __('Create a post type for projects, team members, events or anything else, then design it with Theme Builder. Or start from a preset.', 'sitecraft'),
        [
          [__('Add New Post Type', 'sitecraft'), $this->url(['edit' => 'new']), true],
          [__('Browse presets', 'sitecraft'), $this->url(['tab' => 'presets']), false],
        ]
      );
      $this->print_steps();
      return;
    }
    ?>
    <div class="sc-pt__grid">
      <?php
      foreach ($items as $key => $def) :
        $def   = array_merge(Post_Types::post_type_defaults(), $def, ['key' => $key]);
        $edit  = $this->url(['edit' => $key]);
        $count = $this->store->count_posts($key);
        ?>
        <div class="sc-library__card sc-pt__item<?php echo $def['active'] ? '' : ' is-off'; ?>">
          <div class="sc-pt__item-head">
            <span class="sc-pt__icon"><span class="dashicons <?php echo esc_attr($def['icon']); ?>"></span></span>
            <div class="sc-pt__item-title">
              <h2><a href="<?php echo esc_url($edit); ?>"><?php echo esc_html($def['plural']); ?></a></h2>
              <code><?php echo esc_html($key); ?></code>
            </div>
            <?php $this->print_toggle('pt_toggle', $key, $def['active']); ?>
          </div>
          <?php if ('' !== $def['description']) : ?>
            <p class="description"><?php echo esc_html($def['description']); ?></p>
          <?php endif; ?>
          <p class="sc-library__tags">
            <span><?php echo esc_html(sprintf(
              /* translators: %d: number of items */
              _n('%d item', '%d items', $count, 'sitecraft'),
              $count
            )); ?></span>
            <?php if ($def['has_archive']) : ?><span><?php esc_html_e('Archive', 'sitecraft'); ?></span><?php endif; ?>
            <?php if ($def['hierarchical']) : ?><span><?php esc_html_e('Hierarchical', 'sitecraft'); ?></span><?php endif; ?>
            <?php if (! $def['public']) : ?><span><?php esc_html_e('Private', 'sitecraft'); ?></span><?php endif; ?>
            <?php if ($def['show_in_rest']) : ?><span><?php esc_html_e('REST', 'sitecraft'); ?></span><?php endif; ?>
            <?php foreach ($this->taxonomies_of($key) as $tax_key => $tax) : ?>
              <span class="is-accent"><?php echo esc_html($tax['plural']); ?></span>
            <?php endforeach; ?>
          </p>
          <div class="sc-library__actions sc-pt__actions">
            <a class="button" href="<?php echo esc_url($edit); ?>"><?php esc_html_e('Edit', 'sitecraft'); ?></a>
            <?php if ($def['active'] && $def['public']) : ?>
              <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=' . $key)); ?>"><?php esc_html_e('View items', 'sitecraft'); ?></a>
            <?php endif; ?>
            <?php $this->open_form('pt_duplicate', ['kind' => 'post_type', 'key' => $key]); ?>
              <button type="submit" class="button-link"><?php esc_html_e('Duplicate', 'sitecraft'); ?></button>
            </form>
            <?php $this->print_delete_form('post_type', $key); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
  }

  /**
   * All taxonomies.
   */
  private function print_taxonomy_list() {
    $items = $this->store->get_taxonomies();

    if (! $items) {
      $this->print_empty(
        'dashicons-tag',
        __('No taxonomies yet', 'sitecraft'),
        __('Taxonomies group your posts: categories, tags, departments, locations. Attach them to any post type.', 'sitecraft'),
        [
          [__('Add New Taxonomy', 'sitecraft'), $this->url(['tab' => 'taxonomies', 'edit' => 'new']), true],
        ]
      );
      return;
    }
    ?>
    <div class="sc-pt__grid">
      <?php
      foreach ($items as $key => $def) :
        $def   = array_merge(Post_Types::taxonomy_defaults(), $def, ['key' => $key]);
        $edit  = $this->url(['tab' => 'taxonomies', 'edit' => $key]);
        $count = $this->store->count_terms($key);
        ?>
        <div class="sc-library__card sc-pt__item<?php echo $def['active'] ? '' : ' is-off'; ?>">
          <div class="sc-pt__item-head">
            <span class="sc-pt__icon"><span class="dashicons <?php echo esc_attr($def['hierarchical'] ? 'dashicons-category' : 'dashicons-tag'); ?>"></span></span>
            <div class="sc-pt__item-title">
              <h2><a href="<?php echo esc_url($edit); ?>"><?php echo esc_html($def['plural']); ?></a></h2>
              <code><?php echo esc_html($key); ?></code>
            </div>
            <?php $this->print_toggle('pt_toggle', $key, $def['active'], 'taxonomy'); ?>
          </div>
          <?php if ('' !== $def['description']) : ?>
            <p class="description"><?php echo esc_html($def['description']); ?></p>
          <?php endif; ?>
          <p class="sc-library__tags">
            <span><?php echo esc_html(sprintf(
              /* translators: %d: number of terms */
              _n('%d term', '%d terms', $count, 'sitecraft'),
              $count
            )); ?></span>
            <span><?php echo esc_html($def['hierarchical'] ? __('Category-style', 'sitecraft') : __('Tag-style', 'sitecraft')); ?></span>
            <?php foreach ($def['post_types'] as $type_key) : ?>
              <span class="is-accent"><?php echo esc_html($this->post_type_name($type_key)); ?></span>
            <?php endforeach; ?>
          </p>
          <div class="sc-library__actions sc-pt__actions">
            <a class="button" href="<?php echo esc_url($edit); ?>"><?php esc_html_e('Edit', 'sitecraft'); ?></a>
            <?php if ($def['active'] && $def['show_ui'] && $def['post_types']) : ?>
              <a class="button" href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=' . $key . '&post_type=' . $def['post_types'][0])); ?>"><?php esc_html_e('Manage terms', 'sitecraft'); ?></a>
            <?php endif; ?>
            <?php $this->open_form('pt_duplicate', ['kind' => 'taxonomy', 'key' => $key]); ?>
              <button type="submit" class="button-link"><?php esc_html_e('Duplicate', 'sitecraft'); ?></button>
            </form>
            <?php $this->print_delete_form('taxonomy', $key); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
  }

  /**
   * Switch that turns a definition on or off.
   *
   * @param string $action Form action.
   * @param string $key    Key.
   * @param bool   $on     Current state.
   * @param string $kind   'post_type' or 'taxonomy'.
   */
  private function print_toggle($action, $key, $on, $kind = 'post_type') {
    $this->open_form($action, ['kind' => $kind, 'key' => $key], ['class' => 'sc-pt__toggle']);
    ?>
      <label class="sc-pt__switch" title="<?php esc_attr_e('Turn on or off', 'sitecraft'); ?>">
        <input type="checkbox" <?php checked($on); ?> data-sc-pt-toggle aria-label="<?php esc_attr_e('Active', 'sitecraft'); ?>">
        <span></span>
      </label>
      <noscript><button type="submit" class="button-link"><?php esc_html_e('Switch', 'sitecraft'); ?></button></noscript>
    </form>
    <?php
  }

  /**
   * "Delete" link of a definition.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param string $key  Key.
   */
  private function print_delete_form($kind, $key) {
    $this->open_form('pt_delete', ['kind' => $kind, 'key' => $key], ['data-sc-confirm' => $this->delete_message($kind)]);
    ?>
      <button type="submit" class="button-link button-link-delete"><?php esc_html_e('Delete', 'sitecraft'); ?></button>
    </form>
    <?php
  }

  /**
   * Text of the delete confirmation.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @return string
   */
  private function delete_message($kind) {
    if ('taxonomy' === $kind) {
      return __('Delete this taxonomy definition? Its terms stay in the database and come back if you create the same key again.', 'sitecraft');
    }

    return __('Delete this post type definition? Its posts stay in the database and come back if you create the same key again.', 'sitecraft');
  }

  /**
   * Empty state.
   *
   * @param string $icon    Dashicon.
   * @param string $title   Title.
   * @param string $text    Text.
   * @param array  $buttons [label, url, primary].
   */
  private function print_empty($icon, $title, $text, array $buttons) {
    ?>
    <div class="sc-library__card sc-pt__empty">
      <span class="sc-pt__empty-icon" aria-hidden="true"><span class="dashicons <?php echo esc_attr($icon); ?>"></span></span>
      <h3><?php echo esc_html($title); ?></h3>
      <p><?php echo esc_html($text); ?></p>
      <div class="sc-pt__empty-actions">
        <?php foreach ($buttons as $button) : ?>
          <a class="sc-pt__btn<?php echo $button[2] ? ' is-primary' : ''; ?>" href="<?php echo esc_url($button[1]); ?>"><?php echo esc_html($button[0]); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
  }

  /**
   * The three steps from an empty screen to a designed post type.
   */
  private function print_steps() {
    $steps = [
      [__('Create a post type', 'sitecraft'), __('Name it, pick an icon and choose what the editor offers.', 'sitecraft')],
      [__('Group your content', 'sitecraft'), __('Add categories or tags and attach them to it.', 'sitecraft')],
      [__('Design the pages', 'sitecraft'), __('Build its single and archive pages with Theme Builder.', 'sitecraft')],
    ];
    ?>
    <ol class="sc-pt__steps">
      <?php foreach ($steps as $i => $step) : ?>
        <li>
          <span><?php echo esc_html(number_format_i18n($i + 1)); ?></span>
          <div>
            <b><?php echo esc_html($step[0]); ?></b>
            <p><?php echo esc_html($step[1]); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  }

  /**
   * Own taxonomies attached to a post type.
   *
   * @param string $type_key Post type key.
   * @return array
   */
  private function taxonomies_of($type_key) {
    $found = [];

    foreach ($this->store->get_taxonomies() as $key => $def) {
      if (! empty($def['post_types']) && in_array($type_key, $def['post_types'], true)) {
        $found[$key] = array_merge(Post_Types::taxonomy_defaults(), $def, ['key' => $key]);
      }
    }

    return $found;
  }

  /**
   * Display name of a post type.
   *
   * @param string $key Post type key.
   * @return string
   */
  private function post_type_name($key) {
    $own = $this->store->get('post_type', $key);

    if ($own && ! empty($own['plural'])) {
      return $own['plural'];
    }

    $object = get_post_type_object($key);
    return $object ? $object->labels->name : $key;
  }

  /**
   * ============================================================
   * PRESETS AND TOOLS
   * ============================================================
   */

  /**
   * Preset cards.
   */
  private function print_presets() {
    ?>
    <div class="sc-pt__grid">
      <?php
      foreach (Post_Types::presets() as $id => $preset) :
        $keys  = [];
        $names = [];
        $taken = 0;

        foreach ($preset['post_types'] as $def) {
          $keys[]  = $def['key'];
          $names[] = [$def['plural'], false];
          $taken += $this->store->get('post_type', $def['key']) || post_type_exists($def['key']) ? 1 : 0;
        }
        foreach ($preset['taxonomies'] as $def) {
          $keys[]  = $def['key'];
          $names[] = [$def['plural'], true];
          $taken += $this->store->get('taxonomy', $def['key']) || taxonomy_exists($def['key']) ? 1 : 0;
        }
        ?>
        <div class="sc-library__card sc-pt__item">
          <div class="sc-pt__item-head">
            <span class="sc-pt__icon"><span class="dashicons <?php echo esc_attr($preset['icon']); ?>"></span></span>
            <div class="sc-pt__item-title">
              <h2><?php echo esc_html($preset['title']); ?></h2>
            </div>
          </div>
          <p class="description"><?php echo esc_html($preset['description']); ?></p>
          <p class="sc-library__tags">
            <?php foreach ($names as $name) : ?>
              <span<?php echo $name[1] ? '' : ' class="is-accent"'; ?>><?php echo esc_html($name[0]); ?></span>
            <?php endforeach; ?>
          </p>
          <div class="sc-library__actions sc-pt__actions">
            <?php $this->open_form('pt_preset', ['preset' => $id]); ?>
              <button type="submit" class="button button-primary" <?php disabled($taken === count($keys)); ?>>
                <?php echo esc_html($taken === count($keys) ? __('Already added', 'sitecraft') : __('Add preset', 'sitecraft')); ?>
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
  }

  /**
   * Import and export.
   */
  private function print_tools() {
    $data = $this->store->get_data();
    $php  = '';

    foreach ($data['taxonomies'] as $key => $def) {
      $php .= $this->store->export_php('taxonomy', array_merge($def, ['key' => $key])) . "\n";
    }
    foreach ($data['post_types'] as $key => $def) {
      $php .= $this->store->export_php('post_type', array_merge($def, ['key' => $key])) . "\n";
    }
    ?>
    <div class="sc-pt__tools">
      <div class="sc-library__card">
        <h2><span class="dashicons dashicons-download" aria-hidden="true"></span><?php esc_html_e('Export', 'sitecraft'); ?></h2>
        <p class="description"><?php esc_html_e('Download every post type and taxonomy as a JSON file to move them to another site.', 'sitecraft'); ?></p>
        <?php $this->open_form('pt_export'); ?>
          <button type="submit" class="sc-btn sc-btn-primary" <?php disabled(! $data['post_types'] && ! $data['taxonomies']); ?>><?php esc_html_e('Download JSON', 'sitecraft'); ?></button>
        </form>
      </div>

      <div class="sc-library__card">
        <h2><span class="dashicons dashicons-upload" aria-hidden="true"></span><?php esc_html_e('Import', 'sitecraft'); ?></h2>
        <p class="description"><?php esc_html_e('Upload a JSON file exported from SiteCraft. Keys that already exist are skipped, nothing is overwritten.', 'sitecraft'); ?></p>
        <?php $this->open_form('pt_import'); ?>
          <input type="file" name="import_file" accept=".json,application/json" required>
          <p><button type="submit" class="sc-btn sc-btn-primary"><?php esc_html_e('Import', 'sitecraft'); ?></button></p>
        </form>
      </div>

      <div class="sc-library__card sc-pt__tools-wide">
        <h2><span class="dashicons dashicons-editor-code" aria-hidden="true"></span><?php esc_html_e('Export as PHP', 'sitecraft'); ?></h2>
        <p class="description"><?php esc_html_e('Plain WordPress code that registers the same post types and taxonomies. Paste it in a plugin or your theme to keep them without SiteCraft.', 'sitecraft'); ?></p>
        <?php if ('' === $php) : ?>
          <p><?php esc_html_e('Nothing to export yet.', 'sitecraft'); ?></p>
        <?php else : ?>
          <textarea class="sc-pt__code" rows="14" readonly data-sc-pt-code><?php echo esc_textarea("<?php\n\n" . $php); ?></textarea>
          <p><button type="button" class="button" data-sc-pt-copy><?php esc_html_e('Copy code', 'sitecraft'); ?></button></p>
        <?php endif; ?>
      </div>
    </div>
    <?php
  }

  /**
   * ============================================================
   * EDITORS
   * ============================================================
   */

  /**
   * Values to show: the stored definition, or what was just submitted and failed.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param string $key  Key or "new".
   * @return array|null Null when the definition does not exist.
   */
  private function load($kind, $key) {
    $defaults = 'taxonomy' === $kind ? Post_Types::taxonomy_defaults() : Post_Types::post_type_defaults();
    $draft    = get_transient($this->draft_key());

    if (is_array($draft) && isset($draft['kind'], $draft['key'], $draft['values']) && $draft['kind'] === $kind && $draft['key'] === $key) {
      delete_transient($this->draft_key());

      // An unchecked box is not sent, so a missing switch means off.
      foreach ($defaults as $name => $value) {
        if (is_bool($value) && ! array_key_exists($name, $draft['values'])) {
          $draft['values'][$name] = false;
        }
      }

      if (empty($draft['values']['supports']) && isset($defaults['supports'])) {
        $draft['values']['supports'] = [];
      }

      return array_merge($defaults, $draft['values']);
    }

    if ('new' === $key) {
      return $defaults;
    }

    $stored = $this->store->get($kind, $key);

    return $stored ? array_merge($defaults, $stored, ['key' => $key]) : null;
  }

  /**
   * Transient that keeps a rejected form.
   *
   * @return string
   */
  private function draft_key() {
    return 'sitecraft_pt_draft_' . get_current_user_id();
  }

  /**
   * Tabs of an editor.
   *
   * @param array $tabs Slug => label.
   */
  private function print_editor_tabs(array $tabs) {
    ?>
    <div class="sc-pt__tabs" role="tablist" data-sc-pt-tabs>
      <?php $first = true; ?>
      <?php foreach ($tabs as $slug => $label) : ?>
        <button type="button" role="tab" class="<?php echo $first ? 'is-current' : ''; ?>" data-tab="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></button>
        <?php $first = false; ?>
      <?php endforeach; ?>
    </div>
    <?php
  }

  /**
   * A checkbox row.
   *
   * @param string $name  Field name.
   * @param bool   $on    State.
   * @param string $label Label.
   * @param string $help  Help text.
   * @param string $extra Extra attributes.
   */
  private function print_check($name, $on, $label, $help = '', $extra = '') {
    ?>
    <div class="sc-pt__row">
      <label class="sc-library__switch">
        <input type="checkbox" name="<?php echo esc_attr($name); ?>" value="1" <?php checked($on); ?> <?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attributes from this file. ?>>
        <span><?php echo esc_html($label); ?></span>
      </label>
      <?php if ('' !== $help) : ?>
        <p class="description"><?php echo esc_html($help); ?></p>
      <?php endif; ?>
    </div>
    <?php
  }

  /**
   * A text field.
   *
   * @param string $name        Field name.
   * @param string $label       Label.
   * @param string $value       Value.
   * @param array  $args        placeholder, help, required, readonly, attrs, class.
   */
  private function print_field($name, $label, $value, array $args = []) {
    $id = 'sc-pt-' . sanitize_key(str_replace(['[', ']'], '-', $name));
    ?>
    <div class="sc-pt__row">
      <label class="sc-library__label" for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label>
      <input type="text" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" class="sc-library__text <?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?>"
        value="<?php echo esc_attr($value); ?>"
        <?php echo ! empty($args['placeholder']) ? 'placeholder="' . esc_attr($args['placeholder']) . '"' : ''; ?>
        <?php echo ! empty($args['required']) ? 'required' : ''; ?>
        <?php echo ! empty($args['readonly']) ? 'readonly' : ''; ?>
        <?php echo ! empty($args['maxlength']) ? 'maxlength="' . esc_attr($args['maxlength']) . '"' : ''; ?>
        <?php echo ! empty($args['attrs']) ? $args['attrs'] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attributes from this file. ?>>
      <?php if (! empty($args['help'])) : ?>
        <p class="description"><?php echo esc_html($args['help']); ?></p>
      <?php endif; ?>
    </div>
    <?php
  }

  /**
   * Label override fields.
   *
   * @param string $kind   'post_type' or 'taxonomy'.
   * @param array  $values Stored overrides.
   * @param array  $auto   Generated labels, shown as placeholders.
   */
  private function print_labels_panel($kind, array $values, array $auto) {
    ?>
    <p class="description"><?php esc_html_e('Labels are written for you from the singular and plural names. Fill in a field only to replace one.', 'sitecraft'); ?></p>
    <div class="sc-pt__cols">
      <?php foreach (Post_Types::label_fields($kind) as $name => $label) : ?>
        <?php
        $this->print_field('pt[labels][' . $name . ']', $label, isset($values[$name]) ? $values[$name] : '', [
          'placeholder' => isset($auto[$name]) ? $auto[$name] : '',
          'attrs'       => 'data-sc-label="' . esc_attr($name) . '"',
        ]);
        ?>
      <?php endforeach; ?>
    </div>
    <?php
  }

  /**
   * URL fields shared by both editors.
   *
   * @param array  $def  Definition.
   * @param string $base Label of the URL type.
   */
  private function print_url_fields(array $def, $base) {
    ?>
    <div class="sc-pt__row">
      <span class="sc-library__label"><?php echo esc_html($base); ?></span>
      <?php
      $modes = [
        'key'    => __('Use the key', 'sitecraft'),
        'custom' => __('Custom slug', 'sitecraft'),
        'none'   => __('No pretty URLs', 'sitecraft'),
      ];
      foreach ($modes as $value => $label) :
        ?>
        <label class="sc-pt__radio">
          <input type="radio" name="pt[rewrite]" value="<?php echo esc_attr($value); ?>" <?php checked($def['rewrite'], $value); ?> data-sc-rewrite>
          <?php echo esc_html($label); ?>
        </label>
      <?php endforeach; ?>
    </div>
    <?php
    $this->print_field('pt[rewrite_slug]', __('Custom slug', 'sitecraft'), $def['rewrite_slug'], [
      'placeholder' => 'projects',
      'help'        => __('Letters, numbers and dashes. A slash makes nested URLs, like shop/items.', 'sitecraft'),
      'attrs'       => 'data-sc-slug',
    ]);
    $this->print_check('pt[with_front]', $def['with_front'], __('Keep the permalink front base', 'sitecraft'), __('Adds the front part of your permalink structure, such as /blog/, before the slug.', 'sitecraft'));
  }

  /**
   * Post type editor.
   *
   * @param string $key Key or "new".
   */
  private function print_post_type_editor($key) {
    $def = $this->load('post_type', $key);

    if (null === $def) {
      echo '<div class="notice notice-error"><p>' . esc_html__('This post type does not exist.', 'sitecraft') . '</p></div>';
      $this->print_post_type_list();
      return;
    }

    $is_new    = 'new' === $key;
    $auto      = Post_Types::generated_labels('post_type', $def['singular'], $def['plural']);
    $own_taxes = $this->store->get_taxonomies();
    // Categories, tags, other plugins' public taxonomies, and whatever is already chosen.
    $others    = array_filter(get_taxonomies(['show_ui' => true], 'objects'), function ($tax) use ($own_taxes, $def) {
      if (isset($own_taxes[$tax->name])) {
        return false;
      }

      if (in_array($tax->name, $def['taxonomies'], true)) {
        return true;
      }

      return $tax->_builtin ? in_array($tax->name, ['category', 'post_tag'], true) : $tax->public;
    });
    $builder   = \SiteCraft\sitecraft_is_advanced_enabled('enable_theme_builder');
    ?>
    <a class="sc-library__back" href="<?php echo esc_url($this->url()); ?>">
      <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
      <?php esc_html_e('All Post Types', 'sitecraft'); ?>
    </a>

    <?php $this->open_form('pt_save', ['kind' => 'post_type', 'original' => $is_new ? '' : $key], ['id' => 'sc-pt-form', 'class' => 'sc-pt__form', 'data-sc-pt-form' => 'post_type']); ?>
    <div class="sc-library__editor">
      <div class="sc-library__main">
        <?php
        $this->print_editor_tabs([
          'general'  => __('General', 'sitecraft'),
          'labels'   => __('Labels', 'sitecraft'),
          'features' => __('Features', 'sitecraft'),
          'urls'     => __('URLs & Visibility', 'sitecraft'),
          'admin'    => __('Admin & REST', 'sitecraft'),
        ]);
        ?>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="general">
          <h2><?php esc_html_e('General', 'sitecraft'); ?></h2>
          <div class="sc-pt__cols">
            <?php
            $this->print_field('pt[plural]', __('Plural name', 'sitecraft'), $def['plural'], ['required' => true, 'placeholder' => 'Projects', 'attrs' => 'data-sc-plural']);
            $this->print_field('pt[singular]', __('Singular name', 'sitecraft'), $def['singular'], ['required' => true, 'placeholder' => 'Project', 'attrs' => 'data-sc-singular']);
            ?>
          </div>
          <?php
          if ($is_new) {
            $this->print_field('pt[key]', __('Key', 'sitecraft'), $def['key'], [
              'required'  => true,
              'maxlength' => Post_Types::MAX_KEY_POST_TYPE,
              'placeholder' => 'project',
              'help'      => __('Lowercase letters, numbers, dashes and underscores, up to 20. It names the post type in the database and cannot change later.', 'sitecraft'),
              'attrs'     => 'data-sc-key pattern="[a-z0-9_\-]+"',
            ]);
          } else {
            $this->print_field('pt[key]', __('Key', 'sitecraft'), $key, [
              'readonly' => true,
              'help'     => __('The key cannot change, because your posts and templates refer to it.', 'sitecraft'),
              'attrs'    => 'data-sc-key',
            ]);
          }
          $this->print_field('pt[description]', __('Description', 'sitecraft'), $def['description'], ['help' => __('Shown to editors in the admin. Optional.', 'sitecraft')]);
          ?>
          <div class="sc-pt__row">
            <label class="sc-library__label" for="sc-pt-icon"><?php esc_html_e('Menu icon', 'sitecraft'); ?></label>
            <div class="sc-pt__icon-field">
              <span class="sc-pt__icon" data-sc-icon-preview><span class="dashicons <?php echo esc_attr($def['icon']); ?>"></span></span>
              <input type="text" id="sc-pt-icon" name="pt[icon]" class="sc-library__text" value="<?php echo esc_attr($def['icon']); ?>" data-sc-icon pattern="dashicons-[a-z0-9\-]+">
              <button type="button" class="button" data-sc-icon-toggle><?php esc_html_e('Choose', 'sitecraft'); ?></button>
            </div>
            <div class="sc-pt__icons" data-sc-icon-grid hidden></div>
          </div>
          <?php $this->print_check('pt[active]', $def['active'], __('Active', 'sitecraft'), __('Turn off to hide the post type without losing its settings or posts.', 'sitecraft')); ?>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="labels">
          <h2><?php esc_html_e('Labels', 'sitecraft'); ?></h2>
          <?php $this->print_labels_panel('post_type', $def['labels'], $auto); ?>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="features">
          <h2><?php esc_html_e('Features', 'sitecraft'); ?></h2>
          <span class="sc-library__label"><?php esc_html_e('The editor supports', 'sitecraft'); ?></span>
          <div class="sc-pt__checks">
            <?php
            $support_labels = [
              'title'           => __('Title', 'sitecraft'),
              'editor'          => __('Content editor', 'sitecraft'),
              'thumbnail'       => __('Featured image', 'sitecraft'),
              'excerpt'         => __('Excerpt', 'sitecraft'),
              'author'          => __('Author', 'sitecraft'),
              'comments'        => __('Comments', 'sitecraft'),
              'trackbacks'      => __('Trackbacks', 'sitecraft'),
              'revisions'       => __('Revisions', 'sitecraft'),
              'custom-fields'   => __('Custom fields', 'sitecraft'),
              'page-attributes' => __('Page attributes (order)', 'sitecraft'),
              'post-formats'    => __('Post formats', 'sitecraft'),
            ];
            foreach ($support_labels as $support => $label) :
              ?>
              <label class="sc-library__switch">
                <input type="checkbox" name="pt[supports][]" value="<?php echo esc_attr($support); ?>" <?php checked(in_array($support, $def['supports'], true)); ?>>
                <span><?php echo esc_html($label); ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <?php $this->print_check('pt[hierarchical]', $def['hierarchical'], __('Hierarchical', 'sitecraft'), __('Posts can have parents, like pages.', 'sitecraft')); ?>
          <?php $this->print_check('pt[elementor]', $def['elementor'], __('Edit with Elementor', 'sitecraft'), __('Adds the Edit with Elementor button to every post of this type.', 'sitecraft')); ?>

          <span class="sc-library__label"><?php esc_html_e('Taxonomies', 'sitecraft'); ?></span>
          <?php if (! $own_taxes && ! $others) : ?>
            <p class="description"><?php esc_html_e('No taxonomies yet. Create one on the Taxonomies tab.', 'sitecraft'); ?></p>
          <?php endif; ?>
          <div class="sc-pt__checks">
            <?php foreach ($own_taxes as $tax_key => $tax) : ?>
              <label class="sc-library__switch">
                <input type="checkbox" name="own_taxonomies[]" value="<?php echo esc_attr($tax_key); ?>" <?php checked(! $is_new && ! empty($tax['post_types']) && in_array($key, $tax['post_types'], true)); ?>>
                <span><?php echo esc_html($tax['plural']); ?> <code><?php echo esc_html($tax_key); ?></code></span>
              </label>
            <?php endforeach; ?>
            <?php foreach ($others as $tax) : ?>
              <label class="sc-library__switch">
                <input type="checkbox" name="pt[taxonomies][]" value="<?php echo esc_attr($tax->name); ?>" <?php checked(in_array($tax->name, $def['taxonomies'], true)); ?>>
                <span><?php echo esc_html($tax->label); ?> <code><?php echo esc_html($tax->name); ?></code></span>
              </label>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="urls">
          <h2><?php esc_html_e('URLs & Visibility', 'sitecraft'); ?></h2>
          <?php
          $this->print_check('pt[public]', $def['public'], __('Public', 'sitecraft'), __('Visitors can see these posts on the site. Turn off for data only editors use.', 'sitecraft'));
          $this->print_check('pt[publicly_queryable]', $def['publicly_queryable'], __('Has single pages', 'sitecraft'), __('Each post gets its own URL and can use a Theme Builder single template.', 'sitecraft'));
          $this->print_check('pt[exclude_from_search]', $def['exclude_from_search'], __('Hide from site search', 'sitecraft'));
          $this->print_check('pt[show_in_nav_menus]', $def['show_in_nav_menus'], __('Available in menus', 'sitecraft'));
          $this->print_check('pt[has_archive]', $def['has_archive'], __('Has an archive page', 'sitecraft'), __('A page that lists all posts. Use a Theme Builder archive template to design it.', 'sitecraft'), 'data-sc-archive');
          $this->print_field('pt[archive_slug]', __('Archive slug', 'sitecraft'), $def['archive_slug'], ['placeholder' => __('Same as the URL slug', 'sitecraft'), 'attrs' => 'data-sc-archive-slug']);
          $this->print_url_fields($def, __('Single URLs', 'sitecraft'));
          ?>
          <div class="sc-pt__row">
            <label class="sc-library__label" for="sc-pt-caps"><?php esc_html_e('Capabilities', 'sitecraft'); ?></label>
            <select name="pt[capability_type]" id="sc-pt-caps">
              <option value="post" <?php selected($def['capability_type'], 'post'); ?>><?php esc_html_e('Like posts', 'sitecraft'); ?></option>
              <option value="page" <?php selected($def['capability_type'], 'page'); ?>><?php esc_html_e('Like pages', 'sitecraft'); ?></option>
            </select>
          </div>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="admin">
          <h2><?php esc_html_e('Admin & REST', 'sitecraft'); ?></h2>
          <?php
          $this->print_check('pt[show_in_menu]', $def['show_in_menu'], __('Show in the admin menu', 'sitecraft'));
          ?>
          <div class="sc-pt__row">
            <label class="sc-library__label" for="sc-pt-position"><?php esc_html_e('Menu position', 'sitecraft'); ?></label>
            <input type="number" min="1" max="100" id="sc-pt-position" name="pt[menu_position]" class="sc-library__text" value="<?php echo esc_attr($def['menu_position']); ?>" placeholder="<?php esc_attr_e('Below Comments', 'sitecraft'); ?>">
          </div>
          <?php
          $this->print_check('pt[show_in_admin_bar]', $def['show_in_admin_bar'], __('Show in the “New” admin bar menu', 'sitecraft'));
          $this->print_check('pt[can_export]', $def['can_export'], __('Include in Tools → Export', 'sitecraft'));
          $this->print_check('pt[delete_with_user]', $def['delete_with_user'], __('Delete posts when their author is deleted', 'sitecraft'));
          $this->print_check('pt[show_in_rest]', $def['show_in_rest'], __('Show in the REST API', 'sitecraft'), __('Needed for the block editor and for Elementor query widgets that use REST.', 'sitecraft'));
          $this->print_field('pt[rest_base]', __('REST base', 'sitecraft'), $def['rest_base'], ['placeholder' => $is_new ? 'projects' : $key]);
          ?>
        </section>
      </div>

      <div class="sc-library__side">
        <div class="sc-library__card">
          <h2><?php esc_html_e('Preview', 'sitecraft'); ?></h2>
          <div class="sc-pt__preview">
            <div class="sc-pt__menu"><span class="dashicons <?php echo esc_attr($def['icon']); ?>" data-sc-preview-icon></span> <b data-sc-preview-menu><?php echo esc_html($def['plural']); ?></b></div>
            <p><span class="description"><?php esc_html_e('Single URL', 'sitecraft'); ?></span><code data-sc-preview-single></code></p>
            <p><span class="description"><?php esc_html_e('Archive URL', 'sitecraft'); ?></span><code data-sc-preview-archive></code></p>
          </div>
          <p><button type="submit" class="sc-btn sc-btn-primary"><?php echo esc_html($is_new ? __('Create post type', 'sitecraft') : __('Save post type', 'sitecraft')); ?></button></p>
          <?php if (! $is_new) : ?>
            <p class="sc-library__trash"><button type="submit" form="sc-pt-delete-form" class="button-link button-link-delete"><?php esc_html_e('Delete', 'sitecraft'); ?></button></p>
          <?php endif; ?>
        </div>

        <?php if (! $is_new) : ?>
          <div class="sc-library__card">
            <h2><?php esc_html_e('Design with Theme Builder', 'sitecraft'); ?></h2>
            <?php if ($builder && $def['active'] && $def['public']) : ?>
              <p class="description"><?php esc_html_e('Create an Elementor template for this post type and open it in the editor.', 'sitecraft'); ?></p>
              <?php if ($def['publicly_queryable']) : ?>
                <p><button type="submit" form="sc-pt-design-single" class="button"><?php esc_html_e('Design single page', 'sitecraft'); ?></button></p>
              <?php endif; ?>
              <?php if ($def['has_archive']) : ?>
                <p><button type="submit" form="sc-pt-design-archive" class="button"><?php esc_html_e('Design archive page', 'sitecraft'); ?></button></p>
              <?php endif; ?>
            <?php elseif (! $builder) : ?>
              <p class="description"><?php esc_html_e('Turn on Theme Builder in SiteCraft → Settings → Advanced to design single and archive pages.', 'sitecraft'); ?></p>
            <?php else : ?>
              <p class="description"><?php esc_html_e('Available while the post type is active and public.', 'sitecraft'); ?></p>
            <?php endif; ?>
          </div>

          <div class="sc-library__card">
            <h2><?php esc_html_e('Export as PHP', 'sitecraft'); ?></h2>
            <details>
              <summary><?php esc_html_e('Show code', 'sitecraft'); ?></summary>
              <textarea class="sc-pt__code" rows="12" readonly><?php echo esc_textarea("<?php\n\n" . $this->store->export_php('post_type', $def)); ?></textarea>
            </details>
          </div>
        <?php endif; ?>
      </div>
    </div>
    </form>
    <?php
    if (! $is_new) {
      $this->open_form('pt_delete', ['kind' => 'post_type', 'key' => $key], ['id' => 'sc-pt-delete-form', 'data-sc-confirm' => $this->delete_message('post_type')]);
      echo '</form>';
      $this->open_form('pt_design', ['key' => $key, 'type' => 'single'], ['id' => 'sc-pt-design-single']);
      echo '</form>';
      $this->open_form('pt_design', ['key' => $key, 'type' => 'archive'], ['id' => 'sc-pt-design-archive']);
      echo '</form>';
    }
  }

  /**
   * Taxonomy editor.
   *
   * @param string $key Key or "new".
   */
  private function print_taxonomy_editor($key) {
    $def = $this->load('taxonomy', $key);

    if (null === $def) {
      echo '<div class="notice notice-error"><p>' . esc_html__('This taxonomy does not exist.', 'sitecraft') . '</p></div>';
      $this->print_taxonomy_list();
      return;
    }

    $is_new = 'new' === $key;
    $auto   = Post_Types::generated_labels('taxonomy', $def['singular'], $def['plural']);
    $types  = [];

    foreach ($this->store->get_post_types() as $type_key => $type) {
      $types[$type_key] = $type['plural'];
    }
    foreach (get_post_types(['show_ui' => true, 'public' => true], 'objects') as $object) {
      if (! isset($types[$object->name]) && ! in_array($object->name, ['attachment', Theme_Builder::POST_TYPE, 'elementor_library'], true)) {
        $types[$object->name] = $object->labels->name;
      }
    }
    ?>
    <a class="sc-library__back" href="<?php echo esc_url($this->url(['tab' => 'taxonomies'])); ?>">
      <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
      <?php esc_html_e('All Taxonomies', 'sitecraft'); ?>
    </a>

    <?php $this->open_form('pt_save', ['kind' => 'taxonomy', 'original' => $is_new ? '' : $key], ['id' => 'sc-pt-form', 'class' => 'sc-pt__form', 'data-sc-pt-form' => 'taxonomy']); ?>
    <div class="sc-library__editor">
      <div class="sc-library__main">
        <?php
        $this->print_editor_tabs([
          'general'  => __('General', 'sitecraft'),
          'labels'   => __('Labels', 'sitecraft'),
          'features' => __('Features', 'sitecraft'),
          'urls'     => __('URLs & Visibility', 'sitecraft'),
          'admin'    => __('Admin & REST', 'sitecraft'),
        ]);
        ?>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="general">
          <h2><?php esc_html_e('General', 'sitecraft'); ?></h2>
          <div class="sc-pt__cols">
            <?php
            $this->print_field('pt[plural]', __('Plural name', 'sitecraft'), $def['plural'], ['required' => true, 'placeholder' => 'Project Categories', 'attrs' => 'data-sc-plural']);
            $this->print_field('pt[singular]', __('Singular name', 'sitecraft'), $def['singular'], ['required' => true, 'placeholder' => 'Project Category', 'attrs' => 'data-sc-singular']);
            ?>
          </div>
          <?php
          if ($is_new) {
            $this->print_field('pt[key]', __('Key', 'sitecraft'), $def['key'], [
              'required'    => true,
              'maxlength'   => Post_Types::MAX_KEY_TAXONOMY,
              'placeholder' => 'project_category',
              'help'        => __('Lowercase letters, numbers, dashes and underscores, up to 32. It cannot change later.', 'sitecraft'),
              'attrs'       => 'data-sc-key pattern="[a-z0-9_\-]+"',
            ]);
          } else {
            $this->print_field('pt[key]', __('Key', 'sitecraft'), $key, [
              'readonly' => true,
              'help'     => __('The key cannot change, because your terms and templates refer to it.', 'sitecraft'),
              'attrs'    => 'data-sc-key',
            ]);
          }
          $this->print_field('pt[description]', __('Description', 'sitecraft'), $def['description']);
          $this->print_check('pt[active]', $def['active'], __('Active', 'sitecraft'), __('Turn off to hide the taxonomy without losing its terms.', 'sitecraft'));
          ?>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="labels">
          <h2><?php esc_html_e('Labels', 'sitecraft'); ?></h2>
          <?php $this->print_labels_panel('taxonomy', $def['labels'], $auto); ?>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="features">
          <h2><?php esc_html_e('Features', 'sitecraft'); ?></h2>
          <span class="sc-library__label"><?php esc_html_e('Use with these post types', 'sitecraft'); ?></span>
          <?php if (! $types) : ?>
            <p class="description"><?php esc_html_e('No post types to attach to yet.', 'sitecraft'); ?></p>
          <?php endif; ?>
          <div class="sc-pt__checks">
            <?php foreach ($types as $type_key => $name) : ?>
              <label class="sc-library__switch">
                <input type="checkbox" name="pt[post_types][]" value="<?php echo esc_attr($type_key); ?>" <?php checked(in_array($type_key, $def['post_types'], true)); ?>>
                <span><?php echo esc_html($name); ?> <code><?php echo esc_html($type_key); ?></code></span>
              </label>
            <?php endforeach; ?>
          </div>
          <?php
          $this->print_check('pt[hierarchical]', $def['hierarchical'], __('Hierarchical (like categories)', 'sitecraft'), __('Terms can have parents and are picked from a checklist. Off works like tags.', 'sitecraft'));
          $this->print_field('pt[default_term]', __('Default term', 'sitecraft'), $def['default_term'], ['help' => __('Name of the term given to posts that have none. Leave empty for no default.', 'sitecraft')]);
          $this->print_check('pt[sort]', $def['sort'], __('Keep the order terms were added in', 'sitecraft'));
          ?>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="urls">
          <h2><?php esc_html_e('URLs & Visibility', 'sitecraft'); ?></h2>
          <?php
          $this->print_check('pt[public]', $def['public'], __('Public', 'sitecraft'), __('Term archives can be seen on the site.', 'sitecraft'));
          $this->print_check('pt[show_in_nav_menus]', $def['show_in_nav_menus'], __('Available in menus', 'sitecraft'));
          $this->print_check('pt[show_tagcloud]', $def['show_tagcloud'], __('Allow in tag cloud widgets', 'sitecraft'));
          $this->print_url_fields($def, __('Term URLs', 'sitecraft'));
          $this->print_check('pt[hierarchical_urls]', $def['hierarchical_urls'], __('Include parent terms in URLs', 'sitecraft'));
          ?>
          <p class="description"><?php esc_html_e('Term pages use the archive template of their post type in Theme Builder.', 'sitecraft'); ?></p>
        </section>

        <section class="sc-library__card sc-pt__panel" data-sc-panel="admin">
          <h2><?php esc_html_e('Admin & REST', 'sitecraft'); ?></h2>
          <?php
          $this->print_check('pt[show_ui]', $def['show_ui'], __('Show the term screens in the admin', 'sitecraft'));
          $this->print_check('pt[show_in_menu]', $def['show_in_menu'], __('Show in the admin menu', 'sitecraft'));
          $this->print_check('pt[show_admin_column]', $def['show_admin_column'], __('Show a column in the post list', 'sitecraft'));
          $this->print_check('pt[show_in_quick_edit]', $def['show_in_quick_edit'], __('Show in Quick Edit', 'sitecraft'));
          $this->print_check('pt[show_in_rest]', $def['show_in_rest'], __('Show in the REST API', 'sitecraft'), __('Needed for the block editor.', 'sitecraft'));
          $this->print_field('pt[rest_base]', __('REST base', 'sitecraft'), $def['rest_base'], ['placeholder' => $is_new ? 'project-categories' : $key]);
          ?>
        </section>
      </div>

      <div class="sc-library__side">
        <div class="sc-library__card">
          <h2><?php esc_html_e('Preview', 'sitecraft'); ?></h2>
          <div class="sc-pt__preview">
            <p><span class="description"><?php esc_html_e('Term URL', 'sitecraft'); ?></span><code data-sc-preview-single></code></p>
          </div>
          <p><button type="submit" class="sc-btn sc-btn-primary"><?php echo esc_html($is_new ? __('Create taxonomy', 'sitecraft') : __('Save taxonomy', 'sitecraft')); ?></button></p>
          <?php if (! $is_new) : ?>
            <p class="sc-library__trash"><button type="submit" form="sc-pt-delete-form" class="button-link button-link-delete"><?php esc_html_e('Delete', 'sitecraft'); ?></button></p>
          <?php endif; ?>
        </div>

        <?php if (! $is_new) : ?>
          <div class="sc-library__card">
            <h2><?php esc_html_e('Export as PHP', 'sitecraft'); ?></h2>
            <details>
              <summary><?php esc_html_e('Show code', 'sitecraft'); ?></summary>
              <textarea class="sc-pt__code" rows="12" readonly><?php echo esc_textarea("<?php\n\n" . $this->store->export_php('taxonomy', $def)); ?></textarea>
            </details>
          </div>
        <?php endif; ?>
      </div>
    </div>
    </form>
    <?php
    if (! $is_new) {
      $this->open_form('pt_delete', ['kind' => 'taxonomy', 'key' => $key], ['id' => 'sc-pt-delete-form', 'data-sc-confirm' => $this->delete_message('taxonomy')]);
      echo '</form>';
    }
  }

  /**
   * ============================================================
   * HANDLERS
   * ============================================================
   */

  /**
   * Submitted kind, 'post_type' or 'taxonomy'.
   *
   * @return string
   */
  private function posted_kind() {
    return 'taxonomy' === $this->post_text('kind') ? 'taxonomy' : 'post_type';
  }

  /**
   * Submitted key.
   *
   * @return string
   */
  private function posted_key() {
    return sanitize_key($this->post_text('key'));
  }

  /**
   * Query arguments of the list that holds a kind.
   *
   * @param string $kind 'post_type' or 'taxonomy'.
   * @param string $edit Key to open.
   * @return array
   */
  private function list_args($kind, $edit = '') {
    $args = 'taxonomy' === $kind ? ['tab' => 'taxonomies'] : [];

    if ('' !== $edit) {
      $args['edit'] = $edit;
    }

    return $args;
  }

  /**
   * Create or update a definition.
   */
  protected function handle_pt_save() {
    $kind     = $this->posted_kind();
    $original = sanitize_key($this->post_text('original'));

    // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Checked in check_request(); every field is sanitized by the store.
    $raw = isset($_POST['pt']) && is_array($_POST['pt']) ? wp_unslash($_POST['pt']) : [];

    $this->return_args = $this->list_args($kind, '' !== $original ? $original : 'new');

    if ('' !== $original && ! $this->store->get($kind, $original)) {
      $this->fail(__('This definition no longer exists.', 'sitecraft'));
    }

    $def = 'taxonomy' === $kind
      ? $this->store->sanitize_taxonomy($raw, $original)
      : $this->store->sanitize_post_type($raw, $original);

    if (is_wp_error($def)) {
      set_transient($this->draft_key(), ['kind' => $kind, 'key' => '' !== $original ? $original : 'new', 'values' => $raw], MINUTE_IN_SECONDS);
      $this->fail($def->get_error_message());
    }

    $this->store->put($kind, $def);

    if ('post_type' === $kind) {
      // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Checked in check_request(); sanitized below.
      $chosen = isset($_POST['own_taxonomies']) && is_array($_POST['own_taxonomies']) ? array_map('sanitize_key', array_map('strval', wp_unslash($_POST['own_taxonomies']))) : [];
      $this->attach_taxonomies($def['key'], $chosen);
    }

    $this->return_args = $this->list_args($kind, $def['key']);

    $this->succeed('taxonomy' === $kind
      ? __('Taxonomy saved.', 'sitecraft')
      : __('Post type saved.', 'sitecraft'));
  }

  /**
   * Make own taxonomies match the ones picked in a post type's editor.
   *
   * @param string   $type_key Post type key.
   * @param string[] $chosen   Taxonomy keys that should use it.
   */
  private function attach_taxonomies($type_key, array $chosen) {
    foreach ($this->store->get_taxonomies() as $tax_key => $tax) {
      $types  = isset($tax['post_types']) && is_array($tax['post_types']) ? $tax['post_types'] : [];
      $has    = in_array($type_key, $types, true);
      $wanted = in_array($tax_key, $chosen, true);

      if ($has === $wanted) {
        continue;
      }

      $tax['post_types'] = $wanted ? array_values(array_merge($types, [$type_key])) : array_values(array_diff($types, [$type_key]));
      $this->store->put('taxonomy', array_merge($tax, ['key' => $tax_key]));
    }
  }

  /**
   * Delete a definition. Posts and terms are left alone.
   */
  protected function handle_pt_delete() {
    $kind = $this->posted_kind();
    $key  = $this->posted_key();

    $this->return_args = $this->list_args($kind);

    if (! $this->store->get($kind, $key)) {
      $this->fail(__('This definition no longer exists.', 'sitecraft'));
    }

    $this->store->remove($kind, $key);

    $this->succeed('taxonomy' === $kind
      ? __('Taxonomy deleted. Its terms stay in the database.', 'sitecraft')
      : __('Post type deleted. Its posts stay in the database.', 'sitecraft'));
  }

  /**
   * Turn a definition on or off.
   */
  protected function handle_pt_toggle() {
    $kind = $this->posted_kind();
    $key  = $this->posted_key();
    $def  = $this->store->get($kind, $key);

    $this->return_args = $this->list_args($kind);

    if (! $def) {
      $this->fail(__('This definition no longer exists.', 'sitecraft'));
    }

    $def['active'] = empty($def['active']);
    $this->store->put($kind, array_merge($def, ['key' => $key]));

    $this->succeed($def['active'] ? __('Turned on.', 'sitecraft') : __('Turned off. Nothing was deleted.', 'sitecraft'));
  }

  /**
   * Copy a definition under a new key, switched off until it is checked.
   */
  protected function handle_pt_duplicate() {
    $kind = $this->posted_kind();
    $key  = $this->posted_key();
    $def  = $this->store->get($kind, $key);

    $this->return_args = $this->list_args($kind);

    if (! $def) {
      $this->fail(__('This definition no longer exists.', 'sitecraft'));
    }

    $max = 'taxonomy' === $kind ? Post_Types::MAX_KEY_TAXONOMY : Post_Types::MAX_KEY_POST_TYPE;
    $new = '';

    for ($i = 2; $i < 100; $i++) {
      $suffix    = '_' . $i;
      $candidate = substr($key, 0, $max - strlen($suffix)) . $suffix;

      if (! is_wp_error($this->store->validate_key($kind, $candidate))) {
        $new = $candidate;
        break;
      }
    }

    if ('' === $new) {
      $this->fail(__('Could not find a free key for the copy.', 'sitecraft'));
    }

    $def = array_merge($def, [
      'key'          => $new,
      'active'       => false,
      'rewrite'      => 'key',
      'rewrite_slug' => '',
    ]);

    if ('post_type' === $kind) {
      $def['archive_slug'] = '';
    }

    $this->store->put($kind, $def);

    $this->return_args = $this->list_args($kind, $new);
    $this->succeed(__('Copied. The copy is switched off until you turn it on.', 'sitecraft'));
  }

  /**
   * Create a Theme Builder template for a post type and open it in Elementor.
   */
  protected function handle_pt_design() {
    $key  = $this->posted_key();
    $type = 'archive' === $this->post_text('type') ? 'archive' : 'single';
    $def  = $this->store->get('post_type', $key);

    $this->return_args = ['edit' => $key];

    if (! $def || empty($def['active']) || empty($def['public'])) {
      $this->fail(__('Turn the post type on and make it public first.', 'sitecraft'));
    }

    if (! \SiteCraft\sitecraft_is_advanced_enabled('enable_theme_builder')) {
      $this->fail(__('Turn on Theme Builder in SiteCraft → Settings → Advanced first.', 'sitecraft'));
    }

    $location = $key . ('archive' === $type ? '_archive' : '_singular');
    $existing = get_posts([
      'post_type'      => Theme_Builder::POST_TYPE,
      'post_status'    => ['publish', 'draft', 'private'],
      'posts_per_page' => 1,
      'fields'         => 'ids',
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One small lookup on a user action.
      'meta_query'     => [
        'relation' => 'AND',
        ['key' => Theme_Builder::META_TYPE, 'value' => $type],
        ['key' => Theme_Builder::META_CONDITIONS, 'value' => '"location":"' . $location . '"', 'compare' => 'LIKE'],
      ],
    ]);

    if ($existing) {
      $id = (int) $existing[0];
    } else {
      $name = isset($def['plural']) ? $def['plural'] : $key;
      $id   = wp_insert_post([
        'post_type'   => Theme_Builder::POST_TYPE,
        'post_status' => 'publish',
        'post_title'  => sprintf(
          /* translators: 1: plural name, 2: template type */
          'archive' === $type ? __('%1$s Archive', 'sitecraft') : __('%1$s Single', 'sitecraft'),
          $name
        ),
      ]);

      if (! $id || is_wp_error($id)) {
        $this->fail(__('Could not create the template.', 'sitecraft'));
      }

      update_post_meta($id, Theme_Builder::META_TYPE, $type);
      update_post_meta($id, Theme_Builder::META_CONDITIONS, wp_json_encode([['type' => 'include', 'location' => $location]]));
      update_post_meta($id, '_elementor_edit_mode', 'builder');
      update_post_meta($id, '_wp_page_template', 'elementor_canvas');
    }

    wp_safe_redirect(admin_url('post.php?post=' . (int) $id . '&action=elementor'));
    exit;
  }

  /**
   * Add a preset's post types and taxonomies.
   */
  protected function handle_pt_preset() {
    $id      = sanitize_key($this->post_text('preset'));
    $presets = Post_Types::presets();

    $this->return_args = ['tab' => 'presets'];

    if (! isset($presets[$id])) {
      $this->fail(__('Unknown preset.', 'sitecraft'));
    }

    $added   = 0;
    $skipped = [];

    foreach ($presets[$id]['taxonomies'] as $raw) {
      $def = $this->store->sanitize_taxonomy($raw, '', true);

      if (is_wp_error($def)) {
        $skipped[] = $raw['key'];
        continue;
      }

      $this->store->put('taxonomy', $def);
      $added++;
    }

    foreach ($presets[$id]['post_types'] as $raw) {
      $def = $this->store->sanitize_post_type($raw, '', true);

      if (is_wp_error($def)) {
        $skipped[] = $raw['key'];
        continue;
      }

      $this->store->put('post_type', $def);
      $added++;
    }

    if (! $added) {
      $this->fail(__('Nothing was added: every key in this preset already exists.', 'sitecraft'));
    }

    $message = sprintf(
      /* translators: %d: number of items */
      _n('%d item added.', '%d items added.', $added, 'sitecraft'),
      $added
    );

    if ($skipped) {
      $message .= ' ' . sprintf(
        /* translators: %s: list of keys */
        __('Skipped because the key exists: %s.', 'sitecraft'),
        implode(', ', $skipped)
      );
    }

    $this->return_args = [];
    $this->succeed($message);
  }

  /**
   * Download every definition as JSON.
   */
  protected function handle_pt_export() {
    $data = $this->store->get_data();

    nocache_headers();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="sitecraft-post-types-' . gmdate('Y-m-d') . '.json"');

    echo wp_json_encode([
      'sitecraft_post_types' => 1,
      'post_types'           => array_values($data['post_types']),
      'taxonomies'           => array_values($data['taxonomies']),
    ], JSON_PRETTY_PRINT);
    exit;
  }

  /**
   * Import definitions from a JSON file. Existing keys are skipped.
   */
  protected function handle_pt_import() {
    $this->return_args = ['tab' => 'tools'];

    // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Checked in check_request(); only the temporary file is read, and its contents are sanitized below.
    $file = isset($_FILES['import_file']) && is_array($_FILES['import_file']) ? $_FILES['import_file'] : [];

    if (empty($file['tmp_name']) || ! empty($file['error']) || ! is_uploaded_file($file['tmp_name'])) {
      $this->fail(__('Choose a JSON file to import.', 'sitecraft'));
    }

    if ($file['size'] > 1048576) {
      $this->fail(__('The file is larger than 1 MB.', 'sitecraft'));
    }

    $json = json_decode((string) file_get_contents($file['tmp_name']), true); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reads an uploaded temporary file.

    if (! is_array($json) || empty($json['sitecraft_post_types'])) {
      $this->fail(__('This is not a SiteCraft post types file.', 'sitecraft'));
    }

    $added   = 0;
    $skipped = 0;

    // Callbacks and unknown fields in the file are never read: only known fields are copied by the sanitizers.
    foreach ((isset($json['taxonomies']) && is_array($json['taxonomies']) ? $json['taxonomies'] : []) as $raw) {
      $def = is_array($raw) ? $this->store->sanitize_taxonomy($raw, '', true) : null;

      if (! $def || is_wp_error($def)) {
        $skipped++;
        continue;
      }

      $this->store->put('taxonomy', $def);
      $added++;
    }

    foreach ((isset($json['post_types']) && is_array($json['post_types']) ? $json['post_types'] : []) as $raw) {
      $def = is_array($raw) ? $this->store->sanitize_post_type($raw, '', true) : null;

      if (! $def || is_wp_error($def)) {
        $skipped++;
        continue;
      }

      $this->store->put('post_type', $def);
      $added++;
    }

    $this->succeed(sprintf(
      /* translators: 1: imported count, 2: skipped count */
      __('Imported %1$d. Skipped %2$d because the key exists or the entry is invalid.', 'sitecraft'),
      $added,
      $skipped
    ));
  }

  /**
   * ============================================================
   * ICONS
   * ============================================================
   */

  /**
   * Dashicons offered by the picker.
   *
   * @return string[]
   */
  public static function icons() {
    return [
      'admin-post', 'admin-page', 'portfolio', 'groups', 'admin-users', 'businessperson', 'id', 'id-alt', 'format-quote', 'format-chat', 'format-image', 'format-gallery', 'format-video', 'format-audio', 'camera', 'images-alt2', 'video-alt3', 'calendar-alt', 'clock', 'location', 'location-alt', 'admin-home', 'building', 'store', 'cart', 'products', 'tickets-alt', 'money-alt', 'awards', 'star-filled', 'heart', 'thumbs-up', 'editor-help', 'info', 'book', 'book-alt', 'welcome-learn-more', 'media-document', 'media-text', 'clipboard', 'list-view', 'excerpt-view', 'index-card', 'megaphone', 'email-alt', 'phone', 'admin-comments', 'share', 'admin-links', 'admin-site-alt3', 'admin-tools', 'hammer', 'admin-generic', 'lightbulb', 'art', 'palmtree', 'carrot', 'food', 'coffee', 'car', 'airplane', 'bank', 'shield', 'universal-access', 'superhero', 'pets', 'games', 'tag', 'category', 'database', 'chart-bar', 'analytics', 'rest-api', 'code-standards', 'translation', 'sos', 'visibility', 'flag', 'bell',
    ];
  }
}
