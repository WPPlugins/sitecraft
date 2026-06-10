<?php

namespace SiteCraft\Extensions;

/**
 *  Scroll to Top Elementor Site Setting
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Icons_Manager;
use Elementor\Plugin;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Sc_Scroll_To_Top class.
 */
class Sc_Scroll_To_Top extends Tab_Base {

  /**
   * Constructor
   */
  public function __construct($parent) {
    parent::__construct($parent);

    // Hook into wp_footer to render the button
    add_action('wp_footer', [$this, 'render_scroll_to_top']);

    // Enqueue scripts
    add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

    // Enqueue editor scripts
    add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_editor_scripts']);
  }

  public function get_id() {
    return 'sc-scroll-to-top';
  }

  public function get_title() {
    return esc_html__('Scroll to Top', 'sitecraft');
  }

  public function get_group() {
    return 'theme-style';
  }

  public function get_icon() {
    return 'sc-icon sci-scroll-to-top';
  }

  /**
   * Get kit setting value
   */
  private function get_setting($id, $default = '') {
    $kit      = Plugin::$instance->kits_manager->get_active_kit_for_frontend();
    $settings = $kit->get_settings();

    return $settings[$id] ?? $default;
  }

  /**
   * Check if we're in Elementor editor mode
   */
  private function is_editor_mode() {
    return Plugin::$instance->preview->is_preview_mode() || Plugin::$instance->editor->is_edit_mode();
  }

  /**
   * Enqueue Editor Scripts
   */
  public function enqueue_editor_scripts() {
    wp_enqueue_script(
      'sc-scroll-to-top-editor',
      SITECRAFT_ASSETS_URL . 'js/extensions/scroll-to-top-editor.min.js',
      ['jquery', 'elementor-editor'],
      SITECRAFT_VERSION,
      true
    );
  }

  /**
   * Enqueue Scripts and Styles
   */
  public function enqueue_scripts() {
    $is_enabled = $this->get_setting('sc_enable_scroll_to_top');

    // Only load when enabled or in editor
    if (empty($is_enabled) && !$this->is_editor_mode()) {
      return;
    }

    // Enqueue CSS
    wp_enqueue_style(
      'sc-scroll-to-top',
      SITECRAFT_ASSETS_URL . 'css/extensions/scroll-to-top.min.css',
      [],
      SITECRAFT_VERSION
    );

    // Enqueue JS
    wp_enqueue_script(
      'sc-scroll-to-top',
      SITECRAFT_ASSETS_URL . 'js/extensions/scroll-to-top.min.js',
      ['jquery'],
      SITECRAFT_VERSION,
      true
    );

    // Pass minimal settings
    $offset_setting = $this->get_setting('sc_scroll_to_top_offset');
    $offset         = (is_array($offset_setting) && isset($offset_setting['size']))
      ? absint($offset_setting['size'])
      : 300;

    wp_localize_script(
      'sc-scroll-to-top',
      'sitecraftScrollToTopSettings',
      [
        'offset'   => $offset,
        'layout'   => $this->get_setting('sc_scroll_to_top_layout', 'default'),
        'isEditor' => $this->is_editor_mode(),
      ]
    );
  }

