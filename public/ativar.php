<?php
/*****************************************/
/*     ATIVAR.PHP - CONTROLLER          */
/*     Ativação de Conta                */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';

// Carregar configurações
require_once(__DIR__ . '/configs/config.php');

// Conexão MySQLi
$conn = new mysqli($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);

// Verificar conexão
if ($conn->connect_error) {
    die(__('stats.config_load_error') . " (Activation DB)");
}
$conn->set_charset("utf8");

$error = '';
$success = '';
$resendSuccess = '';
$activated = false;

// Main Activation Logic
$action = $_REQUEST['action'] ?? $_REQUEST['akcja'] ?? '';
$inputUser = $_REQUEST['user'] ?? '';
$inputCode = $_REQUEST['code'] ?? $_REQUEST['code'] ?? $_REQUEST['password'] ?? '';
$_REQUEST['code'] = $inputCode;

if (($action === 'activate' || $action === 'aktywuj' || (!empty($inputUser) && !empty($inputCode) && isset($_GET['user']))) && !empty($inputUser) && !empty($inputCode)) {

    $user = $conn->real_escape_string($inputUser);
    $code = $conn->real_escape_string($inputCode);

    $checkQuery = "SELECT id, activated, code FROM conta WHERE name = '$user' LIMIT 1";
    $result = $conn->query($checkQuery);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ((int) ($row['activated'] ?? 0) === 1) {
            $error = __('public.activation.already_activated');
            $activated = true;
        } elseif (trim($row['code']) !== trim($inputCode)) {
            $error = __('public.activation.invalid_code');
        } else {
            $update = $conn->query("UPDATE conta SET activated = '1' WHERE id = '" . $row['id'] . "'");

            if ($update) {
                $success = __('public.activation.success');
                $activated = true;
            } else {
                $error = __('public.activation.technical_error');
            }
        }
    } else {
        $error = __('public.activation.user_not_found');
    }
}

// Reenviar código de activação por e-mail
$resendAction = $_REQUEST['action'] ?? $_POST['action'] ?? '';
if ($resendAction === 'resend_activation' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string)($_POST['email'] ?? ''));
    $lastResend = (int)($_SESSION['activation_resend_at'] ?? 0);
    if ($emailInput === '' || !filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
        $error = __('public.activation.resend_invalid_email');
    } elseif ($lastResend > 0 && (time() - $lastResend) < 60) {
        $error = __('public.activation.resend_wait');
    } else {
        $stmt = $conn->prepare("SELECT id, email, name, activated, code, language FROM conta WHERE email = ? AND banned = '0' LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $emailInput);
            $stmt->execute();
            $resRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($resRow && (string)($resRow['activated'] ?? '') !== '1') {
                $newCode = strtoupper(bin2hex(random_bytes(4)));
                $to = (string)$resRow['email'];
                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $dir = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
                $link = $scheme . $host . $dir . '/ativar.php?user=' . rawurlencode((string)$resRow['name']) . '&code=' . rawurlencode($newCode);

                // Idioma da conta + template com Unsubscribe
                $prevLocale = \App\Helpers\AccountMailHelper::applyLocaleForEmail($to);
                $subject = __('public.activation.register_mail_subject');
                $templateFunc = require __DIR__ . '/../app/Views/emails/activation.php';
                $unsubUrl = \App\Helpers\AccountMailHelper::emailUnsubscribeUrl($to);
                $dirBaseUrl = rtrim($scheme . $host . $dir, '/');
                $body = $templateFunc((string)$resRow['name'], $newCode, $link, $dirBaseUrl . '/graphic/index/noblewars.png', ($conf['index_theme'] ?? 'classic'), $unsubUrl);
                $sentOk = \App\Helpers\MailHelper::send($to, $subject, $body);
                \App\Core\LanguageManager::getInstance()->setLocale($prevLocale);
                if ($sentOk) {
                    $upd = $conn->prepare("UPDATE conta SET code = ? WHERE id = ?");
                    if ($upd) {
                        $rid = (int)$resRow['id'];
                        $upd->bind_param('si', $newCode, $rid);
                        $upd->execute();
                        $upd->close();
                    }
                }
            }
        }
        $_SESSION['activation_resend_at'] = time();
        $resendSuccess = __('public.activation.resend_sent');
    }
}

$conn->close();

// Determinar tema atual
$current_theme = $conf['index_theme'] ?? 'classic';

// Carregar a vista correspondente
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/ativar_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/ativar_modern.php';
} else {
    include __DIR__ . '/../app/Views/ativar_classic.php';
}