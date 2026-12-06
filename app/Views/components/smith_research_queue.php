<?php
if (!function_exists('format_time')) {
    function format_time($seconds)
    {
        if ($seconds < 0) {
            return '00:00:00';
        }
        return gmdate('H:i:s', $seconds);
    }
}

$queueVillageId = (int) ($villageId ?? ($village['id'] ?? 0));
$queueHkey = htmlspecialchars((string) ($session['hkey'] ?? ''), ENT_QUOTES, 'UTF-8');
$unitsObj = $cl_units ?? ($unitsLib ?? null);
?>
<?php if (!empty($research_queue)): ?>
    <table class="vis">
        <tr>
            <th width="220"><?= __('screens.smith.technology') ?></th>
            <th width="100"><?= __('screens.smith.duration') ?></th>
            <th width="120"><?= __('screens.smith.completion') ?></th>
            <th><?= __('screens.smith.finish') ?></th>
        </tr>
        <?php foreach ($research_queue as $q): ?>
            <?php
            $countdown = (int) $q['end_time'] - time();
            $unitKey = $q['unit'] ?? ($q['research'] ?? '');
            $unit_name = $unitsObj ? $unitsObj->get_name($unitKey) : $unitKey;
            ?>
            <tr class="lit">
                <td><?= htmlspecialchars((string) $unit_name, ENT_QUOTES, 'UTF-8') ?></td>
                <td><span class="timer"><?= format_time($countdown) ?></span></td>
                <td><?= date('d.m.Y H:i:s', (int) $q['end_time']) ?></td>
                <td>
                    <a class="btn btn-cancel"
                        href="game.php?village=<?= $queueVillageId ?>&amp;screen=smith&amp;action=cancel&amp;id=<?= (int) $q['id'] ?>&amp;h=<?= $queueHkey ?>"><?= __('screens.smith.stop') ?></a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br />
<?php endif; ?>
