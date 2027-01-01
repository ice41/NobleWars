<?php
/**
 * EQUIPA CLÁSSICA - Noblewars
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= __('public.team.title') ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" type="image/x-icon" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="stylesheet" type="text/css" href="css/index.css" />
    <link rel="stylesheet" type="text/css" href="css/classic_pages.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body>
    <div id="index_body">
        <div id="main">
            <div id="header">
                <h1><a href="index.php" style="background:url(graphic/index/bg-noble2.jpg) no-repeat 100% 0;"><p style="position: absolute; top: -300px">Noblewars</p></a></h1>
                <div class="navigation">
                    <div class="navigation-holder">
                        <div class="navigation-wrapper">
                            <div id="navigation_span">
                                <?php foreach ($links as $link => $value) { echo '<a href="' . $link . '">' . $value . '</a> - '; } ?>
                                <span style="float: right; margin-right: 10px;">
                                    <?php include __DIR__ . '/components/language_selector_public.php'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="paladin"><img src="graphic/index/bg-ice41.png" alt="" /></span>
            </div>

            <div id="content">
                <div class="container-block-full">
                    <div class="container-top-full"></div>
                    <div class="container">
                        <div class="info-block register">
                            <h2 class="register"><?= __('public.team.heading') ?></h2>
                            <br /><br />
                            <h3 style="font-weight: bold;"><?= __('public.team.support_note') ?></h3>

                            <div style="margin-top: 50px;">
                                <h2><?= __('public.team.management_title') ?></h2>
                                <br /><br />
                                <table class="vis cl-table">
                                    <tr>
                                        <th width="300"><?= __('public.team.table.name') ?></th>
                                        <th width="250"><?= __('public.team.table.role') ?></th>
                                    </tr>
                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.leadership')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-crown" style="color:#d4af37; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.global_admin')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-star" style="color:#ffd54f; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.co_admin')) ?></td>
                                    </tr>

                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.development')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-code" style="color:#4fc3f7; margin-right:6px;"></i>Ice41</td>
                                        <td><?= htmlspecialchars(__('public.team.tech_dev')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-server" style="color:#e57373; margin-right:6px;"></i>Ice41</td>
                                        <td><?= htmlspecialchars(__('public.team.sys_admin')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-palette" style="color:#ba68c8; margin-right:6px;"></i>Ice41</td>
                                        <td><?= htmlspecialchars(__('public.team.ui_ux_designer')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-bug" style="color:#ef5350; margin-right:6px;"></i>Ice41</td>
                                        <td><?= htmlspecialchars(__('public.team.qa_tester')) ?></td>
                                    </tr>

                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.moderation')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-shield-alt" style="color:#aed581; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.senior_mod')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-gavel" style="color:#b0b0b0; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.game_mod')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-ban" style="color:#d32f2f; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.anti_cheat')) ?></td>
                                    </tr>

                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.community')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-users" style="color:#81c784; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.community_manager')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-calendar-alt" style="color:#ffb74d; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.event_organizer')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-trophy" style="color:#ffd54f; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.tournament_admin')) ?></td>
                                    </tr>

                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.media')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-video" style="color:#f06292; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.content_creator')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fab fa-twitch" style="color:#9146ff; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.streamer')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-hashtag" style="color:#29b6f6; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.social_media')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-language" style="color:#8d6e63; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.translator')) ?></td>
                                    </tr>

                                    <tr class="cl-team-cat"><td colspan="2"><?= htmlspecialchars(__('newgen.team.categories.support')) ?></td></tr>
                                    <tr>
                                        <td><i class="fas fa-life-ring" style="color:#4db6ac; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.support_helper')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-headset" style="color:#7986cb; margin-right:6px;"></i></td>
                                        <td><?= htmlspecialchars(__('public.team.customer_support')) ?></td>
                                    </tr>
                                </table>
                                <br />
                                <p style="margin-top: 20px; color: #666;"><?= __('public.team.footer_note') ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="container-bottom-full"></div>
                </div>
            </div>
            <?php include __DIR__ . '/components/footer_classic.php'; ?>
        </div>
    </div>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
