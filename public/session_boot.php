<?php
/**
 * Arranque de sessão comum aos pontos de entrada públicos
 * (index.php, game.php, stats.php, public/ajax/*).
 *
 * Define os atributos do cookie num só sítio: HttpOnly, SameSite=Lax e Secure
 * quando a ligação é HTTPS. Vive em public/ porque viaja no pacote do cliente.
 */

if (empty($GLOBALS['conf']) && is_file(__DIR__ . '/configs/config.php')) {
    // A config define base_domain, necessário para partilhar o cookie de sessão
    // entre o domínio principal e os subdomínios dos mundos. Carregar no escopo
    // global antes de a sessão arrancar (chamadores usam require_once, por isso
    // não é executada duas vezes).
    require_once __DIR__ . '/configs/config.php';
}

if (!function_exists('noblewars_start_session')) {
    /**
     * Inicia a sessão com cookie HttpOnly/SameSite.
     * Não faz nada se a sessão já estiver activa.
     */
    function noblewars_start_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        // HTTPS directo (porta 443) ou atrás de um proxy.
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on';

        // Domínio do cookie: se o host actual é o base_domain ou um seu
        // subdomínio, usar ".base_domain" para a mesma sessão (e o CSRF) valer
        // no domínio principal e em <mundo>.base_domain. Caso contrário,
        // manter cookie só do host (localhost, domínios sem relação).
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

        // Fluidez: o PHP envia por omissão "Cache-Control: no-store", que impede
        // o browser de guardar a página. Com isso, cada Voltar/Avançar recarrega
        // TUDO do servidor. "private, no-cache" mantém a página privada e sempre
        // revalidada, mas permite o back/forward cache do browser.
        if (!headers_sent()) {
            header('Cache-Control: private, no-cache, must-revalidate');
            header_remove('Expires');
            header_remove('Pragma');
        }
    }
}
