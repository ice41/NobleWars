<?php
/**
 * Menu lateral dos relatorios (lista e relatorio aberto).
 * Usa $modes/$mode quando existem; caso contrario constroi a lista.
 */
if (!isset($modes) || !is_array($modes)) {
    $modes = [
        'all' => __('screens.report.mode_all'),
        'attack' => __('screens.report.mode_attack'),
        'defense' => __('screens.report.mode_defense'),
        'support' => __('screens.report.mode_support'),
        'trade' => __('screens.report.mode_trade'),
        'other' => __('screens.report.mode_other'),
        'public' => __('screens.report.mode_public'),
    ];
}
$current_mode = $mode ?? 'all';
?>
<table class="vis" width="100">
    <?php foreach ($modes as $key => $label): ?>
        <tr>
            <td class="<?= $current_mode === $key ? 'selected' : '' ?>" width="120">
                <a href="game.php?village=<?= $village['id'] ?>&screen=report&mode=<?= $key ?>"><?= $label ?></a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
