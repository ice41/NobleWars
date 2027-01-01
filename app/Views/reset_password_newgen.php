<?php
/**
 * TEMA NEWGEN — Redefinir Senha (reset_password.php)
 */
$nw_title = __('public.reset_password.page_title');
$nw_extra_head = '';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-password-recovery">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.reset_password.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <?php if (!empty($message)): ?>
                <div class="nf-alert ok"><?= htmlspecialchars($message) ?></div>
                <p style="margin-top:14px;"><a class="nf-btn-gold" href="index.php"><?= htmlspecialchars(__('public.reset_password.go_to_login')) ?></a></p>
            <?php elseif (!empty($error)): ?>
                <div class="nf-alert err"><?= htmlspecialchars($error) ?></div>
                <p style="margin-top:14px;"><a class="inline" href="password_recovery.php"><?= htmlspecialchars(__('public.reset_password.request_new_link')) ?></a></p>
            <?php elseif ($valid_token): ?>
                <p><?= htmlspecialchars(__('public.reset_password.info_text')) ?></p>
                <form method="post" class="nf-form">
                    <label for="reset-password"><?= htmlspecialchars(__('public.reset_password.new_password_label')) ?></label>
                    <input type="password" id="reset-password" name="password" required minlength="6" placeholder="<?= htmlspecialchars(__('public.reset_password.placeholder_min_6')) ?>" />
                    <label for="reset-confirm"><?= htmlspecialchars(__('public.reset_password.confirm_password_label')) ?></label>
                    <input type="password" id="reset-confirm" name="confirm_password" required minlength="6" placeholder="<?= htmlspecialchars(__('public.reset_password.placeholder_confirm')) ?>" />
                    <div><button class="nf-btn-gold" type="submit"><?= htmlspecialchars(__('public.reset_password.submit_button')) ?></button></div>
                </form>
            <?php else: ?>
                <div class="nf-alert err"><?= htmlspecialchars(__('public.reset_password.invalid_link')) ?></div>
                <p style="margin-top:14px;"><a class="inline" href="password_recovery.php"><?= htmlspecialchars(__('public.reset_password.request_new_link')) ?></a></p>
            <?php endif; ?>

            <p style="margin-top:16px;"><a class="inline" href="index.php"><?= htmlspecialchars(__('public.reset_password.back_to_login')) ?></a></p>
        </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
