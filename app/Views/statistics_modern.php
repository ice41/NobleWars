<?php
/**
 * TEMA MODERN — Estatísticas (statistics.php)
 */
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

$fmt = function ($n, $dec = 0) {
    return number_format((float)$n, $dec, ',', '.');
};
$players = max(1, (int)$stats['players']);
$villages = max(1, (int)$stats['villages']);
$unitIcons = [
    'spear' => 'spear', 'sword' => 'sword', 'axe' => 'axe', 'archer' => 'archer',
    'spy' => 'spy', 'light' => 'light', 'marcher' => 'marcher', 'heavy' => 'heavy',
    'ram' => 'ram', 'catapult' => 'catapult', 'knight' => 'knight', 'snob' => 'snob',
];
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.stats.heading')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-statistics">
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
            <h1><i class="fas fa-chart-column"></i> <?= htmlspecialchars(__('newgen.stats.heading')) ?></h1>

            <form method="get" action="statistics.php" class="m-world-pick">
                <label for="m-world-select"><?= htmlspecialchars(__('newgen.stats.world')) ?></label>
                <select id="m-world-select" name="world" onchange="this.form.submit()">
                    <?php foreach ($worlds as $w): ?>
                        <option value="<?= htmlspecialchars($w['id']) ?>" <?= $w['id'] === $selected ? 'selected' : '' ?>><?= htmlspecialchars($w['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="m-btn">Ver</button></noscript>
            </form>

            <h2 class="m-world-title"><?= htmlspecialchars($stats['label']) ?></h2>

            <table class="m-table">
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.players')) ?></td>
                    <td class="v"><?= $fmt($stats['players']) ?> <small><?= htmlspecialchars(__('newgen.stats.online', ['count' => $fmt($stats['online'])])) ?></small></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.villages')) ?></td>
                    <td class="v"><?= $fmt($stats['villages']) ?> <small><?= htmlspecialchars(__('newgen.stats.per_player', ['value' => $fmt($stats['villages'] / $players, 2)])) ?></small></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.messages')) ?></td>
                    <td class="v"><?= $fmt($stats['messages']) ?> <small>(<?= $fmt($stats['messages'] / $players, 1) ?> por jogador)</small></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.points')) ?></td>
                    <td class="v"><?= $fmt($stats['points']) ?> <small>(<?= $fmt($stats['points'] / $players, 0) ?> por jogador, <?= $fmt($stats['points'] / $villages, 0) ?> por aldeia)</small></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.resources')) ?></td>
                    <td class="v">
                        <span class="m-res"><img src="graphic/icons/wood.png" alt=""><?= $fmt($stats['wood']) ?></span>
                        <span class="m-res"><img src="graphic/icons/stone.png" alt=""><?= $fmt($stats['stone']) ?></span>
                        <span class="m-res"><img src="graphic/icons/iron.png" alt=""><?= $fmt($stats['iron']) ?></span>
                    </td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.population')) ?></td>
                    <td class="v"><?= $fmt($stats['population']) ?></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.units')) ?></td>
                    <td class="v">
                        <div class="m-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="m-unit-cell">
                                    <img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>">
                                    <span><?= $fmt($count) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.units_per_player')) ?></td>
                    <td class="v">
                        <div class="m-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="m-unit-cell">
                                    <img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>">
                                    <span><?= $fmt($count / $players, 2) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.units_per_village')) ?></td>
                    <td class="v">
                        <div class="m-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="m-unit-cell">
                                    <img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>">
                                    <span><?= $fmt($count / $villages, 2) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: var(--medieval-gold); text-decoration: none; font-weight: bold;">
                <i class="fas fa-arrow-left"></i> <?= __('public.team.back_to_home') ?>
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
