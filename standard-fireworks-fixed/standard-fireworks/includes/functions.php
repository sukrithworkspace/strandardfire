<?php
/**
 * Shared helper functions used by the storefront and the admin panel.
 */

declare(strict_types=1);

/* ------------------------------------------------------------------ *
 |  Output & URLs
 * ------------------------------------------------------------------ */

/** Escape any value for safe HTML output. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build an absolute app URL, e.g. url('shop.php'). */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Build a URL inside /assets, e.g. asset('css/style.css'). */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** Redirect inside the app and stop. */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Current page file name, e.g. shop.php */
function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '');
}

/** Add class="active" to the current navigation item. */
function nav_active(string ...$pages): string
{
    return in_array(current_page(), $pages, true) ? ' active' : '';
}

/* ------------------------------------------------------------------ *
 |  Formatting
 * ------------------------------------------------------------------ */

function money(float|int|string|null $amount): string
{
    return '₹' . number_format((float) $amount, 0);
}

function excerpt(?string $text, int $length = 120): string
{
    $text = trim(strip_tags((string) $text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length - 1)) . '…';
}

/** URL friendly slug from a product/category name. */
function slugify(string $text): string
{
    $text = trim(mb_strtolower($text));
    $text = str_replace(['&', '/', '+', '#', '@'], [' and ', '-', '-', '', ''], $text);
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . random_int(1000, 9999);
}

/* ------------------------------------------------------------------ *
 |  Settings (site_settings table)
 * ------------------------------------------------------------------ */

function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query('SELECT setting_key, setting_value FROM site_settings') as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            // The site still renders with defaults before the database is imported.
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings();
    return isset($all[$key]) && $all[$key] !== '' ? $all[$key] : $default;
}

function whatsapp_number(): string
{
    return preg_replace('/\D+/', '', setting('whatsapp_number', '919000000000')) ?: '919000000000';
}

function whatsapp_link(string $message = ''): string
{
    $message = $message !== '' ? $message : setting(
        'whatsapp_message',
        'Hello Standard Fireworks! I would like to enquire about your 2026 collection.'
    );
    return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode($message);
}

/* ------------------------------------------------------------------ *
 |  Images
 * ------------------------------------------------------------------ */

/** Public URL for a stored raster upload. */
function upload_url(string $file, string $type = 'products'): string
{
    return url('assets/uploads/' . $type . '/' . rawurlencode($file));
}

/** Category artwork URL (stored relative to /assets/images). */
function category_image_url(?string $image): string
{
    $fallback = 'assets/images/categories/sparklers.svg';
    if (!$image) {
        return url($fallback);
    }
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    // Admin uploads are stored relative to /assets (e.g. uploads/categories/x.jpg).
    if (str_starts_with($image, 'uploads/')) {
        return url('assets/' . ltrim($image, '/'));
    }
    return url('assets/images/' . ltrim($image, '/'));
}

/** Resolve the best available image for a product row. */
function product_image_url(array $product): string
{
    if (!empty($product['image'])) {
        $path = APP_PATH . '/assets/uploads/products/' . $product['image'];
        if (is_file($path)) {
            return upload_url($product['image']);
        }
    }
    if (!empty($product['category_image'])) {
        return category_image_url($product['category_image']);
    }
    return category_image_url(null);
}

/** Resolve the best available image for a gallery row. */
function gallery_image_url(array $image): string
{
    $file = (string) ($image['image'] ?? '');
    if ($file === '') {
        return category_image_url(null);
    }
    if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
        return $file;
    }
    if (is_file(APP_PATH . '/assets/uploads/gallery/' . $file)) {
        return upload_url($file, 'gallery');
    }
    if (str_starts_with($file, 'gallery/')) {
        return url('assets/images/' . ltrim($file, '/'));
    }
    return url('assets/images/gallery/' . ltrim($file, '/'));
}

