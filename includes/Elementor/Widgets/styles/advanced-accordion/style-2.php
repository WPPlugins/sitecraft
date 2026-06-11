<?php

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
use Elementor\Utils;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

$this->add_render_attribute('wrapper', 'class', 'sc_a_accordion');

$scId = substr($this->get_id_int(), 0, 3);
?>

<div <?php $this->print_render_attribute_string('wrapper'); ?>>
  <?php foreach ($settings['tabs2'] as $scIndex => $scItem):
    $tab_count = $scIndex + 1;

    $tab_title_setting_key = $this->get_repeater_setting_key('tab2_title', 'tabs2', $scIndex);

    $scTabContentSettingKey = $this->get_repeater_setting_key('tab2_content', 'tabs2', $scIndex);

    $this->add_render_attribute($tab_title_setting_key, [
      'id'            => 'tab-title-' . $scId . $tab_count,
      'class'         => ['tab_title'],
      'data-tab'      => $tab_count,
      'role'          => 'button',
      'aria-controls' => 'tab-content-' . $scId . $tab_count,
      'aria-expanded' => 'false',
    ]);

    $this->add_render_attribute($scTabContentSettingKey, [
      'id'              => 'tab-content-' . $scId . $tab_count,
      'class'           => ['tab_content'],
      'data-tab'        => $tab_count,
      'role'            => 'region',
      'aria-labelledby' => 'tab-title-' . $scId . $tab_count,
    ]);

    $scTabBtnId = 'tab_btn_' . $scIndex;
    $this->add_link_attributes($scTabBtnId, $scItem['tab2_btn_link']);
  ?>
    <div class="sc_accordion_item">
      <<?php Utils::print_validated_html_tag($settings['sc_tag']); ?>
        <?php $this->print_render_attribute_string($tab_title_setting_key); ?>>

        <span class="accordion-icon accordion-icon-<?php echo esc_attr($settings['icon_align']); ?>" aria-hidden="true">
          <span class="icon-closed"><?php Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']); ?></span>
          <span class="icon-opened"><?php Icons_Manager::render_icon($settings['selected_active_icon'], ['aria-hidden' => 'true']); ?></span>
        </span>

        <span class="accordion_title" tabindex="0">
          <?php if (!empty($scItem['tab2_count'])): ?>
            <span class="count"><?php $this->print_unescaped_setting('tab2_count', 'tabs2', $scIndex); ?></span>
          <?php endif; ?>

          <?php $this->print_unescaped_setting('tab2_title', 'tabs2', $scIndex); ?>
        </span>
      </<?php Utils::print_validated_html_tag($settings['sc_tag']); ?>>

      <div <?php $this->print_render_attribute_string($scTabContentSettingKey); ?>>

        <div class="content_wrap">
          <?php if (!empty($scItem['tab2_image']['url'])): ?>
            <div class="sc_image">
              <?php echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($scItem, 'full', 'tab2_image')); ?>
            </div>
          <?php endif; ?>

          <div class="sc_content">
            <?php $this->print_text_editor($scItem['tab2_content']); ?>

            <?php if (!empty($scItem['tab2_btn_text'])): ?>
              <a <?php $this->print_render_attribute_string($scTabBtnId); ?> class="sc_btn">
                <?php echo esc_html($scItem['tab2_btn_text']); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- schema -->
  <?php if (isset($settings['faq_schema']) && 'yes' === $settings['faq_schema']) {
    $scJson = [
      '@context'   => 'https://schema.org',
      '@type'      => 'FAQPage',
      'mainEntity' => [],
    ];

    foreach ($settings['tabs2'] as $scIndex => $scItem) {
      $scJson['mainEntity'][] = [
        '@type'          => 'Question',
        'name'           => wp_kses_post($scItem['tab2_title']),
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => $this->parse_text_editor($scItem['tab2_content']),
        ],
      ];
    }
  ?>
    <script type="application/ld+json">
      <?php echo wp_json_encode($scJson); ?>
    </script>
  <?php } ?>
</div>