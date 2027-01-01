<div class="map-screen">
    <?php
    $getMapGraphic = function ($graphicName) use ($map_folder) {
        if ($map_folder === 'map_dark') {
            $parts = explode('/', $graphicName);
            $filename = array_pop($parts);
            if (strpos($filename, 'n_') !== 0) {
                $graphicName = (count($parts) > 0 ? implode('/', $parts) . '/' : '') . 'n_' . $filename;
            }
        }
        return "graphic/{$map_folder}/{$graphicName}";
    };
    ?>
    <h2><?= __('screens.map.continent') ?> <span id="continent_id"><?= $mapa['kontynent'] ?></span></h2>

    <!-- JS Error Debug Overlay -->
    <div id="js-debug-errors" style="color: #a94442; font-weight: bold; background-color: #f2dede; border: 2px solid #ebccd1; padding: 12px; border-radius: 4px; display: none; margin: 15px 0; font-family: monospace; font-size: 13px; z-index: 999999; position: relative;"></div>
    <script>
    window.addEventListener('error', function(e) {
        var errDiv = document.getElementById('js-debug-errors');
        if (errDiv) {
            errDiv.style.display = 'block';
            errDiv.innerHTML += '<div style="margin-bottom: 5px;">⚠️ JS Error: ' + e.message + ' at ' + e.filename + ':' + e.lineno + '</div>';
        }
    });
    </script>

    <!-- Map specific styles -->
    <link rel="stylesheet" href="/css/map.css?v=<?= file_exists(__DIR__ . '/../../../public/css/map.css') ? filemtime(__DIR__ . '/../../../public/css/map.css') : '1' ?>" />

    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="/css/leaflet.css" />

    <!-- Map Mode Toggle -->
    <!-- <div style="margin: 10px 0; text-align: right;">
        <button id="toggle-drag-mode" class="btn" style="font-size: 11px;">
            <span id="mode-text">🖱️ Ativar Modo Arrastável</span>
        </button>
    </div> -->

    <!-- Static Map Container -->
    <div id="map-static">
        <table class="padding2">
            <tr>
                <td valign="top">
                    <!-- Map table hidden when using JS map -->
                    <table class="map_container padding2" cellspacing="0" cellpadding="0" style="display: none;">
                        <tr>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] - $mapa['polowa'] ?>&y=<?= $mapa['y'] - $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_nw.png"
                                        style="z-index:1; position:relative;" alt="" /></a>
                            </td>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] ?>&y=<?= $mapa['y'] - $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_n.png"
                                        style="z-index:1; position:relative;" alt="map/map_n.png" /></a></td>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] + $mapa['polowa'] ?>&y=<?= $mapa['y'] - $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_ne.png"
                                        style="z-index:1; position:relative;" alt="map/map_ne.png" /></a></td>
                        </tr>
                        <tr>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] - $mapa['polowa'] ?>&y=<?= $mapa['y'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_w.png"
                                        style="z-index:1; position:relative;" alt="map/map_w.png" /></a></td>
                            <td>
                                <table
                                    style="border: 1px solid rgb(248, 237, 206); background-color: rgb(248, 237, 206); border-spacing: 0px; vertical-align:middle;padding: 0px 0px;"
                                    cellpadding="0" cellspacing="0">
                                    <?php foreach ($y_coords as $y): ?>
                                        <tr>
                                            <td width="20"><?= $y ?></td>
                                            <?php foreach ($x_coords as $x): ?>
                                                <?php $coords = $x . '|' . $y; ?>
                                                <?php
                                                // Check faith coverage
                                                $has_faith = false;
                                                foreach ($faith_circles as $fc) {
                                                    $dist = sqrt(pow($x - $fc['x'], 2) + pow($y - $fc['y'], 2));
                                                    if ($dist <= $fc['radius']) {
                                                        $has_faith = true;
                                                        break;
                                                    }
                                                }
                                                
                                                // Check watchtower coverage
                                                $has_watchtower = false;
                                                foreach ($watchtower_circles as $wtc) {
                                                    $dist = sqrt(pow($x - $wtc['x'], 2) + pow($y - $wtc['y'], 2));
                                                    if ($dist <= $wtc['radius']) {
                                                        $has_watchtower = true;
                                                        break;
                                                    }
                                                }
                                                ?>

                                                <?php if (!$mapLibrary->isVillage($coords)): ?>
                                                    <?php if ($mapLibrary->isGhost($coords)): ?>
                                                        <?php
                                                        $ghost = $mapLibrary->getGhostData($coords);
                                                        $isPending = $ghost['status'] === 'pending';
                                                        $inviteUrl = $isPending 
                                                            ? "game.php?village=" . $village['id'] . "&screen=profile&mode=invite" 
                                                            : "game.php?village=" . $village['id'] . "&screen=profile&mode=invite&invite_x=" . $x . "&invite_y=" . $y;
                                                        $inviteText = $isPending ? __('screens.map.invited_friend') : __('screens.map.invite_friend');
                                                        $graphicFile = (isset($map_folder) && $map_folder === 'map_dark') ? 'n_ghost.png' : 'ghost.png';
                                                        ?>
                                                        <td id="tile_<?= $x ?>_<?= $y ?>" style="position: relative;">
                                                            <a href="<?= $inviteUrl ?>">
                                                                <img src="graphic/<?= $map_folder ?>/<?= $graphicFile ?>" 
                                                                     title="<?= $inviteText ?> (<?= $x ?>|<?= $y ?>)" 
                                                                     alt="<?= $inviteText ?>" />
                                                            </a>
                                                            <?php if ($has_faith): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                            <?php if ($has_watchtower): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php elseif ($mapLibrary->isDecoration($coords)): ?>
                                                        <?php $dec = $mapLibrary->getDecoration($coords); ?>
                                                        <td id="tile_<?= $x ?>_<?= $y ?>" style="position: relative;">
                                                            <img src="<?= $getMapGraphic($dec['type'] . '.png') ?>" alt="" />
                                                            <?php if ($has_faith): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                            <?php if ($has_watchtower): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php elseif ($mapLibrary->isBush($coords)): ?>
                                                        <td id="tile_<?= $x ?>_<?= $y ?>" style="position: relative;">
                                                            <img src="<?= $getMapGraphic($mapLibrary->getBushType($coords) . '.png') ?>"
                                                                alt="" />
                                                            <?php if ($has_faith): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                            <?php if ($has_watchtower): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php elseif ($mapLibrary->isGrass($coords)): ?>
                                                        <td id="tile_<?= $x ?>_<?= $y ?>" style="position: relative;">
                                                            <img src="<?= $getMapGraphic($mapLibrary->getGrassType($coords) . '.png') ?>"
                                                                alt="" />
                                                            <?php if ($has_faith): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                            <?php if ($has_watchtower): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php else: ?>
                                                        <td id="tile_<?= $x ?>_<?= $y ?>" style="position: relative;">
                                                            <img src="<?= $getMapGraphic('gras1.png') ?>" alt="" />
                                                            <?php if ($has_faith): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                            <?php if ($has_watchtower): ?>
                                                                <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <td id="tile_<?= $x ?>_<?= $y ?>"
                                                        style="<?= $mapLibrary->getVillageColorStyle($coords, $village['id'], $user['id'], $user['ally'] ?? -1) ?> position: relative;">
                                                        <div style="width: 53px; height: 38px;">
                                                            <a id="map"
                                                                href="game.php?village=<?= $village['id'] ?>&screen=info_village&id=<?= $mapLibrary->getVillageId($coords) ?>">
                                                                <img src="<?= $getMapGraphic($mapLibrary->getVillageGraphic($coords)) ?>"
                                                                    title="<?= $mapLibrary->getVillageName($coords) ?> (<?= $x ?>|<?= $y ?>) K<?= $mapLibrary->getContinent($coords) ?> - <?= $mapLibrary->getPlayerInfo($coords) ?> - <?= $mapLibrary->getAllyInfo($coords) ?>"
                                                                    alt="" />
                                                                <?= $mapLibrary->getVillageStatus($coords, $user['id'], $user['ally'] ?? -1) ?>
                                                                <?php if ($mapLibrary->getVillageId($coords) === $village['id']): ?>
                                                                    <img src="graphic/<?= $map_folder ?>/home.png" style="position: absolute; top: -50%; left: -25%; width: 150%; height: 200%; z-index: 5; pointer-events: none;" alt="" />
                                                                <?php endif; ?>
                                                                <?php if ($has_faith): ?>
                                                                    <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(0, 0, 255, 0.15); pointer-events: none;"></div>
                                                                <?php endif; ?>
                                                                <?php if ($has_watchtower): ?>
                                                                    <div style="position:absolute; top:0; left:0; width:53px; height:38px; background-color: rgba(150, 255, 0, 0.2); pointer-events: none;"></div>
                                                                <?php endif; ?>
                                                            </a>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>

                                    <tr>
                                        <td height="20"></td>
                                        <?php foreach ($x_coords as $x): ?>
                                            <td><?= $x ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                </table>
                            </td>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] + $mapa['polowa'] ?>&y=<?= $mapa['y'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_e.png"
                                        style="z-index:1; position:relative;" alt="map/map_e.png" /></a></td>
                        </tr>
                        <tr>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] - $mapa['polowa'] ?>&y=<?= $mapa['y'] + $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_sw.png"
                                        style="z-index:1; position:relative;" alt="map/map_sw.png" /></a></td>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] ?>&y=<?= $mapa['y'] + $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_s.png"
                                        style="z-index:1; position:relative;" alt="map/map_s.png" /></a></td>
                            <td align="center"><a
                                    href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $mapa['x'] + $mapa['polowa'] ?>&y=<?= $mapa['y'] + $mapa['polowa'] ?>"><img
                                        src="graphic/<?= $map_folder ?>/map_se.png"
                                        style="z-index:1; position:relative;" alt="map/map_se.png" /></a></td>
                        </tr>
                    </table>

                    <!-- JavaScript Map System (replaces static map table) -->
                    <div id="js-map-container"
                        style="width: <?= $mapSize * 53 + 54 ?>px; height: <?= $mapSize * 38 + 50 ?>px;"></div>

                    <table
                        style="border: 1px solid rgb(140, 95, 13); background-color: rgb(244, 228, 188); margin-left: 0px; border-collapse: separate; text-align: left; width: auto;"
                        class="padding2" width="1">
                        <tbody>
                            <tr class="nowrap">
                                <td class="small" valign="top"><?= __('screens.map.legend_default') ?></td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(255, 255, 255); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_selected') ?>
                                </td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(240, 200, 0); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;">
                                    <?= __('screens.map.legend_own_villages') ?>
                                </td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(0, 0, 244); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_tribe') ?>
                                </td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(150, 150, 150); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_barbarian') ?>
                                </td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(130, 60, 10); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_other') ?>
                                </td>
                            </tr>
                            <tr class="nowrap">
                                <td class="small"></td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(0, 0, 0); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_sleep') ?></td>
                                <td
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 9px; height: 9px; border-radius: 50%; background-color: rgb(115, 255, 143); border: 1px solid rgba(0, 0, 0, 0.45);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_bonus') ?></td>
                                <td
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 9px; height: 9px; border-radius: 50%; background-color: rgb(255, 102, 0); border: 1px solid rgba(0, 0, 0, 0.45);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_attacked') ?></td>
                                <td style="padding: 0px; width: 15px; min-width: 15px; height: 15px;">
                                    <img src="graphic/command/attack.webp" alt=""
                                        style="display: block; width: 15px; height: 15px; border: 2px solid #E00000;" />
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_incoming') ?></td>
                            </tr>
                            <tr class="nowrap">
                                <td class="small" valign="top"><?= __('screens.map.legend_tribe') ?></td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(0, 160, 244); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_allied') ?>
                                </td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(128, 0, 128); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                <td class="small" style="white-space: normal;"><?= __('screens.map.legend_nap') ?></td>
                                <td class="legend-swatch"
                                    style="padding: 0px; width: 15px; min-width: 15px; height: 15px; text-align: center; vertical-align: middle;">
                                    <span
                                        style="display: inline-block; width: 15px; height: 15px; box-sizing: border-box; vertical-align: middle; background-color: rgb(244, 0, 0); border: 1px solid rgba(0, 0, 0, 0.35);"></span>
                                </td>
                                                                    <td class="small" style="white-space: normal;"><?= __('screens.map.legend_enemies') ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>


                    <div style="margin-top: 8px; font-weight: bold;">
                        <a href="#" id="map-colors-toggle">&raquo; <?= __('screens.map.manage_highlights') ?></a>
                    </div>

                    <div id="map-colors-wrap" style="display: none;">
                    <br>

                    <table class="vis padding2" width="100%" id="map-colors-box">
                        <tr>
                            <th><b><?= __('screens.map.map_colors') ?: 'Cores do mapa' ?></b></th>
                        </tr>
                        <?php
                        $mapColorRows = [
                            'own' => [__('screens.map.legend_own_villages'), 'Suas aldeias', '#F0C800'],
                            'tribe' => [__('screens.map.legend_tribe'), 'Sua tribo', '#0000F4'],
                            'ally' => [__('screens.map.legend_allied'), 'Aliados', '#00A0F4'],
                            'nap' => [__('screens.map.legend_nap'), 'PNA', '#800080'],
                            'enemy' => [__('screens.map.legend_enemies'), 'Inimigos', '#F40000'],
                            'barbarian' => [__('screens.map.legend_barbarian'), 'Aldeias bárbaras', '#969696'],
                            'other' => [__('screens.map.legend_other'), 'Outros jogadores', '#823C0A'],
                            'bonus' => [__('screens.map.legend_bonus'), 'Aldeias de bónus', '#73FF8F'],
                            'attacked' => [__('screens.map.legend_attacked'), 'Atacadas por mim (24h)', '#FF6600'],
                            'incoming' => [__('screens.map.legend_incoming'), 'Ataques chegando', '#ED0000'],
                        ];
                        foreach ($mapColorRows as $colorKey => $colorRow): ?>
                            <tr>
                                <td style="padding: 3px 6px; white-space: nowrap;">
                                    <?= trim($colorRow[0], ": ") ?: $colorRow[1] ?></td>
                                <td style="padding: 3px 6px; text-align: right;">
                                    <input type="color" class="map-color-input" data-color-key="<?= $colorKey ?>"
                                        value="<?= $colorRow[2] ?>"
                                        style="width: 46px; height: 22px; padding: 0; border: 1px solid #8C5F0D; background: none; cursor: pointer;" />
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="2" style="padding: 6px; text-align: center;">
                                <button type="button" class="btn" id="map-colors-reset"
                                    style="font-size: 11px;"><?= __('screens.map.map_colors_reset') ?: 'Repor' ?></button>
                            </td>
                        </tr>
                    </table>
                    </div>

                    <?php
                    $tipOptions = [
                        'moral' => __('screens.map.tooltip_moral', ':Moral'),
                        'resources' => __('screens.map.tip_show_resources', ':Mostrar recursos'),
                        'population' => __('screens.map.tip_show_population', ':Mostrar população'),
                        'dealers' => __('screens.map.tip_dealers', ':Comerciantes'),
                        'reservations' => __('screens.map.tip_reservations', ':Mostrar reservas'),
                        'units' => __('screens.map.tip_units', ':Unidades'),
                        'local_units' => __('screens.map.tip_local_units', ':Unidades locais'),
                        'unit_time' => __('screens.map.tip_unit_time', ':Mostrar tempo das unidades'),
                        'buildings' => __('screens.map.tip_buildings', ':Mostrar níveis dos edifícios'),
                        'notes' => __('screens.map.tip_notes', ':Mostrar notas'),
                        'incomings' => __('screens.map.tip_incomings', ':Mostrar ataques a chegar'),
                        'agreement' => __('screens.map.tip_agreement', ':Mostrar acordo'),
                        'groups' => __('screens.map.tip_groups', ':Mostrar grupos'),
                    ];
                    ?>

                    <div style="margin-top: 10px; font-weight: bold;">
                        <a href="game.php?village=<?= $village['id'] ?>&screen=edytuj_kolory_graczy">&raquo; <?= __('screens.ally.mark_on_map') ?: 'Marcar jogador no mapa' ?></a>
                    </div>

                    <?php if (!empty($recent_targets)): ?>
                        <table class="vis padding2" width="100%" style="margin-top: 8px;" id="recent-targets">
                            <tr>
                                <th><b><?= __('screens.map.recent_targets') ?></b></th>
                            </tr>
                            <tr>
                                <td style="padding: 5px;">
                                    <?php foreach ($recent_targets as $target): ?>
                                        <a href="game.php?village=<?= $village['id'] ?>&screen=map&x=<?= $target['x'] ?>&y=<?= $target['y'] ?>"
                                            style="display: inline-block; margin: 2px 4px 2px 0; padding: 1px 6px; border: 1px solid #8C5F0D; background-color: #F4E4BC; color: #5C3B0A; font-weight: bold; white-space: nowrap; text-decoration: none;"
                                            title="<?= htmlspecialchars($target['name']) ?> (<?= $target['x'] ?>|<?= $target['y'] ?>)"><?= htmlspecialchars($target['name']) ?>
                                            (<?= $target['x'] ?>|<?= $target['y'] ?>)</a>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        </table>
                    <?php endif; ?>

                </td>
                <td valign="top" width="520"
                    style="padding-left: 10px; width: 520px; min-width: 520px;">
                    <!-- World Minimap (sem cabeçalho nem tabela: pode crescer) -->
                    <div id="world-minimap" style="padding: 10px; text-align: center;"></div>

                    <br>

                    <table class="vis padding2" width="100%">
                        <tr>
                            <th><b><?= __('screens.map.center_map') ?></b></th>
                        </tr>
                        <tr>
                            <td>
                                <form action="game.php?village=<?= $village['id'] ?>&screen=map" method="get">
                                    <input type="hidden" name="village" value="<?= $village['id'] ?>" />
                                    <input type="hidden" name="screen" value="map" />
                                    <table>
                                        <tr>
                                            <td>x: <input type="text" name="x" value="<?= $mapa['x'] ?>" size="5" /> y:
                                                <input type="text" name="y" value="<?= $mapa['y'] ?>" size="5" />
                                            </td>
                                            <td><input class="btn btn-defult" type="submit"
                                                    value="<?= __('screens.map.map_coord_btn') ?>"
                                                    style="font-size: 10pt;" /></td>
                                        </tr>
                                    </table>
                                </form>
                            </td>
                        </tr>
                    </table>

                    <br>

                    <table class="vis padding2" width="100%">
                        <tr>
                            <th><b><?= __('screens.map.map_size') ?></b></th>
                        </tr>
                        <tr>
                            <td>
                                <form id="map-size-form"
                                    action="game.php?village=<?= $village['id'] ?>&screen=map&action=zapisz_rozmiar_mapy&x=<?= $mapa['x'] ?>&y=<?= $mapa['y'] ?>"
                                    method="post">
                                    <table class="vis" width="100%">
                                        <tr>
                                            <td width="50%" style="white-space: nowrap;">Mapa:</td>
                                            <td width="50%">
                                                <center>
                                                    <?php
                                                    $mapSizeOptions = [7, 9, 11, 13, 15, 19, 23, 31];
                                                    if (!in_array($mapSize, $mapSizeOptions, true)) {
                                                        $mapSizeOptions[] = $mapSize;
                                                        sort($mapSizeOptions);
                                                    }
                                                    ?>
                                                    <select id="map_size" name="map_size" style="width: 80%;"
                                                        onchange="this.form.submit()">
                                                        <?php foreach ($mapSizeOptions as $sizeOption): ?>
                                                            <option value="<?= $sizeOption ?>"
                                                                <?= ($mapSize === $sizeOption) ? 'selected' : '' ?>><?= $sizeOption ?>x<?= $sizeOption ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </center>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="50%" style="white-space: nowrap;">Minimapa:</td>
                                            <td width="50%">
                                                <center>
                                                    <select id="minimap_size" style="width: 80%;"
                                                        onchange="if(window.worldMinimap) window.worldMinimap.setWorldSize(this.value);">
                                                        <?php foreach ([20, 30, 40, 50, 60, 70, 80, 90, 100, 110, 120, 140, 160, 180, 200] as $minimapOption): ?>
                                                            <option value="<?= $minimapOption ?>"
                                                                <?= ($minimapOption === 80) ? 'selected' : '' ?>><?= $minimapOption ?>x<?= $minimapOption ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </center>
                                            </td>
                                        </tr>
                                    </table>
                                </form>
                            </td>
                        </tr>
                                        </table>

                    <table class="vis" width="100%" style="margin-top: 8px;">
                        <tr>
                            <th><b><?= __('screens.map.display_options') ?: 'Opções de Exibição' ?></b></th>
                        </tr>
                        <?php if (!empty($config['church'])): ?>
                            <tr>
                                <td style="padding: 5px;">
                                    <label for="cb-map-faith"
                                        style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="checkbox" id="cb-map-faith"
                                            onchange="if(window.jsMapSystem) window.jsMapSystem.toggleFaithCircles(this.checked);" />
                                        <?= __('screens.map.show_church_influence') ?: 'Mostrar raio de influência da Igreja' ?>
                                    </label>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($config['watchtower'])): ?>
                            <tr>
                                <td style="padding: 5px;">
                                    <label for="cb-map-watchtower"
                                        style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="checkbox" id="cb-map-watchtower"
                                            onchange="if(window.jsMapSystem) window.jsMapSystem.toggleWatchtowerCircles(this.checked);" />
                                        <?= __('screens.map.show_watchtower_influence') ?: 'Mostrar raio de influência da Torre de Vigia' ?>
                                    </label>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <tr id="tip-accordion-toggle" style="cursor: pointer; background: #F4E4BC;"
                            title="<?= __('screens.map.tip_accordion_hint', 'Abrir ou fechar') ?>">
                            <td style="padding: 5px; border-top: 1px solid #8C5F0D;">
                                <div style="display: flex; justify-content: space-between; align-items: center; font-weight: bold;">
                                    <span><?= __('screens.map.tip_popup_options', 'Opções do popup') ?></span>
                                    <span id="tip-accordion-arrow" style="display: inline-flex; align-items: center;">
                                        <img src="graphic/icons/villages.png" alt="" width="11" height="11"
                                            style="display: block; transition: transform 0.15s;" />
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <?php foreach ($tipOptions as $tipKey => $tipLabel): ?>
                            <tr class="tip-option-row">
                                <td style="padding: 5px;">
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="checkbox" class="tip-option-input" data-option="<?= $tipKey ?>"
                                            checked />
                                        <?= ltrim(rtrim($tipLabel, ':'), ':') ?>
                                    </label>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="tip-option-row">
                            <td style="padding: 2px 6px 4px; font-size: 10px; opacity: 0.75;">
                                * <?= __('screens.map.tip_own_only', 'próprias aldeias') ?>
                            </td>
                        </tr>
                    </table>


                </td>
            </tr>
        </table>

    </div>

    <!-- Leaflet Map Container (hidden by default) -->
    <div id='map-leaflet'
        style='display: none; width: 795px; height: 570px; border: 1px solid #8C5F0D; background: #F4E4BC; margin: 0 auto;'>
    </div>
