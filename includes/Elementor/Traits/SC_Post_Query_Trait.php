<?php

/**
 * Post Query Trait
 *
 * @package SiteCraft
 */

namespace SiteCraft\Elementor\Traits;

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

use Elementor\Controls_Manager;

/**
 * Widget_Base trait.
 */
trait SC_Post_Query_Trait {
  // Get post types
  public static function get_public_post_types($args = []) {
    $post_type_args = [
      // Default is the value $public.
      'show_in_nav_menus' => true,
    ];

    // Keep for backwards compatibility
    if (! empty($args['post_type'])) {
      $post_type_args['name'] = $args['post_type'];
      unset($args['post_type']);
    }

    $post_type_args = wp_parse_args($post_type_args, $args);

    $_post_types = get_post_types($post_type_args, 'objects');

    $post_types = [];

    foreach ($_post_types as $post_type => $object) {
      $post_types[$post_type] = $object->label;
    }

    return $post_types;
  }

  // Get all types posts
  protected function get_all_types_posts($post_type) {
    $posts_args = get_posts([
      'post_type'      => $post_type,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'post_status'    => 'publish',
      'posts_per_page' => -1,
    ]);

    $posts = [];

    if (!empty($posts_args) && !is_wp_error($posts_args)) {
      foreach ($posts_args as $post) {
        $posts[$post->ID] = $post->post_title;
      }
    }

    return $posts;
  }

  // Get taxonomy terms for dropdown
  protected function get_taxonomy_terms($taxonomy) {
    $terms = get_terms([
      'taxonomy'   => $taxonomy,
      'hide_empty' => false,
    ]);

    $options = [];
    if (! is_wp_error($terms)) {
      foreach ($terms as $term) {
        $options[$term->name] = $term->name;
      }
    }

    return $options;
  }

