<?php
$socials = array(
  'linkedin'  => get_theme_mod('veda_social_linkedin', 'https://linkedin.com/company/vedabio'),
  'facebook'  => get_theme_mod('veda_social_facebook', 'https://facebook.com/vedabio'),
  'instagram' => get_theme_mod('veda_social_instagram', 'https://instagram.com/vedabio'),
  'youtube'   => get_theme_mod('veda_social_youtube', 'https://youtube.com/@vedabio'),
);
$social_icons = array(
  'linkedin'  => '<svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
  'facebook'  => '<svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
  'instagram' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.23.13 4.76 1.68 4.89 4.89.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.13 3.23-1.66 4.76-4.89 4.89-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07C3.91 21.64 2.38 20.11 2.25 16.89 2.19 15.62 2.18 15.24 2.18 12s.01-3.58.07-4.85C2.38 3.91 3.91 2.38 7.15 2.25 8.42 2.19 8.8 2.18 12 2.18Zm0-2.16C8.74 0 8.33.01 7.05.07 3.24.22.22 3.24.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.15 3.81 3.18 6.84 6.98 6.98 1.28.06 1.69.07 4.95.07s3.67-.01 4.95-.07c3.81-.15 6.84-3.18 6.98-6.98.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95C23.78 3.24 20.76.22 16.95.07 15.67.01 15.26 0 12 0Zm0 5.84a6.16 6.16 0 1 0 0 12.32 6.16 6.16 0 0 0 0-12.32Zm0 10.16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.41-10.41a1.44 1.44 0 1 0 0-2.88 1.44 1.44 0 0 0 0 2.88Z"/></svg>',
  'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.55A3.02 3.02 0 0 0 .5 6.19 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.81 3.02 3.02 0 0 0 2.12 2.14c1.88.55 9.38.55 9.38.55s7.5 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.81zM9.5 16V8l6.25 4z"/></svg>',
);
$footer_cols = array(
  'footer-1' => 'Platform',
  'footer-2' => 'Company',
  'footer-3' => 'Veda Score',
);
?>
</main>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<footer class="footer" id="footer">
  <div class="footer-main">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Veda-Bio_090626-02.png'); ?>" alt="Veda Bio" width="120" height="31" class="footer-logo" id="footer-logo" data-light-src="<?php echo esc_url(get_template_directory_uri() . '/images/Veda-Bio_090626-01.png'); ?>" data-dark-src="<?php echo esc_url(get_template_directory_uri() . '/images/Veda-Bio_090626-02.png'); ?>" />
          <p class="footer-tagline">Quantify your biology. Extend your healthspan. Monthly biomarker telemetry paired with precision-calibrated cellular optimization protocols.</p>
          <div class="footer-social">
            <?php foreach ($socials as $key => $url) {
              if ($url) { ?>
                <a href="<?php echo esc_url($url); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php echo ucfirst($key); ?>"><?php echo $social_icons[$key]; ?></a>
              <?php }
            } ?>
          </div>
        </div>
        <?php foreach ($footer_cols as $loc => $title) {
          $has_menu = has_nav_menu($loc); ?>
          <div>
            <div class="footer-col-title"><?php echo esc_html($title); ?></div>
            <?php if ($has_menu) {
              wp_nav_menu(array(
                'theme_location' => $loc,
                'container'      => '',
                'menu_class'     => 'footer-links',
                'fallback_cb'    => '__return_false',
                'depth'          => 1,
              ));
            } elseif (is_active_sidebar($loc)) {
              dynamic_sidebar($loc);
            } else {
              $fallbacks = array(
                'footer-1' => array(
                  'Science'       => '/#how-it-works',
                  'Biomarkers'    => '/#features',
                  'Protocol Quiz' => '/#quiz',
                  'Plans'         => '/#pricing',
                ),
                'footer-2' => array(
                  'About'        => '/#about',
                  'Testimonials' => '/#testimonials',
                  'Contact'      => '/#contact',
                  'Blog'         => '/blog/',
                ),
              );

              if ($loc === 'footer-3') { ?>
                <div class="score-widget">
                  <div class="score-item"><span class="score-num">99.4%</span><span class="score-label">Lab Accuracy</span></div>
                  <div class="score-item"><span class="score-num">30+</span><span class="score-label">Biomarkers Tracked</span></div>
                  <div class="score-item"><span class="score-num">4800+</span><span class="score-label">Active Subscribers</span></div>
                  <div class="score-item"><span class="score-num">7.3 yrs</span><span class="score-label">Avg. Age Reduction</span></div>
                </div>
              <?php } else {
                echo '<ul class="footer-links">';
                foreach ($fallbacks[$loc] as $label => $url) {
                  echo '<li><a href="' . esc_url(home_url($url)) . '">' . esc_html($label) . '</a></li>';
                }
                echo '</ul>';
              }
            } ?>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="footer-bottom">
      <span class="footer-copyright">&copy; <span id="footer-year"><?php echo date('Y'); ?></span> Veda Bio. All rights reserved.</span>
      <div class="footer-legal">
        <a href="<?php echo esc_url(get_privacy_policy_url() ?: home_url('/privacy-policy/')); ?>">Privacy Policy</a>
        <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>">Terms of Service</a>
        <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie Policy</a>
      </div>
    </div>
  </div>
</footer>

<!-- Modal -->
<div class="modal-overlay" id="modal-overlay">
  <div class="modal">
    <button class="modal-close" id="modal-close" aria-label="Close">&#10005;</button>
    <div class="modal-icon" id="modal-icon"></div>
    <div class="modal-title" id="modal-title"></div>
    <div class="modal-body" id="modal-body"></div>
    <button class="btn-primary" id="modal-btn">Close</button>
  </div>
</div>

<!-- Back to top -->
<a href="#hero" class="back-to-top" id="back-to-top" aria-label="Back to top">
  <svg class="progress-ring" width="52" height="52" viewBox="0 0 52 52" aria-hidden="true">
    <circle cx="26" cy="26" r="23" fill="none" stroke="rgba(0,174,239,0.15)" stroke-width="2.5"/>
    <circle class="progress-ring-circle" cx="26" cy="26" r="23" fill="none" stroke="#00AEEF" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="144.51" stroke-dashoffset="144.51" style="transform:rotate(-90deg);transform-origin:50% 50%;"/>
  </svg>
  <svg class="back-to-top-arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
