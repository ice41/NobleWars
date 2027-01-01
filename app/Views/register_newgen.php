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
        <div class="nf-page-head-inner">
            <!-- <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span> -->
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
                    <input id="reg-name" name="name" type="text" class="<?= !empty($nameTaken) ? 'is-taken' : '' ?>" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" data-msg-taken="<?= htmlspecialchars(__('public.register.errors.name_taken_short')) ?>" data-taken="<?= !empty($nameTaken) ? '1' : '0' ?>" aria-invalid="<?= !empty($nameTaken) ? 'true' : 'false' ?>" required />
                    <?php if (!empty($nameTaken)): ?><span id="reg-name-error" class="nf-field-error" role="alert"><?= htmlspecialchars(__('public.register.errors.name_taken_short')) ?></span><?php endif; ?>
                    <label for="reg-pass"><?= htmlspecialchars(__('public.register.password')) ?></label>
                    <input id="reg-pass" name="password" type="password" required />
                    <div class="pw-strength" id="regPasswordStrength" data-weak="<?= htmlspecialchars(__('newgen.panel.password_strength_weak')) ?>" data-medium="<?= htmlspecialchars(__('newgen.panel.password_strength_medium')) ?>" data-strong="<?= htmlspecialchars(__('newgen.panel.password_strength_strong')) ?>">
                        <div class="pw-strength-track"><div class="pw-strength-fill"></div></div>
                        <span class="pw-strength-label" id="regPasswordStrengthLabel" aria-live="polite"></span>
                    </div>
                    <label for="reg-pass2"><?= htmlspecialchars(__('public.register.confirm_password')) ?></label>
                    <input id="reg-pass2" name="password_confirm" type="password" required />
                    <label for="reg-email"><?= htmlspecialchars(__('public.register.email')) ?></label>
                    <input id="reg-email" name="email" type="email" class="<?= !empty($emailTaken) ? 'is-taken' : '' ?>" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" data-msg-taken-email="<?= htmlspecialchars(__('public.register.errors.email_taken')) ?>" data-taken-email="<?= !empty($emailTaken) ? '1' : '0' ?>" aria-invalid="<?= !empty($emailTaken) ? 'true' : 'false' ?>" required />
                    <?php if (!empty($emailTaken)): ?><span id="reg-email-error" class="nf-field-error" role="alert"><?= htmlspecialchars(__('public.register.errors.email_taken')) ?></span><?php endif; ?>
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
                <?php if (!empty($activationEmailSent)): ?>
                    <p><?= htmlspecialchars(__('public.register.success.email_sent')) ?></p>
                <?php else: ?>
                    <p><a class="inline" href="ativar.php"><?= htmlspecialchars(__('public.register.success.activation_required')) ?></a></p>
                <?php endif; ?>
                <p style="margin-top:14px;"><a class="nf-btn-gold" href="index.php"><?= htmlspecialchars(__('public.activation.login_now')) ?></a></p>
            </section>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
<script src="js/register_check.js" defer></script>
</body>
</html>
