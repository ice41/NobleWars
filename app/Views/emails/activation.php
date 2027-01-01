<?php
/**
 * HTML Email Template for Account Activation
 *
 * @param string $username
 * @param string $code
 * @param string $activationLink
 * @param string $logoUrl
 * @param string $theme  'classic' (default) | 'newgen'
 * @return string
 */
return function (string $username, string $code, string $activationLink, string $logoUrl = '', string $theme = 'classic', string $unsubscribeUrl = ''): string {
    $safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $safeUnsub = htmlspecialchars($unsubscribeUrl, ENT_QUOTES, 'UTF-8');
    $unsubLabel = htmlspecialchars(__('public.mail.unsubscribe'), ENT_QUOTES, 'UTF-8');
    $unsubHtml = $safeUnsub !== ''
        ? ' &middot; <a href="' . $safeUnsub . '" target="_blank" style="color: inherit; text-decoration: underline; word-break: break-all;">' . $unsubLabel . '</a>'
        : '';
    $safeCode = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
    $safeLink = htmlspecialchars($activationLink, ENT_QUOTES, 'UTF-8');
    if ($logoUrl === '') {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $logoUrl = $protocol . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1') . '/graphic/index/noblewars.png';
    }
    $safeLogo = htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars(__('public.activation.register_mail_title'), ENT_QUOTES, 'UTF-8');
    $greeting = htmlspecialchars(__('public.activation.register_mail_greeting'), ENT_QUOTES, 'UTF-8');
    $intro = htmlspecialchars(__('public.activation.register_mail_intro'), ENT_QUOTES, 'UTF-8');
    $button = htmlspecialchars(__('public.activation.register_mail_button'), ENT_QUOTES, 'UTF-8');
    $hint = htmlspecialchars(__('public.activation.register_mail_link_hint'), ENT_QUOTES, 'UTF-8');
    $ignore = htmlspecialchars(__('public.activation.register_mail_ignore'), ENT_QUOTES, 'UTF-8');
    $codeLabel = htmlspecialchars(__('public.activation.activation_code'), ENT_QUOTES, 'UTF-8');

    if ($theme === 'newgen') {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - NobleWars</title>
</head>
<body style="margin: 0; padding: 0; background-color: #080706; font-family: 'Inter', Arial, Helvetica, sans-serif; color: #f3efe8;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#080706" style="background-color: #080706; padding: 24px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#12100d" style="max-width: 600px; background-color: #12100d; border: 1px solid #2a241d; border-radius: 6px; overflow: hidden;">
                    <tr>
                        <td align="center" bgcolor="#0e0c0a" style="background-color: #0e0c0a; padding: 22px 20px; border-bottom: 1px solid #2a241d;">
                            <img src="{$safeLogo}" alt="NobleWars" style="display: block; max-width: 160px; height: auto; border: 0;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 36px 30px; background-color: #12100d;">
                            <h2 style="margin: 0 0 20px; font-family: Georgia, 'Times New Roman', serif; font-size: 21px; letter-spacing: 1px; color: #d8b26a; border-bottom: 1px solid #2a241d; padding-bottom: 12px;">{$title}</h2>
                            <p style="font-size: 15px; line-height: 1.6; margin: 20px 0; color: #f3efe8;">{$greeting} <strong style="color: #ffffff;">{$safeUsername}</strong>,</p>
                            <p style="font-size: 15px; line-height: 1.6; margin: 20px 0; color: #d6cfc4;">{$intro}</p>
                            <p style="font-size: 13px; line-height: 1.6; margin: 20px 0 6px; color: #a8a198; text-transform: uppercase; letter-spacing: 1px;">{$codeLabel}</p>
                            <p style="font-size: 21px; font-weight: bold; letter-spacing: 3px; color: #d8b26a; background-color: #181410; border: 1px dashed #8b5a2b; padding: 12px 16px; border-radius: 4px; word-break: break-all;">{$safeCode}</p>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{$safeLink}" target="_blank" style="display: inline-block; padding: 14px 32px; background-color: #8b5a2b; border: 1px solid #b07a3f; border-radius: 4px; color: #f3efe8; font-family: Georgia, 'Times New Roman', serif; font-size: 16px; font-weight: bold; letter-spacing: 1px; text-decoration: none;">{$button}</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-size: 13px; line-height: 1.6; color: #a8a198; background-color: #181410; border-left: 3px solid #8b5a2b; padding: 10px 15px; margin: 25px 0; border-radius: 0 4px 4px 0;">{$hint}<br><a href="{$safeLink}" style="color: #d8b26a; word-break: break-all;">{$safeLink}</a></p>
                            <p style="font-size: 12px; line-height: 1.6; color: #6f695f; margin: 20px 0 0;">{$ignore}</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" bgcolor="#0e0c0a" style="background-color: #0e0c0a; padding: 16px 20px; border-top: 1px solid #2a241d; font-size: 11px; color: #6f695f;">
                            &copy; NobleWars{$unsubHtml}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - NobleWars</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4e4bc; font-family: 'Georgia', 'Times New Roman', Times, serif; color: #2d1b10;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4e4bc; padding: 20px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #f9f3e3; border: 3px double #7d510f; border-radius: 8px; overflow: hidden;">
                    <tr>
                        <td align="center" style="background: linear-gradient(to bottom, #4a2f13 0%, #2d1b10 100%); padding: 20px; border-bottom: 3px double #7d510f;">
                            <img src="{$safeLogo}" alt="NobleWars" style="display: block; max-width: 180px; height: auto; border: 0;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="margin-top: 0; font-family: 'Georgia', serif; font-size: 20px; color: #7d510f; border-bottom: 1px solid #dcd1b4; padding-bottom: 10px;">{$title}</h2>
                            <p style="font-size: 16px; line-height: 1.6; margin: 20px 0;">{$greeting} <strong>{$safeUsername}</strong>,</p>
                            <p style="font-size: 16px; line-height: 1.6; margin: 20px 0;">{$intro}</p>
                            <p style="font-size: 14px; line-height: 1.6; margin: 20px 0; color: #6d4c41;">{$codeLabel}</p>
                            <p style="font-size: 22px; font-weight: bold; letter-spacing: 3px; color: #7d510f; background-color: #f1ebd8; border: 1px dashed #8b5a2b; padding: 12px 16px; border-radius: 4px; word-break: break-all;">{$safeCode}</p>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{$safeLink}" target="_blank" style="display: inline-block; padding: 14px 30px; background: linear-gradient(to bottom, #8b5a2b 0%, #6d4c41 100%); border: 2px solid #3e2723; border-radius: 4px; color: #f5f5dc; font-family: 'Georgia', serif; font-size: 18px; font-weight: bold; text-decoration: none;">{$button}</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-size: 14px; line-height: 1.6; color: #6d4c41; background-color: #f1ebd8; border-left: 4px solid #8b5a2b; padding: 10px 15px; margin: 25px 0; border-radius: 0 4px 4px 0;">{$hint}<br><a href="{$safeLink}" style="color: #7d510f; word-break: break-all;">{$safeLink}</a></p>
                            <p style="font-size: 13px; line-height: 1.6; color: #6d4c41; margin: 20px 0 0;">{$ignore}</p>
                        </td>
                    </tr>
                </table>
                <p style="font-size: 12px; color: #6d4c41; margin: 16px 0 0;">© NobleWars{$unsubHtml}</p>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
};
