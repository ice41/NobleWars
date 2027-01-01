<?php
define('NEW_ENGINE_ACTIVE', true);

// Saneamento de erros + log privado do operador (o que se mostra ao jogador
// nunca pode revelar como o motor entrega/executa código).
$nwReporterFile = __DIR__ . '/../app/EngineErrorReporter.php';
if (is_file($nwReporterFile)) {
    require_once $nwReporterFile;
}
/*****************************************/
/*     INDEX.PHP - MODERNIZADO          */
/*     100% FIEL AO ORIGINAL            */
/*     PHP 7+/8+ com MySQLi             */
/*****************************************/

// Erro handler global: captura TUDO, incluindo erros fatais do bootstrap
set_error_handler(function ($severity, $message, $file, $line) {
    // Respeitar @ / error_reporting() (ver public/game.php para detalhes):
    // em PHP 8 os avisos suprimidos com @ chegam aqui e não podem ser fatais.
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// Nunca revelar ao utilizador que o motor executa código dinamicamente.
// Remove marcadores internos (eval) de mensagens, caminhos e stack traces
// antes de os mostrar nas páginas de erro.
if (!function_exists('nw_public_error_clean')) {
    function nw_public_error_clean($value)
    {
        if (class_exists('EngineErrorReporter')) {
            return EngineErrorReporter::sanitize($value);
        }
        if (!is_string($value) || $value === '') {
            return $value;
        }
        // "ficheiro.php(36) : eval()'d code (linha 215)" -> "ficheiro.php"
        $value = preg_replace('/\(\d+\)\s*:\s*eval\(\)\'d code(\s*\(linha \d+\))?/i', '', $value);
        $value = preg_replace('/:\s*eval\(\)\'d code/i', '', $value);
        $value = preg_replace('/eval\(\)\'d code/i', '', $value);
        $value = preg_replace('/eval\(\)/i', '', $value);

        return $value;
    }
}

try {
    // Configuração de cookies de sessão para suportar subdomínios
    require_once(__DIR__ . '/configs/config.php');

    // Atributos do cookie de sessão definidos num só sítio.
    if (is_file(__DIR__ . '/session_boot.php')) { require_once(__DIR__ . '/session_boot.php'); }
    if (function_exists('noblewars_start_session')) { noblewars_start_session(); } else { session_start(); }

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// CoreFetcher: carrega ficheiros críticos do servidor central
require_once(__DIR__ . '/../app/CoreFetcher.php');
if (!class_exists('CoreFetcher')) {
    throw new Exception('Classe CoreFetcher não encontrada. O pacote do motor está incompleto ou corrompido — volta a enviar a instalação completa.');
}
\CoreFetcher::init();

// ============================
// FALLBACK LOCAL: Lê todas as credenciais do ficheiro do mundo
// (Definido ANTES do CoreFetcher::load() para garantir que
//  a versão com __DIR__ correto (public/) é usada)
// ============================
if (!function_exists('get_world_db_config')) {
function get_world_db_config($world) {
    $world = (string)$world;

    // ============================
    // 1. Obter credenciais padrão do $conf global ou do database.php
    // ============================
    global $conf;
    $defaultHost = $conf['db_host'] ?? null;
    $defaultUser = $conf['db_user'] ?? null;
    $defaultPass = $conf['db_pass'] ?? null;
    $defaultDb   = $conf['db_name'] ?? null;

    if ($defaultHost === null) {
        // Tenta carregar o database.php usando caminhos alternativos
        $dbPaths = [
            __DIR__ . '/../app/Config/database.php',
        ];
        foreach ($dbPaths as $dbConfigFile) {
            if (file_exists($dbConfigFile)) {
                $savedConf = $conf;
                @include $dbConfigFile;
                $defaultHost = $conf['db_host'] ?? 'localhost';
                $defaultUser = $conf['db_user'] ?? 'root';
                $defaultPass = $conf['db_pass'] ?? '';
                $defaultDb   = $conf['db_name'] ?? '';
                $conf = $savedConf;
                break;
            }
        }
        if ($defaultHost === null) {
            $defaultHost = 'localhost';
            $defaultUser = 'root';
            $defaultPass = '';
            $defaultDb   = '';
        }
    }

    // ============================
    // 2. Extrair prefixo do hosting (db_prefix explícito > extração automática)
    // ============================
    $prefix = $conf['db_prefix'] ?? '';
    
    // Fallback: extrair prefixo do nome da base de dados principal
    if (empty($prefix) && !empty($defaultDb)) {
        if (str_ends_with($defaultDb, 'index_tw')) {
            $prefix = substr($defaultDb, 0, -strlen('index_tw'));
        } elseif (str_ends_with($defaultDb, 'index')) {
            $prefix = substr($defaultDb, 0, -strlen('index'));
        } else {
            $lastUnderscore = strrpos($defaultDb, '_');
            if ($lastUnderscore !== false) {
                $prefix = substr($defaultDb, 0, $lastUnderscore + 1);
            }
        }
    }

    // ============================
    // 3. Validar world ID (prevenir path traversal)
    // ============================
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $world)) {
        return [
            'host' => $defaultHost,
            'user' => $defaultUser,
            'pass' => $defaultPass,
            'name' => $prefix . 'lan_invalid',
        ];
    }

    // ============================
    // 4. Tentar vários caminhos para o ficheiro de configuração do mundo
    // ============================
    $worldDbName = $prefix . 'lan_' . $world;

    $pathsToTry = [
        __DIR__ . '/../app/Config/Worlds/' . $world . '.php',
    ];

    $worldConfigFile = null;
    foreach ($pathsToTry as $p) {
        $realPath = realpath($p);
        if ($realPath !== false && file_exists($realPath)) {
            $worldConfigFile = $realPath;
            break;
        }
    }

    $defaultConfig = [
        'host' => $defaultHost,
        'user' => $defaultUser,
        'pass' => $defaultPass,
        'name' => $worldDbName,
    ];

    if ($worldConfigFile !== null) {
        $config = @include $worldConfigFile;
        if (is_array($config)) {
            return [
                'host' => $config['db_host'] ?? $defaultConfig['host'],
                'user' => $config['db_user'] ?? $defaultConfig['user'],
                'pass' => $config['db_pw'] ?? ($config['db_pass'] ?? $defaultConfig['pass']),
                'name' => $config['db_name'] ?? $defaultConfig['name'],
            ];
        }
        error_log('[get_world_db_config] world config file loaded but not array: ' . $worldConfigFile);
    } else {
        error_log('[get_world_db_config] world config file NOT FOUND for world=' . $world . '. Tried: ' . implode(', ', $pathsToTry) . ' | prefix=' . $prefix . ' | fallback=' . $worldDbName);
    }
    
    return $defaultConfig;
}
}

\CoreFetcher::load('Helpers/helpers.php');
\CoreFetcher::load('Helpers/language_helper.php');

// Set Security Headers
\App\Helpers\SecurityHelper::setHeaders();

// Initialize language system
if (function_exists('init_locale')) {
    init_locale();
} else {
    throw new Exception('init_locale() não definida — CoreFetcher não carregou language_helper.php');
}

// Conectar BD
$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);
if (!$conn)
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', $conf['db_name']);
if (!$conn)
    die(__('stats.config_load_error') . ': ' . mysqli_connect_error());

