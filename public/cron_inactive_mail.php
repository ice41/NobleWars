<?php
/**
 * Cron: envia o e-mail "Sentimos a sua falta" a contas inactivas há 30 dias.
 *
 * Uso (linha de comando):
 *   php public/cron_inactive_mail.php
 *   php public/cron_inactive_mail.php --dry-run
 *
 * Agendar no host, por exemplo uma vez por dia às 10:00:
 *   0 10 * * * php /caminho/para/public/cron_inactive_mail.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once __DIR__ . '/../app/bootstrap_public.php';
require_once __DIR__ . '/configs/config.php';

$dryRun = in_array('--dry-run', $argv ?? [], true);

try {
    $res = \App\Helpers\AccountMailHelper::sendInactiveReminders([
        'days' => \App\Helpers\AccountMailHelper::INACTIVE_DAYS,
        'dryRun' => $dryRun,
    ]);
    echo date('[Y-m-d H:i:s]') . ($dryRun ? ' [DRY-RUN]' : '') . ' contas analisadas: ' . $res['total']
        . ', enviados: ' . $res['sent']
        . ', falhas: ' . $res['failed']
        . ', ignorados: ' . $res['skipped']
        . ($res['empty_worlds'] ? ' (sem mundos disponíveis)' : '') . "\n";
    exit($res['failed'] > 0 ? 1 : 0);
} catch (\Throwable $e) {
    fwrite(STDERR, '[INACTIVE MAIL] ' . $e->getMessage() . "\n");
    exit(2);
}
