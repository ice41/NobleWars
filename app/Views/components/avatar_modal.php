<?php
/**
 * Modal de escolha de avatar (usado nos painéis newgen, modern e classic).
 * Variáveis esperadas: $userAvatar (int), $user['nazwa'] (string).
 */
$nw_avatar_cur = (int)($userAvatar ?? 0);
$nw_avatar_name = (string)($user['nazwa'] ?? '');
$nw_avatar_init = $nw_avatar_name !== '' ? strtoupper(mb_substr($nw_avatar_name, 0, 1)) : '?';
?>
<style>
.nw-av-modal { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 18px; background: rgba(4, 3, 2, 0.82); }
.nw-av-modal[hidden] { display: none; }
.nw-av-dialog { width: min(480px, 100%); max-height: 90vh; overflow: auto; padding: 20px; background: linear-gradient(180deg, #181410, #0e0c0a); border: 1px solid rgba(216, 178, 106, 0.55); border-top: 2px solid #d8b26a; border-radius: 4px; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.75); color: #f3efe8; font-family: 'Inter', system-ui, sans-serif; text-align: left; }
.nw-av-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 6px; }
.nw-av-head strong { font-family: 'Cinzel', Georgia, serif; font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase; color: #d8b26a; }
.nw-av-close { width: 30px; height: 30px; border: 1px solid rgba(255, 255, 255, 0.16); background: transparent; color: #c9c2b6; font-size: 1.1rem; line-height: 1; cursor: pointer; border-radius: 2px; }
.nw-av-close:hover { border-color: #b07a3f; color: #fff; }
.nw-av-hint { margin: 0 0 12px; font-size: 0.74rem; line-height: 1.5; color: #c9c2b6; }
.nw-av-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 8px; }
@media (max-width: 460px) { .nw-av-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.nw-av-opt { padding: 0; border: 2px solid transparent; background: #0b0a09; border-radius: 2px; overflow: hidden; cursor: pointer; aspect-ratio: 1 / 1; transition: border-color 0.15s, transform 0.15s; }
.nw-av-opt img { width: 100%; height: 100%; object-fit: cover; display: block; }
.nw-av-opt:hover { border-color: #b07a3f; transform: translateY(-1px); }
.nw-av-opt.current { border-color: #d8b26a; box-shadow: 0 0 10px rgba(216, 178, 106, 0.35); }
.nw-av-opt[disabled] { opacity: 0.5; cursor: wait; }
.nw-av-reset { margin-top: 12px; width: 100%; min-height: 36px; border: 1px solid rgba(255, 255, 255, 0.16); background: transparent; color: #c9c2b6; font-family: inherit; font-size: 0.66rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; cursor: pointer; border-radius: 2px; }
.nw-av-reset:hover { border-color: #b07a3f; color: #fff; }
.nw-av-msg { min-height: 18px; margin-top: 10px; font-size: 0.74rem; color: #c9c2b6; }
.nw-av-msg.err { color: #ff9b8a; }
.nw-av-toast { position: fixed; top: 16px; left: 50%; transform: translateX(-50%); z-index: 10000; padding: 10px 18px; border-radius: 3px; border: 1px solid rgba(111, 191, 115, 0.8); background: rgba(24, 40, 24, 0.96); color: #d6f0c2; font-size: 0.78rem; font-weight: 700; box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5); }
.nw-av-toast.err { border-color: rgba(217, 122, 108, 0.85); background: rgba(48, 20, 16, 0.96); color: #f6c9c2; }
.nw-av-toast[hidden] { display: none; }
</style>
<div class="nw-av-modal" id="nwAvatarModal" hidden>
    <div class="nw-av-dialog" role="dialog" aria-modal="true" aria-labelledby="nwAvatarTitle">
        <div class="nw-av-head">
            <strong id="nwAvatarTitle"><?= htmlspecialchars(__('newgen.panel.avatar_change')) ?></strong>
            <button type="button" class="nw-av-close" data-avatar-close aria-label="<?= htmlspecialchars(__('newgen.shop.pay_close')) ?>">&times;</button>
        </div>
        <p class="nw-av-hint"><?= htmlspecialchars(__('newgen.panel.avatar_hint')) ?></p>
        <form id="nwAvatarForm" action="panel.php?tab=user_info" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="action" value="set_avatar">
            <div class="nw-av-grid">
                <?php for ($nwAvIdx = 1; $nwAvIdx <= 31; $nwAvIdx++): ?>
                    <button type="button" class="nw-av-opt<?= $nw_avatar_cur === $nwAvIdx ? ' current' : '' ?>" data-avatar="<?= $nwAvIdx ?>" title="<?= $nwAvIdx ?>"><img src="graphic/player/profile/<?= $nwAvIdx ?>.webp" alt="<?= htmlspecialchars(__('newgen.panel.avatar_change')) ?> <?= $nwAvIdx ?>" loading="lazy" width="64" height="64"></button>
                <?php endfor; ?>
            </div>
            <button type="button" class="nw-av-reset" data-avatar="0"><?= htmlspecialchars(__('newgen.panel.avatar_remove')) ?></button>
        </form>
        <div class="nw-av-msg" id="nwAvatarMsg" role="status"></div>
    </div>
</div>
<div class="nw-av-toast" id="nwAvatarToast" role="status" hidden></div>
<script>
(function () {
    var modal = document.getElementById('nwAvatarModal');
    var form = document.getElementById('nwAvatarForm');
    var msg = document.getElementById('nwAvatarMsg');
    var toast = document.getElementById('nwAvatarToast');
    if (!modal || !form) { return; }
    var OK = <?= json_encode(__('newgen.panel.ok_avatar')) ?>;
    var ERR = <?= json_encode(__('newgen.panel.err_avatar')) ?>;
    var BASE = 'graphic/player/profile/';
    var INITIAL = <?= json_encode($nw_avatar_init) ?>;
    var toastTimer = null;

    function showToast(text, isError) {
        if (!toast) { return; }
        toast.textContent = text;
        toast.className = 'nw-av-toast' + (isError ? ' err' : '');
        toast.hidden = false;
        if (toastTimer) { clearTimeout(toastTimer); }
        toastTimer = setTimeout(function () { toast.hidden = true; }, 2600);
    }
    function setImage(val) {
        ['nf-info-avatar', 'm-avatar', 'cl-avatar', 'nf-user-avatar'].forEach(function (cls) {
            document.querySelectorAll('.' + cls).forEach(function (el) {
                el.innerHTML = '';
                if (val > 0) {
                    var img = document.createElement('img');
                    img.src = BASE + val + '.webp';
                    img.alt = '';
                    img.width = 64;
                    img.height = 64;
                    el.appendChild(img);
                } else {
                    el.textContent = INITIAL;
                }
            });
        });
        modal.querySelectorAll('[data-avatar]').forEach(function (b) {
            b.classList.toggle('current', b.getAttribute('data-avatar') === String(val));
        });
    }
    function open() {
        msg.textContent = '';
        msg.className = 'nw-av-msg';
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function close() {
        modal.hidden = true;
        document.body.style.overflow = '';
    }
    document.querySelectorAll('[data-avatar-open]').forEach(function (b) {
        b.addEventListener('click', function (ev) { ev.preventDefault(); open(); });
    });
    modal.querySelectorAll('[data-avatar-close]').forEach(function (b) {
        b.addEventListener('click', close);
    });
    modal.addEventListener('click', function (ev) { if (ev.target === modal) { close(); } });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && !modal.hidden) { close(); }
    });
    modal.querySelectorAll('[data-avatar]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.disabled) { return; }
            var val = parseInt(btn.getAttribute('data-avatar'), 10);
            if (isNaN(val)) { return; }
            var csrfEl = form.querySelector('[name="csrf_token"]');
            var body = new URLSearchParams();
            body.set('csrf_token', csrfEl ? csrfEl.value : '');
            body.set('action', 'set_avatar');
            body.set('avatar', String(val));
            body.set('ajax', '1');
            modal.querySelectorAll('[data-avatar]').forEach(function (b) { b.disabled = true; });
            fetch(form.getAttribute('action'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString(),
                credentials: 'same-origin'
            }).then(function (r) { return r.json(); }).then(function (res) {
                modal.querySelectorAll('[data-avatar]').forEach(function (b) { b.disabled = false; });
                if (res && res.ok) {
                    setImage(val);
                    close();
                    showToast(res.message || OK, false);
                } else {
                    msg.textContent = (res && res.error) ? res.error : ERR;
                    msg.className = 'nw-av-msg err';
                }
            }).catch(function () {
                modal.querySelectorAll('[data-avatar]').forEach(function (b) { b.disabled = false; });
                msg.textContent = ERR;
                msg.className = 'nw-av-msg err';
            });
        });
    });
})();
</script>
