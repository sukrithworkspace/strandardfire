<?php
/**
 * Gallery — filterable artwork with lightbox.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Fireworks Gallery — Standard Fireworks';
$page_description = 'A visual gallery of fireworks colours, sparklers, fountains and aerial displays from the Standard Fireworks 2026 collection.';
$active = 'gallery';

try {
    $images = db()->query('SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
} catch (Throwable $e) {
    $images = [];
}

$tags = [];
foreach ($images as $image) {
    $tag = trim((string) ($image['tag'] ?? ''));
    if ($tag !== '' && !in_array($tag, $tags, true)) {
        $tags[] = $tag;
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Gallery</span>
        </nav>
        <p class="eyebrow">Visual Diary</p>
        <h1>The colours of a<br><span class="text-gold">Standard evening.</span></h1>
        <p>Sparks, showers and sky-filling bursts — a closer look at the effects that make a celebration unforgettable.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="chip-row" id="galleryFilters" role="group" aria-label="Filter gallery">
            <button class="chip is-active" type="button" data-gallery-filter="all">All images</button>
            <?php foreach ($tags as $tag): ?>
                <button class="chip" type="button" data-gallery-filter="<?= e($tag) ?>"><?= e($tag) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid" id="galleryGrid">
            <?php foreach ($images as $index => $image): ?>
                <?php
                $imgUrl = gallery_image_url($image);
                $classes = 'gallery-item';
                if ($index % 7 === 0) $classes .= ' gallery-item--wide';
                if ($index % 5 === 2) $classes .= ' gallery-item--tall';
                ?>
                <figure class="<?= $classes ?>"
                        data-gallery-tag="<?= e($image['tag'] ?? '') ?>"
                        data-lightbox="<?= e($imgUrl) ?>"
                        data-lightbox-caption="<?= e(($image['title'] ?? '') . ' · ' . ($image['tag'] ?? 'Standard Fireworks')) ?>"
                        tabindex="0" role="button"
                        aria-label="<?= e(trim(($image['tag'] ?? '') . ' ' . ($image['title'] ?? 'Gallery image'))) ?> — view larger">
                    <img src="<?= e($imgUrl) ?>" alt="<?= e($image['title'] ?? 'Standard Fireworks') ?>"
                         loading="lazy" width="800" height="600">
                    <figcaption>
                        <span><?= e($image['tag'] ?? 'Fireworks') ?></span>
                        <?= e($image['title'] ?? '') ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>

        <?php if (!$images): ?>
            <div class="empty-state">
                <h3>The gallery is being prepared</h3>
                <p>Images will appear here once they are added in the admin panel.</p>
            </div>
        <?php endif; ?>

        <script>
        (function () {
            var filters = document.querySelectorAll('[data-gallery-filter]');
            var items = document.querySelectorAll('[data-gallery-tag]');
            filters.forEach(function (button) {
                button.addEventListener('click', function () {
                    var tag = button.getAttribute('data-gallery-filter');
                    filters.forEach(function (b) { b.classList.toggle('is-active', b === button); });
                    items.forEach(function (item) {
                        var show = tag === 'all' || item.getAttribute('data-gallery-tag') === tag;
                        item.style.display = show ? '' : 'none';
                    });
                });
            });
        })();
        </script>
    </div>
</section>

<section class="section section--tight" style="padding-bottom:0;">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div class="cta-band-inner">
                <div>
                    <p class="eyebrow">Make It Yours</p>
                    <h2>Bring these colours to <span class="text-gold">your celebration</span></h2>
                    <p>Browse the catalogue and tell us which effects you love — we'll help you build the sequence.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-gold btn-lg" href="<?= url('shop.php') ?>">Shop Catalogue</a>
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
