<?php
/**
 * Submenu do ferreiro: Pesquisa | Pesquisa em todas as aldeias
 * Usa o mesmo estilo das abas do ecra da Academia (screen=snob):
 * table.vis com td.selected na aba ativa.
 * Espera $village e, opcionalmente, $st_active.
 */
$st_active = $st_active ?? 'research';
$st_base = 'game.php?village=' . $village['id'] . '&screen=smith';
$st_tabs = [
    'research' => [__('screens.smith.research_tab'), $st_base],
    'all_villages' => [__('screens.smith.all_villages_tab'), $st_base . '&mode=mass_research'],
];
?>
<table class="vis" style="width: auto !important;">
    <tr>
        <?php foreach ($st_tabs as $st_key => $st_tab): ?>
            <?php if ($st_key === $st_active): ?>
                <td class="selected" style="white-space: nowrap;">
                    <a href="<?= $st_tab[1] ?>"><?= $st_tab[0] ?></a>
                </td>
            <?php else: ?>
                <td style="white-space: nowrap;">
                    <a href="<?= $st_tab[1] ?>"><?= $st_tab[0] ?></a>
                </td>
            <?php endif; ?>
        <?php endforeach; ?>
    </tr>
</table>
<br />
