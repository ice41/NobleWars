<?php
/**
 * TEMA NEWGEN — Registo (register.php)
 */
$nw_title = __('public.register.page_title');
$nw_extra_head = !empty($turnstileEnabled) ? '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>' : '';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-register">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.register.title')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <?php if ($mode === 'register'): ?>
            <section class="nf-panel">
                <p><?= htmlspecialchars(__('public.register.already_registered')) ?> <a class="inline" href="index.php"><?= htmlspecialchars(__('public.register.here')) ?></a>!</p>
                <?php if ($error): ?><div class="nf-alert err"><?= $error ?></div><?php endif; ?>
                <form action="register.php?mode=register&action=create" method="post" class="nf-form">
                    <label for="reg-name"><?= htmlspecialchars(__('public.register.username')) ?></label>
                    <input id="reg-name" name="name" type="text" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required />
                    <label for="reg-pass"><?= htmlspecialchars(__('public.register.password')) ?></label>
                    <input id="reg-pass" name="password" type="password" required />
                    <label for="reg-pass2"><?= htmlspecialchars(__('public.register.confirm_password')) ?></label>
                    <input id="reg-pass2" name="password_confirm" type="password" required />
                    <label for="reg-email"><?= htmlspecialchars(__('public.register.email')) ?></label>
                    <input id="reg-email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
                    <label class="terms">
                        <input id="terms" value="1" name="terms" type="checkbox" required />
                        <span><?= htmlspecialchars(__('public.register.accept_rules')) ?> <a href="rules.php"><?= htmlspecialchars(__('public.register.rules')) ?></a>.</span>
                    </label>
                    <?php if (!empty($turnstileEnabled)): ?>
                        <div class="nf-turnstile">
                            <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($turnstileSiteKey) ?>" data-theme="dark"></div>
                        </div>
                    <?php endif; ?>
                    <div><button class="nf-btn-gold" type="submit"><?= htmlspecialchars(__('public.register.register_button')) ?></button></div>
                </form>
            </section>
        <?php endif; ?>

        <?php if ($success): ?>
            <section class="nf-panel">
                <h2><?= htmlspecialchars(__('public.register.success.heading')) ?></h2>
                <p><?= htmlspecialchars(__('public.register.success.message')) ?></p>
                <p><strong><?= htmlspecialchars(__('public.register.success.username_label')) ?></strong> <?= htmlspecialchars($new_username) ?></p>
                <p><strong><?= htmlspecialchars(__('public.register.success.activation_code_label')) ?></strong> <span class="nf-code"><?= htmlspecialchars($activation_code) ?></span></p>
                <p style="margin-top:14px;"><a class="nf-btn-gold" href="ativar.php?user=<?= urlencode($new_username) ?>&code=<?= urlencode($activation_code) ?>"><?= htmlspecialchars(__('public.register.success.activate_button')) ?></a></p>
            </section>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
