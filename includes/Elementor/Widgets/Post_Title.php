<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Title Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Title extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-title';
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
        'label' => esc_html__('Title', 'sitecraft'),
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
      'sc_link',
      [
        'label'     => esc_html__('Link', 'sitecraft'),
        'type'      => Controls_Manager::URL,
        'dynamic'   => [
          'active' => true,
        ],
        'default'   => [
          'url' => '',
        ],
        'condition' => [
          'current_link!' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'sc_title_tag',
      [
        'label'   => esc_html__('Title Tags', 'sitecraft'),
        'type'    => Controls_Manager::CHOOSE,
        'options' => [
          'h1' => [
            'title' => esc_html__('H1', 'sitecraft'),
            'icon'  => 'eicon-editor-h1',
          ],
          'h2' => [
            'title' => esc_html__('H2', 'sitecraft'),
            'icon'  => 'eicon-editor-h2',
          ],
          'h3' => [
            'title' => esc_html__('H3', 'sitecraft'),
            'icon'  => 'eicon-editor-h3',
          ],
          'h4' => [
            'title' => esc_html__('H4', 'sitecraft'),
            'icon'  => 'eicon-editor-h4',
          ],
          'h5' => [
            'title' => esc_html__('H5', 'sitecraft'),
            'icon'  => 'eicon-editor-h5',
          ],
          'h6' => [
            'title' => esc_html__('H6', 'sitecraft'),
            'icon'  => 'eicon-editor-h6',
          ],
        ],
        'default' => 'h2',
        'toggle'  => false,
      ]
    );
    $this->add_responsive_control(
      'sc_alignment',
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
          '{{WRAPPER}}' => 'text-align: {{VALUE}};',
        ],
      ]
    );

    // Content Trimming Controls.
    $this->add_control(
      'enable_trim',
      [
        'label'        => esc_html__('Enable Trim', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'separator'    => 'before',
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => '',
      ]
    );
    $this->add_control(
      'trim_type',
      [
        'label'     => esc_html__('Trim By', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'words',
        'options'   => array(
          'words' => esc_html__('Words', 'sitecraft'),
          'lines' => esc_html__('Lines', 'sitecraft'),
        ),
        'condition' => [
          'enable_trim' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'word_count',
      [
        'label'     => esc_html__('Word Count', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'default'   => 10,
        'min'       => 1,
        'max'       => 100,
        'condition' => [
          'enable_trim' => 'yes',
          'trim_type'   => 'words',
        ],
      ]
    );

    // line count.
    $this->add_responsive_control(
      'line_count',
      [
        'label'              => esc_html__('Line Count', 'sitecraft'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 2,
        'min'                => 1,
        'max'                => 10,
        'frontend_available' => true,
        'selectors'          => array(
          '{{WRAPPER}} .sc-title.sc-line-clamp' => '-webkit-line-clamp: {{VALUE}};',
        ),
        'condition'          => [
          'enable_trim' => 'yes',
          'trim_type'   => 'lines',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_type',
      [
        'label'     => esc_html__('Ellipsis Type', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'dots',
        'options'   => [
          'dots' => esc_html__('Dots (...)', 'sitecraft'),
          'text' => esc_html__('Custom Text', 'sitecraft'),
          'icon' => esc_html__('Icon', 'sitecraft'),
          'none' => esc_html__('None', 'sitecraft'),
        ],
        'condition' => [
          'enable_trim' => 'yes',
          'trim_type'   => 'words',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_text',
      [
        'label'     => esc_html__('Custom Text', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        'default'   => '...',
        'condition' => [
          'enable_trim'   => 'yes',
          'ellipsis_type' => 'text',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_icon',
      [
        'label'     => esc_html__('Icon', 'sitecraft'),
        'type'      => Controls_Manager::ICONS,
        'default'   => [
          'value'   => 'fas fa-ellipsis-h',
          'library' => 'solid',
        ],
        'condition' => [
          'enable_trim'   => 'yes',
          'ellipsis_type' => 'icon',
        ],
      ]
    );

    // title highlight
    $this->add_control(
      'show_title_highlight',
      [
        'label'              => esc_html__('Show Highlight', 'sitecraft'),
        'type'               => Controls_Manager::SWITCHER,
        'separator'          => 'before',
        'label_on'           => esc_html__('Show', 'sitecraft'),
        'label_off'          => esc_html__('Hide', 'sitecraft'),
        'return_value'       => 'yes',
        'frontend_available' => true,
      ]
    );
    $this->add_control(
      'highlight_title_length',
      [
        'label'              => esc_html__('Highlight Length', 'sitecraft'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 5,
        'min'                => 1,
        'max'                => 100,
        'condition'          => [
          'show_title_highlight' => 'yes',
        ],
        'frontend_available' => true,
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_title_styling',
      [
        'label' => esc_html__("Style", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_title_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );

    $this->start_controls_tabs('sc_title_style_tabs');
    $this->start_controls_tab(
      'sc_title_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_title_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-title'   => 'color: {{VALUE}}',
          '{{WRAPPER}} .sc-title a' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'sc_title_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_responsive_control(
      'sc_title_hover_color',
      [
        'label'     => esc_html__('Link Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-title a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'sc_title_blend_mode',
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
          '{{WRAPPER}} .sc-title' => 'mix-blend-mode: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'sc_title_text_stroke',
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_title_text_shadow',
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );

    $this->add_responsive_control(
      'sc_title_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_title_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();

    // Ellipsis Style
    $this->start_controls_section(
      '_sc_ellipsis_styling',
      [
        'label'     => esc_html__("Ellipsis", 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'enable_trim'    => 'yes',
          'ellipsis_type!' => 'none',
        ],
      ]
    );
    $this->add_responsive_control(
      'line_height',
      [
        'label'     => esc_html__('Line Height', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min'  => 1,
            'max'  => 3,
            'step' => 0.1,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-title.sc-line-clamp' => 'line-height: {{SIZE}};',
        ],
        'condition' => [
          'trim_type' => 'lines',
        ],
      ]
    );
    $this->add_responsive_control(
      'max_height',
      [
        'label'      => esc_html__('Max Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem'],
        'range'      => [
          'px' => [
            'min' => 20,
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-title.sc-line-clamp' => 'max-height: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'trim_type' => 'lines',
        ],
      ]
    );

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'      => 'ellipsis_typography',
        'label'     => esc_html__('Ellipsis Typography', 'sitecraft'),
        'selector'  => '{{WRAPPER}} .sc-title .sc-ellipsis:not(i):not(svg)',
        'exclude'   => ['font_size', 'line_height'],
        'condition' => [
          'ellipsis_type' => 'text',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_color',
      [
        'label'     => esc_html__('Ellipsis Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-title .sc-ellipsis'    => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc-title i.sc-ellipsis'   => 'color: {{VALUE}};',
          '{{WRAPPER}} .sc-title svg.sc-ellipsis' => 'fill: {{VALUE}};',
        ],
        'condition' => [
          'ellipsis_type!' => 'none',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_size',
      [
        'label'     => esc_html__('Icon Size', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min' => 6,
            'max' => 50,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-title i.sc-ellipsis'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
          '{{WRAPPER}} .sc-title svg.sc-ellipsis' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
        ],
        'condition' => [
          'ellipsis_type' => 'icon',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_vertical_align',
      [
        'label'     => esc_html__('Vertical Align', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'top'      => [
            'title' => esc_html__('Top', 'sitecraft'),
            'icon'  => 'eicon-v-align-top',
          ],
          'middle'   => [
            'title' => esc_html__('Middle', 'sitecraft'),
            'icon'  => 'eicon-v-align-middle',
          ],
          'bottom'   => [
            'title' => esc_html__('Bottom', 'sitecraft'),
            'icon'  => 'eicon-v-align-bottom',
          ],
          'baseline' => [
            'title' => esc_html__('Baseline', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
        ],
        'default'   => 'middle',
        'selectors' => [
          '{{WRAPPER}} .sc-title i.sc-ellipsis'   => 'vertical-align: {{VALUE}}; display: inline-block;',
          '{{WRAPPER}} .sc-title svg.sc-ellipsis' => 'vertical-align: {{VALUE}}; display: inline-block;',
        ],
        'condition' => [
          'ellipsis_type' => 'icon',
        ],
      ]
    );
    $this->add_control(
      'ellipsis_spacing',
      [
        'label'     => esc_html__('Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min' => 0,
            'max' => 20,
          ],
        ],
        'default'   => [
          'size' => 5,
        ],
        'selectors' => [
          '{{WRAPPER}} .sc-title .sc-ellipsis'    => 'margin-left: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-title i.sc-ellipsis'   => 'margin-left: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .sc-title svg.sc-ellipsis' => 'margin-left: {{SIZE}}{{UNIT}};',
        ],
        'condition' => [
          'ellipsis_type!' => 'none',
        ],
      ]
    );
    $this->end_controls_section();

    // highlight style
    $this->start_controls_section(
      '_sc_highlight_styling',
      [
        'label'     => esc_html__("Highlight", 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'show_title_highlight' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'title_h_typography',
        'selector' => '{{WRAPPER}} .sc-title .highlight',
      ]
    );
    $this->add_control(
      'title_h_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-title .highlight' => 'color: {{VALUE}};',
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
      $post_id   = get_the_id();
      $title     = get_the_title($post_id);
      $permalink = get_the_permalink($post_id);

      if ('' === $title) {
        return;
      }

      $original_title = $title;
      $ellipsis_html  = '';
      $use_line_clamp = false;

      if (
        !empty($settings['enable_trim']) &&
        'yes' === $settings['enable_trim']
      ) {
        $trim_type = !empty($settings['trim_type'])
          ? $settings['trim_type']
          : 'words';

        if ('words' === $trim_type) {
          $word_count = !empty($settings['word_count'])
            ? absint($settings['word_count'])
            : 10;

          $ellipsis = $this->get_ellipsis_html($settings);

          $title = wp_trim_words($title, $word_count, '');

          if ($title !== $original_title && !empty($ellipsis)) {
            $ellipsis_html = $ellipsis;
          }
        } else {
          $use_line_clamp = true;
        }
      }

      if (
        !empty($settings['show_title_highlight']) &&
        'yes' === $settings['show_title_highlight']
      ) {
        $highlight_title_length = !empty($settings['highlight_title_length'])
          ? absint($settings['highlight_title_length'])
          : 1;

        $title = $this->sc_wrap_first_n_words(
          $title,
          $highlight_title_length
        );
      }

      if (!empty($ellipsis_html) && !$use_line_clamp) {
        $title .= $ellipsis_html;
      }

      if (!empty($settings['sc_link']['url'])) {
        $this->add_link_attributes('url', $settings['sc_link']);

        $title = sprintf(
          '<a %1$s>%2$s</a>',
          $this->get_render_attribute_string('url'),
          $title
        );
      } elseif (
        !empty($settings['current_link']) &&
        'yes' === $settings['current_link']
      ) {
        $this->add_link_attributes(
          'url',
          [
            'url'         => $permalink,
            'is_external' => false,
            'nofollow'    => false,
          ]
        );

        $title = sprintf(
          '<a %1$s>%2$s</a>',
          $this->get_render_attribute_string('url'),
          $title
        );
      }

      $this->add_render_attribute(
        'title_arg',
        'class',
        'sc-title'
      );

      if ($use_line_clamp) {
        $this->add_render_attribute(
          'title_arg',
          'class',
          'sc-line-clamp'
        );
      }

      $title_html = sprintf(
        '<%1$s %2$s>%3$s</%1$s>',
        Utils::validate_html_tag($settings['sc_title_tag']),
        $this->get_render_attribute_string('title_arg'),
        $title
      );

      echo wp_kses_post($title_html);

      if ($use_line_clamp) { ?>
        <style>
          .sc-title.sc-line-clamp {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
          }
        </style>
<?php }
    } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }

  /**
   * Get ellipsis HTML based on settings.
   *
   * @param array $settings Widget settings.
   * @param bool  $add_wrapper Whether to add wrapper span.
   * @return string
   */
  private function get_ellipsis_html($settings, $add_wrapper = true) {
    $ellipsis_type = !empty($settings['ellipsis_type']) ? $settings['ellipsis_type'] : 'dots';
    $wrapper_start = $add_wrapper ? '<span class="sc-ellipsis">' : '';
    $wrapper_end   = $add_wrapper ? '</span>' : '';

    switch ($ellipsis_type) {
      case 'dots':
        return $wrapper_start . '...' . $wrapper_end;

      case 'text':
        $text = !empty($settings['ellipsis_text']) ? $settings['ellipsis_text'] : '...';
        return $wrapper_start . esc_html($text) . $wrapper_end;

      case 'icon':
        if (!empty($settings['ellipsis_icon'])) {
          ob_start();
          $icon_class = $add_wrapper ? 'sc-ellipsis' : '';
          Icons_Manager::render_icon(
            $settings['ellipsis_icon'],
            array(
              'aria-hidden' => 'true',
              'class'       => $icon_class,
            )
          );
          return ob_get_clean();
        }
        return '';

      case 'none':
      default:
        return '';
    }
  }

  /**
   * Wrap the first N words of a string with a span tag.
   */
  private function sc_wrap_first_n_words($text, $n, $class_name = 'highlight') {
    $words = preg_split('/\s+/', wp_strip_all_tags($text));

    if (count($words) <= $n) {
      return '<span class="' . esc_attr($class_name) . '">' . esc_html($text) . '</span>';
    }

    $wrapped_words   = array_slice($words, 0, $n);
    $remaining_words = array_slice($words, $n);

    return '<span class="' . esc_attr($class_name) . '">' . esc_html(implode(' ', $wrapped_words)) . '</span> ' . esc_html(implode(' ', $remaining_words));
  }
}
