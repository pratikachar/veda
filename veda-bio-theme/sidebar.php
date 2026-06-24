<?php
/**
 * Sidebar Template
 */
if (!is_active_sidebar('sidebar-1')) return; ?>
<aside class="blog-sidebar">
  <?php dynamic_sidebar('sidebar-1'); ?>
</aside>