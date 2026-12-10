<?php
/**
 * Picture of a round's secret Pokémon, without its id in the address:
 *   /api/picture.php?game=silhouette&mode=daily&kind=silhouette     black silhouette (zoomed as the game says)
 *   /api/picture.php?game=silhouette&mode=daily&kind=artwork        colour artwork, only when the round is over
 * The game decides whether the picture may be shown yet (Game::picture()) and how zoomed in (Game::zoom()).
 * Everything is made here from data/artwork, which the browser cannot reach.
 */
require __DIR__ . '/../../src/bootstrap.php';
start_session();

$game = Play::game((string) ($_GET['game'] ?? ''));
$mode = (string) ($_GET['mode'] ?? '');
$kind = (string) ($_GET['kind'] ?? '');
if (!$game || !in_array($mode, Play::MODES, true)) { http_response_code(404); exit; }

$round = Play::round($game, $mode);
$id = $game->picture($round, $kind);
if ($id === null) { http_response_code(403); exit; }

header('Cache-Control: private, max-age=86400');

if ($kind === 'artwork') {
    Picture::send(Picture::artwork($id));
}
$view = Picture::view($id, $game->zoom($round), $round['id']);
Picture::send(Picture::crop(Picture::silhouette($id), $view));
