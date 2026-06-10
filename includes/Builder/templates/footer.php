<?php

/**
 * Footer Template
 *
 * @package SiteCraft
 * @since 1.0.1
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}


/**
 * Hook: sc_footer_content.
 *
 * Output custom footer builder content (Elementor).
 */
do_action('sc_footer_content');

wp_footer(); ?>
</body>

</html>