<?php
/**
 * Single category — product listing.
 */
require_once __DIR__ . '/includes/config.php';

$slug = trim((string) ($_GET['slug'] ?? ''));

$stmt = db()->prepare(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
     FROM categories c WHERE c.slug = ? AND c.is_active = 1 LIMIT 1'
);
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$countStmt = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id = ? AND is_active = 1');
$countStmt->execute([(int) $category['id']]);
$total = (int) $countStmt->fetchColumn();
$pager = paginate($page, $perPage, $total);

$productStmt = db()->prepare(
    product_select_sql() . ' WHERE p.category_id = ? AND p.is_active = 1
     ORDER BY p.is_featured DESC, p.sort_order ASC, p.name ASC
     LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
);
$productStmt->execute([(int) $category['id']]);
$products = $productStmt->fetchAll();

$page_title = $category['name'] . ' — Standard Fireworks 2026';
$page_description = excerpt($category['short_description'] ?: $category['long_description'], 155);
$page_canonical = 'category.php?slug=' . urlencode($category['slug']);
$active = 'categories';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <a href="<?= url('categories.php') ?>">Categories</a>
            <span class="sep">/</span>
            <span aria-current="page"><?= e($category['name']) ?></span>
        </nav>
        <p class="eyebrow">Collection · <?= (int) $category['product_count'] ?> items</p>
        <h1><?= e($category['name']) ?></h1>
        <p><?= e($category['short_description']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-split" style="align-items:flex-start;margin-bottom:48px;">
            <div class="about-visual" data-reveal="left">
                <div class="about-frame" aria-hidden="true"></div>
                <img src="<?= e(category_image_url($category['image'])) ?>"
                     alt="<?= e($category['name']) ?> — Standard Fireworks collection"
                     width="720" height="540">
            </div>
            <div class="about-copy" data-reveal="right">
                <p class="eyebrow">About This Collection</p>
                <h2 class="section-title"><?= e($category['name']) ?></h2>
                <p><?= e($category['long_description'] ?: $category['short_description']) ?></p>
                <div class="spec-grid" style="grid-template-columns:1fr 1fr;">
                    <div class="spec"><span>Items in collection</span><strong><?= (int) $category['product_count'] ?></strong></div>
                    <div class="spec"><span>Edition</span><strong>2026 Catalogue</strong></div>
                </div>
                <p class="product-visual-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3z"/></svg>
                    All items are informational catalogue entries. Enquire on WhatsApp for availability.
                </p>
            </div>
        </div>

        <div class="results-bar">
            <p>Showing <strong><?= count($products) ?></strong> of <strong><?= $total ?></strong> items</p>
            <p>Prices shown are indicative MRP.</p>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($pager['pages'] > 1): ?>
            <nav class="pagination" aria-label="Category pages">
                <?php if ($pager['page'] > 1): ?>
                    <a href="<?= url('category.php?slug=' . urlencode($category['slug']) . '&page=' . ($pager['page'] - 1)) ?>" aria-label="Previous page">←</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $pager['pages']; $i++): ?>
                    <?php if ($i === $pager['page']): ?>
                        <span class="is-current" aria-current="page"><?= $i ?></span>
                    <?php elseif ($i <= 2 || $i > $pager['pages'] - 2 || abs($i - $pager['page']) <= 1): ?>
                        <a href="<?= url('category.php?slug=' . urlencode($category['slug']) . '&page=' . $i) ?>"><?= $i ?></a>
                    <?php elseif ($i === 3): ?>
                        <span class="is-disabled">…</span>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pager['page'] < $pager['pages']): ?>
                    <a href="<?= url('category.php?slug=' . urlencode($category['slug']) . '&page=' . ($pager['page'] + 1)) ?>" aria-label="Next page">→</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>

<section class="section section--tight" style="padding-bottom:0;">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div class="cta-band-inner">
                <div>
                    <p class="eyebrow">Need a Recommendation?</p>
                    <h2>Ask about <span class="text-gold"><?= e($category['name']) ?></span></h2>
                    <p>Tell us the occasion and quantity — we'll help you choose the right pieces and pack sizes.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link('Hello Standard Fireworks! I would like to enquire about your ' . $category['name'] . ' collection.')) ?>" target="_blank" rel="noopener">WhatsApp Enquiry</a>
                    <a class="btn btn-outline btn-lg" href="<?= url('categories.php') ?>">All Categories</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
