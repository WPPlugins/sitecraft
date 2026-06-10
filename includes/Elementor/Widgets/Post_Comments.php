<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Comments Image Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Comments extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-comments';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-single'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-post-comments'];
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
    $this->register_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_container_style_controls();
    $this->register_comment_style_controls();
    $this->register_avatar_style_controls();
    $this->register_comment_form_style_controls();
    $this->register_comment_title_style_controls();
    $this->register_comment_note_style_controls();
    $this->register_comment_label_style_controls();
    $this->register_comment_inputs_style_controls();
    $this->register_comment_textarea_style_controls();
    $this->register_comment_checkbox_style_controls();
    $this->register_comment_button_style_controls();
  }

  protected function register_content_controls() {
    $authors        = ['ThemeShala'];
    $current_author = trim(wp_get_theme()->get('Author'));
    $default        = in_array($current_author, $authors, true) ? '' : 'yes';

    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'theme_comment_style',
      [
        'label'        => esc_html__('Theme Comment Style', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => $default,
        'description'  => esc_html__('Enable this option to use the active theme comment style.', 'sitecraft'),

      ]
    );
    $this->end_controls_section();
  }

  protected function register_container_style_controls() {
    $this->start_controls_section(
      '_sc_section_container',
      [
        'label'     => esc_html__('Container', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => '_sc_container_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_comments_container',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => '_sc_container_border',
        'selector' => '{{WRAPPER}} .sc_comments_container',
      ]
    );
    $this->add_responsive_control(
      '_sc_container__padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comments_container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      '_sc_container_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comments_container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_style_controls() {
    $this->start_controls_section(
      '_sc_comment_area',
      [
        'label'     => esc_html__('Comment', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_control(
      '_sc_comment_option_1',
      [
        'label' => esc_html__('Comments Title', 'sitecraft'),
        'type'  => Controls_Manager::HEADING,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_title_typography',
        'selector' => '{{WRAPPER}} .sc_comments_wrap .comment_title',
      ]
    );
    $this->add_control(
      'sc_comment_title_color',
      [
        'label'     => esc_html__('Title Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comments_wrap .comment_title' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_margin_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comments_wrap .comment_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // name
    $this->add_control(
      '_sc_comment_option_2',
      [
        'label'     => esc_html__('Author Name', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_name_typography',
        'selector' => '{{WRAPPER}} .sc_comment .author_name',
      ]
    );
    $this->add_control(
      'sc_comment_name_color',
      [
        'label'     => esc_html__('Name Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment .author_name' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_name_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment .author_name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // Date
    $this->add_control(
      '_sc_comment_option_3',
      [
        'label'     => esc_html__('Date', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_date_typography',
        'selector' => '{{WRAPPER}} .sc_comment .date',
      ]
    );
    $this->add_control(
      'sc_comment_date_color',
      [
        'label'     => esc_html__('Date Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment .date' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_date_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment .date' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // Comment Text
    $this->add_control(
      '_sc_comment_option_4',
      [
        'label'     => esc_html__('Text', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_text_typography',
        'selector' => '{{WRAPPER}} .sc_comment .comment_text, {{WRAPPER}} .sc_comment .comment_text p',
      ]
    );
    $this->add_control(
      'sc_comment_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment .comment_text'   => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment .comment_text p' => 'color: {{VALUE}};',
        ],
      ]
    );

    // Reply link
    $this->add_control(
      '_sc_comment_option_5',
      [
        'label'     => esc_html__('Reply', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_reply_typography',
        'selector' => '{{WRAPPER}} .sc_comment .comment-reply-link',
      ]
    );
    $this->add_control(
      'sc_comment_reply_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment .comment-reply-link' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'sc_comment_reply_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment .comment-reply-link svg' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_avatar_style_controls() {
    $this->start_controls_section(
      '_sc_comment_avatar_section',
      [
        'label'     => esc_html__('Avatar Image', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_avatar_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vh', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
          'vh' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}}  .sc_comment .comment_avatar img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_avatar_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vh', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
          'vh' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment .comment_avatar img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'sc_avatar_height[size]!' => '',
        ],
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'fill'    => esc_html__('Fill', 'sitecraft'),
          'cover'   => esc_html__('Cover', 'sitecraft'),
          'contain' => esc_html__('Contain', 'sitecraft'),
        ],
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc_comment .comment_avatar img' => 'object-fit: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'object-position',
      [
        'label'     => esc_html__('Object Position', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          'center center' => esc_html__('Center Center', 'sitecraft'),
          'center left'   => esc_html__('Center Left', 'sitecraft'),
          'center right'  => esc_html__('Center Right', 'sitecraft'),
          'top center'    => esc_html__('Top Center', 'sitecraft'),
          'top left'      => esc_html__('Top Left', 'sitecraft'),
          'top right'     => esc_html__('Top Right', 'sitecraft'),
          'bottom center' => esc_html__('Bottom Center', 'sitecraft'),
          'bottom left'   => esc_html__('Bottom Left', 'sitecraft'),
          'bottom right'  => esc_html__('Bottom Right', 'sitecraft'),
        ],
        'default'   => 'center center',
        'selectors' => [
          '{{WRAPPER}} .sc_comment .comment_avatar img' => 'object-position: {{VALUE}};',
        ],
        'condition' => [
          'sc_avatar_height[size]!' => '',
          'object-fit'              => 'cover',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'sc_avatar_border',
        'selector' => '{{WRAPPER}} .sc_comment .comment_avatar img',
      ]
    );
    $this->add_responsive_control(
      'sc_avatar_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment .comment_avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_form_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_section',
      [
        'label'     => esc_html__('Comment Form', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'sc_comment_form_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .comment-respond',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'sc_comment_form_border',
        'selector' => '{{WRAPPER}} .comment-respond',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .comment-respond' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .comment-respond' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .comment-respond' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_title_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_title',
      [
        'label'     => esc_html__('Form Title', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_title_typography',
        'label'    => esc_html__('Reply Heading', 'sitecraft'),
        'selector' => '{{WRAPPER}} .comment-respond .comment-reply-title',
      ]
    );
    $this->add_control(
      'sc_comment_form_title_color',
      [
        'label'     => esc_html__('Title Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .comment-respond .comment-reply-title' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_title_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .comment-respond .comment-reply-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_note_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_notes_section',
      [
        'label'     => esc_html__('Comment Notes', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_notes_typography',
        'label'    => esc_html__('Note Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .comment-notes, {{WRAPPER}} .logged-in-as',
      ]
    );
    $this->add_control(
      'sc_comment_form_notes_color',
      [
        'label'     => esc_html__('Note Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .comment-notes' => 'color: {{VALUE}};',
          '{{WRAPPER}} .logged-in-as'  => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_notes_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .comment-notes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .logged-in-as'  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_label_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_label_section',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'sc_comment_form_label_show',
      [
        'label'     => esc_html__('Show/Hide', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => '',
        'options'   => [
          ''     => esc_html__('Default', 'sitecraft'),
          'none' => esc_html__('None', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form label' => 'display: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_label_typography',
        'selector' => '{{WRAPPER}} .sc_comment_form label',
      ]
    );
    $this->add_control(
      'sc_comment_form_label_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form label' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_label_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_inputs_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_inputs_section',
      [
        'label'     => esc_html__('Form Inputs', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_inputs_typography',
        'selector' => '
                      {{WRAPPER}} .sc_comment_form input[type*="text"],
                      {{WRAPPER}} .sc_comment_form input[type*="email"],
                      {{WRAPPER}} .sc_comment_form input[type*="url"],
                      {{WRAPPER}} .sc_comment_form input[type*="number"],
                      {{WRAPPER}} .sc_comment_form input[type*="tel"],
                      {{WRAPPER}} .sc_comment_form input[type*="date"],
                      {{WRAPPER}} .sc_comment_form input[type*="file"]
                  ',
      ]
    );
    $this->start_controls_tabs('sc_comment_form_inputs_tabs');
    $this->start_controls_tab(
      'sc_comment_form_inputs_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_inputs_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'sc_comment_form_inputs_background',
        'label'    => esc_html__('Background', 'sitecraft'),
        'types'    => ['classic', 'gradient'],
        'selector' => '
                                {{WRAPPER}} .sc_comment_form input[type*="text"],
                                {{WRAPPER}} .sc_comment_form input[type*="email"],
                                {{WRAPPER}} .sc_comment_form input[type*="url"],
                                {{WRAPPER}} .sc_comment_form input[type*="number"],
                                {{WRAPPER}} .sc_comment_form input[type*="tel"],
                                {{WRAPPER}} .sc_comment_form input[type*="date"],
                                {{WRAPPER}} .sc_comment_form input[type*="file"]
                            ',
      ]
    );
    $this->add_control(
      'sc_comment_form_inputs_placeholder_color',
      [
        'label'     => esc_html__('Placeholder Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]::-webkit-input-placeholder'   => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="text"]::-moz-placeholder'            => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="text"]:-ms-input-placeholder'        => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]::-webkit-input-placeholder'  => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]::-moz-placeholder'           => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]:-ms-input-placeholder'       => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]::-webkit-input-placeholder'    => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]::-moz-placeholder'             => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]:-ms-input-placeholder'         => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]::-webkit-input-placeholder' => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]::-moz-placeholder'          => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]:-ms-input-placeholder'      => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]::-webkit-input-placeholder'    => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]::-moz-placeholder'             => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]:-ms-input-placeholder'         => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]::-webkit-input-placeholder'   => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]::-moz-placeholder'            => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]:-ms-input-placeholder'        => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'                              => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'sc_comment_form_inputs_border',
        'label'     => esc_html__('Border', 'sitecraft'),
        'selector'  => '
                                {{WRAPPER}} .sc_comment_form input[type*="text"],
                                {{WRAPPER}} .sc_comment_form input[type*="email"],
                                {{WRAPPER}} .sc_comment_form input[type*="url"],
                                {{WRAPPER}} .sc_comment_form input[type*="number"],
                                {{WRAPPER}} .sc_comment_form input[type*="tel"],
                                {{WRAPPER}} .sc_comment_form input[type*="date"],
                                {{WRAPPER}} .sc_comment_form input[type*="file"]
                            ',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_inputs_border_radius',
      [
        'label'     => esc_html__('Border Radius', 'sitecraft'),
        'type'      => Controls_Manager::DIMENSIONS,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'sc_comment_form_inputs_shadow',
        'selector' => '
                                {{WRAPPER}} .sc_comment_form input[type*="text"],
                                {{WRAPPER}} .sc_comment_form input[type*="email"],
                                {{WRAPPER}} .sc_comment_form input[type*="url"],
                                {{WRAPPER}} .sc_comment_form input[type*="number"],
                                {{WRAPPER}} .sc_comment_form input[type*="tel"],
                                {{WRAPPER}} .sc_comment_form input[type*="date"],
                                {{WRAPPER}} .sc_comment_form input[type*="file"]
                            ',
      ]
    );
    $this->end_controls_tab();

    // focus
    $this->start_controls_tab(
      'sc_comment_form_inputs_focus_tabs',
      [
        'label' => esc_html__('Focus', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_inputs_focus_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]:focus'   => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]:focus'  => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]:focus'    => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]:focus' => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]:focus'    => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]:focus'   => 'color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]:focus'   => 'color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'sc_comment_form_inputs_focus_background',
        'label'    => esc_html__('Focus Background', 'sitecraft'),
        'types'    => ['classic', 'gradient'],
        'selector' => '
                            {{WRAPPER}} .sc_comment_form input[type*="text"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="email"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="url"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="number"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="tel"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="date"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="file"]:focus
                        ',
      ]
    );
    $this->add_control(
      'sc_comment_form_inputs_focus_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]:focus'   => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]:focus'  => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]:focus'    => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]:focus' => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]:focus'    => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]:focus'   => 'border-color:{{VALUE}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]:focus'   => 'border-color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'sc_comment_form_inputs_focus_shadow',
        'selector' => '
                            {{WRAPPER}} .sc_comment_form input[type*="text"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="email"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="url"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="number"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="tel"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="date"]:focus,
                            {{WRAPPER}} .sc_comment_form input[type*="file"]:focus
                        ',
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_comment_form_inputs_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default'    => [
          'unit' => '%',
          'size' => 100,
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'width:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'width:{{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_inputs_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'max' => 150,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'height:{{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'height:{{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_inputs_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_inputs_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_control(
      'sc_comment_form_inputs_transition',
      [
        'label'      => esc_html__('Transition', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0.1,
            'max'  => 3,
            'step' => 0.1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 0.3,
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form input[type*="text"]'   => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="email"]'  => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="url"]'    => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="number"]' => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="tel"]'    => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="date"]'   => 'transition: {{SIZE}}s;',
          '{{WRAPPER}} .sc_comment_form input[type*="file"]'   => 'transition: {{SIZE}}s;',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_textarea_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_textarea_section',
      [
        'label'     => esc_html__('Textarea', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_textarea_typography',
        'selector' => '{{WRAPPER}} .sc_comment_form textarea',
      ]
    );
    $this->start_controls_tabs('sc_comment_form_textarea_tabs');
    $this->start_controls_tab(
      'sc_comment_form_textarea_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_textarea_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'sc_comment_form_textarea_background',
        'label'    => esc_html__('Background', 'sitecraft'),
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_comment_form textarea',
      ]
    );
    $this->add_control(
      'sc_comment_form_textarea_placeholder_color',
      [
        'label'     => esc_html__('Placeholder Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form textarea::-webkit-input-placeholder' => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form textarea::-moz-placeholder'          => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_comment_form textarea:-ms-input-placeholder'      => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'sc_comment_form_textarea_border',
        'label'     => esc_html__('Border', 'sitecraft'),
        'selector'  => '{{WRAPPER}} .sc_comment_form textarea',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_textarea_radius',
      [
        'label'     => esc_html__('Border Radius', 'sitecraft'),
        'type'      => Controls_Manager::DIMENSIONS,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'sc_comment_form_textarea_shadow',
        'selector' => '{{WRAPPER}} .sc_comment_form textarea',
      ]
    );
    $this->end_controls_tab();

    // focus
    $this->start_controls_tab(
      'sc_comment_form_textarea_hover_tabs',
      [
        'label' => esc_html__('Focus', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_textarea_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form textarea:focus' => 'color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'sc_comment_form_textarea_hover_background',
        'label'    => esc_html__('Focus Background', 'sitecraft'),
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_comment_form textarea:focus',
      ]
    );
    $this->add_control(
      'sc_comment_form_textarea_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_comment_form textarea:focus' => 'border-color:{{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'sc_comment_form_textarea_hover_shadow',
        'selector' => '{{WRAPPER}} .sc_comment_form textarea:focus',
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'sc_comment_form_textarea_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default'    => [
          'unit' => '%',
          'size' => 100,
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'width:{{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_textarea_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'max' => 150,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'height:{{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_textarea_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_textarea_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_control(
      'sc_comment_form_textarea_transition',
      [
        'label'      => esc_html__('Transition', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0.1,
            'max'  => 3,
            'step' => 0.1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 0.3,
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_comment_form textarea' => 'transition: {{SIZE}}s;',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_checkbox_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_input_checkbox_section',
      [
        'label'     => esc_html__('Input Checkbox', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_input_checkbox_typography',
        'selector' => '{{WRAPPER}} .comment-respond .comment-form-cookies-consent',
      ]
    );
    $this->add_control(
      'sc_comment_form_input_checkbox_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .comment-respond .comment-form-cookies-consent' => 'color:{{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_input_checkbox_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .comment-respond .comment-form-cookies-consent' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->end_controls_section();
  }
  protected function register_comment_button_style_controls() {
    $this->start_controls_section(
      '_sc_comment_form_button_section',
      [
        'label'     => esc_html__('Button', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'theme_comment_style!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_comment_form_button_typography',
        'selector' => '{{WRAPPER}} input[type="submit"], {{WRAPPER}} button[type="submit"]',
      ]
    );
    $this->start_controls_tabs('sc_comment_form_button_tabs');
    $this->start_controls_tab(
      'sc_comment_form_button_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_button_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]'  => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'sc_comment_form_button_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]'  => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    // hover
    $this->start_controls_tab(
      'sc_comment_form_button_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_comment_form_button_hover_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]:hover'  => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'sc_comment_form_button_hover_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]:hover'  => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]:hover' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'sc_comment_form_button_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]:hover'  => 'border-color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]:hover' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'sc_comment_form_button_border_style!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'sc_comment_form_button_border_style',
      [
        'label'     => esc_html__('Border Type', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => '',
        'options'   => [
          ''       => esc_html__('Default', 'sitecraft'),
          'none'   => esc_html__('None', 'sitecraft'),
          'solid'  => esc_html__('Solid', 'sitecraft'),
          'dashed' => esc_html__('Dashed', 'sitecraft'),
          'dotted' => esc_html__('Dotted', 'sitecraft'),
          'double' => esc_html__('Double', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]'  => 'border-style: {{VALUE}};',
          '{{WRAPPER}} button[type="submit"]' => 'border-style: {{VALUE}};',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_button_border_width',
      [
        'label'      => esc_html__('Border Width', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type="submit"]'  => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type="submit"]' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => [
          'sc_comment_form_button_border_style!' => ['', 'none'],
        ],
      ]
    );
    $this->add_control(
      'sc_comment_form_button_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type="submit"]'  => 'border-color: {{VALUE}}',
          '{{WRAPPER}} button[type="submit"]' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'sc_comment_form_button_border_style!' => ['', 'none'],
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_button_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type="submit"]'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type="submit"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_button_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type="submit"]'  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type="submit"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_comment_form_button_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .form-submit' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

  protected $plugin_comments_template = '';
  public function load_plugin_comments_template($theme_template) {
    if (
      !empty($this->plugin_comments_template) &&
      file_exists($this->plugin_comments_template)
    ) {
      return $this->plugin_comments_template;
    }

    return $theme_template;
  }

  /**
   * Render widget output on frontend.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $this->switch_post();

    try {
      // Show alert inside editor/preview if comments are closed
      if (!comments_open() && (Plugin::$instance->preview->is_preview_mode() || Plugin::$instance->editor->is_edit_mode())) { ?>
        <div class="elementor-widget-alert elementor-alert-danger">
          <div class="elementor-alert" role="alert">
            <span class="elementor-alert-title">
              <?php esc_html_e('Comments are closed.', 'sitecraft'); ?>
            </span>
            <span class="elementor-alert-description">
              <?php esc_html_e(
                'Switch on comments from either the discussion box on the WordPress post edit screen or from the WordPress discussion settings.',
                'sitecraft'
              ); ?>
            </span>
          </div>
        </div>
<?php return;
      }
      // Use active theme comment template
      if (!empty($settings['theme_comment_style']) && 'yes' === $settings['theme_comment_style']) {
        comments_template();
        return;
      }

      // Use plugin custom comment template
      $this->plugin_comments_template = wp_normalize_path(SITECRAFT_ELEMENTOR_PATH . 'Widgets/Templates/comments.php');

      if (file_exists($this->plugin_comments_template)) {
        add_filter('comments_template', [$this, 'load_plugin_comments_template'], 0);

        comments_template();

        remove_filter('comments_template', [$this, 'load_plugin_comments_template'], 0);
      } else {
        // fallback to theme template
        comments_template();
      }
    } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }
}
