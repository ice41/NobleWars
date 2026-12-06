<?php
/**
 * Forum search view — screen=forum&mode=search&q=…
 * Variáveis do ForumScreen::getSearchData(): $query, $results.
 */
$query = $query ?? '';
$results = $results ?? [];
$baseUrl = 'game.php?village=' . $village['id'] . '&screen=forum';
?>

<h2><?= __('screens.forum_screen.search', 'Pesquisar') ?></h2>

<form method="get" action="game.php" class="mb-10">
    <input type="hidden" name="village" value="<?= $village['id'] ?>">
    <input type="hidden" name="screen" value="forum">
    <input type="hidden" name="mode" value="search">
    <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" size="35" maxlength="100">
    <input type="submit" class="btn" value="<?= __('screens.forum_screen.search', 'Pesquisar') ?>">
</form>

<?php if (strlen($query) < 3): ?>
    <p style="font-style:italic;"><?= __('screens.forum_screen.search_hint', 'Introduza pelo menos 3 caracteres.') ?></p>
<?php else: ?>
    <h3><?= __('screens.forum_screen.search_results', 'Resultados da pesquisa') ?>: „<?= htmlspecialchars($query) ?>"</h3>
    <table class="vis" width="100%">
        <tr class="head">
            <th width="40%"><?= __('screens.forum_screen.topic', 'Tópico') ?></th>
            <th width="20%"><?= __('screens.forum_screen.author', 'Autor') ?></th>
            <th width="25%"><?= __('screens.forum_screen.last_post', 'Último post') ?></th>
        </tr>
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $thread): ?>
                <tr class="row_b">
                    <td>
                        <a href="<?= $baseUrl ?>&mode=view_thread&id=<?= (int) $thread['id'] ?>">
                            <?= htmlspecialchars($thread['title']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($thread['author_username'] ?? '') ?></td>
                    <td><?= !empty($thread['last_post']) ? format_date($thread['last_post']) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr class="row_b">
                <td colspan="3"><?= __('screens.forum_screen.no_results', 'Nenhum tópico encontrado.') ?></td>
            </tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

<div class="mt-10" style="font-size:12px;">
    <a href="<?= $baseUrl ?>">&laquo; <?= __('screens.forum_screen.back_to_list', 'Voltar à lista') ?></a>
</div>
