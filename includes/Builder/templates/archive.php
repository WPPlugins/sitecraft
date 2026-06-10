<?php

/**
 * Archive Template
 *
 * @package SiteCraft
 * @since 1.0.1
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

get_header(); ?>

<div class="full-width sc-archive-content">
  <?php do_action('sc_archive_content'); ?>
</div>

<?php get_footer();
