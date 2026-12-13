<?php

/**
 * Single Template
 *
 * @package SiteCraft
 * @since 1.0.1
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

get_header(); ?>

<div class="full-width sc-single-content">
  <?php
  while (have_posts()) {
    the_post();
    do_action('sc_single_content');
  }
  ?>
</div>

<?php get_footer();
