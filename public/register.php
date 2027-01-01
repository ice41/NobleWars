<?php
/*****************************************/
/*     REGISTER.PHP - MODERNIZADO       */
/*     100% FIEL AO ORIGINAL            */
/*     PHP 7+/8+ com MySQLi             */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';

if (isset($_GET['invite'])) {
    $_SESSION['invite_code'] = trim($_GET['invite']);
}

require_once(__DIR__ . '/configs/config.php');

// Conectar BD
$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);
if (!$conn)
	$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', $conf['db_name']);
if (!$conn)
	die(__('stats.config_load_error') . ': ' . mysqli_connect_error());

mysqli_query($conn, "SET SESSION sql_mode = ''");
mysqli_set_charset($conn, 'utf8');

// Funções auxiliares
function sql($query, $type = 'array')
{
	global $conn;
	$result = mysqli_query($conn, $query);
	if (!$result)
		return $type === 'array' ? 0 : array();
	if ($type === 'array') {
		$row = mysqli_fetch_row($result);
		return $row ? $row[0] : 0;
	} elseif ($type === 'assoc') {
		return mysqli_fetch_assoc($result);
	}
	return $result;
}

function cmp_str($str, $min, $max)
{
	$len = strlen($str);
	if ($len < $min)
		return "\005SHORT";
	if ($len > $max)
		return "\005LONG";
	return $str;
}

function generateActivationCode($length)
{
	try {
		return bin2hex(random_bytes(intdiv($length, 2)));
	} catch (\Exception $e) {
		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
		$str = "";
		for ($i = 0; $i < $length; $i++) {
			$str .= $chars[random_int(0, strlen($chars) - 1)];
		}
		return $str;
	}
}

// Variáveis
$mode = $_GET['mode'] ?? 'register';
$error = '';
$success = false;
$newUserId = 0;
$new_username = '';
$activation_code = '';
$activationEmailSent = false;
$nameTaken = false;
$emailTaken = false;

// Cloudflare Turnstile (ativo apenas com as chaves preenchidas no config.php)
$turnstileSiteKey = trim((string) ($conf['turnstile_site_key'] ?? ''));
$turnstileEnabled = !empty($conf['turnstile_enabled'])
    && $conf['turnstile_enabled'] !== 'false'
    && $turnstileSiteKey !== ''
    && trim((string) ($conf['turnstile_secret_key'] ?? '')) !== '';

