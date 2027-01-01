<?php
require (__DIR__ . '/../../app/Config/database.php');
require (__DIR__ . '/../../app/Config/mail.php');

//Engine version:
$conf['version'] = '1.9.5'; 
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
$conf['ingame_theme'] = 'newgen'; // 'classic', 'modern', 'obsidian', 'viking', 'nexon'

// --- Cloudflare Turnstile (proteção anti-bot no registo) ---
// Crie as chaves em https://dash.cloudflare.com/?to=/:account/turnstile
// Ative/desative aqui a verificação no registo.
$conf['turnstile_enabled'] = true;
$conf['turnstile_site_key'] = ' a sua key do site aqui'; // Substitua pela sua chave do site    
$conf['turnstile_secret_key'] = 'a sua chave secreta aqui'; // Substitua pela sua chave secreta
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
$conf['maintenance_active'] = (isset($conf['maintenance_mode']) && $conf['maintenance_mode'] === 'true');
if ($conf['maintenance_active']) {
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    if ($currentScript !== 'admin.php' && php_sapi_name() !== 'cli') {
        $maintenanceTheme = $conf['index_theme'] ?? 'classic';
        if ($maintenanceTheme === 'newgen') {
            // Desligar as contas dos mundos uma vez por manutenção (flag por maintenance_start)
            $maintenanceStart = (int)($conf['maintenance_start'] ?? 0);
            $maintenanceFlag = __DIR__ . '/../cache/maintenance_sessions_' . $maintenanceStart . '.flag';
            if (!is_file($maintenanceFlag)) {
                $worldsDir = __DIR__ . '/../../app/Config/Worlds/';
                $worldFiles = is_dir($worldsDir) ? glob($worldsDir . '*.php') : [];
                foreach ($worldFiles as $worldFile) {
                    $worldId = pathinfo($worldFile, PATHINFO_FILENAME);
                    $wHost = $conf['db_host'] ?? 'localhost';
                    $wUser = $conf['db_user'] ?? 'root';
                    $wPass = $conf['db_pass'] ?? '';
                    $wDb = '';
                    if (function_exists('get_world_db_config')) {
                        $wc = get_world_db_config($worldId);
                        if (is_array($wc) && !empty($wc['name'])) {
                            $wHost = $wc['host'] ?? $wHost;
                            $wUser = $wc['user'] ?? $wUser;
                            if (array_key_exists('pass', $wc)) {
                                $wPass = $wc['pass'];
                            }
                            $wDb = (string)$wc['name'];
                        }
                    }
                    if ($wDb === '') {
                        $wDb = ($conf['db_prefix'] ?? '') . 'lan_' . $worldId;
                    }
                    $wConn = @mysqli_connect($wHost, $wUser, $wPass, $wDb);
                    if ($wConn) {
                        @mysqli_query($wConn, "DELETE FROM sessions");
                        @mysqli_close($wConn);
                    }
                }
                $globalDbName = ($conf['db_prefix'] ?? '') . 'index_tw';
                if (class_exists('\\App\\Core\\Database')) {
                    $globalDbName = \App\Core\Database::getGlobalDbName();
                }
                $gConn = @mysqli_connect($conf['db_host'] ?? 'localhost', $conf['db_user'] ?? 'root', $conf['db_pass'] ?? '', $globalDbName);
                if ($gConn) {
                    @mysqli_query($gConn, "UPDATE conta SET session = ''");
                    @mysqli_close($gConn);
                }
                @file_put_contents($maintenanceFlag, (string)time());
            }
            // No tema newgen o site continua acessível (login, painel, loja); só o jogo fica bloqueado
            if (in_array($currentScript, ['game.php', 'create_village.php', 'popup_building.php', 'popup_unit.php'], true)) {
                require_once __DIR__ . '/../../app/Views/maintenance.php';
                exit;
            }
        } else {
            require_once __DIR__ . '/../../app/Views/maintenance.php';
            exit;
        }
    }
}


