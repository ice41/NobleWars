<?php
// Admin Panel Main View
$allowed_screens = $allow_screens ?? [];
$current_mode = $_GET['mode'] ?? 'index';
?>
<!-- FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- Custom Medieval Admin CSS -->
<link rel="stylesheet" href="css/admin.css">

<div id="admin_panel">
    <!-- Sidebar Navigation -->
    <div id="admin_sidebar">
        <h2><?= __('admin.dashboard.panel_title') ?></h2>
        <?php if (isset($is_standalone) && $is_standalone): ?>
            <div  class="text-center mb-15" style="color: #cbb286; font-size: 11px;">
                <?= htmlspecialchars($_SESSION['admin_current_world'] ?? '') ?>
            </div>
        <?php endif; ?>

        <?php
        $baseUrl = (isset($is_standalone) && $is_standalone)
            ? 'admin.php?action=dashboard'
            : 'game.php?village=' . ($village['id'] ?? '') . '&screen=admin';
        ?>

        <a href="<?= $baseUrl ?>" class="admin-nav-item <?= $current_mode === 'index' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> <?= __('admin.menu.dashboard') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=avisos" class="admin-nav-item <?= $current_mode === 'avisos' ? 'active' : '' ?>">
            <i class="fas fa-bullhorn"></i> <?= __('admin.menu.announcements') ?>
        </a>

        <?php if (!empty($_SESSION['admin_logged_in'])): ?>
        <a href="admin.php?action=home" class="admin-nav-item">
            <i class="fas fa-globe"></i> Painel Geral (Global)
        </a>
        <?php endif; ?>

        <a href="<?= $baseUrl ?>&mode=rules" class="admin-nav-item <?= $current_mode === 'rules' ? 'active' : '' ?>">
            <i class="fas fa-balance-scale"></i> <?= __('admin.menu.rules') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=jogadores"
            class="admin-nav-item <?= $current_mode === 'jogadores' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> <?= __('admin.menu.players') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=builds" class="admin-nav-item <?= $current_mode === 'builds' ? 'active' : '' ?>">
            <i class="fas fa-hammer"></i> <?= __('admin.menu.buildings') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=bot" class="admin-nav-item <?= $current_mode === 'bot' ? 'active' : '' ?>">
            <i class="fas fa-robot"></i> <?= __('admin.menu.bot') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=configs" class="admin-nav-item <?= $current_mode === 'configs' ? 'active' : '' ?>">
            <i class="fas fa-cogs"></i> <?= __('admin.menu.settings') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=mail" class="admin-nav-item <?= $current_mode === 'mail' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> <?= __('admin.menu.tickets') ?>
        </a>

        <a href="<?= $baseUrl ?>&mode=changelog" class="admin-nav-item <?= $current_mode === 'changelog' ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Changelog
        </a>

        <a href="<?= $baseUrl ?>&mode=client_update"
            class="admin-nav-item <?= $current_mode === 'client_update' ? 'active' : '' ?>">
            <i class="fas fa-cloud-download-alt"></i> Atualizações
        </a>

        <?php
        $isDiamond = (\App\Core\Database::getLicenseType() === 'diamond');
        ?>
        <a href="<?= $baseUrl ?>&mode=diamond_tools"
            class="admin-nav-item <?= $current_mode === 'diamond_tools' ? 'active' : '' ?>">
            <i class="fas fa-tools"></i> Ferramentas<?= !$isDiamond ? '<span  style="color:#ffaa00; font-size:10px;">🔒</span>' : '' ?>
        </a>

        <div  style="margin-top: auto; border-top: 1px solid #5c3a1e; padding-top: 10px;">
            <?php if (isset($is_standalone) && $is_standalone): ?>
                <a href="admin.php?action=select_world" class="admin-nav-item">
                    <i class="fas fa-globe"></i> <?= __('admin.menu.change_world') ?>
                </a>
                <a href="admin.php?action=logout" class="admin-nav-item">
                    <i class="fas fa-sign-out-alt"></i> <?= __('admin.menu.logout') ?>
                </a>
            <?php else: ?>
                <a href="game.php?village=<?= $village['id'] ?? ($_GET['village'] ?? 0) ?>&screen=overview" class="admin-nav-item">
                    <i class="fas fa-arrow-left"></i> <?= __('admin.login.back_to_game') ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content Area -->
    <div id="admin_content">
        <?php
        $mode = $_GET['mode'] ?? 'index';

        // Sanitize mode to prevent LFI (though logic handled by string concatenation, better safe)
        $mode = preg_replace('/[^a-zA-Z0-9_]/', '', $mode);

        $view_file = __DIR__ . '/admin_modes/admin_' . $mode . '.php';

        if (file_exists($view_file)) {
            // Check if template exists, otherwise fallback
            include $view_file;
        } else {
            echo '<div class="admin-alert error">
                <h3><i class="fas fa-exclamation-triangle"></i> ' . __('admin.dashboard.not_found') . '</h3>
                <p>' . sprintf(__('admin.dashboard.not_found_desc'), htmlspecialchars($mode)) . '</p>
            </div>';
        }
        ?>
    </div>
</div>
