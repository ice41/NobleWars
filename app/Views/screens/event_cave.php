<?php
/**
 * Vista do evento Explorador da Caverna (Grutas da Ganância).
 * Usa o mapa cave_1.webp (800x1000) e os ícones node_* da pasta do evento,
 * com os nós nas posições do original: início em baixo, cinco filas com
 * três caminhos, o chefe e a saída no topo.
 * Dados: $village, $player, $node, $node_data, $nodes, $done, $cleared,
 *        $choices, $visited, $looted, $monster_hp, $energy, $energy_max,
 *        $energy_seconds, $health, $health_seconds, $max_health, $damage,
 *        $crit, $armor, $depth, $rubies, $kills, $enemy_node, $boss_node,
 *        $rank, $explorers, $kills_top, $level_top, $end_date_str, $shop_only
 */
$asset = 'graphic/events/cave_explorer/';

$type = $node_data['type'] ?? 'battle';
$is_fight = in_array($type, ['battle', 'boss'], true);
$is_boss = ($type === 'boss');
$won_node = $is_fight && (int) $monster_hp <= 0 && !$done;
$is_choice = [];
foreach ($choices as $c) {
    $is_choice[(int) $c['id']] = true;
}

$node_icons = [
    'battle' => 'node_battle_default.webp',
    'boss' => 'node_boss_default.webp',
    'treasure' => 'node_treasure_default.webp',
    'merchant' => 'node_merchant_default.webp',
    'event' => 'node_event_default.webp',
    'exit' => 'node_exit_default.webp',
];
$node_labels = [
    'battle' => __('screens.event_cave.type_battle', 'Batalha'),
    'boss' => __('screens.event_cave.type_boss', 'Chefe'),
    'treasure' => __('screens.event_cave.type_treasure', 'Tesouro'),
    'merchant' => __('screens.event_cave.type_merchant', 'Mercador'),
    'event' => __('screens.event_cave.type_event', 'Evento'),
    'exit' => __('screens.event_cave.type_exit', 'Saída'),
];
$icon_for = function ($t, $available) use ($node_icons) {
    if ($t === 'battle') {
        return $available ? 'node_battle_active.webp' : 'node_battle_default.webp';
    }
    return $node_icons[$t] ?? 'node_battle_default.webp';
};

$energy_time = '';
if ($energy_seconds > 0) {
    $energy_time = sprintf('%d:%02d', intdiv($energy_seconds, 60), $energy_seconds % 60);
}
$health_time = '';
if ($health > 0 && $health < $max_health && $health_seconds > 0) {
    $health_time = sprintf('%d:%02d', intdiv($health_seconds, 60), $health_seconds % 60);
}

$messages = [
    'hit' => __('screens.event_cave.msg_hit', 'Acertaste no monstro.'),
    'win' => __('screens.event_cave.msg_win', 'Ganhaste a luta.'),
    'treasure' => __('screens.event_cave.msg_treasure', 'Abriste o baú.'),
    'event' => __('screens.event_cave.msg_event', 'Recolheste o achado.'),
    'move' => __('screens.event_cave.msg_next', 'Seguiste em frente.'),
    'leave' => __('screens.event_cave.msg_leave', 'Saíste da caverna!'),
    'replay' => __('screens.event_cave.msg_replay', 'Entraste noutra caverna.'),
];
$errors = [
    'no_energy' => __('screens.event_cave.err_no_energy', 'Não tens tochas. Espera pela próxima.'),
    'no_health' => __('screens.event_cave.err_no_health', 'Não tens vida para lutar.'),
    'no_battle' => __('screens.event_cave.err_no_battle', 'Aqui não há luta.'),
    'no_treasure' => __('screens.event_cave.err_no_treasure', 'Aqui não há baú.'),
    'no_event' => __('screens.event_cave.err_no_event', 'Aqui não há nada para recolher.'),
    'fainted' => __('screens.event_cave.err_fainted', 'Ficaste sem vida. A luta recomeça.'),
    'already_won' => __('screens.event_cave.err_already_won', 'Já derrotaste este inimigo.'),
    'already_open' => __('screens.event_cave.err_already_open', 'Já recolheste o que havia aqui.'),
    'not_cleared' => __('screens.event_cave.err_not_cleared', 'Primeiro tens de acabar esta sala.'),
    'no_choice' => __('screens.event_cave.err_no_choice', 'Não podes ir por aí.'),
    'no_exit' => __('screens.event_cave.err_no_exit', 'A saída não está aberta.'),
    'already_done' => __('screens.event_cave.err_already_done', 'Já saíste desta caverna.'),
];
$flash = null;
$flash_error = false;
if (isset($_GET['success']) && isset($messages[$_GET['success']])) {
    $flash = $messages[$_GET['success']];
    if (isset($_GET['reward']) && (int) $_GET['reward'] > 0) {
        $flash .= ' (+' . (int) $_GET['reward'] . ' ' . __('screens.event_cave.rubies', 'Rubis') . ')';
    }
} elseif (isset($_GET['error']) && isset($errors[$_GET['error']])) {
    $flash = $errors[$_GET['error']];
    $flash_error = true;
}

