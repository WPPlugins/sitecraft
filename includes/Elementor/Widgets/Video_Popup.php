<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Video Popup Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Video_Popup extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'video-popup';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'glightbox', 'sc-video-popup'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'glightbox', 'sc-video-popup'];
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
    $this->register_button_content_controls();
    $this->register_video_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_wrap_style_controls();
  }

  protected function register_button_content_controls() {
    $this->start_controls_section(
      '_sc_button_content',
      [
        'label' => esc_html__('Button', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'btn_text',
      [
        'label'       => esc_html__('Text', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => esc_html__('Play', 'sitecraft'),
        'placeholder' => esc_html__('Play', 'sitecraft'),
      ]
    );
    $this->add_control(
      'btn_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
      ]
    );
    $this->add_control(
      'icon_indent',
      [
        'label'     => esc_html__('Icon Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max' => 50,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_popup_link' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'active_ripple',
      [
        'label'        => esc_html__('Active Ripple', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
      ]
    );
    $this->add_control(
      'ripple_color',
      [
        'label'     => esc_html__('Ripple Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_popup_link.ripple:before' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc_popup_link.ripple:after'  => 'color: {{VALUE}}',
        ],
        'condition' => ['active_ripple' => 'yes'],
      ]
    );
    $this->add_control(
      'active_spinner',
      [
        'label'        => esc_html__('Active spinner', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
      ]
    );
    $this->add_control(
      'sipper_image',
      [
        'label'     => esc_html__('Spinner Image', 'sitecraft'),
        'type'      => Controls_Manager::MEDIA,
        'default'   => [
          'url' => Utils::get_placeholder_image_src(),
        ],
        'condition' => ['active_spinner' => 'yes'],
      ]
    );
    $this->add_responsive_control(
      'align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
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
        'default'   => 'center',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}}' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_video_content_controls() {
    $this->start_controls_section(
      'section_video_content',
      [
        'label' => __('Video', 'sitecraft'),
      ]
    );
    $this->add_control(
      'video_type',
      [
        'label'   => __('Video Type', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'youtube',
        'options' => [
          'youtube'     => __('YouTube', 'sitecraft'),
          'vimeo'       => __('Vimeo', 'sitecraft'),
          'self_hosted' => __('Self Hosted', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'video_url',
      [
        'label'       => __('Video URL', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => 'https://www.youtube.com/watch?v=MLpWrANjFbI',
        'placeholder' => __('https://www.youtube.com/watch?v=MLpWrANjFbI', 'sitecraft'),
        'condition'   => [
          'video_type' => 'youtube',
        ],
      ]
    );
    $this->add_control(
      'video_url_vimeo',
      [
        'label'       => __('Video URL', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => 'https://vimeo.com/347119375',
        'placeholder' => __('https://vimeo.com/347119375', 'sitecraft'),
        'condition'   => [
          'video_type' => 'vimeo',
        ],
      ]
    );
    $this->add_control(
      'self_hosted_video',
      [
        'label'      => __('Self Hosted Video', 'sitecraft'),
        'type'       => Controls_Manager::MEDIA,
        'media_type' => 'video',
        'condition'  => [
          'video_type' => 'self_hosted',
        ],
      ]
    );
    $this->add_control(
      'video_autoplay',
      [
        'label'        => __('Autoplay Video', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => __('Yes', 'sitecraft'),
        'label_off'    => __('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
      ]
    );
    $this->add_control(
      'popup_width',
      [
        'label'   => __('Popup Width (px)', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'default' => 960,
        'min'     => 300,
        'max'     => 1400,
      ]
    );
    $this->end_controls_section();
  }

  protected function register_wrap_style_controls() {
    $this->start_controls_section(
      'section_button_style',
      [
        'label' => __('Button', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'button_typography',
        'selector' => '{{WRAPPER}} .sc_popup_link',
      ]
    );
    $this->add_responsive_control(
      'button_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 500,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_popup_link' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'button_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 500,
            'step' => 5,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_popup_link' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'button_border',
        'selector'  => '{{WRAPPER}} .sc_popup_link',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'button_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_popup_link'                => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_popup_link.ripple:after'   => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_popup_link.ripple:before'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_popup_link .spinner_image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'button_box_shadow',
        'selector' => '{{WRAPPER}} .sc_popup_link',
      ]
    );
    $this->start_controls_tabs('tabs_button_style');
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
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc_popup_link' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'button_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc_popup_link',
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
      'button_hover_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_popup_link:hover, {{WRAPPER}} .sc_popup_link:focus'         => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_popup_link:hover svg, {{WRAPPER}} .sc_popup_link:focus svg' => 'fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'button_background_hover',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc_popup_link:hover, {{WRAPPER}} .sc_popup_link:focus',
      ]
    );
    $this->add_control(
      'button_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'button_border_border!' => '',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_popup_link:hover, {{WRAPPER}} .sc_popup_link:focus' => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'hover_animation',
      [
        'label' => esc_html__('Hover Animation', 'sitecraft'),
        'type'  => Controls_Manager::HOVER_ANIMATION,
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $sc_design_style = (!empty($settings['sc_design_style']) && $settings['sc_design_style'] > 0) ? $settings['sc_design_style'] : 1;

    include dirname(__FILE__) . '/styles/video-popup/style-' . $sc_design_style . '.php';
  }
}
