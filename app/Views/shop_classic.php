<?php
/**
 * TEMA CLÁSSICO — Loja de sacos de ouro (shop.php)
 */
$cl_balance = (int)($balance ?? 0);
$cl_username = (string)($user['nazwa'] ?? '');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Loja - Noblewars</title>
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
                            <h2 class="cl-page-title"><?= htmlspecialchars(__('newgen.shop.heading')) ?></h2>

                            <?php if (!empty($notice)): ?>
                                <div class="cl-alert err"><?= htmlspecialchars($notice) ?></div>
                            <?php endif; ?>

                            <div class="cl-balance-row">
                                <span class="cl-muted"><?= htmlspecialchars(__('newgen.shop.balance')) ?>
                                    <strong style="font-size: 14px; color: #2d1b10;"><?= number_format($cl_balance, 0, ',', '.') ?></strong>
                                    <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" width="16" height="16" style="vertical-align: -3px;">
                                </span>
                                <span class="cl-muted"><?= htmlspecialchars(__('newgen.shop.connected_as')) ?> <strong style="color: #2d1b10;"><?= htmlspecialchars($cl_username) ?></strong></span>
                            </div>

                            <div class="cl-packs">
                                <?php foreach (array_values($packages) as $idx => $pkg): ?>
                                    <div class="cl-pack<?= !empty($pkg['popular']) ? ' popular' : '' ?>" data-index="<?= (int)$idx ?>">
                                        <?php if (!empty($pkg['bonus'])): ?>
                                            <span class="bonus"><?= (int)$pkg['base'] ?> + <?= (int)$pkg['bonus'] ?>%</span>
                                        <?php endif; ?>
                                        <div class="amount"><?= number_format((int)$pkg['gold'], 0, ',', '.') ?></div>
                                        <div class="unit"><?= htmlspecialchars(__('newgen.shop.unit')) ?></div>
                                        <?php if (!empty($pkg['image'])): ?>
                                            <div class="pack-img"><img src="graphic/new/premium/<?= htmlspecialchars((string)$pkg['image']) ?>" alt=""></div>
                                        <?php endif; ?>
                                        <div class="price"><?= number_format((float)$pkg['price'], 2, ',', '.') ?> €</div>
                                        <?php if (!empty($pkg['popular'])): ?>
                                            <div><span class="pop"><?= htmlspecialchars(__('newgen.shop.popular')) ?></span></div>
                                        <?php endif; ?>
                                        <button type="button" class="cl-btn-primary cl-btn-buy" data-index="<?= (int)$idx ?>" data-gold="<?= (int)$pkg['gold'] ?>" data-price="<?= htmlspecialchars(number_format((float)$pkg['price'], 2, ',', '.')) ?> €"><?= htmlspecialchars(__('newgen.shop.buy')) ?></button>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div id="cl-pay" class="cl-card cl-pay" style="display: none;">
                                <div class="cl-pay-head">
                                    <strong id="cl-pay-title"></strong>
                                    <button type="button" class="cl-pay-close" id="cl-pay-close" aria-label="<?= htmlspecialchars(__('newgen.shop.pay_close')) ?>">✕</button>
                                </div>
                                <div id="cl-pay-buttons"></div>
                                <div id="cl-pay-msg" class="cl-pay-msg"></div>
                            </div>

                            <p class="cl-muted"><?= htmlspecialchars(__('newgen.shop.note_first_buy')) ?></p>
                            <p class="cl-muted"><?= htmlspecialchars(__('newgen.shop.text_paypal')) ?></p>
                        </div>
                    </div>
                    <div class="container-bottom-full"></div>
                </div>
            </div>

            <?php include __DIR__ . '/components/footer_classic.php'; ?>
        </div>
    </div>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>

    <script>
    (function () {
        var CSRF = <?= json_encode($csrfToken) ?>;
        var UNIT = <?= json_encode(__('newgen.shop.unit')) ?>;
        var TITLE = <?= json_encode(__('newgen.shop.pay_heading')) ?>;
        var LOADING = <?= json_encode(__('newgen.shop.pay_loading')) ?>;
        var ERROR = <?= json_encode(__('newgen.shop.pay_error')) ?>;
        var paypalLoaded = false;
        var paypalLoading = false;
        var paypalFailed = false;
        var selected = null;

        var panel = document.getElementById('cl-pay');
        var payTitle = document.getElementById('cl-pay-title');
        var payButtons = document.getElementById('cl-pay-buttons');
        var payMsg = document.getElementById('cl-pay-msg');

        function showMsg(text, isError) {
            payMsg.textContent = text || '';
            payMsg.className = 'cl-pay-msg' + (isError ? ' err' : '');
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
                    showMsg('', false);
                },
                onError: function () {
                    showMsg(ERROR, true);
                }
            }).render('#cl-pay-buttons');
        }

        function selectPackage(index, gold, price) {
            selected = index;
            document.querySelectorAll('.cl-pack').forEach(function (card) {
                card.classList.toggle('selected', card.getAttribute('data-index') === String(index));
            });
            payTitle.textContent = TITLE + ' — ' + gold + ' ' + UNIT + ' (' + price + ')';
            panel.style.display = 'block';
            payButtons.innerHTML = '';
            showMsg(LOADING, false);
            if (paypalLoaded) {
                renderButtons();
            } else {
                loadPaypal();
            }
        }

        document.querySelectorAll('.cl-btn-buy').forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectPackage(btn.getAttribute('data-index'), btn.getAttribute('data-gold'), btn.getAttribute('data-price'));
            });
        });

        document.getElementById('cl-pay-close').addEventListener('click', function () {
            panel.style.display = 'none';
            selected = null;
            payButtons.innerHTML = '';
            document.querySelectorAll('.cl-pack').forEach(function (card) {
                card.classList.remove('selected');
            });
        });
    })();
    </script>
</body>
</html>
