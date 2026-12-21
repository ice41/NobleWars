<?php
/**
 * Daily and weekly top (screen=ranking&mode=top).
 * Dados em RankingScreen::getTopData().
 */

// O controlador pode vir de uma versao anterior do core e nao enviar $village.
$village = $village ?? ['id' => (int) ($_GET['village'] ?? 1)];

$top_url = 'game.php?village=' . $village['id'] . '&screen=ranking&mode=top';

$render_list = function ($title, $list) use ($village) {
    ?>
    <table class="vis" width="100%">
        <tr>
            <th colspan="3"><?= $title ?></th>
        </tr>
        <?php if (empty($list)): ?>
            <tr>
                <td colspan="3"><?= __('screens.ranking.top_nobody') ?></td>
            </tr>
        <?php else: ?>
            <?php $rank = 0; foreach ($list as $entry): $rank++; ?>
                <tr>
                    <td width="25"><?= $rank ?></td>
                    <td>
                        <?php if ($rank <= 3): ?>
                            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:<?= $rank === 1 ? '#d4af37' : ($rank === 2 ? '#a8a8a8' : '#b87333') ?>;"></span>
                        <?php endif; ?>
                        <a href="game.php?village=<?= $village['id'] ?>&screen=info_player&id=<?= (int) $entry['user_id'] ?>"><?= htmlspecialchars($entry['username']) ?></a>
                    </td>
                    <td align="right"><?= number_format((int) $entry['value'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
    <?php
};
?>
<h2><?= __('screens.ranking.top_title') ?></h2>

<table width="100%">
    <tr>
        <td valign="top" width="50%" style="padding-right: 10px;">
            <table class="vis" width="100%">
                <tr>
                    <th><?= __('screens.ranking.tab_top') ?></th>
                </tr>
                <tr>
                    <td>
                        <?php if ($top_period === 'day'): ?>
                            <b><?= __('screens.ranking.top_day') ?></b>
                        <?php else: ?>
                            <a href="<?= $top_url ?>&period=day&day=<?= urlencode($top_day) ?>"><?= __('screens.ranking.top_day') ?></a>
                        <?php endif; ?>
                        |
                        <?php if ($top_period === 'week'): ?>
                            <b><?= __('screens.ranking.top_week') ?></b>
                        <?php else: ?>
                            <a href="<?= $top_url ?>&period=week&day=<?= urlencode($top_day) ?>"><?= __('screens.ranking.top_week') ?></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <form method="get" action="game.php" style="margin: 0;">
                            <input type="hidden" name="village" value="<?= $village['id'] ?>" />
                            <input type="hidden" name="screen" value="ranking" />
                            <input type="hidden" name="mode" value="top" />
                            <input type="hidden" name="period" value="<?= $top_period ?>" />
                            <select name="day" onchange="this.form.submit()">
                                <?php foreach ($top_dates as $date): ?>
                                    <option value="<?= $date ?>" <?= $date === $top_day ? 'selected' : '' ?>>
                                        <?= date('d.m.Y', strtotime($date)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
            </table>
        </td>
        <td valign="top" width="50%"></td>
    </tr>
</table>

<br />

<table width="100%">
    <tr>
        <td valign="top" width="50%" style="padding-right: 10px;">
            <?php $render_list(__('screens.ranking.top_attackers'), $top_lists['attackers']); ?>
            <br />
            <?php $render_list(__('screens.ranking.top_supporters'), $top_lists['supporters']); ?>
        </td>
        <td valign="top" width="50%">
            <?php $render_list(__('screens.ranking.top_defenders'), $top_lists['defenders']); ?>
            <br />
            <?php $render_list(__('screens.ranking.top_farmers'), $top_lists['farmers']); ?>
        </td>
    </tr>
</table>

<br />

<?php $render_list(__('screens.ranking.top_conquerors'), $top_lists['conquerors']); ?>

<br />

<table class="vis" width="100%">
    <tr>
        <th colspan="5"><?= __('screens.ranking.top_your_day') ?></th>
    </tr>
    <tr>
        <th><?= __('screens.ranking.top_attackers') ?></th>
        <th><?= __('screens.ranking.top_defenders') ?></th>
        <th><?= __('screens.ranking.top_supporters') ?></th>
        <th><?= __('screens.ranking.top_farmers') ?></th>
        <th><?= __('screens.ranking.top_conquerors') ?></th>
    </tr>
    <tr class="center">
        <td><?= number_format((int) $top_mine['attackers'], 0, ',', '.') ?></td>
        <td><?= number_format((int) $top_mine['defenders'], 0, ',', '.') ?></td>
        <td><?= number_format((int) $top_mine['supporters'], 0, ',', '.') ?></td>
        <td><?= number_format((int) $top_mine['farmers'], 0, ',', '.') ?></td>
        <td><?= number_format((int) $top_mine['conquerors'], 0, ',', '.') ?></td>
    </tr>
</table>

<p style="font-size: 11px;"><?= __('screens.ranking.top_your_only') ?></p>
