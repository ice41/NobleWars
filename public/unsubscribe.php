<?php
require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

init_locale();
$current_theme = $conf['index_theme'] ?? 'classic';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$email = isset($_GET['email']) ? strtolower(trim((string) $_GET['email'])) : '';
$token = isset($_GET['token']) ? (string) $_GET['token'] : '';
$valid = false;
$done = false;
if ($email !== '' && $token !== '') {
    if (\App\Helpers\AccountMailHelper::verifyEmailToken($email, $token)) {
        $valid = true;
        $done = \App\Helpers\AccountMailHelper::unsubscribeEmail($email);
    }
} elseif ($id > 0 && $token !== '') {
    $valid = \App\Helpers\AccountMailHelper::verifyUnsubscribeToken($id, $token);
    if ($valid) {
        $done = \App\Helpers\AccountMailHelper::unsubscribe($id);
    }
}

$u_title = $done ? __('public.unsubscribe.ok_title') : __('public.unsubscribe.invalid_title');
$u_message = $done ? __('public.unsubscribe.ok_message') : __('public.unsubscribe.invalid_message');
$u_heading = __('public.unsubscribe.heading');

if ($current_theme === 'newgen') {
    $nw_title = $u_title;
    include __DIR__ . '/../app/Views/components/newgen_context.php';
    include __DIR__ . '/../app/Views/components/newgen_head.php';
    ?>
<body class="nf-page-unsubscribe">
<?php include __DIR__ . '/../app/Views/components/header_newgen.php'; ?>
    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.account_kicker')) ?></span>
            <h1><?= htmlspecialchars($u_heading) ?></h1>
        </div>
    </header>
    <main class="nf-main">
        <section class="nf-panel">
            <h2><?= htmlspecialchars($u_title) ?></h2>
            <p><?= htmlspecialchars($u_message) ?></p>
            <p style="margin-top:16px;"><a class="nf-btn-gold" href="index.php"><?= htmlspecialchars(__('public.unsubscribe.back')) ?></a></p>
        </section>
    </main>
<?php include __DIR__ . '/../app/Views/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/../app/Views/components/cookie_banner.php'; ?>
</body>
</html>
<?php
    exit;
}

// Outros temas: pagina simples.
$u_theme = $current_theme === 'modern' ? 'modern' : 'classic';
$bg = $u_theme === 'modern' ? '#0f1420' : '#f4e4bc';
$panel = $u_theme === 'modern' ? '#1a2233' : '#f9f3e3';
$text = $u_theme === 'modern' ? '#e8e6e1' : '#2d1b10';
$titleColor = $u_theme === 'modern' ? '#d4af37' : '#7d510f';
$linkColor = $titleColor;
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(function_exists('current_locale') ? current_locale() : 'pt') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($u_heading) ?> | NobleWars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <style>
        body { margin: 0; background: <?= $bg ?>; font-family: Georgia, 'Times New Roman', serif; color: <?= $text ?>; }
        .wrap { max-width: 560px; margin: 60px auto; padding: 30px; background: <?= $panel ?>; border: 2px solid <?= $titleColor ?>; border-radius: 8px; }
        h1 { color: <?= $titleColor ?>; font-size: 22px; margin-top: 0; }
        a.btn { display: inline-block; margin-top: 16px; padding: 10px 22px; background: #8b5a2b; color: #f5f5dc; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1><?= htmlspecialchars($u_title) ?></h1>
        <p><?= htmlspecialchars($u_message) ?></p>
        <a class="btn" href="index.php"><?= htmlspecialchars(__('public.unsubscribe.back')) ?></a>
    </div>
</body>
</html>
