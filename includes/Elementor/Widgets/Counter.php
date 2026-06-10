<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Counter Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Counter extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'counter';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-counter'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'sc-counter'];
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
    $this->register_counter_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_number_style_controls();
    $this->register_suffix_prefix_style_controls();
    $this->register_title_style_controls();
  }

  protected function register_counter_content_controls() {
    $this->start_controls_section(
      'section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'starting_number',
      [
        'label'   => esc_html__('Starting Number', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'default' => 0,
        'dynamic' => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'ending_number',
      [
        'label'   => esc_html__('Ending Number', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'default' => 100,
        'dynamic' => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'prefix',
      [
        'label'       => esc_html__('Number Prefix', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => '',
        'placeholder' => 1,
      ]
    );
    $this->add_control(
      'suffix',
      [
        'label'       => esc_html__('Number Suffix', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => '',
        'placeholder' => esc_html__('Plus', 'sitecraft'),
      ]
    );
    $this->add_control(
      'duration',
      [
        'label'   => esc_html__('Animation Duration', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'default' => 2000,
        'min'     => 100,
        'step'    => 100,
      ]
    );
    $this->add_control(
      'thousand_separator',
      [
        'label'     => esc_html__('Thousand Separator', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'default'   => 'yes',
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
      ]
    );
    $this->add_control(
      'thousand_separator_char',
      [
        'label'     => esc_html__('Separator', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'thousand_separator' => 'yes',
        ],
        'options'   => [
          ''  => 'Default',
          '.' => 'Dot',
          ' ' => 'Space',
          '_' => 'Underline',
          "'" => 'Apostrophe',
        ],
      ]
    );
    $this->add_control(
      'title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXTAREA,
        'rows'        => 3,
        'separator'   => 'before',
        'label_block' => true,
        'dynamic'     => [
          'active' => true,
        ],
        'default'     => esc_html__('Cool Number', 'sitecraft'),
        'placeholder' => esc_html__('Cool Number', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'direction',
      [
        'label'        => esc_html__('Direction', 'sitecraft'),
        'type'         => Controls_Manager::CHOOSE,
        'options'      => [
          'row'    => [
            'title' => esc_html__('Row', 'sitecraft'),
            'icon'  => 'eicon-arrow-right',
          ],
          'column' => [
            'title' => esc_html__('Column', 'sitecraft'),
            'icon'  => 'eicon-arrow-down',
          ],
        ],
        'default'      => 'column',
        'separator'    => 'before',
        'render_type'  => 'template',
        'prefix_class' => 'sc-position-',
        'selectors'    => [
          '{{WRAPPER}} .sc_counter' => 'flex-direction: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 300,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_counter' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'separator',
      [
        'label'        => esc_html__('Separator', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
        'separator'    => 'before',
      ]
    );
    $this->add_control(
      'separator_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .separator' => 'background-color: {{VALUE}}',
        ],
        'condition' => [
          'separator' => 'yes',
        ],
      ]
    );
    $this->add_responsive_control(
      'align',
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
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}} .sc_counter' => 'justify-content: {{VALUE}}; align-items: {{VALUE}}; text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_number_style_controls() {
    $this->start_controls_section(
      'section_number',
      [
        'label' => esc_html__('Number', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'typography_number',
        'selector' => '{{WRAPPER}} .sc_counter-number',
      ]
    );
    $this->add_control(
      'number_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_counter-number' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'number_stroke',
        'selector' => '{{WRAPPER}} .sc_counter-number',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'number_shadow',
        'selector' => '{{WRAPPER}} .sc_counter-number',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_suffix_prefix_style_controls() {
    $this->start_controls_section(
      'suffix_prefix',
      [
        'label' => esc_html__('Suffix / Prefix', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'suffix_prefix_typography',
        'selector' => '{{WRAPPER}} .sc_counter-number-prefix, {{WRAPPER}} .sc_counter-number-suffix',
      ]
    );
    $this->add_control(
      'suffix_prefix_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_counter-number-prefix' => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc_counter-number-suffix' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'suffix_prefix_stroke',
        'selector' => '{{WRAPPER}} .sc_counter-number-prefix, {{WRAPPER}} .sc_counter-number-suffix',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'suffix_prefix_shadow',
        'selector' => '{{WRAPPER}} .sc_counter-number-prefix, {{WRAPPER}} .sc_counter-number-suffix',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_title_style_controls() {
    $this->start_controls_section(
      'section_title',
      [
        'label' => esc_html__('Title', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'typography_title',
        'selector' => '{{WRAPPER}} .sc_counter .title',
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_counter .title' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'title_stroke',
        'selector' => '{{WRAPPER}} .sc_counter .title',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'title_shadow',
        'selector' => '{{WRAPPER}} .sc_counter .title',
      ]
    );
    $this->add_responsive_control(
      'title_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_counter .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    //wrapper
    $this->add_render_attribute('wrapper', 'class', 'sc_counter');

    //counter attributes
    $this->add_render_attribute('counter', [
      'class'           => 'sc_counter-number',
      'data-duration'   => $settings['duration'],
      'data-to-value'   => $settings['ending_number'],
      'data-from-value' => $settings['starting_number'],
    ]);

    if (!empty($settings['thousand_separator'])) {
      $delimiter = empty($settings['thousand_separator_char']) ? ',' : $settings['thousand_separator_char'];
      $this->add_render_attribute('counter', 'data-delimiter', $delimiter);
    }
?>
    <div <?php $this->print_render_attribute_string('wrapper'); ?>>
      <div class="count">
        <span class="sc_counter-number-prefix"><?php $this->print_unescaped_setting('prefix'); ?></span>
        <span <?php $this->print_render_attribute_string('counter'); ?>><?php $this->print_unescaped_setting('starting_number'); ?></span>
        <span class="sc_counter-number-suffix"><?php $this->print_unescaped_setting('suffix'); ?></span>
      </div>

      <?php if ('yes' === $settings['separator']): ?>
        <div class="separator"></div>
      <?php endif; ?>

      <?php if ($settings['title']): ?>
        <div class="title">
          <?php $this->print_unescaped_setting('title'); ?>
        </div>
      <?php endif; ?>
    </div>
<?php
  }
}
