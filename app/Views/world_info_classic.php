<?php
/**
 * TEMA CLÁSSICO - Informação do Mundo
 * Lista os mundos ativos e as respectivas configurações.
 */
$worlds_list = $worlds_list ?? [];
$selected_world = $selected_world ?? '';

$activeLabel = function ($value) {
    return !empty($value) ? __('public.world_info.active') : __('public.world_info.inactive');
};

$settingRow = function ($label, $value) {
    echo '<tr><td>' . htmlspecialchars($label) . '</td><td>' . $value . '</td></tr>';
};

$formatNumber = function ($value, $default = 0) {
    if (!is_numeric($value)) {
        return (string) $default;
    }
    return number_format((float) $value, 0, ',', '.');
};

$selectedWorld = null;
foreach ($worlds_list as $world) {
    if ($world['id'] === $selected_world) {
        $selectedWorld = $world;
        break;
    }
}
if ($selectedWorld === null && !empty($worlds_list)) {
    $selectedWorld = $worlds_list[0];
    $selected_world = $selectedWorld['id'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= __('public.world_info.title') ?> - Noblewars</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="stylesheet" type="text/css" href="css/index.css" />
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <style>
        .world-info-container { margin: 20px auto; max-width: 700px; font-family: Verdana, Arial, sans-serif; }
        #header .paladin { left: -120px; }
        .world-info-layout { overflow: hidden; }
        .world-info-layout:after { content: ""; display: table; clear: both; }
        .world-info-aside { float: right; width: 20%; margin-left: 20px; }
        .world-info-content { float: left; width: 76%; }
        .content-selector { margin: 2px 2px 12px 2px; box-shadow: 1px 1px 2px 1px rgba(60, 30, 0, 0.2); border: 1px solid #7d510f; }
        .content-selector h3 { background: #c1a264; padding: 4px 8px; margin: 0; font-size: 13px; color: #3b260e; }
        .content-selector ul { list-style-type: none; margin: 0; padding: 0; }
        .content-selector ul li { background: #fff5da; padding: 4px 8px; border-bottom: 1px solid rgba(125, 81, 15, 0.2); line-height: 16px; font-size: 11px; }
        .content-selector ul li a { color: #3b260e; text-decoration: none; display: block; }
        .content-selector ul li a:hover { text-decoration: underline; }
        .content-selector ul li.active a { color: #a30a06; font-weight: bold; }
        .content-selector ul li:nth-child(even) { background: #faecc7; }
        .content-selector ul li.inactive { background: #DFCCA6; }
        .content-selector ul li.closed-world a:after { content: ""; display: inline-block; background: url("https://dspt.innogamescdn.com/asset/fc339a06/graphic/start2/icons/locked.webp"); height: 13px; width: 13px; vertical-align: middle; margin-left: 5px; }
        .world-info-header { background: linear-gradient(to bottom, #f4e4bc, #d4c4a0); border: 2px solid #8b6c42; padding: 15px 20px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .world-info-header h1 { margin: 0 0 6px; font-size: 20px; color: #3b260e; }
        .world-info-header p { margin: 0; color: #3b260e; font-size: 12px; }
        .world-info-world-title { margin: 0 0 10px; color: #3b260e; }
        .world-info-world-title h2 { margin: 0; font-size: 18px; }
        .wi-badge { font-size: 11px; font-weight: bold; background: #4a6b35; color: #f5f5dc; border: 1px solid #1a260f; border-radius: 10px; padding: 2px 8px; vertical-align: middle; }
        .world-info-section { background: #f8f4e8; border: 2px solid #8b6c42; border-radius: 5px; margin-bottom: 15px; overflow: hidden; }
        .world-info-section h2 { background: linear-gradient(to bottom, #d4c4a0, #b4a480); padding: 10px 15px; border-bottom: 2px solid #8b6c42; margin: 0; font-size: 15px; color: #3b260e; }
        .wi-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .wi-table td { padding: 8px 15px; border-bottom: 1px dashed #cfb78f; color: #3b260e; }
        .wi-table tr:last-child td { border-bottom: none; }
        .wi-table td:last-child { text-align: right; font-weight: bold; color: #5c0909; }
        .wi-table .resource-icon { width: 16px; height: 16px; vertical-align: -3px; margin-right: 2px; }
        .world-info-empty { background: #f8f4e8; border: 2px solid #8b6c42; border-radius: 5px; padding: 30px 20px; text-align: center; color: #3b260e; }
        .world-info-footer { text-align: center; margin: 20px; }
        .world-info-footer a { color: #3b260e; font-weight: bold; }
    </style>
</head>
<body>
    <div id="index_body">
        <div id="main">
            <div id="header">
                <h1><a href="index.php" style="background:url(graphic/index/bg-noble2.jpg) no-repeat 100% 0;"><p style="position: absolute; top: -300px">NobleWars</p></a></h1>
                <div class="navigation">
                    <div class="navigation-holder">
                        <div class="navigation-wrapper">
                            <div id="navigation_span">
                                <?php foreach ($links as $link => $value) { echo '<a href="' . $link . '">' . $value . '</a> - '; } ?>
                                <span style="float: right; margin-right: 10px;">
                                    <?php include __DIR__ . '/components/language_selector_public.php'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="paladin"><img src="graphic/index/bg-ice41.png" alt="" /></span>
            </div>

            <div id="content">
                <div class="container-block-full">
                    <div class="container-top-full"></div>
                    <div class="container">
                        <div class="world-info-container">
                            <div class="world-info-header">
                                <h1><?= __('public.world_info.heading') ?></h1>
                                <p><?= __('public.world_info.intro') ?></p>
                            </div>

                            <div class="world-info-layout">
                                <aside class="world-info-aside">
                                    <div class="content-selector">
                                        <h3>Selecionar mundo</h3>
                                        <ul>
                                            <?php foreach ($worlds_list as $worldOption): ?>
                                                <li class="<?= $selected_world === $worldOption['id'] ? 'active' : 'inactive' ?><?= !empty($worldOption['is_closed']) || !empty($worldOption['config']['is_closed']) ? ' closed-world' : '' ?>">
                                                    <a href="world_info.php?world=<?= urlencode($worldOption['id']) ?>">
                                                        <?= htmlspecialchars($worldOption['name']) ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </aside>
                                <div class="world-info-content">
                            <?php if (empty($worlds_list) || $selectedWorld === null): ?>
                                <div class="world-info-empty"><?= __('public.world_info.no_active_worlds') ?></div>
                            <?php else: ?>
                                <?php $w = $selectedWorld; $cfg = $w['config']; ?>
                                <div class="world-info-world-title">
                                    <h2>
                                        <?= htmlspecialchars($w['name']) ?>
                                        <span class="wi-badge"><?= __('public.world_info.active') ?></span>
                                    </h2>
                                </div>

                                <div class="world-info-section" id="world-<?= htmlspecialchars($w['id']) ?>">
                                    <h2><?= __('public.world_info.general') ?></h2>
                                    <table class="wi-table">
                                        <?php
                                        $settingRow(__('public.world_info.game_speed'), 'x' . $formatNumber($cfg['speed'] ?? 0));
                                        $settingRow(__('public.world_info.unit_speed'), 'x' . $formatNumber($cfg['movement_speed'] ?? 0));
                                        $settingRow(
                                            __('public.world_info.moral'),
                                            !empty($cfg['morale_active'])
                                                ? __('public.world_info.moral_active', ['min' => (int) ($cfg['min_moral'] ?? 0)])
                                                : __('public.world_info.inactive')
                                        );
                                        $settingRow(
                                            __('public.world_info.night_bonus'),
                                            !empty($cfg['night_bonus'])
                                                ? __('public.world_info.night_bonus_active', ['start' => (int) ($cfg['night_bonus_start'] ?? 0), 'end' => (int) ($cfg['night_bonus_end'] ?? 0)])
                                                : __('public.world_info.inactive')
                                        );
                                        $settingRow(__('public.world_info.beginner_protection'), __('public.world_info.minutes', ['count' => (int) ($cfg['noob_protection'] ?? 0)]));
                                        $settingRow(__('public.world_info.traders'), __('public.world_info.trader_time', ['minutes' => (int) ($cfg['dealer_time'] ?? 0)]));
                                        $settingRow(__('public.world_info.cancel_moves'), __('public.world_info.cancel_move', ['minutes' => (int) ($cfg['cancel_movement'] ?? 0)]));
                                        $settingRow(__('public.world_info.barbarian_villages'), $formatNumber($cfg['barbarian_villages_per_player'] ?? 0));
                                        $settingRow(__('public.world_info.start_villages'), $formatNumber($cfg['villages_on_start'] ?? 0));
                                        ?>
                                    </table>
                                </div>

                                <div class="world-info-section">
                                    <h2><?= __('public.world_info.units_combat') ?></h2>
                                    <table class="wi-table">
                                        <?php
                                        $settingRow(__('public.world_info.archers'), $activeLabel($cfg['archer'] ?? false));
                                        $settingRow(__('public.world_info.paladin'), $activeLabel($cfg['paladin_enabled'] ?? false));
                                        $settingRow(__('public.world_info.church'), $activeLabel($cfg['church'] ?? false));
                                        $settingRow(__('public.world_info.watchtower'), $activeLabel($cfg['watchtower'] ?? false));
                                        $settingRow(__('public.world_info.base_defense'), $formatNumber($cfg['reason_defense'] ?? 0));
                                        $settingRow(__('public.world_info.wall_max_level'), $formatNumber($cfg['max_stage']['wall'] ?? 0));
                                        ?>
                                    </table>
                                </div>

                                <div class="world-info-section">
                                    <h2><?= __('public.world_info.nobility') ?></h2>
                                    <table class="wi-table">
                                        <?php
                                        $settingRow(__('public.world_info.noble_range'), __('public.world_info.fields', ['count' => (int) ($cfg['snob_range'] ?? 0)]));

                                        $nobleStyle = (int) ($cfg['noble_style'] ?? 1);
                                        if ($nobleStyle === 0) {
                                            $nobleSystem = __('public.world_info.noble_packages');
                                        } elseif ($nobleStyle === 1) {
                                            $nobleSystem = __('public.world_info.noble_coins');
                                        } else {
                                            $nobleSystem = __('public.world_info.noble_levels');
                                        }
                                        $settingRow(__('public.world_info.noble_system'), $nobleSystem);
                                        $settingRow(
                                            __('public.world_info.loyalty_drop'),
                                            (int) ($cfg['pop_min'] ?? 0) . '% - ' . (int) ($cfg['pop_max'] ?? 0) . '%'
                                        );

                                        $coinCost = $cfg['coin_cost'] ?? [
                                            'wood' => $cfg['m_wood'] ?? 0,
                                            'stone' => $cfg['m_stone'] ?? 0,
                                            'iron' => $cfg['m_iron'] ?? 0,
                                        ];
                                        $costHtml = '<img src="graphic/icons/wood.png" alt="" class="resource-icon">' . $formatNumber($coinCost['wood'] ?? 0)
                                            . ' <img src="graphic/icons/stone.png" alt="" class="resource-icon">' . $formatNumber($coinCost['stone'] ?? 0)
                                            . ' <img src="graphic/icons/iron.png" alt="" class="resource-icon">' . $formatNumber($coinCost['iron'] ?? 0);
                                        $settingRow(__('public.world_info.noble_cost'), $costHtml);
                                        ?>
                                    </table>
                                </div>

                                <div class="world-info-section">
                                    <h2><?= __('public.world_info.features') ?></h2>
                                    <table class="wi-table">
                                        <?php
                                        $settingRow(__('public.world_info.flags'), $activeLabel($cfg['flags_enabled'] ?? false));
                                        $settingRow(__('public.world_info.inventory'), $activeLabel($cfg['inventory_enabled'] ?? false));
                                        $settingRow(__('public.world_info.daily_bonus'), $activeLabel($cfg['daily_bonus_enabled'] ?? false));
                                        $settingRow(__('public.world_info.questlog'), $activeLabel($cfg['questlog_enabled'] ?? false));
                                        $settingRow(__('public.world_info.theater'), $activeLabel($cfg['theater_enabled'] ?? false));
                                        $settingRow(__('public.world_info.awards'), $activeLabel($cfg['awards'] ?? false));
                                        $settingRow(__('public.world_info.premium'), $activeLabel($cfg['premium'] ?? ($cfg['premium_enabled'] ?? false)));
                                        $settingRow(__('public.world_info.create_ally'), $activeLabel($cfg['create_ally'] ?? false));
                                        $settingRow(__('public.world_info.leave_ally'), $activeLabel($cfg['leave_ally'] ?? false));
                                        $settingRow(__('public.world_info.close_ally'), $activeLabel($cfg['close_ally'] ?? false));
                                        ?>
                                    </table>
                                </div>
                            <?php endif; ?>
                                </div>
                            </div>

                            <div class="world-info-footer">
                                <a href="index.php">← <?= __('public.team.back_to_home') ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="container-bottom-full"></div>
                </div>
            </div>

            <div class="closure">
                &copy; <?= date('Y') ?> by ice41 - NobleWars
                <div style="margin-top: 8px; font-size: 12px;">
                    <a href="privacy.php" style="color: #7d510f; font-weight: bold; text-decoration: none;">Política de Privacidade</a>
                </div>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
