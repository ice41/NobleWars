<?php
// Fallback robusto: a aldeia actual pode não estar sempre presente nos dados da view
$settingsVillageId = $village['id'] ?? ($_GET['village'] ?? 1);
?>
<style>
    /* Texto escuro em todas as paginas de Definicoes (fora das tabelas):
       o tema deixava o texto quase invisivel */
    .settings-page,
    .settings-page h2,
    .settings-page h3,
    .settings-page h4,
    .settings-page p,
    .settings-page li,
    .settings-page ul,
    .settings-page ol,
    .settings-page label,
    .settings-page legend,
    .settings-page small,
    .settings-page b,
    .settings-page strong,
    .settings-page span:not([class]) {
        color: #2b1d0e !important;
    }
    .settings-page a:not([class]) { color: #7a3b00 !important; }
    .settings-page .error { color: #b00020 !important; }
    .settings-page .success { color: #1b5e20 !important; }
    .settings-page .grey,
    .settings-page .gray { color: #555555 !important; }
</style>
<div class="settings-page">

<?php if (!empty($error)): ?>
    <span class="error"><?= $error ?></span>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <span class="success"><?= $success ?></span>
<?php endif; ?>

<h2><?= __('screens.settings.title') ?></h2>

<!-- Tab Navigation (Horizontal) -->
<table class="vis submenu-vis" width="100%">
    <tr>
        <?php foreach ($links as $link_name => $link_mode): ?>
            <?php
            $is_active = ($link_mode === $mode);
            $bg_color = $is_active ? '#e5c389' : '#f4e4bc';
            ?>
            <td align="center" class="nowrap" style="background-color: <?= $bg_color ?>; padding: 4px 10px; border: 1px solid #7d510f;">
                <a href="game.php?village=<?= $settingsVillageId ?>&screen=settings&mode=<?= $link_mode ?>"
                   style="text-decoration: none; font-weight: bold; color: #5d2f09;">
                    <?= $link_name ?>
                </a>
            </td>
        <?php endforeach; ?>
    </tr>
</table>
<br>

<!-- Settings View Content -->
<?php
// Use 'game_options' view for empty mode
$viewMode = empty($mode) ? 'game_options' : $mode;
$viewPath = __DIR__ . '/settings_' . $viewMode . '.php';
if (file_exists($viewPath)) {
    include $viewPath;
} else {
    echo "Modo não implementado: " . htmlspecialchars($mode);
}
?>

</div>
