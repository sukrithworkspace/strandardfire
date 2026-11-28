<?php
/**
 * Shopping cart — review items before turning them into a purchase request.
 */
require_once __DIR__ . '/includes/config.php';

$page_robots = 'noindex, nofollow';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();

    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $redirectTo = safe_local_path($_POST['redirect'] ?? 'cart.php');

    if ($action === 'add') {
        $qty = max(1, min(99, (int) ($_POST['qty'] ?? 1)));
        if (cart_add($id, $qty)) {
            flash('success', 'Added to your cart.');
        } else {
            flash('error', 'That item is not available right now.');
        }

        if (!empty($_POST['buy_now'])) {
            redirect('checkout.php');
        }

        redirect($redirectTo);
    }

    if ($action === 'update') {
        cart_update($id, (int) ($_POST['qty'] ?? 1));
        redirect('cart.php');
    }

    if ($action === 'remove') {
        cart_remove($id);
        flash('success', 'Item removed from your cart.');
        redirect('cart.php');
    }

    if ($action === 'clear') {
        cart_clear();
        flash('success', 'Your cart is now empty.');
        redirect('cart.php');
    }

    redirect('cart.php');
}

$items = cart_items();
$subtotal = 0.0;
foreach ($items as $item) {
    $subtotal += (float) $item['line_total'];
}
$count = cart_count();

$page_title = 'Your Cart — Standard Fireworks';
$page_description = 'Review the fireworks you have chosen and send a purchase request. We confirm stock, delivery and payment by phone or WhatsApp.';
$page_canonical = 'cart.php';
$active = 'shop';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <a href="<?= url('shop.php') ?>">Shop</a>
            <span class="sep">/</span>
            <span aria-current="page">Cart</span>
        </nav>
        <p class="eyebrow">Your selection</p>
        <h1>Your Cart</h1>
        <p class="page-hero-lead">
            <?= $count > 0
                ? e($count . ' item' . ($count === 1 ? '' : 's') . ' ready for your celebration.')
                : 'Your cart is waiting for its first spark.' ?>
        </p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php foreach (get_flashes() as $flash): ?>
            <div class="form-alert form-alert--<?= e($flash['type'] === 'error' ? 'error' : 'success') ?>" role="status">
                <?= e($flash['message']) ?>
            </div>
        <?php endforeach; ?>

        <?php if (!$items): ?>
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M6 7h12l1.4 13H4.6zM9 7a3 3 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h2>Your cart is empty</h2>
                <p>Browse the 2026 collection and add a few favourites. You can also ask your Best Friend for a list that fits your budget.</p>
                <div class="empty-state-actions">
                    <a class="btn btn-gold" href="<?= url('shop.php') ?>">Explore the catalogue</a>
                    <button class="btn btn-outline" type="button" data-open-buddy>Ask Best Friend</button>
                </div>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-main">
                    <div class="cart-list">
                        <?php foreach ($items as $item): ?>
                            <?php
                            $productUrl = url('product.php?slug=' . urlencode((string) $item['slug']));
                            ?>
                            <article class="cart-row" data-cart-row data-id="<?= (int) $item['id'] ?>">
                                <a class="cart-thumb" href="<?= e($productUrl) ?>">
                                    <img src="<?= e(product_image_url($item)) ?>" alt="<?= e($item['name']) ?>" width="120" height="90" loading="lazy">
                                </a>
                                <div class="cart-info">
                                    <p class="cart-category"><?= e($item['category_name']) ?></p>
                                    <h2 class="cart-name"><a href="<?= e($productUrl) ?>"><?= e($item['name']) ?></a></h2>
                                    <p class="cart-pack"><?= e($item['pack_size'] ?: 'Box') ?> · <?= e(money($item['price'])) ?> each</p>
                                </div>
                                <div class="cart-qty">
                                    <form method="post" action="<?= url('cart.php') ?>" class="qty-stepper qty-stepper--sm">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button type="submit" name="qty" value="<?= max(0, (int) $item['qty'] - 1) ?>" aria-label="Decrease quantity of <?= e($item['name']) ?>">−</button>
                                        <span class="qty-value" aria-live="polite"><?= (int) $item['qty'] ?></span>
                                        <button type="submit" name="qty" value="<?= min(99, (int) $item['qty'] + 1) ?>" aria-label="Increase quantity of <?= e($item['name']) ?>">+</button>
                                    </form>
                                </div>
                                <div class="cart-line">
                                    <strong data-line-total><?= e(money($item['line_total'])) ?></strong>
                                    <form method="post" action="<?= url('cart.php') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button class="cart-remove" type="submit">Remove</button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-actions">
                        <a class="link-arrow" href="<?= url('shop.php') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Continue shopping
                        </a>
                        <form method="post" action="<?= url('cart.php') ?>" data-confirm="Remove every item from your cart?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="clear">
                            <button class="cart-clear" type="submit">Clear cart</button>
                        </form>
                    </div>
                </div>

                <aside class="cart-summary">
                    <h2>Order summary</h2>
                    <dl class="summary-list">
                        <div><dt>Items</dt><dd><?= (int) $count ?></dd></div>
                        <div><dt>Subtotal</dt><dd data-subtotal><?= e(money($subtotal)) ?></dd></div>
                        <div><dt>Delivery</dt><dd class="summary-muted">Confirmed on call</dd></div>
                        <div class="summary-total"><dt>Total</dt><dd><?= e(money($subtotal)) ?></dd></div>
                    </dl>
                    <a class="btn btn-gold btn-block btn-lg" href="<?= url('checkout.php') ?>">Continue to checkout</a>
                    <a class="btn btn-outline btn-block" href="<?= e(whatsapp_link('Hello Standard Fireworks! I would like help with my cart.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
                    <p class="summary-note">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l7 3v6c0 5-3.4 9.4-7 11-3.6-1.6-7-6-7-11V5l7-3z"/></svg>
                        No online payment. We confirm stock, delivery and payment by phone or WhatsApp before dispatch.
                    </p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
