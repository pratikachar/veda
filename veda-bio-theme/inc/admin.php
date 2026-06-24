<?php
/**
 * Veda Bio — Admin Panel (Submissions + Campaigns + CSV Export)
 */

/* ---- ADMIN MENU ---- */
add_action('admin_menu', 'veda_admin_menu');
function veda_admin_menu() {
  add_submenu_page(
    'edit.php?post_type=veda_submission',
    __('All Submissions', 'vedabio'),
    __('All Submissions', 'vedabio'),
    'manage_options',
    'veda-submissions',
    'veda_submissions_page'
  );
  add_submenu_page(
    'edit.php?post_type=veda_submission',
    __('CSV Export', 'vedabio'),
    __('CSV Export', 'vedabio'),
    'manage_options',
    'veda-csv-export',
    'veda_csv_export_page'
  );
  add_submenu_page(
    'edit.php?post_type=veda_submission',
    __('Campaigns', 'vedabio'),
    __('Campaigns', 'vedabio'),
    'manage_options',
    'veda-campaigns',
    'veda_campaigns_page'
  );
  add_submenu_page(
    'edit.php?post_type=veda_submission',
    __('New Campaign', 'vedabio'),
    __('New Campaign', 'vedabio'),
    'manage_options',
    'veda-new-campaign',
    'veda_new_campaign_page'
  );
}

/* ---- SUBMISSIONS LIST TABLE (direct SQL) ---- */
function veda_submissions_page() {
  global $wpdb;
  $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
  $paged  = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
  $limit  = 50;
  $offset = ($paged - 1) * $limit;

  $where = '';
  $sql_args = array();
  if ($search) {
    $where = "WHERE p.post_title LIKE %s OR m1.meta_value LIKE %s";
    $like = '%' . $wpdb->esc_like($search) . '%';
    $sql_args = array($like, $like);
  }

  $total = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p
     LEFT JOIN {$wpdb->postmeta} m1 ON p.ID = m1.post_id AND m1.meta_key = '_sub_email'
     $where AND p.post_type = 'veda_submission' AND p.post_status = 'publish'",
    ...$sql_args
  ));

  $rows = $wpdb->get_results($wpdb->prepare(
    "SELECT p.ID, p.post_title, p.post_date,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_email' LIMIT 1) as email,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_plan' LIMIT 1) as plan_name,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_message' LIMIT 1) as msg,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_date' LIMIT 1) as sub_date
     FROM {$wpdb->posts} p
     $where AND p.post_type = 'veda_submission' AND p.post_status = 'publish'
     ORDER BY p.post_date DESC LIMIT $limit OFFSET $offset",
    ...$sql_args
  ));

  $pages = ceil($total / $limit);
  ?>
  <div class="wrap">
    <h1><?php _e('All Submissions', 'vedabio'); ?></h1>
    <form method="get">
      <input type="hidden" name="post_type" value="veda_submission" />
      <input type="hidden" name="page" value="veda-submissions" />
      <p class="search-box">
        <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search name or email..." />
        <input type="submit" class="button" value="Search" />
      </p>
    </form>
    <table class="wp-list-table widefat fixed striped">
      <thead>
        <tr><th>Name</th><th>Email</th><th>Plan</th><th>Message</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r) { ?>
          <tr>
            <td><?php echo esc_html($r->post_title); ?></td>
            <td><?php echo esc_html($r->email); ?></td>
            <td><?php echo esc_html($r->plan_name ?: '—'); ?></td>
            <td><?php echo esc_html(wp_trim_words($r->msg, 20)); ?></td>
            <td><?php echo date('M j, Y g:ia', strtotime($r->post_date)); ?></td>
          </tr>
        <?php } ?>
        <?php if (empty($rows)) echo '<tr><td colspan="5">No submissions found.</td></tr>'; ?>
      </tbody>
    </table>
    <?php if ($pages > 1) {
      echo '<div class="tablenav"><div class="tablenav-pages">';
      for ($i = 1; $i <= $pages; $i++) {
        $cls = $i === $paged ? 'button-primary' : 'button';
        echo '<a href="?post_type=veda_submission&page=veda-submissions&paged=' . $i . '" class="' . $cls . '">' . $i . '</a> ';
      }
      echo '</div></div>';
    } ?>
  </div>
  <?php
}

