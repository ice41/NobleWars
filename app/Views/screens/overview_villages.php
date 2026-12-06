<?php
/**
 * overview_villages — resumo das aldeias em vários modos
 * (produção, combinado, unidades, comandos, a chegar, transportes, edifícios,
 *  tecnologia e grupos).
 *
 * Os dados vêm de OverviewVillagesScreen (métodos + traits). Este ficheiro é a
 * vista que faltava: antes o ecrã mostrava apenas "View not found".
 */

$ov_mode = $mode ?? 'prod';
$ov_links = $links ?? [];
$ov_villages = is_array($villages ?? null) ? $villages : [];
$ov_unit_keys = [];
foreach ($ov_villages as $ov_v) {
    if (!empty($ov_v['own_units']) && is_array($ov_v['own_units'])) {
        $ov_unit_keys = array_keys($ov_v['own_units']);
        break;
    }
}
$ov_unit_label = function ($key) {
    $name = str_replace('unit_', '', (string) $key);
    return ucfirst($name);
};
$ov_name_link = function ($v) {
    $id = (int) ($v['id'] ?? 0);
    $name = htmlspecialchars($v['name'] ?? '');
    $x = (int) ($v['x'] ?? 0);
    $y = (int) ($v['y'] ?? 0);
    return '<a href="game.php?village=' . $id . '&screen=overview">' . $name . ' (' . $x . '|' . $y . ')</a>';
};
$ov_time = function ($seconds) {
    $seconds = (int) $seconds;
    if ($seconds < 0) {
        $seconds = 0;
    }
    return gmdate('H:i:s', $seconds);
};
?>

<table class="vis" width="100%" cellpadding="1" cellspacing="2">
    <tr>
        <?php foreach ($ov_links as $ov_label => $ov_link_mode): ?>
            <td width="90" class="<?= $ov_link_mode === $ov_mode ? 'selected' : '' ?>">
                <a href="game.php?village=<?= (int) $village['id'] ?>&screen=overview_villages&mode=<?= htmlspecialchars($ov_link_mode) ?>">
                    <?= htmlspecialchars($ov_label) ?>
                </a>
            </td>
        <?php endforeach; ?>
    </tr>
</table>
<br />

<?php if (empty($ov_villages) && !in_array($ov_mode, ['incomings', 'trader', 'commands'], true)): ?>
    <p><?= __('screens.overview.no_villages') ?></p>
<?php endif; ?>

