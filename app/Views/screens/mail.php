<link rel="stylesheet" href="/css/mail_modern.css">
<h2><?= __('screens.mail.title') ?></h2>

<?php if (!empty($error)): ?>
    <div  class="text-red" style="font-size:large;"><?= $error ?></div>
<?php endif; ?>

<?php
if (!isset($mail_unread)) {
    $mail_unread = 0;
    try {
        if (isset($db) && is_object($db) && method_exists($db, 'fetch')) {
            $mailUnreadRow = $db->fetch(
                "SELECT COUNT(*) as cnt FROM mail_in WHERE to_id = ? AND is_archived = 0 AND is_read = 0",
                [$user['id'] ?? 0]
            );
            $mail_unread = (int) ($mailUnreadRow['cnt'] ?? 0);
        }
    } catch (\Exception $e) {
        error_log("Error counting unread mail (view): " . $e->getMessage());
    }
}
?>
<table>
    <tr>
        <td valign="top">
            <table class="vis" width="100">
                <?php foreach ($links as $f_name => $f_mode): ?>
                    <tr>
                        <td class="<?= $mode === $f_mode ? 'selected' : '' ?>" width="120">
                            <a
                                href="game.php?village=<?= $village['id'] ?>&screen=mail&mode=<?= $f_mode ?>"><?= $f_name ?><?php if ($f_mode === 'in' && (int) ($mail_unread ?? 0) > 0): ?><span class="report-unread"> (<?= (int) $mail_unread ?>)</span><?php endif; ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </td>
        <td valign="top" width="100%">
            <?php
            if (in_array($mode, $allow_mods)) {
                $viewPath = __DIR__ . '/mail_' . $mode . '.php';
                if (file_exists($viewPath)) {
                    include $viewPath;
                } else {
                    echo __('screens.mail.mode_not_implemented') . " " . htmlspecialchars($mode);
                }
            }
            ?>
        </td>
    </tr>
</table>

<script type="text/javascript">
$(document).ready(function() {
    // Make mail cards clickable
    $('.mail-list').on('click', '.mail-card', function(e) {
        // Don't trigger if clicking on links, buttons, checkboxes or their containers
        if ($(e.target).closest('a, input, button, .mail-actions, .mail-checkbox, .mail-from').length) {
            return;
        }
        
        var viewLink = $(this).find('.mail-subject').attr('href');
        if (viewLink) {
            window.location.href = viewLink;
        }
    });
});
</script>