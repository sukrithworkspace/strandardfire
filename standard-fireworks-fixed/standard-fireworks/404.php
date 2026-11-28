<?php
/**
 * 404 — page not found.
 */
require_once __DIR__ . '/includes/config.php';

http_response_code(404);
$page_title = 'Page Not Found — Standard Fireworks';
$page_description = 'The page you are looking for could not be found. Browse the Standard Fireworks 2026 catalogue instead.';
$active = '';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" style="min-height:52vh;display:grid;align-items:center;">
    <div class="container" style="text-align:center;">
        <p class="eyebrow" style="justify-content:center;">404</p>
        <h1>That spark <span class="text-gold">fizzled out</span></h1>
        <p style="margin-inline:auto;">The page you were looking for doesn't exist or has moved. Let's get you back to the celebration.</p>
        <div class="hero-actions" style="margin-top:26px;">
            <a class="btn btn-gold" href="<?= url('index.php') ?>">Back to Home</a>
            <a class="btn btn-outline" href="<?= url('shop.php') ?>">Browse Catalogue</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
