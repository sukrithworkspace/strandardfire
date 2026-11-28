<?php
/**
 * Admin authentication guard — include at the top of every protected page.
 */

require_once dirname(__DIR__, 2) . '/includes/config.php';

if (!is_admin()) {
    flash('error', 'Please sign in to access the admin panel.');
    redirect('admin/index.php');
}

$adminUser = admin_user();
