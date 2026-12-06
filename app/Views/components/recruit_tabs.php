<?php
/**
 * Abas dos ecrãs de recrutamento:
 * Recruit | Decommission | Mass Recruit | Mass Decommission
 * Espera $screen e, opcionalmente, $rt_active no scope da vista.
 */
$rt_screen = $screen ?? 'barracks';
$rt_active = $rt_active ?? 'recruit';
$rt_base = 'game.php?village=' . $village['id'];
$rt_tabs = [
    'recruit' => [
        __('screens.recruitment.recruit'),
        $rt_screen === 'train' ? $rt_base . '&screen=train&mode=train' : $rt_base . '&screen=' . $rt_screen,
    ],
    'decommission' => [
        __('screens.recruitment.decommission'),
        $rt_base . '&screen=' . ($rt_screen === 'train' ? 'barracks' : $rt_screen) . '&mode=decommission',
    ],
    'mass' => [
        __('screens.recruitment.mass_recruit'),
        $rt_base . '&screen=train&mode=mass',
    ],
    'mass_decommission' => [
        __('screens.recruitment.mass_decommission'),
        $rt_base . '&screen=train&mode=mass_decommission',
    ],
];
?>
<table class="vis recruit_tabs" width="100%">
    <tbody>
        <tr>
            <td style="padding: 4px 6px; text-align: left;">
                <?php
                $rt_last = count($rt_tabs);
                $rt_i = 0;
                foreach ($rt_tabs as $rt_key => $rt_tab):
                    $rt_i++;
                    ?>
                    <?php if ($rt_key === $rt_active): ?><b><?= $rt_tab[0] ?></b><?php elseif ($rt_tab[1] !== null): ?><a
                            href="<?= $rt_tab[1] ?>"><?= $rt_tab[0] ?></a><?php else: ?><span
                            class="grey"><?= $rt_tab[0] ?></span><?php endif; ?><?= $rt_i < $rt_last ? '&nbsp;&nbsp;' : '' ?>
                <?php endforeach; ?>
            </td>
        </tr>
    </tbody>
</table>
