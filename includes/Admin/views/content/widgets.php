<?php

/**
 * Widgets content
 * 
 * @package SiteCraft
 */

if (!defined('ABSPATH')) {
  exit;
}

if (! current_user_can('manage_options')) {
  return;
}

$config = \SiteCraft\sitecraft_get_config();
$widgets    = \SiteCraft\sitecraft_get_widgets();
$settings = \SiteCraft\sitecraft_get_settings();
$categories = \SiteCraft\sitecraft_get_widget_categories();
$is_pro = \SiteCraft\sitecraft_is_pro_active();
$enabled_widgets = $settings['enabled_widgets'];

$total_widgets = count($widgets);
$active_widgets = count($settings['enabled_widgets']);
?>

<div class="sitecraft-tab-content sc_tab_content" data-tab="widgets">
  <div class="sc_tab_content_header">
    <div class="header_heading">
      <div class="header_icon">
        <i class="sc-icon sci-widgets"></i>
      </div>
      <div class="header_text">
        <h2 class="title"><?php esc_html_e('Widgets', 'sitecraft'); ?></h2>
        <div class="desc count">
          <span class="total ds-stat-total">
            <?php echo esc_html($total_widgets); ?><?php esc_html_e(' Total Widgets', 'sitecraft'); ?>
          </span>
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dot w-4 h-4 text-icon-secondary">
            <circle cx="12.1" cy="12.1" r="1"></circle>
          </svg>
          <span class="active ds-stat-active">
            <?php echo esc_html($active_widgets); ?><?php esc_html_e(' Active Widgets', 'sitecraft'); ?>
          </span>
        </div>
      </div>
    </div>

    <div class="header_right">
      <!-- enable all toggle -->
      <label class="sitecraft-switch sc_switcher sitecraft-toggle-all">
        <input type="checkbox" class="sitecraft-toggle-all-input" data-label-enable="<?php esc_attr_e('Enable All Widgets', 'sitecraft'); ?>" data-label-disable="<?php esc_attr_e('Disable All Widgets', 'sitecraft'); ?>">
        <span class="sitecraft-slider"></span>
        <span class="sitecraft-toggle-label"><?php esc_html_e('Enable All Widgets', 'sitecraft'); ?></span>
      </label>

      <!-- search box -->
      <div class="sc_search_box">
        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" class="search_icon" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
          <path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z"></path>
        </svg>
        <input type="text" class="sitecraft-search-input" placeholder="<?php esc_attr_e('Search widgets...', 'sitecraft'); ?>">
      </div>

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
        <?php esc_html_e('All Widgets', 'sitecraft'); ?>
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

      <?php if (empty($config['widgets']['elements']) || ! is_array($config['widgets']['elements'])) {
        echo '<p>' . esc_html__('No widgets available.', 'sitecraft') . '</p>';
        return;
      } ?>

      <?php foreach ($config['widgets']['elements'] as $category_key => $category) :
        if (empty($category['elements'])) continue;

        // Count active widgets in this category
        $category_widgets = $category['elements'];
        $category_active_count = 0;
        foreach ($category_widgets as $widget_key => $widget) {
          if (in_array($widget_key, $enabled_widgets)) {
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
                <?php printf("%s %s", esc_html($category['title']), esc_html__('Widgets', 'sitecraft')); ?>
                <span class="badge"><?php echo esc_html(count($category['elements'])); ?></span>
              </h3>

            </div>

            <div class="sc_category_toggle">
              <label class="sitecraft-switch sc_switcher sitecraft-category-toggle">
                <input type="checkbox" class="sitecraft-category-toggle-input" name="toggle-switch" data-group="<?php echo esc_attr($category_key); ?>" data-label-enable="<?php esc_attr_e('Enable All', 'sitecraft'); ?>" data-label-disable="<?php esc_attr_e('Disable All', 'sitecraft'); ?>"
                  <?php checked($category_active_count, count($category_widgets)); ?>>
                <span class="sitecraft-slider"></span>
                <span class="sitecraft-toggle-label"><?php esc_html_e('Enable All', 'sitecraft'); ?></span>
              </label>
            </div>
          </div>

          <div class="sc_toggle_wrap">
            <?php foreach ($category['elements'] as $widget_key => $widget) : ?>
              <?php
              $is_pro_feature = !empty($widget['is_pro']);
              $is_upcoming = !empty($widget['is_upcoming']);
              $is_new = !empty($widget['is_new']);
              $is_enabled  = in_array($widget_key, $settings['enabled_widgets'], true);
              $is_disabled = ($is_pro_feature && !$is_pro) || $is_upcoming;

              $classes = ['sitecraft-toggle-card sc_toggle_card'];
              if ($is_enabled) $classes[] = 'is-active';
              if ($is_pro_feature) $classes[] = 'is-pro';
              if ($is_upcoming) $classes[] = 'is-upcoming';
              if ($is_new) $classes[] = 'is-new';
              if ($is_disabled) $classes[] = 'is-disabled';
              ?>
              <div class="<?php echo esc_attr(implode(' ', $classes)); ?>"
                data-name="<?php echo esc_attr($widget_key); ?>"
                data-group="<?php echo esc_attr($category_key); ?>"
                data-status="<?php echo $is_enabled ? 'active' : 'inactive'; ?>"
                data-type="<?php echo $is_pro_feature ? 'pro' : ($is_upcoming ? 'upcoming' : ($is_new ? 'new' : 'free')); ?>"
                data-keywords="<?php echo esc_attr(implode(' ', $widget['keywords'] ?? [])); ?>"
                data-desc="<?php echo esc_attr($widget['description']); ?>">

                <div class="sc_toggle_card_content">

                  <!-- item icon -->
                  <div class="sc_toggle_icon">
                    <i class="<?php echo esc_attr($widget['icon'] ?? 'sc-icon sci-widgets'); ?>"></i>
                  </div>

                  <!-- text -->
                  <div class="sc_toggle_text">
                    <h4 class="sc_toggle_title">
                      <span class="title"><?php echo esc_html($widget['label']); ?></span>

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

                    <?php if (! empty($widget['doc_url'] || $widget['demo_url'] || $widget['youtube_url'])) : ?>
                      <div class="sc_toggle_actions">
                        <?php if (! empty($widget['doc_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($widget['doc_url']); ?>" target="_blank" title="<?php esc_attr_e('Documentation', 'sitecraft'); ?>">
                            <?php esc_html_e('Documentation', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>

                        <?php if (! empty($widget['demo_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($widget['demo_url']); ?>" target="_blank" title="<?php esc_attr_e('Preview', 'sitecraft'); ?>">
                            <?php esc_html_e('Preview', 'sitecraft'); ?>
                          </a>
                        <?php endif; ?>

                        <?php if (! empty($widget['youtube_url'])) : ?>
                          <a class="sc_toggle_link" href="<?php echo esc_url($widget['youtube_url']); ?>" target="_blank" title="<?php esc_attr_e('YouTube', 'sitecraft'); ?>">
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
                    <input type="checkbox" class="sitecraft-toggle-input" data-key="<?php echo esc_attr($widget_key); ?>" <?php checked($is_enabled); ?> <?php disabled($is_disabled); ?>>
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
    <?php wp_nonce_field('sitecraft_save_widgets', 'sitecraft_widgets_nonce'); ?>
  </div>
</div>