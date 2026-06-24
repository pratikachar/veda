<?php
/**
 * Comments Template
 */
if (post_password_required()) return;
?>
<div id="comments" style="margin-top:32px;">
  <?php if (have_comments()) { ?>
    <h3 style="font-size:1.2rem;font-weight:600;margin-bottom:24px;">
      <?php printf(_n('%d Comment', '%d Comments', get_comments_number(), 'vedabio'), get_comments_number()); ?>
    </h3>
    <ol class="comment-list">
      <?php wp_list_comments(array(
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 48,
        'callback'    => function ($comment, $args, $depth) { ?>
          <li <?php comment_class('comment'); ?> id="comment-<?php comment_ID(); ?>">
            <div style="display:flex;gap:12px;">
              <div><?php echo get_avatar($comment, 48, '', '', array('class' => 'testimonial-avatar')); ?></div>
              <div style="flex:1;">
                <div class="comment-meta">
                  <strong style="color:var(--color-text-1);"><?php comment_author_link(); ?></strong>
                  <span style="color:var(--color-text-3);font-size:.8rem;margin-left:8px;"><?php printf(__('%s at %s', 'vedabio'), get_comment_date(), get_comment_time()); ?></span>
                </div>
                <?php comment_text(); ?>
                <div class="comment-reply-link"><?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?></div>
              </div>
            </div>
          <?php },
      )); ?>
    </ol>
    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) { ?>
      <div class="pagination">
        <?php paginate_comments_links(array('mid_size' => 2)); ?>
      </div>
    <?php } ?>
  <?php } ?>
  <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) { ?>
    <p style="color:var(--color-text-3);"><?php _e('Comments are closed.', 'vedabio'); ?></p>
  <?php } ?>
  <?php
  $commenter = wp_get_current_commenter();
  $req = get_option('require_name_email');
  $aria_req = $req ? " aria-required='true'" : '';
  comment_form(array(
    'class_form'         => 'contact-form',
    'title_reply'        => __('Leave a Comment', 'vedabio'),
    'title_reply_before' => '<h3 style="font-size:1.2rem;font-weight:600;margin-bottom:24px;">',
    'title_reply_after'  => '</h3>',
    'comment_field'      => '<div class="form-group"><label class="form-label" for="comment">' . _x('Comment *', 'vedabio') . '</label><textarea id="comment" name="comment" class="form-input" rows="6" required></textarea></div>',
    'fields'             => array(
      'author' => '<div class="form-row"><div class="form-group"><label class="form-label" for="author">' . __('Name *', 'vedabio') . '</label><input id="author" name="author" class="form-input" type="text" value="' . esc_attr($commenter['comment_author']) . '" ' . $aria_req . ' /></div>',
      'email'  => '<div class="form-group"><label class="form-label" for="email">' . __('Email *', 'vedabio') . '</label><input id="email" name="email" class="form-input" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" ' . $aria_req . ' /></div></div>',
      'url'    => '',
    ),
    'submit_button'      => '<button type="submit" class="btn-primary" style="margin-top:16px;">' . __('Post Comment', 'vedabio') . '</button>',
    'class_submit'       => 'btn-primary',
  )); ?>
</div>
