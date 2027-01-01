<?php
/**
 * TEMA NEWGEN — Navegação comum
 * Variáveis esperadas:
 *   $nw_logged (bool), $nw_username (string), $nw_initial (string), $nw_discord (string)
 *   $links (array) — links do menu sem sessão
 *   $nw_active (string, opcional) — index|rules|team|hof|world_info|help|panel|user_info|shop|vote|stats
 */
if (!isset($nw_logged) && isset($can_log)) {
    // Teste de sessao usado pela index_newgen.php (can_log=true => nao autenticado)
    $nw_logged = !$can_log;
}
$nw_logged = !empty($nw_logged);
$nw_is_admin = !empty($nw_is_admin);
$nw_username = (string)($nw_username ?? '');
if ($nw_username === '' && !empty($user_info['name'])) {
    $nw_username = (string)$user_info['name'];
}
$nw_initial = (string)($nw_initial ?? '?');
if ($nw_initial === '?' && $nw_username !== '') {
    $nw_initial = strtoupper(mb_substr($nw_username, 0, 1));
}
if (!$nw_is_admin && !empty($user_info['admin'])) {
    $nw_is_admin = ((int)$user_info['admin'] === 1);
}
$nw_discord = $nw_discord ?? 'https://discord.gg/CxTTt5F6Gj';
$nw_active = $nw_active ?? '';
$nw_notify_items = [];
$nw_gold = null;
$nw_avatar = 0;
$nw_maint = !empty($GLOBALS['conf']['maintenance_active']);
$nw_notify_count = isset($unreadCount) ? (int)$unreadCount : 0;
if ($nw_logged && !empty($_SESSION['user_id'])) {
    try {
        if (!isset($conf) || !is_array($conf) || empty($conf['db_host'])) {
            $nwConfFile = __DIR__ . '/../../../public/configs/config.php';
            if (is_file($nwConfFile)) {
                include $nwConfFile;
            }
        }
        if (isset($conf) && is_array($conf) && !empty($conf['db_host'])) {
            $nwNotifyConn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'] ?? '', \App\Core\Database::getGlobalDbName());
            if ($nwNotifyConn) {
                $nwNotifyUid = (int)$_SESSION['user_id'];
                $nwTs = function ($val) {
                    if (is_numeric($val)) { return (int)$val; }
                    $t = strtotime((string)$val);
                    return $t ? $t : 0;
                };
                $nwCleanFull = function ($txt) {
                    $txt = preg_replace('/\[url=[^\]]*\](.*?)\[\/url\]/is', '$1', (string)$txt);
                    $txt = preg_replace('/\[[^\]]*\]/', '', (string)$txt);
                    $txt = str_replace(["\r\n", "\r"], "\n", $txt);
                    return trim($txt);
                };
                $nwClean = function ($txt, $len = 120) use ($nwCleanFull) {
                    $txt = trim(preg_replace('/\s+/u', ' ', $nwCleanFull($txt)));
                    return mb_strlen($txt) > $len ? mb_substr($txt, 0, $len - 1) . '…' : $txt;
                };
                // Tickets com resposta / por ler
                $nwTbl = @mysqli_query($nwNotifyConn, "SHOW TABLES LIKE 'support'");
                if ($nwTbl && mysqli_num_rows($nwTbl) > 0) {
                    $nwQ = @mysqli_query($nwNotifyConn, "SELECT id, subject, status, new, answered_at, updated_at FROM support WHERE uid = " . $nwNotifyUid . " AND (new = '1' OR status = 'answered') ORDER BY id DESC LIMIT 8");
                    while ($nwQ && ($r = mysqli_fetch_assoc($nwQ))) {
                        $nwAt = $nwTs($r['answered_at'] ?? 0) ?: $nwTs($r['updated_at'] ?? 0);
                        $nw_notify_items[] = [
                            'key' => 'ticket-' . $r['id'] . '-' . ($r['answered_at'] ?? '') . '-' . ($r['updated_at'] ?? '') . '-' . $r['status'],
                            'type' => 'ticket',
                            'title' => __('newgen.notify.ticket'),
                            'text' => __('newgen.notify.ticket_text', ['id' => $r['id'], 'subject' => $r['subject']]),
                            'ts' => $nwAt,
                            'link' => 'panel.php?tab=tickets&id=' . (int)$r['id'],
                            'unread' => ((string)($r['new'] ?? '') === '1'),
                        ];
                    }
                }
                // Compras concluidas
                $nwTbl = @mysqli_query($nwNotifyConn, "SHOW TABLES LIKE 'paypal_orders'");
                if ($nwTbl && mysqli_num_rows($nwTbl) > 0) {
                    $nwQ = @mysqli_query($nwNotifyConn, "SELECT id, points, amount, currency, completed_at, created_at FROM paypal_orders WHERE user_id = " . $nwNotifyUid . " AND status = 'COMPLETED' ORDER BY completed_at DESC, id DESC LIMIT 8");
                    while ($nwQ && ($r = mysqli_fetch_assoc($nwQ))) {
                        $nw_notify_items[] = [
                            'key' => 'order-' . $r['id'],
                            'type' => 'order',
                            'title' => __('newgen.notify.order'),
                            'text' => __('newgen.notify.order_text', ['points' => (string)(int)$r['points']]),
                            'ts' => $nwTs($r['completed_at'] ?? 0) ?: $nwTs($r['created_at'] ?? 0),
                            'link' => 'panel.php?tab=orders',
                            'unread' => true,
                        ];
                    }
                }
                // Avisos ativos
                $nwTbl = @mysqli_query($nwNotifyConn, "SHOW TABLES LIKE 'announcements'");
                if ($nwTbl && mysqli_num_rows($nwTbl) > 0) {
                    $nwQ = @mysqli_query($nwNotifyConn, "SELECT id, title, message, type, created_at FROM announcements WHERE active = 1 ORDER BY created_at DESC, id DESC LIMIT 5");
                    while ($nwQ && ($r = mysqli_fetch_assoc($nwQ))) {
                        $nw_notify_items[] = [
                            'key' => 'ann-' . $r['id'],
                            'type' => 'announcement',
                            'title' => (string)$r['title'],
                            'text' => $nwClean($r['message']),
                            'full' => $nwCleanFull($r['message']),
                            'ts' => $nwTs($r['created_at'] ?? 0),
                            'link' => 'index.php',
                            'unread' => true,
                            'kicker' => __('newgen.notify.announcement'),
                        ];
                    }
                }
                // Noticias
                $nwTbl = @mysqli_query($nwNotifyConn, "SHOW TABLES LIKE 'news'");
                if ($nwTbl && mysqli_num_rows($nwTbl) > 0) {
                    $nwQ = @mysqli_query($nwNotifyConn, "SELECT id, text, data FROM news ORDER BY id DESC LIMIT 5");
                    while ($nwQ && ($r = mysqli_fetch_assoc($nwQ))) {
                        $nwText = $nwClean($r['text'], 140);
                        $nwFull = $nwCleanFull($r['text']);
                        if ($nwFull === '') { continue; }
                        $nw_notify_items[] = [
                            'key' => 'news-' . $r['id'],
                            'type' => 'news',
                            'title' => __('newgen.notify.news'),
                            'text' => $nwText,
                            'full' => $nwFull,
                            'ts' => $nwTs($r['data'] ?? 0),
                            'link' => 'index.php',
                            'unread' => true,
                        ];
                    }
                }
                $nwAvColRes = @mysqli_query($nwNotifyConn, "SHOW COLUMNS FROM conta LIKE 'avatar'");
                if ($nwAvColRes && mysqli_num_rows($nwAvColRes) > 0) {
                    $nwAccAvRes = @mysqli_query($nwNotifyConn, "SELECT avatar FROM conta WHERE id = " . $nwNotifyUid . " LIMIT 1");
                    if ($nwAccAvRes && ($nwAccAvRow = mysqli_fetch_assoc($nwAccAvRes))) {
                        $nwAccAv = (int)($nwAccAvRow['avatar'] ?? 0);
                        if ($nwAccAv > 0 && $nwAccAv <= 31) {
                            $nw_avatar = $nwAccAv;
                        }
                    }
                }
                $nwGoldRes = @mysqli_query($nwNotifyConn, "SELECT premium_p FROM conta WHERE id = " . $nwNotifyUid . " LIMIT 1");
                if ($nwGoldRes && ($nwGoldRow = mysqli_fetch_assoc($nwGoldRes))) {
                    $nw_gold = (int)($nwGoldRow['premium_p'] ?? 0);
                }
                @mysqli_close($nwNotifyConn);
            }
        }
    } catch (\Throwable $e) {
        $nw_notify_items = [];
    }
}
if (!empty($nw_notify_items)) {
    usort($nw_notify_items, function ($a, $b) { return $b['ts'] <=> $a['ts']; });
    $nw_notify_items = array_slice($nw_notify_items, 0, 20);
    $nwServerUnread = 0;
    foreach ($nw_notify_items as $nwItem) {
        if (!empty($nwItem['unread'])) { $nwServerUnread++; }
    }
    $nw_notify_count = $nwServerUnread;
} elseif ($nw_logged) {
    $nw_notify_count = isset($unreadCount) ? (int)$unreadCount : 0;
}
$nwNotifyIcons = [
    'ticket' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
    'order' => '<circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>',
    'announcement' => '<path d="M3 11l18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>',
    'news' => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="7" y1="8" x2="17" y2="8"></line><line x1="7" y1="12" x2="17" y2="12"></line><line x1="7" y1="16" x2="13" y2="16"></line>',
];
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
$nw_cls = function ($key) use ($nw_active) {
    return $nw_active === $key ? ' class="active"' : '';
};
?>
    <nav class="nf-nav">
        <div class="nf-nav-inner">
            <a href="index.php" class="nf-brand">
                <img src="graphic/index/noblewars.png" alt="Noblewars" fetchpriority="high" loading="eager" decoding="async" width="24" height="24">
                <span>NobleWars<small><?= htmlspecialchars(__('newgen.nav.tagline')) ?></small></span>
            </a>

            <div class="nf-links">
                <?php if ($nw_logged): ?>
                    <a href="index.php"<?= $nw_cls('index') ?>><?= htmlspecialchars(__('newgen.nav.worlds')) ?></a>
                    <a href="<?= htmlspecialchars($nw_discord) ?>" target="_blank" rel="noopener">Discord ↗</a>
                    <a href="rules.php"<?= $nw_cls('rules') ?>><?= htmlspecialchars(__('public.rules.title')) ?></a>
                    <a href="team.php"<?= $nw_cls('team') ?>><?= htmlspecialchars(__('public.team.title')) ?></a>
                    <a href="panel.php"<?= $nw_cls('panel') ?>><?= htmlspecialchars(__('newgen.nav.panel')) ?></a>
                <?php else: ?>
                    <?php foreach ($links as $link => $value): ?>
                        <a href="<?= htmlspecialchars($link) ?>"><?= htmlspecialchars($value) ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="nf-nav-right">
                <?php if ($nw_maint): ?>
                    <span class="nf-maint-badge" title="<?= htmlspecialchars(__('newgen.maintenance.status_active')) ?>"><span class="nf-maint-badge-dot" aria-hidden="true"></span><span><?= htmlspecialchars(__('newgen.maintenance.nav_badge')) ?></span></span>
                <?php endif; ?>
                <?php if ($nw_logged): ?>
                    <div class="nf-user">
                        <?php if ($nw_gold !== null): ?>
                            <a href="shop.php" class="nf-nav-gold" title="<?= htmlspecialchars(__('newgen.shop.balance')) ?>"><img src="graphic/new/premium/coinbag_15x15.png" alt="" width="14" height="14"><span><?= number_format($nw_gold, 0, ',', '.') ?></span></a>
                        <?php endif; ?>
                        <span class="nf-user-avatar"><?php if ($nw_avatar > 0): ?><img src="graphic/player/profile/<?= (int)$nw_avatar ?>.webp" alt="<?= htmlspecialchars($nw_username) ?>" width="34" height="34"><?php else: ?><?= htmlspecialchars($nw_initial) ?><?php endif; ?></span>
                        <span class="nf-user-name"><?= htmlspecialchars($nw_username) ?></span>
                        <div class="nf-notify" id="nfNotify" data-uid="<?= (int)($_SESSION['user_id'] ?? 0) ?>">
                            <button type="button" class="nf-user-notify<?= $nw_notify_count > 0 ? ' has-unread' : '' ?>" id="nfNotifyBtn" title="<?= htmlspecialchars(__('newgen.notify.open')) ?>" aria-label="<?= htmlspecialchars(__('newgen.notify.open')) ?>" aria-haspopup="true" aria-expanded="false" aria-controls="nfNotifyPanel">
                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                                <span class="nf-user-notify-badge"<?= $nw_notify_count <= 0 ? ' style="display:none"' : '' ?>><?= $nw_notify_count > 99 ? '99+' : (int)$nw_notify_count ?></span>
                            </button>
                            <div class="nf-notify-panel" id="nfNotifyPanel" hidden>
                                <div class="nf-notify-head">
                                    <span><?= htmlspecialchars(__('newgen.notify.title')) ?></span>
                                    <span class="nf-notify-dot" aria-hidden="true"></span>
                                </div>
                                <div class="nf-notify-list">
                                    <?php if (empty($nw_notify_items)): ?>
                                        <p class="nf-notify-empty"><?= htmlspecialchars(__('newgen.notify.empty')) ?></p>
                                    <?php else: ?>
                                        <?php foreach ($nw_notify_items as $nwItem): ?>
                                            <?php $nwHasFull = isset($nwItem['full']); ?>
                                            <?php if ($nwHasFull): ?>
                                            <button type="button" class="nf-notify-item nf-notify-<?= htmlspecialchars($nwItem['type']) ?><?= !empty($nwItem['unread']) ? ' is-unread' : '' ?>" data-key="<?= htmlspecialchars($nwItem['key']) ?>" data-full="<?= htmlspecialchars((string)$nwItem['full']) ?>" data-title="<?= htmlspecialchars((string)$nwItem['title']) ?>" data-kicker="<?= htmlspecialchars((string)($nwItem['kicker'] ?? '')) ?>" data-time="<?= !empty($nwItem['ts']) ? htmlspecialchars(date('Y-m-d H:i', (int)$nwItem['ts'])) : '' ?>">
                                            <?php else: ?>
                                            <a class="nf-notify-item nf-notify-<?= htmlspecialchars($nwItem['type']) ?><?= !empty($nwItem['unread']) ? ' is-unread' : '' ?>" data-key="<?= htmlspecialchars($nwItem['key']) ?>" href="<?= htmlspecialchars($nwItem['link']) ?>">
                                            <?php endif; ?>
                                                <span class="nf-notify-ico">
                                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $nwNotifyIcons[$nwItem['type']] ?? $nwNotifyIcons['news'] ?></svg>
                                                </span>
                                                <span class="nf-notify-body">
                                                    <span class="nf-notify-title"><?= htmlspecialchars((string)$nwItem['title']) ?></span>
                                                    <span class="nf-notify-text"><?= htmlspecialchars((string)$nwItem['text']) ?></span>
                                                    <span class="nf-notify-meta">
                                                        <?php if (!empty($nwItem['kicker'])): ?><span class="nf-notify-kicker"><?= htmlspecialchars((string)$nwItem['kicker']) ?></span><?php endif; ?>
                                                        <?php if (!empty($nwItem['ts'])): ?><span class="nf-notify-time"><?= htmlspecialchars(date('Y-m-d H:i', (int)$nwItem['ts'])) ?></span><?php endif; ?>
                                                    </span>
                                                </span>
                                            <?php if ($nwHasFull): ?>
                                            </button>
                                            <?php else: ?>
                                            </a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <a class="nf-notify-foot" href="panel.php?tab=tickets"><?= htmlspecialchars(__('newgen.notify.view_tickets')) ?> →</a>
                            </div>
                        </div>
                        <?php if ($nw_is_admin): ?>
                            <a href="admin.php" class="nf-user-logout"><?= htmlspecialchars(__('public.index.admin_panel')) ?></a>
                        <?php endif; ?>
                        <a href="index.php?action=logout&csrf_token=<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" class="nf-user-logout"><?= htmlspecialchars(__('public.index.enter_as_admin')) ?></a>
                    </div>
                <?php else: ?>
                    <form action="index.php?action=login" method="post" class="nf-top-login" id="login_form_top">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="text" name="user" placeholder="<?= htmlspecialchars(__('newgen.index.login_user_ph')) ?>" autocomplete="username" required>
                        <input type="password" name="password" placeholder="<?= htmlspecialchars(__('newgen.index.login_pass_ph')) ?>" autocomplete="current-password" required>
                        <label class="remember"><input type="checkbox" name="remember" checked> <?= htmlspecialchars(__('public.index.remember_me')) ?></label>
                        <button type="submit" class="nf-btn-outline"><?= htmlspecialchars(__('public.index.enter')) ?></button>
                        <a href="password_recovery.php" class="nf-top-recover"><?= htmlspecialchars(__('newgen.index.forgot_password')) ?></a>
                    </form>
                    <?php if (!empty($nw_login_error)): ?>
                        <div class="nf-login-alert" id="nfLoginAlert" role="alert">
                            <span><?= htmlspecialchars((string)$nw_login_error) ?></span>
                            <button type="button" class="nf-login-alert-x" aria-label="<?= htmlspecialchars(__('newgen.notify.close')) ?>" onclick="this.parentElement.hidden=true">&times;</button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>
