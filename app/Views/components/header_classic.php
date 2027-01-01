<?php
/**
 * TEMA CLÁSSICO — Cabeçalho comum (nav + paladino)
 * Requer: $links
 */
?>
            <div id="header">
                <h1>
                    <a href="index.php" style="background:url(graphic/index/bg-noble2.jpg) no-repeat 100% 0;">
                        <p style="position: absolute; top: -300px">NobleWars - O jogo de browser</p>
                    </a>
                </h1>
                <div class="navigation">
                    <div class="navigation-holder">
                        <div class="navigation-wrapper">
                            <div id="navigation_span">
                                <?php
                                $i = 0;
                                $lcount = count($links);
                                foreach ($links as $link => $value) {
                                    $i++;
                                    echo '<a href="' . $link . '">' . $value . '</a>';
                                    if ($lcount !== $i) {
                                        echo ' - ';
                                    }
                                }
                                ?>
                                <span style="float: right; margin-right: 10px;">
                                    <?php include __DIR__ . '/language_selector_public.php'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="paladin"><img src="graphic/index/bg-ice41.png" alt="" /></span>
            </div>
