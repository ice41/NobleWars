<?php
/**
 * REGISTO MODERNO - Noblewars
 * Layout de ecrã inteiro com fundo cinematográfico.
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.register.page_title') ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-register">

    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
        <div class="nav-links">
            <?php foreach ($links as $link => $value): ?>
                <a href="<?= $link ?>"><?= $value ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block; vertical-align: middle;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="register-card">
            <h2><?= __('public.register.title') ?></h2>

            <?php if (!empty($error)): ?>
                <div class="error-box"><i class="fas fa-exclamation-triangle"></i> <?= $error ?></div>
            <?php endif; ?>

            <?php if ($mode === 'register'): ?>
                <form action="register.php?mode=register&action=create" method="post">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> <?= __('public.register.username') ?></label>
                        <input name="name" type="text" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required autofocus>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> <?= __('public.register.password') ?></label>
                            <input name="password" type="password" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-check-circle"></i> <?= __('public.register.confirm') ?></label>
                            <input name="password_confirm" type="password" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> <?= __('public.register.email') ?></label>
                        <input name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>

                    <div style="margin: 15px 0; font-size: 14px;">
                        <input id="terms" value="1" name="terms" type="checkbox" required style="width: auto; margin-right: 10px;">
                        <label for="terms" style="display: inline; font-family: 'Outfit', sans-serif; font-weight: normal;">
                            <?= __('public.register.accept_rules_part1') ?> <a href="rules.php" style="color: #7d510f; font-weight: bold;"><?= __('public.register.rules_link') ?></a>.
                        </label>
                    </div>

                    <?php if (!empty($turnstileEnabled)): ?>
                        <div class="form-group">
                            <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($turnstileSiteKey) ?>" data-theme="dark"></div>
                        </div>
                        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                    <?php endif; ?>

                    <button class="medieval-button" type="submit"><?= __('public.register.register_button') ?></button>
                </form>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="text-align: center;">
                    <i class="fas fa-check-circle" style="font-size: 48px; color: #2e7d32; margin-bottom: 15px;"></i>
                    <h3 style="margin-bottom: 10px;"><?= __('public.register.success.heading') ?></h3>
                    <p style="margin-bottom: 20px;"><?= __('public.register.success.message') ?></p>
                    
                    <div style="background: #e6d5ac; padding: 15px; border-radius: 8px; border: 1px dashed #5d4037; margin-bottom: 25px;">
                        <strong><?= __('public.register.success.activation_code_label') ?></strong><br>
                        <code style="font-size: 20px; color: #8b2323;"><?= $activation_code ?></code>
                    </div>

                    <a class="medieval-button" href="ativar.php?user=<?= urlencode($new_username) ?>&code=<?= urlencode($activation_code) ?>">
                        <?= __('public.register.success.activate_button') ?>
                    </a>
                </div>
            <?php endif; ?>

            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> <?= __('public.register.already_registered') ?> <?= __('public.register.here') ?></a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

</body>
</html>
