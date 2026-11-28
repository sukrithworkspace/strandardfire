<?php
/**
 * Best Friend — budget shopping assistant.
 *
 * A rule-based helper (no external AI service required) that understands a
 * budget, an occasion and a category, then builds a basket from the catalogue.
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

$message = trim((string) ($payload['message'] ?? ''));
$message = mb_substr($message, 0, 220);
$reset = !empty($payload['reset']);

$state = $_SESSION['buddy'] ?? ['budget' => null, 'occasion' => null, 'category' => null];
$state = [
    'budget'   => isset($state['budget']) ? (int) $state['budget'] : null,
    'occasion' => $state['occasion'] ?? null,
    'category' => $state['category'] ?? null,
];

/* ------------------------------------------------------------------ *
 |  Local helpers
 * ------------------------------------------------------------------ */

function buddy_respond(array $state, string $reply, array $products = [], array $chips = [], array $extra = []): never
{
    $_SESSION['buddy'] = $state;

    echo json_encode(array_merge([
        'ok'       => true,
        'reply'    => $reply,
        'products' => $products,
        'chips'    => $chips,
        'budget'   => $state['budget'],
        'occasion' => $state['occasion'],
        'category' => $state['category'],
    ], $extra), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    exit;
}

function buddy_money(float|int $value): string
{
    return '₹' . number_format((float) $value, 0);
}

function buddy_budget(string $message): ?int
{
    $text = str_replace([',', '₹'], ['', ''], $message);

    if (!preg_match_all('/(\d+(?:\.\d+)?)\s*(k|thousand|lakh|lac|l)?/i', $text, $matches, PREG_SET_ORDER)) {
        return null;
    }

    $best = null;

    foreach ($matches as $match) {
        $number = (float) $match[1];
        $suffix = strtolower(trim((string) ($match[2] ?? '')));

        // Ignore small counts such as "2 kids"; keep 3+ digit amounts.
        if ($suffix === '' && $number < 100) {
            continue;
        }

        $multiplier = match ($suffix) {
            'k', 'thousand'    => 1000,
            'lakh', 'lac', 'l' => 100000,
            default            => 1,
        };

        $value = (int) round($number * $multiplier);

        if ($value < 100 || $value > 500000) {
            continue;
        }

        $best = $best === null ? $value : max($best, $value);
    }

    return $best;
}

function buddy_occasion(string $message): ?string
{
    $map = [
        'kids'        => ['kid', 'child', 'children', 'family', 'school', 'little one'],
        'wedding'     => ['wedding', 'marriage', 'reception', 'engagement'],
        'festival'    => ['diwali', 'deepavali', 'festival', 'pongal', 'holi', 'navratri'],
        'birthday'    => ['birthday', 'anniversary', 'party'],
        'gift'        => ['gift', 'present', 'hamper', 'surprise'],
        'celebration' => ['temple', 'church', 'new year', 'christmas', 'housewarming', 'celebration', 'function'],
    ];

    foreach ($map as $occasion => $words) {
        foreach ($words as $word) {
            if ($occasion === 'gift' && mb_stripos($message, 'box') !== false) {
                continue;
            }
            if (mb_stripos($message, $word) !== false) {
                return $occasion;
            }
        }
    }

    return null;
}

function buddy_category(string $message): ?string
{
    static $categories = null;

    if ($categories === null) {
        $categories = db()->query('SELECT name, slug FROM categories WHERE is_active = 1')->fetchAll();
    }

    foreach ($categories as $category) {
        if (mb_stripos($message, (string) $category['name']) !== false) {
            return (string) $category['slug'];
        }
    }

    $aliases = [
        'sparklers'       => ['sparkler', 'phool jhari', 'phuljhari'],
        'flower-pots'     => ['flower pot', 'flowerpot', 'flower-pot'],
        'ground-chakkars' => ['chakkar', 'chakra', 'ground wheel', 'spinner wheel', 'wheel'],
        'fountains'       => ['fountain', 'fountain cone'],
        'rockets'         => ['rocket'],
        'aerial-shots'    => ['aerial', 'sky shot', 'multi shot', 'cake'],
        'gift-boxes'      => ['gift box', 'giftbox', 'hamper', 'combo box', 'assortment'],
        'fancy-novelties' => ['novelty', 'fancy item', 'toy firework'],
    ];

    foreach ($aliases as $slug => $words) {
        foreach ($words as $word) {
            if (mb_stripos($message, $word) !== false) {
                return $slug;
            }
        }
    }

    return null;
}

/** Products that fit the budget (and optional category / occasion filter). */
function buddy_pool(int $budget, ?string $categorySlug, ?string $occasion): array
{
    $sql = product_select_sql() . ' WHERE p.is_active = 1 AND p.price <= ?';
    $params = [$budget];

    if ($categorySlug !== null) {
        $sql .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }

    // A named collection always wins over the occasion filter.
    if ($occasion === 'kids' && $categorySlug === null) {
        $sql .= " AND c.slug IN ('sparklers', 'flower-pots', 'ground-chakkars', 'fancy-novelties')";
    }

    $sql .= ' ORDER BY p.price ASC LIMIT 400';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

/** Build a varied basket that stays within budget. */
function buddy_build(int $budget, ?string $categorySlug, ?string $occasion): array
{
    $pool = buddy_pool($budget, $categorySlug, $occasion);

    // A category filter can exclude everything at a low budget — widen the search.
    if (!$pool && $categorySlug !== null) {
        $categorySlug = null;
        $pool = buddy_pool($budget, null, $occasion);
    }

    if (!$pool) {
        return [];
    }

    $chosen = [];
    $remaining = (float) $budget;
    $usedCategories = [];
    $heroCap = $budget * ($occasion === 'gift' ? 0.62 : 0.46);

    $byPriceDesc = $pool;
    usort($byPriceDesc, static fn ($a, $b) => (float) $b['price'] <=> (float) $a['price']);

    // A "hero" item gives the basket a centrepiece.
    foreach ($byPriceDesc as $product) {
        $price = (float) $product['price'];
        if ($price <= $heroCap) {
            $chosen[] = $product;
            $remaining -= $price;
            $usedCategories[(string) $product['category_slug']] = 1;
            break;
        }
    }

    if (!$chosen) {
        $cheapest = $byPriceDesc[count($byPriceDesc) - 1];
        $chosen[] = $cheapest;
        $remaining -= (float) $cheapest['price'];
        $usedCategories[(string) $cheapest['category_slug']] = 1;
    }

    // Fill with variety, cheapest first.
    $byPriceAsc = $pool;
    usort($byPriceAsc, static fn ($a, $b) => (float) $a['price'] <=> (float) $b['price']);

    foreach ($byPriceAsc as $product) {
        if (count($chosen) >= 5) {
            break;
        }
        $price = (float) $product['price'];
        if ($price > $remaining) {
            continue;
        }
        if (in_array((int) $product['id'], array_map(static fn ($p) => (int) $p['id'], $chosen), true)) {
            continue;
        }

        $slug = (string) $product['category_slug'];
        if (isset($usedCategories[$slug]) && count($chosen) >= 3) {
            continue;
        }

        $chosen[] = $product;
        $remaining -= $price;
        $usedCategories[$slug] = ($usedCategories[$slug] ?? 0) + 1;
    }

    // If a lot of budget is left, add the strongest remaining items.
    if ($remaining > $budget * 0.12) {
        foreach ($byPriceDesc as $product) {
            if (count($chosen) >= 7) {
                break;
            }
            if (in_array((int) $product['id'], array_map(static fn ($p) => (int) $p['id'], $chosen), true)) {
                continue;
            }
            $price = (float) $product['price'];
            if ($price > $remaining) {
                continue;
            }
            $chosen[] = $product;
            $remaining -= $price;
        }
    }

    return $chosen;
}

/** Shape product rows for the chat UI. */
function buddy_products(array $rows): array
{
    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'id'              => (int) $row['id'],
            'name'            => (string) $row['name'],
            'slug'            => (string) $row['slug'],
            'pack_size'       => (string) ($row['pack_size'] ?? ''),
            'price'           => (float) $row['price'],
            'price_formatted' => buddy_money((float) $row['price']),
            'image'           => product_image_url($row),
            'category_name'   => (string) $row['category_name'],
            'url'             => url('product.php?slug=' . urlencode((string) $row['slug'])),
        ];
    }
    return $out;
}

