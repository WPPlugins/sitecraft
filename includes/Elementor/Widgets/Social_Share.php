<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Social Share Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.1
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Social_Share extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'social-share';
  }

  // Widget categories
  public function get_categories() {
    return ['sitecraft-single'];
  }

  // Styles dependencies
  public function get_style_depends(): array {
    $style_depends = ['sitecraft-frontend', 'sc-socials-share', 'widget-share-buttons', 'e-apple-webkit'];

    if (Icons_Manager::is_migration_allowed()) {
      $style_depends[] = 'elementor-icons-fa-solid';
      $style_depends[] = 'elementor-icons-fa-brands';
    }

    return $style_depends;
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['sitecraft-frontend'];
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  private static $networks_class_dictionary = [
    'pocket' => [
      'value' => 'fa fa-get-pocket',
    ],
    'email'  => [
      'value' => 'fa fa-envelope',
    ],
  ];

  private static $networks_icon_mapping = [
    'pocket' => [
      'value'   => 'fab fa-get-pocket',
      'library' => 'fa-brands',
    ],
    'email'  => [
      'value'   => 'fas fa-envelope',
      'library' => 'fa-solid',
    ],
    'print'  => [
      'value'   => 'fas fa-print',
      'library' => 'fa-solid',
    ],
  ];

  private static function get_network_icon_data($network_name) {
    $prefix  = 'fa ';
    $library = '';

    if (Icons_Manager::is_migration_allowed()) {
      if (isset(self::$networks_icon_mapping[$network_name])) {
        return self::$networks_icon_mapping[$network_name];
      }
      $prefix  = 'fab ';
      $library = 'fa-brands';
    }
    if (isset(self::$networks_class_dictionary[$network_name])) {
      return self::$networks_class_dictionary[$network_name];
    }

    return [
      'value'   => $prefix . 'fa-' . $network_name,
      'library' => $library,
    ];
  }

  // network list
  public static function get_networks() {
    return [
      'facebook'      => [
        'title'       => __('Facebook', 'sitecraft'),
        'has_counter' => true,
      ],
      'twitter'       => [
        'title' => __('Twitter', 'sitecraft'),
      ],
      'x-twitter'     => [
        'title' => __('X', 'sitecraft'),
      ],
      'linkedin'      => [
        'title'       => __('LinkedIn', 'sitecraft'),
        'has_counter' => true,
      ],
      'pinterest'     => [
        'title'       => __('Pinterest', 'sitecraft'),
        'has_counter' => true,
      ],
      'reddit'        => [
        'title'       => __('Reddit', 'sitecraft'),
        'has_counter' => true,
      ],
      'vk'            => [
        'title'       => __('VK', 'sitecraft'),
        'has_counter' => true,
      ],
      'odnoklassniki' => [
        'title'       => __('OK', 'sitecraft'),
        'has_counter' => true,
      ],
      'tumblr'        => [
        'title' => __('Tumblr', 'sitecraft'),
      ],
      'digg'          => [
        'title' => __('Digg', 'sitecraft'),
      ],
      'skype'         => [
        'title' => __('Skype', 'sitecraft'),
      ],
      'stumbleupon'   => [
        'title'       => __('StumbleUpon', 'sitecraft'),
        'has_counter' => true,
      ],
      'mix'           => [
        'title' => __('Mix', 'sitecraft'),
      ],
      'telegram'      => [
        'title' => __('Telegram', 'sitecraft'),
      ],
      'pocket'        => [
        'title'       => __('Pocket', 'sitecraft'),
        'has_counter' => true,
      ],
      'xing'          => [
        'title'       => __('XING', 'sitecraft'),
        'has_counter' => true,
      ],
      'whatsapp'      => [
        'title' => __('WhatsApp', 'sitecraft'),
      ],
      'email'         => [
        'title' => __('Email', 'sitecraft'),
      ],
      'print'         => [
        'title' => __('Print', 'sitecraft'),
      ],
      'threads'       => [
        'title' => __('Threads', 'sitecraft'),
      ],
    ];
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
      '_sc_share_buttons',
      [
        'label' => esc_html__('Share Buttons', 'sitecraft'),
      ]
    );

    $networks = self::get_networks();
    $options  = wp_list_pluck($networks, 'title');

    $repeater = new Repeater();
    $repeater->add_control(
      'network',
      [
        'label'   => esc_html__('Network', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'facebook',
        'options' => $options,
      ]
    );
    $repeater->add_control(
      'text',
      [
        'label'   => esc_html__('Custom Label', 'sitecraft'),
        'type'    => Controls_Manager::TEXT,
        'dynamic' => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'share_buttons',
      [
        'label'       => esc_html__('Share Buttons', 'sitecraft'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $repeater->get_controls(),
        'default'     => [
          ['network' => 'facebook'],
          ['network' => 'twitter'],
          ['network' => 'linkedin'],
        ],
        'title_field' => '{{{ text || network }}}',
      ]
    );

    $this->add_control(
      'view',
      [
        'label'        => esc_html__('View', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'options'      => [
          'icon-text' => esc_html__('Icon & Text', 'sitecraft'),
          'icon'      => esc_html__('Icon', 'sitecraft'),
          'text'      => esc_html__('Text', 'sitecraft'),
        ],
        'default'      => 'icon-text',
        'separator'    => 'before',
        'prefix_class' => 'elementor-share-buttons--view-',
        'render_type'  => 'template',
      ]
    );
    $this->add_control(
      'show_label',
      [
        'label'     => esc_html__('Label', 'sitecraft'),
        'type'      => Controls_Manager::SWITCHER,
        'label_on'  => esc_html__('Show', 'sitecraft'),
        'label_off' => esc_html__('Hide', 'sitecraft'),
        'default'   => 'yes',
        'condition' => [
          'view' => 'icon-text',
        ],
      ]
    );
    $this->add_control(
      'skin',
      [
        'label'        => esc_html__('Skin', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'options'      => [
          'gradient' => esc_html__('Gradient', 'sitecraft'),
          'minimal'  => esc_html__('Minimal', 'sitecraft'),
          'framed'   => esc_html__('Framed', 'sitecraft'),
          'boxed'    => esc_html__('Boxed Icon', 'sitecraft'),
          'flat'     => esc_html__('Flat', 'sitecraft'),
        ],
        'default'      => 'gradient',
        'prefix_class' => 'elementor-share-buttons--skin-',
      ]
    );
    $this->add_control(
      'shape',
      [
        'label'        => esc_html__('Shape', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'options'      => [
          'square'  => esc_html__('Square', 'sitecraft'),
          'rounded' => esc_html__('Rounded', 'sitecraft'),
          'circle'  => esc_html__('Circle', 'sitecraft'),
        ],
        'default'      => 'square',
        'prefix_class' => 'elementor-share-buttons--shape-',
      ]
    );
    $this->add_responsive_control(
      'columns',
      [
        'label'        => esc_html__('Columns', 'sitecraft'),
        'type'         => Controls_Manager::SELECT,
        'default'      => '0',
        'options'      => [
          '0' => esc_html__('Auto', 'sitecraft'),
          '1' => esc_html__('1', 'sitecraft'),
          '2' => esc_html__('2', 'sitecraft'),
          '3' => esc_html__('3', 'sitecraft'),
          '4' => esc_html__('4', 'sitecraft'),
          '5' => esc_html__('5', 'sitecraft'),
          '6' => esc_html__('6', 'sitecraft'),
        ],
        'prefix_class' => 'elementor-grid%s-',
      ]
    );
    $this->add_responsive_control(
      'alignment',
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
        'default'   => 'left',
        'condition' => [
          'columns' => '0',
        ],
        'selectors' => [
          '{{WRAPPER}}' => 'text-align: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_section();
  }
  protected function register_style_controls() {
    $this->start_controls_section(
      '_sc_share_buttons_style',
      [
        'label' => esc_html__('Share Buttons', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'column_gap',
      [
        'label'      => esc_html__('Columns Gap', 'elementor-pro'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'default'    => [
          'size' => 10,
        ],
        'selectors'  => [
          '{{WRAPPER}}'          => '--grid-side-margin: {{SIZE}}{{UNIT}}; --grid-column-gap: {{SIZE}}{{UNIT}}; --grid-row-gap: {{SIZE}}{{UNIT}}',
          '(tablet) {{WRAPPER}}' => '--grid-side-margin: {{SIZE}}{{UNIT}}; --grid-column-gap: {{SIZE}}{{UNIT}}',
          '(mobile) {{WRAPPER}}' => '--grid-side-margin: {{SIZE}}{{UNIT}}; --grid-column-gap: {{SIZE}}{{UNIT}}',
        ],
      ]
    );

    $this->add_responsive_control(
      'row_gap',
      [
        'label'      => esc_html__('Rows Gap', 'elementor-pro'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', 'em', 'rem', 'custom'],
        'default'    => [
          'size' => 10,
        ],
        'selectors'  => [
          '{{WRAPPER}}'          => '--grid-row-gap: {{SIZE}}{{UNIT}}; --grid-bottom-margin: {{SIZE}}{{UNIT}}',
          '(tablet) {{WRAPPER}}' => '--grid-row-gap: {{SIZE}}{{UNIT}}; --grid-bottom-margin: {{SIZE}}{{UNIT}}',
          '(mobile) {{WRAPPER}}' => '--grid-row-gap: {{SIZE}}{{UNIT}}; --grid-bottom-margin: {{SIZE}}{{UNIT}}',
        ],
      ]
    );

    $this->add_responsive_control(
      'button_size',
      [
        'label'     => esc_html__('Button Size', 'elementor-pro'),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
          'px' => [
            'min'  => 0.5,
            'max'  => 2,
            'step' => 0.05,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .elementor-share-btn' => 'font-size: calc({{SIZE}}{{UNIT}} * 10);',
        ],
      ]
    );

    $this->add_responsive_control(
      'icon_size',
      [
        'label'          => esc_html__('Icon Size', 'elementor-pro'),
        'type'           => Controls_Manager::SLIDER,
        'size_units'     => ['px', 'em', 'rem', 'custom'],
        'range'          => [
          'px'  => [
            'max' => 100,
          ],
          'em'  => [
            'max' => 10,
          ],
          'rem' => [
            'max' => 10,
          ],
        ],
        'default'        => [
          'unit' => 'em',
        ],
        'tablet_default' => [
          'unit' => 'em',
        ],
        'mobile_default' => [
          'unit' => 'em',
        ],
        'selectors'      => [
          '{{WRAPPER}} .elementor-share-btn__icon' => '--e-share-buttons-icon-size: {{SIZE}}{{UNIT}};',
        ],
        'condition'      => [
          'view!' => 'text',
        ],
      ]
    );

    $this->add_responsive_control(
      'button_height',
      [
        'label'          => esc_html__('Button Height', 'elementor-pro'),
        'type'           => Controls_Manager::SLIDER,
        'size_units'     => ['px', 'em', 'rem', 'vh', 'custom'],
        'range'          => [
          'px'  => [
            'max' => 100,
          ],
          'em'  => [
            'max' => 10,
          ],
          'rem' => [
            'max' => 10,
          ],
        ],
        'default'        => [
          'unit' => 'em',
        ],
        'tablet_default' => [
          'unit' => 'em',
        ],
        'mobile_default' => [
          'unit' => 'em',
        ],
        'selectors'      => [
          '{{WRAPPER}} .elementor-share-btn' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->add_responsive_control(
      'border_size',
      [
        'label'      => esc_html__('Border Width', 'elementor-pro'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
        'default'    => [
          'size' => 2,
        ],
        'range'      => [
          'px'  => [
            'max' => 20,
          ],
          'em'  => [
            'max' => 2,
          ],
          'rem' => [
            'max' => 2,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .elementor-share-btn' => 'border-width: {{SIZE}}{{UNIT}};',
        ],
        'condition'  => [
          'skin' => ['framed', 'boxed'],
        ],
      ]
    );

    $this->add_control(
      'color_source',
      [
        'label'        => esc_html__('Color', 'elementor-pro'),
        'type'         => Controls_Manager::SELECT,
        'options'      => [
          'official' => esc_html__('Official', 'elementor-pro'),
          'custom'   => esc_html__('Custom', 'elementor-pro'),
        ],
        'default'      => 'official',
        'prefix_class' => 'elementor-share-buttons--color-',
        'separator'    => 'before',
      ]
    );

    $this->start_controls_tabs(
      'tabs_button_style',
      [
        'condition' => [
          'color_source' => 'custom',
        ],
      ]
    );

    $this->start_controls_tab(
      'tab_button_normal',
      [
        'label' => esc_html__('Normal', 'elementor-pro'),
      ]
    );

    $this->add_control(
      'primary_color',
      [
        'label'     => esc_html__('Primary Color', 'elementor-pro'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}}' => '--e-share-buttons-primary-color: {{VALUE}}',
        ],
      ]
    );

    $this->add_control(
      'secondary_color',
      [
        'label'     => esc_html__('Secondary Color', 'elementor-pro'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}}' => '--e-share-buttons-secondary-color: {{VALUE}}',
        ],
        'separator' => 'after',
        'condition' => [
          'skin!' => 'framed',
        ],
      ]
    );

    $this->end_controls_tab();

    $this->start_controls_tab(
      'tab_button_hover',
      [
        'label' => esc_html__('Hover', 'elementor-pro'),
      ]
    );

    $this->add_control(
      'primary_color_hover',
      [
        'label'     => esc_html__('Primary Color', 'elementor-pro'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .elementor-share-btn:hover' => '--e-share-buttons-primary-color: {{VALUE}}',
        ],
      ]
    );

    $this->add_control(
      'secondary_color_hover',
      [
        'label'     => esc_html__('Secondary Color', 'elementor-pro'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .elementor-share-btn:hover' => '--e-share-buttons-secondary-color: {{VALUE}}',
        ],
        'separator' => 'after',
      ]
    );

    $this->end_controls_tab();

    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'typography',
        'selector' => '{{WRAPPER}} .elementor-share-btn__title',
        'exclude'  => ['line_height'],
      ]
    );

    $this->add_control(
      'text_padding',
      [
        'label'      => esc_html__('Text Padding', 'elementor-pro'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} a.elementor-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
        'condition'  => [
          'view' => 'text',
        ],
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Generated links
   */
  public function get_generated_link($vendor) {
    $url = '#';

    if ($vendor == 'facebook') {
      $url = add_query_arg(array(
        'u' => get_the_permalink(),
      ), 'https://www.facebook.com/sharer/sharer.php');
    }

    if ($vendor == 'twitter') {
      $url = add_query_arg(array(
        'url'  => get_the_permalink(),
        'text' => get_the_title(),
      ), 'https://twitter.com/intent/tweet');
    }

    if ($vendor == 'linkedin') {
      $url = add_query_arg(array(
        'url'     => get_the_permalink(),
        'mini'    => true,
        'title'   => get_the_title(),
        'summary' => get_the_title(),
        'source'  => get_the_permalink(),
      ), 'https://www.linkedin.com/shareArticle');
    }

    if ($vendor == 'pinterest') {
      $url = add_query_arg(array(
        'media'       => get_the_post_thumbnail_url(get_the_ID(), 'full'),
        'url'         => get_the_permalink(),
        'description' => get_the_title(),
      ), 'https://pinterest.com/pin/create/button/');
    }

    if ($vendor == 'reddit') {
      $url = add_query_arg(array(
        'url'   => get_the_permalink(),
        'title' => get_the_title(),
      ), 'https://www.reddit.com/submit');
    }

    if ($vendor == 'tumblr') {
      $url = add_query_arg(array(
        'url'  => get_the_permalink(),
        'name' => get_the_title(),
      ), 'https://www.tumblr.com/share/link');
    }

    if ($vendor == 'blogger') {
      $url = add_query_arg(array(
        'u' => get_the_permalink(),
        'n' => get_the_title(),
      ), 'https://www.blogger.com/blog-this.g');
    }

    return $url;
  }

  /**
   * Render widget output.
   */
  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    if (empty($settings['share_buttons'])) {
      return;
    }

    $this->add_render_attribute('wrapper', 'class', 'elementor-grid');
    $this->add_render_attribute('item_wrapper', 'class', 'elementor-grid-item');

    if (count($settings['share_buttons']) > 1) {
      $this->add_render_attribute('wrapper', 'role', 'list');
      $this->add_render_attribute('item_wrapper', 'role', 'listitem');
    }

    $show_text = 'text' === $settings['view'] || 'yes' === $settings['show_label'];
?>
    <div <?php $this->print_render_attribute_string('wrapper'); ?>>
      <?php
      $networks_data = self::get_networks();

      foreach ($settings['share_buttons'] as $index => $button):
        $network_name = $button['network'];

        // A deprecated network.
        if (!isset($networks_data[$network_name])) {
          continue;
        }

        $this->add_render_attribute(
          'item_link_' . $index,
          [
            'class'      => ['elementor-share-btn', 'elementor-share-btn_' . $network_name],
            'role'       => 'button',
            'tabindex'   => '0',
            'aria-label' => sprintf(esc_attr__('Share on %s', 'sitecraft'), esc_attr($network_name)),
          ]
        );
      ?>
        <div <?php $this->print_render_attribute_string('item_wrapper'); ?>>
          <a <?php $this->print_render_attribute_string('item_link_' . $index); ?>
            href="<?php echo esc_url(self::get_share_url($network_name)); ?>"
            target="_blank" rel="noopener noreferrer">
            <?php if ('icon' === $settings['view'] || 'icon-text' === $settings['view']): ?>
              <span class="elementor-share-btn__icon">
                <?php self::render_share_icon($network_name); ?>
              </span>
            <?php endif; ?>

            <?php if ($show_text): ?>
              <div class="elementor-share-btn__text">
                <?php if ('yes' === $settings['show_label'] || 'text' === $settings['view']): ?>
                  <span class="elementor-share-btn__title">
                    <?php
                    // PHPCS - the main text of a widget should not be escaped.
                    echo $button['text'] ? $button['text'] : $networks_data[$network_name]['title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>
                  </span>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

<?php
  }

  private static function render_share_icon($network_name) {
    $network_icon_data = self::get_network_icon_data($network_name);

    if (empty($network_icon_data)) {
      return;
    }
    // Render as SVG or fallback <i>
    if (!empty($network_icon_data['library']) && 'svg' === $network_icon_data['library']) {
      // SVG-based icon (if you store SVG icons)
      $icon = Icons_Manager::render_icon($network_icon_data, ['aria-hidden' => 'true']);
    } else {
      // Fallback for font-based icon (Font Awesome etc.)
      $icon = sprintf('<i class="%s" aria-hidden="true"></i>', esc_attr($network_icon_data['value']));
    }
    Utils::print_unescaped_internal_string($icon);
  }

  private static function get_share_url($network_name) {
    $url     = urlencode(get_permalink());
    $title   = urlencode(get_the_title());
    $image   = wp_get_attachment_url(get_post_thumbnail_id());
    $excerpt = urlencode(wp_strip_all_tags(get_the_excerpt()));

    switch ($network_name) {
      case 'facebook':
        return 'https://www.facebook.com/sharer/sharer.php?u=' . $url;

      case 'twitter':
      case 'x-twitter':
        return 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title;

      case 'linkedin':
        return 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url;

      case 'pinterest':
        return 'https://pinterest.com/pin/create/button/?url=' . $url . '&media=' . urlencode($image) . '&description=' . $title;

      case 'reddit':
        return 'https://www.reddit.com/submit?url=' . $url . '&title=' . $title;

      case 'vk':
        return 'https://vk.com/share.php?url=' . $url . '&title=' . $title . '&image=' . urlencode($image);

      case 'odnoklassniki':
        return 'https://connect.ok.ru/offer?url=' . $url . '&title=' . $title;

      case 'tumblr':
        return 'https://www.tumblr.com/widgets/share/tool?canonicalUrl=' . $url . '&title=' . $title;

      case 'digg':
        return 'https://digg.com/submit?url=' . $url . '&title=' . $title;

      case 'skype':
        return 'https://web.skype.com/share?url=' . $url . '&text=' . $title;

      case 'stumbleupon':
        return 'https://www.stumbleupon.com/submit?url=' . $url . '&title=' . $title;

      case 'mix':
        return 'https://mix.com/add?url=' . $url;

      case 'telegram':
        return 'https://t.me/share/url?url=' . $url . '&text=' . $title;

      case 'pocket':
        return 'https://getpocket.com/save?url=' . $url . '&title=' . $title;

      case 'xing':
        return 'https://www.xing.com/spi/shares/new?url=' . $url;

      case 'whatsapp':
        return 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url;

      case 'email':
        return 'mailto:?subject=' . $title . '&body=' . $url;

      case 'print':
        return 'javascript:window.print()';

      case 'threads':
        // Threads doesn’t have official share links; fallback to URL copy
        return $url;

      default:
        return $url;
    }
  }
}
