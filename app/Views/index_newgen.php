<?php
/**
 * TEMA NEWGEN — Noblewars
 * Estilo escuro "fogo & aço": preto profundo, acento laranja/vermelho,
 * navegação em maiúsculas e painel central de registo/login.
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user_info['name'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
$nw_world_meta = function ($world) use ($world_status) {
    $path = function_exists('resolve_world_config_path')
        ? resolve_world_config_path((string)$world)
        : __DIR__ . '/../Config/Worlds/' . basename((string)$world) . '.php';
    $cfg = ($path && is_file($path)) ? include $path : [];
    $speed = (int)($cfg['speed'] ?? 0);
    return [
        'id' => (string)$world,
        'speed' => $speed,
        'closed' => !empty($world_status[(string)$world]) || !empty($cfg['is_closed']),
        'name' => __('newgen.index.world_label', ['world' => $world]) . ($speed > 0 ? ' - ' . $speed . 'x' : ''),
    ];
};
$nw_active_clean = array_map('strval', $active_worlds ?? []);
$nw_user_clean = array_map('strval', $user_worlds ?? []);
$nw_suggested = array_values(array_diff($nw_active_clean, $nw_user_clean));
$nw_suggested = array_values(array_filter($nw_suggested, function ($w) use ($world_status) {
    return empty($world_status[(string)$w]);
}));
$nw_conf = $GLOBALS['conf'] ?? [];
$nw_turnstile_site_key = trim((string)($nw_conf['turnstile_site_key'] ?? ''));
$nw_turnstile_on = !empty($nw_conf['turnstile_enabled']) && $nw_conf['turnstile_enabled'] !== 'false'
    && $nw_turnstile_site_key !== '' && trim((string)($nw_conf['turnstile_secret_key'] ?? '')) !== '';
include __DIR__ . '/components/newgen_context.php';
$nw_login_error = (string)($error ?? '');
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noblewars | <?= htmlspecialchars(__('public.index.title')) ?></title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen_index.css">
    <?php if ($nw_turnstile_on): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><?php endif; ?>
</head>

<body class="nf-page-index">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <?php if (!$can_log): ?>
    <main class="nf-stage nf-stage--worlds">
        <section class="nf-welcome">
            <span class="kicker"><?= htmlspecialchars(__('newgen.index.welcome_back')) ?></span>
            <h1><?= htmlspecialchars($nw_username) ?></h1>
        </section>

        <div class="nf-worlds-wrap">
            <?php $nw_maint = !empty($GLOBALS['conf']['maintenance_active']); ?>
            <?php if ($nw_maint): ?>
                <section class="nf-maint" role="status">
                    <span class="kicker"><?= htmlspecialchars(__('newgen.maintenance.edicto')) ?></span>
                    <h2><?= htmlspecialchars(__('newgen.maintenance.title')) ?></h2>
                    <p><?= htmlspecialchars(__('newgen.maintenance.message')) ?></p>
                    <span class="nf-maint-status"><span class="nf-maint-dot" aria-hidden="true"></span><?= htmlspecialchars(__('newgen.maintenance.status_active')) ?></span>
                    <ul class="nf-maint-list">
                        <li><?= htmlspecialchars(__('newgen.maintenance.item1')) ?></li>
                        <li><?= htmlspecialchars(__('newgen.maintenance.item2')) ?></li>
                        <li><?= htmlspecialchars(__('newgen.maintenance.item3')) ?></li>
                    </ul>
                    <p class="nf-maint-foot"><?= htmlspecialchars(__('newgen.maintenance.footer')) ?></p>
                </section>
            <?php else: ?>
            <?php if (!empty($error)): ?>
                <div class="nf-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="nf-worlds-head">
                <h2><?= htmlspecialchars(__('newgen.index.your_worlds')) ?></h2>
                <span class="count"><?= htmlspecialchars(__('newgen.index.worlds_entered', ['count' => count($user_worlds)])) ?></span>
            </div>

            <?php if (!empty($user_worlds)): ?>
                <div class="nf-world-cards">
                    <?php foreach (array_values($user_worlds) as $i => $world): ?>
                        <?php $meta = $nw_world_meta($world); ?>
                        <article class="nf-world-card">
                            <div class="nf-world-card-art">
                                <?php if ($i === 0): ?>
                                    <span class="nf-world-badge"><span class="dot"></span> <?= htmlspecialchars(__('newgen.index.last_game')) ?></span>
                                <?php endif; ?>
                                <?php if ($meta['speed'] > 0): ?>
                                    <span class="nf-speed-chip"><?= (int)$meta['speed'] ?>x</span>
                                <?php endif; ?>
                            </div>
                            <div class="nf-world-card-body">
                                <h3><?= htmlspecialchars($meta['name']) ?></h3>
                                <?php if (!empty($meta['closed'])): ?>
                                    <span class="nf-card-btn" style="opacity:.55; cursor:not-allowed; pointer-events:none;"><?= htmlspecialchars(__('public.index.closed')) ?></span>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars(get_world_url($world, 'index.php?action=select_world&csrf_token=' . ($_SESSION['csrf_token'] ?? ''))) ?>" class="nf-card-btn"><?= htmlspecialchars(__('newgen.index.enter_world')) ?></a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="nf-worlds-empty"><?= htmlspecialchars(__('newgen.index.no_worlds')) ?></div>
            <?php endif; ?>

            <?php if (!empty($nw_suggested)): ?>
                <p class="nf-suggested-title"><?= htmlspecialchars(__('newgen.index.suggested')) ?></p>
                <div class="nf-world-cards">
                    <?php foreach ($nw_suggested as $world): ?>
                        <?php $meta = $nw_world_meta($world); ?>
                        <article class="nf-world-card suggested">
                            <div class="nf-world-card-body">
                                <span class="new-lbl"><?= htmlspecialchars(__('newgen.index.new_world')) ?></span>
                                <h3><?= htmlspecialchars($meta['name']) ?></h3>
                                <p><?= htmlspecialchars(__('newgen.index.new_world_desc')) ?></p>
                                <a href="<?= htmlspecialchars(get_world_url($world, 'index.php?action=select_world&csrf_token=' . ($_SESSION['csrf_token'] ?? ''))) ?>" class="nf-card-btn gold"><?= htmlspecialchars(__('newgen.index.join_world')) ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
            <?php endif; ?>
        </div>
    </main>
    <?php else: ?>
    <main class="nf-stage">
        <div class="nf-emblem">
            <img src="graphic/index/noblewars.png" alt="Noblewars" fetchpriority="high" loading="eager" decoding="async">
        </div>

        <div class="nf-panel">
            <?php if ($can_log): ?>
                <div class="nf-panel-head">
                    <h1><?= htmlspecialchars(__('newgen.index.register_slogan')) ?></h1>
                    <span class="free"><?= htmlspecialchars(__('newgen.index.free')) ?></span>
                </div>

                <form action="register.php?mode=register&action=create" method="post" id="register_form">
                    <div class="nf-field">
                        <div class="nf-field-row">
                            <label for="reg-name"><?= htmlspecialchars(__('public.register.username')) ?></label>
                        </div>
                        <input id="reg-name" name="name" type="text" class="nf-input nf-input-icon" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="<?= htmlspecialchars(__('newgen.index.name_ph')) ?>" autocomplete="username" data-msg-taken="<?= htmlspecialchars(__('public.register.errors.name_taken_short')) ?>" required>
                    </div>
                    <div class="nf-field">
                        <div class="nf-field-row">
                            <label for="reg-pass"><?= htmlspecialchars(__('public.register.password')) ?></label>
                            <span class="hint"><?= htmlspecialchars(__('newgen.index.password_hint')) ?></span>
                        </div>
                        <input id="reg-pass" name="password" type="password" class="nf-input nf-input-icon nf-lock" placeholder="<?= htmlspecialchars(__('newgen.index.pass_ph')) ?>" autocomplete="new-password" required>
                        <div class="pw-strength" id="regPasswordStrength" data-weak="<?= htmlspecialchars(__('newgen.panel.password_strength_weak')) ?>" data-medium="<?= htmlspecialchars(__('newgen.panel.password_strength_medium')) ?>" data-strong="<?= htmlspecialchars(__('newgen.panel.password_strength_strong')) ?>">
                            <div class="pw-strength-track"><div class="pw-strength-fill"></div></div>
                            <span class="pw-strength-label" id="regPasswordStrengthLabel" aria-live="polite"></span>
                        </div>
                    </div>
                    <div class="nf-field">
                        <div class="nf-field-row">
                            <label for="reg-pass2"><?= htmlspecialchars(__('public.register.confirm_password')) ?></label>
                        </div>
                        <input id="reg-pass2" name="password_confirm" type="password" class="nf-input nf-input-icon nf-lock" placeholder="<?= htmlspecialchars(__('newgen.index.pass2_ph')) ?>" autocomplete="new-password" required>
                    </div>
                    <div class="nf-field">
                        <div class="nf-field-row">
                            <label for="reg-email"><?= htmlspecialchars(__('public.register.email')) ?></label>
                        </div>
                        <input id="reg-email" name="email" type="email" class="nf-input nf-input-icon" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="<?= htmlspecialchars(__('newgen.index.email_ph')) ?>" autocomplete="email" data-msg-taken-email="<?= htmlspecialchars(__('public.register.errors.email_taken')) ?>" required>
                    </div>
                    <label class="nf-terms">
                        <input type="checkbox" name="terms" value="1" required>
                        <span><?= htmlspecialchars(__('public.register.accept_rules')) ?> <a href="rules.php"><?= htmlspecialchars(__('public.register.rules')) ?></a>.</span>
                    </label>
                    <?php if ($nw_turnstile_on): ?>
                        <div style="margin: 0 0 14px;">
                            <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($nw_turnstile_site_key) ?>" data-theme="dark"></div>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="nf-btn-primary" style="width:100%;border:0;cursor:pointer;"><?= htmlspecialchars(__('public.register.register_button')) ?></button>
                </form>

            <?php endif; ?>
        </div>

        <div class="nf-stats">
            <svg class="nf-ic" style="color:var(--nf-orange);margin-right:6px;" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.7 0 3-1.3 3-3s-1.3-3-3-3-3 1.3-3 3 1.3 3 3 3zm-8 0c1.7 0 3-1.3 3-3S9.7 5 8 5 5 6.3 5 8s1.3 3 3 3zm0 2c-2.3 0-7 1.2-7 3.5V19h14v-2.5C15 14.2 10.3 13 8 13zm8 0c-.3 0-.6 0-1 .1 1.2.9 2 2 2 3.4V19h6v-2.5c0-2.3-4.7-3.5-7-3.5z"/></svg>
            <?= __('public.index.registered_accounts', ['count' => $players]) ?>
        </div>

        <?php if (count($news) > 0): ?>
            <section class="nf-news">
                <h2><svg class="nf-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 3H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-2 14H6v-2h12v2zm0-4H6v-2h12v2zm0-4H6V7h12v2z"/></svg><?= htmlspecialchars(__('public.index.news')) ?></h2>
                <div class="nf-news-grid">
                    <?php foreach ($news as $og): ?>
                        <article class="nf-news-card">
                            <span><svg class="nf-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zm12 8v10H5V10h14z"/></svg> <?= htmlspecialchars($og['data']) ?></span>
                            <h3><?= $og['name'] ?></h3>
                            <p><?= $og['text'] ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <?php endif; ?>

    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
    <script src="js/register_check.js" defer></script>
</body>

</html>
