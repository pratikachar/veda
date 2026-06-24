<?php
/**
 * Veda Bio — Theme Functions
 * Author: colorgraphicz
 */

/* ---- CONSTANTS ---- */
define('VEDA_THEME_VER', '1.0.0');
define('VEDA_ADMIN_EMAIL', 'project.colorgraphicz@gmail.com');
define('VEDA_FROM_EMAIL', 'contact@vedabio.colorgraphicz.in');
define('VEDA_FROM_NAME', 'Veda Bio');

/* ---- THEME SETUP ---- */
add_action('after_setup_theme', 'veda_setup');
function veda_setup() {
  // Menus
  register_nav_menus(array(
    'primary'  => __('Primary Header', 'vedabio'),
    'footer-1' => __('Footer — Platform', 'vedabio'),
    'footer-2' => __('Footer — Company', 'vedabio'),

  ));

  // Supports
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height'      => 60,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
  ));
  add_theme_support('title-tag');
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
  add_theme_support('align-wide');
  add_theme_support('responsive-embeds');
  add_theme_support('wp-block-styles');
  add_theme_support('automatic-feed-links');
  add_theme_support('editor-styles');

  // Image sizes
  set_post_thumbnail_size(1200, 630, true);
  add_image_size('veda-blog-card', 600, 400, true);
}

