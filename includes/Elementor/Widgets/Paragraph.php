<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Paragraph Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Paragraph extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'paragraph';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend'];
  }

  protected function is_dynamic_content(): bool {
    return false;
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_style_controls();
  }

  // register controls
  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_text',
      [
        'label'   => esc_html__('Text', 'sitecraft'),
        'type'    => Controls_Manager::WYSIWYG,
        'default' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
        'ai'      => [
          'type' => 'text',
        ],
        'dynamic' => [
          'active' => true,
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'left'    => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center'  => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-text-align-center',
          ],
          'right'   => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
          'justify' => [
            'title' => esc_html__('Justify', 'sitecraft'),
            'icon'  => 'eicon-text-align-justify',
          ],
        ],
        'default'   => 'left',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}} ' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  // content styles
  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_paragraph_styling',
      [
        'label' => esc_html__("Content", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'paragraph_option_1',
      [
        'label'     => esc_html__('Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_heading_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} h1, {{WRAPPER}} h2, {{WRAPPER}} h3, {{WRAPPER}} h4, {{WRAPPER}} h5, {{WRAPPER}} h6',
      ]
    );
    $this->start_controls_tabs('sc_heading_style_tabs');
    $this->start_controls_tab(
      'sc_heading_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_heading_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} h1' => 'color: {{VALUE}}',
          '{{WRAPPER}} h2' => 'color: {{VALUE}}',
          '{{WRAPPER}} h3' => 'color: {{VALUE}}',
          '{{WRAPPER}} h4' => 'color: {{VALUE}}',
          '{{WRAPPER}} h5' => 'color: {{VALUE}}',
          '{{WRAPPER}} h6' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_heading_link_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} h1 a' => 'color: {{VALUE}}',
          '{{WRAPPER}} h2 a' => 'color: {{VALUE}}',
          '{{WRAPPER}} h3 a' => 'color: {{VALUE}}',
          '{{WRAPPER}} h4 a' => 'color: {{VALUE}}',
          '{{WRAPPER}} h5 a' => 'color: {{VALUE}}',
          '{{WRAPPER}} h6 a' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'ts_heading_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_heading_link_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} h1 a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} h2 a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} h3 a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} h4 a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} h5 a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} h6 a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_heading_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} h1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} h5' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} h6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // text
    $this->add_control(
      'paragraph_option_2',
      [
        'label'     => esc_html__('Text', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_text_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-paragraph',
      ]
    );
    $this->start_controls_tabs('sc_text_style_tabs');
    $this->start_controls_tab(
      'sc_text_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_text_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-paragraph' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_text_link_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-paragraph a' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'ts_text_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_text_link_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-paragraph a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_text_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-paragraph p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'paragraph_option_3',
      [
        'label'     => esc_html__('List', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_list_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} ul, {{WRAPPER}} ol',
      ]
    );
    $this->start_controls_tabs('sc_list_style_tabs');
    $this->start_controls_tab(
      'sc_list_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_list_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ul' => 'color: {{VALUE}}',
          '{{WRAPPER}} ol' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_list_link_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ul a' => 'color: {{VALUE}}',
          '{{WRAPPER}} ol a' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'ts_list_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_list_link_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ul a:hover' => 'color: {{VALUE}}',
          '{{WRAPPER}} ol a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_list_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ul' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} ol' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    if ('' === $settings['sc_text']) {
      return;
    }

    $this->add_render_attribute('text-attr', 'class', 'sc-paragraph');

    $text_html = sprintf('<div %1$s>%2$s</div>', $this->get_render_attribute_string('text-attr'), $this->parse_text_editor($settings['sc_text']));

    // Output
    echo wp_kses_post($text_html);
  }
}
