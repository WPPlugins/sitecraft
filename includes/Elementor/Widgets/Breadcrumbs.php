<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Breadcrumbs Elementor Widget
 *
 * @package SiteCraft
 * @since 1.1.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

class Breadcrumbs extends Widget_Base {

  use SiteCraft_Widget_Trait;

  public function get_widget_key() {
    return 'breadcrumbs';
  }

  public function get_categories() {
    return ['sitecraft-single'];
  }

  public function get_style_depends() {
    return ['sc-breadcrumbs'];
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  protected function register_controls() {
    $this->start_controls_section('_sc_section_content', ['label' => esc_html__('Breadcrumbs', 'sitecraft')]);

    $this->add_control('source', [
      'label'       => esc_html__('Source', 'sitecraft'),
      'type'        => Controls_Manager::SELECT,
      'default'     => 'auto',
      'options'     => [
        'auto'   => esc_html__('Auto (SEO plugin if available)', 'sitecraft'),
        'native' => esc_html__('SiteCraft', 'sitecraft'),
      ],
      'description' => esc_html__('Auto uses Yoast SEO or Rank Math breadcrumbs when they are enabled.', 'sitecraft'),
    ]);

    $this->add_control('home_text', [
      'label'     => esc_html__('Home Label', 'sitecraft'),
      'type'      => Controls_Manager::TEXT,
      'default'   => esc_html__('Home', 'sitecraft'),
      'condition' => ['source' => 'native'],
    ]);

    $this->add_control('separator_type', [
      'label'     => esc_html__('Separator', 'sitecraft'),
      'type'      => Controls_Manager::SELECT,
      'default'   => 'arrow',
      'options'   => [
        'arrow' => '›',
        'slash' => '/',
        'dash'  => '–',
        'pipe'  => '|',
        'dot'   => '•',
      ],
      'condition' => ['source' => 'native'],
    ]);

    $this->add_control('show_current', [
      'label'        => esc_html__('Show Current Page', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => 'yes',
      'condition'    => ['source' => 'native'],
    ]);

    $this->add_control('show_category', [
      'label'        => esc_html__('Show Category on Posts', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => 'yes',
      'condition'    => ['source' => 'native'],
    ]);

    $this->add_responsive_control('align', [
      'label'     => esc_html__('Alignment', 'sitecraft'),
      'type'      => Controls_Manager::CHOOSE,
      'options'   => [
        'flex-start' => ['title' => esc_html__('Left', 'sitecraft'), 'icon' => 'eicon-text-align-left'],
        'center'     => ['title' => esc_html__('Center', 'sitecraft'), 'icon' => 'eicon-text-align-center'],
        'flex-end'   => ['title' => esc_html__('Right', 'sitecraft'), 'icon' => 'eicon-text-align-right'],
      ],
      'selectors' => [
        '{{WRAPPER}} .sc-breadcrumbs-list, {{WRAPPER}} .sc-breadcrumbs-external' => 'justify-content: {{VALUE}};',
      ],
    ]);
    $this->end_controls_section();

    // Style.
    $this->start_controls_section('_sc_section_style', [
      'label' => esc_html__('Style', 'sitecraft'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ]);
    $this->add_group_control(Group_Control_Typography::get_type(), [
      'name'     => 'typography',
      'selector' => '{{WRAPPER}} .sc-breadcrumbs, {{WRAPPER}} .sc-breadcrumbs a, {{WRAPPER}} .sc-breadcrumbs span',
    ]);
    $this->add_responsive_control('gap', [
      'label'      => esc_html__('Gap', 'sitecraft'),
      'type'       => Controls_Manager::SLIDER,
      'size_units' => ['px'],
      'range'      => ['px' => ['min' => 0, 'max' => 50]],
      'selectors'  => ['{{WRAPPER}} .sc-breadcrumbs-list' => 'gap: {{SIZE}}{{UNIT}};'],
    ]);
    $this->add_control('link_color', [
      'label'     => esc_html__('Link Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-breadcrumbs a' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('link_hover_color', [
      'label'     => esc_html__('Link Hover Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-breadcrumbs a:hover' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('current_color', [
      'label'     => esc_html__('Current Page Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-breadcrumbs .sc-bc-current' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('separator_color', [
      'label'     => esc_html__('Separator Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-bc-sep' => 'color: {{VALUE}};'],
    ]);
    $this->end_controls_section();
  }

  /**
   * Separator characters.
   */
  private function get_separator($type) {
    $map = [
      'arrow' => '›',
      'slash' => '/',
      'dash'  => '–',
      'pipe'  => '|',
      'dot'   => '•',
    ];
    return $map[$type] ?? '›';
  }

  /**
   * Build the trail as [ ['label' => '', 'url' => ''], ... ]. The last item has no url.
   */
  private function build_trail($settings) {
    $trail   = [];
    $trail[] = ['label' => $settings['home_text'] ?: __('Home', 'sitecraft'), 'url' => home_url('/')];

    // Preview inside the editor / Theme Builder: show a sample trail.
    if (is_singular('sc_theme_builder') || (\Elementor\Plugin::$instance->editor->is_edit_mode() && !is_singular() && !is_archive() && !is_search() && !is_404())) {
      $trail[] = ['label' => __('Category', 'sitecraft'), 'url' => '#'];
      $trail[] = ['label' => __('Sample Page', 'sitecraft'), 'url' => ''];
      return $trail;
    }

    if (is_front_page()) {
      return $trail;
    }

    if (is_home()) {
      $trail[] = ['label' => get_the_title(get_option('page_for_posts')) ?: __('Blog', 'sitecraft'), 'url' => ''];
    } elseif (is_singular()) {
      $post = get_queried_object();

      if (is_page()) {
        foreach (array_reverse(get_post_ancestors($post)) as $ancestor_id) {
          $trail[] = ['label' => get_the_title($ancestor_id), 'url' => get_permalink($ancestor_id)];
        }
      } else {
        $post_type = get_post_type($post);
        if ('post' === $post_type) {
          $blog_id = (int) get_option('page_for_posts');
          if ($blog_id) {
            $trail[] = ['label' => get_the_title($blog_id), 'url' => get_permalink($blog_id)];
          }
          if ('yes' === $settings['show_category']) {
            $trail = array_merge($trail, $this->get_term_trail($post->ID, 'category'));
          }
        } elseif ($post_type && 'attachment' !== $post_type) {
          $type_obj = get_post_type_object($post_type);
          if ($type_obj && $type_obj->has_archive) {
            $trail[] = ['label' => $type_obj->labels->name, 'url' => get_post_type_archive_link($post_type)];
          }
          if ('yes' === $settings['show_category']) {
            $taxonomies = get_object_taxonomies($post_type, 'objects');
            foreach ($taxonomies as $taxonomy) {
              if ($taxonomy->public && $taxonomy->hierarchical) {
                $trail = array_merge($trail, $this->get_term_trail($post->ID, $taxonomy->name));
                break;
              }
            }
          }
        }
      }
      $trail[] = ['label' => get_the_title($post), 'url' => ''];
    } elseif (is_category() || is_tag() || is_tax()) {
      $term = get_queried_object();
      if ($term && !is_wp_error($term)) {
        if (is_taxonomy_hierarchical($term->taxonomy)) {
          foreach (array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy')) as $ancestor_id) {
            $ancestor = get_term($ancestor_id, $term->taxonomy);
            if ($ancestor && !is_wp_error($ancestor)) {
              $trail[] = ['label' => $ancestor->name, 'url' => get_term_link($ancestor)];
            }
          }
        }
        $trail[] = ['label' => $term->name, 'url' => ''];
      }
    } elseif (is_post_type_archive()) {
      $trail[] = ['label' => post_type_archive_title('', false), 'url' => ''];
    } elseif (is_author()) {
      $trail[] = ['label' => get_the_author_meta('display_name', get_queried_object_id()), 'url' => ''];
    } elseif (is_search()) {
      /* translators: %s: search query */
      $trail[] = ['label' => sprintf(__('Search results for "%s"', 'sitecraft'), get_search_query()), 'url' => ''];
    } elseif (is_404()) {
      $trail[] = ['label' => __('404 Not Found', 'sitecraft'), 'url' => ''];
    } elseif (is_date()) {
      $trail[] = ['label' => wp_strip_all_tags(get_the_archive_title()), 'url' => ''];
    }

    return $trail;
  }

  /**
   * Primary term (with ancestors) for a post.
   */
  private function get_term_trail($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (empty($terms) || is_wp_error($terms)) {
      return [];
    }
    $term  = reset($terms);
    $items = [];
    foreach (array_reverse(get_ancestors($term->term_id, $taxonomy, 'taxonomy')) as $ancestor_id) {
      $ancestor = get_term($ancestor_id, $taxonomy);
      if ($ancestor && !is_wp_error($ancestor)) {
        $items[] = ['label' => $ancestor->name, 'url' => get_term_link($ancestor)];
      }
    }
    $items[] = ['label' => $term->name, 'url' => get_term_link($term)];
    return $items;
  }

  protected function render_widget() {
    $settings = $this->get_settings_for_display();

    // SEO plugin breadcrumbs.
    if ('auto' === $settings['source']) {
      if (function_exists('yoast_breadcrumb')) {
        $output = yoast_breadcrumb('<nav class="sc-breadcrumbs sc-breadcrumbs-external" aria-label="' . esc_attr__('Breadcrumb', 'sitecraft') . '">', '</nav>', false);
        if ($output) {
          echo wp_kses_post($output);
          return;
        }
      } elseif (function_exists('rank_math_the_breadcrumbs')) {
        echo '<nav class="sc-breadcrumbs sc-breadcrumbs-external" aria-label="' . esc_attr__('Breadcrumb', 'sitecraft') . '">';
        rank_math_the_breadcrumbs();
        echo '</nav>';
        return;
      }
    }

    $trail = $this->build_trail($settings);
    if ('yes' !== $settings['show_current'] && count($trail) > 1) {
      array_pop($trail);
    }
    $last = count($trail) - 1;
    $sep  = $this->get_separator($settings['separator_type']);
?>
    <nav class="sc-breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'sitecraft'); ?>">
      <ol class="sc-breadcrumbs-list">
        <?php foreach ($trail as $i => $item) : ?>
          <li class="sc-bc-item">
            <?php if (!empty($item['url']) && $i !== $last) : ?>
              <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
            <?php else : ?>
              <span class="sc-bc-current" aria-current="page"><?php echo esc_html($item['label']); ?></span>
            <?php endif; ?>
            <?php if ($i !== $last) : ?>
              <span class="sc-bc-sep" aria-hidden="true"><?php echo esc_html($sep); ?></span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>
<?php
  }
}
