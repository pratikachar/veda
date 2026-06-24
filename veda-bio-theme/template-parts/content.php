<?php
/**
 * Template part for blog card
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('process-card reveal delay-100'); ?>>
  <?php if (has_post_thumbnail()) { ?>
    <a href="<?php the_permalink(); ?>" style="display:block;margin-bottom:16px;border-radius:var(--r-md);overflow:hidden;">
      <?php the_post_thumbnail('veda-blog-card', array('style' => 'width:100%;height:auto;border-radius:var(--r-md);transition:transform .4s;')); ?>
    </a>
  <?php } ?>
  <div class="process-number" style="font-size:1.8rem;margin-bottom:8px;"><?php echo get_the_date('M j, Y'); ?></div>
  <h3 class="process-title">
    <a href="<?php the_permalink(); ?>" style="color:var(--color-text-1);text-decoration:none;"><?php the_title(); ?></a>
  </h3>
  <div class="process-body"><?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 20); ?></div>
  <div class="process-detail">
    <div class="process-detail-dot"></div>
    <a href="<?php the_permalink(); ?>" style="color:var(--color-light-blue);text-decoration:none;">Read More</a>
    <span style="flex:1;"></span>
    <span style="font-size:.7rem;color:var(--color-text-3);text-transform:none;letter-spacing:0;"><?php echo get_comments_number(); ?> comments</span>
  </div>
</article>