mysqli_set_charset($conn, 'utf8');
mysqli_query($conn, "SET SESSION sql_mode = ''");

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

/**
 * Helper para prepared statements MySQLi.
 * Suporta SELECT, INSERT, UPDATE e DELETE com bind dinâmico de parâmetros.
 */
function sql_prepare($conn, $query, $params = [], $type = 'array')
{
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        return $type === 'array' ? 0 : ($type === 'assoc' ? [] : false);
    }

    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // INSERT, UPDATE, DELETE não retornam result set
    if ($result === false) {
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        return $affected;
    }

    $ret = null;
    if ($type === 'array') {
        $row = mysqli_fetch_row($result);
        $ret = $row ? $row[0] : 0;
    } elseif ($type === 'assoc') {
        $ret = mysqli_fetch_assoc($result);
    } else {
        $ret = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    mysqli_stmt_close($stmt);
    return $ret;
}

/**
 * Garante que a tabela de rate limiting por IP existe.
 */
function ensureLoginAttemptsTable($conn)
{
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS login_attempts (
        ip VARCHAR(45) PRIMARY KEY,
        attempts INT NOT NULL DEFAULT 0,
        last_attempt INT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

/**
 * Verifica se o IP está bloqueado devido a tentativas falhadas.
 * Retorna mensagem de erro ou string vazia se não estiver bloqueado.
 */
function checkIpRateLimit($conn, $ip)
{
    ensureLoginAttemptsTable($conn);
    $now = time();
    $blockTime = 15 * 60; // 15 minutos

    $rateData = sql_prepare($conn, "SELECT attempts, last_attempt FROM login_attempts WHERE ip = ?", [$ip], 'assoc');

    if ($rateData && (int)$rateData['attempts'] >= 5) {
        $elapsed = $now - (int)$rateData['last_attempt'];
        if ($elapsed < $blockTime) {
            $remaining = ceil(($blockTime - $elapsed) / 60);
            return __('public.index.error_too_many_attempts', ['minutes' => $remaining])
                ?: "Demasiadas tentativas falhadas. Tente novamente em {$remaining} minuto(s).";
        } else {
            // Bloqueio expirou, resetar
            sql_prepare($conn, "DELETE FROM login_attempts WHERE ip = ?", [$ip]);
        }
    }

    return '';
}

/**
 * Regista uma tentativa de login falhada por IP (incremento atómico).
 */
function recordFailedLogin($conn, $ip)
{
    ensureLoginAttemptsTable($conn);
    $now = time();

    // Incremento atómico para evitar race conditions entre pedidos concorrentes
    sql_prepare(
        $conn,
        "INSERT INTO login_attempts (ip, attempts, last_attempt) VALUES (?, 1, ?)
         ON DUPLICATE KEY UPDATE attempts = attempts + 1, last_attempt = ?",
        [$ip, $now, $now]
    );
}

/**
 * Limpa as tentativas de login falhadas por IP (login bem-sucedido).
 */
function clearFailedLogins($conn, $ip)
{
    ensureLoginAttemptsTable($conn);
    sql_prepare($conn, "DELETE FROM login_attempts WHERE ip = ?", [$ip]);
}

function GetClientIP()
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return '127.0.0.1';
    }
    return $ip;
}

