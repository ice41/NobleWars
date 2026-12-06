<?php
/**
 * Mass Recruit (screen=train&mode=mass)
 * Recruta unidades em várias aldeias do jogador.
 * Dados em TrainCentralScreen::getMassData().
 */
$rt_screen = 'train';
$rt_active = 'mass';
$mr_units = $units;
?>

<h2><?= __('screens.recruitment.mass_recruit') ?></h2>

<table class="vis" width="100%">
    <tbody>
        <tr>
            <td align="right" style="padding: 2px 6px;"><?= __('screens.recruitment.groups') ?>:
                <?= __('screens.recruitment.groups_all') ?></td>
        </tr>
    </tbody>
</table>

<?php include __DIR__ . '/../components/recruit_tabs.php'; ?>

<?php if ($is_train_mass_succes): ?>
    <br />
    <p><?= __('screens.train.units_recruited_success') ?></p>

    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th><?= __('screens.train.village') ?></th>
                <th><?= __('screens.train.units') ?></th>
            </tr>
            <?php foreach ($rec_succes as $vid => $units_recruited): ?>
                <?php $wioska = $masowa_rek_wioski[$vid] ?? null; ?>
                <?php if ($wioska && array_sum($units_recruited) > 0): ?>
                    <tr>
                        <td><a href="game.php?village=<?= $vid ?>&screen=barracks"><?= htmlspecialchars($wioska['name']) ?>
                                (<?= $wioska['x'] ?>|<?= $wioska['y'] ?>) K<?= $wioska['continent'] ?></a></td>
                        <td>
                            <?php foreach ($units_recruited as $dbname => $value): ?>
                                <?php if ($value > 0): ?><img src="graphic/unit/<?= $dbname ?>.png"
                                        title="<?= $cl_units->get_name($dbname) ?>" alt="" /> <?= format_number($value) ?>&nbsp;
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="game.php?village=<?= $village['id'] ?>&screen=train&mode=mass"><?= __('screens.train.back_to_recruitment') ?></a>
    </p>
    <?php unset($_SESSION['rec_succes']); ?>
