<?php
/**
 * ATIVAÇÃO DE CONTA MODERNA - Noblewars
 * Layout de ecrã inteiro com fundo cinematográfico.
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.activation.page_title') ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-ativar">

    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
        <div class="nav-links">
            <a href="index.php"><?= __('public.index.title') ?></a>
            <a href="rules.php"><?= __('public.rules.title') ?></a>
            <a href="team.php"><?= __('public.team.title') ?></a>
            <a href="hall_of_fame.php"><?= __('public.hall_of_fame.title') ?></a>
            <a href="help.php"><?= __('public.help.title') ?></a>
            <div style="margin-left: 20px; display: inline-block; vertical-align: middle;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="activation-card">
            <?php if (!$activated): ?>
                <h2><?= __('public.activation.title') ?></h2>
                
                <p class="instructions"><?= __('public.activation.instructions') ?></p>

                <?php if (!empty($error)): ?>
                    <div class="error-box"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="ativar.php" method="post">
                    <input type="hidden" name="action" value="activate">

                    <div class="form-group">
                        <label for="user"><?= __('public.activation.username') ?></label>
                        <div class="input-container">
                            <i class="fas fa-user"></i>
                            <input type="text" id="user" name="user" required value="<?= htmlspecialchars($_REQUEST['user'] ?? '') ?>" autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="code"><?= __('public.activation.activation_code') ?></label>
                        <div class="input-container">
                            <i class="fas fa-key"></i>
                            <input type="text" id="code" name="code" required value="<?= htmlspecialchars($_REQUEST['code'] ?? '') ?>">
                        </div>
                    </div>

                    <button class="medieval-button" type="submit"><?= __('public.activation.activate_button') ?></button>
                </form>

                <div class="activation-resend" style="margin-top: 26px; padding-top: 20px; border-top: 1px solid rgba(194, 178, 128, 0.25);">
                    <h3 style="margin: 0 0 8px; color: var(--medieval-gold); font-size: 18px;"><?= htmlspecialchars(__('public.activation.resend_title')) ?></h3>
                    <p class="instructions" style="margin-bottom: 14px;"><?= htmlspecialchars(__('public.activation.resend_hint')) ?></p>
                    <?php if (!empty($resendSuccess)): ?>
                        <div class="success-box"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($resendSuccess) ?></div>
                    <?php endif; ?>
                    <form action="ativar.php" method="post">
                        <input type="hidden" name="action" value="resend_activation">
                        <div class="form-group">
                            <label for="resend_email"><?= htmlspecialchars(__('public.activation.resend_label')) ?></label>
                            <div class="input-container">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="resend_email" name="email" required placeholder="<?= htmlspecialchars(__('public.activation.resend_placeholder')) ?>" value="<?= htmlspecialchars((string)($_POST['email'] ?? '')) ?>">
                            </div>
                        </div>
                        <button class="medieval-button" type="submit"><?= htmlspecialchars(__('public.activation.resend_btn')) ?></button>
                    </form>
                </div>
            <?php else: ?>
                <h2 style="color: #2e7d32; border-bottom-color: #2e7d32;"><?= __('public.activation.heading') ?></h2>

                <div class="success-box">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success ?: $error) ?>
                </div>

                <a href="index.php" class="medieval-button"><?= __('public.activation.login_now') ?></a>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

</body>
</html>
