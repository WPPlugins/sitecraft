<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Search No Result Elementor Widget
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
class Search_No_Result extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'search-no-result';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-search'];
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
    $this->register_controls_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */
    $this->register_style_controls();
  }

  protected function register_controls_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Content', 'sitecraft'),
      ]
    );
    $this->add_control(
      'important_note',
      [
        'type'        => Controls_Manager::NOTICE,
        'notice_type' => 'info',
        'dismissible' => true,
        'heading'     => esc_html__('Important Note:', 'sitecraft'),
        'content'     => esc_html__('Message will be shown when no search content is found.', 'sitecraft'),
      ]
    );
    $this->add_control(
      'search_text',
      [
        'label'       => esc_html__('Search Title', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => 'Nothing found!',
        'ai'          => [
          'active' => false,
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'label_block' => true,
      ]
    );
    $this->add_control(
      'dynamic_query_text',
      [
        'label'        => __('Use Dynamic Query Text', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => __('Yes', 'sitecraft'),
        'label_off'    => __('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
      ]
    );
    $this->add_control(
      'dynamic_format',
      [
        'label'     => __('Dynamic Text Format', 'sitecraft'),
        'type'      => Controls_Manager::TEXT,
        /* translators: %s: search term */
        'default'   => __('No results for "%s"', 'sitecraft'),
        'condition' => [
          'dynamic_query_text' => 'yes',
        ],
      ]
    );
    $this->add_control(
      'title_tag',
      [
        'label'   => esc_html__('HTML Tag', 'sitecraft'),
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
      'search_content',
      [
        'label'     => esc_html__('Search content', 'sitecraft'),
        'type'      => Controls_Manager::WYSIWYG,
        'default'   => 'It looks like nothing was found here. Maybe try a search?',
        'separator' => 'before',
        'dynamic'   => [
          'active' => false,
        ],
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
        'default'   => 'center',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}}' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      'title_style',
      [
        'label' => esc_html__('Title', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'typography',
        'selector' => '{{WRAPPER}} .sc-search-title',
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-title' => 'color: {{VALUE}};',
        ],
      ]
    );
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
          '{{WRAPPER}} .sc-search-title' => 'mix-blend-mode: {{VALUE}}',
        ],
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Stroke::get_type(),
      [
        'name'     => 'sc_title_text_stroke',
        'selector' => '{{WRAPPER}} .sc-search-title',
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_title_text_shadow',
        'selector' => '{{WRAPPER}} .sc-search-title',
      ]
    );

    $this->add_responsive_control(
      'sc_title_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
          '{{WRAPPER}} .sc-search-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();

    $this->start_controls_section(
      'content_style',
      [
        'label' => esc_html__('Content', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'q_typography',
        'selector' => '{{WRAPPER}} .sc-search-desc',
      ]
    );
    $this->add_control(
      'title_q_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-search-desc' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_title_q_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_title_q_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sc-search-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    /**
     * Detect preview/editor safely
     */
    $is_editor  = Plugin::$instance->editor->is_edit_mode();
    $is_preview = Plugin::$instance->preview->is_preview_mode();

    /**
     * Show only when:
     * - Editor/Preview (always visible)
     * - OR search page with NO results
     */
    if (!$is_editor && !$is_preview) {
      if (!is_search() || have_posts()) {
        return;
      }
    }

    /**
     * Dynamic Title Logic
     */
    $title_text = $settings['search_text'];

    if ($settings['dynamic_query_text'] === 'yes' && is_search()) {
      $query = get_search_query();

      if (!empty($query)) {
        $format     = $settings['dynamic_format'] ?: 'No results for "%s"';
        $title_text = sprintf($format, esc_html($query));
      }
    }

    /**
     * Wrapper
     */
    $this->add_render_attribute('wrapper', 'class', 'sc-search-no-result');

    /**
     * Title
     */
    $title_tag = Utils::validate_html_tag($settings['title_tag']);

    $this->add_render_attribute('title', 'class', 'sc-search-title');

    $title_html = sprintf(
      '<%1$s %2$s>%3$s</%1$s>',
      $title_tag,
      $this->get_render_attribute_string('title'),
      esc_html($title_text)
    );
?>

    <div <?php echo $this->get_render_attribute_string('wrapper'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by Elementor. ?>>

      <?php echo $title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above. ?>

      <div class="sc-search-desc">
        <?php echo wp_kses_post($this->parse_text_editor($settings['search_content'])); ?>
      </div>

    </div>
<?php
  }
}
