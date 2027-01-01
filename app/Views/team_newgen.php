<?php
/**
 * TEMA NEWGEN — Equipa (team.php)
 * Ícones e funções seguem o team_modern.php.
 */
$nw_title = __('public.team.title');
$nw_extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">';
include __DIR__ . '/components/newgen_head.php';
?>
<body class="nf-page-team">
<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.misc.noblewars_kicker')) ?></span>
            <h1><?= htmlspecialchars(__('public.team.heading')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        

        <section class="nf-panel">
            <div class="nf-team-head">
                <!-- <span class="nf-ico"><i class="fas fa-shield-alt"></i></span> -->
                <h2><?= htmlspecialchars(__('public.team.guardians')) ?></h3>
            </div>

            <table class="nf-team-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(__('public.team.table.name')) ?></th>
                        <th><?= htmlspecialchars(__('public.team.table.role')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.leadership')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-crown" style="color:#d4af37;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.global_admin')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-star" style="color:#ffd54f;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.co_admin')) ?></span></td>
                    </tr>

                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.development')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-code" style="color:#4fc3f7;"></i></span><span class="nf-member-name">Ice41</span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.tech_dev')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-server" style="color:#e57373;"></i></span><span class="nf-member-name">Ice41</span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.sys_admin')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-palette" style="color:#ba68c8;"></i></span><span class="nf-member-name">Ice41</span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.ui_ux_designer')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-bug" style="color:#ef5350;"></i></span><span class="nf-member-name">Ice41</span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.qa_tester')) ?></span></td>
                    </tr>

                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.moderation')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-shield-alt" style="color:#aed581;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.senior_mod')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-gavel" style="color:#b0b0b0;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.game_mod')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-ban" style="color:#d32f2f;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.anti_cheat')) ?></span></td>
                    </tr>

                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.community')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-users" style="color:#81c784;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.community_manager')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-calendar-alt" style="color:#ffb74d;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.event_organizer')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-trophy" style="color:#ffd54f;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.tournament_admin')) ?></span></td>
                    </tr>

                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.media')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-video" style="color:#f06292;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.content_creator')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fab fa-twitch" style="color:#9146ff;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.streamer')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-hashtag" style="color:#29b6f6;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.social_media')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-language" style="color:#8d6e63;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.translator')) ?></span></td>
                    </tr>

                    <tr class="nf-cat-row"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.support')) ?></td></tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-life-ring" style="color:#4db6ac;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.support_helper')) ?></span></td>
                    </tr>
                    <tr>
                        <td><span class="nf-member"><span class="nf-ico"><i class="fas fa-headset" style="color:#7986cb;"></i></span></span></td>
                        <td><span class="nf-role-badge"><?= htmlspecialchars(__('public.team.customer_support')) ?></span></td>
                    </tr>
                </tbody>
            </table>

            <p style="margin-top:18px;"><?= __('public.team.footer_note') ?></p>
            <p style="margin-top:16px;"><a class="inline" href="index.php">← <?= htmlspecialchars(__('public.team.back_to_home')) ?></a></p>
        </section>
    <section class="nf-panel" style="margin-bottom: 18px;">
            <p><strong><a href="panel.php?tab=tickets"><?= htmlspecialchars(__('public.team.support_note')) ?></a></strong></p>
    </section>
    </main>

<?php include __DIR__ . '/components/footer_newgen.php'; ?>
<?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>