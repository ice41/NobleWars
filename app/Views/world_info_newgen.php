<?php
/**
 * TEMA NEWGEN — Informação do Mundo (world_info.php)
 */
$worlds_list = $worlds_list ?? [];
$selected_world = $selected_world ?? '';

$activeLabel = function ($value) {
    return !empty($value) ? __('public.world_info.active') : __('public.world_info.inactive');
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

$nw_title = __('public.world_info.title');
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-world-info">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.noblewars_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.world_info.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <p><?= htmlspecialchars(__('public.world_info.intro')) ?></p>

            <form method="get" action="world_info.php" class="nf-wi-pick">
                <label for="nf-wi-select"><?= htmlspecialchars(__('newgen.world_info.select_world')) ?></label>
                <select id="nf-wi-select" name="world" onchange="this.form.submit()">
                    <?php foreach ($worlds_list as $worldOption): ?>
                        <option value="<?= htmlspecialchars($worldOption['id']) ?>" <?= $selected_world === $worldOption['id'] ? 'selected' : '' ?>><?= htmlspecialchars($worldOption['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit"><?= htmlspecialchars(__('newgen.world_info.view')) ?></button></noscript>
            </form>

            <?php if (empty($worlds_list) || $selectedWorld === null): ?>
                <p><?= htmlspecialchars(__('public.world_info.no_active_worlds')) ?></p>
            <?php else: ?>
                <?php $w = $selectedWorld; $cfg = $w['config']; ?>
                <h2 class="nf-wi-title"><?= htmlspecialchars($w['name']) ?><span class="nf-wi-badge"><?= htmlspecialchars(__('public.world_info.active')) ?></span></h2>

                <h2><?= htmlspecialchars(__('public.world_info.general')) ?></h2>
                <table class="nf-wi-table">
                    <tr><td><?= htmlspecialchars(__('public.world_info.game_speed')) ?></td><td>x<?= $formatNumber($cfg['speed'] ?? 0) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.unit_speed')) ?></td><td>x<?= $formatNumber($cfg['movement_speed'] ?? 0) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.moral')) ?></td><td><?= !empty($cfg['morale_active']) ? htmlspecialchars(__('public.world_info.moral_active', ['min' => (int)($cfg['min_moral'] ?? 0)])) : htmlspecialchars(__('public.world_info.inactive')) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.night_bonus')) ?></td><td><?= !empty($cfg['night_bonus']) ? htmlspecialchars(__('public.world_info.night_bonus_active', ['start' => (int)($cfg['night_bonus_start'] ?? 0), 'end' => (int)($cfg['night_bonus_end'] ?? 0)])) : htmlspecialchars(__('public.world_info.inactive')) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.beginner_protection')) ?></td><td><?= htmlspecialchars(__('public.world_info.minutes', ['count' => (int)($cfg['noob_protection'] ?? 0)])) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.traders')) ?></td><td><?= htmlspecialchars(__('public.world_info.trader_time', ['minutes' => (int)($cfg['dealer_time'] ?? 0)])) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.cancel_moves')) ?></td><td><?= htmlspecialchars(__('public.world_info.cancel_move', ['minutes' => (int)($cfg['cancel_movement'] ?? 0)])) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.barbarian_villages')) ?></td><td><?= $formatNumber($cfg['barbarian_villages_per_player'] ?? 0) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.start_villages')) ?></td><td><?= $formatNumber($cfg['villages_on_start'] ?? 0) ?></td></tr>
                </table>

                <h2 style="margin-top:22px;"><?= htmlspecialchars(__('public.world_info.units_combat')) ?></h2>
                <table class="nf-wi-table">
                    <tr><td><?= htmlspecialchars(__('public.world_info.archers')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['archer'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.paladin')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['paladin_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.church')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['church'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.watchtower')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['watchtower'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.base_defense')) ?></td><td><?= $formatNumber($cfg['reason_defense'] ?? 0) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.wall_max_level')) ?></td><td><?= $formatNumber($cfg['max_stage']['wall'] ?? 0) ?></td></tr>
                </table>

                <h2 style="margin-top:22px;"><?= htmlspecialchars(__('public.world_info.nobility')) ?></h2>
                <table class="nf-wi-table">
                    <tr><td><?= htmlspecialchars(__('public.world_info.noble_range')) ?></td><td><?= htmlspecialchars(__('public.world_info.fields', ['count' => (int)($cfg['snob_range'] ?? 0)])) ?></td></tr>
                    <?php
                    $nobleStyle = (int)($cfg['noble_style'] ?? 1);
                    if ($nobleStyle === 0) {
                        $nobleSystem = __('public.world_info.noble_packages');
                    } elseif ($nobleStyle === 1) {
                        $nobleSystem = __('public.world_info.noble_coins');
                    } else {
                        $nobleSystem = __('public.world_info.noble_levels');
                    }
                    $coinCost = $cfg['coin_cost'] ?? [
                        'wood' => $cfg['m_wood'] ?? 0,
                        'stone' => $cfg['m_stone'] ?? 0,
                        'iron' => $cfg['m_iron'] ?? 0,
                    ];
                    ?>
                    <tr><td><?= htmlspecialchars(__('public.world_info.noble_system')) ?></td><td><?= htmlspecialchars($nobleSystem) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.loyalty_drop')) ?></td><td><?= (int)($cfg['pop_min'] ?? 0) ?>% - <?= (int)($cfg['pop_max'] ?? 0) ?>%</td></tr>
                    <tr>
                        <td><?= htmlspecialchars(__('public.world_info.noble_cost')) ?></td>
                        <td>
                            <img src="graphic/icons/wood.png" alt="" class="resource-icon"><?= $formatNumber($coinCost['wood'] ?? 0) ?>
                            <img src="graphic/icons/stone.png" alt="" class="resource-icon"><?= $formatNumber($coinCost['stone'] ?? 0) ?>
                            <img src="graphic/icons/iron.png" alt="" class="resource-icon"><?= $formatNumber($coinCost['iron'] ?? 0) ?>
                        </td>
                    </tr>
                </table>

                <h2 style="margin-top:22px;"><?= htmlspecialchars(__('public.world_info.features')) ?></h2>
                <table class="nf-wi-table">
                    <tr><td><?= htmlspecialchars(__('public.world_info.flags')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['flags_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.inventory')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['inventory_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.daily_bonus')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['daily_bonus_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.questlog')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['questlog_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.theater')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['theater_enabled'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.awards')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['awards'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.premium')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['premium'] ?? ($cfg['premium_enabled'] ?? false))) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.create_ally')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['create_ally'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.leave_ally')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['leave_ally'] ?? false)) ?></td></tr>
                    <tr><td><?= htmlspecialchars(__('public.world_info.close_ally')) ?></td><td><?= htmlspecialchars($activeLabel($cfg['close_ally'] ?? false)) ?></td></tr>
                </table>
            <?php endif; ?>

            <p style="margin-top:16px;"><a class="inline" href="index.php">← <?= htmlspecialchars(__('public.team.back_to_home')) ?></a></p>
        </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
