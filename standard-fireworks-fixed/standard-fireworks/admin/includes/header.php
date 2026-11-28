<?php
/**
 * Admin layout header + sidebar.
 * Set $admin_title and $admin_page before including.
 */

if (!defined('APP_PATH')) {
    require_once dirname(__DIR__, 2) . '/includes/config.php';
}

$adminUser  = admin_user() ?: ['full_name' => 'Administrator', 'username' => 'admin'];
$admin_title = $admin_title ?? 'Dashboard';
$admin_page  = $admin_page ?? 'dashboard';
$flashes     = get_flashes();

$newOrderCount = 0;
try {
    $newOrderCount = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
} catch (Throwable $e) {
    $newOrderCount = 0;
}

$navItems = [
    ['key' => 'dashboard',  'label' => 'Dashboard',      'file' => 'dashboard.php',  'icon' => 'M3 13h8V3H3zm10 8h8V11h-8zM3 21h8v-6H3zM13 9h8V3h-8z'],
    ['key' => 'orders',     'label' => 'Purchase requests', 'file' => 'orders.php',  'icon' => 'M6 7h12l1.4 13H4.6zM9 7a3 3 0 0 1 6 0'],
    ['key' => 'products',   'label' => 'Products',        'file' => 'products.php',   'icon' => 'M20 7l-8-4-8 4v10l8 4 8-4zM12 3.3L17.5 6 12 8.7 6.5 6zM5 7.7l6 3v8.6l-6-3zm8 11.6v-8.6l6-3v8.6z'],
    ['key' => 'categories', 'label' => 'Categories',      'file' => 'categories.php', 'icon' => 'M4 4h7v7H4zm9 0h7v7h-7zM4 13h7v7H4zm9 0h7v7h-7z'],
    ['key' => 'gallery',    'label' => 'Gallery',         'file' => 'gallery.php',    'icon' => 'M21 5H3v14h18zm-2 12H5V7h14zm-8.5-2l2.5-3.2 2 2.4 2.5-3.4L21 15H5z'],
    ['key' => 'messages',   'label' => 'Messages',        'file' => 'messages.php',   'icon' => 'M3 5h18v14H3zm2 2v.5l7 4.5 7-4.5V7l-7 4.5z'],
    ['key' => 'settings',   'label' => 'Site Settings',   'file' => 'settings.php',   'icon' => 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm9 6.3v-4.6l-2.4-.6a7 7 0 0 0-.8-1.9l1.3-2.1-3.3-3.3-2.1 1.3a7 7 0 0 0-1.9-.8L11.7 2H7.1l-.6 2.4a7 7 0 0 0-1.9.8L2.5 3.9.2 7.2l1.3 2.1a7 7 0 0 0-.8 1.9L0 11.7v4.6l2.4.6a7 7 0 0 0 .8 1.9l-1.3 2.1 3.3 3.3 2.1-1.3a7 7 0 0 0 1.9.8l.6 2.4h4.6l.6-2.4a7 7 0 0 0 1.9-.8l2.1 1.3 3.3-3.3-1.3-2.1a7 7 0 0 0 .8-1.9z'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($admin_title) ?> · Standard Fireworks Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
<a class="skip-link" href="#adminContent">Skip to content</a>

<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="<?= url('admin/dashboard.php') ?>">
            <span class="admin-brand-mark" aria-hidden="true">✦</span>
            <span>
                <strong>STANDARD</strong>
                <small>Fireworks Admin</small>
            </span>
        </a>

        <nav class="admin-nav" aria-label="Admin navigation">
            <?php foreach ($navItems as $item): ?>
                <a href="<?= url('admin/' . $item['file']) ?>"
                   class="<?= $admin_page === $item['key'] ? 'is-active' : '' ?>">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="<?= e($item['icon']) ?>"/></svg>
                    <?= e($item['label']) ?>
                    <?php if ($item['key'] === 'orders' && $newOrderCount > 0): ?>
                        <span class="admin-nav-badge"><?= (int) $newOrderCount ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="admin-sidebar-footer">
            <a class="admin-side-link" href="<?= url('index.php') ?>" target="_blank" rel="noopener">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 3h7v7h-2V6.4l-8.3 8.3-1.4-1.4L17.6 5H14zM5 5h5v2H7v10h10v-3h2v5H5z"/></svg>
                View website
            </a>
            <a class="admin-side-link admin-side-link--danger" href="<?= url('admin/logout.php') ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 3H4v18h6v-2H6V5h4zm5.6 3.6L14.2 8l3 3H9v2h8.2l-3 3 1.4 1.4L21 12z"/></svg>
                Sign out
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-btn" type="button" id="adminMenuBtn" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <div>
                <p class="admin-eyebrow">Admin panel</p>
                <h1><?= e($admin_title) ?></h1>
            </div>
            <div class="admin-user">
                <span class="admin-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($adminUser['full_name'] ?? 'A', 0, 1))) ?></span>
                <span>
                    <strong><?= e($adminUser['full_name'] ?? 'Administrator') ?></strong>
                    <small>@<?= e($adminUser['username'] ?? 'admin') ?></small>
                </span>
            </div>
        </header>

        <main class="admin-content" id="adminContent">
            <?php if ($flashes): ?>
                <div class="admin-flashes">
                    <?php foreach ($flashes as $flash): ?>
                        <div class="admin-flash admin-flash--<?= e($flash['type']) ?>">
                            <?= e($flash['message']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
