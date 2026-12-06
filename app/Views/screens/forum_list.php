<?php
/**
 * Forum list view — lista de tópicos (forum_threads).
 * Variáveis do ForumScreen::getListData(): $threads, $page, $total_pages.
 */
$threads = $threads ?? [];
$page = $page ?? 0;
$total_pages = $total_pages ?? 0;
$baseUrl = 'game.php?village=' . $village['id'] . '&screen=forum';
?>

<h2><?= __('screens.forum_screen.title', 'Fórum') ?></h2>

<div class="mt-10 mb-10">
    <a class="btn" href="<?= $baseUrl ?>&mode=new_thread">
        <?= __('screens.forum_screen.new_thread', 'Novo tópico') ?>
    </a>
    <a class="btn" href="<?= $baseUrl ?>&mode=search">
        <?= __('screens.forum_screen.search', 'Pesquisar') ?>
    </a>
</div>

<table class="vis" width="100%">
    <tr>
        <th width="40%"><?= __('screens.forum_screen.topic', 'Tópico') ?></th>
        <th width="20%"><?= __('screens.forum_screen.author', 'Autor') ?></th>
        <th width="15%"><?= __('screens.forum_screen.replies', 'Respostas') ?></th>
        <th width="25%"><?= __('screens.forum_screen.last_post', 'Último post') ?></th>
    </tr>
    <?php if (!empty($threads)): ?>
        <?php foreach ($threads as $thread): ?>
            <tr>
                <td>
                    <?php if (!empty($thread['is_sticky'])): ?><b>📌</b> <?php endif; ?>
                    <a
                        href="<?= $baseUrl ?>&mode=view_thread&id=<?= (int) $thread['id'] ?>"><?= htmlspecialchars($thread['title']) ?></a>
                </td>
                <td><?= htmlspecialchars($thread['author_username'] ?? '') ?></td>
                <td><?= (int) ($thread['post_count'] ?? 0) ?></td>
                <td><?= !empty($thread['last_post']) ? format_date($thread['last_post']) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4"><?= __('screens.forum_screen.no_threads', 'Ainda não existem tópicos.') ?></td>
        </tr>
    <?php endif; ?>
</table>

<?php if ($total_pages > 1): ?>
    <div class="mt-15" style="font-size: 13px;">
        <b><?= __('screens.forum_screen.page', 'Página') ?>:</b>
        <?php for ($i = 0; $i < $total_pages; $i++): ?>
            <?php if ($i === $page): ?>
                <b>[<?= $i + 1 ?>]</b>
            <?php else: ?>
                <a href="<?= $baseUrl ?>&page=<?= $i ?>">[<?= $i + 1 ?>]</a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>
