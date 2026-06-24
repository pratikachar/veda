<?php
/**
 * Single Blog Post
 */
get_header(); ?>
<section class="section-wrapper" style="padding-top:120px;">
  <div class="container">
    <?php while (have_posts()) { the_post(); ?>
      <div class="reveal" style="max-width:800px;margin:0 auto;">
        <?php if (has_post_thumbnail()) { ?>
          <div style="margin-bottom:32px;border-radius:var(--r-xl);overflow:hidden;">
            <?php the_post_thumbnail('full', array('style' => 'width:100%;height:auto;')); ?>
          </div>
        <?php } ?>
        <div style="display:flex;gap:12px;align-items:center;margin-bottom:16px;flex-wrap:wrap;">
          <span style="font-size:.75rem;color:var(--color-text-3);text-transform:uppercase;letter-spacing:.1em;"><?php echo get_the_date('F j, Y'); ?></span>
          <span style="font-size:.75rem;color:var(--color-text-3);">|</span>
          <span style="font-size:.75rem;color:var(--color-text-3);text-transform:uppercase;letter-spacing:.1em;"><?php the_category(', '); ?></span>
        </div>
        <h1 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;margin-bottom:24px;line-height:1.2;"><?php the_title(); ?></h1>
        <div style="color:var(--color-text-2);line-height:1.8;font-size:1rem;">
          <?php the_content(); ?>
        </div>
        <?php wp_link_pages(array('before' => '<div class="pagination">', 'after' => '</div>')); ?>
        <div style="margin-top:48px;padding-top:24px;border-top:1px solid var(--color-border);display:flex;gap:12px;flex-wrap:wrap;">
          <span style="font-size:.8rem;color:var(--color-text-3);">Tags:</span>
          <?php the_tags('<span style="font-size:.8rem;">', ' ', '</span>'); ?>
        </div>
      </div>
      <div style="max-width:800px;margin:48px auto 0;">
        <?php comments_template(); ?>
      </div>
    <?php } ?>
  </div>
</section>
<?php get_footer(); ?>