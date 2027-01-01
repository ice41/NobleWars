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
    $res = mysqli_query($conn, "SELECT id, name, banned, activated FROM conta WHERE id = $uid LIMIT 1");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    if ($row && (int)($row['banned'] ?? 0) === 0 && (string)($row['activated'] ?? '') === '1') {
        $user = $row;
    }
}
mysqli_close($conn);
if (!$user) {
    header('Location: index.php');
    exit;
}

$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

$worlds = [];
$worldFiles = glob(__DIR__ . '/../app/Config/Worlds/*.php');
sort($worldFiles);
foreach ($worldFiles as $file) {
    $id = basename($file, '.php');
    if ($id === '') {
        continue;
    }
    $cfg = @include $file;
    if (!is_array($cfg)) {
        continue;
    }
    $speed = (int)($cfg['speed'] ?? 0);
    $worlds[$id] = [
        'id' => $id,
        'label' => __('newgen.index.world_label', ['world' => $id]) . ($speed > 0 ? ' - ' . $speed . 'x' : ''),
        'cfg' => $cfg,
    ];
}

$selected = (string)($_GET['world'] ?? '');
if ($selected === '' || !isset($worlds[$selected])) {
    $selected = (string)(array_key_first($worlds) ?? '1');
}

$unitCols = [
    'spear' => 'all_unit_spear',
    'sword' => 'all_unit_sword',
    'axe' => 'all_unit_axe',
    'archer' => 'all_unit_archer',
    'spy' => 'all_unit_spy',
    'light' => 'all_unit_light',
    'marcher' => 'all_unit_monk',
    'heavy' => 'all_unit_heavy',
    'ram' => 'all_unit_ram',
    'catapult' => 'all_unit_catapult',
    'knight' => 'all_unit_paladin',
    'snob' => 'all_unit_snob',
];
$unitPop = [
    'spear' => 1, 'sword' => 1, 'axe' => 1, 'archer' => 1, 'spy' => 2, 'light' => 4,
    'marcher' => 5, 'heavy' => 6, 'ram' => 5, 'catapult' => 8, 'knight' => 10, 'snob' => 100,
];

$stats = [
    'label' => $worlds[$selected]['label'] ?? __('newgen.index.world_label', ['world' => $selected]),
    'players' => 0,
    'online' => 0,
    'villages' => 0,
    'messages' => 0,
    'points' => 0,
    'wood' => 0,
    'stone' => 0,
    'iron' => 0,
    'population' => 0,
    'units' => array_fill_keys(array_keys($unitCols), 0),
];

$cfg = $worlds[$selected]['cfg'] ?? [];
$wdb = @mysqli_connect($cfg['db_host'] ?? $conf['db_host'], $cfg['db_user'] ?? $conf['db_user'], $cfg['db_pw'] ?? ($cfg['db_pass'] ?? ''), $cfg['db_name'] ?? '');
if ($wdb) {
    mysqli_set_charset($wdb, 'utf8');
    mysqli_query($wdb, "SET SESSION sql_mode = ''");

    $q = function ($sql) use ($wdb) {
        $r = @mysqli_query($wdb, $sql);
        if (!$r) {
            return null;
        }
        $row = mysqli_fetch_row($r);
        return $row ? $row[0] : null;
    };

    $stats['players'] = (int)$q("SELECT COUNT(*) FROM users");
    $stats['online'] = (int)$q("SELECT COUNT(*) FROM users WHERE last_activity > " . (time() - 900));
    $stats['villages'] = (int)$q("SELECT COUNT(*) FROM villages");
    $stats['messages'] = (int)$q("SELECT COUNT(*) FROM mail_in");
    $stats['points'] = (int)$q("SELECT SUM(points) FROM users");

    $res = @mysqli_query($wdb, "SELECT SUM(r_wood) w, SUM(r_stone) s, SUM(r_iron) i FROM villages");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $stats['wood'] = (int)($row['w'] ?? 0);
        $stats['stone'] = (int)($row['s'] ?? 0);
        $stats['iron'] = (int)($row['i'] ?? 0);
    }

    $sel = [];
    foreach ($unitCols as $key => $col) {
        $sel[] = "SUM($col) AS $key";
    }
    $res = @mysqli_query($wdb, "SELECT " . implode(', ', $sel) . " FROM villages");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        foreach ($unitCols as $key => $col) {
            $stats['units'][$key] = (int)($row[$key] ?? 0);
            $stats['population'] += $stats['units'][$key] * ($unitPop[$key] ?? 1);
        }
    }
    mysqli_close($wdb);
}

$current_theme = $conf['index_theme'] ?? 'classic';
if ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/statistics_modern.php';
} elseif ($current_theme === 'classic') {
    include __DIR__ . '/../app/Views/statistics_classic.php';
} else {
    include __DIR__ . '/../app/Views/statistics_newgen.php';
}
