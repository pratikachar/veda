<?php
/**
 * 404 Template
 */
get_header(); ?>
<section class="section-wrapper" style="padding-top:120px;min-height:80vh;display:flex;align-items:center;">
  <div class="container">
    <div class="reveal" style="text-align:center;max-width:600px;margin:0 auto;">
      <div style="font-size:6rem;font-weight:700;font-family:var(--font-d);background:linear-gradient(135deg,var(--color-light-blue),var(--color-deep-blue));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1;margin-bottom:16px;">404</div>
      <h1 style="font-size:clamp(1.5rem,3vw,2.5rem);font-weight:700;margin-bottom:16px;">Page not found</h1>
      <p style="color:var(--color-text-2);margin-bottom:32px;font-size:1.1rem;">The biomarker profile you're looking for doesn't register in our database. Let's recalibrate.</p>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">Return to Veda Bio Home</a>
    </div>
  </div>
</section>
<?php get_footer(); ?>