<?php
/**
 * Mass Decommission (screen=train&mode=mass_decommission)
 * Dispensa unidades em várias aldeias do jogador.
 * Dados em TrainCentralScreen::getMassDecommissionData().
 */
$rt_screen = 'train';
$rt_active = 'mass_decommission';
$md_units = $units;
?>

<h2><?= __('screens.recruitment.mass_decommission') ?></h2>
<p><?= __('screens.recruitment.mass_decommission_note') ?></p>

<table class="vis" width="100%">
    <tbody>
        <tr>
            <td align="right" style="padding: 2px 6px;"><?= __('screens.recruitment.groups') ?>:
                <?= __('screens.recruitment.groups_all') ?></td>
        </tr>
    </tbody>
</table>

<?php include __DIR__ . '/../components/recruit_tabs.php'; ?>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form id="mass_decommission_form"
    action="game.php?village=<?= $village['id'] ?>&screen=train&mode=mass_decommission&action=decommission_mass&h=<?= $hkey ?>"
    method="post" onsubmit="this.submit.disabled=true;">

    <table class="vis" width="100%" id="goal_table">
        <tbody>
            <tr>
                <?php foreach ($md_units as $dbname => $unit): ?>
                    <td align="center">
                        <img src="graphic/unit/<?= $dbname ?>.png" title="<?= $cl_units->get_name($dbname) ?>" alt="" />
                    </td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <?php foreach ($md_units as $dbname => $unit): ?>
                    <td align="center">
                        <input type="text" size="4" id="goal_<?= $dbname ?>" autocomplete="off" />
                    </td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <td colspan="<?= count($md_units) ?>" align="center" style="padding: 4px;">
                    <input type="button" class="btn" value="<?= __('screens.recruitment.insert_units') ?>"
                        onclick="mdInsertUnits()" />
                    <input type="button" class="btn" value="<?= __('screens.recruitment.insert_max_values') ?>"
                        onclick="mdInsertMax()" />
                    <input type="button" class="btn" value="<?= __('screens.recruitment.insert_difference') ?>"
                        onclick="mdInsertDifference()" />
                    <input type="button" class="btn" id="md_save_template"
                        value="<?= __('screens.recruitment.save_template') ?>" onclick="mdSaveTemplate()" />
                </td>
            </tr>
        </tbody>
    </table>

    <br />

    <table class="vis" width="100%" id="mass_decommission_table">
        <tbody>
            <tr>
                <th colspan="<?= count($md_units) + 1 ?>" align="left"><img src="graphic/icons/attack.png" alt="" />
                    <?= __('screens.recruitment.decommission') ?></th>
            </tr>
            <tr>
                <th width="170"><?= __('screens.recruitment.villages') ?> (<?= count($villages) ?>)</th>
                <?php foreach ($md_units as $dbname => $unit): ?>
                    <th width="60"><img src="graphic/unit/<?= $dbname ?>.png"
                            title="<?= $cl_units->get_name($dbname) ?>" alt="" /></th>
                <?php endforeach; ?>
            </tr>

            <?php $md_counter = 0; ?>
            <?php foreach ($villages as $village_row): ?>
                <?php
                $md_is_current = $village_row['id'] === $village['id'];
                $md_row_class = $md_is_current ? 'selected' : ($md_counter % 2 ? 'row_b' : 'row_a');
                ?>
                <tr class="<?= $md_row_class ?>">
                    <td>
                        <a
                            href="game.php?village=<?= $village_row['id'] ?>&screen=barracks"><?= htmlspecialchars($village_row['name']) ?>
                            (<?= $village_row['x'] ?>|<?= $village_row['y'] ?>) K<?= $village_row['continent'] ?></a>
                    </td>
                    <?php foreach ($md_units as $dbname => $unit): ?>
                        <?php $md_home = (int) ($village_row['home'][$dbname] ?? 0); ?>
                        <td align="center">
                            <?php if ($md_home > 0): ?>
                                <input type="text" size="3" maxlength="6" data-unit="<?= $dbname ?>"
                                    data-max="<?= $md_home ?>" id="<?= $dbname ?>_<?= $village_row['id'] ?>"
                                    name="units[<?= $village_row['id'] ?>][<?= $dbname ?>]" autocomplete="off" />
                            <?php else: ?>
                                <input type="text" size="3" disabled="disabled"
                                    id="<?= $dbname ?>_<?= $village_row['id'] ?>"
                                    name="units[<?= $village_row['id'] ?>][<?= $dbname ?>]" />
                            <?php endif; ?>
                            <br /><span class="grey">(<?= format_number($md_home) ?>)</span>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php $md_counter++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 6px;">
        <input type="submit" class="btn" value="<?= __('screens.recruitment.decommission') ?>" />
    </div>