// Variáveis
$error = '';
$speedlogin = false;
$can_log = true;
$selectWorld = false;

// Cloudflare Turnstile (ativo apenas com as chaves preenchidas no config.php)
$turnstileSiteKey = trim((string) ($conf['turnstile_site_key'] ?? ''));
$turnstileEnabled = !empty($conf['turnstile_enabled'])
    && $conf['turnstile_enabled'] !== 'false'
    && $turnstileSiteKey !== ''
    && trim((string) ($conf['turnstile_secret_key'] ?? '')) !== '';
$login_theme = $conf['index_theme'] ?? 'classic';
$loginTurnstileRequired = $turnstileEnabled && in_array($login_theme, ['classic', 'modern'], true);

// Processar logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (!isset($_GET['csrf_token']) || !is_string($_GET['csrf_token']) || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $_GET['csrf_token'])) {
        die("Token CSRF inválido.");
    }
    $ip = GetClientIP();
    $loggedUserId = (int) ($_SESSION['user_id'] ?? 0);
    if ($loggedUserId > 0) {
        sql_prepare($conn, "DELETE FROM conecoes WHERE client_ip = ? AND client_id = ?", [$ip, $loggedUserId]);
    }
    session_destroy();

    // Limpar cookie de sessão do mundo ativo
    $currentWorld = get_active_world();
    setcookie('session_' . $currentWorld, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => get_cookie_domain(),
        'secure' => $conf['is_https'] ?? false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    
    setcookie('session', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => get_cookie_domain(),
        'secure' => $conf['is_https'] ?? false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    header('Location: index.php');
    exit;
}

// ============================
// RECUPERAÇÃO DE SENHA — passo 1: enviar token por email
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'forgot_password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $_POST['csrf_token'])) {
        die("Token CSRF inválido.");
    }
    // Rate limiting: max 3 recovery requests per 15 minutes per IP
    $recoveryRateKey = 'pw_recovery_attempts';
    $recoveryAttempts = $_SESSION[$recoveryRateKey] ?? ['count' => 0, 'first_at' => 0];
    if (time() - ($recoveryAttempts['first_at'] ?? 0) > 900) {
        $recoveryAttempts = ['count' => 0, 'first_at' => time()];
    }
    if ($recoveryAttempts['count'] >= 3) {
        $recoveryMsg = 'Demasiados pedidos de recuperação. Aguarde 15 minutos.';
        $error = '';
    } else {
    $recoveryAttempts['count']++;
    if (empty($recoveryAttempts['first_at'])) $recoveryAttempts['first_at'] = time();
    $_SESSION[$recoveryRateKey] = $recoveryAttempts;
    $recoveryEmail = strtolower(trim($_POST['recovery_email'] ?? ''));
    $recoveryMsg   = '';
    // Sempre mostrar mensagem genérica (não revelar se email existe)
    $recoveryMsg = __('public.index.recovery_sent', []) ?: "Se o e-mail estiver registado, receberá uma mensagem em instantes.";

    if (filter_var($recoveryEmail, FILTER_VALIDATE_EMAIL)) {
        $foundUser = sql_prepare($conn, "SELECT * FROM conta WHERE LOWER(email) = ? LIMIT 1", [$recoveryEmail], 'assoc');
        if ($foundUser) {
            $token     = bin2hex(random_bytes(20));
            $expiresAt = time() + 900; // 15 minutos
            // Guardar token na sessão (sem cronjob, sem tabela extra)
            $_SESSION['pw_recovery'] = [
                'token'      => $token,
                'user_id'    => $foundUser['id'],
                'expires_at' => $expiresAt,
            ];

            $baseUrl   = ((!empty($conf['is_https']) && $conf['is_https']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . strtok($_SERVER['REQUEST_URI'] ?? '/index.php', '?');
            $resetLink = $baseUrl . "?action=reset_password_form&token=" . urlencode($token);

            // E-mail de recuperação no idioma da conta + link Unsubscribe
            $prevLocale = \App\Helpers\AccountMailHelper::applyLocaleForEmail($recoveryEmail);
            $templateFunc = require __DIR__ . '/../app/Views/emails/password_recovery.php';
            $unsubUrl = \App\Helpers\AccountMailHelper::emailUnsubscribeUrl($recoveryEmail);
            $emailBody = $templateFunc((string)($foundUser['name'] ?? ''), $resetLink, '', ($conf['index_theme'] ?? 'classic'), $unsubUrl);

            \App\Helpers\MailHelper::send(
                $recoveryEmail,
                __('public.recovery_mail.subject'),
                $emailBody
            );
            \App\Core\LanguageManager::getInstance()->setLocale($prevLocale);
        }
    }
    } // close else rate limit
    $error = ''; // limpar erros
    $recovery_message = $recoveryMsg;
}

// ============================
// RECUPERAÇÃO DE SENHA — passo 2: validar token e redefinir
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'do_reset_password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $_POST['csrf_token'])) {
        die("Token CSRF inválido.");
    }
    $token         = trim($_POST['reset_token'] ?? '');
    $newPassword   = $_POST['new_password'] ?? '';
    $confirmPass   = $_POST['confirm_password'] ?? '';
    $resetError    = '';
    $resetSuccess  = false;

    $storedRecovery = $_SESSION['pw_recovery'] ?? null;
    if (!$storedRecovery || $storedRecovery['token'] !== $token || time() > $storedRecovery['expires_at']) {
        $resetError = "Link de recuperação inválido ou expirado. Solicite um novo.";
    } elseif (strlen($newPassword) < 6) {
        $resetError = "A nova senha deve ter pelo menos 6 caracteres.";
    } elseif ($newPassword !== $confirmPass) {
        $resetError = "As senhas não coincidem.";
    } else {
        $newHash   = \App\Helpers\SecurityHelper::hashPassword($newPassword);
        $userId    = (int)$storedRecovery['user_id'];
        sql_prepare($conn, "UPDATE conta SET password = ? WHERE id = ?", [$newHash, $userId]);
        unset($_SESSION['pw_recovery']); // invalidar token após uso
        $resetSuccess = true;
    }
}

