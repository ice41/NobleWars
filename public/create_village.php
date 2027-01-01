<?php
/*****************************************/
/*   CREATE_VILLAGE.PHP - MODERNIZADO   */
/*   Seleção de direção da aldeia       */
/*   Fidelidade Visual: 100%            */
/*****************************************/

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR);

require_once __DIR__ . '/../app/bootstrap_public.php';

// Configuração
require_once(__DIR__ . '/configs/config.php');
// Configuração do mundo (velocidades, nobreza, alianças, modo dormir, ...)
require_once(__DIR__ . '/modelo/lib/config.php');

use App\Core\Database;
use App\Models\SessionModel;
use App\Models\AuthModel;

// Programmatic fallback translations injection to guarantee success if translation files aren't uploaded/present on production server
try {
    $langManager = \App\Core\LanguageManager::getInstance();
    $currentLocale = $langManager->getLocale();

    $fallbackData = [
        'title' => 'Estabelecer uma nova aldeia',
        'heading' => 'Estabelecer uma nova aldeia',
        'ennobled_by' => 'A sua aldeia foi conquistada por {name}',
        'restart_info' => 'Alguns cidadãos conseguiram escapar e podem agora construir uma nova aldeia.',
        'question' => 'Em que direção gostaria que a sua nova aldeia fosse colocada?',
        'random' => 'Aleatório (Recomendado)',
        'north_east' => 'Nordeste',
        'north_west' => 'Noroeste',
        'south_east' => 'Sudeste',
        'south_west' => 'Sudoeste',
        'submit' => 'Confirmar',
        'barbarian_village' => 'Aldeia bárbara',
        'village_of' => 'Aldeia de {name}',
    ];

    if (str_starts_with($currentLocale, 'en')) {
        $fallbackData = [
            'title' => 'Establish a new village',
            'heading' => 'Establish a new village',
            'ennobled_by' => 'Your village has been conquered by {name}',
            'restart_info' => 'A few citizens could escape and can now build a new village.',
            'question' => 'In which direction would you like your new village to be placed?',
            'random' => 'Random (Recommended)',
            'north_east' => 'North East',
            'north_west' => 'North West',
            'south_east' => 'South East',
            'south_west' => 'South West',
            'submit' => 'Confirm',
            'barbarian_village' => 'Barbarian village',
            'village_of' => 'Village of {name}',
        ];
    } elseif (str_starts_with($currentLocale, 'pl')) {
        $fallbackData = [
            'title' => 'Załóż nową wioskę',
            'heading' => 'Załóż nową wioskę',
            'ennobled_by' => 'Twoja wioska została przejęta przez {name}',
            'restart_info' => 'Kilku mieszkańców zdołało uciec i może teraz wybudować nową wioskę.',
            'question' => 'W jakim kierunku chcesz umieścić swoją nową wioskę?',
            'random' => 'Losowo (Zalecane)',
            'north_east' => 'Północny wschód',
            'north_west' => 'Północny zachód',
            'south_east' => 'Południowy wschód',
            'south_west' => 'Południowy zachód',
            'submit' => 'Potwierdź',
            'barbarian_village' => 'Wioska barbarzyńska',
            'village_of' => 'Wioska gracza {name}',
        ];
    } elseif (str_starts_with($currentLocale, 'es')) {
        $fallbackData = [
            'title' => 'Establecer un nuevo pueblo',
            'heading' => 'Establecer un nuevo pueblo',
            'ennobled_by' => 'Tu pueblo ha sido conquistado por {name}',
            'restart_info' => 'Algunos ciudadanos pudieron escapar y ahora pueden construir un nuevo pueblo.',
            'question' => '¿En qué dirección te gustaría que se colocara tu nuevo pueblo?',
            'random' => 'Aleatorio (Recomendado)',
            'north_east' => 'Nordeste',
            'north_west' => 'Noroeste',
            'south_east' => 'Sudeste',
            'south_west' => 'Sudoeste',
            'submit' => 'Confirmar',
            'barbarian_village' => 'Pueblo bárbaro',
            'village_of' => 'Pueblo de {name}',
        ];
    } elseif (str_starts_with($currentLocale, 'fr')) {
        $fallbackData = [
            'title' => 'Établir un nouveau village',
            'heading' => 'Établir un nouveau village',
            'ennobled_by' => 'Votre village a été conquis par {name}',
            'restart_info' => 'Quelques citoyens ont pu s\'échapper et peuvent maintenant construire un nouveau village.',
            'question' => 'Dans quelle direction souhaitez-vous que votre nouveau village soit placé ?',
            'random' => 'Aléatoire (Recommandé)',
            'north_east' => 'Nord-Est',
            'north_west' => 'Nord-Ouest',
            'south_east' => 'Sud-Est',
            'south_west' => 'Sud-Ouest',
            'submit' => 'Confirmer',
            'barbarian_village' => 'Village barbare',
            'village_of' => 'Village de {name}',
        ];
    }

    // Juntar o ficheiro de idioma (se existir) aos fallbacks: setTranslations()
    // marca o grupo como já carregado, por isso uma chave que não esteja no
    // fallback nunca chegava a ser lida de app/Languages/<locale>/create_village.php.
    $cvLocaleDir = str_replace('-', '_', (string) $currentLocale);
    $cvFileData = [];
    $cvLangFile = __DIR__ . '/../app/Languages/' . $cvLocaleDir . '/create_village.php';
    if (is_file($cvLangFile)) {
        $cvLoaded = include $cvLangFile;
        if (is_array($cvLoaded)) {
            $cvFileData = $cvLoaded;
        }
    }

    $langManager->setTranslations($currentLocale, 'create_village', array_merge($fallbackData, $cvFileData));
} catch (\Exception $e) {
    // Silently fall back to standard helper lookup if injection fails
}

