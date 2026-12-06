<?php
/**
 * Histórico do ranking (screen=ranking&mode=history).
 * Dados em RankingScreen::getHistoryData(); gráficos em SVG no servidor.
 */
$axis = $history_axis;
$n = count($axis);

$svg_chart = function ($series, $invert = false) use ($axis, $n) {
    $all = [];
    foreach ($series as $s) {
        foreach ($axis as $d) {
            if (isset($s['values'][$d])) {
                $all[] = (float) $s['values'][$d];
            }
        }
    }
    if (empty($all) || $n === 0) {
        return '';
    }

    $min = min($all);
    $max = max($all);
    if ($max == $min) {
        $max = $min + 1;
    }

    $w = 420;
    $h = 110;
    $pad = 8;
    $out = '';

    foreach ($series as $s) {
        $pts = [];
        foreach ($axis as $i => $d) {
            if (!isset($s['values'][$d])) {
                continue;
            }
            $value = (float) $s['values'][$d];
            $x = $pad + ($n > 1 ? ($i / ($n - 1)) * ($w - 2 * $pad) : ($w - 2 * $pad) / 2);
            $ratio = ($value - $min) / ($max - $min);
            if ($invert) {
                $ratio = 1 - $ratio;
            }
            $y = $pad + (1 - $ratio) * ($h - 2 * $pad);
            $pts[] = round($x, 1) . ',' . round($y, 1);
        }
        if (!empty($pts)) {
            $out .= '<polyline fill="none" stroke="' . $s['color'] . '" stroke-width="2" points="' . implode(' ', $pts) . '" />';
        }
    }

    if ($out === '') {
        return '';
    }

    return '<svg viewBox="0 0 ' . $w . ' ' . $h . '" width="100%" height="' . $h . '" preserveAspectRatio="none">' . $out . '</svg>';
};

$fmt_range = function ($date) {
    return $date !== '' ? date('d.m.Y', strtotime($date)) : '';
};

$points_series = [];
$rank_series = [];
foreach ($history_entities as $entity) {
    $points_series[] = ['color' => $entity['color'], 'values' => $entity['points']];
    $rank_series[] = ['color' => $entity['color'], 'values' => $entity['rank']];
}

$first = $history_entities[0] ?? null;
$od_series = [];
if ($first) {
    $supporter = [];
    foreach (array_keys($first['att']) as $d) {
        $supporter[$d] = 0;
    }
    $od_series = [
        ['color' => '#8b5a2b', 'values' => $first['att']],
        ['color' => '#c0392b', 'values' => $first['def']],
        ['color' => '#2e8b57', 'values' => $supporter],
    ];
}
?>
<h2><?= __('screens.ranking.history_title') ?></h2>

<form method="get" action="game.php" style="margin-bottom: 6px;">
    <input type="hidden" name="village" value="<?= $village['id'] ?>" />
    <input type="hidden" name="screen" value="ranking" />
    <input type="hidden" name="mode" value="history" />
    <select name="type">
        <option value="player" <?= $history_type === 'player' ? 'selected' : '' ?>><?= __('screens.ranking.history_players') ?></option>
        <option value="ally" <?= $history_type === 'ally' ? 'selected' : '' ?>><?= __('screens.ranking.history_tribes') ?></option>
    </select>
    <input type="text" name="name" size="18" value="<?= htmlspecialchars($history_name) ?>" />
    <?= __('screens.ranking.history_compare') ?>:
    <input type="text" name="compare" size="18" value="<?= htmlspecialchars($history_compare) ?>" />
    <input type="submit" class="btn" value="<?= __('screens.ranking.history_show') ?>" />
</form>

<p style="font-size: 11px;"><?= __('screens.ranking.history_note') ?></p>

<?php if ($history_missing !== ''): ?>
    <p class="error"><?= __('screens.ranking.history_not_found', ['name' => htmlspecialchars($history_missing)]) ?></p>
<?php endif; ?>

<?php if (empty($history_entities) || $n === 0): ?>
    <?php if ($history_missing === ''): ?>
        <p><?= __('screens.ranking.history_no_data') ?></p>
    <?php endif; ?>
<?php else: ?>
    <table class="vis" width="100%">
        <tr>
            <th colspan="2"><?= __('screens.ranking.history_range', ['from' => $fmt_range($history_from), 'to' => $fmt_range($history_to)]) ?></th>
        </tr>
        <tr>
            <td valign="top" width="50%" style="padding-right: 10px;">
                <b><?= __('screens.ranking.history_points') ?></b><br />
                <?= $first ? number_format((int) $first['latest']['points'], 0, ',', '.') : '' ?>
                <?= $svg_chart($points_series) ?>
                <?php foreach ($history_entities as $entity): ?>
                    <div style="font-size: 11px;">
                        <span style="display: inline-block; width: 10px; height: 3px; background: <?= $entity['color'] ?>;"></span>
                        <?= htmlspecialchars($entity['label']) ?>:
                        <?= number_format((int) $entity['latest']['points'], 0, ',', '.') ?>
                    </div>
                <?php endforeach; ?>
            </td>
            <td valign="top" width="50%">
                <b><?= __('screens.ranking.history_rank') ?></b><br />
                <?= $first && $first['latest']['rank'] > 0 ? '#' . (int) $first['latest']['rank'] : '' ?>
                <?= $svg_chart($rank_series, true) ?>
                <?php foreach ($history_entities as $entity): ?>
                    <div style="font-size: 11px;">
                        <span style="display: inline-block; width: 10px; height: 3px; background: <?= $entity['color'] ?>;"></span>
                        <?= htmlspecialchars($entity['label']) ?>:
                        <?= $entity['latest']['rank'] > 0 ? '#' . (int) $entity['latest']['rank'] : '-' ?>
                    </div>
                <?php endforeach; ?>
            </td>
        </tr>
        <tr>
            <td valign="top" colspan="2">
                <b><?= __('screens.ranking.history_od') ?></b><br />
                <?= number_format((int) $first['latest']['att'] + (int) $first['latest']['def'], 0, ',', '.') ?>
                <?= $svg_chart($od_series) ?>
                <div style="font-size: 11px;">
                    <span style="display: inline-block; width: 10px; height: 3px; background: #8b5a2b;"></span>
                    <?= __('screens.ranking.history_as_attacker') ?>:
                    <?= number_format((int) $first['latest']['att'], 0, ',', '.') ?>
                    <span style="display: inline-block; width: 10px; height: 3px; background: #c0392b; margin-left: 10px;"></span>
                    <?= __('screens.ranking.history_as_defender') ?>:
                    <?= number_format((int) $first['latest']['def'], 0, ',', '.') ?>
                    <span style="display: inline-block; width: 10px; height: 3px; background: #2e8b57; margin-left: 10px;"></span>
                    <?= __('screens.ranking.history_as_supporter') ?>: 0
                </div>
            </td>
        </tr>
    </table>
<?php endif; ?>
