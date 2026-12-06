<?php
/**
 * Estatisticas do mundo (screen=ranking&mode=stats).
 * Dados calculados em RankingScreen::getStatsData().
 */
$fmt = function ($n) {
    return number_format((int) $n, 0, ',', '.');
};
?>
<h2><?= __('screens.ranking.stats_title') ?></h2>

<p style="margin: 0 0 8px; font-size: 11px;">
    <?= __('screens.ranking.stats_updated', ['date' => date('d.m.Y H:i:s', $updated)]) ?>
</p>

<table class="vis" width="100%">
    <tr>
        <th colspan="2"><?= __('screens.ranking.stats_world') ?></th>
    </tr>
    <tr>
        <td width="220"><?= __('screens.ranking.stats_players') ?></td>
        <td>
            <?= $fmt($stats['players']) ?>
            <span style="font-size: 11px;">(<?= __('screens.ranking.stats_active', [
                'days' => $stats['active_days'],
                'count' => $fmt($stats['active']),
            ]) ?>)</span>
        </td>
    </tr>
    <tr>
        <td><?= __('screens.ranking.stats_tribes') ?></td>
        <td><?= $fmt($stats['tribes']) ?></td>
    </tr>
    <tr>
        <td><?= __('screens.ranking.stats_villages') ?></td>
        <td><?= $fmt($stats['villages']) ?></td>
    </tr>
    <tr>
        <td><?= __('screens.ranking.stats_player_villages') ?></td>
        <td><?= $fmt($stats['player_villages']) ?></td>
    </tr>
    <tr>
        <td><?= __('screens.ranking.stats_barbarian_villages') ?></td>
        <td><?= $fmt($stats['barbarian_villages']) ?> (<?= $stats['barbarian_pct'] ?>%)</td>
    </tr>
    <tr>
        <td><?= __('screens.ranking.stats_points_all') ?></td>
        <td>
            <?= $fmt($stats['points_all']) ?>
            <span style="font-size: 11px;">(<?= __('screens.ranking.stats_average', ['value' => $fmt($stats['points_avg'])]) ?>)</span>
        </td>
    </tr>
</table>

<br />

<table class="vis" width="100%">
    <tr>
        <th><?= __('screens.ranking.stats_continent') ?></th>
        <th width="90"><?= __('screens.ranking.stats_villages') ?></th>
        <th width="150"><?= __('screens.ranking.stats_barbarian_villages') ?></th>
        <th><?= __('screens.ranking.stats_best_player') ?></th>
        <th><?= __('screens.ranking.stats_best_tribe') ?></th>
    </tr>
    <?php foreach ($continents as $cont): ?>
        <tr>
            <td><a href="game.php?village=<?= $village['id'] ?>&screen=ranking&mode=conquests&scope=continent&k=<?= (int) $cont['con'] ?>"><b><?= htmlspecialchars($cont['code']) ?></b></a></td>
            <td><?= $fmt($cont['villages']) ?></td>
            <td><?= $fmt($cont['barbs']) ?></td>
            <td><?php if ($cont['best_player'] !== ''): ?><a
                        href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $cont['best_player_id'] ?>"><?= htmlspecialchars($cont['best_player']) ?></a><?php else: ?>-<?php endif; ?></td>
            <td><?php if ($cont['best_ally'] !== ''): ?><a
                        href="game.php?village=<?= $village['id'] ?>&screen=info_ally&id=<?= (int) $cont['best_ally_id'] ?>"><?= htmlspecialchars($cont['best_ally']) ?></a><?php else: ?>-<?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br />

<table class="vis" width="100%">
    <tr>
        <th colspan="2"><?= __('screens.ranking.stats_new_players') ?></th>
    </tr>
    <?php foreach ($days as $day): ?>
        <tr>
            <td width="60"><?= $day['label'] ?></td>
            <td>
                <div style="height: 10px; background: #8a5a2b; width: <?= (int) round($day['new'] * 100 / $max_new) ?>%;"></div>
                <span style="font-size: 11px;"><?= $fmt($day['new']) ?></span>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br />

<table class="vis" width="100%">
    <tr>
        <th colspan="2"><?= __('screens.ranking.stats_conquests') ?></th>
    </tr>
    <?php foreach ($days as $day): ?>
        <tr>
            <td width="60"><?= $day['label'] ?></td>
            <td>
                <div style="height: 10px; background: #8a5a2b; width: <?= (int) round($day['conquests'] * 100 / $max_conq) ?>%;"></div>
                <span style="font-size: 11px;">
                    <?= $fmt($day['conquests']) ?><?php if ($day['barbs'] > 0): ?>
                        (<?= __('screens.ranking.stats_barbarians', ['count' => $fmt($day['barbs'])]) ?>)
                    <?php endif; ?>
                </span>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
