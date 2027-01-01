<?php
require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
if (!$conn) {
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', (\App\Core\Database::getGlobalDbName()));
}
if (!$conn) {
    die(__('stats.config_load_error') . ': ' . mysqli_connect_error());
}
mysqli_query($conn, "SET SESSION sql_mode = ''");
mysqli_set_charset($conn, 'utf8');

$uid = (int)($_SESSION['user_id'] ?? 0);
$user = null;
if ($uid > 0) {
    $res = mysqli_query($conn, "SELECT id, name, premium_p, banned, activated FROM conta WHERE id = $uid LIMIT 1");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    if ($row && (int)($row['banned'] ?? 0) === 0 && (string)($row['activated'] ?? '') === '1') {
        $user = $row;
    }
}
if (!$user) {
    mysqli_close($conn);
    header('Location: index.php');
    exit;
}

$shopData = require __DIR__ . '/../app/Config/shop.php';
$packages = $shopData['packages'] ?? [];
$balance = (int)($user['premium_p'] ?? 0);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = (string)$_SESSION['csrf_token'];

// ── Pagamento PayPal (mesmo fluxo do ecrã premium do motor) ──────────────
$shopAction = (string)($_GET['action'] ?? $_POST['action'] ?? '');
if (in_array($shopAction, ['paypal_config', 'paypal_create_order', 'paypal_capture_order'], true)) {
    $shopJson = function (array $data, int $status = 200): void {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    };

    try {
        $paypalConfig   = require __DIR__ . '/../app/Config/paypal.php';
        $paypalMode     = $paypalConfig['mode'] ?? 'sandbox';
        $paypalBase     = $paypalMode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
        $paypalClientId = $paypalMode === 'live' ? (string)($paypalConfig['live_client_id'] ?? '') : (string)($paypalConfig['sandbox_client_id'] ?? '');
        $paypalSecret   = $paypalMode === 'live' ? (string)($paypalConfig['live_client_secret'] ?? '') : (string)($paypalConfig['sandbox_client_secret'] ?? '');
        $paypalCurrency = (string)($paypalConfig['currency'] ?? 'EUR');

        if ($shopAction === 'paypal_config') {
            $shopJson(['client_id' => $paypalClientId]);
        }

        $postedToken = (string)($_POST['csrf_token'] ?? '');
        if ($postedToken === '' || !hash_equals($csrfToken, $postedToken)) {
            $shopJson(['error' => 'Token CSRF inválido.'], 403);
        }

        // Base de dados do mundo para registar a ordem e o histórico
        $shopWorlds = array_values(array_filter(array_map('trim', explode(';', (string)($user['game_servers'] ?? '')))));
        $shopWorld = '';
        if (!empty($_SESSION['world'])) {
            $shopWorld = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$_SESSION['world']);
        }
        if ($shopWorld === '' && !empty($shopWorlds)) {
            $shopWorld = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$shopWorlds[0]);
        }
        if ($shopWorld === '') {
            $shopWorld = '1';
        }
        $worldDb  = \App\Core\Database::getInstance(get_world_db_name($shopWorld));
        $globalDb = \App\Core\Database::getInstance();

        $paypalToken = function () use ($paypalBase, $paypalClientId, $paypalSecret, $paypalMode): string {
            $ch = curl_init($paypalBase . '/v1/oauth2/token');
            $opts = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_USERPWD        => $paypalClientId . ':' . $paypalSecret,
                CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            ];
            if ($paypalMode !== 'live') {
                $opts[CURLOPT_SSL_VERIFYPEER] = false;
                $opts[CURLOPT_SSL_VERIFYHOST] = 0;
            }
            curl_setopt_array($ch, $opts);
            $response = json_decode((string)curl_exec($ch), true);
            curl_close($ch);
            if (empty($response['access_token'])) {
                throw new \Exception('Falha na autenticação com o PayPal.');
            }
            return (string)$response['access_token'];
        };

        $paypalRequest = function (string $method, string $endpoint, string $token, array $body = []) use ($paypalBase, $paypalMode): array {
            $ch = curl_init($paypalBase . $endpoint);
            $opts = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST  => $method,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token,
                    'Prefer: return=representation',
                ],
            ];
            if ($paypalMode !== 'live') {
                $opts[CURLOPT_SSL_VERIFYPEER] = false;
                $opts[CURLOPT_SSL_VERIFYHOST] = 0;
            }
            curl_setopt_array($ch, $opts);
            if (!empty($body)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            }
            $result = curl_exec($ch);
            curl_close($ch);
            return json_decode((string)$result, true) ?? [];
        };

        if ($shopAction === 'paypal_create_order') {
            $packageList  = array_values($packages);
            $packageIndex = (int)($_POST['package'] ?? -1);
            if (!isset($packageList[$packageIndex])) {
                $shopJson(['error' => 'Pacote inválido.'], 400);
            }
            $pkg   = $packageList[$packageIndex];
            $price = number_format((float)$pkg['price'], 2, '.', '');

            $token  = $paypalToken();
            $order  = $paypalRequest('POST', '/v2/checkout/orders', $token, [
                'intent'         => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'noblewars_pkg_' . $packageIndex . '_user_' . (int)$user['id'],
                    'description'  => (int)$pkg['gold'] . ' Sacos de Ouro',
                    'amount'       => [
                        'currency_code' => $paypalCurrency,
                        'value'         => $price,
                    ],
                    'custom_id'    => json_encode([
                        'package'  => $packageIndex,
                        'user_id'  => (int)$user['id'],
                        'username' => (string)$user['name'],
                    ]),
                ]],
            ]);

            if (empty($order['id'])) {
                throw new \Exception('Falha ao criar a ordem PayPal.');
            }

            $worldDb->query(
                "INSERT INTO paypal_orders (paypal_order_id, user_id, package_index, points, amount, currency, status, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, 'CREATED', NOW())
                 ON DUPLICATE KEY UPDATE status='CREATED', created_at=NOW()",
                [$order['id'], (int)$user['id'], $packageIndex, (int)$pkg['gold'], $price, $paypalCurrency]
            );

            $shopJson(['id' => $order['id']]);
        }

        if ($shopAction === 'paypal_capture_order') {
            $orderId = trim((string)($_POST['order_id'] ?? ''));
            if ($orderId === '') {
                $shopJson(['error' => 'order_id em falta.'], 400);
            }

            $storedOrder = $worldDb->fetch(
                "SELECT * FROM paypal_orders WHERE paypal_order_id = ? AND user_id = ? AND status = 'CREATED'",
                [$orderId, (int)$user['id']]
            );
            if (!$storedOrder) {
                $shopJson(['error' => 'Ordem não encontrada ou já processada.'], 400);
            }

            $token   = $paypalToken();
            $capture = $paypalRequest('POST', '/v2/checkout/orders/' . rawurlencode($orderId) . '/capture', $token);
            $status  = (string)($capture['status'] ?? '');

            if ($status !== 'COMPLETED') {
                $worldDb->query("UPDATE paypal_orders SET status='FAILED' WHERE paypal_order_id=?", [$orderId]);
                $shopJson(['error' => 'Pagamento não aprovado. Status: ' . $status], 400);
            }

            $worldDb->query("UPDATE paypal_orders SET status='COMPLETED', completed_at=NOW() WHERE paypal_order_id=?", [$orderId]);

            $points    = (int)$storedOrder['points'];
            $conta     = $globalDb->fetch("SELECT premium_p FROM conta WHERE id = ?", [(int)$user['id']]);
            $current   = (int)($conta['premium_p'] ?? 0);
            $newPoints = $current + $points;

            $globalDb->query("UPDATE conta SET premium_p = ? WHERE id = ?", [$newPoints, (int)$user['id']]);
            $worldDb->query(
                "INSERT INTO premium_points_log (user_id, transaction_type, amount, balance_after, description)
                 VALUES (?, 'purchase', ?, ?, ?)",
                [
                    (int)$user['id'],
                    $points,
                    $newPoints,
                    "Compra PayPal: {$points} sacos de ouro ({$storedOrder['amount']} {$storedOrder['currency']}) — Order: {$orderId}",
                ]
            );

            $shopJson([
                'success'     => true,
                'message'     => "Pagamento confirmado! {$points} sacos de ouro adicionados à tua conta.",
                'new_balance' => $newPoints,
            ]);
        }
    } catch (\Throwable $e) {
        $shopJson(['error' => $e->getMessage()], 500);
    }
}

$notice = '';
if (isset($_GET['package'])) {
    $wanted = (string)$_GET['package'];
    foreach ($packages as $pkg) {
        if ($pkg['id'] === $wanted) {
            $notice = __('newgen.shop.notice', ['method' => __('newgen.shop.method_online'), 'gold' => (int)$pkg['gold']]);
            break;
        }
    }
}

$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

$current_theme = $conf['index_theme'] ?? 'classic';
mysqli_close($conn);

if ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/shop_modern.php';
} elseif ($current_theme === 'classic') {
    include __DIR__ . '/../app/Views/shop_classic.php';
} else {
    include __DIR__ . '/../app/Views/shop_newgen.php';
}
