<?php
/**
 * Modal de escolha do título do painel (tema newgen).
 * Variáveis esperadas: $panelTitle (slug), $nwPanelTitles (lista de slugs).
 */
$nw_title_cur = (string)($panelTitle ?? 'warlord');
$nw_title_opts = $nwPanelTitles ?? ['warlord', 'knight', 'crusader', 'strategist', 'conqueror', 'defender', 'merchant', 'diplomat'];
?>
<style>
.nw-tt-modal { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 18px; background: rgba(4, 3, 2, 0.82); }
.nw-tt-modal[hidden] { display: none; }
.nw-tt-dialog { width: min(420px, 100%); max-height: 90vh; overflow: auto; padding: 20px; background: linear-gradient(180deg, #181410, #0e0c0a); border: 1px solid rgba(216, 178, 106, 0.55); border-top: 2px solid #d8b26a; border-radius: 4px; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.75); color: #f3efe8; font-family: 'Inter', system-ui, sans-serif; text-align: left; }
.nw-tt-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 6px; }
.nw-tt-head strong { font-family: 'Cinzel', Georgia, serif; font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase; color: #d8b26a; }
.nw-tt-close { width: 30px; height: 30px; border: 1px solid rgba(255, 255, 255, 0.16); background: transparent; color: #c9c2b6; font-size: 1.1rem; line-height: 1; cursor: pointer; border-radius: 2px; }
.nw-tt-close:hover { border-color: #b07a3f; color: #fff; }
.nw-tt-hint { margin: 0 0 12px; font-size: 0.74rem; line-height: 1.5; color: #c9c2b6; }
.nw-tt-list { display: flex; flex-direction: column; gap: 8px; }
.nw-tt-opt { display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 38px; padding: 8px 12px; border: 1px solid rgba(255, 255, 255, 0.14); background: rgba(8, 7, 6, 0.7); color: #f3efe8; font-family: inherit; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; text-align: left; cursor: pointer; border-radius: 2px; transition: border-color 0.15s, color 0.15s; }
.nw-tt-opt:hover { border-color: #b07a3f; color: #fff; }
.nw-tt-opt.current { border-color: #d8b26a; color: #d8b26a; }
.nw-tt-opt[disabled] { opacity: 0.5; cursor: wait; }
.nw-tt-msg { min-height: 18px; margin-top: 10px; font-size: 0.74rem; color: #c9c2b6; }
.nw-tt-msg.err { color: #ff9b8a; }
</style>
<div class="nw-tt-modal" id="nwTitleModal" hidden>
    <div class="nw-tt-dialog" role="dialog" aria-modal="true" aria-labelledby="nwTitleModalHead">
        <div class="nw-tt-head">
            <strong id="nwTitleModalHead"><?= htmlspecialchars(__('newgen.panel.title_change')) ?></strong>
            <button type="button" class="nw-tt-close" data-title-close aria-label="<?= htmlspecialchars(__('newgen.shop.pay_close')) ?>">&times;</button>
        </div>
        <p class="nw-tt-hint"><?= htmlspecialchars(__('newgen.panel.title_hint')) ?></p>
        <div class="nw-tt-list">
            <?php foreach ($nw_title_opts as $nwTitleSlug): ?>
                <button type="button" class="nw-tt-opt<?= $nw_title_cur === $nwTitleSlug ? ' current' : '' ?>" data-title="<?= htmlspecialchars($nwTitleSlug) ?>">
                    <span><?= htmlspecialchars(__('newgen.panel.title_' . $nwTitleSlug)) ?></span>
                    <?php if ($nw_title_cur === $nwTitleSlug): ?><span aria-hidden="true">&#10003;</span><?php endif; ?>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="nw-tt-msg" id="nwTitleMsg" role="status"></div>
    </div>
</div>
<script>
(function () {
    var modal = document.getElementById('nwTitleModal');
    var msg = document.getElementById('nwTitleMsg');
    var labelEls = document.querySelectorAll('[data-title-label]');
    if (!modal) { return; }
    var ERR = <?= json_encode(__('newgen.panel.err_title')) ?>;
    var CSRF = <?= json_encode((string)($_SESSION['csrf_token'] ?? '')) ?>;

    function open() {
        msg.textContent = '';
        msg.className = 'nw-tt-msg';
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function close() {
        modal.hidden = true;
        document.body.style.overflow = '';
    }
    document.querySelectorAll('[data-title-open]').forEach(function (b) {
        b.addEventListener('click', function (ev) { ev.preventDefault(); open(); });
    });
    modal.querySelectorAll('[data-title-close]').forEach(function (b) {
        b.addEventListener('click', close);
    });
    modal.addEventListener('click', function (ev) { if (ev.target === modal) { close(); } });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && !modal.hidden) { close(); }
    });
    modal.querySelectorAll('[data-title]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.disabled) { return; }
            var slug = btn.getAttribute('data-title') || '';
            if (!slug) { return; }
            var body = new URLSearchParams();
            body.set('csrf_token', CSRF);
            body.set('action', 'set_title');
            body.set('title', slug);
            body.set('ajax', '1');
            modal.querySelectorAll('[data-title]').forEach(function (b) { b.disabled = true; });
            fetch('panel.php?tab=user_info', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString(),
                credentials: 'same-origin'
            }).then(function (r) { return r.json(); }).then(function (res) {
                modal.querySelectorAll('[data-title]').forEach(function (b) { b.disabled = false; });
                if (res && res.ok) {
                    labelEls.forEach(function (el) { el.textContent = res.label || btn.textContent.trim(); });
                    modal.querySelectorAll('[data-title]').forEach(function (b) {
                        b.classList.toggle('current', b.getAttribute('data-title') === slug);
                    });
                    close();
                } else {
                    msg.textContent = (res && res.error) ? res.error : ERR;
                    msg.className = 'nw-tt-msg err';
                }
            }).catch(function () {
                modal.querySelectorAll('[data-title]').forEach(function (b) { b.disabled = false; });
                msg.textContent = ERR;
                msg.className = 'nw-tt-msg err';
            });
        });
    });
})();
</script>
