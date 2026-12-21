<?php
/**
 * TEMA MODERN — Ajuda (help.php)
 * Variáveis esperadas: $mode, $fromGame, $allowed_modes
 */
$mode = $mode ?? 'main';
$fromGame = $fromGame ?? false;
$allowed_modes = ['main', 'server_info', 'buildings', 'units', 'bb_codes', 'points', 'flags', 'premium', 'paladin', 'map', 'combat', 'market', 'changelog'];
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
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
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('public.help.title')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-help">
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

    <div class="container container-wide">
        <div class="m-help-layout">
            <aside class="m-help-nav">
                <?php foreach ($helpModes as $m => $label): ?>
                    <a href="help.php?mode=<?= htmlspecialchars($m) ?>" class="<?= $mode === $m ? 'active' : '' ?>"><?= htmlspecialchars($label) ?></a>
                <?php endforeach; ?>
                <?php if ($fromGame): ?>
                    <a href="<?= htmlspecialchars(get_world_url(get_active_world(), 'game.php')) ?>">← <?= htmlspecialchars(__('public.help.sidebar.back_to_game')) ?></a>
                <?php else: ?>
                    <a href="index.php">← <?= htmlspecialchars(__('public.team.back_to_home')) ?></a>
                <?php endif; ?>
            </aside>

            <section class="m-help-body">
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
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
