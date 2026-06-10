<?php

/**
 * Admin Dashboard Main Page
 *
 * @package SiteCraft
 */

if (!defined('ABSPATH')) {
  exit;
}

// Permission check.
if (!current_user_can('manage_options')) {
  return;
}

// Get current tab safely.
$current_tab = 'dashboard';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
if (isset($_GET['tab'])) {
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
  $current_tab = sanitize_key(wp_unslash($_GET['tab']));
}

$content_dir = plugin_dir_path(__FILE__) . 'content/';

// Whitelisted tabs.
$allowed_tabs = array(
  'dashboard',
  'widgets',
  'extensions',
  'integrations',
  'settings',
);

if (!in_array($current_tab, $allowed_tabs, true)) {
  $current_tab = 'dashboard';
}
?>
<div class="sc-admin-notices"></div>

<div class="sitecraft-dashboard">
  <!-- Header -->
  <header class="sc_header">
    <div class="sc_header_inner">
      <div class="sc_header_logo">
        <div class="sc_logo_img">
          <img src="<?php echo esc_url(SITECRAFT_ASSETS_URL . 'images/admin/admin-logo.svg'); ?>" alt="SiteCraft">
        </div>
        <div class="sc_logo_text">
          <span class="brand_text">SiteCraft</span>
          <span class="tagline">for Elementor</span>
        </div>

        <div class="sc_plugin_version">
          <?php echo esc_html('v' . SITECRAFT_VERSION); ?>
        </div>
      </div>

      <div class="sc_header_right">
        <!-- <?php if (!\SiteCraft\sitecraft_is_pro_active()): ?>
          <a
            href="<?php echo esc_url(admin_url('admin.php?page=sitecraft-upgrade')); ?>"
            class="sc-btn sc-btn-primary">
            <?php esc_html_e('Get Full Control', 'sitecraft'); ?>
            <i class="sc-icon sci-arrow-up-right"></i>
          </a>
        <?php endif; ?> -->

        <a href="https://sitecraft.themeshala.com/docs/" target="_blank" class="sc-btn sc-btn-secondary">
          Documentation <i class="sc-icon sci-square-arrow-out-up-right"></i>
        </a>
      </div>
    </div>

    <!-- Tabs Navigation -->
    <?php require plugin_dir_path(__FILE__) . 'partials/tabs.php'; ?>
  </header>


  <!-- Tab Content -->
  <div class="sc-tab-content">
    <?php
    $initial_file = $content_dir . $current_tab . '.php';

    if (file_exists($initial_file)) {
      require $initial_file;
    } else {
      require $content_dir . 'dashboard.php';
    }
    ?>
  </div>

</div>