  /**
   * Register controls tab
   */
  protected function register_tab_controls() {
    $this->start_controls_section(
      'section_' . $this->get_id(),
      [
        'label' => $this->get_title(),
        'tab'   => $this->get_id(),
      ]
    );
    $this->add_control(
      'sc_enable_scroll_to_top',
      [
        'type'      => Controls_Manager::SWITCHER,
        'label'     => esc_html__('Scroll to Top', 'sitecraft'),
        'default'   => '',
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_offset',
      [
        'label'       => esc_html__('Show After Scroll', 'sitecraft'),
        'type'        => Controls_Manager::SLIDER,
        'size_units'  => ['px'],
        'range'       => [
          'px' => [
            'min'  => 0,
            'max'  => 5000,
            'step' => 10,
          ],
        ],
        'default'     => [
          'unit' => 'px',
          'size' => 300,
        ],
        'description' => esc_html__('Button will appear after scrolling this many pixels', 'sitecraft'),
        'separator'   => 'before',
        'condition'   => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_layout',
      [
        'label'       => esc_html__('Layout', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'default'     => '',
        'label_block' => false,
        'options'     => [
          ''       => esc_html__('Default', 'sitecraft'),
          'circle' => esc_html__('Progress Circle', 'sitecraft'),
        ],
        'condition'   => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'scroll_to_icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'separator'   => 'before',
        'default'     => [
          'value'   => 'fas fa-arrow-up',
          'library' => 'fa-solid',
        ],
        'condition'   => ['sc_enable_scroll_to_top!' => ''],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'default'    => [
          'unit' => 'px',
          'size' => 18,
        ],
        'range'      => [
          'px' => [
            'min' => 10,
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
          '.sitecraft-addons .sc-scroll-icon svg' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => ['sc_enable_scroll_to_top!' => ''],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 45,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top'               => 'width: {{SIZE}}{{UNIT}};',
          '.sitecraft-addons .sc-scroll-to-top.layout-circle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 45,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'height: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!' => '',
          'sc_scroll_to_top_layout'  => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 5,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'border-radius: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!' => '',
          'sc_scroll_to_top_layout'  => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_position',
      [
        'label'       => esc_html__('Position', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'default'     => 'bottom-right',
        'label_block' => false,
        'options'     => [
          'bottom-left'  => esc_html__('Bottom Left', 'sitecraft'),
          'bottom-right' => esc_html__('Bottom Right', 'sitecraft'),
        ],
        'separator'   => 'before',
        'condition'   => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_position_bottom',
      [
        'label'      => esc_html__('Bottom', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          'em' => [
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
          ],
          '%'  => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 20,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'bottom: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_position_left',
      [
        'label'      => esc_html__('Left', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          'em' => [
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
          ],
          '%'  => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 20,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'left: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!'  => '',
          'sc_scroll_to_top_position' => 'bottom-left',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_position_right',
      [
        'label'      => esc_html__('Right', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', '%'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          'em' => [
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
          ],
          '%'  => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 20,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'right: {{SIZE}}{{UNIT}}',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!'  => '',
          'sc_scroll_to_top_position' => 'bottom-right',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_z_index',
      [
        'label'      => esc_html__('Z Index', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 9999,
            'step' => 10,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => 9999,
        ],
        'selectors'  => [
          '.sitecraft-addons .sc-scroll-to-top' => 'z-index: {{SIZE}}',
        ],
        'condition'  => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_progress_color',
      [
        'label'     => esc_html__('Progress Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '#ffffff',
        'selectors' => [
          '.sitecraft-addons .sc-scroll-to-top.layout-circle svg.progress-circle path' => 'stroke: {{VALUE}};',
        ],
        'separator' => 'before',
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
          'sc_scroll_to_top_layout'  => 'circle',
        ],
      ]
    );

    $this->start_controls_tabs('style_sc_scroll_tabs');
    $this->start_controls_tab(
      'style_sc_scroll_normal_tab',
      [
        'label'     => esc_html__('Normal', 'sitecraft'),
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '.sitecraft-addons .sc-scroll-to-top' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
        'separator' => 'before',
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '.sitecraft-addons .sc-scroll-to-top' => 'background-color: {{VALUE}}',
        ],
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'style_sc_scroll_hover_tab',
      [
        'label'     => esc_html__('Hover', 'sitecraft'),
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_icon_hover_color',
      [
        'label'     => esc_html__('Icon Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '.sitecraft-addons .sc-scroll-to-top:hover' => 'color: {{VALUE}}; fill: {{VALUE}}',
        ],
        'separator' => 'before',
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->add_control(
      'sc_scroll_to_top_hover_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '.sitecraft-addons .sc-scroll-to-top:hover' => 'background-color: {{VALUE}}',
        ],
        'condition' => [
          'sc_enable_scroll_to_top!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'sc_scroll_to_top_blend_mode',
      [
        'label'     => esc_html__('Blend Mode', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'normal',
        'options'   => [
          'normal'      => esc_html__('Normal', 'sitecraft'),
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
          '.sitecraft-addons .sc-scroll-to-top' => 'mix-blend-mode: {{VALUE}}',
        ],
        'condition' => ['sc_enable_scroll_to_top!' => ''],
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Render Scroll to Top Button
   */
  public function render_scroll_to_top() {
    $is_editor = $this->is_editor_mode();
    $enabled   = $this->get_setting('sc_enable_scroll_to_top');

    if (empty($enabled) && !$is_editor) {
      return;
    }

    $layout   = $this->get_setting('sc_scroll_to_top_layout', 'default');
    $position = $this->get_setting('sc_scroll_to_top_position', 'bottom-right');
    $offset   = $this->get_setting('sc_scroll_to_top_offset')['size'] ?? 300;
    $icon     = $this->get_setting('scroll_to_icon');

    $classes = [
      'sc-scroll-to-top',
      'layout-' . ($layout ?: 'default'),
      'position-' . $position,
      $enabled ? 'is-enabled' : 'is-disabled',
    ];
?>
    <div
      class="<?php echo esc_attr(implode(' ', $classes)); ?>"
      data-offset="<?php echo esc_attr($offset); ?>"
      role="button"
      tabindex="0"
      aria-label="<?php echo esc_attr__('Scroll to top', 'sitecraft'); ?>">

      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
      </svg>

      <span class="sc-scroll-icon">
        <?php if (!empty($icon)) {
          Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);
        } ?>
      </span>
    </div>
<?php
  }
}
