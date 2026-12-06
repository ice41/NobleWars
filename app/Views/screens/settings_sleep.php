<?php
/**
 * Sleep mode (screen=settings&mode=sleep)
 * Dados em SettingsScreen::getSleepSettings().
 */
?>
<h3><?= __('screens.sleep.title') ?></h3>

<p><?= __('screens.sleep.intro') ?></p>

<p><b class="error"><?= __('screens.sleep.attention') ?></b> <?= __('screens.sleep.attention_desc') ?></p>
<ul>
    <li><?= __('screens.sleep.cond_60') ?></li>
    <li><?= __('screens.sleep.cond_last_attack') ?></li>
    <li><?= __('screens.sleep.cond_noob') ?></li>
    <li><?= __('screens.sleep.cond_no_attacks') ?></li>
</ul>

<p><?= __('screens.sleep.allowance', ['date' => $sleep_next_topup]) ?></p>

<p><?= __('screens.sleep.premium') ?></p>

<p><a
        href="game.php?village=<?= $village['id'] ?>&screen=premium&mode=night"><?= __('screens.sleep.buy_hours') ?></a></p>

<?php if (isset($sleep_can_activate) && !$sleep_can_activate): ?>
    <p class="error"><?= __('screens.sleep.error_protection') ?></p>
<?php endif; ?>

<?php if (!empty($sleep_active_until)): ?>
    <p class="success"><?= __('screens.sleep.active_until', ['date' => $sleep_active_until]) ?></p>
<?php endif; ?>

<form
    action="game.php?village=<?= $village['id'] ?>&screen=settings&mode=sleep&action=activate&h=<?= $hkey ?>"
    method="post" onsubmit="this.submit.disabled=true;">
    <table class="vis" width="100%">
        <tbody>
            <tr>
                <th width="180"><?= __('screens.sleep.duration') ?></th>
                <td><?= $sleep_duration ?></td>
            </tr>
            <tr>
                <th><?= __('screens.sleep.last_used') ?></th>
                <td><?php if ($sleep_last_used_empty): ?><span class="grey"><?= $sleep_last_used ?></span><?php else: ?><?= $sleep_last_used ?><?php endif; ?>
                </td>
            </tr>
            <tr>
                <th><?= __('screens.sleep.password') ?></th>
                <td>
                    <input type="password" name="password" size="20" autocomplete="off" />
                    <input type="submit" class="btn" value="<?= __('screens.sleep.activate') ?>" />
                </td>
            </tr>
        </tbody>
    </table>
</form>
