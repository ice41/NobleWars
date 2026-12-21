<?php
/**
 * PRIVACIDADE MODERNA - Noblewars
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('privacy.title') ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-privacy">
    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo"></a>
        <div class="nav-links">
            <?php foreach ($links as $link => $value): ?>
                <a href="<?= $link ?>"><?= $value ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="privacy-header">
            <h1><i class="fas fa-shield-alt"></i> <?= __('privacy.title') ?></h1>
            <p><?= __('privacy.last_updated') ?> <?= date('Y-m-d') ?></p>
        </div>

        <?php foreach (['intro', 'controller', 'collect', 'legal_basis', 'use', 'share', 'international', 'storage', 'retention', 'cookies', 'cookie_table', 'rights', 'exercise_rights', 'automated', 'minors', 'third_parties', 'account_deletion', 'breach', 'security', 'changes', 'contact'] as $section): ?>
            <div class="privacy-card">
                <h2><?= __('privacy.sections.' . $section . '.title') ?></h2>
                <?= __('privacy.sections.' . $section . '.content') ?>
            </div>
        <?php endforeach; ?>

        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> <?= __('privacy.back_home') ?></a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>

    <script>
        (function() {
            var u = 'geral';
            var d = 'ice41.pt';
            document.querySelectorAll('.email-placeholder').forEach(function(el) {
                var a = document.createElement('a');
                a.href = 'mailto:' + u + '@' + d;
                a.textContent = u + '@' + d;
                a.style.color = '#c2b280';
                a.style.fontWeight = 'bold';
                el.innerHTML = '';
                el.appendChild(a);
            });
        })();
    </script>
</body>
</html>
