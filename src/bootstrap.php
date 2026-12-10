<?php
// Included first by every PHP file in public/: loads settings, classes and the player's session.

define('ROOT_DIR', dirname(__DIR__));
define('PUBLIC_DIR', ROOT_DIR . '/public');

require ROOT_DIR . '/src/config.php';

// Classes are loaded automatically from src/ and src/games/ the first time they are used.
spl_autoload_register(function (string $class) {
    foreach (['/src/', '/src/games/'] as $dir) {
        $file = ROOT_DIR . $dir . $class . '.php';
        if (is_file($file)) { require $file; return; }
    }
});

// --- Session: where each player's games and statistics live (on the server, not in the browser).
// Kept for a year in storage/sessions, so daily streaks survive closing the browser.
const SESSION_LIFETIME = 365 * 24 * 3600;
ini_set('session.save_path', ROOT_DIR . '/storage/sessions');
ini_set('session.gc_maxlifetime', (string) SESSION_LIFETIME);
// Once every ~1000 sessions opened, PHP deletes the files of players who have not played for a year
// (some servers turn this off by default; the privacy page promises it).
ini_set('session.gc_probability', '1');
ini_set('session.gc_divisor', '1000');
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'httponly' => true,                       // JavaScript cannot read the cookie
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('wtp');

/**
 * Opens the player's session. Pages call it only if the player already has the cookie (to show
 * their stats); the API calls it always. So a visit that does not play creates no file on the server.
 */
function start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}
if (isset($_COOKIE[session_name()])) start_session();

// --- Language: the "lang" cookie (set by the flag menu), otherwise the first of the browser's languages we have.
define('LANGS', array_filter(LANGUAGES, fn ($code) => is_file(ROOT_DIR . "/src/lang/$code.php"), ARRAY_FILTER_USE_KEY));
define('LANG', (function () {
    $c = $_COOKIE['lang'] ?? '';
    if (isset(LANGS[$c])) return $c;
    // "it-IT,it;q=0.9,en;q=0.8" -> it, it, en: the browser lists them in order of preference
    foreach (explode(',', strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $part) {
        $code = substr(trim($part), 0, 2);
        if (isset(LANGS[$code])) return $code;
    }
    return 'en';
})());

/** Text in the current language: t('game.daily'), t('js.tries', ['n' => 3]). */
function t(string $key, array $vars = []): string
{
    static $texts = null;
    $texts ??= require ROOT_DIR . '/src/lang/' . LANG . '.php';
    $s = $texts[$key] ?? $key;
    foreach ($vars as $k => $v) $s = str_replace('{' . $k . '}', (string) $v, $s);
    return $s;
}

/** The texts the browser needs (keys starting with "js."), without the prefix. */
function js_texts(): array
{
    $texts = require ROOT_DIR . '/src/lang/' . LANG . '.php';
    $out = [];
    foreach ($texts as $k => $v) if (str_starts_with($k, 'js.')) $out[substr($k, 3)] = $v;
    return $out;
}

function game_title(string $slug): string { return t("games.$slug.title"); }

/** The site's address as the visitor sees it, e.g. "https://pkdle.ddev.site" (needed for link previews). */
function site_url(): string
{
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $host = preg_replace('/[^a-z0-9.:-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Escape text for HTML output. */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL of a file in public/assets, with a version so browsers reload it after changes. */
function asset(string $path): string
{
    $file = PUBLIC_DIR . '/assets/' . $path;
    return '/assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Render a page: $page = ['title', 'active', 'css' => [], 'js' => [], 'names' => bool], $body prints the content. */
function render_page(array $page, callable $body): void
{
    $page += ['title' => null, 'active' => null, 'css' => [], 'js' => [], 'names' => false, 'status' => 200, 'noindex' => false];
    http_response_code($page['status']);
    require ROOT_DIR . '/src/layout/header.php';
    $body();
    require ROOT_DIR . '/src/layout/footer.php';
}

/** Render a minigame page: shared toolbar, hints and help (from "help.<slug>") around the game's own HTML. */
function render_game_page(string $slug, callable $board, array $extra = []): void
{
    $page = $extra + [
        'title'  => game_title($slug),
        'active' => $slug,
        'css'    => ["css/game.css", "css/$slug.css"],
        'js'     => ["js/$slug.js"],
    ];
    render_page($page, function () use ($slug, $board) {
        require ROOT_DIR . '/src/layout/game.php';
    });
}
