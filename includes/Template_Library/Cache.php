<?php

/**
 * Template library cache.
 *
 * Lists are kept in transients: fresh for 12 hours, then revalidated with the server
 * (ETag) and served stale for up to 7 days if the server cannot be reached. A change of
 * the server "manifest version" or the Sync button bumps an epoch that retires every key.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Cache class.
 */
class Cache {

  const PREFIX          = 'sitecraft_tl_';
  const EPOCH_OPTION    = 'sitecraft_tl_epoch';
  const MANIFEST_OPTION = 'sitecraft_tl_manifest';
  const FRESH_FOR       = 12 * HOUR_IN_SECONDS;
  const STALE_FOR       = 7 * DAY_IN_SECONDS;
  const PAYLOAD_FOR     = HOUR_IN_SECONDS;
  const MANIFEST_EVERY  = 6 * HOUR_IN_SECONDS;

  /**
   * Cache epoch.
   *
   * @return string
   */
  private static function epoch() {
    return (string) get_option(self::EPOCH_OPTION, '0');
  }

  /**
   * Key for a request.
   *
   * @param string $path Route.
   * @param array  $args Query arguments.
   * @return string
   */
  public static function key($path, $args) {
    ksort($args);
    return self::PREFIX . md5(self::epoch() . '|' . $path . '|' . wp_json_encode($args) . '|' . get_locale() . '|' . SITECRAFT_VERSION);
  }

  /**
   * Get an entry: array{data, etag, time} or false.
   *
   * @param string $key Key.
   * @return array|false
   */
  public static function get($key) {
    $entry = get_transient($key);
    return is_array($entry) && isset($entry['data']) ? $entry : false;
  }

  /**
   * Store an entry.
   *
   * @param string $key  Key.
   * @param mixed  $data Data.
   * @param string $etag ETag header, if any.
   */
  public static function set($key, $data, $etag = '') {
    set_transient($key, ['data' => $data, 'etag' => $etag, 'time' => time()], self::STALE_FOR);
  }

  /**
   * Is the entry still fresh?
   *
   * @param array $entry Entry.
   * @return bool
   */
  public static function is_fresh($entry) {
    return isset($entry['time']) && (time() - (int) $entry['time']) < self::FRESH_FOR;
  }

  /**
   * Cached template payload (free templates only), valid for one hour.
   *
   * @param int $id Template ID.
   * @return array|false
   */
  public static function get_payload($id) {
    $entry = self::get(self::PREFIX . 'tpl_' . md5(self::epoch() . '|' . (int) $id));
    return $entry && (time() - (int) $entry['time']) < self::PAYLOAD_FOR ? $entry['data'] : false;
  }

  /**
   * Cache a free template payload.
   *
   * @param int   $id      Template ID.
   * @param array $payload Payload.
   */
  public static function set_payload($id, $payload) {
    set_transient(self::PREFIX . 'tpl_' . md5(self::epoch() . '|' . (int) $id), ['data' => $payload, 'etag' => '', 'time' => time()], self::PAYLOAD_FOR);
  }

  /**
   * Drop everything: new epoch and delete stored transients.
   */
  public static function flush() {
    global $wpdb;

    update_option(self::EPOCH_OPTION, (string) microtime(true), false);

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- clearing our own transients.
    $wpdb->query(
      $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        $wpdb->esc_like('_transient_' . self::PREFIX) . '%',
        $wpdb->esc_like('_transient_timeout_' . self::PREFIX) . '%'
      )
    );
  }

  /**
   * Ask the server whether the library changed (at most every 6 hours). Called only when
   * a user opens the library, never on editor or admin load.
   *
   * @param string $url     Manifest URL.
   * @param array  $headers Request headers.
   */
  public static function maybe_check_manifest($url, $headers) {
    $stored = get_option(self::MANIFEST_OPTION, []);
    $stored = is_array($stored) ? $stored : [];

    if (!empty($stored['checked']) && (time() - (int) $stored['checked']) < self::MANIFEST_EVERY) {
      return;
    }

    $response = wp_remote_get($url, ['timeout' => 5, 'user-agent' => Server_Client::user_agent(), 'headers' => $headers]);
    $stored['checked'] = time();

    if (!is_wp_error($response) && 200 === (int) wp_remote_retrieve_response_code($response)) {
      $data    = json_decode(wp_remote_retrieve_body($response), true);
      $version = is_array($data) && isset($data['manifest_version']) ? sanitize_text_field($data['manifest_version']) : '';

      if ($version && isset($stored['version']) && $stored['version'] !== $version) {
        self::flush();
      }

      if ($version) {
        $stored['version'] = $version;
      }
    }

    update_option(self::MANIFEST_OPTION, $stored, false);
  }
}
