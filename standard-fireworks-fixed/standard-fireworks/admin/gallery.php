<?php
/**
 * Admin — gallery management.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Gallery';
$admin_page = 'gallery';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string) ($_POST['action'] ?? 'upload');

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT title, image FROM gallery WHERE id = ?');
        $stmt->execute([$id]);
        $image = $stmt->fetch();

        if ($image) {
            db()->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
            delete_upload(basename($image['image']), 'gallery');
            flash('success', '“' . $image['title'] . '” was removed from the gallery.');
        }
        redirect('admin/gallery.php');
    }

    if ($action === 'toggle') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->prepare('UPDATE gallery SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
        flash('success', 'Visibility updated.');
        redirect('admin/gallery.php');
    }

    // Upload.
    $title = trim((string) ($_POST['title'] ?? ''));
    $tag = trim((string) ($_POST['tag'] ?? 'Celebration'));

    if ($title === '') {
        $errors['title'] = 'Give the image a title.';
    }
    if ($tag === '') {
        $tag = 'Celebration';
    }

    if (empty($_FILES['image']['name'])) {
        $errors['image'] = 'Choose an image to upload.';
    } else {
        $upload = upload_image($_FILES['image'], 'gallery');
        if (!$upload['ok']) {
            $errors['image'] = $upload['error'];
        }
    }

    if (!$errors) {
        try {
            $max = (int) db()->query('SELECT COALESCE(MAX(sort_order), 0) FROM gallery')->fetchColumn();
            $stmt = db()->prepare(
                'INSERT INTO gallery (title, image, tag, sort_order, is_active) VALUES (?, ?, ?, ?, 1)'
            );
            $stmt->execute([$title, $upload['file'], $tag, $max + 1]);
            flash('success', 'Image added to the gallery.');
            redirect('admin/gallery.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Could not save the image. ' . (APP_DEBUG ? $e->getMessage() : '');
        }
    }
}

try {
    $images = db()->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC')->fetchAll();
    $tags = db()->query('SELECT DISTINCT tag FROM gallery WHERE tag IS NOT NULL AND tag <> "" ORDER BY tag')->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    $images = [];
    $tags = [];
}

require __DIR__ . '/includes/header.php';
?>

<div class="admin-grid-2 admin-grid-2--sidebar">
    <section class="admin-panel">
        <header class="admin-panel-head">
            <h2>Gallery images</h2>
            <p class="admin-muted"><?= count($images) ?> images · click an image to open it full size.</p>
        </header>

        <?php if ($images): ?>
            <div class="admin-gallery-grid">
                <?php foreach ($images as $image): ?>
                    <figure class="admin-gallery-item">
                        <a href="<?= e(gallery_image_url($image)) ?>" target="_blank" rel="noopener">
                            <img src="<?= e(gallery_image_url($image)) ?>" alt="<?= e($image['title']) ?>" loading="lazy">
                        </a>
                        <figcaption>
                            <div>
                                <strong><?= e($image['title']) ?></strong>
                                <small><?= e($image['tag'] ?? 'Uncategorised') ?></small>
                            </div>
                            <div class="admin-gallery-actions">
                                <form method="post" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                                    <button class="admin-icon-link <?= $image['is_active'] ? '' : 'is-off' ?>" type="submit" title="Toggle visibility" aria-label="Toggle visibility">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5 0 9 4.5 10 7-1 2.5-5 7-10 7S3 14.5 2 12c1-2.5 5-7 10-7zm0 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
                                    </button>
                                </form>
                                <form method="post" class="inline-form" data-confirm="Remove “<?= e($image['title']) ?>” from the gallery?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                                    <button class="admin-icon-link admin-icon-link--danger" type="submit" title="Delete" aria-label="Delete image">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l-1 14H7zM9 4h6l1 2H8zM4 7h16v2H4z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="admin-empty">The gallery is empty. Upload your first image using the form.</p>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <header class="admin-panel-head"><h2>Upload image</h2></header>

        <?php if (!empty($errors['form'])): ?>
            <div class="admin-flash admin-flash--error"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('admin/gallery.php') ?>" enctype="multipart/form-data" class="admin-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="upload">

            <div class="admin-field <?= isset($errors['title']) ? 'has-error' : '' ?>">
                <label for="title">Title <span>*</span></label>
                <input type="text" id="title" name="title" maxlength="160" required placeholder="e.g. Golden Chrysanthemum">
                <?php if (isset($errors['title'])): ?><span class="admin-error"><?= e($errors['title']) ?></span><?php endif; ?>
            </div>

            <div class="admin-field">
                <label for="tag">Tag</label>
                <input type="text" id="tag" name="tag" list="galleryTags" maxlength="60" value="Celebration">
                <datalist id="galleryTags">
                    <?php foreach (['Aerial', 'Sparklers', 'Fountains', 'Ground', 'Celebration'] as $suggested): ?>
                        <option value="<?= e($suggested) ?>"></option>
                    <?php endforeach; ?>
                    <?php foreach ($tags as $tag): ?><option value="<?= e($tag) ?>"></option><?php endforeach; ?>
                </datalist>
                <span class="admin-hint">Used for the gallery filter chips.</span>
            </div>

            <div class="admin-field <?= isset($errors['image']) ? 'has-error' : '' ?>">
                <label for="image">Image <span>*</span></label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required data-preview="galleryPreview">
                <?php if (isset($errors['image'])): ?><span class="admin-error"><?= e($errors['image']) ?></span><?php endif; ?>
                <span class="admin-hint">JPG, PNG, WEBP or GIF · max 5 MB.</span>
            </div>

            <div class="admin-image-preview" id="galleryPreviewWrap" hidden>
                <img id="galleryPreview" src="" alt="Selected image preview">
            </div>

            <button class="admin-btn admin-btn--gold admin-btn--block" type="submit">Upload to gallery</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
