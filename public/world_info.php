<?php
/*****************************************/
/*     WORLD_INFO.PHP                   */
/*     INFORMAÇÃO DO MUNDO              */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';
require_once __DIR__ . '/configs/config.php';

// Navigation menu
$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

// Mundos ativos e respectivas configurações
$worlds_list = [];
$worldsDir = __DIR__ . '/../app/Config/Worlds';

if (is_dir($worldsDir)) {
    foreach (glob($worldsDir . '/*.php') as $file) {
        $worldId = basename($file, '.php');

        if ($worldId === '' || !preg_match('/^[a-zA-Z0-9_-]+$/', $worldId)) {
            continue;
        }

        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($file, true);
        }
        $worldConfig = @include $file;
        if (!is_array($worldConfig)) {
            continue;
        }

        // Apenas mundos ativos
        if (!empty($worldConfig['is_closed'])) {
            continue;
        }

        // Nome amigável para exibição
        if (preg_match('/^(\d+)$/', $worldId, $numMatch)) {
            $worldName = __('public.world_info.world') . ' ' . $numMatch[1];
        } elseif (preg_match('/^([a-zA-Z]+)(\d+)$/', $worldId, $nameMatch)) {
            $worldName = ucfirst($nameMatch[1]) . ' ' . $nameMatch[2];
        } else {
            $worldName = ucfirst(str_replace('_', ' ', $worldId));
        }

        preg_match('/\d+/', $worldId, $sortMatch);

        $worlds_list[] = [
            'id' => $worldId,
            'name' => $worldName,
            'config' => $worldConfig,
            'sort_num' => isset($sortMatch[0]) ? (int) $sortMatch[0] : 999,
        ];
    }
}

usort($worlds_list, function ($a, $b) {
    return $a['sort_num'] - $b['sort_num'];
});

$selected_world = isset($_GET['world']) ? (string) $_GET['world'] : ($worlds_list[0]['id'] ?? '');

// Determinar tema atual (Decidido pelo Admin no config.php)
$current_theme = $conf['index_theme'] ?? 'modern';
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/world_info_newgen.php';
    return;
}
$viewFile = __DIR__ . '/../app/Views/world_info_' . ($current_theme === 'classic' ? 'classic' : 'modern') . '.php';
if (!file_exists($viewFile)) {
    $viewFile = __DIR__ . '/../app/Views/world_info_modern.php';
}

include $viewFile;
