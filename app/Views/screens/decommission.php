<?php
/**
 * Decommission (screen=barracks|stable|garage&mode=decommission).
 * Permite dispensar unidades que estao em casa.
 * Dados em TrainScreen::getDecommissionData().
 */
$build_name = $screen;
$build_level = (int) ($village[$build_name] ?? 0);
$build_max = (int) $cl_builds->get_maxstage($build_name);
$build_ratio = $build_max > 0 ? $build_level / $build_max : 0;
$build_suffix = $build_max <= 3 ? 1 : ($build_ratio > 0.5 ? 3 : ($build_ratio > 0.2 ? 2 : 1));

include __DIR__ . '/../components/recruit_buildings.php';
echo '<br />';
$rt_active = 'decommission';
include __DIR__ . '/../components/recruit_tabs.php';
?>
<br />

<table width="100%">
    <tr>
        <td width="130" valign="top">
            <img src="graphic/big_buildings/<?= $build_name ?><?= $build_suffix ?>.webp" alt="" />
        </td>
        <td valign="top">
            <h2><?= $cl_builds->get_name($build_name) ?> (<?= __('screens.common.level') ?> <?= $build_level ?>)</h2>
            <p><?= $cl_builds->get_description_bydbname($build_name) ?></p>
        </td>
    </tr>
</table>

<br />

<form
    action="game.php?village=<?= $village['id'] ?>&screen=<?= $build_name ?>&mode=decommission&action=decommission&h=<?= $hkey ?>"
    method="post" onsubmit="this.submit.disabled=true;">
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th width="180"><?= __('screens.recruitment.unit') ?></th>
                <th><?= __('screens.recruitment.home_units') ?></th>
                <th><?= __('screens.recruitment.being_decommissioned') ?></th>
                <th width="170"><?= __('screens.recruitment.decommission') ?></th>
                <th><?= __('screens.recruitment.population_freed') ?></th>
            </tr>
            <?php foreach ($decommission_units as $unit_dbname => $row): ?>
                <tr>
                    <td><img src="graphic/unit/<?= $unit_dbname ?>.png" alt="" />
                        <?= htmlspecialchars($row['name']) ?></td>
                    <td><?= format_number($row['home']) ?></td>
                    <td>0</td>
                    <td>
                        <input type="text" name="decommission[<?= $unit_dbname ?>]" value="" size="6" />
                        (<?= format_number($row['home']) ?>)
                    </td>
                    <td><img src="graphic/icons/face.png" alt="" /> <?= (int) $row['pop'] ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="4"><?= __('screens.recruitment.total') ?></th>
                <th><img src="graphic/icons/face.png" alt="" /> 0</th>
            </tr>
        </tbody>
    </table>

    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th colspan="<?= count($village_units) ?>" align="left"><?= __('screens.recruitment.village_troops') ?>:
                    <?= htmlspecialchars($village['name']) ?> (<?= $village['x'] ?>|<?= $village['y'] ?>) K<?= $village['continent'] ?></th>
            </tr>
            <tr>
                <?php foreach ($village_units as $unit_dbname => $unit_row): ?>
                    <td align="center">
                        <img src="graphic/unit/<?= $unit_dbname ?>.png" title="<?= htmlspecialchars($unit_row['name']) ?>"
                            alt="" /><br />
                        <?php if ($unit_row['home'] > 0): ?>
                            <?= format_number($unit_row['home']) ?>
                        <?php else: ?>
                            <span class="grey">0</span>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>

    <p style="font-size: 11px;"><?= __('screens.recruitment.decommission_note') ?></p>

    <div align="right">
        <input type="submit" class="btn" value="<?= __('screens.recruitment.decommission') ?>" />
    </div>
</form>
