<?php
/**
 * TEMA NEWGEN — Política de Privacidade (privacy.php)
 */
$nw_title = __('privacy.title');
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-privacy">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">?
        ?
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('privacy.last_updated')) ?> <?= date('Y-m-d') ?></span>
            <h1><?= htmlspecialchars(__('privacy.title')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <?php foreach (['intro', 'controller', 'collect', 'legal_basis', 'use', 'share', 'international', 'storage', 'retention', 'cookies', 'cookie_table', 'rights', 'exercise_rights', 'automated', 'minors', 'third_parties', 'account_deletion', 'breach', 'security', 'changes', 'contact'] as $section): ?>
            <section class="nf-panel">
                <h2><?= htmlspecialchars(__('privacy.sections.' . $section . '.title')) ?></h2>
                <div class="nf-privacy-content"><?= __('privacy.sections.' . $section . '.content') ?></div>
            </section>
        <?php endforeach; ?>

        <p style="margin-top:18px;"><a class="inline" href="index.php" style="color:var(--nf-brown-strong);font-weight:700;">← <?= htmlspecialchars(__('privacy.back_home')) ?></a></p>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
<script>
(function() {
    var u = 'geral';
    var d = 'ice41.pt';
    document.querySelectorAll('.email-placeholder').forEach(function(el) {
        var a = document.createElement('a');
        a.href = 'mailto:' + u + '@' + d;
        a.textContent = u + '@' + d;
        el.innerHTML = '';
        el.appendChild(a);
    });
})();
</script>
</body>
</html>
