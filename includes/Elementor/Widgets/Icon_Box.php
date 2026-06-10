<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Icon Box Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Icon_Box extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'icon-box';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-icon-box'];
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
    $this->register_layout_content_controls();
    $this->register_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_item_styles();
    $this->register_icon_styles();
    $this->register_image_styles();
    $this->register_no_style_controls();
    $this->register_title_style_controls();
    $this->register_description_style_controls();
    $this->register_feature_style_controls();
    $this->register_button_styles();
  }

  protected function register_layout_content_controls() {
    $this->start_controls_section(
      '_sc_icon_box_style_type',
      [
        'label' => esc_html__('Layout', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'sc_design_style',
      [
        'label'   => esc_html__('Select Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'options' => [
          1 => esc_html__('Style 01', 'sitecraft'),
          2 => esc_html__('Style 02', 'sitecraft'),
        ],
        'default' => 1,
      ]
    );
    $this->end_controls_section();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'icon_type',
      [
        'label'   => esc_html__('Type', 'sitecraft'),
        'type'    => Controls_Manager::CHOOSE,
        'options' => [
          'icon'  => [
            'title' => esc_html__('Icon', 'sitecraft'),
            'icon'  => 'eicon-star',
          ],
          'image' => [
            'title' => esc_html__('Image', 'sitecraft'),
            'icon'  => 'eicon-image-bold',
          ],
        ],
        'default' => 'icon',
        'toggle'  => false,
      ]
    );
    $this->add_control(
      'icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'label_block' => true,
        'default'     => [
          'value'   => 'fas fa-star',
          'library' => 'fa-solid',
        ],
        'condition'   => [
          'icon_type' => 'icon',
        ],
      ]
    );
    $this->add_control(
      'icon_image',
      [
        'label'     => esc_html__('Upload Image', 'sitecraft'),
        'type'      => Controls_Manager::MEDIA,
        'default'   => [
          'url' => Utils::get_placeholder_image_src(),
        ],
        'condition' => [
          'icon_type' => 'image',
        ],
      ]
    );
    $this->add_control(
      'number_title',
      [
        'label' => esc_html__('Number', 'sitecraft'),
        'type'  => Controls_Manager::TEXT,
      ]
    );
    $this->add_control(
      'sc_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Manufacturing Industrial', 'sitecraft'),
        'label_block' => true,
      ]
    );
    $this->add_control(
      'sc_tag',
      [
        'label'   => __('HTML Tag', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'options' => [
          'h1'   => 'H1',
          'h2'   => 'H2',
          'h3'   => 'H3',
          'h4'   => 'H4',
          'h5'   => 'H5',
          'h6'   => 'H6',
          'div'  => 'div',
          'span' => 'span',
          'p'    => 'p',
        ],
        'default' => 'h4',
      ]
    );
    $this->add_control(
      'sc_description',
      [
        'label'   => esc_html__('Description', 'sitecraft'),
        'type'    => Controls_Manager::TEXTAREA,
        'default' => esc_html__('Optimizing production and supply chain operations and generational transitions', 'sitecraft'),
      ]
    );

    $repeater = new Repeater();
    $repeater->add_control(
      'feature_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'default'          => [
          'value'   => 'fas fa-check',
          'library' => 'fa-solid',
        ],
      ]
    );
    $repeater->add_control(
      'feature_text',
      [
        'label'       => esc_html__('Feature', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Manufacturing Industrial', 'sitecraft'),
        'label_block' => true,
      ]
    );
    $this->add_control(
      'features',
      [
        'label'       => esc_html__('Features', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'condition'   => [
          'sc_design_style' => '2',
        ],
        'default'     => [
          [
            'feature_icon' => [
              'value'   => 'fas fa-check',
              'library' => 'fa-solid',
            ],
            'feature_text' => esc_html__('Manufacturing Industrial', 'sitecraft'),
          ],
          [
            'feature_icon' => [
              'value'   => 'fas fa-check',
              'library' => 'fa-solid',
            ],
            'feature_text' => esc_html__('Supply Chain', 'sitecraft'),
          ],
        ],
        'title_field' => '<i class="{{ feature_icon.value }}"></i> {{{ feature_text }}}',
      ]
    );

    $this->add_control(
      'link',
      [
        'label'       => esc_html__('Link', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'placeholder' => 'https://example.com',
      ]
    );
    $this->add_control(
      'show_read_more',
      [
        'label'        => esc_html__('Show Read More', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => '',
      ]
    );
    $this->add_control(
      'read_more_text',
      [
        'label'     => esc_html__('Read More Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'default'   => esc_html__('Read More', 'sitecraft'),
        'condition' => [
          'show_read_more' => 'yes',
        ],
      ]
    );

    $this->add_responsive_control(
      'sc_align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'start'  => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center' => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-text-align-center',
          ],
          'end'    => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'   => 'center',
        'toggle'    => false,
        'selectors' => [
          '{{WRAPPER}} '             => 'text-align: {{VALUE}};',
          '{{WRAPPER}} .sc_icon_box' => 'align-items: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_item_styles() {
    $this->start_controls_section(
      'section_icon_box_style',
      [
        'label' => esc_html__('Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'item_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_icon_box',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'item_border',
        'selector' => '{{WRAPPER}} .sc_icon_box',
      ]
    );
    $this->add_control(
      'item_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon_box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'item_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon_box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'item_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon_box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_icon_styles() {
    $this->start_controls_section(
      '_sc_icon_styling',
      [
        'label'     => esc_html__("Icon", 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'icon_type' => 'icon',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_size',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon'     => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_icon svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'icon_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_icon',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'icon_border',
        'selector' => '{{WRAPPER}} .sc_icon',
      ]
    );
    $this->add_control(
      'icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'icon_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_image_styles() {
    $this->start_controls_section(
      '_sc_image_style',
      [
        'label'     => esc_html__('Image', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['icon_type' => 'image'],
      ]
    );
    $this->add_responsive_control(
      'sc_img_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 1000,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_img img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_img_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 1000,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_img img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_img_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_no_style_controls() {
    $this->start_controls_section(
      '_sc_no_styling',
      [
        'label' => esc_html__("Number", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_no_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc_number',
      ]
    );
    $this->add_responsive_control(
      'sc_no_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_number' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_no_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_number' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_no_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_title_style_controls() {
    $this->start_controls_section(
      '_sc_title_styling',
      [
        'label' => esc_html__("Title", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_title_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .icon_box_title',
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
      'sc_title_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .icon_box_title' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'sc_title_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_heading_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .icon_box_title a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_title_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .icon_box_title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_title_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .icon_box_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_description_style_controls() {
    $this->start_controls_section(
      '_sc_desc_styling',
      [
        'label' => esc_html__("Description", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_desc_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .icon_box_description',
      ]
    );
    $this->add_responsive_control(
      'sc_desc_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .icon_box_description' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_desc_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .icon_box_description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_desc_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .icon_box_description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_feature_style_controls() {
    $this->start_controls_section(
      '_sc_feature_styling',
      [
        'label'     => esc_html__("Features", 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['sc_design_style' => '2'],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_feature_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .feature_list li',
      ]
    );
    $this->add_responsive_control(
      'sc_feature_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .feature_list li' => 'color: {{VALUE}}',
        ],
      ]
    );

    $this->add_control(
      'feature_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .feature_list li i'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .feature_list li svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'feature_icon_spacing',
      [
        'label'      => esc_html__('Icon Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .feature_list li i'   => 'margin-right: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .feature_list li svg' => 'margin-right: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_feature_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .feature_list li i'   => 'color: {{VALUE}}',
          '{{WRAPPER}} .feature_list li svg' => 'fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_feature_spacing',
      [
        'label'      => esc_html__('Item Space', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .feature_list li:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_feature_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .feature_list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_button_styles() {
    $this->start_controls_section(
      '_sc_btn_style',
      [
        'label'     => esc_html__('Button', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['show_read_more' => 'yes'],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_btn_typo',
        'selector' => '{{WRAPPER}} .sc_btn',
      ]
    );
    $this->start_controls_tabs('style_sc_btn_tabs');
    $this->start_controls_tab(
      'sc_btn_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_btn_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn'         => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc_btn::before' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'sc_btn_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_btn_h_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn:hover'         => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc_btn:hover::before' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_btn_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_btn_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    $sc_design_style = (!empty($settings['sc_design_style']) && $settings['sc_design_style'] > 0) ? $settings['sc_design_style'] : 1;

    include dirname(__FILE__) . '/styles/icon-box/style-' . $sc_design_style . '.php';
  }
}
