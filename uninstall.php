<?php

/**
 * Uninstall SiteCraft: remove the template library's data.
 *
 * Only the library's own data is removed here: favorites, cache, and the development
 * preview page. Plugin settings are left as they are.
 *
 * @package SiteCraft
 */

// Exit if not called by WordPress.
if (!defined('WP_UNINSTALL_PLUGIN')) {
  exit;
}

/**
 * Remove library data of the current site.
 */
function sitecraft_uninstall_template_library() {
  global $wpdb;

  // Development preview page.
  $preview_post = (int) get_option('sitecraft_tl_mock_preview_post');

  if ($preview_post && 'page' === get_post_type($preview_post)) {
    wp_delete_post($preview_post, true);
  }

  delete_option('sitecraft_tl_mock_preview_post');
  delete_option('sitecraft_tl_epoch');
  delete_option('sitecraft_tl_manifest');

  // Cached lists and payloads (transients and their timeouts).
  // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- uninstall cleanup of our own transients.
  $wpdb->query(
    $wpdb->prepare(
      "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
      $wpdb->esc_like('_transient_sitecraft_tl_') . '%',
      $wpdb->esc_like('_transient_timeout_sitecraft_tl_') . '%'
    )
  );

  // Favorites of every user.
  delete_metadata('user', 0, 'sitecraft_tl_favorites', '', true);
}

if (is_multisite()) {
  // phpcs:ignore WordPress.WP.DeprecatedFunctions.wp_get_sitesFound -- not deprecated; list site IDs.
  foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $sitecraft_site_id) {
    switch_to_blog($sitecraft_site_id);
    sitecraft_uninstall_template_library();
    restore_current_blog();
  }
} else {
  sitecraft_uninstall_template_library();
}
