<?php
/**
 * JSON cart endpoint — used by the add-to-cart buttons and the assistant.
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$payload = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$token = $payload['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
if (!verify_csrf_token(is_string($token) ? $token : null)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'error' => 'Your session expired. Please refresh the page.']);
    exit;
}

$action = (string) ($payload['action'] ?? 'add');
$id = (int) ($payload['id'] ?? 0);
$qty = max(1, min(99, (int) ($payload['qty'] ?? 1)));
$message = '';

try {
    switch ($action) {
        case 'add':
            if (!cart_add($id, $qty)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'error' => 'That item is not available right now.']);
                exit;
            }
            $message = 'Added to your cart.';
            break;

        case 'update':
            cart_update($id, (int) ($payload['qty'] ?? 1));
            $message = 'Cart updated.';
            break;

        case 'remove':
            cart_remove($id);
            $message = 'Item removed.';
            break;

        case 'clear':
            cart_clear();
            $message = 'Cart cleared.';
            break;

        default:
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Unknown cart action.']);
            exit;
    }

    echo json_encode([
        'ok'                => true,
        'message'           => $message,
        'count'             => cart_count(),
        'subtotal'          => cart_subtotal(),
        'subtotal_formatted'=> money(cart_subtotal()),
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'Could not update the cart. Please try again.',
        'debug' => APP_DEBUG ? $e->getMessage() : null,
    ]);
}
