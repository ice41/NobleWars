<?php
// Logout script legado: termina a sessão PHP e limpa cookies de sessão.
if (session_status() === PHP_SESSION_NONE) {
    if (is_file(__DIR__ . '/session_boot.php')) {
        require_once __DIR__ . '/session_boot.php';
    }
    if (function_exists('noblewars_start_session')) {
        noblewars_start_session();
    } else {
        session_start();
    }
}

$sessParams = session_get_cookie_params();
$cookieDomain = $sessParams['domain'] ?? '';
$cookieSecure = !empty($sessParams['secure']);
$cookieOpts = [
    'expires' => time() - 3600,
    'path' => '/',
    'domain' => $cookieDomain,
    'secure' => $cookieSecure,
    'httponly' => true,
    'samesite' => 'Lax',
];

// Limpar dados da sessão PHP e o cookie de sessão.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    setcookie(session_name(), '', $cookieOpts);
}
session_destroy();

// Limpar cookies legados.
foreach (['session', 'id', 'password'] as $legacyCookie) {
    setcookie($legacyCookie, '', $cookieOpts);
}

// Limpar cookies de sessão dos mundos (session_<mundo>).
$worldCookies = [];
foreach (array_keys($_COOKIE) as $cookieName) {
    if (strpos($cookieName, 'session_') === 0) {
        $worldCookies[$cookieName] = true;
    }
}
$worldsDir = __DIR__ . '/../app/Config/Worlds/';
if (is_dir($worldsDir)) {
    foreach (glob($worldsDir . '*.php') as $worldFile) {
        $worldId = basename($worldFile, '.php');
        if ($worldId !== '') {
            $worldCookies['session_' . $worldId] = true;
        }
    }
}
foreach (array_keys($worldCookies) as $cookieName) {
    setcookie($cookieName, '', $cookieOpts);
}

header('Location: index.php');
exit;
?>