// Processar seleção de mundo
if (isset($_GET['action']) && $_GET['action'] === 'select_world') {
    if (!isset($_GET['csrf_token']) || !is_string($_GET['csrf_token']) || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $_GET['csrf_token'])) {
        die("Token CSRF inválido.");
    }
    $userid = (int) ($_SESSION['user_id'] ?? 0);
    $userAccount = $userid > 0
        ? sql_prepare($conn, "SELECT id, banned, activated FROM conta WHERE id = ? LIMIT 1", [$userid], 'assoc')
        : null;

    if ($userid > 0 && is_array($userAccount) && (int)($userAccount['banned'] ?? 0) === 0 && (string)($userAccount['activated'] ?? '') === '1') {
        $world = $_GET['world'] ?? get_active_world();
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $world)) {
            die("Nome de mundo inválido.");
        }
        // Mundo fechado: não permitir seleccionar
        $worldCfgFile = __DIR__ . '/../app/Config/Worlds/' . $world . '.php';
        $worldCfg = is_file($worldCfgFile) ? include $worldCfgFile : [];
        if (is_array($worldCfg) && !empty($worldCfg['is_closed'])) {
            header('Location: index.php');
            exit;
        }
        $world = mysqli_real_escape_string($conn, $world);

        // OBTER CREDENCIAIS COMPLETAS DO MUNDO
        $worldDbConfig = get_world_db_config($world);

        // Conectar à base de dados do mundo usando as SUAS credenciais
        $worldConn = @mysqli_connect(
            $worldDbConfig['host'], 
            $worldDbConfig['user'], 
            $worldDbConfig['pass'], 
            $worldDbConfig['name']
        );
        
        if (!$worldConn) {
            $worldConn = @mysqli_connect(
                $worldDbConfig['host'], 
                $worldDbConfig['user'], 
                '', 
                $worldDbConfig['name']
            );
        }

        if ($worldConn) {
            mysqli_query($worldConn, "SET SESSION sql_mode = ''");
            mysqli_set_charset($worldConn, 'utf8');

            $sid = bin2hex(random_bytes(16));
            $hkey = bin2hex(random_bytes(16));
            $expiresAt = time() + 86400;

            $sessionInserted = false;
            try {
                $sessionInserted = sql_prepare($worldConn, "INSERT INTO sessions (sid, userid, hkey, expires_at) VALUES (?, ?, ?, ?)", [$sid, $userid, $hkey, $expiresAt]) !== false;
                if (!$sessionInserted && stripos((string) mysqli_error($worldConn), 'expires_at') !== false) {
                    $sessionInserted = sql_prepare($worldConn, "INSERT INTO sessions (sid, userid, hkey) VALUES (?, ?, ?)", [$sid, $userid, $hkey]) !== false;
                }
            } catch (\Throwable $e) {
                if (stripos($e->getMessage(), 'Unknown column') !== false && strpos($e->getMessage(), 'expires_at') !== false) {
                    $sessionInserted = sql_prepare($worldConn, "INSERT INTO sessions (sid, userid, hkey) VALUES (?, ?, ?)", [$sid, $userid, $hkey]) !== false;
                } else {
                    throw $e;
                }
            }

            if (!$sessionInserted) {
                $error = __('public.index.error_world_connection', ['world' => $world]) . ': ' . mysqli_error($worldConn);
                mysqli_close($worldConn);
            } else {
                mysqli_close($worldConn);

                set_session_cookie($sid, 86400, $world);
                $_SESSION['world'] = $world;

                header('Location: ' . get_world_url($world, 'game.php?screen=overview'));
                exit;
            }
        } else {
            $error = __('public.index.error_world_db_not_found', ['world' => $world, 'db' => $worldDbConfig['name']]);
        }
    } else {
        header('Location: index.php');
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'login' && isset($_POST['user'])) {
    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $_POST['csrf_token'])) {
        $error = "Token CSRF inválido.";
    } elseif ($loginTurnstileRequired && !\App\Helpers\TurnstileHelper::verify(
        (string) ($_POST['cf-turnstile-response'] ?? ''),
        (string) $conf['turnstile_secret_key'],
        GetClientIP()
    )) {
        $error = __('public.register.errors.captcha_failed');
    } else {
        // ── RATE LIMITING POR IP ─────────────────────
        $clientIp = GetClientIP();
        $rateLimitError = checkIpRateLimit($conn, $clientIp);

        if ($rateLimitError) {
            $error = $rateLimitError;
        } else {

        $username = trim($_POST['user']);
        $password = $_POST['password'] ?? '';

        $user = sql_prepare($conn, "SELECT * FROM conta WHERE name = ? LIMIT 1", [$username], 'assoc');
        $passwordOk = $user && \App\Helpers\SecurityHelper::verifyPassword($password, $user['password']);
        $loginBlockedReason = '';

        if ($passwordOk) {
            if ((int)($user['banned'] ?? 0) !== 0) {
                $loginBlockedReason = __('public.index.error_account_banned') ?: 'A sua conta está banida.';
            } elseif ((string)($user['activated'] ?? '') !== '1') {
                $loginBlockedReason = __('public.index.error_account_not_activated') ?: 'A sua conta ainda não foi activada.';
            }
        }

        if ($passwordOk && $loginBlockedReason === '') {
            // Login com sucesso — limpar tentativas falhadas por IP
            clearFailedLogins($conn, $clientIp);

            if (substr($user['password'], 0, 4) !== '$2y$') {
                $newHash = \App\Helpers\SecurityHelper::hashPassword($password);
                $userIdHash = (int)$user['id'];
                sql_prepare($conn, "UPDATE conta SET password = ? WHERE id = ?", [$newHash, $userIdHash]);
                $user['password'] = $newHash;
            }

            $_SESSION['user_id'] = $user['id'];
            try {
                \App\Helpers\AccountMailHelper::touchLastSeen((int)$user['id']);
            } catch (\Throwable $e) {
                error_log('[ACCOUNT MAIL] login: ' . $e->getMessage());
            }
            session_regenerate_id(true);
            $userIdVal = (int)$user['id'];
            $conHasLastSeen = false;
            $conCol = @mysqli_query($conn, "SHOW COLUMNS FROM conecoes LIKE 'last_seen'");
            if ($conCol && mysqli_num_rows($conCol) > 0) {
                $conHasLastSeen = true;
            } elseif (@mysqli_query($conn, "ALTER TABLE conecoes ADD COLUMN last_seen INT NULL DEFAULT NULL")) {
                $conCol2 = @mysqli_query($conn, "SHOW COLUMNS FROM conecoes LIKE 'last_seen'");
                $conHasLastSeen = $conCol2 && mysqli_num_rows($conCol2) > 0;
            }
            sql_prepare($conn, "DELETE FROM conecoes WHERE client_ip = ? AND client_id = ?", [$clientIp, $userIdVal]);
            if ($conHasLastSeen) {
                sql_prepare($conn, "INSERT INTO conecoes (client_ip, client_id, last_seen) VALUES (?, ?, ?)", [$clientIp, $userIdVal, time()]);
            } else {
                sql_prepare($conn, "INSERT INTO conecoes (client_ip, client_id) VALUES (?, ?)", [$clientIp, $userIdVal]);
            }

            $login_time = time();

            $worlds = array_filter(explode(';', $user['game_servers']));
            foreach ($worlds as $world) {
                $cleanWorld = trim($world);
                
                // OBTER CREDENCIAIS COMPLETAS DO MUNDO
                $worldDbConfig = get_world_db_config($cleanWorld);
                
                $worldConn = @mysqli_connect(
                    $worldDbConfig['host'], 
                    $worldDbConfig['user'], 
                    $worldDbConfig['pass'], 
                    $worldDbConfig['name']
                );
                
                if ($worldConn) {
                    mysqli_query($worldConn, "SET SESSION sql_mode = ''");
                    $userIdValWorld = (int)$user['id'];
                    $usernameWorld = $user['name'];
                    sql_prepare($worldConn, "INSERT INTO logins (userid, username, time, ip) VALUES (?, ?, ?, ?)", [$userIdValWorld, $usernameWorld, $login_time, $clientIp]);
                    mysqli_close($worldConn);
                }
            }

            $speedlogin = true;
            $can_log = false;
            $selectWorld = true;
            $user_info = $user;
            $user_info['game_servers'] = $worlds;
        } else {
            // Login falhado ou conta bloqueada — registar tentativa por IP
            recordFailedLogin($conn, $clientIp);
            if ($loginBlockedReason !== '') {
                $error = $loginBlockedReason;
            } else {
            $rateData = sql_prepare($conn, "SELECT attempts FROM login_attempts WHERE ip = ?", [$clientIp], 'assoc');
            $attempts = $rateData ? (int)$rateData['attempts'] : 1;

            if ($attempts >= 5) {
                $remaining = 15;
                $error = __('public.index.error_too_many_attempts', ['minutes' => $remaining])
                         ?: "Demasiadas tentativas falhadas. Conta bloqueada por {$remaining} minutos.";
            } else {
                $left = 5 - $attempts;
                $error = $user ? __('public.index.error_password') : __('public.index.error_user_not_found');
                if ($left <= 2) {
                    $error .= " (" . $left . " tentativa(s) restante(s) antes do bloqueio temporário)";
                }
            }
            }
        }
        } // fim do bloco de rate limiting
    }
}

