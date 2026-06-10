<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Search Form Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Search_Form extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'search-form';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-search'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-search-form'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'sc-search-form'];
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_layout_controls();
    $this->register_search_controls();
    $this->register_search_toggle();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_default_theme_styles();
    $this->register_search_style_controls();
    $this->register_search_close_styles();
  }

  protected function register_layout_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Layout', 'sitecraft'),
      ]
    );
    $this->add_control(
      'preset',
      [
        'label'   => esc_html__('Select Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'options' => [
          'default'           => esc_html__('Default Theme', 'sitecraft'),
          'style-classic'     => esc_html__('Classic', 'sitecraft'),
          'style-dropdown'    => esc_html__('Dropdown', 'sitecraft'),
          'style-full-screen' => esc_html__('Full Screen', 'sitecraft'),
        ],
        'default' => 'default',
      ]
    );
    $this->end_controls_section();
  }
  protected function register_search_controls() {
    $this->start_controls_section(
      'section_search',
      [
        'label'     => esc_html__('Search', 'sitecraft'),
        'condition' => ['preset!' => 'default'],
      ]
    );
    $this->add_control(
      'search_position',
      [
        'label'       => esc_html__('Position', 'sitecraft'),
        'type'        => Controls_Manager::CHOOSE,
        'label_block' => false,
        'options'     => [
          'left'  => [
            'title' => esc_html__('left', 'sitecraft'),
            'icon'  => 'eicon-h-align-left',
          ],
          'right' => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-h-align-right',
          ],
        ],
        'default'     => 'left',
        'condition'   => ['preset' => 'style-dropdown'],
      ]
    );
    $this->add_control(
      'overlay_background_color',
      [
        'label'     => esc_html__('Overlay Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .search--wrapper.style-full-screen .sc-search-container' => 'background-color: {{VALUE}}',
        ],
        'condition' => [
          'preset' => 'style-full-screen',
        ],
      ]
    );
    $this->add_responsive_control(
      'search_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 1000,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-form' => 'min-width: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'preset' => ['style-full-screen', 'style-dropdown'],
        ],
      ]
    );
    $this->add_responsive_control(
      'search_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-form' => 'min-height: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_control(
      'placeholder',
      [
        'label'   => esc_html__('Placeholder', 'sitecraft'),
        'type'    => Controls_Manager::TEXT,
        'default' => esc_html__('Search...', 'sitecraft'),
      ]
    );

    //button
    $this->add_control(
      'heading_button_content',
      [
        'label'     => esc_html__('Button', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'button_type',
      [
        'label'   => esc_html__('Type', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'icon',
        'options' => [
          'icon' => esc_html__('Icon', 'sitecraft'),
          'text' => esc_html__('Text', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'button_text',
      [
        'label'     => esc_html__('Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'default'   => esc_html__('Search', 'sitecraft'),
        'condition' => [
          'button_type' => 'text',
        ],
      ]
    );
    $this->add_control(
      'button_icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'condition'   => [
          'button_type' => 'icon',
        ],
        'default'     => [
          'value'   => 'fas fa-search',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_search_toggle() {
    $this->start_controls_section(
      'section_search_toggle',
      [
        'label'     => esc_html__('Toggle', 'sitecraft'),
        'condition' => [
          'preset' => ['style-dropdown', 'style-full-screen'],
        ],
      ]
    );
    $this->add_control(
      'toggle_open_icon',
      [
        'label'       => esc_html__('Open Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-search',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->add_control(
      'toggle_close',
      [
        'label'       => esc_html__('Close Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-times',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->add_responsive_control(
      'toggle_size',
      [
        'label'     => esc_html__('Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'default'   => [
          'size' => 33,
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->end_controls_section();

    //toggle style
    $this->start_controls_section(
      'section_toggle_style',
      [
        'label'     => esc_html__('Toggle', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'preset' => ['style-dropdown', 'style-full-screen'],
        ],
      ]
    );

    $this->start_controls_tabs('tabs_toggle_color');
    $this->start_controls_tab(
      'tab_toggle_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'toggle_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'toggle_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_toggle_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'toggle_color_hover',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle:hover' => 'color: {{VALUE}}; fill: {{VALUE}}',
          '{{WRAPPER}} .sc-search-toggle:focus' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'toggle_background_color_hover',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle:hover' => 'background-color: {{VALUE}}',
          '{{WRAPPER}} .sc-search-toggle:focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'toggle_icon_size',
      [
        'label'     => esc_html__('Icon Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'selectors' => [
          '{{WRAPPER}} .sc-search-toggle' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'toggle_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-toggle' => 'border-radius: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_default_theme_styles() {
    $author = ['ThemeShala'];
    if (!in_array(wp_get_theme()->get('Author'), $author)) {
      return;
    }

    //input style
    $this->start_controls_section(
      'section_style',
      [
        'label'     => esc_html__('Input', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['preset' => 'default'],
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'typography',
        'selector' => '{{WRAPPER}} input',
      ]
    );
    $this->add_control(
      'placeholder_color',
      [
        'label'     => esc_html__('Placeholder Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input::placeholder'               => 'color: {{VALUE}};',
          '{{WRAPPER}} input::-webkit-input-placeholder' => 'color: {{VALUE}};',
          '{{WRAPPER}} input::-moz-placeholder'          => 'color: {{VALUE}};',
          '{{WRAPPER}} input:-ms-input-placeholder'      => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_height',
      [
        'label'     => esc_html__('Height', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max' => 150,
          ],
        ],
        'default'   => [
          'size' => 55,
        ],

        'selectors' => [
          '{{WRAPPER}} input' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em'],
        'range'      => [
          'px' => [
            'max' => 150,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} input' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'contactform_input_box_background',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'contactform_input_box_border',
        'label'    => esc_html__('Border', 'sitecraft'),
        'selector' => '{{WRAPPER}} input',
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_border_radius',
      [
        'label'     => esc_html__('Border Radius', 'sitecraft'),
        'type'      => Controls_Manager::DIMENSIONS,
        'selectors' => [
          '{{WRAPPER}} input' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} input[type*="text"]' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->end_controls_section();

    //search icon
    $this->start_controls_section(
      'section_icon_style',
      [
        'label'     => esc_html__('Search Icon / Text', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['preset' => 'default'],
      ]
    );
    $this->add_control(
      'search_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} button'   => 'color: {{VALUE}};',
          '{{WRAPPER}} button i' => 'color: {{VALUE}};',
          '{{WRAPPER}} svg'      => 'fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'search_typography',
        'selector' => '{{WRAPPER}} button',
      ]
    );
    $this->add_responsive_control(
      'contactform_icon_box_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_icon_box_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'contactform_text_box_border',
        'label'    => esc_html__('Border', 'sitecraft'),
        'selector' => '{{WRAPPER}} button',
      ]
    );
    $this->add_responsive_control(
      'contactform_text_box_border_radius',
      [
        'label'     => esc_html__('Border Radius', 'sitecraft'),
        'type'      => Controls_Manager::DIMENSIONS,
        'selectors' => [
          '{{WRAPPER}} button' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'contactform_button_box_background',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} button' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'button_width',
      [
        'label'      => esc_html__('Button Width', 'sitecraft'),
        'type'       => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 5,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} button' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'button__align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => \Elementor\Controls_Manager::CHOOSE,
        'options'   => [
          'left'   => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center' => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-text-align-center',
          ],
          'right'  => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'   => 'left',
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} button' => 'text-align: {{VALUE}};',
        ],
        'condition' => [
          'preset' => ['style2'],
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_search_style_controls() {
    $this->start_controls_section(
      'section_input_style',
      [
        'label'     => esc_html__('Input', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['preset!' => 'default'],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'input_typography',
        'selector' => '{{WRAPPER}} input[type="search"].sc-search-form__input',
      ]
    );

    $this->start_controls_tabs('tabs_input_colors');
    $this->start_controls_tab(
      'tab_input_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'input_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="search"].sc-search-form__input' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'input_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'input_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form' => 'border-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'           => 'input_box_shadow',
        'selector'       => '{{WRAPPER}} .sc-search-form',
        'fields_options' => [
          'box_shadow_type' => [
            'separator' => 'default',
          ],
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_input_focus',
      [
        'label' => esc_html__('Focus', 'sitecraft'),
      ]
    );
    $this->add_control(
      'input_text_color_focus',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form--focus input[type="search"].sc-search-form__input' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'input_background_color_focus',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form.sc-search-form--focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'input_border_color_focus',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form.sc-search-form--focus' => 'border-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'           => 'input_box_shadow_focus',
        'selector'       => '{{WRAPPER}} .sc-search-form.sc-search-form--focus',
        'fields_options' => [
          'box_shadow_type' => [
            'separator' => 'default',
          ],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'button_border_width',
      [
        'label'      => esc_html__('Border Width', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-form' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 200,
          ],
        ],
        'default'    => [
          'size' => 3,
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-form' => 'border-radius: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->end_controls_section();

    //button style
    $this->start_controls_section(
      'section_button_style',
      [
        'label'     => esc_html__('Button', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['preset!' => 'default'],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'button_typography',
        'selector'  => '{{WRAPPER}} .sc-search-form__submit',
        'condition' => [
          'button_type' => 'text',
        ],
      ]
    );

    $this->start_controls_tabs('tabs_button_colors');
    $this->start_controls_tab(
      'tab_button_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'button_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form__submit' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'button_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form__submit' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_button_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'button_text_color_hover',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form__submit:hover' => 'color: {{VALUE}}; fill: {{VALUE}}',
          '{{WRAPPER}} .sc-search-form__submit:focus' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'button_background_color_hover',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-form__submit:hover' => 'background-color: {{VALUE}}',
          '{{WRAPPER}} .sc-search-form__submit:focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'icon_size',
      [
        'label'     => esc_html__('Icon Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-search-form__submit' => 'font-size: {{SIZE}}{{UNIT}}',
        ],
        'condition' => [
          'button_type' => 'icon',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'search_button_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 200,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-form .sc-search-form__submit' => 'min-width: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_search_close_styles() {;
    $this->start_controls_section(
      'section_search_close_style',
      [
        'label'     => esc_html__('Search Close', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'preset' => ['style-full-screen'],
        ],
      ]
    );
    $this->start_controls_tabs('tabs_search_close');
    $this->start_controls_tab(
      'tab_search_close_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'search_close_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'search_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_search_close_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'search_close_color_hover',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close:hover' => 'color: {{VALUE}}; fill: {{VALUE}}',
          '{{WRAPPER}} .style-full-screen .toggle--close:focus' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'search_close_background_color_hover',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close:hover' => 'background-color: {{VALUE}}',
          '{{WRAPPER}} .style-full-screen .toggle--close:focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'close_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'close_border_border!' => '',
        ],
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close:hover, {{WRAPPER}} .style-full-screen .toggle--close:focus' => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'search_close_size',
      [
        'label'     => esc_html__('Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'search_close_icon_size',
      [
        'label'     => esc_html__('Icon Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'selectors' => [
          '{{WRAPPER}} .style-full-screen .toggle--close' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'close_border',
        'selector'  => '{{WRAPPER}} .style-full-screen .toggle--close',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'search_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .style-full-screen .toggle--close' => 'border-radius: {{SIZE}}{{UNIT}}',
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

    $this->add_render_attribute(
      'form',
      [
        'class'  => 'sc-search-form',
        'action' => home_url(),
        'method' => 'get',
        'role'   => 'search',
      ]
    );

    $this->add_render_attribute(
      'label',
      [
        'class' => 'elementor-screen-only',
        'for'   => 'sc-search-form-' . $this->get_id(),
      ]
    );

    $this->add_render_attribute(
      'input',
      [
        'id'          => 'sc-search-form-' . $this->get_id(),
        'placeholder' => $settings['placeholder'],
        'class'       => 'sc-search-form__input',
        'type'        => 'search',
        'name'        => 's',
        'value'       => get_search_query(),
      ]
    );

    $this->add_render_attribute(
      'submit',
      [
        'id'         => 'sc-search-form-' . $this->get_id(),
        'class'      => 'sc-search-form__submit',
        'type'       => 'submit',
        'aria-label' => esc_html__('Search', 'sitecraft'),
      ]
    );

    if ('default' === $settings['preset']) {
      $this->render_search_preset_one($settings);
    }

    if ('style-classic' === $settings['preset']) {
      $this->render_search_preset_one($settings);
    }

    if ('style-dropdown' === $settings['preset']) {
      $this->render_search_preset_two($settings);
    }

    if ('style-full-screen' === $settings['preset']) {
      $this->render_search_preset_three($settings);
    }
  }

  protected function render_search_preset_one($settings) {
?>
    <div class="search--wrapper <?php echo esc_attr($settings['preset']); ?>">
      <?php $this->render_search_form($settings); ?>
    </div>
  <?php
  }

  protected function render_search_preset_two($settings) {
  ?>
    <div class="search--wrapper <?php echo esc_attr($settings['preset']); ?>">
      <div class="sc-search-toggle" role="button" tabindex="0">
        <div class="toggle--open">
          <?php Icons_Manager::render_icon($settings['toggle_open_icon'], ['aria-hidden' => 'true']); ?>
          <span class="elementor-screen-only"><?php esc_html_e('Search', 'sitecraft'); ?></span>
        </div>
        <div class="toggle--close">
          <?php Icons_Manager::render_icon($settings['toggle_close'], ['aria-hidden' => 'true']); ?>
          <span class="elementor-screen-only"><?php esc_html_e('Close this search box', 'sitecraft'); ?></span>
        </div>
      </div>
      <div class="sc-search-container search-position-<?php echo esc_attr($settings['search_position']) ?>">
        <?php $this->render_search_form($settings); ?>
      </div>
    </div>
  <?php
  }

  protected function render_search_preset_three($settings) {
  ?>
    <div class="search--wrapper <?php echo esc_attr($settings['preset']); ?>">
      <div class="sc-search-toggle" role="button" tabindex="0">
        <div class="toggle--open">
          <?php Icons_Manager::render_icon($settings['toggle_open_icon'], ['aria-hidden' => 'true']); ?>
          <span class="elementor-screen-only"><?php esc_html_e('Search', 'sitecraft'); ?></span>
        </div>
      </div>
      <div class="sc-search-container">
        <div class="toggle--close" role="button" tabindex="0">
          <?php Icons_Manager::render_icon($settings['toggle_close'], ['aria-hidden' => 'true']); ?>
          <span class="elementor-screen-only"><?php esc_html_e('Close this search box', 'sitecraft'); ?></span>
        </div>
        <?php $this->render_search_form($settings); ?>
      </div>
    </div>
  <?php
  }

  protected function render_search_form($settings) {
  ?>
    <form <?php $this->print_render_attribute_string('form'); ?>>
      <label <?php $this->print_render_attribute_string('label'); ?>>
        <?php esc_html_e('Search', 'sitecraft'); ?>
      </label>

      <input <?php $this->print_render_attribute_string('input'); ?>>

      <button <?php $this->print_render_attribute_string('submit'); ?>>
        <?php if ('icon' === $settings['button_type']): ?>
          <?php Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']); ?>
          <span class="elementor-screen-only"><?php esc_html_e('Search', 'sitecraft'); ?></span>
        <?php elseif (!empty($settings['button_text'])): ?>
          <?php $this->print_unescaped_setting('button_text'); ?>
        <?php endif; ?>
      </button>
    </form>
<?php
  }
}