<?php if ($nw_logged): ?>
    <div class="nf-notify-modal" id="nfNotifyModal" hidden role="dialog" aria-modal="true" aria-labelledby="nfNotifyModalTitle">
        <div class="nf-notify-dialog">
            <button type="button" class="nf-notify-close" aria-label="<?= htmlspecialchars(__('newgen.notify.close')) ?>">&times;</button>
            <span class="nf-notify-kicker nf-notify-modal-kicker"></span>
            <h3 class="nf-notify-modal-title" id="nfNotifyModalTitle"></h3>
            <span class="nf-notify-time nf-notify-modal-time"></span>
            <div class="nf-notify-modal-text"></div>
        </div>
    </div>
    <script>
    (function () {
        var wrap = document.getElementById('nfNotify');
        if (!wrap) { return; }
        var btn = wrap.querySelector('#nfNotifyBtn');
        var panel = wrap.querySelector('#nfNotifyPanel');
        var badge = wrap.querySelector('.nf-user-notify-badge');
        var uid = wrap.getAttribute('data-uid') || '0';
        var storeKey = 'nw_notify_seen_' + uid;
        var seen = {};
        try { seen = JSON.parse(localStorage.getItem(storeKey) || '{}') || {}; } catch (e) { seen = {}; }
        var items = wrap.querySelectorAll('.nf-notify-item');
        var modal = document.getElementById('nfNotifyModal');
        var modalTitle = modal ? modal.querySelector('.nf-notify-modal-title') : null;
        var modalKicker = modal ? modal.querySelector('.nf-notify-modal-kicker') : null;
        var modalTime = modal ? modal.querySelector('.nf-notify-modal-time') : null;
        var modalText = modal ? modal.querySelector('.nf-notify-modal-text') : null;
        var modalClose = modal ? modal.querySelector('.nf-notify-close') : null;
        function renderBadge() {
            var n = 0;
            for (var i = 0; i < items.length; i++) {
                if (!seen[items[i].getAttribute('data-key')]) { n++; }
            }
            if (badge) {
                badge.textContent = n > 99 ? '99+' : String(n);
                badge.style.display = n > 0 ? 'inline-flex' : 'none';
            }
            btn.classList.toggle('has-unread', n > 0);
        }
        for (var j = 0; j < items.length; j++) {
            if (seen[items[j].getAttribute('data-key')]) { items[j].classList.remove('is-unread'); }
        }
        renderBadge();
        function setOpen(open) {
            panel.hidden = !open;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                for (var i = 0; i < items.length; i++) { seen[items[i].getAttribute('data-key')] = 1; }
                try { localStorage.setItem(storeKey, JSON.stringify(seen)); } catch (e) {}
                renderBadge();
            }
        }
        function closeModal() {
            if (modal && !modal.hidden) { modal.hidden = true; }
        }
        function openModal(item) {
            if (!modal) { return; }
            if (modalKicker) { modalKicker.textContent = item.getAttribute('data-kicker') || ''; modalKicker.style.display = item.getAttribute('data-kicker') ? '' : 'none'; }
            if (modalTitle) { modalTitle.textContent = item.getAttribute('data-title') || ''; }
            if (modalTime) { modalTime.textContent = item.getAttribute('data-time') || ''; }
            if (modalText) { modalText.textContent = item.getAttribute('data-full') || ''; }
            modal.hidden = false;
            if (modalClose) { modalClose.focus(); }
        }
        btn.addEventListener('click', function (ev) {
            ev.preventDefault();
            ev.stopPropagation();
            setOpen(panel.hidden);
        });
        panel.addEventListener('click', function (ev) { ev.stopPropagation(); });
        for (var k = 0; k < items.length; k++) {
            if (items[k].hasAttribute('data-full')) {
                items[k].addEventListener('click', function (ev) {
                    ev.preventDefault();
                    setOpen(false);
                    openModal(this);
                });
            }
        }
        if (modal) {
            modal.addEventListener('click', function (ev) { if (ev.target === modal) { closeModal(); } });
        }
        if (modalClose) {
            modalClose.addEventListener('click', function () { closeModal(); });
        }
        document.addEventListener('click', function () { if (!panel.hidden) { setOpen(false); } });
        document.addEventListener('keydown', function (ev) {
            if (ev.key !== 'Escape') { return; }
            if (modal && !modal.hidden) { closeModal(); return; }
            if (!panel.hidden) { setOpen(false); }
        });
    })();
    </script>
<?php endif; ?>
