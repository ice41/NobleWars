<?php
/**
 * TEMA NEWGEN — Painel de controle (panel.php)
 * Inclui a tab user_info (antiga user_info.php) como tab predefinida.
 */
$nw_discord = 'https://discord.gg/CxTTt5F6Gj';
$nw_username = (string)($user['name'] ?? '');
$nw_initial = $nw_username !== '' ? strtoupper(mb_substr($nw_username, 0, 1)) : '?';
$nw_world_count = (int)($worldCount ?? 0);
$nw_unread_tickets = (int)($unreadCount ?? 0);
$nw_ticketFilter = (string)($ticketFilter ?? 'all');
$nw_ticketQuery = (string)($ticketQuery ?? '');
$nw_ticketNew = !empty($ticketNew);
$nw_accountDays = (int)($accountDays ?? 0);

// Dados da antiga user_info.php
$nw_gold   = (int)($user['premium_p'] ?? 0);
$nw_active = ((string)($user['activated'] ?? '') === '1');
$registeredAt = $registeredAt ?? ($user['created_at'] ?? $user['data_rejestracji'] ?? '-');
$currentIp    = $user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

// Lê a tab do URL e valida; em POST usa a tab definida pelo controlador; user_info é a predefinida
$validTabs = ['user_info', 'email', 'password', 'donate', 'tickets', 'orders', 'security', 'privacy'];
$tabFromUrl = isset($_GET['tab']) ? (string)$_GET['tab'] : '';
$controllerTab = (string)($activeTab ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($controllerTab, $validTabs, true)) {
    $activeTab = $controllerTab;
} else {
    $activeTab = in_array($tabFromUrl, $validTabs, true) ? $tabFromUrl : 'user_info';
}
include __DIR__ . '/components/newgen_context.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(substr((string)(function_exists('current_locale') ? current_locale() : 'pt_PT'), 0, 2)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.panel.title')) ?> | Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/newgen.css">
    <link rel="stylesheet" href="css/panel_tabs.css">
</head>

<body class="nf-page-panel">

