<?php

/**
 * Widget base trait.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Elementor\Traits;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Widget_Base trait.
 */
trait Widget_Base {

  /**
   * Get widget name
   *
   * @return string
   */
  public function get_name() {
    $key = $this->get_widget_key();

    if (strpos($key, 'sc-') === 0) {
      return $key;
    }

    return 'sc-' . $key;
  }


  /**
   * Get widget title.
   *
   * @return string
   */
  public function get_title() {
    $config = $this->get_widget_config();
    return $config['label'] ?? 'SiteCraft Widget';
  }


  /**
   * Get widget icon.
   *
   * @return string
   */
  public function get_icon() {
    $config = $this->get_widget_config();
    return $config['icon'] ?? 'eicon-code';
  }


  /**
   * Get widget categories.
   *
   * @return array
   */
  public function get_categories() {
    $cat = $this->get_sitecraft_category();
    return !empty($cat) ? [$cat] : ['sitecraft-general'];
  }


  /**
   * Get SiteCraft category.
   *
   * @return string
   */
  protected function get_sitecraft_category() {
    return 'sitecraft-general';
  }

  /**
   * Get widget keywords.
   *
   * @return array
   */
  public function get_keywords() {
    $config = $this->get_widget_config();
    return $config['keywords'] ?? [];
  }


  /**
   * Get widget help URL.
   *
   * @return string
   */
  public function get_custom_help_url() {
    $config = $this->get_widget_config();

    return (!empty($config['doc_url']) && $config['doc_url'] !== '#')
      ? $config['doc_url']
      : '';
  }


  /**
   * Render widget output on the frontend.
   */
  protected function render() {
    $this->render_widget();
  }

  /**
   * Render widget content.
   * Override this method in child classes.
   */
  protected function render_widget() {
    echo '<div>Widget output not implemented.</div>';
  }



  /**
   * Get widget key (MUST be overridden).
   *
   * @return string
   */
  protected function get_widget_key() {
    throw new \Exception('Widget key must be defined.');
  }


  /**
   * Get widget config from global config.
   *
   * @return array
   */
  protected function get_widget_config() {
    static $cache = [];

    $key = $this->get_widget_key();

    if (empty($key)) {
      return [];
    }

    if (!isset($cache[$key])) {
      $widgets = \SiteCraft\sitecraft_get_widgets();
      $cache[$key] = $widgets[$key] ?? [];
    }

    return $cache[$key];
  }
}
