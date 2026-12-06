<?php
/**
 * Menu de acesso rapido entre os edificios de recrutamento:
 * Quartel (barracks) | Estabulo (stable) | Oficina (garage).
 * Espera $village, $cl_builds e $screen (edificio actual) no scope da vista.
 */
$rb_screens = ['barracks', 'stable', 'garage'];
$rb_current = $screen ?? 'barracks';
$rb_suffix = function ($build) use ($village, $cl_builds) {
    $level = (int) ($village[$build] ?? 0);
    $max = (int) $cl_builds->get_maxstage($build);
    if ($max <= 3) {
        return 1;
    }
    $ratio = $max > 0 ? $level / $max : 0;
    return $ratio > 0.5 ? 3 : ($ratio > 0.2 ? 2 : 1);
};
?>
<table class="vis" width="100%">
    <tbody>
        <tr>
            <?php foreach ($rb_screens as $rb_screen): ?>
                <?php $rb_level = (int) ($village[$rb_screen] ?? 0); ?>
                <td width="33%" align="center" class="<?= $rb_current === $rb_screen ? 'selected' : '' ?>">
                    <a href="game.php?village=<?= $village['id'] ?>&screen=<?= $rb_screen ?>">
                        <img src="graphic/buildings/mid/<?= $rb_screen ?><?= $rb_suffix($rb_screen) ?>.webp" width="22"
                            height="22" alt="" style="vertical-align: middle;" />
                        <b><?= $cl_builds->get_name($rb_screen) ?></b> (<?= $rb_level ?>)
                    </a>
                </td>
            <?php endforeach; ?>
        </tr>
    </tbody>
</table>
