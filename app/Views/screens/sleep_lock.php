<?php
/**
 * Sleep mode - conta bloqueada (screen=sleep)
 * Dados em SleepScreen::getData().
 */
?>
<h2><?= __('screens.sleep_mode.title') ?></h2>

<p><?= __('screens.sleep_mode.notice') ?></p>

<table class="vis" width="420">
    <tr>
        <th><?= __('screens.sleep_mode.remaining') ?></th>
        <td><b id="sleep-remaining"><?= $sleep_remaining_text ?></b></td>
    </tr>
    <tr>
        <th><?= __('screens.sleep_mode.reserve') ?></th>
        <td><?= $sleep_hours_left ?> h</td>
    </tr>
</table>

<p><?= __('screens.sleep_mode.end_hint') ?></p>

<form method="post"
    action="game.php?village=<?= $village['id'] ?>&screen=sleep&action=end_sleep&h=<?= $hkey ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" />
    <input type="submit" class="btn" value="<?= __('screens.sleep_mode.end_button') ?>" />
</form>

<script>
    (function () {
        var el = document.getElementById('sleep-remaining');
        var left = <?= (int) $sleep_remaining ?>;
        if (!el || left <= 0) return;
        setInterval(function () {
            left = Math.max(0, left - 1);
            var h = Math.floor(left / 3600);
            var m = Math.floor((left % 3600) / 60);
            var s = left % 60;
            el.textContent = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        }, 1000);
    })();
</script>