$back_url = 'game.php?village=' . (int) $village['id'] . '&screen=event_cave';
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '');
$scale = 0.8;

$render_paths = function () use ($choices, $icon_for, $node_labels, $back_url, $csrf) {
    if (empty($choices)) {
        return '';
    }
    $html = '<div class="cave-paths">';
    $html .= '<div class="cave-paths-title">' . htmlspecialchars(__('screens.event_cave.choose_path', 'Escolhe o caminho seguinte:')) . '</div>';
    $html .= '<form method="post" action="' . $back_url . '" class="cave-paths-form">';
    $html .= '<input type="hidden" name="csrf_token" value="' . $csrf . '">';
    foreach ($choices as $c) {
        $icon = $icon_for($c['type'], true);
        $label = $node_labels[$c['type']] ?? $c['type'];
        $html .= '<button type="submit" name="move" value="' . (int) $c['id'] . '" class="cave-btn cave-path-btn">'
            . '<img src="graphic/events/cave_explorer/' . $icon . '" width="22" height="22" alt=""> '
            . htmlspecialchars($label) . '</button>';
    }
    $html .= '</form></div>';

    return $html;
};

$enemy_stats = $enemy_node ?: ['hp' => 0, 'damage' => 0];
$boss_stats = $boss_node ?: ['hp' => 0, 'damage' => 0];
?>
<style>
    .cave-wrap { width: 640px; margin: 0 auto; color: #3a2a12; font-family: Verdana, Arial, sans-serif; }
    .cave-wrap a { color: #6b3f00; }

    .cave-head { position: relative; min-height: 96px; padding-right: 150px; margin-bottom: 6px; }
    .cave-head h2 { margin: 0 0 6px; font-size: 19px; color: #3a2a12; font-weight: bold; }
    .cave-head .logo { float: left; width: 84px; margin: 0 10px 4px 0; }
    .cave-head .intro { margin: 0 0 6px; font-size: 11px; line-height: 1.45; }
    .cave-head .ends { margin: 0; font-size: 11px; }
    .cave-help { position: absolute; right: 0; top: 0; font-size: 11px; font-weight: bold; text-decoration: none; cursor: pointer; }

    .cave-shop-card { position: absolute; right: 0; top: 18px; width: 136px; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; text-align: center; color: #3a2a12; }
    .cave-shop-card .head { background: linear-gradient(to bottom, #a3763f, #6b4a12); color: #fff; font-weight: bold; padding: 4px; font-size: 11px; }
    .cave-shop-card img { width: 58px; margin: 4px 0 2px; }
    .cave-shop-card .btn-visit { display: block; margin: 2px 6px 8px; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 5px; font-weight: bold; font-size: 11px; text-decoration: none; }

    .cave-status { display: flex; gap: 8px; justify-content: center; margin: 4px 0 10px; }
    .cave-status-box { background: #efe0bd; border: 2px solid #8c5f0d; border-radius: 6px; padding: 3px 10px; font-size: 11px; text-align: center; min-width: 96px; }
    .cave-status-box .label { font-weight: bold; font-size: 10px; }
    .cave-status-box .value { font-size: 13px; font-weight: bold; }
    .cave-status-box img, .cave-dialog img { vertical-align: -3px; }

    .cave-frame { position: relative; width: 640px; height: 800px; margin: 0 auto; }
    .cave-map { position: absolute; inset: 0; background: url('<?= $asset ?>cave_1.webp') center top / 100% 100% no-repeat; }
    .cave-level { position: absolute; top: 20px; right: 16px; width: 170px; font-size: 15px; font-weight: bold; text-align: center; line-height: 1.25; }
    .cave-node { position: absolute; width: 44px; height: 44px; background-size: contain; background-position: center; background-repeat: no-repeat;
        background-color: transparent; border: 0; padding: 0; display: block; box-sizing: border-box; z-index: 1; }
    .cave-node.exit { width: 62px; height: 62px; }
    .cave-node.visited { opacity: .45; filter: grayscale(1); }
    .cave-node.skipped { opacity: .32; filter: grayscale(1); }
    .cave-node.locked { opacity: .82; }
    .cave-node.active, .cave-node.choice { cursor: pointer; animation: cave-pulse 2s infinite; filter: drop-shadow(0 0 5px rgba(90, 200, 70, .95)); z-index: 3; }
    .cave-node.choice { -webkit-appearance: none; appearance: none; }
    @keyframes cave-pulse { 0%, 100% { transform: scale(.9); } 50% { transform: scale(1.12); } }

    .player-info { position: absolute; left: 8px; bottom: 24px; width: 100px; height: 220px; }
    .player-info-boxes { position: absolute; top: 0; left: 0; width: 66px; height: 195px; background: url('<?= $asset ?>player_info.webp') top left / 100% 100% no-repeat; }
    .player-info-box { position: absolute; left: 8px; width: 54px; height: 24px; line-height: 24px; font-size: 12px; font-weight: bold; text-align: right; padding-right: 2px; overflow: hidden; white-space: nowrap; background-repeat: no-repeat; background-position: left center; background-size: 22px 22px; }
    .player-health { top: 5px; background-image: url('<?= $asset ?>health_icon.webp'); }
    .player-damage { top: 38px; background-image: url('<?= $asset ?>damage_icon.webp'); }
    .player-armor { top: 70px; background-image: url('<?= $asset ?>armor_icon.webp'); }
    .player-critical-hit { top: 102px; background-image: url('<?= $asset ?>critical_hit_icon.webp'); }
    .player-inventory { position: absolute; left: 0; bottom: 0; width: 66px; height: 66px; }
    .inventory-slot { position: absolute; width: 24px; height: 24px; background-size: contain; background-repeat: no-repeat; }
    .slot-0 { top: 7px; left: 6px; }
    .slot-1 { top: 7px; right: 6px; }
    .slot-2 { bottom: 5px; left: 6px; }
    .slot-3 { bottom: 5px; right: 6px; }

    .npc-info { position: absolute; right: 6px; bottom: 24px; width: 96px; }
    .npc-block { margin-top: 8px; }
    .npc-title { font-size: 11px; font-weight: bold; text-align: center; margin-bottom: 2px; }
    .npc-boxes { width: 66px; height: 130px; margin: 0 auto; background: url('<?= $asset ?>battle_info.webp') top left / 100% 100% no-repeat; position: relative; }
    .npc-box { position: absolute; left: 8px; width: 54px; height: 24px; line-height: 24px; font-size: 12px; font-weight: bold; text-align: right; padding-right: 2px; overflow: hidden; white-space: nowrap; background-repeat: no-repeat; background-position: left center; background-size: 24px 24px; }
    .npc-health { top: 5px; background-image: url('<?= $asset ?>health_icon.webp'); }
    .npc-damage { top: 38px; background-image: url('<?= $asset ?>damage_icon.webp'); }
    .npc-armor { top: 70px; background-image: url('<?= $asset ?>armor_icon.webp'); }
    .npc-critical-hit { top: 102px; background-image: url('<?= $asset ?>critical_hit_icon.webp'); }

    .cave-msg { padding: 5px 8px; margin: 0 0 6px; font-size: 11px; border-radius: 4px; background: #eaf5e1; border: 1px solid #2d7a2d; color: #24401a; }
    .cave-msg.err { background: #fbe3e1; border-color: #a3362c; color: #5a1a15; }
    .cave-shoponly { background: #fbe3e1; border: 1px solid #a3362c; padding: 8px; margin-bottom: 8px; font-size: 11px; border-radius: 4px; }

    .cave-modal { position: fixed; inset: 0; background: rgba(20, 12, 4, .55); z-index: 900; display: flex; align-items: center; justify-content: center; }
    .cave-modal.hidden { display: none; }
    .cave-dialog { position: relative; width: 420px; max-width: 94vw; background: #f3e6c8; border: 2px solid #8c5f0d; border-radius: 8px; box-shadow: 0 6px 22px rgba(0,0,0,.55); padding: 14px 12px 16px; text-align: center; color: #3a2a12; }
    .cave-dialog h3 { margin: 0 0 10px; font-size: 16px; }
    .cave-dialog .close { position: absolute; top: 4px; right: 6px; border: 0; background: none; font-size: 18px; font-weight: bold; color: #6b3f00; cursor: pointer; line-height: 1; }
    .battle-content { display: flex; justify-content: space-between; align-items: flex-start; }
    .battle-fighter { width: 83px; margin-top: 22px; position: relative; }
    .battle-fighter .boxes { width: 83px; height: 162px; margin: 0 auto; background: url('<?= $asset ?>battle_info.webp') top left / contain no-repeat; position: relative; }
    .battle-fighter .name { font-size: 11px; font-weight: bold; text-align: center; margin-bottom: 2px; }
    .battle-fighter .npc-box { left: 10px; width: 66px; height: 30px; line-height: 30px; font-size: 15px; background-size: 30px 30px; }
    .battle-fighter .npc-health { top: 6px; }
    .battle-fighter .npc-damage { top: 47px; }
    .battle-fighter .npc-armor { top: 87px; }
    .battle-fighter .npc-critical-hit { top: 127px; }
    .battle-image { flex: 1; text-align: center; }
    .battle-image img { width: 120px; max-width: 100%; }
    .cave-dialog .result { margin: 10px 0 6px; font-size: 12px; }
    .cave-dialog .result > strong { display: block; font-size: 13px; margin-bottom: 4px; }
    .cave-dialog p.hint { margin: 8px 0; font-size: 12px; line-height: 1.45; }
    .cave-btn { display: inline-block; background: linear-gradient(to bottom, #c08a45, #6b4512); color: #fff; border: 1px solid #3d2607; border-radius: 4px; padding: 7px 18px; font-weight: bold; font-size: 12px; text-decoration: none; cursor: pointer; }
    .cave-btn.green { background: linear-gradient(to bottom, #5cb85c, #2d7a2d); }
    .cave-btn:disabled { opacity: .55; cursor: default; }
    .cave-btn img { vertical-align: -5px; margin-right: 4px; }

    .cave-paths { margin-top: 10px; padding-top: 8px; border-top: 1px solid #c9ab77; }
    .cave-paths-title { font-size: 11px; font-weight: bold; margin-bottom: 6px; }
    .cave-paths-form { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; }
    .cave-path-btn { padding: 6px 12px; }
    .cave-btn-row { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-top: 10px; }
    .cave-help-text { text-align: left; font-size: 11px; line-height: 1.5; }
    .cave-help-text p { margin: 0 0 8px; }

    /* Texto legivel nos dialogos claros com o tema modern */
    .cave-dialog h3,
    .cave-dialog p,
    .cave-dialog .result,
    .cave-dialog .result strong,
    .cave-paths-title { color: #3a2a12 !important; }
    /* Botoes legiveis nos dialogos claros com o tema dark */
    .theme-dark .cave-dialog button,
    .theme-dark .cave-dialog .cave-btn,
    .theme-dark #cave-shop-modal .btn {
        background: linear-gradient(to bottom, #c08a45, #6b4512) !important;
        border-color: #3d2607 !important;
        color: #fff !important;
        text-shadow: none !important;
    }
    .theme-dark .cave-dialog .cave-btn.green { background: linear-gradient(to bottom, #5cb85c, #2d7a2d) !important; }
    .theme-dark .cave-dialog button:hover,
    .theme-dark .cave-dialog .cave-btn:hover,
    .theme-dark #cave-shop-modal .btn:hover {
        background: linear-gradient(to bottom, #d6a35a, #83591a) !important;
        color: #fff !important;
    }

    .cave-ranks { display: flex; gap: 10px; margin-top: 10px; }
    .cave-rank { flex: 1; background: #efe0bd; border: 2px solid #8c5f0d; border-radius: 6px; overflow: hidden; }
    .cave-rank .bar { background: linear-gradient(to bottom, #b58b4c, #7d510f); color: #fff; font-weight: bold; font-size: 11px; padding: 5px 8px; }
    .cave-rank table { width: 100%; border-collapse: collapse; }
    .cave-rank td, .cave-rank th { padding: 3px 5px; font-size: 10px; text-align: left; border-bottom: 1px solid #c9ab77; }
    .cave-rank th { font-size: 9px; text-transform: uppercase; color: #6b4a22; }
    .cave-rank td.num { text-align: right; white-space: nowrap; }
    .cave-rank .none { padding: 8px; font-size: 10px; }
</style>

<div class="cave-wrap">
    <div class="cave-head">
        <a class="cave-help" href="#" data-open="cave-help-modal">? <?= __('screens.event_cave.help', 'Ajuda') ?></a>
        <div class="cave-shop-card">
            <div class="head"><?= __('screens.event_cave.shop', 'Loja do evento') ?></div>
            <img src="<?= $asset ?>shop-chest.webp" alt="">
            <a class="btn-visit" href="#" onclick="openCaveShop(); return false;"><?= __('screens.event_cave.visit_shop', 'Visite') ?></a>
        </div>
        <h2><img class="logo" src="<?= $asset ?>event_logo.webp" alt=""><?= __('screens.event_cave.title', 'Explorador da Caverna') ?></h2>
        <p class="intro"><?= __('screens.event_cave.intro', 'Explora a caverna para ganhar rubis. Em cada fila escolhes um caminho. As lutas gastam tochas e as tochas voltam com o tempo.') ?></p>
        <p class="ends"><?= __('screens.event_cave.ends', 'Termina em') ?> <strong><?= htmlspecialchars($end_date_str) ?></strong>.
            <?= __('screens.event_cave.shop_window', 'A loja do evento fica aberta 24 horas depois do fim.') ?></p>
    </div>

    <?php if ($flash !== null): ?>
        <div class="cave-msg<?= $flash_error ? ' err' : '' ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <?php if ($shop_only): ?>
        <div class="cave-shoponly"><?= __('screens.event_cave.shop_only', 'O evento terminou. Só a loja está aberta.') ?></div>
    <?php endif; ?>

    <div class="cave-status">
        <div class="cave-status-box">
            <div class="label"><?= __('screens.event_cave.torches', 'Tochas') ?></div>
            <div class="value"><img src="<?= $asset ?>icon_energy.webp" width="14" height="14" alt=""> <?= (int) $energy ?> / <?= (int) $energy_max ?></div>
            <?php if ($energy < $energy_max && $energy_time !== ''): ?>
                <div><?= sprintf(__('screens.event_cave.next_torch', 'Próxima em %s'), $energy_time) ?></div>
            <?php endif; ?>
        </div>
        <div class="cave-status-box">
            <div class="label"><?= __('screens.event_cave.rubies', 'Rubis') ?></div>
            <div class="value"><img src="<?= $asset ?>icon_currency.webp" width="14" height="14" alt=""> <span id="cave-rubies"><?= number_format((int) $rubies, 0, ',', '.') ?></span></div>
        </div>
    </div>

    <!-- Mapa da caverna: cave_1.webp com os nós nas posições do original -->
    <div class="cave-frame">
        <div class="cave-map">
            <div class="cave-level"><?= sprintf(__('screens.event_cave.depth', 'Nível de profundidade: %s'), (int) $depth) ?></div>

            <div class="player-info">
                <div class="player-info-boxes">
                    <span class="player-info-box player-health" title="<?= __('screens.event_cave.health', 'Vida') ?> <?= (int) $health ?> / <?= (int) $max_health ?>"><?= (int) $health ?></span>
                    <span class="player-info-box player-damage" title="<?= __('screens.event_cave.damage', 'dano') ?>"><?= (int) $damage ?></span>
                    <span class="player-info-box player-armor" title="<?= __('screens.event_cave.armor', 'Armadura') ?>"><?= (int) $armor ?></span>
                    <span class="player-info-box player-critical-hit" title="<?= __('screens.event_cave.crit_hit', 'crítico') ?>"><?= (int) $crit ?>%</span>
                </div>
                <div class="player-inventory">
                    <span class="inventory-slot slot-0"></span>
                    <span class="inventory-slot slot-1"></span>
                    <span class="inventory-slot slot-2"></span>
                    <span class="inventory-slot slot-3"></span>
                </div>
            </div>

            <div class="npc-info">
                <div class="npc-block">
                    <div class="npc-title"><?= __('screens.event_cave.enemy', 'Inimigo') ?></div>
                    <div class="npc-boxes">
                        <span class="npc-box npc-health"><?= $enemy_node ? (int) $enemy_node['hp'] : '-' ?></span>
                        <span class="npc-box npc-damage"><?= $enemy_node ? (int) $enemy_node['damage'] : '-' ?></span>
                        <span class="npc-box npc-armor">0</span>
                        <span class="npc-box npc-critical-hit">0%</span>
                    </div>
                </div>
                <div class="npc-block">
                    <div class="npc-title"><?= __('screens.event_cave.boss', 'Chefe') ?></div>
                    <div class="npc-boxes">
                        <span class="npc-box npc-health"><?= (int) $boss_stats['hp'] ?></span>
                        <span class="npc-box npc-damage"><?= (int) $boss_stats['damage'] ?></span>
                        <span class="npc-box npc-armor">0</span>
                        <span class="npc-box npc-critical-hit">0%</span>
                    </div>
                </div>
            </div>

            <?php if (!$done && !$shop_only && !empty($choices)): ?>
            <form method="post" action="<?= $back_url ?>" class="cave-choices-form" id="cave-choices-form">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="move" value="" id="cave-move-input">
                <?php foreach ($choices as $c): ?>
                    <a href="#" role="button" tabindex="0"
                       class="cave-node choice<?= $c['type'] === 'exit' ? ' exit' : '' ?>"
                       title="<?= htmlspecialchars($node_labels[$c['type']] ?? $c['type']) ?>"
                       onclick="caveMove(<?= (int) $c['id'] ?>); return false;"
                       onkeydown="if (event.key === 'Enter' || event.key === ' ') { caveMove(<?= (int) $c['id'] ?>); return false; }"
                       style="left: <?= (int) round($c['left'] * $scale) ?>px; top: <?= (int) round($c['top'] * $scale) ?>px; background-image: url('<?= $asset . $icon_for($c['type'], true) ?>');"></a>
                <?php endforeach; ?>
            </form>
            <?php endif; ?>

            <?php foreach ($nodes as $n): ?>
                <?php
                $nid = (int) $n['id'];
                if (isset($is_choice[$nid])) {
                    continue;
                }
                $isCurrent = !$done && $nid === (int) $node;
                $wasVisited = isset($visited[$nid]) && !$isCurrent;
                $nLevel = \App\Models\EventCaveModel::level($nid);

                if ($isCurrent) {
                    $nClass = 'active';
                } elseif ($wasVisited) {
                    $nClass = 'visited';
                } elseif ($nLevel < (int) $depth) {
                    $nClass = 'skipped';
                } else {
                    $nClass = 'locked';
                }
                $available = $isCurrent && in_array($n['type'], ['battle', 'boss'], true);
                $iconName = $icon_for($n['type'], $available);
                $title = $node_labels[$n['type']] ?? $n['type'];
                ?>
                <?php if ($isCurrent): ?>
                    <div class="cave-node <?= $nClass ?><?= $n['type'] === 'exit' ? ' exit' : '' ?>"
                         data-open="cave-modal" role="button" tabindex="0"
                         title="<?= htmlspecialchars($title) ?>"
                         style="left: <?= (int) round($n['left'] * $scale) ?>px; top: <?= (int) round($n['top'] * $scale) ?>px; background-image: url('<?= $asset . $iconName ?>');"></div>
                <?php else: ?>
                    <div class="cave-node <?= $nClass ?><?= $n['type'] === 'exit' ? ' exit' : '' ?>"
                         title="<?= htmlspecialchars($title) ?>"
                         style="left: <?= (int) round($n['left'] * $scale) ?>px; top: <?= (int) round($n['top'] * $scale) ?>px; background-image: url('<?= $asset . $iconName ?>');"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="cave-ranks">
        <div class="cave-rank">
            <div class="bar"><?= __('screens.event_cave.most_defeated', 'Inimigos mais derrotados') ?></div>
            <table>
                <tr>
                    <th width="20">#</th>
                    <th><?= __('screens.event_cave.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_cave.defeated', 'Inimigos derrotados') ?></th>
                    <th class="num"><?= __('screens.event_cave.reward', 'Recompensa') ?></th>
                </tr>
                <?php if (empty($kills_top)): ?>
                    <tr><td colspan="4" class="none"><?= __('screens.event_cave.no_defeated', 'Ainda ninguém lutou.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($kills_top as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= (int) $row['kills'] ?></td>
                            <td class="num"><img src="<?= $asset ?>icon_currency.webp" width="11" height="11" alt=""> <?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
        <div class="cave-rank">
            <div class="bar"><?= __('screens.event_cave.highest_level', 'Nível mais alto concluído') ?></div>
            <table>
                <tr>
                    <th width="20">#</th>
                    <th><?= __('screens.event_cave.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_cave.level', 'Nível') ?></th>
                    <th class="num"><?= __('screens.event_cave.reward', 'Recompensa') ?></th>
                </tr>
                <?php if (empty($level_top)): ?>
                    <tr><td colspan="4" class="none"><?= __('screens.event_cave.no_levels', 'Ainda ninguém entrou na caverna.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($level_top as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= (int) $row['best'] ?></td>
                            <td class="num"><img src="<?= $asset ?>icon_currency.webp" width="11" height="11" alt=""> <?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <p style="margin: 6px 0 0; font-size: 10px;">
        <?= __('screens.event_cave.your_rank', 'A tua posição') ?>:
        <?= $rank > 0 ? '#' . $rank : __('screens.event_cave.no_rank', 'sem rubis') ?>
        &middot; <?= (int) $kills ?> <?= __('screens.event_cave.defeated', 'Inimigos derrotados') ?>
        &middot; <?= (int) $explorers ?> <?= __('screens.event_cave.explorers', 'exploradores') ?>
        <?php if ($health_time !== ''): ?> &middot; <?= sprintf(__('screens.event_cave.next_health', 'Mais vida em %s'), $health_time) ?><?php endif; ?>
    </p>
</div>

<?php if (!$shop_only): ?>
<div class="cave-modal hidden" id="cave-modal">
    <div class="cave-dialog">
        <button type="button" class="close" data-close>&times;</button>

        <?php if ($done): ?>
            <h3><?= __('screens.event_cave.all_done', 'Limpaste a caverna toda!') ?></h3>
            <p class="hint"><?= sprintf(__('screens.event_cave.all_done_text', 'Tens %s rubis. Troca-os na loja por prémios.'), number_format((int) $rubies, 0, ',', '.')) ?></p>
            <div class="cave-btn-row">
                <a class="cave-btn" href="#" onclick="openCaveShop(); return false;"><?= __('screens.event_cave.to_shop', 'Ir à loja') ?></a>
                <form method="post" action="<?= $back_url ?>" style="display:inline-block;">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <button type="submit" name="replay" value="1" class="cave-btn green"><?= __('screens.event_cave.replay', 'Entrar noutra caverna') ?></button>
                </form>
            </div>

        <?php elseif ($is_fight): ?>
            <h3><?= $is_boss ? __('screens.event_cave.boss_fight', 'Luta contra o chefe da caverna') : __('screens.event_cave.fight', 'Batalha') ?></h3>
            <div class="battle-content">
                <div class="battle-fighter">
                    <div class="name"><?= __('screens.event_cave.you', 'Você') ?></div>
                    <div class="boxes">
                        <span class="npc-box npc-health"><?= (int) $health ?></span>
                        <span class="npc-box npc-damage"><?= (int) $damage ?></span>
                        <span class="npc-box npc-armor"><?= (int) $armor ?></span>
                        <span class="npc-box npc-critical-hit"><?= (int) $crit ?>%</span>
                    </div>
                </div>
                <div class="battle-image">
                    <img src="<?= $asset . ($is_boss ? 'node_boss_default.webp' : 'node_battle_active.webp') ?>" alt="">
                </div>
                <div class="battle-fighter">
                    <div class="name"><?= __('screens.event_cave.enemy', 'Inimigo') ?></div>
                    <div class="boxes">
                        <span class="npc-box npc-health"><?= (int) $monster_hp ?></span>
                        <span class="npc-box npc-damage"><?= (int) $node_data['damage'] ?></span>
                        <span class="npc-box npc-armor">0</span>
                        <span class="npc-box npc-critical-hit">0%</span>
                    </div>
                </div>
            </div>

            <?php if ($won_node): ?>
                <div class="result">
                    <strong><?= __('screens.event_cave.won', 'Ganhou') ?></strong>
                    <?= sprintf(__('screens.event_cave.extra_rubies', 'Recebe %s Rubis adicional!'), '<img src="' . $asset . 'icon_currency.webp" width="13" height="13" alt=""> <strong>' . (int) $node_data['reward'] . '</strong>') ?>
                </div>
                <?= $render_paths() ?>
            <?php else: ?>
                <p class="hint"><?= sprintf(__('screens.event_cave.enemy_health', 'O inimigo tem %s de vida.'), (int) $monster_hp) ?></p>
                <form method="post" action="<?= $back_url ?>">
                    <input type="hidden" name="attack" value="1">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <button type="submit" class="cave-btn" <?= ($energy < 1 || $health < 1) ? 'disabled' : '' ?>>
                        <?= __('screens.event_cave.attack', 'Atacar (1 tocha)') ?>
                    </button>
                </form>
            <?php endif; ?>

        <?php elseif ($type === 'treasure'): ?>
            <h3><?= __('screens.event_cave.treasure', 'Baú de rubis') ?></h3>
            <div class="battle-image"><img src="<?= $asset ?>node_treasure_default.webp" alt=""></div>
            <?php if ($looted): ?>
                <p class="hint"><?= sprintf(__('screens.event_cave.treasure_done', 'Abriste o baú. Recebeste %s rubis.'), (int) $node_data['reward']) ?></p>
                <?= $render_paths() ?>
            <?php else: ?>
                <p class="hint"><?= sprintf(__('screens.event_cave.treasure_text', 'Há %s rubis neste baú.'), (int) $node_data['reward']) ?></p>
                <form method="post" action="<?= $back_url ?>">
                    <input type="hidden" name="treasure" value="1">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <button type="submit" class="cave-btn"><?= __('screens.event_cave.open_chest', 'Abrir o baú') ?></button>
                </form>
            <?php endif; ?>

        <?php elseif ($type === 'event'): ?>
            <h3><?= __('screens.event_cave.event', 'Evento') ?></h3>
            <div class="battle-image"><img src="<?= $asset ?>node_event_default.webp" alt=""></div>
            <?php if ($looted): ?>
                <p class="hint"><?= sprintf(__('screens.event_cave.event_done', 'Recolheste %s rubis.'), (int) $node_data['reward']) ?></p>
                <?= $render_paths() ?>
            <?php else: ?>
                <p class="hint"><?= __('screens.event_cave.event_text', 'Encontras uma bolsa de rubis esquecida entre as pedras da gruta.') ?></p>
                <form method="post" action="<?= $back_url ?>">
                    <input type="hidden" name="event" value="1">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <button type="submit" class="cave-btn"><?= __('screens.event_cave.collect', 'Recolher') ?></button>
                </form>
            <?php endif; ?>

        <?php elseif ($type === 'merchant'): ?>
            <h3><?= __('screens.event_cave.merchant', 'Mercador') ?></h3>
            <div class="battle-image"><img src="<?= $asset ?>node_merchant_default.webp" alt=""></div>
            <p class="hint"><?= __('screens.event_cave.merchant_text', 'O mercador troca rubis por itens.') ?></p>
            <div class="cave-btn-row">
                <a class="cave-btn" href="#" onclick="openCaveShop(); return false;"><?= __('screens.event_cave.to_shop', 'Ir à loja') ?></a>
            </div>
            <?= $render_paths() ?>

        <?php else: ?>
            <h3><?= __('screens.event_cave.exit', 'Saída da caverna') ?></h3>
            <div class="battle-image"><img src="<?= $asset ?>node_exit_default.webp" alt=""></div>
            <p class="hint"><?= sprintf(__('screens.event_cave.exit_text', 'Chegaste ao fim. Recebes %s rubis.'), (int) $node_data['reward']) ?></p>
            <form method="post" action="<?= $back_url ?>">
                <input type="hidden" name="leave" value="1">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <button type="submit" class="cave-btn"><?= __('screens.event_cave.leave', 'Sair da caverna') ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="cave-modal hidden" id="cave-help-modal">
    <div class="cave-dialog">
        <button type="button" class="close" data-close>&times;</button>
        <h3><?= __('screens.event_cave.title', 'Explorador da Caverna') ?></h3>
        <div class="cave-help-text">
            <p><?= __('screens.event_cave.intro', 'Explora a caverna para ganhar rubis. Em cada fila escolhes um caminho. As lutas gastam tochas e as tochas voltam com o tempo.') ?></p>
            <p><?= __('screens.event_cave.help_text', 'Cada vitória, baú e evento dá rubis. No fim da caverna espera-te o chefe e a saída. Os rubis compram itens na loja do evento, que ficam no teu inventário.') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function () {
    function bind(modal) {
        if (!modal) { return; }
        var openers = document.querySelectorAll('[data-open="' + modal.id + '"]');
        for (var i = 0; i < openers.length; i++) {
            openers[i].addEventListener('click', function (e) {
                e.preventDefault();
                modal.classList.remove('hidden');
            });
        }
        var closers = modal.querySelectorAll('[data-close]');
        for (var j = 0; j < closers.length; j++) {
            closers[j].addEventListener('click', function () { modal.classList.add('hidden'); });
        }
        modal.addEventListener('click', function (e) {
            if (e.target === modal) { modal.classList.add('hidden'); }
        });
    }
    bind(document.getElementById('cave-modal'));
    bind(document.getElementById('cave-help-modal'));

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var modals = document.querySelectorAll('.cave-modal');
            for (var i = 0; i < modals.length; i++) { modals[i].classList.add('hidden'); }
        }
    });

    var modal = document.getElementById('cave-modal');
    var autoOpen = <?= ($flash !== null || $done) ? 'true' : 'false' ?>;
    if (autoOpen && modal) { modal.classList.remove('hidden'); }
})();
</script>

<!-- Shop Modal -->
<div id="cave-shop-modal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#e3d5b8; border:2px solid #8c5f0d; padding:20px; z-index:1000; width:800px; max-height:80vh; overflow-y:auto;">
    <div class="text-right mb-10">
        <button class="btn" onclick="$('#cave-shop-overlay, #cave-shop-modal').hide();"><?= __('screens.event_shop.close', 'Fechar') ?></button>
    </div>
    <div id="cave-shop-content"><?= __('screens.event_shop.loading', 'A carregar...') ?></div>
</div>
<div id="cave-shop-overlay" class="w-100" style="display:none; position:fixed; top:0; left:0; height:100%; background:rgba(0,0,0,0.7); z-index:999;" onclick="$('#cave-shop-overlay, #cave-shop-modal').hide();"></div>

<script>
function caveMove(id) {
    var form = document.getElementById('cave-choices-form');
    var input = document.getElementById('cave-move-input');
    if (!form || !input) { return; }
    input.value = String(id);
    form.submit();
}

function openCaveShop() {
    $('#cave-shop-overlay, #cave-shop-modal').show();
    $('#cave-shop-content').html(<?= json_encode(__('screens.event_shop.loading', 'A carregar...')) ?>);
    $.get('/game.php?village=<?= (int) $village['id'] ?>&screen=event_cave_shop&ajax=shop_html', function(html) {
        var $holder = $('<div>').html(html);
        var $shop = $holder.find('#event-shop-root');
        $('#cave-shop-content').html($shop.length ? $shop.prop('outerHTML') : html);
    });
}
</script>
