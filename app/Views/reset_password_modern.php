<?php
/**
 * REDEFINIR SENHA MODERNA - Noblewars
 * Layout de ecrã inteiro com fundo cinematográfico.
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.reset_password.page_title') ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-reset-password">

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
        <div class="reset-card">
            <h2><?= __('public.reset_password.heading') ?></h2>

            <?php if (!empty($message)): ?>
                <div class="success-box"><i class="fas fa-check-circle"></i> <?= $message ?></div>
                <a href="index.php" class="medieval-button"><?= __('public.reset_password.go_to_login') ?></a>
            <?php elseif (!empty($error)): ?>
                <div class="error-box"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
                <a href="password_recovery.php" class="back-link"><?= __('public.reset_password.request_new_link') ?></a>
            <?php elseif ($valid_token): ?>
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> <?= __('public.reset_password.info_text') ?>
                </div>

                <form method="post">
                    <div class="form-group">
                        <label for="password"><i class="fas fa-key"></i> <?= __('public.reset_password.new_password_label') ?></label>
                        <input type="password" id="password" name="password" required minlength="6"
                            placeholder="<?= __('public.reset_password.placeholder_min_6') ?>">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><i class="fas fa-lock"></i> <?= __('public.reset_password.confirm_password_label') ?></label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                            placeholder="<?= __('public.reset_password.placeholder_confirm') ?>">
                    </div>

                    <button class="medieval-button" type="submit"><?= __('public.reset_password.submit_button') ?></button>
                </form>
            <?php else: ?>
                <div class="error-box"><i class="fas fa-times-circle"></i> <?= __('public.reset_password.invalid_link') ?></div>
                <a href="password_recovery.php" class="back-link"><?= __('public.reset_password.request_new_link') ?></a>
            <?php endif; ?>

            <a href="index.php" class="back-link"></i> <?= __('public.reset_password.back_to_login') ?></a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

</body>
</html>
