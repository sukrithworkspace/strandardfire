<?php
/**
 * Shop — full catalogue with search, category filters and sorting.
 */
require_once __DIR__ . '/includes/config.php';

$q        = trim((string) ($_GET['q'] ?? ''));
$catSlug  = trim((string) ($_GET['category'] ?? ''));
$sortKey  = (string) ($_GET['sort'] ?? 'featured');
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 12;

$sortOptions = [
    'featured'  => 'Featured first',
    'name-asc'  => 'Name: A to Z',
    'price-asc' => 'MRP: low to high',
    'price-desc'=> 'MRP: high to low',
    'newest'    => 'Newest additions',
];
if (!isset($sortOptions[$sortKey])) {
    $sortKey = 'featured';
}

$orderSql = [
    'featured'   => 'p.is_featured DESC, p.sort_order ASC, p.name ASC',
    'name-asc'   => 'p.name ASC',
    'price-asc'  => 'p.price ASC, p.name ASC',
    'price-desc' => 'p.price DESC, p.name ASC',
    'newest'     => 'p.id DESC',
][$sortKey];

try {
    $categories = all_categories();

    $where = ['p.is_active = 1'];
    $params = [];

    if ($q !== '') {
        $where[] = '(p.name LIKE ? OR p.tamil_name LIKE ? OR c.name LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($catSlug !== '') {
        $where[] = 'c.slug = ?';
        $params[] = $catSlug;
    }

    $whereSql = implode(' AND ', $where);

    $countStmt = db()->prepare(
        'SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE ' . $whereSql
    );
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $pager = paginate($page, $perPage, $total);

    $stmt = db()->prepare(
        product_select_sql() . ' WHERE ' . $whereSql .
        ' ORDER BY ' . $orderSql .
        ' LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
    );
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (Throwable $e) {
    $categories = [];
    $products = [];
    $total = 0;
    $pager = paginate(1, $perPage, 0);
}

$categoryNames = [];
foreach ($categories as $category) {
    $categoryNames[$category['slug']] = $category['name'];
}

$page_title = $q !== ''
    ? 'Search: ' . $q . ' — Standard Fireworks'
    : 'Shop the 2026 Fireworks Catalogue — Standard Fireworks';
$page_description = 'Browse all 187 fireworks in the Standard Fireworks 2026 catalogue. Search by name, filter by collection and view pack sizes and MRP.';
$active = 'shop';
$extra_js = ['shop.js'];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Shop</span>
        </nav>
        <p class="eyebrow">2026 Catalogue</p>
        <h1>Shop the <span class="text-gold">collection</span></h1>
        <p>Every item from our printed 2026 price list, organised into eight collections. Search, filter and open any product for pack size, MRP and a direct WhatsApp enquiry.</p>
    </div>
</section>

<section class="section" id="catalogue">
    <div class="container"
         id="shopApp"
         data-query="<?= e($q) ?>"
         data-category="<?= e($catSlug) ?>"
         data-sort="<?= e($sortKey) ?>"
         data-page="<?= (int) $pager['page'] ?>"
         data-pages="<?= (int) $pager['pages'] ?>"
         data-total="<?= (int) $total ?>">

        <form method="get" action="<?= url('shop.php') ?>" id="shopFilters">
            <div class="shop-toolbar">
                <div class="search-field">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M16.5 16.5L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input type="search" id="shopSearch" name="q" value="<?= e($q) ?>"
                           placeholder="Search sparklers, rockets, gift boxes…"
                           aria-label="Search the catalogue" autocomplete="off">
                    <button class="search-clear" type="button" id="searchClear" <?= $q === '' ? 'hidden' : '' ?> aria-label="Clear search">×</button>
                </div>

                <div class="select-wrap">
                    <select name="sort" id="sortSelect" aria-label="Sort products">
                        <?php foreach ($sortOptions as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= $sortKey === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <input type="hidden" name="category" id="categoryInput" value="<?= e($catSlug) ?>">
                <noscript><button class="btn btn-outline btn-sm" type="submit">Apply</button></noscript>
            </div>

            <div class="chip-row" role="group" aria-label="Filter by collection">
                <a class="chip <?= $catSlug === '' ? 'is-active' : '' ?>"
                   href="<?= url('shop.php' . query_with(['category' => '', 'page' => ''])) ?>"
                   data-filter-category=""
                   data-category-name=""
                   aria-current="<?= $catSlug === '' ? 'page' : 'false' ?>">All items</a>
                <?php foreach ($categories as $category): ?>
                    <a class="chip <?= $catSlug === $category['slug'] ? 'is-active' : '' ?>"
                       href="<?= url('shop.php' . query_with(['category' => $category['slug'], 'page' => ''])) ?>"
                       data-filter-category="<?= e($category['slug']) ?>"
                       data-category-name="<?= e($category['name']) ?>"
                       aria-current="<?= $catSlug === $category['slug'] ? 'page' : 'false' ?>">
                        <?= e($category['name']) ?> <small><?= (int) $category['product_count'] ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        </form>

        <h2 class="sr-only">Catalogue results</h2>

        <div class="results-bar" id="resultsBar">
            <p>
                Showing <strong><?= count($products) ?></strong> of <strong><?= $total ?></strong> items
                <?php if ($q !== ''): ?> for “<?= e($q) ?>”<?php endif; ?>
                <?php if ($catSlug !== '' && isset($categoryNames[$catSlug])): ?> in <?= e($categoryNames[$catSlug]) ?><?php endif; ?>
            </p>
            <p>All prices are indicative MRP from the 2026 list.</p>
        </div>

        <div class="product-grid" id="productGrid">
            <?php foreach ($products as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <div id="emptyState" hidden>
            <div class="empty-state">
                <h3>No fireworks match that search</h3>
                <p>Try a shorter word, pick another collection, or <a class="text-gold" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">ask us on WhatsApp</a> — we can help you find it.</p>
            </div>
        </div>

        <?php if ($pager['pages'] > 1): ?>
            <div class="results-bar" style="margin-top:26px;">
                <p>Page <strong><?= (int) $pager['page'] ?></strong> of <strong><?= (int) $pager['pages'] ?></strong></p>
                <button class="btn btn-outline" type="button" id="loadMore" <?= $pager['page'] >= $pager['pages'] ? 'hidden' : '' ?>>Load more items</button>
            </div>
        <?php endif; ?>

        <?php if (!$products && $total === 0): ?>
            <div class="empty-state">
                <h3>No fireworks match that search</h3>
                <p>Try a shorter word, pick another collection, or <a class="text-gold" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">ask us on WhatsApp</a>.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--tight" style="padding-bottom:0;">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div class="cta-band-inner">
                <div>
                    <p class="eyebrow">Need Help Choosing?</p>
                    <h2>We'll build the <span class="text-gold">perfect combo</span></h2>
                    <p>Tell us your budget, occasion and venue — we'll suggest the right mix from the catalogue.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
                    <a class="btn btn-outline btn-lg" href="<?= url('contact.php') ?>">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
