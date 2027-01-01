<?php
require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);
if (!$conn)
    die(__('stats.config_load_error') . ': ' . mysqli_connect_error());
mysqli_set_charset($conn, 'utf8');
mysqli_query($conn, "SET SESSION sql_mode = ''");

// language_helper.php ja foi carregado por bootstrap_public.php
init_locale();

$message = '';
$error = '';

// Cloudflare Turnstile (ativo apenas com as chaves preenchidas no config.php)
$turnstileSiteKey = trim((string) ($conf['turnstile_site_key'] ?? ''));
$turnstileEnabled = !empty($conf['turnstile_enabled'])
    && $conf['turnstile_enabled'] !== 'false'
    && $turnstileSiteKey !== ''
    && trim((string) ($conf['turnstile_secret_key'] ?? '')) !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));

    if ($turnstileEnabled && !\App\Helpers\TurnstileHelper::verify(
        (string) ($_POST['cf-turnstile-response'] ?? ''),
        (string) $conf['turnstile_secret_key'],
        (string) ($_SERVER['REMOTE_ADDR'] ?? '')
    )) {
        $error = __('public.register.errors.captcha_failed');
    } elseif (empty($email)) {
        $error = __('public.password_recovery.error_empty_email');
    } else {
        // Check if email exists (prepared statement)
        $stmt = mysqli_prepare($conn, "SELECT id, name FROM conta WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = time() + 3600; // 1 hour
            $created = time();
            $userId = (int)$user['id'];

            // Store token (prepared statement)
            $stmt = mysqli_prepare($conn, "INSERT INTO password_resets (user_id, token, expires, created_at) VALUES (?, ?, ?, ?)
                       ON DUPLICATE KEY UPDATE token = VALUES(token), expires = VALUES(expires), created_at = VALUES(created_at)");
            mysqli_stmt_bind_param($stmt, 'isis', $userId, $token, $expires, $created);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Send recovery email (idioma da conta + link Unsubscribe)
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $baseUrl = \App\Helpers\AccountMailHelper::buildBaseUrl();
            $resetLink = $scheme . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "/reset_password.php?token=$token";

            $prevLocale = \App\Helpers\AccountMailHelper::applyLocaleForEmail($email);
            $subject = __('public.recovery_mail.subject');

            // Load secure HTML email template
            $templateFunc = require(__DIR__ . '/../app/Views/emails/password_recovery.php');
            $unsubUrl = \App\Helpers\AccountMailHelper::emailUnsubscribeUrl($email, $baseUrl);
            $emailMessage = $templateFunc($user['name'], $resetLink, '', ($conf['index_theme'] ?? 'classic'), $unsubUrl);

            \App\Helpers\MailHelper::send($email, $subject, $emailMessage);
            \App\Core\LanguageManager::getInstance()->setLocale($prevLocale);

            $message = __('public.password_recovery.success_sent');
        } else {
            $error = __('public.password_recovery.error_email_not_found');
        }
    }
}

// Navigation menu
$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

// Determinar tema atual (Decidido pelo Admin no config.php)
$current_theme = $conf['index_theme'] ?? 'classic';

mysqli_close($conn);

// Carregar a vista correspondente
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/password_recovery_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/password_recovery_modern.php';
} else {
    include __DIR__ . '/../app/Views/password_recovery_classic.php';
}
?>