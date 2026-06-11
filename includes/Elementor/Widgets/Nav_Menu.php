<?php

namespace TSCraft\Elementor\Widgets;

/**
 * Nav Menu Elementor Widget
 *
 * @package SiteCraft
 * @since 1.0.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;
use TSCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;
use TSCraft\Elementor\Widgets\Nav_Menu\Sc_Menu_Walker;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Nav_Menu extends Widget_Base {

  use SiteCraft_Widget_Trait;

  // Get widget key
  public function get_widget_key() {
    return 'nav-menu';
  }

  // Widget categories
  public function get_categories() {
    return ['tscraft-hf'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['tscraft-frontend', 'sc-nav-menu'];
  }

  // Scripts dependencies.
  public function get_script_depends() {
    return ['tscraft-frontend', 'sc-nav-menu'];
  }

  protected function is_dynamic_content(): bool {
    return false;
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  // get menu
  public function get_menus() {
    $list  = [];
    $menus = wp_get_nav_menus();
    foreach ($menus as $menu) {
      $list[$menu->slug] = $menu->name;
    }

    return $list;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_menu_settings_controls();
    $this->register_mobile_menu_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_desktop_menu_item_style();
    $this->register_desktop_submenu_item_style();
    $this->register_submenu_indicator_style();
    $this->register_hover_pointer_style();
    $this->register_mobile_menu_style();
    $this->register_hamburger_style();
    $this->register_mobile_menu_close_style();
    $this->register_mobile_menu_back_style();
  }

  protected function register_menu_settings_controls() {
    $this->start_controls_section(
      '_sc_menu_settings',
      [
        'label' => esc_html__('Menu Settings', 'sitecraft'),
      ]
    );

    $menus = $this->get_menus();

    if (!empty($menus)) {
      $this->add_control(
        'nav_menu',
        [
          'label'        => esc_html__('Select menu', 'sitecraft'),
          'type'         => Controls_Manager::SELECT,
          'options'      => $this->get_menus(),
          'default'      => array_keys($menus)[0],
          'save_default' => true,
          'description'  => sprintf(
            /* translators: %s: Menus screen link. */
            __('Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'sitecraft'),
            admin_url('nav-menus.php')
          ),
        ]
      );
    } else {
      $this->add_control(
        'menu',
        [
          'type'       => Controls_Manager::ALERT,
          'alert_type' => 'danger',
          'content'    => sprintf(
            /* translators: %s: Menus screen link. */
            __('<strong>There are no menus in your site.</strong><br>Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'sitecraft'),
            admin_url('nav-menus.php?action=edit&menu=0')
          ),
        ]
      );
    }
    $this->add_control(
      'submenu_indicator',
      [
        'label'       => esc_html__('Submenu Indicator', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-angle-down',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->add_control(
      'innersubmenu_indicator_icon',
      [
        'label'       => esc_html__('Inner Submenu Indicator', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-angle-right',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->add_control(
      'menu_layout',
      [
        'label'       => esc_html__('Layout', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'label_block' => false,
        'options'     => [
          'horizontal' => esc_html__('Horizontal', 'sitecraft'),
          'vertical'   => esc_html__('Vertical', 'sitecraft'),
        ],
        'default'     => 'horizontal',
      ]
    );
    $this->add_responsive_control(
      'menu_alignment',
      [
        'label'       => esc_html__('Menu Alignment', 'sitecraft'),
        'type'        => Controls_Manager::CHOOSE,
        'label_block' => false,
        'default'     => '',
        'options'     => [
          'flex-start'    => [
            'title' => esc_html__('Start', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-start-h',
          ],
          'center'        => [
            'title' => esc_html__('Center', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-center-h',
          ],
          'flex-end'      => [
            'title' => esc_html__('End', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-end-h',
          ],
          'space-between' => [
            'title' => esc_html__('Space Between', 'sitecraft'),
            'icon'  => 'eicon-flex eicon-align-stretch-h',
          ],
        ],
        'default'     => 'flex-start',
        'selectors'   => [
          '{{WRAPPER}} .sc-nav-menu-nav' => 'justify-content: {{VALUE}};',
        ],
        'condition'   => ['menu_layout' => 'horizontal'],
      ]
    );
    $this->add_control(
      'menu_hover_pointer',
      [
        'label'       => esc_html__('Hover Pointer', 'sitecraft'),
        'description' => esc_html__('Apply on desktop menu first depth', 'sitecraft'),
        'type'        => Controls_Manager::SELECT,
        'options'     => [
          ''             => esc_html__('None', 'sitecraft'),
          'dot'          => esc_html__('Dot', 'sitecraft'),
          'underline'    => esc_html__('Underline', 'sitecraft'),
          'overline'     => esc_html__('Overline', 'sitecraft'),
          'line-through' => esc_html__('Line Through', 'sitecraft'),
          'flip'         => esc_html__('Flip', 'sitecraft'),
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_mobile_menu_controls() {
    $this->start_controls_section(
      '_sc_mobile_menu_settings',
      [
        'label' => esc_html__('Mobile Menu Settings', 'sitecraft'),
      ]
    );
    $this->add_control(
      'hamburger_icon',
      [
        'label'       => esc_html__('Hamburger Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-bars',
          'library' => 'fa-solid',
        ],
      ]
    );
    $this->add_control(
      'mobile_close',
      [
        'label'       => esc_html__('Close Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'skin'        => 'inline',
        'label_block' => false,
        'default'     => [
          'value'   => 'fas fa-times',
          'library' => 'fa-solid',
        ],
      ]
    );

    $dropdown_options = [
      ''    => esc_html__('None', 'sitecraft'),
      'all' => esc_html__('All', 'sitecraft'),
    ];

    $excluded_breakpoints = [
      'widescreen',
    ];

    foreach (Plugin::$instance->breakpoints->get_active_breakpoints() as $breakpoint_key => $breakpoint_instance) {
      // Exclude the larger breakpoints from the dropdown selector.
      if (in_array($breakpoint_key, $excluded_breakpoints, true)) {
        continue;
      }
      $dropdown_options[$breakpoint_key] = sprintf(
        /* translators: 1: Breakpoint label, 2: `>` character, 3: Breakpoint value. */
        esc_html__('%1$s (%2$s %3$dpx)', 'sitecraft'),
        $breakpoint_instance->get_label(),
        '>',
        $breakpoint_instance->get_value()
      );
    }

    $this->add_control(
      'mobile_menu_breakpoint',
      [
        'label'              => esc_html__('Breakpoint', 'sitecraft'),
        'type'               => Controls_Manager::SELECT,
        'separator'          => 'before',
        'description'        => esc_html__('Note: Choose at which breakpoint Mobile Menu will Show.', 'sitecraft'),
        'options'            => $dropdown_options,
        'frontend_available' => true,
        'default'            => 'mobile',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_desktop_menu_item_style() {
    $this->start_controls_section(
      '_sc_desktop_menu_item_style',
      [
        'label' => esc_html__('Desktop Menu Item', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'desktop_menu_item_typography',
        'selector' => '{{WRAPPER}} .desktop-menu-active .menu-item a',
      ]
    );
    $this->add_responsive_control(
      'desktop_menu_item_gap',
      [
        'label'      => esc_html__('Gap', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 100,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sc-nav-menu-nav' => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'desktop_menu_item_border',
        'selector' => '{{WRAPPER}} .desktop-menu-active .menu-item a',
      ]
    );
    $this->add_responsive_control(
      'desktop_menu_item_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .menu-item a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'desktop_menu_item_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .menu-item a.sc-nav-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('desktop_menu_item_style_tabs');
    $this->start_controls_tab(
      'desktop_menu_item_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_menu_item_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .menu-item a' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_menu_item_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .menu-item a',
      ]
    );
    $this->end_controls_tab();

    //hover
    $this->start_controls_tab(
      'desktop_menu_item_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_menu_item_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .menu-item:hover > a, {{WRAPPER}} .desktop-menu-active .menu-item:focus > a' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_menu_item_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .menu-item:hover > a, {{WRAPPER}} .desktop-menu-active .menu-item:focus > a',
      ]
    );
    $this->add_control(
      'desktop_menu_item_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .menu-item:hover > a, {{WRAPPER}} .desktop-menu-active .menu-item:focus > a' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'desktop_menu_item_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();

    //active
    $this->start_controls_tab(
      'desktop_menu_item_style_active_tab',
      [
        'label' => esc_html__('Active', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_menu_item_active_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .menu-item.current-menu-item > a' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_menu_item_active_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .menu-item.current-menu-item > a',
      ]
    );
    $this->add_control(
      'desktop_menu_item_active_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .menu-item.current-menu-item > a' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'desktop_menu_item_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_desktop_submenu_item_style() {
    $this->start_controls_section(
      '_sc_desktop_submenu_item_style',
      [
        'label' => esc_html__('Desktop Submenu Item', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'desktop_submenu_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 500,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_submenu_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'desktop_submenu_border',
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu',
      ]
    );
    $this->add_responsive_control(
      'desktop_submenu_padding',
      [
        'label'      => esc_html__('Wrapper Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'desktop_submenu_border_radius',
      [
        'label'      => esc_html__('Wrapper Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'after',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'desktop_submenu_heading',
      [
        'label'     => esc_html__('Submenu Items', 'sitecraft'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'desktop_submenu_item_typography',
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'desktop_submenu_item_border',
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a',
      ]
    );
    $this->add_responsive_control(
      'desktop_submenu_item_padding',
      [
        'label'      => esc_html__('Item Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'desktop_submenu_item_border_radius',
      [
        'label'      => esc_html__('Item Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('desktop_submenu_item_style_tabs');
    $this->start_controls_tab(
      'desktop_submenu_item_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_submenu_item_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_submenu_item_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a',
      ]
    );
    $this->end_controls_tab();

    //hover
    $this->start_controls_tab(
      'desktop_submenu_item_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_submenu_item_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:hover, {{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_submenu_item_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:hover, {{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:focus',
      ]
    );
    $this->add_control(
      'desktop_submenu_item_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:hover, {{WRAPPER}} .desktop-menu-active .sub-menu .menu-item a:focus' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'desktop_submenu_item_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();

    //active
    $this->start_controls_tab(
      'desktop_submenu_item_style_active_tab',
      [
        'label' => esc_html__('Active', 'sitecraft'),
      ]
    );
    $this->add_control(
      'desktop_submenu_item_active_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item.current-menu-item > a' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'desktop_submenu_item_active_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item.current-menu-item > a',
      ]
    );
    $this->add_control(
      'desktop_submenu_item_active_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .desktop-menu-active .sub-menu .menu-item.current-menu-item > a' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'desktop_submenu_item_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_submenu_indicator_style() {
    $this->start_controls_section(
      '_sc_submenu_indicator_style',
      [
        'label' => esc_html__('Submenu Indicator', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'submenu_indicator_size',
      [
        'label'      => esc_html__('Font Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'selectors'  => [
          '{{WRAPPER}} .sc-submenu-indicator' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'submenu_indicator_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-submenu-indicator' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  protected function register_mobile_menu_style() {
    $this->start_controls_section(
      '_sc_mobile_menu_style',
      [
        'label' => esc_html__('Mobile Menu', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'mobile_menu_position',
      [
        'label'       => esc_html__('Position', 'sitecraft'),
        'type'        => Controls_Manager::CHOOSE,
        'label_block' => false,
        'options'     => [
          'left'  => [
            'title' => esc_html__('left', 'sitecraft'),
            'icon'  => 'eicon-h-align-left',
          ],
          'right' => [
            'title' => esc_html__('Right', 'sitecraft'),
            'icon'  => 'eicon-h-align-right',
          ],
        ],
        'default'     => 'right',
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_width',
      [
        'label'      => esc_html__('Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min' => 0,
            'max' => 500,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} .mobile-menu-active .sc-nav-menu-container' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'      => 'mobile_menu_background',
        'types'     => ['classic', 'gradient'],
        'separator' => 'after',
        'selector'  => '{{WRAPPER}} .mobile-menu-active .sc-nav-menu-container, {{WRAPPER}} .mobile-menu-active .menu-item-has-children .sub-menu',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'mobile_menu_item_typography',
        'selector' => '{{WRAPPER}} .mobile-menu-active .menu-item a',
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'mobile_menu_item_border',
        'selector' => '{{WRAPPER}} .mobile-menu-active .menu-item a, {{WRAPPER}} .mobile-menu-active .menu-item-has-children .sub-menu .menu-item a',
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_item_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .mobile-menu-active .menu-item a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('mobile_menu_item_style_tabs');
    $this->start_controls_tab(
      'mobile_menu_item_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_item_text_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .mobile-menu-active .menu-item a' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_item_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .mobile-menu-active .menu-item a',
      ]
    );
    $this->end_controls_tab();

    // hover
    $this->start_controls_tab(
      'mobile_menu_item_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_item_hover_color',
      [
        'label'     => esc_html__('Text Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .mobile-menu-active .menu-item a:hover, {{WRAPPER}} .mobile-menu-active .menu-item a:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_item_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .mobile-menu-active .menu-item a:hover, {{WRAPPER}} .mobile-menu-active .menu-item a:focus',
      ]
    );
    $this->add_control(
      'mobile_menu_item_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .mobile-menu-active .menu-item a:hover, {{WRAPPER}} .mobile-menu-active .menu-item a:focus' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'mobile_menu_item_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_hamburger_style() {
    $this->start_controls_section(
      '_sc_hamburger_style',
      [
        'label' => esc_html__('Hamburger', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'hamburger_size',
      [
        'label'      => esc_html__('Font Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-hamburger' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'hamburger_border',
        'selector' => '{{WRAPPER}} .sc-menu-hamburger',
      ]
    );
    $this->add_responsive_control(
      'hamburger_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-hamburger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'hamburger_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-hamburger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('hamburger_style_tabs');
    $this->start_controls_tab(
      'hamburger_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'hamburger_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc-menu-hamburger' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'hamburger_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc-menu-hamburger',
      ]
    );
    $this->end_controls_tab();

    // hover
    $this->start_controls_tab(
      'hamburger_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'hamburger_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-menu-hamburger:hover, {{WRAPPER}} .sc-menu-hamburger:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'hamburger_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc-menu-hamburger:hover, {{WRAPPER}} .sc-menu-hamburger:focus',
      ]
    );
    $this->add_control(
      'hamburger_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-menu-hamburger:hover, {{WRAPPER}} .sc-menu-hamburger:focus' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'hamburger_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_mobile_menu_close_style() {
    $this->start_controls_section(
      '_sc_mobile_menu_close_style',
      [
        'label' => esc_html__('Mobile Menu Close', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_close_size',
      [
        'label'      => esc_html__('Font Size', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-close' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'mobile_menu_close_border',
        'selector' => '{{WRAPPER}} .sc-menu-close',
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_close_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-close' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_close_margin',
      [
        'label'      => esc_html__('Margin', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .sc-menu-close' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('mobile_menu_close_style_tabs');
    $this->start_controls_tab(
      'mobile_menu_close_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_close_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .sc-menu-close' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_close_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc-menu-close',
      ]
    );
    $this->end_controls_tab();

    // hover
    $this->start_controls_tab(
      'mobile_menu_close_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_close_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-menu-close:hover, {{WRAPPER}} .sc-menu-close:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_close_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .sc-menu-close:hover, {{WRAPPER}} .sc-menu-close:focus',
      ]
    );
    $this->add_control(
      'mobile_menu_close_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sc-menu-close:hover, {{WRAPPER}} .sc-menu-close:focus' => 'border-color: {{VALUE}};',
        ],
        'condition' => [
          'mobile_menu_close_border_border!' => '',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_mobile_menu_back_style() {
    $this->start_controls_section(
      '_sc_mobile_menu_back_style',
      [
        'label' => esc_html__('Mobile Menu Back', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
      'back_icon',
      [
        'label'       => esc_html__('Icon', 'sitecraft'),
        'type'        => Controls_Manager::ICONS,
        'default'     => [
          'value'   => 'fas fa-arrow-left',
          'library' => 'fa-solid',
        ],
        'skin'        => 'inline',
        'label_block' => false,
      ]
    );
    $this->add_control(
      'back_label',
      [
        'label'       => esc_html__('Label', 'sitecraft'),
        'type'        => Controls_Manager::TEXT,
        'default'     => esc_html__('Back', 'sitecraft'),
        'placeholder' => esc_html__('Type your label here', 'sitecraft'),
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'mobile_menu_back__typography',
        'selector' => '{{WRAPPER}} .mobile-menu-active a.nav-back-link',
      ]
    );
    $this->add_responsive_control(
      'mobile_menu_back_padding',
      [
        'label'      => esc_html__('Padding', 'sitecraft'),
        'type'       => Controls_Manager::DIMENSIONS,
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} .mobile-menu-active a.nav-back-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('mobile_menu_back_style_tabs');
    $this->start_controls_tab(
      'mobile_menu_back_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_back_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'default'   => '',
        'selectors' => [
          '{{WRAPPER}} .mobile-menu-active a.nav-back-link' => 'fill: {{VALUE}}; color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_back_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .mobile-menu-active a.nav-back-link',
      ]
    );
    $this->end_controls_tab();

    // hover
    $this->start_controls_tab(
      'mobile_menu_back_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sitecraft'),
      ]
    );
    $this->add_control(
      'mobile_menu_back_hover_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .mobile-menu-active a.nav-back-link:hover, {{WRAPPER}} .mobile-menu-active a.nav-back-link:focus' => 'color: {{VALUE}};fill: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'mobile_menu_back_hover_background',
        'types'    => ['classic', 'gradient'],
        'exclude'  => ['image'], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        'selector' => '{{WRAPPER}} .mobile-menu-active a.nav-back-link:hover, {{WRAPPER}} .mobile-menu-active a.nav-back-link:focus',
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->end_controls_section();
  }

  protected function register_hover_pointer_style() {
    $this->start_controls_section(
      '_sc_hover_pointer_style',
      [
        'label'     => esc_html__('Hover Pointer', 'sitecraft'),
        'tab'       => Controls_Manager::TAB_STYLE,
        'condition' => [
          'menu_hover_pointer!' => '',
        ],
      ]
    );
    $this->add_control(
      'hover_pointer_width',
      [
        'label'      => esc_html__('Hover Pointer Width', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'selectors'  => [
          '{{WRAPPER}} .menu-item a:after' => 'width: {{SIZE}}{{UNIT}} !important;',
        ],
      ]
    );
    $this->add_control(
      'hover_pointer_height',
      [
        'label'      => esc_html__('Hover Pointer Height', 'sitecraft'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'selectors'  => [
          '{{WRAPPER}} .menu-item a:after' => 'height: {{SIZE}}{{UNIT}} !important;',
        ],
      ]
    );
    $this->add_control(
      'hover_pointer_color',
      [
        'label'     => esc_html__('Color', 'sitecraft'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .menu-item a:after' => 'background-color: {{VALUE}} !important',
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

    // Return if menu not selected
    if (empty($settings['nav_menu'])) {
      return;
    }

    //include nav menu walker
    if (!class_exists('TSCraft\Elementor\Widgets\Nav_Menu\Sc_Menu_Walker')) {
      include_once TSCRAFT_ELEMENTOR_PATH . 'Widgets/Nav_Menu/Sc_Menu_Walker.php';
    }

    $close_button = '<button class="sc-menu-close" type="button">' . Icons_Manager::try_get_icon_html($settings['mobile_close'], ['aria-hidden' => 'true']) . '</button>';
    $remove_span  = isset($settings['aae_scmscroll_enb']) && $settings['aae_scmscroll_enb'] == 'yes' ? true : false;

    //nav menu arguments
    $arg = [
      'items_wrap'                  => '<ul id="%1$s" class="%2$s">%3$s</ul>' . $close_button,
      'menu'                        => $settings['nav_menu'],
      'fallback_cb'                 => 'wp_page_menu',
      'container'                   => 'div',
      'container_class'             => 'sc-nav-menu-container',
      'menu_class'                  => 'sc-nav-menu-nav ' . 'menu-layout-' . $settings['menu_layout'],
      'submenu_indicator_icon'      => Icons_Manager::try_get_icon_html($settings['submenu_indicator'], ['aria-hidden' => 'true']),
      'innersubmenu_indicator_icon' => isset($settings['innersubmenu_indicator_icon']['library']) && $settings['innersubmenu_indicator_icon']['library'] != '' ? Icons_Manager::try_get_icon_html($settings['innersubmenu_indicator_icon'], ['aria-hidden' => 'true']) : Icons_Manager::try_get_icon_html($settings['submenu_indicator'], ['aria-hidden' => 'true']),
      'walker'                      => (class_exists('TSCraft\Elementor\Widgets\Nav_Menu\Sc_Menu_Walker') ? new Sc_Menu_Walker(['remove_span' => $remove_span]) : ''),
    ];

    //necessary preloaded class for style breaking
    $active_menu_class = 'mobile-menu-active';
    if (empty($settings['mobile_menu_breakpoint'])) {
      $active_menu_class = 'desktop-menu-active';
    }

    //wrapper class
    $this->add_render_attribute('wrapper', 'class', [
      'sc__nav-menu ' . $active_menu_class,
      'mobile-menu-' . $settings['mobile_menu_position'],
      'hover-pointer-' . $settings['menu_hover_pointer'],
    ]);

?>

    <div class="mobile-sub-back" style="display: none">
      <?php Icons_Manager::render_icon($settings['back_icon'], ['aria-hidden' => 'true']); ?>
      <span class="label"><?php echo esc_html($settings['back_label']); ?></span>
    </div>

    <div <?php $this->print_render_attribute_string('wrapper'); ?>>
      <button class="sc-menu-hamburger" type="button" aria-label="hamburger-icon">
        <?php Icons_Manager::render_icon($settings['hamburger_icon'], ['aria-hidden' => 'true']); ?>
      </button>
      <?php wp_nav_menu($arg); ?>
      <div class="sc-menu-overlay"></div>
    </div>

<?php
  }
}
