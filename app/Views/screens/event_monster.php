<?php
/**
 * Vista do evento Monstro da Montanha Negra.
 *
 * Mapa mountain.webp com os encontros nas posições do original (filas 0..6 com
 * 5, filas 7..10 com 3 e o monstro no topo), painel de equipamento à esquerda,
 * botões de loja e ranking à direita, barra de progresso e caixa de ajuda.
 *
 * Dados: $village, $user, $player, $nodes, $energy, $energy_max,
 *        $energy_seconds, $crystals, $points, $damage, $bonus_percent,
 *        $equipment, $equipment_count, $rows_done, $rows_total, $cleared,
 *        $mountain, $best, $player_rank, $players, $top, $top_climbers,
 *        $end_date_str, $shop_only
 */
$asset = 'graphic/events/Monstro_da_montanha_negra/';
$top = isset($top) && is_array($top) ? $top : [];
$top_climbers = isset($top_climbers) && is_array($top_climbers) ? $top_climbers : [];
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '');
$back_url = 'game.php?village=' . (int) $village['id'] . '&screen=event_monster';
$user_id = (int) ($user['id'] ?? 0);

$equip_names = [
    'sword' => __('screens.event_monster.equip_sword', 'Espada'),
    'helmet' => __('screens.event_monster.equip_helmet', 'Capacete'),
    'armor' => __('screens.event_monster.equip_armor', 'Armadura'),
    'belt' => __('screens.event_monster.equip_belt', 'Cinto'),
    'boots' => __('screens.event_monster.equip_boots', 'Botas'),
    'gauntlet' => __('screens.event_monster.equip_gauntlet', 'Manopla'),
];

$energy_time = '';
if ($energy_seconds > 0) {
    $energy_time = intdiv((int) $energy_seconds, 60) . ':' . str_pad((string) ((int) $energy_seconds % 60), 2, '0', STR_PAD_LEFT);
}

$errors = [
    'no_energy' => __('screens.event_monster.err_no_energy', 'Não tens energia. Espera pela próxima.'),
    'no_node' => __('screens.event_monster.err_no_node', 'Esse encontro não existe.'),
    'locked' => __('screens.event_monster.err_locked', 'Esse encontro ainda está bloqueado.'),
    'already_done' => __('screens.event_monster.err_done', 'Já superaste esse encontro.'),
    'mountain_done' => __('screens.event_monster.err_mountain_done', 'O monstro caiu. Abre uma nova montanha.'),
    'beast_alive' => __('screens.event_monster.err_beast_alive', 'Primeiro derrota o monstro no topo.'),
    'error' => __('screens.event_monster.err_generic', 'Ocorreu um erro. Tenta outra vez.'),
];

$flash = null;
$flash_error = false;
if (isset($_GET['success'])) {
    $kind = (string) $_GET['success'];
    if ($kind === 'hit') {
        $flash = str_replace('{damage}', (string) (int) ($_GET['damage'] ?? 0), __('screens.event_monster.msg_hit', 'Atacaste o encontro e fizeste {damage} de dano.'));
    } elseif ($kind === 'win') {
        $flash = str_replace('{reward}', (string) (int) ($_GET['reward'] ?? 0), __('screens.event_monster.msg_win', 'Encontro superado! Recebeste {reward} cristais.'));
        if (!empty($_GET['equip']) && isset($equip_names[$_GET['equip']])) {
            $flash .= ' ' . str_replace('{equip}', $equip_names[$_GET['equip']], __('screens.event_monster.msg_equip', 'Encontraste equipamento novo: {equip}.'));
        }
        if (!empty($_GET['beast'])) {
            $flash .= ' ' . __('screens.event_monster.msg_beast', 'Derrotaste o monstro da montanha! Podes subir a uma nova montanha.');
        }
    } elseif ($kind === 'new_mountain') {
        $flash = __('screens.event_monster.msg_new_mountain', 'Subiste a uma nova montanha.');
    }
} elseif (isset($_GET['error']) && isset($errors[$_GET['error']])) {
    $flash = $errors[$_GET['error']];
    $flash_error = true;
}

$row_class = function ($y) {
    if ((int) $y === 11) {
        return 'beast';
    }
    if ((int) $y >= 7) {
        return 'high';
    }

    return 'low';
};

