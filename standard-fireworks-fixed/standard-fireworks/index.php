<?php
/**
 * Standard Fireworks — home page
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Standard Fireworks — Light Up Your Happiness';
$page_description = 'Explore the complete Standard Fireworks 2026 catalogue: sparklers, flower pots, ground chakkars, fountains, rockets, aerial shots, gift boxes and fancy novelties. ISO 9001 certified.';
$page_canonical = 'index.php';
$active = 'home';
$body_class = 'page-home';
$show_splash = true;

try {
    $totalProducts = (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
    $categories = all_categories();
    $featured = db()->query(
        product_select_sql() . ' WHERE p.is_active = 1 AND p.is_featured = 1
         ORDER BY p.sort_order ASC LIMIT 8'
    )->fetchAll();
    $galleryPreview = db()->query(
        'SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6'
    )->fetchAll();
} catch (Throwable $e) {
    $totalProducts = 0;
    $categories = [];
    $featured = [];
    $galleryPreview = [];
}

$totalProducts = $totalProducts > 0 ? $totalProducts : 187;
$categoryCount = count($categories) > 0 ? count($categories) : 8;
$featured = $featured ?: [];

// Editable in Admin → Site Settings → Homepage hero.
$heroEyebrow  = setting('hero_eyebrow', 'ISO 9001 Certified Fireworks');
$heroTitle    = setting('hero_title', 'Celebrate Every Moment');
$heroSubtitle = setting('hero_subtitle', 'Discover the World of Colours and Happiness');
$heroParts    = preg_split('/\s+/', trim($heroTitle), 2) ?: [$heroTitle];
$heroLead     = $heroParts[0] ?? $heroTitle;
$heroAccent   = $heroParts[1] ?? '';

require __DIR__ . '/includes/header.php';
?>

<!-- ================================ HERO ================================ -->
<section class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <canvas id="heroSparks" aria-hidden="true"></canvas>

    <div class="container hero-inner">
        <span class="hero-badge">
            <span class="badge-star" aria-hidden="true">✦</span>
            <?= e($heroEyebrow) ?>
            <?php if (stripos($heroEyebrow, '2026') === false): ?><span class="badge-new">2026 Collection</span><?php endif; ?>
        </span>

        <h1 class="hero-title">
            <?= e($heroLead) ?>
            <?php if ($heroAccent !== ''): ?><span class="gold-line"><?= e($heroAccent) ?></span><?php endif; ?>
        </h1>

        <p class="hero-sub">
            <?= e($heroSubtitle) ?> — a carefully curated catalogue of
            <strong><?= (int) $totalProducts ?></strong> fireworks for Diwali, weddings, temple festivals
            and every family celebration.
        </p>

        <div class="hero-actions">
            <a class="btn btn-gold btn-lg" href="<?= url('shop.php') ?>">
                Explore Collection
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a class="btn btn-outline btn-lg" href="<?= url('categories.php') ?>">Browse Categories</a>
        </div>

        <p class="hero-note">Add to cart · Confirm on WhatsApp · No online payment</p>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?= (int) $totalProducts ?></strong>
                <span>Catalogue items</span>
            </div>
            <div class="hero-stat">
                <strong><?= (int) $categoryCount ?></strong>
                <span>Collections</span>
            </div>
            <div class="hero-stat">
                <strong>ISO 9001</strong>
                <span>Certified quality</span>
            </div>
            <div class="hero-stat">
                <strong>2026</strong>
                <span>Price list edition</span>
            </div>
        </div>
    </div>

    <div class="hero-scroll" aria-hidden="true">Scroll<span></span></div>
</section>

<!-- ============================ TRUST STRIP ============================ -->
<div class="trust-strip">
    <div class="container trust-grid">
        <div class="trust-item">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3zm-1 13l5-5-1.4-1.4L11 12.2 8.4 9.6 7 11l4 4z"/></svg>
            <div><strong>ISO 9001 Certified</strong><span>Quality-assured manufacturing</span></div>
        </div>
        <div class="trust-item">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l2.4 6.9H22l-6.2 4.5 2.4 7-6.2-4.5L5.8 20.4l2.4-7L2 8.9h7.6z"/></svg>
            <div><strong>2026 Full Catalogue</strong><span>Every printed item included</span></div>
        </div>
        <div class="trust-item">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 15h-2v-6h2zm0-8h-2V7h2z"/></svg>
            <div><strong>Safety First</strong><span>Guidance with every purchase</span></div>
        </div>
        <div class="trust-item">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm4.5 12.1c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
            <div><strong>WhatsApp Enquiry</strong><span>Quick answers, personal service</span></div>
        </div>
    </div>
</div>

<!-- ========================= POPULAR CATEGORIES ========================= -->
<section class="section" id="categories">
    <div class="container">
        <div class="section-head section-head--split" data-reveal>
            <div>
                <p class="eyebrow">Our Collection</p>
                <h2 class="section-title">A <em>spark</em> for every celebration</h2>
                <p class="section-lead">Eight thoughtfully grouped collections — from the first sparkler of the evening to the grand aerial finale.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('categories.php') ?>">All Categories</a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <?php include __DIR__ . '/includes/category-card.php'; ?>
            <?php endforeach; ?>
            <?php if (!$categories): ?>
                <p class="empty-state">Categories will appear once the database has been imported.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ========================== FEATURED ITEMS =========================== -->
<section class="section section--alt" id="featured">
    <div class="container">
        <div class="section-head section-head--split" data-reveal>
            <div>
                <p class="eyebrow">Featured Catalogue</p>
                <h2 class="section-title">The <em>highlights</em> of 2026</h2>
                <p class="section-lead">A hand-picked selection of the most loved items in this year's Standard Fireworks list.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('shop.php') ?>">Shop All Items</a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
            <?php if (!$featured): ?>
                <p class="empty-state">Featured products appear after the database is imported.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- =============================== ABOUT =============================== -->
<section class="section" id="about">
    <div class="container about-split">
        <div class="about-visual" data-reveal="left">
            <div class="about-frame" aria-hidden="true"></div>
            <img src="<?= e(asset('images/about.svg')) ?>"
                 alt="A golden sparkler lighting up the evening at a family celebration"
                 loading="lazy" width="720" height="600">
            <div class="about-chip">
                <strong>100%</strong>
                <span>Quality checked</span>
            </div>
        </div>

        <div class="about-copy" data-reveal="right">
            <p class="eyebrow">About Standard Fireworks</p>
            <h2 class="section-title">Tradition, crafted into <em>light</em></h2>
            <p>
                Standard Fireworks is an ISO 9001 certified fireworks house with a simple belief — every
                celebration deserves a moment that makes people look up and smile. Our 2026 collection
                brings together time-tested favourites and modern multi-shot displays, all in one place.
            </p>

            <div class="about-points">
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3zm-1 13l5-5-1.4-1.4L11 12.2 8.4 9.6 7 11l4 4z"/></svg></span>
                    <div><strong>Certified quality</strong><span>ISO 9001 processes and careful quality checks on every batch.</span></div>
                </div>
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l2.4 6.9H22l-6.2 4.5 2.4 7-6.2-4.5L5.8 20.4l2.4-7L2 8.9h7.6z"/></svg></span>
                    <div><strong>A complete catalogue</strong><span>187 items across eight collections, from sparklers to 250-shot displays.</span></div>
                </div>
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.5-8.4C.8 9.6 2.6 6 6.2 6c2.2 0 3.6 1.2 4.6 2.6l1.2 1.6 1.2-1.6C14.2 7.2 15.6 6 17.8 6c3.6 0 5.4 3.6 3.7 6.6C20 16.6 12 21 12 21z"/></svg></span>
                    <div><strong>Family celebration first</strong><span>Clear safety guidance and honest advice for every age group.</span></div>
                </div>
            </div>

            <a class="link-arrow" href="<?= url('about.php') ?>">
                More about us
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- ============================ GALLERY PREVIEW ======================== -->
<section class="section section--alt" id="gallery-preview">
    <div class="container">
        <div class="section-head section-head--split" data-reveal>
            <div>
                <p class="eyebrow">Gallery</p>
                <h2 class="section-title">Moments that <em>glow</em></h2>
                <p class="section-lead">A glimpse of the colour, sparkle and joy that our fireworks bring to an evening.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('gallery.php') ?>">Open Gallery</a>
        </div>

        <div class="gallery-grid">
            <?php foreach ($galleryPreview as $index => $image): ?>
                <?php
                $imgUrl = gallery_image_url($image);
                $classes = 'gallery-item';
                if ($index === 0) $classes .= ' gallery-item--wide gallery-item--tall';
                if ($index === 4) $classes .= ' gallery-item--wide';
                ?>
                <figure class="<?= $classes ?>"
                        data-lightbox="<?= e($imgUrl) ?>"
                        data-lightbox-caption="<?= e($image['title'] ?? 'Standard Fireworks') ?>"
                        tabindex="0" role="button"
                        aria-label="<?= e(trim(($image['tag'] ?? '') . ' ' . ($image['title'] ?? 'Gallery image'))) ?> — view larger">
                    <img src="<?= e($imgUrl) ?>" alt="<?= e($image['title'] ?? 'Fireworks gallery image') ?>"
                         loading="lazy" width="700" height="700">
                    <figcaption><span><?= e($image['tag'] ?? 'Fireworks') ?></span> <?= e($image['title'] ?? '') ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =============================== SAFETY ============================== -->
<section class="section safety-band" id="safety">
    <div class="container">
        <div class="section-head section-head--split" data-reveal>
            <div>
                <p class="eyebrow">Celebrate Responsibly</p>
                <h2 class="section-title">Safety comes <em>first</em></h2>
                <p class="section-lead">A beautiful evening starts with simple precautions. Read these before you light up.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('safety.php') ?>">Full Safety Guide</a>
        </div>

        <div class="safety-grid">
            <article class="safety-card" data-reveal>
                <span class="safety-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M5 8h14M7 21h10"/></svg></span>
                <h3>Open outdoor space</h3>
                <p>Always light fireworks outside, on level ground, well away from buildings, vehicles and dry grass.</p>
            </article>
            <article class="safety-card" data-reveal>
                <span class="safety-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><circle cx="12" cy="16" r=".8" fill="currentColor" stroke="none"/></svg></span>
                <h3>One at a time</h3>
                <p>Light a single item at a time, then step back. Never return to a firework that has not gone off.</p>
            </article>
            <article class="safety-card" data-reveal>
                <span class="safety-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M13 5l3 3"/></svg></span>
                <h3>Keep a safe distance</h3>
                <p>Follow the distances on our safety page — sparklers at arm's length, aerial items 15–25 m away.</p>
            </article>
            <article class="safety-card" data-reveal>
                <span class="safety-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c3 4 6 6.5 6 10a6 6 0 1 1-12 0c0-3.5 3-6 6-10z"/></svg></span>
                <h3>Water nearby</h3>
                <p>Keep a bucket of water or a hose ready, and soak used fireworks before disposing of them.</p>
            </article>
        </div>
    </div>
</section>

<!-- ============================ CONTACT / CTA ========================== -->
<section class="section" id="contact">
    <div class="container">
        <div class="cta-band" data-reveal="scale">
            <div class="cta-band-inner">
                <div>
                    <p class="eyebrow">Let's Plan Your Celebration</p>
                    <h2>Ready to light up your <span class="text-gold">happiness?</span></h2>
                    <p>Tell us the occasion, the venue and the mood — we will help you put together the perfect selection from the 2026 catalogue.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
                        WhatsApp Enquiry
                    </a>
                    <a class="btn btn-outline btn-lg" href="<?= url('contact.php') ?>">Contact Us</a>
                </div>
            </div>

            <div class="hero-stats" style="max-width:none;margin-top:38px;">
                <div class="hero-stat" style="text-align:left;">
                    <strong style="font-size:1rem;font-family:var(--font-body);">Visit</strong>
                    <span style="letter-spacing:0;"><?= e(setting('address', 'S.S. Trading Company, Mangalam Road, Andipalayam')) ?></span>
                </div>
                <div class="hero-stat" style="text-align:left;">
                    <strong style="font-size:1rem;font-family:var(--font-body);">Call</strong>
                    <span style="letter-spacing:0;"><?= e(setting('phone', '+91 90000 00000')) ?></span>
                </div>
                <div class="hero-stat" style="text-align:left;">
                    <strong style="font-size:1rem;font-family:var(--font-body);">Hours</strong>
                    <span style="letter-spacing:0;"><?= e(setting('hours_short', 'Mon–Sat · 9:30 AM – 8:30 PM')) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => url('index.php') . '#organization',
            'name' => 'Standard Fireworks',
            'slogan' => setting('site_tagline', APP_TAGLINE),
            'url' => url('index.php'),
            'email' => setting('email', ''),
            'telephone' => setting('phone', ''),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Mangalam Road, Andipalayam',
                'addressLocality' => 'Tiruppur',
                'addressRegion' => 'Tamil Nadu',
                'addressCountry' => 'IN',
            ],
        ],
        [
            '@type' => 'WebSite',
            'url' => url('index.php'),
            'name' => 'Standard Fireworks',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('shop.php') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
