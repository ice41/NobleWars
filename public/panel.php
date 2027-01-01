<?php
require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

$conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
if (!$conn) {
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', (\App\Core\Database::getGlobalDbName()));
}
if (!$conn) {
    die(__('stats.config_load_error') . ': ' . mysqli_connect_error());
}
mysqli_query($conn, "SET SESSION sql_mode = ''");
mysqli_set_charset($conn, 'utf8');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$hasPwChangedCol = false;
$resPwCol = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'password_changed'");
if ($resPwCol && mysqli_num_rows($resPwCol) > 0) {
    $hasPwChangedCol = true;
} else {
    @mysqli_query($conn, "ALTER TABLE conta ADD COLUMN password_changed INT NULL DEFAULT NULL");
    $resPwCol2 = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'password_changed'");
    $hasPwChangedCol = $resPwCol2 && mysqli_num_rows($resPwCol2) > 0;
}
$hasAccAvatar = false;
$resAvCol = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'avatar'");
if ($resAvCol && mysqli_num_rows($resAvCol) > 0) {
    $hasAccAvatar = true;
} elseif (@mysqli_query($conn, "ALTER TABLE conta ADD COLUMN avatar INT NULL DEFAULT NULL")) {
    $resAvCol = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'avatar'");
    $hasAccAvatar = $resAvCol && mysqli_num_rows($resAvCol) > 0;
}
$hasAccTitle = false;
$resTitleCol = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'panel_title'");
if ($resTitleCol && mysqli_num_rows($resTitleCol) > 0) {
    $hasAccTitle = true;
} elseif (@mysqli_query($conn, "ALTER TABLE conta ADD COLUMN panel_title VARCHAR(32) NULL DEFAULT ''")) {
    $resTitleCol = @mysqli_query($conn, "SHOW COLUMNS FROM conta LIKE 'panel_title'");
    $hasAccTitle = $resTitleCol && mysqli_num_rows($resTitleCol) > 0;
}
$hasConLastSeen = false;
$resConCol = @mysqli_query($conn, "SHOW COLUMNS FROM conecoes LIKE 'last_seen'");
if ($resConCol && mysqli_num_rows($resConCol) > 0) {
    $hasConLastSeen = true;
} elseif (@mysqli_query($conn, "ALTER TABLE conecoes ADD COLUMN last_seen INT NULL DEFAULT NULL")) {
    $hasConLastSeen = @mysqli_query($conn, "SHOW COLUMNS FROM conecoes LIKE 'last_seen'");
    $hasConLastSeen = $hasConLastSeen && mysqli_num_rows($hasConLastSeen) > 0;
}

$uid = (int)($_SESSION['user_id'] ?? 0);
$user = null;
if ($uid > 0) {
    $userCols = 'id, name, email, password, game_servers, banned, activated, premium_p, ip_reg, date_reg' . ($hasPwChangedCol ? ', password_changed' : '') . ($hasAccAvatar ? ', avatar' : '') . ($hasAccTitle ? ', panel_title' : '');
    $res = mysqli_query($conn, "SELECT $userCols FROM conta WHERE id = $uid LIMIT 1");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    if ($row && (int)($row['banned'] ?? 0) === 0 && (string)($row['activated'] ?? '') === '1') {
        $user = $row;
    }
}

$totalPlayers = 0;
$resCount = mysqli_query($conn, "SELECT COUNT(*) AS c FROM conta");
if ($resCount) {
    $totalPlayers = (int)(mysqli_fetch_assoc($resCount)['c'] ?? 0);
}

$currentIp = function_exists('GetClientIP') ? GetClientIP() : ($_SERVER['REMOTE_ADDR'] ?? '');
$registeredAt = !empty($user['date_reg']) ? date('Y-m-d H:i:s', (int)$user['date_reg']) : '—';
$accountDays = !empty($user['date_reg']) ? (int) floor((time() - (int)$user['date_reg']) / 86400) : 0;
if ($accountDays < 0) {
    $accountDays = 0;
}
$passwordChangedAt = !empty($user['password_changed']) ? date('Y-m-d H:i', (int)$user['password_changed']) : '';
if (!$user) {
    mysqli_close($conn);
    header('Location: index.php');
    exit;
}