function buddy_chips(?int $budget, ?string $occasion, ?string $category): array
{
    $chips = [];

    if ($budget === null) {
        foreach ([1000, 3000, 5000, 10000] as $amount) {
            $chips[] = ['label' => buddy_money($amount), 'message' => 'My budget is ' . buddy_money($amount)];
        }
        $chips[] = ['label' => 'For kids', 'message' => 'Something for kids'];
        $chips[] = ['label' => 'Gift box', 'message' => 'Show me gift boxes'];
    } else {
        $chips[] = ['label' => 'Sparklers', 'message' => 'Show me sparklers'];
        $chips[] = ['label' => 'Aerial shots', 'message' => 'Show me aerial shots'];
        $chips[] = ['label' => 'Gift boxes', 'message' => 'Show me gift boxes'];
        $chips[] = ['label' => 'Start over', 'message' => 'Reset'];
    }

    return $chips;
}

function buddy_faq(string $message): ?array
{
    $text = mb_strtolower($message);

    $rules = [
        [
            'keys'  => ['delivery', 'deliver', 'shipping', 'courier', 'dispatch'],
            'reply' => 'We deliver around Tiruppur and can arrange transport for nearby towns. Delivery timing and charges are confirmed by phone or WhatsApp after you send a request.',
        ],
        [
            'keys'  => ['payment', 'pay', 'cod', 'upi', 'card', 'online'],
            'reply' => "There is no online payment on this site. You send a purchase request, we confirm stock and the final amount, and payment is arranged directly with our team.",
        ],
        [
            'keys'  => ['discount', 'offer', 'cheap', 'best price', 'deal'],
            'reply' => 'The prices shown are the 2026 indicative MRP. For bulk or wedding orders, call us — our team can put together the best combination for your budget.',
        ],
        [
            'keys'  => ['bulk', 'wholesale', 'reseller', 'shop order'],
            'reply' => 'Yes, we handle bulk and wholesale enquiries. Send a request with the items and quantities, or call us and we will quote you directly.',
        ],
        [
            'keys'  => ['safety', 'safe', 'children', 'kids use', 'burn'],
            'reply' => 'Always light fireworks outdoors on level ground, keep children supervised, never re-light a dud, and keep water nearby. Our full safety guide has step-by-step advice.',
            'link'  => ['label' => 'Read the safety guide', 'url' => url('safety.php')],
        ],
        [
            'keys'  => ['hour', 'open', 'close', 'timing', 'when'],
            'reply' => 'Our store hours are ' . trim(str_replace('<br>', ', ', setting('hours', 'Mon – Sat: 9:30 AM – 8:30 PM, Sunday: 10:00 AM – 2:00 PM'))) . '.',
        ],
        [
            'keys'  => ['address', 'location', 'where', 'shop', 'store', 'visit'],
            'reply' => 'You can visit us at ' . setting('address', 'S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu') . '.',
            'link'  => ['label' => 'Contact & directions', 'url' => url('contact.php')],
        ],
        [
            'keys'  => ['phone', 'call', 'contact', 'whatsapp', 'number', 'email'],
            'reply' => 'Call or WhatsApp us on ' . setting('phone', '+91 90000 00000') . ', or email ' . setting('email', 'enquiries@standardfireworks.example') . '. We reply within business hours.',
        ],
        [
            'keys'  => ['stock', 'available', 'availability'],
            'reply' => 'Stock is confirmed after you send a request — some fast-moving packs sell out during the season. Send your list and we will check each item for you.',
        ],
        [
            'keys'  => ['track', 'status', 'reference', 'order status'],
            'reply' => 'Share your reference number (it looks like SF26-XXXXXX) and our team can check the status. You can also call the store directly.',
        ],
    ];

    foreach ($rules as $rule) {
        foreach ($rule['keys'] as $key) {
            if (str_contains($text, $key)) {
                $response = ['reply' => $rule['reply']];
                if (isset($rule['link'])) {
                    $response['link'] = $rule['link'];
                }
                return $response;
            }
        }
    }

    return null;
}

