<?php
/**
 * TEMA NEWGEN — Info do usuário (user_info.php)
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user['nazwa'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
$nw_gold = (int)($user['premium_p'] ?? 0);
$nw_active = ((string)($user['activated'] ?? '') === '1');
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.user_info.heading')) ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
</head>

<body class="nf-page-user-info">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.panel.kicker')) ?></span>
            <h1><?= htmlspecialchars(__('newgen.user_info.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <div class="nf-info-grid">
            <aside class="nf-info-profile">
                <div class="nf-info-avatar"><?= htmlspecialchars($nw_initial) ?></div>
                <h2><?= htmlspecialchars($nw_username) ?></h2>
                <span class="nf-info-badge <?= $nw_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($nw_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                <div class="nf-info-meta">
                    <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                    <span class="v"><?= htmlspecialchars((string)($registeredAt ?? '-')) ?></span>
                </div>
                <div class="nf-info-actions">
                    <a class="nf-btn" href="panel.php"><?= htmlspecialchars(__('newgen.user_info.open_panel')) ?></a>
                    <a class="nf-btn gold" href="shop.php"><?= htmlspecialchars(__('newgen.user_info.open_shop')) ?></a>
                </div>
            </aside>

            <div class="nf-info-col">
                <div class="nf-info-stats">
                    <div class="nf-stat gold">
                        <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></span>
                        <strong><?= number_format($nw_gold, 0, ',', '.') ?></strong>
                    </div>
                    <div class="nf-stat">
                        <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.total_players'), ':')) ?></span>
                        <strong><?= number_format((int)($totalPlayers ?? 0), 0, ',', '.') ?></strong>
                    </div>
                </div>

                <section class="nf-panel nf-info-section">
                    <h3><?= htmlspecialchars(__('newgen.user_info.details_title')) ?></h3>
                    <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.email')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span></div>
                    <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.activation')) ?></span> <span class="v"><?= htmlspecialchars(__($nw_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span></div>
                </section>

                <section class="nf-panel nf-info-section">
                    <h3><?= htmlspecialchars(__('newgen.user_info.security_title')) ?></h3>
                    <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_reg')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['ip_reg'] ?? '')) ?></span></div>
                    <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_current')) ?></span> <span class="v"><?= htmlspecialchars((string)($currentIp ?? '')) ?></span></div>
                </section>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