// Verificar se já logado (apenas pela sessão PHP; o IP nunca autentica)
if (!$speedlogin && !empty($_SESSION['user_id'])) {
    $sessionUserId = (int) $_SESSION['user_id'];
    $user_info = sql_prepare($conn, "SELECT * FROM conta WHERE id = ? LIMIT 1", [$sessionUserId], 'assoc');
    if (is_array($user_info) && (int)($user_info['banned'] ?? 0) === 0 && (string)($user_info['activated'] ?? '') === '1') {
        $can_log = false;
        $val = isset($user_info['game_servers']) ? $user_info['game_servers'] : '';
        $user_info['game_servers'] = array_filter(explode(';', (string) $val));
        $selectWorld = true;
    } else {
        unset($_SESSION['user_id']);
        $user_info = null;
    }
}

// Estatísticas
$players = sql_prepare($conn, "SELECT COUNT(*) FROM conta", [], 'array');

// Anúncios
$news = array();
$query = mysqli_query($conn, "SELECT * FROM news ORDER BY data DESC LIMIT 5");
if ($query) {
    while ($newsItem = mysqli_fetch_assoc($query)) {
        $timestamp = !empty($newsItem['data']) && is_numeric($newsItem['data']) ? (int) $newsItem['data'] : time();

        $news[] = array(
            'text' => urldecode($newsItem['text']),
            'name' => urldecode($newsItem['name']),
            'data' => date("d.m.Y", $timestamp)
        );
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

$current_theme = $conf['index_theme'] ?? 'classic';

mysqli_close($conn);

$active_worlds = [];
$world_status = [];
$world_files = glob(__DIR__ . '/../app/Config/Worlds/*.php');
sort($world_files);
foreach ($world_files as $file) {
    $worldId = basename($file, '.php');
    if (!empty($worldId)) {
        $cfgFile = @include $file;
        $world_status[$worldId] = is_array($cfgFile) && !empty($cfgFile['is_closed']);
        if (\App\Core\Database::getLicenseType() === 'free' && !empty($active_worlds)) {
            continue;
        }
        $active_worlds[] = $worldId;
    }
}

$user_worlds = [];
if (isset($user_info) && !empty($user_info['game_servers'])) {
    foreach ($user_info['game_servers'] as $w) {
        if (!empty(trim($w))) { $user_worlds[] = trim($w); }
    }
}

if ($current_theme === 'newgen' && is_file(__DIR__ . '/../app/Views/index_newgen.php')) {
    include __DIR__ . '/../app/Views/index_newgen.php';
} elseif ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/index_modern.php';
} else {
    include __DIR__ . '/../app/Views/index_classic.php';
}
} catch (Throwable $e) {
    error_log('[INDEX.PHP] ' . get_class($e) . ': ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());

    // Sanitizar antes de mostrar: nunca expor marcadores internos de execução dinâmica.
    if (class_exists('EngineErrorReporter')) {
        // Devolve campos já seguros e grava o detalhe completo no log privado.
        $eInfo       = EngineErrorReporter::report($e);
        $eHiddenLine = ($eInfo['line'] === null);
        $eMsg        = $eInfo['message'];
        $eFile       = $eInfo['file'];
        $eTrace      = $eInfo['trace'];
    } else {
        $eRawFile    = (string) $e->getFile();
        $eHiddenLine = (stripos($eRawFile, "eval()'d") !== false) || (stripos($e->getTraceAsString(), "eval()'d") !== false);
        $eMsg        = nw_public_error_clean($e->getMessage());
        $eFile       = nw_public_error_clean($eRawFile);
        $eTrace      = nw_public_error_clean($e->getTraceAsString());
    }

    header('HTTP/1.1 500 Internal Server Error');
    ?>
    <!DOCTYPE html>
    <html><head><title>Erro — NobleWars</title>
    <style>body{font-family:monospace;background:#1a1a1a;color:#e0e0e0;padding:30px;max-width:800px;margin:0 auto;}
    h1{color:#f44336;border-bottom:2px solid #f44336;padding-bottom:8px;}
    .error{background:#2a1a1a;border:1px solid #f44336;border-radius:6px;padding:15px;margin:15px 0;}
    .error h2{color:#ff8a80;margin:0 0 10px 0;}
    .error p{margin:5px 0;color:#e0e0e0;}
    .trace{background:#1a1a2a;padding:10px;border-radius:4px;font-size:0.8em;overflow:auto;max-height:300px;}</style>
    </head><body>
    <h1>⚔️ Erro no Motor (Index)</h1>
    <div class="error">
        <h2><?= get_class($e) ?></h2>
        <p><strong>Mensagem:</strong> <?= htmlspecialchars($eMsg) ?></p>
        <p><strong>Ficheiro:</strong> <?= htmlspecialchars($eFile) ?><?= $eHiddenLine ? '' : ' (linha ' . (int) $e->getLine() . ')' ?></p>
    </div>
    <h3>Stack Trace:</h3>
    <div class="trace"><?= htmlspecialchars($eTrace) ?></div>
    </body></html>
    <?php
}
restore_error_handler();
?>