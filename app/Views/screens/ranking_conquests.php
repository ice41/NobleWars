<?php
/**
 * Conquistas do mundo (screen=ranking&mode=conquests).
 * Dados em RankingScreen::getConquestsData() (tabela conquer_log).
 */
?>
<?php
$conq_qs = !empty($conquests_continent) ? '&scope=continent&k=' . (int) $conquests_continent : '';
?>
<h2><?= __('screens.ranking.conquests_title') ?></h2>

<?php if (!empty($conquests_continent)): ?>
    <p><?= __('screens.ranking.conquests_filtered', ['con' => 'K' . (int) $conquests_continent]) ?></p>
<?php endif; ?>

<?php if (empty($conquests)): ?>
    <p><?= __('screens.ranking.conquests_none') ?></p>
<?php else: ?>
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th><?= __('screens.ranking.conquests_date') ?></th>
                <th><?= __('screens.ranking.conquests_player') ?></th>
                <th><?= __('screens.ranking.conquests_village') ?></th>
                <th><?= __('screens.ranking.conquests_tribe') ?></th>
                <th width="70"><?= __('screens.ranking.points') ?></th>
                <th><?= __('screens.ranking.conquests_prev_owner') ?></th>
                <th><?= __('screens.ranking.conquests_new_owner') ?></th>
            </tr>
            <?php foreach ($conquests as $c): ?>
                <tr>
                    <td><?= $c['date'] ?></td>
                    <td>
                        <?php if ($c['new_name'] !== ''): ?><a
                                href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $c['new_owner'] ?>"><?= htmlspecialchars($c['new_name']) ?></a><?php endif; ?>
                    </td>
                    <td>
                        <a
                            href="game.php?village=<?= $village['id'] ?>&screen=info_village&id=<?= (int) $c['village_id'] ?>">(<?= $c['coords'] ?>)</a>
                        <?= $c['continent_code'] ?>
                    </td>
                    <td><?= htmlspecialchars($c['ally_short']) ?></td>
                    <td><?= number_format((int) $c['points'], 0, ',', '.') ?></td>
                    <td><?= $c['old_name'] !== '' ? htmlspecialchars($c['old_name']) : __('screens.ranking.conquests_barbarians') ?></td>
                    <td><?= $c['new_name'] !== '' ? htmlspecialchars($c['new_name']) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="vis" width="100%">
        <tbody>
            <tr>
                <td align="center" width="50%"><b><?= $aktu_page_ra + 1 ?> / <?= max(1, $conquests_pages) ?></b></td>
                <td align="center" width="50%">
                    <?php if ($aktu_page_ra + 1 < $conquests_pages): ?>
                        <a
                            href="game.php?village=<?= $village['id'] ?>&screen=ranking&mode=conquests<?= $conq_qs ?>&page=<?= $aktu_page_ra + 1 ?>"><?= __('screens.ranking.next') ?>
                            &gt;&gt;&gt;</a>
                    <?php endif; ?>
                    <?php if ($aktu_page_ra > 0): ?>
                        | <a
                            href="game.php?village=<?= $village['id'] ?>&screen=ranking&mode=conquests<?= $conq_qs ?>&page=<?= $aktu_page_ra - 1 ?>">&lt;&lt;&lt;
                            <?= __('screens.ranking.previous') ?></a>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