<?php if ($ov_mode === 'prod'): ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.snob.village') ?></th>
            <th><?= __('screens.recruitment.wood') ?></th>
            <th><?= __('screens.recruitment.stone') ?></th>
            <th><?= __('screens.recruitment.iron') ?></th>
            <th><?= __('screens.overview.points') ?></th>
            <th><?= __('screens.overview.storage') ?></th>
            <th><?= __('screens.overview.farm') ?></th>
        </tr>
        <?php foreach ($ov_villages as $ov_v): ?>
            <tr align="left">
                <td><?= $ov_name_link($ov_v) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['r_wood'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['r_stone'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['r_iron'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['points'] ?? '')) ?></td>
                <td><?= (int) ($ov_v['storage'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['farm'] ?? 0) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'combined'): ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.snob.village') ?></th>
            <th><?= __('screens.overview.farm') ?></th>
            <th><?= __('screens.main.barracks') ?></th>
            <th><?= __('screens.main.stable') ?></th>
            <th><?= __('screens.main.garage') ?></th>
            <th><?= __('screens.main.smith') ?></th>
            <th><?= __('screens.overview.attacks') ?></th>
        </tr>
        <?php foreach ($ov_villages as $ov_v): ?>
            <tr align="left">
                <td><?= $ov_name_link($ov_v) ?></td>
                <td><?= (int) ($ov_v['farm'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['barracks'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['stable'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['garage'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['smith'] ?? 0) ?></td>
                <td><?= (int) ($ov_v['attacks'] ?? 0) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'units'): ?>
    <?php foreach (['own_units' => 'screens.overview.units_in_village', 'all_units' => 'screens.overview.units_total', 'outward' => 'screens.overview.units_out'] as $ov_key => $ov_title): ?>
        <h3><?= __($ov_title) ?></h3>
        <table class="vis" width="100%" cellpadding="1" cellspacing="2">
            <tr>
                <th align="left"><?= __('screens.snob.village') ?></th>
                <?php foreach ($ov_unit_keys as $ov_uk): ?>
                    <th><?= htmlspecialchars($ov_unit_label($ov_uk)) ?></th>
                <?php endforeach; ?>
            </tr>
            <?php foreach ($ov_villages as $ov_v): ?>
                <tr align="left">
                    <td><?= $ov_name_link($ov_v) ?></td>
                    <?php foreach ($ov_unit_keys as $ov_uk): ?>
                        <td><?= (int) ($ov_v[$ov_key][$ov_uk] ?? 0) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
        <br />
    <?php endforeach; ?>

<?php elseif ($ov_mode === 'commands'): ?>
    <?php if (!empty($sekcja_rozkazy_content ?? '')): ?>
        <div><?= $sekcja_rozkazy_content ?></div>
        <br />
    <?php endif; ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.overview.command') ?></th>
            <th><?= __('screens.overview.units') ?></th>
            <th><?= __('screens.overview.arrival') ?></th>
        </tr>
        <?php foreach (($my_movements ?? []) as $ov_m): ?>
            <tr align="left">
                <td><?= $ov_m['message'] ?? '' ?></td>
                <td>
                    <?php
                    $ov_units_txt = [];
                    foreach (($ov_m['units'] ?? []) as $ov_uk => $ov_qty) {
                        if ((int) $ov_qty > 0) {
                            $ov_units_txt[] = $ov_unit_label($ov_uk) . ': ' . (int) $ov_qty;
                        }
                    }
                    echo htmlspecialchars(implode(', ', $ov_units_txt));
                    ?>
                </td>
                <td><?= $ov_time(($ov_m['end_time'] ?? 0) - time()) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'incomings'): ?>
    <?php if (!empty($sekcja_rozkazy_content ?? '')): ?>
        <div><?= $sekcja_rozkazy_content ?></div>
        <br />
    <?php endif; ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.overview.command') ?></th>
            <th><?= __('screens.snob.village') ?></th>
            <th><?= __('screens.overview.from') ?></th>
            <th><?= __('screens.overview.arrival') ?></th>
        </tr>
        <?php foreach (($other_movements ?? []) as $ov_m): ?>
            <tr align="left">
                <td><?= $ov_m['message'] ?? '' ?></td>
                <td><?= htmlspecialchars((string) ($ov_m['to_villagename'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($ov_m['send_from_username'] ?? '')) ?></td>
                <td><?= $ov_time($ov_m['arrival_in'] ?? 0) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'trader'): ?>
    <?php if (!empty($sekcja_transporty_content ?? '')): ?>
        <div><?= $sekcja_transporty_content ?></div>
        <br />
    <?php endif; ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.overview.transport') ?></th>
            <th><?= __('screens.snob.village') ?></th>
            <th><?= __('screens.recruitment.wood') ?></th>
            <th><?= __('screens.recruitment.stone') ?></th>
            <th><?= __('screens.recruitment.iron') ?></th>
            <th><?= __('screens.market.dealers') ?></th>
            <th><?= __('screens.overview.arrival') ?></th>
        </tr>
        <?php foreach (($user_transports ?? []) as $ov_t): ?>
            <tr align="left">
                <td><?= $ov_t['message'] ?? '' ?></td>
                <td><?= htmlspecialchars((string) ($ov_t['to_villagename'] ?? '')) ?></td>
                <td><?= number_format((int) ($ov_t['wood'] ?? 0)) ?></td>
                <td><?= number_format((int) ($ov_t['stone'] ?? 0)) ?></td>
                <td><?= number_format((int) ($ov_t['iron'] ?? 0)) ?></td>
                <td><?= (int) ($ov_t['dealers'] ?? 0) ?></td>
                <td><?= $ov_time($ov_t['arrival_in'] ?? 0) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'buildings'): ?>
    <?php $ov_buildings = method_exists($cl_builds ?? null, 'get_array') ? $cl_builds->get_array('dbname') : []; ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.snob.village') ?></th>
            <?php foreach ($ov_buildings as $ov_b): ?>
                <th title="<?= htmlspecialchars((string) $ov_b) ?>">
                    <img src="graphic/buildings/<?= htmlspecialchars((string) $ov_b) ?>.png" alt="" style="width: 18px; height: 18px;" />
                </th>
            <?php endforeach; ?>
            <th><?= __('screens.overview.queue') ?></th>
        </tr>
        <?php foreach ($ov_villages as $ov_v): ?>
            <tr align="left">
                <td><?= $ov_name_link($ov_v) ?></td>
                <?php foreach ($ov_buildings as $ov_b): ?>
                    <td><?= (int) ($ov_v['buildings'][$ov_b] ?? 0) ?></td>
                <?php endforeach; ?>
                <td>
                    <?php
                    $ov_queue = [];
                    if (!empty($ov_v['build_list'])) {
                        $ov_queue[] = implode(', ', array_map(static function ($b) {
                            return str_replace('_', ' ', (string) $b);
                        }, $ov_v['build_list']));
                    }
                    echo htmlspecialchars(implode(' / ', $ov_queue));
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'tech'): ?>
    <?php
    $ov_techs = [];
    foreach ($ov_villages as $ov_tmp) {
        if (!empty($ov_tmp['techs']) && is_array($ov_tmp['techs'])) {
            $ov_techs = array_keys($ov_tmp['techs']);
            break;
        }
    }
    ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.snob.village') ?></th>
            <?php foreach ($ov_techs as $ov_t): ?>
                <th><?= htmlspecialchars($ov_unit_label($ov_t)) ?></th>
            <?php endforeach; ?>
            <th><?= __('screens.overview.points') ?></th>
        </tr>
        <?php foreach ($ov_villages as $ov_v): ?>
            <tr align="left">
                <td><?= $ov_name_link($ov_v) ?></td>
                <?php foreach ($ov_techs as $ov_t): ?>
                    <td><?= (int) ($ov_v['techs'][$ov_t] ?? 0) ?></td>
                <?php endforeach; ?>
                <td><?= (int) ($ov_v['points_min'] ?? 0) ?> / <?= (int) ($ov_v['points_max'] ?? 0) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($ov_mode === 'grocusto'): ?>
    <table class="vis" width="100%" cellpadding="1" cellspacing="2">
        <tr>
            <th align="left"><?= __('screens.snob.village') ?></th>
            <th><?= __('screens.overview.points') ?></th>
            <th><?= __('screens.overview.group') ?></th>
        </tr>
        <?php foreach ($ov_villages as $ov_v): ?>
            <tr align="left">
                <td><?= $ov_name_link($ov_v) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['points'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($ov_v['group'] ?? 'all')) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