/* ------------------------------------------------------------------ *
 |  Conversation
 * ------------------------------------------------------------------ */

$greeting = "Hi! I'm your Best Friend ✦ Tell me your budget and who it's for, and I'll build a fireworks list that fits. For example: “₹3,000 for kids”.";

if ($reset || $message === '') {
    $state = ['budget' => null, 'occasion' => null, 'category' => null];
    buddy_respond($state, $reset ? 'Fresh start! ' . $greeting : $greeting, [], buddy_chips(null, null, null));
}

if (preg_match('/\b(reset|start over|restart|clear)\b/i', $message)) {
    $state = ['budget' => null, 'occasion' => null, 'category' => null];
    buddy_respond($state, 'Fresh start! ' . $greeting, [], buddy_chips(null, null, null));
}

if (preg_match('/\b(thanks|thank you|great|awesome|perfect)\b/i', $message) && mb_strlen($message) < 40) {
    buddy_respond($state, 'Happy to help! Want me to adjust the budget or add a different category?', [], buddy_chips($state['budget'], $state['occasion'], $state['category']));
}

$faq = buddy_faq($message);
if ($faq !== null) {
    $extra = isset($faq['link']) ? ['link' => $faq['link']] : [];
    buddy_respond($state, $faq['reply'], [], buddy_chips($state['budget'], $state['occasion'], $state['category']), $extra);
}

$budget = buddy_budget($message);
$occasion = buddy_occasion($message);
$category = buddy_category($message);
$categoryRequested = $category !== null;

