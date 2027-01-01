<?php
/**
 * TEMA MODERNO MEDIEVAL - Noblewars
 * O layout moderno com o icónico login clássico de pergaminho.
 */
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noblewars | O Despertar dos Reis</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet"></noscript>
<link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-index">

    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png"
                alt="Noblewars Logo" fetchpriority="high" loading="eager" decoding="async"></a>
        <div class="nav-links">
            <?php foreach ($links as $link => $value): ?>
                <a href="<?= $link ?>"><?= $value ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block; vertical-align: middle;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="hero-text">
            <h1><?= __('public.index.heading') ?></h1>
            <p><?= __('public.index.description') ?></p>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <a href="register.php" class="medieval-button"
                    style="width: auto; padding: 0 40px; background: linear-gradient(to bottom, #4a6b35 0%, #3e582a 50%, #2d4017 100%);">
                    <?= __('public.index.register_now') ?>
                </a>
                <div style="line-height: 50px; font-weight: bold; color: var(--medieval-gold);">
                    <i class="fas fa-users"></i> <?= __('public.index.registered_accounts', ['count' => $players]) ?>
                </div>
            </div>
        </div>

    <!-- O LOGIN CLÁSSICO DE PERGAMINHO DENTRO DO LAYOUT MODERNO -->
    <div class="login-block">
        <h2><?= __('public.index.login') ?></h2>

        <?php if ($can_log): ?>
            <form action="index.php?action=login" method="post" id="login_form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <label>
                    <strong><?= __('public.index.username') ?></strong>
                    <input type="text" name="user" class="medieval-input" required
                        style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22%235d4037%22><path d=%22M20.41 3.03l-9.53 9.53 2.83 2.83 9.53-9.53-2.83-2.83zm-12.02 12.02l2.83 2.83-1.42 1.42-2.83-2.83 1.42-1.42zm-5.66 5.66l1.42 1.42-2.83 2.83-1.42-1.42 2.83-2.83z%22/></svg>'); background-repeat: no-repeat; background-position: 96% center; background-size: 18px;">
                </label>
                <label>
                    <strong><?= __('public.index.password') ?></strong>
                    <input type="password" name="password" class="medieval-input" required>
                </label>

                <?php if (!empty($turnstileEnabled)): ?>
                    <div style="margin: 10px 0; display: flex; justify-content: center;">
                        <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($turnstileSiteKey) ?>" data-theme="dark"></div>
                    </div>
                <?php endif; ?>

                <button type="submit" class="medieval-button"><?= __('public.index.enter') ?></button>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="password_recovery.php"
                        style="color: #7d510f; text-decoration: none; font-size: 15px; font-weight: bold;">
                        <?= __('public.index.recover_password') ?>
                    </a>
                </div>
            </form>

            <?php if (!empty($error)): ?>
                <div style="color: #8b0000; text-align: center; margin-top: 15px; font-weight: bold;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="world-selection">
                <p style="text-align: center; margin-bottom: 20px; font-size: 22px; color: #5d4037;">
                    <?= __('public.index.select_world') ?>
                </p>

                <div class="world-scroll">
                    <?php if (!empty($user_worlds)): ?>
                        <?php foreach ($user_worlds as $world): ?>
                            <div class="world-item">
                                <?php if (!empty($world_status[(string)$world])): ?>
                                    <span class="medieval-button" style="opacity:.55; cursor:not-allowed; display:inline-block;">
                                        <?= __('public.index.world') ?>: <?= htmlspecialchars($world) ?> - <?= htmlspecialchars(__('public.index.closed')) ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars(get_world_url($world, 'index.php?action=select_world&csrf_token=' . ($_SESSION['csrf_token'] ?? ''))) ?>"
                                        class="medieval-button">
                                        <?= __('public.index.world') ?>: <?= htmlspecialchars($world) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php
                    $active_worlds_clean = array_map('strval', $active_worlds);
                    $user_worlds_clean = array_map('strval', $user_worlds);
                    $available_worlds = array_diff($active_worlds_clean, $user_worlds_clean);
                    $available_worlds = array_values(array_filter($available_worlds, function ($w) use ($world_status) {
                        return empty($world_status[(string)$w]);
                    }));
                    if (!empty($available_worlds)):
                        ?>
                        <div style="height: 1px; background: rgba(0,0,0,0.1); margin: 20px 0;"></div>
                        <p style="font-size: 14px; color: #5d4037; font-weight: bold; margin-bottom: 10px;">Novos Mundos:</p>
                        <?php foreach ($available_worlds as $world): ?>
                            <div class="world-item">
                                <a href="<?= htmlspecialchars(get_world_url($world, 'index.php?action=select_world&csrf_token=' . ($_SESSION['csrf_token'] ?? ''))) ?>"
                                    class="medieval-button"
                                    style="background: linear-gradient(to bottom, #4a6b35 0%, #3e582a 50%, #2d4017 100%);">
                                    Jogar no: <?= htmlspecialchars($world) ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <a href="index.php?action=logout&csrf_token=<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" class="medieval-button"
                    style="background: #333; font-size: 18px; height: 40px; line-height: 40px;">
                    ← Sair da Conta
                </a>
            </div>
        <?php endif; ?>
    </div>
    </div>

    <?php if (count($news) > 0): ?>
        <section class="news-section">
            <h2 class="news-title"><i class="fas fa-newspaper"></i> <?= __('public.index.news') ?></h2>
            <div class="news-slider">
                <?php foreach ($news as $og): ?>
                    <article class="news-card">
                        <span><i class="fas fa-calendar-day"></i> <?= $og['data'] ?></span>
                        <h3><?= htmlspecialchars($og['name']) ?></h3>
                        <p><?= $og['text'] ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <!-- Tema controlado globalmente pelo administrador -->

    <?php if (!empty($turnstileEnabled)): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><?php endif; ?>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>