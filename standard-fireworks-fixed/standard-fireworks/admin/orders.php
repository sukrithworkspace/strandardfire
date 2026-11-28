<?php
/**
 * Admin — purchase requests (orders).
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Purchase requests';
$admin_page = 'orders';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_csrf();

    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $order = $id > 0 ? find_order($id) : null;

    if (!$order) {
        flash('error', 'That purchase request no longer exists.');
        redirect('admin/orders.php');
    }

    if ($action === 'update') {
        $status = (string) ($_POST['status'] ?? 'new');
        if (!isset(order_statuses()[$status])) {
            $status = 'new';
        }
        $notes = trim((string) ($_POST['admin_notes'] ?? ''));

        $stmt = db()->prepare('UPDATE orders SET status = ?, admin_notes = ? WHERE id = ?');
        $stmt->execute([$status, $notes !== '' ? $notes : null, $id]);

        flash('success', 'Request ' . $order['order_ref'] . ' updated to “' . order_status_label($status) . '”.');
        redirect('admin/orders.php?id=' . $id);
    }

    if ($action === 'delete') {
        db()->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
        flash('success', 'Purchase request ' . $order['order_ref'] . ' deleted.');
        redirect('admin/orders.php');
    }

    redirect('admin/orders.php');
}

$viewId = (int) ($_GET['id'] ?? 0);
$order = $viewId > 0 ? find_order($viewId) : null;
$orderItems = $order ? order_items((int) $order['id']) : [];

$statusFilter = (string) ($_GET['status'] ?? '');
$q = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;

$statusCounts = array_fill_keys(array_keys(order_statuses()), 0);
$totalOrders = 0;
$orders = [];
$pager = paginate(1, $perPage, 0);

try {
    foreach (db()->query('SELECT status, COUNT(*) AS total FROM orders GROUP BY status') as $row) {
        if (isset($statusCounts[$row['status']])) {
            $statusCounts[$row['status']] = (int) $row['total'];
        }
    }
    $totalOrders = array_sum($statusCounts);

    if (!$order) {
        $where = ['1 = 1'];
        $params = [];

        if (isset($statusCounts[$statusFilter])) {
            $where[] = 'o.status = ?';
            $params[] = $statusFilter;
        }

        if ($q !== '') {
            $where[] = '(o.order_ref LIKE ? OR o.customer_name LIKE ? OR o.phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = db()->prepare('SELECT COUNT(*) FROM orders o WHERE ' . $whereSql);
        $countStmt->execute($params);
        $filteredTotal = (int) $countStmt->fetchColumn();

        $pager = paginate($page, $perPage, $filteredTotal);

        $stmt = db()->prepare(
            'SELECT o.*,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS line_count,
                    (SELECT COALESCE(SUM(oi.qty), 0) FROM order_items oi WHERE oi.order_id = o.id) AS unit_count
             FROM orders o
             WHERE ' . $whereSql . '
             ORDER BY o.created_at DESC, o.id DESC
             LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
        );
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
    }
} catch (Throwable $e) {
    $orders = [];
}

$customerWa = '';
if ($order) {
    $digits = preg_replace('/\D+/', '', (string) $order['phone']) ?? '';
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    $customerWa = 'https://wa.me/' . $digits . '?text=' . rawurlencode(
        'Hello ' . $order['customer_name'] . ', this is Standard Fireworks regarding your purchase request '
        . $order['order_ref'] . ' (' . money($order['total']) . ').'
    );
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($order): ?>
    <?php $status = (string) $order['status']; ?>
    <section class="admin-panel">
        <header class="admin-panel-head admin-panel-head--wrap">
            <div>
                <p class="admin-muted"><a href="<?= url('admin/orders.php') ?>">← All purchase requests</a></p>
                <h2><?= e($order['order_ref']) ?></h2>
                <p class="admin-muted">
                    Placed <?= e(date('d M Y, g:i A', strtotime((string) $order['created_at']))) ?>
                    · <span class="admin-pill <?= $status === 'new' ? 'admin-pill--gold' : 'admin-pill--ok' ?>"><?= e(order_status_label($status)) ?></span>
                </p>
            </div>
            <div class="admin-head-actions">
                <a class="admin-btn admin-btn--whatsapp" href="<?= e($customerWa) ?>" target="_blank" rel="noopener">WhatsApp customer</a>
                <a class="admin-btn admin-btn--ghost" href="tel:<?= e(preg_replace('/\s+/', '', (string) $order['phone'])) ?>">Call</a>
            </div>
        </header>

        <div class="admin-detail-grid">
            <div class="admin-detail-main">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Pack</th>
                                <th>Unit price</th>
                                <th>Qty</th>
                                <th>Line total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td><strong><?= e($item['product_name']) ?></strong></td>
                                    <td><?= e($item['pack_size'] ?: '—') ?></td>
                                    <td><?= e(money($item['unit_price'])) ?></td>
                                    <td><?= (int) $item['qty'] ?></td>
                                    <td><strong><?= e(money($item['line_total'])) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$orderItems): ?>
                                <tr><td colspan="5" class="admin-empty">No line items stored for this request.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="admin-total-bar">
                    <span>Indicative total</span>
                    <strong><?= e(money($order['total'])) ?></strong>
                </div>

                <section class="admin-subpanel">
                    <h3>Customer &amp; delivery</h3>
                    <dl class="admin-detail-list">
                        <div><dt>Name</dt><dd><?= e($order['customer_name']) ?></dd></div>
                        <div><dt>Phone</dt><dd><a href="tel:<?= e(preg_replace('/\s+/', '', (string) $order['phone'])) ?>"><?= e($order['phone']) ?></a></dd></div>
                        <div><dt>Email</dt><dd><?= $order['email'] ? '<a href="mailto:' . e($order['email']) . '">' . e($order['email']) . '</a>' : '—' ?></dd></div>
                        <div><dt>Address</dt><dd><?= e($order['address']) ?>, <?= e($order['city']) ?> — <?= e($order['pincode']) ?></dd></div>
                        <div><dt>Preferred date</dt><dd><?= $order['delivery_date'] ? e(date('d M Y', strtotime((string) $order['delivery_date']))) : 'Not specified' ?></dd></div>
                        <div><dt>Customer notes</dt><dd><?= $order['notes'] ? nl2br(e($order['notes'])) : '—' ?></dd></div>
                    </dl>
                </section>
            </div>

            <aside class="admin-detail-side">
                <section class="admin-subpanel">
                    <h3>Update request</h3>
                    <form class="admin-form" method="post" action="<?= url('admin/orders.php') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">

                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <?php foreach (order_statuses() as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label for="admin_notes">Internal notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Called customer, stock checked…"><?= e($order['admin_notes'] ?? '') ?></textarea>

                        <button class="admin-btn admin-btn--gold admin-btn--block" type="submit">Save changes</button>
                    </form>
                </section>

                <section class="admin-subpanel admin-subpanel--danger">
                    <h3>Delete request</h3>
                    <p class="admin-muted">This removes the request and its line items. It cannot be undone.</p>
                    <form method="post" action="<?= url('admin/orders.php') ?>" data-confirm="Delete request <?= e($order['order_ref']) ?>?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                        <button class="admin-btn admin-btn--danger admin-btn--block" type="submit">Delete request</button>
                    </form>
                </section>
            </aside>
        </div>
    </section>
<?php else: ?>
    <div class="admin-stat-grid">
        <article class="admin-stat-card admin-stat-card--gold">
            <p>New requests</p>
            <strong><?= (int) $statusCounts['new'] ?></strong>
            <a href="<?= url('admin/orders.php?status=new') ?>">Needs a call →</a>
        </article>
        <article class="admin-stat-card">
            <p>Confirmed</p>
            <strong><?= (int) $statusCounts['confirmed'] ?></strong>
            <a href="<?= url('admin/orders.php?status=confirmed') ?>">View confirmed →</a>
        </article>
        <article class="admin-stat-card">
            <p>Packed</p>
            <strong><?= (int) $statusCounts['packed'] ?></strong>
            <a href="<?= url('admin/orders.php?status=packed') ?>">View packed →</a>
        </article>
        <article class="admin-stat-card">
            <p>Delivered</p>
            <strong><?= (int) $statusCounts['delivered'] ?></strong>
            <a href="<?= url('admin/orders.php?status=delivered') ?>">View delivered →</a>
        </article>
        <article class="admin-stat-card">
            <p>All requests</p>
            <strong><?= (int) $totalOrders ?></strong>
            <a href="<?= url('admin/orders.php') ?>">View all →</a>
        </article>
    </div>

    <section class="admin-panel">
        <header class="admin-panel-head">
            <div>
                <h2>Purchase requests</h2>
                <p class="admin-muted">Requests sent from the storefront checkout. Confirm by phone or WhatsApp — no payment is taken online.</p>
            </div>
        </header>

        <form class="admin-toolbar" method="get" action="<?= url('admin/orders.php') ?>">
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search reference, name or phone…" aria-label="Search purchase requests">
            <select name="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                <?php foreach (order_statuses() as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $statusFilter === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="admin-btn admin-btn--ghost" type="submit">Filter</button>
            <?php if ($q !== '' || $statusFilter !== ''): ?>
                <a class="admin-btn admin-btn--ghost" href="<?= url('admin/orders.php') ?>">Clear</a>
            <?php endif; ?>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table admin-table--orders">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Placed</th>
                        <th class="admin-table-actions">View</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $row): ?>
                        <tr>
                            <td><strong><?= e($row['order_ref']) ?></strong></td>
                            <td>
                                <div class="admin-order-customer">
                                    <strong><?= e($row['customer_name']) ?></strong>
                                    <small><?= e($row['phone']) ?> · <?= e($row['city']) ?></small>
                                </div>
                            </td>
                            <td><?= (int) $row['unit_count'] ?> <small class="admin-muted">(<?= (int) $row['line_count'] ?> lines)</small></td>
                            <td><strong><?= e(money($row['total'])) ?></strong></td>
                            <td><span class="admin-pill <?= $row['status'] === 'new' ? 'admin-pill--gold' : ($row['status'] === 'cancelled' ? 'admin-pill--off' : 'admin-pill--ok') ?>"><?= e(order_status_label((string) $row['status'])) ?></span></td>
                            <td><?= e(date('d M, g:i A', strtotime((string) $row['created_at']))) ?></td>
                            <td class="admin-table-actions">
                                <a class="admin-icon-link" href="<?= url('admin/orders.php?id=' . (int) $row['id']) ?>" aria-label="View request <?= e($row['order_ref']) ?>" title="View request">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5 0 9 4.5 10 7-1 2.5-5 7-10 7S3 14.5 2 12c1-2.5 5-7 10-7zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z"/></svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$orders): ?>
                        <tr><td colspan="7" class="admin-empty">No purchase requests match this filter yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pager['pages'] > 1): ?>
            <nav class="admin-pagination" aria-label="Purchase request pages">
                <?php if ($pager['page'] > 1): ?>
                    <a href="<?= url('admin/orders.php' . query_with(['page' => $pager['page'] - 1])) ?>">← Prev</a>
                <?php endif; ?>
                <span>Page <?= (int) $pager['page'] ?> of <?= (int) $pager['pages'] ?></span>
                <?php if ($pager['page'] < $pager['pages']): ?>
                    <a href="<?= url('admin/orders.php' . query_with(['page' => $pager['page'] + 1])) ?>">Next →</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
