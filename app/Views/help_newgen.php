<?php
/**
 * TEMA NEWGEN — Ajuda (help.php)
 * Variáveis esperadas: $mode, $fromGame, $allowed_modes
 */
$mode = $mode ?? 'main';
$fromGame = $fromGame ?? false;
$allowed_modes = ['main', 'server_info', 'buildings', 'units', 'bb_codes', 'points', 'flags', 'premium', 'paladin', 'map', 'combat', 'market', 'changelog'];

$nw_title = __('public.help.title');
$nw_extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-help">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.noblewars_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.help.title')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <div class="nf-help-layout">
            <aside class="nf-help-nav">
                <?php
                $helpModes = [
                    'main' => __('public.help.sidebar.main'),
                    'premium' => __('public.help.sidebar.premium'),
                    'flags' => __('public.help.sidebar.flags'),
                    'buildings' => __('public.help.sidebar.buildings'),
                    'units' => __('public.help.sidebar.units'),
                    'paladin' => __('public.help.sidebar.paladin'),
                    'combat' => __('public.help.sidebar.combat'),
                    'market' => __('public.help.sidebar.market'),
                    'map' => __('public.help.sidebar.map'),
                    'bb_codes' => __('public.help.sidebar.bb_codes'),
                    'points' => __('public.help.sidebar.points'),
                    'changelog' => __('public.help.sidebar.changelog'),
                ];
                foreach ($helpModes as $m => $label): ?>
                    <a href="help.php?mode=<?= htmlspecialchars($m) ?>" class="<?= $mode === $m ? 'active' : '' ?>"><?= htmlspecialchars($label) ?></a>
                <?php endforeach; ?>
                <?php if ($fromGame): ?>
                    <a href="<?= htmlspecialchars(get_world_url(get_active_world(), 'game.php')) ?>">← <?= htmlspecialchars(__('public.help.sidebar.back_to_game')) ?></a>
                <?php else: ?>
                    <a href="index.php">← <?= htmlspecialchars(__('public.team.back_to_home')) ?></a>
                <?php endif; ?>
            </aside>

            <section class="nf-help-body">
                <?php
                if (in_array($mode, $allowed_modes, true)) {
                    $file_path = __DIR__ . '/help/' . $mode . '.php';
                    if (is_file($file_path)) {
                        include $file_path;
                    } else {
                        echo '<h3>' . htmlspecialchars(__('public.help.error.title')) . '</h3><p>' . htmlspecialchars(__('public.help.error.not_found')) . '</p>';
                    }
                } else {
                    include __DIR__ . '/help/main.php';
                }
                ?>
            </section>
        </div>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
