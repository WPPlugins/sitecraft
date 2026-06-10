<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Meta Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Repeater;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Meta extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-meta';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-single'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-post-meta'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend'];
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_layout_controls();
    $this->register_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_style_controls();
    $this->register_separator_style_controls();

    // Category Styles
    $this->category_styles();

    // Author Styles
    $this->author_styles();

    // Date Styles
    $this->date_styles();

    // Reading Time
    $this->reading_time_styles();

    // Comment Styles
    $this->comment_styles();

    // Post Time Ago
    $this->style_post_time_ago();

    // Post Last Update
    $this->style_post_last_update();
  }

  protected function register_layout_controls() {
    $this->start_controls_section(
      '_sc_section_layout',
      [
        'label' => esc_html__('Layout', 'sitecraft'),
      ]
    );
    $this->add_control(
      'layout_style',
      [
        'label'   => esc_html__('Select Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '1',
        'options' => [
          '1' => esc_html__('One', 'sitecraft'),
          '2' => esc_html__('Two', 'sitecraft'),
        ],
      ]
    );
    $this->add_responsive_control(
      'layout_align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'flex-start' => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center'     => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-text-align-center',
          ],
          'flex-end'   => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'   => 'flex-start',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list' => 'justify-content: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_content_controls() {
    $this->start_controls_section(
      'section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $repeater = new Repeater();
    $repeater->add_control(
      'list_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('List Title', 'sitecraft'),
        'label_block' => true,
      ]
    );
    $repeater->add_control(
      'list_type',
      [
        'label'       => esc_html__('Meta', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'default'     => '',
        'options'     => [
          'category'     => esc_html__('Category', 'sitecraft'),
          'date'         => esc_html__('Date', 'sitecraft'),
          'author'       => esc_html__('Author', 'sitecraft'),
          'reading_time' => esc_html__('Reading Time', 'sitecraft'),
          'comment'      => esc_html__('Comment', 'sitecraft'),
          'time-ago'     => esc_html__('Post Time Ago', 'sitecraft'),
          'last-update'  => esc_html__('Last Updated', 'sitecraft'),
        ],
        'label_block' => true,
      ]
    );
    $repeater->add_control(
      'list_icon',
      [
        'label' => esc_html__('Icon', 'sitecraft'),
        'type'  => Controls_Manager::ICONS,
      ]
    );
    $repeater->add_control(
      'meta_separator',
      [
        'label'       => esc_html__('Separator', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('|', 'sitecraft'),
        'placeholder' => esc_html__('Enter your separator', 'sitecraft'),
      ]
    );
    $repeater->add_control(
      'multiple_category',
      [
        'label'        => esc_html__('Multiple Category', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'condition'    => [
          'list_type' => ['category'],
        ],
      ]
    );
    $repeater->add_responsive_control(
      'category_limit',
      [
        'label'     => esc_html__('Category Limit', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 1,
        'max'       => 10,
        'step'      => 1,
        'condition' => [
          'list_type'         => ['category'],
          'multiple_category' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'list',
      [
        'label'       => esc_html__('Meta List', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'title_field' => '{{{ list_title }}}',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      'section_style',
      [
        'label' => esc_html__('Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'text_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list li, {{WRAPPER}} .sc-meta-list li a, {{WRAPPER}} .sc-meta-date, {{WRAPPER}} .sc-meta-view',
      ]
    );
    $this->add_control(
      'text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list li, {{WRAPPER}} .sc-meta-list li a' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-date, {{WRAPPER}} .sc-meta-view'         => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-list li svg'                             => 'fill: {{VALUE}}',
        ],
      ]
    );

    // Label Style
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'fields_options' => [
          'typography' => [
            'label' => esc_html__('Label Typography', 'sitecraft'),
          ],
        ],
        'name'           => 'label_typo',
        'selector'       => '{{WRAPPER}} .sc-meta-list li .label',
        'condition'      => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'label_color',
      [
        'label'     => esc_html__('Label Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list li .label'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-list li .label svg' => 'fill: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    // Gap
    $this->add_responsive_control(
      'meta_col_gap',
      [
        'label'      => esc_html__('Column Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list' => 'column-gap: {{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'meta_row_gap',
      [
        'label'      => esc_html__('Row Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list' => 'row-gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'meta_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->end_controls_section();
  }
  protected function register_separator_style_controls() {
    $this->start_controls_section(
      'separator_style',
      [
        'label' => esc_html__('Separator', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'separator_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list.style-2 > li::after' => 'background-color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_width',
      [
        'label'      => esc_html__('width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 20,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list.style-2 > li::after' => 'width: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list.style-2 > li::after' => 'height: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_position_2',
      [
        'label'      => esc_html__('Position', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-list.style-2 > li::after' => 'inset-inline-end: -{{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_position',
      [
        'label'      => esc_html__('Position', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-separator::after' => 'margin-inline-start: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_size_info',
      [
        'label'      => esc_html__('Separator Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 5,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-separator::after' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 16,
        ],
        'condition'  => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_control(
      'separator_icon_color',
      [
        'label'     => esc_html__('Separator Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-separator::after'              => 'color: {{VALUE}}; fill: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-list.style-2 > li::after' => 'background-color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function category_styles() {
    $this->start_controls_section(
      'category_styles_section',
      [
        'label' => esc_html__('Category', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'category_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-category' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_responsive_control(
      'category_col_gap',
      [
        'label'      => esc_html__('Column Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-category-list' => 'column-gap: {{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );

    $this->add_responsive_control(
      'category_row_gap',
      [
        'label'      => esc_html__('Row Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-category-list' => 'row-gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'category_typo',
        'selector' => '{{WRAPPER}} .sc-meta-category a',
      ]
    );

    $this->add_control(
      'category_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-category a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '1',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'category_border',
        'selector'  => '{{WRAPPER}} .sc-meta-category a',
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );

    $this->add_control(
      'category_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-category a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '1',
        ],
      ]
    );

    $this->add_control(
      'category_transition',
      [
        'label'      => esc_html__('Transition', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1,
            'step' => .1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-category a' => 'transition: all {{SIZE}}s;',
        ],
      ]
    );

    $this->start_controls_tabs(
      'category_tabs'
    );

    $this->start_controls_tab(
      'category_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );

    $this->add_control(
      'category_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-category a, {{WRAPPER}} .sc-meta-category' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'category_bg',
        'types'     => ['classic', 'gradient'],
        'selector'  => '{{WRAPPER}} .sc-meta-category a',
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'      => 'category_shadow',
        'selector'  => '{{WRAPPER}} .sc-meta-category a',
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'category_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'category_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-category a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'category_hover_bg',
        'types'     => ['classic', 'gradient'],
        'selector'  => '{{WRAPPER}} .sc-meta-category a:hover',
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_control(
      'category_hover_border',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-category a:hover' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'      => 'category_hover_shadow',
        'selector'  => '{{WRAPPER}} .sc-meta-category a:hover',
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    // Label
    $this->add_control(
      'category_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'category_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-category-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'category_label_typo',
        'selector'  => '{{WRAPPER}} .sc-category-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_responsive_control(
      'category_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-category-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'category_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'category_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-category-wrap i, {{WRAPPER}} .sc-category-title i'     => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-category-wrap svg, {{WRAPPER}} .sc-category-title svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'category_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-category-wrap i, {{WRAPPER}} .sc-category-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-category-wrap svg, {{WRAPPER}} .sc-category-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'category_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-category-wrap i, {{WRAPPER}} .sc-category-wrap svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-category-title i, {{WRAPPER}} .sc-category-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function author_styles() {
    $this->start_controls_section(
      'author_styles_section',
      [
        'label' => esc_html__('Author', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'author_typo',
        'selector' => '{{WRAPPER}} .sc-meta-author a',
      ]
    );
    $this->add_control(
      'author_transition',
      [
        'label'      => esc_html__('Transition', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1,
            'step' => .1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-author a' => 'transition: all {{SIZE}}s;',
        ],
      ]
    );
    $this->start_controls_tabs('author_tabs');
    $this->start_controls_tab(
      'author_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'author_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-author a, {{WRAPPER}} .sc-meta-list .sc-meta-author' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'author_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'author_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-author a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    // Label
    $this->add_control(
      'author_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'author_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-author-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'author_label_typo',
        'selector'  => '{{WRAPPER}} .sc-author-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-author-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'author_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'author_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-author i'                                   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-author-img img, {{WRAPPER}} .sc-meta-author svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_control(
      'author_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-author i'   => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-author svg' => 'fill: {{VALUE}}',

        ],
        'condition' => [
          'layout_style' => '1',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-author i, {{WRAPPER}} .sc-meta-author svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-author-img'                                     => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'author_img_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-author-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function date_styles() {
    $this->start_controls_section(
      'date_styles_section',
      [
        'label' => esc_html__('Date', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'date_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-date-wrap' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'date_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list .sc-meta-date',
      ]
    );
    $this->add_control(
      'date_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-date' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );

    $this->add_control(
      'date_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'date_label_typo',
        'selector'  => '{{WRAPPER}} .sc-date-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'date_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-date-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'date_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-date-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'date_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'date_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-date i, {{WRAPPER}} .sc-meta-date svg'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-date-title i, {{WRAPPER}} .sc-date-title svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'date_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-date i, {{WRAPPER}} .sc-date-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-date svg, {{WRAPPER}} .sc-date-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'date_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-date i, {{WRAPPER}} .sc-meta-date svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-date-title i, {{WRAPPER}} .sc-date-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function reading_time_styles() {
    $this->start_controls_section(
      'reading_time_styles_section',
      [
        'label' => esc_html__('Reading Time', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'reading_time_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-view-wrap' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'reading_time_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list .sc-meta-view',
      ]
    );
    $this->add_control(
      'reading_time_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-view' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );

    $this->add_control(
      'reading_time_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'reading_time_label_typo',
        'selector'  => '{{WRAPPER}} .sc-view-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'reading_time_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-view-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'reading_time_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-view-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'reading_time_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'reading_time_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-view i, {{WRAPPER}} .sc-meta-view svg'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-view-title i, {{WRAPPER}} .sc-view-title svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'reading_time_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-view i, {{WRAPPER}} .sc-view-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-view svg, {{WRAPPER}} .sc-view-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'reading_time_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-view i, {{WRAPPER}} .sc-meta-view svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-view-title i, {{WRAPPER}} .sc-view-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function comment_styles() {
    $this->start_controls_section(
      'comment_styles_section',
      [
        'label' => esc_html__('Comment', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'comment_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-comment-wrap' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'comment_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list .sc-meta-comment',
      ]
    );
    $this->add_control(
      'comment_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-comment' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );

    $this->add_control(
      'comment_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'comment_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-comment-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'comment_label_typo',
        'selector'  => '{{WRAPPER}} .sc-comment-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'comment_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-comment-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'comment_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'comment_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-comment i, {{WRAPPER}} .sc-meta-comment svg'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-comment-title i, {{WRAPPER}} .sc-comment-title svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'comment_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-comment i, {{WRAPPER}} .sc-comment-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-comment svg, {{WRAPPER}} .sc-comment-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'comment_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-comment i, {{WRAPPER}} .sc-meta-comment svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-comment-title i, {{WRAPPER}} .sc-comment-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function style_post_time_ago() {
    $this->start_controls_section(
      'time_ago_styles_section',
      [
        'label' => esc_html__('Time Ago', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'time_ago_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .post-time-ago-wrap' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'time_ago_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list .post-time-ago',
      ]
    );
    $this->add_control(
      'time_ago_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .post-time-ago' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );

    $this->add_control(
      'time_ago_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'time_ago_label_typo',
        'selector'  => '{{WRAPPER}} .time-ago-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'time_ago_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .time-ago-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'time_ago_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .time-ago-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'time_ago_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'time_ago_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .post-time-ago i, {{WRAPPER}} .post-time-ago svg'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .time-ago-title i, {{WRAPPER}} .time-ago-title svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'time_ago_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .post-time-ago i, {{WRAPPER}} .time-ago-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .post-time-ago svg, {{WRAPPER}} .time-ago-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'time_ago_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .post-time-ago i, {{WRAPPER}} .post-time-ago svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .time-ago-title i, {{WRAPPER}} .time-ago-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function style_post_last_update() {
    $this->start_controls_section(
      'last_update_styles_section',
      [
        'label' => esc_html__('Last Update', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'last_update_align',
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
        'default'   => 'start',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-last-update-wrap' => 'align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'last_update_typo',
        'selector' => '{{WRAPPER}} .sc-meta-list .sc-meta-last-update',
      ]
    );
    $this->add_control(
      'last_update_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-list .sc-meta-last-update' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );

    $this->add_control(
      'last_update_label_heading',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'last_update_label_typo',
        'selector'  => '{{WRAPPER}} .sc-last-update-title',
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_control(
      'last_update_label_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-last-update-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'layout_style' => '2',
        ],
      ]
    );
    $this->add_responsive_control(
      'last_update_label_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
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
          '{{WRAPPER}} .sc-last-update-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'layout_style' => '2',
        ],
      ]
    );

    $this->add_control(
      'last_update_icon_heading',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'last_update_icon',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-last-update i, {{WRAPPER}} .sc-meta-last-update svg'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-last-update-title i, {{WRAPPER}} .sc-last-update-title svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'last_update_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta-last-update i, {{WRAPPER}} .sc-last-update-title i'     => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-meta-last-update svg, {{WRAPPER}} .sc-last-update-title svg' => 'fill: {{VALUE}}',

        ],
      ]
    );
    $this->add_responsive_control(
      'last_update_icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 150,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta-last-update i, {{WRAPPER}} .sc-meta-last-update svg'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc-last-update-title i, {{WRAPPER}} .sc-last-update-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Switch post
   */
  protected function switch_post() {
    if ('sc_theme_builder' === get_post_type()) {

      $recent_posts = wp_get_recent_posts([
        'numberposts' => 1,
        'post_status' => 'publish',
      ]);

      $post_id = get_the_id();

      if (isset($recent_posts[0])) {
        $post_id = $recent_posts[0]['ID'];
      }

      Plugin::$instance->db->switch_to_post($post_id);
    }
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings  = $this->get_settings_for_display();
    $meta_list = $settings['list'];

    if (empty($meta_list)) {
      return;
    }

    $this->switch_post();

    try { ?>
      <ul class="sc-meta-list style-<?php echo esc_html($settings['layout_style']); ?>">
        <?php
        foreach ($meta_list as $meta) {
          $this->render_date($meta, $settings);
          $this->render_categories($meta, $settings);
          $this->render_author($meta, $settings);
          $this->render_reading_time($meta, $settings);
          $this->render_comments($meta, $settings);
          $this->render_post_time_ago($meta, $settings);
          $this->render_last_updated($meta, $settings);
        }
        ?>
      </ul>
    <?php
    } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }

  protected function render_date($meta, $settings) {
    if ($meta['list_type'] == 'date') { ?>
      <?php if ('1' == $settings['layout_style']): ?>
        <li class="sc-meta-date sc-separator" data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
          <?php echo get_the_date(get_option('date_format')); ?>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="sc-date-wrap">
          <div class="sc-date-title label">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <?php echo esc_html($meta['list_title']); ?>
          </div>
          <div class="sc-meta-date">
            <?php echo get_the_date(get_option('date_format')); ?>
          </div>
        </li>
      <?php endif; ?>
    <?php }
  }

  protected function render_categories($meta, $settings) {
    if ($meta['list_type'] == 'category') {
      $cat = get_the_category();
      shuffle($cat);
    ?>

      <?php if ('1' == $settings['layout_style']): ?>
        <?php if ('yes' === $meta['multiple_category']): ?>
          <li class="sc-category-wrap sc-separator" data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <ul class="sc-category-list">
              <?php foreach ($cat as $key => $term) { ?>
                <li class="sc-meta-category">
                  <a class="sc-btn-default"
                    href="<?php echo esc_url(get_category_link($term->term_id)); ?>">
                    <?php echo esc_html(get_cat_name($term->term_id)); ?>
                  </a>
                </li>
              <?php
                if (isset($meta['category_limit']) && is_numeric($meta['category_limit'])) {
                  if ($meta['category_limit'] == $key + 1) {
                    break;
                  }
                }
              }
              ?>
            </ul>
          </li>
        <?php else: ?>
          <?php if (isset($cat[0])) { ?>
            <li class="sc-meta-category sc-separator"
              data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
              <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
              <a class="sc-btn-default" href="<?php echo esc_url(get_category_link($cat[0]->term_id)); ?>">
                <?php echo esc_html(get_cat_name($cat[0]->term_id)); ?>
              </a>
            </li>
          <?php } ?>
        <?php
        endif;
        ?>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <?php if ('yes' === $meta['multiple_category']): ?>
          <li class="sc-category-wrap">
            <div class="sc-category-title label">
              <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
              <?php echo esc_html($meta['list_title']); ?>
            </div>
            <ul class="sc-category-list">
              <?php foreach ($cat as $key => $term) { ?>
                <li class="sc-meta-category">
                  <a class="sc-btn-default" href="<?php echo esc_url(get_category_link($term->term_id)); ?>">
                    <?php echo esc_html(get_cat_name($term->term_id)); ?>
                  </a>
                </li>
              <?php
                if (isset($meta['category_limit']) && is_numeric($meta['category_limit'])) {
                  if ($meta['category_limit'] == $key + 1) {
                    break;
                  }
                }
              } ?>
            </ul>
          </li>
        <?php else: ?>
          <?php if (isset($cat[0])) { ?>
            <li class="sc-meta-category">
              <div class="sc-category-title label">
                <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
                <?php echo esc_html($meta['list_title']); ?>
              </div>
              <a class="sc-btn-default" href="<?php echo esc_url(get_category_link($cat[0]->term_id)); ?>">
                <?php echo esc_html(get_cat_name($cat[0]->term_id)); ?>
              </a>
            </li>
          <?php } ?>
        <?php
        endif;
        ?>
      <?php endif; ?>
    <?php }
  }

  protected function render_author($meta, $settings) {
    global $post;
    $author_id = $post->post_author;

    if ($meta['list_type'] == 'author') {
      $get_author = get_the_author_meta('display_name', $author_id);
      $avatar     = get_avatar($author_id, 55);
      $_posts_url = esc_url(get_author_posts_url($author_id));
    ?>
      <?php if ('1' == $settings['layout_style']): ?>
        <li class="sc-meta-author sc-separator" data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
          <a href="<?php echo esc_url($_posts_url); ?>"><?php echo esc_html($get_author); ?></a>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="sc-author-wrap">
          <div class="sc-author-img">
            <?php echo wp_kses_post($avatar); ?>
          </div>
          <div class="sc-author-info">
            <div class="sc-author-title label">
              <?php echo esc_html($meta['list_title']); ?>
            </div>
            <div class="sc-meta-author">
              <a href="<?php echo esc_url($_posts_url); ?>"><?php echo esc_html($get_author); ?></a>
            </div>
          </div>
        </li>
      <?php endif; ?>
    <?php }
  }

  protected function render_reading_time($meta, $settings) {
    $time          = 0;
    $content       = get_the_content();
    $clean_content = esc_html($content);
    $word_count    = str_word_count($clean_content);
    $time          = ceil($word_count / 200);

    if ($meta['list_type'] == 'reading_time') { ?>
      <?php if ('1' == $settings['layout_style']): ?>
        <li class="sc-meta-view sc-separator" data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
          <?php echo esc_html($time); ?>
          <?php echo $time <= 1 ? esc_html__('minute read', 'sitecraft') : esc_html__('minutes read', 'sitecraft'); ?>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="sc-view-wrap">
          <div class="sc-view-title label">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <?php echo esc_html($meta['list_title']); ?>
          </div>
          <div class="sc-meta-view">
            <?php echo esc_html($time); ?>&nbsp;
            <span><?php echo $time <= 1 ? esc_html__('minute read', 'sitecraft') : esc_html__('minutes read', 'sitecraft'); ?></span>
          </div>
        </li>
      <?php endif; ?>
    <?php }
  }

  protected function render_comments($meta, $settings) {
    if ($meta['list_type'] == 'comment') { ?>
      <?php if ('1' == $settings['layout_style']): ?>
        <li class="sc-meta-comment sc-separator" data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>

          <?php comments_number(); ?>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="sc-comment-wrap">
          <div class="sc-comment-title label">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <?php echo esc_html($meta['list_title']); ?>
          </div>
          <div class="sc-meta-comment">
            <?php comments_number(); ?>
          </div>
        </li>
      <?php endif; ?>
    <?php }
  }

  protected function render_post_time_ago($meta, $settings) {
    if ($meta['list_type'] == 'time-ago') {
      $posted_time     = get_the_date('c');
      $current_time    = current_time('timestamp');
      $time_difference = $current_time - strtotime($posted_time);

      if ($time_difference < MINUTE_IN_SECONDS) {
        $seconds  = $time_difference;
        $time_ago = $seconds . ' second' . ($seconds > 1 ? 's' : '') . ' ago';
      } elseif ($time_difference < HOUR_IN_SECONDS) {
        $minutes  = floor($time_difference / MINUTE_IN_SECONDS);
        $time_ago = $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
      } elseif ($time_difference < DAY_IN_SECONDS) {
        $hours    = floor($time_difference / HOUR_IN_SECONDS);
        $time_ago = $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
      } elseif ($time_difference < WEEK_IN_SECONDS) {
        $days     = floor($time_difference / DAY_IN_SECONDS);
        $time_ago = $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
      } elseif ($time_difference < (30 * DAY_IN_SECONDS)) {
        $weeks    = floor($time_difference / WEEK_IN_SECONDS);
        $time_ago = $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
      } elseif ($time_difference < (365 * DAY_IN_SECONDS)) {
        $months   = floor($time_difference / (30 * DAY_IN_SECONDS));
        $time_ago = $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
      } else {
        $years    = floor($time_difference / (365 * DAY_IN_SECONDS));
        $time_ago = $years . ' year' . ($years > 1 ? 's' : '') . ' ago';
      }
    ?>

      <?php if ('1' == $settings['layout_style']): ?>
        <li class="post-time-ago sc-separator"
          data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
          <?php echo esc_html($time_ago); ?>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="post-time-ago-wrap">
          <div class="time-ago-title label">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <?php echo esc_html($meta['list_title']); ?>
          </div>
          <div class="post-time-ago">
            <?php echo esc_html($time_ago); ?>
          </div>
        </li>
      <?php endif; ?>
    <?php
    }
  }

  protected function render_last_updated($meta, $settings) {
    if ($meta['list_type'] == 'last-update') { ?>
      <?php if ('1' == $settings['layout_style']): ?>
        <li class="sc-meta-last-update sc-separator"
          data-separator="<?php echo esc_attr($meta['meta_separator']); ?>">
          <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
          <?php echo wp_kses_post(get_the_modified_time(get_option('date_format'))); ?>
        </li>
      <?php endif; ?>

      <?php if ('2' == $settings['layout_style']): ?>
        <li class="sc-last-update-wrap">
          <div class="sc-last-update-title label">
            <?php Icons_Manager::render_icon($meta['list_icon'], ['aria-hidden' => 'true']); ?>
            <?php echo esc_html($meta['list_title']); ?>
          </div>
          <div class="sc-meta-last-update">
            <?php echo wp_kses_post(get_the_modified_time(get_option('date_format'))); ?>
          </div>
        </li>
      <?php endif; ?>
<?php }
  }
}
