<?php
/*****************************************/
/*     PRIVACY.PHP - Política de         */
/*     Privacidade para visualização     */
/*     pública                           */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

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

// Carregar a vista correspondente
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/privacy_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/privacy_modern.php';
} else {
    include __DIR__ . '/../app/Views/privacy_classic.php';
}
