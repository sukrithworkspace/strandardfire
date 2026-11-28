<?php
/**
 * Admin — categories (add, edit, delete).
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Categories';
$admin_page = 'categories';
$errors = [];

$editId = (int) ($_GET['edit'] ?? 0);
$editing = [
    'id' => 0,
    'name' => '',
    'slug' => '',
    'short_description' => '',
    'long_description' => '',
    'image' => '',
    'sort_order' => 9,
    'is_active' => 1,
];

if ($editId > 0) {
    $stmt = db()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $row = $stmt->fetch();
    if ($row) {
        $editing = $row;
    } else {
        flash('error', 'That category could not be found.');
        redirect('admin/categories.php');
    }
}

/** Create a slug that is unique in the categories table. */
function unique_category_slug(string $slug, int $excludeId = 0): string
{
    $base = $slug;
    $suffix = 1;
    do {
        $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $excludeId]);
        $exists = (int) $stmt->fetchColumn() > 0;
        if ($exists) {
            $suffix++;
            $slug = $base . '-' . $suffix;
        }
    } while ($exists);
    return $slug;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string) ($_POST['action'] ?? 'save');

    if ($action === 'delete') {
        $deleteId = (int) ($_POST['id'] ?? 0);
        $check = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $check->execute([$deleteId]);
        $count = (int) $check->fetchColumn();

        if ($count > 0) {
            flash('error', 'Move or delete the ' . $count . ' products in this category first.');
        } else {
            $stmt = db()->prepare('SELECT name, image FROM categories WHERE id = ?');
            $stmt->execute([$deleteId]);
            $category = $stmt->fetch();
            if ($category) {
                db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$deleteId]);
                if (!empty($category['image']) && str_starts_with($category['image'], 'uploads/categories/')) {
                    delete_upload(basename($category['image']), 'categories');
                }
                flash('success', '“' . $category['name'] . '” was deleted.');
            }
        }
        redirect('admin/categories.php');
    }

    // Save (create or update).
    $id = (int) ($_POST['id'] ?? 0);
    $editing['id'] = $id;
    $editing['name'] = trim((string) ($_POST['name'] ?? ''));
    $editing['slug'] = trim((string) ($_POST['slug'] ?? ''));
    $editing['short_description'] = trim((string) ($_POST['short_description'] ?? ''));
    $editing['long_description'] = trim((string) ($_POST['long_description'] ?? ''));
    $editing['sort_order'] = (int) ($_POST['sort_order'] ?? 0);
    $editing['is_active'] = isset($_POST['is_active']) ? 1 : 0;

    if ($editing['name'] === '') {
        $errors['name'] = 'A category name is required.';
    }
    if ($editing['slug'] === '') {
        $editing['slug'] = slugify($editing['name']);
    } else {
        $editing['slug'] = slugify($editing['slug']);
    }
    $editing['slug'] = unique_category_slug($editing['slug'], $id);

    if (!empty($_FILES['image']['name'])) {
        $upload = upload_image($_FILES['image'], 'categories');
        if ($upload['ok']) {
            $editing['image'] = 'uploads/categories/' . $upload['file'];
        } else {
            $errors['image'] = $upload['error'];
        }
    }

    if (!$errors) {
        try {
            if ($id > 0) {
                $stmt = db()->prepare(
                    'UPDATE categories SET name = ?, slug = ?, short_description = ?, long_description = ?, image = ?, sort_order = ?, is_active = ?
                     WHERE id = ?'
                );
                $stmt->execute([
                    $editing['name'], $editing['slug'], $editing['short_description'], $editing['long_description'],
                    $editing['image'], $editing['sort_order'], $editing['is_active'], $id,
                ]);
                flash('success', 'Category updated.');
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO categories (name, slug, short_description, long_description, image, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $editing['name'], $editing['slug'], $editing['short_description'], $editing['long_description'],
                    $editing['image'], $editing['sort_order'], $editing['is_active'],
                ]);
                flash('success', 'Category created.');
            }
            redirect('admin/categories.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Could not save the category. ' . (APP_DEBUG ? $e->getMessage() : '');
        }
    }
}

$categories = [];
try {
    $categories = all_categories(false);
} catch (Throwable $e) {
    $categories = [];
}

require __DIR__ . '/includes/header.php';
?>

