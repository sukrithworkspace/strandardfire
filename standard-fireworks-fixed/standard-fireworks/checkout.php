<?php
/**
 * Checkout — collect delivery details and record a purchase request.
 * No payment is taken online; the store confirms by phone or WhatsApp.
 */
require_once __DIR__ . '/includes/config.php';

$page_robots = 'noindex, nofollow';

$items = cart_items();
if (!$items) {
    flash('error', 'Your cart is empty. Add a few items before checking out.');
    redirect('cart.php');
}

$subtotal = 0.0;
foreach ($items as $item) {
    $subtotal += (float) $item['line_total'];
}

$form = [
    'customer_name' => '',
    'phone'         => '',
    'email'         => '',
    'address'       => '',
    'city'          => '',
    'pincode'       => '',
    'delivery_date' => '',
    'notes'         => '',
];
$errors = [];
$formError = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();

    foreach (array_keys($form) as $key) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    // Honeypot: real customers never fill this hidden field.
    if (trim((string) ($_POST['company'] ?? '')) !== '') {
        $formError = 'We could not process that request. Please try again.';
    }

    if (mb_strlen($form['customer_name']) < 2 || mb_strlen($form['customer_name']) > 120) {
        $errors['customer_name'] = 'Please enter your full name.';
    }

    $phoneClean = preg_replace('/[^\d+]/', '', $form['phone']) ?? '';
    if (!preg_match('/^\+?\d{10,15}$/', $phoneClean)) {
        $errors['phone'] = 'Enter a valid phone number with 10 to 15 digits.';
    }

    if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, or leave it blank.';
    }

    if (mb_strlen($form['address']) < 8 || mb_strlen($form['address']) > 500) {
        $errors['address'] = 'Please enter your full delivery address.';
    }

    if (mb_strlen($form['city']) < 2 || mb_strlen($form['city']) > 80) {
        $errors['city'] = 'Please enter your city or town.';
    }

    if (!preg_match('/^[1-9]\d{5}$/', $form['pincode'])) {
        $errors['pincode'] = 'Enter a valid 6-digit PIN code.';
    }

    if ($form['delivery_date'] !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $form['delivery_date']);
        if (!$date || $date->format('Y-m-d') !== $form['delivery_date']) {
            $errors['delivery_date'] = 'Choose a valid delivery date.';
        } elseif ($form['delivery_date'] < date('Y-m-d')) {
            $errors['delivery_date'] = 'Please choose today or a future date.';
        }
    }

    if (mb_strlen($form['notes']) > 1000) {
        $errors['notes'] = 'Please keep notes under 1000 characters.';
    }

    if (!$errors && $formError === '') {
        $lastOrder = (int) ($_SESSION['last_order_time'] ?? 0);
        if ($lastOrder && (time() - $lastOrder) < 20) {
            $formError = 'Please wait a few seconds before sending another request.';
        } else {
            try {
                $order = create_order([
                    'customer_name' => $form['customer_name'],
                    'phone'         => $phoneClean,
                    'email'         => $form['email'],
                    'address'       => $form['address'],
                    'city'          => $form['city'],
                    'pincode'       => $form['pincode'],
                    'delivery_date' => $form['delivery_date'],
                    'notes'         => $form['notes'],
                ], $items);

                cart_clear();
                $_SESSION['last_order_time'] = time();

                redirect('order-success.php?ref=' . urlencode($order['ref']));
            } catch (Throwable $e) {
                $formError = APP_DEBUG
                    ? 'Could not save your request: ' . $e->getMessage()
                    : 'We could not save your request just now. Please try again or message us on WhatsApp.';
            }
        }
    }
}

$page_title = 'Checkout — Standard Fireworks';
$page_description = 'Send your fireworks purchase request. We confirm stock, delivery and payment by phone or WhatsApp.';
$page_canonical = 'checkout.php';
$active = 'shop';

require __DIR__ . '/includes/header.php';

