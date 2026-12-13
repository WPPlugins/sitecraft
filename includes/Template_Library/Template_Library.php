<?php

/**
 * Template library: loads Elementor templates from the SiteCraft server into the editor.
 *
 * @package SiteCraft
 */

namespace SiteCraft\Template_Library;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Template_Library class.
 */
class Template_Library {

  /**
   * Instance.
   *
   * @var Template_Library
   */
  private static $instance = null;

  /**
   * Get instance.
   *
   * @return Template_Library
   */
  public static function instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  private function __construct() {
    /**
     * Filter to disable the template library.
     *
     * @param bool $enabled Whether the library is enabled.
     */
    if (!apply_filters('sitecraft_template_library_enabled', \SiteCraft\sitecraft_is_advanced_enabled('enable_template_library'))) {
      return;
    }

    if (Server_Client::is_mock()) {
      new Mock_Preview();
    }

    $rest = new Rest_Controller();
    add_action('rest_api_init', [$rest, 'register_routes']);

    add_action('admin_init', [$this, 'add_privacy_policy_content']);
    add_action('elementor/editor/after_enqueue_styles', [$this, 'enqueue_styles']);
    add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_scripts']);
  }

  /**
   * Suggested text for the site's privacy policy.
   */
  public function add_privacy_policy_content() {
    if (!function_exists('wp_add_privacy_policy_content')) {
      return;
    }

    $text = '<h3>' . __('SiteCraft template library', 'sitecraft') . '</h3><p>' .
      __('When an editor opens the SiteCraft template library in Elementor, or inserts a template, the site requests the template list or the template from the SiteCraft template server (templates.themeshala.com). The request contains the plugin, Elementor and WordPress locale versions and the search, category and page being browsed. It does not contain visitor data, and no site address or license key is sent for free templates. Favorites are stored on this site only. If "Import images" is on, images used by an inserted template are downloaded from the SiteCraft server into the Media Library.', 'sitecraft') . '</p>';

    wp_add_privacy_policy_content('SiteCraft', wp_kses_post($text));
  }

  /**
   * Enqueue editor styles.
   */
  public function enqueue_styles() {
    wp_enqueue_style('sitecraft-template-library', SITECRAFT_ASSETS_URL . 'css/template-library/library.min.css', [], SITECRAFT_VERSION);
  }

  /**
   * Enqueue editor scripts.
   *
   * Nothing is requested from the template server here; that only happens when the
   * user opens the library.
   */
  public function enqueue_scripts() {
    wp_enqueue_script('sitecraft-template-library', SITECRAFT_ASSETS_URL . 'js/template-library/index.min.js', ['jquery', 'elementor-editor'], SITECRAFT_VERSION, true);

    $config = [
      'restUrl'     => esc_url_raw(rest_url(Rest_Controller::NAMESPACE_V1 . '/library/')),
      'nonce'       => wp_create_nonce('wp_rest'),
      'canInsertPro' => License::is_pro_unlocked(),
      // Canvas buttons: the round logo button (opens the last used tab); optional small Pages / Sections buttons beside it.
      'showLogoButton' => true,
      'showTabButtons' => false,
      'previewTrusted' => Server_Client::is_mock(),
      'logoUrl'     => SITECRAFT_ASSETS_URL . 'images/admin/template-logo.svg',
      'favorites'   => Rest_Controller::get_favorites(),
      'proCta'      => [
        'url'  => 'https://sitecraft.themeshala.com/pricing/',
        'text' => __('Get Pro', 'sitecraft'),
      ],
      'i18n'        => [
        'buttonTitle'  => __('Add SiteCraft Template', 'sitecraft'),
        'noFavorites'  => __('Hover a template and click the heart.', 'sitecraft'),
        'title'        => __('SiteCraft Library', 'sitecraft'),
        'close'        => __('Close', 'sitecraft'),
        'templates'    => __('Templates', 'sitecraft'),
        'pages'        => __('Pages', 'sitecraft'),
        'sections'     => __('Sections', 'sitecraft'),
        'comingSoon'   => __('Coming soon', 'sitecraft'),
        'search'       => __('Search', 'sitecraft'),
        'allCategories' => __('All categories', 'sitecraft'),
        'allTiers'     => __('Free & Pro', 'sitecraft'),
        'free'         => __('Free', 'sitecraft'),
        'pro'          => __('Pro', 'sitecraft'),
        'insert'       => __('Insert', 'sitecraft'),
        'inserting'    => __('Inserting…', 'sitecraft'),
        'loading'      => __('Loading…', 'sitecraft'),
        'empty'        => __('No templates found.', 'sitecraft'),
        'noTemplatesTitle' => __('No templates yet', 'sitecraft'),
        'noPagesTitle'  => __('No pages yet', 'sitecraft'),
        'noSectionsTitle' => __('No sections yet', 'sitecraft'),
        'emptyText'    => __('New designs will show up here. Use Sync to check again.', 'sitecraft'),
        'noFavoritesTitle' => __('No favorites yet', 'sitecraft'),
        'noMatchTitle' => __('Nothing found', 'sitecraft'),
        'noMatchText'  => __('Try another search or filter.', 'sitecraft'),
        'error'        => __('Could not load templates.', 'sitecraft'),
        'retry'        => __('Try again', 'sitecraft'),
        'insertFailed' => __('Could not insert this template.', 'sitecraft'),
        'proTemplate'  => __('Pro template', 'sitecraft'),
        'favorite'     => __('Add to favorites', 'sitecraft'),
        'unfavorite'   => __('Remove from favorites', 'sitecraft'),
        'favoritesOnly' => __('Favorites', 'sitecraft'),
        'back'         => __('Back to templates', 'sitecraft'),
        /* translators: %d: number of templates */
        'resultsCount' => __('%d templates', 'sitecraft'),
        'favoriteAdded' => __('Added to favorites', 'sitecraft'),
        'favoriteRemoved' => __('Removed from favorites', 'sitecraft'),
        'inserted'     => __('Template inserted', 'sitecraft'),
        'sync'         => __('Sync library', 'sitecraft'),
        'preview'      => __('Preview', 'sitecraft'),
        'previewFailed' => __('The live preview could not be loaded.', 'sitecraft'),
        'desktop'      => __('Desktop', 'sitecraft'),
        'tablet'       => __('Tablet', 'sitecraft'),
        'mobile'       => __('Mobile', 'sitecraft'),
        'backToList'   => __('Back', 'sitecraft'),
        'insertAll'    => __('Insert all pages', 'sitecraft'),
        'viewKit'      => __('View', 'sitecraft'),
        'pagesCount'   => __('pages', 'sitecraft'),
      ],
    ];

    $config['showPro'] = self::show_pro();

    /**
     * Filter the editor config of the template library.
     *
     * @param array $config Config passed to the editor script.
     */
    $config = (array) apply_filters('sitecraft_template_library_config', $config);

    wp_add_inline_script('sitecraft-template-library', 'window.sitecraftLibrary = ' . wp_json_encode($config) . ';', 'before');
  }

  /**
   * Whether Pro templates are listed. Off until Pro is on sale.
   */
  public static function show_pro() {
    return (bool) apply_filters('sitecraft_template_library_show_pro', false);
  }
}
