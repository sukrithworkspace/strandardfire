<?php
/**
 * JSON API — single product (quick view modal).
 */
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$slug = trim((string) ($_GET['slug'] ?? ''));

if ($slug === '') {
    http_response_code(400);
    echo json_encode(['error' => 'A product slug is required.']);
    exit;
}

try {
    $product = find_product_by_slug($slug);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found.']);
        exit;
    }

    echo json_encode([
        'id'            => (int) $product['id'],
        'name'          => $product['name'],
        'tamil_name'    => $product['tamil_name'],
        'slug'          => $product['slug'],
        'category_name' => $product['category_name'],
        'category_slug' => $product['category_slug'],
        'pack_size'     => $product['pack_size'],
        'price'         => (float) $product['price'],
        'description'   => product_summary($product),
        'image'         => product_image_url($product),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to load this product.',
        'debug' => APP_DEBUG ? $e->getMessage() : null,
    ]);
}