/* ---- CSV EXPORT (download handled early in admin_init) ---- */
add_action('admin_init', 'veda_csv_download');
function veda_csv_download() {
  if (!isset($_GET['page'], $_GET['export']) || $_GET['page'] !== 'veda-csv-export' || $_GET['export'] !== 'csv') {
    return;
  }
  if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
  }
  global $wpdb;
  $rows = $wpdb->get_results(
    "SELECT p.post_title as name, p.post_date,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_email' LIMIT 1) as email,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_phone' LIMIT 1) as phone,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_plan' LIMIT 1) as plan_name,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_message' LIMIT 1) as msg,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_ip' LIMIT 1) as ip
     FROM {$wpdb->posts} p
     WHERE p.post_type = 'veda_submission' AND p.post_status = 'publish'
     ORDER BY p.post_date DESC"
  );
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=veda-submissions-' . date('Y-m-d') . '.csv');
  echo "\xEF\xBB\xBF";
  $fh = fopen('php://output', 'w');
  fputcsv($fh, array('Name', 'Email', 'Phone', 'Plan', 'Message', 'IP', 'Date'));
  foreach ($rows as $r) {
    fputcsv($fh, array($r->name, $r->email, $r->phone, $r->plan_name, $r->msg, $r->ip, $r->post_date));
  }
  fclose($fh);
  exit;
}

