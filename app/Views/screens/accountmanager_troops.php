<?php
/**
 * Account Manager - Troops Mode
 * Embeds the newer mass recruit page (same as screen=train&mode=mass).
 */
$mass_view = NOBLEWARS_APP_DIR . '/Views/screens/train_mass.php';
if (file_exists($mass_view)) {
    include $mass_view;
}
