<?php
/**
 * Limite de pedidos para os endpoints AJAX públicos de verificação
 * (nome de utilizador / e-mail).
 *
 * Limites: 20 pedidos/minuto por sessão e 40 pedidos/minuto por IP.
 * Usa uma tabela global única `ajax_check_rate` (bucket, ip).
 *
 * @return array{limited: bool, retry: int}
 */
if (!function_exists('nw_rate_limit_check')) {
    function nw_rate_limit_check(?mysqli $conn, string $bucket, string $ip, int $maxSession = 20, int $maxIp = 40, int $window = 60): array
    {
        if (!preg_match('/^[a-z0-9_]{1,16}$/', $bucket)) {
            $bucket = 'generic';
        }
        $now = time();
        $limited = false;
        $retry = 0;

        // --- Limite por sessão ---
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (function_exists('noblewars_start_session')) {
                noblewars_start_session();
            } else {
                @session_start();
            }
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            $key = $bucket . '_check_rate';
            $s = $_SESSION[$key] ?? ['c' => 0, 't' => $now];
            if (($now - (int) ($s['t'] ?? 0)) >= $window) {
                $s = ['c' => 0, 't' => $now];
            }
            if ((int) ($s['c'] ?? 0) >= $maxSession) {
                $limited = true;
                $retry = max(1, $window - ($now - (int) $s['t']));
            } else {
                $s['c'] = (int) ($s['c'] ?? 0) + 1;
                $_SESSION[$key] = $s;
            }
        }

        // --- Limite por IP (tabela global única) ---
        if ($conn) {
            @mysqli_query($conn, "CREATE TABLE IF NOT EXISTS ajax_check_rate (
                bucket VARCHAR(16) NOT NULL,
                ip VARCHAR(45) NOT NULL,
                hits INT NOT NULL DEFAULT 0,
                window_start INT NOT NULL DEFAULT 0,
                PRIMARY KEY (bucket, ip)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $hits = 0;
            $ws = 0;
            $st = @mysqli_prepare($conn, "SELECT hits, window_start FROM ajax_check_rate WHERE bucket = ? AND ip = ? LIMIT 1");
            if ($st) {
                mysqli_stmt_bind_param($st, 'ss', $bucket, $ip);
                mysqli_stmt_execute($st);
                $res = mysqli_stmt_get_result($st);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                mysqli_stmt_close($st);
                if ($row) {
                    $hits = (int) $row['hits'];
                    $ws = (int) $row['window_start'];
                }
            }
            if ($ws <= 0 || ($now - $ws) >= $window) {
                $hits = 0;
                $ws = $now;
            }
            if ($hits >= $maxIp) {
                $limited = true;
                if ($retry <= 0) {
                    $retry = max(1, $window - ($now - $ws));
                }
            }
            $hits++;
            $up = @mysqli_prepare($conn, "INSERT INTO ajax_check_rate (bucket, ip, hits, window_start) VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE hits = VALUES(hits), window_start = VALUES(window_start)");
            if ($up) {
                mysqli_stmt_bind_param($up, 'ssii', $bucket, $ip, $hits, $ws);
                mysqli_stmt_execute($up);
                mysqli_stmt_close($up);
            }
        }

        return ['limited' => $limited, 'retry' => $retry];
    }
}
