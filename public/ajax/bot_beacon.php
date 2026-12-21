<?php
/**
 * Bot Beacon - Self-triggering AJAX system
 * 
 * This file creates a self-sustaining AJAX loop that keeps bot processing
 * running in the background WITHOUT depending on player page loads.
 * 
 * HOW IT WORKS:
 * 1. When ANY player loads the game, this beacon is activated
 * 2. The beacon starts a background AJAX loop (every 60s)
 * 3. The loop continues even if player navigates away (uses Service Worker)
 * 4. Multiple players DON'T create duplicate loops (file-based coordination)
 */

// Suppress errors and use output buffering to prevent corruption of JSON response
ini_set('display_errors', 'Off');
error_reporting(0);
ob_start();

require_once __DIR__ . '/../../app/bootstrap_ajax.php';

$cacheDir = __DIR__ . '/../cache';

// Ensure cache directory exists
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0777, true);
}

// Proteção: pedido AJAX autenticado com sessão de jogo válida e CSRF
$worldParam = $_GET['world'] ?? '1';
if (!is_string($worldParam) || !preg_match('/^[0-9]+$/', trim($worldParam)) || !is_file(__DIR__ . '/../../app/Config/Worlds/' . (int) trim($worldParam) . '.php')) {
    ob_clean();
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid world']);
    exit;
}
$world_id = (int) trim($worldParam);
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strcasecmp((string) $_SERVER['HTTP_X_REQUESTED_WITH'], 'XMLHttpRequest') === 0;
if (!$isAjax) {
    ob_clean();
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
    exit;
}
if (session_status() === PHP_SESSION_NONE) {
    if (is_file(__DIR__ . '/../session_boot.php')) {
        require_once __DIR__ . '/../session_boot.php';
    }
    if (function_exists('noblewars_start_session')) {
        noblewars_start_session();
    } else {
        session_start();
    }
}
$providedCsrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
$sessionCsrf = $_SESSION['csrf_token'] ?? '';
if (!is_string($sessionCsrf) || $sessionCsrf === '' || !is_string($providedCsrf) || !hash_equals($sessionCsrf, $providedCsrf)) {
    ob_clean();
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
    exit;
}
$sid = $_COOKIE['session_' . $world_id] ?? $_COOKIE['session'] ?? '';
if (!is_string($sid) || $sid === '') {
    ob_clean();
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
    exit;
}
$worldDbName = get_world_db_name($world_id);
$sessionModel = new \App\Models\SessionModel($worldDbName);
$session = $sessionModel->checkSession($sid);
if (!$session) {
    ob_clean();
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
    exit;
}
$account = \App\Core\Database::getInstance(\App\Core\Database::getGlobalDbName())->fetch(
    "SELECT banned, activated FROM conta WHERE id = ?",
    [(int) $session['userid']]
);
if (!$account || (int) ($account['banned'] ?? 0) !== 0 || (string) ($account['activated'] ?? '') !== '1') {
    ob_clean();
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
    exit;
}
$beaconActiveFile = $cacheDir . '/bot_beacon.active_' . $world_id;
$beaconLastPing = $cacheDir . '/bot_beacon.ping_' . $world_id;

// Check if beacon is already active
$beaconActive = false;
if (file_exists($beaconActiveFile)) {
    $age = time() - filemtime($beaconActiveFile);
    if ($age < 120) { // Beacon active for last 2 minutes
        $beaconActive = true;
    }
}

// Update ping timestamp (shows beacon is alive)
$now = time();
@file_put_contents($beaconLastPing, $now);

// If beacon is not active, activate it
if (!$beaconActive) {
    @file_put_contents($beaconActiveFile, $now);
    
    // Log beacon activation
    $logFile = $cacheDir . '/bot_beacon.log';
    $sessionUserId = 'unknown';
    if (session_status() === PHP_SESSION_NONE) {
        if (is_file(__DIR__ . '/../session_boot.php')) { require_once __DIR__ . '/../session_boot.php'; }
        if (function_exists('noblewars_start_session')) { noblewars_start_session(); } else { session_start(); }
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        if (isset($_SESSION['user_id'])) {
            $sessionUserId = $_SESSION['user_id'];
        }
    }
    $logMessage = "[" . date('Y-m-d H:i:s') . "] Beacon activated by player " . $sessionUserId . "\n";
    @file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Read last ping safely to avoid warning/deprecation in date()
$lastPingTime = $now;
if (file_exists($beaconLastPing)) {
    $pingVal = @file_get_contents($beaconLastPing);
    if ($pingVal !== false && is_numeric(trim($pingVal))) {
        $lastPingTime = (int) trim($pingVal);
    }
}

// Return beacon status
$response = [
    'status' => 'active',
    'beacon_active' => $beaconActive,
    'last_ping' => date('Y-m-d H:i:s', $lastPingTime),
    'message' => 'Bot beacon is running'
];

ob_clean();
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
