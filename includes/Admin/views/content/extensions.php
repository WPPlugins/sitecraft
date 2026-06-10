<?php

/**
 * Extensions Page Content
 *
 * @package SiteCraft
 */

if (! defined('ABSPATH')) {
  exit;
}

if (! current_user_can('manage_options')) {
  return;
}

$config = \SiteCraft\sitecraft_get_config();
$extensions    = \SiteCraft\sitecraft_get_extensions();
$settings = \SiteCraft\sitecraft_get_settings();
$categories = \SiteCraft\sitecraft_get_extension_categories();
$is_pro = \SiteCraft\sitecraft_is_pro_active();
$enabled_extensions = $settings['enabled_extensions'];

$total_extensions = count($extensions);
$active_extensions = count($settings['enabled_extensions']);
?>

<div class="sitecraft-tab-content sc_tab_content" data-tab="extensions">
  <div class="sc_tab_content_header">
    <div class="header_heading">
      <div class="header_icon">
        <i class="sc-icon sci-extensions"></i>
      </div>
      <div class="header_text">
        <h2 class="title"><?php esc_html_e('Extensions', 'sitecraft'); ?></h2>
        <div class="desc count">
          <span class="total ds-stat-total">
            <?php echo esc_html($total_extensions); ?><?php esc_html_e(' Total Extensions', 'sitecraft'); ?>
          </span>
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dot w-4 h-4 text-icon-secondary">
            <circle cx="12.1" cy="12.1" r="1"></circle>
          </svg>
          <span class="active ds-stat-active">
            <?php echo esc_html($active_extensions); ?><?php esc_html_e(' Active Extensions', 'sitecraft'); ?>
          </span>
        </div>
      </div>
    </div>

    <div class="header_right">
      <!-- enable all toggle -->
      <label class="sitecraft-switch sc_switcher sitecraft-toggle-all">
        <input type="checkbox" class="sitecraft-toggle-all-input" data-label-enable="<?php esc_attr_e('Enable All Extensions', 'sitecraft'); ?>" data-label-disable="<?php esc_attr_e('Disable All Extensions', 'sitecraft'); ?>">
        <span class="sitecraft-slider"></span>
        <span class="sitecraft-toggle-label"><?php esc_html_e('Enable All Extensions', 'sitecraft'); ?></span>
      </label>

      <!-- types -->
      <select class="sitecraft-filter-type">
        <option value="all"><?php esc_html_e('All Types', 'sitecraft'); ?></option>
        <option value="free"><?php esc_html_e('Free', 'sitecraft'); ?></option>
        <option value="pro"><?php esc_html_e('Pro', 'sitecraft'); ?></option>
        <option value="new"><?php esc_html_e('New', 'sitecraft'); ?></option>
        <option value="upcoming"><?php esc_html_e('Upcoming', 'sitecraft'); ?></option>
      </select>
    </div>
  </div>

  <!-- Filter Tabs -->
  <div class="sc-category-filters">
    <?php if (!empty($categories)): ?>
      <button class="sitecraft-filter-tab active" data-filter="all">
        <?php esc_html_e('All', 'sitecraft'); ?>
      </button>
      <?php foreach ($categories as $category_key => $category): ?>
        <button class="sitecraft-filter-tab" data-filter="<?php echo esc_attr($category_key) ?>">
          <?php echo esc_html($category['title']); ?>
        </button>
    <?php endforeach;
    endif; ?>
  </div>

  <div class="sc-category-wrapper">
    <!-- Items Groups (Categories) -->
    <div class="sitecraft-category-groups">

      <?php if (empty($config['extensions']['elements']) || ! is_array($config['extensions']['elements'])) {
        echo '<p>' . esc_html__('No extensions available.', 'sitecraft') . '</p>';
        return;
      } ?>

      <?php foreach ($config['extensions']['elements'] as $category_key => $category) :
        if (empty($category['elements'])) continue;

        // Count active extensions in this category
        $category_extensions = $category['elements'];
        $category_active_count = 0;
        foreach ($category_extensions as $extension_key => $extension) {
          if (in_array($extension_key, $enabled_extensions)) {
            $category_active_count++;
          }
        }
      ?>
        <div class="sitecraft-category-group" data-group="<?php echo esc_attr($category_key); ?>">
          <div class="sc_category_header">
            <div class="sc_category_header_title">
              <?php if (!empty($category['icon'])): ?>
                <span class="icon">
                  <i class="sc-icon <?php echo esc_attr($category['icon']); ?>"></i>
                </span>
              <?php endif; ?>

              <h3 class="title">
                <?php echo esc_html($category['title']); ?>
                <span class="badge"><?php echo esc_html(count($category['elements'])); ?></span>
              </h3>

            </div>

            <div class="sc_category_toggle">
              <label class="sitecraft-switch sc_switcher sitecraft-category-toggle">
                <input type="checkbox" class="sitecraft-category-toggle-input" name="toggle-switch" data-group="<?php echo esc_attr($category_key); ?>" data-label-enable="<?php esc_attr_e('Enable All', 'sitecraft'); ?>" data-label-disable="<?php esc_attr_e('Disable All', 'sitecraft'); ?>"
                  <?php checked($category_active_count, count($category_extensions)); ?>>
                <span class="sitecraft-slider"></span>
                <span class="sitecraft-toggle-label"><?php esc_html_e('Enable All', 'sitecraft'); ?></span>
              </label>
            </div>
          </div>

          <div class="sc_toggle_wrap">
            <?php foreach ($category['elements'] as $extension_key => $extension) : ?>
              <?php
              $is_pro_feature = ! empty($extension['is_pro']);
              $is_upcoming = ! empty($extension['is_upcoming']);
              $is_new = ! empty($extension['is_new']);
              $is_enabled  = in_array($extension_key, $settings['enabled_extensions'], true);
              $is_disabled = ($is_pro_feature && !$is_pro) || $is_upcoming;

              $classes = ['sitecraft-toggle-card sc_toggle_card'];
              if ($is_enabled) $classes[] = 'is-active';
              if ($is_pro_feature) $classes[] = 'is-pro';
              if ($is_upcoming) $classes[] = 'is-upcoming';
              if ($is_new) $classes[] = 'is-new';
              if ($is_disabled) $classes[] = 'is-disabled';
              ?>
              <div class="<?php echo esc_attr(implode(' ', $classes)); ?>"
                data-name="<?php echo esc_attr($extension_key); ?>"
                data-group="<?php echo esc_attr($category_key); ?>"
                data-status="<?php echo $is_enabled ? 'active' : 'inactive'; ?>"
                data-type="<?php echo $is_pro_feature ? 'pro' : ($is_upcoming ? 'upcoming' : ($is_new ? 'new' : 'free')); ?>"
                data-keywords="<?php echo esc_attr(implode(' ', $extension['keywords'] ?? [])); ?>"
                data-desc="<?php echo esc_attr($extension['description']); ?>">

                <div class="sc_toggle_card_content">

                  <!-- item icon -->
                  <div class="sc_toggle_icon">
                    <i class="<?php echo esc_attr($extension['icon'] ?? 'sc-icon sci-extensions'); ?>"></i>
                  </div>

                  <!-- text -->
                  <div class="sc_toggle_text">
                    <h4 class="sc_toggle_title">
                      <span class="title"><?php echo esc_html($extension['label']); ?></span>

                      <?php if ($is_new) : ?>
                        <div class="sc_toggle_badge new">
                          <?php esc_html_e('New', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                      <?php if ($is_pro_feature) : ?>
                        <div class="sc_toggle_badge pro">
                          <i class="sc-icon sci-pro"></i>
                          <?php esc_html_e('Pro', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                      <?php if ($is_upcoming) : ?>
                        <div class="sc_toggle_badge upcoming">
                          <i class="sc-icon sci-upcoming"></i>
                          <?php esc_html_e('Upcoming', 'sitecraft'); ?>
                        </div>
                      <?php endif; ?>
                    </h4>

                    <?php if (! empty($extension['doc_url'] || $extension['demo_url'] || $extension['youtube_url'])) : ?>
                      <div class="sc_toggle_actions">
                        <?php if (! empty($extension['doc_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($extension['doc_url']); ?>" target="_blank" title="<?php esc_attr_e('Documentation', 'sitecraft'); ?>">
                            <?php esc_html_e('Documentation', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>

                        <?php if (! empty($extension['demo_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($extension['demo_url']); ?>" target="_blank" title="<?php esc_attr_e('Preview', 'sitecraft'); ?>">
                            <?php esc_html_e('Preview', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>

                        <?php if (! empty($extension['youtube_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($extension['youtube_url']); ?>" target="_blank" title="<?php esc_attr_e('YouTube', 'sitecraft'); ?>">
                            <?php esc_html_e('YouTube', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <?php if (!$is_upcoming): ?>
                  <!-- toggle switcher -->
                  <label class="sitecraft-switch sc_switcher">
                    <input type="checkbox" class="sitecraft-toggle-input" data-key="<?php echo esc_attr($extension_key); ?>" <?php checked($is_enabled); ?> <?php disabled($is_disabled); ?>>
                    <span class="sitecraft-slider"></span>
                  </label>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Save Button -->
    <div class="sc-save-wrapper">
      <button type="button" class="sc-btn sc-btn-primary sitecraft-save-btn" disabled>
        <i class="sc-icon sci-save"></i>
        <?php esc_html_e('Save Changes', 'sitecraft'); ?>
      </button>
    </div>

    <!-- Nonce for AJAX -->
    <?php wp_nonce_field('sitecraft_save_extensions', 'sitecraft_extensions_nonce'); ?>
  </div>
</div>