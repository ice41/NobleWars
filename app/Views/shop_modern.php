<?php
/**
 * TEMA MODERN — Loja de sacos de ouro (shop.php)
 */
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];
$mp_username = (string)($user['nazwa'] ?? '');
$mp_balance = (int)($balance ?? 0);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
</head>

<body class="modern-page modern-shop">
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

    <div class="container container-wide">
        <div class="m-card">
            <h1><i class="fas fa-coins"></i> <?= htmlspecialchars(__('newgen.shop.heading')) ?></h1>
            <p class="m-subtitle"><?= htmlspecialchars(__('newgen.shop.kicker')) ?></p>

            <?php if (!empty($notice)): ?>
                <div class="m-alert err"><?= htmlspecialchars($notice) ?></div>
            <?php endif; ?>

            <div class="m-balance-row">
                <span class="m-balance"><?= htmlspecialchars(__('newgen.shop.balance')) ?> <strong><?= $mp_balance ?></strong> <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" width="16" height="16"></span>
                <span class="m-connected"><?= htmlspecialchars(__('newgen.shop.connected_as')) ?> <strong><?= htmlspecialchars($mp_username) ?></strong></span>
            </div>

            <div class="m-shop-grid">
                <?php foreach (array_values($packages) as $idx => $pkg): ?>
                    <article class="m-pack<?= !empty($pkg['popular']) ? ' popular' : '' ?>" data-index="<?= (int)$idx ?>">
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
                            <span class="pop"><?= htmlspecialchars(__('newgen.shop.popular')) ?></span>
                        <?php endif; ?>
                        <div class="actions">
                            <button type="button" class="m-btn-buy" data-index="<?= (int)$idx ?>" data-gold="<?= (int)$pkg['gold'] ?>" data-price="<?= htmlspecialchars(number_format((float)$pkg['price'], 2, ',', '.')) ?> €"><?= htmlspecialchars(__('newgen.shop.buy')) ?></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <section id="m-pay" class="m-pay" hidden>
                <div class="m-pay-head">
                    <strong id="m-pay-title"></strong>
                    <button type="button" class="m-pay-close" id="m-pay-close" aria-label="<?= htmlspecialchars(__('newgen.shop.pay_close')) ?>">✕</button>
                </div>
                <div id="m-pay-buttons" class="m-pay-buttons"></div>
                <div id="m-pay-msg" class="m-pay-msg"></div>
            </section>

            <p class="m-shop-note"><?= htmlspecialchars(__('newgen.shop.note_first_buy')) ?></p>
            <p class="m-shop-text"><?= htmlspecialchars(__('newgen.shop.text_paypal')) ?></p>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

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

        var panel = document.getElementById('m-pay');
        var payTitle = document.getElementById('m-pay-title');
        var payButtons = document.getElementById('m-pay-buttons');
        var payMsg = document.getElementById('m-pay-msg');

        function showMsg(text, isError) {
            payMsg.textContent = text || '';
            payMsg.className = 'm-pay-msg' + (isError ? ' err' : '');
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
            }).render('#m-pay-buttons');
        }

        function selectPackage(index, gold, price) {
            selected = index;
            document.querySelectorAll('.m-pack').forEach(function (card) {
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

        document.querySelectorAll('.m-btn-buy').forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectPackage(btn.getAttribute('data-index'), btn.getAttribute('data-gold'), btn.getAttribute('data-price'));
            });
        });

        document.getElementById('m-pay-close').addEventListener('click', function () {
            panel.hidden = true;
            selected = null;
            payButtons.innerHTML = '';
            document.querySelectorAll('.m-pack').forEach(function (card) {
                card.classList.remove('selected');
            });
        });
    })();
    </script>
</body>

</html>
