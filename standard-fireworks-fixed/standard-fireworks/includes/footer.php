<?php
/** Shared storefront footer — closes <main> and renders global UI. */
$footerCategories = [];
try {
    $footerCategories = db()->query(
        'SELECT name, slug FROM categories WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6'
    )->fetchAll();
} catch (Throwable $e) {
    $footerCategories = [];
}
$phone = setting('phone', '+91 90000 00000');
$email = setting('email', 'enquiries@standardfireworks.example');
$address = setting('address', 'S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu');
$hours = setting('hours', 'Mon – Sat: 9:30 AM – 8:30 PM<br>Sunday: 10:00 AM – 2:00 PM');
?>
</main>

<footer class="site-footer">
    <div class="footer-glow" aria-hidden="true"></div>
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?= url('index.php') ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><path fill="currentColor" d="M24 2l3.2 13.4L38 6l-9.4 12.4L42 24l-13.4 5.6L38 42l-10.8-9.4L24 46l-3.2-13.4L10 42l9.4-12.4L6 24l13.4-5.6L10 6l10.8 9.4z"/><circle cx="24" cy="24" r="5" fill="#FFF6CC"/></svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">STANDARD</span>
                    <span class="brand-sub">Fireworks</span>
                </span>
            </a>
            <p class="footer-tagline"><?= e(setting('site_tagline', APP_TAGLINE)) ?></p>
            <p class="footer-about"><?= e(setting('about_short', 'An ISO 9001 certified fireworks house bringing colour, light and happiness to every celebration. Browse the complete 2026 catalogue and enquire directly on WhatsApp.')) ?></p>
            <p class="iso-badge"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3zm-1 13l5-5-1.4-1.4L11 12.2 8.4 9.6 7 11l4 4z"/></svg> ISO 9001 Certified Company</p>
            <div class="footer-socials">
                <a href="<?= e(setting('instagram', '#')) ?>" aria-label="Instagram" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor"/></svg>
                </a>
                <a href="<?= e(setting('facebook', '#')) ?>" aria-label="Facebook" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.2c0-.9.3-1.5 1.6-1.5H16.5V5.1c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9V11H8v3h2.4v7z" fill="currentColor"/></svg>
                </a>
                <a href="<?= e(whatsapp_link()) ?>" aria-label="WhatsApp" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z" fill="currentColor"/></svg>
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h2>Explore</h2>
            <ul>
                <li><a href="<?= url('index.php') ?>">Home</a></li>
                <li><a href="<?= url('about.php') ?>">About Us</a></li>
                <li><a href="<?= url('shop.php') ?>">Shop Catalogue</a></li>
                <li><a href="<?= url('gallery.php') ?>">Gallery</a></li>
                <li><a href="<?= url('safety.php') ?>">Safety Information</a></li>
                <li><a href="<?= url('contact.php') ?>">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h2>Collections</h2>
            <ul>
                <?php foreach ($footerCategories as $cat): ?>
                    <li><a href="<?= url('category.php?slug=' . urlencode($cat['slug'])) ?>"><?= e($cat['name']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= url('categories.php') ?>">All categories →</a></li>
            </ul>
        </div>

        <div class="footer-col footer-contact">
            <h2>Visit Us</h2>
            <p class="footer-address">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                <span><?= e($address) ?></span>
            </p>
            <a class="footer-link" href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1z"/></svg>
                <?= e($phone) ?>
            </a>
            <a class="footer-link" href="mailto:<?= e($email) ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 5h18v14H3z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 6l9 7 9-7" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                <?= e($email) ?>
            </a>
            <p class="footer-hours">
                <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <span><?= $hours ?></span>
            </p>
            <a class="btn btn-whatsapp btn-block footer-wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">Enquire on WhatsApp</a>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> Standard Fireworks. All rights reserved.</p>
        <p class="footer-disclaimer">Indicative MRP · Purchase requests confirmed by phone or WhatsApp · No online payment collected.</p>
        <p class="footer-mini-links"><a href="<?= url('safety.php') ?>">Safety</a><span>·</span><a href="<?= url('contact.php') ?>">Contact</a></p>
    </div>
</footer>

<!-- Quick view modal -->
<div class="modal" id="quickView" hidden>
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
        <button class="modal-close" type="button" aria-label="Close product details" data-modal-close>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <div class="qv-loading" id="qvLoading"><span class="spinner"></span> Loading details…</div>
        <div class="qv-content" id="qvContent" hidden>
            <div class="qv-media">
                <img id="qvImage" src="" alt="">
                <span class="qv-category" id="qvCategory"></span>
            </div>
            <div class="qv-body">
                <p class="qv-label">Standard 2026 Collection</p>
                <h2 class="qv-title" id="qvTitle"></h2>
                <p class="qv-tamil" id="qvTamil"></p>
                <div class="qv-meta">
                    <div><span>Pack</span><strong id="qvPack"></strong></div>
                    <div><span>MRP</span><strong class="qv-price" id="qvPrice"></strong></div>
                </div>
                <p class="qv-desc" id="qvDesc"></p>
                <div class="qv-actions">
                    <button class="btn btn-gold" type="button" id="qvAdd" data-add-to-cart data-id="" data-name="">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6 7h12l1.4 13H4.6zM9 7a3 3 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Add to cart
                    </button>
                    <a class="btn btn-whatsapp" id="qvWhatsapp" href="#" target="_blank" rel="noopener">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
                        WhatsApp
                    </a>
                    <a class="btn btn-outline" id="qvDetails" href="#">Full details</a>
                </div>
                <p class="qv-note">Catalogue only — prices are indicative MRP from the 2026 list. Please confirm availability before your celebration.</p>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" hidden>
    <button class="lightbox-close" type="button" aria-label="Close image" data-lightbox-close>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
    <figure class="lightbox-figure">
        <img id="lightboxImage" src="" alt="">
        <figcaption id="lightboxCaption"></figcaption>
    </figure>
</div>

<div class="toast-stack" id="toastStack" aria-live="polite"></div>

<a class="whatsapp-fab" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
</a>

<!-- Best Friend — budget shopping assistant -->
<div class="buddy" id="buddy">
    <button class="buddy-toggle" id="buddyToggle" type="button" aria-expanded="false" aria-controls="buddyPanel">
        <span class="buddy-toggle-icon" aria-hidden="true">✦</span>
        <span class="buddy-toggle-text">Best Friend<small>Budget helper</small></span>
    </button>

    <section class="buddy-panel" id="buddyPanel" hidden aria-label="Best Friend budget assistant">
        <header class="buddy-head">
            <span class="buddy-avatar" aria-hidden="true">✦</span>
            <div class="buddy-head-text">
                <strong>Best Friend</strong>
                <small>Your budget shopping buddy</small>
            </div>
            <button class="buddy-close" id="buddyClose" type="button" aria-label="Close assistant">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </header>

        <div class="buddy-log" id="buddyLog" aria-live="polite">
            <div class="buddy-msg buddy-msg--bot">
                Hi! I’m your <strong>Best Friend</strong>. Tell me your budget and the occasion, and I’ll build a fireworks list that fits.
            </div>
        </div>

        <div class="buddy-chips" id="buddyChips">
            <button type="button" data-buddy-chip="My budget is ₹1,000">₹1,000</button>
            <button type="button" data-buddy-chip="My budget is ₹3,000">₹3,000</button>
            <button type="button" data-buddy-chip="My budget is ₹5,000">₹5,000</button>
            <button type="button" data-buddy-chip="My budget is ₹10,000">₹10,000</button>
            <button type="button" data-buddy-chip="Show me gift boxes">Gift box</button>
            <button type="button" data-buddy-chip="Something for kids">For kids</button>
        </div>

        <form class="buddy-form" id="buddyForm" autocomplete="off">
            <label class="sr-only" for="buddyInput">Ask Best Friend about your budget</label>
            <input id="buddyInput" name="message" type="text" maxlength="220" placeholder="What’s your budget?" required>
            <button type="submit" aria-label="Send message">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l18-8-8 18-2.5-7.5z" fill="currentColor"/></svg>
            </button>
        </form>
        <p class="buddy-note">Friendly suggestions from the 2026 catalogue. No online payment.</p>
    </section>
</div>

<button class="back-to-top" id="backToTop" type="button" aria-label="Back to top">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php foreach (($extra_js ?? []) as $js): ?>
    <script src="<?= e(asset('js/' . $js)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
