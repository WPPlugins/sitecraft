<?php

if (!defined('ABSPATH')) {
  exit;
}

// If the current post is protected by a password and the visitor has not yet
// entered the password we will return early without loading the comments.
if (post_password_required()) {
  return;
}

/*----------------------------------------
Custom Comments Walker
-------------------------------------------*/
if (!function_exists('sc_comment_style')):

  function sc_comment_style($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    $max_depth          = isset($args['max_depth']) ? $args['max_depth'] : 0;
?>
    <li class="sc_comment" id="comment-<?php comment_ID(); ?>">
      <div class="comment_inner">
        <?php if (get_avatar($comment)): ?>
          <div class="comment_avatar">
            <?php echo get_avatar($comment, 100, null, null, ['class' => []]); ?>
          </div>
        <?php endif; ?>

        <div class="comment_content">
          <div class="comment_header">
            <div class="comment_author">
              <h4 class="author_name"><?php echo wp_kses_post(get_comment_author_link()); ?></h4>
              <span class="date"><?php comment_time(get_option('date_format')); ?></span>
            </div>

            <?php comment_reply_link(array_merge($args, ['depth' => $depth, 'max_depth' => $args['max_depth']])); ?>
          </div>
          <div class="comment_text"><?php comment_text(); ?></div>
        </div>
      </div>
  <?php }

endif; ?>



  <?php if (have_comments() || comments_open()): ?>
    <div id="comments" class="sc_comments_container">
      <?php if (have_comments()): ?>
        <div class="sc_comments_wrap">
          <h3 class="comment_title">
            <?php if (get_comments_number() < 1) {
              printf('%1$s ' . esc_html__('Comment', 'sitecraft'), wp_kses_post(get_comments_number()));
            } else {
              printf('%1$s ' . esc_html__('Comments', 'sitecraft'), wp_kses_post(get_comments_number()));
            } ?>
          </h3>

          <?php if (get_comment_pages_count() > 1 && get_option('page_comments')): ?>
            <nav id="comment-nav-above" class="sc_comment_navigation navigation" role="navigation">
              <h1 class="screen-reader-text"><?php esc_html_e('Comment navigation', 'sitecraft'); ?></h1>

              <div class="nav-previous">
                <?php previous_comments_link(esc_html__('&larr; Older Comments', 'sitecraft')); ?>
              </div>

              <div class="nav-next">
                <?php next_comments_link(esc_html__('Newer Comments &rarr;', 'sitecraft')); ?>
              </div>
              <div class="clearfix"></div>
            </nav> <!-- #comment-nav-above -->
          <?php endif; ?> <!-- check for comment navigation  -->

          <div class="sc_latest_comments">
            <ul>
              <?php wp_list_comments([
                'reply_text'  => sprintf('<svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><path d="M205 34.8c11.5 5.1 19 16.6 19 29.2v64H336c97.2 0 176 78.8 176 176c0 113.3-81.5 163.9-100.2 174.1c-2.5 1.4-5.3 1.9-8.1 1.9c-10.9 0-19.7-8.9-19.7-19.7c0-7.5 4.3-14.4 9.8-19.5c9.4-8.8 22.2-26.4 22.2-56.7c0-53-43-96-96-96H224v64c0 12.6-7.4 24.1-19 29.2s-25 3-34.4-5.4l-160-144C3.9 225.7 0 217.1 0 208s3.9-17.7 10.6-23.8l160-144c9.4-8.5 22.9-10.6 34.4-5.4z"/></svg> %s', esc_html__('Reply', 'sitecraft')),
                'callback'    => 'sc_comment_style',
                'style'       => 'ul',
                'short_ping'  => false,
                'type'        => 'all',
                'format'      => current_theme_supports('html5', 'comment-list') ? 'html5' : 'xhtml',
                'avatar_size' => 100,
              ]); ?>
            </ul> <!-- .comment-list -->
          </div>

          <?php if (get_comment_pages_count() > 1 && get_option('page_comments')): ?>
            <nav id="comment-nav-bellow" class="sc_comment_navigation navigation" role="navigation">
              <h1 class="screen-reader-text"><?php esc_html_e('Comment navigation', 'sitecraft'); ?></h1>

              <div class="nav-previous">
                <?php previous_comments_link(esc_html__('&larr; Older Comments', 'sitecraft')); ?>
              </div>

              <div class="nav-next">
                <?php next_comments_link(esc_html__('Newer Comments &rarr;', 'sitecraft')); ?>
              </div>
              <div class="clearfix"></div>
            </nav> <!-- #comment-nav-bellow -->
          <?php endif; ?> <!-- check for comment navigation  -->

          <?php if (!comments_open()): ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'sitecraft'); ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?> <!-- have comments -->

      <?php
      $post_id = get_the_ID();

      $commenter     = wp_get_current_commenter();
      $user          = wp_get_current_user();
      $user_identity = $user->exists() ? $user->display_name : '';

      $req      = get_option('require_name_email');
      $aria_req = ($req ? " aria-required='true'" : '');

      $fields = [
        'author' => '<div class="grid-row"><div class="col-md-6"><div class="sc_comment_field"><label for="author">' . esc_html__('Name*', 'sitecraft') . '</label><input placeholder="' . esc_attr__('Enter name', 'sitecraft') . '" id="author" class="form-input" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30" ' . $aria_req . ' /></div></div>',
        'email'  => '<div class="col-md-6"><div class="sc_comment_field"><label for="email">' . esc_html__('Email*', 'sitecraft') . '</label><input placeholder="' . esc_attr__('Enter email', 'sitecraft') . '" id="email" name="email" class="form-input" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30" ' . $aria_req . ' /></div></div>',
        'url'    => '<div class="col-12"><div class="sc_comment_field"><label for="url">' . esc_html__('Website url', 'sitecraft') . '</label><input placeholder="' . esc_attr__('Enter website', 'sitecraft') . '" id="url" name="url" class="form-input" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></div></div></div>',
      ];

      if (is_user_logged_in()) {
        $cl = 'loginformuser';
      } else {
        $cl = '';
      }

      $defaults = [
        'fields'        => $fields,
        'comment_field' => '
							<div class="sc_comment_field order-4">
	              <label for="comment">Comment*</label>
                <textarea class="form-input msg-box" placeholder="' . esc_attr__('Write your comments...', 'sitecraft') . '" id="comment" name="comment" cols="45" rows="8" ' . $aria_req . '></textarea>
	            </div>',

        'id_form'       => 'scCommentForm',
        'class_form'    => 'sc_comment_form',
        'id_submit'     => 'submit',
        'class_submit'  => 'sc_btn sc_comment_btn',
        'label_submit'  => esc_html__('Post Comment', 'sitecraft'),
        'submit_field'  => '<div class="form-submit default-details__cmtbtn order-6">%1$s %2$s</div>',
        'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="%3$s" > %4$s </button>',
        'format'        => 'xhtml',
      ];

      comment_form($defaults);
      ?>
    </div> <!-- #comments -->
  <?php endif;
