<?php
/**
 * Forum edit thread view — screen=forum&mode=edit_thread&id=…
 * Variáveis do ForumScreen::getEditThreadData(): $thread, $error.
 */
$thread = $thread ?? [];
$error = $error ?? null;
$baseUrl = 'game.php?village=' . $village['id'] . '&screen=forum';
?>

<h2><?= __('screens.forum_screen.edit_thread', 'Editar tópico') ?></h2>

<?php if (!empty($error)): ?>
    <div class="error_box p-5" style="margin-bottom:8px; background:#ffe0e0; border:1px solid #c00;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post"
      action="<?= $baseUrl ?>&mode=edit_thread&id=<?= (int) $thread['id'] ?>&action=update&h=<?= $session['hkey'] ?>">
    <table class="vis" width="100%">
        <tr class="row_b">
            <td width="150"><b><?= __('screens.forum_screen.title_label', 'Título') ?>:</b></td>
            <td>
                <input type="text" name="title" size="50" maxlength="100"
                       value="<?= htmlspecialchars($thread['title'] ?? '') ?>" required>
            </td>
        </tr>
        <tr class="row_b">
            <td colspan="2" align="right">
                <input type="submit" class="btn" value="<?= __('screens.forum_screen.save', 'Guardar') ?>">
                <a class="btn btn-cancel" href="<?= $baseUrl ?>">
                    <?= __('screens.forum_screen.back_to_list', 'Voltar à lista') ?>
                </a>
            </td>
        </tr>
    </table>
</form>
