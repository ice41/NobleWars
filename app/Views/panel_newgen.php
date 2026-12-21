<?php
/**
 * TEMA NEWGEN — Painel de controle (panel.php)
 * Inclui a tab user_info (antiga user_info.php) como tab predefinida.
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user['nazwa'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
$nw_world_count = (int)($worldCount ?? 0);

// Dados da antiga user_info.php
$nw_gold   = (int)($user['premium_p'] ?? 0);
$nw_active = ((string)($user['activated'] ?? '') === '1');
$registeredAt = $user['created_at'] ?? $user['data_rejestracji'] ?? '-';
$currentIp    = $user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

// Lê a tab do URL e valida; user_info é a predefinida
$validTabs = ['user_info', 'email', 'password', 'donate'];
$tabFromUrl = isset($_GET['tab']) ? (string)$_GET['tab'] : '';
$activeTab = in_array($tabFromUrl, $validTabs, true) ? $tabFromUrl : 'user_info';
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.panel.title')) ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
</head>

<body class="nf-page-panel">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.panel.kicker')) ?></span>
            <h1><?= htmlspecialchars(__('newgen.panel.title')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <div class="nf-panel-grid">
            <aside class="nf-tabs">
                <a href="panel.php?tab=user_info" class="<?= $activeTab === 'user_info' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.user_info')) ?></a>
                <a href="panel.php?tab=email" class="<?= $activeTab === 'email' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_email')) ?></a>
                <a href="panel.php?tab=password" class="<?= $activeTab === 'password' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_password')) ?></a>
                <a href="panel.php?tab=donate" class="<?= $activeTab === 'donate' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_donate')) ?></a>
            </aside>

            <section>

                <?php if ($activeTab === 'user_info'): ?>
                    <div class="nf-info-grid">
                        <aside class="nf-info-profile">
                            <div class="nf-info-avatar"><?= htmlspecialchars($nw_initial) ?></div>
                            <h2><?= htmlspecialchars($nw_username) ?></h2>
                            <span class="nf-info-badge <?= $nw_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($nw_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                            <div class="nf-info-meta">
                                <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                                <span class="v"><?= htmlspecialchars((string)($registeredAt ?? '-')) ?></span>
                            </div>
                            <!-- <div class="nf-info-actions">
                                <a class="nf-btn" href="panel.php"><?= htmlspecialchars(__('newgen.user_info.open_panel')) ?></a>
                                <a class="nf-btn gold" href="shop.php"><?= htmlspecialchars(__('newgen.user_info.open_shop')) ?></a>
                            </div> -->
                        </aside>

                        <div class="nf-info-col">
                            <div class="nf-panel nf-info-section">
                                <div >
                                    <h3><span class="v"><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></h3> 
                                    <strong><?= number_format($nw_gold, 0, ',', '.') ?></strong> <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" fetchpriority="high" loading="eager" decoding="async" width="16" height="16"> </span>
                                </div>
                                <!-- <div class="nf-stat">
                                    <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.total_players'), ':')) ?></span>
                                    <strong><?= number_format((int)($totalPlayers ?? 0), 0, ',', '.') ?></strong>
                                </div> -->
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

                <?php elseif ($activeTab === 'email'): ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.email_heading')) ?></h2>
                    <section class="nf-panel">    
                        <div class="class="nf-panel">
                            <span class="lbl"><?= htmlspecialchars(__('newgen.panel.current_email')) ?></span>
                            <span class="val"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span>
                        </div>
                        <form action="panel.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="change_email">
                            <div class="nf-form-row">
                                <div class="nf-field">
                                    <label for="new_email"><?= htmlspecialchars(__('newgen.panel.new_email')) ?></label>
                                    <input id="new_email" name="new_email" type="email" class="nf-input" required>
                                </div>
                                <div class="nf-field">
                                    <label for="password"><?= htmlspecialchars(__('newgen.panel.confirm_with_password')) ?></label>
                                    <input id="password" name="password" type="password" class="nf-input" required>
                                </div>
                            </div>
                            <div class="nf-form-actions">
                                <button type="submit" class="nf-btn-primary"><?= htmlspecialchars(__('newgen.panel.btn_email')) ?></button>
                            </div>
                        </form>
                    </section>

                <?php elseif ($activeTab === 'password'): ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.password_heading')) ?></h2>
                    <section class="nf-panel">
                        <form action="panel.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="change_password">
                            <div class="nf-field" style="margin-bottom:16px;">
                                <label for="current_password"><?= htmlspecialchars(__('newgen.panel.current_password')) ?></label>
                                <input id="current_password" name="current_password" type="password" class="nf-input" required>
                            </div>
                            <div class="nf-form-row">
                                <div class="nf-field">
                                    <label for="new_password"><?= htmlspecialchars(__('newgen.panel.new_password')) ?></label>
                                    <input id="new_password" name="new_password" type="password" class="nf-input" placeholder="<?= htmlspecialchars(__('newgen.index.password_hint')) ?>" minlength="4" maxlength="32" required>
                                </div>
                                <div class="nf-field">
                                    <label for="confirm_password"><?= htmlspecialchars(__('newgen.panel.repeat_password')) ?></label>
                                    <input id="confirm_password" name="confirm_password" type="password" class="nf-input" minlength="4" maxlength="32" required>
                                </div>
                            </div>
                            <div class="nf-form-actions">
                                <button type="submit" class="nf-btn-primary"><?= htmlspecialchars(__('newgen.panel.btn_password')) ?></button>
                            </div>
                        </form>
                    </section>

                <?php else: ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.donate_heading')) ?></h2>
                    <section class="nf-panel">
                        <p class="nf-donate-text"><?= htmlspecialchars(__('newgen.panel.donate_text')) ?></p>
                        <div class="nf-form-actions">
                            <a href="<?= htmlspecialchars($shopUrl ?? 'index.php') ?>" class="nf-btn-primary gold"><?= htmlspecialchars(__('newgen.panel.open_shop')) ?></a>
                        </div>
                    </section>
                <?php endif; ?>
            </section>

            <aside class="nf-profile-card">
                <span class="kicker"><?= htmlspecialchars(__('newgen.panel.warlord')) ?></span>
                <h3><?= htmlspecialchars($nw_username) ?></h3>
                <span class="worlds"><?= $nw_world_count ?> <?= htmlspecialchars(__('newgen.panel.worlds_' . ($nw_world_count === 1 ? 'one' : 'other'))) ?></span>
            </aside>
        </div>
    </main>

    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>