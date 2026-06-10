<?php

use Elementor\Icons_Manager;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$this->add_render_attribute('wrapper', 'class', 'sc_video_popup');
$this->add_render_attribute('button', 'class', 'sc_popup_link sc-popup-link');

if (!empty($settings['active_ripple'])) {
  $this->add_render_attribute('button', 'class', 'ripple');
}

if (!empty($settings['hover_animation'])) {
  $this->add_render_attribute('button', 'class', 'elementor-animation-' . $settings['hover_animation']);
}

$sc_video_url = '';
if ($settings['video_type'] === 'youtube') {
  $sc_video_url = $settings['video_url'];
} elseif ($settings['video_type'] === 'vimeo') {
  $sc_video_url = $settings['video_url_vimeo'];
} elseif ($settings['video_type'] === 'self_hosted') {
  $sc_video_url = $settings['self_hosted_video']['url'];
}

if (empty($sc_video_url)) {
  return;
}
?>

<div <?php $this->print_render_attribute_string("wrapper"); ?>>

  <a
    <?php $this->print_render_attribute_string("button"); ?>

    href="<?php echo esc_url($sc_video_url); ?>"
    data-glightbox="<?php echo esc_attr('sc-video-' . $this->get_id()); ?>"
    data-autoplay="<?php echo esc_attr($settings['video_autoplay']); ?>"
    data-width="<?php echo esc_attr($settings['popup_width']); ?>">

    <?php if ('yes' === $settings['active_spinner'] && !empty($settings['sipper_image']['url'])):
      echo '<img class="spinner_image" src="' . esc_url($settings['sipper_image']['url']) . '" alt="Spinner">';
    endif; ?>


    <?php $this->print_unescaped_setting('btn_text'); ?>
    <?php Icons_Manager::render_icon($settings['btn_icon'], ['aria-hidden' => 'true']); ?>
  </a>
</div>