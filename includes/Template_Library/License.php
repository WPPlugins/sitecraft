<?php

/**
 * Template library license state (stub).
 *
 * There is no license system yet. This class is the single place the rest of the
 * library asks "can this site insert pro templates?". When the pro version launches,
 * only this class changes.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * License class.
 */
class License {

  /**
   * Whether pro templates can be inserted on this site.
   *
   * @return bool
   */
  public static function is_pro_unlocked() {
    $unlocked = \SiteCraft\sitecraft_is_pro_active();

    /**
     * Filter whether pro library templates can be inserted.
     *
     * @param bool $unlocked Current state.
     */
    return (bool) apply_filters('sitecraft_template_library_can_insert_pro', $unlocked);
  }

  /**
   * License status for the editor.
   *
   * @return array
   */
  public static function get_status() {
    return [
      'unlocked' => self::is_pro_unlocked(),
      'status'   => self::is_pro_unlocked() ? 'active' : 'none',
    ];
  }

  /**
   * Extra headers sent to the library server.
   *
   * Free requests carry no site URL or license (WordPress.org privacy rules).
   *
   * @return array
   */
  public static function get_auth_headers() {
    return [];
  }
}