  protected function register_query_controls() {
    $this->start_controls_section(
      'section_query',
      [
        'label' => esc_html__('Query', 'sitecraft'),
        'tab'   => Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
      'query_type',
      [
        'label'   => esc_html__('Query Type', 'sitecraft'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'custom',
        'options' => apply_filters('sc_widget_wp_query_type', [
          'custom'  => esc_html__('Custom', 'sitecraft'),
          'archive' => esc_html__('Archive', 'sitecraft'),
          'related' => esc_html__('Related', 'sitecraft')
        ]),
      ]
    );
    $this->add_control(
      'post_type',
      [
        'label'     => esc_html__('Source', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'post',
        'options'   => $this->get_public_post_types(),
        'condition' => [
          'query_type' => ['custom', 'archive']
        ],
      ]
    );

    $this->start_controls_tabs('post_in_ex_tabs');
    $this->start_controls_tab(
      'query_include',
      [
        'label'     => esc_html__('Include', 'sitecraft'),
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'include',
      [
        'label'       => esc_html__('Include By', 'sitecraft'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'multiple'    => true,
        'options'     => [
          'terms'   => esc_html__('Term', 'sitecraft'),
          'authors' => esc_html__('Author', 'sitecraft'),
          // 'posts'   => esc_html__('Posts', 'sitecraft'),
        ],
        'condition'   => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'include_term_ids',
      [
        'label'       => esc_html__('Term', 'sitecraft'),
        'description' => esc_html__('Add coma separated, terms id', 'sitecraft'),
        'placeholder' => esc_html__('All', 'sitecraft'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'include'    => 'terms',
          'query_type' => 'custom',
        ],
      ]
    );
    $this->add_control(
      'include_categories',
      [
        'label'     => esc_html__('Post Categories', 'sitecraft'),
        'type'      => Controls_Manager::SELECT2,
        'default'   => [],
        'multiple'  => true,
        'options'   => $this->get_taxonomy_terms('category'), // Fetch categories dynamically
        'condition' => ['post_type' => ['post'], 'include' => 'terms'],
      ]
    );
    $this->add_control(
      'include_tags',
      [
        'label'     => esc_html__('Post Tags', 'sitecraft'),
        'type'      => Controls_Manager::SELECT2,
        'default'   => [],
        'multiple'  => true,
        'options'   => $this->get_taxonomy_terms('post_tag'), // Fetch tags dynamically
        'condition' => ['post_type' => ['post'], 'include' => 'terms'],
      ]
    );
    $this->add_control(
      'include_posts',
      [
        'label'       => esc_html__('Posts', 'sitecraft'),
        'type'        => Controls_Manager::SELECT2,
        'options'     => $this->get_all_types_posts('post'),
        'multiple'    => true,
        'label_block' => true,
        'condition'   => ['include' => 'posts', 'query_type' => ['custom'], 'post_type' => ['post']],
      ]
    );
    $this->add_control(
      'include_authors',
      [
        'label'       => esc_html__('Author', 'sitecraft'),
        'description' => esc_html__('Add separated, authors ID', 'sitecraft'),
        'placeholder' => esc_html__('All', 'sitecraft'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => ['include' => 'authors', 'query_type' => 'custom'],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'query_exclude',
      [
        'label'     => esc_html__('Exclude', 'sitecraft'),
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'exclude',
      [
        'label'       => esc_html__('Exclude By', 'sitecraft'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'multiple'    => true,
        'options'     => [
          'terms'   => esc_html__('Term', 'sitecraft'),
          'authors' => esc_html__('Author', 'sitecraft'),
          // 'posts'   => esc_html__('Posts', 'sitecraft'),
        ],
        'condition'   => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'exclude_term_ids',
      [
        'label'       => esc_html__('Term', 'sitecraft'),
        'description' => esc_html__('Add coma separated, terms id', 'sitecraft'),
        'placeholder' => esc_html__('All', 'sitecraft'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'exclude'    => 'terms', // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Needed for widget filtering feature.
          'query_type' => 'custom',
        ],
      ]
    );
    $this->add_control(
      'exclude_categories',
      [
        'label'     => esc_html__('Post Categories', 'sitecraft'),
        'type'      => Controls_Manager::SELECT2,
        'default'   => [],
        'multiple'  => true,
        'options'   => $this->get_taxonomy_terms('category'), // Fetch categories dynamically
        'condition' => ['post_type' => ['post'], 'exclude' => 'terms'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Needed for widget filtering feature.
      ]
    );
    $this->add_control(
      'exclude_tags',
      [
        'label'     => esc_html__('Post Tags', 'sitecraft'),
        'type'      => Controls_Manager::SELECT2,
        'default'   => [],
        'multiple'  => true,
        'options'   => $this->get_taxonomy_terms('post_tag'), // Fetch tags dynamically
        'condition' => ['post_type' => ['post'], 'exclude' => 'terms'],  // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Needed for widget filtering feature.
      ]
    );
    $this->add_control(
      'exclude_posts',
      [
        'label'       => esc_html__('Posts', 'sitecraft'),
        'type'        => Controls_Manager::SELECT2,
        'options'     => $this->get_all_types_posts('post'),
        'multiple'    => true,
        'label_block' => true,
        'condition'   => [
          'exclude'    => 'posts', // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Needed for widget filtering feature.
          'post_type' => ['post'],
          'query_type' => 'custom',
        ],
      ]
    );
    $this->add_control(
      'exclude_authors',
      [
        'label'       => esc_html__('Author', 'sitecraft'),
        'description' => esc_html__('Add separated, authors ID', 'sitecraft'),
        'placeholder' => esc_html__('All', 'sitecraft'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'exclude'    => 'authors', // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Needed for widget filtering feature.
          'query_type' => 'custom',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'post_format',
      [
        'label'     => esc_html__('Post Format', 'sitecraft'),
        'type'      => Controls_Manager::SELECT2,
        'default'   => [],
        'multiple'  => true,
        'options'   => [
          'post-format-image'   => esc_html__('Image', 'sitecraft'),
          'post-format-video'   => esc_html__('Video', 'sitecraft'),
          'post-format-audio'   => esc_html__('Audio', 'sitecraft'),
          'post-format-gallery' => esc_html__('Gallery', 'sitecraft'),
        ],
        'condition' => ['query_type' => ['custom']],
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'post_date',
      [
        'label'     => esc_html__('Date', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'anytime',
        'options'   => [
          'anytime'  => esc_html__('All', 'sitecraft'),
          '-1 day'   => esc_html__('Past Day', 'sitecraft'),
          '-3 day'   => esc_html__('Past 3 Day', 'sitecraft'),
          '-1 week'  => esc_html__('Past Week', 'sitecraft'),
          '-2 week'  => esc_html__('Past Two Weeks', 'sitecraft'),
          '-1 month' => esc_html__('Past Month', 'sitecraft'),
          '-3 month' => esc_html__('Past Quarter', 'sitecraft'),
          '-1 year'  => esc_html__('Past Year', 'sitecraft'),
        ],
        'condition' => ['query_type' => ['custom']],
      ]
    );
    $this->add_control(
      'offset',
      [
        'label'     => esc_html__('Offset', 'sitecraft'),
        'type'      => Controls_Manager::NUMBER,
        'default'   => '0',
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'post_order_by',
      [
        'label'     => esc_html__('Order By', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'date',
        'options'   => [
          'date'          => esc_html__('Date', 'sitecraft'),
          'title'         => esc_html__('Title', 'sitecraft'),
          'menu_order'    => esc_html__('Menu Order', 'sitecraft'),
          'modified'      => esc_html__('Last Modified', 'sitecraft'),
          'comment_count' => esc_html__('Comment Count', 'sitecraft'),
          'rand'          => esc_html__('Random', 'sitecraft'),
        ],
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'post_order',
      [
        'label'     => esc_html__('Order', 'sitecraft'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'desc',
        'options'   => [
          'asc'  => esc_html__('ASC', 'sitecraft'),
          'desc' => esc_html__('DESC', 'sitecraft'),
        ],
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'post_sticky_ignore',
      [
        'label'        => esc_html__('Ignore Sticky Posts', 'sitecraft'),
        'type'         => Controls_Manager::SWITCHER,
        'label_on'     => esc_html__('Yes', 'sitecraft'),
        'label_off'    => esc_html__('No', 'sitecraft'),
        'return_value' => 'yes',
        'default'      => 'yes',
        'condition'    => ['query_type' => 'custom'],
      ]
    );
    $this->end_controls_section();
  }

  public function get_current_page() {
    if ('' === $this->get_settings_for_display('pagination_type')) {
      return 1;
    }

    return max(1, get_query_var('paged'), get_query_var('page'));
  }

  protected function query_arg() {
    $query_args = [];

    //related post
    if ('related' === $this->get_settings('query_type') && is_singular()) {
      $post_id         = get_queried_object_id();
      $related_post_id = is_singular() && (0 !== $post_id) ? $post_id : null;

      $taxonomies    = get_object_taxonomies(get_post_type($related_post_id));
      $tax_query_arg = [];

      foreach ($taxonomies as $taxonomy) {

        $terms = get_the_terms($post_id, $taxonomy);

        if (empty($terms)) {
          continue;
        }

        $term_list = wp_list_pluck($terms, 'slug');


        if (! empty($tax_query_arg) && empty($tax_query_arg['relation'])) {
          $tax_query_arg['relation'] = 'OR';
        }

        $tax_query_arg[] = [
          'taxonomy' => $taxonomy,
          'field'    => 'slug',
          'terms'    => $term_list
        ];
      }

      $query_args['post_type']      = get_post_type($related_post_id);
      $query_args['posts_per_page'] = $this->get_settings('posts_per_page');
      $query_args['post__not_in']   = [$related_post_id];
      $query_args['orderby']        = 'rand';

      if (!empty($tax_query_arg)) { //backward compatibility if post has no taxonomies
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for taxonomy filtering feature.
        $query_args['tax_query'] = $tax_query_arg;
      }

      return $query_args;
    }

    $query_args = [
      'post_type'           => $this->get_settings('post_type'),
      'posts_per_page'      => $this->get_settings('posts_per_page'),
      'ignore_sticky_posts' => empty($this->get_settings('post_sticky_ignore')) ? false : true,
      'paged'               => $this->get_current_page(),
      'order'               => $this->get_settings('post_order'),
      'orderby'             => $this->get_settings('post_order_by'),
    ];

    if ('anytime' !== $this->get_settings('post_date')) {
      $query_args['date_query'] = ['after' => $this->get_settings('post_date')];
    }

    // offset
    if (!empty($this->get_settings('offset'))) {
      $posts_per_page = $this->get_settings('posts_per_page');
      $off            = $this->get_settings('offset');

      if ($posts_per_page != -1) {
        $query_args['offset'] = $off + (($this->get_current_page() - 1) * $posts_per_page);
      }
    }

    if (! empty($this->get_settings('include'))) {
      if (in_array('terms', $this->get_settings('include'))) {
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for taxonomy filtering feature.
        $query_args['tax_query'] = [];

        if (! empty($this->get_settings('include_term_ids'))) {
          $terms = [];

          foreach (explode(',', $this->get_settings('include_term_ids')) as $id) {
            $term_data = get_term_by('term_taxonomy_id', $id);

            if (! $term_data) {
              continue;
            }

            $taxonomy             = $term_data->taxonomy;
            $terms[$taxonomy][] = $id;
          }
          foreach ($terms as $taxonomy => $ids) {
            $query = [
              'taxonomy' => $taxonomy,
              'field'    => 'term_taxonomy_id',
              'terms'    => $ids,
            ];

            $query_args['tax_query'][] = $query;
          }
        }

        //post_categories
        if (!empty($this->get_settings('include_categories'))) {
          // Add category filter using term names
          $query_args['tax_query'][] = [
            'taxonomy' => 'category',
            'field'    => 'name', // Use 'name' instead of 'term_id'
            'terms'    => $this->get_settings('include_categories'),
          ];
        }

        // include_tags
        if (!empty($this->get_settings('include_tags'))) {
          // Add tag filter using term names
          $query_args['tax_query'][] = [
            'taxonomy' => 'post_tag',
            'field'    => 'name', // Use 'name' instead of 'term_id'
            'terms'    => $this->get_settings('include_tags'),
          ];
        }
      }

      // authors
      if (! empty($this->get_settings('include_authors'))) {
        $query_args['author__in'] = explode(',', $this->get_settings('include_authors'));
      }

      // posts
      if (!empty($this->get_settings('include_posts'))) {
        $postIDs = array_map('intval', $this->get_settings('include_posts'));

        $query_args['post__in'] = $postIDs;
      }
    }

    if (! empty($this->get_settings('exclude'))) {
      if (in_array('terms', $this->get_settings('exclude'))) {
        $query_args['tax_query']['relation'] = 'AND';

        if (! empty($this->get_settings('exclude_term_ids'))) {
          $terms = [];

          foreach (explode(',', $this->get_settings('exclude_term_ids')) as $id) {
            $term_data = get_term_by('term_taxonomy_id', $id);
            if (! $term_data) {
              continue;
            }

            $taxonomy             = $term_data->taxonomy;
            $terms[$taxonomy][] = $id;
          }
          foreach ($terms as $taxonomy => $ids) {
            $query = [
              'taxonomy' => $taxonomy,
              'field'    => 'term_taxonomy_id',
              'terms'    => $ids,
              'operator' => 'NOT IN',
            ];

            $query_args['tax_query'][] = $query;
          }
        }

        //post_categories
        if (!empty($this->get_settings('exclude_categories'))) {
          // Add category filter using term names
          $query_args['tax_query'][] = [
            'taxonomy' => 'category',
            'field'    => 'name', // Use 'name' instead of 'term_id'
            'terms'    => $this->get_settings('exclude_categories'),
            'operator' => 'NOT IN',
          ];
        }

        // post tags
        if (!empty($this->get_settings('exclude_tags'))) {
          // Add tag filter using term names
          $query_args['tax_query'][] = [
            'taxonomy' => 'post_tag',
            'field'    => 'name', // Use 'name' instead of 'term_id'
            'terms'    => $this->get_settings('exclude_tags'),
            'operator' => 'NOT IN',
          ];
        }
      }

      // author
      if (! empty($this->get_settings('exclude_authors'))) {
        $query_args['author__not_in'] = explode(',', $this->get_settings('exclude_authors'));
      }

      // posts
      if (!empty($this->get_settings('exclude_posts'))) {
        $postIDs = array_map('intval', $this->get_settings('exclude_posts'));

        // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Needed to exclude current post from related posts query.
        $query_args['post__not_in'] = $postIDs;
      }
    }

    if ('top_post_week' === $this->get_settings('query_type')) {
      $query_args['meta_key']   = 'sc_post_views_count'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['orderby']    = 'meta_value_num';
      $query_args['order']      = 'DESC';
      $query_args['date_query'] = [
        [
          'after'     => '1 week ago', // Filter posts from the last 7 days
          'inclusive' => true, // Include posts exactly 7 days old
        ],
      ];

      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for sorting/filtering by post views.
      $query_args['meta_query'] = [
        [
          'key'     => 'sc_post_views_count',
          'value'   => 0, // Optional: Only include posts with at least 1 view
          'compare' => '>',
          'type'    => 'NUMERIC',
        ],
      ];

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_popular' === $this->get_settings('query_type')) {

      $query_args['orderby']    = array(
        'meta_value_num' => 'DESC',
        'comment_count'  => 'DESC',
      );
      $query_args['order']      = 'DESC';
      $query_args['meta_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for sorting/filtering by post views.
        'relation' => 'OR',
        [
          'key'  => 'sc_post_views_count',
          'type' => 'NUMERIC',
        ],
        [
          'key'  => 'sc_post_shares_count',
          'type' => 'NUMERIC',
        ],
      ];

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('trending_score' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key'] = 'sc_trending_score';
      $query_args['orderby']  = 'meta_value_num';
      $query_args['order']    = 'DESC';

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_share_count' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key'] = 'sc_post_shares_count';
      $query_args['orderby']  = 'meta_value_num';
      $query_args['order']    = 'DESC';

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_reactions' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key'] = 'sc_post_total_reactions';
      $query_args['orderby']  = 'meta_value_num';
      $query_args['order']    = 'DESC';

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_reactions_love' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key'] = 'sc_post_reactions_love';
      $query_args['orderby']  = 'meta_value_num';
      $query_args['order']    = 'DESC';

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_reactions_like' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key'] = 'sc_post_reactions_like';
      $query_args['orderby']  = 'meta_value_num';
      $query_args['order']    = 'DESC';

      if (isset($query_args['ignore_sticky_posts'])) {
        unset($query_args['ignore_sticky_posts']);
      }
    }

    if ('most_views' === $this->get_settings('query_type')) {
      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for sorting/filtering by post views.
      $query_args['meta_key']   = 'sc_post_views_count';
      $query_args['orderby']    = 'meta_value_num';
      $query_args['order']      = 'DESC';
      $query_args['meta_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for sorting/filtering by post views.
        [
          'key'     => 'sc_post_views_count',
          'value'   => 0, // Optional: Only include posts with at least 1 view
          'compare' => '>',
          'type'    => 'NUMERIC',
        ],
      ];
    }

    if ('recent_visited' === $this->get_settings('query_type')) {
      // Retrieve and decode the cookie data
      $visited_posts = isset($_COOKIE['sc_visited_posts']) ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['sc_visited_posts'])), true) : [];

      // Check if the decoded data is an array
      if (is_array($visited_posts)) {
        $post_type = $this->get_settings('post_type');

        // Check if the post type exists in the visited posts array and is an array
        if (isset($visited_posts[$post_type]) && is_array($visited_posts[$post_type])) {
          // Sanitize each post ID to ensure they are positive integers
          $post_ids = array_map('absint', $visited_posts[$post_type]);

          // If there are valid post IDs, assign them to the query arguments
          if (! empty($post_ids)) {
            $query_args['post__in'] = $post_ids;
          }
        }
      }
    }

    if ($this->get_settings('post_layout') && ($this->get_settings('post_layout') == 'layout-gallery' || $this->get_settings('post_layout') == 'layout-gallery-2')) {
      $query_args['tax_query'][] = [
        'taxonomy' => 'post_format',
        'field'    => 'slug',
        'terms'    => array('post-format-video'),
      ];
    }

    if ($this->get_settings('post_layout') && ($this->get_settings('post_layout') == 'layout-audio')) {
      $query_args['tax_query'][] = [
        'taxonomy' => 'post_format',
        'field'    => 'slug',
        'terms'    => array('post-format-audio'),
      ];
    }

    if ($this->get_settings('post_format') && is_array($this->get_settings('post_format'))) {
      $query_args['tax_query'][] = [
        'taxonomy' => 'post_format',
        'field'    => 'slug',
        'terms'    => $this->get_settings('post_format'),
      ];
    }


    return $query_args;
  }

  public function get_query() {
    global $wp_query;

    // Check custom post type archive
    if ('archive' === $this->get_settings('query_type') && ! \Elementor\Plugin::$instance->editor->is_edit_mode() && is_tax()) {

      if ($this->get_settings('post_type') != 'post') {
        $query_object = get_queried_object();
        $tax_query    = [];
        if (isset($query_object->taxonomy) && isset($query_object->term_id)) {
          $tax_query = [
            [
              'taxonomy' => $query_object->taxonomy,
              'field'    => 'term_id',
              'terms'    => $query_object->term_id,
            ],
          ];
        }
        // Create a new WP_Query instance
        $GLOBALS['wp_query'] = new \WP_Query([
          'post_type' => $this->get_settings('post_type'),
          'tax_query' => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for taxonomy filtering feature.
        ]);

        return $GLOBALS['wp_query'];
      }
    }

    if ('archive' === $this->get_settings('query_type') && ! \Elementor\Plugin::$instance->editor->is_edit_mode() && ($wp_query->is_archive || $wp_query->is_search)) {
      return $this->query = $wp_query;
    } else {
      return $this->query = new \WP_Query($this->query_arg());
    }
  }

  protected function next_page_link($next_page) {
    return get_pagenum_link($next_page);
  }

  protected function get_taxonomies() {
    $taxonomies = get_taxonomies(['show_in_nav_menus' => true], 'objects');

    $options = ['' => esc_html__('Select', 'sitecraft')];

    foreach ($taxonomies as $taxonomy) {
      $options[$taxonomy->name] = $taxonomy->label;
    }

    return $options;
  }
}
