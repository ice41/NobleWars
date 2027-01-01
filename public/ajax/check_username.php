<?php
/**
 * Verifica em tempo real se um nome de utilizador já existe.
 * GET ?name=... -> {"valid": bool, "taken": bool}
 *
 * Protecção contra abuso (helper check_rate_limit.php): 20 pedidos/min por
 * sessão e 40/min por IP; ao exceder devolve HTTP 429 com Retry-After.
 */
require_once __DIR__ . '/../../app/bootstrap_public.php';
require_once __DIR__ . '/../configs/config.php';
require_once __DIR__ . '/check_rate_limit.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
if (!filter_var($ip, FILTER_VALIDATE_IP)) {
    $ip = '0.0.0.0';
}

$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'] ?? '', $conf['db_name']);
if (!$conn) {
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', $conf['db_name']);
}
if ($conn) {
    mysqli_set_charset($conn, 'utf8');
}

$rate = nw_rate_limit_check($conn, 'username', $ip);
if ($rate['limited']) {
    if ($conn) {
        mysqli_close($conn);
    }
    http_response_code(429);
    header('Retry-After: ' . $rate['retry']);
    echo json_encode(['valid' => false, 'taken' => false, 'rate_limited' => true, 'retry_after' => $rate['retry']]);
    exit;
}

$name = trim((string) ($_GET['name'] ?? ''));
$name = preg_replace('/\s+/u', ' ', $name);
if ($name === '' || strlen($name) < 4 || strlen($name) > 24 || !preg_match('/^[\p{L}\p{N}_]+$/u', $name)) {
    if ($conn) {
        mysqli_close($conn);
    }
    echo json_encode(['valid' => false, 'taken' => false]);
    exit;
}

$taken = false;
try {
    if ($conn) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM conta WHERE nazwa = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $name);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            $taken = mysqli_stmt_num_rows($stmt) > 0;
            mysqli_stmt_close($stmt);
        }
        mysqli_close($conn);
    }
} catch (\Throwable $e) {
    $taken = false;
}

echo json_encode(['valid' => true, 'taken' => $taken]);
