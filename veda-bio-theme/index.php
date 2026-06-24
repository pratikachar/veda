<?php
/**
 * Index — Blog Listing
 */
get_header(); ?>
<section class="section-wrapper" style="padding-top:120px;">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:56px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>Veda Bio Journal</span>
      <h1 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;">Insights from the <span class="gradient-text">molecular frontier.</span></h1>
    </div>
    <?php if (have_posts()) { ?>
      <div class="process-grid" style="grid-template-columns:repeat(3,1fr);">
        <?php while (have_posts()) { the_post();
          get_template_part('template-parts/content');
        } ?>
      </div>
      <div class="pagination reveal">
        <?php echo paginate_links(array('mid_size' => 2)); ?>
      </div>
    <?php } else { ?>
      <div class="reveal" style="text-align:center;padding:80px 0;">
        <h2>No posts yet</h2>
        <p style="color:var(--color-text-2);">Check back soon for the latest insights from Veda Bio.</p>
      </div>
    <?php } ?>
  </div>
</section>
<?php get_footer(); ?>