<?php
/**
 * Page Template
 */
get_header(); ?>
<section class="section-wrapper" style="padding-top:120px;">
  <div class="container">
    <?php while (have_posts()) { the_post(); ?>
      <div class="reveal" style="max-width:800px;margin:0 auto;">
        <h1 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;margin-bottom:24px;line-height:1.2;"><?php the_title(); ?></h1>
        <div style="color:var(--color-text-2);line-height:1.8;font-size:1rem;">
          <?php the_content(); ?>
        </div>
        <?php wp_link_pages(array('before' => '<div class="pagination">', 'after' => '</div>', 'link_before' => '<span>', 'link_after' => '</span>')); ?>
      </div>
    <?php } ?>
  </div>
</section>
<?php get_footer(); ?>