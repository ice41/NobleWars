<?php
/**
 * RECUPERAÇÃO DE SENHA MODERNA - Noblewars
 * Layout de ecrã inteiro com fundo cinematográfico.
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.password_recovery.page_title') ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-password-recovery">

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
        <div class="recovery-card">
            <h2><?= __('public.password_recovery.heading') ?></h2>

            <?php if (!empty($message)): ?>
                <div class="success-box"><i class="fas fa-check-circle"></i> <?= $message ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="error-box"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> <?= __('public.password_recovery.email_label') ?></label>
                    <input type="email" id="email" name="email" required placeholder="<?= __('public.password_recovery.email_placeholder') ?>" autofocus>
                </div>

                <?php if (!empty($turnstileEnabled)): ?>
                    <div style="margin-bottom:10px; display:flex; justify-content:center;">
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($turnstileSiteKey) ?>" data-theme="dark"></div>
                    </div>
                    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                <?php endif; ?>

                <button class="medieval-button" type="submit"><?= __('public.password_recovery.submit_button') ?></button>
            </form>

            <a href="index.php" class="back-link"> <?= __('public.password_recovery.back_to_login') ?></a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

</body>
</html>