// Processar Registo
if ($mode === 'register' && isset($_GET['action']) && $_GET['action'] === 'create') {
	$name = trim($_POST['name'] ?? '');
	$password = $_POST['password'] ?? '';
	$passwordConfirm = $_POST['password_confirm'] ?? '';
	$email = trim($_POST['email'] ?? '');
	$termsAccepted = $_POST['terms'] ?? 0;

	if ($turnstileEnabled && !\App\Helpers\TurnstileHelper::verify(
		(string) ($_POST['cf-turnstile-response'] ?? ''),
		(string) $conf['turnstile_secret_key'],
		(string) ($_SERVER['REMOTE_ADDR'] ?? '')
	)) {
		$error = __('public.register.errors.captcha_failed');
	} elseif ((int) $termsAccepted !== 1) {
		$error = __('public.register.errors.confirm_rules');
	} elseif (strlen($password) < 8) {
		$error = __('public.register.errors.pass_too_short', ['min' => 8]);
	} elseif ($password !== $passwordConfirm) {
		$error = __('public.register.errors.pass_mismatch');
	} else {
		$nameCheck = cmp_str($name, 4, 24);
		if ($nameCheck === "\005SHORT")
			$error = __('public.register.errors.name_too_short', ['min' => 4]);
		elseif ($nameCheck === "\005LONG")
			$error = __('public.register.errors.name_too_long', ['max' => 24]);
		elseif (!preg_match('/^[\p{L}\p{N}_]+$/u', $name))
			$error = __('public.register.errors.name_invalid');

		if (empty($error)) {
			if (strlen($email) < 4) {
				$error = __('public.register.errors.email_invalid');
			} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$error = __('public.register.errors.email_invalid');
			} else {
				$domain = substr(strrchr($email, "@"), 1);
				$dnsAvailable = @checkdnsrr("gmail.com", "MX");
				if ($dnsAvailable && !@checkdnsrr($domain, "MX")) {
					$error = __('public.register.errors.email_host_invalid');
				}
			}
		}

		if (empty($error)) {
			// Verificar duplicados
			$stmtUsername = mysqli_prepare($conn, "SELECT COUNT(id) FROM conta WHERE name = ?");
			mysqli_stmt_bind_param($stmtUsername, 's', $name);
			mysqli_stmt_execute($stmtUsername);
			$usernameCount = mysqli_fetch_array(mysqli_stmt_get_result($stmtUsername))[0];
			mysqli_stmt_close($stmtUsername);

			$stmtEmail = mysqli_prepare($conn, "SELECT COUNT(id) FROM conta WHERE LOWER(email) = LOWER(?)");
			mysqli_stmt_bind_param($stmtEmail, 's', $email);
			mysqli_stmt_execute($stmtEmail);
			$emailCount = mysqli_fetch_array(mysqli_stmt_get_result($stmtEmail))[0];
			mysqli_stmt_close($stmtEmail);

			if ($usernameCount > 0) {
				$error = __('public.register.errors.name_taken');
				$nameTaken = true;
			} elseif ($emailCount > 0) {
				$emailTaken = true;
				$error = __('public.register.errors.email_taken');
			} else {
				// Criar conta
				$passwordHash = \App\Helpers\SecurityHelper::hashPassword($password);
				$dateReg = time();
				$ipReg = $_SERVER['REMOTE_ADDR'];

				// Gerar código de ativação (32 caracteres)
				$activation_code = generateActivationCode(32);

				// SECURITY FIX: Explicitly set admin = 0 to prevent privilege escalation
				$accountLanguage = function_exists('current_locale') ? current_locale() : 'pt_PT';
				$stmtInsert = mysqli_prepare($conn, "INSERT INTO conta (name, password, email, date_reg, ip_reg, code, admin, activated, language) VALUES (?, ?, ?, ?, ?, ?, 0, 0, ?)");
				mysqli_stmt_bind_param($stmtInsert, 'sssssss', $name, $passwordHash, $email, $dateReg, $ipReg, $activation_code, $accountLanguage);
				if (mysqli_stmt_execute($stmtInsert)) {
					$newUserId = mysqli_insert_id($conn);
					if (session_status() === PHP_SESSION_NONE) { session_start(); }
					// Enviar e-mail de ativação com o código e o link
					$emailSent = false;
					try {
						$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
						$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
						$dir = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
						$activationLink = $scheme . $host . $dir . '/ativar.php?user=' . rawurlencode($name) . '&code=' . rawurlencode($activation_code);
						$templateFunc = require(__DIR__ . '/../app/Views/emails/activation.php');
						$unsubUrl = \App\Helpers\AccountMailHelper::emailUnsubscribeUrl($email);
						$emailMessage = $templateFunc($name, $activation_code, $activationLink, '', ($conf['index_theme'] ?? 'classic'), $unsubUrl);
						$emailSent = \App\Helpers\MailHelper::send($email, __('public.activation.register_mail_subject'), $emailMessage);
					} catch (\Throwable $e) {
						error_log('[REGISTER MAIL] ' . $e->getMessage());
					}
					$_SESSION['register_success'] = [
						'id' => (int) $newUserId,
						'username' => $name,
						'activation_code' => $activation_code,
						'email_sent' => $emailSent,
					];
					header("Location: register.php?mode=success");
					exit;
				} else {
					$error = __('public.register.errors.create_error', ['error' => mysqli_error($conn)]);
				}
			}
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

// Modo Sucesso (apenas dados da propria sessao; nunca por ID no URL)
if ($mode === 'success') {
	$regSuccess = $_SESSION['register_success'] ?? null;
	if (is_array($regSuccess) && !empty($regSuccess['username'])) {
		$success = true;
		$new_username = (string) $regSuccess['username'];
		$activation_code = (string) ($regSuccess['activation_code'] ?? '');
		$activationEmailSent = !empty($regSuccess['email_sent']);
	}
}

// Determinar tema atual (Decidido pelo Admin no config.php)
$current_theme = $conf['index_theme'] ?? 'classic';

mysqli_close($conn);

// Carregar a vista correspondente
if ($current_theme === 'newgen') {
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/register_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/register_modern.php';
} else {
    include __DIR__ . '/../app/Views/register_classic.php';
}
?>
