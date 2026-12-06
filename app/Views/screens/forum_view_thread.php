<?php
/**
 * Forum view thread view — screen=forum&mode=view_thread&id=…
 * Variáveis do ForumScreen::getViewThreadData(): $thread, $posts, $page, $total_pages.
 */
$thread = $thread ?? [];
$posts = $posts ?? [];
$page = $page ?? 0;
$total_pages = $total_pages ?? 0;
$baseUrl = 'game.php?village=' . $village['id'] . '&screen=forum';
$threadUrl = $baseUrl . '&mode=view_thread&id=' . (int) $thread['id'];
?>

<h2><?= htmlspecialchars($thread['title'] ?? '') ?></h2>

<div class="mt-5 mb-10" style="font-size:12px;">
    <a href="<?= $baseUrl ?>">&laquo; <?= __('screens.forum_screen.back_to_list', 'Voltar à lista') ?></a>
</div>

<table class="vis" width="100%">
    <tr class="head">
        <th width="20%"><?= __('screens.forum_screen.author', 'Autor') ?></th>
        <th><?= __('screens.forum_screen.message', 'Mensagem') ?></th>
        <th width="20%"><?= __('screens.forum_screen.last_post', 'Último post') ?></th>
    </tr>
    <?php if (!empty($thread)): ?>
        <tr class="row_b">
            <td><?= htmlspecialchars($thread['author_username'] ?? '') ?></td>
            <td><?= nl2br(htmlspecialchars($posts[0]['message'] ?? '')) ?></td>
            <td><?= !empty($thread['created_at']) ? format_date($thread['created_at']) : '-' ?></td>
        </tr>
    <?php endif; ?>
    <?php $first = !empty($thread) ? array_shift($posts) : null; ?>
    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <tr class="row_b">
                <td><?= htmlspecialchars($post['author_username'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($post['message'] ?? '')) ?></td>
                <td><?= !empty($post['created_at']) ? format_date($post['created_at']) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
    <?php elseif (empty($thread)): ?>
        <tr class="row_b">
            <td colspan="3"><?= __('screens.forum_screen.no_threads', 'Ainda não existem tópicos.') ?></td>
        </tr>
    <?php endif; ?>
</table>

<?php if (!empty($thread) && empty($first) && empty($posts)): ?>
    <p style="font-style:italic; margin-top:10px;">
        <?= __('screens.forum_screen.no_posts', 'Ainda não há respostas.') ?>
    </p>
<?php endif; ?>

<?php if ($total_pages > 1): ?>
    <div class="mt-10" style="font-size:13px;">
        <b><?= __('screens.forum_screen.page', 'Página') ?>:</b>
        <?php for ($i = 0; $i < $total_pages; $i++): ?>
            <?php if ($i === $page): ?>
                <b>[<?= $i + 1 ?>]</b>
            <?php else: ?>
                <a href="<?= $threadUrl ?>&page=<?= $i ?>">[<?= $i + 1 ?>]</a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php if (!empty($thread)): ?>
    <form method="post" action="<?= $threadUrl ?>&action=reply&h=<?= $session['hkey'] ?>">
        <table class="vis" width="100%" style="margin-top:15px;">
            <tr class="head">
                <th colspan="2"><?= __('screens.forum_screen.reply', 'Responder') ?></th>
            </tr>
            <tr class="row_b">
                <td valign="top" width="150"><b><?= __('screens.forum_screen.message', 'Mensagem') ?>:</b></td>
                <td>
                    <textarea name="message" rows="6" cols="60" required></textarea>
                </td>
            </tr>
            <tr class="row_b">
                <td colspan="2" align="right">
                    <input type="submit" class="btn" value="<?= __('screens.forum_screen.reply', 'Responder') ?>">
                </td>
            </tr>
        </table>
    </form>
<?php endif; ?>
