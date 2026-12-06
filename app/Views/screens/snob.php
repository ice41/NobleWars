<?php
/**
 * Snob/Academy Screen View - Replicated
 */

$dbname = 'snob';
$maxstage = $cl_builds->get_maxstage($dbname);
$aktu_build_prc = ($maxstage > 0) ? $village[$dbname] / $maxstage : 0;
?>

<table>
    <tr>
        <td>
            <?php if ($cl_builds->get_maxstage($dbname) > 3): ?>
                <?php if ($aktu_build_prc > 0.5): ?>
                    <img src="graphic/big_buildings/<?= $dbname ?>3.png" title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
                <?php else: ?>
                    <?php if ($aktu_build_prc > 0.2): ?>
                        <img src="graphic/big_buildings/<?= $dbname ?>2.png" title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
                    <?php else: ?>
                        <img src="graphic/big_buildings/<?= $dbname ?>1.png" title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <img src="graphic/big_buildings/<?= $dbname ?>1.png" title="<?= $cl_builds->get_name($dbname) ?>" alt="" />
            <?php endif; ?>
        </td>
        <td>
            <h2><?= $cl_builds->get_name($dbname) ?>
                (<?php if ($village[$dbname] > 0): ?><?= __('screens.recruitment.level') ?>
                    <?= $village[$dbname] ?><?php else: ?>     <?= __('screens.recruitment.not_built') ?><?php endif; ?>)
            </h2>
            <?= $cl_builds->get_description_bydbname($dbname) ?>
        </td>
    </tr>
</table>
<br />

