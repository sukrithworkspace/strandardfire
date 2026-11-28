<?php
/**
 * Admin dashboard.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Dashboard';
$admin_page = 'dashboard';

$stats = [
    'products'    => 0,
    'categories'  => 0,
    'gallery'     => 0,
    'messages'    => 0,
    'orders_new'  => 0,
    'orders_total'=> 0,
];

$recentProducts = [];
$recentMessages = [];
$recentOrders = [];

try {
    $stats['products']    = (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $stats['categories']  = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $stats['gallery']     = (int) db()->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
    $stats['messages']    = (int) db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
    $stats['orders_new']  = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
    $stats['orders_total']= (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();

    $recentProducts = db()->query(
        'SELECT p.id, p.name, p.price, p.is_active, p.is_featured, c.name AS category_name, p.image, c.image AS category_image
         FROM products p INNER JOIN categories c ON c.id = p.category_id
         ORDER BY p.id DESC LIMIT 6'
    )->fetchAll();

    $recentMessages = db()->query(
        'SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    $recentOrders = db()->query(
        'SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT 5'
    )->fetchAll();
} catch (Throwable $e) {
    // Stats stay at zero if the database is not ready.
}

require __DIR__ . '/includes/header.php';
?>

<div class="admin-stat-grid">
    <article class="admin-stat-card">
        <p>Catalogue items</p>
        <strong><?= $stats['products'] ?></strong>
        <a href="<?= url('admin/products.php') ?>">Manage products →</a>
    </article>
    <article class="admin-stat-card">
        <p>Collections</p>
        <strong><?= $stats['categories'] ?></strong>
        <a href="<?= url('admin/categories.php') ?>">Manage categories →</a>
    </article>
    <article class="admin-stat-card">
        <p>Gallery images</p>
        <strong><?= $stats['gallery'] ?></strong>
        <a href="<?= url('admin/gallery.php') ?>">Manage gallery →</a>
    </article>
    <article class="admin-stat-card admin-stat-card--gold">
        <p>Unread messages</p>
        <strong><?= $stats['messages'] ?></strong>
        <a href="<?= url('admin/messages.php') ?>">Open inbox →</a>
    </article>
    <article class="admin-stat-card">
        <p>New purchase requests</p>
        <strong><?= $stats['orders_new'] ?></strong>
        <a href="<?= url('admin/orders.php?status=new') ?>">Confirm orders →</a>
    </article>
</div>

<div class="admin-grid-2">
    <section class="admin-panel">
        <header class="admin-panel-head">
            <h2>Recently added products</h2>
            <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= url('admin/product-edit.php') ?>">+ Add product</a>
        </header>

        <?php if ($recentProducts): ?>
            <div class="admin-list">
                <?php foreach ($recentProducts as $product): ?>
                    <div class="admin-list-row">
                        <img src="<?= e(product_image_url($product)) ?>" alt="" width="56" height="42" loading="lazy">
                        <div class="admin-list-main">
                            <strong><?= e($product['name']) ?></strong>
                            <span><?= e($product['category_name']) ?> · <?= e(money($product['price'])) ?></span>
                        </div>
                        <span class="admin-pill <?= $product['is_active'] ? 'admin-pill--ok' : 'admin-pill--off' ?>">
                            <?= $product['is_active'] ? 'Active' : 'Hidden' ?>
                        </span>
                        <a class="admin-icon-link" href="<?= url('admin/product-edit.php?id=' . (int) $product['id']) ?>" aria-label="Edit <?= e($product['name']) ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16zM17 3l4 4-2 2-4-4z"/></svg>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="admin-empty">No products yet. Add your first item to get started.</p>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <header class="admin-panel-head">
            <h2>Latest enquiries</h2>
            <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= url('admin/messages.php') ?>">Inbox</a>
        </header>

        <?php if ($recentMessages): ?>
            <div class="admin-list">
                <?php foreach ($recentMessages as $message): ?>
                    <a class="admin-list-row admin-list-row--link" href="<?= url('admin/messages.php?id=' . (int) $message['id']) ?>">
                        <span class="admin-avatar admin-avatar--sm"><?= e(mb_strtoupper(mb_substr($message['name'], 0, 1))) ?></span>
                        <div class="admin-list-main">
                            <strong><?= e($message['name']) ?><?= $message['is_read'] ? '' : ' · new' ?></strong>
                            <span><?= e(excerpt($message['subject'] ?: $message['message'], 48)) ?></span>
                        </div>
                        <span class="admin-date"><?= e(date('d M', strtotime($message['created_at']))) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="admin-empty">No enquiries yet. Messages from the contact form appear here.</p>
        <?php endif; ?>
    </section>
</div>

<section class="admin-panel">
    <header class="admin-panel-head">
        <h2>Recent purchase requests</h2>
        <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= url('admin/orders.php') ?>">All requests</a>
    </header>

    <?php if ($recentOrders): ?>
        <div class="admin-list">
            <?php foreach ($recentOrders as $order): ?>
                <a class="admin-list-row admin-list-row--link" href="<?= url('admin/orders.php?id=' . (int) $order['id']) ?>">
                    <span class="admin-avatar admin-avatar--sm"><?= e(mb_strtoupper(mb_substr((string) $order['customer_name'], 0, 1))) ?></span>
                    <div class="admin-list-main">
                        <strong><?= e($order['order_ref']) ?> · <?= e($order['customer_name']) ?></strong>
                        <span><?= e($order['city']) ?> · <?= e(money($order['total'])) ?> · <?= e(order_status_label((string) $order['status'])) ?></span>
                    </div>
                    <span class="admin-date"><?= e(date('d M', strtotime((string) $order['created_at']))) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="admin-empty">No purchase requests yet. They appear here as soon as a customer checks out.</p>
    <?php endif; ?>
</section>

<section class="admin-panel">
    <header class="admin-panel-head">
        <h2>Quick actions</h2>
    </header>
    <div class="admin-quick-actions">
        <a href="<?= url('admin/product-edit.php') ?>">Add a product</a>
        <a href="<?= url('admin/categories.php') ?>">Create a category</a>
        <a href="<?= url('admin/gallery.php') ?>">Upload gallery art</a>
        <a href="<?= url('admin/orders.php') ?>">Review purchase requests</a>
        <a href="<?= url('admin/settings.php') ?>">Update contact details</a>
        <a href="<?= url('shop.php') ?>" target="_blank" rel="noopener">Preview the shop</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
