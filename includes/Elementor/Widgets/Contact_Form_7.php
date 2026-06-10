<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Contact Form 7 Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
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
class Contact_Form_7 extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'contact-form-7';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'sc-contact-form-7'];
  }

  protected function is_dynamic_content(): bool {
    return false;
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  // get contact form 7
  public function get_contact_form_7() {
    $formlist   = [];
    $forms_args = [
      'posts_per_page' => -1,
      'post_type'      => 'wpcf7_contact_form',
    ];
    $forms = get_posts($forms_args);
    if ($forms) {
      foreach ($forms as $form) {
        $formlist[$form->ID] = $form->post_title;
      }
    } else {
      $formlist[''] = esc_html__('Select Form', 'sitecraft');
    }

    return $formlist;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_settings_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_wrap_style_controls();
    $this->register_label_style_controls();
    $this->register_field_style_controls();
    $this->register_textarea_style_controls();
    $this->register_button_style_controls();
    $this->register_message_style_controls();
  }

  protected function register_settings_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => class_exists('WPCF7') ? esc_html__('Form Settings', 'sitecraft') : esc_html__('Notice', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );

    if (!class_exists('WPCF7')) {
      $this->add_control(
        'custom_panel_alert',
        [
          'type'       => Controls_Manager::ALERT,
          'alert_type' => 'warning',
          'content'    => sprintf(
            wp_kses_post(
              /* translators: %s: Contact Form 7 plugin link. */
              __('Hi, It seems Contact Form 7 is missing on your site. Please install and activate %s first.', 'sitecraft')
            ),
            '<a href="https://wordpress.org/plugins/contact-form-7/" target="_blank" rel="noopener">' . esc_html__('Contact Form 7', 'sitecraft') . '</a>'
          ),
        ]
      );
      $this->end_controls_section();
      return;
    }

    $this->add_control(
      'contact_form_id',
      [
        'label'       => esc_html__('Select Form', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'label_block' => true,
        'options'     => $this->get_contact_form_7(),
        'default'     => '0',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_wrap_style_controls() {
    $this->start_controls_section(
      'contactform_form_section_style',
      [
        'label' => esc_html__('Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'contactform_form_section_background',
        'label'    => esc_html__('Background', 'sitecraft'),
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_form_wrapper',
      ]
    );
    $this->add_responsive_control(
      'contactform_form_section_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_form_wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_form_section_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_form_wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_form_section_align',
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
            'title' => esc_html__('Justified', 'sitecraft'),
            'icon'  => 'eicon-text-align-justify',
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_form_wrapper' => 'text-align: {{VALUE}};',
        ],
        'default'   => 'left',
        'separator' => 'before',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_label_style_controls() {
    $this->start_controls_section(
      'contactform_contactform_label_style',
      [
        'label' => esc_html__('Label', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'contactform_label_typography',
        'selector' => '{{WRAPPER}} form label',
      ]
    );
    $this->add_control(
      'contactform_label_background',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} form label' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'contactform_label_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} form label' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'contactform_label_border',
        'label'    => esc_html__('Border', 'sitecraft'),
        'selector' => '{{WRAPPER}} form label',
      ]
    );
    $this->add_responsive_control(
      'contactform_label_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'selectors'  => [
          '{{WRAPPER}} form label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em'],
      ]
    );
    $this->add_responsive_control(
      'contactform_label_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} form label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'contactform_label_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} form label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_field_style_controls() {
    $this->start_controls_section(
      '_contactform_field_style',
      [
        'label' => esc_html__('Field Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'width: {{SIZE}}{{UNIT}};',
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
          'size' => 45,
        ],
        'selectors' => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'contactform_input_box_typography',
        'selector' => '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)',
      ]
    );
    $this->add_control(
      'contactform_input_box_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'contactform_input_box_placeholder_color',
      [
        'label'     => esc_html__('Placeholder Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ::-webkit-input-placeholder' => 'color: {{VALUE}};',
          '{{WRAPPER}} ::-moz-placeholder'          => 'color: {{VALUE}};',
          '{{WRAPPER}} ::-ms-input-placeholder'     => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'contactform_input_box_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );

    $this->start_controls_tabs('cf7_input_style_tabs');
    $this->start_controls_tab(
      'style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'contactform_input_box_background',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'contactform_input_box_border',
        'label'    => esc_html__('Border', 'sitecraft'),
        'selector' => '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'contactform_input_box_shadow',
        'selector' => '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)',
      ]
    );

    $this->end_controls_tab();
    $this->start_controls_tab(
      'style_Focus_tab',
      [
        'label' => esc_html__('Focus', 'sitecraft'),
      ]
    );
    $this->add_control(
      'contactform_input_box_focus_background',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit):focus' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'contactform_input_box_focus_border',
        'label'    => esc_html__('Border', 'sitecraft'),
        'selector' => '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit):focus',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'field_box_focus_shadow',
        'selector' => '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit):focus',
      ]
    );

    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'contactform_input_box_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
          '{{WRAPPER}} .wpcf7-form-control:not(.wpcf7-submit)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_textarea_style_controls() {
    $this->start_controls_section(
      '_contactform_textarea_style',
      [
        'label' => esc_html__('Textarea', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'contactform_textarea_box_height',
      [
        'label'     => esc_html__('Height', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max' => 500,
          ],
        ],
        'default'   => [
          'size' => 175,
        ],
        'selectors' => [
          '{{WRAPPER}} .wpcf7-form-control.wpcf7-textarea:not(.wpcf7-submit)' => 'height: {{SIZE}}{{UNIT}};min-height:auto;',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_button_style_controls() {
    $this->start_controls_section(
      'contactform_inputsubmit_style',
      [
        'label' => esc_html__('Button', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'button_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
      ]
    );
    $this->add_control(
      'button_icon_align',
      [
        'label'        => esc_html__('Icon Position', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'default'      => 'before',
        'options'      => [
          'before' => esc_html__('Before', 'sitecraft'),
          'after'  => esc_html__('After', 'sitecraft'),
        ],
        'prefix_class' => 'icon-position-',
      ]
    );
    $this->add_control(
      'button_icon_indend',
      [
        'label'     => esc_html__('Icon Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max' => 50,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'button_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min'  => 1,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-submit i'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .wpcf7-submit svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'input_submit_typography',
        'selector'  => '{{WRAPPER}} .wpcf7-submit',
        'separator' => 'before',
      ]
    );

    $this->add_responsive_control(
      'input_submit_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-submit' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'input_submit_height',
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
          '{{WRAPPER}} .wpcf7-submit' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'input_submit_border',
        'label'     => esc_html__('Border', 'sitecraft'),
        'selector'  => '{{WRAPPER}} .wpcf7-submit',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'input_submit_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('submit_style_tabs');
    // Button Normal tab start
    $this->start_controls_tab(
      'submit_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'input_submit_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'input_submit_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab(); // Button Normal tab end

    // Button Hover tab start
    $this->start_controls_tab(
      'submit_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'input_submithover_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit:hover' => 'color: {{VALUE}}; fill: {{VALUE}};',
          '{{WRAPPER}} .wpcf7-submit:focus' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'input_submithover_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit:hover, {{WRAPPER}} .wpcf7-submit:focus' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'button_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-submit:hover, {{WRAPPER}} .wpcf7-submit:focus, {{WRAPPER}}' => 'border-color: {{VALUE}};',
        ],
        'condition' => ['input_submit_border_border!' => ''],
      ]
    );
    $this->end_controls_tab(); // Button Hover tab end
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'input_submit_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'input_submit_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .wpcf7-submit' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_message_style_controls() {
    $this->start_controls_section(
      '_style_message',
      [
        'label' => esc_html__('Message', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'empty_color',
      [
        'label'     => esc_html__('Error Field Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-not-valid-tip' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'empty_typo',
        'selector' => '{{WRAPPER}} .wpcf7-not-valid-tip',
      ]
    );

    $this->add_control(
      'error_msg_color',
      [
        'label'     => esc_html__('Error Message Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .invalid .wpcf7-response-output' => 'color: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'success_msg_color',
      [
        'label'     => esc_html__('Success Message Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sent .wpcf7-response-output' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'message_typo',
        'selector' => '{{WRAPPER}} .wpcf7-response-output',
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    if (!class_exists('WPCF7')) {
      echo '<div class="sc-notice warning">' . esc_html__('Contact Form 7 plugin is not active.', 'sitecraft') . '</div>';
      return;
    }

    $settings = $this->get_settings_for_display();

    $this->add_render_attribute('wrapper', ['class' => 'sc_form_wrapper']);

    $this->add_render_attribute('shortcode', 'id', $settings['contact_form_id']);
    $shortcode = sprintf('[contact-form-7 %s]', $this->get_render_attribute_string('shortcode'));
?>
    <div <?php $this->print_render_attribute_string('wrapper'); ?>>
      <?php if (!empty($settings['contact_form_id'])) {
        echo do_shortcode($shortcode);
      } else { ?>
        <div class="sc-notice info"><?php echo esc_html__('Please select a form to display.', 'sitecraft'); ?></div>
      <?php } ?>
      <div class="btn-icon elementor-screen-only">
        <?php Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']); ?>
      </div>
    </div>

<?php
  }
}