</div>

<!-- Scripts -->
<script src="/js/leaflet.js"></script>
<script src="/js/map_leaflet_combined.js?v=<?= file_exists(__DIR__ . '/../../../public/js/map_leaflet_combined.js') ? filemtime(__DIR__ . '/../../../public/js/map_leaflet_combined.js') : '1' ?>"></script>

<script>
    var currentMapX = <?= $mapa['x'] ?>;
    var currentMapY = <?= $mapa['y'] ?>;
    var currentVillageId = <?= $village['id'] ?>;
    var currentVillageX = <?= $village['x'] ?>;
    var currentVillageY = <?= $village['y'] ?>;
    var currentMapSize = <?= $mapSize ?>;
    var isNightMode = <?= isset($map_folder) && $map_folder === 'map_dark' ? 'true' : 'false' ?>;
    var mapFolder = '<?= $map_folder ?? 'map' ?>';
    // Aldeias atacadas nas últimas 24h: bola laranja no canto inferior direito.
    window.mapAttackedTargets = <?= json_encode(array_fill_keys($attacked_24h ?? [], true)) ?>;

    // Traduções do tooltip/hover das aldeias (usadas por map_leaflet_combined.js)
    window.MAP_TOOLTIP_I18N = <?= json_encode([
        'tooltip_points' => __('screens.map.tooltip_points', 'Pontos:'),
        'f_barbarians' => __('screens.map.legend_barbarian'),
        'f_tribe' => __('screens.map.legend_tribe'),
        'f_allies' => __('screens.map.legend_allied'),
        'f_nap' => __('screens.map.legend_nap'),
        'f_enemies' => __('screens.map.legend_enemies'),
        'tooltip_owner' => __('screens.map.tooltip_owner', 'Proprietário:'),
        'tooltip_tribe' => __('screens.map.tooltip_tribe', 'Tribo:'),
        'tooltip_moral' => __('screens.map.tooltip_moral', 'Moral:'),
        'tooltip_bonus' => __('screens.map.tooltip_bonus', 'Bónus:'),
        'tooltip_resources' => __('screens.map.tooltip_resources', 'Recursos:'),
        'tooltip_population' => __('screens.map.tooltip_population', 'População:'),
        'tooltip_dealers' => __('screens.map.tooltip_dealers', 'Comerciantes fora:'),
        'tooltip_unassigned' => __('screens.map.tooltip_unassigned', 'Reservas:'),
        'tooltip_local_units' => __('screens.map.tooltip_local_units', 'Unidades na aldeia:'),
        'tooltip_buildings' => __('screens.map.tooltip_buildings', 'Edifícios:'),
        'tooltip_note' => __('screens.map.tooltip_note', 'Nota:'),
        'tooltip_incomings' => __('screens.map.tooltip_incomings', 'Ataques a chegar:'),
        'tooltip_agreement' => __('screens.map.tooltip_agreement', 'Acordo:'),
        'tooltip_groups' => __('screens.map.tooltip_groups', 'Grupos:'),
        'points_short' => __('screens.map.points_short', 'Pontos'),
        'villages_short' => __('screens.map.villages_short', 'Aldeias'),
        'points_lower' => __('screens.map.points_lower', 'pontos'),
        'no_owner' => __('screens.map.no_owner', '(sem dono)'),
        'mobile_info' => __('screens.map.mobile_info', 'Informação'),
        'attack' => __('screens.map.attack', 'Atacar'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    // Preload basic map images to browser cache for instant rendering
    (function() {
        var preloadImages = [
            'gras1.png', 'gras2.png', 'gras3.png', 'gras4.png',
            'v1.png', 'v2.png', 'v3.png', 'v4.png', 'v5.png', 'v6.png',
            'v1_left.png', 'v2_left.png', 'v3_left.png', 'v4_left.png', 'v5_left.png', 'v6_left.png',
            'v1_b.png', 'v2_b.png', 'v3_b.png', 'v4_b.png', 'v5_b.png', 'v6_b.png',
            'v1_left_b.png', 'v2_left_b.png', 'v3_left_b.png', 'v4_left_b.png', 'v5_left_b.png', 'v6_left_b.png',
            'ghost.png', 'home.png'
        ];
        preloadImages.forEach(function(img) {
            var i = new Image();
            i.src = 'graphic/' + mapFolder + '/' + img;
        });
    })();

    var mapData = {
        x_coords: <?= json_encode($x_coords) ?>,
        y_coords: <?= json_encode($y_coords) ?>,
        tiles: [],
        faith_circles: <?= json_encode($faith_circles) ?>,
        watchtower_circles: <?= json_encode($watchtower_circles) ?>
    };

    // Build tiles data from PHP
    <?php foreach ($y_coords as $y): ?>
        <?php foreach ($x_coords as $x): ?>
            <?php
            $coords = $x . '|' . $y;
            $has_faith = false;
            foreach ($faith_circles as $fc) {
                $dist = sqrt(pow($x - $fc['x'], 2) + pow($y - $fc['y'], 2));
                if ($dist <= $fc['radius']) {
                    $has_faith = true;
                    break;
                }
            }

            if ($mapLibrary->isVillage($coords)):
                ?>
                mapData.tiles.push({
                    x: <?= $x ?>,
                    y: <?= $y ?>,
                    type: 'village',
                    id: <?= $mapLibrary->getVillageId($coords) ?>,
                    name: <?= json_encode($mapLibrary->getVillageName($coords)) ?>,
                    graphic: '<?= $mapLibrary->getVillageGraphic($coords) ?>',
                    color: '<?= $mapLibrary->getVillageColorStyle($coords, $village['id'], $user['id'], $user['ally'] ?? -1) ?>',
                    player: <?= json_encode($mapLibrary->getPlayerInfo($coords)) ?>,
                    ally: <?= json_encode($mapLibrary->getAllyInfo($coords)) ?>,
                    continent: '<?= $mapLibrary->getContinent($coords) ?>',
                    commands: <?= json_encode($mapLibrary->getVillageCommands($coords)) ?>
                });
            <?php elseif ($mapLibrary->isGhost($coords)):
                $ghost = $mapLibrary->getGhostData($coords);
                $isPending = $ghost['status'] === 'pending';
                ?>
                mapData.tiles.push({
                    x: <?= $x ?>,
                    y: <?= $y ?>,
                    type: 'ghost',
                    status: '<?= $ghost['status'] ?>',
                    title: <?= json_encode($isPending ? __('screens.map.invited_friend') : __('screens.map.invite_friend')) ?>,
                    description: <?= json_encode($isPending ? __('screens.map.invited_friend_desc', ['email' => htmlspecialchars($ghost['email'])]) : __('screens.map.invite_friend_desc')) ?>,
                    invite_url: '<?= $isPending ? "game.php?village=" . $village['id'] . "&screen=profile&mode=invite" : "game.php?village=" . $village['id'] . "&screen=profile&mode=invite&invite_x=" . $x . "&invite_y=" . $y ?>',
                    invite_text: '<?= $isPending ? __('screens.map.view_invites') : __('screens.map.invite') ?>',
                    graphic: 'ghost'
                });
            <?php elseif ($mapLibrary->isDecoration($coords)):
                $dec = $mapLibrary->getDecoration($coords);
                ?>
                mapData.tiles.push({ x: <?= $x ?>, y: <?= $y ?>, type: 'decoration', graphic: '<?= str_replace('.png', '', $dec['type']) ?>' });
            <?php elseif ($mapLibrary->isBush($coords)): ?>
                mapData.tiles.push({ x: <?= $x ?>, y: <?= $y ?>, type: 'bush', graphic: '<?= str_replace('.png', '', $mapLibrary->getBushType($coords)) ?>' });
            <?php elseif ($mapLibrary->isGrass($coords)): ?>
                mapData.tiles.push({ x: <?= $x ?>, y: <?= $y ?>, type: 'grass', graphic: '<?= str_replace('.png', '', $mapLibrary->getGrassType($coords)) ?>' });
            <?php else: ?>
                mapData.tiles.push({ x: <?= $x ?>, y: <?= $y ?>, type: 'grass', graphic: 'gras1' });
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>

    console.log('Map data loaded:', Object.keys(mapData.tiles).length, 'tiles');

    // Inicializa o mapa JavaScript assim que o DOM estiver pronto
    document.addEventListener('DOMContentLoaded', function () {
        var container = document.getElementById('js-map-container');
        var staticMap = document.querySelector('.map_container.padding2');

        if (container && typeof JSMapSystem !== 'undefined') {
            try {
                // Esconde o mapa estático e mostra o container JS
                if (staticMap) {
                    staticMap.style.display = 'none';
                }

                window.jsMapSystem = new JSMapSystem('js-map-container', {
                    currentX: currentMapX || 500,
                    currentY: currentMapY || 500,
                    mapSize: currentMapSize || 11,
                    villageId: currentVillageId,
                    village_x: currentVillageX,
                    village_y: currentVillageY,
                    preloadedData: mapData
                });
            } catch (err) {
                console.error('Erro ao inicializar JSMapSystem:', err);
                if (staticMap) {
                    staticMap.style.display = '';
                }
            }
        } else {
            // Fallback: mostra o mapa estático se o JS falhar
            if (staticMap) {
                staticMap.style.display = '';
            }
            console.warn('JSMapSystem não disponível; a usar mapa estático.');
        }
    });
</script>

<script>
    // Cores do mapa: carregar, guardar e aplicar no mapa e no minimapa.
    (function () {
        var inputs = Array.prototype.slice.call(document.querySelectorAll('.map-color-input'));
        if (!inputs.length) return;

        var defaults = {};
        var saved = {};
        try { saved = JSON.parse(localStorage.getItem('map_colors') || '{}') || {}; } catch (e) { saved = {}; }

        inputs.forEach(function (input) {
            var key = input.getAttribute('data-color-key');
            defaults[key] = input.value;
            if (saved[key]) input.value = saved[key];
        });

        function palette() {
            var p = {};
            inputs.forEach(function (input) { p[input.getAttribute('data-color-key')] = input.value; });
            return p;
        }

        function apply() {
            var colors = palette();
            window.mapColorPalette = colors;
            try { localStorage.setItem('map_colors', JSON.stringify(colors)); } catch (e) { }

            if (window.jsMapSystem) window.jsMapSystem.applyMapColors(colors);
            if (window.worldMinimap) window.worldMinimap.setColors(colors);
        }

        inputs.forEach(function (input) { input.addEventListener('input', apply); });

        var reset = document.getElementById('map-colors-reset');
        if (reset) {
            reset.addEventListener('click', function () {
                inputs.forEach(function (input) { input.value = defaults[input.getAttribute('data-color-key')]; });
                apply();
            });
        }

        // As opções só aparecem ao clicar em "» Gerir marcações".
        var toggle = document.getElementById('map-colors-toggle');
        var wrap = document.getElementById('map-colors-wrap');
        if (toggle && wrap) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                wrap.style.display = wrap.style.display === 'none' ? '' : 'none';
            });
        }

        // Opções do popup da aldeia ("Mostrar opções").
        var tipInputs = Array.prototype.slice.call(document.querySelectorAll('.tip-option-input'));
        var tipSaved = {};
        try {
            tipSaved = JSON.parse(localStorage.getItem('map_tooltip_options') || '{}') || {};
        } catch (e) {
            tipSaved = {};
        }

        function applyTipOptions() {
            var o = {};
            tipInputs.forEach(function (input) {
                o[input.dataset.option] = input.checked;
            });
            window.mapTooltipOptions = o;
            try {
                localStorage.setItem('map_tooltip_options', JSON.stringify(o));
            } catch (e) { }
        }

        tipInputs.forEach(function (input) {
            if (tipSaved[input.dataset.option] === false) input.checked = false;
            input.addEventListener('change', applyTipOptions);
        });
        applyTipOptions();

        // Acordeão "Opções do popup" dentro de "Opções de Exibição".
        (function () {
            var accToggle = document.getElementById('tip-accordion-toggle');
            var accArrow = document.getElementById('tip-accordion-arrow');
            var accRows = Array.prototype.slice.call(document.querySelectorAll('.tip-option-row'));
            if (!accToggle || !accRows.length) return;

            function setOpen(open) {
                accRows.forEach(function (row) { row.style.display = open ? '' : 'none'; });
                var img = accArrow && accArrow.querySelector('img');
                if (img) img.style.transform = open ? 'rotate(90deg)' : 'rotate(0deg)';
                try { localStorage.setItem('map_tip_accordion', open ? '1' : '0'); } catch (e) { }
            }

            var open = true;
            try { open = localStorage.getItem('map_tip_accordion') !== '0'; } catch (e) { }
            setOpen(open);

            accToggle.addEventListener('click', function () {
                setOpen(accRows[0].style.display === 'none');
            });
        })();

        // Aplicar já e outra vez quando o mapa e o minimapa existirem.
        apply();
        window.addEventListener('load', apply);
    })();
</script>

<?php include __DIR__ . '/map_modal.php'; ?>