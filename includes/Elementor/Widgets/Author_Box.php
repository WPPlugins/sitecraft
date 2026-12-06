<?php

namespace SiteCraft\Elementor\Widgets;

/**
 * Author Box Elementor Widget
 *
 * @package SiteCraft
 * @since 1.1.0
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use SiteCraft\Elementor\Traits\Widget_Base as SiteCraft_Widget_Trait;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

class Author_Box extends Widget_Base {

  use SiteCraft_Widget_Trait;

  public function get_widget_key() {
    return 'author-box';
  }

  public function get_categories() {
    return ['sitecraft-single'];
  }

  public function get_style_depends() {
    return ['sc-author-box'];
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  protected function register_controls() {
    $this->register_content_controls();
    $this->register_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section('_sc_section_content', ['label' => esc_html__('Author Box', 'sitecraft')]);

    $this->add_control('source', [
      'label'   => esc_html__('Author', 'sitecraft'),
      'type'    => Controls_Manager::SELECT,
      'default' => 'current',
      'options' => [
        'current' => esc_html__('Current Post Author', 'sitecraft'),
        'custom'  => esc_html__('Custom User', 'sitecraft'),
      ],
    ]);

    $this->add_control('custom_user', [
      'label'     => esc_html__('User', 'sitecraft'),
      'type'      => Controls_Manager::SELECT,
      'options'   => $this->get_user_options(),
      'condition' => ['source' => 'custom'],
    ]);

    $this->add_control('layout', [
      'label'        => esc_html__('Avatar Position', 'sitecraft'),
      'type'         => Controls_Manager::SELECT,
      'default'      => 'left',
      'options'      => [
        'left'  => esc_html__('Left', 'sitecraft'),
        'top'   => esc_html__('Top', 'sitecraft'),
        'right' => esc_html__('Right', 'sitecraft'),
      ],
      'prefix_class' => 'sc-author-layout-',
    ]);

    $this->add_control('show_avatar', [
      'label'        => esc_html__('Avatar', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => 'yes',
      'separator'    => 'before',
    ]);
    $this->add_control('show_label', [
      'label'        => esc_html__('Label (e.g. "Written by")', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => '',
    ]);
    $this->add_control('label_text', [
      'label'     => esc_html__('Label Text', 'sitecraft'),
      'type'      => Controls_Manager::TEXT,
      'default'   => esc_html__('Written by', 'sitecraft'),
      'condition' => ['show_label' => 'yes'],
    ]);
    $this->add_control('name_tag', [
      'label'   => esc_html__('Name HTML Tag', 'sitecraft'),
      'type'    => Controls_Manager::SELECT,
      'default' => 'h4',
      'options' => ['h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'span' => 'span'],
    ]);
    $this->add_control('link_name', [
      'label'        => esc_html__('Link Name to Author Archive', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => 'yes',
    ]);
    $this->add_control('show_bio', [
      'label'        => esc_html__('Biography', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => 'yes',
    ]);
    $this->add_control('show_website', [
      'label'        => esc_html__('Website Link', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => '',
    ]);
    $this->add_control('show_archive_link', [
      'label'        => esc_html__('"All Posts" Link', 'sitecraft'),
      'type'         => Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default'      => '',
    ]);
    $this->add_control('archive_text', [
      'label'     => esc_html__('"All Posts" Text', 'sitecraft'),
      'type'      => Controls_Manager::TEXT,
      'default'   => esc_html__('View all posts', 'sitecraft'),
      'condition' => ['show_archive_link' => 'yes'],
    ]);
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    // Box.
    $this->start_controls_section('_sc_section_box', [
      'label' => esc_html__('Box', 'sitecraft'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ]);
    $this->add_group_control(Group_Control_Background::get_type(), [
      'name'     => 'box_background',
      'types'    => ['classic', 'gradient'],
      'selector' => '{{WRAPPER}} .sc-author-box',
    ]);
    $this->add_group_control(Group_Control_Border::get_type(), [
      'name'     => 'box_border',
      'selector' => '{{WRAPPER}} .sc-author-box',
    ]);
    $this->add_responsive_control('box_radius', [
      'label'      => esc_html__('Border Radius', 'sitecraft'),
      'type'       => Controls_Manager::DIMENSIONS,
      'size_units' => ['px', '%', 'em'],
      'selectors'  => ['{{WRAPPER}} .sc-author-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
    ]);
    $this->add_responsive_control('box_padding', [
      'label'      => esc_html__('Padding', 'sitecraft'),
      'type'       => Controls_Manager::DIMENSIONS,
      'size_units' => ['px', '%', 'em'],
      'selectors'  => ['{{WRAPPER}} .sc-author-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
    ]);
    $this->add_responsive_control('box_gap', [
      'label'      => esc_html__('Avatar Gap', 'sitecraft'),
      'type'       => Controls_Manager::SLIDER,
      'size_units' => ['px'],
      'range'      => ['px' => ['min' => 0, 'max' => 100]],
      'selectors'  => ['{{WRAPPER}} .sc-author-box' => 'gap: {{SIZE}}{{UNIT}};'],
    ]);
    $this->end_controls_section();

    // Avatar.
    $this->start_controls_section('_sc_section_avatar', [
      'label'     => esc_html__('Avatar', 'sitecraft'),
      'tab'       => Controls_Manager::TAB_STYLE,
      'condition' => ['show_avatar' => 'yes'],
    ]);
    $this->add_responsive_control('avatar_size', [
      'label'      => esc_html__('Size', 'sitecraft'),
      'type'       => Controls_Manager::SLIDER,
      'size_units' => ['px'],
      'range'      => ['px' => ['min' => 20, 'max' => 300]],
      'default'    => ['size' => 90, 'unit' => 'px'],
      'selectors'  => ['{{WRAPPER}} .sc-author-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'],
    ]);
    $this->add_responsive_control('avatar_radius', [
      'label'      => esc_html__('Border Radius', 'sitecraft'),
      'type'       => Controls_Manager::SLIDER,
      'size_units' => ['px', '%'],
      'range'      => ['px' => ['min' => 0, 'max' => 150], '%' => ['min' => 0, 'max' => 50]],
      'default'    => ['size' => 50, 'unit' => '%'],
      'selectors'  => ['{{WRAPPER}} .sc-author-avatar img' => 'border-radius: {{SIZE}}{{UNIT}};'],
    ]);
    $this->end_controls_section();

    // Name.
    $this->start_controls_section('_sc_section_name', [
      'label' => esc_html__('Name & Label', 'sitecraft'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ]);
    $this->add_group_control(Group_Control_Typography::get_type(), [
      'name'     => 'name_typography',
      'selector' => '{{WRAPPER}} .sc-author-name',
    ]);
    $this->add_control('name_color', [
      'label'     => esc_html__('Name Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-name, {{WRAPPER}} .sc-author-name a' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('name_hover_color', [
      'label'     => esc_html__('Name Hover Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-name a:hover' => 'color: {{VALUE}};'],
    ]);
    $this->add_group_control(Group_Control_Typography::get_type(), [
      'name'      => 'label_typography',
      'selector'  => '{{WRAPPER}} .sc-author-label',
      'separator' => 'before',
      'condition' => ['show_label' => 'yes'],
    ]);
    $this->add_control('label_color', [
      'label'     => esc_html__('Label Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-label' => 'color: {{VALUE}};'],
      'condition' => ['show_label' => 'yes'],
    ]);
    $this->end_controls_section();

    // Bio & links.
    $this->start_controls_section('_sc_section_bio', [
      'label' => esc_html__('Biography & Links', 'sitecraft'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ]);
    $this->add_group_control(Group_Control_Typography::get_type(), [
      'name'     => 'bio_typography',
      'selector' => '{{WRAPPER}} .sc-author-bio',
    ]);
    $this->add_control('bio_color', [
      'label'     => esc_html__('Biography Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-bio' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('link_color', [
      'label'     => esc_html__('Link Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-links a' => 'color: {{VALUE}};'],
    ]);
    $this->add_control('link_hover_color', [
      'label'     => esc_html__('Link Hover Color', 'sitecraft'),
      'type'      => Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .sc-author-links a:hover' => 'color: {{VALUE}};'],
    ]);
    $this->end_controls_section();
  }

  /**
   * User options for the "custom user" control (authors and above, capped for performance).
   */
  private function get_user_options() {
    $options = [];
    $users   = get_users([
      'capability' => 'edit_posts',
      'number'     => 100,
      'fields'     => ['ID', 'display_name'],
    ]);
    foreach ($users as $user) {
      $options[$user->ID] = $user->display_name;
    }
    return $options;
  }

  /**
   * Resolve the author ID.
   */
  private function get_author_id($settings) {
    if ('custom' === $settings['source'] && !empty($settings['custom_user'])) {
      return (int) $settings['custom_user'];
    }

    if (is_author()) {
      return (int) get_queried_object_id();
    }

    $post_id = get_the_ID();
    // Theme Builder templates have no real author for the visitor: preview with the latest post's author.
    if ('sc_theme_builder' === get_post_type($post_id)) {
      $recent = get_posts(['numberposts' => 1, 'post_status' => 'publish']);
      if (!empty($recent)) {
        return (int) $recent[0]->post_author;
      }
    }

    $author_id = $post_id ? (int) get_post_field('post_author', $post_id) : 0;
    return $author_id ?: (int) get_current_user_id();
  }

  protected function render_widget() {
    $settings  = $this->get_settings_for_display();
    $author_id = $this->get_author_id($settings);

    if (!$author_id || !get_userdata($author_id)) {
      return;
    }

    $name    = get_the_author_meta('display_name', $author_id);
    $bio     = get_the_author_meta('description', $author_id);
    $website = get_the_author_meta('user_url', $author_id);
    $archive = get_author_posts_url($author_id);
    $tag     = in_array($settings['name_tag'], ['h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span'], true) ? $settings['name_tag'] : 'h4';
?>
    <div class="sc-author-box">
      <?php if ('yes' === $settings['show_avatar']) : ?>
        <div class="sc-author-avatar">
          <?php echo get_avatar($author_id, 300, '', $name); ?>
        </div>
      <?php endif; ?>

      <div class="sc-author-content">
        <?php if ('yes' === $settings['show_label'] && !empty($settings['label_text'])) : ?>
          <span class="sc-author-label"><?php echo esc_html($settings['label_text']); ?></span>
        <?php endif; ?>

        <<?php echo esc_attr($tag); ?> class="sc-author-name">
          <?php if ('yes' === $settings['link_name']) : ?>
            <a href="<?php echo esc_url($archive); ?>"><?php echo esc_html($name); ?></a>
          <?php else : ?>
            <?php echo esc_html($name); ?>
          <?php endif; ?>
        </<?php echo esc_attr($tag); ?>>

        <?php if ('yes' === $settings['show_bio'] && $bio) : ?>
          <p class="sc-author-bio"><?php echo wp_kses_post($bio); ?></p>
        <?php endif; ?>

        <?php
        $show_site    = 'yes' === $settings['show_website'] && $website;
        $show_archive = 'yes' === $settings['show_archive_link'];
        if ($show_site || $show_archive) :
        ?>
          <div class="sc-author-links">
            <?php if ($show_site) : ?>
              <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener"><?php echo esc_html(preg_replace('#^https?://#', '', untrailingslashit($website))); ?></a>
            <?php endif; ?>
            <?php if ($show_archive) : ?>
              <a href="<?php echo esc_url($archive); ?>"><?php echo esc_html($settings['archive_text']); ?></a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
<?php
  }
}