$activeTab = $_GET['tab'] ?? 'email';
if (!in_array($activeTab, ['user_info', 'email', 'password', 'donate', 'tickets', 'orders', 'security', 'privacy'], true)) {
    $activeTab = 'email';
}
$userWorlds = array_values(array_filter(array_map('trim', explode(';', (string)($user['game_servers'] ?? '')))));
if (!function_exists('nw_panel_world_conn')) {
    function nw_panel_world_conn($world) {
        global $conf;
        $world = trim((string)$world);
        if ($world === '' || !function_exists('get_world_db_name')) {
            return null;
        }
        $host = $conf['db_host'] ?? 'localhost';
        $dbUser = $conf['db_user'] ?? 'root';
        $dbPass = $conf['db_pass'] ?? '';
        $dbName = '';
        if (function_exists('get_world_db_config')) {
            $wc = get_world_db_config($world);
            if (is_array($wc) && !empty($wc['name'])) {
                $host = $wc['host'] ?? $host;
                $dbUser = $wc['user'] ?? $dbUser;
                if (array_key_exists('pass', $wc)) {
                    $dbPass = $wc['pass'];
                }
                $dbName = (string)$wc['name'];
            }
        }
        if ($dbName === '') {
            $dbName = (string)get_world_db_name($world);
        }
        if ($dbName === '') {
            return null;
        }
        $c = @mysqli_connect($host, $dbUser, $dbPass, $dbName);
        return $c ?: null;
    }
}
$nwClearWorldSessions = function (int $userId) use ($userWorlds): void {
    foreach ($userWorlds as $w) {
        $wConn = nw_panel_world_conn($w);
        if ($wConn) {
            @mysqli_query($wConn, "DELETE FROM sessions WHERE userid = " . $userId);
            @mysqli_close($wConn);
        }
    }
};
$nwDestroySession = function (): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
};