$node_image = function ($node) use ($asset) {
    $y = (int) $node['y'];
    $type = $node['type'];
    $done = !empty($node['done']);
    $open = !empty($node['unlocked']);

    if ($type === 'beast') {
        return $asset . 'mountain-pointer-beast-locked.webp';
    }
    if ($type === 'equipment') {
        if ($done) {
            return $asset . 'mountain-pointer-equipment-unlocked.webp';
        }
        return $asset . ($open ? 'mountain-pointer-equipment-unlocked.webp' : 'mountain-pointer-equipment-locked.webp');
    }
    if ($y >= 7) {
        if ($done) {
            return $asset . 'mountain-pointer-low-completed.webp';
        }
        return $asset . ($open ? 'mountain-pointer-low-unlocked.webp' : 'mountain-pointer-high-locked.webp');
    }
    if ($done) {
        return $asset . 'mountain-pointer-low-completed.webp';
    }
    return $asset . ($open ? 'mountain-pointer-low-unlocked.webp' : 'mountain-pointer-low-locked.webp');
};
?>
<style>
    .monster-page { width: 760px; max-width: 100%; margin: 0 auto; color: #fff; font-family: Verdana, Arial, sans-serif; }
    .monster-page a { color: #ffd98a; }

    .monster-topbar { position: relative; background: linear-gradient(to bottom, #2c1740, #4a2166); border: 2px solid #1c0e2a; border-radius: 6px 6px 0 0; padding: 8px 70px 8px 14px; margin-bottom: 0; text-align: center; }
    .monster-topbar .label { font-size: 14px; font-weight: bold; color: #ffd98a; }
    .monster-progress { height: 14px; background: #241233; border: 1px solid #0e0617; border-radius: 7px; margin-top: 5px; overflow: hidden; }
    .monster-progress-bar { height: 100%; background: linear-gradient(to right, #a55cff, #6a2bb0); transition: width .3s; }
    .monster-chest-btn { position: absolute; top: 6px; right: 8px; width: 52px; height: 52px; border-radius: 50%; border: 2px solid #7a4b12; background: radial-gradient(circle at 35% 30%, #d9a04c, #8c5a15 70%); color: #fff; font-size: 11px; font-weight: bold; cursor: pointer; padding: 0; }
    .monster-chest-btn img { width: 34px; height: 34px; vertical-align: middle; }
    .monster-chest-btn.done { box-shadow: 0 0 8px #7bd44a; }

    .monster-banner { position: relative; background: linear-gradient(to bottom, #4d2a7a, #241040); border-left: 2px solid #1c0e2a; border-right: 2px solid #1c0e2a; text-align: center; padding: 8px 40px; }
    .monster-banner h2 { margin: 0; font-size: 22px; color: #fff; text-shadow: 0 2px 3px #000; font-weight: bold; letter-spacing: .3px; }
    .monster-help { position: absolute; top: 6px; right: 6px; }
    .monster-help button { background: #f4ead2; border-radius: 50%; width: 30px; height: 30px; border: 1px solid #6b4a12; cursor: pointer; padding: 2px; }
    .monster-help img { width: 24px; height: 24px; vertical-align: middle; }

    .monster-status { display: flex; justify-content: center; gap: 10px; background: linear-gradient(to bottom, #241040, #1a0d2e); padding: 8px 10px; border-left: 2px solid #1c0e2a; border-right: 2px solid #1c0e2a; }
    .monster-status-box { background: linear-gradient(to bottom, #3d5fb8, #22356f); border: 1px solid #7fa6ef; border-radius: 6px; padding: 4px 14px; font-size: 12px; font-weight: bold; color: #fff; text-align: center; min-width: 150px; }
    .monster-status-box img { width: 16px; height: 16px; vertical-align: -3px; }
    .monster-status-box .sub { font-size: 10px; font-weight: normal; color: #d8e4ff; }

    .monster-msg { padding: 6px 10px; margin: 6px 0 0; font-size: 12px; border-radius: 4px; background: #dff0d8; border: 1px solid #7eb56a; color: #24401a; }
    .monster-msg.err { background: #fbe3e1; border-color: #a3362c; color: #5a1a15; }
    .monster-shoponly { background: #fbe3e1; border: 1px solid #a3362c; color: #5a1a15; padding: 8px; margin-bottom: 8px; font-size: 12px; border-radius: 4px; }

    .monster-board { position: relative; width: 760px; max-width: 100%; height: 1013px; margin: 0 auto; background: url('<?= $asset ?>mountain.webp') center top / 100% 100% no-repeat; border: 4px solid #1c0e2a; border-radius: 0 0 6px 6px; overflow: hidden; box-sizing: border-box; }
    .monster-board * { box-sizing: border-box; }

    .monster-node { position: absolute; width: 44px; height: 60px; margin-left: -22px; background-size: contain; background-position: center; background-repeat: no-repeat; background-color: transparent; border: 0; padding: 0; cursor: default; z-index: 2; appearance: none; -webkit-appearance: none; }
    .monster-node.unlocked { cursor: pointer; filter: drop-shadow(0 0 4px rgba(255, 225, 120, .95)); z-index: 3; }
    .monster-node.unlocked:hover { transform: scale(1.12); }
    .monster-node.done { opacity: .7; cursor: default; filter: grayscale(.25); }
    .monster-node.locked { opacity: .85; }
    .monster-node.hit { filter: drop-shadow(0 0 5px rgba(120, 220, 255, .95)); }
    .monster-node.equip-unlocked { filter: drop-shadow(0 0 5px rgba(255, 170, 60, .95)); }

    .monster-equipment { position: absolute; top: 180px; left: 14px; z-index: 4; background: rgba(20, 12, 34, .82); border: 3px solid #6d4a1a; border-radius: 4px; }
    .monster-equipment .row { position: relative; width: 50px; height: 50px; border-top: 2px solid #3b2a12; }
    .monster-equipment .row:first-child { border-top: 0; }
    .monster-equipment .row img { width: 50px; height: 50px; vertical-align: middle; }
    .monster-equipment .lvl { position: absolute; left: 2px; bottom: 1px; font-size: 10px; color: #ffe24a; font-weight: bold; text-shadow: 0 1px 1px #000; }
    .monster-equipment .row.max .lvl { color: #7bff6a; }
    .monster-equipment .modifier { width: 50px; height: 50px; line-height: 50px; text-align: center; font-size: 15px; font-weight: bold; color: #fff; background: linear-gradient(to right, #5a5a5a 0%, #046214 25%, #053a66 50%, #860607 75%, #2f045f 100%); border-top: 2px solid #3b2a12; }

    .monster-side { position: absolute; right: 10px; z-index: 4; width: 64px; height: 64px; border-radius: 50%; border: 2px solid #7a4b12; background: radial-gradient(circle at 35% 30%, #d9a04c, #8c5a15 70%); cursor: pointer; padding: 0; }
    .monster-side img { width: 46px; height: 46px; vertical-align: middle; }
    .monster-side.shop { top: 176px; }
    .monster-side.rank { top: 280px; }

    .monster-note { position: absolute; left: 10px; bottom: 8px; z-index: 5; font-size: 10px; color: #eee; background: rgba(0,0,0,.5); padding: 3px 7px; border-radius: 3px; }
    .monster-new { position: absolute; left: 50%; bottom: 20px; transform: translateX(-50%); z-index: 6; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 5px; padding: 8px 22px; font-weight: bold; font-size: 13px; cursor: pointer; }

    .monster-modal { position: fixed; inset: 0; background: rgba(10, 6, 18, .6); z-index: 900; display: flex; align-items: center; justify-content: center; }
    .monster-modal.hidden { display: none; }
    .monster-dialog { position: relative; width: 460px; max-width: 94vw; max-height: 88vh; overflow-y: auto; background: #efe0bd; border: 2px solid #8c5f0d; border-radius: 8px; box-shadow: 0 6px 22px rgba(0,0,0,.55); padding: 14px 14px 16px; text-align: center; color: #3a2a12; }
    .monster-dialog h3 { margin: 0 0 8px; font-size: 17px; }
    .monster-dialog .close { position: absolute; top: 4px; right: 7px; border: 0; background: none; font-size: 20px; font-weight: bold; color: #6b3f00; cursor: pointer; line-height: 1; }
    .monster-dialog p { margin: 6px 0; font-size: 12px; line-height: 1.45; }
    .monster-dialog .hpbar { height: 16px; background: #c9ab77; border: 1px solid #6b4a12; border-radius: 8px; overflow: hidden; margin: 8px 0; }
    .monster-dialog .hpbar-fill { height: 100%; background: linear-gradient(to bottom, #d9534f, #8c1f1b); }
    .monster-dialog .stats { display: flex; justify-content: center; gap: 18px; margin: 8px 0; font-size: 12px; }
    .monster-btn { display: inline-block; background: linear-gradient(to bottom, #c08a45, #6b4512); color: #fff; border: 1px solid #3d2607; border-radius: 4px; padding: 8px 20px; font-weight: bold; font-size: 13px; text-decoration: none; cursor: pointer; margin: 4px 3px 0; }
    .monster-btn.green { background: linear-gradient(to bottom, #5cb85c, #2d7a2d); }
    .monster-btn:disabled { opacity: .55; cursor: default; }
    .monster-rank { background: #f4e4bc; border: 2px solid #8c5f0d; border-radius: 6px; overflow: hidden; margin-bottom: 10px; text-align: left; }
    .monster-rank .bar { background: linear-gradient(to bottom, #b58b4c, #7d510f); color: #fff; font-weight: bold; font-size: 12px; padding: 5px 8px; }
    .monster-rank table { width: 100%; border-collapse: collapse; }
    .monster-rank td, .monster-rank th { padding: 3px 6px; font-size: 11px; text-align: left; border-bottom: 1px solid #c9ab77; }
    .monster-rank th { font-size: 10px; text-transform: uppercase; color: #6b4a22; }
    .monster-rank td.num, .monster-rank th.num { text-align: right; white-space: nowrap; }
    .monster-help-text { text-align: left; }
    .monster-help-text p { font-size: 12px; }

    /* Texto legivel nos dialogos claros com o tema modern */
    .monster-dialog h3,
    .monster-dialog p,
    .monster-dialog .stats,
    .monster-dialog .stats strong,
    .monster-rank td,
    .monster-rank th { color: #3a2a12 !important; }
    .monster-rank .bar { color: #fff !important; }
    /* Botoes legiveis nos dialogos claros com o tema dark */
    .theme-dark .monster-dialog button,
    .theme-dark .monster-dialog .btn,
    .theme-dark #monster-shop-modal .btn {
        background: linear-gradient(to bottom, #724c32 0%, #4b301f 50%, #352115 100%) !important;
        border-color: #352115 !important;
        color: #f5e1bc !important;
        text-shadow: none !important;
    }
    .theme-dark .monster-dialog button:hover,
    .theme-dark .monster-dialog .btn:hover,
    .theme-dark #monster-shop-modal .btn:hover {
        background: linear-gradient(to bottom, #875b3c 0%, #5d3d28 50%, #462c1d 100%) !important;
        color: #fff !important;
    }
</style>

<div id="monster-app">
<div class="monster-page">
    <div class="monster-topbar">
        <div class="label"><?= str_replace(['{done}', '{total}'], [(int) $rows_done, (int) $rows_total], __('screens.event_monster.progress', '{done}/{total} Encontros superados')) ?></div>
        <div class="monster-progress"><div class="monster-progress-bar" style="width: <?= (int) round(((int) $rows_done / max(1, (int) $rows_total)) * 100) ?>%;"></div></div>
        <button type="button" class="monster-chest-btn<?= $rows_done >= $rows_total ? ' done' : '' ?>" data-open="monster-rank-modal" title="<?= htmlspecialchars(__('screens.event_monster.ranking', 'Classificação')) ?>">
            <img src="<?= $asset ?>shop-chest.webp" alt="">
        </button>
    </div>

    <div class="monster-banner">
        <div class="monster-help"><button type="button" data-open="monster-help-modal" title="<?= __('screens.event_monster.help', 'Ajuda') ?>"><img src="<?= $asset ?>help.webp" alt="?"></button></div>
        <h2><?= __('screens.event_monster.title', 'Monstro da Montanha Negra') ?></h2>
    </div>

    <div class="monster-status">
        <div class="monster-status-box">
            <img src="<?= $asset ?>icon_energy.webp" alt=""> <span id="monster-energy"><?= (int) $energy ?></span> / <?= (int) $energy_max ?>
            <div class="sub" id="monster-energy-timer" data-seconds="<?= (int) $energy_seconds ?>">
                <?php if ($energy < $energy_max && $energy_time !== ''): ?>
                    <?= sprintf(__('screens.event_monster.next_energy', 'Próxima em %s'), $energy_time) ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="monster-status-box">
            <img src="<?= $asset ?>icon_currency.webp" alt=""> <span id="monster-crystals"><?= number_format((int) $crystals, 0, ',', '.') ?></span>
            <div class="sub"><?= __('screens.event_monster.crystals', 'Cristais') ?></div>
        </div>
        <div class="monster-status-box">
            <img src="<?= $asset ?>icon_equip.webp" alt=""> <?= (int) $equipment_count ?> / <?= count($equipment) ?>
            <div class="sub"><?= sprintf(__('screens.event_monster.damage', 'Dano %d'), (int) $damage) ?> &middot; +<?= (int) $bonus_percent ?>%</div>
        </div>
    </div>

    <?php if ($flash !== null): ?>
        <div class="monster-msg<?= $flash_error ? ' err' : '' ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <?php if ($shop_only): ?>
        <div class="monster-shoponly"><?= __('screens.event_monster.shop_only', 'O evento terminou. Só a loja está aberta.') ?></div>
    <?php endif; ?>
    <div class="monster-msg monster-ajax-msg" id="monster-ajax-msg" style="display:none; margin:6px 0 0;"></div>

    <div class="monster-board" id="monster-board">
        <div class="monster-equipment" title="<?= htmlspecialchars(__('screens.event_monster.equipment', 'Equipamento')) ?>">
            <?php foreach ($equipment as $piece): ?>
                <?php $isMax = (int) $piece['level'] >= (int) $piece['max']; ?>
                <div class="row<?= $isMax ? ' max' : '' ?>" title="<?= htmlspecialchars($equip_names[$piece['key']] ?? $piece['key']) ?>">
                    <img src="<?= $asset . htmlspecialchars($piece['img']) ?>" alt="">
                    <span class="lvl"><?= (int) $piece['level'] ?>/<?= (int) $piece['max'] ?></span>
                </div>
            <?php endforeach; ?>
            <div class="modifier" title="<?= htmlspecialchars(__('screens.event_monster.bonus_help', 'Cada nível de equipamento dá +1% de cristais e +3 de dano.')) ?>">+<?= (int) $bonus_percent ?>%</div>
        </div>

        <button type="button" class="monster-side shop" data-open="monster-shop-modal" title="<?= htmlspecialchars(__('screens.event_monster.shop', 'Loja do evento')) ?>">
            <img src="<?= $asset ?>shop-chest.webp" alt="">
        </button>
        <button type="button" class="monster-side rank" data-open="monster-rank-modal" title="<?= htmlspecialchars(__('screens.event_monster.ranking', 'Classificação')) ?>">
            <img src="<?= $asset ?>ranking.webp" alt="">
        </button>

        <?php foreach ($nodes as $node): ?>
            <?php
            $nid = (int) $node['id'];
            $done = !empty($node['done']);
            $open = !empty($node['unlocked']);
            if (!empty($shop_only) || $cleared) {
                $open = false;
            }
            $cls = 'monster-node ' . $row_class($node['y']);
            if ($done) {
                $cls .= ' done';
            } elseif ($open) {
                $cls .= ' unlocked';
            } else {
                $cls .= ' locked';
            }
            if ($node['type'] === 'equipment' && !$done && $open) {
                $cls .= ' equip-unlocked';
            }
            if ($node['type'] === 'beast') {
                $cls .= ' beast';
            }
            if ($done) {
                $name = __('screens.event_monster.node_done', 'Encontro superado');
            } elseif ($node['type'] === 'beast') {
                $name = __('screens.event_monster.node_beast', 'Monstro feroz');
            } elseif ($node['type'] === 'equipment') {
                $name = str_replace('{equip}', $equip_names[$node['equip']] ?? $node['equip'], __('screens.event_monster.node_equipment', 'Encontro de equipamento: {equip}'));
            } else {
                $name = __('screens.event_monster.node_normal', 'Encontro da montanha');
            }
            ?>
            <?php if ($open && !$shop_only): ?>
                <a href="#" role="button" tabindex="0" class="<?= $cls ?>"
                        style="left: <?= $node['left'] ?>%; bottom: <?= $node['bottom'] ?>%; background-image: url('<?= $node_image($node) ?>');"
                        data-node-open="<?= $nid ?>"
                        data-node-name="<?= htmlspecialchars($name) ?>"
                        data-node-hp="<?= (int) $node['hp_current'] ?>"
                        data-node-max="<?= (int) $node['hp'] ?>"
                        data-node-reward="<?= (int) $node['reward'] ?>"
                        data-node-type="<?= htmlspecialchars($node['type']) ?>"
                        data-node-equip="<?= htmlspecialchars($equip_names[$node['equip']] ?? '') ?>"
                        title="<?= htmlspecialchars($name) ?>"></a>
            <?php else: ?>
                <div class="<?= $cls ?>"
                     style="left: <?= $node['left'] ?>%; bottom: <?= $node['bottom'] ?>%; background-image: url('<?= $node_image($node) ?>');"
                     title="<?= htmlspecialchars($name) ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($cleared && !$shop_only): ?>
            <form method="post" action="<?= $back_url ?>" class="monster-ajax-form" style="position:absolute; left:50%; bottom:20px; transform:translateX(-50%); z-index:6;">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <button type="submit" name="next_mountain" value="1" class="monster-new"><?= __('screens.event_monster.next_mountain', 'Nova montanha') ?></button>
            </form>
        <?php endif; ?>

        <div class="monster-note">
            <?= sprintf(__('screens.event_monster.mountain_no', 'Montanha %d'), (int) $mountain) ?>
            &middot; <?= sprintf(__('screens.event_monster.your_rank', 'A tua posição: %s'), $player_rank > 0 ? '#' . (int) $player_rank : __('screens.event_monster.no_rank', 'sem cristais')) ?>
            &middot; <?= (int) $players ?> <?= __('screens.event_monster.players', 'jogadores') ?>
        </div>
    </div>

    <p style="color:#3a2a12; font-size:11px; margin:6px 0 0;">
        <?= __('screens.event_monster.ends', 'Termina em') ?> <strong><?= htmlspecialchars($end_date_str) ?></strong>.
        <?= __('screens.event_monster.shop_window', 'A loja do evento fica aberta 24 horas depois do fim.') ?>
    </p>
</div>

<?php if (!$shop_only): ?>
<div class="monster-modal hidden" id="monster-node-modal">
    <div class="monster-dialog">
        <button type="button" class="close" data-close>&times;</button>
        <h3 id="monster-node-title"></h3>
        <p id="monster-node-kind"></p>
        <div class="hpbar"><div class="hpbar-fill" id="monster-node-hpbar" style="width: 100%;"></div></div>
        <div class="stats">
            <span><?= __('screens.event_monster.hp', 'Vida do encontro') ?>: <strong id="monster-node-hp"></strong></span>
            <span><?= __('screens.event_monster.damage', 'Dano %d') ?>: <strong><?= (int) $damage ?></strong></span>
        </div>
        <p><?= __('screens.event_monster.reward_label', 'Cristais ao superar:') ?> <strong id="monster-node-reward"></strong></p>
        <form method="post" action="<?= $back_url ?>" class="monster-ajax-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="node_id" id="monster-node-id" value="0">
            <button type="submit" name="attack" value="1" class="monster-btn green" id="monster-attack-btn" <?= ($energy < 1 || $cleared) ? 'disabled' : '' ?>>
                <?= __('screens.event_monster.attack', 'Atacar (1 energia)') ?>
            </button>
        </form>
        <?php if ($energy < 1): ?>
            <p><?= __('screens.event_monster.err_no_energy', 'Não tens energia. Espera pela próxima.') ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="monster-modal hidden" id="monster-rank-modal">
    <div class="monster-dialog">
        <button type="button" class="close" data-close>&times;</button>
        <h3><?= __('screens.event_monster.ranking', 'Classificação') ?></h3>
        <div class="monster-rank">
            <div class="bar"><?= __('screens.event_monster.ranking_crystals', 'Mais cristais ganhos') ?></div>
            <table>
                <tr>
                    <th width="24">#</th>
                    <th><?= __('screens.event_monster.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_monster.crystals', 'Cristais') ?></th>
                    <th class="num"><?= __('screens.event_monster.cleared_col', 'Encontros') ?></th>
                </tr>
                <?php if (empty($top)): ?>
                    <tr><td colspan="4"><?= __('screens.event_monster.no_players', 'Ainda ninguém atacou a montanha.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($top as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                            <td class="num"><?= (int) $row['best'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
        <div class="monster-rank">
            <div class="bar"><?= __('screens.event_monster.ranking_climbers', 'Mais encontros superados') ?></div>
            <table>
                <tr>
                    <th width="24">#</th>
                    <th><?= __('screens.event_monster.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_monster.cleared_col', 'Encontros') ?></th>
                    <th class="num"><?= __('screens.event_monster.crystals', 'Cristais') ?></th>
                </tr>
                <?php if (empty($top_climbers)): ?>
                    <tr><td colspan="4"><?= __('screens.event_monster.no_players', 'Ainda ninguém atacou a montanha.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($top_climbers as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= (int) $row['best'] ?></td>
                            <td class="num"><?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<div class="monster-modal hidden" id="monster-help-modal">
    <div class="monster-dialog">
        <button type="button" class="close" data-close>&times;</button>
        <h3><?= __('screens.event_monster.title', 'Monstro da Montanha Negra') ?></h3>
        <div class="monster-help-text">
            <p><?= __('screens.event_monster.intro', 'Sobe a montanha e supera os encontros até chegar ao monstro no topo. Cada ataque gasta 1 de energia.') ?></p>
            <p><?= __('screens.event_monster.help_text', 'Os encontros da fila de baixo estão abertos. Depois de superares um encontro, os vizinhos da fila de cima abrem. Cada encontro dá cristais; alguns dão equipamento que aumenta o dano (+3 por nível) e os cristais (+1% por nível). Com 4 níveis a peça fica completa. Ao derrotar o monstro sobes a uma nova montanha. Troca os cristais na loja do evento.') ?></p>
            <p><?= __('screens.event_monster.forge_help', 'Cada nível de equipamento dá +3 de dano e +1% de cristais no fim de cada encontro.') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function () {
    var monsterUrl = <?= json_encode($back_url) ?>;
    var monsterShopUrl = <?= json_encode('game.php?village=' . (int) $village['id'] . '&screen=event_monster_shop&ajax=shop_html') ?>;
    var monsterIntervalId = null;

    function monsterReplaceApp(html) {
        var $tmp = $('<div>').html(html || '');
        var $newApp = $tmp.find('#monster-app').first();
        if ($newApp.length) {
            $('#monster-app').replaceWith($newApp);
        }
    }

    function monsterShowMsg(msg, ok) {
        if (!msg) { return; }
        if (window.nwMessage && window.nwMessage(msg, ok, 5000)) { return; }
        var $box = $('#monster-ajax-msg');
        if (!$box.length) { return; }
        $box.addClass('monster-msg');
        $box.toggleClass('err', !ok);
        $box.text(msg).show();
    }

    function monsterCloseModals() {
        $('.monster-modal').addClass('hidden');
    }

    function monsterLoadShop() {
        var $content = $('#monster-shop-content');
        if (!$content.length) { return; }
        $content.html(<?= json_encode(__('screens.event_shop.loading', 'A carregar...')) ?>);
        $.get(monsterShopUrl).done(function (html) {
            $content.html(html || '');
        }).fail(function () {
            $content.text(<?= json_encode(__('screens.event_monster.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>);
        });
    }
    window.openMonsterShop = function () {
        $('#monster-shop-modal').removeClass('hidden');
        monsterLoadShop();
    };

    function monsterFillModal(btn) {
        var $b = $(btn);
        var hp = parseInt($b.attr('data-node-hp'), 10) || 0;
        var max = parseInt($b.attr('data-node-max'), 10) || 1;
        var type = $b.attr('data-node-type');
        $('#monster-node-title').text($b.attr('data-node-name'));
        $('#monster-node-id').val($b.attr('data-node-open'));
        $('#monster-node-hp').text(hp + ' / ' + max);
        $('#monster-node-hpbar').css('width', Math.max(0, Math.min(100, Math.round(hp * 100 / max))) + '%');
        $('#monster-node-reward').text($b.attr('data-node-reward'));
        var kind = <?= json_encode(__('screens.event_monster.node_normal', 'Encontro da montanha')) ?>;
        if (type === 'beast') { kind = <?= json_encode(__('screens.event_monster.node_beast', 'Monstro feroz')) ?>; }
        else if (type === 'equipment') { kind = <?= json_encode(__('screens.event_monster.node_equipment_type', 'Encontro de equipamento')) ?> + ': ' + ($b.attr('data-node-equip') || ''); }
        $('#monster-node-kind').text(kind);
        $('#monster-node-modal').removeClass('hidden');
    }

    $(document).on('click', '#monster-app [data-node-open]', function (e) {
        e.preventDefault();
        monsterFillModal(this);
    });
    $(document).on('keydown', '#monster-app [data-node-open]', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            monsterFillModal(this);
        }
    });
    $(document).on('click', '#monster-app [data-open]', function (e) {
        e.preventDefault();
        $('#' + $(this).attr('data-open')).removeClass('hidden');
    });
    $(document).on('click', '#monster-app [data-open="monster-shop-modal"]', function (e) {
        e.preventDefault();
        monsterLoadShop();
    });
    $(document).on('click', '#monster-app [data-close]', function (e) {
        e.preventDefault();
        $(this).closest('.monster-modal').addClass('hidden');
    });
    $(document).on('click', '#monster-app .monster-modal', function (e) {
        if (e.target === this) { $(this).addClass('hidden'); }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') { monsterCloseModals(); }
    });
    $(document).on('submit', '#monster-app form.monster-ajax-form', function (e) {
        e.preventDefault();
    });
    $(document).on('click', '#monster-app form.monster-ajax-form button[type="submit"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        if ($btn.prop('disabled')) { return false; }
        var $form = $btn.closest('form');
        var name = $btn.attr('name') || '';
        var action = '';
        var data = { csrf_token: $form.find('input[name="csrf_token"]').val() };
        if (name === 'attack') {
            action = 'attack';
            data.node_id = $form.find('input[name="node_id"]').val();
        } else if (name === 'next_mountain') {
            action = 'next_mountain';
        } else {
            return true;
        }
        data.ajax_action = action;
        $('#monster-app').css('opacity', '0.6');
        $.post(monsterUrl, data, null, 'json').done(function (res) {
            $('#monster-app').css('opacity', '1');
            if (res && res.success) {
                monsterReplaceApp(res.html);
                monsterCloseModals();
                monsterShowMsg(res.message || '', true);
                monsterInitTimer();
            } else {
                monsterShowMsg((res && res.error) ? res.error : <?= json_encode(__('screens.event_monster.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>, false);
            }
        }).fail(function () {
            $('#monster-app').css('opacity', '1');
            monsterShowMsg(<?= json_encode(__('screens.event_monster.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>, false);
        });
        return false;
    });

    function monsterSyncEnergy() {
        $.post(monsterUrl, { csrf_token: <?= json_encode($_SESSION['csrf_token'] ?? '') ?>, ajax_action: 'tick' }, null, 'json').done(function (res) {
            if (res && res.success && res.html) {
                monsterReplaceApp(res.html);
                monsterInitTimer();
            } else {
                monsterIntervalId = setTimeout(monsterSyncEnergy, 5000);
            }
        }).fail(function () {
            monsterIntervalId = setTimeout(monsterSyncEnergy, 5000);
        });
    }

    function monsterInitTimer() {
        if (monsterIntervalId) {
            clearTimeout(monsterIntervalId);
            clearInterval(monsterIntervalId);
            monsterIntervalId = null;
        }
        var $timer = $('#monster-energy-timer');
        if (!$timer.length) { return; }
        var left = parseInt($timer.attr('data-seconds'), 10) || 0;
        if (left <= 0) { return; }
        var tpl = <?= json_encode(__('screens.event_monster.next_energy', 'Próxima em %s')) ?>;
        var render = function () {
            var m = Math.floor(left / 60);
            var s = left % 60;
            $timer.text(tpl.replace('%s', m + ':' + (s < 10 ? '0' : '') + s));
        };
        render();
        monsterIntervalId = setInterval(function () {
            left--;
            if (left <= 0) {
                clearInterval(monsterIntervalId);
                monsterIntervalId = null;
                monsterSyncEnergy();
            } else {
                render();
            }
        }, 1000);
    }

    monsterInitTimer();
})();
</script>

<!-- Shop Modal -->
<div class="monster-modal hidden" id="monster-shop-modal">
    <div class="monster-dialog" style="width: 860px; max-width: 94vw; max-height: 88vh; overflow-y: auto; text-align: left; padding: 16px;">
        <button type="button" class="close" data-close>&times;</button>
        <div id="monster-shop-content"><?= __('screens.event_shop.loading', 'A carregar...') ?></div>
    </div>
</div>
</div><!-- /#monster-app -->
<?php /* fim da vista */ ?>
