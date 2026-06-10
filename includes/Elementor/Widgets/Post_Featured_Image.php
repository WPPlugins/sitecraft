<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Post Feature Image Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Plugin;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Post_Featured_Image extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'post-featured-image';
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
        'label' => esc_html__('Thumbnail', 'sitecraft'),
      ]
    );
    $this->add_group_control(
      Group_Control_Image_Size::get_type(),
      [
        'name'    => 'thumbnail',
        'exclude' => ['custom'],
        'include' => [],
        'default' => 'large',
      ]
    );
    $this->add_responsive_control(
      'image_align',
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
        'toggle'    => true,
        'selectors' => [
          '{{WRAPPER}} .sc-f-image-wrapper' => 'text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_control(
      'link_type',
      [
        'label'     => esc_html__('Link', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'none',
        'options'   => [
          'none'     => esc_html__('None', 'sitecraft'),
          'post'     => esc_html__('Post URL', 'sitecraft'),
          'media'    => esc_html__('Media File', 'sitecraft'),
          'custom'   => esc_html__('Custom URL', 'sitecraft'),
          'lightbox' => esc_html__('Lightbox', 'sitecraft'),
        ],
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'custom_link',
      array(
        'label'       => esc_html__('Custom URL', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'dynamic'     => array(
          'active' => true,
        ),
        'placeholder' => 'https://your-link.com',
        'condition'   => array(
          'link_type' => 'custom',
        ),
      )
    );

    $this->add_control(
      'link_target',
      [
        'label'     => esc_html__('Open in New Tab', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'default'   => '',
        'condition' => [
          'link_type!' => ['none', 'custom', 'lightbox'],
        ],
      ]
    );
    $this->add_control(
      'link_nofollow',
      [
        'label'     => esc_html__('Add nofollow', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'default'   => '',
        'condition' => [
          'link_type!' => ['none', 'custom', 'lightbox'],
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_style_image',
      [
        'label' => esc_html__('Image', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'width',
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
      'max-width',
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
      'height',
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
      'object-fit',
      [
        'label'     => esc_html__('Object Fit', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'condition' => [
          'height[size]!' => '',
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
      'object-position',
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
          'height[size]!' => '',
          'object-fit'    => 'cover',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'image_border',
        'selector'  => '{{WRAPPER}} img',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'image_border_radius',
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
        'name'     => 'image_box_shadow',
        'exclude'  => [
          'box_shadow_position',
        ],
        'selector' => '{{WRAPPER}} img',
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
   * Get link attributes based on settings
   */
  protected function get_link_attributes() {
    $settings  = $this->get_settings_for_display();
    $link_type = isset($settings['link_type']) ? $settings['link_type'] : 'none';

    $link_data = [
      'url'        => '',
      'attributes' => [],
    ];

    // Return early if no link
    if ('none' === $link_type) {
      return $link_data;
    }

    // Get URL based on link type
    switch ($link_type) {
      case 'post':
        $link_data['url'] = get_permalink();
        break;

      case 'media':
        $attachment_id = get_post_thumbnail_id();
        if ($attachment_id) {
          $link_data['url']                                        = wp_get_attachment_url($attachment_id);
          $link_data['attributes']['data-elementor-open-lightbox'] = 'no';
        }
        break;

      case 'custom':
        if (!empty($settings['custom_link']['url'])) {
          $link_data['url'] = $settings['custom_link']['url'];
          // Handle custom link is_external and nofollow from URL control
          if (!empty($settings['custom_link']['is_external'])) {
            $link_data['attributes']['target'] = '_blank';
          }
          if (!empty($settings['custom_link']['nofollow'])) {
            $link_data['attributes']['rel'] = 'nofollow';
          }
        }
        break;

      case 'lightbox':
        $attachment_id = get_post_thumbnail_id();
        if ($attachment_id) {
          $link_data['url']                                             = wp_get_attachment_url($attachment_id);
          $link_data['attributes']['data-elementor-open-lightbox']      = 'yes';
          $link_data['attributes']['data-elementor-lightbox-slideshow'] = $this->get_id();
        }
        break;
    }

    // Add target attribute (for non-custom links)
    if ('custom' !== $link_type && !empty($settings['link_target']) && 'yes' === $settings['link_target']) {
      $link_data['attributes']['target'] = '_blank';
    }

    // Add nofollow attribute (for non-custom links)
    if ('custom' !== $link_type && !empty($settings['link_nofollow']) && 'yes' === $settings['link_nofollow']) {
      $rel                            = isset($link_data['attributes']['rel']) ? $link_data['attributes']['rel'] . ' nofollow' : 'nofollow';
      $link_data['attributes']['rel'] = $rel;
    }

    return $link_data;
  }

  /**
   * Render opening link tag
   */
  protected function render_link_open($link_data) {
    if (empty($link_data['url'])) {
      return;
    }

    echo '<a class="elementor-clickable" href="' . esc_url($link_data['url']) . '"';
    foreach ($link_data['attributes'] as $attr => $value) {
      echo ' ' . esc_attr($attr) . '="' . esc_attr($value) . '"';
    }
    echo '>';
  }

  /**
   * Render closing link tag
   */
  protected function render_link_close($link_data) {
    if (empty($link_data['url'])) {
      return;
    }

    echo '</a>';
  }

  /**
   * Render widget output on frontend.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();
    $this->switch_post();

    try {
      $post_id    = get_the_id();
      $image_size = isset($settings['thumbnail_size']) ? $settings['thumbnail_size'] : 'full';
      $link_data  = $this->get_link_attributes(); ?>

      <div class="sc-f-image-wrapper">
        <?php
        $this->render_link_open($link_data);
        echo get_the_post_thumbnail($post_id, $image_size, []);
        $this->render_link_close($link_data);
        ?>
      </div>
<?php } finally {
      Plugin::$instance->db->restore_current_post();
    }
  }
}
