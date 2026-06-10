<?php

namespace SiteCraft\Extensions;

/**
 * Wrapper Link Elementor Extension
 *  
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Plugin;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Sc_Wrapper_Link class.
 */
class Sc_Wrapper_Link {

  /**
   * Constructor.
   */
  public function __construct() {
    add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'sc_register_wrapper_link_controls'], 10, 1);
    add_action('elementor/element/column/section_advanced/after_section_end', [$this, 'sc_register_wrapper_link_controls'], 10, 1);
    add_action('elementor/element/container/section_layout/after_section_end', [$this, 'sc_register_wrapper_link_controls'], 10, 1);
    add_action('elementor/element/common/_section_style/after_section_end', [$this, 'sc_register_wrapper_link_controls'], 10, 1);

    add_action('elementor/frontend/before_render', [$this, 'sc_apply_wrapper_link_settings'], 10);
  }

  /**
   * Register Wrapper Link Controls
   */
  public function sc_register_wrapper_link_controls($element) {

    $element->start_controls_section(
      'sc_wrapper_link',
      [
        'label' => sprintf(
          '<span class="sci-logo"></span> %s',
          esc_html__('Wrapper Link', 'sitecraft')
        ),
        'tab' => Controls_Manager::TAB_ADVANCED,
      ]
    );

    $element->add_control(
      'sc_enable_wrapper_link',
      [
        'label' => esc_html__('Enable Wrapper Link', 'sitecraft'),
        'type'  => Controls_Manager::SWITCHER,
      ]
    );

    $element->add_control(
      'sc_element_link',
      [
        'label'       => esc_html__('Link', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'dynamic'     => ['active' => true],
        'placeholder' => 'https://example.com',
        'options' => ['url', 'is_external', 'nofollow'],
        'condition'   => [
          'sc_enable_wrapper_link' => 'yes',
        ],
      ]
    );

    $element->end_controls_section();
  }

  /**
   * Apply Wrapper Link Attributes
   */
  public function sc_apply_wrapper_link_settings($element) {

    // Do not run inside Elementor Editor
    if (Plugin::$instance->editor->is_edit_mode() || Plugin::$instance->preview->is_preview_mode()) {
      return;
    }

    $enabled  = $element->get_settings_for_display('sc_enable_wrapper_link');
    $linkData = $element->get_settings_for_display('sc_element_link');

    if ('yes' !== $enabled || empty($linkData['url'])) {
      return;
    }

    // Sanitize URL
    $linkData['url'] = esc_url($linkData['url']);

    // Remove unwanted keys
    if (isset($linkData['custom_attributes'])) {
      unset($linkData['custom_attributes']);
    }

    // Add wrapper attributes
    $element->add_render_attribute(
      '_wrapper',
      [
        'style'                => 'cursor: pointer',
        'class'                => 'sc-wrapper-link',
        'data-sc-wrapper-link' => wp_json_encode($linkData),
        'tabindex'             => '0',
        'role'                 => 'link',
      ]
    );
  }
}
