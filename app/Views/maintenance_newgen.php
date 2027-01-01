<?php
/**
 * TEMA NEWGEN — Página de manutenção (modo manutenção de public/configs/config.php)
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Em Manutenção — Noble Wars</title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --nf-bg: #080706; --nf-panel: #12100d; --nf-gold: #d8b26a;
            --nf-line-strong: rgba(255, 255, 255, 0.16); --nf-text: #f3efe8;
            --nf-text-dim: #c9c2b6; --nf-text-faint: #a39c91;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px; font-family: 'Inter', system-ui, sans-serif; color: var(--nf-text);
            background:
                radial-gradient(ellipse 70% 60% at 82% 40%, rgba(216, 178, 106, 0.16), transparent 65%),
                radial-gradient(ellipse 60% 50% at 10% 85%, rgba(139, 90, 43, 0.18), transparent 70%),
                var(--nf-bg);
            overflow-x: hidden;
        }
        .maint-card {
            position: relative; width: min(620px, 100%); padding: 46px 42px 38px;
            text-align: center; border-radius: 2px;
            background: linear-gradient(180deg, rgba(24, 20, 16, 0.97), rgba(14, 12, 10, 0.99));
            border: 1px solid var(--nf-line-strong); border-top: 2px solid var(--nf-gold);
            box-shadow: 0 0 0 1px rgba(216, 178, 106, 0.12), 0 40px 90px -30px rgba(0, 0, 0, 0.95);
            animation: maint-in 0.5s ease both;
        }
        .maint-card::before {
            content: ''; position: absolute; inset: -30% -20% auto; height: 220px; pointer-events: none;
            background: radial-gradient(closest-side, rgba(216, 178, 106, 0.18), transparent);
        }
        .maint-logo { position: relative; width: 76px; height: 76px; object-fit: contain; margin-bottom: 14px; filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.7)); }
        .maint-kicker { display: block; font-size: 0.62rem; font-weight: 700; letter-spacing: 0.28em; text-transform: uppercase; color: var(--nf-gold); margin-bottom: 6px; }
        .maint-card h1 { position: relative; font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-weight: 600; font-size: 2.1rem; color: #fff; line-height: 1.1; margin-bottom: 14px; }
        .maint-divider { display: flex; align-items: center; justify-content: center; gap: 12px; margin: 2px 0 18px; color: var(--nf-gold); font-size: 0.8rem; }
        .maint-divider::before, .maint-divider::after { content: ''; height: 1px; flex: 1; max-width: 130px; background: linear-gradient(90deg, transparent, rgba(216, 178, 106, 0.6)); }
        .maint-divider::after { background: linear-gradient(90deg, rgba(216, 178, 106, 0.6), transparent); }
        .maint-message { max-width: 460px; margin: 0 auto 26px; font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-size: 1.3rem; line-height: 1.55; color: var(--nf-text-dim); }
        .maint-message strong { font-style: normal; color: var(--nf-gold); font-weight: 600; }
        .maint-status { margin: 0 auto 26px; padding: 18px 20px; max-width: 420px; border-top: 1px solid rgba(216, 178, 106, 0.28); border-bottom: 1px solid rgba(216, 178, 106, 0.28); background: rgba(216, 178, 106, 0.05); }
        .maint-status-label { display: block; font-size: 0.6rem; font-weight: 700; letter-spacing: 0.24em; text-transform: uppercase; color: var(--nf-text-faint); margin-bottom: 12px; }
        .maint-status-indicator { display: inline-flex; align-items: center; gap: 12px; padding: 10px 22px; border: 1px solid rgba(216, 178, 106, 0.55); border-radius: 2px; background: rgba(216, 178, 106, 0.08); }
        .maint-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--nf-gold); animation: maint-pulse 2s infinite; }
        .maint-status-text { font-family: 'Cinzel', Georgia, serif; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--nf-gold); }
        .maint-list { list-style: none; margin: 0 auto 24px; max-width: 400px; text-align: left; }
        .maint-list li { position: relative; padding: 9px 0 9px 22px; font-size: 0.84rem; color: var(--nf-text-dim); border-bottom: 1px solid rgba(255, 255, 255, 0.07); }
        .maint-list li:last-child { border-bottom: 0; }
        .maint-list li::before { content: '◆'; position: absolute; left: 0; top: 50%; transform: translateY(-50%); color: var(--nf-gold); font-size: 0.56rem; }
        .maint-footer { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-size: 1rem; color: var(--nf-text-faint); }
        @keyframes maint-in { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes maint-pulse {
            0% { box-shadow: 0 0 0 0 rgba(216, 178, 106, 0.6); }
            70% { box-shadow: 0 0 0 10px rgba(216, 178, 106, 0); }
            100% { box-shadow: 0 0 0 0 rgba(216, 178, 106, 0); }
        }
        @media (max-width: 600px) {
            .maint-card { padding: 34px 22px 28px; }
            .maint-card h1 { font-size: 1.65rem; }
            .maint-message { font-size: 1.1rem; }
            .maint-status-text { font-size: 0.7rem; letter-spacing: 0.12em; }
        }
        @media (prefers-reduced-motion: reduce) {
            .maint-card { animation: none; }
            .maint-dot { animation: none; }
        }
    </style>
</head>
<body>
    <main class="maint-card">
        <img src="graphic/index/noblewars.png" alt="Noble Wars" class="maint-logo" width="76" height="76">
        <span class="maint-kicker">⚜ Edicto Real ⚜</span>
        <h1>Em Manutenção</h1>
        <div class="maint-divider"><span>❖</span></div>
        <p class="maint-message">
            Os nossos <strong>ferreiros e engenheiros</strong> estão a trabalhar para melhorar o reino. O acesso encontra-se <strong>temporariamente suspenso</strong>.
        </p>
        <div class="maint-status">
            <span class="maint-status-label">Estado do Reino</span>
            <span class="maint-status-indicator">
                <span class="maint-dot" aria-hidden="true"></span>
                <span class="maint-status-text">Manutenção em Curso</span>
            </span>
        </div>
        <ul class="maint-list">
            <li>As terras estão a ser restauradas</li>
            <li>Novas fortificações estão a ser erguidas</li>
            <li>Regressaremos em breve, nobre viajante</li>
        </ul>
        <p class="maint-footer">— Agradecemos a vossa paciência e lealdade —</p>
    </main>
</body>
</html>
