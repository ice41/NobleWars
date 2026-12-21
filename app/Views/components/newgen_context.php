<?php
/**
 * TEMA NEWGEN — Contexto de sessão para o cabeçalho
 * Define: $nw_logged, $nw_username, $nw_initial, $nw_discord, $nw_is_admin
 * Usa $conf (config do site) e $_SESSION['user_id'].
 */
if (empty($conf) && !empty($GLOBALS['conf'])) {
    $conf = $GLOBALS['conf'];
}
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_logged = false;
$nw_is_admin = false;
$nw_username = '';
$nw_initial = '?';

if (!empty($_SESSION['user_id']) && !empty($conf)) {
    $nwConn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
    if (!$nwConn) {
        $nwConn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', (\App\Core\Database::getGlobalDbName()));
    }
    if ($nwConn) {
        mysqli_set_charset($nwConn, 'utf8');
        $nwUid = (int)$_SESSION['user_id'];
        $nwRes = @mysqli_query($nwConn, "SELECT nazwa, banned, activated, admin FROM conta WHERE id = $nwUid LIMIT 1");
        $nwRow = $nwRes ? mysqli_fetch_assoc($nwRes) : null;
        if ($nwRow && (int)($nwRow['banned'] ?? 0) === 0 && (string)($nwRow['activated'] ?? '') === '1') {
            $nw_logged = true;
            $nw_username = (string)$nwRow['nazwa'];
            $nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
            $nw_is_admin = ((int)($nwRow['admin'] ?? 0) === 1);
        } else {
            $nw_is_admin = false;
        }
        mysqli_close($nwConn);
    }
}
