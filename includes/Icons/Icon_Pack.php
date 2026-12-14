<?php

/**
 * Reads an IcoMoon or Fontello zip.
 *
 * Nothing is extracted to a path taken from the archive: only the manifest and
 * the font files are read, and the fonts are written under our own names.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Icons;

use SiteCraft\Fonts\Admin_Page as Font_Check;
use WP_Error;
use ZipArchive;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Icon pack parser.
 */
class Icon_Pack {

  const MAX_ZIP_SIZE      = 5242880;  // 5 MB.
  const MAX_FILE_SIZE     = 5242880;  // 5 MB per file inside the zip.
  const MAX_ENTRIES       = 2000;
  const MAX_ICONS         = 5000;
  const FONT_EXTENSIONS   = ['woff2', 'woff', 'ttf'];

  /**
   * Read a pack.
   *
   * @param string $path Zip file path.
   * @return array|WP_Error [name, icons => name => code point, fonts => extension => bytes].
   */
  public static function read($path) {
    if (! class_exists('ZipArchive')) {
      return new WP_Error('sc_icons', __('The PHP zip extension is needed to read icon packs.', 'sitecraft'));
    }

    $zip = new ZipArchive();

    if (true !== $zip->open($path)) {
      return new WP_Error('sc_icons', __('This file is not a readable zip.', 'sitecraft'));
    }

    $result = self::read_zip($zip);
    $zip->close();

    return $result;
  }

  /**
   * Read an open archive.
   *
   * @param ZipArchive $zip Archive.
   * @return array|WP_Error
   */
  private static function read_zip(ZipArchive $zip) {
    $unknown = new WP_Error('sc_icons', __('No IcoMoon (selection.json) or Fontello (config.json) pack was found in the zip.', 'sitecraft'));

    if ($zip->numFiles > self::MAX_ENTRIES) {
      return new WP_Error('sc_icons', __('The zip has too many files.', 'sitecraft'));
    }

    $names    = [];
    $manifest = '';

    for ($i = 0; $i < $zip->numFiles; $i++) {
      $name = (string) $zip->getNameIndex($i);

      if (0 === strpos($name, '__MACOSX/')) {
        continue;
      }

      $names[] = $name;

      // At the root or one folder down.
      if (! $manifest && preg_match('#^([^/]+/)?(selection|config)\.json$#', $name)) {
        $manifest = $name;
      }
    }

    if (! $manifest) {
      return $unknown;
    }

    $data = json_decode((string) self::read_entry($zip, $manifest), true);

    if (! is_array($data)) {
      return $unknown;
    }

    $is_icomoon = 'selection.json' === basename($manifest);
    $pack       = $is_icomoon ? self::parse_icomoon($data) : self::parse_fontello($data);

    if (! $pack['icons']) {
      return $unknown;
    }

    if (count($pack['icons']) > self::MAX_ICONS) {
      return new WP_Error('sc_icons', __('The pack has too many icons.', 'sitecraft'));
    }

    $base   = false === strpos($manifest, '/') ? '' : dirname($manifest) . '/';
    $folder = $base . ($is_icomoon ? 'fonts/' : 'font/');

    $pack['source'] = $is_icomoon ? 'IcoMoon' : 'Fontello';
    $pack['fonts']  = [];

    foreach ($names as $name) {
      $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

      if (0 !== strpos($name, $folder) || isset($pack['fonts'][$extension]) || ! in_array($extension, self::FONT_EXTENSIONS, true)) {
        continue;
      }

      $bytes = self::read_entry($zip, $name);

      if (null !== $bytes && self::has_font_signature($bytes, $extension)) {
        $pack['fonts'][$extension] = $bytes;
      }
    }

    if (! $pack['fonts']) {
      return new WP_Error('sc_icons', __('The pack has no usable WOFF2, WOFF or TTF font file.', 'sitecraft'));
    }

    return $pack;
  }

  /**
   * Read one entry, refusing anything over the size limit.
   *
   * @param ZipArchive $zip  Archive.
   * @param string     $name Entry name.
   * @return string|null
   */
  private static function read_entry(ZipArchive $zip, $name) {
    $bytes = $zip->getFromName($name, self::MAX_FILE_SIZE + 1);

    return false === $bytes || strlen($bytes) > self::MAX_FILE_SIZE ? null : $bytes;
  }

  /**
   * Check font bytes with the same signatures as Custom Fonts.
   *
   * @param string $bytes     File content.
   * @param string $extension Extension.
   * @return bool
   */
  private static function has_font_signature($bytes, $extension) {
    return Font_Check::has_signature(substr($bytes, 0, 4), $extension);
  }

  /**
   * IcoMoon selection.json.
   *
   * @param array $data Manifest.
   * @return array
   */
  private static function parse_icomoon(array $data) {
    $icons = [];

    foreach ((array) ($data['icons'] ?? []) as $icon) {
      $properties = $icon['properties'] ?? [];
      // Aliases are written as "home, house".
      $name = explode(',', (string) ($properties['name'] ?? ''))[0];

      self::add_icon($icons, $name, $properties['code'] ?? 0);
    }

    return [
      'name'  => (string) ($data['metadata']['name'] ?? ''),
      'icons' => $icons,
    ];
  }

  /**
   * Fontello config.json.
   *
   * @param array $data Manifest.
   * @return array
   */
  private static function parse_fontello(array $data) {
    $icons = [];

    foreach ((array) ($data['glyphs'] ?? []) as $glyph) {
      self::add_icon($icons, (string) ($glyph['css'] ?? ''), $glyph['code'] ?? 0);
    }

    return [
      'name'  => (string) ($data['name'] ?? ''),
      'icons' => $icons,
    ];
  }

  /**
   * Add one icon if its name and code point are safe to put in CSS.
   *
   * @param array  $icons Icons so far.
   * @param string $name  Icon name.
   * @param mixed  $code  Code point.
   */
  private static function add_icon(array &$icons, $name, $code) {
    $name = trim((string) preg_replace('/[^a-z0-9_\-]+/', '-', strtolower(trim($name))), '-');
    $code = is_numeric($code) ? (int) $code : 0;

    if ('' === $name || $code < 1 || $code > 0x10FFFF) {
      return;
    }

    $icons[$name] = $code;
  }
}
