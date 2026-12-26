<?php
require (__DIR__ . '/../../app/Config/database.php');
require (__DIR__ . '/../../app/Config/mail.php');

//Engine version:
$conf['version'] = '1.9.1'; 
// Fonte de verdade da versão: ficheiro carimbado automaticamente a cada
// build/release. Se existir, sobrepõe-se ao valor por omissão acima.
$_nw_version_file = __DIR__ . '/../../app/Config/version.php';
if (is_file($_nw_version_file)) {
    $_nw_version = @include $_nw_version_file;
    if (is_string($_nw_version) && trim($_nw_version) !== '') {
        $conf['version'] = trim($_nw_version);
    }
}


$conf['index_theme'] = 'newgen'; // 'classic' ou 'modern'
$conf['ingame_theme'] = 'modern'; // 'classic', 'modern', 'obsidian', 'viking', 'nexon'

// --- Cloudflare Turnstile (proteção anti-bot no registo) ---
// Crie as chaves em https://dash.cloudflare.com/?to=/:account/turnstile
// Ative/desative aqui a verificação no registo.
$conf['turnstile_enabled'] = true;
$conf['turnstile_site_key'] = '0x4AAAAAAG28S7jJINt5aqrB';
$conf['turnstile_secret_key'] = '0x4AAAAAAG28S-_h3r_otxS_10BNjWeAO9s';
$conf['maintenance_mode'] = 'false'; // 'true' ou 'false'
$conf['maintenance_start'] = 0; // Timestamp de início da manutenção

// --- Configuração de Subdomínios ---
// Domínio base usado em produção (ex: noblewars.ice41.pt).
// Em testes locais (localhost), a deteção por subdomínio é ignorada automaticamente.
$conf['base_domain'] = 'noblewars.ice41.pt'; // deixar vazio caso queira desativar o dns dinamico

// Detetar automaticamente se a ligação é HTTPS (para cookies Secure e URLs corretos).
$conf['is_https'] = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                    || (($_SERVER['SERVER_PORT'] ?? 80) === 443)
                    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
                    || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on')
                    || (!empty($_SERVER['HTTP_FRONT_END_HTTPS']) && $_SERVER['HTTP_FRONT_END_HTTPS'] === 'on');

// Intercetar páginas se o modo manutenção estiver ativo
if (isset($conf['maintenance_mode']) && $conf['maintenance_mode'] === 'true') {
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    if ($currentScript !== 'admin.php' && php_sapi_name() !== 'cli') {
        require_once __DIR__ . '/../../app/Views/maintenance.php';
        exit;
    }
}


