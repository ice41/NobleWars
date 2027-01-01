<style>
    .winter-event-wrapper { position: relative; font-family: Verdana, Arial, Helvetica, sans-serif; min-height: 810px; min-width: 1000px; padding: 0; overflow: hidden; background: #0b1a26 url('graphic/events/winter/background.webp') no-repeat center top; background-size: cover; }
    /* Fundo alinhado com a área de 1000x810 do conteúdo (a cena e o painel dos presentes
       têm de ficar na mesma posição, senão aparece a zona transparente do cenário). */
    .winter-bg-base { position: absolute; top: 0; left: 50%; width: 1000px; height: 810px; margin-left: -500px; background: url('graphic/events/winter/background.webp') no-repeat center top; background-size: 1000px 810px; z-index: 0; pointer-events: none; }
    .winter-bg-scenery { position: absolute; top: 0; left: 50%; width: 1000px; height: 810px; margin-left: -500px; background: url('graphic/events/winter/background_scenery.webp') no-repeat center top; background-size: 1000px 810px; z-index: 1; pointer-events: none; }
    .winter-content { position: relative; z-index: 2; width: 1000px; height: 810px; margin: 0 auto; }
    .winter-cycle-time { position: absolute; top: 2px; right: 55px; color: #f5e1bc; font-size: 16px; font-weight: bold; z-index: 20; text-shadow: 1px 1px 2px #000; }
    .winter-event-help { position: absolute; top: 7px; right: 7px; width: 32px; height: 32px; z-index: 20; }
    .winter-event-help img { width: 32px; height: 32px; }
    .winter-header { position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 700px; z-index: 5; }
    .winter-header img.banner { width: 100%; display: block; }
    .winter-header-title { position: absolute; top: 22px; left: 50%; transform: translateX(-50%); font-size: 26px; font-weight: bold; color: #fff; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8), -1px -1px 0 #1b4a6b, 1px -1px 0 #1b4a6b, -1px 1px 0 #1b4a6b, 1px 1px 0 #1b4a6b; letter-spacing: 1px; pointer-events: none; }
    .winter-counters { position: absolute; bottom: 45px; left: 50%; transform: translateX(-50%); display: flex; justify-content: center; gap: 8px; width: 70%; pointer-events: none; }
    .winter-counter { flex: 1; text-align: center; color: #5a3a0a; font-weight: bold; font-size: 12px; padding: 2px 4px; display: flex; align-items: center; justify-content: center; gap: 4px; white-space: nowrap; overflow: hidden; pointer-events: all; }
    .winter-counter img { height: 18px; flex-shrink: 0; }
    .winter-grid-bg { width: 518px; height: 648px; position: absolute; top: 164px; left: 358px; z-index: 10; pointer-events: none; }
    .winter-grid-bg img { width: 100%; height: 100%; }
    .winter-grid { width: 497px; height: 616px; position: absolute; top: 196px; left: 370px; z-index: 15; overflow: hidden; }
    .winter-box { width: 124px; height: 123px; padding: 8px; float: left; position: relative; cursor: pointer; box-sizing: border-box; }
    .winter-box.no-points { cursor: not-allowed; }
    .winter-box.opened { cursor: default; }
    .winter-box img.box-bg { position: absolute; left: 8px; top: 10px; width: 108px; height: 103px; object-fit: fill; transition: filter 0.15s; }
    .winter-box:hover:not(.opened):not(.no-points) img.box-bg { filter: brightness(1.15); }
    .winter-box.opened img.box-bg { opacity: 0.4; }
    .winter-box-reveal { position: absolute; left: 8px; top: 10px; width: 108px; height: 103px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: white; font-size: 10px; font-weight: bold; padding: 4px; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8); box-sizing: border-box; }
    .winter-box-reveal img { width: 48px; height: 48px; margin-bottom: 5px; }
    .winter-points-display { position: absolute; bottom: 10px; left: 13px; right: auto; z-index: 20; background: rgba(240, 248, 255, 0.92); border: 2px solid #6fa8c8; border-radius: 5px; padding: 6px 12px; font-weight: bold; font-size: 14px; color: #17384d; display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .winter-msg-container { position: absolute; top: 164px; left: 370px; width: 497px; z-index: 30; }
    .winter-msg { margin-bottom: 10px; padding: 8px 12px; border-radius: 4px; font-weight: bold; font-size: 13px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); }
    .winter-msg.success { background: #e0ffe0; border: 1px solid #27ae60; color: #1a7a40; }
    .winter-msg.error { background: #ffe0e0; border: 1px solid #c0392b; color: #922b21; }
    .winter-reset-container { position: absolute; bottom: 8px; right: 8px; width: 240px; height: 115px; display: flex; align-items: center; justify-content: center; }
    .winter-btn-reset { background: linear-gradient(to bottom, #3c7fa6, #235673); border: 1px solid #17384d; color: white; padding: 10px 18px; border-radius: 5px; font-size: 13px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5); }
    .winter-btn-reset:hover { filter: brightness(1.1); }
    .winter-modal-overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.65); z-index: 10000; display: flex; align-items: center; justify-content: center; }
    .winter-modal-overlay.hidden { display: none; }
    .winter-modal { background: #eef6fb; border: 4px solid #6fa8c8; border-radius: 8px; padding: 22px 28px; min-width: 320px; max-width: 440px; text-align: center; box-shadow: 0 5px 30px rgba(0, 0, 0, 0.5); color: #17384d; position: relative; }
    .winter-modal h3 { margin: 0 0 10px 0; font-size: 18px; }
    .winter-modal p { margin: 0 0 18px 0; font-size: 13px; line-height: 1.5; }
    .winter-modal .close { position: absolute; top: 6px; right: 10px; background: none; border: 0; font-size: 22px; line-height: 1; color: #235673; cursor: pointer; }
    .winter-modal-btns { display: flex; gap: 10px; justify-content: center; }
    .winter-btn-confirm { background: linear-gradient(to bottom, #3c7fa6, #235673); border: 1px solid #17384d; color: white; padding: 8px 22px; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: bold; }
    .winter-btn-cancel { background: linear-gradient(to bottom, #7f8c8d, #636e72); border: 1px solid #454d4f; color: white; padding: 8px 22px; border-radius: 5px; cursor: pointer; font-size: 14px; }
</style>

<div id="winter-app" class="winter-event-wrapper">
    <div class="winter-bg-base"></div>
    <div class="winter-bg-scenery"></div>
    <div class="winter-content">

        <div class="winter-cycle-time" id="winter-end-countdown">00:00:00</div>

        <div class="winter-event-help">
            <a href="#" id="winter-help-btn" title="<?= htmlspecialchars(__('screens.event_winter.help', 'Ajuda')) ?>">
                <img src="graphic/icons/questionmark.png" alt="?">
            </a>
        </div>

        <div class="winter-header">
            <img src="graphic/events/winter/banner.webp" alt="<?= htmlspecialchars($title) ?>" class="banner">
            <div class="winter-header-title"><?= htmlspecialchars($title) ?></div>
            <div class="winter-counters">
                <div class="winter-counter">
                    <img src="graphic/events/winter/item_4003.webp" alt="">
                    <?= (int) $points ?> <?= $points !== 1 ? __('screens.event_winter.points_plural', 'pontos') : __('screens.event_winter.point_singular', 'ponto') ?>
                </div>
                <div class="winter-counter">
                    <img src="graphic/events/winter/item_4002.webp" alt="">
                    <?= count($opened_boxes) ?>/<?= (int) $total_boxes ?>
                </div>
                <div class="winter-counter" style="position: relative; right: 13px;">
                    <img src="graphic/events/winter/item_4004.webp" alt="">
                    <div style="display: flex; flex-direction: column; align-items: center; line-height: 1.1; margin-top: 2px;">
                        <span><?= $end_timestamp ? date('d.m.Y', $end_timestamp) : htmlspecialchars($end_date_str) ?></span>
                        <span><?= $end_timestamp ? date('H:i', $end_timestamp) : '' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="winter-msg-container">
            <div class="winter-msg" id="winter-msg" style="display:none;"></div>
        </div>

        <div class="winter-grid-bg">
            <img src="graphic/events/winter/background_gifts.webp" alt="">
        </div>

        <div class="winter-grid">
            <?php foreach (range(1, (int) $total_boxes) as $boxId):
                $isOpened = in_array($boxId, $opened_boxes, true);
                $canOpen = !$isOpened && $points > 0;
                $boxClass = $isOpened ? 'opened' : ($points <= 0 ? 'no-points' : '');
                ?>
                <div class="winter-box <?= $boxClass ?>" id="winter-box-<?= $boxId ?>"
                    <?php if ($canOpen): ?>onclick="winterConfirmOpen(<?= $boxId ?>)"<?php endif; ?>
                    title="<?= $isOpened ? htmlspecialchars($boxes[$boxId]['label']) : '' ?>">
                    <img class="box-bg" src="graphic/events/winter/door.png" alt="">
                    <?php if ($isOpened): ?>
                        <div class="winter-box-reveal">
                            <img src="graphic/new/inventory/<?= htmlspecialchars($boxes[$boxId]['img']) ?>" alt="">
                            <?= htmlspecialchars($boxes[$boxId]['label']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="winter-reset-container">
                <button type="button" class="winter-btn-reset" id="winter-reset-btn">
                    <?= __('screens.event_winter.reset_btn', 'Reiniciar tabuleiro') ?>
                    <?php if ((int) $reset_cost > 0): ?>
                        <img src="graphic/new/premium/coinbag_15x15.png" alt="PP" title="<?= htmlspecialchars(__('screens.event_winter.reset_text', 'Queres reiniciar o tabuleiro por {cost} pontos premium?')) ?>" style="height:14px;">
                        <span><?= (int) $reset_cost ?></span>
                    <?php endif; ?>
                </button>
            </div>
        </div>

        <div class="winter-points-display">
            <div>❄ <?= (int) $points ?> <?= $points !== 1 ? __('screens.event_winter.points_available_plural', 'pontos disponíveis') : __('screens.event_winter.point_available_singular', 'ponto disponível') ?></div>
            <div style="font-size: 11px; font-weight: normal; color: #235673;">
                <?= __('screens.event_winter.next_point_in', 'Próximo ponto em') ?>:
                <strong id="winter-point-timer" data-seconds="<?= (int) $next_point_seconds ?>">00:00</strong>
            </div>
        </div>

        <div class="winter-modal-overlay hidden" id="winter-open-modal">
            <div class="winter-modal">
                <button type="button" class="close" onclick="winterCloseModals()">&times;</button>
                <h3><?= htmlspecialchars(__('screens.event_winter.modal_title', 'Abrir presente')) ?></h3>
                <p><?= htmlspecialchars(__('screens.event_winter.modal_text', 'Tens a certeza que queres usar 1 ponto para abrir este presente?')) ?></p>
                <div class="winter-modal-btns">
                    <button type="button" class="winter-btn-confirm" id="winter-open-confirm">✓ <?= htmlspecialchars(__('screens.event_winter.btn_open', 'Abrir')) ?></button>
                    <button type="button" class="winter-btn-cancel" onclick="winterCloseModals()">✗ <?= htmlspecialchars(__('screens.event_winter.btn_cancel', 'Cancelar')) ?></button>
                </div>
            </div>
        </div>

        <div class="winter-modal-overlay hidden" id="winter-reset-modal">
            <div class="winter-modal">
                <button type="button" class="close" onclick="winterCloseModals()">&times;</button>
                <h3><?= htmlspecialchars(__('screens.event_winter.reset_btn', 'Reiniciar tabuleiro')) ?></h3>
                <p><?= htmlspecialchars(str_replace('{cost}', (string) $reset_cost, __('screens.event_winter.reset_text', 'Queres reiniciar o tabuleiro por {cost} pontos premium?'))) ?></p>
                <div class="winter-modal-btns">
                    <button type="button" class="winter-btn-confirm" id="winter-reset-confirm">✓ <?= htmlspecialchars(__('screens.event_winter.btn_confirm', 'Confirmar')) ?></button>
                    <button type="button" class="winter-btn-cancel" onclick="winterCloseModals()">✗ <?= htmlspecialchars(__('screens.event_winter.btn_cancel', 'Cancelar')) ?></button>
                </div>
            </div>
        </div>

        <div class="winter-modal-overlay hidden" id="winter-help-modal">
            <div class="winter-modal">
                <button type="button" class="close" onclick="winterCloseModals()">&times;</button>
                <h3><?= htmlspecialchars($title) ?></h3>
                <p><?= htmlspecialchars(__('screens.event_winter.help_text', 'Abre os presentes de Inverno com os teus pontos. Cada presente dá um item que fica no teu inventário. Ganhas 1 ponto a cada 20 minutos. Quando abrires todos os presentes o tabuleiro reinicia.')) ?></p>
                <p><?= htmlspecialchars(__('screens.event_winter.ends', 'Termina em')) ?> <strong><?= htmlspecialchars($end_date_str) ?></strong>.</p>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var winterUrl = <?= json_encode('game.php?village=' . (int) ($village['id'] ?? 0) . '&screen=event_winter') ?>;
    var winterCsrf = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
    var winterErrText = <?= json_encode(__('screens.event_winter.err_generic', 'Ocorreu um erro.')) ?>;
    var winterBusy = false;
    var winterTickBusy = false;
    var winterNextSec = <?= (int) $next_point_seconds ?>;
    var winterEndTs = <?= (int) $end_timestamp ?>;
    var winterPendingBox = 0;

    function winterPad(n) { return (n < 10 ? '0' : '') + n; }

    function winterShowMsg(msg, ok) {
        if (!msg) { return; }
        if (window.nwMessage && window.nwMessage(msg, ok, 5000)) { return; }
        var $box = $('#winter-msg');
        if (!$box.length) { return; }
        $box.toggleClass('success', !!ok).toggleClass('error', !ok).text(msg).show();
    }

    function winterReplaceApp(html, nextSeconds) {
        var $tmp = $('<div>').html(html || '');
        var $newApp = $tmp.find('#winter-app').first();
        if ($newApp.length) {
            $('#winter-app').replaceWith($newApp);
        }
        var $pt = $('#winter-point-timer');
        if (typeof nextSeconds !== 'undefined' && nextSeconds !== null) {
            winterNextSec = parseInt(nextSeconds, 10) || 0;
        } else if ($pt.length) {
            winterNextSec = parseInt($pt.attr('data-seconds'), 10) || 0;
        }
        winterBindTimers();
    }

    function winterPost(data, done) {
        data.csrf_token = winterCsrf;
        $.post(winterUrl, data, null, 'json').done(function (res) {
            done(res);
        }).fail(function () {
            done(null);
        });
    }

    window.winterCloseModals = function () {
        $('#winter-open-modal, #winter-reset-modal, #winter-help-modal').addClass('hidden');
    };

    window.winterConfirmOpen = function (boxId) {
        winterPendingBox = boxId;
        $('#winter-open-modal').removeClass('hidden');
    };

    function winterAction(data) {
        if (winterBusy) { return; }
        winterBusy = true;
        winterPost(data, function (res) {
            winterBusy = false;
            if (!res) {
                winterShowMsg(winterErrText, false);
                return;
            }
            if (res.html) { winterReplaceApp(res.html, res.next_point_seconds); }
            winterShowMsg(res.success ? (res.message || '') : (res.error || winterErrText), !!res.success);
        });
    }

    $(document).on('click', '#winter-open-confirm', function () {
        winterCloseModals();
        if (winterPendingBox > 0) {
            winterAction({ ajax_action: 'open_box', box: winterPendingBox });
        }
    });
    $(document).on('click', '#winter-reset-btn', function () {
        $('#winter-reset-modal').removeClass('hidden');
    });
    $(document).on('click', '#winter-reset-confirm', function () {
        winterCloseModals();
        winterAction({ ajax_action: 'reset_board' });
    });
    $(document).on('click', '#winter-help-btn', function (e) {
        e.preventDefault();
        $('#winter-help-modal').removeClass('hidden');
    });
    $(document).on('click', '.winter-modal-overlay', function (e) {
        if (e.target === this) { winterCloseModals(); }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') { winterCloseModals(); }
    });

    function winterTick() {
        if (winterTickBusy || winterBusy) { return; }
        winterTickBusy = true;
        winterPost({ ajax_action: 'tick' }, function (res) {
            winterTickBusy = false;
            if (res && res.success && res.html) { winterReplaceApp(res.html, res.next_point_seconds); }
        });
    }

    function winterBindTimers() {
        var endEl = document.getElementById('winter-end-countdown');
        var pointEl = document.getElementById('winter-point-timer');
        if (endEl) {
            var diff = winterEndTs - Math.floor(Date.now() / 1000);
            if (diff <= 0) {
                endEl.textContent = '00:00:00';
            } else {
                var h = Math.floor(diff / 3600), m = Math.floor((diff % 3600) / 60), s = diff % 60;
                endEl.textContent = winterPad(h) + ':' + winterPad(m) + ':' + winterPad(s);
            }
        }
        if (pointEl) {
            var mm = Math.floor(Math.max(0, winterNextSec) / 60);
            var ss = Math.max(0, winterNextSec) % 60;
            pointEl.textContent = winterPad(mm) + ':' + winterPad(ss);
        }
    }

    if (!window.winterTimerStarted) {
        window.winterTimerStarted = true;
        setInterval(function () {
            if (winterNextSec > 0) {
                winterNextSec--;
                var pointEl = document.getElementById('winter-point-timer');
                if (pointEl) {
                    pointEl.textContent = winterPad(Math.floor(winterNextSec / 60)) + ':' + winterPad(winterNextSec % 60);
                }
                if (winterNextSec <= 0) {
                    winterTick();
                }
            }
            var endEl = document.getElementById('winter-end-countdown');
            if (endEl && winterEndTs > 0) {
                var diff = winterEndTs - Math.floor(Date.now() / 1000);
                if (diff <= 0) {
                    endEl.textContent = '00:00:00';
                } else {
                    endEl.textContent = winterPad(Math.floor(diff / 3600)) + ':' + winterPad(Math.floor((diff % 3600) / 60)) + ':' + winterPad(diff % 60);
                }
            }
        }, 1000);
    }

    window.winterTimerRefresh = function (sec) {
        winterNextSec = parseInt(sec, 10) || 0;
        winterBindTimers();
    };

    winterBindTimers();
})();
</script>