try {
    // Detetar mundo ativo (subdomínio em produção, ?world= em local)
    $server = get_active_world();
    $worldDb = get_world_db_name($server);

    // Check session
    $cookieName = 'session_' . $server;
    if (!isset($_COOKIE[$cookieName])) {
        header('Location: index.php');
        exit;
    }

$sessionModel = new SessionModel($worldDb);
$authModel = new AuthModel();

$sid = $_COOKIE[$cookieName];
$session = $sessionModel->checkSession($sid);

if (!$session) {
    header('Location: index.php');
    exit;
}

$userId = $session['userid'];
$user = $authModel->getUserById($userId);

if (!$user || (int) ($user['banned'] ?? 0) !== 0 || (string) ($user['activated'] ?? '') !== '1') {
    header('Location: index.php');
    exit;
}

    // Garantir que a tabela `creation_of_settlement` existe.
    $db = Database::getInstance($worldDb, get_world_db_host(get_active_world()), get_world_db_user(get_active_world()), get_world_db_pass(get_active_world()));

    // Redirecionar se o jogador já tiver aldeias neste mundo
    try {
        $worldUser = $db->query("SELECT villages FROM users WHERE id = " . (int)$userId)->fetch(\PDO::FETCH_ASSOC);
        if ($worldUser && (int)$worldUser['villages'] > 0) {
            header('Location: ' . get_world_url($server, 'game.php?screen=overview'));
            exit;
        }
    } catch (\Exception $e) {
        // Prosseguir caso a tabela users ainda não esteja pronta ou ocorra erro
    }

    // Mundo fechado ou no fim de vida: não permite criar novas aldeias (quem já tem aldeia foi redirecionado acima)
    $cvWorldClosed = !empty($config['is_closed']);
    $cvNewPlayersClosed = !$cvWorldClosed && !\App\Helpers\WorldConfig::allowsNewPlayers($server, $config);
    $cvEntryBlocked = $cvWorldClosed || $cvNewPlayersClosed;
    if (!$cvEntryBlocked) {
        (new \App\Services\RadialMapPlacer($db))->ensureVillageTable();
    }

// Helper functions ported from original functions.php

function przydziel_osadzie_kontynent($x, $y)
{
    $x_k = floor($x / 100);
    $y_k = floor($y / 100);
    return $y_k . $x_k;
}

function getrandomxyforcircle($db, $radius, $direction)
{
    $placer = new \App\Services\RadialMapPlacer($db);
    return $placer->nextVillageCoords((string) $direction);
}

function create_villages($db, $player_id, $count, $direction, $username_override = null, $forceX = null, $forceY = null)
{
    $player_id = (int) $player_id;
    $count = (int) $count;
    if ($count < 1)
        $count = 1;
    if ($count > 15000)
        $count = 15000;

    if ($player_id === -1) {
        $nazwa = __('create_village.barbarian_village');
    } else {
        $nazwa = __('create_village.village_of', ['name' => $username_override]);
    }

    $placer = new \App\Services\RadialMapPlacer($db);
    $placer->ensureVillageTable();

    $data = time();
    $placed = 0;

    for ($i = 1; $i <= $count; $i++) {
        $coords = null;
        if ($forceX !== null && $forceY !== null) {
            $fx = (int) $forceX;
            $fy = (int) $forceY;
            $exists = $db->fetchColumn("SELECT id FROM villages WHERE x = ? AND y = ?", [$fx, $fy]);
            if (!$exists) {
                $coords = [$fx, $fy];
                $placer->recordVillageOccupancy($fx, $fy);
            }
            $forceX = null;
            $forceY = null;
        }
        if ($coords === null) {
            $coords = $placer->nextVillageCoords((string) $direction);
        }

        if ($coords && isset($coords[0], $coords[1])) {
            $continent = (int) przydziel_osadzie_kontynent($coords[0], $coords[1]);

            // Bonus village logic (simplified)
            $bonus = 0;
            if ($player_id === -1 && mt_rand(0, 5) === 3) {
                $bonus = mt_rand(1, 9);
            }

            $db->query(
                "INSERT INTO villages (x, y, name, continent, userid, create_time, last_prod_time, bonus, points, r_wood, r_stone, r_iron,
                                      main, barracks, stable, garage, church, snob, smith, place, statue, market, wood, stone, iron, farm, storage, hide, wall) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 26, 1000, 1000, 1000,
                         1, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 1, 1, 0, 0)",
                [$coords[0], $coords[1], $nazwa, $continent, $player_id, $data, $data, $bonus]
            );

            $lastid = $db->lastInsertId();
            // Initialize unit_place
            $db->query("INSERT INTO unit_place (villages_from_id, villages_to_id) VALUES (?, ?)", [$lastid, $lastid]);
            $placed++;
        } else {
            break;
        }
    }

    if ($player_id !== -1 && $placed > 0) {
        // Update user stats
        $db->query("UPDATE `users` SET `villages` = `villages` + ? WHERE `id` = ?", [$placed, $player_id]);
        // Points update skipped for now, usually handled by build events
    }

    $placer->syncVillageRingState();
}

