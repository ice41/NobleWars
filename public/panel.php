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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$uid = (int)($_SESSION['user_id'] ?? 0);
$user = null;
if ($uid > 0) {
    $res = mysqli_query($conn, "SELECT id, nazwa, email, haslo, serwery_gry, banned, activated, premium_p, ip_reg, date_reg FROM conta WHERE id = $uid LIMIT 1");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    if ($row && (int)($row['banned'] ?? 0) === 0 && (string)($row['activated'] ?? '') === '1') {
        $user = $row;
    }
}

$totalPlayers = 0;
$resCount = mysqli_query($conn, "SELECT COUNT(*) AS c FROM conta");
if ($resCount) {
    $totalPlayers = (int)(mysqli_fetch_assoc($resCount)['c'] ?? 0);
}

$currentIp = function_exists('GetClientIP') ? GetClientIP() : ($_SERVER['REMOTE_ADDR'] ?? '');
$registeredAt = !empty($user['date_reg']) ? date('Y-m-d H:i:s', (int)$user['date_reg']) : '—';
if (!$user) {
    mysqli_close($conn);
    header('Location: index.php');
    exit;
}

$activeTab = $_GET['tab'] ?? 'email';
if (!in_array($activeTab, ['user_info', 'email', 'password', 'donate'], true)) {
    $activeTab = 'email';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrf = (string)($_POST['csrf_token'] ?? '');
    if ($postedCsrf === '' || !hash_equals((string)$_SESSION['csrf_token'], $postedCsrf)) {
        $error = __('newgen.panel.err_csrf');
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'change_email') {
            $activeTab = 'email';
            $newEmail = trim((string)($_POST['new_email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $error = __('newgen.panel.err_email_invalid');
            } elseif ($password === '') {
                $error = __('newgen.panel.err_password_required');
            } elseif (!\App\Helpers\SecurityHelper::verifyPassword($password, (string)$user['haslo'])) {
                $error = __('newgen.panel.err_password_incorrect');
            } else {
                $stmt = mysqli_prepare($conn, "SELECT id FROM conta WHERE email = ? AND id <> ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, 'si', $newEmail, $uid);
                mysqli_stmt_execute($stmt);
                $dup = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);
                if ($dup) {
                    $error = __('newgen.panel.err_email_taken');
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE conta SET email = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'si', $newEmail, $uid);
                    if (mysqli_stmt_execute($stmt)) {
                        $user['email'] = $newEmail;
                        $success = __('newgen.panel.ok_email_changed');
                    } else {
                        $error = __('newgen.panel.err_email_change');
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        } elseif ($action === 'change_password') {
            $activeTab = 'password';
            $current = (string)($_POST['current_password'] ?? '');
            $new = (string)($_POST['new_password'] ?? '');
            $confirm = (string)($_POST['confirm_password'] ?? '');
            if (!\App\Helpers\SecurityHelper::verifyPassword($current, (string)$user['haslo'])) {
                $error = __('newgen.panel.err_current_password');
            } elseif (strlen($new) < 4 || strlen($new) > 32) {
                $error = __('newgen.panel.err_password_length');
            } elseif ($new !== $confirm) {
                $error = __('newgen.panel.err_password_mismatch');
            } else {
                $hash = \App\Helpers\SecurityHelper::hashPassword($new);
                $stmt = mysqli_prepare($conn, "UPDATE conta SET haslo = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'si', $hash, $uid);
                if (mysqli_stmt_execute($stmt)) {
                    $user['haslo'] = $hash;
                    $success = __('newgen.panel.ok_password_changed');
                } else {
                    $error = __('newgen.panel.err_password_change');
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

$worlds = array_values(array_filter(array_map('trim', explode(';', (string)($user['serwery_gry'] ?? '')))));
$worldCount = count($worlds);
$shopUrl = 'shop.php';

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
    include __DIR__ . '/../app/Views/panel_modern.php';
} else {
    include __DIR__ . '/../app/Views/panel_newgen.php';
}