$fieldError = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' has-error' : '';
};
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <a href="<?= url('cart.php') ?>">Cart</a>
            <span class="sep">/</span>
            <span aria-current="page">Checkout</span>
        </nav>
        <p class="eyebrow">Almost there</p>
        <h1>Checkout</h1>
        <p class="page-hero-lead">Tell us where to deliver. We will confirm stock, delivery and payment by phone or WhatsApp — no payment is taken online.</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php if ($formError !== ''): ?>
            <div class="form-alert form-alert--error" role="alert"><?= e($formError) ?></div>
        <?php elseif ($errors): ?>
            <div class="form-alert form-alert--error" role="alert">Please check the highlighted fields below.</div>
        <?php endif; ?>

        <div class="checkout-layout">
            <form class="form-card checkout-form" method="post" action="<?= url('checkout.php') ?>" novalidate>
                <?= csrf_field() ?>
                <h2>Delivery details</h2>
                <p>Fields marked * are required. Your details are used only to fulfil this request.</p>

                <div class="form-grid">
                    <div class="form-field<?= $fieldError('customer_name') ?>">
                        <label for="customer_name">Full name <span>*</span></label>
                        <input id="customer_name" name="customer_name" type="text" value="<?= e($form['customer_name']) ?>" autocomplete="name" required>
                        <?php if (isset($errors['customer_name'])): ?><span class="error"><?= e($errors['customer_name']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field<?= $fieldError('phone') ?>">
                        <label for="phone">Phone / WhatsApp <span>*</span></label>
                        <input id="phone" name="phone" type="tel" value="<?= e($form['phone']) ?>" autocomplete="tel" inputmode="tel" required>
                        <?php if (isset($errors['phone'])): ?><span class="error"><?= e($errors['phone']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field form-field--full<?= $fieldError('email') ?>">
                        <label for="email">Email <span class="consent-text">(optional)</span></label>
                        <input id="email" name="email" type="email" value="<?= e($form['email']) ?>" autocomplete="email">
                        <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field form-field--full<?= $fieldError('address') ?>">
                        <label for="address">Delivery address <span>*</span></label>
                        <textarea id="address" name="address" rows="3" autocomplete="street-address" required><?= e($form['address']) ?></textarea>
                        <?php if (isset($errors['address'])): ?><span class="error"><?= e($errors['address']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field<?= $fieldError('city') ?>">
                        <label for="city">City / town <span>*</span></label>
                        <input id="city" name="city" type="text" value="<?= e($form['city']) ?>" autocomplete="address-level2" required>
                        <?php if (isset($errors['city'])): ?><span class="error"><?= e($errors['city']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field<?= $fieldError('pincode') ?>">
                        <label for="pincode">PIN code <span>*</span></label>
                        <input id="pincode" name="pincode" type="text" value="<?= e($form['pincode']) ?>" autocomplete="postal-code" inputmode="numeric" maxlength="6" required>
                        <?php if (isset($errors['pincode'])): ?><span class="error"><?= e($errors['pincode']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field<?= $fieldError('delivery_date') ?>">
                        <label for="delivery_date">Preferred delivery date <span class="consent-text">(optional)</span></label>
                        <input id="delivery_date" name="delivery_date" type="date" value="<?= e($form['delivery_date']) ?>" min="<?= e(date('Y-m-d')) ?>">
                        <?php if (isset($errors['delivery_date'])): ?><span class="error"><?= e($errors['delivery_date']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-field form-field--full<?= $fieldError('notes') ?>">
                        <label for="notes">Notes for our team <span class="consent-text">(optional)</span></label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Landmark, preferred time, or a question about your selection."><?= e($form['notes']) ?></textarea>
                        <?php if (isset($errors['notes'])): ?><span class="error"><?= e($errors['notes']) ?></span><?php endif; ?>
                    </div>

                    <div class="hp-field" aria-hidden="true">
                        <label for="company">Company</label>
                        <input id="company" name="company" type="text" tabindex="-1" autocomplete="off">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-gold btn-lg" type="submit">Send purchase request</button>
                    <a class="btn btn-outline" href="<?= url('cart.php') ?>">Back to cart</a>
                </div>
                <p class="form-note">By sending this request you agree to be contacted about stock, delivery and payment. No card details are collected.</p>
            </form>

            <aside class="cart-summary checkout-summary">
                <h2>Your order</h2>
                <ul class="checkout-items">
                    <?php foreach ($items as $item): ?>
                        <li>
                            <img src="<?= e(product_image_url($item)) ?>" alt="" width="56" height="42" loading="lazy">
                            <div>
                                <strong><?= e($item['name']) ?></strong>
                                <span><?= (int) $item['qty'] ?> × <?= e(money($item['price'])) ?></span>
                            </div>
                            <b><?= e(money($item['line_total'])) ?></b>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <dl class="summary-list">
                    <div><dt>Subtotal</dt><dd><?= e(money($subtotal)) ?></dd></div>
                    <div><dt>Delivery</dt><dd class="summary-muted">Confirmed on call</dd></div>
                    <div class="summary-total"><dt>Total</dt><dd><?= e(money($subtotal)) ?></dd></div>
                </dl>
                <a class="summary-edit" href="<?= url('cart.php') ?>">Edit cart</a>
                <p class="summary-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3z"/></svg>
                    Prices are indicative MRP from the 2026 list. Delivery charges, if any, are confirmed before dispatch.
                </p>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
