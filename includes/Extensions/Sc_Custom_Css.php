<?php

namespace SiteCraft\Extensions;

/**
 * Custom CSS Elementor Extension
 *  
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Core\DynamicTags\Dynamic_CSS;
use Elementor\Core\Files\CSS\Post;
use Elementor\Element_Base;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

class Sc_Custom_Css {

  public function __construct() {
    add_action('elementor/element/after_section_end', [$this, 'register_controls'], 10, 2);
    add_action('elementor/element/parse_css', [$this, 'add_post_css'], 10, 2);
  }

  /**
   * @param $element    Controls_Stack
   * @param $section_id string
   */
  public static function register_controls(Controls_Stack $element, $section_id) {

    // Only after Elementor Pro Custom CSS section
    if ('section_custom_css_pro' !== $section_id) {
      return;
    }

    $element->start_controls_section(
      'sc_section_custom_css',
      [
        'label' =>  sprintf('<span class="sci-logo"></span> %s', esc_html__('Custom CSS', 'sitecraft')),
        'tab' => Controls_Manager::TAB_ADVANCED,
      ]
    );
    $element->add_control(
      'sc_custom_css',
      [
        'label' => esc_html__('Add your own custom CSS', 'sitecraft'),
        'type' => Controls_Manager::CODE,
        'description' => sprintf(
          /* translators: 1: Link opening tag, 2: Link opening tag, 3: Link closing tag. */
          esc_html__('Use %1$scustom CSS%3$s to style your content or add %2$sthe "selector" prefix%3$s to target specific elements.', 'sitecraft'),
          '<a href="https://go.elementor.com/learn-more-panel-custom-css/" target="_blank">',
          '<a href="https://go.elementor.com/learn-more-panel-custom-css-selectors/" target="_blank">',
          '</a>'
        ),
        'language' => 'css',
        'render_type' => 'ui',
      ]
    );
    $element->end_controls_section();
  }

  /**
   * @param $post_css Post
   * @param $element  Element_Base
   */
  public static function add_post_css($post_css, $element) {
    if ($post_css instanceof Dynamic_CSS) {
      return;
    }

    $element_settings = $element->get_settings();

    if (empty($element_settings['sc_custom_css'])) {
      return;
    }

    $css = trim($element_settings['sc_custom_css']);

    if (empty($css)) {
      return;
    }
    $css = str_replace('selector', $post_css->get_element_unique_selector($element), $css);

    // Add a css comment
    $css = sprintf('/* Start custom CSS for %s, class: %s */', $element->get_name(), $element->get_unique_selector()) . $css . '/* End custom CSS */';

    $post_css->get_stylesheet()->add_raw_css($css);
  }
}