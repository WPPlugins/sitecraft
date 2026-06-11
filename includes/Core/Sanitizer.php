<?php

/**
 * Sanitize array values
 *
 * @package SiteCraft
 */

namespace SiteCraft\Core;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

class Sanitizer {

  /**
   * Recursively sanitize array values
   *
   * @param mixed $input
   * @return mixed
   */
  public static function sanitize_array($input) {
    if (! is_array($input)) {
      return is_numeric($input)
        ? $input
        : sanitize_text_field($input);
    }

    foreach ($input as $key => $value) {
      $input[$key] = self::sanitize_array($value);
    }

    return $input;
  }
}