/* ------------------------------------------------------------------ *
 |  CSRF + flash messages
 * ------------------------------------------------------------------ */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(?string $token): bool
{
    return is_string($token) && $token !== ''
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function verify_csrf(): bool
{
    return verify_csrf_token($_POST['csrf_token'] ?? null);
}

function require_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf()) {
        http_response_code(419);
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/* ------------------------------------------------------------------ *
 |  Auth
 * ------------------------------------------------------------------ */

function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function is_admin(): bool
{
    return !empty($_SESSION['admin']['id']);
}

/* ------------------------------------------------------------------ *
 |  Images uploads
 * ------------------------------------------------------------------ */

/**
 * Validate and store an uploaded image.
 *
 * @return array{ok:bool,file:string,error:string}
 */
function upload_image(array $file, string $folder): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'file' => '', 'error' => 'No file selected.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'file' => '', 'error' => 'Upload failed (code ' . (int) $file['error'] . ').'];
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'file' => '', 'error' => 'Invalid upload.'];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'file' => '', 'error' => 'Image must be smaller than 5 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'file' => '', 'error' => 'Use a JPG, PNG, WEBP or GIF image.'];
    }

    // Extra sanity check: the file must decode as an image.
    if (@getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'file' => '', 'error' => 'The file is not a valid image.'];
    }

    $folder = trim($folder, '/');
    $targetDir = APP_PATH . '/assets/uploads/' . $folder;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        return ['ok' => false, 'file' => '', 'error' => 'Upload folder is not writable.'];
    }

    $base = pathinfo($file['name'], PATHINFO_FILENAME);
    $base = substr(slugify($base), 0, 60);
    $name = $base . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $name)) {
        return ['ok' => false, 'file' => '', 'error' => 'Could not save the uploaded file.'];
    }

    return ['ok' => true, 'file' => $name, 'error' => ''];
}

/** Delete an uploaded image if it exists inside the uploads folder. */
function delete_upload(?string $file, string $folder): void
{
    if (!$file) {
        return;
    }
    $path = APP_PATH . '/assets/uploads/' . trim($folder, '/') . '/' . basename($file);
    if (is_file($path)) {
        @unlink($path);
    }
}

/* ------------------------------------------------------------------ *
 |  Catalogue queries
 * ------------------------------------------------------------------ */

function product_select_sql(): string
{
    return 'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.image AS category_image
            FROM products p
            INNER JOIN categories c ON c.id = p.category_id';
}