<?php if ($show_build): ?>
    <?php if ($noble_style === 1): ?>
        <table class="vis">
            <tr>
                <?php foreach ($links as $f_name => $f_mode): ?>
                    <?php if ($f_mode === $mode): ?>
                        <td class="selected" width="120">
                            <a href="game.php?village=<?= $village['id'] ?>&screen=snob&mode=<?= $f_mode ?>"><?= $f_name ?></a>
                        </td>
                    <?php else: ?>
                        <td width="120">
                            <a href="game.php?village=<?= $village['id'] ?>&screen=snob&mode=<?= $f_mode ?>"><?= $f_name ?></a>
                        </td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        </table>
        <br>
    <?php endif; ?>

    <?php if ($mode === 'poj_monety'): ?>
        <?php if (count($recruit_units) > 0): ?>
            <!-- Recruitment Queue logic here -->
            <div class="current_prod_wrapper">
                <div class="trainqueue_wrap" id="trainqueue_wrap_snob">
                    <table class="vis">
                        <tr>
                            <th width="150"><?= __('screens.recruitment.education') ?></th>
                            <th width="120"><?= __('screens.recruitment.duration') ?></th>
                            <th width="150"><?= __('screens.recruitment.ready') ?></th>
                            <th width="100"><?= __('screens.recruitment.cancel') ?> *</th>
                        </tr>
                        <?php foreach ($recruit_units as $key => $value): ?>
                            <tr>
                                <td><?= $value['num_unit'] ?>                 <?= $cl_units->get_name($value['unit']) ?></td>
                                <td><span class="timer"><?= format_time($value['countdown']) ?></span></td>
                                <td><?= format_date($value['time_finished']) ?></td>
                                <td><a
                                        href="game.php?village=<?= $village['id'] ?>&screen=<?= $dbname ?>&action=cancel&id=<?= $key ?>&h=<?= $hkey ?>"><?= __('screens.recruitment.cancel') ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div  style="font-size: 7pt;"><?= __('screens.recruitment.cancel_note') ?></div>
                <br>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <font class="error"><?= $error ?></font><br>
        <?php endif; ?>

        <form action="game.php?village=<?= $village['id'] ?>&screen=<?= $dbname ?>&action=train&h=<?= $hkey ?>" method="post"
            onsubmit="this.submit.disabled=true;">
            <table class="vis">
                <tr>
                    <th width="150"><?= __('screens.recruitment.unit') ?></th>
                    <th colspan="4" width="120"><?= __('screens.recruitment.cost') ?></th>
                    <th width="130"><?= __('screens.recruitment.time') ?></th>
                    <th><?= __('screens.recruitment.in_village') ?></th>
                    <th><?= __('screens.recruitment.recruit') ?></th>
                </tr>
                <?php foreach ($units as $unit_dbname => $name): ?>
                    <tr>
                        <td><a href="javascript:showUnitModal('<?= $unit_dbname ?>')" style="color:#5c3317;"> <img src="graphic/unit/<?= $unit_dbname ?>.png" alt="" />
                                <?= $name ?></a></td>
                        <td><img src="graphic/icons/wood.png" title="<?= __('screens.recruitment.wood') ?>" alt="" />
                            <?= number_format($cl_units->get_woodprice($unit_dbname)) ?></td>
                        <td><img src="graphic/icons/stone.png" title="<?= __('screens.recruitment.stone') ?>" alt="" />
                            <?= number_format($cl_units->get_stoneprice($unit_dbname)) ?></td>
                        <td><img src="graphic/icons/iron.png" title="<?= __('screens.recruitment.iron') ?>" alt="" />
                            <?= number_format($cl_units->get_ironprice($unit_dbname)) ?></td>
                        <td><img src="graphic/icons/face.png" title="<?= __('screens.recruitment.pop') ?>" alt="" />
                            <?= number_format($cl_units->get_bhprice($unit_dbname)) ?></td>
                        <td><?= format_time($cl_units->get_time_round($village[$dbname], $unit_dbname, $village['bonus'], $village['userid'], $village['id'])) ?></td>
                        <td><?= $units_in_village[$unit_dbname] ?>/<?= $units_all[$unit_dbname] ?></td>

                        <?php if ($snobs_canpr > 0): ?>
                            <td>
                                <input id="<?= $unit_dbname ?>" name="atren_<?= $unit_dbname ?>" type="text" style="width:50px;" />
                                <a href="#"
                                    onclick="$('#<?= $unit_dbname ?>').val(<?= $units_can_prod[$unit_dbname] ?? 0 ?>); return false;"
                                    style="font-weight:bold; color: #804000;">(max. <?= $units_can_prod[$unit_dbname] ?? 0 ?>)</a>
                            </td>
                        <?php else: ?>
                            <td class="inactive"><?= __('screens.snob.nobles_limit_reached') ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="8" align="right">
                        <input class="btn" name="submit" type="submit" value="<?= __('screens.recruitment.recruit') ?>"
                            style="font-size: 10pt;" />
                    </td>
                </tr>
            </table>
        </form>
        <br />

        <?php if ($noble_style === 1): ?>
            <table class="vis">
                <tr>
                    <td><?= __('screens.snob.noble_limit') ?>:</td>
                    <td><?= number_format($snobs_stage) ?></td>
                </tr>
                <tr>
                    <td><?= __('screens.snob.nobles_available') ?>:</td>
                    <td><?= number_format($snobs_dostepne) ?></td>
                </tr>
                <tr>
                    <td><?= __('screens.snob.nobles_in_production') ?>:</td>
                    <td><?= number_format($snobs_produkcja) ?></td>
                </tr>
                <tr>
                    <td><?= __('screens.snob.conquered_villages') ?>:</td>
                    <td><?= number_format($snobs_in_vgs) ?></td>
                </tr>
                <tr>
                    <th><?= __('screens.snob.can_produce') ?>:</th>
                    <th><?= number_format($snobs_canpr) ?></th>
                </tr>
            </table>
            <br>

            <table>
                <tbody>
                    <tr>
                        <td><img alt="Moeda" src="graphic/icons/gold_big.png" /></td>
                        <td>
                            <h4><?= __('screens.snob.gold_coins') ?></h4>
                            <p><?= __('screens.snob.gold_coins_desc') ?></p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table class="vis">
                <tbody>
                    <tr>
                        <td><?= __('screens.snob.minted_coins') ?>:</td>
                        <td><?= number_format($all_coins) ?></td>
                    </tr>
                    <tr>
                        <td><?= __('screens.snob.coins_needed_next') ?>:</td>
                        <td><?= number_format($coins_next) ?></td>
                    </tr>
                    <tr>
                        <td><?= __('screens.snob.coins_accumulated') ?>:</td>
                        <td><?= number_format($coins_zgr) ?></td>
                    </tr>
                    <tr>
                        <td><?= __('screens.snob.noble_limit') ?>:</td>
                        <td><?= number_format($snobs_stage) ?></td>
                    </tr>
                </tbody>
            </table>
            <br>

            <table class="vis">
                <tbody>
                    <tr>
                        <th><?= __('screens.snob.cost_per_coin') ?></th>
                        <th><?= __('screens.snob.produce_coin') ?></th>
                    </tr>
                    <tr>
                        <td>
                            <img alt="" title="<?= __('screens.recruitment.wood') ?>" src="graphic/icons/wood.png" /> <?= number_format($coin_cost['wood']) ?>
                            <img alt="" title="<?= __('screens.recruitment.stone') ?>" src="graphic/icons/stone.png" /> <?= number_format($coin_cost['stone']) ?>
                            <img alt="" title="<?= __('screens.recruitment.iron') ?>" src="graphic/icons/iron.png" /> <?= number_format($coin_cost['iron']) ?>
                        </td>
                        <td class="inactive">
                            <?php if ($twoz_monete && isset($_GET['action']) !== 'wybij_monete'): ?>
                                <a href="game.php?village=<?= $village['id'] ?>&screen=snob&action=wybij_monete&mode=poj_monety"><span
                                        class="btn btn-target-action"><img alt="Moeda" src="graphic/icons/gold.png"
                                             style="position: relative; top: 3px;"> <?= __('screens.snob.mint') ?></span></a>
                            <?php else: ?>
                                <span><?= __('screens.snob.resources_available_in') ?> <span
                                        class="timer"><?= format_time($czekanie) ?></span></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ($mode === 'mass_monety'): ?>
        <?php
        $mm_format_hours = function ($hours) {
            if ($hours === null) {
                return '—';
            }
            if ($hours < 1) {
                return max(1, (int) round($hours * 60)) . ' min';
            }
            $whole = (int) floor($hours);
            $mins = (int) round(($hours - $whole) * 60);
            return $whole . 'h' . ($mins > 0 ? ' ' . $mins . 'm' : '');
        };
        $mm_total_max = 0;
        foreach ($villages_list as $mm_v) {
            $mm_total_max += (int) ($mm_v['max_coins'] ?? 0);
        }
        $mm_nobles_now = (int) ($snobs_can_recruit ?? $snobs_stage);

        // Barra de controlo (repetida acima e abaixo da tabela, como no ecrã clássico)
        ob_start();
        ?>
        <tr class="snob-mass-controls">
            <td colspan="3">
                <input type="submit" value="<?= __('screens.snob.mint') ?>" class="btn snob-mass-submit" disabled="disabled" />
                <span style="margin-left: 10px; font-weight: bold;">
                    <?= __('screens.snob.mm_coins_selected') ?> <span class="snob-mass-total">0</span>
                    x <img alt="<?= __('screens.snob.mm_gold_coins') ?>" src="graphic/icons/gold_big.png" style="height: 16px; vertical-align: middle;" />
                </span>
                <span class="snob-mass-cost" style="margin-left: 10px;">
                    <img alt="" title="<?= __('screens.recruitment.wood') ?>" src="graphic/icons/wood.png" /> <span class="snob-cost-wood">0</span>
                    <img alt="" title="<?= __('screens.recruitment.clay') ?>" src="graphic/icons/stone.png" /> <span class="snob-cost-stone">0</span>
                    <img alt="" title="<?= __('screens.recruitment.iron') ?>" src="graphic/icons/iron.png" /> <span class="snob-cost-iron">0</span>
                </span>
            </td>
            <td colspan="3">
                <label><?= __('screens.snob.mm_amount_all') ?> <input type="number" class="snob-mass-bulk" min="0" step="1" value="1" style="width: 60px;" /></label>
                <button type="button" class="btn snob-mass-set"><?= __('screens.snob.mm_set_all') ?></button>
                <button type="button" class="btn snob-mass-max-all"><?= __('screens.snob.mm_max_everywhere') ?></button>
            </td>
        </tr>
        <tr class="snob-mass-strategies">
            <td colspan="6">
                <label><?= __('screens.snob.mm_keep') ?> <input type="number" class="snob-mass-keep" min="0" step="1" value="1" style="width: 60px;" /></label>
                <button type="button" class="btn snob-mass-max-minus"><?= __('screens.snob.mm_max_minus') ?></button>
                <label style="margin-left: 10px;"><?= __('screens.snob.mm_for_nobles') ?> <input type="number" class="snob-mass-nobles-n" min="1" max="50" step="1" value="1" style="width: 60px;" /></label>
                <button type="button" class="btn snob-mass-nobles-go"><?= __('screens.snob.mm_ok') ?></button>
                <label style="margin-left: 10px;"><?= __('screens.snob.mm_overflow_hours') ?> <input type="number" class="snob-mass-overflow-h" min="0" step="1" value="1" style="width: 60px;" /></label>
                <button type="button" class="btn snob-mass-overflow-go"><?= __('screens.snob.mm_ok') ?></button>
            </td>
        </tr>
        <?php
        $mm_bar = ob_get_clean();
        ?>
        <style>
            .mm-muted { color: #7a6a4a; font-size: 10px; }
            .mm-groups, .mm-toggle-row, .mass-mint-head, .mass-mint-foot, .mm-pager, .mass-mint table { font-size: 11px; line-height: 1.35; }
            .mass-mint { margin-bottom: 8px; }
            .mm-groupsel { padding: 2px 6px; white-space: normal; }
            .mm-groupsel b { color: #3d2b12; }
            .mm-groupsel a { color: #5c3317; }
            .mm-groupsel > * + * { margin-left: 7px; }
            .mm-toggle-row { padding: 2px 0 4px; }
            .mm-toggle-row label { cursor: pointer; }
            .mm-toggle-row .btn { font-size: 11px; padding: 1px 8px; }
            .mm-minted { padding: 2px 0; font-weight: bold; }
            .mass-mint-head { padding: 2px 0; }
            .mass-mint table label { cursor: pointer; }
            .mass-mint-head { line-height: 1.7; }
            .mass-mint-head b { color: #5c3317; }
            .mass-mint table td { padding: 2px 6px; font-size: 11px; }
            .mass-mint table th { padding: 2px 6px; }
            .mass-mint table td img { width: 14px; height: 14px; vertical-align: -2px; }
            .mass-mint table .res-wood, .mass-mint table .res-stone, .mass-mint table .res-iron { display: inline-block; margin: 0 8px 0 3px; }
            .mass-mint table .res-full { color: #b00000; font-weight: bold; }
            .mass-mint table .snob-mass-row td:nth-child(2) { white-space: nowrap; }
            .mass-mint table .snob-mass-row td:first-child a { white-space: nowrap; }
            .mass-mint table .snob-mass-strategies label { white-space: nowrap; }
            .mass-mint table .snob-mass-controls td, .mass-mint table .snob-mass-strategies td { background: #e9d9b0; }
            .mass-mint table .snob-mass-controls, .mass-mint table .snob-mass-strategies { font-size: 11px; }
            .mass-mint table .snob-mass-controls .btn, .mass-mint table .snob-mass-strategies .btn { font-size: 11px; padding: 1px 8px; }
            .mass-mint table .snob-mass-controls input[type="number"],
            .mass-mint table .snob-mass-strategies input[type="number"],
            .mass-mint table .snob-mass-amount { font-size: 11px; padding: 0 3px; height: 18px; width: 60px; }
            .mass-mint table .snob-mass-amount { text-align: right; }
            .mass-mint table .snob-mass-controls td:last-child { text-align: right; }
            .mass-mint table .snob-mass-controls label { margin-left: 8px; }
            .mass-mint table .snob-mass-strategies label { margin-left: 6px; }
            .mass-mint table a { color: #5c3317; }
            .mass-mint table .snob-mass-nobles a { text-decoration: none; }
            .mass-mint-foot { background: #f7eed3; border: 1px solid #c1a264; padding: 6px 8px; margin-top: 8px; line-height: 1.5; }
            .mass-mint-foot .mm-title { font-weight: bold; color: #5c3317; }
            .mass-mint-foot .mm-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 6px; }
            .mass-mint-foot .btn, .mm-pager .btn { font-size: 11px; padding: 1px 8px; }
            .mass-mint-foot select, .mm-pager .mm-input { font-size: 11px; padding: 0 3px; height: 18px; }
            .mm-pager { margin-top: 10px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
            .mm-pager .mm-input { width: 56px; }
        </style>

        <?php
        $mm_group_url = 'game.php?village=' . (int) $village['id'] . '&screen=snob&mode=mass_monety';
        $mm_groups_list = $groups_list ?? [];
        $mm_group_active = (int) ($group_id ?? 0);
        ?>
        <div class="mass-mint">
            <table width="100%" class="vis" cellpadding="1" cellspacing="2" border="0">
                <tbody>
                    <tr>
                        <td class="mm-groupsel">
                            <b><?= __('screens.snob.mm_groups') ?></b>
                            <?php if ($mm_group_active === 0): ?>
                                <b>[<?= __('screens.snob.mm_all_groups') ?>]</b>
                            <?php else: ?>
                                <a href="<?= $mm_group_url ?>&group=0"><?= __('screens.snob.mm_all_groups') ?></a>
                            <?php endif; ?>
                            <?php foreach ($mm_groups_list as $mm_g): ?>
                                <?php if ((int) $mm_g['id'] === $mm_group_active): ?>
                                    <b>[<?= htmlspecialchars($mm_g['name']) ?>]</b>
                                <?php else: ?>
                                    <a href="<?= $mm_group_url ?>&group=<?= (int) $mm_g['id'] ?>"><?= htmlspecialchars($mm_g['name']) ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mm-toggle-row">
                <label><input type="checkbox" id="mm-hide-empty" /> <?= __('screens.snob.mm_hide_no_coin') ?></label>
                <button type="button" class="btn mm-hide-btn"><?= __('screens.snob.mm_ok') ?></button>
            </div>
            <?php if (!empty($minted_count)): ?>
                <div class="mm-minted text-green"><?= (int) $minted_count ?> <?= __n('screens.snob.coins_minted_success', (int) $minted_count) ?></div>
            <?php endif; ?>
            <div class="mass-mint-head">
                <div>
                    <b><?= __('screens.snob.mm_coins_now') ?></b> <?= number_format((int) $all_coins) ?>.
                    <b><?= __('screens.snob.mm_nobles_now') ?></b> <?= number_format($mm_nobles_now) ?>.
                    <b><?= __('screens.snob.mm_next_needs') ?></b> <?= number_format((int) $coins_next) ?> <?= __('screens.snob.mm_coins_word') ?>.
                </div>
                <div id="mm-after" data-coins="<?= (int) $all_coins ?>" data-tpl="<?= htmlspecialchars(__('screens.snob.mm_after_mint', ''), ENT_QUOTES) ?>"></div>
            </div>
        </div>

        <?php if (empty($villages_list)): ?>
            <p><?= __('screens.snob.mm_no_villages') ?></p>
        <?php else: ?>
            <form action="game.php?village=<?= $village['id'] ?>&screen=snob&mode=mass_monety&action=mint_all" method="post" id="mm-form">
                <div class="mass-mint">
                    <table width="100%" class="vis" cellpadding="1" cellspacing="2" border="0">
                        <tbody>
                        <?= $mm_bar ?>
                        <tr align="left">
                            <th><?= __('screens.snob.mm_villages_col', ['count' => count($villages_list)]) ?></th>
                            <th><?= __('screens.snob.mm_resources') ?></th>
                            <th><?= __('screens.snob.mm_max') ?></th>
                            <th><?= __('screens.snob.mm_full_in') ?></th>
                            <th><?= __('screens.snob.mm_nobles') ?></th>
                            <th><?= __('screens.snob.mm_gold_coins') ?></th>
                        </tr>
                        <?php foreach ($villages_list as $v): ?>
                            <?php
                            $mm_full_in = !empty($v['is_full']) ? 0 : ($v['full_in_hours'] ?? 999999);
                            ?>
                            <tr align="left" class="snob-mass-row" data-village="<?= (int) $v['id'] ?>" data-fullin="<?= (float) $mm_full_in ?>"
                                data-maxstorage="<?= (int) ($v['max_storage'] ?? 0) ?>"
                                data-prod-wood="<?= (int) ($v['wood_prod'] ?? 0) ?>" data-prod-stone="<?= (int) ($v['stone_prod'] ?? 0) ?>" data-prod-iron="<?= (int) ($v['iron_prod'] ?? 0) ?>"
                                data-res-wood="<?= (float) $v['r_wood'] ?>" data-res-stone="<?= (float) $v['r_stone'] ?>" data-res-iron="<?= (float) $v['r_iron'] ?>">
                                <td>
                                    <a href="game.php?village=<?= (int) $v['id'] ?>&screen=overview"><?= htmlspecialchars($v['name']) ?> (<?= (int) $v['x'] ?>|<?= (int) $v['y'] ?>) K<?= floor($v['y'] / 100) * 10 + floor($v['x'] / 100) ?></a>
                                </td>
                                <td>
                                    <?php $mm_cap = (int) ($v['max_storage'] ?? 0); ?>
                                    <img src="graphic/icons/wood.png" alt="" title="<?= __('screens.recruitment.wood') ?>" /><span class="res-wood<?= ($mm_cap > 0 && (float) $v['r_wood'] >= $mm_cap) ? ' res-full' : '' ?>"><?= (int) floor((float) $v['r_wood']) ?></span>
                                    <img src="graphic/icons/stone.png" alt="" title="<?= __('screens.recruitment.clay') ?>" /><span class="res-stone<?= ($mm_cap > 0 && (float) $v['r_stone'] >= $mm_cap) ? ' res-full' : '' ?>"><?= (int) floor((float) $v['r_stone']) ?></span>
                                    <img src="graphic/icons/iron.png" alt="" title="<?= __('screens.recruitment.iron') ?>" /><span class="res-iron<?= ($mm_cap > 0 && (float) $v['r_iron'] >= $mm_cap) ? ' res-full' : '' ?>"><?= (int) floor((float) $v['r_iron']) ?></span>
                                </td>
                                <td><a href="#" class="snob-mass-max"><?= (int) $v['max_coins'] ?></a></td>
                                <td class="snob-mass-full"><?= !empty($v['is_full']) ? __('screens.snob.mm_full') : $mm_format_hours($v['full_in_hours'] ?? null) ?></td>
                                <td class="snob-mass-nobles"><?= (int) ($v['nobles_here'] ?? 0) ?> / <?= (int) ($v['nobles_training'] ?? 0) ?> <a href="game.php?village=<?= (int) $v['id'] ?>&screen=snob">(<?= (int) $v['snob'] ?>)</a></td>
                                <td>
                                    <input type="number" class="snob-mass-amount" name="mcv[<?= (int) $v['id'] ?>][coins]" min="0" step="1" value="0" style="width: 60px;" data-max="<?= (int) $v['max_coins'] ?>" />
                                    <span class="snob-row-feedback" title="<?= __('screens.snob.mm_nobles') ?>" style="font-weight: bold; color: #088800;"></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?= $mm_bar ?>
                        </tbody>
                    </table>

                    <div class="mass-mint-foot">
                        <div class="mm-title"><?= __('screens.snob.mm_group', ['count' => count($villages_list)]) ?></div>
                        <div><?= __('screens.snob.mm_can_mint_now', ['coins' => number_format($mm_total_max)]) ?></div>
                        <div class="mm-actions">
                            <select id="mm-preset">
                                <option value="max"><?= __('screens.snob.mm_max_everywhere') ?></option>
                                <option value="all"><?= __('screens.snob.mm_amount_option') ?></option>
                            </select>
                            <button type="button" class="btn mm-start-btn"><?= __('screens.snob.mm_start') ?></button>
                            <button type="button" class="btn mm-stop-btn"><?= __('screens.snob.mm_stop') ?></button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="mm-pager">
                <label for="mm-per-page"><?= __('screens.snob.mm_villages_per_page') ?></label>
                <input type="number" id="mm-per-page" class="mm-input" min="5" max="1000" step="1" value="20" />
                <button type="button" class="btn mm-update-btn"><?= __('screens.snob.mm_update') ?></button>
                <button type="button" class="btn mm-prev" title="<?= __('screens.snob.mm_prev') ?>">&lsaquo;</button>
                <span class="mm-pageinfo mm-muted">1 / 1</span>
                <button type="button" class="btn mm-next" title="<?= __('screens.snob.mm_next') ?>">&rsaquo;</button>
                <span class="mm-muted">(5–1000)</span>
            </div>

            <script>
                (function () {
                    var rows = Array.prototype.slice.call(document.querySelectorAll('.snob-mass-row'));
                    var inputs = Array.prototype.slice.call(document.querySelectorAll('.snob-mass-amount'));
                    var submits = Array.prototype.slice.call(document.querySelectorAll('.snob-mass-submit'));
                    var afterEl = document.getElementById('mm-after');
                    var coinsNow = parseInt(afterEl.getAttribute('data-coins'), 10) || 0;
                    var afterTpl = afterEl.getAttribute('data-tpl') || '';
                    var cost = {
                        wood: <?= (int) $coin_cost['wood'] ?>,
                        stone: <?= (int) $coin_cost['stone'] ?>,
                        iron: <?= (int) $coin_cost['iron'] ?>
                    };
                    var perPageInput = document.getElementById('mm-per-page');
                    var hideEmpty = document.getElementById('mm-hide-empty');

                    function fmt(n) {
                        return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    }
                    function maxOf(input) {
                        return parseInt(input.getAttribute('data-max'), 10) || 0;
                    }
                    function valueOf(input) {
                        var value = parseInt(input.value, 10);
                        return (isNaN(value) || value < 0) ? 0 : value;
                    }
                    function clamp(input) {
                        var value = valueOf(input);
                        if (value > maxOf(input)) value = maxOf(input);
                        input.value = value;
                        return value;
                    }
                    function noblesFor(coins) {
                        return Math.floor((Math.sqrt(8 * coins + 1) - 1) / 2);
                    }
                    function refresh() {
                        var selected = 0;
                        inputs.forEach(function (input) { selected += clamp(input); });
                        document.querySelectorAll('.snob-mass-total').forEach(function (el) { el.textContent = fmt(selected); });
                        document.querySelectorAll('.snob-cost-wood').forEach(function (el) { el.textContent = fmt(selected * cost.wood); });
                        document.querySelectorAll('.snob-cost-stone').forEach(function (el) { el.textContent = fmt(selected * cost.stone); });
                        document.querySelectorAll('.snob-cost-iron').forEach(function (el) { el.textContent = fmt(selected * cost.iron); });
                        submits.forEach(function (btn) { btn.disabled = selected === 0; });
                        var total = coinsNow + selected;
                        afterEl.textContent = afterTpl
                            .replace('{add}', fmt(selected))
                            .replace('{total}', fmt(total))
                            .replace('{nobles}', (noblesFor(total) - noblesFor(coinsNow)));
                    }
                    function currentAllAmount() {
                        var input = document.querySelector('.snob-mass-bulk');
                        return input ? valueOf(input) : 0;
                    }
                    function setEach(fn) {
                        inputs.forEach(fn);
                        refresh();
                    }
                    function maxAll() {
                        setEach(function (input) { input.value = maxOf(input); });
                    }
                    function setAll(amount) {
                        setEach(function (input) { input.value = Math.min(amount, maxOf(input)); });
                    }
                    function maxMinus(keep) {
                        setEach(function (input) { input.value = Math.max(0, maxOf(input) - keep); });
                    }
                    function forNobles(count) {
                        var limit = Math.floor((Math.sqrt(8 * coinsNow + 1) - 1) / 2);
                        var target = (limit + count) * (limit + count + 1) / 2;
                        var need = target - coinsNow;
                        if (need < 0) need = 0;
                        inputs.forEach(function (input) { input.value = 0; });
                        inputs.slice().sort(function (a, b) { return maxOf(b) - maxOf(a); }).forEach(function (input) {
                            if (need <= 0) return;
                            var take = Math.min(maxOf(input), need);
                            input.value = take;
                            need -= take;
                        });
                        refresh();
                    }
                    function overflow(hours) {
                        setEach(function (input) {
                            var row = input.closest('.snob-mass-row');
                            var fullIn = parseFloat(row.getAttribute('data-fullin'));
                            input.value = (fullIn <= hours) ? maxOf(input) : 0;
                        });
                    }
                    var pagerPrev = document.querySelector('.mm-prev');
                    var pagerNext = document.querySelector('.mm-next');
                    var pagerInfo = document.querySelector('.mm-pageinfo');
                    var mmPage = 0;

                    function perPage() {
                        var limit = parseInt(perPageInput.value, 10);
                        if (isNaN(limit) || limit < 5) limit = 5;
                        if (limit > 1000) limit = 1000;
                        return limit;
                    }

                    function persistView() {
                        try {
                            localStorage.setItem('mm_hide_empty', hideEmpty.checked ? '1' : '0');
                            localStorage.setItem('mm_per_page', String(perPage()));
                        } catch (e) { /* localStorage indisponível */ }
                    }

                    function filteredRows() {
                        return rows.filter(function (row) {
                            return !(hideEmpty.checked && maxOf(row.querySelector('.snob-mass-amount')) === 0);
                        });
                    }

                    function applyView() {
                        var limit = perPage();
                        var list = filteredRows();
                        var pages = Math.max(1, Math.ceil(list.length / limit));
                        if (mmPage >= pages) mmPage = pages - 1;
                        if (mmPage < 0) mmPage = 0;
                        var start = mmPage * limit;
                        rows.forEach(function (row) { row.style.display = 'none'; });
                        list.slice(start, start + limit).forEach(function (row) { row.style.display = ''; });
                        if (pagerInfo) pagerInfo.textContent = (mmPage + 1) + ' / ' + pages;
                        if (pagerPrev) pagerPrev.disabled = mmPage === 0;
                        if (pagerNext) pagerNext.disabled = mmPage >= pages - 1;
                    }

                    function bind(selector, handler) {
                        document.querySelectorAll(selector).forEach(function (btn) {
                            btn.addEventListener('click', handler);
                        });
                    }
                    bind('.snob-mass-set', function () { setAll(currentAllAmount()); });
                    bind('.snob-mass-max-all', maxAll);
                    bind('.snob-mass-max-minus', function () {
                        var input = document.querySelector('.snob-mass-keep');
                        maxMinus(input ? valueOf(input) : 0);
                    });
                    bind('.snob-mass-nobles-go', function () {
                        var input = document.querySelector('.snob-mass-nobles-n');
                        forNobles(input ? valueOf(input) : 0);
                    });
                    bind('.snob-mass-overflow-go', function () {
                        var input = document.querySelector('.snob-mass-overflow-h');
                        overflow(input ? valueOf(input) : 0);
                    });
                    bind('.mm-hide-btn', function () {
                        mmPage = 0;
                        persistView();
                        applyView();
                    });
                    bind('.mm-update-btn', function () {
                        mmPage = 0;
                        persistView();
                        applyView();
                    });
                    bind('.mm-prev', function () {
                        mmPage--;
                        applyView();
                    });
                    bind('.mm-next', function () {
                        mmPage++;
                        applyView();
                    });
                    if (hideEmpty) {
                        hideEmpty.addEventListener('change', persistView);
                    }
                    try {
                        if (localStorage.getItem('mm_hide_empty') === '1') hideEmpty.checked = true;
                        var savedPerPage = parseInt(localStorage.getItem('mm_per_page'), 10);
                        if (savedPerPage >= 5 && savedPerPage <= 1000) perPageInput.value = savedPerPage;
                    } catch (e) { /* localStorage indisponível */ }
                    bind('.mm-stop-btn', function () {
                        inputs.forEach(function (input) { input.value = 0; });
                        refresh();
                    });
                    bind('.mm-start-btn', function () {
                        var preset = document.getElementById('mm-preset');
                        if (preset && preset.value === 'max') {
                            maxAll();
                        } else {
                            setAll(currentAllAmount());
                        }
                        document.getElementById('mm-form').submit();
                    });
                    document.querySelectorAll('.snob-mass-max').forEach(function (link) {
                        link.addEventListener('click', function (e) {
                            e.preventDefault();
                            var row = link.closest('.snob-mass-row');
                            var input = row.querySelector('.snob-mass-amount');
                            input.value = maxOf(input);
                            refresh();
                        });
                    });
                    inputs.forEach(function (input) {
                        input.addEventListener('input', refresh);
                        input.addEventListener('change', refresh);
                    });

                    // Recursos a crescer em tempo real + contagem decrescente da coluna "Cheio em"
                    var fullLabel = <?= json_encode(__('screens.snob.mm_full'), JSON_UNESCAPED_UNICODE) ?>;
                    var tickStarted = Date.now();
                    var resKeys = ['wood', 'stone', 'iron'];
                    function fmtCountdown(seconds) {
                        if (seconds <= 0) return fullLabel;
                        var h = Math.floor(seconds / 3600);
                        var m = Math.floor((seconds % 3600) / 60);
                        var s = Math.floor(seconds % 60);
                        if (h > 0) return h + 'h' + (m > 0 ? ' ' + m + 'm' : '');
                        return m + ':' + (s < 10 ? '0' + s : s);
                    }
                    function tick() {
                        var elapsed = (Date.now() - tickStarted) / 1000;
                        rows.forEach(function (row) {
                            var cap = parseFloat(row.getAttribute('data-maxstorage')) || 0;
                            var maxCoins = Infinity;

                            resKeys.forEach(function (key) {
                                var cell = row.querySelector('.res-' + key);
                                if (!cell) return;
                                var start = parseFloat(row.getAttribute('data-res-' + key)) || 0;
                                var prod = parseFloat(row.getAttribute('data-prod-' + key)) || 0;
                                var value = start + (prod / 3600) * elapsed;
                                if (cap > 0 && value > cap) value = cap;
                                cell.textContent = String(Math.floor(value));
                                cell.classList.toggle('res-full', cap > 0 && value >= cap);
                                if (cost[key] > 0) {
                                    maxCoins = Math.min(maxCoins, Math.floor(value / cost[key]));
                                }
                            });

                            // A coluna "Máx." (e o limite do input) acompanham os recursos
                            var amountInput = row.querySelector('.snob-mass-amount');
                            if (amountInput && isFinite(maxCoins)) {
                                var newMax = Math.max(0, maxCoins);
                                if (parseInt(amountInput.getAttribute('data-max'), 10) !== newMax) {
                                    amountInput.setAttribute('data-max', newMax);
                                    var maxLink = row.querySelector('.snob-mass-max');
                                    if (maxLink) maxLink.textContent = newMax;
                                    if (valueOf(amountInput) > newMax) {
                                        amountInput.value = newMax;
                                        refresh();
                                    }
                                }
                            }

                            var cell = row.querySelector('.snob-mass-full');
                            if (!cell) return;
                            var hours = parseFloat(row.getAttribute('data-fullin'));
                            if (isNaN(hours) || hours <= 0 || hours >= 999999) return;
                            var remaining = hours * 3600 - elapsed;
                            if (remaining <= 0) {
                                cell.textContent = fullLabel;
                                row.setAttribute('data-fullin', '0');
                            } else {
                                cell.textContent = fmtCountdown(remaining);
                            }
                        });
                    }
                    if (rows.length) {
                        tick();
                        setInterval(tick, 1000);
                    }

                    refresh();
                    applyView();
                })();
            </script>
        <?php endif; ?>
    <?php endif; ?>

<?php endif; ?>


<?php if (isset($units) && isset($cl_units)): ?>
<!-- Unit Info Modal (Snob/Academy) -->
<div id="unit_info_modal"
     class="w-100" style="display:none; position:fixed; z-index:9999; left:0; top:0; height:100%; background-color:rgba(0,0,0,0.6);">
    <div
         class="p-10" style="background-color: #f7eed3; border: 2px solid #804000; width: 500px; margin: 100px auto; position: relative; box-shadow: 0px 0px 15px #000;">
        <div
             class="p-5 bold mb-10" style="background-color: #c1a264; border: 1px solid #7d510f; color: #fff;">
            <span id="modal_unit_title"><?= __('screens.recruitment.unit') ?></span>
            <span onclick="closeUnitModal()"
                 class="float-right pointer" style="color: #5c0d0d; background: #e3d5b3; border: 1px solid #804000; padding: 0 5px;">X</span>
        </div>
        <div id="modal_unit_content"  class="p-10">
            <div id="modal_unit_desc"  class="mb-15" style="font-style: italic;"></div>
            <hr  class="mb-15" style="border: 0; border-top: 1px solid #804000;" />
            
            <div  style="display: flex; gap: 15px;">
                <!-- Left: Stats -->
                <div  style="flex: 1;">
                    <table class="vis" width="100%">
                        <tr>
                            <th width="100"><?= __('screens.recruitment.cost') ?></th>
                            <td id="modal_unit_cost"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.population') ?></th>
                            <td id="modal_unit_pop"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.speed') ?></th>
                            <td id="modal_unit_speed"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.carry_capacity') ?></th>
                            <td id="modal_unit_booty"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.attack') ?></th>
                            <td id="modal_unit_att"></td>
                        </tr>
                        <tr>
                            <th><?= __('screens.recruitment.defense') ?></th>
                            <td id="modal_unit_def"></td>
                        </tr>
                    </table>
                </div>
                
                <!-- Right: Big Image -->
                <div  class="text-center" style="width: 160px; display: flex; flex-direction: column; justify-content: center;">
                    <img id="modal_unit_img" src="" alt=""  style="max-width: 100%; max-height: 250px; object-fit: contain;" />
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var unit_info_snob = {
        <?php
        $u_infos = [];
        foreach ($units as $u_db => $u_name) {
            $needed = $cl_units->get_needed($u_db);
            $req_str = '[]';
            if (count($needed) > 0) {
                $req_arr = [];
                foreach ($needed as $build => $level) {
                    $req_arr[] = "{building: '" . addslashes($cl_builds->get_name($build)) . "', level: $level}";
                }
                $req_str = '[' . implode(',', $req_arr) . ']';
            }
            $u_infos[] = "'$u_db': {
                name: '" . addslashes($u_name) . "',
                desc: '" . addslashes($cl_units->get_description($u_db)) . "',
                wood: " . $cl_units->get_woodprice($u_db) . ",
                stone: " . $cl_units->get_stoneprice($u_db) . ",
                iron: " . $cl_units->get_ironprice($u_db) . ",
                pop: " . $cl_units->get_bhprice($u_db) . ",
                speed: " . ($cl_units->get_speed($u_db) / 60) . ",
                booty: " . $cl_units->get_booty($u_db) . ",
                att: " . $cl_units->get_att($u_db, 1) . ",
                def: " . $cl_units->get_def($u_db, 1) . ",
                def_cav: " . $cl_units->get_defcav($u_db, 1) . ",
                def_arch: " . $cl_units->get_defarcher($u_db, 1) . ",
                requirements: $req_str
            }";
        }
        echo implode(",\n", $u_infos);
        ?>
    };

    // Image overrides: unit_db_key => filename (without .png)
    var snobImgOverrides = {
        'unit_snob': 'snob_b'
    };

    function showUnitModal(unit) {
        var info = unit_info_snob[unit];
        if (!info) return;

        var imgBase = snobImgOverrides[unit] || (unit.replace('unit_', '') + '_b');
        document.getElementById('modal_unit_title').innerHTML = info.name;
        document.getElementById('modal_unit_img').src = 'graphic/unit_big/' + imgBase + '.png';
        document.getElementById('modal_unit_desc').innerHTML = info.desc;

        var costStr = '<img src="graphic/icons/wood.png"/> ' + info.wood + ' <img src="graphic/icons/stone.png"/> ' + info.stone + ' <img src="graphic/icons/iron.png"/> ' + info.iron;
        document.getElementById('modal_unit_cost').innerHTML = costStr;
        document.getElementById('modal_unit_pop').innerHTML = '<img src="graphic/icons/face.png"/> ' + info.pop;
        document.getElementById('modal_unit_speed').innerHTML = info.speed + ' min/campo';
        document.getElementById('modal_unit_booty').innerHTML = info.booty;
        document.getElementById('modal_unit_att').innerHTML = '<img src="graphic/unit/att.png"/> ' + info.att;
        document.getElementById('modal_unit_def').innerHTML =
            '<img src="graphic/unit/def.png" title="Geral"/> ' + info.def +
            ' <img src="graphic/unit/def_cav.png" title="Cavalaria"/> ' + info.def_cav +
            ' <img src="graphic/unit/def_archer.png" title="Arqueiros"/> ' + info.def_arch;

        document.getElementById('unit_info_modal').style.display = 'block';
    }

    function closeUnitModal() {
        document.getElementById('unit_info_modal').style.display = 'none';
    }
</script>
<?php endif; ?>