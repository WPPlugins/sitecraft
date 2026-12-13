<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Content Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Content extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-content';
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
    $this->register_heading_style_controls();
    $this->register_others_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'align',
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
          '{{WRAPPER}} .sc-post-content' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_content_styling',
      [
        'label' => esc_html__("Style", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'content_typography',
        'selector' => '{{WRAPPER}} .sc-post-content',
      ]
    );
    $this->add_control(
      'content_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content' => 'color: {{VALUE}};',
        ],
      ]
    );

    $this->add_control(
      'global_heading',
      [
        'label'     => esc_html__('Global Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'global_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h1, {{WRAPPER}} .sc-post-content h2, {{WRAPPER}} .sc-post-content h3, {{WRAPPER}} .sc-post-content h4, {{WRAPPER}} .sc-post-content h5, {{WRAPPER}} .sc-post-content h6',
      ]
    );
    $this->add_control(
      'global_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h1, {{WRAPPER}} .sc-post-content h2, {{WRAPPER}} .sc-post-content h3, {{WRAPPER}} .sc-post-content h4, {{WRAPPER}} .sc-post-content h5, {{WRAPPER}} .sc-post-content h6' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'global_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h1, {{WRAPPER}} .sc-post-content h2, {{WRAPPER}} .sc-post-content h3, {{WRAPPER}} .sc-post-content h4, {{WRAPPER}} .sc-post-content h5, {{WRAPPER}} .sc-post-content h6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'strong_heading',
      [
        'label'     => esc_html__('Strong Style', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'strong_typography',
        'selector' => '{{WRAPPER}} .sc-post-content strong',
      ]
    );
    $this->add_control(
      'strong_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content strong' => 'color: {{VALUE}};',
        ],
      ]
    );

    $this->add_control(
      'link_heading',
      [
        'label'     => esc_html__('Link Style', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'link_typography',
        'selector' => '{{WRAPPER}} .sc-post-content a',
      ]
    );
    $this->add_control(
      'link_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content a' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_heading_style_controls() {
    $this->start_controls_section(
      'content_section_heading',
      [
        'label' => esc_html__('Heading Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'h1_heading',
      [
        'label' => esc_html__('H1 Heading', 'sitecraft'),
        'type'  => Controls_Manager::HEADING,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h1_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h1',
      ]
    );
    $this->add_control(
      'h1_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h1' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h1_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'h2_heading',
      [
        'label'     => esc_html__('H2 Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h2_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h2',
      ]
    );
    $this->add_control(
      'h2_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h2' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h2_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'h3_heading',
      [
        'label'     => esc_html__('H3 Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h3_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h3',
      ]
    );
    $this->add_control(
      'h3_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h3' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h3_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'h4_heading',
      [
        'label'     => esc_html__('H4 Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h4_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h4',
      ]
    );
    $this->add_control(
      'h4_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h4' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h4_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'h5_heading',
      [
        'label'     => esc_html__('H5 Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h5_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h5',
      ]
    );
    $this->add_control(
      'h5_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h5' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h5_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h5' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'h6_heading',
      [
        'label'     => esc_html__('H6 Heading', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'h6_typography',
        'selector' => '{{WRAPPER}} .sc-post-content h6',
      ]
    );
    $this->add_control(
      'h6_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content h6' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'h6_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content h6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_others_style_controls() {
    $this->start_controls_section(
      'ul_content_section',
      [
        'label' => esc_html__('Others Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'ul_heading',
      [
        'label' => esc_html__('UL Style', 'sitecraft'),
        'type'  => Controls_Manager::HEADING,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'ul_typography',
        'selector' => '{{WRAPPER}} .sc-post-content ul',
      ]
    );
    $this->add_control(
      'ul_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-content ul' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'ul_padding',
      [
        'label'      => __('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content ul' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'ul_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content ul' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'li_heading',
      [
        'label'     => esc_html__('LI Style', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'li_padding',
      [
        'label'      => __('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content ul > li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'li_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content ul > li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'p_heading',
      [
        'label'     => esc_html__('Paragraph Style', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'p__margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'p_img_heading',
      [
        'label'     => esc_html__('Paragraph Image Style', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'p_image_margin',
      [
        'label'      => __('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', 'em', '%'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-content img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
   * Print the current post's content the way the theme would: the Elementor
   * design if it has one, otherwise the content run through `the_content`.
   */
  protected function print_post_content() {
    // Posts being printed right now, to stop a post that contains itself.
    static $printing = [];

    $post = get_post();

    if (!$post || isset($printing[$post->ID])) {
      return;
    }

    if (post_password_required($post)) {
      echo get_the_password_form($post); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core form markup.
      return;
    }

    $printing[$post->ID] = true;

    $editor       = Plugin::$instance->editor;
    $is_edit_mode = $editor->is_edit_mode();
    $editor->set_edit_mode(false);

    $content = Plugin::$instance->frontend->get_builder_content($post->ID, true);

    $editor->set_edit_mode($is_edit_mode);

    echo '<div class="sc-post-content">';

    if (!empty($content)) {
      echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML rendered by Elementor.
    } else {
      Plugin::$instance->frontend->remove_content_filter();
      setup_postdata($post);
      // Same output as the_content() in a theme template.
      echo str_replace(']]>', ']]&gt;', apply_filters('the_content', get_the_content())); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
      wp_link_pages();
      Plugin::$instance->frontend->add_content_filter();
    }

    echo '</div>';

    unset($printing[$post->ID]);
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $this->switch_post();

    try {
      $this->print_post_content();
    } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }
}