if ($budget !== null) {
    $state['budget'] = $budget;
}
if ($occasion !== null) {
    $state['occasion'] = $occasion;
    if (!$categoryRequested) {
        // A new occasion starts a fresh focus unless a collection was named too.
        $state['category'] = null;
    }
} elseif ($categoryRequested) {
    // A new collection request starts a fresh focus.
    $state['occasion'] = null;
}
if ($category !== null) {
    $state['category'] = $category;
}

// A greeting with no other information.
if (preg_match('/^\s*(hi|hello|hey|namaste|vanakkam)\b/i', $message) && mb_strlen($message) < 24 && $budget === null) {
    buddy_respond($state, $greeting, [], buddy_chips(null, null, null));
}

if ($state['budget'] === null) {
    $context = '';
    if ($state['occasion'] === 'kids') {
        $context = ' for kids';
    } elseif ($state['occasion'] === 'gift') {
        $context = ' for a gift';
    } elseif ($state['occasion'] !== null) {
        $context = ' for your ' . $state['occasion'];
    } elseif ($state['category'] !== null) {
        $context = ' from ' . ucwords(str_replace('-', ' ', (string) $state['category']));
    }

    // Try a direct product search before asking for a budget.
    $search = trim(preg_replace('/\b(show|me|do|you|have|want|need|looking|for|the|a|an|please|any|is|are|what|about|can|i|get|buy)\b/i', ' ', $message) ?? '');
    $search = trim(preg_replace('/\s+/', ' ', $search) ?? '');

    if (mb_strlen($search) >= 3) {
        $stmt = db()->prepare(
            product_select_sql() . ' WHERE p.is_active = 1 AND (p.name LIKE ? OR p.tamil_name LIKE ?)
             ORDER BY p.is_featured DESC, p.price ASC LIMIT 6'
        );
        $like = '%' . $search . '%';
        $stmt->execute([$like, $like]);
        $found = $stmt->fetchAll();

        if ($found) {
            buddy_respond(
                $state,
                'Here is what I found for “' . $search . '”. Tell me a budget if you would like me to narrow it down.',
                buddy_products($found),
                buddy_chips(null, $state['occasion'], $state['category'])
            );
        }
    }

    buddy_respond(
        $state,
        'Lovely' . $context . '! What is your total budget? Try ₹1,000, ₹3,000, ₹5,000 or ₹10,000.',
        [],
        buddy_chips(null, $state['occasion'], $state['category'])
    );
}

$chosen = buddy_build((int) $state['budget'], $state['category'], $state['occasion']);

if (!$chosen) {
    $cheapest = db()->query(
        'SELECT name, price, slug FROM products WHERE is_active = 1 ORDER BY price ASC LIMIT 1'
    )->fetch();

    if ($cheapest) {
        $reply = 'With ' . buddy_money((int) $state['budget']) . ' I could not find a set that fits. Our lowest-priced item is '
            . $cheapest['name'] . ' at ' . buddy_money((float) $cheapest['price'])
            . '. Try a budget of ' . buddy_money((float) $cheapest['price']) . ' or more.';
    } else {
        $reply = 'I could not find items in that range right now. Please try a higher budget or browse the full catalogue.';
    }

    buddy_respond($state, $reply, [], buddy_chips(null, $state['occasion'], $state['category']));
}

$total = 0.0;
foreach ($chosen as $item) {
    $total += (float) $item['price'];
}
$remaining = (float) $state['budget'] - $total;

$occasionText = [
    'kids'        => ' for kids',
    'wedding'     => ' for a wedding',
    'festival'    => ' for the festival',
    'birthday'    => ' for a birthday',
    'gift'        => ' as a gift',
    'celebration' => ' for your celebration',
][$state['occasion']] ?? '';

$reply = 'Here is a balanced list' . $occasionText . ' within ' . buddy_money((int) $state['budget']) . '. '
    . count($chosen) . ' items total ' . buddy_money($total) . ', leaving ' . buddy_money(max(0, $remaining)) . ' in your budget.';

if ($remaining < 100) {
    $reply .= ' That is right on target!';
}

$chosenCategories = array_map(static fn ($item) => (string) $item['category_slug'], $chosen);
if ($categoryRequested && !in_array((string) $category, $chosenCategories, true)) {
    $reply .= ' That collection starts above this budget, so I mixed in a few close alternatives.';
}

$reply .= ' Prices are indicative MRP — tap Add to put an item in your cart.';

buddy_respond($state, $reply, buddy_products($chosen), buddy_chips((int) $state['budget'], $state['occasion'], $state['category']), [
    'total'           => $total,
    'total_formatted' => buddy_money($total),
    'remaining'       => max(0, $remaining),
]);
