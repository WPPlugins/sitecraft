<?php

/**
 * Admin Dashboard Tab Navigation
 *
 * Handles the tab navigation UI for the SiteCraft admin dashboard.
 *
 * @package SiteCraft
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Get tab URL.
 *
 * @param string $tab Tab slug.
 * @return string
 */
if (!function_exists('sitecraft_get_tab_url')) {
  function sitecraft_get_tab_url($tab) {

    $tab = sanitize_key($tab);

    return add_query_arg(
      array(
        'page' => 'sitecraft',
        'tab'  => $tab,
      ),
      admin_url('admin.php')
    );
  }
}

/**
 * Get current tab safely.
 */
$current_tab = 'dashboard';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
if (isset($_GET['tab'])) {
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe read-only usage.
  $current_tab = sanitize_key(wp_unslash($_GET['tab']));
}

/**
 * Tab configuration.
 *
 * Developers can add/modify tabs using:
 * add_filter( 'sitecraft_admin_dashboard_tabs', function( $tabs ) { ... } );
 */
$tabs = apply_filters(
  'sitecraft_admin_dashboard_tabs',
  [
    'dashboard'    => [
      'label' => __('Dashboard', 'sitecraft'),
      'icon'  => 'sc-icon sci-dashboard',
      'order' => 1,
    ],
    'widgets'      => [
      'label' => __('Widgets', 'sitecraft'),
      'icon'  => 'sc-icon sci-widgets',
      'order' => 2,
    ],
    'extensions'   => [
      'label' => __('Extensions', 'sitecraft'),
      'icon'  => 'sc-icon sci-extensions',
      'order' => 3,
    ],
    // 'integrations' => [
    //   'label' => __('Integrations', 'sitecraft'),
    //   'icon'  => 'sc-icon sci-integrations',
    //   'order' => 4,
    // ],
    'settings'     => [
      'label' => __('Settings', 'sitecraft'),
      'icon'  => 'sc-icon sci-settings',
      'order' => 5,
    ],
  ]
);

/**
 * Sort tabs by order value.
 */
uasort(
  $tabs,
  function ($a, $b) {
    return ($a['order'] ?? 50) <=> ($b['order'] ?? 50);
  }
);

/**
 * Validate current tab.
 */
if (!isset($tabs[$current_tab])) {
  $current_tab = 'dashboard';
}
?>

<nav class="sc_tabs_nav">
  <?php foreach ($tabs as $tab_key => $tab): ?>

    <?php
    // Build button classes.
    $classes = 'sc_tab_btn';
    if ($current_tab === $tab_key) {
      $classes .= ' active';
    }

    // Sanitize icon classes (multiple classes allowed).
    $icon = '';
    if (!empty($tab['icon'])) {
      $icon_classes = explode(' ', $tab['icon']);
      $icon_classes = array_map('sanitize_html_class', $icon_classes);
      $icon         = implode(' ', $icon_classes);
    }
    ?>

    <a
      href="<?php echo esc_url(sitecraft_get_tab_url($tab_key)); ?>"
      class="<?php echo esc_attr($classes); ?>"
      data-tab="<?php echo esc_attr($tab_key); ?>">
      <?php if (!empty($icon)): ?>
        <i class="tab_icon <?php echo esc_attr($icon); ?>"></i>
      <?php endif; ?>

      <?php echo esc_html($tab['label']); ?>
    </a>

  <?php endforeach; ?>
</nav>