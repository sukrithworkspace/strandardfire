<?php
/**
 * Admin — product list.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Products';
$admin_page = 'products';

$q = trim((string) ($_GET['q'] ?? ''));
$categoryFilter = (int) ($_GET['category'] ?? 0);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;

try {
    $categories = all_categories(false);

    $where = ['1 = 1'];
    $params = [];

    if ($q !== '') {
        $where[] = '(p.name LIKE ? OR p.tamil_name LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
    }
    if ($categoryFilter > 0) {
        $where[] = 'p.category_id = ?';
        $params[] = $categoryFilter;
    }
    $whereSql = implode(' AND ', $where);

    $countStmt = db()->prepare('SELECT COUNT(*) FROM products p WHERE ' . $whereSql);
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $pager = paginate($page, $perPage, $total);

    $stmt = db()->prepare(
        'SELECT p.*, c.name AS category_name, c.image AS category_image
         FROM products p INNER JOIN categories c ON c.id = p.category_id
         WHERE ' . $whereSql . '
         ORDER BY p.category_id ASC, p.sort_order ASC, p.name ASC
         LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
    );
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (Throwable $e) {
    $categories = [];
    $products = [];
    $total = 0;
    $pager = paginate(1, $perPage, 0);
}

require __DIR__ . '/includes/header.php';
?>

<section class="admin-panel">
    <header class="admin-panel-head">
        <div>
            <h2>All catalogue items</h2>
            <p class="admin-muted"><?= (int) $total ?> items · manage names, packs, MRP and visibility.</p>
        </div>
        <a class="admin-btn admin-btn--gold" href="<?= url('admin/product-edit.php') ?>">+ Add product</a>
    </header>

    <form class="admin-toolbar" method="get" action="<?= url('admin/products.php') ?>">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search product name…" aria-label="Search products">
        <select name="category" aria-label="Filter by category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= $categoryFilter === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn admin-btn--ghost" type="submit">Filter</button>
        <?php if ($q !== '' || $categoryFilter): ?>
            <a class="admin-btn admin-btn--ghost" href="<?= url('admin/products.php') ?>">Clear</a>
        <?php endif; ?>
    </form>

    <div class="admin-table-wrap">
        <table class="admin-table admin-table--products">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Pack</th>
                    <th>MRP</th>
                    <th>Flags</th>
                    <th class="admin-table-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <div class="admin-product-cell">
                                <img src="<?= e(product_image_url($product)) ?>" alt="" width="52" height="40" loading="lazy">
                                <div>
                                    <strong><?= e($product['name']) ?></strong>
                                    <small><?= e($product['tamil_name'] ?? '') ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e($product['pack_size'] ?: '—') ?></td>
                        <td><?= e(money($product['price'])) ?></td>
                        <td>
                            <?php if ($product['is_featured']): ?><span class="admin-pill admin-pill--gold">Featured</span><?php endif; ?>
                            <span class="admin-pill <?= $product['is_active'] ? 'admin-pill--ok' : 'admin-pill--off' ?>">
                                <?= $product['is_active'] ? 'Active' : 'Hidden' ?>
                            </span>
                        </td>
                        <td class="admin-table-actions">
                            <a class="admin-icon-link" href="<?= url('admin/product-edit.php?id=' . (int) $product['id']) ?>" aria-label="Edit <?= e($product['name']) ?>" title="Edit">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16zM17 3l4 4-2 2-4-4z"/></svg>
                            </a>
                            <form method="post" action="<?= url('admin/product-delete.php') ?>" class="inline-form"
                                  data-confirm="Delete “<?= e($product['name']) ?>”? This cannot be undone.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                <button class="admin-icon-link admin-icon-link--danger" type="submit" aria-label="Delete <?= e($product['name']) ?>" title="Delete">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l-1 14H7zM9 4h6l1 2H8zM4 7h16v2H4z"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <tr><td colspan="6" class="admin-empty">No products match this filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager['pages'] > 1): ?>
        <nav class="admin-pagination" aria-label="Product pages">
            <?php if ($pager['page'] > 1): ?>
                <a href="<?= url('admin/products.php' . query_with(['page' => $pager['page'] - 1])) ?>">← Prev</a>
            <?php endif; ?>
            <span>Page <?= (int) $pager['page'] ?> of <?= (int) $pager['pages'] ?></span>
            <?php if ($pager['page'] < $pager['pages']): ?>
                <a href="<?= url('admin/products.php' . query_with(['page' => $pager['page'] + 1])) ?>">Next →</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
