<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Advanced Accordion Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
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
class Advanced_Accordion extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'advanced-accordion';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-accordion'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'sc-accordion'];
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
    $this->register_accordion_layout_controls();
    $this->register_accordion_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_item_styles();
    $this->register_count_styles();
    $this->register_title_styles();
    $this->register_icon_styles();
    $this->register_content_styles();
    $this->register_image_styles();
    $this->register_button_styles();
  }

  protected function register_accordion_layout_controls() {
    $this->start_controls_section(
      '_sc_team_style_type',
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

  protected function register_accordion_content_controls() {
    $this->start_controls_section(
      'content_section',
      [
        'label' => __('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );

    $this->register_repeater_controls_one();

    $this->register_repeater_controls_two();

    $this->add_control(
      'selected_icon',
      [
        'label'       => esc_html__('Expand', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'separator'   => 'before',
        'default'     => [
          'value'   => 'fas fa-plus',
          'library' => 'fa-solid',
        ],
        'recommended' => [
          'fa-solid'   => [
            'chevron-down',
            'angle-down',
            'angle-double-down',
            'caret-down',
            'caret-square-down',
          ],
          'fa-regular' => [
            'caret-square-down',
          ],
        ],
        'skin'        => 'inline',
        'label_block' => false,
      ]
    );
    $this->add_control(
      'selected_active_icon',
      [
        'label'       => esc_html__('Collapse', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'default'     => [
          'value'   => 'fas fa-minus',
          'library' => 'fa-solid',
        ],
        'recommended' => [
          'fa-solid'   => [
            'chevron-up',
            'angle-up',
            'angle-double-up',
            'caret-up',
            'caret-square-up',
          ],
          'fa-regular' => [
            'caret-square-up',
          ],
        ],
        'skin'        => 'inline',
        'label_block' => false,
        'condition'   => [
          'selected_icon[value]!' => '',
        ],
      ]
    );
    $this->add_control(
      'icon_align',
      [
        'label'   => esc_html__('Icon Position', 'sitecraft'),
        'type'    => Controls_Manager::CHOOSE,
        'options' => [
          'left'  => [
            'title' => esc_html__('Start', 'sitecraft'),
            'icon'  => 'eicon-h-align-left',
          ],
          'right' => [
            'title' => esc_html__('End', 'sitecraft'),
            'icon'  => 'eicon-h-align-right',
          ],
        ],
        'default' => is_rtl() ? 'left' : 'right',
        'toggle'  => false,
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
        'default' => 'h5',
      ]
    );

    $this->add_control(
      'first_item_open',
      [
        'label'        => esc_html__('First Item Opened', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'render_type'  => 'template',
        'prefix_class' => 'accordion-first-item-',
      ]
    );

    $this->add_control(
      'faq_schema',
      [
        'label'     => esc_html__('FAQ Schema', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'separator' => 'before',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_repeater_controls_one() {
    $repeater = new Repeater();
    $repeater->add_control(
      'tab_count',
      [
        'label'       => esc_html__('Number', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('O1', 'sitecraft'),
        'label_block' => false,
        'dynamic'     => [
          'active' => true,
        ],
      ]
    );
    $repeater->add_control(
      'tab_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Accordion Title', 'sitecraft'),
        'label_block' => true,
        'dynamic'     => [
          'active' => true,
        ],
      ]
    );
    $repeater->add_control(
      'tab_content',
      [
        'label'   => esc_html__('Content', 'sitecraft'),
        'type'    => Controls_Manager::WYSIWYG,
        'default' => esc_html__('Accordion Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'tabs',
      [
        'label'       => esc_html__('Accordion Items', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'default'     => [
          [
            'tab_count'   => esc_html__('01.', 'sitecraft'),
            'tab_title'   => esc_html__('Accordion #1', 'sitecraft'),
            'tab_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
          [
            'tab_count'   => esc_html__('02.', 'sitecraft'),
            'tab_title'   => esc_html__('Accordion #2', 'sitecraft'),
            'tab_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
          [
            'tab_count'   => esc_html__('03.', 'sitecraft'),
            'tab_title'   => esc_html__('Accordion #3', 'sitecraft'),
            'tab_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
        ],
        'title_field' => '{{{ tab_title }}}',
        'condition'   => [
          'sc_design_style!' => '2',
        ],
      ]
    );
  }

  protected function register_repeater_controls_two() {
    $repeater2 = new Repeater();
    $repeater2->add_control(
      'tab2_count',
      [
        'label'       => esc_html__('Number', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('O1', 'sitecraft'),
        'label_block' => false,
        'dynamic'     => [
          'active' => true,
        ],
      ]
    );
    $repeater2->add_control(
      'tab2_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Accordion Title', 'sitecraft'),
        'label_block' => true,
        'dynamic'     => [
          'active' => true,
        ],
      ]
    );
    $repeater2->add_control(
      'tab2_content',
      [
        'label'   => esc_html__('Content', 'sitecraft'),
        'type'    => Controls_Manager::WYSIWYG,
        'default' => esc_html__('Accordion Content', 'sitecraft'),
      ]
    );
    $repeater2->add_control(
      'tab2_image',
      [
        'label'   => esc_html__('Image', 'sitecraft'),
        'type'    => Controls_Manager::MEDIA,
        'default' => [
          'url' => Utils::get_placeholder_image_src(),
        ],
      ]
    );
    $repeater2->add_control(
      'tab2_btn_text',
      [
        'label'       => esc_html__('Button Text', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Read more', 'sitecraft'),
        'placeholder' => esc_html__('Type Button Text', 'sitecraft'),
      ]
    );
    $repeater2->add_control(
      'tab2_btn_link',
      [
        'label'       => esc_html__('Link', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'options'     => ['url', 'is_external', 'nofollow'],
        'default'     => [
          'url'         => '',
          'is_external' => true,
          'nofollow'    => true,
        ],
        'label_block' => true,
      ]
    );
    $this->add_control(
      'tabs2',
      [
        'label'       => esc_html__('Accordion Items', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater2->get_controls(),
        'default'     => [
          [
            'tab2_count'   => esc_html__('01.', 'sitecraft'),
            'tab2_title'   => esc_html__('Accordion #1', 'sitecraft'),
            'tab2_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
          [
            'tab2_count'   => esc_html__('02.', 'sitecraft'),
            'tab2_title'   => esc_html__('Accordion #2', 'sitecraft'),
            'tab2_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
          [
            'tab2_count'   => esc_html__('03.', 'sitecraft'),
            'tab2_title'   => esc_html__('Accordion #3', 'sitecraft'),
            'tab2_content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'sitecraft'),
          ],
        ],
        'title_field' => '{{{ tab2_title }}}',
        'condition'   => [
          'sc_design_style' => '2',
        ],
      ]
    );
  }

  protected function register_item_styles() {
    $this->start_controls_section(
      'section_accordion_style',
      [
        'label' => esc_html__('Accordion', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'item_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_accordion_item',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'item_border',
        'selector' => '{{WRAPPER}} .sc_accordion_item',
      ]
    );
    $this->add_control(
      'item_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_accordion_item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'item_gap',
      [
        'label'      => esc_html__('Item Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'selectors'  => [
          '{{WRAPPER}} .sc_a_accordion' => 'gap: {{SIZE}}{{UNIT}};',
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
          '{{WRAPPER}} .sc_accordion_item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
          '{{WRAPPER}} .sc_accordion_item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_count_styles() {
    $this->start_controls_section(
      'section_style_count',
      [
        'label' => esc_html__('Count', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'count_typography',
        'selector' => '{{WRAPPER}} .count',
      ]
    );
    $this->add_control(
      'count_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .count' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'count_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_title_styles() {
    $this->start_controls_section(
      'section_toggle_style_title',
      [
        'label' => esc_html__('Title', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'title_align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'left'  => [
            'title' => esc_html__('Start', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'right' => [
            'title' => esc_html__('End', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'   => is_rtl() ? 'right' : 'left',
        'toggle'    => false,
        'selectors' => [
          '{{WRAPPER}} .tab_title' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'title_typography',
        'selector' => '{{WRAPPER}} .accordion_title',
      ]
    );
    $this->add_control(
      'title_background',
      [
        'label'     => esc_html__('Background', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .tab_title' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .accordion-icon, {{WRAPPER}} .accordion_title' => 'color: {{VALUE}};',
          '{{WRAPPER}} .accordion-icon svg'                           => 'fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'tab_active_color',
      [
        'label'     => esc_html__('Active Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .element-active .accordion-icon, {{WRAPPER}} .element-active .accordion_title' => 'color: {{VALUE}};',
          '{{WRAPPER}} .element-active .accordion-icon svg'                                           => 'fill: {{VALUE}};',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'text_stroke',
        'selector' => '{{WRAPPER}} .accordion_title',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'title_shadow',
        'selector' => '{{WRAPPER}} .accordion_title',
      ]
    );
    $this->add_responsive_control(
      'title_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .tab_title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_icon_styles() {
    $this->start_controls_section(
      'section_toggle_style_icon',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'selected_icon[value]!' => '',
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
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .accordion-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .accordion-icon svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .accordion-icon i:before' => 'color: {{VALUE}};',
          '{{WRAPPER}} .accordion-icon svg'      => 'fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'icon_active_color',
      [
        'label'     => esc_html__('Active Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .element-active .accordion-icon i:before' => 'color: {{VALUE}};',
          '{{WRAPPER}} .element-active .accordion-icon svg'      => 'fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_space',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px'  => [
            'max' => 100,
          ],
          'em'  => [
            'max' => 1,
          ],
          'rem' => [
            'max' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .accordion-icon.accordion-icon-left'  => 'margin-right: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .accordion-icon.accordion-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_content_styles() {
    $this->start_controls_section(
      'section_toggle_style_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'content_typography',
        'selector' => '{{WRAPPER}} .tab_content',
      ]
    );
    $this->add_control(
      'content_background_color',
      [
        'label'     => esc_html__('Background', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .tab_content' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'content_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .tab_content' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'content_shadow',
        'selector' => '{{WRAPPER}} .tab_content',
      ]
    );
    $this->add_responsive_control(
      'content_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .tab_content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_image_styles() {
    $this->start_controls_section(
      'style_tab_image',
      [
        'label'     => esc_html__('Image', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['sc_design_style' => '2'],
      ]
    );
    $this->add_responsive_control(
      'tab_img_width',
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
          '{{WRAPPER}} .sc_image img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tab_img_height',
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
          '{{WRAPPER}} .sc_image img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tab_img_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
        'condition' => ['sc_design_style' => '2'],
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

    include dirname(__FILE__) . '/styles/advanced-accordion/style-' . $sc_design_style . '.php';
  }
}
