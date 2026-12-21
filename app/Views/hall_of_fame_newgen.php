<?php
/**
 * TEMA NEWGEN — Hall da Fama (hall_of_fame.php)
 * Dados vindos de HallOfFameScreen: $world, $worlds_list, $top_players, $top_tribes, $achievements, $daily_awards
 */
include __DIR__ . '/components/newgen_context.php';

$world = $world ?? '1';
$worlds_list = $worlds_list ?? [];
$top_players = $top_players ?? [];
$top_tribes = $top_tribes ?? [];
$achievements = $achievements ?? [];
$daily_awards = $daily_awards ?? [];

$nw_title = __('screens.hall_of_fame.title', ['world' => $world]);
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-hall-of-fame">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.noblewars_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('newgen.hall.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <form method="get" action="hall_of_fame.php" class="nf-hof-pick">
                <label for="nf-hof-world"><?= htmlspecialchars(__('newgen.hall.select_world')) ?></label>
                <select id="nf-hof-world" name="world" onchange="this.form.submit()">
                    <?php foreach ($worlds_list as $w): ?>
                        <option value="<?= htmlspecialchars($w['id']) ?>" <?= (string)$world === (string)$w['id'] ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?><?= !empty($w['is_closed']) ? ' ' . htmlspecialchars(__('newgen.hall.closed')) : '' ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit"><?= htmlspecialchars(__('newgen.hall.view')) ?></button></noscript>
            </form>

            <div class="nf-hof-grid">
                <div class="nf-hof-card">
                    <h3><?= htmlspecialchars(__('screens.hall_of_fame.top_players')) ?></h3>
                    <?php if (!empty($top_players)): ?>
                        <?php foreach ($top_players as $index => $player): ?>
                            <div class="nf-hof-place">
                                <span class="pos"><?= $index + 1 ?></span>
                                <a href="guest.php?world=<?= htmlspecialchars($world) ?>&screen=info_player&id=<?= (int)$player['id'] ?>"><?= htmlspecialchars($player['username']) ?></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p><?= htmlspecialchars(__('screens.hall_of_fame.no_data')) ?></p>
                    <?php endif; ?>
                </div>

                <div class="nf-hof-card">
                    <h3><?= htmlspecialchars(__('screens.hall_of_fame.top_tribes')) ?></h3>
                    <?php if (!empty($top_tribes)): ?>
                        <?php foreach ($top_tribes as $index => $tribe): ?>
                            <div class="nf-hof-place">
                                <span class="pos"><?= $index + 1 ?></span>
                                <a href="guest.php?world=<?= htmlspecialchars($world) ?>&screen=info_ally&id=<?= (int)$tribe['id'] ?>"><?= htmlspecialchars($tribe['tag']) ?></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p><?= htmlspecialchars(__('screens.hall_of_fame.no_data')) ?></p>
                    <?php endif; ?>
                </div>

                <?php foreach ($achievements as $category => $catData): ?>
                    <div class="nf-hof-card">
                        <h3><?= htmlspecialchars($catData['title']) ?></h3>
                        <?php foreach ($catData['items'] as $ach): ?>
                            <div class="nf-hof-ach">
                                <img src="<?= htmlspecialchars($ach['image']) ?>" alt="">
                                <p><?= htmlspecialchars($ach['label']) ?><br><strong><?= htmlspecialchars($ach['winner']) ?></strong></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <div class="nf-hof-card">
                    <h3><?= htmlspecialchars(__('newgen.hall.daily_awards')) ?></h3>
                    <?php if (!empty($daily_awards)): ?>
                        <?php foreach ($daily_awards as $ach): ?>
                            <div class="nf-hof-ach">
                                <img src="<?= htmlspecialchars($ach['image']) ?>" alt="">
                                <p><?= htmlspecialchars($ach['name']) ?><br><strong><?= htmlspecialchars($ach['winner']) ?></strong></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
