<?php
/**
 * SMTP Mailer credentials — stored safely in app/ (outside public webroot)
 * This file is NOT accessible directly via HTTP.
 */

$conf['smtp_host'] = 'ssl0.ovh.net'; // IP local ou servidor SMTP externo (ex: ssl0.ovh.net)
$conf['smtp_port'] = 465;          // Porta SMTP (25, 465 para SSL, 587 para TLS/STARTTLS)
$conf['smtp_secure'] = 'ssl';        // '', 'ssl' ou 'tls'
$conf['smtp_verify'] = false;     // Verificar certificado SSL/TLS (definir como false se tiver problemas com certificados SSL locais/CA em falta)
$conf['smtp_user'] = '';          // Utilizador/Email SMTP (se requerer autenticação)
$conf['smtp_pass'] = '';          // Senha do SMTP (se requerer autenticação)
$conf['from_email'] = '';
$conf['from_name'] = 'NoReply - NobleWars';
$conf['unsubscribe_secret'] = 'nw_unsub_7f3a9c2e5b814d6f0a9e2c4b6d8f1a3e';
$conf['site_url'] = 'https://noblewars.ice41.pt';
