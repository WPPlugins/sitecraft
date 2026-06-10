<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Pagination Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Pagination extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-pagination';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-single'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['sitecraft-frontend', 'sc-post-meta'];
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
    $this->register_title_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_sc_section_content',
      [
        'label' => esc_html__('Settings', 'sitecraft'),
      ]
    );

    $this->add_control(
      'preset_style',
      [
        'label'   => esc_html__('Preset Style', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => '',
        'options' => [
          ''         => esc_html__('Default', 'sitecraft'),
          'layout-2' => esc_html__('Layout 2', 'sitecraft'),

        ],
      ]
    );
    $this->add_control(
      'show_title',
      [
        'label'        => esc_html__('Show Post Title', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Show', 'sitecraft'),
        'label_off'    => esc_html__('Hide', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'condition'    => ['preset_style' => ''],
      ]
    );

    // Previous
    $this->add_control(
      'enable_prev',
      [
        'label'        => esc_html__('Enable Prev', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'separator'    => 'before',
      ]
    );
    $this->add_control(
      'prev_title',
      [
        'label'       => esc_html__('Previous Label', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Previous Post', 'sitecraft'),
        'placeholder' => esc_html__('Type prev title', 'sitecraft'),
        'condition'   => ['enable_prev' => ['yes']],
      ]
    );
    $this->add_control(
      'prev_icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'condition'   => ['enable_prev' => ['yes']],
      ]
    );

    // Next
    $this->add_control(
      'enable_next',
      [
        'label'        => esc_html__('Enable Next', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'separator'    => 'before',
      ]
    );
    $this->add_control(
      'next_title',
      [
        'label'       => esc_html__('Next Label', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Next Post', 'sitecraft'),
        'placeholder' => esc_html__('Type next title', 'sitecraft'),
        'condition'   => ['enable_next' => ['yes']],
      ]
    );
    $this->add_control(
      'next_icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'condition'   => ['enable_next' => ['yes']],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_section_style',
      [
        'label' => esc_html__('Style', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'sc_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-paginate' => 'gap: {{SIZE}}{{UNIT}} !important;',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-paginate' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // Prev / Next
    $this->add_control(
      'prev_style_heading',
      [
        'label'     => esc_html__('Previous / Next', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'next_prev_typography',
        'selector' => '{{WRAPPER}} .next-prev',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'next_prev_border',
        'selector' => '{{WRAPPER}} .sc-post-paginate a',
      ]
    );
    $this->add_responsive_control(
      'next_prev_border_radius',
      [
        'label'      => esc_html__('Border radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-paginate a' => 'border-radius: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'next_prev_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 5,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-paginate a' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'next_prev_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 5,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .sc-post-paginate a' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'next_prev_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .next-prev' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_size',
      [
        'label'      => esc_html__('Icon Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .next-prev i, {{WRAPPER}} .next-prev svg' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('prev_style_tabs');
    $this->start_controls_tab(
      'prev_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'prev_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-paginate a *' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'prev_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-post-paginate a',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'prev_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'prev_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-paginate a:hover *' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'prev_hover_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .sc-post-paginate a:hover',
      ]
    );
    $this->add_control(
      'next_prev_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-paginate a:hover' => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }
  protected function register_title_style_controls() {
    // Title
    $this->start_controls_section(
      'section_title_style',
      [
        'label'     => esc_html__('Post Title', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'preset_style' => '',
          'show_title'   => 'yes',
        ],
      ]
    );
    $this->add_control(
      'title_style_heading',
      [
        'label'     => esc_html__('Title', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'title_typography',
        'selector' => '{{WRAPPER}} .title',
      ]
    );
    $this->add_control(
      'title_spacing',
      [
        'label'      => esc_html__('Spacing', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
        ],
      ]
    );

    $this->start_controls_tabs('title_style_tabs');
    $this->start_controls_tab(
      'title_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'title_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-paginate a .title' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'title_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'title_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-post-paginate a:hover .title' => 'color: {{VALUE}};',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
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

    $next_post = get_next_post();
    $pre_post  = get_previous_post();
    if (!$next_post && !$pre_post) {
      return;
    }
?>
    <nav class="sc-post-paginate <?php echo esc_attr($settings['preset_style']); ?>">
      <?php if ($settings['enable_prev'] == 'yes') { ?>
        <div class="post-previous">
          <?php if (!empty($pre_post)): ?>
            <a href="<?php echo esc_url(get_the_permalink($pre_post->ID)); ?>">
              <?php if ('yes' === $settings['show_title']) { ?>
                <h3 class="title"><?php echo esc_html(get_the_title($pre_post->ID)) ?></h3>
              <?php } ?>
              <span class="next-prev">
                <?php Icons_Manager::render_icon($settings['prev_icon'], ['aria-hidden' => 'true']);

                if (!empty($settings['prev_title'])) {
                  echo wp_kses_post($settings['prev_title']);
                } ?>
              </span>
            </a>
          <?php endif; ?>
        </div>
      <?php } ?>
      <?php if ($settings['enable_next'] == 'yes') { ?>
        <div class="post-next">
          <?php if (!empty($next_post)): ?>
            <a href="<?php echo esc_url(get_the_permalink($next_post->ID)); ?>">
              <?php if ('yes' === $settings['show_title']) { ?>
                <h3 class="title"><?php echo esc_html(get_the_title($next_post->ID)); ?></h3>
              <?php } ?>
              <span class="next-prev">
                <?php if (!empty($settings['next_title'])) {
                  echo wp_kses_post($settings['next_title']);
                }
                Icons_Manager::render_icon($settings['next_icon'], ['aria-hidden' => 'true']); ?>
              </span>
            </a>
          <?php endif; ?>
        </div>
      <?php } ?>
    </nav>
<?php

    Plugin::$instance->db->restore_current_post();
  }
}
