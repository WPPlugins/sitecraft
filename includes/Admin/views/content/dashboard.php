<?php

/**
 * Dashboard content
 * 
 * @package SiteCraft
 */

if (!defined('ABSPATH')) {
  exit;
}

$settings = \SiteCraft\sitecraft_get_settings();
$total_widgets = count(\SiteCraft\sitecraft_get_widgets());
$total_pro_widgets = count(\SiteCraft\sitecraft_get_pro_widgets());
$enabled_widgets = count($settings['enabled_widgets']);
$total_extensions = count(\SiteCraft\sitecraft_get_extensions());
$enabled_extensions = count($settings['enabled_extensions']);
$total_integrations = count(\SiteCraft\sitecraft_get_integrations());
$enabled_integrations = count($settings['enabled_integrations']);


/**
 * Get tab URL.
 *
 * @param string $tab Tab slug.
 * @return string
 */
function get_tab_url($tab) {
  return add_query_arg(
    ['page' => 'sitecraft', 'tab' => $tab],
    admin_url('admin.php')
  );
}
?>
<div class="sc_overview">
  <!-- banner -->
  <div class="sc_banner relative overflow-hidden">
    <div class="hero-mesh absolute inset-0"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(white 1px, transparent 1px);background-size: 28px 28px;"></div>
    <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-white/5 border border-white/10"></div>
    <div class="absolute right-10 -bottom-16 w-48 h-48 rounded-full bg-white/5 border border-white/10"></div>
    <div class="absolute right-40 top-4 w-24 h-24 rounded-full bg-white/5"></div>

    <div class="sc_banner_content relative">
      <div class="banner_tags">
        <span class="tag_item">
          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap fill-current text-yellow-300">
            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
          </svg>
          <?php printf('v%s - Now Live', esc_html(SITECRAFT_VERSION)); ?>
        </span>
        <span class="tag_item">
          <span class="sc-pulse"></span>
          Elementor Active
        </span>
      </div>
      <h1 class="banner_title">Welcome to SiteCraft 🎉</h1>
      <p class="banner_desc">Powerful widgets, smooth GSAP animations & beautiful templates built for Elementor.</p>
      <div class="banner_buttons">
        <a href="<?php echo esc_url(admin_url('admin.php?page=sitecraft&tab=widgets')); ?>" class="sc-btn sc-btn-primary">
          Getting Started
          <i class="sc-icon sci-arrow-up-right"></i>
        </a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=sitecraft&tab=widgets')); ?>" class="sc-btn sc-btn-secondary">
          <i class="sc-icon sci-sparkles"></i>
          View Widgets
        </a>
      </div>
    </div>
  </div>

  <!-- stats card -->
  <div class="sc_stats_grid">
    <div class="sc_stat_card">
      <div class="card_icon"><i class="sc-icon sci-widgets"></i></div>
      <div class="card_content">
        <span class="number">
          <span class="enabled"><?php echo esc_html($enabled_widgets); ?></span><?php echo esc_html('/' . $total_widgets); ?>
        </span>
        <span class="text"><?php esc_html_e('Active Widgets', 'sitecraft'); ?></span>
      </div>
    </div>

    <div class="sc_stat_card extensions">
      <div class="card_icon"><i class="sc-icon sci-extensions"></i></div>
      <div class="card_content">
        <span class="number">
          <span class="enabled"><?php echo esc_html($enabled_extensions); ?></span><?php echo esc_html('/' . $total_extensions); ?>
        </span>
        <span class="text"><?php esc_html_e('Active Extensions', 'sitecraft'); ?></span>
      </div>
    </div>

    <div class="sc_stat_card integrations">
      <div class="card_icon"><i class="sc-icon sci-integrations"></i></div>
      <div class="card_content">
        <span class="number">
          <span class="enabled"><?php echo esc_html($enabled_integrations); ?></span><?php echo esc_html('/' . $total_integrations); ?>
        </span>
        <span class="text"><?php esc_html_e('Active Integrations', 'sitecraft'); ?></span>
      </div>
    </div>

    <div class="sc_stat_card pro">
      <div class="card_icon"><i class="sc-icon sci-pro"></i></div>
      <div class="card_content">
        <span class="number">
          <span class="enabled"><?php echo esc_html($total_pro_widgets); ?></span>
        </span>
        <span class="text"><?php esc_html_e('Pro Widgets', 'sitecraft'); ?></span>
      </div>
    </div>
  </div>

  <!-- quick action -->
  <div class="sc_quick_actions">
    <h2 class="actions_title"><?php esc_html_e('Quick Actions', 'sitecraft'); ?></h2>

    <div class="sc_quick_actions_grid">
      <div class="sc_quick_action_card">
        <div class="action_icon"><i class="sc-icon sci-rocket"></i></div>
        <div>
          <h1 class="action_title">Getting Started</h1>
          <div class="action_desc">New to SiteCraft? Follow our quick setup guide.</div>
        </div>
        <a href="<?php echo esc_url(admin_url('admin.php?page=sitecraft&tab=widgets')); ?>" class="action_link">
          Start Here
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>

      <div class="sc_quick_action_card docs">
        <div class="action_icon"><i class="sc-icon sci-template"></i></div>
        <div>
          <h1 class="action_title">Documentation</h1>
          <div class="action_desc">Browse full setup and usage guide for all widgets.</div>
        </div>
        <a href="https://sitecraft.themeshala.com/docs/" target="_blank" class="action_link">
          View Docs
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>

      <div class="sc_quick_action_card video">
        <div class="action_icon"><i class="sc-icon sci-video"></i></div>
        <div>
          <h1 class="action_title">Video Tutorials</h1>
          <div class="action_desc">Watch step-by-step videos for every feature.</div>
        </div>
        <a href="#" class="action_link">
          Watch Now
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>

      <div class="sc_quick_action_card support">
        <div class="action_icon"><i class="sc-icon sci-life-buoy"></i></div>
        <div>
          <h1 class="action_title">Support</h1>
          <div class="action_desc">Get answers from our team within 24 hours.</div>
        </div>
        <a href="https://wordpress.org/support/plugin/sitecraft/" target="_blank" class="action_link">
          Get Help
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>
  </div>
</div>