<?php include __DIR__ . '/components/header_newgen.php'; ?>

    <header class="nf-page-head">
        <div class="nf-page-head-inner">
            <span class="kicker"><?= htmlspecialchars(__('newgen.panel.kicker')) ?></span>
            <h1><?= htmlspecialchars(__('newgen.panel.title')) ?></h1>
        </div>
    </header>

    <main class="nf-main">
        <div class="nf-panel-grid">
            <aside class="nf-tabs">
                <a href="panel.php?tab=user_info" class="<?= $activeTab === 'user_info' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.user_info')) ?></a>
                <a href="panel.php?tab=email" class="<?= $activeTab === 'email' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_email')) ?></a>
                <a href="panel.php?tab=password" class="<?= $activeTab === 'password' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_password')) ?></a>
                <a href="panel.php?tab=security" class="<?= $activeTab === 'security' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_security')) ?></a>
                <a href="panel.php?tab=tickets" class="<?= $activeTab === 'tickets' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?><?php if ($nw_unread_tickets > 0): ?><span class="nf-ticket-tabs-badge"><?= $nw_unread_tickets ?></span><?php endif; ?></a>
                <a href="panel.php?tab=donate" class="<?= $activeTab === 'donate' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_donate')) ?></a>
                <a href="panel.php?tab=orders" class="<?= $activeTab === 'orders' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_orders')) ?></a>
                <a href="panel.php?tab=privacy" class="<?= $activeTab === 'privacy' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_privacy')) ?></a>
            </aside>

            <section>

                <?php if ($activeTab === 'user_info'): ?>
                    <?php if (!empty($error)): ?>
                        <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="nf-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                    <?php endif; ?>
                    <?php $nwAvatar = (int)($userAvatar ?? 0); ?>
                    <div class="nf-info-grid">
                        <aside class="nf-info-profile">
                            <div class="nf-info-avatar">
                                <?php if ($nwAvatar > 0): ?>
                                    <img src="graphic/player/profile/<?= $nwAvatar ?>.webp" alt="<?= htmlspecialchars($nw_username) ?>" width="86" height="86">
                                <?php else: ?>
                                    <?= htmlspecialchars($nw_initial) ?>
                                <?php endif; ?>
                            </div>
                            <h2><?= htmlspecialchars($nw_username) ?></h2>
                            <span class="nf-info-badge <?= $nw_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($nw_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                            <button type="button" class="nf-avatar-open" data-avatar-open><?= htmlspecialchars(__('newgen.panel.avatar_change')) ?></button>
                            <div class="nf-info-meta">
                                <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                                <span class="v"><?= htmlspecialchars((string)($registeredAt ?? '-')) ?></span>
                                <span class="nf-info-epoch"><?= htmlspecialchars(__($nw_accountDays === 1 ? 'newgen.user_info.member_for_one' : 'newgen.user_info.member_for_many', ['days' => $nw_accountDays])) ?></span>
                            </div>
                            <!-- <div class="nf-info-actions">
                                <a class="nf-btn" href="panel.php"><?= htmlspecialchars(__('newgen.user_info.open_panel')) ?></a>
                                <a class="nf-btn gold" href="shop.php"><?= htmlspecialchars(__('newgen.user_info.open_shop')) ?></a>
                            </div> -->
                        </aside>

                        <div class="nf-info-col">
                            <div class="nf-panel nf-info-section">
                                <div >
                                    <h3><span class="v"><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></h3> 
                                    <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" fetchpriority="high" loading="eager" decoding="async" width="16" height="16"><strong> <?= number_format($nw_gold, 0, ',', '.') ?></strong> <a href="shop.php"><img src="graphic/new/premium/premium_plus.webp" alt="Premium" class="v-align-middle"></a> </span>
                                </div>
                                <!-- <div class="nf-stat">
                                    <span class="k"><?= htmlspecialchars(rtrim(__('newgen.user_info.total_players'), ':')) ?></span>
                                    <strong><?= number_format((int)($totalPlayers ?? 0), 0, ',', '.') ?></strong>
                                </div> -->
                            </div>

                            <section class="nf-panel nf-info-section">
                                <h3><?= htmlspecialchars(__('newgen.user_info.details_title')) ?></h3>
                                <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.email')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span></div>
                            </section>

                            <section class="nf-panel nf-info-section">
                                <h3><?= htmlspecialchars(__('newgen.user_info.security_title')) ?></h3>
                                <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_reg')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['ip_reg'] ?? '')) ?></span></div>
                                <div class="nf-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_current')) ?></span> <span class="v"><?= htmlspecialchars((string)($currentIp ?? '')) ?></span></div>
                            </section>

                        </div>
                    </div>

                <?php elseif ($activeTab === 'email'): ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.email_heading')) ?></h2>
                    <section class="nf-panel">
                        <div class="nf-pw-status nf-email-current">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.current_email')) ?></span>
                            <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span>
                        </div>
                        <form action="panel.php" method="post" id="email_form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="change_email">
                            <div class="nf-form-row">
                                <div class="nf-field">
                                    <label for="new_email"><?= htmlspecialchars(__('newgen.panel.new_email')) ?></label>
                                    <input id="new_email" name="new_email" type="email" class="nf-input" placeholder="<?= htmlspecialchars(__('newgen.panel.new_email_ph')) ?>" autocomplete="email" required>
                                </div>
                                <div class="nf-field">
                                    <label for="password"><?= htmlspecialchars(__('newgen.panel.confirm_with_password')) ?></label>
                                    <input id="password" name="password" type="password" class="nf-input" placeholder="<?= htmlspecialchars(__('newgen.panel.confirm_password_ph')) ?>" autocomplete="current-password" required>
                                </div>
                            </div>
                            <div class="nf-form-actions">
                                <button type="submit" class="nf-btn-primary" id="email_submit" disabled data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_email')) ?></button>
                            </div>
                        </form>
                        <?php if (!empty($error)): ?>
                            <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($success)): ?>
                            <div class="nf-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                        <?php endif; ?>
                    </section>

                <?php elseif ($activeTab === 'password'): ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.password_heading')) ?></h2>
                    <section class="nf-panel">
                        <div class="nf-pw-status">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.password_last_change')) ?></span>
                            <span class="v"><?= !empty($passwordChangedAt) ? htmlspecialchars((string)$passwordChangedAt) : htmlspecialchars(__('newgen.panel.password_never_changed')) ?></span>
                        </div>
                        <form action="panel.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="change_password">
                            <div class="nf-field" style="margin-bottom:16px;">
                                <label for="current_password"><?= htmlspecialchars(__('newgen.panel.current_password')) ?></label>
                                <div class="pw-wrap">
                                    <input id="current_password" name="current_password" type="password" class="nf-input" required>
                                    <button type="button" class="pw-toggle" data-password-toggle="current_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                </div>
                            </div>
                            <div class="nf-form-row">
                                <div class="nf-field">
                                    <label for="new_password"><?= htmlspecialchars(__('newgen.panel.new_password')) ?></label>
                                    <div class="pw-wrap">
                                        <input id="new_password" name="new_password" type="password" class="nf-input" placeholder="<?= htmlspecialchars(__('newgen.index.password_hint')) ?>" minlength="4" maxlength="32" autocomplete="new-password" required>
                                        <button type="button" class="pw-toggle" data-password-toggle="new_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                    </div>
                                    <div class="pw-strength" id="passwordStrength" data-weak="<?= htmlspecialchars(__('newgen.panel.password_strength_weak')) ?>" data-medium="<?= htmlspecialchars(__('newgen.panel.password_strength_medium')) ?>" data-strong="<?= htmlspecialchars(__('newgen.panel.password_strength_strong')) ?>">
                                        <div class="pw-strength-track"><div class="pw-strength-fill"></div></div>
                                        <span class="pw-strength-label" id="passwordStrengthLabel" aria-live="polite"></span>
                                    </div>
                                </div>
                                <div class="nf-field">
                                    <label for="confirm_password"><?= htmlspecialchars(__('newgen.panel.repeat_password')) ?></label>
                                    <div class="pw-wrap">
                                        <input id="confirm_password" name="confirm_password" type="password" class="nf-input" minlength="4" maxlength="32" autocomplete="new-password" required>
                                        <button type="button" class="pw-toggle" data-password-toggle="confirm_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                    </div>
                                </div>
                            </div>
                            <div class="nf-form-actions">
                                <button type="submit" class="nf-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_password')) ?></button>
                            </div>
                        </form>
                        <?php if (!empty($error)): ?>
                            <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($success)): ?>
                            <div class="nf-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                        <?php endif; ?>
                    </section>

                <?php elseif ($activeTab === 'tickets'): ?>
                    <?php if ($nw_ticketNew): ?>
                        <h2><?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></h2>
                        <section class="nf-panel">
                            <p><a class="nf-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a></p>
                            <form action="panel.php?tab=tickets" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="new_ticket">
                                <div class="nf-field" style="margin-bottom:14px;">
                                    <label for="ticket_subject"><?= htmlspecialchars(__('newgen.user_info.tickets_subject')) ?></label>
                                    <input id="ticket_subject" name="subject" type="text" class="nf-input" minlength="4" maxlength="150" required>
                                </div>
                                <div class="nf-field" style="margin-bottom:14px;">
                                    <label for="ticket_message"><?= htmlspecialchars(__('newgen.user_info.tickets_message')) ?></label>
                                    <textarea id="ticket_message" name="message" class="nf-input" rows="8" minlength="3" required></textarea>
                                </div>
                                <div class="nf-form-actions">
                                    <button type="submit" class="nf-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_submit')) ?></button>
                                </div>
                            </form>
                            <?php if (!empty($error)): ?>
                                <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                            <?php endif; ?>
                        </section>
                    <?php elseif (!empty($ticket)): ?>
                        <?php $tStatus = in_array($ticket['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticket['status'] : 'open'; ?>
                        <h2><?= htmlspecialchars(urldecode((string)($ticket['subject'] ?? ''))) ?></h2>
                        <section class="nf-panel">
                            <div class="nf-ticket-meta">
                                <?= htmlspecialchars((string)($ticket['date'] ?? '')) ?> · <span class="nf-ticket-badge <?= htmlspecialchars($tStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $tStatus)) ?></span>
                            </div>
                            <?php require_once __DIR__ . '/../../public/modelo/lib/functions.php'; ?>
                            <div class="nf-ticket-thread">
                                <?php foreach (($ticketThread ?? []) as $post): ?>
                                    <?php $isMine = ((int)($post['uid'] ?? 0)) === (int)$user['id']; ?>
                                    <div class="nf-ticket-msg <?= $isMine ? 'mine' : 'support' ?>">
                                        <div class="nf-ticket-head"><?= htmlspecialchars((string)($post['username'] ?? '')) ?> · <?= htmlspecialchars((string)($post['date'] ?? '')) ?></div>
                                        <div class="nf-ticket-body"><?= \App\Helpers\BBCodeHelper::process(urldecode((string)($post['message'] ?? '')), (int)($user['id'] ?? 0)) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="nf-ticket-actions">
                                <a class="nf-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a>
                                <?php if ($tStatus !== 'closed'): ?>
                                    <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.user_info.tickets_close'))) ?>?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="close_ticket">
                                        <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                        <button type="submit" class="nf-btn-outline" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_close')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <?php if ($tStatus === 'closed'): ?>
                                <p><?= htmlspecialchars(__('newgen.user_info.tickets_closed')) ?></p>
                            <?php else: ?>
                                <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="action" value="reply_ticket">
                                    <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                    <div class="nf-field">
                                        <label for="ticket_reply"><?= htmlspecialchars(__('newgen.user_info.tickets_reply')) ?></label>
                                        <textarea id="ticket_reply" name="message" class="nf-input" rows="6" minlength="3" required></textarea>
                                    </div>
                                    <div class="nf-form-actions">
                                        <button type="submit" class="nf-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_send')) ?></button>
                                    </div>
                                </form>
                            <?php endif; ?>
                            <?php if (!empty($error)): ?>
                                <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($success)): ?>
                                <div class="nf-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                            <?php endif; ?>
                        </section>
                    <?php else: ?>
                        <div class="nf-tickets-head">
                            <h2><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?></h2>
                            <a class="nf-btn gold" href="panel.php?tab=tickets&amp;new=1">+ <?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></a>
                        </div>
                        <?php
                        $nwFilterBase = 'panel.php?tab=tickets' . ($nw_ticketQuery !== '' ? '&amp;q=' . urlencode($nw_ticketQuery) : '');
                        ?>
                        <div class="nf-ticket-filters">
                            <?php foreach (['all', 'unread', 'open', 'closed'] as $nwFilterKey): ?>
                                <a class="nf-ticket-filter <?= $nw_ticketFilter === $nwFilterKey ? 'active' : '' ?>" href="<?= $nwFilterBase ?>&amp;f=<?= $nwFilterKey ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_filter_' . $nwFilterKey)) ?></a>
                            <?php endforeach; ?>
                        </div>
                        <form class="nf-ticket-search" action="panel.php" method="get">
                            <input type="hidden" name="tab" value="tickets">
                            <input type="hidden" name="f" value="<?= htmlspecialchars($nw_ticketFilter) ?>">
                            <input type="text" name="q" class="nf-input" value="<?= htmlspecialchars($nw_ticketQuery) ?>" placeholder="<?= htmlspecialchars(__('newgen.user_info.tickets_search_placeholder')) ?>">
                            <button type="submit" class="nf-btn"><?= htmlspecialchars(__('newgen.user_info.tickets_search_btn')) ?></button>
                        </form>
                        <section class="nf-panel">
                            <?php if (!empty($error)): ?>
                                <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                            <?php endif; ?>
                            <?php if ($nw_unread_tickets > 0): ?>
                                <p class="nf-tickets-count"><?= $nw_unread_tickets ?> <?= htmlspecialchars(__($nw_unread_tickets === 1 ? 'newgen.user_info.tickets_unread_one' : 'newgen.user_info.tickets_unread_many')) ?></p>
                            <?php endif; ?>
                            <?php if (empty($tickets)): ?>
                                <p><?= htmlspecialchars(__($nw_ticketFilter === 'all' && $nw_ticketQuery === '' ? 'newgen.user_info.tickets_empty' : 'newgen.user_info.tickets_no_results')) ?></p>
                            <?php else: ?>
                                <?php foreach ($tickets as $ticketRow): ?>
                                    <?php
                                    $ticketStatus = in_array($ticketRow['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticketRow['status'] : 'open';
                                    $isUnread = ((string)($ticketRow['new'] ?? '0') === '1');
                                    $nwMsgCount = (int)($ticketRow['reply_count'] ?? 0) + 1;
                                    ?>
                                    <a class="nf-ticket-item <?= $isUnread ? 'unread' : '' ?>" href="panel.php?tab=tickets&amp;id=<?= (int)$ticketRow['id'] ?>">
                                        <span class="nf-ticket-item-main">
                                            <span class="nf-ticket-subject"><?= htmlspecialchars(urldecode((string)($ticketRow['subject'] ?? ''))) ?></span>
                                            <span class="nf-ticket-date"><?= htmlspecialchars((string)($ticketRow['date'] ?? '')) ?> · <?= $nwMsgCount ?> <?= htmlspecialchars(__('newgen.user_info.tickets_messages_' . ($nwMsgCount === 1 ? 'one' : 'many'))) ?></span>
                                        </span>
                                        <span class="nf-ticket-item-side">
                                            <?php if ($isUnread): ?>
                                                <span class="nf-ticket-badge unread"><?= htmlspecialchars(__('newgen.user_info.tickets_unread')) ?></span>
                                            <?php endif; ?>
                                            <span class="nf-ticket-badge <?= htmlspecialchars($ticketStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $ticketStatus)) ?></span>
                                            <span class="nf-ticket-arrow">→</span>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </section>
                    <?php endif; ?>

                <?php elseif ($activeTab === 'orders'): ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.orders_title')) ?></h2>
                    <?php if (empty($orders)): ?>
                        <section class="nf-panel nf-empty-state">
                            <p><?= htmlspecialchars(__('newgen.panel.orders_empty_cta')) ?></p>
                            <a class="nf-btn-primary" href="shop.php"><?= htmlspecialchars(__('newgen.panel.orders_empty_cta_btn')) ?></a>
                        </section>
                    <?php else: ?>
                    <div class="nf-orders-stats">
                        <div class="nf-orders-stat">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_total_spent')) ?></span>
                            <strong><?= htmlspecialchars(number_format((float)($ordersTotal ?? 0), 2, ',', '.')) ?> €</strong>
                        </div>
                        <div class="nf-orders-stat">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_purchases_count')) ?></span>
                            <strong><?= (int)($ordersCount ?? 0) ?></strong>
                        </div>
                    </div>
                    <section class="nf-panel">
                        <h3><?= htmlspecialchars(__('newgen.panel.orders_title')) ?></h3>
                        <?php if (empty($orders)): ?>
                            <p><?= htmlspecialchars(__('newgen.panel.orders_empty')) ?></p>
                        <?php else: ?>
                            <?php foreach ($orders as $orderRow): ?>
                                <?php $oStatus = (string)($orderRow['status'] ?? 'CREATED'); ?>
                                <?php $oStatusKey = strtolower($oStatus); ?>
                                <?php if (!in_array($oStatusKey, ['created', 'completed', 'failed'], true)) { $oStatusKey = 'created'; } ?>
                                <?php $oPoints = (int)($orderRow['points'] ?? 0); ?>
                                <div class="nf-order-item">
                                    <span class="nf-order-main">
                                        <span class="nf-order-title"><?= htmlspecialchars(str_replace('{points}', number_format($oPoints, 0, ',', '.'), __('newgen.panel.orders_package'))) ?></span>
                                        <span class="nf-order-date"><?= htmlspecialchars((string)($orderRow['created_at'] ?? '')) ?> · <?= htmlspecialchars(number_format((float)($orderRow['amount'] ?? 0), 2, ',', '.')) ?> <?= htmlspecialchars((string)($orderRow['currency'] ?? 'EUR')) ?></span>
                                    </span>
                                    <span class="nf-order-badge <?= htmlspecialchars($oStatusKey) ?>"><?= htmlspecialchars(__('newgen.panel.orders_status_' . $oStatusKey)) ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </section>
                    <?php endif; ?>
                    <section class="nf-panel">
                        <h3><?= htmlspecialchars(__('newgen.panel.orders_premium_title')) ?></h3>
                        <p class="nf-orders-hint"><?= htmlspecialchars(__('newgen.panel.orders_log_balance_hint')) ?></p>
                        <?php if (empty($premiumLog)): ?>
                            <p><?= htmlspecialchars(__('newgen.panel.orders_premium_empty')) ?></p>
                        <?php else: ?>
                            <?php foreach ($premiumLog as $logRow): ?>
                                <div class="nf-order-item">
                                    <span class="nf-order-main">
                                        <span class="nf-order-title"><?= htmlspecialchars((string)($logRow['tekst_display'] ?? $logRow['text'] ?? '')) ?></span>
                                        <span class="nf-order-date"><?= htmlspecialchars(!empty($logRow['data']) ? date('Y-m-d H:i', (int)$logRow['data']) : '') ?><?= !empty($logRow['swiat_display']) ? ' · ' . htmlspecialchars((string)$logRow['swiat_display']) : '' ?></span>
                                    </span>
                                    <span class="nf-order-cost">
                                        <span class="nf-order-spent"><?= isset($logRow['spent']) ? '-' . htmlspecialchars(number_format((int)$logRow['spent'], 0, ',', '.')) : '—' ?></span>
                                        <span class="nf-order-balance"><?= htmlspecialchars(number_format((int)($logRow['saldo'] ?? 0), 0, ',', '.')) ?></span>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </section>
                <?php elseif ($activeTab === 'security'): ?>
                    <?php if (!empty($error)): ?>
                        <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="nf-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                    <?php endif; ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.security_heading')) ?></h2>
                    <div class="nf-orders-stats">
                        <div class="nf-orders-stat">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.security_sessions_count')) ?></span>
                            <strong><?= (int)($activeSessionCount ?? 0) ?></strong>
                        </div>
                        <div class="nf-orders-stat">
                            <span class="k"><?= htmlspecialchars(__('newgen.panel.security_known_ips_count')) ?></span>
                            <strong><?= count($securityIps ?? []) ?></strong>
                        </div>
                    </div>
                    <section class="nf-panel">
                        <h3><?= htmlspecialchars(__('newgen.panel.security_sessions_title')) ?></h3>
                        <?php if (empty($worldSessions)): ?>
                            <p><?= htmlspecialchars(__('newgen.panel.security_sessions_empty')) ?></p>
                        <?php else: ?>
                            <?php foreach ($worldSessions as $sRow): ?>
                                <div class="nf-order-item">
                                    <span class="nf-order-main">
                                        <span class="nf-order-title"><?= htmlspecialchars(__('newgen.index.world_label', ['world' => (string)$sRow['world']])) ?></span>
                                        <span class="nf-order-date"><?= htmlspecialchars(__('newgen.panel.security_session_sid')) ?>: ••••<?= htmlspecialchars(substr((string)$sRow['sid'], -4)) ?> · <?= htmlspecialchars(__('newgen.panel.security_session_expires')) ?>: <?= !empty($sRow['expires_at']) ? htmlspecialchars(date('Y-m-d H:i', (int)$sRow['expires_at'])) : htmlspecialchars(__('newgen.panel.security_session_no_expiry')) ?></span>
                                    </span>
                                    <?php if (!empty($sRow['is_vacation'])): ?>
                                        <span class="nf-order-badge created"><?= htmlspecialchars(__('newgen.panel.security_vacation')) ?></span>
                                    <?php endif; ?>
                                    <form action="panel.php?tab=security" method="post" class="nf-order-action" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.security_session_close_confirm'))) ?>');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="logout_session">
                                        <input type="hidden" name="world" value="<?= htmlspecialchars((string)$sRow['world']) ?>">
                                        <input type="hidden" name="sid" value="<?= htmlspecialchars((string)$sRow['sid']) ?>">
                                        <button type="submit" class="nf-btn-mini danger" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.security_session_close')) ?></button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (!empty($worldSessions)): ?>
                            <form action="panel.php?tab=security" method="post" style="margin-top:14px;" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.security_logout_confirm'))) ?>');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="logout_all">
                                <button type="submit" class="nf-btn-outline" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.security_logout_all')) ?></button>
                            </form>
                        <?php endif; ?>
                    </section>
                    <section class="nf-panel">
                        <h3><?= htmlspecialchars(__('newgen.panel.security_ips_title')) ?></h3>
                        <?php if (empty($securityIps)): ?>
                            <p><?= htmlspecialchars(__('newgen.panel.security_ips_empty')) ?></p>
                        <?php else: ?>
                            <?php foreach ($securityIps as $ipAddr): ?>
                                <?php $ipSeen = (int)($securityIpLastSeen[$ipAddr] ?? 0); ?>
                                <div class="nf-order-item">
                                    <span class="nf-order-main">
                                        <span class="nf-order-title"><?= htmlspecialchars($ipAddr) ?></span>
                                        <span class="nf-order-date"><?= htmlspecialchars(__('newgen.panel.security_ip_last_seen')) ?>: <?= $ipSeen > 0 ? htmlspecialchars(date('Y-m-d H:i', $ipSeen)) : '—' ?></span>
                                    </span>
                                    <?php if ($ipAddr === (string)($currentIp ?? '')): ?>
                                        <span class="nf-order-badge completed"><?= htmlspecialchars(__('newgen.panel.security_ip_current')) ?></span>
                                    <?php else: ?>
                                        <form action="panel.php?tab=security" method="post" class="nf-order-action" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.security_ip_remove_confirm'))) ?>');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                            <input type="hidden" name="action" value="remove_ip">
                                            <input type="hidden" name="ip" value="<?= htmlspecialchars($ipAddr) ?>">
                                            <button type="submit" class="nf-btn-mini danger" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.security_ip_remove')) ?></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (!empty($currentIpFailedAttempts)): ?>
                            <p class="nf-order-date" style="margin-top:10px;"><?= htmlspecialchars(__('newgen.panel.security_failed_attempts')) ?>: <?= (int)$currentIpFailedAttempts ?><?= !empty($currentIpLastAttempt) ? ' · ' . htmlspecialchars(date('Y-m-d H:i', (int)$currentIpLastAttempt)) : '' ?></p>
                        <?php endif; ?>
                    </section>
                <?php elseif ($activeTab === 'privacy'): ?>
                    <?php if (!empty($error)): ?>
                        <div class="nf-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                    <?php endif; ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.privacy_heading')) ?></h2>
                    <section class="nf-panel">
                        <h3><?= htmlspecialchars(__('newgen.panel.privacy_export_title')) ?></h3>
                        <p><?= htmlspecialchars(__('newgen.panel.privacy_export_desc')) ?></p>
                        <form action="panel.php?tab=privacy" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="export_data">
                            <div class="nf-field" style="margin-bottom:14px;">
                                <label for="export_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                <input id="export_password" name="password" type="password" class="nf-input" required>
                            </div>
                            <div class="nf-form-actions">
                                <button type="submit" class="nf-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_export_btn')) ?></button>
                            </div>
                            <p class="nf-form-note"><?= htmlspecialchars(__('newgen.panel.privacy_export_note')) ?></p>
                        </form>
                    </section>
                    <section class="nf-panel">
                        <h3 class="nf-danger-title"><?= htmlspecialchars(__('newgen.panel.privacy_delete_title')) ?></h3>
                        <p><?= htmlspecialchars(__('newgen.panel.privacy_delete_desc')) ?></p>
                        <p class="nf-danger-warn"><?= htmlspecialchars(__('newgen.panel.privacy_delete_warn')) ?></p>
                        <form action="panel.php?tab=privacy" method="post" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.privacy_delete_confirm_js'))) ?>');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="action" value="delete_account">
                            <div class="nf-field" style="margin-bottom:14px;">
                                <label for="delete_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                <input id="delete_password" name="password" type="password" class="nf-input" required>
                            </div>
                            <div class="nf-field" style="margin-bottom:14px;">
                                <label for="delete_confirm_word"><?= htmlspecialchars(__('newgen.panel.privacy_delete_word_label')) ?></label>
                                <input id="delete_confirm_word" name="confirm_word" type="text" class="nf-input" placeholder="ELIMINAR" autocomplete="off" required>
                            </div>
                            <label class="nf-checkbox">
                                <input type="checkbox" name="confirm_delete" value="1" required>
                                <span><?= htmlspecialchars(__('newgen.panel.privacy_delete_confirm')) ?></span>
                            </label>
                            <div class="nf-form-actions" style="margin-top:14px;">
                                <button type="submit" class="nf-btn-danger" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_delete_btn')) ?></button>
                            </div>
                        </form>
                    </section>
                <?php else: ?>
                    <h2><?= htmlspecialchars(__('newgen.panel.donate_heading')) ?></h2>
                    <section class="nf-panel">
                        <p class="nf-donate-text"><?= htmlspecialchars(__('newgen.panel.donate_text')) ?></p>
                        <div class="nf-form-actions">
                            <a href="<?= htmlspecialchars($shopUrl ?? 'index.php') ?>" class="nf-btn-primary gold"><?= htmlspecialchars(__('newgen.panel.open_shop')) ?></a>
                        </div>
                    </section>
                <?php endif; ?>
            </section>

            <aside class="nf-profile-card">
                <button type="button" class="kicker nf-title-open" data-title-open aria-haspopup="dialog" title="<?= htmlspecialchars(__('newgen.panel.title_change')) ?>">
                    <span data-title-label><?= htmlspecialchars($panelTitleLabel) ?></span>
                    <span class="nf-title-pen" aria-hidden="true">&#9998;</span>
                </button>
                <h3><?= htmlspecialchars($nw_username) ?></h3>
                <?php if (!empty($worldSummaries)): ?>
                    <div class="worlds">
                        <?php foreach ($worldSummaries as $nwWorldRow): ?>
                            <span class="worlds-item"><?= htmlspecialchars(__('newgen.panel.world_points', ['world' => (string)$nwWorldRow['world'], 'points' => number_format((int)$nwWorldRow['points'], 0, ',', '.')])) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <span class="worlds"><?= $nw_world_count ?> <?= htmlspecialchars(__('newgen.panel.worlds_' . ($nw_world_count === 1 ? 'one' : 'other'))) ?></span>
                <?php endif; ?>
            </aside>
        </div>
    </main>

    <script src="js/panel_password.js"></script>
    <script src="js/panel_forms.js"></script>
    <script src="js/panel_tabs.js"></script>
    <?php include __DIR__ . '/components/footer_newgen.php'; ?>

    <?php include __DIR__ . '/components/avatar_modal.php'; ?>
    <?php include __DIR__ . '/components/title_modal.php'; ?>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>