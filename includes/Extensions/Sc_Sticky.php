<?php

namespace SiteCraft\Extensions;

/**
 * Sticky Elementor Extension
 *
 * Makes containers and sections sticky: headers, sidebars or any block,
 * with options that follow Elementor Pro's sticky.
 *
 * @package SiteCraft
 * @since 1.2.0
 */

use Elementor\Controls_Manager;
use Elementor\Plugin;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Sc_Sticky class.
 */
class Sc_Sticky {

  /**
   * Constructor.
   */
  public function __construct() {
    add_action('elementor/element/container/section_layout/after_section_end', [$this, 'register_controls'], 20, 1);
    add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'register_controls'], 20, 1);

    add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);
    // Runs only where Elementor's own script does, including the editor preview.
    add_action('elementor/frontend/after_enqueue_scripts', [$this, 'enqueue_script']);
  }

  /**
   * Enqueue the sticky styles
   */
  public function enqueue_styles() {
    wp_enqueue_style('sitecraft-sticky', SITECRAFT_ASSETS_URL . 'css/extensions/sticky.min.css', [], SITECRAFT_VERSION);
  }

  /**
   * Enqueue the sticky script
   */
  public function enqueue_script() {
    wp_enqueue_script('sitecraft-sticky', SITECRAFT_ASSETS_URL . 'js/extensions/sticky.min.js', ['elementor-frontend'], SITECRAFT_VERSION, true);
  }

  /**
   * Register Sticky controls. The script reads them as element settings, so
   * they work the same on the site and in the editor.
   *
   * @param \Elementor\Element_Base $element Container or section.
   */
  public function register_controls($element) {
    $section = [
      'label' => sprintf('<span class="sci-logo"></span> %s', esc_html__('Sticky', 'sitecraft')),
      'tab'   => Controls_Manager::TAB_ADVANCED,
    ];

    // Elementor Pro has its own sticky. Keep ours only where it is already set up.
    if (defined('ELEMENTOR_PRO_VERSION')) {
      $section['condition'] = ['sc_sticky!' => ''];
    }

    $element->start_controls_section('sc_section_sticky', $section);

    // Settings the script needs, applied without re-rendering the element.
    $live   = ['frontend_available' => true, 'render_type' => 'none'];
    $active = ['sc_sticky!' => ''];

    $element->add_control(
      'sc_sticky',
      $live + [
        'label'   => esc_html__('Sticky', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '',
        'options' => [
          ''          => esc_html__('None', 'sitecraft'),
          'top'       => esc_html__('Top', 'sitecraft'),
          'bottom'    => esc_html__('Bottom', 'sitecraft'),
          'scroll'    => esc_html__('After Scroll Height', 'sitecraft'),
          'scroll_up' => esc_html__('On Scroll Up', 'sitecraft'),
        ],
      ]
    );

    $element->add_control(
      'sc_sticky_scroll_height',
      $live + [
        'label'     => esc_html__('Scroll Height (px)', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'default'   => 300,
        'min'       => 0,
        'condition' => ['sc_sticky' => 'scroll'],
      ]
    );

    [$devices, $all] = $this->get_devices();

    $element->add_control(
      'sc_sticky_devices',
      $live + [
        'label'       => esc_html__('Sticky On', 'sitecraft'),
        'type'        => Controls_Manager::SELECT2,
        'multiple'    => true,
        'label_block' => true,
        'default'     => $all,
        'options'     => $devices,
        'condition'   => $active,
      ]
    );

    $offsets = [
      'sc_sticky_offset'         => esc_html__('Offset', 'sitecraft'),
      'sc_sticky_effects_offset' => esc_html__('Effects Offset', 'sitecraft'),
      'sc_sticky_anchor_offset'  => esc_html__('Anchor Offset', 'sitecraft'),
    ];

    foreach ($offsets as $key => $label) {
      $element->add_responsive_control(
        $key,
        $live + [
          'label'     => $label,
          'type'      => Controls_Manager::NUMBER,
          'default'   => 0,
          'min'       => 0,
          'condition' => $active,
        ]
      );
    }

    $element->add_control(
      'sc_sticky_stay_in_column',
      $live + [
        'label'       => esc_html__('Stay In Column', 'sitecraft'),
        'type'        => Controls_Manager::SWITCHER,
        'description' => esc_html__('For sidebars: stick only until the parent container ends. A parent with overflow hidden stops it from sticking.', 'sitecraft'),
        'condition'   => ['sc_sticky' => ['top', 'bottom']],
      ]
    );

    $element->add_control(
      'sc_sticky_transparent',
      $live + [
        'label'       => esc_html__('Transparent Header', 'sitecraft'),
        'type'        => Controls_Manager::SWITCHER,
        'description' => esc_html__('Lay this element over the content below it.', 'sitecraft'),
        'condition'   => [
          'sc_sticky'                 => ['top', 'scroll', 'scroll_up'],
          'sc_sticky_stay_in_column!' => 'yes',
        ],
      ]
    );

    $element->add_control(
      'sc_sticky_help',
      [
        'type'            => Controls_Manager::RAW_HTML,
        'raw'             => esc_html__('Once past the Effects Offset the element gets the class sc-sticky-effects, which you can style with custom CSS.', 'sitecraft'),
        'content_classes' => 'elementor-descriptor',
        'condition'       => $active,
      ]
    );

    $element->end_controls_section();
  }

  /**
   * The site's active devices, largest first
   *
   * @return array [options, keys]
   */
  private function get_devices() {
    $breakpoints = Plugin::$instance->breakpoints->get_active_breakpoints();
    $options     = [];

    if (isset($breakpoints['widescreen'])) {
      $options['widescreen'] = $breakpoints['widescreen']->get_label();
      unset($breakpoints['widescreen']);
    }

    $options['desktop'] = esc_html__('Desktop', 'sitecraft');

    foreach (array_reverse($breakpoints) as $key => $breakpoint) {
      $options[$key] = $breakpoint->get_label();
    }

    return [$options, array_keys($options)];
  }
}
