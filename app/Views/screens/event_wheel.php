<?php
/**
 * Vista do evento Feira dos Nobres (roda da fortuna).
 *
 * Dados: $village, $user, $slots, $available_count, $total_count, $spins,
 *        $spin_seconds, $activity_seconds, $faster, $end_date_str
 *
 * Todas as acções são por AJAX: o JS substitui só #wheel-app.
 */
$asset = 'graphic/events/feira_dos_nobres/';
$back_url = 'game.php?village=' . (int) $village['id'] . '&screen=event_wheel';
$slots = isset($slots) && is_array($slots) ? $slots : [];
$available_count = (int) ($available_count ?? 0);
$total_count = (int) ($total_count ?? 8);
$spin_seconds = (int) ($spin_seconds ?? 0);
$activity_seconds = (int) ($activity_seconds ?? 0);
$faster = !empty($faster);

$fmtTime = function ($seconds) {
    $seconds = max(0, (int) $seconds);
    $h = intdiv($seconds, 3600);
    $m = intdiv($seconds % 3600, 60);
    $s = $seconds % 60;

    return sprintf('%02d:%02d:%02d', $h, $m, $s);
};
$ready_label = __('screens.event_wheel.ready', 'Pronto');
$chicken_buttons = [
    0 => ['left' => '5%', 'top' => '47%', 'label' => __('screens.event_wheel.chicken_0', 'Saltar para a galinha')],
    1 => ['left' => '75%', 'top' => '10%', 'label' => __('screens.event_wheel.chicken_1', 'Encurralar a galinha')],
    2 => ['left' => '40%', 'top' => '85%', 'label' => __('screens.event_wheel.chicken_2', 'Enganar a galinha com milho')],
];
?>
<style>
    .wheel-page { width: 100%; max-width: 888px; margin: 0 auto; color: #3a2a12; font-family: Verdana, Arial, sans-serif; }
    .wheel-page a { color: #6b3f00; }
    .wheel-head { display: flex; justify-content: space-between; align-items: center; margin: 0 0 8px; }
    .wheel-head h2 { margin: 0; font-size: 20px; color: #3a2a12; font-weight: bold; }
    .wheel-help-btn { font-size: 12px; font-weight: bold; text-decoration: none; cursor: pointer; }

    .wheel-msg { border-radius: 4px; padding: 6px 10px; margin: 0 0 8px; font-size: 12px; background: #dff0d8; border: 1px solid #7eb56a; color: #2a5a1c; }
    .wheel-msg.err { background: #fbe3e1; border-color: #a3362c; color: #5a1a15; }

    .wheel-top { position: relative; background: #000 url('<?= $asset ?>background.webp') center / cover no-repeat; border: 2px solid #8c5f0d; border-radius: 4px; padding: 0 0 50px; overflow: hidden; box-sizing: border-box; }
    /* Os temas (modern/newgen) pintam .vis com fundo opaco; manter a imagem do evento */
    .wheel-page .vis.wheel-top { background: #000 url('<?= $asset ?>background.webp') center / cover no-repeat !important; }
    .wheel-widget-head { position: relative; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 4px 10px; margin: 0; padding: 6px 10px; background: linear-gradient(to bottom, #e8d3a6, #cdb078); border-bottom: 1px solid #8c5f0d; font-size: 12px; font-weight: bold; color: #3a2a12; }
    .wheel-widget-head > span { min-width: 0; }
    /* O .right global do jogo é position:absolute; aqui fica dentro do cabeçalho */
    /* #main_layout .right do jogo base dá width:25px; aqui o texto precisa da largura toda */
    .wheel-widget-head .right { position: static !important; right: auto !important; float: none !important; width: auto !important; min-width: 0 !important; flex: 0 0 auto; margin-left: auto; text-align: right; font-style: italic; font-weight: bold; white-space: nowrap; }
    .wheel-widget-head .js-wheel-timer { font-style: normal; }

    .wheel-container { width: 410px; max-width: 100%; height: 410px; position: relative; margin: 18px auto 0; user-select: none; }
    .wheel-container .wheel { width: 410px; max-width: 100%; height: 410px; background: url('<?= $asset ?>wheel.webp') center / cover no-repeat; border-radius: 50%; position: relative; transform: rotateZ(0deg); }
    .wheel.animation { transition: transform 6s cubic-bezier(.1, .94, .77, 1); }
    .wheel-container .wheel-pointer { position: absolute; left: 43.4146341465%; top: 0; width: 13.170731707%; height: auto; z-index: 4; pointer-events: none; }
    .wheel-pointer-animation { animation: wheel-jiggle 0.1s linear 30, wheel-jiggle 0.25s 3s linear 6, wheel-jiggle 0.5s 4.5s linear 2; }
    @keyframes wheel-jiggle { 0% { transform: rotateZ(0deg); } 25% { transform: rotateZ(-5deg); } 75% { transform: rotateZ(5deg); } 100% { transform: rotateZ(0deg); } }
    .wheel-item-container { width: 21.463414634%; height: 21.463414634%; position: absolute; background: url('<?= $asset ?>item_border.webp') center / cover no-repeat; box-sizing: border-box; cursor: pointer; z-index: 2; }
    .wheel-item-container img { position: relative; left: 16%; top: 16%; width: 68%; height: 68%; border-radius: 30%; display: block; }
    .wheel-item-container.wheel-item-empty { cursor: default; background: url('<?= $asset ?>item_border.webp') center / cover no-repeat, radial-gradient(circle, #4a3a22 0%, #2a2115 75%); border-radius: 50%; box-shadow: inset 0 0 12px rgba(0, 0, 0, .75); }
    .wheel-item-container.wheel-item-empty::after { content: ''; position: absolute; inset: 20%; border-radius: 50%; background: rgba(0, 0, 0, .35); pointer-events: none; }
    .wheel-item-container.wheel-item-empty img { opacity: .35; filter: grayscale(.85); }

    .wheel-spin-container { position: absolute; right: 50px; bottom: 10px; }
    .wheel-new-container { position: absolute; left: 50px; bottom: 10px; }
    .wheel-btn { display: inline-block; background: linear-gradient(to bottom, #6d4a1e, #4a2f0e); color: #f6e2b8 !important; border: 1px solid #d8b25f; border-radius: 4px; padding: 6px 14px; font-size: 12px; font-weight: bold; text-decoration: none; cursor: pointer; box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2); white-space: nowrap; }
    .wheel-btn.btn-disabled { opacity: .55; cursor: default; pointer-events: none; }
    .faster-animation-checkbox { position: absolute; right: 47px; bottom: 36px; font-size: 11px; color: #fff; text-shadow: 0 1px 2px #000; }
    .faster-animation-checkbox label { cursor: pointer; }
    .faster-animation-checkbox input { vertical-align: middle; }
    .wheel-spin-status { position: absolute; right: 50px; bottom: 40px; font-size: 11px; color: #fff; text-shadow: 0 1px 2px #000; }

    .wheel-activity-container { margin-top: 10px; border: 2px solid #8c5f0d; border-radius: 4px; background: #f0e0bd; overflow: hidden; }
    .wheel-activity { position: relative; line-height: 0; }
    .wheel-activity > img { width: 100%; height: auto; display: block; }
    .wheel-activity .btn-wheel-activity { position: absolute; display: inline-block; background: linear-gradient(to bottom, #6d4a1e, #4a2f0e); color: #f6e2b8; border: 1px solid #d8b25f; border-radius: 4px; padding: 5px 10px; font-size: 11px; font-weight: bold; text-decoration: none; line-height: 1.2; cursor: pointer; box-shadow: 0 2px 4px rgba(0, 0, 0, .4); }
    .wheel-activity .btn-wheel-activity[disabled] { opacity: .5; cursor: default; }

    .wheel-modal { position: fixed; inset: 0; background: rgba(0, 0, 0, .55); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .wheel-modal.hidden { display: none; }
    .wheel-dialog { position: relative; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; width: 420px; max-width: 92vw; max-height: 80vh; overflow-y: auto; padding: 16px 18px; color: #3a2a12; font-size: 12px; line-height: 1.5; }
    .wheel-dialog h3 { margin: 0 24px 8px 0; font-size: 16px; color: #5c3a1e; }
    .wheel-dialog .close { position: absolute; top: 8px; right: 10px; background: none; border: 0; font-size: 22px; line-height: 1; color: #5c3a1e; cursor: pointer; }
    .wheel-dialog .wheel-item-desc { white-space: pre-line; margin: 8px 0; }
    .wheel-dialog .wheel-rarity { margin-top: 8px; font-weight: bold; }
    .wheel-dialog ul { margin: 6px 0; padding-left: 18px; }
</style>

<div class="wheel-page">
    <div class="wheel-head">
        <h2><?= __('screens.event_wheel.title', 'Feira dos Nobres') ?></h2>
        <a href="#" class="wheel-help-btn" data-wheel-help="1">? <?= __('screens.event_wheel.help', 'Ajuda') ?></a>
    </div>

    <div class="wheel-msg" id="wheel-ajax-msg" style="display:none;"></div>

    <div id="wheel-app" data-faster="<?= $faster ? '1' : '0' ?>">
        <div class="vis widget wheel-top">
            <h4 class="wheel-widget-head">
                <span><?= __('screens.event_wheel.play', 'Jogar na roda') ?></span>
                <span class="right"><?= __('screens.event_wheel.new_items_in', 'Novos itens disponível em:') ?>
                    <span class="js-wheel-timer wheel-spin-timer<?= $spin_seconds <= 0 ? ' timer-ready' : '' ?>"
                        data-seconds="<?= $spin_seconds ?>"
                        data-ready="<?= htmlspecialchars($ready_label) ?>"><?= $spin_seconds > 0 ? $fmtTime($spin_seconds) : htmlspecialchars($ready_label) ?></span>
                </span>
            </h4>
            <div class="wheel-container">
                <div class="wheel" id="wheel">
                    <?php foreach ($slots as $slot): ?>
                        <div class="wheel-item-container wheel-item-<?= (int) $slot['id'] ?><?= $slot['available'] ? '' : ' wheel-item-empty' ?>"
                            data-index="<?= (int) $slot['index'] ?>"
                            data-id="<?= (int) $slot['id'] ?>"
                            data-name="<?= htmlspecialchars($slot['name']) ?>"
                            data-desc="<?= htmlspecialchars($slot['desc']) ?>"
                            data-rarity="<?= htmlspecialchars($slot['rarity']) ?>"
                            <?= $slot['available'] ? 'data-available="1"' : '' ?>
                            title="<?= htmlspecialchars($slot['name']) ?>">
                            <img src="<?= htmlspecialchars($slot['img']) ?>" alt="<?= htmlspecialchars($slot['name']) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <img src="<?= $asset ?>wheel_pointer.webp" alt="" class="wheel-pointer">
            </div>

            <div class="wheel-new-container">
                <?php if ($available_count < $total_count): ?>
                    <?php $refill_cost = (int) ($refill_cost ?? 150); ?>
                    <a href="#" class="btn wheel-btn" id="wheel_new_button"
                        title="<?= htmlspecialchars(str_replace('{cost}', (string) $refill_cost, __('screens.event_wheel.refill_title', 'Reabastecer e girar ({cost} pontos premium)'))) ?>">
                        <?= __('screens.event_wheel.refill_spin', 'Reabastecer e girar') ?>
                        <?php if ($refill_cost > 0): ?>
                            <img src="graphic/new/premium/coinbag_15x15.png" alt="" style="height:14px; vertical-align:-2px; margin-left:4px;">
                            <strong><?= $refill_cost ?></strong>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="wheel-spin-container">
                <?php if ($available_count > 0): ?>
                    <a href="#" class="btn wheel-btn<?= $spin_seconds > 0 ? ' btn-disabled' : '' ?>" id="wheel_spin_button"><?= __('screens.event_wheel.spin', 'Girar a roda') ?></a>
                <?php endif; ?>
            </div>
            <?php if ($spin_seconds > 0): ?>
                <div class="wheel-spin-status"><?= __('screens.event_wheel.next_spin_in', 'Próxima roda em') ?> <?= $fmtTime($spin_seconds) ?></div>
            <?php endif; ?>
            <div class="faster-animation-checkbox">
                <label>
                    <input type="checkbox" id="wheel_faster" <?= $faster ? 'checked' : '' ?>>
                    <?= __('screens.event_wheel.faster', 'Velocidade mais rápida das rodas') ?>
                </label>
            </div>
        </div>

        <div class="vis widget wheel-activity-container">
            <h4 class="wheel-widget-head">
                <span><?= __('screens.event_wheel.chicken_title', 'Correr atrás da galinha') ?></span>
                <span class="right"><?= __('screens.event_wheel.new_activity_in', 'Nova actividade em:') ?>
                    <span class="js-wheel-timer wheel-activity-timer<?= $activity_seconds <= 0 ? ' timer-ready' : '' ?>"
                        data-seconds="<?= $activity_seconds ?>"
                        data-ready="<?= htmlspecialchars($ready_label) ?>"><?= $activity_seconds > 0 ? $fmtTime($activity_seconds) : htmlspecialchars($ready_label) ?></span>
                </span>
            </h4>
            <div class="wheel-activity">
                <img src="<?= $asset ?>activity_1.webp" alt="">
                <?php foreach ($chicken_buttons as $spot => $btn): ?>
                    <a href="#" class="btn-wheel-activity" data-spot="<?= (int) $spot ?>"
                        style="left: <?= $btn['left'] ?>; top: <?= $btn['top'] ?>;"
                        <?= $activity_seconds > 0 ? 'disabled' : '' ?>><?= htmlspecialchars($btn['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="wheel-modal hidden" id="wheel-help-modal">
        <div class="wheel-dialog">
            <button type="button" class="close" data-wheel-close>&times;</button>
            <h3><?= __('screens.event_wheel.title', 'Feira dos Nobres') ?></h3>
            <p><?= __('screens.event_wheel.help_text', 'A feira do nobre está na aldeia! Gira a roda para ganhar prémios que ficam no teu inventário. Cada giro é grátis depois de um tempo de espera; quando a roda ficar sem prémios podes reabastecê-la e girar de novo.') ?></p>
            <p><?= __('screens.event_wheel.help_activity', 'Corre atrás da galinha: escolhe um dos três botões para ganhar recursos para a aldeia. A actividade fica disponível outra vez depois de algum tempo.') ?></p>
            <p><?= __('screens.event_wheel.ends', 'Termina em') ?> <strong><?= htmlspecialchars($end_date_str ?? '') ?></strong>.</p>
        </div>
    </div>

    <div class="wheel-modal hidden" id="wheel-item-modal">
        <div class="wheel-dialog">
            <button type="button" class="close" data-wheel-close>&times;</button>
            <h3 id="wheel-item-name"></h3>
            <div class="wheel-item-desc" id="wheel-item-desc"></div>
            <div class="wheel-rarity"><?= __('screens.event_wheel.rarity_label', 'Raridade:') ?> <span id="wheel-item-rarity"></span></div>
        </div>
    </div>
</div>

<script>
(function () {
    var wheelUrl = <?= json_encode($back_url) ?>;
    var wheelCsrf = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
    var wheelBusy = false;
    var wheelTickBusy = false;
    var wheelAngle = 0;
    var wheelErrText = <?= json_encode(__('screens.event_wheel.err_generic', 'Ocorreu um erro. Tenta outra vez.')) ?>;

    function wheelApplyAngle() {
        var $wheel = $('#wheel-app .wheel');
        if (!$wheel.length) { return; }
        $wheel.removeClass('animation').css({
            'transition-duration': '0s',
            'transform': 'rotateZ(' + wheelAngle + 'deg)'
        });
    }

    function wheelReplaceApp(html) {
        var $tmp = $('<div>').html(html || '');
        var $newApp = $tmp.find('#wheel-app').first();
        if ($newApp.length) {
            $('#wheel-app').replaceWith($newApp);
        }
        wheelApplyAngle();
        wheelLayout();
    }

    function wheelShowMsg(msg, ok) {
        if (!msg) { return; }
        if (window.nwMessage && window.nwMessage(msg, ok, 5000)) { return; }
        var $box = $('#wheel-ajax-msg');
        if (!$box.length) { return; }
        $box.toggleClass('err', !ok).text(msg).show();
    }

    function wheelPad(n) { return (n < 10 ? '0' : '') + n; }
    function wheelFmt(sec) {
        sec = Math.max(0, parseInt(sec, 10) || 0);
        return wheelPad(Math.floor(sec / 3600)) + ':' + wheelPad(Math.floor((sec % 3600) / 60)) + ':' + wheelPad(sec % 60);
    }

    function wheelLayout() {
        var wheel = document.querySelector('#wheel-app .wheel');
        if (!wheel) { return; }
        var w = wheel.clientWidth || 410;
        var s = w / 2;
        var d = w / 410 * 88;
        var h = 0.30487804878 * w;
        var items = wheel.querySelectorAll('.wheel-item-container');
        for (var i = 0; i < items.length; i++) {
            var el = items[i];
            var e = parseInt(el.getAttribute('data-index'), 10) || 0;
            var a = 45 * e;
            var ang = (a - 90 + 22.5) * Math.PI / 180;
            el.style.left = (s + h * Math.cos(ang) - d / 2) + 'px';
            el.style.top = (s + h * Math.sin(ang) - d / 2) + 'px';
            el.style.width = (w * 0.21463414634) + 'px';
            el.style.height = (w * 0.21463414634) + 'px';
        }
    }

    function wheelTickRefresh() {
        if (wheelTickBusy) { return; }
        wheelTickBusy = true;
        $.post(wheelUrl, { csrf_token: wheelCsrf, ajax_action: 'tick' }, null, 'json').done(function (res) {
            wheelTickBusy = false;
            if (res && res.success && res.html) {
                wheelReplaceApp(res.html);
            }
        }).fail(function () {
            wheelTickBusy = false;
        });
    }

    function wheelShowItem(el) {
        if (!el || el.classList.contains('wheel-item-empty')) { return; }
        $('#wheel-item-name').text(el.getAttribute('data-name') || '');
        $('#wheel-item-desc').text(el.getAttribute('data-desc') || '');
        $('#wheel-item-rarity').text(el.getAttribute('data-rarity') || '');
        $('#wheel-item-modal').removeClass('hidden');
    }

    function wheelOpenHelp() {
        $('#wheel-help-modal').removeClass('hidden');
    }

    function wheelCloseModals() {
        $('#wheel-help-modal, #wheel-item-modal').addClass('hidden');
    }

    function wheelSpin(refill) {
        if (wheelBusy) { return; }
        wheelBusy = true;
        var faster = $('#wheel-app').attr('data-faster') === '1';
        var $wheel = $('#wheel-app .wheel');
        var $pointer = $('#wheel-app .wheel-pointer');
        $.post(wheelUrl, {
            csrf_token: wheelCsrf,
            ajax_action: 'spin',
            refill: refill ? 1 : 0
        }, null, 'json').done(function (res) {
            if (!res) {
                wheelBusy = false;
                wheelShowMsg(wheelErrText, false);
                return;
            }
            if (!res.success) {
                wheelBusy = false;
                wheelShowMsg(res.error || wheelErrText, false);
                if (res.html) { wheelReplaceApp(res.html); }
                return;
            }
            var index = parseInt(res.index, 10) || 0;
            var r = Math.floor(21 * Math.random()) + 12;
            var targetMod = ((-(45 * index + r)) % 360 + 360) % 360;
            var currentMod = ((wheelAngle % 360) + 360) % 360;
            var delta = ((targetMod - currentMod) % 360 + 360) % 360;
            var target = currentMod + 360 * 11 + delta;
            wheelAngle = targetMod;
            var duration = faster ? 1 : 6;
            $wheel.addClass('animation').css({
                'transition-duration': duration + 's',
                'transform': 'rotateZ(' + target + 'deg)'
            });
            $pointer.addClass('wheel-pointer-animation');
            setTimeout(function () {
                $pointer.removeClass('wheel-pointer-animation');
                wheelReplaceApp(res.html);
                wheelShowMsg(res.message || '', true);
                wheelBusy = false;
            }, duration * 1000 + 50);
        }).fail(function () {
            wheelBusy = false;
            wheelShowMsg(wheelErrText, false);
        });
    }

    function wheelActivity(spot) {
        if (wheelBusy) { return; }
        wheelBusy = true;
        $.post(wheelUrl, {
            csrf_token: wheelCsrf,
            ajax_action: 'activity',
            spot: spot
        }, null, 'json').done(function (res) {
            wheelBusy = false;
            if (res && res.success) {
                wheelReplaceApp(res.html);
                wheelShowMsg(res.message || '', true);
            } else {
                wheelShowMsg((res && res.error) ? res.error : wheelErrText, false);
                if (res && res.html) { wheelReplaceApp(res.html); }
            }
        }).fail(function () {
            wheelBusy = false;
            wheelShowMsg(wheelErrText, false);
        });
    }

    $(document).on('click', '#wheel-app .wheel-item-container', function (e) {
        e.preventDefault();
        wheelShowItem(this);
    });
    $(document).on('click', '#wheel-app #wheel_spin_button', function (e) {
        e.preventDefault();
        if ($(this).hasClass('btn-disabled')) { return; }
        wheelSpin(false);
    });
    $(document).on('click', '#wheel-app #wheel_new_button', function (e) {
        e.preventDefault();
        wheelSpin(true);
    });
    $(document).on('click', '#wheel-app .btn-wheel-activity', function (e) {
        e.preventDefault();
        if ($(this).attr('disabled')) { return; }
        wheelActivity(parseInt($(this).attr('data-spot'), 10) || 0);
    });
    $(document).on('change', '#wheel-app #wheel_faster', function () {
        var checked = $(this).is(':checked');
        $('#wheel-app').attr('data-faster', checked ? '1' : '0');
        $.post(wheelUrl, {
            csrf_token: wheelCsrf,
            ajax_action: 'set_faster',
            faster: checked ? 1 : 0
        }, null, 'json');
    });
    $(document).on('click', '.wheel-help-btn', function (e) {
        e.preventDefault();
        wheelOpenHelp();
    });
    $(document).on('click', '[data-wheel-close]', function (e) {
        e.preventDefault();
        wheelCloseModals();
    });
    $(document).on('click', '.wheel-modal', function (e) {
        if (e.target === this) { wheelCloseModals(); }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') { wheelCloseModals(); }
    });
    $(window).on('resize', wheelLayout);

    if (!window.wheelTimerStarted) {
        window.wheelTimerStarted = true;
        setInterval(function () {
            var needTick = false;
            $('#wheel-app .js-wheel-timer').each(function () {
                var el = $(this);
                var left = parseInt(el.attr('data-seconds'), 10) || 0;
                if (left > 0) {
                    left--;
                    el.attr('data-seconds', left);
                    if (left <= 0) {
                        el.text(el.attr('data-ready') || '').addClass('timer-ready');
                        needTick = true;
                    } else {
                        el.text(wheelFmt(left));
                    }
                }
            });
            if (needTick && !wheelBusy) {
                wheelTickRefresh();
            }
        }, 1000);
    }

    wheelLayout();
})();
</script>
