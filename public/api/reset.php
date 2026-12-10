<?php
/** POST /api/reset.php — clears the player's statistics (the games in progress stay). */
require __DIR__ . '/../../src/bootstrap.php';
start_session();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
unset($_SESSION['stats']);
header('Content-Type: application/json');
echo '{"ok":true}';