/* ---- ENQUEUE STYLES & SCRIPTS ---- */
add_action('wp_enqueue_scripts', 'veda_enqueue');
function veda_enqueue() {
  wp_enqueue_style('veda-style', get_stylesheet_uri(), array(), VEDA_THEME_VER);

  wp_enqueue_script('veda-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), VEDA_THEME_VER, true);

  wp_localize_script('veda-theme', 'veda_ajax', array(
    'ajax_url' => admin_url('admin-ajax.php'),
    'nonce'    => wp_create_nonce('veda_nonce'),
    'home_url' => home_url('/'),
  ));
}

/* ---- WIDGETS ---- */
add_action('widgets_init', 'veda_widgets');
function veda_widgets() {
  register_sidebar(array(
    'name'          => __('Blog Sidebar', 'vedabio'),
    'id'            => 'sidebar-1',
    'before_widget' => '<div id="%1$s" class="widget blog-sidebar %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="widget-title">',
    'after_title'   => '</h3>',
  ));
  $footer_cols = array(
    'footer-1' => 'Footer Column 1',
    'footer-2' => 'Footer Column 2',
    'footer-4' => 'Footer Column 4',
  );
  foreach ($footer_cols as $id => $name) {
    register_sidebar(array(
      'name'          => __($name, 'vedabio'),
      'id'            => $id,
      'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
      'after_widget'  => '</div>',
      'before_title'  => '<div class="footer-col-title">',
      'after_title'   => '</div>',
    ));
  }
}

/* ---- EMAIL FILTERS ---- */
add_filter('wp_mail_from', function () { return VEDA_FROM_EMAIL; });
add_filter('wp_mail_from_name', function () { return VEDA_FROM_NAME; });

/* ---- SOCIAL MEDIA CUSTOMIZER ---- */
add_action('customize_register', 'veda_customize_social');
function veda_customize_social($wp_customize) {
  $wp_customize->add_section('veda_social', array(
    'title'    => __('Veda Social Media', 'vedabio'),
    'priority' => 130,
  ));
  $networks = array('linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube');
  foreach ($networks as $key => $label) {
    $wp_customize->add_setting('veda_social_' . $key, array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('veda_social_' . $key, array(
      'label'    => $label . ' URL',
      'section'  => 'veda_social',
      'type'     => 'url',
    ));
  }
}

/* ---- HELPER: get front page field ---- */
function veda_front_field($key, $default = '') {
  static $meta = null;
  if (is_null($meta)) {
    $front_id = (int) get_option('page_on_front');
    $meta     = $front_id ? get_post_meta($front_id, '_veda_home_meta', true) : array();
  }
  return isset($meta[$key]) ? $meta[$key] : $default;
}

/* ---- HOMEPAGE META BOX ---- */
add_action('add_meta_boxes', 'veda_home_meta_box');
add_action('save_post', 'veda_save_home_meta');
function veda_home_meta_box() {
  add_meta_box('veda_home_content', __('Home Page Content', 'vedabio'), 'veda_home_meta_html', 'page', 'normal', 'high');
}
function veda_home_meta_html($post) {
  if ((int) get_option('page_on_front') !== $post->ID) {
    echo '<p style="color:var(--color-text-3);">' . __('This meta box only applies to the page set as the front page.', 'vedabio') . '</p>';
    return;
  }
  wp_nonce_field('veda_home_meta', 'veda_home_nonce');
  $m = get_post_meta($post->ID, '_veda_home_meta', true) ?: array();

  $fields = array(
    'hero_badge'       => array('Hero Badge Text', 'Precision Longevity Protocol — Now Enrolling'),
    'hero_headline'    => array('Hero Headline', 'Stop guessing your biochemistry. Quantify your longevity.'),
    'hero_sub'         => array('Hero Subheadline', 'Veda Bio replaces generic supplementation with continuous biomarker tracking.'),
    'hero_btn1'        => array('Hero Button 1 Text', 'Initiate Your Baseline Assessment'),
    'hero_btn2'        => array('Hero Button 2 Text', 'Review the Clinical Telemetry'),
    'metric_1_val'     => array('Metric 1 Value', '30'),
    'metric_1_label'   => array('Metric 1 Label', 'Biomarkers tracked'),
    'metric_2_val'     => array('Metric 2 Value', '48h'),
    'metric_2_label'   => array('Metric 2 Label', 'Lab processing time'),
    'metric_3_val'     => array('Metric 3 Value', '99.4%'),
    'metric_3_label'   => array('Metric 3 Label', 'Bioavailability rate'),

    'problem_label'    => array('Problem Section Label', 'The Core Problem'),
    'problem_heading'  => array('Problem Heading', 'Most people are supplementing without any data.'),
    'solution_title'   => array('Solution Card Title', 'Algorithmic optimization.'),
    'how_label'        => array('How It Works Label', 'The Monthly Optimization Cycle'),
    'how_heading'      => array('How It Works Heading', 'From your bloodstream to your morning regimen.'),

    'features_label'   => array('Features Label', 'Biomarker Intelligence'),
    'features_heading' => array('Features Heading', 'Thirty data points. One precise protocol.'),
    'quiz_label'       => array('Quiz Label', 'Personalized Protocol Finder'),
    'quiz_heading'     => array('Quiz Heading', 'Discover your optimal protocol in 5 questions.'),
    'stats_header'     => array('Stats Header', 'Verified clinical outcomes'),

    'science_label'    => array('Science Label', 'Laboratory Standards'),
    'science_heading'  => array('Science Heading', 'The biological markers of human performance.'),
    'pillars_label'    => array('Pillars Label', 'Brand Philosophy'),
    'pillars_heading'  => array('Pillars Heading', 'The four pillars of the Veda Bio standard.'),
    'pricing_label'    => array('Pricing Label', 'Subscription Tiers'),
    'pricing_heading'  => array('Pricing Heading', 'Select your optimization level.'),
    'testimonials_label' => array('Testimonials Label', 'Verified Outcomes'),
    'testimonials_heading' => array('Testimonials Heading', 'Measurable results. Documented in data.'),
    'contact_label'    => array('Contact Label', 'Clinical Intake'),
    'contact_heading'  => array('Contact Heading', 'Begin your precision protocol.'),
    'contact_sub'      => array('Contact Subheading', 'Complete the intake form below.'),
  );

  echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">';
  foreach ($fields as $key => $info) {
    $val = isset($m[$key]) ? $m[$key] : $info[1];
    echo '<div style="margin-bottom:8px;">';
    echo '<label style="display:block;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">' . esc_html($info[0]) . '</label>';
    echo '<input type="text" name="veda_home[' . esc_attr($key) . ']" value="' . esc_attr($val) . '" style="width:100%;padding:8px 10px;" />';
    echo '</div>';
  }
  echo '</div>';
}
function veda_save_home_meta($post_id) {
  if (!isset($_POST['veda_home_nonce']) || !wp_verify_nonce($_POST['veda_home_nonce'], 'veda_home_meta')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;
  if (isset($_POST['veda_home'])) {
    update_post_meta($post_id, '_veda_home_meta', array_map('sanitize_text_field', $_POST['veda_home']));
  }
}

/* ================================================================
   CPT: VEDA SUBMISSION
   ================================================================ */
add_action('init', 'veda_cpt_submission');
function veda_cpt_submission() {
  register_post_type('veda_submission', array(
    'labels'       => array(
      'name'          => __('Submissions', 'vedabio'),
      'singular_name' => __('Submission', 'vedabio'),
      'add_new'       => __('Add New', 'vedabio'),
      'edit_item'     => __('Edit Submission', 'vedabio'),
      'view_item'     => __('View Submission', 'vedabio'),
      'search_items'  => __('Search Submissions', 'vedabio'),
      'not_found'     => __('No submissions found.', 'vedabio'),
      'menu_name'     => __('Veda Bio', 'vedabio'),
    ),
    'public'       => false,
    'show_ui'      => true,
    'show_in_menu' => true,
    'menu_icon'    => 'dashicons-testimonial',
    'menu_position'=> 30,
    'supports'     => array('title', 'editor'),
    'capability_type' => 'post',
    'capabilities' => array('create_posts' => 'do_not_allow'),
    'map_meta_cap' => true,
  ));
}

/* ---- CPT COLUMNS ---- */
add_filter('manage_veda_submission_posts_columns', 'veda_sub_columns');
add_action('manage_veda_submission_posts_custom_column', 'veda_sub_column_data', 10, 2);
function veda_sub_columns($cols) {
  return array(
    'cb'       => '<input type="checkbox" />',
    'title'    => __('Name', 'vedabio'),
    'sub_email' => __('Email', 'vedabio'),
    'sub_plan'  => __('Plan', 'vedabio'),
    'sub_date'  => __('Date', 'vedabio'),
  );
}
function veda_sub_column_data($col, $post_id) {
  if ($col === 'sub_email') echo esc_html(get_post_meta($post_id, '_sub_email', true));
  if ($col === 'sub_plan')  echo esc_html(get_post_meta($post_id, '_sub_plan', true));
}

/* ---- AJAX CONTACT FORM ---- */
add_action('wp_ajax_veda_submit_contact', 'veda_handle_contact');
add_action('wp_ajax_nopriv_veda_submit_contact', 'veda_handle_contact');
function veda_handle_contact() {
  check_ajax_referer('veda_nonce', 'nonce');

  $name    = sanitize_text_field($_POST['name'] ?? '');
  $email   = sanitize_email($_POST['email'] ?? '');
  $phone   = sanitize_text_field($_POST['phone'] ?? '');
  $plan    = sanitize_text_field($_POST['plan'] ?? '');
  $message = sanitize_textarea_field($_POST['message'] ?? '');
  $captcha = intval($_POST['captcha'] ?? -1);
  $cap1    = intval($_POST['cap1'] ?? 0);
  $cap2    = intval($_POST['cap2'] ?? 0);

  if (!$name || !$email || !$message) {
    wp_send_json_error(array('msg' => 'Please fill in all required fields.'));
  }
  if (!is_email($email)) {
    wp_send_json_error(array('msg' => 'Please enter a valid email address.'));
  }
  if ($captcha !== ($cap1 + $cap2)) {
    wp_send_json_error(array('msg' => 'Incorrect captcha answer — please try again.'));
  }

  // Save submission
  $post_id = wp_insert_post(array(
    'post_title'  => $name,
    'post_type'   => 'veda_submission',
    'post_status' => 'publish',
  ));
  if ($post_id) {
    update_post_meta($post_id, '_sub_email', $email);
    update_post_meta($post_id, '_sub_phone', $phone);
    update_post_meta($post_id, '_sub_plan', $plan);
    update_post_meta($post_id, '_sub_message', $message);
    update_post_meta($post_id, '_sub_ip', $_SERVER['REMOTE_ADDR'] ?? '');
    update_post_meta($post_id, '_sub_ua', $_SERVER['HTTP_USER_AGENT'] ?? '');
  }

  // Admin notification
  $admin_subj = sprintf('[Veda Bio] New Intake Submission — %s', $name);
  $admin_body = "Name: $name\nEmail: $email\nPhone: $phone\nPlan: $plan\n\nMessage:\n$message";
  wp_mail(VEDA_ADMIN_EMAIL, $admin_subj, $admin_body);

  // Auto-reply to submitter
  $reply_subj = 'Thank You for Contacting Veda Bio';
  $reply_body = "Hi $name,\n\nThank you for reaching out to Veda Bio.\n\nYour clinical intake form has been received. A Veda Bio intake specialist will review your profile and contact you within one business day to finalize your first collection kit shipment.\n\nIn the meantime, feel free to explore our protocol tiers and educational resources on our website.\n\n— The Veda Bio Team";
  wp_mail($email, $reply_subj, $reply_body, array('Reply-To: ' . VEDA_FROM_EMAIL));

  wp_send_json_success(array('msg' => 'Your intake form has been submitted successfully.'));
}

/* ---- CAPTCHA AJAX ---- */
add_action('wp_ajax_veda_captcha', 'veda_captcha_refresh');
add_action('wp_ajax_nopriv_veda_captcha', 'veda_captcha_refresh');
function veda_captcha_refresh() {
  check_ajax_referer('veda_nonce', 'nonce');
  wp_send_json_success(array(
    'a' => rand(1, 12),
    'b' => rand(1, 12),
  ));
}

/* ---- LEGAL PAGES AUTO-CREATION ---- */
add_action('after_switch_theme', 'veda_create_legal_pages');
function veda_create_legal_pages() {
  $pages = array(
    'privacy-policy' => array(
      'title'   => 'Privacy Policy',
      'content' => '<h2>Privacy Policy</h2><p>Veda Bio is committed to protecting your privacy. This policy outlines how we collect, use, and safeguard your personal information when you interact with our platform.</p><h3>Information We Collect</h3><p>We collect personal information you provide directly, including your name, email address, phone number, and health-related data you submit through our intake forms and biomarker testing kits.</p><h3>How We Use Your Data</h3><p>Your biomarker and health data is used exclusively to formulate your personalized supplement protocols, track your progress, and improve our algorithms. Your data is never sold to third parties.</p><h3>Data Security</h3><p>We implement medical-grade security measures including encryption at rest and in transit, access controls, and regular security audits to protect your sensitive health information.</p><h3>Your Rights</h3><p>You have the right to access, correct, or delete your personal data at any time by contacting privacy@vedabio.com.</p>',
    ),
    'terms-of-service' => array(
      'title'   => 'Terms of Service',
      'content' => '<h2>Terms of Service</h2><p>By using Veda Bio services, you agree to these terms. Please read them carefully.</p><h3>Service Description</h3><p>Veda Bio provides at-home biomarker collection kits, laboratory analysis, and personalized supplement formulation services on a subscription basis.</p><h3>Subscription Terms</h3><p>Subscriptions are billed monthly. You may cancel at any time. Cancellation takes effect at the end of your current billing cycle.</p><h3>Medical Disclaimer</h3><p>Veda Bio services are for informational and optimization purposes only. They do not diagnose, treat, cure, or prevent any disease. Always consult your physician before starting any supplement regimen.</p>',
    ),
    'cookie-policy' => array(
      'title'   => 'Cookie Policy',
      'content' => '<h2>Cookie Policy</h2><p>Veda Bio uses cookies and similar technologies to improve your browsing experience, analyze site traffic, and personalize content.</p><h3>What Are Cookies</h3><p>Cookies are small text files stored on your device when you visit a website. They help us remember your preferences and understand how you use our site.</p><h3>Types of Cookies We Use</h3><p>Essential cookies for site functionality, analytics cookies to understand usage patterns, and preference cookies to remember your theme and language settings.</p><h3>Managing Cookies</h3><p>You can control cookies through your browser settings. Disabling certain cookies may affect site functionality.</p>',
    ),
  );

  foreach ($pages as $slug => $data) {
    $exists = get_page_by_path($slug);
    if (!$exists) {
      wp_insert_post(array(
        'post_title'    => $data['title'],
        'post_name'     => $slug,
        'post_content'  => $data['content'],
        'post_status'   => 'publish',
        'post_type'     => 'page',
      ));
    }
  }

  // Create blog page if not exists
  $blog = get_page_by_path('blog');
  if (!$blog) {
    wp_insert_post(array(
      'post_title'   => 'Blog',
      'post_name'    => 'blog',
      'post_content' => '',
      'post_status'  => 'publish',
      'post_type'    => 'page',
    ));
  }
}

/* ================================================================
   BULK EMAIL CAMPAIGN CPT
   ================================================================ */
add_action('init', 'veda_cpt_campaign');
function veda_cpt_campaign() {
  register_post_type('veda_campaign', array(
    'labels'       => array(
      'name'          => __('Campaigns', 'vedabio'),
      'singular_name' => __('Campaign', 'vedabio'),
      'add_new'       => __('New Campaign', 'vedabio'),
      'add_new_item'  => __('Add New Campaign', 'vedabio'),
      'edit_item'     => __('Edit Campaign', 'vedabio'),
      'not_found'     => __('No campaigns found.', 'vedabio'),
      'menu_name'     => __('Campaigns', 'vedabio'),
    ),
    'public'       => false,
    'show_ui'      => true,
    'show_in_menu' => false,
    'supports'     => array('title'),
    'capability_type' => 'post',
    'capabilities' => array('create_posts' => 'do_not_allow'),
    'map_meta_cap' => true,
  ));
}

/* ---- CRON HOOK FOR BATCH EMAIL ---- */
add_action('veda_cron_batch_send', 'veda_process_campaign_batch');
function veda_process_campaign_batch() {
  $campaigns = get_posts(array(
    'post_type'   => 'veda_campaign',
    'post_status' => 'publish',
    'meta_query'  => array(
      array('key' => '_campaign_status', 'value' => 'active'),
    ),
    'posts_per_page' => -1,
  ));

  foreach ($campaigns as $camp) {
    $offset   = (int) get_post_meta($camp->ID, '_campaign_offset', true);
    $total    = (int) get_post_meta($camp->ID, '_campaign_total', true);
    $subject  = get_post_meta($camp->ID, '_campaign_subject', true);
    $body     = get_post_meta($camp->ID, '_campaign_body', true);
    $batch    = max(1, (int) get_post_meta($camp->ID, '_campaign_batch', true) ?: 50);

    $include_ids = get_post_meta($camp->ID, '_campaign_include_ids', true) ?: array();
    $extra_emails = get_post_meta($camp->ID, '_campaign_extra_emails', true) ?: array();

    $submissions = get_posts(array(
      'post_type'      => 'veda_submission',
      'post_status'    => 'publish',
      'post__in'       => $include_ids ?: array(0),
      'posts_per_page' => $batch,
      'offset'         => $offset,
      'fields'         => 'ids',
    ));

    if (empty($submissions)) {
      update_post_meta($camp->ID, '_campaign_status', 'completed');
      continue;
    }

    $sent = 0;
    foreach ($submissions as $sid) {
      $email = get_post_meta($sid, '_sub_email', true);
      if ($email) {
        wp_mail($email, $subject, $body, array('Reply-To: ' . VEDA_FROM_EMAIL));
        $sent++;
      }
    }

    if ($offset === 0 && $offset + count($submissions) >= $total) {
      foreach ($extra_emails as $e) {
        $e = trim($e);
        if (is_email($e)) {
          wp_mail($e, $subject, $body, array('Reply-To: ' . VEDA_FROM_EMAIL));
          $sent++;
        }
      }
    }

    $new_offset = $offset + count($submissions);
    update_post_meta($camp->ID, '_campaign_offset', $new_offset);
    if ($new_offset >= $total) {
      update_post_meta($camp->ID, '_campaign_status', 'completed');
    }
  }
}

/* ---- SCHEDULE CRON ---- */
add_action('init', 'veda_schedule_cron');
function veda_schedule_cron() {
  if (!wp_next_scheduled('veda_cron_batch_send')) {
    wp_schedule_event(time(), 'hourly', 'veda_cron_batch_send');
  }
}
register_deactivation_hook(__FILE__, 'veda_clear_cron');
function veda_clear_cron() {
  wp_clear_scheduled_hook('veda_cron_batch_send');
}

/* ================================================================
   INCLUDE ADMIN
   ================================================================ */
if (is_admin()) {
  require_once get_template_directory() . '/inc/admin.php';
}

/* ---- FLUSH REWRITE ON ACTIVATION ---- */
add_action('after_switch_theme', 'veda_flush_rewrites');
function veda_flush_rewrites() {
  veda_cpt_submission();
  veda_cpt_campaign();
  flush_rewrite_rules();
}
