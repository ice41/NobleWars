<?php
/**
 * Vista do evento Batalha da Barricada, no molde da página oficial.
 * Dados: $village, $user, $player, $units, $stage, $total_stages, $completed,
 *        $is_castle, $defenders, $defense, $power, $army_size, $refill_minutes,
 *        $seconds_to_refill, $rank, $contributors, $top, $end_date_str, $shop_only
 */
$asset = 'graphic/events/batalha_de_barricada/';
$ducados = (int) ($player['currency'] ?? 0);

// Posições das 33 etapas no mapa (copiadas da página oficial).
$stage_positions = [
    1 => [234, 58], 2 => [157, 80], 3 => [87, 118], 4 => [34, 171], 5 => [49, 235],
    6 => [40, 316], 7 => [57, 420], 8 => [118, 306], 9 => [183, 290], 10 => [221, 229],
    11 => [278, 170], 12 => [426, 127], 13 => [574, 112], 14 => [650, 188], 15 => [644, 260],
    16 => [634, 340], 17 => [622, 68], 18 => [684, 101], 19 => [721, 178], 20 => [765, 279],
    21 => [525, 332], 22 => [583, 452], 23 => [488, 488], 24 => [404, 472], 25 => [437, 350],
    26 => [352, 369], 27 => [311, 474], 28 => [296, 407], 29 => [195, 383], 30 => [258, 319],
    31 => [321, 252], 32 => [366, 230], 33 => [442, 257],
];

$refill_time = '';
if ($seconds_to_refill > 0) {
    $refill_time = sprintf('%d:%02d', intdiv($seconds_to_refill, 60), $seconds_to_refill % 60);
}