<div class="admin-grid-2 admin-grid-2--sidebar">
    <section class="admin-panel">
        <header class="admin-panel-head">
            <h2>Collections</h2>
            <p class="admin-muted"><?= count($categories) ?> categories</p>
        </header>

        <div class="admin-table-wrap">
            <table class="admin-table admin-table--categories">
                <thead>
                    <tr><th>Category</th><th>Slug</th><th>Items</th><th>Order</th><th>Status</th><th class="admin-table-actions">Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <img src="<?= e(category_image_url($category['image'])) ?>" alt="" width="52" height="40" loading="lazy">
                                    <div><strong><?= e($category['name']) ?></strong><small><?= e(excerpt($category['short_description'] ?? '', 55)) ?></small></div>
                                </div>
                            </td>
                            <td><code><?= e($category['slug']) ?></code></td>
                            <td><?= (int) $category['product_count'] ?></td>
                            <td><?= (int) $category['sort_order'] ?></td>
                            <td><span class="admin-pill <?= $category['is_active'] ? 'admin-pill--ok' : 'admin-pill--off' ?>"><?= $category['is_active'] ? 'Active' : 'Hidden' ?></span></td>
                            <td class="admin-table-actions">
                                <a class="admin-icon-link" href="<?= url('admin/categories.php?edit=' . (int) $category['id']) ?>" title="Edit" aria-label="Edit <?= e($category['name']) ?>">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16zM17 3l4 4-2 2-4-4z"/></svg>
                                </a>
                                <form method="post" action="<?= url('admin/categories.php') ?>" class="inline-form"
                                      data-confirm="Delete “<?= e($category['name']) ?>”?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                    <button class="admin-icon-link admin-icon-link--danger" type="submit" title="Delete" aria-label="Delete <?= e($category['name']) ?>">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l-1 14H7zM9 4h6l1 2H8zM4 7h16v2H4z"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel">
        <header class="admin-panel-head">
            <h2><?= $editing['id'] ? 'Edit category' : 'Add category' ?></h2>
            <?php if ($editing['id']): ?>
                <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= url('admin/categories.php') ?>">Cancel</a>
            <?php endif; ?>
        </header>

        <?php if (!empty($errors['form'])): ?>
            <div class="admin-flash admin-flash--error"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('admin/categories.php') ?>" enctype="multipart/form-data" class="admin-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">

            <div class="admin-field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Name <span>*</span></label>
                <input type="text" id="name" name="name" value="<?= e($editing['name']) ?>" maxlength="120" required>
                <?php if (isset($errors['name'])): ?><span class="admin-error"><?= e($errors['name']) ?></span><?php endif; ?>
            </div>

            <div class="admin-field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="<?= e($editing['slug']) ?>" maxlength="140" placeholder="auto-generated">
            </div>

            <div class="admin-field">
                <label for="short_description">Short description</label>
                <textarea id="short_description" name="short_description" rows="2" maxlength="255"><?= e($editing['short_description'] ?? '') ?></textarea>
                <span class="admin-hint">Used on category cards (1–2 lines).</span>
            </div>

            <div class="admin-field">
                <label for="long_description">Long description</label>
                <textarea id="long_description" name="long_description" rows="5"><?= e($editing['long_description'] ?? '') ?></textarea>
            </div>

            <div class="admin-field-row">
                <div class="admin-field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int) $editing['sort_order'] ?>">
                </div>
                <div class="admin-field">
                    <label for="image">Artwork</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="catPreview">
                </div>
            </div>

            <?php if (!empty($editing['image'])): ?>
                <div class="admin-image-preview">
                    <img src="<?= e(category_image_url($editing['image'])) ?>" alt="Current category artwork">
                </div>
            <?php endif; ?>
            <div class="admin-image-preview" id="catPreviewWrap" hidden>
                <img id="catPreview" src="" alt="New category artwork preview">
            </div>

            <label class="admin-check">
                <input type="checkbox" name="is_active" value="1" <?= $editing['is_active'] ? 'checked' : '' ?>>
                <span><strong>Visible on website</strong></span>
            </label>

            <button class="admin-btn admin-btn--gold admin-btn--block" type="submit"><?= $editing['id'] ? 'Save category' : 'Create category' ?></button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
