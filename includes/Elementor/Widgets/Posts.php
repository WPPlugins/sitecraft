<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Posts Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;
use SiteCraft\Elementor\Traits\SC_Post_Query_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Posts extends Widget_Base {

  use SiteCraft_Widget_Trait;
  use SC_Post_Query_Trait;

  /**
   * @var \WP_Query
   */
  protected $query = null;

  // Get widget key
  public function get_widget_key() {
    return 'posts';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-archive'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-post-grid'];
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
    $this->register_layout_content_controls();
    $this->register_query_controls();
    $this->register_settings_controls();
    $this->register_pagination_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_layout_style_controls();
    $this->register_thumb_style_controls();
    $this->register_content_style_controls();
    $this->register_author_avatar_style_controls();
    $this->register_taxonomy_style_controls();
    $this->register_meta_style_controls();
    $this->register_title_style_controls();
    $this->register_excerpt_style_controls();
    $this->register_button_style_controls();
    $this->register_pagination_style_controls();
  }

  protected function register_layout_content_controls() {
    $this->start_controls_section(
      'section_post_layout',
      [
        'label' => esc_html__('Layout Type', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'sc_design_style',
      [
        'label'   => esc_html__('Select Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '1',
        'options' => [
          '1' => esc_html__('One', 'sitecraft'),
          '2' => esc_html__('Two', 'sitecraft'),
          '3' => esc_html__('Three', 'sitecraft'),
          '4' => esc_html__('Four', 'sitecraft'),
          '5' => esc_html__('Five', 'sitecraft'),
          '6' => esc_html__('Six', 'sitecraft'),
        ],
      ]
    );
    $this->add_responsive_control(
      'columns',
      [
        'label'          => esc_html__('Columns', 'sitecraft'),
        'type'           => Controls_Manager::SELECT,
        'render_type'    => 'template',
        'default'        => '3',
        'tablet_default' => '2',
        'mobile_default' => '1',
        'options'        => [
          '1'  => '1',
          '2'  => '2',
          '3'  => '3',
          '4'  => '4',
          '5'  => '5',
          '6'  => '6',
          '7'  => '7',
          '8'  => '8',
          '9'  => '9',
          '10' => '10',
          '11' => '11',
          '12' => '12',
        ],
        'separator'      => 'before',
        'selectors'      => [
          '{{WRAPPER}} .sc-posts' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
        ],
      ]
    );
    $this->add_responsive_control(
      'column_gap',
      [
        'label'      => esc_html__('Columns Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'default'    => [
          'size' => 30,
        ],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-posts' => 'column-gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'row_gap',
      [
        'label'      => esc_html__('Rows Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'default'    => [
          'size' => 30,
        ],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-posts' => 'row-gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_control(
      'posts_per_page',
      [
        'label'   => esc_html__('Posts Per Page', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'default' => 6,
      ]
    );
    $this->end_controls_section();
  }

  protected function register_settings_controls() {
    $this->start_controls_section(
      'section_post_settings',
      [
        'label' => esc_html__('Settings', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_group_control(
      Group_Control_Image_Size::get_type(),
      [
        'name'         => 'thumbnail',
        'exclude'      => ['custom'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'default'      => 'large',
        'prefix_class' => 'elementor-post--thumbnail-size-',
      ]
    );
    $this->add_control(
      'show_title',
      [
        'label'     => esc_html__('Show Title', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'default'   => 'yes',
        'label_off' => esc_html__('Off', 'sitecraft'),
        'label_on'  => esc_html__('On', 'sitecraft'),
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'title_length',
      [
        'label'     => esc_html__('Title Length', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 5,
        'max'       => 100,
        'condition' => [
          'show_title' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'title_tag',
      [
        'label'     => esc_html__('Title HTML Tag', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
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
        'default'   => 'h3',
        'condition' => [
          'show_title' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'show_highlighted_title',
      [
        'label'     => esc_html__('Highlighted Title', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
      ]
    );
    $this->add_control(
      'highlight_title_length',
      [
        'label'     => esc_html__('Title Length', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 1,
        'max'       => 100,
        'condition' => [
          'show_highlighted_title' => 'yes',
        ],
      ]
    );

    $this->add_control(
      'show_excerpt',
      [
        'label'     => esc_html__('Show Excerpt', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'excerpt_length',
      [
        'label'     => esc_html__('Excerpt Length', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 5,
        'max'       => 100,
        'default'   => 30,
        'condition' => [
          'show_excerpt' => 'yes',
        ],
      ]
    );

    $this->add_control(
      'post_option_0',
      [
        'label'     => esc_html__('Author Avatar', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
        'condition' => ['sc_design_style' => ['4']]
      ]
    );
    $this->add_control(
      'show_author_avatar',
      [
        'label'     => esc_html__('Show Author Avatar', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'condition' => ['sc_design_style' => ['4']]
      ]
    );
    $this->add_control(
      'author_label',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'default'   => esc_html__('Written by', 'sitecraft'),
        'condition' => ['sc_design_style' => ['4'], 'show_author_avatar' => 'yes'],
      ]
    );

    $this->add_control(
      'post_option_1',
      [
        'label'     => esc_html__('Meta Options', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'show_author',
      [
        'label'     => esc_html__('Show Author', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
        'condition' => ['sc_design_style!' => ['4']]
      ]
    );
    $this->add_control(
      'show_date',
      [
        'label'     => esc_html__('Show Date', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
      ]
    );
    $this->add_control(
      'show_comment',
      [
        'label'     => esc_html__('Show Comment', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
      ]
    );

    $this->add_control(
      'post_option_2',
      [
        'label'     => esc_html__('Taxonomies', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'show_taxonomy',
      [
        'label'     => esc_html__('Show Taxonomy', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
      ]
    );
    $this->add_control(
      'post_taxonomy',
      [
        'label'       => esc_html__('Taxonomy', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'label_block' => true,
        'default'     => 'category',
        'options'     => $this->get_taxonomies(),
        'condition'   => [
          'show_taxonomy' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'taxonomy_limit',
      [
        'label'     => esc_html__('Taxonomy Limit', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 1,
        'max'       => 20,
        'step'      => 1,
        'default'   => 3,
        'condition' => [
          'show_taxonomy' => 'yes',
        ],
      ]
    );

    $this->add_control(
      'post_thumb_icon',
      [
        'label'            => esc_html__('Default Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
        'condition'        => [
          'sc_design_style' => '6',
        ],
      ]
    );
    $this->add_control(
      'video_selected_icon',
      [
        'label'            => esc_html__('Video Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
        'condition'        => [
          'sc_design_style' => '6',
        ],
      ]
    );
    $this->add_control(
      'post_audio_icon',
      [
        'label'            => esc_html__('Audio Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
        'condition'        => [
          'sc_design_style' => '6',
        ],
      ]
    );
    $this->add_control(
      'post_gallery_icon',
      [
        'label'            => esc_html__('Gallery Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'icon',
        'skin'             => 'inline',
        'label_block'      => false,
        'condition'        => [
          'sc_design_style' => '6',
        ],
      ]
    );

    // button
    $this->add_control(
      'show_read_more',
      [
        'label'     => esc_html__('Show Button', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'read_more_text',
      [
        'label'     => esc_html__('Button Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'dynamic'   => [
          'active' => true,
        ],
        'default'   => esc_html__('Read More', 'sitecraft'),
        'condition' => ['show_read_more' => 'yes'],
      ]
    );
    $this->add_control(
      'selected_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'skin'             => 'inline',
        'label_block'      => false,
        'condition'        => ['show_read_more' => 'yes'],
      ]
    );
    $this->add_control(
      'icon_align',
      [
        'label'     => esc_html__('Icon Position', 'sitecraft'),
        'type'    => Controls_Manager::CHOOSE,
        'options' => [
          'left' => [
            'title' => esc_html__('Before', 'sitecraft'),
            'icon'  => 'eicon-h-align-left',
          ],
          'right' => [
            'title' => esc_html__('After', 'sitecraft'),
            'icon'  => 'eicon-h-align-right',
          ],
        ],
        'default' => 'right',
        'toggle'  => false,
        'condition' => ['show_read_more' => 'yes', 'selected_icon[value]!' => ""],
      ]
    );
    $this->add_control(
      'icon_indend',
      [
        'label'     => esc_html__('Icon Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max' => 50,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_button' => 'gap: {{SIZE}}{{UNIT}};',
        ],
        'condition' => ['show_read_more' => 'yes', 'selected_icon[value]!' => ""],
      ]
    );
    $this->end_controls_section();
  }

  public function register_pagination_controls() {
    $this->start_controls_section(
      'section_pagination',
      [
        'label' => esc_html__('Pagination', 'sitecraft'),
      ]
    );
    $this->add_control(
      'pagination_type',
      [
        'label'   => esc_html__('Pagination', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '',
        'options' => [
          ''                      => esc_html__('None', 'sitecraft'),
          'numbers'               => esc_html__('Numbers', 'sitecraft'),
          'numbers_and_prev_next' => esc_html__('Numbers', 'sitecraft') . ' + ' . esc_html__('Previous/Next', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'pagination_list',
      [
        'label'     => esc_html__('Style', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => '1',
        'options'   => [
          '1' => esc_html__('One', 'sitecraft'),
          '2' => esc_html__('Two', 'sitecraft'),
        ],
        'condition' => [
          'pagination_type' => ['numbers_and_prev_next', 'numbers'],
        ],
      ]
    );
    $this->add_control(
      'pagination_page_limit',
      [
        'label'     => esc_html__('Page Limit', 'sitecraft'),
        'default'   => '5',
        'condition' => [
          'pagination_type!' => '',
        ],
      ]
    );
    $this->add_control(
      'pagination_numbers_shorten',
      [
        'label'     => esc_html__('Shorten', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'condition' => [
          'pagination_type!' => '',
        ],
      ]
    );
    $this->add_control(
      'navigation_previous_label',
      [
        'label'     => esc_html__('Previous Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'dynamic'   => [
          'active' => true,
        ],
        'default'   => esc_html__('Previous', 'sitecraft'),
        'condition'        => ['pagination_type' => ['numbers_and_prev_next']],
      ]
    );
    $this->add_control(
      'navigation_previous_icon',
      [
        'label'            => esc_html__('Previous Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'skin'             => 'inline',
        'label_block'      => false,
        'default' => [
          'value' => 'fas fa-angle-double-left',
          'library' => 'fa-solid',
        ],
        'recommended'      => [
          'fa-regular' => [
            'arrow-alt-circle-left',
            'caret-square-left',
          ],
          'fa-solid'   => [
            'angle-double-left',
            'angle-left',
            'arrow-alt-circle-left',
            'arrow-circle-left',
            'arrow-left',
            'caret-left',
            'caret-square-left',
            'chevron-circle-left',
            'chevron-left',
            'long-arrow-alt-left',
          ],
        ],
        'condition'        => [
          'pagination_type' => ['numbers_and_prev_next'],
        ],
      ]
    );
    $this->add_control(
      'navigation_next_label',
      [
        'label'     => esc_html__('Next Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'dynamic'   => [
          'active' => true,
        ],
        'default'   => esc_html__('Next', 'sitecraft'),
        'condition'        => ['pagination_type' => ['numbers_and_prev_next']],
      ]
    );
    $this->add_control(
      'navigation_next_icon',
      [
        'label'            => esc_html__('Next Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'skin'             => 'inline',
        'label_block'      => false,
        'default' => [
          'value' => 'fas fa-angle-double-right',
          'library' => 'fa-solid',
        ],
        'recommended'      => [
          'fa-regular' => [
            'arrow-alt-circle-right',
            'caret-square-right',
          ],
          'fa-solid'   => [
            'angle-double-right',
            'angle-right',
            'arrow-alt-circle-right',
            'arrow-circle-right',
            'arrow-right',
            'caret-right',
            'caret-square-right',
            'chevron-circle-right',
            'chevron-right',
            'long-arrow-alt-right',
          ],
        ],
        'condition'        => [
          'pagination_type' => ['numbers_and_prev_next'],
        ],
      ]
    );
    $this->add_control(
      'pagination_align',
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
        'selectors' => [
          '{{WRAPPER}} .post-pagination' => 'justify-content: {{VALUE}};',
          '{{WRAPPER}} .sc-load-more'    => 'justify-content: {{VALUE}};',
        ],
        'condition' => [
          'pagination_type!' => '',
        ],
      ]
    );
    $this->add_responsive_control(
      'pagination_spacing_top',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'default'    => [
          'size' => 70,
        ],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .post-pagination' => 'margin-top: {{SIZE}}{{UNIT}}',
          '{{WRAPPER}} .sc-load-more'    => 'margin-top: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'pagination_type!' => '',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_layout_style_controls() {
    $this->start_controls_section(
      'section_design_layout',
      [
        'label' => esc_html__('Layout', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'post_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-post',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'post_border',
        'selector' => '{{WRAPPER}} .sc-post',
      ]
    );
    $this->add_responsive_control(
      'post_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'post_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .sc-post' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    //hover effect
    $this->add_control(
      'el_hover_effects',
      [
        'label'        => esc_html__('Hover Effect', 'sitecraft'),
        'description'  => esc_html__('This effect will work only on image tags.', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'default'      => 'effect-zoom-in',
        'options'      => [
          ''                => esc_html__('None', 'sitecraft'),
          'effect-zoom-in'  => esc_html__('Zoom In', 'sitecraft'),
          'effect-zoom-out' => esc_html__('Zoom Out', 'sitecraft'),
          'left-move'       => esc_html__('Left Move', 'sitecraft'),
          'right-move'      => esc_html__('Right Move', 'sitecraft'),
        ],
        'prefix_class' => 'sc-image-',
      ]
    );
    $this->add_control(
      'alignment',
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
        'default' => 'start',
        'selectors' => [
          '{{WRAPPER}} .sc-post'      => 'text-align: {{VALUE}};',
          '{{WRAPPER}} .content' => 'align-items: {{VALUE}};',
          '{{WRAPPER}} .sc-taxonomy' => 'justify-content: {{VALUE}};',
          '{{WRAPPER}} .sc-meta' => 'justify-content: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_thumb_style_controls() {
    $this->start_controls_section(
      'section_style_post_image',
      [
        'label' => esc_html__('Thumbnail', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'thumb_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'      => [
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
        'selectors'  => [
          '{{WRAPPER}} .thumb img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'thumb_max-width',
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
          '{{WRAPPER}} .thumb img' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'thumb_height',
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
          '{{WRAPPER}} .thumb img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'thumb_height[size]!' => '',
        ],
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'fill'    => esc_html__('Fill', 'sitecraft'),
          'cover'   => esc_html__('Cover', 'sitecraft'),
          'contain' => esc_html__('Contain', 'sitecraft'),
        ],
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .thumb img' => 'object-fit: {{VALUE}};',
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
          '{{WRAPPER}} .thumb img' => 'object-position: {{VALUE}};',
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
        'selector'  => '{{WRAPPER}} .thumb img',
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
          '{{WRAPPER}} .thumb img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'post_thumb_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .thumb' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_content_style_controls() {
    $this->start_controls_section(
      'section_style_post_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'content_background',
        'types'     => ['classic', 'gradient'],
        'exclude'   => ['image'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector'  => '{{WRAPPER}} .content',
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'post_content_border',
        'selector' => '{{WRAPPER}} .content',
      ]
    );
    $this->add_responsive_control(
      'post_content_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'post_content_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'post_content_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_author_avatar_style_controls() {
    $this->start_controls_section(
      'section_style_post_author',
      [
        'label'     => esc_html__('Author', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['sc_design_style' => ['4'], 'show_author_avatar' => 'yes'],
      ]
    );
    $this->add_responsive_control(
      'author_avatar_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'      => [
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
        'selectors'  => [
          '{{WRAPPER}} .author-img img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_avatar_height',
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
          '{{WRAPPER}} .author-img img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_avatar_object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'author_avatar_height[size]!' => '',
        ],
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'fill'    => esc_html__('Fill', 'sitecraft'),
          'cover'   => esc_html__('Cover', 'sitecraft'),
          'contain' => esc_html__('Contain', 'sitecraft'),
        ],
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .author-img img' => 'object-fit: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_avatar_object-position',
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
        'default'   => 'center top',
        'selectors' => [
          '{{WRAPPER}} .author-img img' => 'object-position: {{VALUE}};',
        ],
        'condition' => [
          'author_avatar_object-fit' => 'cover',
        ],
      ]
    );
    $this->add_control(
      'hr_1',
      [
        'type' => Controls_Manager::DIVIDER,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'author_typography',
        'label'    => esc_html__('Label Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .author-bio span',
      ]
    );
    $this->add_control(
      'author_color',
      [
        'label'     => esc_html__('Label Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .author-bio span' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'hr_2',
      [
        'type' => Controls_Manager::DIVIDER,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'author_name_typography',
        'label'    => esc_html__('Name Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .author-bio a',

      ]
    );
    $this->add_control(
      'author_name_color',
      [
        'label'     => esc_html__('Name Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .author-bio a' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'author_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .author' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_taxonomy_style_controls() {
    $this->start_controls_section(
      'section_style_post_taxonomy',
      [
        'label'     => esc_html__('Taxonomy', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'show_taxonomy' => 'yes',
        ],
      ]
    );
    $this->add_responsive_control(
      'taxonomy_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-taxonomy' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'taxonomy_typography',
        'selector' => '{{WRAPPER}} .sc-taxonomy a',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'taxonomy_border',
        'selector' => '{{WRAPPER}} .sc-taxonomy a',
      ]
    );
    $this->add_responsive_control(
      'taxonomy_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-taxonomy a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->start_controls_tabs('taxonomy_style_tabs');
    $this->start_controls_tab(
      'taxonomy_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'taxonomy_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-taxonomy a' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'taxonomy_bg',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-taxonomy a',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'taxonomy_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'taxonomy_h_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-taxonomy a:hover' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'taxonomy_h_bg',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-taxonomy a:hover',
      ]
    );
    $this->add_control(
      'taxonomy_h_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => ['taxonomy_border_border!' => '', 'taxonomy_border_border!' => 'none'],
        'selectors' => [
          '{{WRAPPER}} .sc-taxonomy a:hover' => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'taxonomy_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .sc-taxonomy a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'taxonomy_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-taxonomy' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_meta_style_controls() {
    $this->start_controls_section(
      'section_style_post_meta',
      [
        'label' => esc_html__('Meta', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'meta_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'meta_typography',
        'selector' => '{{WRAPPER}} .sc-meta a, {{WRAPPER}} .sc-meta span',
      ]
    );
    $this->start_controls_tabs('meta_style_tabs');
    $this->start_controls_tab(
      'meta_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'meta_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta a, {{WRAPPER}} .sc-meta span' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'meta_bg',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-meta a, {{WRAPPER}} .sc-meta span',
      ]
    );
    $this->end_controls_tab();
    $this->start_controls_tab(
      'meta_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'meta_h_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-meta a:hover' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'meta_h_bg',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-meta a:hover',
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'meta_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .sc-meta a, {{WRAPPER}} .sc-meta span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'meta_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-meta' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_title_style_controls() {
    $this->start_controls_section(
      'section_style_post_title',
      [
        'label'     => esc_html__('Title', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'show_title' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'title_typography',
        'label'    => esc_html__('Title Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .title, {{WRAPPER}} .title a',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'highlighted_title_typography',
        'label'    => esc_html__('Highlight Title', 'sitecraft'),
        'selector' => '{{WRAPPER}} .title span.highlight',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'title_border',
        'selector' => '{{WRAPPER}} .title',
      ]
    );
    $this->start_controls_tabs('tabs_title_style');
    $this->start_controls_tab(
      'tab_title_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Title Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .title, {{WRAPPER}} .title a' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'highlighted_title_color',
      [
        'label'     => esc_html__('Highlighted Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .title span.highlight' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->start_controls_tab(
      'tab_tile_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'title_color_hover',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .title:hover, {{WRAPPER}} .title a:hover, {{WRAPPER}} .title span.highlight:hover' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'title_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'title_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_excerpt_style_controls() {
    $this->start_controls_section(
      'section_style_post_excerpt',
      [
        'label'     => esc_html__('Excerpt', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'show_excerpt' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'excerpt_typography',
        'selector' => '{{WRAPPER}} .desc, {{WRAPPER}} .desc p',
      ]
    );
    $this->add_control(
      'excerpt_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desc, {{WRAPPER}} .desc p' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'excerpt_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .desc' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_button_style_controls() {
    $this->start_controls_section(
      'style_post_read_more',
      [
        'label'     => esc_html__('Read More', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'show_read_more' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'read_more_typography',
        'selector' => '{{WRAPPER}} .sc_button',
      ]
    );
    $this->add_responsive_control(
      'read_more_icon_size',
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
          '{{WRAPPER}} .sc_button i'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_button svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->start_controls_tabs('tabs_read_more_style');
    $this->start_controls_tab(
      'tab_read_more_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'read_more_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc_button'         => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_button svg'     => 'fill: {{VALUE}};',
          '{{WRAPPER}} .sc_button::before' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'read_more_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc_button',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_read-more_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'read_more_text_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_button:hover'        => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_button:hover svg'    => 'fill: {{VALUE}};',
          '{{WRAPPER}} .sc_button:hover:before' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'read_more_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc_button:hover',
      ]
    );
    $this->add_control(
      'read_more_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_button:hover' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'read_more_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'read_more_border',
        'selector'  => '{{WRAPPER}} .sc_button',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'read_more_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'read_more_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'read_more_shadow',
        'selector' => '{{WRAPPER}} .sc_button',
      ]
    );
    $this->add_control(
      'read_more_line',
      [
        'label'     => esc_html__('Animated Border', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => '',
        'options'   => [
          ''  => esc_html__('Show', 'sitecraft'),
          '0' => esc_html__('Hide', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_button:after' => 'height: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'read_more_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_button' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_pagination_style_controls() {
    $this->start_controls_section(
      'section_pagination_style',
      [
        'label'     => esc_html__('Pagination', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'pagination_type' => 'numbers_and_prev_next',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'pagination_typography',
        'selector' => '{{WRAPPER}} .post-pagination .page-numbers',
      ]
    );
    $this->start_controls_tabs('pagination_colors');
    $this->start_controls_tab(
      'pagination_color_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'pagination_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .post-pagination .page-numbers:not(.prev, .next, .dots)' => 'background-color: {{VALUE}};',
        ],
        'condition' => [
          'pagination_list' => '2',
        ],
      ]
    );
    $this->add_control(
      'pagination_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .post-pagination .page-numbers' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'pagination_color_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'pagination_hover_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .post-pagination .page-numbers.current, {{WRAPPER}} .post-pagination .page-numbers:not(.prev, .next, .dots):hover' => 'background-color: {{VALUE}};',
        ],
        'condition' => [
          'pagination_list' => '2',
        ],
      ]
    );
    $this->add_control(
      'pagination_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .post-pagination .page-numbers:not(.dots):hover, {{WRAPPER}} .post-pagination .page-numbers.current' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_responsive_control(
      'pagination_spacing',
      [
        'label'      => esc_html__('Space Between', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .post-pagination' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  public function get_current_page() {
    if ('' === $this->get_settings_for_display('pagination_type')) {
      return 1;
    }

    return max(1, get_query_var('paged'), get_query_var('page'));
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $query = $this->get_query();

    if (!$query->found_posts) {
      return;
    }

    $sc_design_style = (!empty($settings['sc_design_style']) && $settings['sc_design_style'] > 0) ? $settings['sc_design_style'] : 1;

    include dirname(__FILE__) . '/styles/posts/style-' . $sc_design_style . '.php';
  }

  public static function sc_wrap_first_n_words($text, $n, $class = 'highlight') {

    $text = trim(wp_strip_all_tags($text));

    if ($n <= 0 || $text === '') {
      return $text;
    }

    // Split safely (handles multiple spaces, tabs, newlines)
    $words = preg_split('/\s+/', $text);

    if (count($words) <= $n) {
      return '<span class="' . esc_attr($class) . '">' . esc_html($text) . '</span>';
    }

    $first     = array_slice($words, 0, $n);
    $remaining = array_slice($words, $n);

    return sprintf(
      '<span class="%s">%s</span> %s',
      esc_attr($class),
      esc_html(implode(' ', $first)),
      esc_html(implode(' ', $remaining))
    );
  }

  // pagination
  protected function render_pagination() {
    $settings = $this->get_settings_for_display();

    // Early exit
    if (empty($settings['pagination_type'])) {
      return;
    }

    $page_limit = $this->get_query()->max_num_pages;

    // Apply limit (except load more)
    if (! empty($settings['pagination_page_limit'])) {
      $page_limit = min((int) $settings['pagination_page_limit'], $page_limit);
    }

    // Nothing to show
    if ($page_limit < 2) {
      return;
    }

    if ('numbers_and_prev_next' === $settings['pagination_type'] || 'numbers' === $settings['pagination_type']) {

      $paginate_args = [
        'current'            => $this->get_current_page(),
        'total'              => $page_limit,
        'prev_next'          => ('numbers' == $settings['pagination_type']) ? false : true,
        'show_all'           => ($settings['pagination_numbers_shorten'] ?? '') !== 'yes',
        'type'               => 'array',
        'before_page_number' => '<span class="elementor-screen-only">' . esc_html__('Page', 'sitecraft') . '</span>',
      ];

      $prev_label = $settings['navigation_previous_label'] ?? '';
      $next_label = $settings['navigation_next_label'] ?? '';

      $prev_icon = '';
      $next_icon = '';

      // Previous icon
      if (! empty($settings['navigation_previous_icon']['value'])) {
        $prev_icon = Icons_Manager::try_get_icon_html(
          $settings['navigation_previous_icon'],
          ['aria-hidden' => 'true']
        );
      }

      // Next icon
      if (! empty($settings['navigation_next_icon']['value'])) {
        $next_icon = Icons_Manager::try_get_icon_html(
          $settings['navigation_next_icon'],
          ['aria-hidden' => 'true']
        );
      }

      // previous
      $paginate_args['prev_text'] = sprintf(
        '%s<span class="text">%s</span>',
        $prev_icon,
        esc_html($prev_label)
      );

      // nex
      $paginate_args['next_text'] = sprintf(
        '<span class="text">%s</span>%s',
        esc_html($next_label),
        $next_icon
      );

      // Wrapper classes
      $this->add_render_attribute('pagination', 'class', [
        'post-pagination',
        'style-' . ($settings['pagination_list'] ?? 'default'),
      ]);

      $links = paginate_links($paginate_args); ?>
      <nav <?php $this->print_render_attribute_string('pagination'); ?>
        aria-label="<?php esc_attr_e('Pagination', 'sitecraft'); ?>">

        <?php if (is_array($links)) :
          foreach ($links as $link) :
            echo wp_kses_post($link);
          endforeach;
        endif; ?>

      </nav>
<?php }
  }
}
