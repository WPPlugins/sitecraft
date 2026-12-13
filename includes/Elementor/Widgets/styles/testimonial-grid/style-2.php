<?php

use Elementor\Group_Control_Image_Size;
use Elementor\Utils;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$settings = $this->get_settings_for_display();

$sc_items = $settings['sc_testimonial_list'] ?? [];

$this->add_render_attribute('wrapper', 'class', "sc_testimonials_grid");

$this->add_render_attribute('name_args', 'class', 'name');
?>

<div <?php $this->print_render_attribute_string('wrapper'); ?>>
  <?php if (!empty($sc_items)): ?>
    <?php foreach ($sc_items as $sc_key => $sc_item):

      $sc_rating_value = $this->get_rating_value($sc_item);
      $sc_rating_scale = $this->get_rating_scale($sc_item);

      $this->add_render_attribute('widget_wrapper_' . $sc_key, [
        'class'      => 'sc-rating-wrapper',
        'content'    => $sc_rating_value,
        'role'       => 'img',
        'aria-label' => sprintf(
          /* translators: 1: Rating value, 2: Rating scale. */
          __('Rated %1$s out of %2$s', 'sitecraft'),
          $sc_rating_value,
          $sc_rating_scale
        ),
      ]);
    ?>
      <div class="sc_testimonial_item style-2">

        <div class="sc_reviewer">
          <div class="sc_reviewer_inner">
            <?php if (!empty($sc_item['sc_reviewer_image']['url']) && 'yes' === $settings['show_reviewer_image']): ?>
              <div class="reviewer_image">
                <?php if (!empty($sc_item['sc_reviewer_image']['id'])):
                  echo wp_kses_post(wp_get_attachment_image($sc_item['sc_reviewer_image']['id'], $settings['sc_image_size']));
                else:
                  echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($sc_item, 'sc_image', 'sc_reviewer_image'));
                endif; ?>
              </div>
            <?php endif; ?>

            <div class="reviewer_content">
              <!-- name -->
              <?php if (!empty($sc_item['sc_name'])): printf(
                  '<%1$s %2$s>%3$s</%1$s>',
                  tag_escape(Utils::validate_html_tag($settings['sc_tag'] ?? 'h5')),
                  $this->get_render_attribute_string('name_args'), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Elementor get_render_attribute_string().
                  wp_kses_post($sc_item['sc_name'])
                );
              endif; ?>

              <?php if (!empty($sc_item['sc_designation'])): ?>
                <!-- designation -->
                <span class="designation"><?php echo wp_kses_post($sc_item['sc_designation']); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <!-- rating -->
          <div <?php $this->print_render_attribute_string('widget_wrapper_' . $sc_key); ?>>
            <?php echo wp_kses_post($this->get_icon_markup($sc_item)); ?>
          </div>
        </div>

        <?php if (!empty($sc_item['sc_review'])): ?>
          <!-- reviewer text -->
          <div class="reviewer_text">
            <?php echo wp_kses_post($sc_item['sc_review']); ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php else:
    printf('%s', esc_html__('No testimonials found!', 'sitecraft'));
  endif; ?>
</div>