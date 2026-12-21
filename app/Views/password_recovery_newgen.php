<?php
/**
 * TEMA NEWGEN — Recuperação de Senha (password_recovery.php)
 */
$nw_title = __('public.password_recovery.title');
$nw_extra_head = !empty($turnstileEnabled) ? '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>' : '';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-password-recovery">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.password_recovery.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <?php if (!empty($message)): ?>
                <div class="nf-alert ok"><?= $message ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="nf-alert err"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" class="nf-form">
                <label for="email"><?= htmlspecialchars(__('public.password_recovery.email_label')) ?></label>
                <input type="email" id="email" name="email" required placeholder="<?= htmlspecialchars(__('public.password_recovery.email_placeholder')) ?>">
                <?php if (!empty($turnstileEnabled)): ?>
                    <div class="nf-turnstile">
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($turnstileSiteKey) ?>" data-theme="dark"></div>
                    </div>
                <?php endif; ?>
                <div><button type="submit" class="nf-btn-gold"><?= htmlspecialchars(__('public.password_recovery.submit_button')) ?></button></div>
            </form>

            <p style="margin-top:16px;"><a class="inline" href="index.php"><?= htmlspecialchars(__('public.password_recovery.back_to_login')) ?></a></p>
        </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
