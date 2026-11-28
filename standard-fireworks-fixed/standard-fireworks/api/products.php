<?php
/**
 * JSON API — filtered catalogue listing (used by the shop page).
 */
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$q       = trim((string) ($_GET['q'] ?? ''));
$catSlug = trim((string) ($_GET['category'] ?? ''));
$sortKey = (string) ($_GET['sort'] ?? 'featured');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = min(24, max(1, (int) ($_GET['per_page'] ?? 12)));

$orderSql = [
    'featured'   => 'p.is_featured DESC, p.sort_order ASC, p.name ASC',
    'name-asc'   => 'p.name ASC',
    'price-asc'  => 'p.price ASC, p.name ASC',
    'price-desc' => 'p.price DESC, p.name ASC',
    'newest'     => 'p.id DESC',
][$sortKey] ?? 'p.is_featured DESC, p.sort_order ASC, p.name ASC';

try {
    $where = ['p.is_active = 1'];
    $params = [];

    if ($q !== '') {
        $where[] = '(p.name LIKE ? OR p.tamil_name LIKE ? OR c.name LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like);
    }
    if ($catSlug !== '') {
        $where[] = 'c.slug = ?';
        $params[] = $catSlug;
    }

    $whereSql = implode(' AND ', $where);

    $countStmt = db()->prepare(
        'SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE ' . $whereSql
    );
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $pager = paginate($page, $perPage, $total);

    $stmt = db()->prepare(
        product_select_sql() . ' WHERE ' . $whereSql .
        ' ORDER BY ' . $orderSql .
        ' LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
    );
    $stmt->execute($params);

    $items = [];
    foreach ($stmt->fetchAll() as $row) {
        $items[] = [
            'id'            => (int) $row['id'],
            'name'          => $row['name'],
            'tamil_name'    => $row['tamil_name'],
            'slug'          => $row['slug'],
            'category_name' => $row['category_name'],
            'category_slug' => $row['category_slug'],
            'pack_size'     => $row['pack_size'],
            'price'         => (float) $row['price'],
            'is_featured'   => (bool) $row['is_featured'],
            'image'         => product_image_url($row),
            'description'   => product_summary($row),
        ];
    }

    echo json_encode([
        'items' => $items,
        'total' => $total,
        'page'  => $pager['page'],
        'pages' => $pager['pages'],
        'has_more' => $pager['page'] < $pager['pages'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to load products.',
        'debug' => APP_DEBUG ? $e->getMessage() : null,
    ]);
}
