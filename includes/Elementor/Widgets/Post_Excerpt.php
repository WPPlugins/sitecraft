<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Excerpt Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Excerpt extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-excerpt';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-single'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend'];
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
    $this->register_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'limit',
      [
        'label'   => esc_html__('Word Count', 'sitecraft'),
        'type'    => Controls_Manager::NUMBER,
        'min'     => 4,
        'max'     => 900,
        'step'    => 5,
        'default' => 30,
      ]
    );
    $this->add_responsive_control(
      'alignment',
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
        'default'   => 'left',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}} .sc-post-excerpt' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_excerpt_styling',
      [
        'label' => esc_html__("Style", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_excerpt_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-post-excerpt',
      ]
    );
    $this->add_responsive_control(
      'sc_excerpt_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-excerpt' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'sc_excerpt_blend_mode',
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
          '{{WRAPPER}} .sc-post-excerpt' => 'mix-blend-mode: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'sc_excerpt_text_stroke',
        'selector' => '{{WRAPPER}} .sc-post-excerpt',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_excerpt_text_shadow',
        'selector' => '{{WRAPPER}} .sc-post-excerpt',
      ]
    );

    $this->add_responsive_control(
      'sc_excerpt_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-excerpt' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_excerpt_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-excerpt' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $this->switch_post();

    try {
      $post_id = get_the_id();

      if (empty($post_id)) {
        return;
      }

      $content = get_the_excerpt($post_id);

      if (empty($content)) {
        return;
      }

      if (!empty($settings['limit']) && absint($settings['limit']) > 0) {
        $limit = absint($settings['limit']);

        $content = wp_strip_all_tags($content);

        if (mb_strlen($content) > $limit) {
          $content = wp_trim_words($content, $limit, "...");
        }
      }

      echo '<div class="sc-post-excerpt">' . wp_kses_post($content) . '</div>';
    } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }
}
