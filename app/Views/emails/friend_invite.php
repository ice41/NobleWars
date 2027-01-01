<?php
/**
 * HTML Email Template for Friend Invitation
 *
 * @param string $inviterName
 * @param string $inviteLink
 * @param string $personalMessage
 * @param string $logoUrl
 * @param string $unsubscribeUrl
 * @return string
 */
return function(string $inviterName, string $inviteLink, string $personalMessage = '', string $logoUrl = '', string $unsubscribeUrl = ''): string {
    $safeInviter = htmlspecialchars($inviterName, ENT_QUOTES, 'UTF-8');
    $safeLink = htmlspecialchars($inviteLink, ENT_QUOTES, 'UTF-8');
    $safeUnsub = htmlspecialchars($unsubscribeUrl, ENT_QUOTES, 'UTF-8');
    if (empty($logoUrl)) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $logoUrl = $protocol . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1:8000') . "graphic/index/noblewars.png";
    }
    $safeLogo = htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars(__('public.friend_invite_mail.title'), ENT_QUOTES, 'UTF-8');
    $greeting = htmlspecialchars(__('public.friend_invite_mail.greeting'), ENT_QUOTES, 'UTF-8');
    $intro = htmlspecialchars(__('public.friend_invite_mail.intro'), ENT_QUOTES, 'UTF-8');
    $intro = str_replace('{inviter}', '<strong>' . $safeInviter . '</strong>', $intro);
    $intro2 = htmlspecialchars(__('public.friend_invite_mail.intro2'), ENT_QUOTES, 'UTF-8');
    $button = htmlspecialchars(__('public.friend_invite_mail.button'), ENT_QUOTES, 'UTF-8');
    $hint = htmlspecialchars(__('public.friend_invite_mail.link_hint'), ENT_QUOTES, 'UTF-8');
    $ignore = htmlspecialchars(__('public.friend_invite_mail.ignore'), ENT_QUOTES, 'UTF-8');
    $unsubLabel = htmlspecialchars(__('public.mail.unsubscribe'), ENT_QUOTES, 'UTF-8');

    $personalMessageHtml = '';
    if (!empty($personalMessage)) {
        $personalMessageHtml = '<div style="background-color: #f1ebd8; border-left: 4px solid #8b5a2b; padding: 15px; margin: 25px 0; border-radius: 0 4px 4px 0; font-style: italic; color: #5d4037; box-sizing: border-box;">"'
            . htmlspecialchars($personalMessage, ENT_QUOTES, 'UTF-8') . '"</div>';
    }
    $unsubHtml = $safeUnsub !== ''
        ? '<p style="margin: 8px 0 0;"><a href="' . $safeUnsub . '" target="_blank" style="color: #7d7260; text-decoration: underline; word-break: break-all;">' . $unsubLabel . '</a></p>'
        : '';

    return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - NobleWars</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4e4bc; font-family: 'Georgia', 'Times New Roman', Times, serif; color: #2d1b10; -webkit-font-smoothing: antialiased;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4e4bc; padding: 20px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #f9f3e3; border: 3px double #7d510f; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); overflow: hidden;">
                    <tr>
                        <td align="center" style="background: linear-gradient(to bottom, #4a2f13 0%, #2d1b10 100%); padding: 20px; border-bottom: 3px double #7d510f;">
                            <img src="{$safeLogo}" alt="NobleWars" style="display: block; max-width: 180px; height: auto; border: 0;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="margin-top: 0; font-family: 'Georgia', serif; font-size: 20px; color: #7d510f; border-bottom: 1px solid #dcd1b4; padding-bottom: 10px;">{$title}</h2>
                            <p style="font-size: 16px; line-height: 1.6; margin: 20px 0;">{$greeting},</p>
                            <p style="font-size: 16px; line-height: 1.6; margin: 20px 0;">{$intro}</p>
                            {$personalMessageHtml}
                            <p style="font-size: 16px; line-height: 1.6; margin: 20px 0;">{$intro2}</p>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{$safeLink}" target="_blank" style="display: inline-block; padding: 14px 30px; background: linear-gradient(to bottom, #8b5a2b 0%, #6d4c41 100%); border: 2px solid #3e2723; border-radius: 4px; color: #f5f5dc; font-family: 'Georgia', serif; font-size: 18px; font-weight: bold; text-decoration: none;">{$button}</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-size: 14px; line-height: 1.6; color: #6d4c41; background-color: #f1ebd8; border-left: 4px solid #8b5a2b; padding: 10px 15px; margin: 25px 0; border-radius: 0 4px 4px 0; box-sizing: border-box;">
                                {$hint}<br>
                                <a href="{$safeLink}" target="_blank" style="color: #8b5a2b; word-break: break-all; text-decoration: underline;">{$safeLink}</a>
                            </p>
                            <p style="font-size: 12px; line-height: 1.6; color: #7d7260; margin: 20px 0 0;">{$ignore}</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background-color: #f1ebd8; padding: 25px 20px; border-top: 1px solid #dcd1b4; font-size: 12px; color: #7d7260;">
                            <p style="margin: 0 0 5px 0; font-weight: bold; color: #5d4037;">A Equipa NobleWars</p>
                            <p style="margin: 0;">&copy; 2026 NobleWars. Todos os direitos reservados.</p>
                            {$unsubHtml}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
};
