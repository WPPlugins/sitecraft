<?php

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
use Elementor\Utils;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

//wrapper class
$this->add_render_attribute('wrapper', 'class', 'sc_posts_wrap style-6');
?>

<div <?php $this->print_render_attribute_string('wrapper'); ?>>

  <?php if ($query->have_posts()) : ?>
    <div class="sc-posts">
      <?php while ($query->have_posts()): $query->the_post(); ?>
        <article <?php post_class('sc-post'); ?>>
          <?php if ("yes" == $settings['show_date']): ?>
            <div class="post_video_date">
              <div class="sc-meta_video">
                <span class="meta_day"><?php echo get_the_date('D'); ?></span>
                <span class="meta_year"><?php echo get_the_date('d'); ?></span>
                <span class="meta_month"><?php echo get_the_date('F'); ?></span>
              </div>
            </div>
          <?php endif; ?>

          <?php if (has_post_thumbnail()) :
            $thumb_id = get_post_thumbnail_id();
            $format = get_post_format(); ?>
            <!-- thumb -->
            <div class="posts_video_thumb">
              <div class="thumb">
                <a href="<?php echo esc_url(get_permalink()); ?>" aria-label="<?php the_title(); ?>">
                  <?php echo wp_get_attachment_image($thumb_id, $settings['thumbnail_size'], false, ['loading' => 'lazy', 'class' => 'img-responsive']); ?>
                </a>
              </div>
              <div class="thumb_icon">
                <?php if ('audio' === $format) {
                  Icons_Manager::render_icon($settings['post_audio_icon'], ['aria-hidden' => 'true']);
                } elseif ('video' === $format) {
                  Icons_Manager::render_icon($settings['video_selected_icon'], ['aria-hidden' => 'true']);
                } elseif ('gallery' === $format) {
                  Icons_Manager::render_icon($settings['post_gallery_icon'], ['aria-hidden' => 'true']);
                } else {
                  Icons_Manager::render_icon($settings['post_thumb_icon'], ['aria-hidden' => 'true']);
                } ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="content">
            <?php if ("yes" == $settings['show_taxonomy']):
              $taxonomy = $settings['post_taxonomy'];

              if (empty($taxonomy) || ! taxonomy_exists($taxonomy)) {
                return;
              }

              $terms = get_the_terms(get_the_ID(), $taxonomy);

              if (empty($terms)) {
                return;
              }; ?>
              <!-- taxonomy -->
              <ul class="sc-taxonomy">
                <?php foreach ($terms as $term) {
                  printf(
                    '<li><a href="%1$s">%2$s</a></li>',
                    esc_url(get_term_link($term->slug, $taxonomy)),
                    esc_html($term->name)
                  );
                } ?>
              </ul>
            <?php endif; ?>

            <?php
            $tag = Utils::validate_html_tag($settings['title_tag'] ?? 'h3');
            $title = get_the_title();

            if ($title) :

              $max_length = ! empty($settings['title_length']) ? (int) $settings['title_length'] : 0;
              $highlight  = ! empty($settings['highlight_title_length']) ? (int) $settings['highlight_title_length'] : 0;

              if ($max_length > 0) {
                $title = wp_trim_words($title, $max_length);
              }

              if ($highlight > 0) {
                $title = $this->sc_wrap_first_n_words($title, $highlight);
              } ?>

              <<?php echo esc_attr($tag); ?> class="title">
                <a href="<?php echo esc_url(get_permalink()); ?>">
                  <?php echo wp_kses_post($title); ?>
                </a>
              </<?php echo esc_attr($tag); ?>>
            <?php endif; ?>

            <?php if ("yes" == $settings['show_author'] || "yes" == $settings['show_comment']): ?>
              <!-- meta -->
              <ul class="sc-meta">
                <?php if ("yes" == $settings['show_author']): ?>
                  <li>
                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                      <?php echo esc_html(get_the_author()); ?>
                    </a>
                  </li>
                <?php endif;

                if ("yes" == $settings['show_comment']): ?>
                  <li><span><?php comments_number(); ?></span></li>
                <?php endif; ?>
              </ul>
            <?php endif; ?>

            <?php if (($settings['show_excerpt'] ?? '') === 'yes') : ?>
              <div class="desc">
                <?php
                $max_length = ! empty($settings['excerpt_length'])
                  ? (int) $settings['excerpt_length']
                  : 20;

                if (has_excerpt()) {
                  // Manual excerpt
                  $excerpt = get_the_excerpt();
                } else {
                  // Auto-generated excerpt from content
                  $excerpt = wp_trim_words(get_the_content(), $max_length);
                }

                echo wp_kses_post($excerpt);
                ?>
              </div>
            <?php endif; ?>

            <?php if (($settings['show_read_more'] ?? '') === 'yes') :
              $read_more  = $settings['read_more_text'] ?? '';
              $icon_align = $settings['icon_align'] ?? 'right';
              $icon       = $settings['selected_icon'] ?? [];

              $aria_label = sprintf(
                /* translators: %s: post title */
                esc_attr__('Read more about %s', 'sitecraft'),
                get_the_title()
              ); ?>

              <a class="link sc_button icon-<?php echo esc_attr($icon_align); ?>"
                href="<?php echo esc_url(get_permalink()); ?>">

                <span class="screen-reader-text">
                  <?php echo esc_html($aria_label); ?>
                </span>

                <?php if ('left' === $icon_align && ! empty($icon['value'])) : ?>
                  <span class="icon">
                    <?php Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']); ?>
                  </span>
                <?php endif; ?>

                <?php if ($read_more) : ?>
                  <span class="text"><?php echo esc_html($read_more); ?></span>
                <?php endif; ?>

                <?php if ('right' === $icon_align && ! empty($icon['value'])) : ?>
                  <span class="icon">
                    <?php Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']); ?>
                  </span>
                <?php endif; ?>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile;
      wp_reset_postdata(); ?>
    </div>
  <?php else :
    printf("%s", esc_html__('No post available!', 'sitecraft'));
  endif;

  // pagination
  $this->render_pagination();
  ?>
</div>