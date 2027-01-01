<?php
// AJAX endpoint to get research queue HTML
// Returns only the research queue table HTML for partial page updates

if (is_file(__DIR__ . '/../session_boot.php')) { require_once __DIR__ . '/../session_boot.php'; }
if (function_exists('noblewars_start_session')) { noblewars_start_session(); } else { session_start(); }
session_write_close();

require_once __DIR__ . '/../../app/bootstrap_ajax.php';

// Load config
require_once(__DIR__ . '/../configs/config.php');
require_once(__DIR__ . '/../modelo/lib/world_constants.php');
require_once(__DIR__ . '/../modelo/lib/config.php');

// Language support
\CoreFetcher::load('Helpers/language_helper.php');
init_locale();

use App\Core\Database;
use App\Models\SessionModel;
use App\Models\UnitsLibrary;

// Check session
// Session cookie is dynamic: 'session_<world>' (set by set_session_cookie())
$server = get_active_world();
$worldDb = get_world_db_name($server);
$villageId = isset($_GET['village']) ? (int)$_GET['village'] : 0;

if (!$villageId) {
    echo '';
    exit;
}

$sessionCookieValue = $_COOKIE['session_' . $server]
    ?? $_COOKIE['session']
    ?? null;

if (!$sessionCookieValue) {
    echo '';
    exit;
}

$sessionModel = new SessionModel($worldDb);
$session = $sessionModel->checkSession($sessionCookieValue);

if (!$session) {
    echo '';
    exit;
}

$db = Database::getInstance($worldDb, get_world_db_host(get_active_world()), get_world_db_user(get_active_world()), get_world_db_pass(get_active_world()));

// Verify village ownership before returning the queue.
$village = $db->fetch("SELECT id, userid FROM villages WHERE id = ?", [$villageId]);
if (!$village || (int) $village['userid'] !== (int) $session['userid']) {
    http_response_code(403);
    echo '';
    exit;
}

$unitsLib = new UnitsLibrary($worldDb);

// Get research queue
$research_queue = $db->fetchAll(
    "SELECT id, research as unit, end_time, duration FROM research WHERE villageid = ? ORDER BY id",
    [$villageId]
);

// Render shared research queue component (keeps btn-cancel icon and i18n consistent)
$cl_units = $unitsLib;
$queueComponentPath = (defined('NOBLEWARS_APP_DIR') ? NOBLEWARS_APP_DIR : __DIR__ . '/../../app') . '/Views/components/smith_research_queue.php';
if (file_exists($queueComponentPath)) {
    include $queueComponentPath;
}
