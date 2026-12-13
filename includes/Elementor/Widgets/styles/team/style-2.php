<?php

use Elementor\Group_Control_Image_Size;
use Elementor\Utils;
use Elementor\Icons_Manager;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$settings = $this->get_settings_for_display();

// content
$sc_name        = $settings['sc_name'] ?? "";
$sc_designation = $settings['sc_designation'] ?? "";
$sc_description = $settings['sc_description'] ?? "";
$link           = $settings['sc_link'] ?? "";

if (!empty($link['url'])) {
  $this->add_link_attributes('sc_name_link', $link);
  $sc_name = sprintf(
    '<a %s>%s</a>',
    $this->get_render_attribute_string('sc_name_link'),
    $sc_name
  );
}

$this->add_render_attribute('name_args', 'class', 'name');

// image
$scImageLink = $settings['image_link_enable'] ?? "";

if ('yes' === $scImageLink && !empty($link['url'])) {
  $this->add_link_attributes('sc_image_link', $link);

  $scImageHTML = sprintf(
    '<a %s>%s</a>',
    $this->get_render_attribute_string('sc_image_link'),

    Group_Control_Image_Size::get_attachment_image_html($settings, 'sc_image', 'sc_image')
  );
} else {
  $scImageHTML = Group_Control_Image_Size::get_attachment_image_html($settings, 'sc_image', 'sc_image');
}

// social media
$scShowSocials = $settings['show_sc_social_icons'] ?? "";
$scSocialIcons = $settings['sc_social_icons'] ?? [];
?>


<div class="sc_team_member style-2">
  <div class="team_member_inner">
    <?php if (!empty($settings['sc_image']['url'])): ?>
      <!-- image -->
      <div class="member_image ">
        <?php echo wp_kses_post($scImageHTML); ?>
      </div>
    <?php endif; ?>

    <div class="member_info">
      <!-- name -->
      <?php if (!empty($sc_name)): printf(
          '<%1$s %2$s>%3$s</%1$s>',
          tag_escape(Utils::validate_html_tag($settings['sc_tag'] ?? 'h3')),
          $this->get_render_attribute_string('name_args'), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Elementor get_render_attribute_string().
          wp_kses_post($sc_name)
        );
      endif; ?>

      <?php if (!empty($sc_designation)): ?>
        <!-- designation -->
        <span class="designation"><?php echo wp_kses_post($sc_designation); ?></span>
      <?php endif; ?>

      <?php if (!empty($sc_description)): ?>
        <!-- description -->
        <div class="desc"><?php echo wp_kses_post($sc_description); ?></div>
      <?php endif; ?>
    </div>

    <?php if ("yes" === $scShowSocials && !empty($scSocialIcons)): ?>
      <!-- socials -->
      <ul class="sc_socials socials">
        <?php foreach ($scSocialIcons as $scKey => $scSocialIcon):

          $scSocialLink = $scSocialIcon['sc_social_link'] ?? "";
        ?>
          <li>
            <?php if (!empty($scSocialLink['url'])):
              $this->add_link_attributes('social_link_' . $scKey, $scSocialLink);
            ?>
              <a class="social" <?php $this->print_render_attribute_string('social_link_' . $scKey); ?>>
                <?php Icons_Manager::render_icon($scSocialIcon['sc_social_icon'], ['aria-hidden' => 'true']); ?>
              </a>
            <?php else: ?>
              <span class="social">
                <?php Icons_Manager::render_icon($scSocialIcon['sc_social_icon'], ['aria-hidden' => 'true']); ?>
              </span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>