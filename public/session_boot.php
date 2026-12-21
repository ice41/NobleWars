<?php

if (empty($GLOBALS['conf']) && is_file(__DIR__ . '/configs/config.php')) {

    require_once __DIR__ . '/configs/config.php';
}

if (!function_exists('noblewars_start_session')) {

    function noblewars_start_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

 
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on';

        $cookieDomain = '';
        $baseDomain = strtolower(trim((string) ($GLOBALS['conf']['base_domain'] ?? '')));
        $host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
        if ($baseDomain !== '' && $host !== '') {
            $baseDomainClean = preg_replace('/^www\./', '', $baseDomain);
            $hostClean = preg_replace('/^www\./', '', $host);
            if ($hostClean === $baseDomainClean || str_ends_with($hostClean, '.' . $baseDomainClean)) {
                $cookieDomain = '.' . $baseDomainClean;
            }
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => $cookieDomain,
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        if (!headers_sent()) {
            header('Cache-Control: private, no-cache, must-revalidate');
            header_remove('Expires');
            header_remove('Pragma');
        }
    }
}
