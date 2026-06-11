<?php

/**
 * Plugin configuration.
 *
 * @package SiteCraft
 */

namespace TSCraft;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

/**
 * Get plugin configuration.
 *
 * @return array
 */
function tscraft_get_config() {
  return [
    'widgets'      => [
      'is_active' => true,
      'label'     => 'Widgets',
      'elements'  => [
        'general-widgets'  => [
          'title'       => 'General Widgets',
          'is_active'   => true,
          'description' => 'Essential widgets for everyday use',
          'icon'        => '',
          'order'       => 1,
          'elements'    => [
            'heading'       => [
              'label'         => 'Heading',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'icon'          => 'sc-icon sci-heading',
              'demo_url'      => '#',
              'doc_url'       => '/heading/',
              'youtube_url'   => '',
              'keywords'      => ['heading', 'title', 'text', 'headline', 'section title', 'elementor heading', 'sc', 'sitecraft'],
              'description'   => 'Add customizable headings and titles with full typography, color, and alignment control.',
            ],
            'paragraph'       => [
              'label'         => 'Paragraph',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'icon'          => 'sc-icon sci-paragraph',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'keywords'      => ['paragraph', 'text', 'content', 'body text', 'description', 'elementor paragraph', 'sc', 'sitecraft'],
              'description'   => 'Add clean, readable paragraph text with full control over typography, spacing, and color.',
            ],
            'button'        => [
              'label'         => 'Button',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['button', 'cta', 'link', 'action', 'call to action', 'elementor button', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-button',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Create customizable buttons with text, links, icons, and styling options for clear call-to-actions.',
            ],
            'image-gallery'        => [
              'label'         => 'Image Gallery',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['gallery', 'images', 'photo gallery', 'image grid', 'media', 'elementor gallery', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-image-gallery',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Display images in a responsive gallery layout with flexible spacing, styling, and layout controls.',
            ],
            'team'        => [
              'label'         => 'Team',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['team', 'members', 'staff', 'profiles', 'people', 'elementor team', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-team',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Showcase team members with photos, names, roles, and social links in a clean, professional layout.',
            ],
            'video-popup'        => [
              'label'         => 'Video Popup',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['video', 'popup', 'video popup', 'lightbox', 'youtube', 'vimeo', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-video-popup',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Open videos in a stylish popup lightbox from YouTube, Vimeo, or self-hosted sources.',
            ],
            'contact-form-7'        => [
              'label'         => 'Contact Form 7',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['contact form 7', 'cf7', 'contact form', 'form', 'email form', 'elementor cf7', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-form',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Easily display and style Contact Form 7 forms with full design and layout control.',
            ],
            'social-icons'        => [
              'label'         => 'Social Icons',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['social icons', 'social media', 'icons', 'social links', 'networks', 'elementor social', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-social-icons',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Add social media icons with customizable styles, colors, layouts, and link options.',
            ],
            'testimonials-grid'        => [
              'label'         => 'Testimonials Grid',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['testimonials', 'reviews', 'feedback', 'testimonials grid', 'client reviews', 'elementor testimonials', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-testimonial',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Display customer testimonials in a responsive grid layout with flexible styling options.',
            ],
            'advanced-accordion'        => [
              'label'         => 'Advanced Accordion',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['accordion', 'toggle', 'faq', 'collapsible', 'expandable', 'elementor accordion', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-accordion',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Create collapsible sections to organize content like FAQs, features, or step-by-step guides.',
            ],
            'icon-box'        => [
              'label'         => 'Icon Box',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['icon box', 'icon', 'box', 'feature box', 'icon box', 'highlight', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-custom-icons',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Create informative boxes with icons, titles, and descriptions to highlight features or services.',
            ],
          ],
        ],
        'creative-widgets' => [
          'title'       => 'Creative Widgets',
          'is_active'   => true,
          'description' => 'Advanced creative widgets for unique designs',
          'icon'        => '',
          'order'       => 2,
          'elements'    => [
            'counter'       => [
              'label'         => 'Counter',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['counter', 'count', 'number', 'stats', 'counter widget', 'animated number', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-counter',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Show animated counters for statistics, milestones, or achievements with customizable styling and speed.',
            ],
            'countdown'       => [
              'label'         => 'Countdown',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'    => ['countdown', 'timer', 'count down', 'sale timer', 'event timer', 'deadline', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-countdown',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Display a countdown timer for events, launches, sales, or deadlines with customizable styles and formats.',
            ],
          ],
        ],
        'hf-elements'      => [
          'title'       => 'Header & Footer Widgets',
          'is_active'   => true,
          'description' => '',
          'icon'        => '',
          'order'       => 3,
          'elements'    => [
            'site-logo' => [
              'label'         => 'Site Logo',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['site logo', 'logo', 'brand', 'header logo', 'site identity', 'elementor logo', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-site-logo',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Display your site logo with sizing, alignment, and styling options for header and branding areas.',
            ],
            'nav-menu'       => [
              'label'         => 'Nav Menu',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['nav menu', 'navigation', 'menu', 'header menu', 'site menu', 'elementor menu', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-nav-menu',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Add a responsive navigation menu with dropdowns, alignment, and styling options for your site header.',
            ],
          ],
        ],
      ],
    ],
    'extensions'   => [
      'is_active' => true,
      'label'     => 'Extensions',
      'elements'  => [
        'general-extensions' => [
          'title'       => 'General Extensions',
          'is_active'   => true,
          'description' => 'Essential extensions for enhanced functionality',
          'icon'        => '',
          'order'       => 1,
          'elements'    => [
            'wrapper-link'     => [
              'label'         => 'Wrapper Link',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['wrapper link', 'link wrapper', 'clickable container', 'wrap with link', 'anchor wrapper', 'full box link', 'container link', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-link',
              'type'          => 'elementor-extension',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Wrap any widget or section with a link to make the entire area clickable without changing its structure or design.',
            ],
          ],
        ],
        'site-settings'      => [
          'title'       => 'Site Settings',
          'is_active'   => true,
          'description' => 'Global site enhancements and settings',
          'icon'        => '',
          'order'       => 2,
          'elements'    => [
            'scroll-to-top' => [
              'label'         => 'Scroll to Top',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.1.0',
              'dependencies'  => [],
              'keywords'      => ['scroll to top', 'back to top', 'page scroll', 'smooth scroll', 'scroll button', 'go to top', 'page navigation', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-scroll-to-top',
              'type'          => 'site-settings',
              'demo_url'      => '#',
              'doc_url'       => '#',
              'youtube_url'   => '',
              'description'   => 'Add a customizable scroll-to-top button that helps users quickly return to the top of the page with smooth scrolling and flexible styling options.',
            ],
          ],
        ],
      ],
    ],
  ];
}

/**
 * Get all widgets.
 *
 * @return array
 */
function tscraft_get_widgets() {
  $config  = tscraft_get_config();
  $widgets = [];

  if (! empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {
      if (! empty($category['elements'])) {
        foreach ($category['elements'] as $widget_key => $widget) {
          $widgets[$widget_key] = array_merge(
            $widget,
            [
              'category'     => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $widgets;
}

/**
 * Get all pro widgets.
 *
 * @return array
 */
function tscraft_get_pro_widgets() {
  $config  = tscraft_get_config();
  $widgets = [];

  if (! empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {

      if (empty($category['elements'])) {
        continue;
      }

      foreach ($category['elements'] as $widget_key => $widget) {

        // Only include Pro widgets
        if (empty($widget['is_pro']) || $widget['is_pro'] !== true) {
          continue;
        }

        $widgets[$widget_key] = array_merge(
          $widget,
          [
            'category'        => $category_key,
            'category_title'  => $category['title'] ?? '',
          ]
        );
      }
    }
  }

  return $widgets;
}

/**
 * Get all extensions.
 *
 * @return array
 */
function tscraft_get_extensions() {
  $config     = tscraft_get_config();
  $extensions = [];

  if (! empty($config['extensions']['elements'])) {
    foreach ($config['extensions']['elements'] as $category_key => $category) {
      if (! empty($category['elements'])) {
        foreach ($category['elements'] as $extension_key => $extension) {
          $extensions[$extension_key] = array_merge(
            $extension,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $extensions;
}

/**
 * Get all integrations.
 *
 * @return array
 */
function tscraft_get_integrations() {
  $config       = tscraft_get_config();
  $integrations = [];

  if (! empty($config['integrations']['elements'])) {
    foreach ($config['integrations']['elements'] as $category_key => $category) {
      if (! empty($category['elements'])) {
        foreach ($category['elements'] as $integration_key => $integration) {
          $integrations[$integration_key] = array_merge(
            $integration,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $integrations;
}

/**
 * Get widget categories.
 *
 * @return array
 */
function tscraft_get_widget_categories() {
  $config     = tscraft_get_config();
  $categories = [];

  if (! empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {
      $categories[$category_key] = [
        'title'       => $category['title'],
        'description' => $category['description'] ?? '',
        'icon'        => $category['icon'] ?? '',
        'order'       => $category['order'] ?? 999,
      ];
    }
  }

  // Sort by order.
  uasort($categories, function ($a, $b) {
    return $a['order'] <=> $b['order'];
  });

  return $categories;
}


/**
 * Get extension categories.
 *
 * @return array
 */
function tscraft_get_extension_categories() {
  $config     = tscraft_get_config();
  $categories = [];

  if (! empty($config['extensions']['elements'])) {
    foreach ($config['extensions']['elements'] as $category_key => $category) {
      $categories[$category_key] = [
        'title'       => $category['title'],
        'description' => $category['description'] ?? '',
        'icon'        => $category['icon'] ?? '',
        'order'       => $category['order'] ?? 999,
      ];
    }
  }

  // Sort by order.
  uasort($categories, function ($a, $b) {
    return $a['order'] <=> $b['order'];
  });

  return $categories;
}


/**
 * Get all advanced settings from config (flat structure).
 *
 * @return array
 */
function tscraft_get_advanced_settings() {
  $config   = tscraft_get_config();
  $settings = [];

  if (!empty($config['advanced']['elements'])) {
    foreach ($config['advanced']['elements'] as $category_key => $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $setting_key => $setting) {
          $settings[$setting_key] = array_merge(
            $setting,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $settings;
}

/**
 * Check if pro version is active.
 *
 * @return bool
 */
function tscraft_is_pro_active() {
  return defined('TSCRAFT_PRO_VERSION');
}

/**
 * Get plugin settings.
 *
 * @return array
 */
function tscraft_get_settings() {
  $config = tscraft_get_config();

  // Build default advanced settings 
  $advanced_defaults = [];
  if (!empty($config['advanced']['elements'])) {
    foreach ($config['advanced']['elements'] as $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $key => $setting) {
          $advanced_defaults[$key] = $setting['is_active'] ?? false;
        }
      }
    }
  }

  $defaults = [
    'enabled_widgets'     => array_keys(tscraft_get_widgets()),
    'enabled_extensions'  => [],
    'enabled_integrations' => [],
    'advanced_settings'   => $advanced_defaults,
  ];

  $settings = get_option('tscraft_settings', []);

  // Ensure advanced_settings exists
  if (!isset($settings['advanced_settings'])) {
    $settings['advanced_settings'] = $defaults['advanced_settings'];
  } else {
    // Merge with defaults to ensure new settings are added
    $settings['advanced_settings'] = wp_parse_args(
      $settings['advanced_settings'],
      $defaults['advanced_settings']
    );
  }

  return wp_parse_args($settings, $defaults);
}

/**
 * Check if widget is enabled.
 *
 * @param string $widget_key Widget key.
 * @return bool
 */
function tscraft_is_widget_enabled($widget_key) {
  $settings = tscraft_get_settings();
  return in_array($widget_key, $settings['enabled_widgets'], true);
}

/**
 * Check if extension is enabled.
 *
 * @param string $extension_key Extension key.
 * @return bool
 */
function tscraft_is_extension_enabled($extension_key) {
  $settings = tscraft_get_settings();
  return in_array($extension_key, $settings['enabled_extensions'], true);
}

/**
 * Check if integration is enabled.
 *
 * @param string $integration_key Integration key.
 * @return bool
 */
function tscraft_is_integration_enabled($integration_key) {
  $settings = tscraft_get_settings();
  return in_array($integration_key, $settings['enabled_integrations'], true);
}

/**
 * Check if advanced setting is enabled.
 *
 * @param string $setting_key Setting key.
 * @return bool
 */
function tscraft_is_advanced_enabled($setting_key) {
  $settings = tscraft_get_settings();
  return !empty($settings['advanced_settings'][$setting_key]);
}

/**
 * Check if dependencies are met.
 *
 * @param array $dependencies Dependencies array.
 * @return bool
 */
function tscraft_check_dependencies($dependencies) {
  if (empty($dependencies)) {
    return true;
  }

  foreach ($dependencies as $dependency) {
    // Check if plugin is active.
    if ('woocommerce' === $dependency && ! class_exists('WooCommerce')) {
      return false;
    }
    // Add more dependency checks as needed.
  }

  return true;
}
