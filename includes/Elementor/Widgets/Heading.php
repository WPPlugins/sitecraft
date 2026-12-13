<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Heading Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Heading extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'heading';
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
    $this->register_heading_style_controls();
    $this->register_highlight_style_controls();
  }

  // register controls
  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Heading', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXTAREA,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'placeholder' => esc_html__('Enter your title', 'sitecraft'),
        'default'     => esc_html__('Add Your Heading [Text] Here', 'sitecraft'),
        'description' => 'For Highlight, keep text in [ ]. Ex. [ Text ]',
      ]
    );
    $this->add_control(
      'title_tag',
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
        'default' => 'h2',
      ]
    );
    $this->add_control(
      'sc_link',
      [
        'label'       => esc_html__('Link', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'dynamic'     => [
          'active' => true,
        ],
        'placeholder' => __('https://your-link.com', 'sitecraft'),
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
        'toggle'    => false,
        'selectors' => [
          '{{WRAPPER}} ' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  // heading style
  protected function register_heading_style_controls() {
    $this->start_controls_section(
      '_sc_heading_styling',
      [
        'label' => esc_html__("Heading", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_heading_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-heading',
      ]
    );
    $this->add_control(
      'sc_gradient_color_use',
      [
        'label'        => esc_html__('Use Gradient Color', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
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
        'condition' => [
          'sc_gradient_color_use!' => 'yes',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Gradient Color', 'sitecraft'),
          ],
        ],
        'name'           => 'sc_heading_gradient',
        'types'          => ['gradient'],
        'selector'       => '{{WRAPPER}} .sc-use-gradient',
        'condition'      => [
          'sc_gradient_color_use' => 'yes',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'sc_heading_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_heading_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'sc_gradient_color_use!' => 'yes',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Gradient Link Color', 'sitecraft'),
          ],
        ],
        'name'           => 'sc_heading_link_gradient',
        'types'          => ['gradient'],
        'selector'       => '{{WRAPPER}} .sc-use-gradient a:hover',
        'condition'      => [
          'sc_gradient_color_use' => 'yes',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'sc_heading_blend_mode',
      [
        'label'     => esc_html__('Blend Mode', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          ''            => esc_html__('Normal', 'sitecraft'),
          'multiply'    => 'Multiply',
          'screen'      => 'Screen',
          'overlay'     => 'Overlay',
          'darken'      => 'Darken',
          'lighten'     => 'Lighten',
          'color-dodge' => 'Color Dodge',
          'saturation'  => 'Saturation',
          'color'       => 'Color',
          'difference'  => 'Difference',
          'exclusion'   => 'Exclusion',
          'hue'         => 'Hue',
          'luminosity'  => 'Luminosity',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading' => 'mix-blend-mode: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'sc_heading_text_stroke',
        'selector' => '{{WRAPPER}} .sc-heading',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_heading_text_shadow',
        'selector' => '{{WRAPPER}} .sc-heading',
      ]
    );

    $this->add_responsive_control(
      'sc_heading_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-heading' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_heading_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  // highlight style
  protected function register_highlight_style_controls() {
    $this->start_controls_section(
      '_sc_highlight_styling',
      [
        'label' => esc_html__("Highlight", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_highlight_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-heading .highlight',
      ]
    );
    $this->add_control(
      'sc_highlight_gradient_color_use',
      [
        'label'        => esc_html__('Use Gradient Color', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
      ]
    );

    $this->start_controls_tabs('sc_highlight_style_tabs');
    $this->start_controls_tab(
      'sc_highlight_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_highlight_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'sc_highlight_gradient_color_use!' => 'yes',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading .highlight' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Gradient Color', 'sitecraft'),
          ],
        ],
        'name'           => 'sc_highlight_gradient',
        'types'          => ['gradient'],
        'selector'       => '{{WRAPPER}} .sc-heading .sc-use-gradient',
        'condition'      => [
          'sc_highlight_gradient_color_use' => 'yes',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'ts_highlight_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_highlight_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'sc_highlight_gradient_color_use!' => 'yes',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading a:hover .highlight' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Gradient Link Color', 'sitecraft'),
          ],
        ],
        'name'           => 'sc_highlight_link_gradient',
        'types'          => ['gradient'],
        'selector'       => '{{WRAPPER}} .sc-heading a:hover .sc-use-gradient',
        'condition'      => [
          'sc_highlight_gradient_color_use' => 'yes',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'sc_highlight_blend_mode',
      [
        'label'     => esc_html__('Blend Mode', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          ''            => esc_html__('Normal', 'sitecraft'),
          'multiply'    => 'Multiply',
          'screen'      => 'Screen',
          'overlay'     => 'Overlay',
          'darken'      => 'Darken',
          'lighten'     => 'Lighten',
          'color-dodge' => 'Color Dodge',
          'saturation'  => 'Saturation',
          'color'       => 'Color',
          'difference'  => 'Difference',
          'exclusion'   => 'Exclusion',
          'hue'         => 'Hue',
          'luminosity'  => 'Luminosity',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-heading .highlight' => 'mix-blend-mode: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'sc_highlight_text_stroke',
        'selector' => '{{WRAPPER}} .sc-heading .highlight',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_highlight_text_shadow',
        'selector' => '{{WRAPPER}} .sc-heading .highlight',
      ]
    );

    $this->add_responsive_control(
      'sc_highlight_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-heading .highlight' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_highlight_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-heading .highlight' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    if (empty($settings['sc_title'])) {
      return;
    }

    $title = $settings['sc_title'] ?? "";
    preg_match_all('/\[([^\]]*)\]/', $title, $matches);

    $use_gradient = ('yes' === $settings['sc_highlight_gradient_color_use']) ? 'highlight sc-use-gradient' : 'highlight';

    foreach ($matches[0] as $key => $value) {
      $title = str_replace($value, "<span class='{$use_gradient}'>{$matches[1][$key]}</span>", $title,);
    }

    // Add link if provided.
    if (!empty($settings['sc_link']['url'])) {
      $this->add_link_attributes('sc_heading_link', $settings['sc_link']);
      $title = sprintf('<a %s>%s</a>', $this->get_render_attribute_string('sc_heading_link'), $title);
    }

    // title args
    if ("yes" == $settings['sc_gradient_color_use']) {
      $titleClass = "sc-heading sc-use-gradient";
    } else {
      $titleClass = "sc-heading";
    }
    $this->add_render_attribute('heading', 'class', $titleClass);

    // Output
    printf(
      '<%1$s %2$s>%3$s</%1$s>',
      tag_escape(Utils::validate_html_tag($settings['title_tag'] ?: 'h2')),
      $this->get_render_attribute_string('heading'), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Elementor get_render_attribute_string().
      wp_kses_post($title)
    );
  }
}
