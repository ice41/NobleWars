<?php
/**
 * Vista do evento Acampamento das Catapultas.
 *
 * Dados: $village, $user, $player, $map, $map_size, $legend, $energy,
 *        $energy_max, $energy_seconds, $currency, $points, $destroyed, $shots,
 *        $hits, $accuracy, $remaining, $total_buildings, $camp_done, $camps,
 *        $player_rank, $players, $top_destroyers, $top_accuracy,
 *        $end_date_str, $shop_only
 *
 * Todas as acções são por AJAX: o JS substitui só #catapult-app.
 */
$asset = 'graphic/events/Acampamento_de_catapultas/';
$map_asset = $asset . 'map/';
$top_destroyers = isset($top_destroyers) && is_array($top_destroyers) ? $top_destroyers : [];
$top_accuracy = isset($top_accuracy) && is_array($top_accuracy) ? $top_accuracy : [];
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '');
$back_url = 'game.php?village=' . (int) $village['id'] . '&screen=event_catapult';
$user_id = (int) ($user['id'] ?? 0);

$energy_time = '';
if ($energy_seconds > 0) {
    $energy_time = intdiv((int) $energy_seconds, 60) . ':' . str_pad((string) ((int) $energy_seconds % 60), 2, '0', STR_PAD_LEFT);
}

