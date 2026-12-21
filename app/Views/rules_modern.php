<?php
/**
 * REGRAS MODERNAS - Noblewars
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.rules.title') ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-rules">
    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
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
        <div class="rules-header">
            <h1><i class="fas fa-scroll"></i> <?= __('public.rules.reign_rules') ?></h1>
            <p><?= __('public.rules.description') ?></p>
        </div>

        <?php if (!empty($rules)): ?>
            <?php foreach ($rules as $rule): ?>
                <div class="rule-section">
                    <div class="rule-header" onclick="toggleRule(this)">
                        <h2><?= htmlspecialchars($rule['section']) ?> - <?= htmlspecialchars($rule['title']) ?></h2>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="rule-content">
                        <p><?= nl2br(htmlspecialchars($rule['content'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="rule-section" style="padding: 40px; text-align: center;">
                <p><?= __('public.rules.no_rules') ?></p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: var(--medieval-gold); text-decoration: none; font-weight: bold;">
                <i class="fas fa-arrow-left"></i> <?= __('public.rules.back_to_home') ?>
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <script>
        function toggleRule(header) {
            const content = header.nextElementSibling;
            header.classList.toggle('active');
            content.classList.toggle('active');
        }
    </script>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
