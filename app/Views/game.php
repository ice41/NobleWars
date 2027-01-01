<?php
// Helper para formatar números
if (!function_exists('format_number')) {
    function format_number($number)
    {
        return number_format($number, 0, ',', '.');
    }
}

// Valores padrão para evitar erros
$village = $village ?? [];
$user = $user ?? [];
$screen = $screen ?? 'welcome';
$mode = $mode ?? null;
$serverid = $server ?? 1;
$hkey = $hkey ?? 'hkey_dummy';
$premium = $premium ?? false;
$conta = $conta ?? 0;
$load_msec = $load_msec ?? 0;
$servertime = $servertime ?? date('H:i:s');
$wood_per_hour = $wood_per_hour ?? 0;
$stone_per_hour = $stone_per_hour ?? 0;
$iron_per_hour = $iron_per_hour ?? 0;
$max_storage = $max_storage ?? 0;
$max_bh = $max_bh ?? 0;
$pop_current = $village['r_bh'] ?? 0;
$wood_s = $wood_s ?? 0;
$stone_s = $stone_s ?? 0;
$iron_s = $iron_s ?? 0;

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <title><?= htmlspecialchars((string) ($village['name'] ?? __('common.game_village')), ENT_QUOTES, 'UTF-8') ?> (<?= $village['x'] ?? 0 ?>|<?= $village['y'] ?? 0 ?>) -
        <?= __('common.game_name') ?> - <?= __('common.game_world') ?>
        <?= $serverid ?>
    </title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link id="favicon" rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <?php if (!in_array($ingame_theme ?? 'classic', ['classic', 'new'])): ?>
        <?php
        $googleFontsUrl = "https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600;700&family=MedievalSharp&family=Outfit:wght@300;400;600;700&display=swap";
        ?>
        <link rel="preload" as="style" href="<?= $googleFontsUrl ?>">
        <link rel="stylesheet" href="<?= $googleFontsUrl ?>" media="print" onload="this.media='all'">
        <noscript><link rel="stylesheet" href="<?= $googleFontsUrl ?>"></noscript>
    <?php endif; ?>
    <?php if (isset($user['css'])): ?>
        <link rel="stylesheet" type="text/css" href="<?= $user['css'] ?>" />
    <?php endif; ?>
    <?php
    $assetVersion = function ($path) {
        $absPath = __DIR__ . '/../../public/' . $path;
        $v = file_exists($absPath) ? filemtime($absPath) : '1';
        return $path . '?v=' . $v;
    };
    ?>
    <link rel="stylesheet" type="text/css" href="<?= $assetVersion('css/game_new.css') ?>" />
    <?php
    $themeCode = $ingame_theme ?? 'classic';
    if ($themeCode !== 'classic' && $themeCode !== 'new') {
        $themeStylePath = "css/game_{$themeCode}.css";
        if (file_exists(__DIR__ . '/../../public/' . $themeStylePath)) {
            ?>
            <link rel="stylesheet" type="text/css" href="<?= $assetVersion($themeStylePath) ?>" />
            <?php
        }
    }
    ?>


    <!-- Preconnect to external origins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php if ($screen !== 'map_s'): ?>
        <script src="<?= $assetVersion('js/game_combined.js') ?>" type="text/javascript"></script>
        <script src="<?= $assetVersion('js/jquery-ui.js') ?>" type="text/javascript"></script>
        <script src="<?= $assetVersion('js/core_combined.js') ?>" type="text/javascript"></script>
    <?php endif; ?>

    <?php if ($screen === 'map'): ?>
        <link rel="stylesheet" type="text/css" href="css/map.css" />
        <script type="text/javascript" src="<?= $assetVersion('js/map_classic_combined.js') ?>"></script>
    <?php endif; ?>

    <style type="text/css">
        .game-announcement {
            margin: 10px 0;
            padding: 12px 15px;
            border-radius: 4px;
            font-family: Verdana, Arial, sans-serif;
            position: relative;
            display: none;
        }

        .game-announcement .close-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: transparent;
            border: none;
            color: #666;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            border-radius: 3px;
            transition: all 0.2s;
        }

        .game-announcement .content-container {
            display: flex;
            align-items: center;
            padding-right: 30px;
        }

        .game-announcement .icon-container {
            font-size: 20px;
            margin-right: 12px;
        }

        .game-announcement .text-container {
            flex: 1;
        }

        .game-announcement .announcement-title {
            color: #333;
            font-size: 13px;
        }

        .game-announcement .announcement-message {
            margin: 5px 0 0 0;
            color: #555;
            font-size: 12px;
            line-height: 1.4;
        }
    </style>

    <script type="text/javascript">
        // Kill-switch for Google Analytics (private server - GA not needed here).
        // game.js and game_old.js contain legacy code that tries to inject a <script src="http://www.google-analytics.com/ga.js">
        // which is blocked by the Content Security Policy and pollutes the console.
        // We intercept document.createElement to silently swallow that injection before it happens.
        (function () {
            // 1. Stub out _gaq so push() calls in game.js don't throw ReferenceErrors.
            var _noop = { push: function () { } };
            try { Object.defineProperty(window, '_gaq', { value: _noop, writable: true }); }
            catch (e) { window._gaq = _noop; }

            // 2. Wrap document.createElement to intercept the GA <script> element.
            var _origCreate = document.createElement.bind(document);
            document.createElement = function (tag) {
                var el = _origCreate(tag);
                if (typeof tag === 'string' && tag.toLowerCase() === 'script') {
                    // Shadow the src setter so GA url is swallowed silently.
                    var _src = '';
                    Object.defineProperty(el, 'src', {
                        get: function () { return _src; },
                        set: function (val) {
                            if (typeof val === 'string' && val.indexOf('google-analytics.com/ga.js') !== -1) {
                                return; // Swallow — never set src, never appended to DOM
                            }
                            _src = val;
                            el.setAttribute('src', val);
                        },
                        configurable: true
                    });
                }
                return el;
            };
        })();
    </script>
    <?php if ($screen === 'map_s'): ?>
        <script type="text/javascript" src="<?= $assetVersion('js/game_combined.js') ?>"></script>
        <script type="text/javascript" src="<?= $assetVersion('js/jquery-ui.js') ?>"></script>
        <script type="text/javascript" src="<?= $assetVersion('js/core_combined.js') ?>"></script>
    <?php endif; ?>

    <?php if ($screen === 'overview'): ?>
        <link rel="stylesheet" type="text/css" href="<?= $assetVersion('css/overniew.css') ?>" />
    <?php endif; ?>

    <script type="text/javascript">
        //<![CDATA[
        var sds = false;
        var image_base = "graphic/";
        var mobile = false;
        var mobile_on_normal = false;
        var premium = <?= $premium ? 'true' : 'false' ?>;

        // CSRF token for all AJAX POST requests
        var csrf_token = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;

        // O GameController exige o token em TODOS os POST. Varios ecras (mapa,
        // confirmacao de ataque, mercado...) fazem AJAX sem o enviar, e nesse
        // caso o servidor devolve 403 em texto simples -> o JS mostra
        // "Erro de comunicacao no servidor". Injeta-se aqui, uma unica vez.
        (function () {
            if (!csrf_token) { return; }
            function sameOrigin(url) {
                return !/^https?:\/\//i.test(url) || url.indexOf(location.origin) === 0;
            }
            if (window.fetch) {
                var origFetch = window.fetch;
                window.fetch = function (input, init) {
                    try {
                        var url = (typeof input === 'string') ? input : ((input && input.url) || '');
                        var method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                        if (method === 'POST' && sameOrigin(url)) {
                            init = init || {};
                            var headers = new Headers(init.headers || undefined);
                            if (!headers.has('X-CSRF-Token')) {
                                headers.set('X-CSRF-Token', csrf_token);
                            }
                            init.headers = headers;
                        }
                    } catch (e) { /* nunca bloquear o pedido */ }
                    return origFetch.call(this, input, init);
                };
            }
            var origOpen = XMLHttpRequest.prototype.open;
            var origSend = XMLHttpRequest.prototype.send;
            XMLHttpRequest.prototype.open = function (method, url) {
                this.__csrfMethod = String(method || 'GET').toUpperCase();
                this.__csrfUrl = String(url || '');
                return origOpen.apply(this, arguments);
            };
            XMLHttpRequest.prototype.send = function () {
                try {
                    if (this.__csrfMethod === 'POST' && sameOrigin(this.__csrfUrl)) {
                        this.setRequestHeader('X-CSRF-Token', csrf_token);
                    }
                } catch (e) { /* header ja definido */ }
                return origSend.apply(this, arguments);
            };

            // Formularios HTML method=POST (ex.: mudar tema, idioma, opcoes)
            // tambem precisam do token CSRF: injecta-se no momento do submit.
            document.addEventListener('submit', function (ev) {
                try {
                    var form = ev.target;
                    if (!form || String(form.method || '').toLowerCase() !== 'post') { return; }
                    var action = form.getAttribute('action') || '';
                    if (action && !sameOrigin(action)) { return; }
                    var existing = form.querySelector('input[name="csrf_token"]');
                    if (!existing) {
                        existing = document.createElement('input');
                        existing.type = 'hidden';
                        existing.name = 'csrf_token';
                        form.appendChild(existing);
                    }
                    if (!existing.value) { existing.value = csrf_token; }
                } catch (e) { /* nunca bloquear o envio */ }
            }, true);
        })();


        var game_data = {
            "player": {
                "id": "<?= $user['id'] ?? 0 ?>",
                "name": <?= json_encode($user['username'] ?? 'Guest', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                "ally_id": "<?= $user['ally'] ?? 0 ?>",
                "villages": "<?= $user['villages'] ?? 0 ?>",
                "points": "<?= $user['points'] ?? 0 ?>",
                "rank": "<?= $user['rank'] ?? 0 ?>",
                "incomings": "<?= $user['attacks'] ?? 0 ?>",
                "sitter_id": "0",
                "quest_progress": "0",
                "premium": <?= $premium ? 'true' : 'false' ?>,
                "admin": <?= ($user['admin'] ?? 0) === 0 ? 'true' : 'false' ?>,
                "account_manager": true,
                "farm_manager": true
            },
            "nav": { "parent": 2 },
            "village": {
                "id": <?= $village['id'] ?? 0 ?>,
                "name": <?= json_encode($village['name'] ?? 'Village', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                "coord": "<?= $village['x'] ?? 0 ?>|<?= $village['y'] ?? 0 ?>",
                "con": "K<?= $village['continent'] ?? 0 ?>",
                "bonus": <?= $village['bonus'] ?? 0 ?>,
                "group": "<?= $village['group'] ?? 'all' ?>",
                "res": [<?= $village['r_wood'] ?? 0 ?>, <?= $wood_s ?>, <?= $village['r_stone'] ?? 0 ?>, <?= $stone_s ?>, <?= $village['r_iron'] ?? 0 ?>, <?= $iron_s ?>, "<?= $max_storage ?>", "<?= $pop_current ?>", "<?= $max_bh ?>"],
                "buildings": {
                    "main": "<?= $village['main'] ?? 0 ?>",
                    "farm": "<?= $village['farm'] ?? 0 ?>",
                    "storage": "<?= $village['storage'] ?? 0 ?>",
                    "place": "<?= $village['place'] ?? 0 ?>",
                    "barracks": "<?= $village['barracks'] ?? 0 ?>",
                    "church": "<?= $village['church'] ?? 0 ?>",
                    "smith": "<?= $village['smith'] ?? 0 ?>",
                    "wood": "<?= $village['wood'] ?? 0 ?>",
                    "stone": "<?= $village['stone'] ?? 0 ?>",
                    "iron": "<?= $village['iron'] ?? 0 ?>",
                    "market": "<?= $village['market'] ?? 0 ?>",
                    "stable": "<?= $village['stable'] ?? 0 ?>",
                    "wall": "<?= $village['wall'] ?? 0 ?>",
                    "garage": "<?= $village['garage'] ?? 0 ?>",
                    "hide": "<?= $village['hide'] ?? 0 ?>",
                    "snob": "<?= $village['snob'] ?? 0 ?>",
                    "statue": "<?= $village['statue'] ?? 0 ?>"
                },
                "link_base": "game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=",
                "link_base_pure": "game.php?village=<?= $village['id'] ?? 0 ?>&screen=",
                "csrf": "<?= $hkey ?>",
                "world": "mundo<?= $serverid ?>",
                "market": "mundo",
                "RTL": false,
                "version": "18588 8.1",
                "majorVersion": "8.1",
                "screen": "<?= $screen ?>",
                "mode": <?= !empty($mode) ? "'$mode'" : 'null' ?>,
                "device": "desktop"
            }
        };

        window.addEventListener('DOMContentLoaded', function() {
        UI.AutoComplete.url = 'game.php?village=<?= $village['id'] ?? 0 ?>&ajaxaction=autocomplete&h=2223&screen=api';
        ScriptAPI.url = 'game.php?village=<?= $village['id'] ?? 0 ?>&ajax=save_script&screen=api';
        ScriptAPI.version = parseFloat(game_data.majorVersion);

        var userCSS = false;
        var isIE7 = false;
        var topmenuIsAlwaysVisible = false;

        // Mostra avisos (erro/sucesso) como autoHideBox em todo o motor.
        window.nwMessage = function (msg, ok, delay) {
            if (msg === undefined || msg === null || msg === '') { return false; }
            delay = delay || 5000;
            var safe = $('<div>').text(String(msg)).html();
            if (window.UI && typeof UI.InfoMessage === 'function') {
                if (ok) { UI.SuccessMessage(safe, delay); } else { UI.ErrorMessage(safe, delay); }
                return true;
            }
            return false;
        };

        // Converte avisos impressos no ecra (error/success) em autoHideBox.
        window.nwAutoHideFlash = function () {
            if (!window.UI || typeof UI.InfoMessage !== 'function') { return; }
            var sel = [
                '.error_box', '.success_box', '.success',
                'div.error', 'p.error', 'font.error', 'span.error', 'h2.error', 'h3.error',
                'div.text-red[style*="font-size"]', 'div.text-red.bold',
                '.barricade-msg', '.cave-msg', '.monster-msg', '.paladin-msg', '.spring-msg',
                '.catapult-msg', '.wheel-msg', '.winter-msg', '.horse-race-msg', '.horde-msg'
            ];
            var errs = [], oks = [];
            $('#content_value').find(sel.join(',')).each(function () {
                var $el = $(this);
                if ($el.is('#wheel-ajax-msg, #winter-msg, #catapult-ajax-msg, #monster-ajax-msg, .paladin-ajax-msg, .monster-ajax-msg, .catapult-ajax-msg')) { return; }
                if ($el.parentsUntil('#content_value').filter('table, center, a, form').length) { return; }
                if ($el.find('table, form, a, img, ul, ol, input, button, h1, h2, h3, h4').length) { return; }
                var txt = $.trim($el.text());
                if (!txt) { return; }
                var isErr = $el.hasClass('error') || $el.hasClass('err') || $el.hasClass('error_box') || $el.hasClass('text-red');
                var isOk = $el.hasClass('success') || $el.hasClass('success_box') || $el.hasClass('ok') || $el.hasClass('spring-msg') || (!isErr && ($el.hasClass('barricade-msg') || $el.hasClass('cave-msg') || $el.hasClass('monster-msg')));
                if (isErr) { errs.push(txt); } else { oks.push(txt); }
                $el.remove();
            });
            if (errs.length) { window.nwMessage(errs.join(' \u2022 '), false, 6000); }
            if (oks.length) { window.nwMessage(oks.join(' \u2022 '), true, 5000); }
        };

        $(function () { if (document.location.hash === "#questcomplete") UI.SuccessMessage("<?= __('common.game_quest_complete') ?>", 3000); });
        $(function () { if (document.location.hash === "#conta") UI.SuccessMessage("<?= sprintf(__('common.game_players_on_world'), $serverid, $conta) ?>", 5000); });
        $(function () { if (document.location.hash === "#admin") { <?php if (($user['admin'] ?? 0) === 0): ?>UI.SuccessMessage("<?= __('common.game_admin_panel_enter') ?>", 10000); <?php else: ?> UI.ErrorMessage("<?= __('common.game_no_admin_rank') ?>", 10000); <?php endif; ?> } });

        VillageContext._urls.overview = 'game.php?village=__village__&screen=overview';
        VillageContext._urls.info = 'game.php?village=<?= $village['id'] ?? 0 ?>&id=__village__&screen=info_village';
        VillageContext._urls.fav = 'game.php?village=<?= $village['id'] ?? 0 ?>&id=__village__&ajaxaction=add_target&h=f7ef&json=1&screen=info_village';
        VillageContext._urls.unfav = 'game.php?village=<?= $village['id'] ?? 0 ?>&id=__village__&ajaxaction=del_target&h=f7ef&json=1&screen=info_village';
        VillageContext._urls.claim = 'game.php?village=<?= $village['id'] ?? 0 ?>&id=__village__&ajaxaction=toggle_reserve_village&h=f7ef&json=1&screen=info_village';
        VillageContext._urls.market = 'game.php?village=<?= $village['id'] ?? 0 ?>&mode=send&target=__village__&screen=market&mode=other_offer';
        VillageContext._urls.place = 'game.php?village=<?= $village['id'] ?? 0 ?>&target=__village__&screen=place';
        VillageContext._urls.recruit = 'game.php?village=__village__&screen=train';
        VillageContext._urls.map = 'game.php?village=<?= $village['id'] ?? 0 ?>&id=__village__&screen=map';
        VillageContext._urls.unclaim = VillageContext._urls.claim;

        $(document).ready(function () {
            UI.ToolTip($('.group_tooltip'), { delay: 1000 });
            VillageContext.init();
            window.nwAutoHideFlash();
        });
        });
        //]]>
    </script>



    <style type="text/css">
        /* force posts in the forum to obey to maximum width set in the settings */
        #forum_box .text {
            width: 950px;
            word-wrap: break-word;
        }

        .arrowLeft:hover,
        .arrowRight:hover {
            background-position: center center !important;
        }
    </style>
</head>


<body id="ds_body" class="scrollableMenu theme-<?= htmlspecialchars($ingame_theme ?? 'classic') ?>">

    <div class="top_bar">
        <div class="bg_left"> </div>
        <div class="bg_right"></div>
    </div>
    <div class="top_shadow"> </div>
    <div class="top_background"> </div>
    <div class="questlog-container">
        <div class="questlog" id="questlog_new">
            <div class="quest" id="new_quest" onclick="Questlines.showDialog(0, 'main-tab')"></div>
        </div>
    </div>
    <table id="main_layout" cellspacing="0" align="center">
        <tr class="h-48">
            <td class="topbar left"></td>
            <td class="topbar center">
                <div id="topContainer">
                    <table id="topTable" class="text-center" cellspacing="0">
                        <tr>
                            <td class="text-center">
                                <table class="menu nowrap">
                                    <tr id="menu_row">
                                        <!-- <td class="menu-item">
                                            <a
                                                href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=overview_villages">
                                                Geral
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=overview_villages&mode=combined">
                                                            Combinado
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&screen=overview_villages&mode=prod">
                                                            Produção
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;screen=overview_villages&mode=trader">
                                                            Transportes
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;screen=overview_villages&mode=units">
                                                            Unidades
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;screen=overview_villages&mode=commands">
                                                            Comandos
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;screen=overview_villages&mode=buildings">
                                                            Edifícios
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                                                                    <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                     </td>
                                                 </tr>
                                             </table>
                                         </td> -->
                                         <td class="menu-item <?= $screen === 'overview' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=overview">
                                                <img src="graphic/icons/overview.webp" class="v-align-middle" width="16" height="16" alt="" decoding="async">
                                                <?= __('screens.menu.overview') ?>
                                            </a>
                                        </td>
                                        <td class="menu-item <?= $screen === 'map' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=map">
                                                <img src="graphic/icons/map2.webp" class="v-align-middle" width="16" height="16" alt="" decoding="async">
                                                <?= __('screens.menu.map') ?>
                                            </a>
                                        </td>
                                        <?php
                                        // Fallback: compute unread report counts in the view when the core
                                        // controller does not provide them (older core on the server).
                                        if (!isset($report_unread) || !isset($report_unread_total)) {
                                            $reportUnread = ['all' => 0, 'attack' => 0, 'defense' => 0, 'support' => 0, 'trade' => 0, 'other' => 0];
                                            $reportUnreadTotal = 0;
                                            try {
                                                $reportDbName = $config['db_name'] ?? null;
                                                if ($reportDbName) {
                                                    $reportDb = \App\Core\Database::getInstance($reportDbName, $config['db_host'] ?? null, $config['db_user'] ?? null, $config['db_pw'] ?? null);
                                                    $reportRows = $reportDb->fetchAll(
                                                        "SELECT in_group, COUNT(*) as cnt FROM reports WHERE receiver_userid = ? AND is_new = 1 GROUP BY in_group",
                                                        [$user['id'] ?? 0]
                                                    );
                                                    foreach ($reportRows as $reportRow) {
                                                        $cnt = (int) ($reportRow['cnt'] ?? 0);
                                                        $group = $reportRow['in_group'] ?? '';
                                                        if ($group === '') {
                                                            $group = 'other';
                                                        }
                                                        $reportUnreadTotal += $cnt;
                                                        if (isset($reportUnread[$group])) {
                                                            $reportUnread[$group] += $cnt;
                                                        } else {
                                                            $reportUnread[$group] = $cnt;
                                                        }
                                                    }
                                                    $reportUnread['all'] = $reportUnreadTotal;
                                                }
                                            } catch (\Exception $e) {
                                                error_log("Error counting unread reports (view): " . $e->getMessage());
                                            }
                                            $report_unread = $reportUnread;
                                            $report_unread_total = $reportUnreadTotal;
                                        }
                                        ?>
                                        <td class="menu-item <?= $screen === 'report' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report">
                                                <?php if (($user['new_report'] ?? 0) === 1): ?>
                                                    <img src="graphic/icons/report.png" class="icon header new_report icon-16"
                                                        title="<?= __('common.game_new_report') ?>">
                                                <?php else: ?>
                                                    <img src="graphic/icons/no_report.png" class="icon-16">
                                                <?php endif; ?>
                                                <?= __('screens.menu.reports') ?>
                                                <?php $reportUnreadTop = (int) ($report_unread_total ?? 0); ?>
                                                <?php if ($reportUnreadTop > 0): ?><span class="report-unread"> (<?= $reportUnreadTop ?>)</span><?php endif; ?>
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report">
                                                            <?= __('screens.menu.reports') ?>
                                                            <?php if ($reportUnreadTop > 0): ?><span class="report-unread"> (<?= $reportUnreadTop ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=all">
                                                            <?= __('screens.menu.all_reports') ?>
                                                            <?php if ($reportUnreadTop > 0): ?><span class="report-unread"> (<?= $reportUnreadTop ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=attack">
                                                            <?= __('screens.menu.attacks') ?>
                                                            <?php $reportUnreadGroup = (int) ($report_unread['attack'] ?? 0); ?>
                                                            <?php if ($reportUnreadGroup > 0): ?><span class="report-unread"> (<?= $reportUnreadGroup ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=defense">
                                                            <?= __('screens.menu.defense') ?>
                                                            <?php $reportUnreadGroup = (int) ($report_unread['defense'] ?? 0); ?>
                                                            <?php if ($reportUnreadGroup > 0): ?><span class="report-unread"> (<?= $reportUnreadGroup ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=support">
                                                            <?= __('screens.menu.support') ?>
                                                            <?php $reportUnreadGroup = (int) ($report_unread['support'] ?? 0); ?>
                                                            <?php if ($reportUnreadGroup > 0): ?><span class="report-unread"> (<?= $reportUnreadGroup ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=trade">
                                                            <?= __('screens.menu.trade') ?>
                                                            <?php $reportUnreadGroup = (int) ($report_unread['trade'] ?? 0); ?>
                                                            <?php if ($reportUnreadGroup > 0): ?><span class="report-unread"> (<?= $reportUnreadGroup ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=report&amp;mode=other">
                                                            <?= __('screens.menu.other') ?>
                                                            <?php $reportUnreadGroup = (int) ($report_unread['other'] ?? 0); ?>
                                                            <?php if ($reportUnreadGroup > 0): ?><span class="report-unread"> (<?= $reportUnreadGroup ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="bottom">
                                                        <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td class="menu-item <?= $screen === 'mail' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail">
                                                <?php
                                                // Fallback: count unread inbox messages in the view when the core
                                                // controller does not provide the value.
                                                if (!isset($mail_unread)) {
                                                    $mail_unread = 0;
                                                    try {
                                                        $mailDbName = $config['db_name'] ?? null;
                                                        if ($mailDbName) {
                                                            $mailDb = \App\Core\Database::getInstance($mailDbName, $config['db_host'] ?? null, $config['db_user'] ?? null, $config['db_pw'] ?? null);
                                                            $mailRow = $mailDb->fetch(
                                                                "SELECT COUNT(*) as cnt FROM mail_in WHERE to_id = ? AND is_archived = 0 AND is_read = 0",
                                                                [$user['id'] ?? 0]
                                                            );
                                                            $mail_unread = (int) ($mailRow['cnt'] ?? 0);
                                                        }
                                                    } catch (\Exception $e) {
                                                        error_log("Error counting unread mail (view): " . $e->getMessage());
                                                    }
                                                }
                                                ?>
                                                <?php if (($user['new_mail'] ?? 0) === 1): ?>
                                                    <img src="graphic/icons/mail.png" class="icon header new_mail v-align-middle"
                                                        title="<?= __('common.menu.new_message') ?>">
                                                <?php else: ?>
                                                    <img src="graphic/icons/no_mail.png" class="v-align-middle">
                                                <?php endif; ?>
                                                <?= __('common.menu.messages') ?>
                                                <?php $mailUnreadTop = (int) ($mail_unread ?? 0); ?>
                                                <?php if ($mailUnreadTop > 0): ?><span class="report-unread"> (<?= $mailUnreadTop ?>)</span><?php endif; ?>
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail">
                                                            <?= __('common.menu.messages') ?>
                                                            <?php if ($mailUnreadTop > 0): ?><span class="report-unread"> (<?= $mailUnreadTop ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;mode=in_ally">
                                                            <?= __('common.menu.collective_messages') ?>
                                                            <?php if ($mailUnreadTop > 0): ?><span class="report-unread"> (<?= $mailUnreadTop ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=mail&amp;mode=new">
                                                            <?= __('common.menu.write_message') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="bottom">
                                                        <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>

                                        <?php if (($config['premium_enabled'] ?? true)): ?>
                                            <?php
                                                $amExpires = $user['account_manager_expires'] ?? null;
                                                $hasAccountManager = !empty($amExpires) && (is_numeric($amExpires) ? (int)$amExpires : strtotime($amExpires)) > time();
                                            ?>
                                            <td>
                                                <a id="manager_icon_farm" class="manager_icon tooltip-delayed farm-assistant-btn"
                                                    href="game.php?village=<?= $village['id'] ?? 0 ?>&screen=am_farm"
                                                    data-title="<?= __('common.menu.farm_assistant') ?>">&nbsp;</a>
                                                <a class="manager_icon tooltip-delayed account-manager-btn<?= $hasAccountManager ? '' : ' manager-inactive' ?>"
                                                    href="game.php?village=<?= $village['id'] ?? 0 ?>&screen=accountmanager&mode=overview"
                                                    data-title="<?= __('common.menu.account_manager') ?>">&nbsp;</a>
                                            </td>
                                        <?php endif; ?>

                                        <td class="menu-item lpad"> </td>
                                        <td class="menu-item" id="topdisplay">
                                            <div class="bg">
                                                <a
                                                    href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ranking">
                                                    <?= __('common.menu.ranking') ?>
                                                </a>
                                                <div class="rank">
                                                    (<?= $user['rank'] ?? 0 ?>.|<?= format_number($user['points'] ?? 0) ?>
                                                    <?= __('common.menu.points') ?>)
                                                </div>
                                            </div>
                                        </td>
                                        <?php
                                        // Fallback: count unread tribe forum posts in the view when the core
                                        // controller does not provide the value (older core on the server).
                                        if (!isset($forum_unread)) {
                                            $forum_unread = 0;
                                            $forumAllyId = (int) ($user['ally'] ?? 0);
                                            if ($forumAllyId > 0) {
                                                try {
                                                    $forumDbName = $config['db_name'] ?? null;
                                                    if ($forumDbName) {
                                                        $forumDb = \App\Core\Database::getInstance($forumDbName, $config['db_host'] ?? null, $config['db_user'] ?? null, $config['db_pw'] ?? null);
                                                        $forumRow = $forumDb->fetch(
                                                            "SELECT COUNT(*) as cnt
                                                             FROM ally_forum_posts p
                                                             JOIN ally_forum_threads t ON t.id = p.thread_id
                                                             JOIN ally_forum_sections s ON s.id = t.section_id
                                                             WHERE t.ally_id = ?
                                                               AND s.ally_id = ?
                                                               AND s.visible = 1
                                                               AND p.user_id <> ?
                                                               AND p.created_at > COALESCE(
                                                                   (SELECT r.last_read_time FROM ally_forum_read r WHERE r.user_id = ? AND r.thread_id = t.id), 0
                                                               )",
                                                            [$forumAllyId, $forumAllyId, $user['id'] ?? 0, $user['id'] ?? 0]
                                                        );
                                                        $forum_unread = (int) ($forumRow['cnt'] ?? 0);
                                                    }
                                                } catch (\Exception $e) {
                                                    error_log("Error counting unread forum posts (view): " . $e->getMessage());
                                                }
                                            }
                                        }
                                        $forumUnreadTop = (int) ($forum_unread ?? 0);
                                        ?>
                                        <td class="menu-item rpad"> </td>
                                        <td class="menu-item <?= $screen === 'ally' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally">
                                                <?php if (($user['ally'] ?? -1) !== '-1'): ?>
                                                    <span class="icon header <?php if (($user['new_post'] ?? 0) === 0)
                                                        echo 'no_'; ?>new_post"
                                                        title="<?= __('common.menu.new_post') ?>"></span>
                                                <?php endif; ?>
                                                <?= __('common.menu.tribe') ?>
                                                <?php if ($forumUnreadTop > 0): ?><span class="report-unread"> (<?= $forumUnreadTop ?>)</span><?php endif; ?>
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally&mode=overview">
                                                            <?= __('common.menu.overview') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally&mode=properties">
                                                            <?= __('common.menu.properties') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally&mode=members">
                                                            <?= __('common.menu.members') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally&mode=contracts">
                                                            <?= __('common.menu.diplomacy') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=ally&mode=forum">
                                                            <?= __('common.menu.forum') ?>
                                                            <?php if ($forumUnreadTop > 0): ?><span class="report-unread"> (<?= $forumUnreadTop ?>)</span><?php endif; ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="bottom">
                                                        <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>

                                        <!--<td class="menu-item">
                                            <a target=""
                                                href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=support">
                                                <?php if (($user['support_new'] ?? 0) === 1): ?><span
                                                        class="icon header new_mail"
                                                        title="Nova resposta"></span><?php endif; ?> Supporte</a>
                                        </td>
                                        <td class="menu-item">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=memo">
                                                Notas
                                            </a>
                                        </td>-->

                                        <?php
                                        // Fallback: count new inventory items in the view when the core
                                        // controller does not provide the value (older core on the server).
                                        if (!isset($inventory_unread)) {
                                            $inventory_unread = 0;
                                            try {
                                                $invDbName = $config['db_name'] ?? null;
                                                if ($invDbName) {
                                                    $invDb = \App\Core\Database::getInstance($invDbName, $config['db_host'] ?? null, $config['db_user'] ?? null, $config['db_pw'] ?? null);
                                                    try {
                                                        if (($screen ?? '') === 'profile' && ($_GET['mode'] ?? '') === 'inventory') {
                                                            // Opening the inventory marks all new items as seen.
                                                            $invDb->query(
                                                                "UPDATE player_inventory SET is_new = 0 WHERE user_id = ? AND is_new = 1",
                                                                [$user['id'] ?? 0]
                                                            );
                                                            $inventory_unread = 0;
                                                        } else {
                                                            $invRow = $invDb->fetch(
                                                                "SELECT COUNT(*) as cnt FROM player_inventory WHERE user_id = ? AND is_new = 1 AND (expires_date IS NULL OR expires_date > NOW())",
                                                                [$user['id'] ?? 0]
                                                            );
                                                            $inventory_unread = (int) ($invRow['cnt'] ?? 0);
                                                        }
                                                    } catch (\Exception $e) {
                                                        $invCol = $invDb->fetch("SHOW COLUMNS FROM player_inventory LIKE 'is_new'");
                                                        if (!$invCol) {
                                                            $invDb->query("ALTER TABLE player_inventory ADD COLUMN is_new TINYINT(1) NOT NULL DEFAULT 0");
                                                        }
                                                    }
                                                }
                                            } catch (\Exception $e) {
                                                error_log("Error counting new inventory items (view): " . $e->getMessage());
                                            }
                                        }
                                        $inventoryUnreadTop = (int) ($inventory_unread ?? 0);

                                        // Fallback: daily bonus available to claim when the core
                                        // controller does not provide the value (older core on the server).
                                        if (!isset($bonus_unread)) {
                                            $bonus_unread = 0;
                                            try {
                                                if ($config['daily_bonus_enabled'] ?? true) {
                                                    $bonusDbName = $config['db_name'] ?? null;
                                                    if ($bonusDbName) {
                                                        $bonusDb = \App\Core\Database::getInstance($bonusDbName, $config['db_host'] ?? null, $config['db_user'] ?? null, $config['db_pw'] ?? null);
                                                        $bonusToday = $bonusDb->fetch(
                                                            "SELECT id FROM daily_bonus_claims WHERE user_id = ? AND DATE(claimed_at) = CURDATE()",
                                                            [$user['id'] ?? 0]
                                                        );
                                                        if (!$bonusToday) {
                                                            $bonusCountRow = $bonusDb->fetch(
                                                                "SELECT COUNT(*) as cnt FROM daily_bonus_claims WHERE user_id = ? AND month = MONTH(CURDATE()) AND year = YEAR(CURDATE())",
                                                                [$user['id'] ?? 0]
                                                            );
                                                            if ((int) ($bonusCountRow['cnt'] ?? 0) < 9) {
                                                                $bonus_unread = 1;
                                                            }
                                                        }
                                                    }
                                                }
                                            } catch (\Exception $e) {
                                                error_log("Error checking daily bonus availability (view): " . $e->getMessage());
                                            }
                                        }
                                        $bonusUnreadTop = (int) ($bonus_unread ?? 0);
                                        ?>
                                        <td class="menu-item <?= $screen === 'profile' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile">
                                                <img src="graphic/icons/account.webp" alt="Premium"
                                                    class="v-align-middle" width="16" height="16" decoding="async" />
                                                <?= __('common.menu.profile') ?>
                                                <?php $profileUnreadTop = $inventoryUnreadTop + $bonusUnreadTop; ?>
                                                <?php if ($profileUnreadTop > 0): ?><span class="report-unread"> (<?= $profileUnreadTop ?>)</span><?php endif; ?>
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile">
                                                            <?= htmlspecialchars($user['username'] ?? 'Perfil') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php if ($config['awards'] ?? true): ?>
                                                    <tr>
                                                        <td class="menu-column-item">
                                                            <a
                                                                href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=awards">
                                                                <?= __('common.menu.medals') ?>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php if ($config['inventory_enabled'] ?? true): ?>
                                                    <tr>
                                                        <td class="menu-column-item">
                                                            <a
                                                                href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=inventory">
                                                                <?= __('common.menu.inventory') ?>
                                                                <?php if ($inventoryUnreadTop > 0): ?><span class="report-unread"> (<?= $inventoryUnreadTop ?>)</span><?php endif; ?>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=stats">
                                                            <?= __('common.menu.statistics') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=friends">
                                                            <?= __('common.menu.friends') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php if ($config['daily_bonus_enabled'] ?? true): ?>
                                                    <tr>
                                                        <td class="menu-column-item">
                                                            <a
                                                                href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=bonus">
                                                                <?= __('common.menu.daily_bonus') ?>
                                                                <?php if ($bonusUnreadTop > 0): ?><span class="report-unread"> (<?= $bonusUnreadTop ?>)</span><?php endif; ?>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=mentor">
                                                            <?= __('common.menu.mentor') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=block">
                                                            <?= __('common.menu.block_list') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="bottom">
                                                        <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td class="menu-item">
                                            <?php if (($config['premium_enabled'] ?? true)): ?>
                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=premium">
                                                    <img src="graphic/new/premium/coinbag_15x15.png" alt="Premium"
                                                        class="v-align-middle" />
                                                    <?= number_format($premium_points) ?> <img
                                                        src="graphic/new/premium/premium_plus.webp" alt="Premium"
                                                        class="v-align-middle" />
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="menu-item <?= $screen === 'settings' ? 'selected-modern' : '' ?>">
                                            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings">
                                                <img src="graphic/icons/settings2.webp"
                                                    class="v-align-middle" width="16" height="16" alt="" decoding="async" /> <?= __('common.menu.settings') ?>
                                            </a>
                                            <table class="menu_column" cellspacing="0">
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings">
                                                            <?= __('common.menu.game_options') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=account">
                                                            <?= __('common.menu.account') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=move">
                                                            <?= __('common.game_restart') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=toolbar">
                                                            <?= __('common.game_quickbar') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=vacation">
                                                            <?= __('common.game_vacation') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=command_sharing">
                                                            <?= __('common.game_command_sharing') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="menu-column-item">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=settings&mode=sleep">
                                                            <?= __('common.game_sleep_mode') ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="bottom">
                                                        <div class="corner"></div>
                                                        <div class="decoration"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>

                                        <?php if ((int)($user['admin'] ?? 0) === 1): ?>
                                            <td class="menu-item">
                                                <a target=""
                                                    href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=admin"><img
                                                        src="graphic/icons/odkrycie.png" class="v-align-middle" width="16" height="16" alt="" decoding="async">
                                                    <font color="red">Admin </font>
                                                </a>
                                            </td>
                                        <?php endif; ?>
                                        <!-- <td class="menu-item">
                                            <a href="#"> novo item</a>
                                        </td> -->
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td class="topbar right"> </td>
        </tr>
        <tr class="shadedBG">
            <td class="bg_left" id="SkyScraperAdCellLeft">
                <div id="SkyScraperAdLeft"></div>
                <div class="bg_left"> </div>
            </td>
            <td class="maincell maincell-wrapper">
                <div class="maincell-relative">
                    <!-- Questlog placeholder -->
                    <br class="newStyleOnly" />
                    <hr class="oldStyleOnly" />



                    <!-- Announcements Section -->
                    <?php
                    // Fetch active announcements from global database
                    try {
                        $globalDb = \App\Core\Database::getInstance(\App\Core\Database::getGlobalDbName());
                        $activeAnnouncements = $globalDb->query("SELECT * FROM announcements WHERE active = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($activeAnnouncements)):
                            $bbParser = new \App\Helpers\BBCodeParser();
                            foreach ($activeAnnouncements as $announcement):
                                $typeColors = [
                                    'info' => ['bg' => '#e3f2fd', 'border' => '#2196f3', 'icon' => 'info-circle'],
                                    'warning' => ['bg' => '#fff3e0', 'border' => '#ff9800', 'icon' => 'exclamation-triangle'],
                                    'error' => ['bg' => '#ffebee', 'border' => '#f44336', 'icon' => 'times-circle'],
                                    'success' => ['bg' => '#e8f5e9', 'border' => '#4caf50', 'icon' => 'check-circle']
                                ];
                                $style = $typeColors[$announcement['type']] ?? $typeColors['info'];
                                ?>
                                <div id="announcement-<?= $announcement['id'] ?>" class="game-announcement"
                                    style="background: <?= $style['bg'] ?>; border-left: 4px solid <?= $style['border'] ?>; display: none;">
                                    <button onclick="closeAnnouncement(<?= $announcement['id'] ?>)" class="close-btn"
                                        onmouseover="this.style.background='rgba(0,0,0,0.1)'"
                                        onmouseout="this.style.background='transparent'"
                                        title="<?= __('common.game_close') ?>">×</button>
                                    <div class="content-container">
                                        <i class="fas fa-<?= $style['icon'] ?> icon-container"
                                            style="color: <?= $style['border'] ?>;"></i>
                                        <div class="text-container">
                                            <strong
                                                class="announcement-title"><?= htmlspecialchars($announcement['title']) ?></strong>
                                            <p class="announcement-message">
                                                <?= $bbParser->parse($announcement['message']) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endforeach;
                        endif;
                    } catch (Exception $e) {
                        // Silently fail if announcements table doesn't exist yet
                    }
                    ?>

                    <script>
                        // Announcement management with sessionStorage (resets on logout/browser close)
                        function closeAnnouncement(id) {
                            const element = document.getElementById('announcement-' + id);
                            if (element) {
                                element.style.display = 'none';

                                // Save to sessionStorage (clears on logout/browser close)
                                let closedAnnouncements = JSON.parse(sessionStorage.getItem('closedAnnouncements') || '[]');
                                if (!closedAnnouncements.includes(id)) {
                                    closedAnnouncements.push(id);
                                    sessionStorage.setItem('closedAnnouncements', JSON.stringify(closedAnnouncements));
                                }
                            }
                        }

                        // Show announcements that haven't been closed in this session
                        document.addEventListener('DOMContentLoaded', function () {
                            const closedAnnouncements = JSON.parse(sessionStorage.getItem('closedAnnouncements') || '[]');
                            const announcements = document.querySelectorAll('.game-announcement');

                            announcements.forEach(function (announcement) {
                                const id = parseInt(announcement.id.replace('announcement-', ''));
                                if (!closedAnnouncements.includes(id)) {
                                    announcement.style.display = 'block';
                                }
                            });
                        });
                    </script>
                    <!-- Quickbar -->
                    <?php include __DIR__ . '/components/quickbar.php'; ?>

                    <table id="header_info" align="center" width="100%" cellspacing="0">
                        <colgroup>
                            <col width="1%" />
                            <col width="90%" />
                            <col width="1%" />
                            <col width="1%" />
                            <col width="7%" />
                        </colgroup>
                        <tr>
                            <td class="topAlign">
                                <table class="header-border">
                                    <tr>
                                        <td>
                                            <table class="box menu nowrap">
                                                <tr id="menu_row2">
                                                    <!-- <td id="menu_row2_map" class="box-item firstcell">
                                                        <a id="menu_map_link"
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=map"><span
                                                                class="icon header map"></span>Mapa</a>
                                                    </td> -->
                                                    <td id="menu_row2_village" class="box-item icon-box nowrap">
                                                        <a class="nowrap"
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=overview"><span
                                                                class="icon header village"></span><?= htmlspecialchars((string) ($village['name'] ?? 'Village'), ENT_QUOTES, 'UTF-8') ?></a>
                                                    </td>
                                                    <td class="box-item"><b
                                                            class="nowrap">(<?= $village['x'] ?? 0 ?>|<?= $village['y'] ?? 0 ?>)
                                                            K<?= $village['continent'] ?? 0 ?></b></td>
                                                    <!-- Village navigation controls -->
                                                    <?php if (($user['villages'] ?? 0) > 1): ?>
                                                        <td class="box-item icon-box nowrap">
                                                            <a class="arrowLeft arrow-nav"
                                                                href="game.php?village=<?= $village['prev_id'] ?? $village['id'] ?>&screen=<?= $screen ?>">
                                                            </a>
                                                        </td>
                                                        <td class="box-item icon-box nowrap">
                                                            <a class="arrowRight arrow-nav"
                                                                href="game.php?village=<?= $village['next_id'] ?? $village['id'] ?>&screen=<?= $screen ?>">
                                                            </a>
                                                        </td>
                                                    <?php endif; ?>
                                                    <?php if (($user['attacks'] ?? 0) > 0): ?>
                                                        <td class="box-item icon-box nowrap" id="header_commands">
                                                            <a href="game.php?village=<?= $village['id'] ?>&amp;screen=place"
                                                                title="Ataques a caminho!"
                                                                class="attack-alert-link">
                                                                <span class="attack-alert-badge">
                                                                    <img src="graphic/icons/kill.png"
                                                                        class="icon-attack"
                                                                        alt="Ataques" />
                                                                    <span id="incomings_amount"
                                                                        class="attack-alert-count"><?= $user['attacks'] ?></span>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    <?php else: ?>
                                                        <td class="box-item icon-box nowrap" id="header_commands"
                                                            style="display: none;">
                                                            <a href="game.php?village=<?= $village['id'] ?>&amp;screen=place"
                                                                title="Ataques a caminho!"
                                                                class="attack-alert-link">
                                                                <span class="attack-alert-badge-static">
                                                                    <img src="graphic/icons/kill.png"
                                                                        class="icon-attack"
                                                                        alt="Ataques" />
                                                                    <span id="incomings_amount"
                                                                        class="attack-alert-count">0</span>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    <?php endif; ?>
                                                    <td class="box-item icon-box nowrap">
                                                        &nbsp;<img src="graphic/icons/villages.png" alt=""
                                                            onclick="switchDisplay('village_drop_down')"
                                                            class="pointer" />&nbsp;
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr class="newStyleOnly">
                                        <td class="shadow">
                                            <div class="leftshadow"></div>
                                            <div class="rightshadow"></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>

                            <td align="right" class="topAlign"> </td>
                            <td align="right" class="topAlign">
                                <table align="right" class="header-border menu_block_right">
                                    <tr>
                                        <td>
                                             <table class="box smallPadding" cellspacing="0">
                                                 <tr class="h-20">
                                                    <td class="box-item icon-box">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=wood">
                                                            <span class="icon header wood"
                                                                title="<?= __('screens.common.wood') ?>"></span> </a>
                                                    </td>
                                                    <td class="box-item">
                                                        <span id="wood" title="<?= $village['r_wood'] ?>" <?php if (($village['r_wood'] ?? 0) === $max_storage)
                                                              echo 'class="warn"'; ?>>
                                                            <?= floor($village['r_wood'] ?? 0) ?>
                                                        </span>
                                                    </td>
                                                    <td class="box-item icon-box">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=stone">
                                                            <span class="icon header stone"
                                                                title="<?= __('screens.common.stone') ?>"></span> </a>
                                                    </td>
                                                    <td class="box-item">
                                                        <span id="stone" title="<?= $village['r_stone'] ?>" <?php if (($village['r_stone'] ?? 0) === $max_storage)
                                                              echo 'class="warn"'; ?>>
                                                            <?= floor($village['r_stone'] ?? 0) ?>
                                                        </span>
                                                    </td>
                                                    <td class="box-item icon-box">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=iron">
                                                            <span class="icon header iron"
                                                                title="<?= __('screens.common.iron') ?>"></span>
                                                        </a>
                                                    </td>
                                                    <td class="box-item">
                                                        <span id="iron" title="<?= $village['r_iron'] ?>" <?php if (($village['r_iron'] ?? 0) === $max_storage)
                                                              echo 'class="warn"'; ?>>
                                                            <?= floor($village['r_iron'] ?? 0) ?>
                                                        </span>
                                                    </td>
                                                    <td class="box-item icon-box">
                                                        <a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=storage">
                                                            <span class="icon header storage"
                                                                title="<?= __('screens.am_overview.storage') ?>"></span>
                                                        </a>
                                                    </td>
                                                    <td class="box-item" id="storage" title="<?= $max_storage ?>">
                                                        <?= $max_storage ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr class="newStyleOnly">
                                        <td class="shadow">
                                            <div class="leftshadow"> </div>
                                            <div class="rightshadow"> </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td align="right" class="topAlign">
                                <table class="header-border menu_block_right">
                                    <tr>
                                        <td>
                                            <table class="box smallPadding" cellspacing="0">
                                                <tr>
                                                    <td class="box-item icon-box firstcell"><a
                                                            href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=farm"
                                                            title="<?= __('screens.main.population') ?>"><span
                                                                class="icon header population"></span>
                                                        </a></td>
                                                     <td class="box-item m-0-p-0" align="center">
                                                        <span id="pop_current_label"><?= $pop_current ?></span>/<span
                                                            id="pop_max_label"><?= $max_bh ?>&nbsp;</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr class="newStyleOnly">
                                        <td class="shadow">
                                            <div class="leftshadow"> </div>
                                            <div class="rightshadow"> </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <?php if (($config['inventory_enabled'] ?? true) || ($config['flags_enabled'] ?? true)): ?>
                                <td align="right" class="topAlign">
                                    <table class="header-border menu_block_right">
                                        <tr>
                                            <td>
                                                <table class="box smallPadding" cellspacing="0">
                                                    <tr>
                                                         <?php if ($config['inventory_enabled'] ?? true): ?>
                                                             <td class="box-item icon-box firstcell"><a
                                                                     href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=inventory"
                                                                     title="<?= __('common.game_inventory') ?>">
                                                                     <img src="graphic/icons/inventory.webp"
                                                                         alt="<?= __('common.game_inventory') ?>"
                                                                         class="icon-20">
                                                                 </a>
                                                             </td>
                                                         <?php endif; ?>
                                                         <?php if ($config['flags_enabled'] ?? true): ?>
                                                             <td class="box-item icon-box firstcell"><a
                                                                     href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=flags"
                                                                     title="<?= __('common.game_flags') ?>">
                                                                     <img src="graphic/icons/flags.png"
                                                                         alt="<?= __('common.game_flags') ?>"
                                                                         class="icon-20">
                                                                 </a>
                                                             </td>
                                                         <?php endif; ?>
                                                        <!-- Attack indicator for modern theme -->
                                                        <td class="box-item icon-box firstcell" id="header_commands_modern"
                                                            style="<?= ($user['attacks'] ?? 0) > 0 ? '' : 'display:none;' ?>">
                                                            <a href="game.php?village=<?= $village['id'] ?>&amp;screen=place"
                                                                title="Ataques a caminho!"
                                                                class="attack-alert-link">
                                                                <span class="attack-alert-badge-large">
                                                                    <img src="graphic/icons/kill.png"
                                                                        class="icon-attack-large"
                                                                        alt="Ataques" />
                                                                    <span id="incomings_amount_modern"
                                                                        class="attack-alert-count-large"><?= $user['attacks'] ?? 0 ?></span>
                                                                </span>
                                                            </a>
                                                        </td>
                                                        <?php if ($config['event_horde_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_horde"
                                                                    title="Ataque da Horda">
                                                                    <img src="graphic/events/ataque_horda/event_icon.webp"
                                                                        alt="Evento" class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_spring_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_spring"
                                                                    title="Festival de Primavera">
                                                                    <img src="graphic/events/festival_de_primavera/logo.webp"
                                                                        alt="Festival" class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_winter_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_winter"
                                                                    title="<?= htmlspecialchars(__('screens.event_winter.title', 'Winter')) ?>">
                                                                    <img src="graphic/events/winter/door.png"
                                                                        alt="Winter" class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_horse_race_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_horse_race"
                                                                    title="Corrida de Cavalos">
                                                                    <img src="graphic/events/horse_race/event_icon.webp"
                                                                        alt="Corrida de Cavalos"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_cave_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_cave"
                                                                    title="<?= htmlspecialchars(__('screens.event_cave.title', 'Explorador da Caverna')) ?>">
                                                                    <img src="graphic/events/cave_explorer/event_menu.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_cave.title', 'Explorador da Caverna')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_barricade_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_barricade"
                                                                    title="<?= htmlspecialchars(__('screens.event_barricade.title', 'Batalha da Barricada')) ?>">
                                                                    <img src="graphic/events/batalha_de_barricada/event_icon.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_barricade.title', 'Batalha da Barricada')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_paladin_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_paladin"
                                                                    title="<?= htmlspecialchars(__('screens.event_paladin.title', 'Batalha dos Paladinos')) ?>">
                                                                    <img src="graphic/events/Batalha_dos_Paladinos/event_menu.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_paladin.title', 'Batalha dos Paladinos')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_monster_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_monster"
                                                                    title="<?= htmlspecialchars(__('screens.event_monster.title', 'Monstro da Montanha Negra')) ?>">
                                                                    <img src="graphic/events/Monstro_da_montanha_negra/logo_mini.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_monster.title', 'Monstro da Montanha Negra')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_catapult_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_catapult"
                                                                    title="<?= htmlspecialchars(__('screens.event_catapult.title', 'Acampamento das Catapultas')) ?>">
                                                                    <img src="graphic/events/Acampamento_de_catapultas/event_menu.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_catapult.title', 'Acampamento das Catapultas')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                        <?php if ($config['event_wheel_active'] ?? false): ?>
                                                            <td class="box-item icon-box firstcell">
                                                                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=event_wheel"
                                                                    title="<?= htmlspecialchars(__('screens.event_wheel.title', 'Feira dos Nobres')) ?>">
                                                                    <img src="graphic/events/feira_dos_nobres/wheel.webp"
                                                                        alt="<?= htmlspecialchars(__('screens.event_wheel.title', 'Feira dos Nobres')) ?>"
                                                                        class="icon-20">
                                                                </a>
                                                            </td>
                                                        <?php endif; ?>
                                                    </tr>
                                                </table>
                                            </td>

                                        </tr>
                                        <tr class="newStyleOnly">
                                            <td class="shadow">
                                                <div class="leftshadow"> </div>
                                                <div class="rightshadow"> </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            <?php endif; ?>
                        </tr>
                    </table>

                    <!-- Village Dropdown -->
                    <div id="container_village_drop_down">
                        <div id="village_drop_down" style="display:none;" class="padding2">
                            <center>
                                 <table class="content-border w-100">
                                    <tr>
                                        <td id="content_value2">
                                            <center>
                                                <table class="vis" width="100%">
                                                    <tr>
                                                        <th height="18px"><?= __('common.your_villages') ?></th>
                                                    </tr>
                                                    <?php
                                                    // Get all user villages
                                                    $user_villages = $user_villages ?? [];
                                                    foreach ($user_villages as $vill):
                                                        ?>
                                                        <tr>
                                                            <td<?php if ($vill['id'] === ($village['id'] ?? 0))
                                                                echo ' class="selected"'; ?> height="18px">                                                                    <a href="game.php?village=<?= $vill['id'] ?>&screen=<?= $screen ?>">
                                                                    <?= htmlspecialchars($vill['name']) ?>
                                                                    (<?= $vill['x'] ?>|<?= $vill['y'] ?>)
                                                                    K<?= $vill['continent'] ?>
                                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </center>
            </td>
        </tr>
    </table>
    </center>
    </div>
    </div>

    <!-- *********************** CONTENT BELOW ************************** -->
    <table align="center" id="contentContainer" width="100%">
        <tr>
            <td>
                <table class="content-border" width="100%" cellspacing="0">
                    <tr>
                        <td id="inner-border">
                            <table class="main" align="left">


                                <tr>
                                    <?php
                                    $screen_class = 'screen-' . $screen;
                                    if ($screen === 'report' && (isset($_GET['view']) || (isset($_GET['mode']) && $_GET['mode'] === 'view') || (isset($mode) && $mode === 'view'))) {
                                        $screen_class .= ' report-view';
                                    }
                                    ?>
                                    <td id="content_value" class="<?= htmlspecialchars($screen_class) ?>">
                                        <?= $screenContent ?? '' ?>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    </div>
    </td>
    <td class="bg_right" id="SkyScraperAdCell">
        <div class="bg_right"> </div>
        <div id="SkyScraperAd"></div>
    </td>
    </tr>
    <tr>
        <td class="bg_leftborder">
        </td>
        <td></td>
        <td class="bg_rightborder"> </td>
    </tr>
    <tr class="newStyleOnly">
        <td class="bg_bottomleft">&nbsp;</td>
        <td class="bg_bottomcenter">&nbsp;</td>
        <td class="bg_bottomright">&nbsp;</td>
    </tr>
    <tr>
        <!-- language-selector-->
        <!-- <td colspan="3" align="center">

            <div id="AdBottom"><?php include __DIR__ . '/components/language_selector.php'; ?></div>
        </td> -->
    </tr>
    </table><!-- .main_layout -->

    <script type="text/javascript">
        //<![CDATA[
        $(document).ready(function () {
            startTimer();
            if (typeof QuestArrows !== 'undefined') {
                QuestArrows.init();
            }

            // World Selection Toggle
            $('.evt-world-selection-toggle').click(function (e) {
                e.preventDefault();
                $('#world_selection_popup').toggle();
                $('#world_selection_clicktrap').toggle();
            });
        });
        //]]>
    </script>


    <div id="footer">
        <div id="linkContainer">

            <div id="world_selection_clicktrap" class="evt-world-selection-toggle"></div>
            <div id="world_selection_popup">
                <div id="servers-list-block">
                    <div class="popup-title">
                        <?= __('common.footer.available_worlds') ?>
                    </div>
                    <?php if (!empty($user['registered_worlds'])): ?>
                        <?php
                        $world_count = 0;
                        foreach ($user['registered_worlds'] as $world):
                            $world_count++;
                            $is_hidden = ($world_count > 2);
                            ?>
                            <div class="server-item <?= $is_hidden ? 'world-hidden' : '' ?>" <?= $is_hidden ? 'style="display:none;"' : '' ?>>
                                <a href="index.php?action=select_world&world=<?= urlencode($world) ?>"
                                     class="<?= ($world === $server) ? 'world_button_active' : 'world_button_inactive' ?>">
                                    Mundo <?= htmlspecialchars($world) ?>
                                </a>
                            </div>
                        <?php endforeach; ?>

                        <?php if (count($user['registered_worlds']) > 2): ?>
                            <div id="show-all-worlds-container" class="mt-5">
                                <a href="#"
                                    class="show-all-worlds-link"
                                    onclick="$('.world-hidden').show(); $('#show-all-worlds-container').hide(); return false;">
                                    <?= __('common.footer.show_all_worlds') ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-worlds-alert">
                            Nenhum outro mundo encontrado.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- botão de admin
            <?php if ((int)($user['admin'] ?? 0) === 1): ?>
                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&screen=admin" class="world_button_active">Admin</a>
                &nbsp;
                <?php endif; ?> -->

            <a href="#" class="world_button_active evt-world-selection-toggle"><?= __('common.footer.world') ?>
                <?= $serverid ?></a>
            &nbsp;
            <a href="help.php" class="footer-link" target="_blank"><?= __('common.footer.help') ?></a>
            &nbsp;-&nbsp;
            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=support" class="footer-link"
                target="_blank"><?= __('common.footer.support_team') ?></a>
            &nbsp;-&nbsp;
            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=profile&mode=invite" class="footer-link"
                target="_blank"><?= __('common.footer.invite_friends') ?></a>
            <!-- &nbsp;-&nbsp;
                <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=friends" class="footer-link">Amigo
                   s</a>-->
            &nbsp;-&nbsp;
            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;screen=memo"
                class="footer-link"><?= __('common.footer.notepad') ?></a>
            &nbsp;-&nbsp;
            <a href="game.php?village=<?= $village['id'] ?? 0 ?>&amp;action=logout&amp;h="
                class="footer-link"><?= __('common.footer.logout') ?></a>
            &nbsp;-&nbsp;
            <a href="https://ice41.pt" class="footer-link footer-link-ice41" target="_blank">Ice41</a>
            &nbsp;-&nbsp;
            <a href="https://discord.me/nped" class="footer-link footer-link-discord" target="_blank">Discord</a>


            <span class="footer-stats">
                <?= __('common.footer.generated_in') ?> <b><?= $load_msec ?></b> ms
                <b> | </b>
                <?= __('common.footer.server_time') ?>: <b> <span id="serverTime"><?= $servertime ?></span> </b>
                <b> | </b>
                <?= __('common.footer.premium_functions') ?>:<b><?= $premium ? __('common.footer.active') : __('common.footer.inactive') ?></b>
                <b>|</b> <?= __('common.footer.players_in_world') ?>: <b><?= $conta ?></b>

        </div>
    </div>

    <!-- Barra fina de progresso: dá sinal imediato quando se muda de página. -->
    <style type="text/css">
        #nw-nav-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            opacity: 0;
            background: #c9a227;
            box-shadow: 0 0 6px rgba(201, 162, 39, .8);
            z-index: 100000;
            pointer-events: none;
            transition: width .5s ease-out, opacity .3s linear;
        }
    </style>
    <div id="nw-nav-progress" aria-hidden="true"></div>
    <script type="text/javascript">
        (function () {
            var bar = document.getElementById('nw-nav-progress');
            if (!bar) return;

            function startBar() {
                bar.style.transition = 'width .1s ease-out, opacity .2s linear';
                bar.style.opacity = '1';
                bar.style.width = '25%';
                setTimeout(function () {
                    bar.style.transition = 'width .6s ease-out, opacity .3s linear';
                    bar.style.width = '80%';
                }, 120);
            }

            function resetBar() {
                bar.style.transition = 'width .2s ease-out, opacity .3s linear';
                bar.style.opacity = '0';
                bar.style.width = '0';
            }

            // Navegação normal: link para outra página do jogo.
            document.addEventListener('click', function (e) {
                if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
                var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
                var href = a.getAttribute('href') || '';
                if (href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
                if (href.indexOf('game.php') === -1 && href.indexOf('?') !== 0 && href.charAt(0) !== '/') return;
                startBar();
            }, true);

            // Voltar do histórico (bfcache): a barra não pode ficar ligada.
            window.addEventListener('pageshow', function (ev) {
                if (ev.persisted) resetBar();
            });
            resetBar();
        })();
    </script>

    <script type="text/javascript">
        //<![CDATA[
        // Update server time every second
        function updateServerTime() {
            var timeElement = document.getElementById('serverTime');
            if (timeElement) {
                var currentTime = timeElement.textContent.split(':');
                var hours = parseInt(currentTime[0]);
                var minutes = parseInt(currentTime[1]);
                var seconds = parseInt(currentTime[2]);

                seconds++;
                if (seconds >= 60) {
                    seconds = 0;
                    minutes++;
                }
                if (minutes >= 60) {
                    minutes = 0;
                    hours++;
                }
                if (hours >= 24) {
                    hours = 0;
                }

                timeElement.textContent =
                    (hours < 10 ? '0' : '') + hours + ':' +
                    (minutes < 10 ? '0' : '') + minutes + ':' +
                    (seconds < 10 ? '0' : '') + seconds;
            }
        }

        // Update every second
        setInterval(updateServerTime, 1000);

        // AJAX Event Processing (Background Polling)
        <?php if (!empty($village['id'])): ?>
            setInterval(function () {
                if (document.hidden) return;
                $.ajax({
                    url: 'game.php?village=<?= $village['id'] ?>&ajax=process_events',
                    dataType: 'json',
                    success: function (data) {
                        if (data && typeof data.incoming_attacks !== 'undefined') {
                            var count = parseInt(data.incoming_attacks);
                            var $indicator = $('#header_commands');
                            var $amount = $('#incomings_amount');
                            if (count > 0) {
                                $amount.text(count);
                                $indicator.show();
                                // If it wasn't visible before (meaning new attack detected), play attack alert sound!
                                if (window.game_data && window.game_data.player) {
                                    if (parseInt(window.game_data.player.incomings) === 0 && typeof TribalWars !== 'undefined' && typeof TribalWars.playAttackSound === 'function') {
                                        TribalWars.playAttackSound();
                                    }
                                    window.game_data.player.incomings = count;
                                }
                            } else {
                                $indicator.hide();
                                if (window.game_data && window.game_data.player) {
                                    window.game_data.player.incomings = 0;
                                }
                            }
                        }
                    }
                });
            }, 15000); // 15 seconds
        <?php endif; ?>
        //]]>
    </script>
</body>

</html>