<?php
/**
 * TEMA MODERN — Painel de controle (panel.php)
 * Inclui a tab user_info (antiga user_info.php) como tab predefinida.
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
$mp_world_count = (int)($worldCount ?? 0);

// Dados da antiga user_info.php
$mp_gold   = (int)($user['premium_p'] ?? 0);
$mp_active = ((string)($user['activated'] ?? '') === '1');
$mp_registeredAt = $registeredAt ?? ($user['created_at'] ?? $user['data_rejestracji'] ?? '-');
$mp_currentIp    = $currentIp ?? ($user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '');

// Lê a tab do URL e valida; user_info é a predefinida
$validTabs = ['user_info', 'email', 'password', 'donate'];
$tabFromUrl = isset($_GET['tab']) ? (string)$_GET['tab'] : '';
$mp_activeTab = in_array($tabFromUrl, $validTabs, true) ? $tabFromUrl : 'user_info';
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.panel.title')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-panel">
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
            <h1><i class="fas fa-user-gear"></i> <?= htmlspecialchars(__('newgen.panel.title')) ?></h1>

            <?php if (!empty($error)): ?>
                <div class="m-alert err"><?= htmlspecialchars((string)$error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="m-alert ok"><?= htmlspecialchars((string)$success) ?></div>
            <?php endif; ?>

            <div class="m-panel-layout">
                <aside class="m-tabs">
                    <a href="panel.php?tab=user_info" class="<?= $mp_activeTab === 'user_info' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.user_info')) ?></a>
                    <a href="panel.php?tab=email" class="<?= $mp_activeTab === 'email' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_email')) ?></a>
                    <a href="panel.php?tab=password" class="<?= $mp_activeTab === 'password' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_password')) ?></a>
                    <a href="panel.php?tab=donate" class="<?= $mp_activeTab === 'donate' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_donate')) ?></a>
                </aside>

                <section class="m-panel-body">
                    <?php if ($mp_activeTab === 'user_info'): ?>
                        <div class="m-info-grid">
                            <aside class="m-profile">
                                <div class="m-avatar"><?= htmlspecialchars($mp_initial) ?></div>
                                <h2><?= htmlspecialchars($mp_username) ?></h2>
                                <span class="m-badge <?= $mp_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($mp_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                                <div class="m-info-meta">
                                    <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                                    <span class="v"><?= htmlspecialchars((string)$mp_registeredAt) ?></span>
                                </div>
                            </aside>

                            <div class="m-info-col">
                                <div class="m-card-inner">
                                    <h3><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></h3>
                                    <strong><?= number_format($mp_gold, 0, ',', '.') ?></strong>
                                    <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" width="16" height="16">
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

                    <?php elseif ($mp_activeTab === 'email'): ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.email_heading')) ?></h2>
                        <section class="m-card-inner">
                            <div class="m-info-row">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.current_email')) ?></span>
                                <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span>
                            </div>
                            <form action="panel.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="change_email">
                                <div class="m-form-row">
                                    <div class="m-field">
                                        <label for="new_email"><?= htmlspecialchars(__('newgen.panel.new_email')) ?></label>
                                        <input id="new_email" name="new_email" type="email" class="m-input" required>
                                    </div>
                                    <div class="m-field">
                                        <label for="password"><?= htmlspecialchars(__('newgen.panel.confirm_with_password')) ?></label>
                                        <input id="password" name="password" type="password" class="m-input" required>
                                    </div>
                                </div>
                                <div class="m-form-actions">
                                    <button type="submit" class="m-btn-gold"><?= htmlspecialchars(__('newgen.panel.btn_email')) ?></button>
                                </div>
                            </form>
                        </section>

                    <?php elseif ($mp_activeTab === 'password'): ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.password_heading')) ?></h2>
                        <section class="m-card-inner">
                            <form action="panel.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="change_password">
                                <div class="m-field" style="margin-bottom:16px;">
                                    <label for="current_password"><?= htmlspecialchars(__('newgen.panel.current_password')) ?></label>
                                    <input id="current_password" name="current_password" type="password" class="m-input" required>
                                </div>
                                <div class="m-form-row">
                                    <div class="m-field">
                                        <label for="new_password"><?= htmlspecialchars(__('newgen.panel.new_password')) ?></label>
                                        <input id="new_password" name="new_password" type="password" class="m-input" placeholder="<?= htmlspecialchars(__('newgen.index.password_hint')) ?>" minlength="4" maxlength="32" required>
                                    </div>
                                    <div class="m-field">
                                        <label for="confirm_password"><?= htmlspecialchars(__('newgen.panel.repeat_password')) ?></label>
                                        <input id="confirm_password" name="confirm_password" type="password" class="m-input" minlength="4" maxlength="32" required>
                                    </div>
                                </div>
                                <div class="m-form-actions">
                                    <button type="submit" class="m-btn-gold"><?= htmlspecialchars(__('newgen.panel.btn_password')) ?></button>
                                </div>
                            </form>
                        </section>

                    <?php else: ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.donate_heading')) ?></h2>
                        <section class="m-card-inner">
                            <p class="m-donate-text"><?= htmlspecialchars(__('newgen.panel.donate_text')) ?></p>
                            <div class="m-form-actions">
                                <a href="<?= htmlspecialchars($shopUrl ?? 'shop.php') ?>" class="m-btn-gold"><?= htmlspecialchars(__('newgen.panel.open_shop')) ?></a>
                            </div>
                        </section>
                    <?php endif; ?>
                </section>

                <aside class="m-profile-card">
                    <span class="kicker"><?= htmlspecialchars(__('newgen.panel.warlord')) ?></span>
                    <h3><?= htmlspecialchars($mp_username) ?></h3>
                    <span class="worlds"><?= $mp_world_count ?> <?= htmlspecialchars(__('newgen.panel.worlds_' . ($mp_world_count === 1 ? 'one' : 'other'))) ?></span>
                </aside>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
