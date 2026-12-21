<?php
/**
 * Aviso de modo de ferias (conta controlada por um substituto).
 * Pagina completa, sem menu, com o mesmo tema da pagina do modo de sono.
 * Variaveis: $vacationSitterName, $vacationHkey, $vacationCsrf.
 */
$vacationVillageId = (int) ($_GET['village'] ?? 0);

// Mesmo tema do jogo: carregar o CSS base e o CSS do tema do jogador
$vacationTheme = preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($GLOBALS['conf']['ingame_theme'] ?? 'classic'));
$vacationThemeCss = 'css/game_' . $vacationTheme . '.css';
$vacationHasThemeCss = $vacationTheme !== 'classic' && $vacationTheme !== 'new'
    && file_exists(NOBLEWARS_ROOT_DIR . '/public/' . $vacationThemeCss);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr(current_locale(), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('screens.vacation_lock.title') ?></title>
    <link rel="stylesheet" type="text/css" href="css/game_new.css?v=<?= file_exists(NOBLEWARS_ROOT_DIR . '/public/css/game_new.css') ? filemtime(NOBLEWARS_ROOT_DIR . '/public/css/game_new.css') : 1 ?>">
    <?php if ($vacationHasThemeCss): ?>
        <link rel="stylesheet" type="text/css"
            href="<?= $vacationThemeCss ?>?v=<?= filemtime(NOBLEWARS_ROOT_DIR . '/public/' . $vacationThemeCss) ?>">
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

        .vacation-lock-box {
            background: #f4e4bc;
            border: 2px solid #7d510f;
            border-radius: 8px;
            padding: 30px 35px;
            max-width: 540px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .vacation-lock-box h1 {
            margin: 0 0 15px 0;
            color: #5d2f09;
            font-size: 22px;
        }

        .vacation-lock-box p {
            color: #1f1408;
            font-size: 14px;
            line-height: 1.5;
            margin: 10px 0;
        }

        .vacation-lock-box .sitter {
            font-weight: bold;
            color: #7d510f;
        }

        .vacation-lock-box .buttons {
            margin-top: 22px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .vacation-lock-box button,
        .vacation-lock-box a.btn-sleep {
            padding: 11px 18px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .vacation-lock-box button {
            background: #7d510f;
            color: #ffffff;
        }

        .vacation-lock-box button:hover {
            background: #5d2f09;
        }

        .vacation-lock-box a.btn-sleep {
            background: #e7d3a6;
            color: #4a2a05;
            border: 1px solid #7d510f;
        }

        .vacation-lock-box a.btn-sleep:hover {
            background: #d8bd83;
        }
    </style>
</head>

<body class="theme-<?= htmlspecialchars($vacationTheme) ?>">
    <div class="vacation-lock-box">
        <h1><?= __('screens.vacation_lock.title') ?></h1>
        <p><?= __('screens.vacation_lock.controlled_by', ['name' => '<span class="sitter">' . $vacationSitterName . '</span>']) ?></p>
        <p><?= __('screens.vacation_lock.notice') ?></p>

        <div class="buttons">
            <form method="post" action="game.php?village=<?= $vacationVillageId ?>&action=end_vacation">
                <input type="hidden" name="csrf_token" value="<?= $vacationCsrf ?>" />
                <input type="hidden" name="h" value="<?= $vacationHkey ?>" />
                <button type="submit"><?= __('screens.vacation_lock.end_button') ?></button>
            </form>

            <a class="btn-sleep"
                href="game.php?village=<?= $vacationVillageId ?>&amp;action=logout&amp;h=<?= $vacationHkey ?>"><?= __('screens.vacation_lock.logout') ?></a>
        </div>
    </div>
</body>

</html>
