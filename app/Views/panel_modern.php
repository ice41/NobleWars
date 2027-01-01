<?php
/**
 * TEMA MODERN — Painel de controle (panel.php)
 * Inclui a tab user_info (antiga user_info.php) como tab predefinida.
 */
$links = $links ?? [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

$mp_username = (string)($user['name'] ?? '');
$mp_initial = $mp_username !== '' ? strtoupper(mb_substr($mp_username, 0, 1)) : '?';
$mp_avatar = (int)($userAvatar ?? 0);
$mp_world_count = (int)($worldCount ?? 0);
$mp_unread_tickets = (int)($unreadCount ?? 0);
$mp_ticketFilter = (string)($ticketFilter ?? 'all');
$mp_ticketQuery = (string)($ticketQuery ?? '');
$mp_ticketNew = !empty($ticketNew);
$mp_accountDays = (int)($accountDays ?? 0);

// Dados da antiga user_info.php
$mp_gold   = (int)($user['premium_p'] ?? 0);
$mp_active = ((string)($user['activated'] ?? '') === '1');
$mp_registeredAt = $registeredAt ?? ($user['created_at'] ?? $user['data_rejestracji'] ?? '-');
$mp_currentIp    = $currentIp ?? ($user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '');

// Lê a tab do URL e valida; em POST usa a tab definida pelo controlador; user_info é a predefinida
$validTabs = ['user_info', 'email', 'password', 'donate', 'tickets', 'orders', 'security', 'privacy'];
$tabFromUrl = isset($_GET['tab']) ? (string)$_GET['tab'] : '';
$controllerTab = (string)($activeTab ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($controllerTab, $validTabs, true)) {
    $mp_activeTab = $controllerTab;
} else {
    $mp_activeTab = in_array($tabFromUrl, $validTabs, true) ? $tabFromUrl : 'user_info';
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__('newgen.panel.title')) ?> - Noblewars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/modern.css">
    <link rel="stylesheet" href="css/panel_tabs.css">
</head>

<body class="modern-page modern-panel">
    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo"></a>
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
        <div class="m-card">
            <h1><i class="fas fa-user-gear"></i> <?= htmlspecialchars(__('newgen.panel.title')) ?></h1>

            <?php if (!empty($error)): ?>
                <div class="m-alert err"><?= htmlspecialchars((string)$error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="m-alert ok"><?= htmlspecialchars((string)$success) ?></div>
            <?php endif; ?>

            <div class="m-panel-layout">
                <aside class="m-tabs">
                    <a href="panel.php?tab=user_info" class="<?= $mp_activeTab === 'user_info' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.user_info')) ?></a>
                    <a href="panel.php?tab=email" class="<?= $mp_activeTab === 'email' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_email')) ?></a>
                    <a href="panel.php?tab=password" class="<?= $mp_activeTab === 'password' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_password')) ?></a>
                    <a href="panel.php?tab=donate" class="<?= $mp_activeTab === 'donate' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_donate')) ?></a>
                    <a href="panel.php?tab=tickets" class="<?= $mp_activeTab === 'tickets' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?><?php if ($mp_unread_tickets > 0): ?><span class="m-ticket-tabs-badge"><?= $mp_unread_tickets ?></span><?php endif; ?></a>
                    <a href="panel.php?tab=orders" class="<?= $mp_activeTab === 'orders' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_orders')) ?></a>
                    <a href="panel.php?tab=security" class="<?= $mp_activeTab === 'security' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_security')) ?></a>
                    <a href="panel.php?tab=privacy" class="<?= $mp_activeTab === 'privacy' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_privacy')) ?></a>
                </aside>

                <section class="m-panel-body">
                    <?php if ($mp_activeTab === 'user_info'): ?>
                        <div class="m-info-grid">
                            <aside class="m-profile">
                                <div class="m-avatar"><?php if ($mp_avatar > 0): ?><img src="graphic/player/profile/<?= $mp_avatar ?>.webp" alt="<?= htmlspecialchars($mp_username) ?>" width="84" height="84"><?php else: ?><?= htmlspecialchars($mp_initial) ?><?php endif; ?></div>
                                <h2><?= htmlspecialchars($mp_username) ?></h2>
                                <span class="m-badge <?= $mp_active ? 'active' : 'inactive' ?>"><?= htmlspecialchars(__($mp_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span>
                                <button type="button" class="m-avatar-open" data-avatar-open><?= htmlspecialchars(__('newgen.panel.avatar_change')) ?></button>
                                <div class="m-info-meta">
                                    <span class="k"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></span>
                                    <span class="v"><?= htmlspecialchars((string)$mp_registeredAt) ?></span>
                                    <span class="m-info-epoch"><?= htmlspecialchars(__($mp_accountDays === 1 ? 'newgen.user_info.member_for_one' : 'newgen.user_info.member_for_many', ['days' => $mp_accountDays])) ?></span>
                                </div>
                            </aside>

                            <div class="m-info-col">
                                <div class="m-card-inner">
                                    <h3><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></h3>
                                    <strong><?= number_format($mp_gold, 0, ',', '.') ?></strong>
                                    <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" width="16" height="16">
                                </div>

                                <section class="m-card-inner">
                                    <h3><?= htmlspecialchars(__('newgen.user_info.details_title')) ?></h3>
                                    <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.email')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span></div>
                                </section>

                                <section class="m-card-inner">
                                    <h3><?= htmlspecialchars(__('newgen.user_info.security_title')) ?></h3>
                                    <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_reg')) ?></span> <span class="v"><?= htmlspecialchars((string)($user['ip_reg'] ?? '')) ?></span></div>
                                    <div class="m-info-row"><span class="k"><?= htmlspecialchars(__('newgen.user_info.ip_current')) ?></span> <span class="v"><?= htmlspecialchars((string)$mp_currentIp) ?></span></div>
                                </section>

                            </div>
                        </div>

                    <?php elseif ($mp_activeTab === 'email'): ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.email_heading')) ?></h2>
                        <section class="m-card-inner">
                            <div class="m-info-row">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.current_email')) ?></span>
                                <span class="v"><?= htmlspecialchars((string)($user['email'] ?? '')) ?></span>
                            </div>
                            <form action="panel.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="change_email">
                                <div class="m-form-row">
                                    <div class="m-field">
                                        <label for="new_email"><?= htmlspecialchars(__('newgen.panel.new_email')) ?></label>
                                        <input id="new_email" name="new_email" type="email" class="m-input" required>
                                    </div>
                                    <div class="m-field">
                                        <label for="password"><?= htmlspecialchars(__('newgen.panel.confirm_with_password')) ?></label>
                                        <input id="password" name="password" type="password" class="m-input" required>
                                    </div>
                                </div>
                                <div class="m-form-actions">
                                    <button type="submit" class="m-btn-gold" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_email')) ?></button>
                                </div>
                            </form>
                            <?php if (!empty($error)): ?>
                                <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($success)): ?>
                                <div class="m-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                            <?php endif; ?>
                        </section>

                    <?php elseif ($mp_activeTab === 'password'): ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.password_heading')) ?></h2>
                        <section class="m-card-inner">
                            <div class="m-pw-status">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.password_last_change')) ?></span>
                                <span class="v"><?= !empty($passwordChangedAt) ? htmlspecialchars((string)$passwordChangedAt) : htmlspecialchars(__('newgen.panel.password_never_changed')) ?></span>
                            </div>
                            <form action="panel.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="change_password">
                                <div class="m-field" style="margin-bottom:16px;">
                                    <label for="current_password"><?= htmlspecialchars(__('newgen.panel.current_password')) ?></label>
                                    <div class="pw-wrap">
                                        <input id="current_password" name="current_password" type="password" class="m-input" required>
                                        <button type="button" class="pw-toggle" data-password-toggle="current_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                    </div>
                                </div>
                                <div class="m-form-row">
                                    <div class="m-field">
                                        <label for="new_password"><?= htmlspecialchars(__('newgen.panel.new_password')) ?></label>
                                        <div class="pw-wrap">
                                            <input id="new_password" name="new_password" type="password" class="m-input" placeholder="<?= htmlspecialchars(__('newgen.index.password_hint')) ?>" minlength="4" maxlength="32" autocomplete="new-password" required>
                                            <button type="button" class="pw-toggle" data-password-toggle="new_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                        </div>
                                        <div class="pw-strength" id="passwordStrength" data-weak="<?= htmlspecialchars(__('newgen.panel.password_strength_weak')) ?>" data-medium="<?= htmlspecialchars(__('newgen.panel.password_strength_medium')) ?>" data-strong="<?= htmlspecialchars(__('newgen.panel.password_strength_strong')) ?>">
                                            <div class="pw-strength-track"><div class="pw-strength-fill"></div></div>
                                            <span class="pw-strength-label" id="passwordStrengthLabel" aria-live="polite"></span>
                                        </div>
                                    </div>
                                    <div class="m-field">
                                        <label for="confirm_password"><?= htmlspecialchars(__('newgen.panel.repeat_password')) ?></label>
                                        <div class="pw-wrap">
                                            <input id="confirm_password" name="confirm_password" type="password" class="m-input" minlength="4" maxlength="32" autocomplete="new-password" required>
                                            <button type="button" class="pw-toggle" data-password-toggle="confirm_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-form-actions">
                                    <button type="submit" class="m-btn-gold" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_password')) ?></button>
                                </div>
                            </form>
                            <?php if (!empty($error)): ?>
                                <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($success)): ?>
                                <div class="m-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                            <?php endif; ?>
                        </section>

                    <?php elseif ($mp_activeTab === 'tickets'): ?>
                        <?php if ($mp_ticketNew): ?>
                            <h2><?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></h2>
                            <section class="m-card-inner">
                                <p><a class="m-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a></p>
                                <form action="panel.php?tab=tickets" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="action" value="new_ticket">
                                    <div class="m-field" style="margin-bottom:14px;">
                                        <label for="ticket_subject"><?= htmlspecialchars(__('newgen.user_info.tickets_subject')) ?></label>
                                        <input id="ticket_subject" name="subject" type="text" class="m-input" minlength="4" maxlength="150" required>
                                    </div>
                                    <div class="m-field" style="margin-bottom:14px;">
                                        <label for="ticket_message"><?= htmlspecialchars(__('newgen.user_info.tickets_message')) ?></label>
                                        <textarea id="ticket_message" name="message" class="m-input" rows="8" minlength="3" required></textarea>
                                    </div>
                                    <div class="m-form-actions">
                                        <button type="submit" class="m-btn-gold" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_submit')) ?></button>
                                    </div>
                                </form>
                                <?php if (!empty($error)): ?>
                                    <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                            </section>
                        <?php elseif (!empty($ticket)): ?>
                            <?php $mp_tStatus = in_array($ticket['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticket['status'] : 'open'; ?>
                            <h2><?= htmlspecialchars(urldecode((string)($ticket['subject'] ?? ''))) ?></h2>
                            <section class="m-card-inner">
                                <div class="m-ticket-meta">
                                    <?= htmlspecialchars((string)($ticket['date'] ?? '')) ?> · <span class="m-ticket-badge <?= htmlspecialchars($mp_tStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $mp_tStatus)) ?></span>
                                </div>
                                <?php require_once __DIR__ . '/../../public/modelo/lib/functions.php'; ?>
                                <div class="m-ticket-thread">
                                    <?php foreach (($ticketThread ?? []) as $post): ?>
                                        <?php $mp_isMine = ((int)($post['uid'] ?? 0)) === (int)$user['id']; ?>
                                        <div class="m-ticket-msg <?= $mp_isMine ? 'mine' : 'support' ?>">
                                            <div class="m-ticket-head"><?= htmlspecialchars((string)($post['username'] ?? '')) ?> · <?= htmlspecialchars((string)($post['date'] ?? '')) ?></div>
                                            <div class="m-ticket-body"><?= \App\Helpers\BBCodeHelper::process(urldecode((string)($post['message'] ?? '')), (int)($user['id'] ?? 0)) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="m-ticket-actions">
                                    <a class="m-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a>
                                    <?php if ($mp_tStatus !== 'closed'): ?>
                                        <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.user_info.tickets_close'))) ?>?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                            <input type="hidden" name="action" value="close_ticket">
                                            <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                            <button type="submit" class="m-btn" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_close')) ?></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <?php if ($mp_tStatus === 'closed'): ?>
                                    <p><?= htmlspecialchars(__('newgen.user_info.tickets_closed')) ?></p>
                                <?php else: ?>
                                    <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="reply_ticket">
                                        <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                        <div class="m-field">
                                            <label for="ticket_reply"><?= htmlspecialchars(__('newgen.user_info.tickets_reply')) ?></label>
                                            <textarea id="ticket_reply" name="message" class="m-input" rows="6" minlength="3" required></textarea>
                                        </div>
                                        <div class="m-form-actions">
                                            <button type="submit" class="m-btn-gold" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_send')) ?></button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                                <?php if (!empty($error)): ?>
                                    <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($success)): ?>
                                    <div class="m-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                                <?php endif; ?>
                            </section>
                        <?php else: ?>
                            <div class="m-tickets-head">
                                <h2><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?></h2>
                                <a class="m-btn-gold" href="panel.php?tab=tickets&amp;new=1">+ <?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></a>
                            </div>
                            <?php
                            $mpFilterBase = 'panel.php?tab=tickets' . ($mp_ticketQuery !== '' ? '&amp;q=' . urlencode($mp_ticketQuery) : '');
                            ?>
                            <div class="m-ticket-filters">
                                <?php foreach (['all', 'unread', 'open', 'closed'] as $mpFilterKey): ?>
                                    <a class="m-ticket-filter <?= $mp_ticketFilter === $mpFilterKey ? 'active' : '' ?>" href="<?= $mpFilterBase ?>&amp;f=<?= $mpFilterKey ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_filter_' . $mpFilterKey)) ?></a>
                                <?php endforeach; ?>
                            </div>
                            <form class="m-ticket-search" action="panel.php" method="get">
                                <input type="hidden" name="tab" value="tickets">
                                <input type="hidden" name="f" value="<?= htmlspecialchars($mp_ticketFilter) ?>">
                                <input type="text" name="q" class="m-input" value="<?= htmlspecialchars($mp_ticketQuery) ?>" placeholder="<?= htmlspecialchars(__('newgen.user_info.tickets_search_placeholder')) ?>">
                                <button type="submit" class="m-btn"><?= htmlspecialchars(__('newgen.user_info.tickets_search_btn')) ?></button>
                            </form>
                            <section class="m-card-inner">
                                <?php if (!empty($error)): ?>
                                    <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                                <?php if ($mp_unread_tickets > 0): ?>
                                    <p class="m-tickets-count"><?= $mp_unread_tickets ?> <?= htmlspecialchars(__($mp_unread_tickets === 1 ? 'newgen.user_info.tickets_unread_one' : 'newgen.user_info.tickets_unread_many')) ?></p>
                                <?php endif; ?>
                                <?php if (empty($tickets)): ?>
                                    <p><?= htmlspecialchars(__($mp_ticketFilter === 'all' && $mp_ticketQuery === '' ? 'newgen.user_info.tickets_empty' : 'newgen.user_info.tickets_no_results')) ?></p>
                                <?php else: ?>
                                    <?php foreach ($tickets as $ticketRow): ?>
                                        <?php
                                        $ticketStatus = in_array($ticketRow['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticketRow['status'] : 'open';
                                        $mp_isUnread = ((string)($ticketRow['new'] ?? '0') === '1');
                                        $mpMsgCount = (int)($ticketRow['reply_count'] ?? 0) + 1;
                                        ?>
                                        <a class="m-ticket-item <?= $mp_isUnread ? 'unread' : '' ?>" href="panel.php?tab=tickets&amp;id=<?= (int)$ticketRow['id'] ?>">
                                            <span class="m-ticket-item-main">
                                                <span class="m-ticket-subject"><?= htmlspecialchars(urldecode((string)($ticketRow['subject'] ?? ''))) ?></span>
                                                <span class="m-ticket-date"><?= htmlspecialchars((string)($ticketRow['date'] ?? '')) ?> · <?= $mpMsgCount ?> <?= htmlspecialchars(__('newgen.user_info.tickets_messages_' . ($mpMsgCount === 1 ? 'one' : 'many'))) ?></span>
                                            </span>
                                            <span class="m-ticket-item-side">
                                                <?php if ($mp_isUnread): ?>
                                                    <span class="m-ticket-badge unread"><?= htmlspecialchars(__('newgen.user_info.tickets_unread')) ?></span>
                                                <?php endif; ?>
                                                <span class="m-ticket-badge <?= htmlspecialchars($ticketStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $ticketStatus)) ?></span>
                                                <span class="m-ticket-arrow">→</span>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </section>
                        <?php endif; ?>

                    <?php elseif ($mp_activeTab === 'orders'): ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.orders_title')) ?></h2>
                        <div class="m-orders-stats">
                            <div class="m-orders-stat">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_total_spent')) ?></span>
                                <strong><?= htmlspecialchars(number_format((float)($ordersTotal ?? 0), 2, ',', '.')) ?> €</strong>
                            </div>
                            <div class="m-orders-stat">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_purchases_count')) ?></span>
                                <strong><?= (int)($ordersCount ?? 0) ?></strong>
                            </div>
                        </div>
                        <section class="m-card-inner">
                            <h3><?= htmlspecialchars(__('newgen.panel.orders_title')) ?></h3>
                            <?php if (empty($orders)): ?>
                                <p><?= htmlspecialchars(__('newgen.panel.orders_empty')) ?></p>
                            <?php else: ?>
                                <?php foreach ($orders as $orderRow): ?>
                                    <?php $oStatus = (string)($orderRow['status'] ?? 'CREATED'); ?>
                                    <?php $oStatusKey = strtolower($oStatus); ?>
                                    <?php if (!in_array($oStatusKey, ['created', 'completed', 'failed'], true)) { $oStatusKey = 'created'; } ?>
                                    <?php $oPoints = (int)($orderRow['points'] ?? 0); ?>
                                    <div class="m-order-item">
                                        <span class="m-order-main">
                                            <span class="m-order-title"><?= htmlspecialchars(str_replace('{points}', number_format($oPoints, 0, ',', '.'), __('newgen.panel.orders_package'))) ?></span>
                                            <span class="m-order-date"><?= htmlspecialchars((string)($orderRow['created_at'] ?? '')) ?> · <?= htmlspecialchars(number_format((float)($orderRow['amount'] ?? 0), 2, ',', '.')) ?> <?= htmlspecialchars((string)($orderRow['currency'] ?? 'EUR')) ?></span>
                                        </span>
                                        <span class="m-order-badge <?= htmlspecialchars($oStatusKey) ?>"><?= htmlspecialchars(__('newgen.panel.orders_status_' . $oStatusKey)) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </section>
                        <section class="m-card-inner">
                            <h3><?= htmlspecialchars(__('newgen.panel.orders_premium_title')) ?></h3>
                            <p class="m-orders-hint"><?= htmlspecialchars(__('newgen.panel.orders_log_balance_hint')) ?></p>
                            <?php if (empty($premiumLog)): ?>
                                <p><?= htmlspecialchars(__('newgen.panel.orders_premium_empty')) ?></p>
                            <?php else: ?>
                                <?php foreach ($premiumLog as $logRow): ?>
                                    <div class="m-order-item">
                                        <span class="m-order-main">
                                            <span class="m-order-title"><?= htmlspecialchars((string)($logRow['tekst_display'] ?? $logRow['text'] ?? '')) ?></span>
                                            <span class="m-order-date"><?= htmlspecialchars(!empty($logRow['data']) ? date('Y-m-d H:i', (int)$logRow['data']) : '') ?><?= !empty($logRow['swiat_display']) ? ' · ' . htmlspecialchars((string)$logRow['swiat_display']) : '' ?></span>
                                        </span>
                                        <span class="m-order-cost">
                                            <span class="m-order-spent"><?= isset($logRow['spent']) ? '-' . htmlspecialchars(number_format((int)$logRow['spent'], 0, ',', '.')) : '—' ?></span>
                                            <span class="m-order-balance"><?= htmlspecialchars(number_format((int)($logRow['saldo'] ?? 0), 0, ',', '.')) ?></span>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </section>
                    <?php elseif ($mp_activeTab === 'security'): ?>
                        <?php if (!empty($error)): ?>
                            <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                        <?php endif; ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.security_heading')) ?></h2>
                        <div class="m-orders-stats">
                            <div class="m-orders-stat">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.security_sessions_count')) ?></span>
                                <strong><?= (int)($activeSessionCount ?? 0) ?></strong>
                            </div>
                            <div class="m-orders-stat">
                                <span class="k"><?= htmlspecialchars(__('newgen.panel.security_known_ips_count')) ?></span>
                                <strong><?= count($securityIps ?? []) ?></strong>
                            </div>
                        </div>
                        <section class="m-card-inner">
                            <h3><?= htmlspecialchars(__('newgen.panel.security_sessions_title')) ?></h3>
                            <?php if (empty($worldSessions)): ?>
                                <p><?= htmlspecialchars(__('newgen.panel.security_sessions_empty')) ?></p>
                            <?php else: ?>
                                <?php foreach ($worldSessions as $sRow): ?>
                                    <div class="m-order-item">
                                        <span class="m-order-main">
                                            <span class="m-order-title"><?= htmlspecialchars(__('newgen.index.world_label', ['world' => (string)$sRow['world']])) ?></span>
                                            <span class="m-order-date"><?= htmlspecialchars(__('newgen.panel.security_session_sid')) ?>: ••••<?= htmlspecialchars(substr((string)$sRow['sid'], -4)) ?> · <?= htmlspecialchars(__('newgen.panel.security_session_expires')) ?>: <?= !empty($sRow['expires_at']) ? htmlspecialchars(date('Y-m-d H:i', (int)$sRow['expires_at'])) : htmlspecialchars(__('newgen.panel.security_session_no_expiry')) ?></span>
                                        </span>
                                        <?php if (!empty($sRow['is_vacation'])): ?>
                                            <span class="m-order-badge created"><?= htmlspecialchars(__('newgen.panel.security_vacation')) ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <?php if (!empty($worldSessions)): ?>
                                <form action="panel.php?tab=security" method="post" style="margin-top:14px;" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.security_logout_confirm'))) ?>');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="action" value="logout_all">
                                    <button type="submit" class="m-btn" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.security_logout_all')) ?></button>
                                </form>
                            <?php endif; ?>
                        </section>
                        <section class="m-card-inner">
                            <h3><?= htmlspecialchars(__('newgen.panel.security_ips_title')) ?></h3>
                            <?php if (empty($securityIps)): ?>
                                <p><?= htmlspecialchars(__('newgen.panel.security_ips_empty')) ?></p>
                            <?php else: ?>
                                <?php foreach ($securityIps as $ipAddr): ?>
                                    <div class="m-order-item">
                                        <span class="m-order-main">
                                            <span class="m-order-title"><?= htmlspecialchars($ipAddr) ?></span>
                                        </span>
                                        <?php if ($ipAddr === (string)($currentIp ?? '')): ?>
                                            <span class="m-order-badge completed"><?= htmlspecialchars(__('newgen.panel.security_ip_current')) ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <?php if (!empty($currentIpFailedAttempts)): ?>
                                <p class="m-order-date" style="margin-top:10px;"><?= htmlspecialchars(__('newgen.panel.security_failed_attempts')) ?>: <?= (int)$currentIpFailedAttempts ?><?= !empty($currentIpLastAttempt) ? ' · ' . htmlspecialchars(date('Y-m-d H:i', (int)$currentIpLastAttempt)) : '' ?></p>
                            <?php endif; ?>
                        </section>
                    <?php elseif ($mp_activeTab === 'privacy'): ?>
                        <?php if (!empty($error)): ?>
                            <div class="m-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                        <?php endif; ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.privacy_heading')) ?></h2>
                        <section class="m-card-inner">
                            <h3><?= htmlspecialchars(__('newgen.panel.privacy_export_title')) ?></h3>
                            <p><?= htmlspecialchars(__('newgen.panel.privacy_export_desc')) ?></p>
                            <form action="panel.php?tab=privacy" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="export_data">
                                <div class="m-field" style="margin-bottom:14px;">
                                    <label for="export_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                    <input id="export_password" name="password" type="password" class="m-input" required>
                                </div>
                                <div class="m-form-actions">
                                    <button type="submit" class="m-btn-gold" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_export_btn')) ?></button>
                                </div>
                            </form>
                        </section>
                        <section class="m-card-inner">
                            <h3 class="m-danger-title"><?= htmlspecialchars(__('newgen.panel.privacy_delete_title')) ?></h3>
                            <p><?= htmlspecialchars(__('newgen.panel.privacy_delete_desc')) ?></p>
                            <form action="panel.php?tab=privacy" method="post" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.privacy_delete_confirm_js'))) ?>');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <input type="hidden" name="action" value="delete_account">
                                <div class="m-field" style="margin-bottom:14px;">
                                    <label for="delete_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                    <input id="delete_password" name="password" type="password" class="m-input" required>
                                </div>
                                <label class="m-checkbox">
                                    <input type="checkbox" name="confirm_delete" value="1" required>
                                    <span><?= htmlspecialchars(__('newgen.panel.privacy_delete_confirm')) ?></span>
                                </label>
                                <div class="m-form-actions" style="margin-top:14px;">
                                    <button type="submit" class="m-btn-danger" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_delete_btn')) ?></button>
                                </div>
                            </form>
                        </section>
                    <?php else: ?>
                        <h2><?= htmlspecialchars(__('newgen.panel.donate_heading')) ?></h2>
                        <section class="m-card-inner">
                            <p class="m-donate-text"><?= htmlspecialchars(__('newgen.panel.donate_text')) ?></p>
                            <div class="m-form-actions">
                                <a href="<?= htmlspecialchars($shopUrl ?? 'shop.php') ?>" class="m-btn-gold"><?= htmlspecialchars(__('newgen.panel.open_shop')) ?></a>
                            </div>
                        </section>
                    <?php endif; ?>
                </section>

                <aside class="m-profile-card">
                    <button type="button" class="kicker m-title-open" data-title-open aria-haspopup="dialog" title="<?= htmlspecialchars(__('newgen.panel.title_change')) ?>">
                        <span data-title-label><?= htmlspecialchars($panelTitleLabel ?? __('newgen.panel.warlord')) ?></span>
                        <span class="m-title-pen" aria-hidden="true">&#9998;</span>
                    </button>
                    <h3><?= htmlspecialchars($mp_username) ?></h3>
                    <span class="worlds"><?= $mp_world_count ?> <?= htmlspecialchars(__('newgen.panel.worlds_' . ($mp_world_count === 1 ? 'one' : 'other'))) ?></span>
                </aside>
            </div>
        </div>
    </div>

    <script src="js/panel_password.js"></script>
    <script src="js/panel_forms.js"></script>
    <script src="js/panel_tabs.js"></script>
    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/avatar_modal.php'; ?>
    <?php include __DIR__ . '/components/title_modal.php'; ?>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>

</html>
