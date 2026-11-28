<?php
/**
 * Shared storefront header.
 *
 * Variables a page may set before including this file:
 *   $page_title, $page_description, $page_canonical, $active, $body_class, $extra_css
 */

if (!defined('APP_PATH')) {
    require_once __DIR__ . '/config.php';
}

$siteName     = setting('site_title', 'Standard Fireworks');
$tagline      = setting('site_tagline', APP_TAGLINE);
$phone        = setting('phone', '+91 90000 00000');
$email        = setting('email', 'enquiries@standardfireworks.example');
$address      = setting('address', 'S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu');
$page_title   = $page_title ?? ($siteName . ' — ' . $tagline);
$page_title   = str_contains($page_title, $siteName) ? $page_title : $page_title . ' | ' . $siteName;
$page_description = $page_description ?? 'Standard Fireworks — an ISO 9001 certified fireworks catalogue. Explore sparklers, flower pots, chakkars, fountains, rockets, aerial shots and gift boxes for every celebration.';
$canonical    = isset($page_canonical) ? url($page_canonical) : url(current_page());
$active       = $active ?? '';
$body_class   = $body_class ?? '';
$extra_css    = $extra_css ?? [];
$show_splash  = $show_splash ?? false;
$nav_categories = [];

try {
    $nav_categories = db()->query(
        'SELECT name, slug FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC'
    )->fetchAll();
} catch (Throwable $e) {
    $nav_categories = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <?php if (!empty($page_robots)): ?>
        <meta name="robots" content="<?= e($page_robots) ?>">
    <?php endif; ?>
    <meta name="theme-color" content="#080F25">
    <link rel="canonical" href="<?= e($canonical) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <?php if (is_file(APP_PATH . '/assets/images/og-cover.png')): ?>
        <meta property="og:image" content="<?= e(asset('images/og-cover.png')) ?>">
        <meta name="twitter:card" content="summary_large_image">
    <?php endif; ?>

    <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/favicon.svg')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('images/favicon.svg')) ?>">

    <script>
        try {
            if (sessionStorage.getItem('sf_splash_seen')) {
                document.documentElement.classList.add('no-splash');
            }
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php foreach ($extra_css as $css): ?>
        <link rel="stylesheet" href="<?= e(asset('css/' . $css)) ?>">
    <?php endforeach; ?>

    <script>
        window.SF = {
            base: <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>,
            whatsapp: <?= json_encode(whatsapp_number()) ?>,
            whatsappMessage: <?= json_encode(setting('whatsapp_message', 'Hello Standard Fireworks! I would like to enquire about your 2026 collection.')) ?>,
            csrf: <?= json_encode(csrf_token()) ?>,
            cartApi: <?= json_encode(url('api/cart.php'), JSON_UNESCAPED_SLASHES) ?>,
            assistantApi: <?= json_encode(url('api/assistant.php'), JSON_UNESCAPED_SLASHES) ?>,
            checkoutUrl: <?= json_encode(url('checkout.php'), JSON_UNESCAPED_SLASHES) ?>
        };
    </script>
</head>
<body class="<?= e($body_class) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<?php if ($show_splash): ?>
<div class="splash" id="splash">
    <div class="splash-inner">
        <div class="splash-burst" aria-hidden="true">
            <?php for ($i = 0; $i < 14; $i++): ?>
                <span style="--i:<?= $i ?>"></span>
            <?php endfor; ?>
            <svg viewBox="0 0 48 48" aria-hidden="true"><path fill="url(#splashGrad)" d="M24 2l3.2 13.4L38 6l-9.4 12.4L42 24l-13.4 5.6L38 42l-10.8-9.4L24 46l-3.2-13.4L10 42l9.4-12.4L6 24l13.4-5.6L10 6l10.8 9.4z"/><defs><linearGradient id="splashGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFF3B0"/><stop offset=".5" stop-color="#FFD700"/><stop offset="1" stop-color="#FF8C00"/></linearGradient></defs><circle cx="24" cy="24" r="5" fill="#FFF6CC"/></svg>
        </div>
        <p class="splash-kicker">2026 Collection</p>
        <p class="splash-title">STANDARD <em>FIREWORKS</em></p>
        <p class="splash-sub">Celebrate Every Moment</p>
        <button class="splash-skip" type="button" id="splashSkip">Enter the celebration</button>
    </div>
</div>
<?php endif; ?>

<div class="topbar">
    <div class="container topbar-inner">
        <p class="topbar-note"><span class="dot"></span> ISO 9001 Certified Fireworks · 2026 Collection</p>
        <div class="topbar-links">
            <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1z"/></svg>
                <span class="topbar-phone"><?= e($phone) ?></span>
            </a>
            <span class="topbar-divider" aria-hidden="true"></span>
            <span class="topbar-location">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                Andipalayam, Tiruppur
            </span>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="<?= url('index.php') ?>" aria-label="Standard Fireworks home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48"><defs><linearGradient id="brandSpark" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFD700"/><stop offset=".55" stop-color="#FFB300"/><stop offset="1" stop-color="#FF8C00"/></linearGradient></defs><path fill="url(#brandSpark)" d="M24 2l3.2 13.4L38 6l-9.4 12.4L42 24l-13.4 5.6L38 42l-10.8-9.4L24 46l-3.2-13.4L10 42l9.4-12.4L6 24l13.4-5.6L10 6l10.8 9.4z"/><circle cx="24" cy="24" r="5" fill="#FFF6CC"/></svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">STANDARD</span>
                <span class="brand-sub">Fireworks</span>
            </span>
        </a>

        <nav class="main-nav" aria-label="Primary navigation">
            <a class="nav-link<?= nav_active('index.php') ?>" href="<?= url('index.php') ?>">Home</a>
            <a class="nav-link<?= nav_active('about.php') ?>" href="<?= url('about.php') ?>">About</a>
            <div class="nav-dropdown">
                <a class="nav-link<?= nav_active('shop.php', 'categories.php', 'category.php', 'product.php') ?>" href="<?= url('shop.php') ?>">
                    Shop
                    <svg class="chevron" aria-hidden="true" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </a>
                <div class="dropdown-panel">
                    <p class="dropdown-label">Shop by category</p>
                    <div class="dropdown-grid">
                        <?php foreach ($nav_categories as $cat): ?>
                            <a href="<?= url('category.php?slug=' . urlencode($cat['slug'])) ?>">
                                <span><?= e($cat['name']) ?></span>
                                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <a class="dropdown-all" href="<?= url('shop.php') ?>">View the full 2026 catalogue</a>
                </div>
            </div>
            <a class="nav-link<?= nav_active('categories.php', 'category.php') ?>" href="<?= url('categories.php') ?>">Categories</a>
            <a class="nav-link<?= nav_active('gallery.php') ?>" href="<?= url('gallery.php') ?>">Gallery</a>
            <a class="nav-link<?= nav_active('safety.php') ?>" href="<?= url('safety.php') ?>">Safety</a>
            <a class="nav-link<?= nav_active('contact.php') ?>" href="<?= url('contact.php') ?>">Contact</a>
        </nav>

        <div class="header-actions">
            <a class="icon-btn" href="<?= url('shop.php') ?>#catalogue" aria-label="Search the catalogue">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M16.5 16.5L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </a>
            <a class="cart-link<?= cart_count() ? ' has-items' : '' ?>" href="<?= url('cart.php') ?>" aria-label="Shopping cart">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l1.4 13H4.6zM9 7a3 3 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="cart-count" data-cart-count <?= cart_count() ? '' : 'hidden' ?>><?= cart_count() ?></span>
            </a>
            <a class="btn btn-whatsapp btn-sm header-cta" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="Enquire on WhatsApp">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
                <span>WhatsApp</span>
            </a>
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

</header>

<div class="mobile-nav" id="mobileNav" hidden>
    <div class="mobile-nav-head">
        <span class="mobile-nav-brand">STANDARD <em>FIREWORKS</em></span>
        <button class="mobile-nav-close" type="button" id="mobileNavClose" aria-label="Close menu">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
    </div>
    <nav aria-label="Mobile navigation">
        <a class="<?= trim(nav_active('index.php')) ?>" href="<?= url('index.php') ?>">Home</a>
        <a class="<?= trim(nav_active('about.php')) ?>" href="<?= url('about.php') ?>">About Us</a>
        <a class="<?= trim(nav_active('shop.php')) ?>" href="<?= url('shop.php') ?>">Shop</a>
        <a class="<?= trim(nav_active('categories.php', 'category.php')) ?>" href="<?= url('categories.php') ?>">Categories</a>
        <a class="<?= trim(nav_active('gallery.php')) ?>" href="<?= url('gallery.php') ?>">Gallery</a>
        <a class="<?= trim(nav_active('safety.php')) ?>" href="<?= url('safety.php') ?>">Safety</a>
        <a class="<?= trim(nav_active('contact.php')) ?>" href="<?= url('contact.php') ?>">Contact</a>
    </nav>
    <p class="mobile-nav-label">Collections</p>
    <div class="mobile-nav-categories">
        <?php foreach ($nav_categories as $cat): ?>
            <a href="<?= url('category.php?slug=' . urlencode($cat['slug'])) ?>"><?= e($cat['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <div class="mobile-nav-actions">
        <a class="btn btn-gold btn-block" href="<?= url('shop.php') ?>">Explore Catalogue</a>
        <a class="btn btn-outline btn-block" href="<?= url('cart.php') ?>">View Cart (<span data-cart-count><?= cart_count() ?></span>)</a>
        <a class="btn btn-outline btn-block" href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>">Call <?= e($phone) ?></a>
    </div>
</div>

<main id="main">
