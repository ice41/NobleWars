<?php
/**
 * TEMA MODERN — Info do usuário (user_info.php)
 */
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
$mp_username = (string)($user['nazwa'] ?? '');
$mp_initial = $mp_username !== '' ? strtoupper(mb_substr($mp_username, 0, 1)) : '?';
$mp_gold = (int)($user['premium_p'] ?? 0);
$mp_active = ((string)($user['activated'] ?? '') === '1');
$mp_registeredAt = $registeredAt ?? ($user['created_at'] ?? $user['data_rejestracji'] ?? '-');
$mp_currentIp    = $currentIp ?? ($user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '');
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.user_info.heading')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-user-info">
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
        <div class="m-card">
            <h1><i class="fas fa-id-card"></i> <?= htmlspecialchars(__('newgen.user_info.heading')) ?></h1>

            <div class="m-info-grid">
                <aside class="m-profile">
                    <div class="m-avatar"><?= htmlspecialchars($mp_initial) ?></div>
                    <h2><?= htmlspecialchars($mp_username) ?></h2>
                    <span class="m-badge <?= $mp_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($mp_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                    <div class="m-info-meta">
                        <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                        <span class="v"><?= htmlspecialchars((string)$mp_registeredAt) ?></span>
                    </div>
                    <div class="m-info-actions">
                        <a class="m-btn" href="panel.php"><?= htmlspecialchars(__('newgen.user_info.open_panel')) ?></a>
                        <a class="m-btn gold" href="shop.php"><?= htmlspecialchars(__('newgen.user_info.open_shop')) ?></a>
                    </div>
                </aside>

                <div class="m-info-col">
                    <div class="m-stats-grid">
                        <div class="m-stat gold">
                            <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></span>
                            <strong><?= number_format($mp_gold, 0, ',', '.') ?></strong>
                        </div>
                        <div class="m-stat">
                            <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.total_players'), ':')) ?></span>
                            <strong><?= number_format((int)($totalPlayers ?? 0), 0, ',', '.') ?></strong>
                        </div>
                    </div>

                    <section class="m-card-inner">
                        <h3><?= htmlspecialchars(__('newgen.user_info.details_title')) ?></h3>
                        <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.email')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span></div>
                        <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.activation')) ?></span> <span class="v"><?= htmlspecialchars(__($mp_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span></div>
                    </section>

                    <section class="m-card-inner">
                        <h3><?= htmlspecialchars(__('newgen.user_info.security_title')) ?></h3>
                        <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_reg')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['ip_reg'] ?? '')) ?></span></div>
                        <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_current')) ?></span> <span class="v"><?= htmlspecialchars((string)$mp_currentIp) ?></span></div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
