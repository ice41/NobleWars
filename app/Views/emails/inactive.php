<?php
/**
 * HTML Email Template: "Sentimos a sua falta" (contas inactivas)
 *
 * @param string $username
 * @param array<int, array{name: string, url: string}> $worlds
 * @param string $unsubscribeUrl
 * @param string $logoUrl
 * @param string $theme  'classic' (default) | 'newgen'
 * @return string
 */
return function (string $username, array $worlds, string $unsubscribeUrl, string $logoUrl = '', string $theme = 'classic'): string {
    $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $safeUnsub = htmlspecialchars($unsubscribeUrl, ENT_QUOTES, 'UTF-8');
    if ($logoUrl === '') {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $logoUrl = $protocol . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1') . '/graphic/index/noblewars.png';
    }
    $safeLogo = htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars(__('public.inactive_mail.title'), ENT_QUOTES, 'UTF-8');
    $greeting = htmlspecialchars(__('public.inactive_mail.greeting'), ENT_QUOTES, 'UTF-8');
    $intro = htmlspecialchars(__('public.inactive_mail.intro'), ENT_QUOTES, 'UTF-8');
    $worldsTitle = htmlspecialchars(__('public.inactive_mail.worlds_title'), ENT_QUOTES, 'UTF-8');
    $worldButton = htmlspecialchars(__('public.inactive_mail.world_button'), ENT_QUOTES, 'UTF-8');
    $unsubscribeLabel = htmlspecialchars(__('public.inactive_mail.unsubscribe'), ENT_QUOTES, 'UTF-8');
    $ignore = htmlspecialchars(__('public.inactive_mail.ignore'), ENT_QUOTES, 'UTF-8');

    $isNewgen = ($theme === 'newgen');
    $bg = $isNewgen ? '#080706' : '#f4e4bc';
    $panel = $isNewgen ? '#12100d' : '#f9f3e3';
    $head = $isNewgen ? '#0e0c0a' : '#2d1b10';
    $border = $isNewgen ? '#2a241d' : '#7d510f';
    $titleColor = $isNewgen ? '#d8b26a' : '#7d510f';
    $text = $isNewgen ? '#d6cfc4' : '#2d1b10';
    $strong = $isNewgen ? '#ffffff' : '#2d1b10';
    $muted = $isNewgen ? '#a8a198' : '#6d4c41';
    $faint = $isNewgen ? '#6f695f' : '#7d7260';
    $rowBg = $isNewgen ? '#181410' : '#f1ebd8';
    $btnBg = $isNewgen ? '#8b5a2b' : '#8b5a2b';
    $btnBorder = $isNewgen ? '#b07a3f' : '#3e2723';
    $btnText = $isNewgen ? '#f3efe8' : '#f5f5dc';
    $font = $isNewgen ? "'Inter', Arial, Helvetica, sans-serif" : "'Georgia', 'Times New Roman', Times, serif";
    $titleFont = $isNewgen ? "Georgia, 'Times New Roman', serif" : "'Georgia', serif";

    $worldRows = '';
    foreach ($worlds as $w) {
        $wName = htmlspecialchars((string) ($w['name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $wUrl = htmlspecialchars((string) ($w['url'] ?? '#'), ENT_QUOTES, 'UTF-8');
        $worldRows .= '<tr>'
            . '<td style="padding: 10px 14px; background-color: ' . $rowBg . '; border: 1px solid ' . $border . '; border-radius: 4px; font-family: ' . $titleFont . '; font-size: 16px; font-weight: bold; color: ' . $titleColor . ';">' . $wName . '</td>'
            . '<td style="padding: 10px 0 10px 12px; text-align: right; white-space: nowrap;">'
            . '<a href="' . $wUrl . '" target="_blank" style="display: inline-block; padding: 9px 18px; background-color: ' . $btnBg . '; border: 1px solid ' . $btnBorder . '; border-radius: 4px; color: ' . $btnText . '; font-family: ' . $titleFont . '; font-size: 14px; font-weight: bold; text-decoration: none;">' . $worldButton . '</a>'
            . '</td>'
            . '</tr><tr><td colspan="2" style="height: 8px; line-height: 8px; font-size: 8px;">&nbsp;</td></tr>';
    }
    $worldsBlock = '';
    if ($worldRows !== '') {
        $worldsBlock = '<p style="font-size: 14px; line-height: 1.6; margin: 24px 0 10px; color: ' . $muted . ';">' . $worldsTitle . '</p>'
            . '<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 8px;">' . $worldRows . '</table>';
    }

    return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - NobleWars</title>
</head>
<body style="margin: 0; padding: 0; background-color: {$bg}; font-family: {$font}; color: {$text};">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="{$bg}" style="background-color: {$bg}; padding: 24px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="{$panel}" style="max-width: 600px; background-color: {$panel}; border: 1px solid {$border}; border-radius: 6px; overflow: hidden;">
                    <tr>
                        <td align="center" bgcolor="{$head}" style="background-color: {$head}; padding: 22px 20px; border-bottom: 1px solid {$border};">
                            <img src="{$safeLogo}" alt="NobleWars" style="display: block; max-width: 160px; height: auto; border: 0;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 36px 30px; background-color: {$panel};">
                            <h2 style="margin: 0 0 20px; font-family: {$titleFont}; font-size: 21px; letter-spacing: 1px; color: {$titleColor}; border-bottom: 1px solid {$border}; padding-bottom: 12px;">{$title}</h2>
                            <p style="font-size: 15px; line-height: 1.6; margin: 20px 0; color: {$text};">{$greeting} <strong style="color: {$strong};">{$safeUsername}</strong>,</p>
                            <p style="font-size: 15px; line-height: 1.6; margin: 20px 0; color: {$text};">{$intro}</p>
                            {$worldsBlock}
                            <p style="font-size: 13px; line-height: 1.6; color: {$muted}; margin: 24px 0 0;">{$ignore}</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" bgcolor="{$head}" style="background-color: {$head}; padding: 16px 20px; border-top: 1px solid {$border}; font-size: 12px; color: {$faint};">
                            &copy; NobleWars &middot; <a href="{$safeUnsub}" target="_blank" style="color: {$faint}; text-decoration: underline; word-break: break-all;">{$unsubscribeLabel}</a>
                        </td>
                    </tr>
                </table>
                <p style="font-size: 11px; color: {$faint}; margin: 12px 0 0;">
                    <a href="{$safeUnsub}" target="_blank" style="color: {$faint}; text-decoration: underline;">{$unsubscribeLabel}</a>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
};