function find_product_by_slug(string $slug): ?array
{
    $stmt = db()->prepare(product_select_sql() . ' WHERE p.slug = ? AND p.is_active = 1 LIMIT 1');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function related_products(array $product, int $limit = 4): array
{
    $stmt = db()->prepare(
        product_select_sql() . ' WHERE p.category_id = ? AND p.id <> ? AND p.is_active = 1
         ORDER BY p.is_featured DESC, p.sort_order ASC LIMIT ' . (int) $limit
    );
    $stmt->execute([(int) $product['category_id'], (int) $product['id']]);
    return $stmt->fetchAll();
}

function all_categories(bool $activeOnly = true): array
{
    $sql = 'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
            FROM categories c';
    if ($activeOnly) {
        $sql .= ' WHERE c.is_active = 1';
    }
    $sql .= ' ORDER BY c.sort_order ASC, c.name ASC';
    return db()->query($sql)->fetchAll();
}

/** A sensible short description for a product that has none stored. */
function product_summary(array $product): string
{
    if (!empty($product['description'])) {
        return (string) $product['description'];
    }

    $category = (string) ($product['category_name'] ?? 'Fireworks');
    $pack = trim((string) ($product['pack_size'] ?? ''));
    $packText = $pack !== '' ? $pack . ' per box' : 'available by the box';

    $lines = [
        'Sparklers'      => 'A hand-held classic from the Standard collection. Light it, hold it at arm\'s length and watch steady golden sparks write light in the air.',
        'Flower Pots'    => 'A traditional ground fountain that blooms upward in a shower of golden sparks — the perfect opening act for any celebration.',
        'Ground Chakkars'=> 'A spinning ground wheel that traces bright rings of colour across the floor and fills the air with movement.',
        'Fountains'      => 'A colour-rich fountain that builds into an elegant, long-lasting shower of light. Ideal for courtyards and family gatherings.',
        'Rockets'        => 'A high-flying rocket that whistles skyward before breaking into colour high above the crowd.',
        'Aerial Shots'   => 'A multi-shot aerial cake that lifts a sequence of colours and effects into the sky — the centrepiece of the evening.',
        'Gift Boxes'     => 'A curated assortment box packed with a complete evening of sparkle, colour and sound for the whole family.',
        'Fancy Novelties'=> 'A playful novelty item from the Standard range — colour, movement and surprise in one compact package.',
    ];

    $base = $lines[$category] ?? 'A quality fireworks item from the Standard 2026 collection.';
    return $base . ' Pack: ' . $packText . '.';
}

/* ------------------------------------------------------------------ *
 |  Pagination helper
 * ------------------------------------------------------------------ */

function paginate(int $page, int $perPage, int $total): array
{
    $pages = max(1, (int) ceil($total / max(1, $perPage)));
    $page = max(1, min($page, $pages));

    return [
        'page'     => $page,
        'pages'    => $pages,
        'per_page' => $perPage,
        'offset'   => ($page - 1) * $perPage,
        'total'    => $total,
    ];
}

/** Build a query string preserving current filters. */
function query_with(array $changes): string
{
    $query = array_merge($_GET, $changes);
    $query = array_filter($query, static fn ($value) => $value !== '' && $value !== null);
    return $query ? '?' . http_build_query($query) : '';
}

/* ------------------------------------------------------------------ *
 |  Shopping cart (session based)
 * ------------------------------------------------------------------ */

/** Raw cart map: [product_id => qty]. */
function cart_raw(): array
{
    $raw = $_SESSION['cart'] ?? [];
    return is_array($raw) ? $raw : [];
}

function cart_add(int $productId, int $qty = 1): bool
{
    $productId = (int) $productId;
    $qty = max(1, min(99, (int) $qty));

    if ($productId <= 0) {
        return false;
    }

    $stmt = db()->prepare('SELECT id FROM products WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$productId]);
    if (!$stmt->fetchColumn()) {
        return false;
    }

    $cart = cart_raw();
    $cart[$productId] = min(99, (int) ($cart[$productId] ?? 0) + $qty);
    $_SESSION['cart'] = $cart;

    return true;
}

function cart_update(int $productId, int $qty): void
{
    $cart = cart_raw();
    $productId = (int) $productId;
    $qty = (int) $qty;

    if ($qty <= 0) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = min(99, $qty);
    }

    $_SESSION['cart'] = $cart;
}

function cart_remove(int $productId): void
{
    $cart = cart_raw();
    unset($cart[(int) $productId]);
    $_SESSION['cart'] = $cart;
}

function cart_clear(): void
{
    unset($_SESSION['cart']);
}

function cart_count(): int
{
    $count = 0;
    foreach (cart_raw() as $qty) {
        $count += max(0, (int) $qty);
    }
    return $count;
}

/**
 * Hydrated cart rows, with qty and line totals.
 * Stale or hidden products are silently dropped from the session.
 */
function cart_items(): array
{
    $raw = cart_raw();
    if (!$raw) {
        return [];
    }

    $ids = array_values(array_filter(array_map('intval', array_keys($raw)), static fn ($id) => $id > 0));
    if (!$ids) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare(
        product_select_sql() . ' WHERE p.id IN (' . $placeholders . ') AND p.is_active = 1'
    );
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();

    $items = [];
    $found = [];
    foreach ($rows as $row) {
        $id = (int) $row['id'];
        $found[] = $id;
        $qty = max(1, min(99, (int) ($raw[$id] ?? 1)));
        $row['qty'] = $qty;
        $row['line_total'] = $qty * (float) $row['price'];
        $items[] = $row;
    }

    // Drop products that no longer exist or were hidden in the admin panel.
    $stale = array_diff($ids, $found);
    if ($stale) {
        $cart = cart_raw();
        foreach ($stale as $id) {
            unset($cart[$id]);
        }
        $_SESSION['cart'] = $cart;
    }

    usort($items, static fn ($a, $b) => strcmp((string) $a['name'], (string) $b['name']));

    return $items;
}

function cart_subtotal(): float
{
    $total = 0.0;
    foreach (cart_items() as $item) {
        $total += (float) $item['line_total'];
    }
    return $total;
}

/* ------------------------------------------------------------------ *
 |  Purchase requests (orders)
 * ------------------------------------------------------------------ */

function order_statuses(): array
{
    return [
        'new'       => 'New request',
        'confirmed' => 'Confirmed',
        'packed'    => 'Packed',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];
}

function order_status_label(string $status): string
{
    return order_statuses()[$status] ?? 'New request';
}

function order_status_class(string $status): string
{
    return 'status-' . preg_replace('/[^a-z]/', '', strtolower($status));
}

/** Short, human-friendly order reference, e.g. SF26-7K2M9Q. */
function generate_order_ref(): string
{
    for ($i = 0; $i < 6; $i++) {
        $ref = 'SF' . date('y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = db()->prepare('SELECT COUNT(*) FROM orders WHERE order_ref = ?');
        $stmt->execute([$ref]);
        if (!(int) $stmt->fetchColumn()) {
            return $ref;
        }
    }
    return 'SF' . date('ymdHis') . random_int(10, 99);
}

/**
 * Persist a purchase request and its line items in one transaction.
 *
 * @return array{id:int,ref:string}
 */
function create_order(array $data, array $items): array
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $ref = generate_order_ref();

        $stmt = $pdo->prepare(
            'INSERT INTO orders
                (order_ref, customer_name, phone, email, address, city, pincode,
                 delivery_date, notes, subtotal, total, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) $item['line_total'];
        }

        $stmt->execute([
            $ref,
            (string) $data['customer_name'],
            (string) $data['phone'],
            $data['email'] !== '' ? (string) $data['email'] : null,
            (string) $data['address'],
            (string) $data['city'],
            (string) $data['pincode'],
            $data['delivery_date'] !== '' ? (string) $data['delivery_date'] : null,
            $data['notes'] !== '' ? (string) $data['notes'] : null,
            $subtotal,
            $subtotal,
            'new',
        ]);

        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items
                (order_id, product_id, product_name, pack_size, unit_price, qty, line_total)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($items as $item) {
            $itemStmt->execute([
                $orderId,
                (int) $item['id'],
                (string) $item['name'],
                $item['pack_size'] !== null ? (string) $item['pack_size'] : null,
                (float) $item['price'],
                (int) $item['qty'],
                (float) $item['line_total'],
            ]);
        }

        $pdo->commit();

        return ['id' => $orderId, 'ref' => $ref];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function find_order_by_ref(string $ref): ?array
{
    $stmt = db()->prepare('SELECT * FROM orders WHERE order_ref = ? LIMIT 1');
    $stmt->execute([$ref]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function find_order(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function order_items(int $orderId): array
{
    $stmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

/** Plain-text order summary used for the WhatsApp confirmation button. */
function order_whatsapp_message(array $order, array $items): string
{
    $lines = [
        'Hello Standard Fireworks! I have placed a purchase request.',
        'Reference: ' . $order['order_ref'],
        'Name: ' . $order['customer_name'],
        'Phone: ' . $order['phone'],
        '',
        'Items:',
    ];

    foreach ($items as $item) {
        $lines[] = '• ' . $item['product_name'] . ' × ' . (int) $item['qty']
            . ' — ' . money($item['line_total']);
    }

    $lines[] = '';
    $lines[] = 'Total: ' . money($order['total']);
    $lines[] = 'Deliver to: ' . $order['address'] . ', ' . $order['city'] . ' ' . $order['pincode'];

    if (!empty($order['delivery_date'])) {
        $lines[] = 'Preferred date: ' . date('d M Y', strtotime((string) $order['delivery_date']));
    }

    return implode("\n", $lines);
}

function order_whatsapp_link(array $order, array $items): string
{
    return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode(order_whatsapp_message($order, $items));
}

/** Restrict a post-action redirect to a local page path. */
function safe_local_path(?string $path, string $fallback = 'cart.php'): string
{
    $path = trim((string) $path);
    if ($path === '' || preg_match('#^(?:[a-z]+:)?//#i', $path) || str_contains($path, '\\')) {
        return $fallback;
    }
    if (!preg_match('/^[a-z0-9\-_]+\.php(?:\?[^\s#]*)?$/i', $path)) {
        return $fallback;
    }
    return $path;
}
