<?php
/**
 * Category card partial.
 * Expects $category (row from all_categories()).
 */
if (!isset($category) || !is_array($category)) {
    return;
}
$categoryUrl = url('category.php?slug=' . urlencode((string) $category['slug']));
$count = (int) ($category['product_count'] ?? 0);
?>
<a class="category-card" href="<?= e($categoryUrl) ?>" data-reveal="scale" data-reveal-stagger>
    <div class="category-media">
        <img src="<?= e(category_image_url($category['image'] ?? '')) ?>"
             alt="<?= e($category['name']) ?> fireworks collection"
             loading="lazy" width="640" height="480"
             data-fallback="<?= e(category_image_url(null)) ?>">
        <span class="category-count"><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
    </div>
    <div class="category-body">
        <h3><?= e($category['name']) ?></h3>
        <p><?= e(excerpt($category['short_description'] ?? '', 92)) ?></p>
        <span class="category-link">
            View Details
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
    </div>
</a>
