<?php
/**
 * Admin — create / edit a product.
 */
require_once __DIR__ . '/includes/auth.php';

$admin_title = 'Add Product';
$admin_page = 'products';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit = $id > 0;

$categories = all_categories(false);

$product = [
    'id' => 0,
    'category_id' => $categories ? (int) $categories[0]['id'] : 0,
    'name' => '',
    'tamil_name' => '',
    'slug' => '',
    'pack_size' => '',
    'price' => '',
    'description' => '',
    'image' => null,
    'is_featured' => 0,
    'is_active' => 1,
    'sort_order' => 0,
];

if ($isEdit) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $found = $stmt->fetch();

    if (!$found) {
        flash('error', 'That product could not be found.');
        redirect('admin/products.php');
    }
    $product = $found;
    $admin_title = 'Edit Product';
}

$errors = [];
$oldImage = $product['image'];

/** Make a slug unique across the products table. */
function unique_product_slug(string $slug, int $excludeId = 0): string
{
    $base = $slug;
    $suffix = 1;

    do {
        $stmt = db()->prepare('SELECT COUNT(*) FROM products WHERE slug = ? AND id <> ?');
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

    $product['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $product['name'] = trim((string) ($_POST['name'] ?? ''));
    $product['tamil_name'] = trim((string) ($_POST['tamil_name'] ?? ''));
    $product['slug'] = trim((string) ($_POST['slug'] ?? ''));
    $product['pack_size'] = trim((string) ($_POST['pack_size'] ?? ''));
    $product['price'] = $_POST['price'] ?? '';
    $product['description'] = trim((string) ($_POST['description'] ?? ''));
    $product['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $product['is_active'] = isset($_POST['is_active']) ? 1 : 0;
    $product['sort_order'] = (int) ($_POST['sort_order'] ?? 0);

    if ($product['name'] === '') {
        $errors['name'] = 'A product name is required.';
    } elseif (mb_strlen($product['name']) > 180) {
        $errors['name'] = 'Keep the name under 180 characters.';
    }

    if ($product['category_id'] <= 0) {
        $errors['category_id'] = 'Choose a category.';
    } else {
        $check = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $check->execute([$product['category_id']]);
        if ((int) $check->fetchColumn() === 0) {
            $errors['category_id'] = 'That category does not exist.';
        }
    }

    if (!is_numeric($product['price']) || (float) $product['price'] < 0) {
        $errors['price'] = 'Enter a valid price (0 or more).';
    }

    if ($product['slug'] === '') {
        $product['slug'] = slugify($product['name']);
    } else {
        $product['slug'] = slugify($product['slug']);
    }
    if (mb_strlen($product['slug']) > 200) {
        $product['slug'] = substr($product['slug'], 0, 200);
    }
    $product['slug'] = unique_product_slug($product['slug'], $id);

    // Optional image upload.
    $newUpload = false;
    if (!empty($_FILES['image']['name'])) {
        $upload = upload_image($_FILES['image'], 'products');
        if ($upload['ok']) {
            $product['image'] = $upload['file'];
            $newUpload = true;
        } else {
            $errors['image'] = $upload['error'];
        }
    }

    // Remove the current image when asked (and nothing new was uploaded).
    if (!$newUpload && !empty($_POST['remove_image'])) {
        $product['image'] = null;
    }

    if (!$errors) {
        try {
            if ($isEdit) {
                $stmt = db()->prepare(
                    'UPDATE products SET category_id = ?, name = ?, tamil_name = ?, slug = ?, pack_size = ?,
                     price = ?, description = ?, image = ?, is_featured = ?, is_active = ?, sort_order = ?
                     WHERE id = ?'
                );
                $stmt->execute([
                    $product['category_id'],
                    $product['name'],
                    $product['tamil_name'],
                    $product['slug'],
                    $product['pack_size'],
                    (float) $product['price'],
                    $product['description'],
                    $product['image'],
                    $product['is_featured'],
                    $product['is_active'],
                    $product['sort_order'],
                    $id,
                ]);

                if ($oldImage && $product['image'] !== $oldImage) {
                    delete_upload($oldImage, 'products');
                }
                flash('success', '“' . $product['name'] . '” was updated.');
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO products (category_id, name, tamil_name, slug, pack_size, price, description, image, is_featured, is_active, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $product['category_id'],
                    $product['name'],
                    $product['tamil_name'],
                    $product['slug'],
                    $product['pack_size'],
                    (float) $product['price'],
                    $product['description'],
                    $product['image'],
                    $product['is_featured'],
                    $product['is_active'],
                    $product['sort_order'],
                ]);
                flash('success', '“' . $product['name'] . '” was added to the catalogue.');
            }

            redirect('admin/products.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Could not save the product. ' . (APP_DEBUG ? $e->getMessage() : '');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<form class="admin-form" method="post" action="<?= url('admin/product-edit.php' . ($isEdit ? '?id=' . $id : '')) ?>" enctype="multipart/form-data" data-dirty-guard>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <div class="admin-form-grid">
        <div class="admin-panel">
            <header class="admin-panel-head">
                <h2>Product details</h2>
                <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= url('admin/products.php') ?>">← Back to list</a>
            </header>

            <?php if (!empty($errors['form'])): ?>
                <div class="admin-flash admin-flash--error"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <div class="admin-field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Product name <span>*</span></label>
                <input type="text" id="name" name="name" value="<?= e($product['name']) ?>" maxlength="180" required>
                <?php if (isset($errors['name'])): ?><span class="admin-error"><?= e($errors['name']) ?></span><?php endif; ?>
            </div>

            <div class="admin-field">
                <label for="tamil_name">Tamil name (optional)</label>
                <input type="text" id="tamil_name" name="tamil_name" value="<?= e($product['tamil_name'] ?? '') ?>" lang="ta" maxlength="220">
                <span class="admin-hint">Shown under the English name on the catalogue.</span>
            </div>

            <div class="admin-field-row">
                <div class="admin-field <?= isset($errors['category_id']) ? 'has-error' : '' ?>">
                    <label for="category_id">Category <span>*</span></label>
                    <select id="category_id" name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?><span class="admin-error"><?= e($errors['category_id']) ?></span><?php endif; ?>
                </div>

                <div class="admin-field <?= isset($errors['price']) ? 'has-error' : '' ?>">
                    <label for="price">MRP (₹) <span>*</span></label>
                    <input type="number" id="price" name="price" value="<?= e((string) $product['price']) ?>" min="0" step="0.01" required>
                    <?php if (isset($errors['price'])): ?><span class="admin-error"><?= e($errors['price']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="admin-field-row">
                <div class="admin-field">
                    <label for="pack_size">Pack size</label>
                    <input type="text" id="pack_size" name="pack_size" value="<?= e($product['pack_size'] ?? '') ?>" maxlength="80" placeholder="e.g. 10 Pcs / Box">
                </div>
                <div class="admin-field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int) $product['sort_order'] ?>" step="1">
                    <span class="admin-hint">Lower numbers appear first.</span>
                </div>
            </div>

            <div class="admin-field">
                <label for="slug">URL slug</label>
                <input type="text" id="slug" name="slug" value="<?= e($product['slug'] ?? '') ?>" maxlength="200" placeholder="auto-generated from the name">
                <span class="admin-hint">Used in <code>product.php?slug=…</code>. Leave blank to generate automatically.</span>
            </div>

            <div class="admin-field">
                <label for="description">Description (optional)</label>
                <textarea id="description" name="description" rows="6" maxlength="4000" placeholder="Leave blank to use the automatic collection description."><?= e($product['description'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="admin-form-side">
            <section class="admin-panel">
                <header class="admin-panel-head"><h2>Publish</h2></header>

                <label class="admin-check">
                    <input type="checkbox" name="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?>>
                    <span><strong>Visible in catalogue</strong><small>Uncheck to hide without deleting.</small></span>
                </label>

                <label class="admin-check">
                    <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
                    <span><strong>Featured item</strong><small>Highlighted on the home page.</small></span>
                </label>

                <button class="admin-btn admin-btn--gold admin-btn--block" type="submit">
                    <?= $isEdit ? 'Save changes' : 'Add product' ?>
                </button>
            </section>

            <section class="admin-panel">
                <header class="admin-panel-head"><h2>Image</h2></header>

                <?php if (!empty($product['image'])): ?>
                    <div class="admin-image-preview">
                        <img src="<?= e(product_image_url($product)) ?>" alt="Current product image">
                        <label class="admin-check admin-check--danger">
                            <input type="checkbox" name="remove_image" value="1">
                            <span><strong>Remove image</strong></span>
                        </label>
                    </div>
                <?php else: ?>
                    <p class="admin-muted">No custom image yet — the category artwork is used automatically.</p>
                <?php endif; ?>

                <div class="admin-field">
                    <label for="image"><?= $product['image'] ? 'Replace image' : 'Upload image' ?></label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="imagePreview">
                    <?php if (isset($errors['image'])): ?><span class="admin-error"><?= e($errors['image']) ?></span><?php endif; ?>
                    <span class="admin-hint">JPG, PNG, WEBP or GIF · max 5 MB · landscape works best.</span>
                </div>

                <div class="admin-image-preview" id="imagePreviewWrap" hidden>
                    <img id="imagePreview" src="" alt="New image preview">
                </div>
            </section>
        </div>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
