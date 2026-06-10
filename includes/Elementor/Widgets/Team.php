<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Team Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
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
class Team extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'team';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-team'];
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
    $this->register_team_layout_controls();
    $this->register_image_content_controls();
    $this->register_content_content_controls();
    $this->register_social_media_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_item_style_controls();
    $this->register_image_style_controls();
    $this->register_content_style_controls();
    $this->register_social_media_style_controls();
  }

  protected function register_team_layout_controls() {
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
          3 => esc_html__('Style 03', 'sitecraft'),
        ],
        'default' => 1,
      ]
    );
    $this->end_controls_section();
  }
  protected function register_image_content_controls() {
    $this->start_controls_section(
      '_sc_team_image',
      [
        'label' => esc_html__('Image', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'sc_image',
      [
        'label'   => esc_html__('Choose Image', 'sitecraft'),
        'type'    => Controls_Manager::MEDIA,
        'default' => [
          'url' => Utils::get_placeholder_image_src(),
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Image_Size::get_type(),
      [
        'name'      => 'sc_image',
        // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `sc_image_size` and `sc_image_custom_dimension`.
        'default'   => 'full',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'image_link_enable',
      [
        'label'        => esc_html__('Make Image Clickable', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
      ]
    );

    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Overlay', 'sitecraft'),
          ],
        ],
        'name'           => 'background',
        'types'          => ['classic', 'gradient'],
        'separator'      => 'before',
        'selector'       => '{{WRAPPER}} .member_image:after',
      ]
    );
    $this->end_controls_section();
  }
  protected function register_content_content_controls() {
    $this->start_controls_section(
      '_sc_team_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'sc_name',
      [
        'label'       => esc_html__('Name', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'label_block' => true,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => esc_html__('Adam Smith', 'sitecraft'),
        'placeholder' => esc_html__('Enter member name hare.', 'sitecraft'),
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
        'default' => 'h3',
      ]
    );
    $this->add_control(
      'sc_designation',
      [
        'label'       => esc_html__('Designation', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'label_block' => true,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => esc_html__('Developer', 'sitecraft'),
        'placeholder' => esc_html__('Enter member designation here.', 'sitecraft'),
        'separator'   => 'before',
      ]
    );
    $this->add_control(
      'sc_description',
      [
        'label'       => esc_html__('Description', 'sitecraft'),
        'type'        => Controls_Manager::TEXTAREA,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => esc_html__('Add team member description here. Remove the text if not necessary.', 'sitecraft'),
        'placeholder' => esc_html__('Enter member description here.', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_link',
      [
        'label'     => esc_html__('Link', 'sitecraft'),
        'type'      => Controls_Manager::URL,
        'separator' => 'before',
        'dynamic'   => [
          'active' => true,
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_social_media_content_controls() {
    $this->start_controls_section(
      '_sc_team_socials',
      [
        'label' => esc_html__('Social Media', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'show_sc_social_icons',
      [
        'label'        => esc_html__('Show Social Icons?', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
      ]
    );
    $repeater = new Repeater();
    $repeater->add_control(
      'sc_social_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'social_icon',
        'default'          => [
          'value'   => 'fab fa-facebook-f',
          'library' => 'fa-brands',
        ],
        'recommended'      => [
          'fa-brands' => [
            'android',
            'apple',
            'behance',
            'bitbucket',
            'codepen',
            'delicious',
            'deviantart',
            'digg',
            'dribbble',
            'elementor',
            'facebook',
            'flickr',
            'foursquare',
            'free-code-camp',
            'github',
            'gitlab',
            'globe',
            'houzz',
            'instagram',
            'jsfiddle',
            'linkedin',
            'medium',
            'meetup',
            'mix',
            'mixcloud',
            'odnoklassniki',
            'pinterest',
            'product-hunt',
            'reddit',
            'shopping-cart',
            'skype',
            'slideshare',
            'snapchat',
            'soundcloud',
            'spotify',
            'stack-overflow',
            'steam',
            'telegram',
            'thumb-tack',
            'tripadvisor',
            'tumblr',
            'twitch',
            'twitter',
            'viber',
            'vimeo',
            'vk',
            'weibo',
            'weixin',
            'whatsapp',
            'wordpress',
            'xing',
            'yelp',
            'youtube',
            '500px',
          ],
          'fa-solid'  => [
            'envelope',
            'link',
            'rss',
          ],
        ],
      ]
    );
    $repeater->add_control(
      'sc_social_link',
      [
        'label'   => esc_html__('Link', 'sitecraft'),
        'type'    => Controls_Manager::URL,
        'dynamic' => [
          'active' => true,
        ],
        'default' => [
          'url'         => '#',
          'is_external' => true,
        ],
      ]
    );
    $this->add_control(
      'sc_social_icons',
      [
        'label'       => esc_html__('Social Icons', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'default'     => [
          [
            'sc_social_icon' => ['value' => 'fab fa-facebook-f', 'library' => 'fa-brands'],
            'sc_social_link' => ['url' => 'https://facebook.com/'],
          ],
          [
            'sc_social_icon' => ['value' => 'fab fa-instagram', 'library' => 'fa-brands'],
            'sc_social_link' => ['url' => 'https://instagram.com/'],
          ],
          [
            'sc_social_icon' => ['value' => 'fab fa-linkedin-in', 'library' => 'fa-brands'],
            'sc_social_link' => ['url' => 'https://linkedin.com/'],
          ],
        ],
        'title_field' => '<# var migrated = "undefined" !== typeof __fa4_migrated, social_icon = ( "undefined" === typeof social_icon ) ? false : social_icon; #>{{{ elementor.helpers.getSocialNetworkNameFromIcon( sc_social_icon, social_icon, true, migrated, true ) }}}',
        'condition'   => [
          'show_sc_social_icons' => 'yes',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_item_style_controls() {
    $this->start_controls_section(
      'team_item_style',
      [
        'label'     => esc_html__('Item', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'sc_design_style' => ['2'],
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'item_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .team_member_inner',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'item_border',
        'selector' => '{{WRAPPER}} .team_member_inner',
      ]
    );
    $this->add_responsive_control(
      'item_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .team_member_inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'item_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .team_member_inner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_image_style_controls() {
    $this->start_controls_section(
      'team_image_style',
      [
        'label' => esc_html__('Image', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'width',
      [
        'label'          => esc_html__('Width', 'sitecraft'),
        'type'           => Controls_Manager::SLIDER,
        'default'        => [
          'unit' => '%',
        ],
        'tablet_default' => [
          'unit' => '%',
        ],
        'mobile_default' => [
          'unit' => '%',
        ],
        'size_units'     => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'          => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 1000,
          ],
          'vw' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'      => [
          '{{WRAPPER}} .member_image img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'max-width',
      [
        'label'          => esc_html__('Max Width', 'sitecraft'),
        'type'           => Controls_Manager::SLIDER,
        'default'        => [
          'unit' => '%',
        ],
        'tablet_default' => [
          'unit' => '%',
        ],
        'mobile_default' => [
          'unit' => '%',
        ],
        'size_units'     => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'          => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 1000,
          ],
          'vw' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'      => [
          '{{WRAPPER}} .member_image img' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'height',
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
          '{{WRAPPER}} .member_image img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'height[size]!' => '',
        ],
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'fill'    => esc_html__('Fill', 'sitecraft'),
          'cover'   => esc_html__('Cover', 'sitecraft'),
          'contain' => esc_html__('Contain', 'sitecraft'),
        ],
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .member_image img' => 'object-fit: {{VALUE}};',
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
          '{{WRAPPER}} .member_image img' => 'object-position: {{VALUE}};',
        ],
        'condition' => [
          'object-fit' => 'cover',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'image_border',
        'selector'  => '{{WRAPPER}} .member_image img',
        'separator' => 'before',
      ]
    );

    $this->add_responsive_control(
      'image_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .member_image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('image_effects');
    $this->start_controls_tab(
      'normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'opacity',
      [
        'label'     => esc_html__('Opacity', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max'  => 1,
            'min'  => 0.10,
            'step' => 0.01,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .member_image img' => 'opacity: {{SIZE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Css_Filter::get_type(),
      [
        'name'     => 'css_filters',
        'selector' => '{{WRAPPER}} .member_image img',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'opacity_hover',
      [
        'label'     => esc_html__('Opacity', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max'  => 1,
            'min'  => 0.10,
            'step' => 0.01,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}}:hover .member_image img' => 'opacity: {{SIZE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Css_Filter::get_type(),
      [
        'name'     => 'css_filters_hover',
        'selector' => '{{WRAPPER}}:hover .member_image img',
      ]
    );
    $this->add_control(
      'background_hover_transition',
      [
        'label'     => esc_html__('Transition Duration', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max'  => 3,
            'step' => 0.1,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .member_image img' => 'transition-duration: {{SIZE}}s',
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
  protected function register_content_style_controls() {
    $this->start_controls_section(
      'team_content_style',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'content_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .member_info',
      ]
    );
    $this->add_responsive_control(
      'content_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .member_info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'content_backdrop_filter',
      [
        'label'      => esc_html__('Backdrop Filter', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .member_info' => 'backdrop-filter: blur({{SIZE}}{{UNIT}})',
        ],
        'condition'  => [
          'sc_design_style' => ['3'],
        ],
      ]
    );

    // name
    $this->add_control(
      'team_name_heading',
      [
        'label'     => esc_html__('Name', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'name_typography',
        'selector' => '{{WRAPPER}} .member_info .name',
      ]
    );
    $this->add_control(
      'name_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .member_info .name' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'name_h_color',
      [
        'label'     => esc_html__('Hover Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .member_info .name a:hover' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'name_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .member_info .name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // designation
    $this->add_control(
      'team_designation_heading',
      [
        'label'     => esc_html__('Designation', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'designation_typography',
        'selector' => '{{WRAPPER}} .member_info .designation',
      ]
    );
    $this->add_control(
      'designation_color',
      [
        'label'     => esc_html__('Designation Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .member_info .designation' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'designation_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .member_info .designation' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // description
    $this->add_control(
      'team_description_heading',
      [
        'label'     => esc_html__('Description', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'description_typography',
        'selector' => '{{WRAPPER}} .member_info .desc',
      ]
    );
    $this->add_control(
      'description_color',
      [
        'label'     => esc_html__('Description Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .member_info .desc' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'description_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .member_info .desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_social_media_style_controls() {
    $this->start_controls_section(
      'team_social_style',
      [
        'label'     => esc_html__('Social Media', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['show_sc_social_icons!' => ''],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'social_background',
        'types'     => ['classic', 'gradient'],
        'selector'  => '{{WRAPPER}} .style-2 .sc_socials',
        'condition' => ['sc_design_style' => '2'],
      ]
    );
    $this->add_responsive_control(
      'social_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'after',
        'selectors'  => [
          '{{WRAPPER}} .style-2 .sc_socials' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => ['sc_design_style' => '2'],
      ]
    );

    $this->add_responsive_control(
      'social_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 1000,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'social_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 1000,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        // The `%' and `em` units are not supported as the widget implements icons differently then other icons.
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'padding: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_spacing',
      [
        'label'     => esc_html__('Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials' => 'gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_size',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'separator'  => 'before',
        'range'      => [
          'px' => [
            'min' => 6,
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social'     => 'font-size: {{SIZE}}{{UNIT}}',
          '{{WRAPPER}} .sc_team_member .sc_socials .social svg' => 'max-width: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->start_controls_tabs('social_style_tabs');
    $this->start_controls_tab(
      'social_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'social_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'hover_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials a:hover, {{WRAPPER}} .sc_socials a:focus' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'hover_icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social::before' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'hover_icon_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'icon_border_border!' => '',
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_team_member .sc_socials a:hover, {{WRAPPER}} .sc_socials a:focus' => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'icon_border',
        'selector'  => '{{WRAPPER}} .sc_team_member .sc_socials .social',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 300,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_team_member .sc_socials .social' => 'border-radius: {{SIZE}}{{UNIT}};',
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

    include dirname(__FILE__) . '/styles/team/style-' . $sc_design_style . '.php';
  }
}