// Check if they registered via an invite with a pending coordinate, and if so, auto-create the village directly without showing the selection screen
if (!$cvEntryBlocked && isset($_SESSION['invite_code'])) {
    try {
        $inviteModel = new \App\Models\InviteModel($worldDb);
        $inviteRow = $inviteModel->getInviteByCode($_SESSION['invite_code']);
        if ($inviteRow && $inviteRow['status'] === 'pending') {
            if ($inviteRow['x'] !== null && $inviteRow['y'] !== null) {
                if (!isset($_POST['direction'])) {
                    $_POST['direction'] = 'R';
                    $_GET['action'] = 'create';
                }
            }
        }
    } catch (\Exception $e) {
        error_log("Failed to auto-process invite in create_village: " . $e->getMessage());
    }
}

// Process direction selection
if (!$cvEntryBlocked && isset($_GET['action']) && $_GET['action'] === 'create' && isset($_POST['direction'])) {
    $direction = $_POST['direction']; // OW, OZ, PW, PZ, R

    $forceX = null;
    $forceY = null;
    if (isset($_SESSION['invite_code'])) {
        try {
            $inviteModel = new \App\Models\InviteModel($worldDb);
            $inviteRow = $inviteModel->getInviteByCode($_SESSION['invite_code']);
            if ($inviteRow && $inviteRow['status'] === 'pending') {
                if ($inviteRow['x'] !== null && $inviteRow['y'] !== null) {
                    $forceX = (int)$inviteRow['x'];
                    $forceY = (int)$inviteRow['y'];
                }
            }
        } catch (\Exception $e) {
            error_log("Failed to load invite coords in create_village: " . $e->getMessage());
        }
    }

    // Map direction to internal function codes
    $spawn_dir = 'R';
    if ($direction === 'OZ')
        $spawn_dir = 'NW';
    if ($direction === 'OW')
        $spawn_dir = 'NE';
    if ($direction === 'PZ')
        $spawn_dir = 'SW';
    if ($direction === 'PW')
        $spawn_dir = 'SE';

    // Ensure user exists in world database (lan_X.users)
    // This is critical for Ranking and Game Header to work correctly
    $checkUser = $db->query("SELECT count(id) FROM users WHERE id = $userId")->fetchColumn();
    if ($checkUser === 0) {
        // Insert user into world DB
        // Using explicit ID to match global ID (conta.id)
        // Default values for new player

        // FIX: Use 'name' column from global user data (AuthModel)
        $username_esc = $user['name'];

        // SECURITY FIX: Check admin status from index_tw.conta
        // Only set admin=1 if user is actually admin in global database
        $adminStatus = 0;
        $globalConn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
        if ($globalConn) {
            mysqli_query($globalConn, "SET SESSION sql_mode = ''");
            $result = mysqli_query($globalConn, "SELECT admin FROM conta WHERE id = $userId");
            if ($result && $row = mysqli_fetch_assoc($result)) {
                $adminStatus = (int) $row['admin'];
            }
            mysqli_close($globalConn);
        }

        // Given existing code uses query() with vars, I'll match style but be careful. 
        // Better to use prepare/execute.

        $now = time();
        $stmt = $db->prepare("INSERT INTO users (id, tw_id, username, points, villages, ally, `rank`, admin, start_gaming, last_activity) VALUES (?, ?, ?, 0, 0, -1, 0, ?, ?, ?)");
        $stmt->execute([$userId, $userId, $username_esc, $adminStatus, $now, $now]);

        // REFERRAL INTEGRATION: Accept friend invite if active in session
        if (isset($_SESSION['invite_code'])) {
            try {
                $inviteModel = new \App\Models\InviteModel($worldDb);
                $inviteModel->acceptInvite($_SESSION['invite_code'], $userId);
                unset($_SESSION['invite_code']);
            } catch (\Exception $e) {
                error_log("Failed to process friend invite referral: " . $e->getMessage());
            }
        }

        // AUTOMATION: Try to assign a mentor to the new player
        try {
            $mentorsModel = new \App\Models\MentorsModel($worldDb);
            $mentorsModel->assignMentor($userId);
        } catch (\Exception $e) {
            // Silently fail if mentorship system has issues, so player can still enter world
            error_log("Failed to assign mentor: " . $e->getMessage());
        }
    }

    // Create Player Village
    // FIX: Pass username explicitly (using 'nazwa')
    create_villages($db, $userId, 1, $spawn_dir, $user['name'], $forceX, $forceY);

    // Create Barbarian Villages (2 per player)
    create_villages($db, -1, 2, 'R');

    // Update user's serwery_gry list
    $mainConn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);
    if ($mainConn) {
        mysqli_query($mainConn, "SET SESSION sql_mode = ''");
        $current_worlds = $user['game_servers'];
        $worlds_array = explode(';', $current_worlds);
        if (!in_array($server, $worlds_array)) {
            if (!empty($current_worlds)) {
                $new_worlds = $current_worlds . ';' . $server;
            } else {
                $new_worlds = $server;
            }
            $new_worlds_esc = mysqli_real_escape_string($mainConn, $new_worlds);
            mysqli_query($mainConn, "UPDATE conta SET game_servers = '$new_worlds_esc' WHERE id = $userId");
        }
        mysqli_close($mainConn);
    }

    // Redirecionar para o jogo (subdomínio em produção, ?world= em local)
    header('Location: ' . get_world_url($server, 'game.php?screen=overview'));
    exit;
}
?>
<?php
// ---------------------------------------------------------------
// Informações do mundo - mostradas ANTES de escolher o local
// (valores lidos de app/Config/Worlds/<mundo>.php)
// ---------------------------------------------------------------
$wi_active = __('create_village.world_info_active');
$wi_inactive = __('create_village.world_info_inactive');
$wi_flag = function ($flag) use ($wi_active, $wi_inactive) {
    return !empty($flag) ? $wi_active : $wi_inactive;
};

