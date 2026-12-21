<?php
/**
 * TEMA MODERNO MEDIEVAL - Quadro de Honra
 * O layout moderno alinhado com a página index_modern.php
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \__('screens.hall_of_fame.title', ['world' => htmlspecialchars($world)]) ?></title>
    <link rel="shortcut icon" href="graphic/icons/nwfavicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/modern.css">
</head>
<body class="modern-page modern-hall-of-fame">

    <nav class="navbar">
        <a href="index.php" class="logo"><img width="80" height="80" src="graphic/index/noblewars.png" alt="Noblewars Logo" ></a>
        <div class="nav-links">
            <?php
            $links = [
                'index.php' => \__('public.index.title'),
                'rules.php' => \__('public.rules.title'),
                'team.php' => \__('public.team.title'),
                'hall_of_fame.php' => 'Hall da Fama',
                'world_info.php' => \__('public.world_info.title'),
                'help.php' => \__('public.help.title'),
            ];
            foreach ($links as $url => $name): ?>
                <a href="<?= $url ?>"><?= $name ?></a>
            <?php endforeach; ?>
            <div style="margin-left: 20px; display: inline-block; vertical-align: middle;">
                <?php include __DIR__ . '/components/language_selector_public.php'; ?>
            </div>
        </div>
    </nav>

    <div class="main-container">
        
        <div class="hero-text">
            <h1><?= \__('screens.hall_of_fame.title', ['world' => htmlspecialchars($world)]) ?></h1>
            
            <?php if (empty($top_players) && empty($top_tribe) && empty($achievements['conqueror'])): ?>
                <div class="hof-section text-center"  style="padding: 50px;">
                    <h2><i class="fas fa-ghost"></i> Ainda sem registos para o Mundo <?= htmlspecialchars($world) ?></h2>
                </div>
            <?php else: ?>
                <div class="hof-grid">
                    <div class="hof-card">
                        <h3><i class="fas fa-crown"  style="color: var(--medieval-gold);"></i> <?= \__('screens.hall_of_fame.top_players') ?></h3>
                        <?php if (!empty($top_players)): ?>
                            <table class="hof-table">
                                <tr><th>Pos</th><th>Nome</th><th class="text-right">Pontos</th></tr>
                                <?php $pos = 1; foreach ($top_players as $player): ?>
                                    <tr>
                                        <td><span class="hof-rank"><?= $pos++ ?></span></td>
                                        <td><a href="guest.php?world=<?= htmlspecialchars($world) ?>&screen=info_player&id=<?= $player['id'] ?>"><?= htmlspecialchars($player['username']) ?></a></td>
                                        <td class="text-right"><?= number_format($player['points'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php else: ?>
                            <p  class="text-center" style="opacity:0.7;"><?= \__('screens.hall_of_fame.no_data') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="hof-card">
                        <h3><i class="fas fa-shield-alt"  style="color: var(--medieval-gold);"></i> <?= \__('screens.hall_of_fame.top_tribes') ?></h3>
                        <?php if (!empty($top_tribes)): ?>
                            <table class="hof-table">
                                <tr><th>Pos</th><th>Nome</th><th class="text-center">Membros</th><th class="text-right">Pontos</th></tr>
                                <?php $pos = 1; foreach ($top_tribes as $tribe): ?>
                                    <tr>
                                        <td><span class="hof-rank"><?= $pos++ ?></span></td>
                                        <td><a href="guest.php?world=<?= htmlspecialchars($world) ?>&screen=info_ally&id=<?= $tribe['id'] ?>"><?= htmlspecialchars($tribe['name']) ?> (<?= htmlspecialchars($tribe['tag']) ?>)</a></td>
                                        <td class="text-center"><?= number_format($tribe['members_count'], 0, ',', '.') ?></td>
                                        <td class="text-right"><?= number_format($tribe['points'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php else: ?>
                            <p  class="text-center" style="opacity:0.7;"><?= \__('screens.hall_of_fame.no_data') ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="hof-section mt-20" >
                    <h2><i class="fas fa-scroll"></i> Marcos Históricos</h2>
                    
                    <div class="hof-grid">
                        <?php foreach ($achievements as $category => $catData): ?>
                            <div class="hof-card">
                                <h3><i class="fas fa-trophy"  style="color: var(--medieval-gold);"></i> <?= htmlspecialchars($catData['title']) ?></h3>
                                <div  style="display: flex; flex-direction: column; gap: 15px;">
                                    <?php foreach ($catData['items'] as $ach): ?>
                                        <div  style="display: flex; align-items: center; gap: 15px; border-bottom: 1px dashed rgba(255,255,255,0.1); padding-bottom: 10px;">
                                            <div  style="width: 50px; height: 50px; flex-shrink: 0; background: rgba(0,0,0,0.3); border-radius: 8px; border: 1px solid var(--medieval-gold); display: flex; align-items: center; justify-content: center;">
                                                <img src="<?= $ach['image'] ?>" alt="" style="max-width: 40px; max-height: 40px;">
                                            </div>
                                            <div>
                                                <div  style="font-size: 13px; color: #ccc;"><?= htmlspecialchars($ach['label']) ?></div>
                                                <div  class="bold" style="font-size: 15px; color: #fff;"><?= htmlspecialchars($ach['winner']) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if (!empty($daily_awards)): ?>
                            <div class="hof-card">
                                <h3><i class="fas fa-medal"  style="color: var(--medieval-gold);"></i> Metas Diárias</h3>
                                <div  style="display: flex; flex-direction: column; gap: 15px;">
                                    <?php foreach ($daily_awards as $ach): ?>
                                        <div  style="display: flex; align-items: center; gap: 15px; border-bottom: 1px dashed rgba(255,255,255,0.1); padding-bottom: 10px;">
                                            <div  style="width: 50px; height: 50px; flex-shrink: 0; background: rgba(0,0,0,0.3); border-radius: 8px; border: 1px solid var(--medieval-gold); display: flex; align-items: center; justify-content: center;">
                                                <img src="<?= $ach['image'] ?>" alt="" style="max-width: 40px; max-height: 40px;">
                                            </div>
                                            <div>
                                                <div  style="font-size: 13px; color: #ccc;"><?= htmlspecialchars($ach['name']) ?></div>
                                                <div  class="bold" style="font-size: 15px; color: #fff;"><?= htmlspecialchars($ach['winner']) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <div class="login-block">
            <h2><?= \__('screens.hall_of_fame.select_world') ?></h2>
            <div class="world-scroll">
                <?php foreach ($worlds_list as $w): ?>
                    <a href="hall_of_fame.php?world=<?= $w['id'] ?>" 
                    class="medieval-button <?= $world === $w['id'] ? 'active' : '' ?> <?= $w['is_closed'] ? 'closed' : '' ?>">
                        <?= $w['name'] ?>
                        <?php if ($w['is_closed']): ?>
                            <span class="closed-icon">🔒 Fechado</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div  class="text-center" style="margin-top: 30px;">
            <a href="index.php"  class="bold" style="color: var(--medieval-gold); text-decoration: none;">
                <i class="fas fa-arrow-left"></i> <?= \__('public.team.back_to_home') ?>
            </a>
        </div>                    
    </div>

    <?php include __DIR__ . '/components/footer_modern.php'; ?>

    <?php include __DIR__ . '/components/cookie_banner.php'; ?>

</body>
</html>