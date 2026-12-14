<?php

/**
 * Plugin configuration.
 *
 * @package SiteCraft
 */

namespace SiteCraft;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Get plugin configuration.
 *
 * @return array
 */
function sitecraft_get_config() {
  return [
    'widgets'    => [
      'is_active' => true,
      'label'     => 'Widgets',
      'elements'  => [
        'general-widgets'  => [
          'title'       => 'General',
          'is_active'   => true,
          'description' => 'Essential widgets for everyday use',
          'icon'        => '',
          'order'       => 1,
          'elements'    => [
            'heading'            => [
              'label'         => 'Heading',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'icon'          => 'sc-icon sci-heading',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('heading/'),
              'youtube_url'   => '',
              'keywords'      => ['heading', 'title', 'text', 'headline', 'section title', 'elementor heading', 'sc', 'sitecraft'],
              'description'   => 'Add customizable headings and titles with full typography, color, and alignment control.',
            ],
            'paragraph'          => [
              'label'         => 'Paragraph',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'icon'          => 'sc-icon sci-paragraph',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('paragraph/'),
              'youtube_url'   => '',
              'keywords'      => ['paragraph', 'text', 'content', 'body text', 'description', 'elementor paragraph', 'sc', 'sitecraft'],
              'description'   => 'Add clean, readable paragraph text with full control over typography, spacing, and color.',
            ],
            'button'             => [
              'label'         => 'Button',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['button', 'cta', 'link', 'action', 'call to action', 'elementor button', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-button',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('button/'),
              'youtube_url'   => '',
              'description'   => 'Create customizable buttons with text, links, icons, and styling options for clear call-to-actions.',
            ],
            'image-gallery'      => [
              'label'         => 'Image Gallery',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['gallery', 'images', 'photo gallery', 'image grid', 'media', 'elementor gallery', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-image-gallery',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('image-gallery/'),
              'youtube_url'   => '',
              'description'   => 'Display images in a responsive gallery layout with flexible spacing, styling, and layout controls.',
            ],
            'team'               => [
              'label'         => 'Team',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['team', 'members', 'staff', 'profiles', 'people', 'elementor team', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-team',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('team/'),
              'youtube_url'   => '',
              'description'   => 'Showcase team members with photos, names, roles, and social links in a clean, professional layout.',
            ],
            'video-popup'        => [
              'label'         => 'Video Popup',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['video', 'popup', 'video popup', 'lightbox', 'youtube', 'vimeo', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-video-popup',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('video-popup/'),
              'youtube_url'   => '',
              'description'   => 'Open videos in a stylish popup lightbox from YouTube, Vimeo, or self-hosted sources.',
            ],
            'contact-form-7'     => [
              'label'         => 'Contact Form 7',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['contact form 7', 'cf7', 'contact form', 'form', 'email form', 'elementor cf7', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-form',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('contact-form-7/'),
              'youtube_url'   => '',
              'description'   => 'Easily display and style Contact Form 7 forms with full design and layout control.',
            ],
            'social-icons'       => [
              'label'         => 'Social Icons',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['social icons', 'social media', 'icons', 'social links', 'networks', 'elementor social', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-social-icons',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('social-icons/'),
              'youtube_url'   => '',
              'description'   => 'Add social media icons with customizable styles, colors, layouts, and link options.',
            ],
            'testimonials-grid'  => [
              'label'         => 'Testimonials Grid',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['testimonials', 'reviews', 'feedback', 'testimonials grid', 'client reviews', 'elementor testimonials', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-testimonial',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('testimonials-grid/'),
              'youtube_url'   => '',
              'description'   => 'Display customer testimonials in a responsive grid layout with flexible styling options.',
            ],
            'advanced-accordion' => [
              'label'         => 'Advanced Accordion',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['accordion', 'toggle', 'faq', 'collapsible', 'expandable', 'elementor accordion', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-accordion',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('advanced-accordion/'),
              'youtube_url'   => '',
              'description'   => 'Create collapsible sections to organize content like FAQs, features, or step-by-step guides.',
            ],
            'icon-box'           => [
              'label'         => 'Icon Box',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['icon box', 'icon', 'box', 'feature box', 'icon box', 'highlight', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-custom-icons',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('icon-box/'),
              'youtube_url'   => '',
              'description'   => 'Create informative boxes with icons, titles, and descriptions to highlight features or services.',
            ],
          ],
        ],
        'creative-widgets' => [
          'title'       => 'Creative',
          'is_active'   => true,
          'description' => 'Advanced creative widgets for unique designs',
          'icon'        => '',
          'order'       => 2,
          'elements'    => [
            'counter'   => [
              'label'         => 'Counter',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['counter', 'count', 'number', 'stats', 'counter widget', 'animated number', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-counter',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('counter/'),
              'youtube_url'   => '',
              'description'   => 'Show animated counters for statistics, milestones, or achievements with customizable styling and speed.',
            ],
            'countdown' => [
              'label'         => 'Countdown',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['countdown', 'timer', 'count down', 'sale timer', 'event timer', 'deadline', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-countdown',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('countdown/'),
              'youtube_url'   => '',
              'description'   => 'Display a countdown timer for events, launches, sales, or deadlines with customizable styles and formats.',
            ],
          ],
        ],
        'hf-elements'      => [
          'title'       => 'Header & Footer',
          'is_active'   => true,
          'description' => '',
          'icon'        => '',
          'order'       => 3,
          'elements'    => [
            'site-logo' => [
              'label'         => 'Site Logo',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['site logo', 'logo', 'brand', 'header logo', 'site identity', 'elementor logo', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-site-logo',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('site-logo/'),
              'youtube_url'   => '',
              'description'   => 'Display your site logo with sizing, alignment, and styling options for header and branding areas.',
            ],
            'nav-menu'  => [
              'label'         => 'Nav Menu',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['nav menu', 'navigation', 'menu', 'header menu', 'site menu', 'elementor menu', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-nav-menu',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('nav-menu/'),
              'youtube_url'   => '',
              'description'   => 'Add a responsive navigation menu with dropdowns, alignment, and styling options for your site header.',
            ],
          ],
        ],
        'dynamic-widgets'  => [
          'title'       => 'Dynamic',
          'is_active'   => true,
          'description' => '',
          'icon'        => '',
          'order'       => 4,
          'elements'    => [
            'posts'               => [
              'label'         => 'Posts',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post grid', 'blog grid', 'posts', 'articles', 'post listing', 'elementor post grid', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-grid',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('posts/'),
              'youtube_url'   => '',
              'description'   => 'Display blog posts in a responsive grid with customizable layout, style, and query options.',
            ],
            'archive-title'       => [
              'label'         => 'Archive Title',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['archive title', 'archive heading', 'category title', 'tag title', 'taxonomy title', 'archive page title', 'post archive', 'blog archive', 'elementor archive title', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-archive-title',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('archive-title/'),
              'youtube_url'   => '',
              'description'   => 'Display the title of archive pages such as categories, tags, or custom taxonomies.',
            ],
            'post-title'          => [
              'label'         => 'Post Title',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post title', 'title', 'heading', 'post heading', 'article title', 'blog title', 'entry title', 'dynamic title', 'page title', 'elementor title', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-title',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-title/'),
              'youtube_url'   => '',
              'description'   => 'Display the current post or page title dynamically with styling, alignment, and typography options for single post, page, and archive templates.',
            ],
            'post-excerpt'        => [
              'label'         => 'Post Excerpt',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post excerpt', 'excerpt', 'summary', 'post summary', 'article excerpt', 'blog excerpt', 'entry excerpt', 'short content', 'preview text', 'elementor excerpt', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-excerpt',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-excerpt/'),
              'youtube_url'   => '',
              'description'   => 'Display the current post excerpt dynamically with styling, alignment, and typography options for blog posts, archive cards, and single post templates.',
            ],
            'post-content'        => [
              'label'         => 'Post Content',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post content', 'content', 'post body', 'article content', 'blog content', 'entry content', 'page content', 'dynamic content', 'single post content', 'elementor content', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-content',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-content/'),
              'youtube_url'   => '',
              'description'   => 'Display the main content of the current post or page dynamically with full styling and layout options for single post, page, and template designs.',
            ],
            'post-featured-image' => [
              'label'         => 'Post Featured Image',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post featured image', 'featured image', 'post image', 'thumbnail', 'featured media', 'post thumbnail', 'article image', 'blog image', 'cover image', 'elementor featured image', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-featured-image',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-featured-image/'),
              'youtube_url'   => '',
              'description'   => 'Display the current post featured image dynamically with sizing, alignment, and styling options for single posts, pages, and archive templates.',
            ],
            'post-comments'       => [
              'label'         => 'Post Comments',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post comments', 'comments', 'comment form', 'post discussion', 'user comments', 'blog comments', 'article comments', 'comment section', 'discussion area', 'elementor comments', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-comments',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-comments/'),
              'youtube_url'   => '',
              'description'   => 'Display the post comments section with comment list, reply form, and styling options for single post and page templates.',
            ],
            'post-meta'           => [
              'label'         => 'Post Meta',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post meta info', 'post meta', 'meta info', 'post details', 'author date category', 'post metadata', 'entry meta', 'blog meta', 'article info', 'elementor meta', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-meta',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-meta/'),
              'youtube_url'   => '',
              'description'   => 'Display post meta information such as author, date, categories, tags, and comments with flexible styling and layout options.',
            ],
            'post-pagination'     => [
              'label'         => 'Post Pagination',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['post pagination', 'pagination', 'next previous post', 'post navigation', 'single post navigation', 'previous next', 'article pagination', 'blog navigation', 'entry navigation', 'elementor pagination', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-post-pagination',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-pagination/'),
              'youtube_url'   => '',
              'description'   => 'Display previous and next post navigation with customizable labels, layout, and styling options for single post templates.',
            ],
            'breadcrumbs'     => [
              'label'         => 'Breadcrumbs',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.1.0',
              'dependencies'  => [],
              'keywords'      => ['breadcrumbs', 'breadcrumb', 'navigation trail', 'site path', 'yoast breadcrumbs', 'rank math breadcrumbs', 'seo', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-link',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('breadcrumbs/'),
              'youtube_url'   => '',
              'description'   => 'Show a breadcrumb trail for posts, pages, archives and search results, with support for Yoast SEO and Rank Math breadcrumbs.',
            ],
            'author-box'     => [
              'label'         => 'Author Box',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.1.0',
              'dependencies'  => [],
              'keywords'      => ['author box', 'author', 'author bio', 'about author', 'writer', 'post author', 'biography', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-team',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('author-box/'),
              'youtube_url'   => '',
              'description'   => 'Display the post author with avatar, name, biography and links, ideal for single post templates.',
            ],
            'social-share'        => [
              'label'         => 'Social Share',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['social share', 'share buttons', 'social icons', 'share post', 'social media share', 'facebook twitter linkedin', 'share links', 'post share', 'elementor share', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-social-share',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('social-share/'),
              'youtube_url'   => '',
              'description'   => 'Display social share buttons for posts and pages.',
            ],
            'search-form'         => [
              'label'         => 'Search Form',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['search', 'simple search', 'search bar', 'site search', 'search form', 'elementor search', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-search-form',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('search-form/'),
              'youtube_url'   => '',
              'description'   => 'Add a simple search bar for visitors to search site content with customizable styling and layout.',
            ],
            'search-query'        => [
              'label'         => 'Search Query',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['search query', 'search term', 'searched keyword', 'query text', 'user search', 'search results', 'searched phrase', 'elementor search query', 'search input text', 'search keywords', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-search-query',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('search-query/'),
              'youtube_url'   => '',
              'description'   => 'Display the user’s search query dynamically on search results pages.',
            ],
            'search-no-result'    => [
              'label'         => 'Search No Result',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['search no result', 'no results', 'empty search', 'search not found', 'no matches', 'search fallback', 'search empty message', 'elementor no result', 'search page message', 'search feedback', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-search-no-result',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('search-no-result/'),
              'youtube_url'   => '',
              'description'   => 'Display a message or layout when no search results are found.',
            ],
          ],
        ],
      ],
    ],
    'extensions' => [
      'is_active' => true,
      'label'     => 'Extensions',
      'elements'  => [
        'general-extensions' => [
          'title'       => 'General Extensions',
          'is_active'   => true,
          'description' => 'Essential extensions for enhanced functionality',
          'icon'        => '',
          'order'       => 1,
          'elements'    => [
            'custom-css'   => [
              'label'         => 'Custom CSS',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['custom css', 'css', 'custom styling', 'advanced styling', 'style override', 'design customization', 'frontend css', 'custom code', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-custom-css',
              'type'          => 'elementor-extension',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('custom-css/'),
              'youtube_url'   => '',
              'description'   => 'Add custom CSS to fine-tune styles, override defaults, and apply advanced design customizations without editing theme files.',
            ],
            'wrapper-link' => [
              'label'         => 'Wrapper Link',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.0.0',
              'dependencies'  => [],
              'keywords'      => ['wrapper link', 'link wrapper', 'clickable container', 'wrap with link', 'anchor wrapper', 'full box link', 'container link', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-link',
              'type'          => 'elementor-extension',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('wrapper-link/'),
              'youtube_url'   => '',
              'description'   => 'Wrap any widget or section with a link to make the entire area clickable without changing its structure or design.',
            ],
            'sticky' => [
              'label'         => 'Sticky',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.0',
              'dependencies'  => [],
              'keywords'      => ['sticky', 'sticky header', 'sticky sidebar', 'fixed header', 'transparent header', 'scroll up', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-scroll-to-top',
              'type'          => 'elementor-extension',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('sticky/'),
              'youtube_url'   => '',
              'description'   => 'Make headers, sidebars or any container sticky at the top or bottom, or on scroll up, with a transparent header option.',
            ],
          ],
        ],
        'site-settings'      => [
          'title'       => 'Site Settings',
          'is_active'   => true,
          'description' => 'Global site enhancements and settings',
          'icon'        => '',
          'order'       => 2,
          'elements'    => [
            'scroll-to-top' => [
              'label'         => 'Scroll to Top',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => false,
              'version_added' => '1.1.0',
              'dependencies'  => [],
              'keywords'      => ['scroll to top', 'back to top', 'page scroll', 'smooth scroll', 'scroll button', 'go to top', 'page navigation', 'sc', 'sitecraft'],
              'icon'          => 'sc-icon sci-scroll-to-top',
              'type'          => 'site-settings',
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('scroll-to-top/'),
              'youtube_url'   => '',
              'description'   => 'Add a customizable scroll-to-top button that helps users quickly return to the top of the page with smooth scrolling and flexible styling options.',
            ],
          ],
        ],
      ],
    ],
    'advanced'   => [
      'is_active' => true,
      'label'     => 'Advanced',
      'elements'  => [
        'content-types' => [
          'title'       => 'Content Types',
          'is_active'   => true,
          'description' => '',
          'icon'        => '',
          'order'       => 1,
          'elements'    => [
            'enable_theme_builder' => [
              'label'         => 'Theme Builder',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.0.1',
              'dependencies'  => [],
              'keywords'      => ['cpt', 'custom post type', 'builder', 'content type'],
              'icon'          => 'sc-icon sci-theme-builder',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('theme-builder/'),
              'description'   => 'Design your header, footer, archive, single post, 404, search and reusable blocks with Elementor, and choose where each one appears.',
            ],
            'enable_custom_fonts' => [
              'label'         => 'Custom Fonts',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.1',
              'dependencies'  => [],
              'keywords'      => ['font', 'typography', 'woff', 'upload'],
              'icon'          => 'sc-icon sci-custom-fonts',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('custom-fonts/'),
              'description'   => 'Upload your own fonts and use them in any Elementor typography control. Save, then reload to see the Custom Fonts menu.',
            ],
            'enable_custom_icons' => [
              'label'         => 'Custom Icons',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.1',
              'dependencies'  => [],
              'keywords'      => ['icon', 'icomoon', 'fontello', 'upload'],
              'icon'          => 'sc-icon sci-custom-icons',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('custom-icons/'),
              'description'   => 'Upload IcoMoon or Fontello icon packs and use them in Elementor’s icon picker. Save, then reload to see the Custom Icons menu.',
            ],
            'enable_post_types' => [
              'label'         => 'CPT Builder',
              'is_active'     => false,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.2',
              'dependencies'  => [],
              'keywords'      => ['cpt', 'custom post type', 'taxonomy', 'category', 'content type'],
              'icon'          => 'sc-icon sci-cpt-builder',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('post-types/'),
              'description'   => 'Create custom post types and taxonomies without code, then design them with Theme Builder. Save, then reload to see the CPT Builder menu.',
            ],
          ],
        ],
        'template-library' => [
          'title'       => 'Template Library',
          'is_active'   => true,
          'description' => '',
          'icon'        => '',
          'order'       => 2,
          'elements'    => [
            'enable_template_library' => [
              'label'         => 'Template Library',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.0',
              'dependencies'  => [],
              'keywords'      => ['template', 'library', 'pages', 'sections', 'kits', 'import'],
              'icon'          => 'sc-icon sci-theme-builder',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('template-library/'),
              'description'   => 'Browse and insert ready-made pages, sections and kits from the SiteCraft library inside the Elementor editor. Templates are loaded from the SiteCraft server only when you open the library.',
            ],
            'template_library_import_images' => [
              // Only shown while this setting is on.
              'requires'      => 'enable_template_library',
              'label'         => 'Import template images',
              'is_active'     => true,
              'is_pro'        => false,
              'is_upcoming'   => false,
              'is_new'        => true,
              'version_added' => '1.2.0',
              'dependencies'  => [],
              'keywords'      => ['template', 'images', 'media library'],
              'icon'          => 'sc-icon sci-theme-builder',
              'type'          => 'advanced-setting',
              'has_submenu'   => false,
              'demo_url'      => '',
              'doc_url'       => sc_get_doc_url('template-library/'),
              'description'   => 'Copy images used by an inserted template into your Media Library. If off, or if a download fails, images keep loading from the SiteCraft server.',
            ],
          ],
        ],
      ],
    ],
  ];
}

/**
 * Get doc url.
 *
 * @return array
 */
function sc_get_doc_url($slug) {
  return trailingslashit(SITECRAFT_DOCS_BASE_URL) . trailingslashit($slug);
}

/**
 * Get all widgets.
 *
 * @return array
 */
function sitecraft_get_widgets() {
  $config  = sitecraft_get_config();
  $widgets = [];

  if (!empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $widget_key => $widget) {
          $widgets[$widget_key] = array_merge(
            $widget,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $widgets;
}

/**
 * Get all pro widgets.
 *
 * @return array
 */
function sitecraft_get_pro_widgets() {
  $config  = sitecraft_get_config();
  $widgets = [];

  if (!empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {

      if (empty($category['elements'])) {
        continue;
      }

      foreach ($category['elements'] as $widget_key => $widget) {

        // Only include Pro widgets
        if (empty($widget['is_pro']) || $widget['is_pro'] !== true) {
          continue;
        }

        $widgets[$widget_key] = array_merge(
          $widget,
          [
            'category'       => $category_key,
            'category_title' => $category['title'] ?? '',
          ]
        );
      }
    }
  }

  return $widgets;
}

/**
 * Get all extensions.
 *
 * @return array
 */
function sitecraft_get_extensions() {
  $config     = sitecraft_get_config();
  $extensions = [];

  if (!empty($config['extensions']['elements'])) {
    foreach ($config['extensions']['elements'] as $category_key => $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $extension_key => $extension) {
          $extensions[$extension_key] = array_merge(
            $extension,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $extensions;
}

/**
 * Get all integrations.
 *
 * @return array
 */
function sitecraft_get_integrations() {
  $config       = sitecraft_get_config();
  $integrations = [];

  if (!empty($config['integrations']['elements'])) {
    foreach ($config['integrations']['elements'] as $category_key => $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $integration_key => $integration) {
          $integrations[$integration_key] = array_merge(
            $integration,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $integrations;
}

/**
 * Get widget categories.
 *
 * @return array
 */
function sitecraft_get_widget_categories() {
  $config     = sitecraft_get_config();
  $categories = [];

  if (!empty($config['widgets']['elements'])) {
    foreach ($config['widgets']['elements'] as $category_key => $category) {
      $categories[$category_key] = [
        'title'       => $category['title'],
        'description' => $category['description'] ?? '',
        'icon'        => $category['icon'] ?? '',
        'order'       => $category['order'] ?? 999,
      ];
    }
  }

  // Sort by order.
  uasort($categories, function ($a, $b) {
    return $a['order'] <=> $b['order'];
  });

  return $categories;
}

/**
 * Get extension categories.
 *
 * @return array
 */
function sitecraft_get_extension_categories() {
  $config     = sitecraft_get_config();
  $categories = [];

  if (!empty($config['extensions']['elements'])) {
    foreach ($config['extensions']['elements'] as $category_key => $category) {
      $categories[$category_key] = [
        'title'       => $category['title'],
        'description' => $category['description'] ?? '',
        'icon'        => $category['icon'] ?? '',
        'order'       => $category['order'] ?? 999,
      ];
    }
  }

  // Sort by order.
  uasort($categories, function ($a, $b) {
    return $a['order'] <=> $b['order'];
  });

  return $categories;
}

/**
 * Get all advanced settings from config (flat structure).
 *
 * @return array
 */
function sitecraft_get_advanced_settings() {
  $config   = sitecraft_get_config();
  $settings = [];

  if (!empty($config['advanced']['elements'])) {
    foreach ($config['advanced']['elements'] as $category_key => $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $setting_key => $setting) {
          $settings[$setting_key] = array_merge(
            $setting,
            [
              'category'       => $category_key,
              'category_title' => $category['title'],
            ]
          );
        }
      }
    }
  }

  return $settings;
}

/**
 * Check if pro version is active.
 *
 * @return bool
 */
function sitecraft_is_pro_active() {
  return defined('SITECRAFT_PRO_VERSION');
}

/**
 * Get plugin settings.
 *
 * @return array
 */
function sitecraft_get_settings() {
  $config = sitecraft_get_config();

  // Build default advanced settings
  $advanced_defaults = [];
  if (!empty($config['advanced']['elements'])) {
    foreach ($config['advanced']['elements'] as $category) {
      if (!empty($category['elements'])) {
        foreach ($category['elements'] as $key => $setting) {
          $advanced_defaults[$key] = $setting['is_active'] ?? false;
        }
      }
    }
  }

  $defaults = [
    'enabled_widgets'      => array_keys(sitecraft_get_widgets()),
    'enabled_extensions'   => [],
    'enabled_integrations' => [],
    'advanced_settings'    => $advanced_defaults,
  ];

  $settings = get_option('sitecraft_settings', []);

  // Ensure advanced_settings exists
  if (!isset($settings['advanced_settings'])) {
    $settings['advanced_settings'] = $defaults['advanced_settings'];
  } else {
    // Merge with defaults to ensure new settings are added
    $settings['advanced_settings'] = wp_parse_args(
      $settings['advanced_settings'],
      $defaults['advanced_settings']
    );
  }

  return wp_parse_args($settings, $defaults);
}

/**
 * Check if widget is enabled.
 *
 * @param string $widget_key Widget key.
 * @return bool
 */
function sitecraft_is_widget_enabled($widget_key) {
  $settings = sitecraft_get_settings();
  return in_array($widget_key, $settings['enabled_widgets'], true);
}

/**
 * Check if extension is enabled.
 *
 * @param string $extension_key Extension key.
 * @return bool
 */
function sitecraft_is_extension_enabled($extension_key) {
  $settings = sitecraft_get_settings();
  return in_array($extension_key, $settings['enabled_extensions'], true);
}

/**
 * Check if integration is enabled.
 *
 * @param string $integration_key Integration key.
 * @return bool
 */
function sitecraft_is_integration_enabled($integration_key) {
  $settings = sitecraft_get_settings();
  return in_array($integration_key, $settings['enabled_integrations'], true);
}

/**
 * Check if advanced setting is enabled.
 *
 * @param string $setting_key Setting key.
 * @return bool
 */
function sitecraft_is_advanced_enabled($setting_key) {
  $settings = sitecraft_get_settings();
  return !empty($settings['advanced_settings'][$setting_key]);
}

/**
 * Check if dependencies are met.
 *
 * @param array $dependencies Dependencies array.
 * @return bool
 */
function sitecraft_check_dependencies($dependencies) {
  if (empty($dependencies)) {
    return true;
  }

  foreach ($dependencies as $dependency) {
    // Check if plugin is active.
    if ('woocommerce' === $dependency && !class_exists('WooCommerce')) {
      return false;
    }
    // Add more dependency checks as needed.
  }

  return true;
}