$world_info_rows = [];

// --- Mundo ---
$world_info_rows[] = [__('create_village.world_info_section_world'), null];
$world_info_rows[] = [
    __('create_village.world_info_status'),
    !empty($config['is_closed']) ? __('create_village.world_info_closed') : __('create_village.world_info_open'),
];
$world_info_rows[] = [
    __('create_village.world_info_speed'),
    (int) ($config['speed'] ?? 1) . 'x',
];

$unit_speed = (float) ($config['movement_speed'] ?? 1);
$world_info_rows[] = [
    __('create_village.world_info_unit_speed'),
    rtrim(rtrim(number_format($unit_speed, 2, '.', ''), '0'), '.') . 'x',
];

if (!empty($config['morale_active'])) {
    $min_moral = (int) ($config['min_moral'] ?? 0);
    $world_info_rows[] = [
        __('create_village.world_info_moral'),
        $min_moral > 0
            ? __('create_village.world_info_moral_with_min', ['min' => $min_moral])
            : $wi_active,
    ];
} else {
    $world_info_rows[] = [__('create_village.world_info_moral'), $wi_inactive];
}

if (!empty($config['night_bonus'])) {
    $world_info_rows[] = [
        __('create_village.world_info_sleep'),
        __('create_village.world_info_sleep_range', [
            'start' => sprintf('%02d:00', (int) ($config['night_bonus_start'] ?? 22)),
            'end' => sprintf('%02d:00', (int) ($config['night_bonus_end'] ?? 8)),
        ]),
    ];
} else {
    $world_info_rows[] = [__('create_village.world_info_sleep'), $wi_inactive];
}

