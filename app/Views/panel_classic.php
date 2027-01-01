<?php
/**
 * TEMA CLÁSSICO — Painel de controle (panel.php)
 */
$cl_username = (string)($user['name'] ?? '');
$cl_initial = $cl_username !== '' ? strtoupper(mb_substr($cl_username, 0, 1)) : '?';
$cl_avatar = (int)($userAvatar ?? 0);
$cl_world_count = (int)($worldCount ?? 0);
$cl_unread_tickets = (int)($unreadCount ?? 0);
$cl_ticketFilter = (string)($ticketFilter ?? 'all');
$cl_ticketQuery = (string)($ticketQuery ?? '');
$cl_ticketNew = !empty($ticketNew);
$cl_accountDays = (int)($accountDays ?? 0);

$cl_gold = (int)($user['premium_p'] ?? 0);
$cl_active = ((string)($user['activated'] ?? '') === '1');
$cl_registeredAt = $registeredAt ?? ($user['created_at'] ?? $user['data_rejestracji'] ?? '-');
$cl_currentIp = $user['ip'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

$validTabs = ['user_info', 'email', 'password', 'donate', 'tickets', 'orders', 'security', 'privacy'];
$tabFromUrl = isset($_GET['tab']) ? (string)$_GET['tab'] : '';
$controllerTab = (string)($activeTab ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($controllerTab, $validTabs, true)) {
    $activeTab = $controllerTab;
} else {
    $activeTab = in_array($tabFromUrl, $validTabs, true) ? $tabFromUrl : 'user_info';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars(__('newgen.panel.title')) ?> - Noblewars</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="stylesheet" type="text/css" href="css/index.css" />
    <link rel="stylesheet" type="text/css" href="css/classic_pages.css" />
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="css/panel_tabs.css">
</head>
<body>
    <div id="index_body">
        <div id="main">
            <?php include __DIR__ . '/components/header_classic.php'; ?>

            <div id="content">
                <div class="container-block-full">
                    <div class="container-top-full"></div>
                    <div class="container">
                        <div class="cl-wrap">
                            <h2 class="cl-page-title"><?= htmlspecialchars(__('newgen.panel.title')) ?></h2>
                            <p class="cl-profile-line">
                                <strong><?= htmlspecialchars($cl_username) ?></strong>
                                <button type="button" class="cl-title-open" data-title-open aria-haspopup="dialog" title="<?= htmlspecialchars(__('newgen.panel.title_change')) ?>">
                                    <span data-title-label><?= htmlspecialchars($panelTitleLabel ?? __('newgen.panel.warlord')) ?></span>
                                    <span aria-hidden="true">&#9998;</span>
                                </button>
                                · <?= $cl_world_count ?> <?= htmlspecialchars(__('newgen.panel.worlds_' . ($cl_world_count === 1 ? 'one' : 'other'))) ?>
                                · <?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?>
                                <strong><?= number_format($cl_gold, 0, ',', '.') ?></strong>
                            </p>

                            <div class="cl-tabs">
                                <a href="panel.php?tab=user_info" class="<?= $activeTab === 'user_info' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.user_info')) ?></a>
                                <a href="panel.php?tab=email" class="<?= $activeTab === 'email' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_email')) ?></a>
                                <a href="panel.php?tab=password" class="<?= $activeTab === 'password' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_password')) ?></a>
                                <a href="panel.php?tab=security" class="<?= $activeTab === 'security' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_security')) ?></a>
                                <a href="panel.php?tab=tickets" class="<?= $activeTab === 'tickets' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?><?php if ($cl_unread_tickets > 0): ?><span class="cl-tab-badge"><?= $cl_unread_tickets ?></span><?php endif; ?></a>
                                <a href="panel.php?tab=donate" class="<?= $activeTab === 'donate' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_donate')) ?></a>
                                <a href="panel.php?tab=orders" class="<?= $activeTab === 'orders' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_orders')) ?></a>
                                <a href="panel.php?tab=privacy" class="<?= $activeTab === 'privacy' ? 'active' : '' ?>"><?= htmlspecialchars(__('newgen.panel.tab_privacy')) ?></a>
                            </div>

                            <?php if ($activeTab === 'user_info'): ?>
                                <?php if (!empty($error)): ?>
                                    <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($success)): ?>
                                    <div class="cl-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                                <?php endif; ?>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.avatar_title')) ?></h3>
                                    <div class="cl-avatar-row">
                                        <div class="cl-avatar"><?php if ($cl_avatar > 0): ?><img src="graphic/player/profile/<?= $cl_avatar ?>.webp" alt="<?= htmlspecialchars($cl_username) ?>" width="86" height="86"><?php else: ?><?= htmlspecialchars($cl_initial) ?><?php endif; ?></div>
                                <button type="button" class="cl-avatar-open" data-avatar-open><?= htmlspecialchars(__('newgen.panel.avatar_change')) ?></button>
                                    </div>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.user_info.details_title')) ?></h3>
                                    <table class="vis cl-table">
                                        <tr>
                                            <td width="200"><?= htmlspecialchars(__('newgen.user_info.registered_at')) ?></td>
                                            <td><?= htmlspecialchars((string)($cl_registeredAt ?? '-')) ?> <span class="cl-muted">(<?= htmlspecialchars(__($cl_accountDays === 1 ? 'newgen.user_info.member_for_one' : 'newgen.user_info.member_for_many', ['days' => $cl_accountDays])) ?>)</span></td>
                                        </tr>
                                        <tr>
                                            <td><?= htmlspecialchars(rtrim(__('newgen.user_info.gold_bags'), ':')) ?></td>
                                            <td><strong><?= number_format($cl_gold, 0, ',', '.') ?></strong> <img src="graphic/new/premium/coinbag_15x15.png" alt="Noblewars" width="16" height="16" style="vertical-align: -3px;"></td>
                                        </tr>
                                        <tr>
                                            <td><?= htmlspecialchars(__('newgen.user_info.activation')) ?></td>
                                            <td><span class="cl-badge <?= $cl_active ? 'completed' : 'failed' ?>"><?= htmlspecialchars(__($cl_active ? 'newgen.user_info.account_active' : 'newgen.user_info.account_inactive')) ?></span></td>
                                        </tr>
                                        <tr>
                                            <td><?= htmlspecialchars(__('newgen.user_info.email')) ?></td>
                                            <td><?= htmlspecialchars((string)($user['email'] ?? '')) ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.user_info.security_title')) ?></h3>
                                    <table class="vis cl-table">
                                        <tr>
                                            <td width="200"><?= htmlspecialchars(__('newgen.user_info.ip_reg')) ?></td>
                                            <td><?= htmlspecialchars((string)($user['ip_reg'] ?? '')) ?></td>
                                        </tr>
                                        <tr>
                                            <td><?= htmlspecialchars(__('newgen.user_info.ip_current')) ?></td>
                                            <td><?= htmlspecialchars((string)($cl_currentIp ?? '')) ?></td>
                                        </tr>
                                    </table>
                                </div>

                            <?php elseif ($activeTab === 'email'): ?>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.email_heading')) ?></h3>
                                    <p><?= htmlspecialchars(__('newgen.panel.current_email')) ?>: <strong><?= htmlspecialchars((string)($user['email'] ?? '')) ?></strong></p>
                                    <?php if (!empty($error)): ?>
                                        <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($success)): ?>
                                        <div class="cl-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                                    <?php endif; ?>
                                    <form action="panel.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="change_email">
                                        <div class="cl-row">
                                            <div class="cl-field">
                                                <label for="new_email"><?= htmlspecialchars(__('newgen.panel.new_email')) ?></label>
                                                <input id="new_email" name="new_email" type="email" class="cl-input" required>
                                            </div>
                                            <div class="cl-field">
                                                <label for="password"><?= htmlspecialchars(__('newgen.panel.confirm_with_password')) ?></label>
                                                <input id="password" name="password" type="password" class="cl-input" required>
                                            </div>
                                        </div>
                                        <div class="cl-actions">
                                            <button type="submit" class="cl-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_email')) ?></button>
                                        </div>
                                    </form>
                                </div>

                            <?php elseif ($activeTab === 'password'): ?>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.password_heading')) ?></h3>
                                    <p class="cl-muted"><?= htmlspecialchars(__('newgen.panel.password_last_change')) ?> <strong><?= !empty($passwordChangedAt) ? htmlspecialchars((string)$passwordChangedAt) : htmlspecialchars(__('newgen.panel.password_never_changed')) ?></strong></p>
                                    <?php if (!empty($error)): ?>
                                        <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($success)): ?>
                                        <div class="cl-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                                    <?php endif; ?>
                                    <form action="panel.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="change_password">
                                        <div class="cl-field">
                                            <label for="current_password"><?= htmlspecialchars(__('newgen.panel.current_password')) ?></label>
                                            <div class="cl-pw-wrap">
                                                <input id="current_password" name="current_password" type="password" class="cl-input" required>
                                                <button type="button" class="cl-pw-toggle" data-password-toggle="current_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                            </div>
                                        </div>
                                        <div class="cl-row">
                                            <div class="cl-field">
                                                <label for="new_password"><?= htmlspecialchars(__('newgen.panel.new_password')) ?></label>
                                                <div class="cl-pw-wrap">
                                                    <input id="new_password" name="new_password" type="password" class="cl-input" placeholder="<?= htmlspecialchars(__('newgen.index.password_hint')) ?>" minlength="4" maxlength="32" autocomplete="new-password" required>
                                                    <button type="button" class="cl-pw-toggle" data-password-toggle="new_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                                </div>
                                                <div class="cl-pw-strength pw-strength" id="passwordStrength" data-weak="<?= htmlspecialchars(__('newgen.panel.password_strength_weak')) ?>" data-medium="<?= htmlspecialchars(__('newgen.panel.password_strength_medium')) ?>" data-strong="<?= htmlspecialchars(__('newgen.panel.password_strength_strong')) ?>">
                                                    <div class="pw-strength-track"><div class="pw-strength-fill"></div></div>
                                                    <span class="pw-strength-label" id="passwordStrengthLabel" aria-live="polite"></span>
                                                </div>
                                            </div>
                                            <div class="cl-field">
                                                <label for="confirm_password"><?= htmlspecialchars(__('newgen.panel.repeat_password')) ?></label>
                                                <div class="cl-pw-wrap">
                                                    <input id="confirm_password" name="confirm_password" type="password" class="cl-input" minlength="4" maxlength="32" autocomplete="new-password" required>
                                                    <button type="button" class="cl-pw-toggle" data-password-toggle="confirm_password" data-show="<?= htmlspecialchars(__('newgen.panel.show_password')) ?>" data-hide="<?= htmlspecialchars(__('newgen.panel.hide_password')) ?>" aria-pressed="false"><?= htmlspecialchars(__('newgen.panel.show_password')) ?></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cl-actions">
                                            <button type="submit" class="cl-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.btn_password')) ?></button>
                                        </div>
                                    </form>
                                </div>

                            <?php elseif ($activeTab === 'tickets'): ?>
                                <?php if ($cl_ticketNew): ?>
                                    <div class="cl-card">
                                        <h3><?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></h3>
                                        <p><a class="cl-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a></p>
                                        <?php if (!empty($error)): ?>
                                            <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                        <?php endif; ?>
                                        <form action="panel.php?tab=tickets" method="post">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                            <input type="hidden" name="action" value="new_ticket">
                                            <div class="cl-field">
                                                <label for="ticket_subject"><?= htmlspecialchars(__('newgen.user_info.tickets_subject')) ?></label>
                                                <input id="ticket_subject" name="subject" type="text" class="cl-input" minlength="4" maxlength="150" required>
                                            </div>
                                            <div class="cl-field">
                                                <label for="ticket_message"><?= htmlspecialchars(__('newgen.user_info.tickets_message')) ?></label>
                                                <textarea id="ticket_message" name="message" class="cl-textarea" rows="8" minlength="3" required></textarea>
                                            </div>
                                            <div class="cl-actions">
                                                <button type="submit" class="cl-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_submit')) ?></button>
                                            </div>
                                        </form>
                                    </div>
                                <?php elseif (!empty($ticket)): ?>
                                    <?php $cl_tStatus = in_array($ticket['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticket['status'] : 'open'; ?>
                                    <div class="cl-card">
                                        <h3><?= htmlspecialchars(urldecode((string)($ticket['subject'] ?? ''))) ?></h3>
                                        <p class="cl-ticket-meta">
                                            <?= htmlspecialchars((string)($ticket['date'] ?? '')) ?> · <span class="cl-badge <?= htmlspecialchars($cl_tStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $cl_tStatus)) ?></span>
                                        </p>
                                        <?php if (!empty($error)): ?>
                                            <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($success)): ?>
                                            <div class="cl-alert ok" role="status"><?= htmlspecialchars((string)$success) ?></div>
                                        <?php endif; ?>
                                        <?php require_once __DIR__ . '/../../public/modelo/lib/functions.php'; ?>
                                        <div class="cl-ticket-thread">
                                            <?php foreach (($ticketThread ?? []) as $post): ?>
                                                <?php $cl_isMine = ((int)($post['uid'] ?? 0)) === (int)$user['id']; ?>
                                                <div class="cl-ticket-msg <?= $cl_isMine ? 'mine' : 'support' ?>">
                                                    <div class="cl-ticket-head"><?= htmlspecialchars((string)($post['username'] ?? '')) ?> · <?= htmlspecialchars((string)($post['date'] ?? '')) ?></div>
                                                    <div class="cl-ticket-body"><?= \App\Helpers\BBCodeHelper::process(urldecode((string)($post['message'] ?? '')), (int)($user['id'] ?? 0)) ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="cl-actions">
                                            <a class="cl-btn" href="panel.php?tab=tickets">← <?= htmlspecialchars(__('newgen.user_info.tickets_back')) ?></a>
                                            <?php if ($cl_tStatus !== 'closed'): ?>
                                                <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post" style="display:inline;" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.user_info.tickets_close'))) ?>?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                                    <input type="hidden" name="action" value="close_ticket">
                                                    <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                                    <button type="submit" class="cl-btn-outline" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_close')) ?></button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($cl_tStatus === 'closed'): ?>
                                            <p class="cl-muted"><?= htmlspecialchars(__('newgen.user_info.tickets_closed')) ?></p>
                                        <?php else: ?>
                                            <form action="panel.php?tab=tickets&amp;id=<?= (int)$ticket['id'] ?>" method="post" style="margin-top:12px;">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                                <input type="hidden" name="action" value="reply_ticket">
                                                <input type="hidden" name="ticket_id" value="<?= (int)$ticket['id'] ?>">
                                                <div class="cl-field">
                                                    <label for="ticket_reply"><?= htmlspecialchars(__('newgen.user_info.tickets_reply')) ?></label>
                                                    <textarea id="ticket_reply" name="message" class="cl-textarea" rows="6" minlength="3" required></textarea>
                                                </div>
                                                <div class="cl-actions">
                                                    <button type="submit" class="cl-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_send')) ?></button>
                                                </div>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="cl-card">
                                        <div class="cl-actions" style="justify-content: space-between; margin-top: 0; margin-bottom: 10px;">
                                            <h3 style="margin: 0;"><?= htmlspecialchars(__('newgen.user_info.tickets_title')) ?></h3>
                                            <a class="cl-btn-gold" href="panel.php?tab=tickets&amp;new=1">+ <?= htmlspecialchars(__('newgen.user_info.tickets_new')) ?></a>
                                        </div>
                                        <?php if (!empty($error)): ?>
                                            <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                        <?php endif; ?>
                                        <?php
                                        $clFilterBase = 'panel.php?tab=tickets' . ($cl_ticketQuery !== '' ? '&amp;q=' . urlencode($cl_ticketQuery) : '');
                                        ?>
                                        <div class="cl-ticket-filters">
                                            <?php foreach (['all', 'unread', 'open', 'closed'] as $clFilterKey): ?>
                                                <a class="<?= $cl_ticketFilter === $clFilterKey ? 'active' : '' ?>" href="<?= $clFilterBase ?>&amp;f=<?= $clFilterKey ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_filter_' . $clFilterKey)) ?></a>
                                            <?php endforeach; ?>
                                        </div>
                                        <form class="cl-search" action="panel.php" method="get">
                                            <input type="hidden" name="tab" value="tickets">
                                            <input type="hidden" name="f" value="<?= htmlspecialchars($cl_ticketFilter) ?>">
                                            <input type="text" name="q" class="cl-input" value="<?= htmlspecialchars($cl_ticketQuery) ?>" placeholder="<?= htmlspecialchars(__('newgen.user_info.tickets_search_placeholder')) ?>">
                                            <button type="submit" class="cl-btn"><?= htmlspecialchars(__('newgen.user_info.tickets_search_btn')) ?></button>
                                        </form>
                                        <?php if ($cl_unread_tickets > 0): ?>
                                            <p class="cl-muted"><?= $cl_unread_tickets ?> <?= htmlspecialchars(__($cl_unread_tickets === 1 ? 'newgen.user_info.tickets_unread_one' : 'newgen.user_info.tickets_unread_many')) ?></p>
                                        <?php endif; ?>
                                        <?php if (empty($tickets)): ?>
                                            <p class="cl-empty"><?= htmlspecialchars(__($cl_ticketFilter === 'all' && $cl_ticketQuery === '' ? 'newgen.user_info.tickets_empty' : 'newgen.user_info.tickets_no_results')) ?></p>
                                        <?php else: ?>
                                            <?php foreach ($tickets as $ticketRow): ?>
                                                <?php
                                                $cl_ticketStatus = in_array($ticketRow['status'] ?? '', ['open', 'answered', 'closed'], true) ? $ticketRow['status'] : 'open';
                                                $cl_isUnread = ((string)($ticketRow['new'] ?? '0') === '1');
                                                $cl_msgCount = (int)($ticketRow['reply_count'] ?? 0) + 1;
                                                ?>
                                                <a class="cl-item-link <?= $cl_isUnread ? 'unread' : '' ?>" href="panel.php?tab=tickets&amp;id=<?= (int)$ticketRow['id'] ?>">
                                                    <span class="cl-item-main">
                                                        <span class="cl-item-title"><?= htmlspecialchars(urldecode((string)($ticketRow['subject'] ?? ''))) ?></span>
                                                        <span class="cl-item-sub"><?= htmlspecialchars((string)($ticketRow['date'] ?? '')) ?> · <?= $cl_msgCount ?> <?= htmlspecialchars(__('newgen.user_info.tickets_messages_' . ($cl_msgCount === 1 ? 'one' : 'many'))) ?></span>
                                                    </span>
                                                    <span class="cl-item-side">
                                                        <?php if ($cl_isUnread): ?>
                                                            <span class="cl-badge unread"><?= htmlspecialchars(__('newgen.user_info.tickets_unread')) ?></span>
                                                        <?php endif; ?>
                                                        <span class="cl-badge <?= htmlspecialchars($cl_ticketStatus) ?>"><?= htmlspecialchars(__('newgen.user_info.tickets_status_' . $cl_ticketStatus)) ?></span>
                                                    </span>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                            <?php elseif ($activeTab === 'orders'): ?>
                                <div class="cl-stats-row">
                                    <div class="cl-stat">
                                        <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_total_spent')) ?></span>
                                        <strong><?= htmlspecialchars(number_format((float)($ordersTotal ?? 0), 2, ',', '.')) ?> €</strong>
                                    </div>
                                    <div class="cl-stat">
                                        <span class="k"><?= htmlspecialchars(__('newgen.panel.orders_purchases_count')) ?></span>
                                        <strong><?= (int)($ordersCount ?? 0) ?></strong>
                                    </div>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.orders_title')) ?></h3>
                                    <?php if (empty($orders)): ?>
                                        <p class="cl-empty"><?= htmlspecialchars(__('newgen.panel.orders_empty')) ?></p>
                                    <?php else: ?>
                                        <?php foreach ($orders as $orderRow): ?>
                                            <?php $cl_oStatus = (string)($orderRow['status'] ?? 'CREATED'); ?>
                                            <?php $cl_oStatusKey = strtolower($cl_oStatus); ?>
                                            <?php if (!in_array($cl_oStatusKey, ['created', 'completed', 'failed'], true)) { $cl_oStatusKey = 'created'; } ?>
                                            <?php $cl_oPoints = (int)($orderRow['points'] ?? 0); ?>
                                            <div class="cl-item">
                                                <span class="cl-item-main">
                                                    <span class="cl-item-title"><?= htmlspecialchars(str_replace('{points}', number_format($cl_oPoints, 0, ',', '.'), __('newgen.panel.orders_package'))) ?></span>
                                                    <span class="cl-item-sub"><?= htmlspecialchars((string)($orderRow['created_at'] ?? '')) ?> · <?= htmlspecialchars(number_format((float)($orderRow['amount'] ?? 0), 2, ',', '.')) ?> <?= htmlspecialchars((string)($orderRow['currency'] ?? 'EUR')) ?></span>
                                                </span>
                                                <span class="cl-badge <?= htmlspecialchars($cl_oStatusKey) ?>"><?= htmlspecialchars(__('newgen.panel.orders_status_' . $cl_oStatusKey)) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.orders_premium_title')) ?></h3>
                                    <p class="cl-muted"><?= htmlspecialchars(__('newgen.panel.orders_log_balance_hint')) ?></p>
                                    <?php if (empty($premiumLog)): ?>
                                        <p class="cl-empty"><?= htmlspecialchars(__('newgen.panel.orders_premium_empty')) ?></p>
                                    <?php else: ?>
                                        <?php foreach ($premiumLog as $logRow): ?>
                                            <div class="cl-item">
                                                <span class="cl-item-main">
                                                    <span class="cl-item-title"><?= htmlspecialchars((string)($logRow['tekst_display'] ?? $logRow['text'] ?? '')) ?></span>
                                                    <span class="cl-item-sub"><?= htmlspecialchars(!empty($logRow['data']) ? date('Y-m-d H:i', (int)$logRow['data']) : '') ?><?= !empty($logRow['swiat_display']) ? ' · ' . htmlspecialchars((string)$logRow['swiat_display']) : '' ?></span>
                                                </span>
                                                <span class="cl-cost">
                                                    <span class="cl-spent"><?= isset($logRow['spent']) ? '-' . htmlspecialchars(number_format((int)$logRow['spent'], 0, ',', '.')) : '—' ?></span>
                                                    <span class="cl-balance"><?= htmlspecialchars(number_format((int)($logRow['saldo'] ?? 0), 0, ',', '.')) ?></span>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($activeTab === 'security'): ?>
                                <?php if (!empty($error)): ?>
                                    <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                                <div class="cl-stats-row">
                                    <div class="cl-stat">
                                        <span class="k"><?= htmlspecialchars(__('newgen.panel.security_sessions_count')) ?></span>
                                        <strong><?= (int)($activeSessionCount ?? 0) ?></strong>
                                    </div>
                                    <div class="cl-stat">
                                        <span class="k"><?= htmlspecialchars(__('newgen.panel.security_known_ips_count')) ?></span>
                                        <strong><?= count($securityIps ?? []) ?></strong>
                                    </div>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.security_sessions_title')) ?></h3>
                                    <?php if (empty($worldSessions)): ?>
                                        <p class="cl-empty"><?= htmlspecialchars(__('newgen.panel.security_sessions_empty')) ?></p>
                                    <?php else: ?>
                                        <?php foreach ($worldSessions as $sRow): ?>
                                            <div class="cl-item">
                                                <span class="cl-item-main">
                                                    <span class="cl-item-title"><?= htmlspecialchars(__('newgen.index.world_label', ['world' => (string)$sRow['world']])) ?></span>
                                                    <span class="cl-item-sub"><?= htmlspecialchars(__('newgen.panel.security_session_sid')) ?>: ••••<?= htmlspecialchars(substr((string)$sRow['sid'], -4)) ?> · <?= htmlspecialchars(__('newgen.panel.security_session_expires')) ?>: <?= !empty($sRow['expires_at']) ? htmlspecialchars(date('Y-m-d H:i', (int)$sRow['expires_at'])) : htmlspecialchars(__('newgen.panel.security_session_no_expiry')) ?></span>
                                                </span>
                                                <?php if (!empty($sRow['is_vacation'])): ?>
                                                    <span class="cl-badge created"><?= htmlspecialchars(__('newgen.panel.security_vacation')) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <?php if (!empty($worldSessions)): ?>
                                        <form action="panel.php?tab=security" method="post" style="margin-top:12px;" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.security_logout_confirm'))) ?>');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                            <input type="hidden" name="action" value="logout_all">
                                            <button type="submit" class="cl-btn-outline" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.security_logout_all')) ?></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.security_ips_title')) ?></h3>
                                    <?php if (empty($securityIps)): ?>
                                        <p class="cl-empty"><?= htmlspecialchars(__('newgen.panel.security_ips_empty')) ?></p>
                                    <?php else: ?>
                                        <?php foreach ($securityIps as $ipAddr): ?>
                                            <div class="cl-item">
                                                <span class="cl-item-main">
                                                    <span class="cl-item-title"><?= htmlspecialchars($ipAddr) ?></span>
                                                </span>
                                                <?php if ($ipAddr === (string)($cl_currentIp ?? '')): ?>
                                                    <span class="cl-badge completed"><?= htmlspecialchars(__('newgen.panel.security_ip_current')) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <?php if (!empty($currentIpFailedAttempts)): ?>
                                        <p class="cl-muted" style="margin-top:10px;"><?= htmlspecialchars(__('newgen.panel.security_failed_attempts')) ?>: <?= (int)$currentIpFailedAttempts ?><?= !empty($currentIpLastAttempt) ? ' · ' . htmlspecialchars(date('Y-m-d H:i', (int)$currentIpLastAttempt)) : '' ?></p>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($activeTab === 'privacy'): ?>
                                <?php if (!empty($error)): ?>
                                    <div class="cl-alert err" role="alert"><?= htmlspecialchars((string)$error) ?></div>
                                <?php endif; ?>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.privacy_export_title')) ?></h3>
                                    <p><?= htmlspecialchars(__('newgen.panel.privacy_export_desc')) ?></p>
                                    <form action="panel.php?tab=privacy" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="export_data">
                                        <div class="cl-field">
                                            <label for="export_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                            <input id="export_password" name="password" type="password" class="cl-input" required>
                                        </div>
                                        <div class="cl-actions">
                                            <button type="submit" class="cl-btn-primary" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_export_btn')) ?></button>
                                        </div>
                                    </form>
                                </div>
                                <div class="cl-card">
                                    <h3 class="cl-danger-title"><?= htmlspecialchars(__('newgen.panel.privacy_delete_title')) ?></h3>
                                    <p><?= htmlspecialchars(__('newgen.panel.privacy_delete_desc')) ?></p>
                                    <form action="panel.php?tab=privacy" method="post" onsubmit="return confirm('<?= htmlspecialchars(str_replace("'", '', (string)__('newgen.panel.privacy_delete_confirm_js'))) ?>');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden" name="action" value="delete_account">
                                        <div class="cl-field">
                                            <label for="delete_password"><?= htmlspecialchars(__('newgen.panel.privacy_password_label')) ?></label>
                                            <input id="delete_password" name="password" type="password" class="cl-input" required>
                                        </div>
                                        <label class="cl-checkbox">
                                            <input type="checkbox" name="confirm_delete" value="1" required>
                                            <span><?= htmlspecialchars(__('newgen.panel.privacy_delete_confirm')) ?></span>
                                        </label>
                                        <div class="cl-actions">
                                            <button type="submit" class="cl-btn-danger" data-loading="<?= htmlspecialchars(__('newgen.panel.loading')) ?>"><?= htmlspecialchars(__('newgen.panel.privacy_delete_btn')) ?></button>
                                        </div>
                                    </form>
                                </div>

                            <?php else: ?>
                                <div class="cl-card">
                                    <h3><?= htmlspecialchars(__('newgen.panel.donate_heading')) ?></h3>
                                    <p><?= htmlspecialchars(__('newgen.panel.donate_text')) ?></p>
                                    <div class="cl-actions">
                                        <a href="<?= htmlspecialchars($shopUrl ?? 'index.php') ?>" class="cl-btn-primary"><?= htmlspecialchars(__('newgen.panel.open_shop')) ?></a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="container-bottom-full"></div>
                </div>
            </div>

            <?php include __DIR__ . '/components/footer_classic.php'; ?>
        </div>
    </div>

    <script src="js/panel_password.js"></script>
    <script src="js/panel_forms.js"></script>
    <script src="js/panel_tabs.js"></script>
    <?php include __DIR__ . '/components/avatar_modal.php'; ?>
    <?php include __DIR__ . '/components/title_modal.php'; ?>
    <?php include __DIR__ . '/components/cookie_banner.php'; ?>
</body>
</html>
