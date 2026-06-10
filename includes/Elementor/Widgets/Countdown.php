<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Countdown Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Countdown extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'countdown';
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-countdown'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend', 'sc-countdown'];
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
    $this->register_timer_content_controls();
    $this->register_expire_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_countdown_style_controls();

    //Timer items style
    $items = [
      'days',
      'hours',
      'minutes',
      'seconds',
    ];
    foreach ($items as $item) {
      $this->timer_items_style($item);
    }

    $this->register_separator_style_controls();
  }

  protected function register_timer_content_controls() {
    $this->start_controls_section(
      'section_countdown_timer',
      [
        'label' => esc_html__('Timer', 'sitecraft'),
      ]
    );
    $this->add_control(
      'countdown_timer_due_date',
      [
        'label'              => esc_html__('Due Date', 'sitecraft'),
        'type'               => Controls_Manager::DATE_TIME,
        'default'            => date("Y-m-d h:i:s", strtotime("+ 30 day")), // PHPCS:Ignore WordPress.DateTime.RestrictedFunctions.date_date
        'description'        => esc_html__('Set the due date and time', 'sitecraft'),
        'frontend_available' => true,
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'countdown_timer_label_heading',
      [
        'label'     => esc_html__('Labels', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'countdown_timer_days_label',
      [
        'label'              => esc_html__('Days', 'sitecraft'),
        'type'               => Controls_Manager::TEXT,
        'default'            => esc_html__('Days', 'sitecraft'),
        'frontend_available' => true,
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'countdown_timer_hours_label',
      [
        'label'              => esc_html__('Hours', 'sitecraft'),
        'type'               => Controls_Manager::TEXT,
        'default'            => esc_html__('Hours', 'sitecraft'),
        'frontend_available' => true,
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'countdown_timer_minutes_label',
      [
        'label'              => esc_html__('Minutes', 'sitecraft'),
        'type'               => Controls_Manager::TEXT,
        'default'            => esc_html__('Minutes', 'sitecraft'),
        'frontend_available' => true,
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'countdown_timer_seconds_label',
      [
        'label'              => esc_html__('Seconds', 'sitecraft'),
        'type'               => Controls_Manager::TEXT,
        'default'            => esc_html__('Seconds', 'sitecraft'),
        'frontend_available' => true,
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'show_separator',
      [
        'label'        => esc_html__('Show Separator', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
      ]
    );
    $this->add_control(
      'separator_content',
      [
        'label'     => esc_html__('Separator', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => '\003A',
        'options'   => [
          '\003A' => esc_html__('Colon', 'sitecraft'),
          '\002F' => esc_html__('slash ', 'sitecraft'),
        ],
        'condition' => ['show_separator' => 'yes'],
        'selectors' => [
          '{{WRAPPER}} .timer-content::after' => 'content: "{{VALUE}}";',
        ],
      ]
    );
    $this->add_responsive_control(
      'label_alignment',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'flex-start' => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-align-start-h',
          ],
          'center'     => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-align-center-h',
          ],
          'flex-end'   => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-align-end-h',
          ],
        ],
        'toggle'    => true,
        'default'   => 'center',
        'selectors' => [
          '{{WRAPPER}} .sc-countdown' => 'justify-content: {{VALUE}}; text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'label_direction',
      [
        'label'     => esc_html__('Direction', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'row'    => [
            'title' => esc_html__('Row - horizontal', 'sitecraft'),
            'icon'  => 'eicon-arrow-right',
          ],
          'column' => [
            'title' => esc_html__('Column - vertical', 'sitecraft'),
            'icon'  => 'eicon-arrow-down',
          ],
        ],
        'separator' => 'before',
        'toggle'    => true,
        'default'   => 'column',
        'selectors' => [
          '{{WRAPPER}} .timer-content' => 'flex-direction: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'label_align_items',
      [
        'label'     => esc_html__('Align Items', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'flex-start' => [
            'title' => esc_html__('Start', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-start-v',
          ],
          'center'     => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-center-v',
          ],
          'flex-end'   => [
            'title' => esc_html__('End', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-end-v',
          ],
        ],
        'toggle'    => true,
        'condition' => ['label_direction' => 'row'],
        'selectors' => [
          '{{WRAPPER}} .timer-content' => 'align-items: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'label_gap',
      [
        'label'      => esc_html__('Label gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .timer-content' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_expire_content_controls() {
    $this->start_controls_section(
      'section_countdown_time_expire',
      [
        'label' => esc_html__('Time Expire', 'sitecraft'),
      ]
    );
    $this->add_control(
      'time_expire_title',
      [
        'label'              => esc_html__('Title', 'sitecraft'),
        'type'               => Controls_Manager::TEXT,
        'label_block'        => true,
        'frontend_available' => true,
        'default'            => esc_html__('Countdown is finished!', 'sitecraft'),
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'time_expire_desc',
      [
        'label'              => esc_html__('Description', 'sitecraft'),
        'type'               => Controls_Manager::TEXTAREA,
        'rows'               => 10,
        'frontend_available' => true,
        'default'            => esc_html__('Default description', 'sitecraft'),
        'dynamic'            => [
          'active' => true,
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function timer_items_style($item = '') {
    $this->start_controls_section(
      "section_timer_{$item}_style",
      [
        'label' => esc_html(ucfirst($item)),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      "timer_{$item}_general_style_heading",
      [
        'label'     => esc_html__('General', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_digit_label_gap",
      [
        'label'                           => esc_html__('Digit & label gap', 'sitecraft'),
        'type'                            => Controls_Manager::SLIDER,
        'size_units'                      => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                       => [
          "{{WRAPPER}} .timer-item-{$item}" => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name' => "timer_{$item}_background",
        'types'    => ['classic', 'gradient'],
        'selector' => "{{WRAPPER}} .timer-item-{$item}",
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name' => "timer_{$item}_border",
        'selector' => "{{WRAPPER}} .timer-item-{$item}",
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_border_radius",
      [
        'label'                           => esc_html__('Border Radius', 'sitecraft'),
        'type'                            => Controls_Manager::DIMENSIONS,
        'size_units'                      => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                       => [
          "{{WRAPPER}} .timer-item-{$item}" => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name' => "timer_{$item}_box_shadow",
        'selector' => "{{WRAPPER}} .timer-item-{$item}",
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_padding",
      [
        'label'                           => esc_html__('Padding', 'sitecraft'),
        'type'                            => Controls_Manager::DIMENSIONS,
        'size_units'                      => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                       => [
          "{{WRAPPER}} .timer-item-{$item}" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      "timer_{$item}_digit_style_heading",
      [
        'label'     => esc_html__('Digit', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name' => "timer_{$item}_digit_typography",
        'selector' => "{{WRAPPER}} .{$item}-count",
      ]
    );
    $this->add_control(
      "timer_{$item}_digit_color",
      [
        'label'                      => esc_html__('Color', 'sitecraft'),
        'type'                       => Controls_Manager::COLOR,
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-count" => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name' => "timer_{$item}_digit_background",
        'types'    => ['classic', 'gradient'],
        'selector' => "{{WRAPPER}} .{$item}-count",
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name' => "timer_{$item}_digit_border",
        'selector' => "{{WRAPPER}} .{$item}-count",
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_digit_border_radius",
      [
        'label'                      => esc_html__('Border Radius', 'sitecraft'),
        'type'                       => Controls_Manager::DIMENSIONS,
        'size_units'                 => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-count" => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_digit_padding",
      [
        'label'                      => esc_html__('Padding', 'sitecraft'),
        'type'                       => Controls_Manager::DIMENSIONS,
        'size_units'                 => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-count" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      "timer_{$item}_label_style_heading",
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name' => "timer_{$item}_label_typography",
        'selector' => "{{WRAPPER}} .{$item}-title",
      ]
    );
    $this->add_control(
      "timer_{$item}_label_color",
      [
        'label'                      => esc_html__('Color', 'sitecraft'),
        'type'                       => Controls_Manager::COLOR,
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-title" => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name' => "timer_{$item}_label_background",
        'types'    => ['classic', 'gradient'],
        'selector' => "{{WRAPPER}} .{$item}-title",
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name' => "timer_{$item}_label_border",
        'selector' => "{{WRAPPER}} .{$item}-title",
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_label_border_radius",
      [
        'label'                      => esc_html__('Border Radius', 'sitecraft'),
        'type'                       => Controls_Manager::DIMENSIONS,
        'size_units'                 => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-title" => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      "timer_{$item}_label_padding",
      [
        'label'                      => esc_html__('Padding', 'sitecraft'),
        'type'                       => Controls_Manager::DIMENSIONS,
        'size_units'                 => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'                  => [
          "{{WRAPPER}} .{$item}-title" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_countdown_style_controls() {
    $this->start_controls_section(
      'section_countdown_style',
      [
        'label' => esc_html__('Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'countdown_gap',
      [
        'label'      => esc_html__('Item gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-countdown' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'countdown_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .timer-content',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'countdown_border',
        'selector' => '{{WRAPPER}} .timer-content',
      ]
    );
    $this->add_control(
      'countdown_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .timer-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'countdown_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .timer-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_separator_style_controls() {
    $this->start_controls_section(
      'section_time_separator_style',
      [
        'label'     => esc_html__('Separator', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => ['show_separator' => 'yes'],
      ]
    );
    $this->add_control(
      'separator_size',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .timer-content::after' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      "separator_border",
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          "{{WRAPPER}} .timer-content::after" => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'separator_offset_popover_toggle',
      [
        'label' => esc_html__('Offset', 'sitecraft'),
        'type'  => Controls_Manager::POPOVER_TOGGLE,
      ]
    );
    $this->start_popover();
    $this->add_responsive_control(
      'separator_offset_x',
      [
        'label'      => esc_html__('Offset Right', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => -1000,
            'max' => 1000,
          ],
          '%'  => [
            'min' => -100,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .timer-content::after' => 'right: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'separator_offset_y',
      [
        'label'      => esc_html__('Offset Top', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => -1000,
            'max' => 1000,
          ],
          '%'  => [
            'min' => -100,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .timer-content::after' => 'top: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_popover();
    $this->end_controls_section();
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $this->add_render_attribute('wrapper', 'class', 'sc-countdown');
?>
    <div <?php $this->print_render_attribute_string('wrapper'); ?>></div>
<?php
  }
}
