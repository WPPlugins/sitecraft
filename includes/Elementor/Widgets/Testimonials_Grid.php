<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Testimonial Grid Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Testimonials_Grid extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'testimonials-grid';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-testimonials-grid'];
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
    $this->register_testimonial_layout_controls();
    $this->register_content_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_item_style_controls();
    $this->register_image_style_controls();
    $this->register_rating_style_controls();
    $this->register_name_style_controls();
    $this->register_designation_style_controls();
    $this->register_text_style_controls();
  }

  protected function register_testimonial_layout_controls() {
    $this->start_controls_section(
      '_sc_testimonial_style_type',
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
          '{{WRAPPER}} .sc_testimonials_grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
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
          '{{WRAPPER}} .sc_testimonials_grid' => 'column-gap: {{SIZE}}{{UNIT}}',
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
          '{{WRAPPER}} .sc_testimonials_grid' => 'row-gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_content_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );

    $repeater = new Repeater();
    $repeater->add_control(
      'rating_scale',
      [
        'label'   => esc_html__('Rating Scale', 'sitecraft'),
        'type'    => Controls_Manager::SLIDER,
        'range'   => [
          'px' => [
            'min' => 1,
            'max' => 10,
          ],
        ],
        'default' => [
          'size' => 5,
        ],
      ]
    );
    $repeater->add_control(
      'rating_value',
      [
        'label'   => esc_html__('Rating', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'min'     => 0,
        'step'    => 0.5,
        'dynamic' => [
          'active' => true,
        ],
        'default' => 4.5,
      ]
    );
    $repeater->add_control(
      'rating_icon',
      [
        'label'                  => esc_html__('Rating Icon', 'sitecraft'),
        'type'                   => Controls_Manager::ICONS,
        'fa4compatibility'       => 'icon',
        'skin'                   => 'inline',
        'label_block'            => false,
        'default'                => [
          'value'   => 'fas fa-star',
          'library' => 'fas',
        ],
        'separator'              => 'after',
        'exclude_inline_options' => ['none'],
      ]
    );

    $repeater->add_control(
      'sc_reviewer_image',
      [
        'label'   => esc_html__('Image', 'sitecraft'),
        'type'    => Controls_Manager::MEDIA,
        'default' => [
          'url' => Utils::get_placeholder_image_src(),
        ],
      ]
    );
    $repeater->add_control(
      'sc_name',
      [
        'label'       => esc_html__('Name', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'label_block' => true,
        'default'     => esc_html__('Adam Smith', 'sitecraft'),
        'placeholder' => esc_html__('Enter reviewer name here.', 'sitecraft'),
      ]
    );
    $repeater->add_control(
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
        'placeholder' => esc_html__('Enter reviewer designation here.', 'sitecraft'),
      ]
    );
    $repeater->add_control(
      'sc_review',
      [
        'label'       => esc_html__('Review Text', 'sitecraft'),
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
      'sc_testimonial_list',
      [
        'label'       => esc_html__('Testimonial List', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'default'     => [
          [
            'sc_name'        => esc_html__('Sarah Johnson', 'sitecraft'),
            'sc_designation' => esc_html__('Marketing Manager, Bright Solutions', 'sitecraft'),
            'sc_review'      => esc_html__('"Working with this team was an amazing experience. The design quality, attention to detail, and fast delivery exceeded my expectations. Highly recommended for anyone looking for a professional and modern website."', 'sitecraft'),
          ],
          [
            'sc_name'        => esc_html__('Michael Carter', 'sitecraft'),
            'sc_designation' => esc_html__('CEO, Carter Tech Agency', 'sitecraft'),
            'sc_review'      => esc_html__('"The service was outstanding from start to finish. Communication was clear, and the final result was exactly what we needed. The website looks premium, loads fast, and performs perfectly."', 'sitecraft'),
          ],
          [
            'sc_name'        => esc_html__('Ayesha Rahman', 'sitecraft'),
            'sc_designation' => esc_html__('Founder, Rahman Creative Studio', 'sitecraft'),
            'sc_review'      => esc_html__('"I’m truly impressed with the creativity and professionalism. They understood my requirements and delivered a beautiful, user-friendly design. I will definitely work with them again for future projects."', 'sitecraft'),
          ],
        ],
        'title_field' => '{{{ sc_name }}}',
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
      'show_reviewer_image',
      [
        'label'        => esc_html__('Show Reviewer Image', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'separator'    => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Image_Size::get_type(),
      [
        'name'      => 'sc_image',
        // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `sc_image_size` and `sc_image_custom_dimension`.
        'default'   => 'full',
        'condition' => [
          'show_reviewer_image' => 'yes',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_item_style_controls() {
    $this->start_controls_section(
      'testimonial_item_style',
      [
        'label' => esc_html__('Item', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'item_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc_testimonial_item',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'item_border',
        'selector' => '{{WRAPPER}} .sc_testimonial_item',
      ]
    );
    $this->add_responsive_control(
      'item_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_testimonial_item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'item_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .sc_testimonial_item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
          '{{WRAPPER}} .sc_testimonial_item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_name_style_controls() {
    $this->start_controls_section(
      'team_name_style',
      [
        'label' => esc_html__('Name', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'name_typography',
        'selector' => '{{WRAPPER}} .name',
      ]
    );
    $this->add_control(
      'name_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .name' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'name_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'name_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_designation_style_controls() {
    $this->start_controls_section(
      'team_designation_style',
      [
        'label' => esc_html__('Designation', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'designation_typography',
        'selector' => '{{WRAPPER}} .designation',
      ]
    );
    $this->add_control(
      'designation_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .designation' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'designation_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .designation' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'designation_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .designation' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_text_style_controls() {
    $this->start_controls_section(
      'review_text_designation_style',
      [
        'label' => esc_html__('Review Text', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'review_text_typography',
        'selector' => '{{WRAPPER}} .reviewer_text',
      ]
    );
    $this->add_control(
      'review_text_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .reviewer_text' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'review_text_border',
        'selector'  => '{{WRAPPER}} .reviewer_text',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'review_text_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'separator'  => 'before',
        'selectors'  => [
          '{{WRAPPER}} .reviewer_text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'review_text_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .reviewer_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_image_style_controls() {
    $this->start_controls_section(
      'testimonial_image_style',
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
          '{{WRAPPER}} .reviewer_image img' => 'width: {{SIZE}}{{UNIT}};',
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
          '{{WRAPPER}} .reviewer_image img' => 'max-width: {{SIZE}}{{UNIT}};',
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
          '{{WRAPPER}} .reviewer_image img' => 'height: {{SIZE}}{{UNIT}};',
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
          '{{WRAPPER}} .reviewer_image img' => 'object-fit: {{VALUE}};',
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
          '{{WRAPPER}} .reviewer_image img' => 'object-position: {{VALUE}};',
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
        'selector'  => '{{WRAPPER}} .reviewer_image img',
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
          '{{WRAPPER}} .reviewer_image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_rating_style_controls() {
    $this->start_controls_section(
      'testimonial_rating_style',
      [
        'label' => esc_html__('Rating', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'rating_size',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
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
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-rating-wrapper'     => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-rating-wrapper svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'rating_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-rating-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'rating_un_color',
      [
        'label'     => esc_html__('Unmarked Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .r-icon-unmarked' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'rating_ma_color',
      [
        'label'     => esc_html__('Marked Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .r-icon-marked' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'rating_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-rating-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function get_rating_scale(array $item): int {
    return intval($item['rating_scale']['size']);
  }
  protected function get_rating_value(array $item): float {

    $initial_value = $this->get_rating_scale($item);
    $rating_value  = $item['rating_value'];

    if ($rating_value === '' || $rating_value === null) {
      $rating_value = $initial_value;
    }

    return round(floatval($rating_value), 2);
  }

  protected function get_icon_marked_width(int $icon_index, array $item): string {

    $rating_value = $this->get_rating_value($item);

    $width = '0%';

    if ($rating_value >= $icon_index) {
      $width = '100%';
    } elseif (intval(ceil($rating_value)) === $icon_index) {
      $width = ($rating_value - ($icon_index - 1)) * 100 . '%';
    }

    return $width;
  }

  protected function get_icon_markup(array $item): string {

    $icon         = $item['rating_icon'];
    $rating_scale = $this->get_rating_scale($item);

    ob_start();

    for ($index = 1; $index <= $rating_scale; $index++) {

      $this->add_render_attribute('icon_marked_' . $item['_id'] . '_' . $index, [
        'class' => 'r-icon-wrapper r-icon-marked',
      ]);

      $icon_marked_width = $this->get_icon_marked_width($index, $item);

      if ('100%' !== $icon_marked_width) {
        $this->add_render_attribute('icon_marked_' . $item['_id'] . '_' . $index, [
          'style' => '--r-rating-icon-marked-width: ' . $icon_marked_width . ';',
        ]);
      }
?>
      <div class="r-icon">
        <div <?php $this->print_render_attribute_string('icon_marked_' . $item['_id'] . '_' . $index); ?>>
          <?php echo wp_kses_post(Icons_Manager::try_get_icon_html($icon, ['aria-hidden' => 'true'])); ?>
        </div>

        <div class="r-icon-wrapper r-icon-unmarked">
          <?php echo wp_kses_post(Icons_Manager::try_get_icon_html($icon, ['aria-hidden' => 'true'])); ?>
        </div>
      </div>
<?php
    }

    return ob_get_clean();
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $sc_design_style = (!empty($settings['sc_design_style']) && $settings['sc_design_style'] > 0) ? $settings['sc_design_style'] : 1;

    include dirname(__FILE__) . '/styles/testimonial-grid/style-' . $sc_design_style . '.php';
  }
}
