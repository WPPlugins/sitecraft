<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Archive Title Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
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
class Archive_Title extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'archive-title';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-archive'];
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

    $this->add_control(
      'custom_condition',
      [
        'label'        => esc_html__('Custom?', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => '',
      ]
    );
    $repeater = new Repeater();
    $repeater->add_control(
      'list_title',
      [
        'label'       => esc_html__('Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('List Title', 'sitecraft'),
        'label_block' => true,
      ]
    );
    $repeater->add_control(
      'list_type',
      [
        'label'   => esc_html__('Page Type', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '',
        'options' => [
          'blog'                   => esc_html__('Blog Archive', 'sitecraft'),
          'category'               => esc_html__('Category', 'sitecraft'),
          'tag'                    => esc_html__('Tag', 'sitecraft'),
          'archive_day'            => esc_html__('Date Day', 'sitecraft'),
          'archive_day_month'      => esc_html__('Date Day Month', 'sitecraft'),
          'archive_day_month_year' => esc_html__('Date Day Month Year', 'sitecraft'),
          'search'                 => esc_html__('Search', 'sitecraft'),
          'search_not_found'       => esc_html__('Search Not Found', 'sitecraft'),
          'author'                 => esc_html__('Author', 'sitecraft'),
          '404'                    => esc_html__('404', 'sitecraft'),
          'custom_archive'         => esc_html__('Custom Archive', 'sitecraft'),
          'custom_taxonomy'        => esc_html__('Custom Taxonomy', 'sitecraft'),
        ],
      ]
    );
    $repeater->add_control(
      'list_content',
      [
        'label'       => esc_html__('Content', 'sitecraft'),
        'type'        => \Elementor\Controls_Manager::TEXTAREA,
        'default'     => esc_html__('Blogs for {category_name} ', 'sitecraft'),
        'placeholder' => 'Blogs for {category_name}',
        'description' => 'use {category_name},{taxonomy_name},{archive_name},{author_name},{tag_name},{search_query},{day},{month},{year}',
        'show_label'  => false,
      ]
    );
    $this->add_control(
      'list',
      [
        'label'       => esc_html__('Custom Page Conditions', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'title_field' => '{{{ list_title }}}',
        'condition'   => ['custom_condition' => 'yes'],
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
        'toggle'    => false,
        'selectors' => [
          '{{WRAPPER}} ' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_archive_styling',
      [
        'label' => esc_html__("Style", 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_archive_typography',
        'label'    => esc_html__('Typography', 'sitecraft'),
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );
    $this->add_control(
      'sc_gradient_color_use',
      [
        'label'        => esc_html__('Use Gradient Color', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'no',
      ]
    );

    $this->add_responsive_control(
      'sc_archive_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-title' => 'color: {{VALUE}}',
        ],
        'condition' => [
          'sc_gradient_color_use!' => 'yes',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'fields_options' => [
          'background' => [
            'label' => esc_html__('Gradient Color', 'sitecraft'),
          ],
        ],
        'name'           => 'sc_archive_gradient',
        'types'          => ['gradient'],
        'selector'       => '{{WRAPPER}} .sc-use-gradient',
        'condition'      => [
          'sc_gradient_color_use' => 'yes',
        ],
      ]
    );

    $this->add_control(
      'sc_archive_blend_mode',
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
        'name'     => 'sc_archive_text_stroke',
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_archive_text_shadow',
        'selector' => '{{WRAPPER}} .sc-title',
      ]
    );

    $this->add_responsive_control(
      'sc_archive_padding',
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
      'sc_archive_margin',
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
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    $title = $this->get_the_title();

    if (!$title) {
      return;
    }

    if ("yes" == $settings['sc_gradient_color_use']) {
      $titleClass = "sc-title sc-use-gradient";
    } else {
      $titleClass = "sc-title";
    }

    $this->add_render_attribute('title', 'class', $titleClass);

    $title_html = sprintf('<%1$s %2$s>%3$s</%1$s>', Utils::validate_html_tag($settings['sc_title_tag']), $this->get_render_attribute_string('title'), $title);

    // PHPCS - the variable $title_html holds safe data.
    echo $title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  }

  public function get_the_title() {
    $settings = $this->get_settings_for_display();
    $title    = get_the_archive_title();
    if (is_tag()) {
      $title = single_tag_title("", false);
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('tag', $list_types) && $result = $this->get_custom_page_conditional_settings('tag')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{tag_name}'), array($title), $result['list_content']);
          }
        }
      }
    } elseif (is_day()) {
      $title = esc_html__('Blogs for', 'designsuite') . get_the_time('F jS, Y');
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('archive_day', $list_types) && $result = $this->get_custom_page_conditional_settings('archive_day')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{day}'), array(get_the_time('F jS, Y')), $result['list_content']);
          }
        }
      }
    } elseif (is_month()) {
      $title = esc_html__('Blogs for', 'designsuite') . get_the_time('F, Y');
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('archive_day_month', $list_types) && $result = $this->get_custom_page_conditional_settings('archive_day_month')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{month}'), array(get_the_time('F, Y')), $result['list_content']);
          }
        }
      }
    } elseif (is_year()) {
      $title = esc_html__('Blogs for', 'designsuite') . get_the_time('Y');
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('archive_day_month_year', $list_types) && $result = $this->get_custom_page_conditional_settings('archive_day_month_year')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{year}'), array(get_the_time('Y')), $result['list_content']);
          }
        }
      }
    } elseif (is_category()) {
      $category = get_queried_object();
      $title    = $category->name;
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('category', $list_types) && $result = $this->get_custom_page_conditional_settings('category')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{category_name}'), array($title), $result['list_content']);
          }
        }
      }
    } elseif (is_404()) {
      $title = esc_html__('404 Error', 'designsuite');
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('404', $list_types) && $result = $this->get_custom_page_conditional_settings('404')) {
          if (isset($result['list_content'])) {
            $title = $result['list_content'];
          }
        }
      }
    }

    if (is_author()) {
      $title = get_the_author_meta('display_name');
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('author', $list_types) && $result = $this->get_custom_page_conditional_settings('author')) {
          if (isset($result['list_content'])) {
            $title = str_replace(array('{author_name}'), array(get_the_author_meta('display_name')), $result['list_content']);
          }
        }
      }
    }
    if (!is_front_page() && is_home()) {
      $title = 'Blogs';
      if ($settings['custom_condition'] == 'yes') {
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('blog', $list_types) && $result = $this->get_custom_page_conditional_settings('blog')) {
          if (isset($result['list_content'])) {
            $title = $result['list_content'];
          }
        }
      }
    }
    if (is_search()) {
      $title = 'Search Page';
      if (!have_posts()) {
        $title = 'Nothing found!';
        if ($settings['custom_condition'] == 'yes') {
          $list       = $settings['list'];
          $list_types = wp_list_pluck($list, 'list_type');
          if (in_array('search_not_found', $list_types) && $result = $this->get_custom_page_conditional_settings('search_not_found')) {
            if (isset($result['list_content'])) {
              $title = $result['list_content'];
              $title = str_replace(array('{search_query}'), array(get_search_query()), $title);
            }
          }
        }
      } else {
        /* Custom Condition enable */
        if ($settings['custom_condition'] == 'yes') {
          $list       = $settings['list'];
          $list_types = wp_list_pluck($list, 'list_type');
          if (in_array('search', $list_types) && $result = $this->get_custom_page_conditional_settings('search')) {
            if (isset($result['list_content'])) {
              $title = $result['list_content'];
              $title = str_replace(array('{search_query}'), array(get_search_query()), $title);
            }
          }
        }
      }
    }

    if (is_tax()) {

      if ($settings['custom_condition'] == 'yes') {
        $tax        = get_queried_object();
        $list       = $settings['list'];
        $list_types = wp_list_pluck($list, 'list_type');
        if (in_array('custom_taxonomy', $list_types) && $result = $this->get_custom_page_conditional_settings('custom_taxonomy')) {
          if (isset($result['list_content'])) {
            $title = $result['list_content'];
            $title = str_replace(array('{taxonomy_name}'), array($tax->name), $title);
          }
        }
      }
    }

    if (is_post_type_archive()) {

      if ($settings['custom_condition'] == 'yes') {
        $archive_title = post_type_archive_title('', false);
        $list          = $settings['list'];
        $list_types    = wp_list_pluck($list, 'list_type');
        if (in_array('custom_archive', $list_types) && $result = $this->get_custom_page_conditional_settings('custom_archive')) {
          if (isset($result['list_content'])) {
            $title = $result['list_content'];
            $title = str_replace(array('{archive_name}'), array($archive_title), $title);
          }
        }
      }
    }

    return $title;
  }

  public function get_custom_page_conditional_settings($type = '') {
    $settings = $this->get_settings_for_display();

    if ($settings['custom_condition'] == 'yes') {
      $list       = $settings['list'];
      $list_types = wp_list_pluck($list, 'list_type');

      if (!in_array($type, $list_types)) {
        return false;
      }

      $key = array_search($type, array_column($list, 'list_type'));

      return isset($list[$key]) ? $list[$key] : false;
    }

    return false;
  }
}