$building_names = [
    'barracks' => __('screens.event_catapult.b_barracks', 'Quartel'),
    'command' => __('screens.event_catapult.b_command', 'Sala de Comando'),
    'farm' => __('screens.event_catapult.b_farm', 'Fazenda'),
    'market' => __('screens.event_catapult.b_market', 'Mercado'),
    'smith' => __('screens.event_catapult.b_smith', 'Ferreiro'),
    'stable' => __('screens.event_catapult.b_stable', 'Estábulo'),
];
$hits_map = $map['shot'] ?? [];
$terrain = $map['terrain'] ?? [];
$zoom = 50 + (10 * (int) $map_size);
?>
<style>
    .catapult-page { width: 700px; max-width: 100%; margin: 0 auto; color: #3a2a12; font-family: Verdana, Arial, sans-serif; }
    .catapult-page a { color: #6b3f00; }

    .catapult-head { position: relative; display: flex; gap: 12px; align-items: flex-start; margin-bottom: 8px; padding-right: 0; }
    .catapult-head-left { flex: 1; min-width: 0; }
    .catapult-head .logo { float: left; width: 86px; margin: 0 10px 4px 0; }
    .catapult-head h2 { margin: 0 0 6px; font-size: 19px; color: #3a2a12; font-weight: bold; }
    .catapult-head .intro { margin: 0 0 5px; font-size: 11px; line-height: 1.45; }
    .catapult-head .ends { margin: 0; font-size: 11px; font-weight: bold; }
    .catapult-help-btn { display: inline-block; font-size: 11px; font-weight: bold; text-decoration: none; cursor: pointer; margin-bottom: 4px; }
    .catapult-shop-card { width: 136px; flex-shrink: 0; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; text-align: center; color: #3a2a12; }
    .catapult-shop-card .head { background: linear-gradient(to bottom, #a3763f, #6b4a12); color: #fff; font-weight: bold; padding: 4px; font-size: 11px; border-radius: 4px 4px 0 0; }
    .catapult-shop-card img { width: 58px; margin: 4px 0 2px; }
    .catapult-shop-card .btn-visit { display: block; margin: 2px 6px 8px; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 5px; font-weight: bold; font-size: 11px; text-decoration: none; cursor: pointer; }

    .catapult-msg { border-radius: 4px; padding: 6px 10px; margin: 0 0 6px; font-size: 12px; background: #dff0d8; border: 1px solid #7eb56a; color: #2a5a1c; }
    .catapult-msg.err { background: #fbe3e1; border-color: #a3362c; color: #5a1a15; }
    .catapult-shoponly { background: #fbe3e1; border: 1px solid #a3362c; color: #5a1a15; padding: 8px; margin-bottom: 8px; font-size: 12px; border-radius: 4px; }

    .catapult-stats { display: flex; gap: 12px; justify-content: center; margin: 6px 0 8px; }
    .catapult-stat { position: relative; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; overflow: hidden; text-align: center; min-width: 170px; }
    .catapult-stat .label { background: linear-gradient(to bottom, #a3763f, #6b4a12); color: #fff; font-weight: bold; padding: 4px 8px; font-size: 12px; }
    .catapult-stat .value { padding: 7px 10px 4px; font-size: 14px; font-weight: bold; }
    .catapult-stat .value img { width: 16px; height: 16px; vertical-align: -3px; }
    .catapult-stat .sub { padding: 0 8px 6px; font-size: 10px; font-weight: normal; color: #6b4a22; }
    .catapult-buy-ammo { display: inline-block; margin-left: 5px; font-size: 12px; font-weight: bold; color: #2d7a2d; cursor: pointer; text-decoration: underline; }

    .catapult-map-tools { display: flex; align-items: center; justify-content: center; gap: 10px; margin: 4px 0 8px; font-size: 11px; flex-wrap: wrap; }
    .catapult-map-tools input[type="range"] { width: 120px; vertical-align: middle; }
    .catapult-camp-info { font-size: 11px; font-weight: bold; }

    .catapult-map-area { display: flex; align-items: flex-start; gap: 6px; }
    .hit-history { display: flex; flex-direction: column; gap: 3px; width: 26px; flex: 0 0 26px; padding-top: 3px; }
    .hit-history .history-item { width: 26px; height: 26px; line-height: 24px; text-align: center; font-weight: bold; font-size: 12px; color: #fff; border-radius: 3px; border: 1px solid rgba(0, 0, 0, .35); box-shadow: inset 0 1px 0 rgba(255, 255, 255, .25); cursor: default; }
    .hit-history .history-item.hit { background: #2d7a2d; }
    .hit-history .history-item.miss { background: #b3261a; }
    .hit-history-empty { width: 26px; height: 26px; border: 1px dashed #b99a5e; border-radius: 3px; opacity: .5; }
    .catapult-map-wrap { width: 100%; flex: 1; min-width: 0; background: #4c3a22; border: 3px solid #8c5f0d; border-radius: 4px; padding: 3px; box-sizing: border-box; }
    .catapult-map-wrap * { box-sizing: border-box; }
    .catapult-map { display: grid; grid-template-columns: repeat(10, 1fr); width: 100%; margin: 0 auto; transition: width .2s; background: #36521f; }
    .catapult-map.energy-spent .camp-tile { cursor: default; }
    .camp-tile { position: relative; display: block; width: 100%; aspect-ratio: 1 / 1; border: 0; padding: 0; margin: 0; background-size: 100% 100%; background-position: center; background-repeat: no-repeat; cursor: crosshair; overflow: hidden; appearance: none; -webkit-appearance: none; text-decoration: none; }
    .camp-tile.shot { cursor: default; }
    .camp-tile.shot-miss { background-image: url('<?= $map_asset ?>tile_crater_01.webp'); }
    .camp-tile.shot-hit { cursor: default; }
    .camp-tile:not(.shot):hover { box-shadow: inset 0 0 0 2px #ffd98a; }

    .smoke-animation { position: absolute; inset: 0; background: url('<?= $asset ?>smoke_animation.png') 0 0 / 900% 100% no-repeat; animation: catapult-smoke 1.6s steps(9) infinite; pointer-events: none; }
    .explosion-animation { position: absolute; inset: 0; background: url('<?= $asset ?>explosion_animation.png') 0 0 / 1100% 100% no-repeat; animation: catapult-explosion .7s steps(11) 1 forwards; pointer-events: none; z-index: 3; }
    @keyframes catapult-smoke { from { background-position: 0 0; } to { background-position: -900% 0; } }
    @keyframes catapult-explosion { from { background-position: 0 0; } to { background-position: -1100% 0; } }

    .catapult-new-camp-row { text-align: center; margin: 8px 0; }
    .catapult-btn { display: inline-block; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 7px 20px; font-weight: bold; font-size: 12px; cursor: pointer; }
    .catapult-btn:disabled { opacity: .55; cursor: default; }

    .catapult-legend { display: flex; flex-wrap: wrap; justify-content: center; gap: 4px 16px; margin: 8px 0; font-size: 11px; /* legenda */ }
    .catapult-legend .item { display: inline-flex; align-items: center; gap: 4px; }
    .catapult-legend .item img { width: 16px; height: 16px; }
    .catapult-legend .item.done { color: #7a6a50; }

    .catapult-ranks { display: flex; gap: 10px; margin-top: 8px; align-items: flex-start; }
    .catapult-rank { flex: 1; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; overflow: hidden; }
    .catapult-rank .bar { background: linear-gradient(to bottom, #b58b4c, #7d510f); color: #fff; font-weight: bold; font-size: 12px; padding: 5px 8px; display: flex; justify-content: space-between; align-items: center; }
    .catapult-rank .bar .clock { font-size: 10px; font-weight: normal; }
    .catapult-rank table { width: 100%; border-collapse: collapse; }
    .catapult-rank td, .catapult-rank th { padding: 3px 5px; font-size: 10px; text-align: left; border-bottom: 1px solid #c9ab77; }
    .catapult-rank th { font-size: 9px; text-transform: uppercase; color: #6b4a22; }
    .catapult-rank td.num, .catapult-rank th.num { text-align: right; white-space: nowrap; }
    .catapult-rank tr.is_me { background: #f7e3a8; font-weight: bold; }
    .catapult-rank .none { padding: 8px; font-size: 10px; color: #6b4a22; }

    .catapult-modal { position: fixed; inset: 0; background: rgba(20, 12, 4, .55); z-index: 900; display: flex; align-items: center; justify-content: center; }
    .catapult-modal.hidden { display: none; }
    .catapult-dialog { position: relative; width: 460px; max-width: 94vw; max-height: 88vh; overflow-y: auto; background: #efe0bd; border: 2px solid #8c5f0d; border-radius: 8px; box-shadow: 0 6px 22px rgba(0,0,0,.55); padding: 14px 14px 16px; text-align: center; color: #3a2a12; }
    .catapult-dialog h3 { margin: 0 0 8px; font-size: 17px; }
    .catapult-dialog .close { position: absolute; top: 4px; right: 7px; border: 0; background: none; font-size: 20px; font-weight: bold; color: #6b3f00; cursor: pointer; line-height: 1; }
    .catapult-dialog p { margin: 6px 0; font-size: 12px; line-height: 1.45; }
    .catapult-help-text { text-align: left; }
    .catapult-help-text p { font-size: 12px; }

    /* Texto legivel no dialogo claro com o tema modern */
    .catapult-dialog h3,
    .catapult-dialog p { color: #3a2a12 !important; }
    /* Botoes legiveis no dialogo claro com o tema dark */
    .theme-dark .catapult-dialog button,
    .theme-dark .catapult-dialog .btn,
    .theme-dark #catapult-shop-modal .btn {
        background: linear-gradient(to bottom, #724c32 0%, #4b301f 50%, #352115 100%) !important;
        border-color: #352115 !important;
        color: #f5e1bc !important;
        text-shadow: none !important;
    }
    .theme-dark .catapult-dialog button:hover,
    .theme-dark .catapult-dialog .btn:hover,
    .theme-dark #catapult-shop-modal .btn:hover {
        background: linear-gradient(to bottom, #875b3c 0%, #5d3d28 50%, #462c1d 100%) !important;
        color: #fff !important;
    }
</style>

<div id="catapult-app">
<div class="catapult-page">
    <div class="catapult-head">
        <div class="catapult-head-left">
            <img class="logo" src="<?= $asset ?>event_logo.webp" alt="">
            <h2><?= __('screens.event_catapult.title', 'Acampamento das Catapultas') ?></h2>
            <p class="intro"><?= __('screens.event_catapult.intro', 'Os inimigos esconderam um acampamento na floresta. Dispara sobre as casas do mapa para destruir os edifícios e recuperar Bens.') ?></p>
            <p class="ends"><?= __('screens.event_catapult.ends', 'Termina em') ?> <strong><?= htmlspecialchars($end_date_str) ?></strong>.
                <?= __('screens.event_catapult.shop_window', 'A loja do evento fica aberta 24 horas depois do fim.') ?></p>
            <a class="catapult-help-btn" href="#" data-open="catapult-help-modal">? <?= __('screens.event_catapult.help', 'Ajuda') ?></a>
        </div>
        <div class="catapult-shop-card">
            <div class="head"><?= __('screens.event_catapult.shop', 'Loja do evento') ?></div>
            <img src="<?= $asset ?>buildings/shop-chest.webp" alt="">
            <span class="btn-visit" role="button" tabindex="0" onclick="openCatapultShop(); return false;"><?= __('screens.event_catapult.visit_shop', 'Visite') ?></span>
        </div>
    </div>

    <div class="catapult-msg" id="catapult-ajax-msg" style="display:none;"></div>

    <?php if ($shop_only): ?>
        <div class="catapult-shoponly"><?= __('screens.event_catapult.shop_only', 'O evento terminou. Só a loja está aberta.') ?></div>
    <?php endif; ?>

    <div class="catapult-stats">
        <div class="catapult-stat">
            <div class="label"><?= __('screens.event_catapult.ammo', 'Munições') ?></div>
            <div class="value">
                <img src="<?= $asset ?>icon_energy.webp" alt="">
                <span id="catapult-energy"><?= (int) $energy ?></span> / <?= (int) $energy_max ?>
            </div>
            <div class="sub" id="catapult-energy-timer" data-seconds="<?= (int) $energy_seconds ?>">
                <?php if ($energy < $energy_max && $energy_time !== ''): ?>
                    <?= sprintf(__('screens.event_catapult.next_ammo', 'Próxima em %s'), $energy_time) ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="catapult-stat">
            <div class="label"><?= __('screens.event_catapult.currency', 'Bens recuperados') ?></div>
            <div class="value">
                <img src="<?= $asset ?>icon_currency.webp" alt="">
                <span id="catapult-currency"><?= number_format((int) $currency, 0, ',', '.') ?></span>
            </div>
            <div class="sub"><?= sprintf(__('screens.event_catapult.total_destroyed', 'Edifícios destruídos: %d'), (int) $destroyed) ?></div>
        </div>
    </div>

    <div class="catapult-map-tools">
        <span class="catapult-camp-info"><?= str_replace(['{done}', '{total}'], [(int) ($total_buildings - $remaining), (int) $total_buildings], __('screens.event_catapult.camp_progress', 'Edifícios no acampamento: {done} / {total}')) ?></span>
        <label style="display:none;"><?= __('screens.event_catapult.map_size', 'Tamanho do mapa:') ?>
            <input type="range" id="catapult-map-size" min="1" max="5" step="1" value="<?= (int) $map_size ?>" <?= $shop_only ? 'disabled' : '' ?>>
        </label>
    </div>

    <div class="catapult-map-area">
    <div class="hit-history" title="<?= htmlspecialchars(__('screens.event_catapult.history_title', 'Últimos tiros')) ?>">
        <?php if (empty($history)): ?>
            <span class="hit-history-empty"></span>
        <?php else: ?>
            <?php foreach ($history as $h): ?>
                <span class="history-item <?= $h['hit'] ? 'hit' : 'miss' ?>" title="<?= htmlspecialchars($h['title']) ?>"><?= $h['hit'] ? 'H' : 'M' ?></span>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="catapult-map-wrap" id="catapult-event-map">
        <div class="catapult-map<?= $energy < 1 ? ' energy-spent' : '' ?>" id="catapult-map" style="width: <?= (int) $zoom ?>%;">
            <?php for ($y = 0; $y < \App\Models\EventCatapultModel::GRID; $y++): ?>
                <?php for ($x = 0; $x < \App\Models\EventCatapultModel::GRID; $x++): ?>
                    <?php
                    $key = $x . ',' . $y;
                    $terrain_name = $terrain[$y][$x] ?? 'grass_01';
                    $is_shot = array_key_exists($key, $hits_map);
                    $is_hit = $is_shot && !empty($hits_map[$key]);
                    $bg = $map_asset . 'tile_' . $terrain_name . '.webp';
                    if ($is_shot && !$is_hit) {
                        $bg = $map_asset . 'tile_crater_01.webp';
                    }
                    ?>
                    <?php if ($is_shot): ?>
                        <div class="camp-tile shot <?= $is_hit ? 'shot-hit' : 'shot-miss' ?>"
                             style="background-image: url('<?= $bg ?>');"
                             title="<?= $is_hit ? htmlspecialchars(__('screens.event_catapult.tile_hit', 'Edifício destruído')) : htmlspecialchars(__('screens.event_catapult.tile_miss', 'Tiro falhado')) ?>">
                            <?php if ($is_hit): ?><div class="smoke-animation"></div><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <?php if ($shop_only): ?>
                            <div class="camp-tile" style="background-image: url('<?= $bg ?>');"></div>
                        <?php else: ?>
                            <a href="#" role="button" tabindex="0" class="camp-tile"
                                    data-x="<?= $x ?>" data-y="<?= $y ?>"
                                    style="background-image: url('<?= $bg ?>');"
                                    title="<?= htmlspecialchars(sprintf(__('screens.event_catapult.tile_title', 'Disparar sobre a casa (%d, %d)'), $x + 1, $y + 1)) ?>"></a>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endfor; ?>
            <?php endfor; ?>
        </div>
    </div>
    </div>

    <?php if ($camp_done && !$shop_only): ?>
        <div class="catapult-new-camp-row">
            <button type="button" class="catapult-btn" id="catapult-new-camp"><?= __('screens.event_catapult.new_camp', 'Novo acampamento') ?></button>
        </div>
    <?php endif; ?>

    <div class="catapult-legend">
        <?php foreach ($legend as $item): ?>
            <span class="item<?= (int) $item['done'] >= (int) $item['total'] ? ' done' : '' ?>">
                <img src="<?= $asset ?>buildings/<?= htmlspecialchars($item['img']) ?>" alt="">
                <?= (int) $item['done'] ?>/<?= (int) $item['total'] ?> - <?= htmlspecialchars($building_names[$item['key']] ?? $item['key']) ?>
            </span>
        <?php endforeach; ?>
    </div>

    <div class="catapult-ranks">
        <div class="catapult-rank">
            <div class="bar">
                <span><?= __('screens.event_catapult.ranking_destroyed', 'Edifícios destruídos') ?></span>
                <span class="clock" title="<?= htmlspecialchars(__('screens.event_catapult.ranking_note', 'Classificação do evento')) ?>">#</span>
            </div>
            <table>
                <tr>
                    <th width="22">#</th>
                    <th><?= __('screens.event_catapult.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_catapult.destroyed_col', 'Destruído') ?></th>
                    <th class="num"><?= __('screens.event_catapult.reward_col', 'Recompensa') ?></th>
                </tr>
                <?php if (empty($top_destroyers)): ?>
                    <tr><td colspan="4" class="none"><?= __('screens.event_catapult.no_players', 'Ainda ninguém disparou.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($top_destroyers as $i => $row): ?>
                        <tr<?= (int) $row['user_id'] === $user_id ? ' class="is_me"' : '' ?>>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= (int) $row['destroyed'] ?></td>
                            <td class="num"><?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
        <div class="catapult-rank">
            <div class="bar">
                <span><?= __('screens.event_catapult.ranking_accuracy', 'Maior precisão') ?></span>
                <span class="clock" title="<?= htmlspecialchars(__('screens.event_catapult.ranking_accuracy_note', 'Mínimo de 5 tiros')) ?>">#</span>
            </div>
            <table>
                <tr>
                    <th width="22">#</th>
                    <th><?= __('screens.event_catapult.player', 'Jogador') ?></th>
                    <th class="num"><?= __('screens.event_catapult.accuracy_col', '% Precisão') ?></th>
                    <th class="num"><?= __('screens.event_catapult.reward_col', 'Recompensa') ?></th>
                </tr>
                <?php if (empty($top_accuracy)): ?>
                    <tr><td colspan="4" class="none"><?= __('screens.event_catapult.no_players', 'Ainda ninguém disparou.') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($top_accuracy as $i => $row): ?>
                        <tr<?= (int) $row['user_id'] === $user_id ? ' class="is_me"' : '' ?>>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? ('#' . $row['user_id'])) ?></td>
                            <td class="num"><?= (int) $row['accuracy'] ?>%</td>
                            <td class="num"><?= number_format((int) $row['points'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <p style="margin: 6px 0 0; font-size: 10px;">
        <?= sprintf(__('screens.event_catapult.your_rank', 'A tua posição: %s'), $player_rank > 0 ? '#' . (int) $player_rank : __('screens.event_catapult.no_rank', 'sem edifícios')) ?>
        &middot; <?= sprintf(__('screens.event_catapult.your_accuracy', 'Precisão: %d%%'), (int) $accuracy) ?>
        (<?= (int) $hits ?>/<?= (int) $shots ?>)
        &middot; <?= (int) $players ?> <?= __('screens.event_catapult.players', 'jogadores') ?>
    </p>
</div>

<?php if (!$shop_only): ?>
<div class="catapult-modal hidden" id="catapult-help-modal">
    <div class="catapult-dialog">
        <button type="button" class="close" data-close>&times;</button>
        <h3><?= __('screens.event_catapult.title', 'Acampamento das Catapultas') ?></h3>
        <div class="catapult-help-text">
            <p><?= __('screens.event_catapult.intro', 'Os inimigos esconderam um acampamento na floresta. Dispara sobre as casas do mapa para destruir os edifícios e recuperar Bens.') ?></p>
            <p><?= __('screens.event_catapult.help_text', 'Cada tiro gasta 1 munição e deixa a casa em cratera. Se a casa esconder um edifício, ele é destruído e dá Bens recuperados. Os edifícios estão escondidos nas casas de floresta: Quartel, Sala de Comando, Fazenda, Mercado, Ferreiro e Estábulo. Quando destruíres os 15 edifícios do acampamento podes abrir um novo acampamento. As munições voltam com o tempo; os Bens recuperados compram itens na loja do evento.') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Shop Modal -->
<div id="catapult-shop-modal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#e3d5b8; border:2px solid #8c5f0d; padding:20px; z-index:1000; width:800px; max-width:94vw; max-height:80vh; overflow-y:auto;">
    <div class="text-right mb-10">
        <button class="btn" onclick="$('#catapult-shop-overlay, #catapult-shop-modal').hide();"><?= __('screens.event_shop.close', 'Fechar') ?></button>
    </div>
    <div id="catapult-shop-content"><?= __('screens.event_shop.loading', 'A carregar...') ?></div>
</div>
<div id="catapult-shop-overlay" class="w-100" style="display:none; position:fixed; top:0; left:0; height:100%; background:rgba(0,0,0,0.7); z-index:999;" onclick="$('#catapult-shop-overlay, #catapult-shop-modal').hide();"></div>
</div><!-- /#catapult-app -->

<script>
(function () {
    var catapultUrl = <?= json_encode($back_url) ?>;
    var catapultCsrf = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
    var catapultIntervalId = null;
    var catapultBusy = false;

    function catapultReplaceApp(html) {
        var $tmp = $('<div>').html(html || '');
        var $newApp = $tmp.find('#catapult-app').first();
        if ($newApp.length) {
            $('#catapult-app').replaceWith($newApp);
        }
    }

    function catapultShowMsg(msg, ok) {
        if (!msg) { return; }
        if (window.nwMessage && window.nwMessage(msg, ok, 5000)) { return; }
        var $box = $('#catapult-ajax-msg');
        if (!$box.length) { return; }
        $box.toggleClass('err', !ok).text(msg).show();
    }

    function catapultCloseModals() {
        $('.catapult-modal').addClass('hidden');
    }

    $(document).on('click', '#catapult-app [data-open]', function (e) {
        e.preventDefault();
        $('#' + $(this).attr('data-open')).removeClass('hidden');
    });
    $(document).on('click', '#catapult-app [data-close]', function (e) {
        e.preventDefault();
        $(this).closest('.catapult-modal').addClass('hidden');
    });
    $(document).on('click', '#catapult-app .catapult-modal', function (e) {
        if (e.target === this) { $(this).addClass('hidden'); }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') { catapultCloseModals(); }
    });

    function catapultPost(data, onDone) {
        $.post(catapultUrl, data, null, 'json').done(function (res) {
            if (res && res.success) {
                catapultReplaceApp(res.html);
                catapultInitTimer();
                if (typeof onDone === 'function') { onDone(res); }
                if (res.message) { catapultShowMsg(res.message, true); }
            } else {
                catapultShowMsg((res && res.error) ? res.error : <?= json_encode(__('screens.event_catapult.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>, false);
                if (typeof onDone === 'function') { onDone(res || {success: false}); }
            }
        }).fail(function () {
            $('#catapult-app').css('opacity', '1');
            catapultShowMsg(<?= json_encode(__('screens.event_catapult.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>, false);
            if (typeof onDone === 'function') { onDone({success: false}); }
        });
    }

    $(document).on('keydown', '#catapult-app .camp-tile[data-x]', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
        }
    });
    $(document).on('click', '#catapult-app .camp-tile[data-x]', function (e) {
        e.preventDefault();
        if (catapultBusy) { return false; }
        var $tile = $(this);
        var x = $tile.attr('data-x');
        var y = $tile.attr('data-y');
        catapultBusy = true;
        $('#catapult-app').css('opacity', '0.85');
        $tile.append('<div class="explosion-animation"></div>');
        var sent = false;
        var fire = function () {
            if (sent) { return; }
            sent = true;
            catapultPost({
                csrf_token: catapultCsrf,
                ajax_action: 'hit',
                x: x,
                y: y
            }, function () {
                catapultBusy = false;
                $('#catapult-app').css('opacity', '1');
            });
        };
        $tile.find('.explosion-animation').one('animationend', fire);
        setTimeout(fire, 800);
        return false;
    });

    $(document).on('click', '#catapult-app #catapult-new-camp', function (e) {
        e.preventDefault();
        if (catapultBusy) { return false; }
        catapultBusy = true;
        $(this).prop('disabled', true);
        catapultPost({ csrf_token: catapultCsrf, ajax_action: 'new_camp' }, function () {
            catapultBusy = false;
        });
        return false;
    });

    var catapultSizeTimer = null;
    $(document).on('input', '#catapult-app #catapult-map-size', function () {
        var v = parseInt($(this).val(), 10) || 5;
        $('#catapult-map').css('width', (50 + 10 * v) + '%');
    });
    $(document).on('change', '#catapult-app #catapult-map-size', function () {
        var v = parseInt($(this).val(), 10) || 5;
        if (catapultSizeTimer) { clearTimeout(catapultSizeTimer); }
        catapultSizeTimer = setTimeout(function () {
            catapultPost({ csrf_token: catapultCsrf, ajax_action: 'change_map_size', map_size: v });
        }, 150);
    });

    function catapultSyncEnergy() {
        catapultPost({
            csrf_token: catapultCsrf,
            ajax_action: 'tick'
        }, function (res) {
            if (!res || !res.success) {
                catapultIntervalId = setTimeout(catapultSyncEnergy, 5000);
            }
        });
    }

    function catapultInitTimer() {
        if (catapultIntervalId) {
            clearTimeout(catapultIntervalId);
            clearInterval(catapultIntervalId);
            catapultIntervalId = null;
        }
        var $timer = $('#catapult-energy-timer');
        if (!$timer.length) { return; }
        var left = parseInt($timer.attr('data-seconds'), 10) || 0;
        if (left <= 0) { return; }
        var tpl = <?= json_encode(__('screens.event_catapult.next_ammo', 'Próxima em %s')) ?>;
        var render = function () {
            var m = Math.floor(left / 60);
            var s = left % 60;
            $timer.text(tpl.replace('%s', m + ':' + (s < 10 ? '0' : '') + s));
        };
        render();
        catapultIntervalId = setInterval(function () {
            left--;
            if (left <= 0) {
                clearInterval(catapultIntervalId);
                catapultIntervalId = null;
                catapultSyncEnergy();
            } else {
                render();
            }
        }, 1000);
    }

    window.catapultInitTimer = catapultInitTimer;
    catapultInitTimer();
})();
</script>

<script>
function openCatapultShop() {
    $('#catapult-shop-overlay, #catapult-shop-modal').show();
    $('#catapult-shop-content').html(<?= json_encode(__('screens.event_shop.loading', 'A carregar...')) ?>);
    $.get('/game.php?village=<?= (int) $village['id'] ?>&screen=event_catapult_shop&ajax=shop_html', function(html) {
        var $holder = $('<div>').html(html);
        var $shop = $holder.find('#event-shop-root');
        $('#catapult-shop-content').html($shop.length ? $shop.prop('outerHTML') : html);
    });
}
</script>
