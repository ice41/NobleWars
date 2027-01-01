<?php
/**
 * Vista do evento Batalha dos Paladinos, no molde da página oficial.
 *
 * Dados: $village, $user, $player, $game, $result, $tickets, $tickets_max,
 *        $tickets_seconds, $tickets_minutes, $currency, $points, $rank,
 *        $progress, $pass_size, $milestones, $max_rank_reward, $player_rank,
 *        $players, $top, $top_winners, $end_date_str, $shop_only
 */
$asset = 'graphic/events/Batalha_dos_Paladinos/';
$top = isset($top) && is_array($top) ? $top : [];
$top_winners = isset($top_winners) && is_array($top_winners) ? $top_winners : [];
$user_id = (int) ($user['id'] ?? 0);
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '');
$back_url = 'game.php?village=' . (int) $village['id'] . '&screen=event_paladin';

$rank_names = [
    0 => __('screens.event_paladin.rank_bronze', 'Bronze'),
    1 => __('screens.event_paladin.rank_silver', 'Prata'),
    2 => __('screens.event_paladin.rank_gold', 'Ouro'),
    3 => __('screens.event_paladin.rank_diamond', 'Diamante'),
];
$rank_colors = [
    0 => 'linear-gradient(to bottom, #d99a5b, #8c4f1e)',
    1 => 'linear-gradient(to bottom, #e6e6e6, #8d9aa5)',
    2 => 'linear-gradient(to bottom, #ffe27a, #c99700)',
    3 => 'linear-gradient(to bottom, #a9edff, #3b8fd6)',
];

$ticket_time = '';
if ($tickets_seconds > 0) {
    $mins = intdiv((int) $tickets_seconds, 60);
    $secs = (int) $tickets_seconds % 60;
    $ticket_time = $mins . ':' . str_pad((string) $secs, 2, '0', STR_PAD_LEFT);
}

$messages = [
    'started' => __('screens.event_paladin.msg_started', 'Nova partida começada. Escolhe uma carta e uma casa do tabuleiro.'),
    'placed' => __('screens.event_paladin.msg_placed', 'Carta colocada.'),
    'finished' => __('screens.event_paladin.msg_finished', 'A partida terminou.'),
    'revealed' => __('screens.event_paladin.msg_revealed', 'Revelaste uma carta do NPC.'),
    'boosted' => __('screens.event_paladin.msg_boosted', 'A tua carta foi reforçada (+1 em todos os ataques).'),
    'claimed' => __('screens.event_paladin.msg_claimed', 'Recompensa recebida.'),
];
$errors = [
    'no_tickets' => __('screens.event_paladin.msg_no_tickets', 'Não tens bilhetes. Espera pelo próximo.'),
    'already_playing' => __('screens.event_paladin.msg_already_playing', 'Já tens uma partida a decorrer.'),
    'slot_taken' => __('screens.event_paladin.msg_slot_taken', 'Essa casa não está livre.'),
    'bad_card' => __('screens.event_paladin.msg_bad_card', 'Escolhe uma carta da tua mão.'),
    'no_match' => __('screens.event_paladin.msg_no_match', 'Não tens nenhuma partida a decorrer.'),
    'claim_invalid' => __('screens.event_paladin.msg_claim_invalid', 'Marco inválido.'),
    'claim_locked' => __('screens.event_paladin.msg_claim_locked', 'Ainda não chegaste a este marco.'),
    'claim_done' => __('screens.event_paladin.msg_claim_done', 'Já recebeste esta recompensa.'),
    'no_free_reveal' => __('screens.event_paladin.msg_no_free_reveal', 'Já usaste a revelação grátis nesta partida.'),
    'no_free_boost' => __('screens.event_paladin.msg_no_free_boost', 'Já usaste o boost grátis nesta partida.'),
    'no_hidden' => __('screens.event_paladin.msg_no_hidden', 'Não há cartas escondidas para revelar.'),
    'no_card_boost' => __('screens.event_paladin.msg_no_card_boost', 'Não há cartas na mão para reforçar.'),
];

$card_label = function ($card) {
    if (($card['type'] ?? '') === 'paladin') {
        if (($card['paladin'] ?? '') === 'magnhild') {
            return __('screens.event_paladin.card_magnhild', 'Paladino Magnhild');
        }
        return __('screens.event_paladin.card_paul', 'Paladino Paul');
    }
    $names = [
        'spear' => __('screens.event_paladin.card_spear', 'Lanceiro'),
        'archer' => __('screens.event_paladin.card_archer', 'Arqueiro'),
        'cavalry' => __('screens.event_paladin.card_cavalry', 'Cavaleiro'),
    ];

    return $names[$card['type'] ?? ''] ?? __('screens.event_paladin.card_spear', 'Lanceiro');
};

