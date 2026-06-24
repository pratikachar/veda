<?php
/**
 * Search Results Template
 */
get_header();
$search_query = get_search_query();
?>
<section class="section-wrapper" style="padding-top:120px;">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:56px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Search</span>
      <h1 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;">
        <?php printf(__('Search: %s', 'vedabio'), esc_html($search_query)); ?>
      </h1>
      <p style="color:var(--color-text-2);"><?php global $wp_query; printf(_n('%d result found', '%d results found', $wp_query->found_posts, 'vedabio'), $wp_query->found_posts); ?></p>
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
        <h2>No results found</h2>
        <p style="color:var(--color-text-2);margin-bottom:24px;">Try different keywords or browse our protocols.</p>
        <?php get_search_form(); ?>
        <div style="margin-top:24px;"><a href="<?php echo esc_url(home_url('/')); ?>" class="btn-secondary">Return Home</a></div>
      </div>
    <?php } ?>
  </div>
</section>
<?php get_footer(); ?>