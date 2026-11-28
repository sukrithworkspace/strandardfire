<?php
/**
 * Safety information.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Fireworks Safety Information — Standard Fireworks';
$page_description = 'Essential fireworks safety guidance: safe distances, lighting rules, storage, disposal and what to do if something goes wrong.';
$active = 'safety';

$faqs = [
    [
        'q' => 'At what distance should I stand from fireworks?',
        'a' => 'Sparklers should be held at arm\'s length by an adult, with children supervised at all times. Flower pots, chakkars and fountains need a 3–5 metre clear zone. Rockets and aerial multi-shots should be watched from 15–25 metres away, depending on the size of the item.',
    ],
    [
        'q' => 'A firework did not go off. What should I do?',
        'a' => 'Never re-light it. Wait at least 20 minutes, then soak it thoroughly with water from a distance and dispose of it in a metal bin. Keep everyone away from the area until then.',
    ],
    [
        'q' => 'Can children handle sparklers?',
        'a' => 'Only with close adult supervision, outdoors, wearing closed footwear, with a bucket of water nearby. Very young children should not hold sparklers at all — offer them a glow stick instead.',
    ],
    [
        'q' => 'How should fireworks be stored before the celebration?',
        'a' => 'Keep them in their original packaging, in a cool, dry place away from heat, flames and direct sunlight. Never store them near cooking areas, vehicles or where children can reach them. Buy only what you need for the evening.',
    ],
    [
        'q' => 'What should I wear while lighting fireworks?',
        'a' => 'Close-fitting cotton clothing, closed shoes and no loose scarves or dangling fabric. Tie back long hair, and never wear synthetic clothing that can melt near sparks.',
    ],
    [
        'q' => 'What if someone gets a burn?',
        'a' => 'Cool the burn under cool running water for at least 20 minutes, remove tight items before swelling starts, and cover with cling film or a clean non-fluffy dressing. Seek medical help for anything larger than a small burn or any burn on the face, hands or joints.',
    ],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Safety</span>
        </nav>
        <p class="eyebrow">Celebrate Responsibly</p>
        <h1>Safety is the<br><span class="text-gold">first spark.</span></h1>
        <p>Fireworks are meant to be enjoyed safely. Read this page before your celebration and keep it handy on the day.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="alert-box" data-reveal>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l10 18H2zm0 6l-5 9h10zm-1 2h2v4h-2zm0 5h2v2h-2z"/></svg>
            <div>
                <strong>Follow local rules and the pack instructions</strong>
                <p>Fireworks regulations vary by state and municipality. Only buy from licensed sellers, respect local timings and noise limits, and always read the instructions on each item before lighting it.</p>
            </div>
        </div>

        <div class="do-dont-grid" style="margin-top:36px;">
            <article class="form-card" data-reveal="left">
                <p class="eyebrow" style="margin-bottom:12px;">Please Do</p>
                <h2>Do</h2>
                <ul class="check-list check-list--do">
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Light fireworks outdoors, on flat ground, in an open area.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Use a long taper or sparkler to light items — never a match held close.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Keep children and pets at a safe distance, supervised by an adult.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Place aerial items on a stable base, angled away from people and buildings.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Keep a bucket of water, sand or a hose within reach.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2l-3.5-3.5-1.4 1.4L9 19 20 8l-1.4-1.4z"/></svg><span>Soak spent fireworks before disposing of them.</span></li>
                </ul>
            </article>

            <article class="form-card" data-reveal="right">
                <p class="eyebrow" style="margin-bottom:12px;">Please Don't</p>
                <h2>Don't</h2>
                <ul class="check-list check-list--dont">
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Never re-light a firework that has failed to go off.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Don't hold fireworks in your hand or put them in glass, metal or plastic containers.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Don't light fireworks near dry grass, vehicles, thatched roofs or power lines.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Don't carry fireworks in a pocket or throw them at people or animals.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Don't light fireworks after drinking alcohol.</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.3 5.7L12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/></svg><span>Don't let children light aerial fireworks or handle lighters.</span></li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="eyebrow">Recommended Distances</p>
            <h2 class="section-title">Give every item its <em>safe space</em></h2>
            <p class="section-lead">These are general guidelines. Always follow the distance printed on the pack, and increase it when there is wind.</p>
        </div>

        <div class="table-wrap" data-reveal>
            <table class="data-table">
                <thead>
                    <tr><th>Item type</th><th>Minimum viewing distance</th><th>Notes</th></tr>
                </thead>
                <tbody>
                    <tr><td>Sparklers &amp; electric tubes</td><td>Arm's length</td><td>Adult supervision; bucket of water nearby</td></tr>
                    <tr><td>Ground chakkars</td><td>3 metres</td><td>Flat, non-slip surface</td></tr>
                    <tr><td>Flower pots &amp; fountains</td><td>3–5 metres</td><td>Keep upwind if possible</td></tr>
                    <tr><td>One-sound crackers &amp; novelties</td><td>5 metres</td><td>Away from vehicles and animals</td></tr>
                    <tr><td>Rockets</td><td>15 metres</td><td>Launch from a stable tube, away from trees</td></tr>
                    <tr><td>Aerial shots (12–60 shots)</td><td>15–20 metres</td><td>Secure the box; never lean over it</td></tr>
                    <tr><td>Large aerial displays (100–250 shots)</td><td>25 metres</td><td>Open ground, ideally by a professional</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container about-split" style="align-items:flex-start;">
        <div class="prose" data-reveal="left">
            <p class="eyebrow">Before &amp; After</p>
            <h2 class="section-title">Storage, wind and <em>disposal</em></h2>
            <h3>Store them safely</h3>
            <p>Keep fireworks in their original packaging in a cool, dry place. Avoid sheds that get hot in the sun, kitchens, garages with fuel, and anywhere children or pets can reach.</p>
            <h3>Watch the wind</h3>
            <p>Light fireworks so that sparks and smoke travel away from spectators and buildings. If the wind picks up strongly, pause and wait — a safe evening is worth the delay.</p>
            <h3>Dispose responsibly</h3>
            <p>Soak spent items in water for several hours, then place them in a sealed metal bin or bag. Never put fireworks into household waste while they are still warm.</p>
            <ul>
                <li>Keep pets indoors with windows closed — sudden noise can cause distress.</li>
                <li>Inform neighbours, especially those with infants, elderly family members or animals.</li>
                <li>Have a first-aid kit and a phone ready.</li>
            </ul>
        </div>

        <div data-reveal="right">
            <div class="alert-box" style="border-color:rgba(255,215,0,.3);background:rgba(255,215,0,.06);">
                <svg viewBox="0 0 24 24" style="fill:var(--gold);" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 15h-2v-6h2zm0-8h-2V7h2z"/></svg>
                <div>
                    <strong style="color:#ffe9a6;">In an emergency</strong>
                    <p style="color:#dfd3a8;">Call local emergency services immediately. For burns, cool with running water for 20 minutes and seek medical advice. Do not apply creams, butter or ice.</p>
                </div>
            </div>

            <div class="form-card" style="margin-top:16px;">
                <h2>Still have a question?</h2>
                <p>We're happy to talk through safe distances, storage or which items suit a venue.</p>
                <a class="btn btn-whatsapp btn-block" style="margin-top:16px;" href="<?= e(whatsapp_link('Hello Standard Fireworks! I have a safety question about the 2026 collection.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
                <a class="btn btn-outline btn-block" style="margin-top:10px;" href="<?= url('contact.php') ?>">Contact Page</a>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head section-head--center" data-reveal>
            <p class="eyebrow eyebrow--center">Safety FAQ</p>
            <h2 class="section-title">Common <em>questions</em></h2>
        </div>

        <div class="accordion" style="max-width:820px;margin-inline:auto;" data-reveal>
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="accordion-item">
                    <button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="faq-<?= $index ?>">
                        <?= e($faq['q']) ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 5h2v14h-2zM5 11h14v2H5z"/></svg>
                    </button>
                    <div class="accordion-panel" id="faq-<?= $index ?>" hidden>
                        <?= e($faq['a']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:34px;">
            <a class="btn btn-gold" href="<?= url('shop.php') ?>">Browse the Catalogue Safely</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
