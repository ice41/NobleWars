<?php
/**
 * TEMA NEWGEN — Navegação comum
 * Variáveis esperadas:
 *   $nw_logged (bool), $nw_username (string), $nw_initial (string), $nw_discord (string)
 *   $links (array) — links do menu sem sessão
 *   $nw_active (string, opcional) — index|rules|team|hof|world_info|help|panel|user_info|shop|vote|stats
 */
if (!isset($nw_logged) && isset($can_log)) {
    // Teste de sessao usado pela index_newgen.php (can_log=true => nao autenticado)
    $nw_logged = !$can_log;
}
$nw_logged = !empty($nw_logged);
$nw_is_admin = !empty($nw_is_admin);
$nw_username = (string)($nw_username ?? '');
if ($nw_username === '' && !empty($user_info['nazwa'])) {
    $nw_username = (string)$user_info['nazwa'];
}
$nw_initial = (string)($nw_initial ?? '?');
if ($nw_initial === '?' && $nw_username !== '') {
    $nw_initial = strtoupper(mb_substr($nw_username, 0, 1));
}
if (!$nw_is_admin && !empty($user_info['admin'])) {
    $nw_is_admin = ((int)$user_info['admin'] === 1);
}
$nw_discord = $nw_discord ?? 'https://discord.gg/CxTTt5F6Gj';
$nw_active = $nw_active ?? '';
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
$nw_cls = function ($key) use ($nw_active) {
    return $nw_active === $key ? ' class="active"' : '';
};
?>
    <nav class="nf-nav">
        <div class="nf-nav-inner">
            <a href="index.php" class="nf-brand">
                <img src="graphic/index/noblewars.png" alt="Noblewars" fetchpriority="high" loading="eager" decoding="async" width="24" height="24">
                <span>NobleWars<small><?= htmlspecialchars(__('newgen.nav.tagline')) ?></small></span>
            </a>

            <div class="nf-links">
                <?php if ($nw_logged): ?>
                    <a href="index.php"<?= $nw_cls('index') ?>><?= htmlspecialchars(__('newgen.nav.worlds')) ?></a>
                    <a href="<?= htmlspecialchars($nw_discord) ?>" target="_blank" rel="noopener">Discord ↗</a>
                    <a href="rules.php"<?= $nw_cls('rules') ?>><?= htmlspecialchars(__('public.rules.title')) ?></a>
                    <a href="team.php"<?= $nw_cls('team') ?>><?= htmlspecialchars(__('public.team.title')) ?></a>
                    <a href="panel.php"<?= $nw_cls('panel') ?>><?= htmlspecialchars(__('newgen.nav.panel')) ?></a>
                <?php else: ?>
                    <?php foreach ($links as $link => $value): ?>
                        <a href="<?= htmlspecialchars($link) ?>"><?= htmlspecialchars($value) ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="nf-nav-right">
                <?php if ($nw_logged): ?>
                    <div class="nf-user">
                        <span class="nf-user-avatar"><?= htmlspecialchars($nw_initial) ?></span>
                        <span class="nf-user-name"><?= htmlspecialchars($nw_username) ?></span>
                        <?php if ($nw_is_admin): ?>
                            <a href="admin.php" class="nf-user-logout"><?= htmlspecialchars(__('public.index.admin_panel')) ?></a>
                        <?php endif; ?>
                        <a href="index.php?action=logout&csrf_token=<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" class="nf-user-logout"><?= htmlspecialchars(__('public.index.enter_as_admin')) ?></a>
                    </div>
                <?php else: ?>
                    <form action="index.php?action=login" method="post" class="nf-top-login" id="login_form_top">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="text" name="user" placeholder="<?= htmlspecialchars(__('public.index.username')) ?>" autocomplete="username" required>
                        <input type="password" name="password" placeholder="<?= htmlspecialchars(__('public.index.password')) ?>" autocomplete="current-password" required>
                        <label class="remember"><input type="checkbox" name="remember"> <?= htmlspecialchars(__('public.index.remember_me')) ?></label>
                        <button type="submit" class="nf-btn-outline"><?= htmlspecialchars(__('public.index.enter')) ?></button>
                        <a href="password_recovery.php" class="nf-top-recover"><?= htmlspecialchars(__('newgen.index.forgot_password')) ?></a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>
