<?php
/**
 * TEMA NEWGEN — Loja de sacos de ouro (shop.php)
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user['name'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
$nw_balance = (int)($balance ?? 0);
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
</head>

<body class="nf-page-shop">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.shop.kicker')) ?></span>
            <h1><?= htmlspecialchars(__('newgen.shop.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <?php if (!empty($notice)): ?>
            <div class="nf-alert err"><?= htmlspecialchars($notice) ?></div>
        <?php endif; ?>

        <div class="nf-balance-row">
            <a class="nf-balance" href="panel.php?tab=orders" title="<?= htmlspecialchars(__('newgen.shop.balance_title')) ?>">
                <span><?= htmlspecialchars(__('newgen.shop.balance')) ?></span>
                <strong><?= number_format($nw_balance, 0, ',', '.') ?></strong>
                <img src="graphic/new/premium/coinbag_15x15.png" alt="" width="16" height="16">
                <span class="nf-balance-arrow" aria-hidden="true">→</span>
            </a>
            <span class="nf-connected"><?= htmlspecialchars(__('newgen.shop.connected_as')) ?> <strong><?= htmlspecialchars($nw_username) ?></strong></span>
        </div>

        <p class="nf-shop-banner"><?= htmlspecialchars(__('newgen.shop.note_first_buy')) ?></p>
        <p class="nf-shop-lead"><?= htmlspecialchars(__('newgen.shop.donation_note')) ?></p>

        <div class="nf-shop-grid">
            <?php foreach (array_values($packages) as $idx => $pkg): ?>
                <article class="nf-pack<?= !empty($pkg['popular']) ? ' popular' : '' ?>" data-index="<?= (int)$idx ?>">
                    <?php if (!empty($pkg['bonus'])): ?>
                        <?php $nwExtra = (int)$pkg['gold'] - (int)$pkg['base']; ?>
                        <span class="bonus"><?= htmlspecialchars(str_replace('{percent}', (string)(int)$pkg['bonus'], __('newgen.shop.bonus_badge'))) ?></span>
                        <div class="pack-extra"><?= htmlspecialchars(str_replace(['{base}', '{extra}'], [number_format((int)$pkg['base'], 0, ',', '.'), number_format($nwExtra, 0, ',', '.')], __('newgen.shop.bonus_extra'))) ?></div>
                    <?php endif; ?>
                    <div class="amount"><?= number_format((int)$pkg['gold'], 0, ',', '.') ?></div>
                    <div class="unit"><?= htmlspecialchars(__('newgen.shop.unit')) ?></div>
                    <?php if (!empty($pkg['image'])): ?>
                        <div class="pack-img"><img src="graphic/new/premium/<?= htmlspecialchars((string)$pkg['image']) ?>" alt=""></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pkg['popular'])): ?>
                        <span class="pop"><?= htmlspecialchars(__('newgen.shop.popular')) ?></span>
                    <?php endif; ?>
                    <div class="actions">
                        <button type="button" class="nf-btn-buy" data-index="<?= (int)$idx ?>" data-gold="<?= (int)$pkg['gold'] ?>" data-price="<?= htmlspecialchars(number_format((float)$pkg['price'], 2, ',', '.')) ?> €"><?= htmlspecialchars(str_replace('{price}', number_format((float)$pkg['price'], 2, ',', '.'), __('newgen.shop.buy'))) ?></button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <section id="nf-pay" class="nf-pay" hidden>
            <div class="nf-pay-head">
                <strong id="nf-pay-title"></strong>
                <button type="button" class="nf-pay-close" id="nf-pay-close" aria-label="<?= htmlspecialchars(__('newgen.shop.pay_close')) ?>">✕</button>
            </div>
            <div id="nf-pay-buttons" class="nf-pay-buttons"></div>
            <div id="nf-pay-msg" class="nf-pay-msg"></div>
        </section>

        <ul class="nf-shop-list">
            <li><?= htmlspecialchars(__('newgen.shop.gold_help')) ?></li>
            <li><?= htmlspecialchars(__('newgen.shop.delivery')) ?></li>
            <li><?= htmlspecialchars(__('newgen.shop.pay_methods')) ?></li>
            <li><?= htmlspecialchars(__('newgen.shop.no_refunds')) ?></li>
            <li><?= htmlspecialchars(__('newgen.shop.secure')) ?> <a href="rules.php"><?= htmlspecialchars(__('newgen.shop.terms_link')) ?> →</a></li>
        </ul>
    </main>

    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>

    <script>
    (function () {
        var CSRF = <?= json_encode($csrfToken) ?>;
        var UNIT = <?= json_encode(__('newgen.shop.unit')) ?>;
        var TITLE = <?= json_encode(__('newgen.shop.pay_heading')) ?>;
        var LOADING = <?= json_encode(__('newgen.shop.pay_loading')) ?>;
        var ERROR = <?= json_encode(__('newgen.shop.pay_error')) ?>;
        var CANCEL = <?= json_encode(__('newgen.shop.pay_cancel')) ?>;
        var paypalLoaded = false;
        var paypalLoading = false;
        var paypalFailed = false;
        var selected = null;

        var panel = document.getElementById('nf-pay');
        var payTitle = document.getElementById('nf-pay-title');
        var payButtons = document.getElementById('nf-pay-buttons');
        var payMsg = document.getElementById('nf-pay-msg');

        function showMsg(text, isError) {
            payMsg.textContent = text || '';
            payMsg.className = 'nf-pay-msg' + (isError ? ' err' : '');
        }

        function loadPaypal() {
            if (paypalLoaded || paypalLoading || paypalFailed) return;
            paypalLoading = true;
            fetch('shop.php?action=paypal_config&t=' + Date.now())
                .then(function (r) { return r.json(); })
                .then(function (cfg) {
                    if (!cfg || !cfg.client_id) throw new Error('missing client_id');
                    var s = document.createElement('script');
                    s.src = 'https://www.paypal.com/sdk/js?client-id=' + encodeURIComponent(cfg.client_id) + '&currency=EUR';
                    s.onload = function () {
                        paypalLoaded = true;
                        paypalLoading = false;
                        if (selected !== null) renderButtons();
                    };
                    s.onerror = function () {
                        paypalLoading = false;
                        paypalFailed = true;
                        showMsg(ERROR, true);
                    };
                    document.head.appendChild(s);
                })
                .catch(function () {
                    paypalLoading = false;
                    paypalFailed = true;
                    showMsg(ERROR, true);
                });
        }

        function renderButtons() {
            payButtons.innerHTML = '';
            if (typeof paypal === 'undefined') {
                showMsg(LOADING, false);
                return;
            }
            showMsg('', false);
            paypal.Buttons({
                style: { layout: 'vertical', color: 'gold', shape: 'rect', label: 'pay' },
                createOrder: function () {
                    var body = new URLSearchParams();
                    body.set('action', 'paypal_create_order');
                    body.set('package', String(selected));
                    body.set('csrf_token', CSRF);
                    return fetch('shop.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body.toString()
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (data.error) throw new Error(data.error);
                            return data.id;
                        });
                },
                onApprove: function (data) {
                    var body = new URLSearchParams();
                    body.set('action', 'paypal_capture_order');
                    body.set('order_id', data.orderID);
                    body.set('csrf_token', CSRF);
                    return fetch('shop.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body.toString()
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (result) {
                            if (result.success) {
                                alert(result.message);
                                window.location.reload();
                            } else {
                                showMsg(result.error || ERROR, true);
                            }
                        });
                },
                onCancel: function () {
                    showMsg(CANCEL, true);
                },
                onError: function () {
                    showMsg(ERROR, true);
                }
            }).render('#nf-pay-buttons');
        }

        function selectPackage(index, gold, price) {
            selected = index;
            document.querySelectorAll('.nf-pack').forEach(function (card) {
                card.classList.toggle('selected', card.getAttribute('data-index') === String(index));
            });
            payTitle.textContent = TITLE + ' — ' + gold + ' ' + UNIT + ' (' + price + ')';
            panel.hidden = false;
            payButtons.innerHTML = '';
            showMsg(LOADING, false);
            if (paypalLoaded) {
                renderButtons();
            } else {
                loadPaypal();
            }
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        document.querySelectorAll('.nf-btn-buy').forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectPackage(btn.getAttribute('data-index'), btn.getAttribute('data-gold'), btn.getAttribute('data-price'));
            });
        });

        document.getElementById('nf-pay-close').addEventListener('click', function () {
            panel.hidden = true;
            selected = null;
            payButtons.innerHTML = '';
            document.querySelectorAll('.nf-pack').forEach(function (card) {
                card.classList.remove('selected');
            });
        });
    })();
    </script>
</body>

</html>
