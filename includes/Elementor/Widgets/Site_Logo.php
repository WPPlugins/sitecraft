<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Site Logo Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Site_Logo extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'site-logo';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-hf'];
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
    $this->register_logo_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_logo_style_controls();
    $this->register_caption_style_controls();
  }

  protected function register_logo_content_controls() {
    $this->start_controls_section(
      '_sc_section_tab',
      [
        'label' => esc_html__('Site Logo', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_logo_to',
      [
        'label'   => esc_html__('Logo', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'site_log',
        'options' => [
          'site_log' => esc_html__('Site Logo', 'sitecraft'),
          'custom'   => esc_html__('Custom Logo', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'sc_image',
      [
        'label'     => esc_html__('Choose Logo', 'sitecraft'),
        'type'      => Controls_Manager::MEDIA,
        'default'   => [
          'url' => Utils::get_placeholder_image_src(),
        ],
        'condition' => [
          'sc_logo_to' => 'custom',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Image_Size::get_type(),
      [
        'name'      => 'sc_image',
        // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `sc_image_size` and `sc_image_custom_dimension`.
        'default'   => 'full',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'sc_link_to',
      [
        'label'   => esc_html__('Link', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'site_url',
        'options' => [
          'none'     => esc_html__('None', 'sitecraft'),
          'site_url' => esc_html__('Site URL', 'sitecraft'),
          'custom'   => esc_html__('Custom URL', 'sitecraft'),
          'file'     => esc_html__('Media File', 'sitecraft'),
        ],
      ]
    );
    $this->add_control(
      'sc_link',
      [
        'label'      => esc_html__('Link', 'sitecraft'),
        'type'       => Controls_Manager::URL,
        'dynamic'    => [
          'active' => true,
        ],
        'condition'  => [
          'sc_link_to' => 'custom',
        ],
        'show_label' => false,
      ]
    );
    $this->add_control(
      'sc_open_lightbox',
      [
        'label'       => esc_html__('Lightbox', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'description' => sprintf(
          /* translators: 1: Link open tag, 2: Link close tag. */
          esc_html__('Manage your site’s lightbox settings in the %1$sLightbox panel%2$s.', 'sitecraft'),
          '<a href="javascript: $e.run( \'panel/global/open\' ).then( () => $e.route( \'panel/global/settings-lightbox\' ) )">',
          '</a>'
        ),
        'default'     => 'default',
        'options'     => [
          'default' => esc_html__('Default', 'sitecraft'),
          'yes'     => esc_html__('Yes', 'sitecraft'),
          'no'      => esc_html__('No', 'sitecraft'),
        ],
        'condition'   => [
          'sc_link_to' => 'file',
        ],
      ]
    );
    $this->add_control(
      'sc_caption_source',
      [
        'label'   => esc_html__('Caption Source', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'options' => [
          'none'       => esc_html__('None', 'sitecraft'),
          'attachment' => esc_html__('Attachment Caption', 'sitecraft'),
          'custom'     => esc_html__('Custom Caption', 'sitecraft'),
        ],
        'default' => 'none',
      ]
    );
    $this->add_control(
      'sc_caption',
      [
        'label'       => esc_html__('Caption', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'label_block' => true,
        'placeholder' => esc_html__('Type your caption here', 'sitecraft'),
        'condition'   => [
          'sc_caption_source' => 'custom',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_logo_style_controls() {
    $this->start_controls_section(
      '_sc_style_site_logo',
      [
        'label' => esc_html__('Site Logo', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'sc_alignment',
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
        'default' => 'left',
        'selectors' => [
          '{{WRAPPER}}' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_width',
      [
        'label'          => esc_html__('Width', 'sitecraft'),
        'type'           => Controls_Manager::SLIDER,
        'default'        => [
          'unit' => '%',
        ],
        'tablet_default' => [
          'unit' => '%',
        ],
        'mobile_default' => [
          'unit' => '%',
        ],
        'size_units'     => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'          => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 1000,
          ],
          'vw' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'      => [
          '{{WRAPPER}} img' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_max_width',
      [
        'label'          => esc_html__('Max Width', 'sitecraft'),
        'type'           => Controls_Manager::SLIDER,
        'default'        => [
          'unit' => '%',
        ],
        'tablet_default' => [
          'unit' => '%',
        ],
        'mobile_default' => [
          'unit' => '%',
        ],
        'size_units'     => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'range'          => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 1000,
          ],
          'vw' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'      => [
          '{{WRAPPER}} img' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vh', 'custom'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
          'vh' => [
            'min' => 1,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'sc_height[size]!' => '',
        ],
        'options'   => [
          ''        => esc_html__('Default', 'sitecraft'),
          'fill'    => esc_html__('Fill', 'sitecraft'),
          'cover'   => esc_html__('Cover', 'sitecraft'),
          'contain' => esc_html__('Contain', 'sitecraft'),
        ],
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} img' => 'object-fit: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_object-position',
      [
        'label'     => esc_html__('Object Position', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          'center center' => esc_html__('Center Center', 'sitecraft'),
          'center left'   => esc_html__('Center Left', 'sitecraft'),
          'center right'  => esc_html__('Center Right', 'sitecraft'),
          'top center'    => esc_html__('Top Center', 'sitecraft'),
          'top left'      => esc_html__('Top Left', 'sitecraft'),
          'top right'     => esc_html__('Top Right', 'sitecraft'),
          'bottom center' => esc_html__('Bottom Center', 'sitecraft'),
          'bottom left'   => esc_html__('Bottom Left', 'sitecraft'),
          'bottom right'  => esc_html__('Bottom Right', 'sitecraft'),
        ],
        'default'   => 'center center',
        'selectors' => [
          '{{WRAPPER}} img' => 'object-position: {{VALUE}};',
        ],
        'condition' => [
          'sc_height[size]!' => '',
          'sc_object-fit'    => 'cover',
        ],
      ]
    );

    $this->add_control(
      'separator_panel_style',
      [
        'type'  => Controls_Manager::DIVIDER,
        'style' => 'thick',
      ]
    );

    $this->start_controls_tabs('sc_logo_effects');
    $this->start_controls_tab(
      'sc_logo_normal',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_normal_opacity',
      [
        'label'     => esc_html__('Opacity', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max'  => 1,
            'min'  => 0.10,
            'step' => 0.01,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} img' => 'opacity: {{SIZE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Css_Filter::get_type(),
      [
        'name'     => 'sc_normal_css_filters',
        'selector' => '{{WRAPPER}} img',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'sc_logo_hover',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'sc_opacity_hover',
      [
        'label'     => esc_html__('Opacity', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'max'  => 1,
            'min'  => 0.10,
            'step' => 0.01,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}}:hover img' => 'opacity: {{SIZE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Css_Filter::get_type(),
      [
        'name'     => 'sc_css_filters_hover',
        'selector' => '{{WRAPPER}}:hover img',
      ]
    );
    $this->add_control(
      'sc_logo_hover_transition',
      [
        'label'     => esc_html__('Transition Duration', 'sitecraft') . ' (s)',
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min'  => 0,
            'max'  => 3,
            'step' => 0.1,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} img' => 'transition-duration: {{SIZE}}s',
        ],
      ]
    );
    $this->add_control(
      'sc_hover_animation',
      [
        'label' => esc_html__('Hover Animation', 'sitecraft'),
        'type'  => Controls_Manager::HOVER_ANIMATION,
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'sc_logo_border',
        'selector'  => '{{WRAPPER}} img',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'sc_logo_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'sc_logo_box_shadow',
        // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'exclude'  => [
          'box_shadow_position',
        ],
        'selector' => '{{WRAPPER}} img',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_caption_style_controls() {
    $this->start_controls_section(
      '_sc_style_caption',
      [
        'label'     => esc_html__('Caption', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'sc_image[url]!'     => '',
          'sc_caption_source!' => 'none',
        ],
      ]
    );
    $this->add_responsive_control(
      'sc_caption_align',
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
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .widget-image-caption' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'sc_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .widget-image-caption' => 'color: {{VALUE}};',
        ],
        'global'    => [
          'default' => Global_Colors::COLOR_TEXT,
        ],
      ]
    );
    $this->add_control(
      'sc_caption_background_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .widget-image-caption' => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'sc_caption_typography',
        'selector' => '{{WRAPPER}} .widget-image-caption',
        'global'   => [
          'default' => Global_Typography::TYPOGRAPHY_TEXT,
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Text_Shadow::get_type(),
      [
        'name'     => 'sc_caption_text_shadow',
        'selector' => '{{WRAPPER}} .widget-image-caption',
      ]
    );
    $this->add_control(
      'sc_caption_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .widget-image-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'sc_caption_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .widget-image-caption' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    $custom_logo_id = get_theme_mod('custom_logo');

    $has_caption = $this->has_caption($settings);

    $link = $this->get_link_url($settings);

    $elementClass = 'elementor-image sc_logo';

    if ($settings['sc_hover_animation']) {
      $elementClass .= ' elementor-animation-' . $settings['sc_hover_animation'];
    }

    $this->add_render_attribute('sc_wrapper_arg', 'class', $elementClass);

    if ($link) {
      $this->add_link_attributes('sc_link_arg', $link);

      $this->add_render_attribute('sc_link_arg', 'class', 'elementor-clickable');

      if ('file' === $settings['sc_link_to']) {
        $this->add_lightbox_data_attributes('sc_link_arg', $custom_logo_id, $settings['sc_open_lightbox']);
      }
    }
?>
    <div <?php echo esc_attr($this->print_render_attribute_string('sc_wrapper_arg')); ?>>

      <?php if ($has_caption): ?> <figure class="wp-caption"> <?php endif; ?>

        <?php if ($link): ?>
          <a <?php $this->print_render_attribute_string('sc_link_arg'); ?> aria-label="<?php echo esc_attr__('Site Logo', 'sitecraft'); ?>">
            <?php $this->get_site_logo($settings) ?>
          </a>
        <?php else: ?>
          <?php $this->get_site_logo($settings) ?>
        <?php endif; ?>

        <?php if ($has_caption): ?>
          <figcaption class="widget-image-caption wp-caption-text">
            <?php echo wp_kses_post($this->get_caption($settings)); ?>
          </figcaption>
        </figure>
      <?php endif; ?>
    </div>

<?php
  }

  protected function get_link_url($settings) {
    $custom_logo_id = get_theme_mod('custom_logo');
    $image          = wp_get_attachment_image_src($custom_logo_id, 'full');
    //for link type media file
    $media_url = '';
    if ('custom' === $settings['sc_logo_to']) {
      $media_url = $settings['sc_image']['url'];
    } else {
      if (!empty($custom_logo_id)) {
        $media_url = $image[0];
      } else {
        $media_url = Utils::get_placeholder_image_src();
      }
    }

    switch ($settings['sc_link_to']) {
      case 'none':
        return false;

      case 'custom':
        return (!empty($settings['sc_link']['url'])) ? $settings['sc_link'] : false;

      case 'site_url':
        return ['url' => esc_url(home_url('/')) ?? ''];

      default:
        return ['url' => $media_url];
    }
  }

  private function has_caption($settings) {
    return (!empty($settings['sc_caption_source']) && 'none' !== $settings['sc_caption_source']);
  }
  private function get_caption($settings) {
    $caption = '';
    if (!empty($settings['sc_caption_source'])) {
      switch ($settings['sc_caption_source']) {
        case 'attachment':
          $caption = wp_get_attachment_caption(get_theme_mod('custom_logo'));
          break;
        case 'custom':
          $caption = !Utils::is_empty($settings['sc_caption']) ? $settings['sc_caption'] : '';
      }
    }

    return $caption;
  }

  // Get the site logo
  private function get_site_logo($settings) {
    $html       = '';
    $image_size = isset($settings['sc_image_size']) ? $settings['sc_image_size'] : 'full';

    if ('custom' === $settings['sc_logo_to'] && !empty($settings['sc_image']['id'])) {
      // Custom logo via Elementor control
      $html .= Group_Control_Image_Size::get_attachment_image_html($settings, 'sc_image', 'sc_image');
    } else {
      // WordPress site logo
      $custom_logo_id = get_theme_mod('custom_logo');

      if (!empty($custom_logo_id)) {
        $html .= wp_get_attachment_image($custom_logo_id, $image_size);
      } else {
        // Fallback to placeholder
        $html .= sprintf(
          '<img src="%1$s" loading="lazy" alt="%2$s" />',
          esc_url(Utils::get_placeholder_image_src()),
          esc_attr(get_bloginfo('name'))
        );
      }
    }

    echo wp_kses_post($html);
  }
}
