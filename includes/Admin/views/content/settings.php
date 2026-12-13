<?php

/**
 * Settings Page Content - Flat structure, no categories
 *
 * @package SiteCraft
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!current_user_can('manage_options')) {
  return;
}

$config = \SiteCraft\sitecraft_get_config();
$settings = \SiteCraft\sitecraft_get_settings();
$advanced_settings = $settings['advanced_settings'] ?? [];
$advanced_config = $config['advanced']['elements'] ?? [];
$is_pro = \SiteCraft\sitecraft_is_pro_active();
?>

<div class="sitecraft-tab-content sc-settings-page sc_tab_content" data-tab="advanced">
  <div class="sc_tab_content_header">
    <div class="header_heading">
      <div class="header_icon">
        <i class="sc-icon sci-settings"></i>
      </div>
      <div class="header_text">
        <h2 class="title"><?php esc_html_e('Settings', 'sitecraft'); ?></h2>
        <div class="desc"><?php esc_html_e('Customize SiteCraft plugin options.', 'sitecraft'); ?></div>
      </div>
    </div>
  </div>

  <?php if (empty($advanced_config)) : ?>
    <div class="sc-no-settings">
      <p><?php esc_html_e('No advanced settings available.', 'sitecraft'); ?></p>
    </div>
  <?php else : ?>

    <div class="sc-settings-wrapper">
      <?php foreach ($advanced_config as $category_key => $category) : ?>
        <?php if (empty($category['elements'])) continue; ?>
        <div class="sc-settings-group" data-category="<?php echo esc_attr($category_key); ?>">
          <div class="sc_settings_category_header">
            <h3 class="category_title"><?php echo esc_html($category['title']); ?></h3>
          </div>

          <div class="sc_settings_card_list">
            <?php foreach ($category['elements'] as $setting_key => $setting) : ?>
              <?php
              $is_enabled = !empty($advanced_settings[$setting_key]);
              $is_pro_feature = !empty($setting['is_pro']);
              $is_upcoming = !empty($setting['is_upcoming']);
              $is_new = !empty($setting['is_new']);
              $has_submenu = !empty($setting['has_submenu']);
              $is_disabled = ($is_pro_feature && !$is_pro) || $is_upcoming;
              $requires = $setting['requires'] ?? '';
              $is_hidden = $requires && empty($advanced_settings[$requires]);

              $card_classes = ['sc_setting_card sc-setting-card'];
              if ($is_enabled) $card_classes[] = 'is-active';
              if ($is_pro_feature) $card_classes[] = 'is-pro';
              if ($is_upcoming) $card_classes[] = 'is-upcoming';
              if ($is_new) $card_classes[] = 'is-new';
              if ($is_disabled) $card_classes[] = 'is-disabled';
              ?>
              <div class="<?php echo esc_attr(implode(' ', $card_classes)); ?>"
                data-setting="<?php echo esc_attr($setting_key); ?>"
                data-requires="<?php echo esc_attr($requires); ?>"
                <?php if ($is_hidden) echo 'style="display: none;"'; ?>
                data-status="<?php echo $is_enabled ? 'active' : 'inactive'; ?>"
                data-has-submenu="<?php echo $has_submenu ? 'true' : 'false'; ?>"
                data-submenu-slug="<?php echo esc_attr($setting['submenu_slug'] ?? ''); ?>">
                <div class="sc_setting_card_content">
                  <!-- item icon -->
                  <div class="sc_card_icon">
                    <i class="<?php echo esc_attr($setting['icon'] ?? 'sc-icon sci-settings'); ?>"></i>
                  </div>

                  <!-- text -->
                  <div class="sc_card_text">
                    <h4 class="sc_card_title">
                      <span class="title"><?php echo esc_html($setting['label']); ?></span>

                      <?php if ($is_new) : ?>
                        <div class="sc_card_badge new">
                          <?php esc_html_e('New', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                      <?php if ($is_pro_feature) : ?>
                        <div class="sc_card_badge pro">
                          <i class="sc-icon sci-pro"></i>
                          <?php esc_html_e('Pro', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                      <?php if ($is_upcoming) : ?>
                        <div class="sc_card_badge upcoming">
                          <i class="sc-icon sci-upcoming"></i>
                          <?php esc_html_e('Upcoming', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                    </h4>
                    <div class="sc_card_desc"><?php echo esc_html($setting['description'] ?? ''); ?></div>

                    <?php if (! empty($setting['doc_url'] || $setting['demo_url'])) : ?>
                      <div class="sc_card_actions">
                        <?php if (! empty($setting['doc_url'])) : ?>
                          <a class="sc_card_link" href="<?php echo esc_url($setting['doc_url']); ?>" target="_blank" title="<?php esc_attr_e('Documentation', 'sitecraft'); ?>">
                            <?php esc_html_e('Documentation', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>

                        <?php if (! empty($setting['demo_url'])) : ?>
                          <a class="sc_card_link" href="<?php echo esc_url($setting['demo_url']); ?>" target="_blank" title="<?php esc_attr_e('Preview', 'sitecraft'); ?>">
                            <?php esc_html_e('Preview', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <?php if (!$is_upcoming): ?>
                  <!-- toggle switcher -->
                  <label class="sc_card_switcher sc_switcher">
                    <input type="checkbox" class="sitecraft-advanced-toggle" data-setting="<?php echo esc_attr($setting_key); ?>"
                      data-pro="<?php echo $is_pro_feature ? 'true' : 'false'; ?>"
                      <?php checked($is_enabled); ?>
                      <?php disabled($is_disabled); ?>>
                    <span class="sitecraft-slider"></span>
                  </label>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Save Button -->
      <div class="sc-save-wrapper">
        <button type="button" class="sc-btn sc-btn-primary sc-save-settings-btn" disabled>
          <i class="sc-icon sci-save"></i>
          <?php esc_html_e('Save Changes', 'sitecraft'); ?>
        </button>
      </div>
    </div>
  <?php endif; ?>

  <!-- Import/Export -->
  <div class="sc_import_export_wrap">
    <div class="sc_import_export_header">
      <h3 class="header_title">
        <i class="sc-icon sci-down-up"></i>
        <?php esc_html_e('Import / Export', 'sitecraft'); ?>
      </h3>
    </div>

    <div class="sc_import_export_wrap_inner">
      <div class="sc_import_export_card export">
        <div class="card_header">
          <div class="card_icon">
            <i class="sc-icon sci-export"></i>
          </div>
          <div class="card_text">
            <h4 class="title">Export</h4>
            <div class="desc">Download a JSON file with all your SiteCraft settings.</div>
          </div>
        </div>

        <!-- Select All Checkbox -->
        <label class="sc_select_all_label">
          <input type="checkbox" id="export-select-all">
          <span class="checkbox_checkmark"></span>
          <strong><?php esc_html_e('Select All', 'sitecraft'); ?></strong>
        </label>

        <div class="sc_export_options">
          <label class="sc_export_checkbox_label">
            <input type="checkbox" id="export-widgets" class="export-checkbox">
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Widgets', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All widget enable/disable states', 'sitecraft'); ?></span>
          </label>

          <label class="sc_export_checkbox_label">
            <input type="checkbox" id="export-extensions" class="export-checkbox">
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Extensions', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All extension enable/disable states', 'sitecraft'); ?></span>
          </label>

          <label class="sc_export_checkbox_label">
            <input type="checkbox" id="export-integrations" class="export-checkbox">
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Integrations', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All integration configurations', 'sitecraft'); ?></span>
          </label>

          <label class="sc_export_checkbox_label">
            <input type="checkbox" id="export-advanced" class="export-checkbox">
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Advanced Settings', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('CPT Builder, Custom Fonts, Icons, etc.', 'sitecraft'); ?></span>
          </label>
        </div>

        <!-- Export Button - Initially Enabled (since all checked) -->
        <button type="button" class="sc_export_btn" id="sc-export-btn">
          <i class="sc-icon sci-export"></i>
          <span class="sc-export-text"><?php esc_html_e('Export Settings', 'sitecraft'); ?></span>
          <span class="sc-export-count"></span>
        </button>
      </div>

      <div class="sc_import_export_card import">
        <div class="card_header">
          <div class="card_icon">
            <i class="sc-icon sci-import"></i>
          </div>
          <div class="card_text">
            <h4 class="title">Import</h4>
            <div class="desc">Upload a JSON file to import settings.</div>
          </div>
        </div>

        <div class="sc_file_upload_area" id="sc-drop-area">
          <input class="hidden" type="file" id="sc-import-file" accept=".json,application/json">
          <button class="sc_browse_file" id="sc-browse-file">
            <span class="upload_icon"><i class="sc-icon sci-file-up"></i></span>
            <span class="upload_title"><?php esc_html_e('Drag & drop your JSON file here or Click', 'sitecraft'); ?></span>
            <p class="upload_desc"><?php esc_html_e('Only .json files exported from SiteCraft are accepted.', 'sitecraft'); ?></p>
          </button>
        </div>

        <div class="sc_file_area" id="sc-file-area" style="display: none;">
          <div class="file_icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check">
              <path d="M20 6 9 17l-5-5" />
            </svg>
          </div>
          <div class="file_content">
            <div class="file_text">
              <span class="file_name" id="sc-file-name"></span>
              <span class="file_size">
                <span id="sc-file-size"></span> <?php esc_html_e('-- Ready to import', 'sitecraft'); ?>
              </span>
            </div>

            <button type="button" class="sc_cancel_import" id="sc-cancel-import">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
              </svg>
            </button>
          </div>
        </div>

        <div class="sc_import_options" id="sc-import-options" style="display: none;">
          <label class="sc_import_checkbox_label">
            <input type="checkbox" class="import-checkbox" id="import-widgets" checked>
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Widgets', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All widget enable/disable states', 'sitecraft'); ?></span>
          </label>

          <label class="sc_import_checkbox_label">
            <input type="checkbox" class="import-checkbox" id="import-extensions" checked>
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Extensions', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All extension enable/disable states', 'sitecraft'); ?></span>
          </label>

          <label class="sc_import_checkbox_label">
            <input type="checkbox" class="import-checkbox" id="import-integrations" checked>
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Integrations', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('All integration configurations', 'sitecraft'); ?></span>
          </label>

          <label class="sc_import_checkbox_label">
            <input type="checkbox" class="import-checkbox" id="import-advanced" checked>
            <span class="checkbox_checkmark"></span>
            <span class="label"><?php esc_html_e('Advanced Settings', 'sitecraft'); ?></span>
            <span class="desc"><?php esc_html_e('CPT Builder, Custom Fonts, Icons, etc.', 'sitecraft'); ?></span>
          </label>
        </div>

        <div id="sc-import-actions" style="display: none;">
          <button type="button" class="sc_import_btn " id="sc-import-btn">
            <i class="sc-icon sci-import"></i>
            <?php esc_html_e('Import Settings', 'sitecraft'); ?>
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="sc_import_export_note">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info-icon lucide-info">
      <circle cx="12" cy="12" r="10" />
      <path d="M12 16v-4" />
      <path d="M12 8h.01" />
    </svg>
    <span class="text">Exported files contain only enable/disable states and configuration values -- no content, media, or templates. Importing will overwrite the selected settings with the values from the uploaded file.</span>
  </div>

  <!-- Reset -->
  <div class="sc_reset_wrap">
    <div class="sc_reset_header">
      <h3 class="header_title">
        <i class="sc-icon sci-alert"></i>
        <?php esc_html_e('Danger Zone', 'sitecraft'); ?>
      </h3>
    </div>

    <div class="sc_reset_wrap_inner">
      <div class="sc_reset_content">
        <h4 class="title"><?php esc_html_e('Reset All Settings', 'sitecraft'); ?></h4>
        <p class="desc">This will restore <span>all</span> SiteCraft settings to their factory defaults, including widget states, extensions, integrations, and advanced settings.</p>
        <div class="tags">
          <span>Widgets</span>
          <span>Extensions</span>
          <span>Integrations</span>
          <span>Advanced</span>
        </div>
        <p class="desc">We strongly recommend <span>exporting your settings</span> before performing a reset.</p>
      </div>

      <label class="sc_warning_checkbox">
        <input type="checkbox" id="confirm-reset">
        <span class="checkbox_checkmark"></span>
        <span class="sc_warning_text">
          <span class="title"><?php esc_html_e('I understand this cannot be undone', 'sitecraft'); ?></span>
          <span class="desc"><?php esc_html_e('All custom configuration will be permanently lost', 'sitecraft'); ?></span>
        </span>
      </label>

      <button type="button" class="sc_reset_btn" id="sc-reset-btn" disabled>
        <i class="sc-icon sci-rotate"></i>
        <?php esc_html_e('Reset All Settings', 'sitecraft'); ?>
      </button>
    </div>
  </div>

  <!-- Nonce for AJAX -->
  <?php wp_nonce_field('sitecraft_save_advanced_settings', 'sitecraft_advanced_nonce'); ?>
</div>