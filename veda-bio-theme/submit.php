<?php
/**
 * Submit — Non-AJAX fallback handler
 */
require_once wp_load_path();
nocache_headers();

$name    = sanitize_text_field($_POST['name'] ?? '');
$email   = sanitize_email($_POST['email'] ?? '');
$phone   = sanitize_text_field($_POST['phone'] ?? '');
$plan    = sanitize_text_field($_POST['plan'] ?? '');
$message = sanitize_textarea_field($_POST['message'] ?? '');
$captcha = intval($_POST['captcha'] ?? -1);
$cap1    = intval($_POST['cap1'] ?? 0);
$cap2    = intval($_POST['cap2'] ?? 0);
$token   = sanitize_text_field($_POST['token'] ?? '');

$errors = array();
if (!$name)    $errors[] = 'Name is required.';
if (!$email || !is_email($email)) $errors[] = 'Valid email is required.';
if (!$message) $errors[] = 'Message is required.';
if ($captcha !== ($cap1 + $cap2)) $errors[] = 'Incorrect captcha.';

if (!empty($errors)) {
  wp_die(implode('<br>', $errors) . '<br><a href="' . home_url('/#contact') . '">Go back</a>', 'Form Error', array('response' => 400));
}

// Save submission
$pid = wp_insert_post(array(
  'post_title'  => $name,
  'post_type'   => 'veda_submission',
  'post_status' => 'publish',
));
if ($pid) {
  update_post_meta($pid, '_sub_email', $email);
  update_post_meta($pid, '_sub_phone', $phone);
  update_post_meta($pid, '_sub_plan', $plan);
  update_post_meta($pid, '_sub_message', $message);
  update_post_meta($pid, '_sub_ip', $_SERVER['REMOTE_ADDR'] ?? '');
  update_post_meta($pid, '_sub_ua', $_SERVER['HTTP_USER_AGENT'] ?? '');
}

// Admin notification
wp_mail('project.colorgraphicz@gmail.com', '[Veda Bio] New Intake — ' . $name, "Name: $name\nEmail: $email\nPhone: $phone\nPlan: $plan\n\n$message");

// Auto-reply
wp_mail($email, 'Thank You for Contacting Veda Bio', "Hi $name,\n\nThank you for reaching out to Veda Bio.\n\nYour clinical intake form has been received. A Veda Bio intake specialist will review your profile and contact you within one business day to finalize your first collection kit shipment.\n\n— The Veda Bio Team", array('Reply-To: contact@vedabio.colorgraphicz.in'));

// Redirect with success
wp_redirect(home_url('/?submission=success#contact'));
exit;
