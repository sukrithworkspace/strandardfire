<?php
/**
 * Purchase request confirmation.
 */
require_once __DIR__ . '/includes/config.php';

$page_robots = 'noindex, nofollow';

$ref = trim((string) ($_GET['ref'] ?? ''));
$order = $ref !== '' ? find_order_by_ref($ref) : null;

if (!$order) {
    http_response_code(404);
    $page_title = 'Request not found — Standard Fireworks';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">✦</span>
                <h1>We could not find that request</h1>
                <p>Check the reference link, or message us on WhatsApp and we will look it up for you.</p>
                <div class="empty-state-actions">
                    <a class="btn btn-gold" href="<?= url('shop.php') ?>">Back to the shop</a>
                    <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp us</a>
                </div>
            </div>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$items = order_items((int) $order['id']);
$waLink = order_whatsapp_link($order, $items);
$deliveryDate = !empty($order['delivery_date'])
    ? date('d M Y', strtotime((string) $order['delivery_date']))
    : 'To be confirmed';

$page_title = 'Request ' . $order['order_ref'] . ' — Standard Fireworks';
$page_description = 'Your Standard Fireworks purchase request has been received.';
$page_canonical = 'order-success.php';
$active = 'shop';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact order-hero">
    <div class="container">
        <p class="eyebrow">Request received</p>
        <h1>Thank you, <?= e(explode(' ', trim((string) $order['customer_name']))[0]) ?>!</h1>
        <p class="page-hero-lead">Your purchase request is saved. Our team will confirm stock, delivery and payment with you shortly.</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="order-success">
            <div class="order-success-main">
                <div class="order-success-banner">
                    <span class="order-success-check" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <p class="order-ref">Reference <strong><?= e($order['order_ref']) ?></strong></p>
                        <p class="order-status-line">
                            Status
                            <span class="status-pill <?= e(order_status_class((string) $order['status'])) ?>"><?= e(order_status_label((string) $order['status'])) ?></span>
                        </p>
                    </div>
                    <button class="btn btn-outline btn-sm" type="button" data-print>Print</button>
                </div>

                <h2 class="order-section-title">Your items</h2>
                <div class="order-items">
                    <?php foreach ($items as $item): ?>
                        <div class="order-item">
                            <div class="order-item-main">
                                <strong><?= e($item['product_name']) ?></strong>
                                <span><?= e($item['pack_size'] ?: 'Box') ?> · <?= e(money($item['unit_price'])) ?> × <?= (int) $item['qty'] ?></span>
                            </div>
                            <b><?= e(money($item['line_total'])) ?></b>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-total-row">
                    <span>Total (indicative MRP)</span>
                    <strong><?= e(money($order['total'])) ?></strong>
                </div>

                <h2 class="order-section-title">Delivery details</h2>
                <dl class="order-details">
                    <div><dt>Name</dt><dd><?= e($order['customer_name']) ?></dd></div>
                    <div><dt>Phone</dt><dd><?= e($order['phone']) ?></dd></div>
                    <?php if (!empty($order['email'])): ?>
                        <div><dt>Email</dt><dd><?= e($order['email']) ?></dd></div>
                    <?php endif; ?>
                    <div><dt>Address</dt><dd><?= e($order['address']) ?>, <?= e($order['city']) ?> — <?= e($order['pincode']) ?></dd></div>
                    <div><dt>Preferred date</dt><dd><?= e($deliveryDate) ?></dd></div>
                    <?php if (!empty($order['notes'])): ?>
                        <div><dt>Notes</dt><dd><?= e($order['notes']) ?></dd></div>
                    <?php endif; ?>
                </dl>

                <div class="order-next">
                    <h2 class="order-section-title">What happens next</h2>
                    <ol>
                        <li>We check stock for every item in your request.</li>
                        <li>We call or WhatsApp you to confirm the final amount and delivery.</li>
                        <li>Payment is arranged directly with our team — nothing is charged online.</li>
                    </ol>
                </div>
            </div>

            <aside class="cart-summary order-success-side">
                <h2>Send to WhatsApp</h2>
                <p>Share this request with our team so they can confirm it faster.</p>
                <a class="btn btn-whatsapp btn-block" href="<?= e($waLink) ?>" target="_blank" rel="noopener">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.5-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.1 7.1 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.7-.8c.1-.2.1-.3 0-.5l-.8-1.8c-.1-.3-.2-.3-.5-.3h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11 11 0 0 0 4.2 3.7 6 6 0 0 0 2.4.6 2.7 2.7 0 0 0 2.2-.9 2.4 2.4 0 0 0 .4-1.3c0-.1-.1-.2-.3-.3z"/></svg>
                    Confirm on WhatsApp
                </a>
                <a class="btn btn-outline btn-block" href="tel:<?= e(preg_replace('/\s+/', '', setting('phone', '+919000000000'))) ?>">Call the store</a>
                <a class="btn btn-outline btn-block" href="<?= url('shop.php') ?>">Continue shopping</a>
                <p class="summary-note">Keep your reference <strong><?= e($order['order_ref']) ?></strong> handy when you call.</p>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
