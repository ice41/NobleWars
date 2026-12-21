<?php
/**
 * TEMA NEWGEN — Página de Votações (vote.php)
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user_info['nazwa'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.vote.heading')) ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
</head>

<body class="nf-page-vote">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <h1><?= htmlspecialchars(__('newgen.vote.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <?php if (!empty($flash)): ?>
                <div class="nf-vote-flash <?= !empty($flash['ok']) ? 'ok' : 'err' ?>"><?= htmlspecialchars($flash['msg'] ?? '') ?></div>
            <?php endif; ?>

            <h2><?= htmlspecialchars(__('newgen.vote.poll_title')) ?></h2>
            <p><?= htmlspecialchars(__('newgen.vote.poll_description')) ?></p>
            <p class="nf-vote-meta">
                <?= htmlspecialchars(__('newgen.vote.voters', ['count' => (int)$totalVoters])) ?>
                <?php if ($lastReset > 0): ?>
                    · <?= htmlspecialchars(__('newgen.vote.last_reset', ['date' => date('d/m/Y H:i', (int)$lastReset)])) ?>
                <?php endif; ?>
            </p>

            <?php if (empty($user_info)): ?>
                <div class="nf-vote-login"><?= htmlspecialchars(__('newgen.vote.login_required')) ?> <a class="inline" href="index.php"><?= htmlspecialchars(__('newgen.vote.enter')) ?></a></div>
            <?php endif; ?>

            <?php if (!empty($questions)): ?>
                <?php foreach ($questions as $q): ?>
                    <?php
                    $total = 0;
                    foreach ($q['options'] as $opt) {
                        $total += (int)$opt['votes'];
                    }
                    ?>
                    <div class="nf-q">
                        <h4><?= htmlspecialchars(__('newgen.vote.q.' . $q['key'], $q['label'])) ?></h4>
                        <?php if (!empty($q['description'])): ?><p class="nf-q-desc"><?= htmlspecialchars($q['description']) ?></p><?php endif; ?>

                        <?php foreach ($q['options'] as $opt): ?>
                            <?php
                            $votes = (int)$opt['votes'];
                            $pct = $total > 0 ? round(($votes / $total) * 100, 1) : 0;
                            ?>
                            <?php if (!empty($user_info)): ?>
                                <form method="post" action="vote.php" class="nf-opt-form">
                                    <input type="hidden" name="action" value="vote">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="question_key" value="<?= htmlspecialchars($q['key']) ?>">
                                    <input type="hidden" name="option_id" value="<?= (int)$opt['id'] ?>">
                                    <button type="submit" class="nf-opt-btn<?= !empty($opt['mine']) ? ' mine' : '' ?>" title="<?= htmlspecialchars(__('newgen.vote.option_title')) ?>">
                                        <span class="lbl"><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?><?php if (!empty($opt['mine'])): ?> <em>· <?= htmlspecialchars(__('newgen.vote.my_vote')) ?></em><?php endif; ?></span>
                                        <span class="track"><span class="fill" style="width: <?= $pct ?>%;"></span></span>
                                        <span class="pct"><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="nf-opt">
                                    <span class="lbl"><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?></span>
                                    <span class="track"><span class="fill" style="width: <?= $pct ?>%;"></span></span>
                                    <span class="pct"><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="nf-empty"><?= htmlspecialchars(__('newgen.vote.empty')) ?></div>
            <?php endif; ?>
        </section>
    </main>
    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
