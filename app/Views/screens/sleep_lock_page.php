<?php
/**
 * Modo de sono - pagina de aviso, sem menu (screen=sleep).
 * Dados de SleepScreen::getData(): $sleep_ends_text, $sleep_remaining_text,
 * $sleep_can_end, $sleep_unlock_remaining, $hkey.
 */
$sleepVillageId = (int) ($village['id'] ?? 0);

// Mesmo tema do jogo: carregar o CSS base e o CSS do tema do jogador
$sleepTheme = preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($GLOBALS['conf']['ingame_theme'] ?? 'classic'));
$sleepThemeCss = 'css/game_' . $sleepTheme . '.css';
$sleepHasThemeCss = $sleepTheme !== 'classic' && $sleepTheme !== 'new'
    && file_exists(NOBLEWARS_ROOT_DIR . '/public/' . $sleepThemeCss);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr(current_locale(), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('screens.sleep_mode.title') ?></title>
    <link rel="stylesheet" type="text/css" href="css/game_new.css?v=<?= file_exists(NOBLEWARS_ROOT_DIR . '/public/css/game_new.css') ? filemtime(NOBLEWARS_ROOT_DIR . '/public/css/game_new.css') : 1 ?>">
    <?php if ($sleepHasThemeCss): ?>
        <link rel="stylesheet" type="text/css"
            href="<?= $sleepThemeCss ?>?v=<?= filemtime(NOBLEWARS_ROOT_DIR . '/public/' . $sleepThemeCss) ?>">
    <?php endif; ?>
    <style>
        html,
        body {
            margin: 0;
            min-height: 100vh;
            background: #2b1d0e url("graphic/background/bg-titel-ice41-3.jpg") no-repeat center center fixed;
            background-size: cover;
            font-family: Verdana, Arial, sans-serif;
            color: #1f1408;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
            box-sizing: border-box;
        }

        .sleep-lock-box {
            background: #f4e4bc;
            border: 2px solid #7d510f;
            border-radius: 8px;
            padding: 30px 35px;
            max-width: 540px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .sleep-lock-box h1 {
            margin: 0 0 15px 0;
            color: #5d2f09;
            font-size: 22px;
        }

        .sleep-lock-box p {
            color: #1f1408;
            font-size: 14px;
            line-height: 1.5;
            margin: 10px 0;
        }

        .sleep-lock-box .remaining {
            font-size: 20px;
            font-weight: bold;
            color: #5d2f09;
            letter-spacing: 1px;
        }

        .sleep-lock-box .buttons {
            margin-top: 22px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .sleep-lock-box .buttons form {
            margin: 0;
        }

        .sleep-lock-box .buttons form {
            margin: 0;
            padding: 0;
            display: block;
        }

        .sleep-lock-box .buttons button,
        .sleep-lock-box .buttons a.btn-sleep {
            width: 230px !important;
            height: 44px !important;
            min-width: 230px !important;
            max-width: 230px !important;
            padding: 0 10px !important;
            margin: 0 !important;
            border-radius: 4px !important;
            font-family: Verdana, Arial, sans-serif !important;
            font-size: 13px !important;
            font-weight: bold !important;
            line-height: 42px !important;
            text-align: center !important;
            text-transform: uppercase !important;
            letter-spacing: 0.3px !important;
            cursor: pointer !important;
            text-decoration: none !important;
            display: inline-block !important;
            box-sizing: border-box !important;
            vertical-align: middle !important;
        }

        .sleep-lock-box .buttons button {
            background: #7d510f !important;
            color: #ffffff !important;
            border: 1px solid #5d2f09 !important;
        }

        .sleep-lock-box .buttons button:hover:not(:disabled) {
            background: #5d2f09 !important;
        }

        .sleep-lock-box .buttons a.btn-sleep {
            background: #e7d3a6 !important;
            color: #4a2a05 !important;
            border: 1px solid #7d510f !important;
        }

        .sleep-lock-box .buttons a.btn-sleep:hover {
            background: #d8bd83 !important;
        }

        .sleep-lock-box .buttons button:disabled {
            background: #a9a08f !important;
            color: #3a3a3a !important;
            border: 1px solid #8b8272 !important;
            cursor: not-allowed !important;
            opacity: 0.7 !important;
            pointer-events: none !important;
        }
    </style>
</head>

<body class="theme-<?= htmlspecialchars($sleepTheme) ?>">
    <div class="sleep-lock-box">
        <h1><?= __('screens.sleep_mode.title') ?></h1>

        <p><?= __('screens.sleep_mode.reactivate_after') ?></p>
        <p><?= __('screens.sleep_mode.cannot_interact') ?></p>
        <p><?= __('screens.sleep_mode.ends_at', ['date' => $sleep_ends_text]) ?></p>
        <p><?= __('screens.sleep_mode.remaining') ?></p>
        <p class="remaining" id="sleep-remaining"><?= $sleep_remaining_text ?></p>

        <div class="buttons">
            <form method="post"
                action="game.php?village=<?= $sleepVillageId ?>&screen=sleep&action=end_sleep&h=<?= $hkey ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>" />
                <button type="submit" id="sleep-end" <?= !empty($sleep_can_end) ? '' : 'disabled="disabled"' ?>>
                    <?= __('screens.sleep_mode.end_button') ?>
                </button>
            </form>

            <a id="sleep-logout" class="btn-sleep"
                href="game.php?village=<?= $sleepVillageId ?>&amp;action=logout&amp;h=<?= $hkey ?>"><?= __('screens.sleep_mode.logout') ?></a>
        </div>
    </div>

    <script>
        (function () {
            var el = document.getElementById('sleep-remaining');
            var btn = document.getElementById('sleep-end');
            var left = <?= (int) $sleep_remaining ?>;
            var unlock = <?= (int) $sleep_unlock_remaining ?>;
            function pad(n) { return String(n).padStart(2, '0'); }
            if (!el) return;
            setInterval(function () {
                left = Math.max(0, left - 1);
                unlock = Math.max(0, unlock - 1);
                el.textContent = pad(Math.floor(left / 3600)) + ':' + pad(Math.floor((left % 3600) / 60)) + ':' + pad(left % 60);
                if (btn && unlock <= 0 && btn.disabled) {
                    btn.disabled = false;
                }
            }, 1000);
        })();
    </script>
</body>

</html>
