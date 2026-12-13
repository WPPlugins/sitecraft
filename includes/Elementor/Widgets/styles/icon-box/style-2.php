<?php

use Elementor\Group_Control_Image_Size;
use Elementor\Utils;
use Elementor\Icons_Manager;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$settings = $this->get_settings_for_display();

$this->add_render_attribute('wrapper', 'class', 'sc_icon_box');
if ('image' === $settings['icon_type']) {
  $this->add_render_attribute('wrapper', 'class', 'icon_box_img');
}

$title = $settings['sc_title'] ?? "";

if (!empty($settings['link']['url'])) {
  $this->add_link_attributes('sc_link', $settings['link']);
  $title = sprintf(
    '<a %s>%s</a>',
    $this->get_render_attribute_string('sc_link'),
    $title
  );
}
$this->add_render_attribute('title_args', 'class', 'icon_box_title');
?>

<div <?php $this->print_render_attribute_string('wrapper'); ?>>
  <?php if (isset($settings['icon']['value']) && !empty($settings['icon']['value'])): ?>
    <span class=" sc_icon">
      <?php Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
    </span>
  <?php elseif ('image' === $settings['icon_type'] && !empty($settings['icon_image']['url'])): ?>
    <span class="sc_img">
      <?php echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($settings, 'full', 'icon_image')); ?>
    </span>
  <?php endif; ?>


  <div class="sc_icon_box_content">
    <?php if (!empty($settings['number_title'])): ?>
      <div class="sc_number"><?php echo esc_html($settings['number_title']); ?></div>
    <?php endif; ?>

    <!-- title -->
    <?php if (!empty($title)): printf(
        '<%1$s %2$s>%3$s</%1$s>',
        tag_escape(Utils::validate_html_tag($settings['sc_tag'] ?? 'h4')),
        $this->get_render_attribute_string('title_args'), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Elementor get_render_attribute_string().
        wp_kses_post($title)
      );
    endif; ?>

    <?php if (!empty($settings['sc_description'])):
      $this->add_inline_editing_attributes('sc_description');
    ?>
      <!-- description -->
      <div class="icon_box_description elementor-inline-editing" <?php echo esc_attr($this->get_render_attribute_string('sc_description')); ?>>
        <?php echo wp_kses_post($settings['sc_description']); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($settings['features'])): ?>
      <ul class="feature_list">
        <?php foreach ($settings['features'] as $scItem): ?>
          <li>
            <?php Icons_Manager::render_icon($scItem['feature_icon'], ['aria-hidden' => 'true']); ?>
            <span><?php echo esc_html($scItem['feature_text']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ("yes" === $settings['show_read_more'] && !empty($settings['read_more_text'])):

      $scButtonText = $settings['read_more_text'] ?? "";

      if (!empty($settings['link']['url'])) {
        $this->add_link_attributes('sc_btn_link', $settings['link']);
        $this->add_render_attribute('sc_btn_link', 'class', 'sc_btn');

        $scButtonText = sprintf(
          '<a %s>%s</a>',
          $this->get_render_attribute_string('sc_btn_link'),
          $scButtonText
        );

        echo wp_kses_post($scButtonText);
      } else {
        echo '<div class="sc_btn">' . wp_kses_post($scButtonText) . '</div>';
      } ?>
    <?php endif; ?>
  </div>
</div>