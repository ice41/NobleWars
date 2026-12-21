<?php
/**
 * TEMA MODERN — Rodapé comum (paginas *_modern.php)
 * Mesmos links do footer_newgen.php, no estilo do tema modern.
 * O selector de idioma já está na navbar das páginas modern, por isso não é repetido aqui.
 */
$mf_footer_discord = $nw_discord ?? 'https://discord.gg/CxTTt5F6Gj';
?>
    <footer class="mf-footer">
        <div class="mf-footer-inner">
            <div class="mf-footer-brand">
                <a href="index.php" class="mf-brand">NobleWars</a>
                <p>&copy; <?= date('Y') ?> NoblesWars - by Ice41</p>
            </div>

            <div>
                <h4><?= htmlspecialchars(__('newgen.nav.game')) ?></h4>
                <ul>
                    <li><a href="world_info.php"><?= htmlspecialchars(__('public.world_info.title')) ?></a></li>
                    <li><a href="rules.php"><?= htmlspecialchars(__('public.rules.title')) ?></a></li>
                    <li><a href="hall_of_fame.php"><?= htmlspecialchars(__('public.hall_of_fame.title')) ?></a></li>
                </ul>
            </div>

            <div>
                <h4><?= htmlspecialchars(__('newgen.nav.rankings')) ?></h4>
                <ul>
                    <li><a href="statistics.php"><?= htmlspecialchars(__('newgen.nav.stats')) ?></a></li>
                    <li><a href="vote.php"><?= htmlspecialchars(__('newgen.nav.vote')) ?></a></li>
                </ul>
            </div>

            <div>
                <h4><?= htmlspecialchars(__('newgen.nav.community')) ?></h4>
                <ul>
                    <li><a href="<?= htmlspecialchars($mf_footer_discord) ?>" target="_blank" rel="noopener">Discord</a></li>
                    <li><a href="help.php"><?= htmlspecialchars(__('public.help.title')) ?></a></li>
                </ul>
            </div>

            <div>
                <h4><?= htmlspecialchars(__('newgen.nav.account')) ?></h4>
                <ul>
                    <li><a href="team.php"><?= htmlspecialchars(__('public.team.title')) ?></a></li>
                    <li><a href="panel.php"><?= htmlspecialchars(__('newgen.nav.account')) ?></a></li>
                    <li><a href="shop.php"><?= htmlspecialchars(__('newgen.nav.donate')) ?></a></li>
                </ul>
            </div>
        </div>

        <!-- <div class="mf-footer-bottom">
            <span>&copy; <?= date('Y') ?> NobleWars</span>
            <span><a href="privacy.php"><?= htmlspecialchars(__('newgen.nav.privacy')) ?></a></span>
        </div> -->
    </footer>
