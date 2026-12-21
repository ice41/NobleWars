<?php
/**
 * TEMA NEWGEN — Regras (rules.php)
 */
$nw_title = __('public.rules.title');
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-rules">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.noblewars_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.rules.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <section class="nf-panel">
            <p><?= htmlspecialchars(__('public.rules.description')) ?></p>
            <?php if (empty($rules)): ?>
                <p><?= htmlspecialchars(__('newgen.rules.empty')) ?></p>
            <?php else: ?>
                <?php foreach ($rules as $i => $rule): ?>
                    <div class="nf-rule<?= $i > 0 ? ' collapsed' : '' ?>">
                        <button type="button" class="nf-rule-head" onclick="this.parentElement.classList.toggle('collapsed')">
                            <span><span class="sec"><?= htmlspecialchars($rule['section']) ?></span><?= htmlspecialchars($rule['title']) ?></span>
                            <span>▾</span>
                        </button>
                        <div class="nf-rule-body"><?= nl2br(htmlspecialchars($rule['content'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <p style="margin-top:16px;"><a class="inline" href="index.php">← <?= htmlspecialchars(__('newgen.rules.back')) ?></a></p>
        </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