<?php else: ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form id="mass_train_form"
        action="game.php?village=<?= $village['id'] ?>&screen=train&mode=mass&action=train_mass&h=<?= $hkey ?>"
        method="post" onsubmit="this.submit.disabled=true;">

        <table class="vis" width="100%" id="goal_table">
            <tbody>
                <tr>
                    <?php foreach ($mr_units as $dbname => $unit): ?>
                        <td align="center">
                            <img src="graphic/unit/<?= $dbname ?>.png" title="<?= $cl_units->get_name($dbname) ?>"
                                alt="" />
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <?php foreach ($mr_units as $dbname => $unit): ?>
                        <td align="center">
                            <input type="text" size="4" id="goal_<?= $dbname ?>" autocomplete="off"
                                oninput="mrRefreshGoal()" />
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <td colspan="<?= count($mr_units) ?>" align="center" style="padding: 6px;">
                        <b><?= __('screens.recruitment.goal') ?></b>
                        <span class="grey" title="<?= __('screens.recruitment.goal_hint') ?>">&#9432;</span>
                        &nbsp;
                        <img src="graphic/icons/wood.png" alt="" /> <input type="text" id="goal_wood" size="6"
                            readonly="readonly" />
                        <img src="graphic/icons/stone.png" alt="" /> <input type="text" id="goal_stone" size="6"
                            readonly="readonly" />
                        <img src="graphic/icons/iron.png" alt="" /> <input type="text" id="goal_iron" size="6"
                            readonly="readonly" />
                        <img src="graphic/icons/face.png" alt="" /> <input type="text" id="goal_bh" size="5"
                            readonly="readonly" />
                        &nbsp;
                        <input type="button" class="btn" id="mr_save_template"
                            value="<?= __('screens.recruitment.save_template') ?>" onclick="mrSaveTemplate()" />
                    </td>
                </tr>
                <tr>
                    <td colspan="<?= count($mr_units) ?>" align="center" style="padding: 4px;">
                        <input type="button" class="btn" value="<?= __('screens.recruitment.insert_units') ?>"
                            onclick="mrInsertUnits()" />
                        <input type="button" class="btn" value="<?= __('screens.recruitment.insert_max_values') ?>"
                            onclick="mrInsertMax()" />
                        <input type="button" class="btn" value="<?= __('screens.recruitment.insert_difference') ?>"
                            onclick="mrInsertDifference()" />
                    </td>
                </tr>
            </tbody>
        </table>

        <br />

        <table class="vis" width="100%" id="mass_train_table">
            <thead>
                <tr>
                    <th width="150"><?= __('screens.train.village') ?> (<?= count($masowa_rek_wioski) ?>)</th>
                    <th width="110"><?= __('screens.train.resources') ?></th>
                    <th width="115"><?= __('screens.recruitment.farm') ?></th>
                    <?php foreach ($mr_units as $dbname => $unit): ?>
                        <th width="60"><img src="graphic/unit/<?= $dbname ?>.png"
                                title="<?= $cl_units->get_name($dbname) ?>" alt="" /></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $vid_counter = 0;
                $villages_cache = '';
                foreach ($masowa_rek_wioski as $wioska):
                    $is_current = $wioska['id'] === $village['id'];
                    $row_class = $is_current ? 'selected' : ($vid_counter % 2 ? 'row_b' : 'row_a');
                    ?>
                    <tr class="<?= $row_class ?>">
                        <td>
                            <a
                                href="game.php?village=<?= $wioska['id'] ?>&screen=barracks"><?= htmlspecialchars($wioska['name']) ?></a><br />
                            (<?= $wioska['x'] ?>|<?= $wioska['y'] ?>) K<?= $wioska['continent'] ?>
                        </td>
                        <td>
                            <img src="graphic/icons/wood.png" alt="" /> <?= format_number($wioska['r_wood']) ?><br />
                            <img src="graphic/icons/stone.png" alt="" /> <?= format_number($wioska['r_stone']) ?><br />
                            <img src="graphic/icons/iron.png" alt="" /> <?= format_number($wioska['r_iron']) ?>
                        </td>
                        <td>
                            <span
                                title="<?= __('screens.recruitment.free_population') ?>"><?= format_number($wioska['r_bh']) ?>/<?= format_number($wioska['farm_max']) ?></span><br />
                            <span class="grey">(<?= format_number($wioska['free_population']) ?>)</span>
                        </td>

                        <?php foreach ($mr_units as $key => $unit): ?>
                            <?php
                            $tech_level = (int) ($wioska['tech_' . $key] ?? 0);
                            $has_building = ($wioska['budynki'][$unit['rekrutuj_w']] ?? 0) > 0;
                            $max_units = 0;
                            if ($tech_level > 0 && $has_building) {
                                $max_by_wood = $unit['koszt_wood'] > 0 ? floor($wioska['r_wood'] / $unit['koszt_wood']) : 999999;
                                $max_by_stone = $unit['koszt_stone'] > 0 ? floor($wioska['r_stone'] / $unit['koszt_stone']) : 999999;
                                $max_by_iron = $unit['koszt_iron'] > 0 ? floor($wioska['r_iron'] / $unit['koszt_iron']) : 999999;
                                $max_by_pop = $unit['koszt_bh'] > 0 ? floor($wioska['free_population'] / $unit['koszt_bh']) : 999999;
                                $max_units = max(0, min($max_by_wood, $max_by_stone, $max_by_iron, $max_by_pop));
                            }
                            ?>
                            <td align="center">
                                <?php if ($max_units > 0): ?>
                                    <input type="text" size="3" maxlength="5" data-unit="<?= $key ?>"
                                        data-max="<?= $max_units ?>" data-existing="<?= (int) ($wioska[$key] ?? 0) ?>"
                                        id="<?= $key ?>_<?= $wioska['id'] ?>"
                                        name="units[<?= $wioska['id'] ?>][<?= $key ?>]" autocomplete="off"
                                        onchange="mrRefreshGoal()" />
                                    <br /><a id="<?= $key ?>_<?= $wioska['id'] ?>_a"
                                        href="javascript:unit_managers[<?= $wioska['id'] ?>].set_max('<?= $key ?>'); mrRefreshGoal();">(<?= format_number($max_units) ?>)</a>
                                <?php else: ?>
                                    <input type="text" size="3" disabled="disabled"
                                        id="<?= $key ?>_<?= $wioska['id'] ?>"
                                        name="units[<?= $wioska['id'] ?>][<?= $key ?>]" /><br /><br />
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php
                    $villages_cache .= "unit_managers[{$wioska['id']}] = new UnitBuildManager({$wioska['id']}, {res: {wood: {$wioska['r_wood']}, stone: {$wioska['r_stone']}, iron: {$wioska['r_iron']}, pop: {$wioska['free_population']}}});\n";
                    $vid_counter++;
                    ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 6px;">
            <input type="submit" class="btn" value="<?= __('screens.recruitment.recruit') ?>" />
        </div>
    </form>

    <form method="get" action="game.php" style="margin-top: 6px; text-align: right;">
        <input type="hidden" name="village" value="<?= $village['id'] ?>" />
        <input type="hidden" name="screen" value="train" />
        <input type="hidden" name="mode" value="mass" />
        <?= __('screens.recruitment.villages_per_page') ?>:
        <input type="text" name="per_page" value="<?= (int) $per_page ?>" size="3" />
        <input type="submit" class="btn" value="<?= __('screens.recruitment.save') ?>" />
    </form>

    <script type="text/javascript">
        var unit_managers = {};
        unit_managers.units = {
            <?php
            $i = 0;
            foreach ($mr_units as $dbname => $unit_info):
                $i++;
                ?>
                                            "<?= $dbname ?>": {
                "wood": <?= (int) $cl_units->get_woodprice($dbname) ?>,
                "stone": <?= (int) $cl_units->get_stoneprice($dbname) ?>,
                "iron": <?= (int) $cl_units->get_ironprice($dbname) ?>,
                "pop": <?= (int) $cl_units->get_bhprice($dbname) ?>
            }<?= $i !== count($mr_units) ? ',' : '' ?>
            <?php endforeach; ?>
        };

        <?= $villages_cache ?>

        var MR_UNITS = <?= json_encode(array_keys($mr_units)) ?>;
        var MR_TEMPLATE_KEY = 'mass_recruit_goal';

        function mrBoxes(unit) {
            return document.querySelectorAll('#mass_train_table input[data-unit="' + unit + '"]');
        }

        function mrVal(box) {
            var value = parseInt(box.value, 10);
            return isNaN(value) || value < 0 ? 0 : value;
        }

        function mrMax(box) {
            return parseInt(box.getAttribute('data-max'), 10) || 0;
        }

        function mrGoal(unit) {
            var input = document.getElementById('goal_' + unit);
            var value = input ? parseInt(input.value, 10) : 0;
            return isNaN(value) || value < 0 ? 0 : value;
        }

        function mrRefreshGoal() {
            var totals = { wood: 0, stone: 0, iron: 0, bh: 0 };
            MR_UNITS.forEach(function (unit) {
                var info = unit_managers.units[unit];
                var amount = mrGoal(unit);
                if (!info || !amount) {
                    return;
                }
                totals.wood += info.wood * amount;
                totals.stone += info.stone * amount;
                totals.iron += info.iron * amount;
                totals.bh += info.pop * amount;
            });
            Object.keys(totals).forEach(function (res) {
                var field = document.getElementById('goal_' + res);
                if (field) {
                    field.value = totals[res] > 0 ? totals[res] : '';
                }
            });
        }

        function mrDistribute(unit, target) {
            var remaining = target;
            mrBoxes(unit).forEach(function (box) {
                if (!box.disabled) {
                    box.value = '';
                }
            });
            mrBoxes(unit).forEach(function (box) {
                if (box.disabled || remaining <= 0) {
                    return;
                }
                var take = Math.min(mrMax(box), remaining);
                if (take > 0) {
                    box.value = take;
                    remaining -= take;
                }
            });
        }

        function mrInsertUnits() {
            MR_UNITS.forEach(function (unit) {
                mrDistribute(unit, mrGoal(unit));
            });
            mrRefreshGoal();
        }

        function mrInsertMax() {
            MR_UNITS.forEach(function (unit) {
                mrBoxes(unit).forEach(function (box) {
                    if (box.disabled) {
                        return;
                    }
                    var max = mrMax(box);
                    box.value = max > 0 ? max : '';
                });
            });
            mrRefreshGoal();
        }

        function mrInsertDifference() {
            MR_UNITS.forEach(function (unit) {
                var goal = mrGoal(unit);
                var current = 0;
                mrBoxes(unit).forEach(function (box) {
                    current += box.disabled ? 0 : mrVal(box);
                });
                var remaining = goal - current;
                if (remaining <= 0) {
                    return;
                }
                mrBoxes(unit).forEach(function (box) {
                    if (box.disabled || remaining <= 0) {
                        return;
                    }
                    var space = Math.max(0, mrMax(box) - mrVal(box));
                    var add = Math.min(space, remaining);
                    if (add > 0) {
                        box.value = mrVal(box) + add;
                        remaining -= add;
                    }
                });
            });
            mrRefreshGoal();
        }

        function mrSaveTemplate() {
            var goal = {};
            MR_UNITS.forEach(function (unit) {
                var input = document.getElementById('goal_' + unit);
                goal[unit] = input ? input.value : '';
            });
            try {
                localStorage.setItem(MR_TEMPLATE_KEY, JSON.stringify(goal));
            } catch (e) { }
            var button = document.getElementById('mr_save_template');
            if (button) {
                var original = button.value;
                button.value = <?= json_encode(__('screens.recruitment.template_saved')) ?>;
                setTimeout(function () { button.value = original; }, 1200);
            }
        }

        function mrLoadTemplate() {
            try {
                var goal = JSON.parse(localStorage.getItem(MR_TEMPLATE_KEY) || '{}');
                MR_UNITS.forEach(function (unit) {
                    var input = document.getElementById('goal_' + unit);
                    if (input && goal[unit] !== undefined) {
                        input.value = goal[unit];
                    }
                });
            } catch (e) { }
            mrRefreshGoal();
        }

        $(document).ready(function () {
            mrLoadTemplate();
        });
    </script>
<?php endif; ?>
