<?php
$adminNewgen = (($GLOBALS['conf']['index_theme'] ?? 'classic') === 'newgen');
$currentMode = $_GET['mode'] ?? 'index';
$currentWorld = $_SESSION['admin_current_world'] ?? '';
$globalStats = $globalStats ?? [];
$worlds = $worlds ?? [];
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('admin.dashboard.title') ?> — Painel Geral</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <?php if ($adminNewgen): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin_newgen.css">
    <?php endif; ?>
</head>

<body class="nf-admin<?= $adminNewgen ? ' nf-admin-dashboard' : '' ?>">
    <div id="admin_panel">
        <div id="admin_sidebar">
            <h2><?= __('admin.dashboard.panel_title') ?></h2>
            <div style="text-align: center; color: #cbb286; font-size: 11px; margin-bottom: 15px;">
                <i class="fas fa-globe"></i> Painel Geral
            </div>

            <div style="color:#8b6c42; font-size:10px; text-transform:uppercase; margin:6px 0 4px 12px;">Global</div>

            <a href="admin.php?action=home"
                class="admin-nav-item <?= $currentMode === 'index' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Visão Geral
            </a>

            <a href="admin.php?action=global_settings" class="admin-nav-item">
                <i class="fas fa-cog"></i> Configurações Globais
            </a>

            <a href="admin.php?action=dashboard&mode=mail"
                class="admin-nav-item <?= $currentMode === 'mail' ? 'active' : '' ?>">
                <i class="fas fa-headset"></i> Tickets de Suporte
            </a>

            <a href="admin.php?action=dashboard&mode=rules"
                class="admin-nav-item <?= $currentMode === 'rules' ? 'active' : '' ?>">
                <i class="fas fa-balance-scale"></i> <?= __('admin.menu.rules') ?>
            </a>

            <a href="admin.php?action=dashboard&mode=avisos&tab=announcements"
                class="admin-nav-item <?= $currentMode === 'avisos' ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> <?= __('admin.menu.announcements') ?>
            </a>

            <a href="admin.php?action=dashboard&mode=changelog"
                class="admin-nav-item <?= $currentMode === 'changelog' ? 'active' : '' ?>">
                <i class="fas fa-history"></i> Changelog
            </a>

            <a href="admin.php?action=client_update" class="admin-nav-item">
                <i class="fas fa-cloud-download-alt"></i> Atualizações
            </a>

            <div style="color:#8b6c42; font-size:10px; text-transform:uppercase; margin:14px 0 4px 12px;">Mundos</div>

            <?php if ($currentWorld !== ''): ?>
            <a href="admin.php?action=dashboard&mode=index" class="admin-nav-item">
                <i class="fas fa-gamepad"></i> Mundo atual: <?= htmlspecialchars($currentWorld) ?>
            </a>
            <?php endif; ?>

            <a href="admin.php?action=select_world" class="admin-nav-item">
                <i class="fas fa-globe"></i> <?= __('admin.menu.change_world') ?> / Escolher Mundo
            </a>

            <div style="margin-top: auto; border-top: 1px solid #5c3a1e; padding-top: 10px;">
                <div style="text-align: center; margin-bottom: 10px;">
                    <div class="lang-selector">
                        <?php
                        $currentLocale = current_locale();
                        $localeName = locale_name($currentLocale);
                        $flagCode = strtolower($currentLocale === 'en_US' ? 'gb' : substr($currentLocale, 0, 2));
                        ?>
                        <div class="lang-current"
                            onclick="document.getElementById('dash-lang-drop').style.display = document.getElementById('dash-lang-drop').style.display === 'block' ? 'none' : 'block'">
                            <img src="graphic/new/country/<?= $flagCode ?>.png" style="height: 11px;">
                            <?= $localeName ?> <span style="font-size: 8px;">&#9650;</span>
                        </div>
                        <div class="lang-dropdown" id="dash-lang-drop"
                            style="bottom: 100%; margin-bottom: 2px; margin-left: -5px;">
                            <?php foreach (available_locales() as $loc): ?>
                                <?php
                                $locName = locale_name($loc);
                                $fc = strtolower($loc === 'en_US' ? 'gb' : substr($loc, 0, 2));
                                $params = $currentMode !== 'index'
                                    ? 'admin.php?action=dashboard&mode=' . urlencode($currentMode) . '&lang=' . urlencode($loc)
                                    : 'admin.php?action=home&lang=' . urlencode($loc);
                                ?>
                                <a href="<?= $params ?>" class="lang-item <?= $currentLocale === $loc ? 'active' : '' ?>">
                                    <img src="graphic/new/country/<?= $fc ?>.png" style="height: 11px;">
                                    <?= $locName ?>
                                    <?php if ($currentLocale === $loc): ?><span class="lang-check">&#10003;</span><?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <a href="admin.php?action=logout" class="admin-nav-item">
                    <i class="fas fa-sign-out-alt"></i> <?= __('admin.menu.logout') ?>
                </a>
            </div>
        </div>

        <div id="admin_content">
            <?php if ($currentMode === 'index'): ?>
                <h2><i class="fas fa-tachometer-alt"></i> Visão Geral do Servidor</h2>
                <p style="color:#5c3a1e;">Opções gerais que afectam todo o motor, sem depender de um mundo.</p>

                <div class="stat-grid">
                    <div class="stat-box">
                        <div class="count"><?= number_format((int) ($globalStats['accounts'] ?? 0)) ?></div>
                        <div class="label">Contas Globais</div>
                    </div>
                    <div class="stat-box">
                        <div class="count"><?= number_format((int) ($globalStats['worlds'] ?? 0)) ?></div>
                        <div class="label">Mundos</div>
                    </div>
                    <div class="stat-box">
                        <div class="count" style="color:#d32f2f;"><?= number_format((int) ($globalStats['tickets_new'] ?? 0)) ?></div>
                        <div class="label">Tickets Novos</div>
                    </div>
                    <div class="stat-box">
                        <div class="count"><?= number_format((int) ($globalStats['tickets_all'] ?? 0)) ?></div>
                        <div class="label">Tickets (Total)</div>
                    </div>
                </div>

                <div class="admin-card">
                    <h3><i class="fas fa-globe"></i> Opções Gerais</h3>
                    <p>Estas opções são globais e não pertencem a nenhum mundo:</p>
                    <ul style="line-height: 2;">
                        <li><a href="admin.php?action=global_settings"><strong>Configurações Globais</strong></a> — temas do site e do jogo, modo manutenção, criar mundo por votação.</li>
                        <li><a href="admin.php?action=dashboard&mode=mail"><strong>Tickets de Suporte</strong></a> — todos os tickets de todos os mundos.</li>
                        <li><a href="admin.php?action=dashboard&mode=rules"><strong>Regras</strong></a> — regras do jogo por idioma.</li>
                        <li><a href="admin.php?action=dashboard&mode=avisos&tab=announcements"><strong>Avisos e Notícias</strong></a> — avisos e notícias globais do servidor.</li>
                        <li><a href="admin.php?action=dashboard&mode=changelog"><strong>Changelog</strong></a> — histórico de versões.</li>
                        <li><a href="admin.php?action=client_update"><strong>Atualizações</strong></a> — atualizar os ficheiros do cliente.</li>
                    </ul>
                </div>

                <div class="admin-card" style="margin-top:20px;">
                    <h3><i class="fas fa-gamepad"></i> Configurações por Mundo</h3>
                    <p>Jogadores, edifícios, bot, configurações do mundo, ferramentas, banimentos e estatísticas precisam de escolher um mundo.</p>
                    <?php if (!empty($worlds)): ?>
                        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:12px;">
                            <?php foreach ($worlds as $world): ?>
                                <a href="admin.php?action=switch_world&world=<?= urlencode($world['db_name']) ?>" class="btn">
                                    <i class="fas fa-sign-in-alt"></i> <?= htmlspecialchars($world['display_name']) ?>
                                    <small style="opacity:.8;">(<?= (int) $world['total_users'] ?> jogadores)</small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p><em>Nenhum mundo encontrado.</em></p>
                    <?php endif; ?>
                    <div style="margin-top:14px;">
                        <a href="admin.php?action=select_world" class="btn" style="background:#4a331c;">
                            <i class="fas fa-globe"></i> Abrir Seletor de Mundos
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php
                $viewPath = __DIR__ . '/screens/admin_modes/admin_' . $currentMode . '.php';
                if (file_exists($viewPath)) {
                    require $viewPath;
                } else {
                    echo '<div class="admin-alert error">Módulo não encontrado.</div>';
                }
                ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
