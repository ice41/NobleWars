<?php
/*****************************************/
/*     ATIVAR.PHP - CONTROLLER          */
/*     Ativação de Conta                */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';

// Carregar configurações
require_once(__DIR__ . '/configs/config.php');

// Conexão MySQLi
$conn = new mysqli($conf['db_host'], $conf['db_user'], $conf['db_pass'], $conf['db_name']);

// Verificar conexão
if ($conn->connect_error) {
    die(__('stats.config_load_error') . " (Activation DB)");
}
$conn->set_charset("utf8");

$error = '';
$success = '';
$activated = false;

// Main Activation Logic
$action = $_REQUEST['action'] ?? $_REQUEST['akcja'] ?? '';
$inputUser = $_REQUEST['user'] ?? '';
$inputCode = $_REQUEST['code'] ?? $_REQUEST['kod'] ?? $_REQUEST['password'] ?? '';
$_REQUEST['code'] = $inputCode;

if (($action === 'activate' || $action === 'aktywuj' || (!empty($inputUser) && !empty($inputCode) && isset($_GET['user']))) && !empty($inputUser) && !empty($inputCode)) {

    $user = $conn->real_escape_string($inputUser);
    $code = $conn->real_escape_string($inputCode);

    $checkQuery = "SELECT id, activated, kod FROM conta WHERE nazwa = '$user' LIMIT 1";
    $result = $conn->query($checkQuery);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ((int) ($row['activated'] ?? 0) === 1) {
            $error = __('public.activation.already_activated');
            $activated = true;
        } elseif (trim($row['kod']) !== trim($inputCode)) {
            $error = __('public.activation.invalid_code');
        } else {
            $update = $conn->query("UPDATE conta SET activated = '1' WHERE id = '" . $row['id'] . "'");

            if ($update) {
                $success = __('public.activation.success');
                $activated = true;
            } else {
                $error = __('public.activation.technical_error');
            }
        }
    } else {
        $error = __('public.activation.user_not_found');
    }
}

$conn->close();

// Determinar tema atual
$current_theme = $conf['index_theme'] ?? 'classic';

// Carregar a vista correspondente
if ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/ativar_modern.php';
} else {
    include __DIR__ . '/../app/Views/ativar_classic.php';
}