<?php
/**
 * TEMA CLÁSSICO — Estatísticas (statistics.php)
 */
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
<html>
<head>
    <title><?= htmlspecialchars(__('newgen.stats.heading')) ?> - Noblewars</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="stylesheet" type="text/css" href="css/index.css" />
    <link rel="stylesheet" type="text/css" href="css/classic_pages.css" />
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
</head>
<body>
    <div id="index_body">
        <div id="main">
            <?php include __DIR__ . '/components/header_classic.php'; ?>

            <div id="content">
                <div class="container-block-full">
                    <div class="container-top-full"></div>
                    <div class="container">
                        <div class="cl-wrap">
                            <h2 class="cl-page-title"><?= htmlspecialchars(__('newgen.stats.heading')) ?></h2>

                            <form method="get" action="statistics.php" class="cl-world-form">
                                <label for="cl-world-select"><?= htmlspecialchars(__('newgen.stats.world')) ?>:</label>
                                <select id="cl-world-select" name="world" class="cl-select" onchange="this.form.submit()">
                                    <?php foreach ($worlds as $w): ?>
                                        <option value="<?= htmlspecialchars($w['id']) ?>" <?= $w['id'] === $selected ? 'selected' : '' ?>><?= htmlspecialchars($w['label']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <noscript><button type="submit" class="cl-btn">Ver</button></noscript>
                            </form>

                            <div class="cl-card">
                                <h3><?= htmlspecialchars($stats['label']) ?></h3>
                                <table class="vis cl-table">
                                    <tr>
                                        <td width="230"><?= htmlspecialchars(__('newgen.stats.players')) ?></td>
                                        <td><?= $fmt($stats['players']) ?> <span class="cl-muted"><?= htmlspecialchars(__('newgen.stats.online', ['count' => $fmt($stats['online'])])) ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.villages')) ?></td>
                                        <td><?= $fmt($stats['villages']) ?> <span class="cl-muted"><?= htmlspecialchars(__('newgen.stats.per_player', ['value' => $fmt($stats['villages'] / $players, 2)])) ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.messages')) ?></td>
                                        <td><?= $fmt($stats['messages']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.points')) ?></td>
                                        <td><?= $fmt($stats['points']) ?> <span class="cl-muted"><?= htmlspecialchars(__('newgen.stats.points_detail', ['per_player' => $fmt($stats['points'] / $players, 0), 'per_village' => $fmt($stats['points'] / $villages, 0)])) ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.resources')) ?></td>
                                        <td>
                                            <span class="cl-unit"><img src="graphic/icons/wood.png" alt=""><?= $fmt($stats['wood']) ?></span>
                                            <span class="cl-unit"><img src="graphic/icons/stone.png" alt=""><?= $fmt($stats['stone']) ?></span>
                                            <span class="cl-unit"><img src="graphic/icons/iron.png" alt=""><?= $fmt($stats['iron']) ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.population')) ?></td>
                                        <td><?= $fmt($stats['population']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.units')) ?></td>
                                        <td>
                                            <div class="cl-units">
                                                <?php foreach ($stats['units'] as $u => $count): ?>
                                                    <span class="cl-unit"><img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>"><?= $fmt($count) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.units_per_player')) ?></td>
                                        <td>
                                            <div class="cl-units">
                                                <?php foreach ($stats['units'] as $u => $count): ?>
                                                    <span class="cl-unit"><img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>"><?= $fmt($count / $players, 2) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><?= htmlspecialchars(__('newgen.stats.units_per_village')) ?></td>
                                        <td>
                                            <div class="cl-units">
                                                <?php foreach ($stats['units'] as $u => $count): ?>
                                                    <span class="cl-unit"><img src="graphic/unit/<?= htmlspecialchars($unitIcons[$u] ?? $u) ?>.png" alt="<?= htmlspecialchars($u) ?>" title="<?= htmlspecialchars($u) ?>"><?= $fmt($count / $villages, 2) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="container-bottom-full"></div>
                </div>
            </div>

            <?php include __DIR__ . '/components/footer_classic.php'; ?>
        </div>
    </div>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
