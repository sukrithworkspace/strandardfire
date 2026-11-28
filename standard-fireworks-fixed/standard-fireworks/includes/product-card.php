<?php
/**
 * Product card partial.
 * Expects $product (row from product_select_sql()).
 */
if (!isset($product) || !is_array($product)) {
    return;
}

$cardUrl = url('product.php?slug=' . urlencode((string) $product['slug']));
$cardImg = product_image_url($product);
$isFeatured = !empty($product['is_featured']);
?>
<article class="product-card" data-reveal="scale" data-reveal-stagger>
    <div class="product-media">
        <img src="<?= e($cardImg) ?>"
             alt="<?= e($product['name']) ?> — Standard Fireworks"
             loading="lazy" width="600" height="450"
             data-fallback="<?= e(category_image_url(null)) ?>">
        <?php if ($isFeatured): ?>
            <span class="product-badge product-badge--gold">Featured</span>
        <?php endif; ?>
        <span class="product-badge"><?= e($product['category_name'] ?? 'Fireworks') ?></span>
        <button class="product-quick" type="button"
                data-quickview="<?= e($product['slug']) ?>"
                aria-label="Quick view <?= e($product['name']) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5 0 9 4.5 10 7-1 2.5-5 7-10 7S3 14.5 2 12c1-2.5 5-7 10-7zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z" fill="currentColor"/></svg>
            Quick view
        </button>
        <button class="product-add-quick" type="button"
                data-add-to-cart
                data-id="<?= (int) $product['id'] ?>"
                data-name="<?= e($product['name']) ?>"
                aria-label="Add <?= e($product['name']) ?> to cart">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l1.4 13H4.6zM9 7a3 3 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 11v5M9.5 13.5h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            Add
        </button>
    </div>
    <div class="product-body">
        <h3 class="product-title"><a href="<?= e($cardUrl) ?>"><?= e($product['name']) ?></a></h3>
        <?php if (!empty($product['tamil_name'])): ?>
            <p class="product-tamil" lang="ta"><?= e($product['tamil_name']) ?></p>
        <?php endif; ?>
        <p class="product-pack"><?= e($product['pack_size'] ?: 'Box') ?></p>
        <div class="product-foot">
            <span class="price"><?= e(money($product['price'])) ?> <small>MRP</small></span>
            <a class="product-details" href="<?= e($cardUrl) ?>">
                View Details
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</article>
