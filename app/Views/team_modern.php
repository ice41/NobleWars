<?php
/**
 * EQUIPA MODERNA - Noblewars
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('public.team.title') ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-team">
    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
        <div class="nav-links">
            <?php foreach ($links as $link => $value): ?>
                <a href="<?= $link ?>"><?= $value ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="team-card">
            <h1><i class="fas fa-shield-halved"></i> <?= __('public.team.guardians') ?></h1>
            <p class="subtitle"><?= __('public.team.support_note') ?></p>

<!-- Fontes Google (adicione no <head> se ainda não tiver) -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">


<div class="team-wrapper">
    <table class="team-table">
        <thead>
            <tr>
                <th><?= __('public.team.member') ?></th>
                <th><?= __('public.team.role') ?></th>
            </tr>
        </thead>
        <tbody>

            <!-- 👑 LIDERANÇA -->
            <tr class="category-row">
                <td colspan="2">Liderança</td>
            </tr>
            <tr>
                <td><i class="fas fa-crown" style="color: #d4af37; margin-right: 10px;"></i>       </td>
                <td><span class="role-badge"><?= __('public.team.global_admin') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-star" style="color: #ffd54f; margin-right: 10px;"></i>     </td>
                <td><span class="role-badge"><?= __('public.team.co_admin') ?></span></td>
            </tr>

            <!-- 💻 DESENVOLVIMENTO -->
            <tr class="category-row">
                <td colspan="2">Desenvolvimento</td>
            </tr>
            <tr>
                <td><i class="fas fa-code" style="color: #4fc3f7; margin-right: 10px;"></i>Ice41</td>
                <td><span class="role-badge"><?= __('public.team.tech_dev') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-server" style="color: #e57373; margin-right: 10px;"></i>Ice41</td>
                <td><span class="role-badge"><?= __('public.team.sys_admin') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-palette" style="color: #ba68c8; margin-right: 10px;"></i>Ice41</td>
                <td><span class="role-badge"><?= __('public.team.ui_ux_designer') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-bug" style="color: #ef5350; margin-right: 10px;"></i>Ice41</td>
                <td><span class="role-badge"><?= __('public.team.qa_tester') ?></span></td>
            </tr>

            <!-- 🛡️ MODERAÇÃO -->
            <tr class="category-row">
                <td colspan="2">Moderação</td>
            </tr>
            <tr>
                <td><i class="fas fa-shield-alt" style="color: #aed581; margin-right: 10px;"></i>       </td>
                <td><span class="role-badge"><?= __('public.team.senior_mod') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-gavel" style="color: #b0b0b0; margin-right: 10px;"></i>     </td>
                <td><span class="role-badge"><?= __('public.team.game_mod') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-ban" style="color: #d32f2f; margin-right: 10px;"></i>      </td>
                <td><span class="role-badge"><?= __('public.team.anti_cheat') ?></span></td>
            </tr>

            <!-- 📢 COMUNIDADE E EVENTOS -->
            <tr class="category-row">
                <td colspan="2">Comunidade e Eventos</td>
            </tr>
            <tr>
                <td><i class="fas fa-users" style="color: #81c784; margin-right: 10px;"></i>        </td>
                <td><span class="role-badge"><?= __('public.team.community_manager') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-calendar-alt" style="color: #ffb74d; margin-right: 10px;"></i>     </td>
                <td><span class="role-badge"><?= __('public.team.event_organizer') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-trophy" style="color: #ffd54f; margin-right: 10px;"></i>       </td>
                <td><span class="role-badge"><?= __('public.team.tournament_admin') ?></span></td>
            </tr>

            <!-- 🎨 MÍDIA E CONTEÚDO -->
            <tr class="category-row">
                <td colspan="2">Mídia e Conteúdo</td>
            </tr>
            <tr>
                <td><i class="fas fa-video" style="color: #f06292; margin-right: 10px;"></i>        </td>
                <td><span class="role-badge"><?= __('public.team.content_creator') ?></span></td>
            </tr>
            <tr>
                <td><i class="fab fa-twitch" style="color: #9146ff; margin-right: 10px;"></i>       </td>
                <td><span class="role-badge"><?= __('public.team.streamer') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-hashtag" style="color: #29b6f6; margin-right: 10px;"></i>      </td>
                <td><span class="role-badge"><?= __('public.team.social_media') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-language" style="color: #8d6e63; margin-right: 10px;"></i>     </td>
                <td><span class="role-badge"><?= __('public.team.translator') ?></span></td>
            </tr>

            <!-- 💬 SUPORTE -->
            <tr class="category-row">
                <td colspan="2">Suporte</td>
            </tr>
            <tr>
                <td><i class="fas fa-life-ring" style="color: #4db6ac; margin-right: 10px;"></i>  </td>
                <td><span class="role-badge"><?= __('public.team.support_helper') ?></span></td>
            </tr>
            <tr>
                <td><i class="fas fa-headset" style="color: #7986cb; margin-right: 10px;"></i>  </td>
                <td><span class="role-badge"><?= __('public.team.customer_support') ?></span></td>
            </tr>

        </tbody>
    </table>
</div>

            <p style="margin-top: 30px; font-size: 13px; opacity: 0.7; text-align: center;">
                <?= __('public.team.footer_note') ?>
            </p>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: var(--medieval-gold); text-decoration: none; font-weight: bold;">
                <i class="fas fa-arrow-left"></i> <?= __('public.team.back_to_home') ?>
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
