<?php
/**
 * Admin — contact message inbox.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Messages';
$admin_page = 'messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        flash('success', 'Message deleted.');
        redirect('admin/messages.php');
    }

    if ($action === 'mark_all') {
        db()->exec('UPDATE contact_messages SET is_read = 1 WHERE is_read = 0');
        flash('success', 'All messages marked as read.');
        redirect('admin/messages.php');
    }
}

$openId = (int) ($_GET['id'] ?? 0);
$openMessage = null;

if ($openId > 0) {
    $stmt = db()->prepare('SELECT * FROM contact_messages WHERE id = ? LIMIT 1');
    $stmt->execute([$openId]);
    $openMessage = $stmt->fetch();

    if ($openMessage) {
        db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$openId]);
    }
}

$messages = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
$unread = 0;
foreach ($messages as $message) {
    if (!$message['is_read']) {
        $unread++;
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($openMessage): ?>
    <section class="admin-panel">
        <header class="admin-panel-head">
            <div>
                <a class="admin-back" href="<?= url('admin/messages.php') ?>">← All messages</a>
                <h2><?= e($openMessage['subject'] ?: 'Enquiry') ?></h2>
                <p class="admin-muted">
                    From <strong><?= e($openMessage['name']) ?></strong> ·
                    <?= e(date('d M Y, g:i A', strtotime($openMessage['created_at']))) ?>
                </p>
            </div>
            <form method="post" data-confirm="Delete this message permanently?">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $openMessage['id'] ?>">
                <button class="admin-btn admin-btn--danger admin-btn--sm" type="submit">Delete message</button>
            </form>
        </header>

        <div class="admin-message-meta">
            <div>
                <span>Email</span>
                <a href="mailto:<?= e($openMessage['email']) ?>"><?= e($openMessage['email']) ?></a>
            </div>
            <div>
                <span>Phone</span>
                <?php if ($openMessage['phone']): ?>
                    <a href="tel:<?= e(preg_replace('/\s+/', '', $openMessage['phone'])) ?>"><?= e($openMessage['phone']) ?></a>
                <?php else: ?>
                    <em>Not provided</em>
                <?php endif; ?>
            </div>
            <div>
                <span>Subject</span>
                <strong><?= e($openMessage['subject'] ?: 'General enquiry') ?></strong>
            </div>
        </div>

        <div class="admin-message-body">
            <?= nl2br(e($openMessage['message'])) ?>
        </div>

        <div class="admin-message-actions">
            <a class="admin-btn admin-btn--gold" href="mailto:<?= e($openMessage['email']) ?>?subject=<?= e(rawurlencode('Re: ' . ($openMessage['subject'] ?: 'Your Standard Fireworks enquiry'))) ?>">Reply by email</a>
            <?php if ($openMessage['phone']): ?>
                <a class="admin-btn admin-btn--whatsapp" target="_blank" rel="noopener"
                   href="https://wa.me/<?= e(preg_replace('/\D+/', '', $openMessage['phone'])) ?>?text=<?= e(rawurlencode('Hello ' . $openMessage['name'] . ', thank you for contacting Standard Fireworks.')) ?>">
                    Reply on WhatsApp
                </a>
            <?php endif; ?>
            <a class="admin-btn admin-btn--ghost" href="<?= url('admin/messages.php') ?>">Back to inbox</a>
        </div>
    </section>
<?php else: ?>
    <section class="admin-panel">
        <header class="admin-panel-head">
            <div>
                <h2>Enquiries inbox</h2>
                <p class="admin-muted"><?= count($messages) ?> messages · <?= $unread ?> unread</p>
            </div>
            <?php if ($unread > 0): ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="mark_all">
                    <button class="admin-btn admin-btn--ghost admin-btn--sm" type="submit">Mark all read</button>
                </form>
            <?php endif; ?>
        </header>

        <?php if ($messages): ?>
            <div class="admin-message-list">
                <?php foreach ($messages as $message): ?>
                    <a class="admin-message-row <?= $message['is_read'] ? '' : 'is-unread' ?>" href="<?= url('admin/messages.php?id=' . (int) $message['id']) ?>">
                        <span class="admin-avatar"><?= e(mb_strtoupper(mb_substr($message['name'], 0, 1))) ?></span>
                        <div class="admin-message-main">
                            <div class="admin-message-top">
                                <strong><?= e($message['name']) ?></strong>
                                <?php if (!$message['is_read']): ?><span class="admin-pill admin-pill--gold">New</span><?php endif; ?>
                                <span class="admin-date"><?= e(date('d M Y', strtotime($message['created_at']))) ?></span>
                            </div>
                            <p><?= e($message['subject'] ?: 'General enquiry') ?></p>
                            <small><?= e(excerpt($message['message'], 110)) ?></small>
                        </div>
                        <svg class="admin-row-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="admin-empty">No enquiries yet. Submissions from <code>contact.php</code> will appear here.</p>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
