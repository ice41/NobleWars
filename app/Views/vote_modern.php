<?php
/**
 * TEMA MODERN — Página de Votações (vote.php)
 */
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.vote.heading')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-vote">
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
            <h1><i class="fas fa-check-to-slot"></i> <?= htmlspecialchars(__('newgen.vote.heading')) ?></h1>

            <?php if (!empty($flash)): ?>
                <div class="m-alert <?= !empty($flash['ok']) ? 'ok' : 'err' ?>"><?= htmlspecialchars($flash['msg'] ?? '') ?></div>
            <?php endif; ?>

            <h2><?= htmlspecialchars(__('newgen.vote.poll_title')) ?></h2>
            <p><?= htmlspecialchars(__('newgen.vote.poll_description')) ?></p>
            <p class="m-vote-meta">
                <?= htmlspecialchars(__('newgen.vote.voters', ['count' => (int)$totalVoters])) ?>
                <?php if ($lastReset > 0): ?>
                    · <?= htmlspecialchars(__('newgen.vote.last_reset', ['date' => date('d/m/Y H:i', (int)$lastReset)])) ?>
                <?php endif; ?>
            </p>

            <?php if (empty($user_info)): ?>
                <div class="m-alert"><?= htmlspecialchars(__('newgen.vote.login_required')) ?> <a class="inline" href="index.php"><?= htmlspecialchars(__('newgen.vote.enter')) ?></a></div>
            <?php endif; ?>

            <?php if (!empty($questions)): ?>
                <?php foreach ($questions as $q): ?>
                    <?php
                    $total = 0;
                    foreach ($q['options'] as $opt) {
                        $total += (int)$opt['votes'];
                    }
                    ?>
                    <div class="m-q">
                        <h4><?= htmlspecialchars(__('newgen.vote.q.' . $q['key'], $q['label'])) ?></h4>
                        <?php if (!empty($q['description'])): ?><p class="m-q-desc"><?= htmlspecialchars($q['description']) ?></p><?php endif; ?>

                        <?php foreach ($q['options'] as $opt): ?>
                            <?php
                            $votes = (int)$opt['votes'];
                            $pct = $total > 0 ? round(($votes / $total) * 100, 1) : 0;
                            ?>
                            <?php if (!empty($user_info)): ?>
                                <form method="post" action="vote.php" class="m-opt-form">
                                    <input type="hidden" name="action" value="vote">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="question_key" value="<?= htmlspecialchars($q['key']) ?>">
                                    <input type="hidden" name="option_id" value="<?= (int)$opt['id'] ?>">
                                    <button type="submit" class="m-opt-btn<?= !empty($opt['mine']) ? ' mine' : '' ?>" title="<?= htmlspecialchars(__('newgen.vote.option_title')) ?>">
                                        <span class="lbl"><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?><?php if (!empty($opt['mine'])): ?> <em>· <?= htmlspecialchars(__('newgen.vote.my_vote')) ?></em><?php endif; ?></span>
                                        <span class="track"><span class="fill" style="width: <?= $pct ?>%;"></span></span>
                                        <span class="pct"><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="m-opt">
                                    <span class="lbl"><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?></span>
                                    <span class="track"><span class="fill" style="width: <?= $pct ?>%;"></span></span>
                                    <span class="pct"><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="m-empty"><?= htmlspecialchars(__('newgen.vote.empty')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
