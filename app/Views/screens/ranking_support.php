<?php
/**
 * Inimigos derrotados em apoio (screen=ranking&mode=support).
 * Dados em RankingScreen::getSupportData().
 */
$support_url = 'game.php?village=' . $village['id'] . '&screen=ranking&mode=support';
?>
<h2><?= __('screens.ranking.support_title') ?></h2>

<p style="font-size: 11px;"><?= __('screens.ranking.support_desc') ?></p>

<table class="vis" width="100%">
    <tr>
        <td width="50%">
            <?php if ($support_type === 'player'): ?>
                <b><?= __('screens.ranking.support_players') ?></b>
            <?php else: ?>
                <a href="<?= $support_url ?>&type=player"><?= __('screens.ranking.support_players') ?></a>
            <?php endif; ?>
        </td>
        <td width="50%">
            <?php if ($support_type === 'ally'): ?>
                <b><?= __('screens.ranking.support_tribes') ?></b>
            <?php else: ?>
                <a href="<?= $support_url ?>&type=ally"><?= __('screens.ranking.support_tribes') ?></a>
            <?php endif; ?>
        </td>
    </tr>
</table>

<table class="vis" width="100%">
    <tbody>
        <tr>
            <th width="60"><?= __('screens.ranking.medal_rank') ?></th>
            <th><?= $support_type === 'ally' ? __('screens.ranking.support_tribes') : __('screens.ranking.support_players') ?></th>
            <th width="120" align="right"><?= __('screens.ranking.support_as') ?></th>
        </tr>
        <?php if (empty($support_rows)): ?>
            <tr>
                <td colspan="3"><?= __('screens.ranking.support_nobody') ?></td>
            </tr>
        <?php else: ?>
            <?php foreach ($support_rows as $row): ?>
                <tr>
                    <td><?= (int) $row['rank'] ?></td>
                    <td>
                        <?php if ($row['label'] !== ''): ?>
                            <a href="game.php?village=<?= $village['id'] ?>&screen=<?= $support_type === 'ally' ? 'info_ally' : 'info_player' ?>&id=<?= (int) $row['id'] ?>"><?= htmlspecialchars($row['label']) ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td align="right"><?= number_format((int) $row['value'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
