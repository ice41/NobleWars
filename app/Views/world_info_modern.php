<?php
/**
 * TEMA MODERNO MEDIEVAL - Informação do Mundo
 * Lista os mundos ativos e as respectivas configurações.
 * O layout acompanha a página hall_of_fame_modern.php.
 */
$worlds_list = $worlds_list ?? [];
$selected_world = $selected_world ?? '';

$activeLabel = function ($value) {
    return !empty($value) ? \__('public.world_info.active') : \__('public.world_info.inactive');
};

$settingRow = function ($label, $value) {
    echo '<div class="setting-row"><span class="setting-label">' . htmlspecialchars($label)
        . '</span><span class="setting-value">' . $value . '</span></div>';
};

$formatNumber = function ($value, $default = 0) {
    if (!is_numeric($value)) {
        return (string) $default;
    }
    return number_format((float) $value, 0, ',', '.');
};

// Mostrar apenas o mundo seleccionado (por omissão, o primeiro mundo activo)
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
<html lang="<?= substr(current_locale(), 0, 2) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.world_info.title') ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-world-info">

    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
        <div class="nav-links">
            <?php foreach ($links as $link => $value): ?>
                <a href="<?= $link ?>"><?= $value ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block; vertical-align: middle;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="main-container">

        <div class="hero-text">
            <h1><?= __('public.world_info.heading') ?></h1>
            <p class="hero-intro"><?= __('public.world_info.intro') ?></p>

            <?php if (empty($worlds_list)): ?>
                <div class="hof-section text-center" style="padding: 50px;">
                    <h2><i class="fas fa-ghost"></i> <?= __('public.world_info.no_active_worlds') ?></h2>
                </div>
            <?php else: ?>
                <?php $w = $selectedWorld; ?>
                    <?php $cfg = $w['config']; ?>
                    <section class="hof-section" id="world-<?= htmlspecialchars($w['id']) ?>">
                        <h2>
                            <i class="fas fa-globe"></i>
                            <?= htmlspecialchars($w['name']) ?>
                            <span class="world-badge"><?= __('public.world_info.active') ?></span>
                        </h2>

                        <div class="hof-grid">
                            <div class="hof-card">
                                <h3><i class="fas fa-sliders" style="color: var(--medieval-gold);"></i> <?= __('public.world_info.general') ?></h3>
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
                            </div>

                            <div class="hof-card">
                                <h3><i class="fas fa-shield-halved" style="color: var(--medieval-gold);"></i> <?= __('public.world_info.units_combat') ?></h3>
                                <?php
                                $settingRow(__('public.world_info.archers'), $activeLabel($cfg['archer'] ?? false));
                                $settingRow(__('public.world_info.paladin'), $activeLabel($cfg['paladin_enabled'] ?? false));
                                $settingRow(__('public.world_info.church'), $activeLabel($cfg['church'] ?? false));
                                $settingRow(__('public.world_info.watchtower'), $activeLabel($cfg['watchtower'] ?? false));
                                $settingRow(__('public.world_info.base_defense'), $formatNumber($cfg['reason_defense'] ?? 0));
                                $settingRow(__('public.world_info.wall_max_level'), $formatNumber($cfg['max_stage']['wall'] ?? 0));
                                ?>
                            </div>

                            <div class="hof-card">
                                <h3><i class="fas fa-crown" style="color: var(--medieval-gold);"></i> <?= __('public.world_info.nobility') ?></h3>
                                <?php
                                $settingRow(__('public.world_info.noble_range'), __('public.world_info.fields', ['count' => (int) ($cfg['snob_range'] ?? 0)]));

                                $nobleStyle = (int) ($cfg['noble_style'] ?? 1);
                                if ($nobleStyle === 0) {
                                    $nobleSystem = __('public.world_info.noble_academies');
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
                            </div>

                            <div class="hof-card">
                                <h3><i class="fas fa-star" style="color: var(--medieval-gold);"></i> <?= __('public.world_info.features') ?></h3>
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
                            </div>
                        </div>
                    </section>
            <?php endif; ?>
        </div>

        <div class="login-block">
            <h2><?= __('public.world_info.select_world') ?></h2>
            <div class="world-scroll">
                <?php foreach ($worlds_list as $w): ?>
                    <a href="world_info.php?world=<?= urlencode($w['id']) ?>"
                        class="medieval-button <?= $selected_world === $w['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($w['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="text-center back-home" style="margin-top: 30px;">
            <a href="index.php">
                <i class="fas fa-arrow-left"></i> <?= __('public.team.back_to_home') ?>
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>

</body>
</html>
