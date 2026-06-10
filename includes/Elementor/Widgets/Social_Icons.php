<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Social Icons Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Social_Icons extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'social-icons';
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
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $repeater = new Repeater();
    $repeater->add_control(
      'social_icon',
      [
        'label'            => esc_html__('Icon', 'sitecraft'),
        'type'             => Controls_Manager::ICONS,
        'fa4compatibility' => 'social',
        'default'          => [
          'value'   => 'fab fa-wordpress',
          'library' => 'fa-brands',
        ],
        'recommended'      => [
          'fa-brands' => [
            'android',
            'apple',
            'behance',
            'bitbucket',
            'codepen',
            'delicious',
            'deviantart',
            'digg',
            'dribbble',
            'elementor',
            'facebook',
            'flickr',
            'foursquare',
            'free-code-camp',
            'github',
            'gitlab',
            'globe',
            'houzz',
            'instagram',
            'jsfiddle',
            'linkedin',
            'medium',
            'meetup',
            'mix',
            'mixcloud',
            'odnoklassniki',
            'pinterest',
            'product-hunt',
            'reddit',
            'shopping-cart',
            'skype',
            'slideshare',
            'snapchat',
            'soundcloud',
            'spotify',
            'stack-overflow',
            'steam',
            'telegram',
            'thumb-tack',
            'tripadvisor',
            'tumblr',
            'twitch',
            'twitter',
            'viber',
            'vimeo',
            'vk',
            'weibo',
            'weixin',
            'whatsapp',
            'wordpress',
            'xing',
            'yelp',
            'youtube',
            '500px',
          ],
          'fa-solid'  => [
            'envelope',
            'link',
            'rss',
          ],
        ],
      ]
    );
    $repeater->add_control(
      'link',
      [
        'label'       => esc_html__('Link', 'sitecraft'),
        'type'        => Controls_Manager::URL,
        'default'     => [
          'is_external' => 'true',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'placeholder' => 'https://your-link.com',
      ]
    );
    $repeater->start_controls_tabs('icon_style_tabs');
    $repeater->start_controls_tab(
      'icon_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $repeater->add_control(
      'item_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .custom {{CURRENT_ITEM}}.social' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $repeater->add_control(
      'item_icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .custom {{CURRENT_ITEM}}.social' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
        ],
      ]
    );
    $repeater->end_controls_tab();
    $repeater->start_controls_tab(
      'icon_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $repeater->add_control(
      'item_icon_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .custom {{CURRENT_ITEM}}.social:hover' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
      ]
    );
    $repeater->add_control(
      'item_icon_hover_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .custom {{CURRENT_ITEM}}.social::before' => 'background-color: {{VALUE}};',
          '{{WRAPPER}} .custom {{CURRENT_ITEM}}.social:hover'   => 'border-color: {{VALUE}};',
        ],
      ]
    );
    $repeater->end_controls_tab();
    $repeater->end_controls_tabs();

    $this->add_control(
      'sc_social_icons',
      [
        'label'       => esc_html__('Social Icons', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'default'     => [
          [
            'social_icon'              => ['value' => 'fab fa-facebook-f', 'library' => 'fa-brands'],
            'link'                     => ['url' => 'https://facebook.com'],
            'item_icon_color'          => '#ffffff',
            'item_icon_bg_color'       => '#3b5998',
            'item_icon_hover_color'    => '#ffffff',
            'item_icon_hover_bg_color' => '#3b5898e0',
          ],
          [
            'social_icon'              => ['value' => 'fab fa-twitter', 'library' => 'fa-brands'],
            'link'                     => ['url' => 'https://twitter.com'],
            'item_icon_color'          => '#ffffff',
            'item_icon_bg_color'       => '#1da1f2',
            'item_icon_hover_color'    => '#ffffff',
            'item_icon_hover_bg_color' => '#1da0f2d3',
          ],
          [
            'social_icon'              => ['value' => 'fab fa-youtube', 'library' => 'fa-brands'],
            'link'                     => ['url' => 'https://linkedin.com/'],
            'item_icon_color'          => '#ffffff',
            'item_icon_bg_color'       => '#cd201f',
            'item_icon_hover_color'    => '#ffffff',
            'item_icon_hover_bg_color' => '#cd1f1fd3',
          ],
        ],
        'title_field' => '<# var migrated = "undefined" !== typeof __fa4_migrated, social = ( "undefined" === typeof social ) ? false : social; #>{{{ elementor.helpers.getSocialNetworkNameFromIcon( social_icon, social, true, migrated, true ) }}}', //phpcs:ignore
      ]
    );
    $this->add_responsive_control(
      'align',
      [
        'label'     => esc_html__('Alignment', 'sitecraft'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'flex-start' => [
            'title' => esc_html__('Left', 'sitecraft'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center'     => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-text-align-center',
          ],
          'flex-end'   => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'   => 'flex-start',
        'separator' => 'before',
        'selectors' => [
          '{{WRAPPER}} .sc_socials' => 'justify-content: {{VALUE}}; align-items: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'direction',
      [
        'label'     => esc_html__('Direction', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'row',
        'options'   => [
          'row'    => esc_html__('Row', 'sitecraft'),
          'column' => esc_html__('Column', 'sitecraft'),
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_socials' => 'display: flex; flex-direction: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'color_mode',
      [
        'label'     => esc_html__('Color Mode', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'custom',
        'options'   => [
          'custom' => esc_html__('Custom Colors (Per Item)', 'sitecraft'),
          'global' => esc_html__('Global Colors', 'sitecraft'),
        ],
        'separator' => 'before',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      'section_style',
      [
        'label' => esc_html__('Icon', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'social_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 1000,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .social' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'social_height',
      [
        'label'      => esc_html__('Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 1000,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .social' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min' => 1,
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .social' => 'padding: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_spacing',
      [
        'label'     => esc_html__('Spacing', 'sitecraft'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .sc_socials' => 'gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_size',
      [
        'label'      => esc_html__('Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'separator'  => 'before',
        'range'      => [
          'px' => [
            'min' => 6,
            'max' => 300,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .social'     => 'font-size: {{SIZE}}{{UNIT}}',
          '{{WRAPPER}} .social svg' => 'max-width: {{SIZE}}{{UNIT}}',
        ],
      ]
    );

    $this->start_controls_tabs('social_style_tabs');
    $this->start_controls_tab(
      'social_style_normal_tab',
      [
        'label'     => esc_html__('Normal', 'sitecraft'),
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .global .social' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .global .social' => 'background-color: {{VALUE}};',
        ],
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'social_style_hover_tab',
      [
        'label'     => esc_html__('Hover', 'sitecraft'),
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'hover_icon_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .global a.social:hover, {{WRAPPER}} a.social:focus' => 'color: {{VALUE}}; fill: {{VALUE}};',
        ],
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'hover_icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .global .social::before' => 'background-color: {{VALUE}};',
        ],
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'hover_icon_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'condition' => [
          'icon_border_border!' => '',
        ],
        'selectors' => [
          '{{WRAPPER}} .global a.social:hover, {{WRAPPER}} a.social:focus' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_control(
      'hover_animation',
      [
        'label'     => esc_html__('Hover Animation', 'sitecraft'),
        'type'      => Controls_Manager::HOVER_ANIMATION,
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'icon_border',
        'selector'  => '{{WRAPPER}} .global .social',
        'separator' => 'before',
        'condition' => [
          'color_mode' => 'global',
        ],
      ]
    );
    $this->add_responsive_control(
      'icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 300,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .social' => 'border-radius: {{SIZE}}{{UNIT}};',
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

    $class_animation = '';

    if (!empty($settings['hover_animation'])) {
      $class_animation = ' elementor-animation-' . $settings['hover_animation'];
    }

    $this->add_render_attribute('wrapper', 'class', ['sc_socials', $settings['color_mode']]);
?>
    <ul <?php $this->print_render_attribute_string('wrapper'); ?>>
      <?php foreach ($settings['sc_social_icons'] as $index => $item) {

        $link_key = 'link_' . $index;

        $this->add_render_attribute($link_key, 'class', [
          'elementor-icon',
          'social',
          'social-icon-' . $class_animation,
          'elementor-repeater-item-' . $item['_id'],
        ]);
        $this->add_link_attributes($link_key, $item['link']);
      ?>
        <li>
          <a <?php $this->print_render_attribute_string($link_key); ?>>
            <span class="elementor-screen-only"><?php Icons_Manager::render_icon($item['social_icon'], ['aria-hidden' => 'true']); ?></span>
            <?php Icons_Manager::render_icon($item['social_icon'], ['aria-hidden' => 'true']); ?>
          </a>
        </li>
      <?php
      }
      ?>
    </ul>
<?php
  }
}
