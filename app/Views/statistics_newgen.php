<?php
/**
 * TEMA NEWGEN — Estatísticas (statistics.php)
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user['nazwa'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';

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
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.stats.heading')) ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
</head>

<body class="nf-page-statistics">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <h1><?= htmlspecialchars(__('newgen.stats.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <form method="get" action="statistics.php" class="nf-world-pick">
                <label for="nf-world-select"><?= htmlspecialchars(__('newgen.stats.world')) ?></label>
                <select id="nf-world-select" name="world" onchange="this.form.submit()">
                    <?php foreach ($worlds as $w): ?>
                        <option value="<?= htmlspecialchars($w['id']) ?>" <?= $w['id'] === $selected ? 'selected' : '' ?>><?= htmlspecialchars($w['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit">Ver</button></noscript>
            </form>

            <h2 class="nf-world-title"><?= htmlspecialchars($stats['label']) ?></h2>

            <table class="nf-stats-table">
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
                        <span class="nf-res"><img src="graphic/icons/wood.png" alt=""><?= $fmt($stats['wood']) ?></span>
                        <span class="nf-res"><img src="graphic/icons/stone.png" alt=""><?= $fmt($stats['stone']) ?></span>
                        <span class="nf-res"><img src="graphic/icons/iron.png" alt=""><?= $fmt($stats['iron']) ?></span>
                    </td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.population')) ?></td>
                    <td class="v"><?= $fmt($stats['population']) ?></td>
                </tr>
                <tr>
                    <td class="k"><?= htmlspecialchars(__('newgen.stats.units')) ?></td>
                    <td class="v">
                        <div class="nf-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="nf-unit-cell">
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
                        <div class="nf-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="nf-unit-cell">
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
                        <div class="nf-units-row">
                            <?php foreach ($stats['units'] as $u => $count): ?>
                                <div class="nf-unit-cell">
                                    <img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>">
                                    <span><?= $fmt($count / $villages, 2) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
            </table>
        </section>
    </main>

    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
