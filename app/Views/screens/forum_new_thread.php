<?php
/**
 * Forum new thread view — screen=forum&mode=new_thread
 * Variáveis do ForumScreen::getNewThreadData(): $error, $success.
 */
$error = $error ?? null;
$success = $success ?? null;
$baseUrl = 'game.php?village=' . $village['id'] . '&screen=forum';
?>

<h2><?= __('screens.forum_screen.new_thread', 'Novo tópico') ?></h2>

<?php if (!empty($error)): ?>
    <div class="error_box p-5" style="margin-bottom:8px; background:#ffe0e0; border:1px solid #c00;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="p-5" style="margin-bottom:8px; background:#e0ffe0; border:1px solid #080;">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<form method="post"
      action="<?= $baseUrl ?>&mode=new_thread&action=create&h=<?= $session['hkey'] ?>">
    <table class="vis" width="100%">
        <tr class="head">
            <th colspan="2"><?= __('screens.forum_screen.create', 'Criar tópico') ?></th>
        </tr>
        <tr class="row_b">
            <td width="150"><b><?= __('screens.forum_screen.title_label', 'Título') ?>:</b></td>
            <td>
                <input type="text" name="title" size="50" maxlength="100" required>
            </td>
        </tr>
        <tr class="row_b">
            <td valign="top"><b><?= __('screens.forum_screen.message', 'Mensagem') ?>:</b></td>
            <td>
                <textarea name="message" rows="10" cols="60" required></textarea>
            </td>
        </tr>
        <tr class="row_b">
            <td colspan="2" align="right">
                <input type="submit" class="btn" value="<?= __('screens.forum_screen.create', 'Criar tópico') ?>">
                <a class="btn btn-cancel" href="<?= $baseUrl ?>">
                    <?= __('screens.forum_screen.back_to_list', 'Voltar à lista') ?>
                </a>
            </td>
        </tr>
    </table>
</form>