function veda_csv_export_page() {
  global $wpdb;
  $rows = $wpdb->get_results(
    "SELECT p.post_title as name, p.post_date,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_email' LIMIT 1) as email,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_phone' LIMIT 1) as phone,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_plan' LIMIT 1) as plan_name,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_message' LIMIT 1) as msg,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_ip' LIMIT 1) as ip
     FROM {$wpdb->posts} p
     WHERE p.post_type = 'veda_submission' AND p.post_status = 'publish'
     ORDER BY p.post_date DESC"
  );
  ?>
  <div class="wrap">
    <h1><?php _e('CSV Export', 'vedabio'); ?></h1>
    <p>Total submissions: <strong><?php echo count($rows); ?></strong></p>
    <a href="?post_type=veda_submission&page=veda-csv-export&export=csv" class="button button-primary">Download CSV</a>
    <hr />
    <table class="wp-list-table widefat fixed striped">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Plan</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach (array_slice($rows, 0, 20) as $r) { ?>
          <tr>
            <td><?php echo esc_html($r->name); ?></td>
            <td><?php echo esc_html($r->email); ?></td>
            <td><?php echo esc_html($r->phone ?: '—'); ?></td>
            <td><?php echo esc_html($r->plan_name ?: '—'); ?></td>
            <td><?php echo date('M j, Y', strtotime($r->post_date)); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <p><em>Showing latest 20. Download CSV for full list.</em></p>
  </div>
  <?php
}

/* ---- CAMPAIGNS LIST ---- */
function veda_campaigns_page() {
  global $wpdb;

  // Handle actions
  if (isset($_GET['action'], $_GET['campaign']) && wp_verify_nonce($_GET['_wpnonce'] ?? '', 'veda_campaign_action')) {
    $cid = intval($_GET['campaign']);
    $action = $_GET['action'];
    if ($action === 'start') {
      $subs = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='veda_submission' AND post_status='publish'");
      update_post_meta($cid, '_campaign_status', 'active');
      update_post_meta($cid, '_campaign_total', (int) $subs);
      update_post_meta($cid, '_campaign_offset', 0);
    } elseif ($action === 'pause') {
      update_post_meta($cid, '_campaign_status', 'paused');
    } elseif ($action === 'resume') {
      update_post_meta($cid, '_campaign_status', 'active');
    } elseif ($action === 'delete') {
      wp_delete_post($cid, true);
    }
    wp_redirect(admin_url('edit.php?post_type=veda_submission&page=veda-campaigns'));
    exit;
  }

  $campaigns = get_posts(array(
    'post_type'      => 'veda_campaign',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
  ));
  ?>
  <div class="wrap">
    <h1><?php _e('Bulk Email Campaigns', 'vedabio'); ?></h1>
    <a href="?post_type=veda_submission&page=veda-new-campaign" class="page-title-action">New Campaign</a>
    <hr />
    <table class="wp-list-table widefat fixed striped">
      <thead><tr><th>Campaign</th><th>Subject</th><th>Status</th><th>Progress</th><th>Batch</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($campaigns as $c) {
          $status = get_post_meta($c->ID, '_campaign_status', true) ?: 'draft';
          $subject = get_post_meta($c->ID, '_campaign_subject', true);
          $offset = (int) get_post_meta($c->ID, '_campaign_offset', true);
          $total  = (int) get_post_meta($c->ID, '_campaign_total', true) ?: 1;
          $pct    = min(100, round(($offset / $total) * 100));
          $nonce  = wp_create_nonce('veda_campaign_action');
          $actions = array();
          if ($status === 'draft' || $status === 'paused') {
            $actions[] = '<a href="?post_type=veda_submission&page=veda-campaigns&action=start&campaign=' . $c->ID . '&_wpnonce=' . $nonce . '" style="color:#00C896;">Start</a>';
          }
          if ($status === 'active') {
            $actions[] = '<a href="?post_type=veda_submission&page=veda-campaigns&action=pause&campaign=' . $c->ID . '&_wpnonce=' . $nonce . '" style="color:#F59E0B;">Pause</a>';
          }
          if ($status === 'paused') {
            $actions[] = '<a href="?post_type=veda_submission&page=veda-campaigns&action=resume&campaign=' . $c->ID . '&_wpnonce=' . $nonce . '" style="color:#00AEEF;">Resume</a>';
          }
          $actions[] = '<a href="?post_type=veda_submission&page=veda-campaigns&action=delete&campaign=' . $c->ID . '&_wpnonce=' . $nonce . '" style="color:#EF4444;" onclick="return confirm(\'Delete this campaign?\')">Delete</a>';
          ?>
          <tr>
            <td><?php echo esc_html($c->post_title); ?></td>
            <td><?php echo esc_html($subject); ?></td>
            <td><span style="text-transform:uppercase;font-weight:600;font-size:.8rem;"><?php echo esc_html($status); ?></span></td>
            <td><progress value="<?php echo $offset; ?>" max="<?php echo $total; ?>" style="width:120px;"></progress> <?php echo "$offset / $total ($pct%)"; ?></td>
            <td><?php echo (int) get_post_meta($c->ID, '_campaign_batch', true) ?: 50; ?></td>
            <td><?php echo implode(' | ', $actions); ?></td>
          </tr>
        <?php } ?>
        <?php if (empty($campaigns)) echo '<tr><td colspan="6">No campaigns yet.</td></tr>'; ?>
      </tbody>
    </table>
  </div>
  <?php
}

/* ---- NEW CAMPAIGN ---- */
function veda_new_campaign_page() {
  global $wpdb;

  $all_subs = $wpdb->get_results(
    "SELECT p.ID, p.post_title,
            (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_sub_email' LIMIT 1) as email
     FROM {$wpdb->posts} p
     WHERE p.post_type = 'veda_submission' AND p.post_status = 'publish'
     ORDER BY p.post_date DESC"
  );

  if (isset($_POST['veda_create_campaign']) && wp_verify_nonce($_POST['_wpnonce'] ?? '', 'veda_new_campaign')) {
    $subject = sanitize_text_field($_POST['subject'] ?? '');
    $body    = sanitize_textarea_field($_POST['body'] ?? '');
    $batch   = max(1, intval($_POST['batch_size'] ?? 50));
    $selected = isset($_POST['sub_ids']) ? array_map('intval', $_POST['sub_ids']) : array_map(function($s) { return $s->ID; }, $all_subs);

    $extra = array();
    if (!empty($_POST['extra_emails'])) {
      $lines = explode("\n", sanitize_textarea_field($_POST['extra_emails']));
      foreach ($lines as $line) {
        $parts = array_map('trim', explode(',', $line));
        foreach ($parts as $p) {
          $p = trim($p);
          if (is_email($p)) $extra[] = $p;
        }
      }
    }

    $extra = array_unique($extra);

    if ($subject && $body) {
      $id = wp_insert_post(array(
        'post_title'  => $subject,
        'post_type'   => 'veda_campaign',
        'post_status' => 'publish',
      ));
      if ($id) {
        update_post_meta($id, '_campaign_subject', $subject);
        update_post_meta($id, '_campaign_body', $body);
        update_post_meta($id, '_campaign_status', 'draft');
        update_post_meta($id, '_campaign_total', count($selected));
        update_post_meta($id, '_campaign_offset', 0);
        update_post_meta($id, '_campaign_batch', $batch);
        update_post_meta($id, '_campaign_include_ids', $selected);
        update_post_meta($id, '_campaign_extra_emails', $extra);
        echo '<div class="notice notice-success"><p>Campaign created. Go to <a href="?post_type=veda_submission&page=veda-campaigns">Campaigns</a> to start sending.</p></div>';
        $all_subs = array();
      }
    } else {
      echo '<div class="notice notice-error"><p>Subject and body are required.</p></div>';
    }
  }

  $total_all = count($all_subs);
  ?>
  <div class="wrap">
    <h1><?php _e('New Bulk Email Campaign', 'vedabio'); ?></h1>
    <p>Total available recipients: <strong><?php echo $total_all; ?></strong></p>
    <form method="post" enctype="multipart/form-data">
      <?php wp_nonce_field('veda_new_campaign', '_wpnonce'); ?>
      <table class="form-table">
        <tr>
          <th><label for="subject">Email Subject</label></th>
          <td><input type="text" name="subject" id="subject" class="regular-text" required /></td>
        </tr>
        <tr>
          <th><label for="body">Email Body (plain text)</label></th>
          <td><textarea name="body" id="body" rows="12" class="large-text" required></textarea></td>
        </tr>
        <tr>
          <th><label for="batch_size">Batch Size (emails per cron run)</label></th>
          <td><input type="number" name="batch_size" id="batch_size" class="small-text" value="50" min="1" max="500" /></td>
        </tr>
        <tr>
          <th><label>Select Recipients</label></th>
          <td style="max-height:300px;overflow-y:auto;">
            <label><input type="checkbox" id="select-all-subs" checked /> Select All</label>
            <?php foreach ($all_subs as $s) {
              $name = $s->post_title ?: '(no name)';
              echo '<div style="margin:4px 0;"><label><input type="checkbox" name="sub_ids[]" value="' . $s->ID . '" checked /> ' . esc_html($name) . ' &lt;' . esc_html($s->email) . '&gt;</label></div>';
            } ?>
          </td>
        </tr>
        <tr>
          <th><label for="extra_emails">Extra Email Addresses</label></th>
          <td><textarea name="extra_emails" id="extra_emails" rows="4" class="large-text" placeholder="email1@example.com&#10;email2@example.com,email3@example.com"></textarea>
          <p class="description">One per line, or comma-separated.</p></td>
        </tr>
      </table>
      <p class="submit">
        <input type="submit" name="veda_create_campaign" class="button button-primary" value="Create Campaign" />
        <a href="?post_type=veda_submission&page=veda-campaigns" class="button">Cancel</a>
      </p>
    </form>
  </div>
  <script>
    document.getElementById('select-all-subs').addEventListener('change', function() {
      var cbs = document.querySelectorAll('input[name="sub_ids[]"]');
      cbs.forEach(function(cb) { cb.checked = this.checked; }, this);
    });
  </script>
  <?php
}
