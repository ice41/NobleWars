<?php
/*****************************************/
/*     RULES.PHP - Página de Regras     */
/*     Para visualização pública        */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

// Conectar BD
$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
if (!$conn)
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', (\App\Core\Database::getGlobalDbName()));
if (!$conn)
    die(__('stats.config_load_error') . ': ' . mysqli_connect_error());

mysqli_query($conn, "SET SESSION sql_mode = ''");
mysqli_set_charset($conn, 'utf8');

// Buscar regras
$rules = [];
$result = mysqli_query($conn, "SELECT * FROM rules ORDER BY order_num ASC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rules[] = $row;
    }
}

// Navigation menu
$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
// Determinar tema atual (Decidido pelo Admin no config.php)
$current_theme = $conf['index_theme'] ?? 'classic';

mysqli_close($conn);

// Carregar a vista correspondente
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/rules_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/rules_modern.php';
} else {
    include __DIR__ . '/../app/Views/rules_classic.php';
}
?>