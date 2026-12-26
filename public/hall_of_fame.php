<?php
// Errors suppressed in production
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

/*****************************************/
/*     HALL_OF_FAME.PHP                 */
/*     QUADRO DE HONRA                  */
/*****************************************/

require_once __DIR__ . '/../app/bootstrap_public.php';

// A classe HallOfFameScreen vem do core (autoloader do CoreFetcher).
// Nao requerer o ficheiro diretamente: no host o core nao esta em app/Controllers.

$world = $_GET['world'] ?? '1';
if (!is_string($world) || !preg_match('/^[a-zA-Z0-9_-]{1,32}$/', $world)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    die('Parâmetro world inválido.');
}
if (!is_file(__DIR__ . '/../app/Config/Worlds/' . $world . '.php')) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    die('Mundo não encontrado.');
}

try {
    $controller = new \App\Controllers\Screens\HallOfFameScreen($world);
    echo $controller->render();
} catch (Exception $e) {
    // Mostrar o erro real
    echo "<h1>ERRO DETETADO</h1>";
    // echo "<pre>";
    // echo "Mensagem: " . $e->getMessage() . "\n";
    // echo "Ficheiro: " . $e->getFile() . "\n";
    // echo "Linha: " . $e->getLine() . "\n";
    // echo "\nStack Trace:\n" . $e->getTraceAsString() . "\n";
    // echo "</pre>";
    exit;
}