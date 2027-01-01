<?php
require_once __DIR__ . '/../app/bootstrap_public.php';
require_once(__DIR__ . '/configs/config.php');

// Utilizador com sessão (para a barra superior)
$user_info = null;
$can_log = true;
if (!empty($_SESSION['user_id'])) {
    $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], $conf['db_pass'], (\App\Core\Database::getGlobalDbName()));
    if (!$conn) {
        $conn = @mysqli_connect($conf['db_host'], $conf['db_user'], '', (\App\Core\Database::getGlobalDbName()));
    }
    if ($conn) {
        mysqli_query($conn, "SET SESSION sql_mode = ''");
        mysqli_set_charset($conn, 'utf8');
        $uid = (int)$_SESSION['user_id'];
        $res = mysqli_query($conn, "SELECT id, name, banned, activated FROM conta WHERE id = $uid LIMIT 1");
        $row = $res ? mysqli_fetch_assoc($res) : null;
        if ($row && (int)($row['banned'] ?? 0) === 0 && (string)($row['activated'] ?? '') === '1') {
            $user_info = $row;
            $can_log = false;
        }
        mysqli_close($conn);
    }
}

$links = [
    'index.php' => __('public.index.title'),
    'rules.php' => __('public.rules.title'),
    'team.php' => __('public.team.title'),
    'hall_of_fame.php' => __('public.hall_of_fame.title'),
    'world_info.php' => __('public.world_info.title'),
    'help.php' => __('public.help.title'),
];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// WorldVoteHelper vem do core (autoloader do CoreFetcher).
$voteHelper = new \App\Helpers\WorldVoteHelper();

$flash = $_SESSION['vote_flash'] ?? null;
unset($_SESSION['vote_flash']);

// Registar voto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'vote') {
    $back = 'vote.php';
    if (empty($user_info)) {
        $_SESSION['vote_flash'] = ['ok' => false, 'msg' => __('newgen.vote.flash_login')];
        header('Location: ' . $back);
        exit;
    }
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token'])) {
        $_SESSION['vote_flash'] = ['ok' => false, 'msg' => __('newgen.vote.flash_csrf')];
        header('Location: ' . $back);
        exit;
    }
    $questionKey = (string)($_POST['question_key'] ?? '');
    $optionId = (int)($_POST['option_id'] ?? 0);
    if ($voteHelper->castVote((int)$user_info['id'], $questionKey, $optionId)) {
        $_SESSION['vote_flash'] = ['ok' => true, 'msg' => __('newgen.vote.flash_voted')];
    } else {
        $_SESSION['vote_flash'] = ['ok' => false, 'msg' => __('newgen.vote.flash_invalid')];
    }
    header('Location: ' . $back);
    exit;
}

$voteData = require __DIR__ . '/../app/Config/vote.php';
$pollMeta = $voteData['polls'][0] ?? ['title' => 'Votação', 'description' => ''];

$questions = $voteHelper->getQuestions(!empty($user_info) ? (int)$user_info['id'] : null);
$totalVoters = $voteHelper->totalVoters();
$lastReset = $voteHelper->lastReset();

$current_theme = $conf['index_theme'] ?? 'classic';
if ($current_theme === 'modern') {
    include __DIR__ . '/../app/Views/vote_modern.php';
} elseif ($current_theme === 'classic') {
    include __DIR__ . '/../app/Views/vote_classic.php';
} else {
    include __DIR__ . '/../app/Views/vote_newgen.php';
}
