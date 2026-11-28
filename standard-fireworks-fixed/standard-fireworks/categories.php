<?php
/**
 * Categories overview.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Fireworks Categories — Standard Fireworks';
$page_description = 'Explore the eight Standard Fireworks collections: sparklers, flower pots, ground chakkars, fountains, rockets, aerial shots, gift boxes and fancy novelties.';
$active = 'categories';

try {
    $categories = all_categories();
    $totalProducts = (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
} catch (Throwable $e) {
    $categories = [];
    $totalProducts = 0;
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Categories</span>
        </nav>
        <p class="eyebrow">Explore the Range</p>
        <h1>Eight collections.<br><span class="text-gold">One celebration.</span></h1>
        <p>From the quiet first sparkler to a 250-shot finale, every part of the evening has its own collection in the Standard 2026 catalogue.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="sr-only">All collections</h2>
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <?php include __DIR__ . '/includes/category-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if (!$categories): ?>
            <p class="empty-state">Categories will appear after importing <code>database/standard_fireworks.sql</code>.</p>
        <?php endif; ?>

        <div class="stat-row" style="margin-top:48px;" data-reveal>
            <div class="hero-stat">
                <strong><?= (int) $totalProducts ?></strong>
                <span>Catalogue items</span>
            </div>
            <div class="hero-stat">
                <strong><?= count($categories) ?></strong>
                <span>Collections</span>
            </div>
            <div class="hero-stat">
                <strong>2026</strong>
                <span>Price list edition</span>
            </div>
            <div class="hero-stat">
                <strong>ISO 9001</strong>
                <span>Certified quality</span>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div class="cta-band-inner">
                <div>
                    <p class="eyebrow">Not Sure Where to Start?</p>
                    <h2>Browse the <span class="text-gold">full catalogue</span></h2>
                    <p>Search all 187 items at once, or ask us for a recommendation built around your occasion.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-gold btn-lg" href="<?= url('shop.php') ?>">Shop All Items</a>
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
