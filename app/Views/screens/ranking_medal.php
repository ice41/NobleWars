<?php
/**
 * Ranking de medalhas (screen=ranking&mode=medal).
 * Dados em RankingScreen::getMedalData().
 */
$medal_url = 'game.php?village=' . $village['id'] . '&screen=ranking&mode=medal';
$medal_filters = '';
if (!empty($medal_name)) {
    $medal_filters .= '&name=' . urlencode($medal_name);
}
if (!empty($medal_show_all)) {
    $medal_filters .= '&show_all=1';
}
?>
<h2><?= __('screens.ranking.medal_title') ?></h2>

<form method="get" action="game.php" style="margin-bottom: 10px;">
    <input type="hidden" name="village" value="<?= $village['id'] ?>" />
    <input type="hidden" name="screen" value="ranking" />
    <input type="hidden" name="mode" value="medal" />
    <?= __('screens.ranking.medal_name') ?>:
    <input type="text" name="name" size="16" value="<?= htmlspecialchars($medal_name) ?>" />
    <?= __('screens.ranking.medal_rank') ?>:
    <input type="text" name="rank" size="4" value="<?= $medal_rank > 0 ? (int) $medal_rank : '' ?>" />
    <label>
        <input type="checkbox" name="show_all" value="1" <?= !empty($medal_show_all) ? 'checked' : '' ?> />
        <?= __('screens.ranking.medal_show_all') ?>
    </label>
    <input type="submit" class="btn" value="<?= __('screens.ranking.medal_search') ?>" />
    <?php if ($medal_my_rank > 0): ?>
        &nbsp;&nbsp;<a href="<?= $medal_url ?>&rank=<?= (int) $medal_my_rank ?>"><?= __('screens.ranking.medal_jump') ?></a>
    <?php endif; ?>
</form>

<?php if (empty($medal_players)): ?>
    <p><?= __('screens.ranking.medal_none') ?></p>
<?php else: ?>
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th width="50"><?= __('screens.ranking.medal_rank') ?></th>
                <th><?= __('screens.ranking.medal_name') ?></th>
                <th width="90"><?= __('screens.ranking.medal_tribe') ?></th>
                <th width="70"><?= __('screens.ranking.medal_points') ?></th>
                <th><?= __('screens.ranking.medal_medals') ?></th>
            </tr>
            <?php foreach ($medal_players as $p): ?>
                <tr <?= $p['id'] === (int) $user['id'] ? 'style="background: #fff3c4;"' : '' ?>>
                    <td>
                        <?php if ($p['rank'] <= 3): ?>
                            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:<?= $p['rank'] === 1 ? '#d4af37' : ($p['rank'] === 2 ? '#a8a8a8' : '#b87333') ?>;"></span>
                        <?php endif; ?>
                        <?= (int) $p['rank'] ?>
                    </td>
                    <td>
                        <a href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['username']) ?></a>
                    </td>
                    <td><?= $p['ally_short'] !== '' ? htmlspecialchars($p['ally_short']) : '-' ?></td>
                    <td><?= number_format((int) $p['points'], 0, ',', '.') ?></td>
                    <td><?= $p['medals'] !== '' ? $p['medals'] : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="vis" width="100%">
        <tbody>
            <tr>
                <td align="center" width="50%"><b><?= $aktu_page_ra + 1 ?> / <?= max(1, $medal_pages) ?></b></td>
                <td align="center" width="50%">
                    <?php if ($aktu_page_ra + 1 < $medal_pages): ?>
                        <a href="<?= $medal_url ?><?= $medal_filters ?>&page=<?= $aktu_page_ra + 1 ?>"><?= __('screens.ranking.next') ?> &gt;&gt;&gt;</a>
                    <?php endif; ?>
                    <?php if ($aktu_page_ra > 0): ?>
                        | <a href="<?= $medal_url ?><?= $medal_filters ?>&page=<?= $aktu_page_ra - 1 ?>">&lt;&lt;&lt; <?= __('screens.ranking.previous') ?></a>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
