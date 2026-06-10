<?php

/**
 * Header Template
 *
 * @package SiteCraft
 * @since 1.0.1
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php if (is_singular() && pings_open(get_queried_object())) : ?>
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
  <?php endif; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <?php wp_body_open(); ?>

  <a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e('Skip to content', 'sitecraft'); ?>
  </a>

  <?php
  /**
   * Hook: sc_header_content.
   *
   * Output custom header builder content (Elementor).
   */
  do_action('sc_header_content');
