<?php
/**
 * Product detail page.
 */
require_once __DIR__ . '/includes/config.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = $slug !== '' ? find_product_by_slug($slug) : null;

if (!$product) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$related = related_products($product, 4);
$category = [
    'name' => $product['category_name'],
    'slug' => $product['category_slug'],
];
$summary = product_summary($product);
$waMessage = 'Hello Standard Fireworks! I would like to enquire about "' . $product['name'] . '" (' . $product['pack_size'] . ') from your 2026 catalogue.';

$page_title = $product['name'] . ' — Standard Fireworks';
$page_description = excerpt($summary, 155);
$page_canonical = 'product.php?slug=' . urlencode($product['slug']);
$active = 'shop';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <a href="<?= url('shop.php') ?>">Shop</a>
            <span class="sep">/</span>
            <a href="<?= url('category.php?slug=' . urlencode($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a>
            <span class="sep">/</span>
            <span aria-current="page"><?= e($product['name']) ?></span>
        </nav>
    </div>
</section>

<section class="section" style="padding-top:clamp(34px,5vw,54px);">
    <div class="container">
        <div class="product-layout">
            <div data-reveal="left">
                <div class="product-visual">
                    <img src="<?= e(product_image_url($product)) ?>"
                         alt="<?= e($product['name']) ?> — Standard Fireworks 2026 catalogue"
                         width="800" height="640">
                </div>
                <p class="product-visual-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3z"/></svg>
                    Catalogue representation. Actual pack design may differ.
                </p>
            </div>

            <div class="product-info" data-reveal="right">
                <p class="eyebrow"><a href="<?= url('category.php?slug=' . urlencode($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a></p>
                <h1><?= e($product['name']) ?></h1>
                <?php if (!empty($product['tamil_name'])): ?>
                    <p class="tamil" lang="ta"><?= e($product['tamil_name']) ?></p>
                <?php endif; ?>

                <div class="product-price-row">
                    <span class="price"><?= e(money($product['price'])) ?></span>
                    <span>Indicative MRP · 2026 list</span>
                </div>

                <p class="product-summary"><?= e($summary) ?></p>

                <div class="spec-grid">
                    <div class="spec"><span>Pack size</span><strong><?= e($product['pack_size'] ?: 'Box') ?></strong></div>
                    <div class="spec"><span>Collection</span><strong><?= e($product['category_name']) ?></strong></div>
                    <div class="spec"><span>Availability</span><strong>In catalogue</strong></div>
                </div>

                <form class="product-buy" method="post" action="<?= url('cart.php') ?>" data-cart-form>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="redirect" value="product.php?slug=<?= e(urlencode((string) $product['slug'])) ?>">
                    <div class="qty-stepper" data-qty>
                        <button type="button" data-qty-down aria-label="Decrease quantity">−</button>
                        <input type="number" name="qty" value="1" min="1" max="99" inputmode="numeric" aria-label="Quantity">
                        <button type="button" data-qty-up aria-label="Increase quantity">+</button>
                    </div>
                    <button class="btn btn-gold btn-lg" type="submit">Add to cart</button>
                    <button class="btn btn-outline btn-lg" type="submit" name="buy_now" value="1">Buy now</button>
                </form>

                <div class="product-cta">
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
                        Enquire on WhatsApp
                    </a>
                    <a class="btn btn-outline btn-lg" href="tel:<?= e(preg_replace('/\s+/', '', setting('phone', '+919000000000'))) ?>">Call Us</a>
                </div>

                <div class="product-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l10 18H2zm0 6l-5 9h10zm-1 2h2v4h-2zm0 5h2v2h-2z"/></svg>
                    <span>No online payment is collected. Your cart becomes a purchase request — we confirm stock, delivery and payment by phone or WhatsApp.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="about-split">
            <div class="prose" data-reveal="left">
                <p class="eyebrow">About This Item</p>
                <h2 class="section-title"><?= e($product['name']) ?></h2>
                <p><?= e($summary) ?></p>
                <p><?= e($product['category_name']) ?> sit at the heart of a well-paced celebration. Use them as directed on the pack and follow the safety guidance below.</p>
                <ul>
                    <li>Light outdoors only, on firm, level ground.</li>
                    <li>Keep spectators at a safe distance and never lean over a lit item.</li>
                    <li>Keep water or sand nearby for used fireworks.</li>
                </ul>
                <a class="link-arrow" href="<?= url('safety.php') ?>">
                    Read the full safety guide
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            <div class="form-card" data-reveal="right">
                <p class="eyebrow" style="margin-bottom:10px;">Enquire About This Item</p>
                <h2><?= e($product['name']) ?></h2>
                <p>Send us a WhatsApp message with this product name and we'll confirm pack sizes, availability and the best combination for your celebration.</p>
                <div class="spec-grid" style="grid-template-columns:1fr 1fr;">
                    <div class="spec"><span>MRP</span><strong><?= e(money($product['price'])) ?></strong></div>
                    <div class="spec"><span>Pack</span><strong><?= e($product['pack_size'] ?: 'Box') ?></strong></div>
                </div>
                <a class="btn btn-whatsapp btn-block" href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener">Message Us on WhatsApp</a>
                <p class="form-note" style="margin-top:12px;">Typical reply time: within business hours.</p>
            </div>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="section">
    <div class="container">
        <div class="section-head section-head--split" data-reveal>
            <div>
                <p class="eyebrow">You May Also Like</p>
                <h2 class="section-title">More from <em><?= e($product['category_name']) ?></em></h2>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('category.php?slug=' . urlencode($product['category_slug'])) ?>">View Collection</a>
        </div>
        <div class="product-grid">
            <?php foreach ($related as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'description' => $summary,
    'image' => product_image_url($product),
    'category' => $product['category_name'],
    'url' => url('product.php?slug=' . urlencode($product['slug'])),
    'brand' => ['@type' => 'Brand', 'name' => 'Standard Fireworks'],
    'offers' => [
        '@type' => 'Offer',
        'priceCurrency' => 'INR',
        'price' => (float) $product['price'],
        'availability' => 'https://schema.org/InStock',
        'url' => url('product.php?slug=' . urlencode($product['slug'])),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
