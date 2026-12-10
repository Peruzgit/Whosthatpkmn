<?php
/**
 * The only door between the browser and the games.
 *
 *   GET  /api/game.php?game=classic&mode=daily            -> state of the round
 *   POST /api/game.php  {"game","mode","action": "answer", "value": ...}
 *                       {"game","mode","action": "new", "options": {...}}   (practice only)
 *                       {"game","mode","action": "reveal", "hint": 0}        (show an unlocked hint)
 *                       {"game","mode","action": "giveup"}
 *
 * The answer is always JSON: the round as Game::publicState() describes it, plus stats.
 */
require __DIR__ . '/../../src/bootstrap.php';
start_session();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(array $data, int $code = 200): never
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$in = $_GET;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?? [];
}

$game = Play::game((string) ($in['game'] ?? ''));
$mode = (string) ($in['mode'] ?? '');
if (!$game || !in_array($mode, Play::MODES, true)) reply(['error' => t('err.unknown_game')], 404);

$round = &Play::round($game, $mode);
$error = null;
$action = $in['action'] ?? 'state';

switch ($action) {
    case 'state':
        break;
    case 'answer':
        if ($round['status'] !== 'playing') { $error = t('err.round_over'); break; }
        $error = $game->answer($round, $in);
        break;
    case 'reveal':
        $error = $game->reveal($round, (int) ($in['hint'] ?? -1));
        break;
    case 'giveup':
        if ($round['status'] === 'playing') $round['status'] = 'lost';
        break;
    case 'new':
        if ($mode !== 'practice') reply(['error' => t('err.practice_only')], 400);
        Play::newPractice($game, (array) ($in['options'] ?? []));
        $round = &Play::round($game, $mode);
        break;
    default:
        reply(['error' => t('err.unknown_action')], 400);
}

// Owner's statistics (page /admin/): a round counts as played at its first valid answer.
if ($action === 'answer' && $error === null && empty($round['counted'])) {
    $round['counted'] = true;
    Analytics::played($game, $mode);
}
if ($round['status'] !== 'playing' && empty($round['recorded'])) Analytics::finished($game, $mode, $round);

if ($round['status'] !== 'playing') Stats::record($game, $mode, $round);

$state = $game->publicState($round, $mode);
if ($state['status'] === 'won') {
    $state['score'] = $game->score($round);
    $state['bucket'] = $game->scoreBucket($state['score']);   // column of the chart to highlight
}

reply($state + [
    'error' => $error,
    'stats' => Stats::get($game, $mode),
    'next_daily_in' => strtotime('tomorrow') - time(),   // seconds until the daily puzzle changes
]);
