<?php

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
  <?php foreach ($settings['tabs'] as $scIndex => $scItem):
    $scTabCount = $scIndex + 1;

    $scTabTitleSettingKey = $this->get_repeater_setting_key('tab_title', 'tabs', $scIndex);

    $scTabContentSettingKey = $this->get_repeater_setting_key('tab_content', 'tabs', $scIndex);

    $this->add_render_attribute($scTabTitleSettingKey, [
      'id'            => 'tab-title-' . $scId . $scTabCount,
      'class'         => ['tab_title'],
      'data-tab'      => $scTabCount,
      'role'          => 'button',
      'aria-controls' => 'tab-content-' . $scId . $scTabCount,
      'aria-expanded' => 'false',
    ]);

    $this->add_render_attribute($scTabContentSettingKey, [
      'id'              => 'tab-content-' . $scId . $scTabCount,
      'class'           => ['tab_content'],
      'data-tab'        => $scTabCount,
      'role'            => 'region',
      'aria-labelledby' => 'tab-title-' . $scId . $scTabCount,
    ]);
  ?>
    <div class="sc_accordion_item">
      <<?php Utils::print_validated_html_tag($settings['sc_tag']); ?>
        <?php $this->print_render_attribute_string($scTabTitleSettingKey); ?>>

        <span class="accordion-icon accordion-icon-<?php echo esc_attr($settings['icon_align']); ?>" aria-hidden="true">
          <span class="icon-closed"><?php Icons_Manager::render_icon($settings['selected_icon'], ['aria-hidden' => 'true']); ?></span>
          <span class="icon-opened"><?php Icons_Manager::render_icon($settings['selected_active_icon'], ['aria-hidden' => 'true']); ?></span>
        </span>

        <span class="accordion_title" tabindex="0">
          <?php if (!empty($scItem['tab_count'])): ?>
            <span class="count"><?php $this->print_unescaped_setting('tab_count', 'tabs', $scIndex); ?></span>
          <?php endif; ?>

          <?php $this->print_unescaped_setting('tab_title', 'tabs', $scIndex); ?>
        </span>
      </<?php Utils::print_validated_html_tag($settings['sc_tag']); ?>>

      <div <?php $this->print_render_attribute_string($scTabContentSettingKey); ?>>
        <?php $this->print_text_editor($scItem['tab_content']); ?>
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

    foreach ($settings['tabs'] as $scIndex => $scItem) {
      $scJson['mainEntity'][] = [
        '@type'          => 'Question',
        'name'           => wp_kses_post($scItem['tab_title']),
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => $this->parse_text_editor($scItem['tab_content']),
        ],
      ];
    }
  ?>
    <script type="application/ld+json">
      <?php echo wp_json_encode($scJson); ?>
    </script>
  <?php } ?>
</div>