$nwPanelTitles = ['warlord', 'knight', 'crusader', 'strategist', 'conqueror', 'defender', 'merchant', 'diplomat'];
$nwResolveTitle = function (string $slug) use ($nwPanelTitles): string {
    return in_array($slug, $nwPanelTitles, true) ? $slug : 'warlord';
};
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrf = (string)($_POST['csrf_token'] ?? '');
    if ($postedCsrf === '' || !hash_equals((string)$_SESSION['csrf_token'], $postedCsrf)) {
        $error = __('newgen.panel.err_csrf');
        if ((string)($_POST['ajax'] ?? '') === '1') {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            echo json_encode(['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
            exit;
        }
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'logout_all') {
            $activeTab = 'security';
            $nwClearWorldSessions($uid);
            @mysqli_query($conn, "UPDATE conta SET session = '' WHERE id = " . $uid);
            mysqli_close($conn);
            $nwDestroySession();
            header('Location: index.php');
            exit;
        } elseif ($action === 'logout_session') {
            $activeTab = 'security';
            $w = trim((string)($_POST['world'] ?? ''));
            $sid = trim((string)($_POST['sid'] ?? ''));
            $closed = false;
            if ($w !== '' && $sid !== '' && in_array($w, $userWorlds, true)) {
                $wConn = nw_panel_world_conn($w);
                if ($wConn) {
                    $stmtCl = @mysqli_prepare($wConn, "DELETE FROM sessions WHERE sid = ? AND userid = ?");
                    if ($stmtCl) {
                        mysqli_stmt_bind_param($stmtCl, 'si', $sid, $uid);
                        mysqli_stmt_execute($stmtCl);
                        $closed = mysqli_stmt_affected_rows($stmtCl) > 0;
                        mysqli_stmt_close($stmtCl);
                    }
                    @mysqli_close($wConn);
                }
            }
            if ($closed) {
                $success = __('newgen.panel.ok_session_closed');
            } else {
                $error = __('newgen.panel.err_session_close');
            }
        } elseif ($action === 'remove_ip') {
            $activeTab = 'security';
            $ipToRemove = trim((string)($_POST['ip'] ?? ''));
            if ($ipToRemove === '' || !filter_var($ipToRemove, FILTER_VALIDATE_IP)) {
                $error = __('newgen.panel.err_ip_remove');
            } elseif ($ipToRemove === (string)$currentIp) {
                $error = __('newgen.panel.err_ip_remove_current');
            } else {
                $stmtRm = @mysqli_prepare($conn, "DELETE FROM conecoes WHERE client_ip = ? AND client_id = ?");
                if ($stmtRm) {
                    mysqli_stmt_bind_param($stmtRm, 'si', $ipToRemove, $uid);
                    mysqli_stmt_execute($stmtRm);
                    mysqli_stmt_close($stmtRm);
                    $success = __('newgen.panel.ok_ip_removed');
                } else {
                    $error = __('newgen.panel.err_ip_remove');
                }
            }
        } elseif ($action === 'set_title') {
            $activeTab = 'user_info';
            $titleSlug = trim((string)($_POST['title'] ?? ''));
            if (!in_array($titleSlug, $nwPanelTitles, true)) {
                $error = __('newgen.panel.err_title');
                if ((string)($_POST['ajax'] ?? '') === '1') {
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    http_response_code(200);
                    header('Content-Type: application/json; charset=utf-8');
                    header('Cache-Control: no-store');
                    echo json_encode(['ok' => false, 'error' => __('newgen.panel.err_title')], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                $titleUpdated = 0;
                if ($hasAccTitle) {
                    $stmtTitle = @mysqli_prepare($conn, "UPDATE conta SET panel_title = ? WHERE id = ?");
                    if ($stmtTitle) {
                        mysqli_stmt_bind_param($stmtTitle, 'si', $titleSlug, $uid);
                        if (mysqli_stmt_execute($stmtTitle)) {
                            $titleUpdated++;
                        }
                        mysqli_stmt_close($stmtTitle);
                    }
                }
                if ((string)($_POST['ajax'] ?? '') === '1') {
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    http_response_code(200);
                    header('Content-Type: application/json; charset=utf-8');
                    header('Cache-Control: no-store');
                    if ($titleUpdated > 0) {
                        $label = __('newgen.panel.title_' . $titleSlug);
                        echo json_encode(['ok' => true, 'title' => $titleSlug, 'label' => $label, 'message' => __('newgen.panel.ok_title')], JSON_UNESCAPED_UNICODE);
                    } else {
                        echo json_encode(['ok' => false, 'error' => __('newgen.panel.err_title')], JSON_UNESCAPED_UNICODE);
                    }
                    exit;
                }
                if ($titleUpdated > 0) {
                    $user['panel_title'] = $titleSlug;
                    $success = __('newgen.panel.ok_title');
                } else {
                    $error = __('newgen.panel.err_title');
                }
            }
        } elseif ($action === 'set_avatar') {
            $avatar = (int)($_POST['avatar'] ?? -1);
            if ($avatar < 0 || $avatar > 31) {
                $error = __('newgen.panel.err_avatar');
                if ((string)($_POST['ajax'] ?? '') === '1') {
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    http_response_code(400);
                    header('Content-Type: application/json; charset=utf-8');
                    header('Cache-Control: no-store');
                    echo json_encode(['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                $avatarUpdated = 0;
                if ($hasAccAvatar) {
                    $stmtAcc = @mysqli_prepare($conn, "UPDATE conta SET avatar = ? WHERE id = ?");
                    if ($stmtAcc) {
                        mysqli_stmt_bind_param($stmtAcc, 'ii', $avatar, $uid);
                        if (mysqli_stmt_execute($stmtAcc)) {
                            $avatarUpdated++;
                        } else {
                            error_log('[panel set_avatar] falha ao gravar na conta: ' . mysqli_stmt_error($stmtAcc));
                        }
                        mysqli_stmt_close($stmtAcc);
                    } else {
                        error_log('[panel set_avatar] prepare conta falhou: ' . mysqli_error($conn));
                    }
                }
                if ((string)($_POST['ajax'] ?? '') === '1') {
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    http_response_code(200);
                    header('Content-Type: application/json; charset=utf-8');
                    header('Cache-Control: no-store');
                    if ($avatarUpdated > 0) {
                        echo json_encode(['ok' => true, 'avatar' => $avatar, 'message' => __('newgen.panel.ok_avatar')], JSON_UNESCAPED_UNICODE);
                    } else {
                        echo json_encode(['ok' => false, 'error' => __('newgen.panel.err_avatar')], JSON_UNESCAPED_UNICODE);
                    }
                    exit;
                }
                if ($avatarUpdated > 0) {
                    $success = __('newgen.panel.ok_avatar');
                } else {
                    $error = __('newgen.panel.err_avatar');
                }
            }
        } elseif ($action === 'export_data') {
            $activeTab = 'privacy';
            $password = (string)($_POST['password'] ?? '');
            if ($password === '' || !\App\Helpers\SecurityHelper::verifyPassword($password, (string)$user['password'])) {
                $error = __('newgen.panel.err_password_incorrect');
            } else {
                $export = [
                    'exported_at' => date('c'),
                    'account' => [
                        'id' => (int)$user['id'],
                        'username' => (string)$user['name'],
                        'email' => (string)$user['email'],
                        'registered_at' => $registeredAt,
                        'gold_bags' => (int)$user['premium_p'],
                        'worlds' => $userWorlds,
                    ],
                    'tickets' => [],
                    'orders' => [],
                    'gold_movements' => [],
                    'known_ips' => [],
                ];
                $hasSup = @mysqli_query($conn, "SHOW TABLES LIKE 'support'");
                if ($hasSup && mysqli_num_rows($hasSup) > 0) {
                    $tRes = @mysqli_query($conn, "SELECT id, subject, date, status, message FROM support WHERE uid = " . $uid . " ORDER BY id DESC");
                    while ($tRes && ($t = mysqli_fetch_assoc($tRes))) {
                        $tid = (int)$t['id'];
                        $posts = [];
                        $pRes = @mysqli_query($conn, "SELECT date, username, message FROM support_post WHERE id_ticket = " . $tid . " ORDER BY id ASC");
                        while ($pRes && ($p = mysqli_fetch_assoc($pRes))) {
                            $posts[] = ['date' => (string)$p['date'], 'author' => (string)$p['username'], 'message' => urldecode((string)$p['message'])];
                        }
                        $export['tickets'][] = [
                            'id' => $tid,
                            'subject' => urldecode((string)$t['subject']),
                            'date' => (string)$t['date'],
                            'status' => (string)$t['status'],
                            'message' => urldecode((string)$t['message']),
                            'posts' => $posts,
                        ];
                    }
                }
                $hasOrd = @mysqli_query($conn, "SHOW TABLES LIKE 'paypal_orders'");
                if ($hasOrd && mysqli_num_rows($hasOrd) > 0) {
                    $oRes = @mysqli_query($conn, "SELECT id, package_index, points, amount, currency, status, created_at, completed_at FROM paypal_orders WHERE user_id = " . $uid . " ORDER BY id DESC");
                    while ($oRes && ($o = mysqli_fetch_assoc($oRes))) {
                        $export['orders'][] = [
                            'id' => (int)$o['id'],
                            'package_index' => (int)$o['package_index'],
                            'points' => (int)$o['points'],
                            'amount' => (float)$o['amount'],
                            'currency' => (string)$o['currency'],
                            'status' => (string)$o['status'],
                            'created_at' => (string)$o['created_at'],
                            'completed_at' => (string)($o['completed_at'] ?? ''),
                        ];
                    }
                }
                $hasLog = @mysqli_query($conn, "SHOW TABLES LIKE 'premium_log'");
                if ($hasLog && mysqli_num_rows($hasLog) > 0) {
                    $lRes = @mysqli_query($conn, "SELECT text, world, data, saldo FROM premium_log WHERE player = " . $uid . " ORDER BY id DESC");
                    while ($lRes && ($l = mysqli_fetch_assoc($lRes))) {
                        $export['gold_movements'][] = [
                            'description' => (string)$l['text'],
                            'world' => (string)$l['world'],
                            'date' => !empty($l['data']) ? date('c', (int)$l['data']) : '',
                            'balance' => (int)$l['saldo'],
                        ];
                    }
                }
                $hasCon = @mysqli_query($conn, "SHOW TABLES LIKE 'conecoes'");
                if ($hasCon && mysqli_num_rows($hasCon) > 0) {
                    $iRes = @mysqli_query($conn, "SELECT DISTINCT client_ip FROM conecoes WHERE client_id = " . $uid);
                    while ($iRes && ($ip = mysqli_fetch_assoc($iRes))) {
                        $export['known_ips'][] = (string)$ip['client_ip'];
                    }
                }
                $filename = 'noblewars-dados-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string)$user['name']) . '.json';
                mysqli_close($conn);
                header('Content-Type: application/json; charset=utf-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                exit;
            }
        } elseif ($action === 'delete_account') {
            $activeTab = 'privacy';
            $password = (string)($_POST['password'] ?? '');
            $confirm = (string)($_POST['confirm_delete'] ?? '');
            $confirmWord = strtoupper(trim((string)($_POST['confirm_word'] ?? '')));
            if ($confirm !== '1') {
                $error = __('newgen.panel.err_delete_confirm');
            } elseif ($confirmWord !== 'ELIMINAR') {
                $error = __('newgen.panel.err_delete_word');
            } elseif ($password === '' || !\App\Helpers\SecurityHelper::verifyPassword($password, (string)$user['password'])) {
                $error = __('newgen.panel.err_password_incorrect');
            } else {
                $hasSup = @mysqli_query($conn, "SHOW TABLES LIKE 'support'");
                if ($hasSup && mysqli_num_rows($hasSup) > 0) {
                    $tRes = @mysqli_query($conn, "SELECT id FROM support WHERE uid = " . $uid);
                    $ticketIds = [];
                    while ($tRes && ($t = mysqli_fetch_assoc($tRes))) {
                        $ticketIds[] = (int)$t['id'];
                    }
                    if (!empty($ticketIds)) {
                        @mysqli_query($conn, "DELETE FROM support_post WHERE id_ticket IN (" . implode(',', $ticketIds) . ")");
                    }
                    @mysqli_query($conn, "DELETE FROM support_post WHERE uid = " . $uid);
                    @mysqli_query($conn, "DELETE FROM support WHERE uid = " . $uid);
                }
                $hasCon = @mysqli_query($conn, "SHOW TABLES LIKE 'conecoes'");
                if ($hasCon && mysqli_num_rows($hasCon) > 0) {
                    @mysqli_query($conn, "DELETE FROM conecoes WHERE client_id = " . $uid);
                }
                $hasResets = @mysqli_query($conn, "SHOW TABLES LIKE 'password_resets'");
                if ($hasResets && mysqli_num_rows($hasResets) > 0) {
                    @mysqli_query($conn, "DELETE FROM password_resets WHERE user_id = " . $uid);
                }
                $nwClearWorldSessions($uid);
                @mysqli_query($conn, "DELETE FROM conta WHERE id = " . $uid);
                mysqli_close($conn);
                $nwDestroySession();
                header('Location: index.php');
                exit;
            }
        } elseif ($action === 'change_email') {
            $activeTab = 'email';
            $newEmail = trim((string)($_POST['new_email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $error = __('newgen.panel.err_email_invalid');
            } elseif ($password === '') {
                $error = __('newgen.panel.err_password_required');
            } elseif (!\App\Helpers\SecurityHelper::verifyPassword($password, (string)$user['password'])) {
                $error = __('newgen.panel.err_password_incorrect');
            } else {
                $stmt = mysqli_prepare($conn, "SELECT id FROM conta WHERE email = ? AND id <> ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, 'si', $newEmail, $uid);
                mysqli_stmt_execute($stmt);
                $dup = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);
                if ($dup) {
                    $error = __('newgen.panel.err_email_taken');
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE conta SET email = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'si', $newEmail, $uid);
                    if (mysqli_stmt_execute($stmt)) {
                        $user['email'] = $newEmail;
                        $success = __('newgen.panel.ok_email_changed');
                    } else {
                        $error = __('newgen.panel.err_email_change');
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        } elseif ($action === 'change_password') {
            $activeTab = 'password';
            $current = (string)($_POST['current_password'] ?? '');
            $new = (string)($_POST['new_password'] ?? '');
            $confirm = (string)($_POST['confirm_password'] ?? '');
            if (!\App\Helpers\SecurityHelper::verifyPassword($current, (string)$user['password'])) {
                $error = __('newgen.panel.err_current_password');
            } elseif (strlen($new) < 4 || strlen($new) > 32) {
                $error = __('newgen.panel.err_password_length');
            } elseif ($new !== $confirm) {
                $error = __('newgen.panel.err_password_mismatch');
            } else {
                $hash = \App\Helpers\SecurityHelper::hashPassword($new);
                $nowTs = time();
                $pwSql = $hasPwChangedCol ? "UPDATE conta SET password = ?, password_changed = ? WHERE id = ?" : "UPDATE conta SET password = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $pwSql);
                if ($hasPwChangedCol) {
                    mysqli_stmt_bind_param($stmt, 'sii', $hash, $nowTs, $uid);
                } else {
                    mysqli_stmt_bind_param($stmt, 'si', $hash, $uid);
                }
                if (mysqli_stmt_execute($stmt)) {
                    $user['password'] = $hash;
                    if ($hasPwChangedCol) {
                        $user['password_changed'] = $nowTs;
                        $passwordChangedAt = date('Y-m-d H:i', $nowTs);
                    }
                    $success = __('newgen.panel.ok_password_changed');
                } else {
                    $error = __('newgen.panel.err_password_change');
                }
                mysqli_stmt_close($stmt);
            }
        } elseif ($action === 'new_ticket') {
            $activeTab = 'tickets';
            $subject = trim((string)($_POST['subject'] ?? ''));
            $message = trim((string)($_POST['message'] ?? ''));
            if (mb_strlen($subject) < 4) {
                $error = __('newgen.user_info.tickets_err_subject');
                $_GET['new'] = '1';
            } elseif (mb_strlen($message) < 3) {
                $error = __('newgen.user_info.tickets_err_message');
                $_GET['new'] = '1';
            } else {
                $date = date('d.m.Y H:i');
                $username = (string)($user['name'] ?? '');
                $ok = false;
                $newTicketId = 0;
                $stmt = mysqli_prepare($conn, "INSERT INTO support (subject, uid, date, username, new, block, message, new_admin, status, world) VALUES (?, ?, ?, ?, 0, 0, ?, 1, 'open', '')");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'sisss', $subject, $uid, $date, $username, $message);
                    $ok = mysqli_stmt_execute($stmt);
                    $newTicketId = (int)mysqli_insert_id($conn);
                    mysqli_stmt_close($stmt);
                }
                if ($ok && $newTicketId > 0) {
                    mysqli_close($conn);
                    header('Location: panel.php?tab=tickets&id=' . $newTicketId);
                    exit;
                }
                $error = __('newgen.user_info.tickets_error');
                $_GET['new'] = '1';
            }
        } elseif ($action === 'close_ticket') {
            $activeTab = 'tickets';
            $ticketId = (int)($_POST['ticket_id'] ?? 0);
            if ($ticketId > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE support SET status = 'closed' WHERE id = ? AND uid = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'ii', $ticketId, $uid);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
                mysqli_close($conn);
                header('Location: panel.php?tab=tickets&id=' . $ticketId);
                exit;
            }
            $error = __('newgen.user_info.tickets_error');
        } elseif ($action === 'reply_ticket') {
            $activeTab = 'tickets';
            $ticketId = (int)($_POST['ticket_id'] ?? 0);
            $message = trim((string)($_POST['message'] ?? ''));
            $ticketRow = null;
            $stmt = mysqli_prepare($conn, "SELECT id, status, world FROM support WHERE id = ? AND uid = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ii', $ticketId, $uid);
                mysqli_stmt_execute($stmt);
                $resTicketRow = mysqli_stmt_get_result($stmt);
                $ticketRow = $resTicketRow ? mysqli_fetch_assoc($resTicketRow) : null;
                mysqli_stmt_close($stmt);
            }
            if (!$ticketRow) {
                $error = __('newgen.user_info.tickets_reply_error');
            } elseif ((string)($ticketRow['status'] ?? '') === 'closed') {
                $error = __('newgen.user_info.tickets_closed');
                $_GET['id'] = $ticketId;
            } elseif (mb_strlen($message) < 3) {
                $error = __('newgen.user_info.tickets_reply_short');
                $_GET['id'] = $ticketId;
            } else {
                $date = date('d.m.Y H:i');
                $username = (string)($user['name'] ?? '');
                $world = (string)($ticketRow['world'] ?? '');
                $ok = false;
                $stmt = mysqli_prepare($conn, "INSERT INTO support_post (id_ticket, message, uid, date, username, world) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'isisss', $ticketId, $message, $uid, $date, $username, $world);
                    $ok = mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
                if ($ok) {
                    $stmt = mysqli_prepare($conn, "UPDATE support SET new_admin = 1 WHERE id = ?");
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'i', $ticketId);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                    }
                    mysqli_close($conn);
                    header('Location: panel.php?tab=tickets&id=' . $ticketId);
                    exit;
                }
                $error = __('newgen.user_info.tickets_reply_error');
                $_GET['id'] = $ticketId;
            }
        }
    }
}

$tickets = [];
$ticket = null;
$ticketThread = [];
$hasSupport = @mysqli_query($conn, "SHOW TABLES LIKE 'support'");
if ($hasSupport && mysqli_num_rows($hasSupport) > 0) {
    $ticketFilter = (string)($_GET['f'] ?? 'all');
    if (!in_array($ticketFilter, ['all', 'unread', 'open', 'closed'], true)) {
        $ticketFilter = 'all';
    }
    $ticketQuery = trim((string)($_GET['q'] ?? ''));
    $ticketsSql = "SELECT s.id, s.subject, s.date, s.status, s.new,"
        . " (SELECT COUNT(*) FROM support_post sp WHERE sp.id_ticket = s.id) AS reply_count"
        . " FROM support s WHERE s.uid = ?";
    $ticketsTypes = 'i';
    $ticketsParams = [$uid];
    if ($ticketFilter === 'unread') {
        $ticketsSql .= " AND s.new = '1'";
    } elseif ($ticketFilter === 'open') {
        $ticketsSql .= " AND s.status <> 'closed'";
    } elseif ($ticketFilter === 'closed') {
        $ticketsSql .= " AND s.status = 'closed'";
    }
    if ($ticketQuery !== '') {
        $ticketsSql .= ' AND s.subject LIKE ?';
        $ticketsTypes .= 's';
        $ticketsParams[] = '%' . $ticketQuery . '%';
    }
    $ticketsSql .= ' ORDER BY s.id DESC';
    $stmtTickets = mysqli_prepare($conn, $ticketsSql);
    if ($stmtTickets) {
        mysqli_stmt_bind_param($stmtTickets, $ticketsTypes, ...$ticketsParams);
        mysqli_stmt_execute($stmtTickets);
        $resTickets = mysqli_stmt_get_result($stmtTickets);
        while ($resTickets && ($rowTicket = mysqli_fetch_assoc($resTickets))) {
            $tickets[] = $rowTicket;
        }
        mysqli_stmt_close($stmtTickets);
    }

    $viewTicketId = (int)($_GET['id'] ?? 0);
    if ($viewTicketId > 0 && (($_GET['tab'] ?? '') === 'tickets')) {
        $stmtTicket = mysqli_prepare($conn, "SELECT * FROM support WHERE id = ? AND uid = ? LIMIT 1");
        if ($stmtTicket) {
            mysqli_stmt_bind_param($stmtTicket, 'ii', $viewTicketId, $uid);
            mysqli_stmt_execute($stmtTicket);
            $resOne = mysqli_stmt_get_result($stmtTicket);
            $ticket = $resOne ? mysqli_fetch_assoc($resOne) : null;
            mysqli_stmt_close($stmtTicket);
        }
        if ($ticket) {
            if ((string)($ticket['new'] ?? '0') === '1') {
                $stmtRead = mysqli_prepare($conn, "UPDATE support SET new = '0' WHERE id = ? AND uid = ?");
                if ($stmtRead) {
                    mysqli_stmt_bind_param($stmtRead, 'ii', $viewTicketId, $uid);
                    mysqli_stmt_execute($stmtRead);
                    mysqli_stmt_close($stmtRead);
                }
                $ticket['new'] = '0';
            }
            $ticketPosts = [];
            $stmtPosts = mysqli_prepare($conn, "SELECT * FROM support_post WHERE id_ticket = ? ORDER BY id ASC");
            if ($stmtPosts) {
                mysqli_stmt_bind_param($stmtPosts, 'i', $viewTicketId);
                mysqli_stmt_execute($stmtPosts);
                $resPosts = mysqli_stmt_get_result($stmtPosts);
                while ($resPosts && ($rowPost = mysqli_fetch_assoc($resPosts))) {
                    $ticketPosts[] = $rowPost;
                }
                mysqli_stmt_close($stmtPosts);
            }
            $ticketThread[] = [
                'uid' => (int)($ticket['uid'] ?? 0),
                'username' => (string)($ticket['username'] ?? ''),
                'date' => (string)($ticket['date'] ?? ''),
                'message' => (string)($ticket['message'] ?? ''),
            ];
            foreach ($ticketPosts as $postRow) {
                $ticketThread[] = [
                    'uid' => (int)($postRow['uid'] ?? 0),
                    'username' => (string)($postRow['username'] ?? ''),
                    'date' => (string)($postRow['date'] ?? ''),
                    'message' => (string)($postRow['message'] ?? ''),
                ];
            }
        }
    }
}

$orders = [];
$premiumLog = [];
$ordersTotal = 0.0;
$ordersCount = 0;
$hasPaypalOrders = @mysqli_query($conn, "SHOW TABLES LIKE 'paypal_orders'");
if ($hasPaypalOrders && mysqli_num_rows($hasPaypalOrders) > 0) {
    $stmtOrders = mysqli_prepare($conn, "SELECT id, package_index, points, amount, currency, status, created_at, completed_at FROM paypal_orders WHERE user_id = ? ORDER BY id DESC LIMIT 100");
    if ($stmtOrders) {
        mysqli_stmt_bind_param($stmtOrders, 'i', $uid);
        mysqli_stmt_execute($stmtOrders);
        $resOrders = mysqli_stmt_get_result($stmtOrders);
        while ($resOrders && ($rowOrder = mysqli_fetch_assoc($resOrders))) {
            $orders[] = $rowOrder;
            if ((string)($rowOrder['status'] ?? '') === 'COMPLETED') {
                $ordersTotal += (float)($rowOrder['amount'] ?? 0);
                $ordersCount++;
            }
        }
        mysqli_stmt_close($stmtOrders);
    }
}
$hasPremiumLog = @mysqli_query($conn, "SHOW TABLES LIKE 'premium_log'");
if ($hasPremiumLog && mysqli_num_rows($hasPremiumLog) > 0) {
    $stmtLog = mysqli_prepare($conn, "SELECT id, text, world, data, saldo FROM premium_log WHERE player = ? ORDER BY data ASC, id ASC");
    if ($stmtLog) {
        mysqli_stmt_bind_param($stmtLog, 'i', $uid);
        mysqli_stmt_execute($stmtLog);
        $resLog = mysqli_stmt_get_result($stmtLog);
        $prevLogSaldo = null;
        while ($resLog && ($rowLog = mysqli_fetch_assoc($resLog))) {
            $rawLogText = (string)($rowLog['text'] ?? '');
            $logTextDisplay = $rawLogText;
            $isVillageBonus = false;
            if (preg_match('/Wykupiono bonus dla wioski\s*(.+?)!?$/u', $rawLogText, $logMatch)) {
                $logTextDisplay = __('newgen.panel.orders_log_village_bonus', ['village' => trim($logMatch[1])]);
                $isVillageBonus = true;
            }
            $logSaldo = (int)($rowLog['saldo'] ?? 0);
            $logSpent = null;
            if ($prevLogSaldo !== null && ($prevLogSaldo - $logSaldo) > 0) {
                $logSpent = $prevLogSaldo - $logSaldo;
            } elseif ($isVillageBonus) {
                // Preco fixo do bonus de aldeia no jogo: 50 pontos premium.
                $logSpent = 50;
            }
            $rowLog['tekst_display'] = $logTextDisplay;
            $rowLog['swiat_display'] = !empty($rowLog['world']) ? __('newgen.index.world_label', ['world' => (string)$rowLog['world']]) : '';
            $rowLog['spent'] = $logSpent;
            $premiumLog[] = $rowLog;
            $prevLogSaldo = $logSaldo;
        }
        mysqli_stmt_close($stmtLog);
        $premiumLog = array_reverse($premiumLog);
    }
}

$unreadCount = 0;
if ($hasSupport && mysqli_num_rows($hasSupport) > 0) {
    $stmtUnread = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM support WHERE uid = ? AND new = '1'");
    if ($stmtUnread) {
        mysqli_stmt_bind_param($stmtUnread, 'i', $uid);
        mysqli_stmt_execute($stmtUnread);
        $resUnread = mysqli_stmt_get_result($stmtUnread);
        $unreadCount = $resUnread ? (int)(mysqli_fetch_assoc($resUnread)['c'] ?? 0) : 0;
        mysqli_stmt_close($stmtUnread);
    }
}
$ticketFilter = $ticketFilter ?? 'all';
$ticketQuery = $ticketQuery ?? '';
$ticketNew = (($_GET['new'] ?? '') === '1') && empty($ticket) && (($_GET['tab'] ?? '') === 'tickets');

$securityIps = [];
$securityIpLastSeen = [];
$hasConecoes = @mysqli_query($conn, "SHOW TABLES LIKE 'conecoes'");
if ($hasConecoes && mysqli_num_rows($hasConecoes) > 0) {
    $sqlIps = $hasConLastSeen
        ? "SELECT client_ip, MAX(last_seen) AS last_seen FROM conecoes WHERE client_id = ? GROUP BY client_ip ORDER BY last_seen DESC, client_ip ASC"
        : "SELECT DISTINCT client_ip FROM conecoes WHERE client_id = ? ORDER BY client_ip ASC";
    $stmtIps = mysqli_prepare($conn, $sqlIps);
    if ($stmtIps) {
        mysqli_stmt_bind_param($stmtIps, 'i', $uid);
        mysqli_stmt_execute($stmtIps);
        $resIps = mysqli_stmt_get_result($stmtIps);
        while ($resIps && ($ipRow = mysqli_fetch_assoc($resIps))) {
            $ipStr = (string)$ipRow['client_ip'];
            $securityIps[] = $ipStr;
            if (isset($ipRow['last_seen'])) {
                $securityIpLastSeen[$ipStr] = (int)$ipRow['last_seen'];
            }
        }
        mysqli_stmt_close($stmtIps);
    }
}
$currentIpFailedAttempts = 0;
$currentIpLastAttempt = 0;
if ($currentIp !== '') {
    $stmtAtt = mysqli_prepare($conn, "SELECT attempts, last_attempt FROM login_attempts WHERE ip = ? LIMIT 1");
    if ($stmtAtt) {
        mysqli_stmt_bind_param($stmtAtt, 's', $currentIp);
        mysqli_stmt_execute($stmtAtt);
        $resAtt = mysqli_stmt_get_result($stmtAtt);
        if ($resAtt && ($attRow = mysqli_fetch_assoc($resAtt))) {
            $currentIpFailedAttempts = (int)($attRow['attempts'] ?? 0);
            $currentIpLastAttempt = (int)($attRow['last_attempt'] ?? 0);
        }
        mysqli_stmt_close($stmtAtt);
    }
}
$worldSessions = [];
$activeSessionCount = 0;
$worldPoints = [];
if (function_exists('get_world_db_name')) {
    foreach ($userWorlds as $w) {
        $wConn = nw_panel_world_conn($w);
        if (!$wConn) {
            continue;
        }
        $stmtPts = @mysqli_prepare($wConn, "SELECT points FROM users WHERE id = ?");
        if ($stmtPts) {
            mysqli_stmt_bind_param($stmtPts, 'i', $uid);
            mysqli_stmt_execute($stmtPts);
            $resPts = mysqli_stmt_get_result($stmtPts);
            if ($resPts && ($ptsRow = mysqli_fetch_assoc($resPts))) {
                $worldPoints[(string)$w] = (int)($ptsRow['points'] ?? 0);
            }
            mysqli_stmt_close($stmtPts);
        }
        $hasSess = @mysqli_query($wConn, "SHOW TABLES LIKE 'sessions'");
        if ($hasSess && mysqli_num_rows($hasSess) > 0) {
            $stmtS = @mysqli_prepare($wConn, "SELECT sid, expires_at, is_vacation FROM sessions WHERE userid = ?");
            if ($stmtS) {
                mysqli_stmt_bind_param($stmtS, 'i', $uid);
                mysqli_stmt_execute($stmtS);
                $resS = mysqli_stmt_get_result($stmtS);
                while ($resS && ($sRow = mysqli_fetch_assoc($resS))) {
                    $exp = (int)($sRow['expires_at'] ?? 0);
                    if ($exp === 0 || $exp > time()) {
                        $worldSessions[] = [
                            'world' => (string)$w,
                            'sid' => (string)$sRow['sid'],
                            'expires_at' => $exp,
                            'is_vacation' => (int)($sRow['is_vacation'] ?? 0),
                        ];
                        $activeSessionCount++;
                    }
                }
                mysqli_stmt_close($stmtS);
            }
        }
        @mysqli_close($wConn);
    }
}

$userAvatar = 0;
if ($hasAccAvatar && isset($user['avatar'])) {
    $nwAccAvatar = (int)$user['avatar'];
    if ($nwAccAvatar > 0 && $nwAccAvatar <= 31) {
        $userAvatar = $nwAccAvatar;
    }
}
$panelTitle = $nwResolveTitle((string)($user['panel_title'] ?? ''));
$panelTitleLabel = __('newgen.panel.title_' . $panelTitle);
$worlds = $userWorlds;
$worldCount = count($worlds);
$worldSummaries = [];
foreach ($userWorlds as $w) {
    if (array_key_exists((string)$w, $worldPoints)) {
        $worldSummaries[] = ['world' => (string)$w, 'points' => (int)$worldPoints[(string)$w]];
    }
}
$shopUrl = 'shop.php';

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

if ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/panel_modern.php';
} elseif ($current_theme === 'classic') {
    include __DIR__ . '/../app/Views/panel_classic.php';
} else {
    include __DIR__ . '/../app/Views/panel_newgen.php';
}
