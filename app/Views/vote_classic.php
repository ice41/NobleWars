<?php
/**
 * TEMA CLÁSSICO — Votações (vote.php)
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars(__('newgen.vote.heading')) ?> - Noblewars</title>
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
                            <h2 class="cl-page-title"><?= htmlspecialchars(__('newgen.vote.heading')) ?></h2>

                            <?php if (!empty($flash)): ?>
                                <div class="cl-alert <?= !empty($flash['ok']) ? 'ok' : 'err' ?>"><?= htmlspecialchars($flash['msg'] ?? '') ?></div>
                            <?php endif; ?>

                            <div class="cl-card">
                                <h3><?= htmlspecialchars(__('newgen.vote.poll_title')) ?></h3>
                                <p><?= htmlspecialchars(__('newgen.vote.poll_description')) ?></p>
                                <p class="cl-vote-meta">
                                    <?= htmlspecialchars(__('newgen.vote.voters', ['count' => (int)$totalVoters])) ?>
                                    <?php if ($lastReset > 0): ?>
                                        · <?= htmlspecialchars(__('newgen.vote.last_reset', ['date' => date('d/m/Y H:i', (int)$lastReset)])) ?>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <?php if (empty($user_info)): ?>
                                <div class="cl-vote-login">
                                    <?= htmlspecialchars(__('newgen.vote.login_required')) ?>
                                    <a href="index.php"><?= htmlspecialchars(__('newgen.vote.enter')) ?></a>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($questions)): ?>
                                <div class="cl-card">
                                    <?php foreach ($questions as $q): ?>
                                        <?php
                                        $total = 0;
                                        foreach ($q['options'] as $opt) {
                                            $total += (int)$opt['votes'];
                                        }
                                        ?>
                                        <div class="cl-q">
                                            <h4><?= htmlspecialchars(__('newgen.vote.q.' . $q['key'], $q['label'])) ?></h4>
                                            <?php if (!empty($q['description'])): ?><p class="cl-muted"><?= htmlspecialchars($q['description']) ?></p><?php endif; ?>

                                            <?php foreach ($q['options'] as $opt): ?>
                                                <?php
                                                $votes = (int)$opt['votes'];
                                                $pct = $total > 0 ? round(($votes / $total) * 100, 1) : 0;
                                                ?>
                                                <?php if (!empty($user_info)): ?>
                                                    <form method="post" action="vote.php" class="cl-opt-form">
                                                        <input type="hidden" name="action" value="vote">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                                        <input type="hidden" name="question_key" value="<?= htmlspecialchars($q['key']) ?>">
                                                        <input type="hidden" name="option_id" value="<?= (int)$opt['id'] ?>">
                                                        <button type="submit" class="cl-opt-btn<?= !empty($opt['mine']) ? ' mine' : '' ?>" title="<?= htmlspecialchars(__('newgen.vote.option_title')) ?>">
                                                            <span class="cl-opt-line">
                                                                <span><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?><?php if (!empty($opt['mine'])): ?> <em>· <?= htmlspecialchars(__('newgen.vote.my_vote')) ?></em><?php endif; ?></span>
                                                                <span><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                                            </span>
                                                            <span class="cl-bar"><span class="cl-bar-fill" style="width: <?= $pct ?>%;"></span></span>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <div class="cl-opt">
                                                        <span class="cl-opt-line">
                                                            <span><?= htmlspecialchars(__('newgen.vote.o.' . $q['key'] . '.' . $opt['key'], $opt['label'])) ?></span>
                                                            <span><?= number_format($pct, 1, '.', '') ?>% (<?= $votes ?>)</span>
                                                        </span>
                                                        <span class="cl-bar"><span class="cl-bar-fill" style="width: <?= $pct ?>%;"></span></span>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="cl-card"><p class="cl-empty"><?= htmlspecialchars(__('newgen.vote.empty')) ?></p></div>
                            <?php endif; ?>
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
