<?php
/**
 * Account Manager - Research Mode
 * Embeds the newer mass research page (same as screen=smith&mode=mass_research).
 */
$mass_view = NOBLEWARS_APP_DIR . '/Views/screens/smith_mass_research.php';
if (file_exists($mass_view)) {
    include $mass_view;
}