$messages = [
    'hired' => __('screens.event_barricade.msg_hired', 'Unidade contratada.'),
    'win' => __('screens.event_barricade.msg_win', 'Ganhaste a barricada. Passaste à etapa seguinte.'),
    'lose' => __('screens.event_barricade.msg_lose', 'Perdeste o ataque. Perdeste metade das tropas.'),
    'no_ducados' => __('screens.event_barricade.msg_no_ducados', 'Não tens ducados suficientes.'),
    'no_troops' => __('screens.event_barricade.msg_no_troops', 'Não tens tropas. Espera por mais.'),
    'bad_unit' => __('screens.event_barricade.msg_bad_unit', 'Unidade inválida.'),
];
?>
<style>
    .barricade-page { background: #efe0bd; border: 1px solid #b79b6b; padding: 12px; color: #3a2a12; font-family: Verdana, Arial, sans-serif; }
    .barricade-head { overflow: hidden; margin-bottom: 10px; }
    .barricade-head .crest { float: left; width: 100px; margin: 0 12px 4px 0; }
    .barricade-head h2 { margin: 0 0 5px; font-size: 19px; }
    .barricade-head p { margin: 0 0 5px; font-size: 12px; max-width: 520px; }
    .barricade-help { float: right; font-size: 11px; }

    .shop-card { float: right; width: 186px; background: #f6ead0; border: 2px solid #8c5f0d; border-radius: 6px; text-align: center; margin-left: 12px; }
    .shop-card .head { background: linear-gradient(to bottom, #9d6c3c, #7d510f); color: #fff; font-weight: bold; padding: 6px; font-size: 12px; }
    .shop-card img { width: 80px; margin: 6px 0 2px; }
    .shop-card .btn-visit { display: block; margin: 4px 8px 10px; background: linear-gradient(to bottom, #4caf50, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 6px; font-weight: bold; font-size: 12px; text-decoration: none; }

    .ducados-box { display: inline-block; min-width: 150px; background: #f6ead0; border: 2px solid #8c5f0d; border-radius: 8px; text-align: center; padding: 6px 14px; margin: 0 14px 10px 0; vertical-align: top; }
    .ducados-box .head { background: linear-gradient(to bottom, #9d6c3c, #7d510f); color: #fff; font-weight: bold; padding: 3px 10px; border-radius: 4px; font-size: 12px; }
    .ducados-box .value { font-size: 15px; font-weight: bold; margin-top: 6px; }
    .ducados-box img { vertical-align: -3px; }

    .barricade-progress-box { display: inline-block; width: 55%; vertical-align: top; font-size: 12px; }
    .barricade-bar-outer { height: 18px; background: #cbb896; border: 1px solid #7d510f; border-radius: 9px; overflow: hidden; margin: 4px 0 6px; }
    .barricade-bar-inner { height: 100%; background: linear-gradient(to bottom, #8f6b2f, #5c3a1e); }
    .refill-note { font-size: 11px; color: #5c3a1e; }

    /* Moldura e cartas das unidades: medidas da página oficial. */
    .unit-pools-widget { display: inline-block; border-style: solid; border-width: 50px 45px 50px 43px;
        border-image-slice: 50 45 50 43; border-image-repeat: repeat repeat;
        border-image-source: url('<?= $asset ?>units_frame.webp'); background-color: rgb(52, 40, 19); }
    .unit-pools-row { white-space: nowrap; }
    .unit-pool-widget { display: inline-block; text-align: center; margin: 0 7px; vertical-align: top; }
    .unit-pool-widget .portrait { display: block; width: 120px; height: 120px; }
    .unit-pool-widget .unit-name { background-color: rgb(193, 162, 100); background-image: linear-gradient(rgb(229, 194, 126), rgb(193, 162, 100)); padding: 2px 3px; font-weight: bold; font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .unit-pool-widget .count-usable { background-color: #f4e4bc; color: green; font-weight: bold; padding: 2px; font-size: 13px; }
    .unit-pool-widget .count-wounded { background-color: #f4e4bc; color: #b00; font-weight: bold; padding: 2px; font-size: 13px; }
    .unit-pools-widget .unit-actions-widget { background-color: #f4e4bc; margin-top: 7px; padding: 5px; text-align: center; }
    .unit-action { display: inline-block; margin: 0 4px; text-align: center; font-size: 10px; }
    .unit-action .cost { display: block; margin-top: 2px; }

    .barricade-btn { display: inline-block; background: linear-gradient(to bottom, #7d510f, #402a0a); color: #fff; border: 1px solid #000; border-radius: 4px; padding: 4px 10px; font-weight: bold; font-size: 11px; text-decoration: none; cursor: pointer; }
    .barricade-btn.green { background: linear-gradient(to bottom, #2d7a2d, #1a4d1a); }

    .attack-box { border: 1px solid #7D510F; background: #f4e4bc; padding: 10px; margin-top: 10px; text-align: center; }
    .attack-box h3 { margin: 0 0 6px; font-size: 14px; }
    .defender-row { display: inline-block; margin: 0 6px; text-align: center; font-size: 11px; }
    .defender-row img { width: 46px; height: 46px; display: block; margin: 0 auto 2px; }
    .power-line { font-size: 12px; margin: 8px 0; }
    .power-line strong { font-size: 13px; }
    .win-hint { color: #2d7a2d; font-weight: bold; }
    .lose-hint { color: #a3362c; font-weight: bold; }

    /* Campo de batalha: 800x600, igual à página oficial. */
    #board { text-align: center; margin-top: 10px; }
    .board-widget { display: inline-block; overflow: hidden; border: 1px solid #7D510F; }
    .board-widget .map { position: relative; width: 800px; height: 600px; }
    .board-widget .background { position: absolute; left: 0; top: 0; width: 100%; height: 100%; background-size: 100%; background-image: url('<?= $asset ?>battle/background.webp'); }
    .board-widget .paths-container { position: absolute; left: 0; top: 0; width: 100%; height: 100%; background-image: url('<?= $asset ?>battle/paths.webp'); background-size: 100%; }
    .board-widget .stages-container { position: absolute; left: 0; top: 0; }
    .stage-marker-widget { position: absolute; display: block; width: 50px; height: 60px; background-size: 100%; margin-left: -25px; margin-top: -58px; }
    .stage-marker-widget.unlocked { background-image: url('<?= $asset ?>battle/markers/unlocked.webp'); filter: drop-shadow(0 0 2px rgba(0,200,0,1)); }
    .stage-marker-widget.current { filter: drop-shadow(0 0 11px rgba(0,200,0,1)); }
    .stage-marker-widget.locked { background-image: url('<?= $asset ?>battle/markers/locked.webp'); filter: drop-shadow(0 0 2px rgba(255,0,0,1)); opacity: .8; }

    .barricade-msg { background: #eaf5e1; border: 1px solid #2d7a2d; padding: 8px; margin-bottom: 8px; font-size: 12px; }
    .barricade-msg.err { background: #fbe3e1; border-color: #a3362c; }
    .barricade-shoponly { background: #fbe3e1; border: 1px solid #a3362c; padding: 10px; margin-bottom: 10px; font-size: 12px; }

    .barricade-top-table { width: 100%; border-collapse: collapse; }
    .barricade-top-table td, .barricade-top-table th { padding: 4px 6px; font-size: 12px; text-align: left; border-bottom: 1px solid #d9c9a6; }
</style>

<div class="barricade-page">
    <div class="barricade-head">
        <a class="barricade-help" href="<?= $asset ?>exemple/Screenshot_1.png" target="_blank">? <?= __('screens.event_barricade.help', 'Ajuda') ?></a>
        <div class="shop-card">
            <div class="head"><?= __('screens.event_barricade.shop', 'Loja do evento') ?></div>
            <img src="<?= $asset ?>shop-chest.webp" alt="">
            <a class="btn-visit" href="#" onclick="openBarricadeShop(); return false;"><?= __('screens.event_barricade.visit_shop', 'Visite') ?></a>
        </div>
        <img class="crest" src="<?= $asset ?>event_logo@2x.webp" alt="">
        <h2><?= __('screens.event_barricade.title', 'Batalha da Barricada') ?></h2>
        <p><?= __('screens.event_barricade.intro', 'Ganhas tropas do evento com o tempo. Com elas limpas a barricada da tua etapa e passas à seguinte, até chegares ao castelo.') ?></p>
        <p><?= __('screens.event_barricade.ends', 'Termina em') ?> <strong><?= htmlspecialchars($end_date_str) ?></strong>.
            <?= __('screens.event_barricade.shop_window', 'A loja do evento fica aberta 24 horas depois do fim.') ?></p>
    </div>

    <?php if (isset($_GET['success']) && isset($messages[$_GET['success']])): ?>
        <div class="barricade-msg">
            <?= htmlspecialchars($messages[$_GET['success']]) ?>
            <?php if (in_array($_GET['success'], ['win', 'lose'], true) && isset($_GET['attack'])): ?>
                (<?= __('screens.event_barricade.power', 'Ataque') ?> <?= (int) $_GET['attack'] ?>
                / <?= __('screens.event_barricade.defense', 'Defesa') ?> <?= (int) ($_GET['defense'] ?? 0) ?>)
            <?php endif; ?>
        </div>
    <?php elseif (isset($_GET['error']) && isset($messages[$_GET['error']])): ?>
        <div class="barricade-msg err"><?= htmlspecialchars($messages[$_GET['error']]) ?></div>
    <?php endif; ?>

    <?php if ($shop_only): ?>
        <div class="barricade-shoponly">
            <?= __('screens.event_barricade.shop_only', 'A barricada já caiu. A loja fica aberta durante 24 horas.') ?>
        </div>
    <?php endif; ?>

    <div>
        <div class="ducados-box">
            <div class="head"><?= __('screens.event_barricade.ducados', 'Ducados') ?></div>
            <div class="value">
                <img src="<?= $asset ?>icon_currency.webp" width="16" height="16" alt="">
                <span id="barricade-ducados"><?= number_format($ducados, 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="barricade-progress-box">
            <strong><?= $completed
                ? __('screens.event_barricade.all_clear', 'Limpaste todas as barricadas e o castelo!')
                : sprintf(__('screens.event_barricade.your_stage', 'Barricada %d de %d'), $stage, $total_stages) ?></strong>
            <?php if ($is_castle && !$completed): ?>
                &middot; <span style="color:#a3362c; font-weight:bold;"><?= __('screens.event_barricade.castle', 'Castelo') ?></span>
            <?php endif; ?>
            <div class="barricade-bar-outer">
                <div class="barricade-bar-inner" style="width: <?= (int) floor(($stage - 1) * 100 / $total_stages) ?>%;"></div>
            </div>
            <div class="refill-note">
                <?= sprintf(__('screens.event_barricade.refill_note', 'Ganhas 1 de cada unidade a cada %d minutos.'), (int) $refill_minutes) ?>
                <?php if ($refill_time !== ''): ?>
                    <?= sprintf(__('screens.event_barricade.refill_next', 'Próximas tropas em %s.'), $refill_time) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- As 5 unidades do evento, dentro da moldura dourada -->
    <div class="unit-pools-widget">
        <div class="unit-pools-row">
            <?php foreach ($units as $unit): ?>
                <div class="unit-pool-widget">
                    <img class="portrait" src="<?= $unit['icon'] ?>" alt="<?= htmlspecialchars($unit['name']) ?>">
                    <div class="unit-name"><?= htmlspecialchars($unit['name']) ?></div>
                    <div class="count-usable"><?= (int) $unit['count'] ?></div>
                    <div class="count-wounded">0</div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (!$shop_only): ?>
            <div class="unit-actions-widget">
                <?php foreach ($units as $unit): ?>
                    <form method="post" action="game.php?village=<?= $village['id'] ?>&amp;screen=event_barricade" class="unit-action" style="display: inline-block;">
                        <input type="hidden" name="hire" value="1">
                        <input type="hidden" name="unit" value="<?= $unit['key'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <button type="submit" class="barricade-btn" title="<?= htmlspecialchars($unit['name']) ?>"><?= __('screens.event_barricade.hire', 'Contratar') ?></button>
                        <span class="cost">
                            <img src="<?= $asset ?>icon_currency.webp" width="12" height="12" alt="">
                            <?= (int) $unit['cost'] ?> &middot; <?= (int) $unit['attack'] ?> <?= __('screens.event_barricade.points_short', 'pts') ?>
                        </span>
                    </form>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!$shop_only && !$completed): ?>
        <div class="attack-box">
            <h3>
                <?= $is_castle
                    ? __('screens.event_barricade.attack_castle', 'Atacar o castelo')
                    : sprintf(__('screens.event_barricade.attack_stage', 'Atacar a barricada %d'), $stage) ?>
            </h3>
            <div>
                <?php foreach ($defenders as $defender): ?>
                    <div class="defender-row">
                        <img src="<?= $defender['icon'] ?>" alt="<?= htmlspecialchars($defender['name']) ?>">
                        <?= htmlspecialchars($defender['name']) ?>
                        <div><strong><?= (int) $defender['count'] ?></strong></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="power-line">
                <?= __('screens.event_barricade.your_army', 'As tuas tropas') ?>: <strong><?= (int) $army_size ?></strong>
                &middot; <?= __('screens.event_barricade.power', 'Ataque') ?>: <strong><?= (int) $power ?></strong>
                &middot; <?= __('screens.event_barricade.defense', 'Defesa') ?>: <strong><?= (int) $defense ?></strong>
                <?php if ($power > $defense): ?>
                    <span class="win-hint">&middot; <?= __('screens.event_barricade.can_win', 'Podes ganhar') ?></span>
                <?php else: ?>
                    <span class="lose-hint">&middot; <?= __('screens.event_barricade.need_more', 'Precisas de mais tropas') ?></span>
                <?php endif; ?>
            </p>
            <form method="post" action="game.php?village=<?= $village['id'] ?>&amp;screen=event_barricade">
                <input type="hidden" name="attack" value="1">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <button type="submit" class="barricade-btn green"><?= __('screens.event_barricade.attack', 'Atacar') ?></button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Campo de batalha: o marcador verde mostra a barricada do jogador -->
    <div id="board">
        <div class="board-widget">
            <div class="map">
                <div class="background"></div>
                <div class="paths-container"></div>
                <div class="stages-container">
                    <?php foreach ($stage_positions as $marker => $pos): ?>
                        <?php
                        $isCurrent = !$completed && $marker === $stage;
                        $isCleared = $marker < $stage;
                        $class = $isCurrent ? 'unlocked current' : ($isCleared ? 'unlocked' : 'locked');
                        $label = $marker === $total_stages
                            ? __('screens.event_barricade.castle', 'Castelo')
                            : sprintf(__('screens.event_barricade.attack_stage', 'Atacar a barricada %d'), $marker);
                        ?>
                        <div class="stage-marker-widget <?= $class ?>"
                             data-stage="<?= $marker ?>"
                             title="<?= htmlspecialchars($label) ?>"
                             style="left: <?= $pos[0] ?>px; top: <?= $pos[1] ?>px;"></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <h4 style="margin: 12px 0 4px;"><?= __('screens.event_barricade.ranking', 'Melhores jogadores') ?></h4>
    <p style="margin: 0 0 6px; font-size: 11px;">
        <?= __('screens.event_barricade.your_rank', 'A tua posição') ?>:
        <?= $rank > 0 ? '#' . $rank : __('screens.event_barricade.no_rank', 'sem pontos') ?>
    </p>
    <table class="barricade-top-table">
        <tr>
            <th width="50">#</th>
            <th><?= __('screens.event_barricade.player', 'Jogador') ?></th>
            <th width="110"><?= __('screens.event_barricade.stage', 'Etapa') ?></th>
            <th width="120"><?= __('screens.event_barricade.points', 'Pontos') ?></th>
        </tr>
        <?php if (empty($top)): ?>
            <tr><td colspan="4"><?= __('screens.event_barricade.no_contributors', 'Ainda ninguém limpou uma barricada.') ?></td></tr>
        <?php else: ?>
            <?php foreach ($top as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                    <td><?= min((int) $total_stages, max(1, (int) $row['stage'])) ?> / <?= (int) $total_stages ?></td>
                    <td><?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<!-- Shop Modal -->
<div id="barricade-shop-modal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#e3d5b8; border:2px solid #8c5f0d; padding:20px; z-index:1000; width:800px; max-height:80vh; overflow-y:auto;">
    <div class="text-right mb-10">
        <button class="btn" onclick="$('#barricade-shop-overlay, #barricade-shop-modal').hide();"><?= __('screens.event_shop.close', 'Fechar') ?></button>
    </div>
    <div id="barricade-shop-content"><?= __('screens.event_shop.loading', 'A carregar...') ?></div>
</div>
<div id="barricade-shop-overlay" class="w-100" style="display:none; position:fixed; top:0; left:0; height:100%; background:rgba(0,0,0,0.7); z-index:999;" onclick="$('#barricade-shop-overlay, #barricade-shop-modal').hide();"></div>

<script>
function openBarricadeShop() {
    $('#barricade-shop-overlay, #barricade-shop-modal').show();
    $('#barricade-shop-content').html(<?= json_encode(__('screens.event_shop.loading', 'A carregar...')) ?>);
    $.get('/game.php?village=<?= (int) $village['id'] ?>&screen=event_barricade_shop&ajax=shop_html', function(html) {
        var $holder = $('<div>').html(html);
        var $shop = $holder.find('#event-shop-root');
        $('#barricade-shop-content').html($shop.length ? $shop.prop('outerHTML') : html);
    });
}
</script>