$render_card = function ($card, $faceUp = true, $extra_class = '') use ($card_label) {
    if (empty($card)) {
        return '';
    }
    if (!$faceUp) {
        return '<div class="pcard card-back ' . htmlspecialchars($extra_class) . '"></div>';
    }
    $type = htmlspecialchars($card['type'] ?? 'spear');
    $paladin = htmlspecialchars($card['paladin'] ?? '');
    $attacks = array_values($card['attacks'] ?? [1, 1, 1, 1]);
    $owner = htmlspecialchars($card['owner'] ?? 'player');
    $boosted = !empty($card['boosted']);
    $label = htmlspecialchars($card_label($card));
    $up = $boosted ? ' upgraded' : '';
    $html = '<div class="pcard owner-' . $owner . ($boosted ? ' boosted' : '') . ' ' . htmlspecialchars($extra_class) . '" data-type="' . $type . '" data-paladin-name="' . $paladin . '" title="' . $label . '">';
    $html .= '<div class="pcard-front">';
    $html .= '<div class="card-suit"></div>';
    $html .= '<div class="card-unit"></div>';
    $html .= '<div class="card-attacks">';
    $html .= '<div class="attack-north' . $up . '">' . (int) $attacks[0] . '</div>';
    $html .= '<div class="attack-east' . $up . '">' . (int) $attacks[1] . '</div>';
    $html .= '<div class="attack-south' . $up . '">' . (int) $attacks[2] . '</div>';
    $html .= '<div class="attack-west' . $up . '">' . (int) $attacks[3] . '</div>';
    $html .= '</div></div></div>';

    return $html;
};
?>
<style>
    .paladin-page { background: #efe0bd; border: 1px solid #b79b6b; padding: 12px; color: #3a2a12; font-family: Verdana, Arial, sans-serif; }
    .paladin-page h2 { margin: 0 0 5px; font-size: 19px; }
    .paladin-head { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 8px; }
    .paladin-head-left { flex: 1; min-width: 0; }
    .paladin-head .logo { float: left; width: 92px; margin: 0 10px 6px 0; }
    .paladin-head .intro { margin: 0 0 5px; font-size: 11px; line-height: 1.45; }
    .paladin-head .ends { margin: 0; font-size: 11px; font-weight: bold; }
    .paladin-help-btn { display: inline-block; font-size: 11px; font-weight: bold; cursor: pointer; margin-bottom: 4px; }
    .paladin-shop-card { width: 128px; flex-shrink: 0; background: #f0e0bd; border: 2px solid #8c5f0d; border-radius: 6px; text-align: center; }
    .paladin-shop-card .head { background: linear-gradient(to bottom, #a3763f, #6b4a12); color: #fff; font-weight: bold; padding: 4px; font-size: 11px; border-radius: 4px 4px 0 0; }
    .paladin-shop-card img { width: 58px; margin: 4px 0 2px; }
    .paladin-shop-card .btn-visit { display: block; margin: 2px 6px 8px; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 5px; font-weight: bold; font-size: 11px; text-decoration: none; }

    .paladin-help-box { display: none; background: #f7ecd0; border: 2px solid #8c5f0d; border-radius: 6px; padding: 8px 10px; margin-bottom: 8px; font-size: 11px; line-height: 1.45; }
    .paladin-msg { border-radius: 4px; padding: 5px 10px; margin: 6px 0; font-size: 12px; }
    .paladin-msg.ok { background: #dff0d8; border: 1px solid #7eb56a; color: #2a5a1c; }
    .paladin-msg.err { background: #f6dada; border: 1px solid #c97c7c; color: #7a2020; }
    .paladin-shoponly { background: #fff3cd; border: 1px solid #d6b656; padding: 6px 10px; margin-bottom: 8px; font-size: 12px; }

    .paladin-progress-area { display: flex; align-items: flex-end; gap: 8px; padding: 6px 2px 4px; }
    .progress-crown { width: 52px; height: 62px; background-size: contain; background-repeat: no-repeat; background-position: center bottom; flex-shrink: 0; opacity: 0.4; }
    .progress-crown.active { opacity: 1; }
    .progress-crown img { width: 100%; height: 100%; object-fit: contain; }
    .progress-center { flex: 1; min-width: 0; }
    .progress-milestones { display: flex; justify-content: space-between; align-items: flex-end; margin: 0 6px -6px; }
    .progress-milestone { position: relative; width: 46px; height: 40px; background-size: contain; background-position: center bottom; background-repeat: no-repeat; display: flex; align-items: center; justify-content: center; }
    .progress-milestone.reached::after { content: '✓'; position: absolute; right: -2px; bottom: 0; width: 18px; height: 18px; line-height: 18px; text-align: center; font-size: 11px; font-weight: bold; color: #fff; background: #3c8a32; border: 1px solid #21501b; border-radius: 50%; }
    .progress-milestone.m1, .progress-milestone.m2, .progress-milestone.m3 { background-image: url('<?= $asset ?>silver-4.webp'); }
    .progress-milestone.m4 { background-image: url('<?= $asset ?>silver-3.webp'); }
    .progress-milestone.final { width: 50px; }
    .progress-milestone.final img { width: 40px; height: 40px; object-fit: contain; }
    .progress-bar { display: flex; position: relative; height: 16px; background: linear-gradient(180deg, #3d2c18, #22170c); border: 2px solid #b08a4a; border-radius: 9px; overflow: hidden; box-shadow: inset 0 2px 3px rgba(0, 0, 0, 0.55), 0 1px 0 rgba(255, 255, 255, 0.35); }
    .paladin-page .progress-bar > .fill { position: absolute; left: 0; top: 0; bottom: 0; background: linear-gradient(180deg, #ffe38f 0%, #f0b63c 48%, #c98a1c 100%) !important; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55); border-radius: 6px 0 0 6px; transition: width 0.35s ease; z-index: 1; }
    .paladin-page .progress-bar > .seg { flex: 1; background: transparent !important; border-right: 3px solid rgba(45, 31, 15, 0.55); border-radius: 0; z-index: 2; box-sizing: border-box; }
    .progress-bar .seg:last-child { border-right: none; }
    .progress-caption { text-align: center; font-size: 10px; margin-top: 3px; color: #5c4520; }

    .paladin-layout { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 10px; }
    .paladin-main { flex: 1; min-width: 0; }
    .paladin-side { width: 188px; flex-shrink: 0; }

    .board-stage { position: relative; width: 100%; max-width: 640px; margin: 0 auto; }
    .board-bg { position: relative; width: 100%; padding-bottom: 104%; background: url('<?= $asset ?>cardgame_board.webp') center / cover no-repeat; border: 1px solid #5c3a1e; border-radius: 4px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35); }
    .board-overlay { position: absolute; inset: 0; }
    .loss-tokens { position: absolute; left: 30.15%; right: 30.15%; top: 0.72%; display: flex; justify-content: space-between; align-items: flex-start; pointer-events: none; z-index: 5; }
    .loss-token { width: 9%; aspect-ratio: 1 / 1; }
    .loss-token.filled { background: url('<?= $asset ?>token_red.webp') center / contain no-repeat; filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.6)); }

    .npc-hand { position: absolute; top: 4.8%; left: 5.5%; right: 5.5%; height: 19%; display: flex; align-items: center; justify-content: space-around; }
    .npc-hand .pcard, .npc-hand .pcard-empty { width: 18%; height: 88%; }
    .board-grid-wrap { position: absolute; top: 25%; left: 25.5%; width: 49.5%; height: 49.5%; }
    .board-grid { display: grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(3, 1fr); width: 100%; height: 100%; }
    .card-drop-container { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; padding: 0; background: transparent; border: 2px solid transparent; box-sizing: border-box; }
    button.card-drop-container { cursor: pointer; }
    button.card-drop-container:hover { background: rgba(87, 113, 154, 0.55); border-color: rgba(255, 230, 160, 0.85); }
    .card-drop-container.center { border-color: rgba(255, 220, 130, 0.5); }
    .card-drop-container .pcard { width: 96%; height: 96%; }
    .board-buttons { position: absolute; right: 2.5%; top: 40%; width: 21%; display: flex; flex-direction: column; gap: 6px; }
    .board-btn { background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 5px 3px; font-size: 10px; font-weight: bold; cursor: pointer; text-shadow: 0 1px 1px #1a4d1a; }
    .board-btn[disabled] { background: linear-gradient(to bottom, #9c9c8c, #6b6b5c); border-color: #4a4a3c; opacity: 0.75; cursor: not-allowed; }

    .player-hand-board { position: absolute; bottom: 4.8%; left: 4.5%; right: 4.5%; height: 19%; display: flex; align-items: center; justify-content: space-around; }
    .player-hand-board .hand-slot { width: 18%; height: 88%; display: flex; align-items: center; justify-content: center; }
    .player-hand-board label.hand-slot { cursor: pointer; }
    .player-hand-board .hand-slot .pcard { width: 100%; height: 100%; }
    .player-hand-board input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }
    .player-hand-board label.selected .pcard-front, .player-hand-board label:hover .pcard-front { box-shadow: 0 0 0 2px #fff, 0 0 10px #ffe28a; }
    .player-hand-board .hand-slot.used { opacity: 0.12; }
    .countdown-round { position: absolute; left: 50%; top: 23%; transform: translate(-50%, -50%); background: rgba(40, 24, 8, 0.8); color: #ffe9b8; font-size: 10px; padding: 2px 8px; border-radius: 8px; white-space: nowrap; pointer-events: none; }

    .pcard { position: relative; display: block; border-radius: 4px; }
    .pcard-front { position: absolute; inset: 0; border-radius: 4px; overflow: hidden; background: #57719a; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.45); }
    .pcard.owner-npc .pcard-front { background: #9c3c1f; }
    .pcard-front::after { content: ''; position: absolute; inset: 0; background: url('<?= $asset ?>face_bronze.webp') center / 100% 100% no-repeat; z-index: 1; pointer-events: none; }
    .card-suit { position: absolute; width: 50%; height: 50%; left: 25%; top: 25%; background-size: contain; background-repeat: no-repeat; background-position: center; z-index: 2; }
    .card-unit { position: absolute; width: 32%; height: 32%; right: 5.5%; top: 5.5%; background-size: contain; background-repeat: no-repeat; background-position: center; z-index: 3; }
    .card-attacks { position: absolute; inset: 0; z-index: 4; font-size: 10px; line-height: 10px; font-weight: bold; color: #fff; text-shadow: 1px 1px #000; user-select: none; }
    .card-attacks > div { position: absolute; min-width: 12px; text-align: center; }
    .attack-north { left: 50%; top: 1%; transform: translateX(-50%); }
    .attack-south { left: 50%; bottom: 1%; transform: translateX(-50%); }
    .attack-west { left: 1%; top: 50%; transform: translateY(-50%); }
    .attack-east { right: 1%; top: 50%; transform: translateY(-50%); }
    .card-attacks .upgraded { color: #5bff44; }
    .pcard[data-type="archer"] .card-suit { background-image: url('<?= $asset ?>suit_archer.webp'); }
    .pcard[data-type="cavalry"] .card-suit { background-image: url('<?= $asset ?>suit_cavalry.webp'); }
    .pcard[data-type="spear"] .card-suit { background-image: url('<?= $asset ?>suit_spear.webp'); }
    .pcard[data-type="paladin"][data-paladin-name="magnhild"] .card-suit { background-image: url('<?= $asset ?>suit_magnhild.webp'); }
    .pcard[data-type="paladin"]:not([data-paladin-name="magnhild"]) .card-suit { background-image: url('<?= $asset ?>suit_knight.webp'); }
    .pcard[data-type="archer"] .card-unit { background-image: url('<?= $asset ?>archer.webp'); }
    .pcard[data-type="cavalry"] .card-unit { background-image: url('<?= $asset ?>cavalry.webp'); }
    .pcard[data-type="spear"] .card-unit { background-image: url('<?= $asset ?>spear.webp'); }
    .pcard[data-type="paladin"] .card-unit { background-image: url('<?= $asset ?>knight.webp'); }
    .pcard.card-back { background: url('<?= $asset ?>back_bronze.webp') center / 100% 100% no-repeat; border-radius: 4px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.45); }
    .pcard-empty { display: block; }

    .paladin-btn { display: inline-block; background: linear-gradient(to bottom, #5cb85c, #2d7a2d); color: #fff; border: 1px solid #1a4d1a; border-radius: 4px; padding: 7px 14px; font-weight: bold; font-size: 12px; cursor: pointer; text-decoration: none; }
    .paladin-btn[disabled] { opacity: 0.5; cursor: not-allowed; }
    .paladin-btn.small { padding: 3px 6px; font-size: 10px; }
    .paladin-btn.gray { background: linear-gradient(to bottom, #b9a37a, #7d6a47); border-color: #4f4127; }

    .side-box { background: #f7ecd0; border: 2px solid #8c5f0d; border-radius: 5px; margin-bottom: 8px; overflow: hidden; }
    .side-box .side-head { background: linear-gradient(to bottom, #8e3b22, #5d2112); color: #fff; text-align: center; font-weight: bold; font-size: 11px; padding: 4px; text-shadow: 0 1px 1px #2a0d08; }
    .side-box .side-content { text-align: center; font-size: 12px; padding: 7px 6px; line-height: 1.4; }
    .side-box .side-content img { vertical-align: -3px; }
    .side-box .side-sub { font-size: 9px; color: #6b4a12; margin-top: 2px; }
    .pass-box .pass-subtitle { text-align: center; font-size: 11px; font-weight: bold; padding: 5px 4px 2px; color: #5c3a1e; }
    .pass-next { text-align: center; padding: 0 6px 5px; }
    .pass-next img { width: 46px; height: 46px; object-fit: contain; }
    .pass-next .pass-next-label { font-size: 10px; color: #5c3a1e; }
    .pass-milestones { padding: 2px 5px 6px; }
    .pass-row { display: flex; align-items: center; gap: 4px; background: #efe0bd; border: 1px solid #cbb282; border-radius: 4px; padding: 3px 4px; margin-bottom: 3px; font-size: 10px; }
    .pass-row.is-claimed { background: #dff0d8; border-color: #7eb56a; }
    .pass-row.is-locked { opacity: 0.7; }
    .pass-row img { width: 24px; height: 24px; object-fit: contain; flex-shrink: 0; }
    .pass-row .pass-info { flex: 1; min-width: 0; line-height: 1.2; }
    .pass-row .pass-reward { font-weight: bold; color: #6b4a12; }
    .pass-final { padding: 4px 6px 7px; text-align: center; border-top: 1px dashed #cbb282; font-size: 10px; }
    .pass-final img { width: 34px; height: 34px; object-fit: contain; vertical-align: middle; }
    .pass-rank-line { padding: 4px 6px; text-align: center; font-size: 10px; }
    .paladin-rank-badge { display: inline-block; color: #fff; font-weight: bold; padding: 1px 8px; border-radius: 8px; font-size: 10px; text-shadow: 0 1px 1px rgba(0, 0, 0, 0.45); }

    .paladin-result { background: #f7ecd0; color: #3a2a12; border: 2px solid #8c5f0d; border-left-width: 6px; border-radius: 6px; padding: 9px 12px; margin: 4px 0 8px; font-size: 12px; }
    .paladin-result.win { background: #eef7e2; border-color: #3c7a23; }
    .paladin-result.lose { background: #fbe9e5; border-color: #a3291b; }
    .paladin-result h3 { margin: 0 0 2px; font-size: 15px; color: #5b2a0a !important; }
    .paladin-result.win h3 { color: #2f6d1f !important; }
    .paladin-result.lose h3 { color: #a3291b !important; }
    .paladin-result-margin { font-weight: bold; margin: 0 0 5px; color: #5c4214 !important; }
    .paladin-result-score { display: flex; gap: 6px; flex-wrap: wrap; margin: 0 0 6px; }
    .paladin-score-cell { flex: 1 1 90px; background: rgba(255, 255, 255, 0.55); border: 1px solid rgba(140, 95, 13, 0.3); border-radius: 5px; padding: 4px 6px; text-align: center; line-height: 1.1; }
    .paladin-score-cell b { display: block; font-size: 18px; }
    .paladin-score-cell span { font-size: 10px; color: #5c4214; text-transform: uppercase; letter-spacing: 0.3px; }
    .paladin-score-cell.win b { color: #2f6d1f; }
    .paladin-score-cell.lose b { color: #a3291b; }
    .paladin-result-rewards { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; margin-top: 4px; }
    .paladin-reward-chip { display: inline-block; padding: 2px 9px; border-radius: 10px; font-weight: bold; font-size: 12px; }
    .paladin-reward-chip.chips { background: #f2d27a; color: #4a3308; border: 1px solid #b58a2a; }
    .paladin-reward-chip.pass { background: #dcebcf; color: #244d17; border: 1px solid #7ea55f; }
    .paladin-reward-note { font-size: 10px; color: #6b4a12; }
    .ranking-wrap { display: flex; gap: 10px; margin-top: 8px; }
    .ranking-box { flex: 1; background: #f7ecd0; border: 2px solid #8c5f0d; border-radius: 5px; overflow: hidden; min-width: 0; }
    .ranking-box h4 { margin: 0; background: linear-gradient(to bottom, #8e3b22, #5d2112); color: #fff; text-align: center; font-size: 11px; padding: 4px; }
    .paladin-ranking { width: 100%; border-collapse: collapse; font-size: 10px; }
    .paladin-ranking th, .paladin-ranking td { border-bottom: 1px solid #d9c49a; padding: 3px 5px; text-align: left; }
    .paladin-ranking th { background: #e8d6ae; font-size: 10px; }
    .paladin-ranking tr.is_me td { font-weight: bold; background: #f3e2b8; }
    .paladin-ranking img { width: 12px; height: 12px; vertical-align: -2px; }
    .no-ranking { padding: 6px; font-size: 10px; color: #6b4a12; text-align: center; }

    @media (max-width: 820px) {
        .paladin-layout { flex-direction: column; }
        .paladin-side { width: 100%; }
        .paladin-head { flex-wrap: wrap; }
        .ranking-wrap { flex-direction: column; }
    }
    @media (max-width: 560px) {
        .board-buttons { top: auto; bottom: 25%; right: 3%; width: 26%; }
        .board-btn { font-size: 9px; padding: 4px 2px; }
        .progress-crown { width: 38px; height: 46px; }
    }
</style>

<?php
// Conta as jogadas perdidas do jogador no tabuleiro atual (mesma regra do modelo).
$count_board_losses = function ($board) {
    $lost = 0;
    foreach ((array) $board as $i => $card) {
        if (!$card || ($card['owner'] ?? '') !== 'player') {
            continue;
        }
        $r = intdiv((int) $i, 3);
        $c = (int) $i % 3;
        $neighbors = [];
        if ($c < 2) $neighbors[1] = (int) $i + 1;
        if ($c > 0) $neighbors[3] = (int) $i - 1;
        if ($r > 0) $neighbors[0] = (int) $i - 3;
        if ($r < 2) $neighbors[2] = (int) $i + 3;
        foreach ($neighbors as $dir => $j) {
            if (empty($board[$j]) || ($board[$j]['owner'] ?? '') !== 'npc') {
                continue;
            }
            $foeDir = ($dir + 2) % 4;
            $mine = (int) ($card['attacks'][$dir] ?? 0);
            $theirs = (int) ($board[$j]['attacks'][$foeDir] ?? 0);
            if ($mine < $theirs) {
                $lost++;
            }
        }
    }
    return $lost;
};
$lossTokens = 0;
if ($game !== null) {
    $lossTokens = min(9, $count_board_losses($game['board'] ?? []));
} elseif ($result !== null) {
    $lossTokens = min(9, (int) ($result['lost'] ?? 0));
}
?>

<div id="paladin-app">
<div id="paladin-ticket-data" style="display:none;" data-seconds="<?= (int) $tickets_seconds ?>" data-minutes="<?= (int) $tickets_minutes ?>" data-tickets="<?= (int) $tickets ?>" data-max="<?= (int) $tickets_max ?>"></div>
<div class="paladin-page">
    <div class="paladin-head">
        <div class="paladin-head-left">
            <img class="logo" src="<?= $asset ?>event_logo.webp" alt="">
            <h2><?= __('screens.event_paladin.title', 'Batalha dos Paladinos') ?></h2>
            <p class="intro"><?= __('screens.event_paladin.intro', 'Joga às cartas contra o NPC num tabuleiro 3x3. Cada jogada ganha dá pontos no passe e fichas para a loja do evento.') ?></p>
            <p class="ends"><?= __('screens.event_paladin.ends', 'Termina em') ?> <?= htmlspecialchars($end_date_str) ?></p>
            <span class="paladin-help-btn" onclick="$('#paladin-help-box').slideToggle(120); return false;">? <?= __('screens.event_paladin.help', 'Ajuda') ?></span>
        </div>
        <div class="paladin-shop-card">
            <div class="head"><?= __('screens.event_paladin.shop', 'Loja do evento') ?></div>
            <img src="<?= $asset ?>shop-chest.webp" alt="">
            <a class="btn-visit" href="#" onclick="openPaladinShop(); return false;"><?= __('screens.event_paladin.visit_shop', 'Visite') ?></a>
        </div>
    </div>

    <div id="paladin-help-box" class="paladin-help-box">
        <strong><?= __('screens.event_paladin.help', 'Ajuda') ?>:</strong> <?= __('screens.event_paladin.help_text', 'Cada partida gasta 1 bilhete. Tens 5 cartas e o NPC 4; o paladino Paul (4/4/4/4) é sorteado para a mão de um dos dois. Coloca uma carta numa casa livre; o NPC responde logo. No fim, cada carta tua ganha pontos às cartas vizinhas quando o ataque nessa direção é maior. Ganhas fichas e progresso no passe. Aos 25 pontos sobes de nível e recebes o Comandante de Guerra; aos 5, 10, 15 e 20 podes receber fichas. As fichas compram itens na loja do evento.') ?>
    </div>

    <?php if ($shop_only): ?>
        <div class="paladin-shoponly"><?= __('screens.event_paladin.shop_window', 'O evento terminou. A loja fica aberta durante 24 horas.') ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success']) && isset($messages[$_GET['success']])): ?>
        <div class="paladin-msg ok">
            <?= htmlspecialchars($messages[$_GET['success']]) ?>
            <?php if ($_GET['success'] === 'claimed' && isset($_GET['reward'])): ?>
                (+<?= (int) $_GET['reward'] ?> <?= htmlspecialchars(__('screens.event_paladin.currency', 'Fichas')) ?>)
            <?php endif; ?>
        </div>
    <?php elseif (isset($_GET['error']) && isset($errors[$_GET['error']])): ?>
        <div class="paladin-msg err"><?= htmlspecialchars($errors[$_GET['error']]) ?></div>
    <?php endif; ?>

    <!-- Barra de progresso do passe, no molde do original -->
    <div class="paladin-progress-area">
        <div class="progress-crown active" title="<?= htmlspecialchars($rank_names[$rank]) ?>">
            <img src="<?= $asset ?><?= $rank === 0 ? 'bronze.webp' : 'silver.webp' ?>" alt="">
        </div>
        <div class="progress-center">
            <div class="progress-milestones">
                <?php foreach ($milestones as $i => $m): ?>
                    <div class="progress-milestone m<?= $i + 1 ?><?= $m['reached'] ? ' reached' : '' ?>" title="<?= (int) $m['need'] ?> <?= __('screens.event_paladin.points', 'pontos') ?>: +<?= (int) $m['reward'] ?> <?= htmlspecialchars(__('screens.event_paladin.currency', 'Fichas')) ?>"></div>
                <?php endforeach; ?>
                <div class="progress-milestone final<?= $points >= $pass_size ? ' reached' : '' ?>" title="25 <?= __('screens.event_paladin.points', 'pontos') ?>: <?= htmlspecialchars(__('items.item_3079_name', 'Comandante de Guerra')) ?>">
                    <img src="<?= $asset ?>3079.webp" alt="">
                </div>
            </div>
            <div class="progress-bar">
                <div class="fill" style="width: <?= (int) floor($progress * 100 / max(1, $pass_size)) ?>%;"></div>
                <div class="seg"></div>
                <div class="seg"></div>
                <div class="seg"></div>
                <div class="seg"></div>
                <div class="seg"></div>
            </div>
            <div class="progress-caption">
                <?= (int) $progress ?> / <?= (int) $pass_size ?> <?= __('screens.event_paladin.points', 'pontos') ?> &middot;
                <span class="paladin-rank-badge" style="background: <?= $rank_colors[$rank] ?>;"><?= htmlspecialchars($rank_names[$rank]) ?></span>
            </div>
        </div>
        <div class="progress-crown" title="<?= htmlspecialchars($rank_names[min(3, $rank + 1)]) ?>">
            <img src="<?= $asset ?>silver.webp" alt="" style="<?= $rank >= 1 ? '' : 'filter: grayscale(0.7); opacity:0.6;' ?>">
        </div>
    </div>

    <div class="paladin-layout">
        <div class="paladin-main">
            <?php if ($result !== null): ?>
                <?php
                $resWon = (int) ($result['won'] ?? 0);
                $resLost = (int) ($result['lost'] ?? 0);
                $resDraw = (int) ($result['draw'] ?? 0);
                $resType = !empty($result['victory']) ? 'win' : ($resWon === $resLost ? 'draw' : 'lose');
                $resBonus = (int) ($result['bonus_currency'] ?? 0);
                $resChips = (int) ($result['reward'] ?? 0) + $resBonus;
                ?>
                <div class="paladin-result <?= $resType ?>">
                    <h3><?= $resType === 'win'
                        ? __('screens.event_paladin.win', 'Ganhaste a partida!')
                        : ($resType === 'draw'
                            ? __('screens.event_paladin.draw', 'Empate.')
                            : __('screens.event_paladin.lose', 'Perdeste a partida.')) ?></h3>
                    <div class="paladin-result-margin">
                        <?php if ($resType === 'win'): ?>
                            <?= sprintf(__('screens.event_paladin.result_win_margin', 'Ganhaste por %d jogadas.'), max(0, $resWon - $resLost)) ?>
                        <?php elseif ($resType === 'lose'): ?>
                            <?= sprintf(__('screens.event_paladin.result_lose_margin', 'Perdeste por %d jogadas.'), max(0, $resLost - $resWon)) ?>
                        <?php else: ?>
                            <?= __('screens.event_paladin.result_draw_note', 'Mesmo número de jogadas ganhas e perdidas.') ?>
                        <?php endif; ?>
                    </div>
                    <div class="paladin-result-score">
                        <div class="paladin-score-cell win"><b><?= $resWon ?></b><span><?= __('screens.event_paladin.result_won_rounds', 'Jogadas ganhas') ?></span></div>
                        <div class="paladin-score-cell lose"><b><?= $resLost ?></b><span><?= __('screens.event_paladin.result_lost_rounds', 'Jogadas perdidas') ?></span></div>
                        <div class="paladin-score-cell"><b><?= $resDraw ?></b><span><?= __('screens.event_paladin.result_draws', 'Empates') ?></span></div>
                    </div>
                    <div class="paladin-result-rewards">
                        <span class="paladin-reward-chip chips">+<?= $resChips ?> <?= htmlspecialchars(__('screens.event_paladin.currency', 'Fichas')) ?></span>
                        <?php if ($resBonus > 0): ?>
                            <span class="paladin-reward-note">(<?= sprintf(__('screens.event_paladin.result_bonus', 'inclui %d de bónus'), $resBonus) ?>)</span>
                        <?php endif; ?>
                        <span class="paladin-reward-chip pass"><?= sprintf(__('screens.event_paladin.result_pass_points', '+%d pontos no passe'), (int) ($result['progress'] ?? 0)) ?></span>
                    </div>
                    <?php if (!empty($result['item_reward'])): ?>
                        <div style="margin-top:5px; color:#1f5c1f; font-weight:bold;"><?= __('screens.event_paladin.msg_item_reward', 'Subiste de nível no passe! Recebeste o item Comandante de Guerra no inventário.') ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($shop_only): ?>
                <div class="board-stage">
                    <div class="board-bg"><div class="board-overlay">
                        <div class="board-grid-wrap"><div class="board-grid">
                            <?php for ($cell = 0; $cell < 9; $cell++): ?>
                                <div class="card-drop-container <?= $cell === 4 ? 'center' : '' ?>"></div>
                            <?php endfor; ?>
                        </div></div>
                    </div></div>
                </div>
                <div style="text-align:center; margin:10px 0;">
                    <a class="paladin-btn" href="#" onclick="openPaladinShop(); return false;"><?= __('screens.event_paladin.to_shop', 'Ir à loja') ?></a>
                </div>
            <?php elseif ($game === null): ?>
                <div style="text-align:center; margin: 6px 0 10px;">
                    <form method="post" action="<?= $back_url ?>" class="paladin-ajax-form">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <div style="margin-bottom:5px; font-size:12px; font-weight:bold;"><?= __('screens.event_paladin.ready', 'Pronto para jogar? Custa 1 bilhete.') ?></div>
                        <button type="submit" name="new_game" value="1" class="paladin-btn" <?= $tickets <= 0 ? 'disabled' : '' ?>>
                            <?= __('screens.event_paladin.new_game', 'Novo jogo') ?>
                        </button>
                        <?php if ($tickets <= 0): ?>
                            <div style="font-size:11px; color:#7a2020; margin-top:4px;"><?= __('screens.event_paladin.msg_no_tickets', 'Não tens bilhetes. Espera pelo próximo.') ?></div>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="board-stage">
                    <div class="board-bg">
                        <div class="board-overlay">
                            <div class="loss-tokens" aria-hidden="true">
                                <?php for ($i = 0; $i < 9; $i++): ?><span class="loss-token<?= $i < $lossTokens ? ' filled' : '' ?>"></span><?php endfor; ?>
                            </div>
                            <div class="npc-hand">
                                <?php for ($i = 0; $i < 4; $i++): ?><div class="pcard card-back"></div><?php endfor; ?>
                            </div>
                            <div class="board-grid-wrap">
                                <div class="board-grid">
                                    <?php for ($cell = 0; $cell < 9; $cell++): ?>
                                        <div class="card-drop-container <?= $cell === 4 ? 'center' : '' ?>"></div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="player-hand-board">
                                <?php for ($i = 0; $i < 5; $i++): ?><div class="hand-slot"></div><?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <form method="post" action="<?= $back_url ?>" class="paladin-ajax-form">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="place_card" value="1">

                    <div class="board-stage">
                        <div class="board-bg">
                            <div class="board-overlay">
                                <div class="loss-tokens" aria-hidden="true">
                                    <?php for ($i = 0; $i < 9; $i++): ?><span class="loss-token<?= $i < $lossTokens ? ' filled' : '' ?>"></span><?php endfor; ?>
                                </div>
                                <?php $rounds_total = max(1, (int) ($game['rounds_total'] ?? 4)); ?>
                                <div class="countdown-round">
                                    <?= sprintf(__('screens.event_paladin.round', 'Ronda %d de %d'), min($rounds_total, (int) ($game['round'] ?? 0) + 1), $rounds_total) ?>
                                    &middot; <?= __('screens.event_paladin.hint', 'Escolhe uma carta da mão e clica numa casa livre do tabuleiro.') ?>
                                </div>

                                <div class="npc-hand" title="<?= __('screens.event_paladin.npc_hand', 'Cartas do NPC') ?>">
                                    <?php
                                    $npcCards = array_values($game['npc_hand'] ?? []);
                                    for ($i = 0; $i < 4; $i++):
                                        if (!isset($npcCards[$i])) {
                                            echo '<div class="pcard-empty"></div>';
                                            continue;
                                        }
                                        $npcCard = $npcCards[$i];
                                        if (!empty($npcCard['revealed'])) {
                                            $npcCard['owner'] = 'npc';
                                            echo $render_card($npcCard);
                                        } else {
                                            echo '<div class="pcard card-back"></div>';
                                        }
                                    endfor;
                                    ?>
                                </div>

                                <div class="board-grid-wrap">
                                    <div class="board-grid">
                                        <?php foreach ($game['board'] as $cell => $boardCard): ?>
                                            <?php if (!empty($boardCard)): ?>
                                                <div class="card-drop-container <?= $cell === 4 ? 'center' : '' ?>">
                                                    <?= $render_card($boardCard) ?>
                                                </div>
                                            <?php else: ?>
                                                <button type="submit" name="slot" value="<?= (int) $cell ?>" class="card-drop-container" title="<?= __('screens.event_paladin.place_card', 'Colocar carta aqui') ?>"></button>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="board-buttons">
                                    <button type="submit" name="reveal_card" value="1" class="board-btn" <?= empty($game['free_reveal']) ? 'disabled' : '' ?>
                                        title="<?= htmlspecialchars(__('screens.event_paladin.reveal_help', 'Revela uma carta aleatória da mão do NPC. Uma vez por partida.')) ?>">
                                        <?= __('screens.event_paladin.reveal', 'Revela 1x') ?>
                                    </button>
                                    <button type="submit" name="boost_card" value="1" class="board-btn" <?= empty($game['free_boost']) ? 'disabled' : '' ?>
                                        title="<?= htmlspecialchars(__('screens.event_paladin.boost_help', 'Aumenta +1 a todos os ataques de uma carta aleatória da tua mão. Uma vez por partida.')) ?>">
                                        <?= __('screens.event_paladin.boost', 'Boost 1x') ?>
                                    </button>
                                </div>

                                <div class="player-hand-board">
                                    <?php foreach ($game['player_hand'] as $idx => $handCard): ?>
                                        <?php if (!empty($handCard['used'])): ?>
                                            <div class="hand-slot used"><?= $render_card($handCard) ?></div>
                                        <?php else: ?>
                                            <label class="hand-slot">
                                                <input type="radio" name="hand_index" value="<?= (int) $idx ?>">
                                                <?= $render_card($handCard) ?>
                                            </label>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div class="paladin-side">
            <div class="side-box">
                <div class="side-head"><?= __('screens.event_paladin.tickets', 'Bilhetes') ?></div>
                <div class="side-content">
                    <img src="<?= $asset ?>icon_energy.webp" width="15" height="15" alt="">
                    <?= (int) $tickets ?> / <?= (int) $tickets_max ?>
                    <div class="side-sub"><?= sprintf(__('screens.event_paladin.next_ticket', 'Próximo em %s'), '<span id="paladin-ticket-timer">' . ($ticket_time !== '' ? $ticket_time : '—') . '</span>') ?></div>
                </div>
            </div>
            <div class="side-box">
                <div class="side-head"><?= __('screens.event_paladin.currency', 'Fichas') ?></div>
                <div class="side-content">
                    <img src="<?= $asset ?>icon_currency.webp" width="15" height="15" alt="">
                    <span id="paladin-currency"><?= number_format((int) $currency, 0, ',', '.') ?></span>
                </div>
            </div>
            <div class="side-box">
                <div class="side-head"><?= __('screens.event_paladin.wins_box', 'Jogos ganhos') ?></div>
                <div class="side-content">
                    <?= (int) ($player['wins'] ?? 0) ?> / <?= (int) ($player['matches'] ?? 0) ?>
                </div>
            </div>

            <div class="side-box pass-box">
                <div class="side-head"><?= __('screens.event_paladin.pass', 'Caminho do Evento') ?></div>
                <div class="pass-next">
                    <div class="pass-next-label"><?= __('screens.event_paladin.next_prize', 'Próximos prémios') ?></div>
                    <img src="<?= $asset ?>silver-4.webp" alt="">
                    <div><?= (int) $pass_size ?> <?= __('screens.event_paladin.points', 'pontos') ?> &rarr; <?= htmlspecialchars(__('items.item_3079_name', 'Comandante de Guerra')) ?></div>
                </div>
                <div class="pass-milestones">
                    <?php foreach ($milestones as $m): ?>
                        <div class="pass-row <?= $m['claimed'] ? 'is-claimed' : ($m['reached'] ? '' : 'is-locked') ?>">
                            <img src="<?= $asset ?><?= $m['need'] >= 20 ? 'silver-3.webp' : 'silver-4.webp' ?>" alt="">
                            <div class="pass-info">
                                <div><strong><?= (int) $m['need'] ?> <?= __('screens.event_paladin.points', 'pontos') ?></strong></div>
                                <div class="pass-reward">+<?= (int) $m['reward'] ?> <?= htmlspecialchars(__('screens.event_paladin.currency', 'Fichas')) ?></div>
                            </div>
                            <?php if ($m['claimed']): ?>
                                <span style="color:#2a5a1c; font-weight:bold;">✓</span>
                            <?php elseif ($m['reached'] && !$shop_only): ?>
                                <form method="post" action="<?= $back_url ?>" class="paladin-ajax-form" style="margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <button type="submit" name="claim_pass" value="<?= (int) $m['need'] ?>" class="paladin-btn small"><?= __('screens.event_paladin.claim', 'Receber') ?></button>
                                </form>
                            <?php else: ?>
                                <span style="color:#7d6a47;">🔒</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="pass-final">
                    <div><strong><?= (int) $pass_size ?> <?= __('screens.event_paladin.points', 'pontos') ?>:</strong> <?= __('screens.event_paladin.rank_up', 'Sobe de nível') ?></div>
                    <img src="<?= $asset ?>3079.webp" alt="">
                    <div><?= htmlspecialchars(__('items.item_3079_name', 'Comandante de Guerra')) ?></div>
                    <div style="color:#6b4a12;"><?= sprintf(__('screens.event_paladin.rank_max_reward', 'No nível Diamante recebes %d fichas.'), (int) $max_rank_reward) ?></div>
                </div>
                <div class="pass-rank-line">
                    <?= sprintf(__('screens.event_paladin.your_rank', 'A tua posição: %s'), $player_rank > 0 ? '#' . (int) $player_rank : __('screens.event_paladin.no_rank', 'sem pontos')) ?>
                    (<?= (int) $players ?> <?= __('screens.event_paladin.players', 'jogadores') ?>)
                </div>
                <div style="padding:0 6px 7px; text-align:center;">
                    <a class="paladin-btn small" href="#" onclick="openPaladinShop(); return false;"><?= __('screens.event_paladin.to_shop', 'Ir à loja') ?></a>
                </div>
            </div>
        </div>
    </div>

    <div class="ranking-wrap">
        <div class="ranking-box">
            <h4><?= __('screens.event_paladin.ranking_day', 'Jogos ganhos num dia') ?></h4>
            <?php if (empty($top_winners)): ?>
                <div class="no-ranking"><?= __('screens.event_paladin.no_players', 'Ainda ninguém jogou.') ?></div>
            <?php else: ?>
                <table class="paladin-ranking">
                    <tr>
                        <th>#</th>
                        <th><?= __('screens.event_paladin.player', 'Jogador') ?></th>
                        <th><?= __('screens.event_paladin.wins_col', 'Jogos ganhos') ?></th>
                        <th><?= __('screens.event_paladin.reward_col', 'Recompensa') ?></th>
                    </tr>
                    <?php foreach ($top_winners as $i => $row): ?>
                        <tr class="<?= (int) $row['user_id'] === $user_id ? 'is_me' : '' ?>">
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars((string) ($row['username'] ?? ('#' . $row['user_id']))) ?></td>
                            <td><?= (int) ($row['wins'] ?? 0) ?></td>
                            <td><img src="<?= $asset ?>icon_currency.webp" alt=""> <?= (int) ($row['currency'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
        <div class="ranking-box">
            <h4><?= __('screens.event_paladin.ranking_total', 'Total de jogos ganhos') ?></h4>
            <?php if (empty($top)): ?>
                <div class="no-ranking"><?= __('screens.event_paladin.no_players', 'Ainda ninguém jogou.') ?></div>
            <?php else: ?>
                <table class="paladin-ranking">
                    <tr>
                        <th>#</th>
                        <th><?= __('screens.event_paladin.player', 'Jogador') ?></th>
                        <th><?= __('screens.event_paladin.points', 'pontos') ?></th>
                        <th><?= __('screens.event_paladin.reward_col', 'Recompensa') ?></th>
                    </tr>
                    <?php foreach ($top as $i => $row): ?>
                        <tr class="<?= (int) $row['user_id'] === $user_id ? 'is_me' : '' ?>">
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars((string) ($row['username'] ?? ('#' . $row['user_id']))) ?></td>
                            <td><?= (int) ($row['points'] ?? 0) ?></td>
                            <td><img src="<?= $asset ?>icon_currency.webp" alt=""> <?= (int) ($row['currency'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<!-- Shop Modal -->
<div id="paladin-shop-modal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#e3d5b8; border:2px solid #8c5f0d; padding:20px; z-index:1000; width:800px; max-width:92vw; max-height:80vh; overflow-y:auto;">
    <div class="text-right mb-10">
        <button class="btn" onclick="$('#paladin-shop-overlay, #paladin-shop-modal').hide();"><?= __('screens.event_shop.close', 'Fechar') ?></button>
    </div>
    <div id="paladin-shop-content"><?= __('screens.event_shop.loading', 'A carregar...') ?></div>
</div>
<div id="paladin-shop-overlay" class="w-100" style="display:none; position:fixed; top:0; left:0; height:100%; background:rgba(0,0,0,0.7); z-index:999;" onclick="$('#paladin-shop-overlay, #paladin-shop-modal').hide();"></div>

<script>
function openPaladinShop() {
    $('#paladin-shop-overlay, #paladin-shop-modal').show();
    $('#paladin-shop-content').html(<?= json_encode(__('screens.event_shop.loading', 'A carregar...')) ?>);
    $.get('/game.php?village=<?= (int) $village['id'] ?>&screen=event_paladin_shop&ajax=shop_html', function(html) {
        var $holder = $('<div>').html(html);
        var $shop = $holder.find('#event-shop-root');
        $('#paladin-shop-content').html($shop.length ? $shop.prop('outerHTML') : html);
    });
}

var paladinUrl = <?= json_encode($back_url) ?>;
var paladinCsrf = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
var paladinTicketTimer = null;
var paladinTicketRemaining = 0;

function paladinStopTicketTimer() {
    if (paladinTicketTimer) {
        clearInterval(paladinTicketTimer);
        paladinTicketTimer = null;
    }
}

function paladinRenderTicketTimer() {
    var el = document.getElementById('paladin-ticket-timer');
    if (!el) return;
    if (paladinTicketRemaining <= 0) {
        el.textContent = '0:00';
        return;
    }
    var m = Math.floor(paladinTicketRemaining / 60);
    var s = paladinTicketRemaining % 60;
    el.textContent = m + ':' + (s < 10 ? '0' : '') + s;
}

function paladinRunTicketTimer(seconds) {
    paladinStopTicketTimer();
    paladinTicketRemaining = Math.max(0, parseInt(seconds, 10) || 0);
    if (paladinTicketRemaining <= 0) {
        paladinTicketRemaining = 0;
        return;
    }
    paladinRenderTicketTimer();
    paladinTicketTimer = setInterval(function () {
        paladinTicketRemaining--;
        if (paladinTicketRemaining <= 0) {
            paladinStopTicketTimer();
            paladinTicketRemaining = 0;
            paladinRenderTicketTimer();
            paladinSyncTicket();
        } else {
            paladinRenderTicketTimer();
        }
    }, 1000);
}

function paladinStartTicketTimer() {
    var data = document.getElementById('paladin-ticket-data');
    paladinRunTicketTimer(data ? data.getAttribute('data-seconds') : 0);
}

function paladinReplaceApp(html) {
    var $tmp = $('<div>').html(html || '');
    var $newApp = $tmp.find('#paladin-app').first();
    if ($newApp.length) {
        $('#paladin-app').replaceWith($newApp);
    }
}

function paladinSyncTicket() {
    var selectedHand = $('#paladin-app input[name="hand_index"]:checked').val();
    $.post(paladinUrl, { csrf_token: paladinCsrf, ajax_action: 'tick' }, null, 'json').done(function (res) {
        if (res && res.success && res.html) {
            paladinReplaceApp(res.html);
            if (typeof selectedHand !== 'undefined') {
                var $radio = $('#paladin-app input[name="hand_index"][value="' + selectedHand + '"]');
                if ($radio.length) {
                    $radio.prop('checked', true).closest('.hand-slot').addClass('selected');
                }
            }
            paladinStartTicketTimer();
        } else {
            paladinRunTicketTimer(2);
        }
    }).fail(function () {
        paladinRunTicketTimer(5);
    });
}

function paladinShowMsg(msg, ok) {
    if (!msg) return;
    if (window.nwMessage && window.nwMessage(msg, ok, 5000)) { return; }
    var $page = $('#paladin-app .paladin-page');
    if (!$page.length) return;
    $page.find('.paladin-ajax-msg').remove();
    var $msg = $('<div class="paladin-msg paladin-ajax-msg ' + (ok ? 'ok' : 'err') + '"></div>').text(msg);
    $page.prepend($msg);
}

$(document).on('submit', '#paladin-app form.paladin-ajax-form', function (e) {
    e.preventDefault();
});

$(document).on('click', '#paladin-app form.paladin-ajax-form button[type="submit"]', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var $btn = $(this);
    if ($btn.prop('disabled')) return false;
    var $form = $btn.closest('form');
    var name = $btn.attr('name') || '';
    var value = $btn.attr('value') || '';
    var action = '';
    var data = {
        csrf_token: $form.find('input[name="csrf_token"]').val(),
        ajax_action: ''
    };
    var selectedHand = $form.find('input[name="hand_index"]:checked').val();
    if (name === 'slot') {
        action = 'place_card';
        if (typeof selectedHand === 'undefined') {
            paladinShowMsg(<?= json_encode($errors['bad_card']) ?>, false);
            return false;
        }
        data.slot = value;
        data.hand_index = selectedHand;
    } else if (name === 'reveal_card') {
        action = 'reveal_card';
    } else if (name === 'boost_card') {
        action = 'boost_card';
    } else if (name === 'claim_pass') {
        action = 'claim_pass';
        data.claim_pass = value;
    } else if (name === 'new_game') {
        action = 'new_game';
    } else {
        return true;
    }
    data.ajax_action = action;
    var $app = $('#paladin-app');
    $app.css('opacity', '0.6');
    $.post(<?= json_encode($back_url) ?>, data, null, 'json').done(function (res) {
        $app.css('opacity', '1');
        if (res && res.success) {
            paladinReplaceApp(res.html);
            if (typeof selectedHand !== 'undefined' && (action === 'reveal_card' || action === 'boost_card')) {
                var $radio = $('#paladin-app input[name="hand_index"][value="' + selectedHand + '"]');
                if ($radio.length) {
                    $radio.prop('checked', true).closest('.hand-slot').addClass('selected');
                }
            }
            paladinStartTicketTimer();
            paladinShowMsg(res.message || '', true);
        } else {
            paladinShowMsg((res && res.error) ? res.error : <?= json_encode(__('screens.event_paladin.msg_error', 'Ocorreu um erro.')) ?>, false);
        }
    }).fail(function () {
        $app.css('opacity', '1');
        paladinShowMsg(<?= json_encode(__('screens.event_paladin.msg_error', 'Ocorreu um erro.')) ?>, false);
    });
    return false;
});

$(document).on('change', '#paladin-app .player-hand-board input[name="hand_index"]', function () {
    var $form = $(this).closest('form');
    $form.find('label.hand-slot').removeClass('selected');
    $(this).closest('label.hand-slot').addClass('selected');
});

paladinStartTicketTimer();
</script>