</form>

<form method="get" action="game.php" style="margin-top: 6px; text-align: right;">
    <input type="hidden" name="village" value="<?= $village['id'] ?>" />
    <input type="hidden" name="screen" value="train" />
    <input type="hidden" name="mode" value="mass_decommission" />
    <?= __('screens.recruitment.villages_per_page') ?>:
    <input type="text" name="per_page" value="<?= (int) $per_page ?>" size="3" />
    <input type="submit" class="btn" value="<?= __('screens.recruitment.save') ?>" />
</form>

<script type="text/javascript">
    var MD_UNITS = <?= json_encode(array_keys($md_units)) ?>;
    var MD_TEMPLATE_KEY = 'mass_decommission_goal';

    function mdBoxes(unit) {
        return document.querySelectorAll('#mass_decommission_table input[data-unit="' + unit + '"]');
    }

    function mdVal(box) {
        var value = parseInt(box.value, 10);
        return isNaN(value) || value < 0 ? 0 : value;
    }

    function mdMax(box) {
        return parseInt(box.getAttribute('data-max'), 10) || 0;
    }

    function mdGoal(unit) {
        var input = document.getElementById('goal_' + unit);
        var value = input ? parseInt(input.value, 10) : 0;
        return isNaN(value) || value < 0 ? 0 : value;
    }

    function mdClear(unit) {
        mdBoxes(unit).forEach(function (box) {
            if (!box.disabled) {
                box.value = '';
            }
        });
    }

    function mdFill(unit, target, keep_values) {
        var remaining = target;
        if (!keep_values) {
            mdClear(unit);
        }
        mdBoxes(unit).forEach(function (box) {
            if (box.disabled || remaining <= 0) {
                return;
            }
            var space = Math.max(0, mdMax(box) - (keep_values ? mdVal(box) : 0));
            var take = Math.min(space, remaining);
            if (take > 0) {
                box.value = (keep_values ? mdVal(box) : 0) + take;
                remaining -= take;
            }
        });
    }

    function mdInsertUnits() {
        MD_UNITS.forEach(function (unit) {
            mdFill(unit, mdGoal(unit), false);
        });
    }

    function mdInsertMax() {
        MD_UNITS.forEach(function (unit) {
            mdClear(unit);
            mdBoxes(unit).forEach(function (box) {
                if (box.disabled) {
                    return;
                }
                var max = mdMax(box);
                box.value = max > 0 ? max : '';
            });
        });
    }

    function mdInsertDifference() {
        MD_UNITS.forEach(function (unit) {
            var current = 0;
            mdBoxes(unit).forEach(function (box) {
                current += box.disabled ? 0 : mdVal(box);
            });
            mdFill(unit, mdGoal(unit) - current, true);
        });
    }

    function mdSaveTemplate() {
        var goal = {};
        MD_UNITS.forEach(function (unit) {
            var input = document.getElementById('goal_' + unit);
            goal[unit] = input ? input.value : '';
        });
        try {
            localStorage.setItem(MD_TEMPLATE_KEY, JSON.stringify(goal));
        } catch (e) { }
        var button = document.getElementById('md_save_template');
        if (button) {
            var original = button.value;
            button.value = <?= json_encode(__('screens.recruitment.template_saved')) ?>;
            setTimeout(function () { button.value = original; }, 1200);
        }
    }

    function mdLoadTemplate() {
        try {
            var goal = JSON.parse(localStorage.getItem(MD_TEMPLATE_KEY) || '{}');
            MD_UNITS.forEach(function (unit) {
                var input = document.getElementById('goal_' + unit);
                if (input && goal[unit] !== undefined) {
                    input.value = goal[unit];
                }
            });
        } catch (e) { }
    }

    $(document).ready(function () {
        mdLoadTemplate();
    });
</script>
