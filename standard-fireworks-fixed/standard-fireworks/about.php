<?php
/**
 * About Us.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'About Standard Fireworks — Light Up Your Happiness';
$page_description = 'Standard Fireworks is an ISO 9001 certified fireworks house in Andipalayam, Tiruppur, offering a complete 2026 catalogue of sparklers, fountains, rockets and aerial displays.';
$active = 'about';

try {
    $totalProducts = (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
    $categories = all_categories();
} catch (Throwable $e) {
    $totalProducts = 0;
    $categories = [];
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">About Us</span>
        </nav>
        <p class="eyebrow">Our Story</p>
        <h1>Light, crafted for<br><span class="text-gold">happy moments.</span></h1>
        <p>Standard Fireworks is a name families associate with colour, celebration and trust. Our 2026 collection brings the whole range into one clear, beautifully organised catalogue.</p>
    </div>
</section>

<section class="section">
    <div class="container about-split">
        <div class="about-visual" data-reveal="left">
            <div class="about-frame" aria-hidden="true"></div>
            <img src="<?= e(asset('images/about.svg')) ?>"
                 alt="Warm golden sparkler light at an evening celebration"
                 width="720" height="600">
            <div class="about-chip">
                <strong><?= $totalProducts ?: 187 ?>+</strong>
                <span>Catalogue items</span>
            </div>
        </div>
        <div class="about-copy" data-reveal="right">
            <p class="eyebrow">Who We Are</p>
            <h2 class="section-title">A complete fireworks house, <em>under one roof</em></h2>
            <p>
                From the first sparkler handed to a child to the final 250-shot display that lights up
                the whole street, a great celebration has a rhythm. Standard Fireworks exists to make
                that rhythm easy to plan.
            </p>
            <p>
                Our printed 2026 list has been organised into eight collections — with pack sizes, MRP
                and clear descriptions for every item — so families, event organisers and dealers can
                plan with confidence. Everything on this site is informational: you enquire, we advise,
                and the celebration stays personal.
            </p>
            <div class="about-points">
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3zm-1 13l5-5-1.4-1.4L11 12.2 8.4 9.6 7 11l4 4z"/></svg></span>
                    <div><strong>ISO 9001 certified</strong><span>Documented quality processes, batch after batch.</span></div>
                </div>
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13h-6v-7H9v7z"/></svg></span>
                    <div><strong>Local, family-run dealer</strong><span>S.S. Trading Company, Mangalam Road, Andipalayam.</span></div>
                </div>
                <div class="about-point">
                    <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/></svg></span>
                    <div><strong>Safety-led advice</strong><span>Every recommendation comes with clear usage guidance.</span></div>
                </div>
            </div>
            <a class="btn btn-gold" href="<?= url('shop.php') ?>">Explore the Catalogue</a>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <p class="eyebrow eyebrow--center">What We Stand For</p>
            <h2 class="section-title">Three things we <em>never compromise</em></h2>
            <p class="section-lead">A premium fireworks experience is built on quality, clarity and care.</p>
        </div>

        <div class="value-grid">
            <article class="value-card" data-reveal>
                <span class="value-num">01</span>
                <h3>Certified quality</h3>
                <p>An ISO 9001 certified operation with consistent checks on storage, handling and product condition before anything reaches a customer.</p>
            </article>
            <article class="value-card" data-reveal>
                <span class="value-num">02</span>
                <h3>Honest catalogue</h3>
                <p>Real item names, real pack sizes and the printed 2026 MRP. No inflated claims, no hidden extras and no online checkout.</p>
            </article>
            <article class="value-card" data-reveal>
                <span class="value-num">03</span>
                <h3>Safety first</h3>
                <p>Clear distances, simple rules and a safety guide written for families — because the best memory is a safe one.</p>
            </article>
        </div>

        <div class="stat-row" style="margin-top:44px;" data-reveal>
            <div class="hero-stat"><strong><?= $totalProducts ?: 187 ?></strong><span>Catalogue items</span></div>
            <div class="hero-stat"><strong><?= count($categories) ?: 8 ?></strong><span>Collections</span></div>
            <div class="hero-stat"><strong>2026</strong><span>Price list edition</span></div>
            <div class="hero-stat"><strong>ISO 9001</strong><span>Certified company</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-split">
            <div class="prose" data-reveal="left">
                <p class="eyebrow">Where To Find Us</p>
                <h2 class="section-title">Visit the <em>store</em></h2>
                <p>
                    Our catalogue is best experienced in person. Drop in to see the packs, ask questions
                    and plan your celebration with people who know the range inside out.
                </p>
                <ul>
                    <li><strong>Dealer:</strong> S.S. Trading Company</li>
                    <li><strong>Address:</strong> <?= e(setting('address', 'Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu')) ?></li>
                    <li><strong>Phone:</strong> <?= e(setting('phone', '+91 90000 00000')) ?></li>
                    <li><strong>Email:</strong> <?= e(setting('email', 'enquiries@standardfireworks.example')) ?></li>
                </ul>
                <a class="link-arrow" href="<?= url('contact.php') ?>">
                    Contact & directions
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <div class="form-card" data-reveal="right">
                <p class="eyebrow" style="margin-bottom:10px;">Quick Enquiry</p>
                <h2>Planning a celebration?</h2>
                <p>Send us a WhatsApp message with your occasion and budget. We'll reply with a suggested selection from the 2026 catalogue.</p>
                <div class="about-points" style="margin-top:20px;">
                    <div class="about-point">
                        <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.5-8.4C.8 9.6 2.6 6 6.2 6c2.2 0 3.6 1.2 4.6 2.6l1.2 1.6 1.2-1.6C14.2 7.2 15.6 6 17.8 6c3.6 0 5.4 3.6 3.7 6.6C20 16.6 12 21 12 21z"/></svg></span>
                        <div><strong>Weddings & receptions</strong><span>Elegant, low-noise and colour-focused options.</span></div>
                    </div>
                    <div class="about-point">
                        <span class="about-point-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l2.4 6.9H22l-6.2 4.5 2.4 7-6.2-4.5L5.8 20.4l2.4-7L2 8.9h7.6z"/></svg></span>
                        <div><strong>Diwali & temple festivals</strong><span>Traditional favourites and grand finales.</span></div>
                    </div>
                </div>
                <a class="btn btn-whatsapp btn-block" style="margin-top:12px;" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
