<?php
/**
 * Buy sleep hours for the sleep mode (screen=premium&mode=night)
 * Dados em PremiumScreen::getNightShopData().
 * Neste motor nao ha barras de ouro: paga-se com pontos premium.
 */
?>
<h3><?= __('screens.sleep_shop.title') ?></h3>

<p><?= __('screens.sleep_shop.intro') ?></p>

<p><a
        href="game.php?village=<?= $village['id'] ?>&screen=settings&mode=sleep"><?= __('screens.sleep_shop.activate') ?></a>
</p>

<table class="vis" width="100%">
    <tbody>
        <tr>
            <th width="200"><?= __('screens.sleep_shop.cost') ?></th>
            <td>
                <?= __('screens.sleep_shop.cost_per_hour', ['points' => $price_per_hour]) ?><br />
                <span class="grey"><?= __('screens.sleep_shop.cost_note') ?></span>
            </td>
        </tr>
        <tr>
            <th><?= __('screens.sleep_shop.available') ?></th>
            <td>
                <b><?= __('screens.sleep_shop.hours_value', ['hours' => $sleep_hours]) ?></b>
                <span
                    class="grey"><?= __('screens.sleep_shop.available_note', ['add' => $sleep_add_max, 'limit' => $sleep_limit]) ?></span>
            </td>
        </tr>
        <tr>
            <th><?= __('screens.sleep_shop.hours') ?></th>
            <td>
                <form
                    action="game.php?village=<?= $village['id'] ?>&screen=premium&mode=night&action=buy_hours&h=<?= $hkey ?>"
                    method="post" onsubmit="this.submit.disabled=true;">
                    <input type="text" name="hours" size="5" value="" autocomplete="off" />
                    <input type="submit" class="btn" value="<?= __('screens.sleep_shop.buy') ?>" />
                </form>
            </td>
        </tr>
    </tbody>
</table>

<br />

<table class="vis" width="100%">
    <tbody>
        <tr>
            <th colspan="2" align="left"><?= __('screens.sleep_shop.packages') ?></th>
        </tr>
        <?php foreach ($packages as $package): ?>
            <tr>
                <td>
                    <b><?= __('screens.sleep_shop.hours_value', ['hours' => $package['hours']]) ?></b> &ndash;
                    <?= number_format($package['price']) ?> <?= __('screens.premium.points') ?>
                    <span
                        class="grey"><?= __('screens.sleep_shop.instead_of', ['price' => $package['base'], 'discount' => $package['discount']]) ?></span>
                </td>
                <td align="right" width="120">
                    <form
                        action="game.php?village=<?= $village['id'] ?>&screen=premium&mode=night&action=buy_package&h=<?= $hkey ?>"
                        method="post" onsubmit="this.submit.disabled=true;">
                        <input type="hidden" name="hours" value="<?= (int) $package['hours'] ?>" />
                        <input type="submit" class="btn" value="<?= number_format($package['price']) ?>" />
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><?= __('screens.sleep_shop.balance', ['points' => number_format($premium_points)]) ?></p>

<?php if (!empty($error)): ?>
    <p class="error"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p class="success"><?= $success ?></p>
<?php endif; ?>