$start_hours = round(((int) ($config['noob_protection'] ?? 0)) / 60, 1);
if ($start_hours > 0) {
    $world_info_rows[] = [
        __('create_village.world_info_start_hours'),
        rtrim(rtrim(number_format($start_hours, 1, '.', ''), '0'), '.') . ' h',
    ];
}

if (isset($config['dealer_time'])) {
    $world_info_rows[] = [__('create_village.world_info_dealer_time'), (int) $config['dealer_time'] . ' min'];
}

if (isset($config['cancel_movement'])) {
    $world_info_rows[] = [__('create_village.world_info_cancel_movement'), (int) $config['cancel_movement'] . ' min'];
}

if (isset($config['villages_on_start'])) {
    $world_info_rows[] = [__('create_village.world_info_villages_on_start'), (int) $config['villages_on_start']];
}

if (isset($config['barbarian_villages_per_player'])) {
    $world_info_rows[] = [__('create_village.world_info_barbarians_per_player'), (int) $config['barbarian_villages_per_player']];
}

// --- Combate e nobreza ---
$world_info_rows[] = [__('create_village.world_info_section_combat'), null];
$world_info_rows[] = [
    __('create_village.world_info_academy'),
    ((int) ($config['noble_style'] ?? 0) === 1)
        ? __('create_village.world_info_academy_coins')
        : __('create_village.world_info_academy_packages'),
];

if (isset($config['snob_range'])) {
    $world_info_rows[] = [
        __('create_village.world_info_noble_range'),
        (int) $config['snob_range'] . ' ' . __('create_village.world_info_fields'),
    ];
}

