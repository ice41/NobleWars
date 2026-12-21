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
    $res = mysqli_query($conn, "SELECT id, nazwa, email, premium_p, ip_reg, date_reg, banned, activated FROM conta WHERE id = $uid LIMIT 1");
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

$totalPlayers = 0;
$resCount = mysqli_query($conn, "SELECT COUNT(*) AS c FROM conta");
if ($resCount) {
    $totalPlayers = (int)(mysqli_fetch_assoc($resCount)['c'] ?? 0);
}

$currentIp = function_exists('GetClientIP') ? GetClientIP() : ($_SERVER['REMOTE_ADDR'] ?? '');
$registeredAt = !empty($user['date_reg']) ? date('Y-m-d H:i:s', (int)$user['date_reg']) : '—';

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
    include __DIR__ . '/../app/Views/user_info_modern.php';
} else {
    include __DIR__ . '/../app/Views/user_info_newgen.php';
}
