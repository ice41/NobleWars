<?php
/**
 * Sleep mode - conta bloqueada (screen=sleep)
 * Dados em SleepScreen::getData().
 */
$sleepVillageId = $village['id'] ?? 0;
?>
<h2><?= __('screens.sleep_mode.title') ?></h2>

<p><?= __('screens.sleep_mode.reactivate_after') ?></p>

<p><?= __('screens.sleep_mode.cannot_interact') ?></p>
<p><?= __('screens.sleep_mode.ends_at', ['date' => $sleep_ends_text]) ?></p>
<p><b><?= __('screens.sleep_mode.remaining') ?></b> <b id="sleep-remaining"><?= $sleep_remaining_text ?></b></p>

<form method="post"
    action="game.php?village=<?= $sleepVillageId ?>&screen=sleep&action=end_sleep&h=<?= $hkey ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" />
    <input type="submit" id="sleep-end" class="btn" value="<?= __('screens.sleep_mode.end_button') ?>"
        <?= !empty($sleep_can_end) ? '' : 'disabled="disabled"' ?> />
</form>

<p><a class="btn" href="game.php?village=<?= $sleepVillageId ?>&amp;action=logout&amp;h="><?= __('screens.sleep_mode.logout') ?></a></p>

<script>
    (function () {
        var el = document.getElementById('sleep-remaining');
        var btn = document.getElementById('sleep-end');
        var left = <?= (int) $sleep_remaining ?>;
        var unlock = <?= (int) $sleep_unlock_remaining ?>;
        function pad(n) { return String(n).padStart(2, '0'); }
        if (!el) return;
        setInterval(function () {
            left = Math.max(0, left - 1);
            unlock = Math.max(0, unlock - 1);
            el.textContent = pad(Math.floor(left / 3600)) + ':' + pad(Math.floor((left % 3600) / 60)) + ':' + pad(left % 60);
            if (btn && unlock <= 0 && btn.disabled) {
                btn.disabled = false;
            }
        }, 1000);
    })();
</script>
