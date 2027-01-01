<?php
/**
 * TEMA NEWGEN — Ativação de Conta (ativar.php)
 */
$nw_title = __('public.activation.page_title');
$nw_extra_head = '';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-register">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.activation.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <?php if (!$activated): ?>
            <section class="nf-panel">
                <h2><?= htmlspecialchars(__('public.activation.title')) ?></h2>
                <p><?= htmlspecialchars(__('public.activation.instructions')) ?></p>
                <?php if (!empty($error)): ?>
                    <div class="nf-alert err"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="ativar.php" method="post" class="nf-form">
                    <input type="hidden" name="action" value="activate">
                    <label for="ativar-user"><?= htmlspecialchars(__('public.activation.username')) ?></label>
                    <input id="ativar-user" name="user" type="text" required value="<?= htmlspecialchars($_REQUEST['user'] ?? '') ?>" autofocus />
                    <label for="ativar-code"><?= htmlspecialchars(__('public.activation.activation_code')) ?></label>
                    <input id="ativar-code" name="code" type="text" required value="<?= htmlspecialchars($_REQUEST['code'] ?? '') ?>" />
                    <div><button class="nf-btn-gold" type="submit"><?= htmlspecialchars(__('public.activation.activate_button')) ?></button></div>
                </form>

                <div style="margin-top:26px; padding-top:20px; border-top:1px solid var(--nf-line);">
                    <h2><?= htmlspecialchars(__('public.activation.resend_title')) ?></h2>
                    <p><?= htmlspecialchars(__('public.activation.resend_hint')) ?></p>
                    <?php if (!empty($resendSuccess)): ?>
                        <div class="nf-alert ok"><?= htmlspecialchars($resendSuccess) ?></div>
                    <?php endif; ?>
                    <form action="ativar.php" method="post" class="nf-form">
                        <input type="hidden" name="action" value="resend_activation">
                        <label for="ativar-email"><?= htmlspecialchars(__('public.activation.resend_label')) ?></label>
                        <input id="ativar-email" name="email" type="email" required placeholder="<?= htmlspecialchars(__('public.activation.resend_placeholder')) ?>" value="<?= htmlspecialchars((string)($_POST['email'] ?? '')) ?>" />
                        <div><button class="nf-btn-gold" type="submit"><?= htmlspecialchars(__('public.activation.resend_btn')) ?></button></div>
                    </form>
                </div>
            </section>
        <?php else: ?>
            <section class="nf-panel">
                <h2><?= htmlspecialchars(__('public.activation.heading')) ?></h2>
                <div class="nf-alert <?= !empty($success) ? 'ok' : 'err' ?>"><?= htmlspecialchars($success ?: $error) ?></div>
                <p style="margin-top:14px;"><a class="nf-btn-gold" href="index.php"><?= htmlspecialchars(__('public.activation.login_now')) ?></a></p>
            </section>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