$world_info_rows[] = [__('create_village.world_info_archers'), $wi_flag($config['archer'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_church'), $wi_flag($config['church'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_watchtower'), $wi_flag($config['watchtower'] ?? false)];

if (!empty($config['paladin_enabled'])) {
    $statue_text = !empty($config['paladin_bonus'])
        ? __('create_village.world_info_statue_paladin_weapons')
        : __('create_village.world_info_statue_paladin');
} else {
    $statue_text = $wi_inactive;
}
$world_info_rows[] = [__('create_village.world_info_statue'), $statue_text];

// --- Funcionalidades ---
$world_info_rows[] = [__('create_village.world_info_section_features'), null];
$world_info_rows[] = [
    __('create_village.world_info_tribe'),
    $wi_flag($config['create_ally'] ?? false),
];

if (isset($config['ally_limit'])) {
    $world_info_rows[] = [__('create_village.world_info_tribe_limit'), (int) $config['ally_limit']];
}

if (isset($config['ally_invite'])) {
    $world_info_rows[] = [__('create_village.world_info_invites'), $wi_flag($config['ally_invite'])];
}

$world_info_rows[] = [__('create_village.world_info_awards'), $wi_flag($config['awards'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_premium'), $wi_flag($config['premium'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_flags'), $wi_flag($config['flags_enabled'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_inventory'), $wi_flag($config['inventory_enabled'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_daily_bonus'), $wi_flag($config['daily_bonus_enabled'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_questlog'), $wi_flag($config['questlog_enabled'] ?? false)];
$world_info_rows[] = [__('create_village.world_info_theater'), $wi_flag($config['theater_enabled'] ?? false)];
?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title><?= __('create_village.title') ?></title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <?php
    // Dynamic theme CSS — mirrors the logic in app/Views/game.php
    $cv_theme = !empty($user['theme']) ? $user['theme'] : ($conf['ingame_theme'] ?? 'classic');
    $cv_assetVer = function($p) { $abs = __DIR__ . '/' . $p; return $p . '?v=' . (file_exists($abs) ? filemtime($abs) : '1'); };
    if (in_array($cv_theme, ['modern', 'obsidian', 'viking', 'nexon'])) {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600;700&family=MedievalSharp&family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <?php } ?>
    <link rel="stylesheet" type="text/css" href="<?= $cv_assetVer('css/game_new.css') ?>" />
    <?php if ($cv_theme !== 'classic') {
        $cv_themeFile = 'css/game_' . $cv_theme . '.css';
        if (file_exists(__DIR__ . '/' . $cv_themeFile)) { ?>
    <link rel="stylesheet" type="text/css" href="<?= $cv_assetVer($cv_themeFile) ?>" />
    <?php } } ?>
    <script type="text/javascript" src="<?= $cv_assetVer('js/game_combined.js') ?>"></script>
</head>

<body id="ds_body" class="header scrollableMenu theme-<?= htmlspecialchars($cv_theme) ?>">
    <div class="top_bar">
        <div class="bg_left"> </div>
        <div class="bg_right"> </div>
    </div>
    <div class="top_shadow"> </div>
    <div class="top_background"> </div>

    <table id="main_layout" cellspacing="0" align="center">
        <tr style="height: 48px;">
            <td class="topbar left"></td>
            <td class="topbar center">
                <!-- Simple Header if needed, or empty for this standalone page -->
            </td>
            <td class="topbar right"> </td>
        </tr>
        <tr class="shadedBG">
            <td class="bg_left" id="SkyScraperAdCellLeft">
                <div class="bg_left"> </div>
            </td>
            <td class="maincell" style="width: 790px;">
                <div style="position:relative; padding: 10px 0;">

                    <div class="cv-card">

                        <h3 class="cv-title"><?= __('create_village.heading') ?></h3>
                        <hr class="cv-divider">

                        <?php if (!empty($user['ennobled_by'])): ?>
                            <div class="cv-info">
                                <?= __('create_village.ennobled_by', ['name' => htmlspecialchars($user['ennobled_by'])]) ?><br>
                                <?= __('create_village.restart_info') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (($_GET['step'] ?? '') !== 'place' || $cvEntryBlocked): ?>
                            <!-- Info do mundo antes de escolher o local -->
                            <p class="cv-subtitle"><?= __('create_village.world_info_title') ?></p>

                            <table class="vis" style="width: 100%; margin: 0 auto 16px; border-collapse: collapse;">
                                <tbody>
                                    <?php foreach ($world_info_rows as $wi_row): ?>
                                    <?php if (!isset($wi_row[1])): ?>
                                        <tr>
                                            <th colspan="2" style="text-align: left; padding: 10px 8px 4px; border-bottom: 1px solid rgba(125, 81, 15, 0.45);"><?= htmlspecialchars((string) $wi_row[0]) ?></th>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td style="text-align: left; padding: 5px 8px; width: 55%; border-bottom: 1px solid rgba(125, 81, 15, 0.25);"><?= htmlspecialchars((string) $wi_row[0]) ?></td>
                                            <td style="text-align: left; padding: 5px 8px; border-bottom: 1px solid rgba(125, 81, 15, 0.25);"><strong><?= htmlspecialchars((string) $wi_row[1]) ?></strong></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <?php if ($cvEntryBlocked): ?>
                                <div class="cv-info" style="margin-top:12px;">
                                    <?= htmlspecialchars($cvWorldClosed ? __('create_village.world_closed_notice') : __('create_village.world_new_players_closed_notice')) ?>
                                </div>
                            <?php else: ?>
                                <input type="button" value="<?= __('create_village.world_info_continue') ?>" class="cv-btn"
                                    onclick="window.location.href='<?= htmlspecialchars(get_world_url($server, 'create_village.php?step=place')) ?>';" />
                            <?php endif; ?>
                        <?php else: ?>
                        <p class="cv-subtitle"><?= __('create_village.question') ?></p>

                        <form action="<?= htmlspecialchars(get_world_url($server, 'create_village.php?action=create')) ?>" method="post">
                            <div class="cv-layout">

                                <div class="cv-options">
                                    <div class="cv-option">
                                        <input type="radio" name="direction" value="R" id="dir_r" checked="checked" />
                                        <label for="dir_r"><?= __('create_village.random') ?></label>
                                    </div>
                                    <div class="cv-option">
                                        <input type="radio" name="direction" value="OW" id="dir_ow" />
                                        <label for="dir_ow"><?= __('create_village.north_east') ?></label>
                                    </div>
                                    <div class="cv-option">
                                        <input type="radio" name="direction" value="OZ" id="dir_oz" />
                                        <label for="dir_oz"><?= __('create_village.north_west') ?></label>
                                    </div>
                                    <div class="cv-option">
                                        <input type="radio" name="direction" value="PW" id="dir_pw" />
                                        <label for="dir_pw"><?= __('create_village.south_east') ?></label>
                                    </div>
                                    <div class="cv-option">
                                        <input type="radio" name="direction" value="PZ" id="dir_pz" />
                                        <label for="dir_pz"><?= __('create_village.south_west') ?></label>
                                    </div>
                                </div>

                                <div class="cv-compass">
                                    <img src="graphic/new/compass3.png" alt="Compass" width="180" style="display:block;" />
                                </div>

                            </div>

                            <input type="submit" value="<?= __('create_village.submit') ?>" class="cv-btn" />
                        </form>

                        <?php endif; ?>

                    </div><!-- /cv-card -->

                </div>
            </td>
            <td class="bg_right" id="SkyScraperAdCell">
                <div class="bg_right"> </div>
            </td>
        </tr>
        <tr class="newStyleOnly">
            <td class="bg_bottomleft">&nbsp;</td>
            <td class="bg_bottomcenter">&nbsp;</td>
            <td class="bg_bottomright">&nbsp;</td>
        </tr>
    </table>
</body>

</html>
<?php
} catch (\Exception $e) {
    // Nunca expor pistas internas; o detalhe completo fica no log privado.
    if (class_exists('EngineErrorReporter')) {
        $eInfo = EngineErrorReporter::report($e);
        die("Erro Crítico no Engine: " . htmlspecialchars($eInfo['message'])
            . "<br>Ficheiro: " . htmlspecialchars($eInfo['file'])
            . ($eInfo['line'] !== null ? " (linha " . (int) $eInfo['line'] . ")" : ""));
    }
    die("Erro Crítico no Engine. Volta a tentar dentro de instantes.");
}
?>