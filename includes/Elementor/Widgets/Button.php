<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Button Elementor Widget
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
class Button extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'button';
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
    $this->register_button_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_button_style_controls();
  }

  // register button controls
  protected function register_button_content_controls() {
    $this->start_controls_section(
      '_sc_section_button',
      [
        'label' => esc_html__('Button', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'btn_element_list',
      [
        'label'   => esc_html__('Select Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'default',
        'options' => [
          'default'   => esc_html__('Default', 'sitecraft'),
          'square'    => esc_html__('Square', 'sitecraft'),
          'underline' => esc_html__('Underline', 'sitecraft'),
          'oval'      => esc_html__('Oval', 'sitecraft'),
          'circle'    => esc_html__('Circle', 'sitecraft'),
          'ellipse'   => esc_html__('Ellipse', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'btn_hover_list',
      [
        'label'     => esc_html__('Hover Style', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'hover-none',
        'options'   => [
          'hover-none'      => esc_html__('None', 'sitecraft'),
          'hover-divide'    => esc_html__('Divided', 'sitecraft'),
          'hover-cross'     => esc_html__('Cross', 'sitecraft'),
          'hover-cropping'  => esc_html__('Cropping', 'sitecraft'),
          'rollover-top'    => esc_html__('Rollover Top', 'sitecraft'),
          'rollover-left'   => esc_html__('Rollover Left', 'sitecraft'),
          'parallal-border' => esc_html__('Parallel Border', 'sitecraft'),
          'rollover-cross'  => esc_html__('Rollover Cross', 'sitecraft'),
        ],
        'condition' => [
          'btn_element_list' => ['default', 'primary', 'square'],
        ],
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
        'default'     => esc_html__('Click here', 'sitecraft'),
        'placeholder' => esc_html__('Click here', 'sitecraft'),
      ]
    );
    $this->add_control(
      'current_link',
      [
        'label'        => esc_html__('Current Link', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('On', 'sitecraft'),
        'label_off'    => esc_html__('Off', 'sitecraft'),
        'default'      => 'no',
        'return_value' => 'yes',
      ]
    );
    $this->add_control(
      'btn_link',
      [
        'label'   => esc_html__('Link', 'sitecraft'),
        'type'    => Controls_Manager::URL,
        'dynamic' => [
          'active' => true,
        ],
        'default' => [
          'url' => '#',
        ],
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
        'label'   => esc_html__('Icon Position', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'left',
        'options' => [
          'left'  => esc_html__('Before', 'sitecraft'),
          'right' => esc_html__('After', 'sitecraft'),
        ],
      ]
    );
    $this->add_responsive_control(
      'button_icon_direction',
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
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc_btn a' => 'flex-direction: {{VALUE}};',
        ],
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
          '{{WRAPPER}} .sc_btn a' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'btn_align',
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
          '{{WRAPPER}}' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  // register style controls
  protected function register_button_style_controls() {
    $this->start_controls_section(
      'section_style',
      [
        'label' => esc_html__('Button', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'button_typography',
        'selector' => '{{WRAPPER}} .sc_btn a',
      ]
    );
    $this->add_responsive_control(
      'button_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => array('px', '%'),
        'range'      => array(
          'px' => [
            'min'  => 1,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
        ),
        'selectors'  => [
          '{{WRAPPER}} .sc_btn a i'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc_btn a svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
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
          '{{WRAPPER}} .sc_btn a'                        => 'fill: {{VALUE}}; color: {{VALUE}};',
          '{{WRAPPER}} .sc_btn a.sc-btn-underline:after' => 'background-color: {{VALUE}};',
          '{{WRAPPER}} .sc_btn a.sc-btn-mask:after'      => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'btn_background',
        'types'     => ['classic', 'gradient'],
        'exclude'   => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector'  => '{{WRAPPER}} .sc_btn a:not(.sc-btn-mask, .sc-btn-ellipse), {{WRAPPER}} .sc_btn a.sc-btn-mask:after, {{WRAPPER}} .sc_btn a.sc-btn-ellipse:before',
        'condition' => ['btn_element_list!' => 'underline'],
      ]
    );
    $this->add_control(
      'ellipse_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn a.sc-btn-ellipse' => 'background-color: {{VALUE}};',
        ],
        'condition' => ['btn_element_list' => 'ellipse'],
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
      'button_text_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn a:hover, {{WRAPPER}} .sc_btn a:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
          '{{WRAPPER}} .sc_btn a.sc-btn-underline:hover:after'       => 'background-color: {{VALUE}};',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'btn_hover_background',
        'types'     => ['classic', 'gradient'],
        'exclude'   => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector'  => '{{WRAPPER}} .sc_btn a:not(.sc-btn-mask, .btn-item, .btn-parallal-border, .btn-rollover-cross, .sc-btn-ellipse):after, {{WRAPPER}} .sc_btn a.sc-btn-mask, {{WRAPPER}} .sc_btn .btn-rollover-cross:hover, {{WRAPPER}} .sc_btn .btn-parallal-border:hover, {{WRAPPER}} .sc_btn a.sc-btn-ellipse:hover:before,{{WRAPPER}} .sc_btn a.btn-hover-none:hover',
        'condition' => ['btn_element_list!' => 'underline'],
      ]
    );
    $this->add_control(
      'ellipse_border_hover_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn a.sc-btn-ellipse:hover' => 'background-color: {{VALUE}};',
        ],
        'condition' => ['btn_element_list' => 'ellipse'],
      ]
    );
    $this->add_control(
      'button_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc_btn a:hover, {{WRAPPER}} .sc_btn a:focus, {{WRAPPER}} .sc_btn a:hover.btn-parallal-border:before, {{WRAPPER}} .sc_btn a:hover.btn-parallal-border:after, {{WRAPPER}} .sc_btn a:hover.btn-rollover-cross:before, {{WRAPPER}} .sc_btn a:hover.btn-rollover-cross:after, {{WRAPPER}} .sc_btn a.btn-hover-none:hover' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'btn_border_border!' => '',
          'btn_element_list!'  => ['underline', 'ellipse'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'btn_border',
        'selector'  => '{{WRAPPER}} .sc_btn a, {{WRAPPER}} .sc_btn a.btn-parallal-border:before, {{WRAPPER}} .sc_btn a.btn-parallal-border:after, {{WRAPPER}} .sc_btn a.btn-rollover-cross:before, {{WRAPPER}} .sc_btn a.btn-rollover-cross:after',
        'separator' => 'before',
        'condition' => ['btn_element_list!' => ['underline', 'ellipse']],
      ]
    );
    $this->add_responsive_control(
      'btn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_btn a:not(.sc-btn-ellipse, .sc-btn-circle, .sc-btn-oval)'                          => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_btn a.btn-parallal-border:before, {{WRAPPER}} .sc_btn a.btn-parallal-border:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_btn a.btn-rollover-cross:before, {{WRAPPER}} .sc_btn a.btn-rollover-cross:after'   => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'condition'  => [
          'btn_element_list!' => ['underline', 'circle', 'ellipse', 'oval'],
        ],
      ]
    );
    $this->add_responsive_control(
      'button_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc_btn a'                   => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .sc_btn a.sc-btn-mask:after' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'      => 'button_shadow',
        'selector'  => '{{WRAPPER}} .sc_btn a.btn-hover-none',
        'condition' => [
          'btn_hover_list' => 'hover-none',
        ],
      ]
    );
    $this->add_responsive_control(
      'button_size',
      [
        'label'      => esc_html__('Button Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 20,
            'max'  => 500,
            'step' => 5,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc_btn a' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'btn_element_list' => ['circle', 'square'],
        ],
      ]
    );
    $this->add_control(
      'btn_stretch',
      [
        'label'     => esc_html__('Button Stretch', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'separator' => 'before',
        'default'   => '',
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'stretch' => esc_html__('Enable', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_btn a' => 'width: 100%;',
        ],
        'condition' => [
          'btn_element_list' => ['default', 'underline'],
        ],
      ]
    );
    $this->add_control(
      'btn_stretch_align',
      [
        'label'     => esc_html__('Stretch Align', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'start',
        'options'   => [
          'start'         => esc_html__('Start', 'sitecraft'),
          'center'        => esc_html__('Center', 'sitecraft'),
          'end'           => esc_html__('End', 'sitecraft'),
          'space-between' => esc_html__('Space Between', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_btn a' => 'justify-content: {{VALUE}}',
        ],
        'condition' => [
          'btn_stretch'      => 'stretch',
          'btn_element_list' => ['default', 'underline'],
        ],
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Render widget output on frontend.
   */
  protected function render() {
    $settings = $this->get_settings_for_display();

    $link_key = 'link_';
    $link     = $settings['btn_link'];

    if (isset($settings['current_link']) && 'yes' === $settings['current_link']) {
      $this->add_link_attributes(
        $link_key,
        array(
          'url'         => $this->get_current_context_url(),
          'is_external' => $link['is_external'],
          'nofollow'    => $link['nofollow'],
        )
      );
    } elseif (!empty($link['url'])) {
      $this->add_link_attributes($link_key, $link);
    } else {
      $this->add_render_attribute($link_key, 'role', 'button');
    }

    $this->add_render_attribute('button_wrapper', 'class', 'sc_btn');
    $this->add_render_attribute($link_key, 'class', 'sc-btn-' . $settings['btn_element_list']);

    if ('right' === $settings['button_icon_align']) {
      $this->add_render_attribute('button_wrapper', 'class', 'icon-position-after');
    }

    if (!empty($settings['btn_hover_list'])) {
      $this->add_render_attribute($link_key, 'class', 'btn-' . $settings['btn_hover_list']);
    }

    if ('mask' === $settings['btn_element_list']) {
      $this->add_render_attribute($link_key, 'data-text', $settings['btn_text']);
    }

    $migrated = isset($settings['__fa4_migrated']['button_icon']);
    $is_new   = empty($settings['icon']) && Icons_Manager::is_migration_allowed();

?>
    <div <?php $this->print_render_attribute_string('button_wrapper'); ?>>
      <a <?php $this->print_render_attribute_string($link_key); ?>>
        <?php
        if ($is_new || $migrated):
          Icons_Manager::render_icon($settings['button_icon'], array('aria-hidden' => 'true'));
        else:
        ?>
          <i class="<?php echo esc_attr($settings['icon']); ?>" aria-hidden="true"></i>
        <?php endif; ?>
        <?php $this->print_unescaped_setting('btn_text'); ?>
      </a>
    </div>
<?php
  }

  /**
   * Get Current Page Link.
   */
  public function get_current_context_url() {

    if (is_singular()) {
      return get_permalink();
    }

    if (is_category() || is_tag() || is_tax() || is_post_type_archive() || is_author() || is_date()) {
      return get_term_link(get_queried_object());
    }

    if (is_home()) {
      return home_url();
    }

    if (is_search()) {
      return get_search_link();
    }

    global $wp;
    return home_url(add_query_arg([], $wp->request));
  }
}
