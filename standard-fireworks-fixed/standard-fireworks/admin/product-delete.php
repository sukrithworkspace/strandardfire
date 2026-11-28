<?php
/**
 * Admin — delete a product (POST only).
 */
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/products.php');
}

require_csrf();

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    flash('error', 'Invalid product.');
    redirect('admin/products.php');
}

try {
    $stmt = db()->prepare('SELECT name, image FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        flash('error', 'That product no longer exists.');
        redirect('admin/products.php');
    }

    $delete = db()->prepare('DELETE FROM products WHERE id = ?');
    $delete->execute([$id]);

    delete_upload($product['image'] ?? null, 'products');

    flash('success', '“' . $product['name'] . '” was deleted from the catalogue.');
} catch (Throwable $e) {
    flash('error', 'The product could not be deleted.');
}

redirect('admin/products.php');
