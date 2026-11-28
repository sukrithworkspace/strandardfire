<?php
/**
 * Admin — site settings and password change.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Site Settings';
$admin_page = 'settings';

$fields = [
    'general' => [
        'label' => 'Brand',
        'icon'  => '✦',
        'items' => [
            'site_title'    => ['label' => 'Site title', 'type' => 'text', 'hint' => 'Browser title and footer brand.'],
            'site_tagline'  => ['label' => 'Tagline', 'type' => 'text', 'hint' => 'Shown under the logo and in the footer.'],
            'about_short'   => ['label' => 'Short about text', 'type' => 'textarea'],
            'catalogue_note'=> ['label' => 'Catalogue disclaimer', 'type' => 'textarea', 'hint' => 'Explains that this is an informational catalogue.'],
        ],
    ],
    'home' => [
        'label' => 'Homepage hero',
        'icon'  => '★',
        'items' => [
            'hero_eyebrow'  => ['label' => 'Hero eyebrow', 'type' => 'text'],
            'hero_title'    => ['label' => 'Hero heading', 'type' => 'text'],
            'hero_subtitle' => ['label' => 'Hero subtitle', 'type' => 'text'],
        ],
    ],
    'contact' => [
        'label' => 'Contact details',
        'icon'  => '☎',
        'items' => [
            'phone'            => ['label' => 'Phone number', 'type' => 'text'],
            'whatsapp_number'  => ['label' => 'WhatsApp number', 'type' => 'text', 'hint' => 'Digits only with country code, e.g. 919876543210.'],
            'whatsapp_message' => ['label' => 'Default WhatsApp message', 'type' => 'textarea'],
            'email'            => ['label' => 'Email address', 'type' => 'email'],
            'address'          => ['label' => 'Store address', 'type' => 'textarea'],
            'hours'            => ['label' => 'Opening hours', 'type' => 'textarea', 'hint' => 'Use <br> for a line break.'],
            'hours_short'      => ['label' => 'Short hours', 'type' => 'text'],
            'map_embed'        => ['label' => 'Google Maps embed URL', 'type' => 'text', 'hint' => 'Use the src value from a Google Maps → Share → Embed map iframe.'],
        ],
    ],
    'social' => [
        'label' => 'Social links',
        'icon'  => '◎',
        'items' => [
            'instagram' => ['label' => 'Instagram URL', 'type' => 'text'],
            'facebook'  => ['label' => 'Facebook URL', 'type' => 'text'],
        ],
    ],
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string) ($_POST['action'] ?? 'settings');

    if ($action === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $stmt = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([(int) $_SESSION['admin']['id']]);
        $hash = (string) $stmt->fetchColumn();

        if (!password_verify($current, $hash)) {
            $errors['password'] = 'Your current password is not correct.';
        } elseif (strlen($new) < 8) {
            $errors['password'] = 'The new password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $errors['password'] = 'The new passwords do not match.';
        } else {
            $update = db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($new, PASSWORD_DEFAULT), (int) $_SESSION['admin']['id']]);
            flash('success', 'Your password was changed.');
            redirect('admin/settings.php');
        }
    } else {
        $allowed = [];
        foreach ($fields as $group) {
            foreach (array_keys($group['items']) as $key) {
                $allowed[] = $key;
            }
        }

        try {
            $stmt = db()->prepare(
                'INSERT INTO site_settings (setting_key, setting_value, setting_group)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );

            foreach ($allowed as $key) {
                if (!array_key_exists($key, $_POST)) {
                    continue;
                }
                $value = trim((string) $_POST[$key]);
                if ($key === 'hours') {
                    $value = strip_tags($value, '<br>');
                }
                if ($key === 'whatsapp_number') {
                    $value = preg_replace('/\D+/', '', $value) ?? '';
                }
                $group = 'general';
                foreach ($fields as $groupKey => $groupData) {
                    if (array_key_exists($key, $groupData['items'])) {
                        $group = $groupKey;
                        break;
                    }
                }
                $stmt->execute([$key, $value, $group]);
            }

            flash('success', 'Website settings saved.');
            redirect('admin/settings.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Could not save settings. ' . (APP_DEBUG ? $e->getMessage() : '');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if (isset($errors['form'])): ?>
    <div class="admin-flash admin-flash--error"><?= e($errors['form']) ?></div>
<?php endif; ?>

<form method="post" action="<?= url('admin/settings.php') ?>" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="settings">

    <div class="admin-settings-stack">
        <?php foreach ($fields as $groupKey => $group): ?>
            <section class="admin-panel">
                <header class="admin-panel-head">
                    <h2><span class="admin-panel-icon"><?= e($group['icon']) ?></span> <?= e($group['label']) ?></h2>
                </header>

                <div class="admin-field-row">
                    <?php foreach ($group['items'] as $key => $meta): ?>
                        <?php
                        $value = setting($key, '');
                        $full = in_array($meta['type'], ['textarea'], true) || in_array($key, ['map_embed', 'address'], true);
                        $inputId = 'setting_' . $key;
                        ?>
                        <div class="admin-field <?= $full ? 'admin-field--full' : '' ?>">
                            <label for="<?= e($inputId) ?>"><?= e($meta['label']) ?></label>
                            <?php if ($meta['type'] === 'textarea'): ?>
                                <textarea id="<?= e($inputId) ?>" name="<?= e($key) ?>" rows="<?= $key === 'address' ? 2 : 3 ?>"><?= e($value) ?></textarea>
                            <?php else: ?>
                                <input type="<?= e($meta['type']) ?>" id="<?= e($inputId) ?>" name="<?= e($key) ?>" value="<?= e($value) ?>">
                            <?php endif; ?>
                            <?php if (!empty($meta['hint'])): ?><span class="admin-hint"><?= e($meta['hint']) ?></span><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <div class="admin-sticky-save">
        <button class="admin-btn admin-btn--gold" type="submit">Save all settings</button>
        <a class="admin-btn admin-btn--ghost" href="<?= url('index.php') ?>" target="_blank" rel="noopener">Preview website</a>
    </div>
</form>

<section class="admin-panel" style="margin-top:26px;">
    <header class="admin-panel-head">
        <div>
            <h2>Change admin password</h2>
            <p class="admin-muted">Use a strong password with letters, numbers and symbols.</p>
        </div>
    </header>

    <?php if (isset($errors['password'])): ?>
        <div class="admin-flash admin-flash--error"><?= e($errors['password']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('admin/settings.php') ?>" class="admin-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="password">
        <div class="admin-field-row">
            <div class="admin-field">
                <label for="current_password">Current password</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
            </div>
            <div class="admin-field">
                <label for="new_password">New password</label>
                <input type="password" id="new_password" name="new_password" minlength="8" required autocomplete="new-password">
            </div>
            <div class="admin-field">
                <label for="confirm_password">Confirm new password</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="8" required autocomplete="new-password">
            </div>
        </div>
        <button class="admin-btn admin-btn--outline" type="submit">Update password</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
