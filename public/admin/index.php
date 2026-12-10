<?php
/**
 * Private page with the site's statistics (only for the owner, in Italian).
 * The password is set with:  ddev exec php tools/admin_password.php
 * and lives (as a hash, never in clear) in storage/admin.hash.
 */
require __DIR__ . '/../../src/bootstrap.php';
start_session();
header('Cache-Control: no-store');

const HASH_FILE = ROOT_DIR . '/storage/admin.hash';
$hash = is_file(HASH_FILE) ? trim((string) file_get_contents(HASH_FILE)) : '';
$error = null;

if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header('Location: /admin/');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($hash !== '' && password_verify((string) ($_POST['password'] ?? ''), $hash)) {
        session_regenerate_id(true);       // new session code after logging in
        $_SESSION['admin'] = true;
        header('Location: /admin/');
        exit;
    }
    sleep(2);                              // slows down anyone trying passwords at random
    $error = 'Password sbagliata.';
}

$page = ['title' => 'Statistiche', 'css' => ['css/admin.css'], 'noindex' => true];

// --- Not logged in: login form (or instructions if no password was set yet)
if (empty($_SESSION['admin'])) {
    render_page($page, function () use ($hash, $error) { ?>
  <section class="admin-login">
    <h1>Statistiche del sito</h1>
<?php if ($hash === ''): ?>
    <p>Password non ancora impostata. Sul PC esegui <code>ddev exec php tools/admin_password.php</code>,
       poi carica <code>storage/admin.hash</code> sul server.</p>
<?php else: ?>
    <form method="post">
      <input type="password" name="password" placeholder="Password" autocomplete="current-password" required autofocus>
      <button>Entra</button>
    </form>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<?php endif; ?>
  </section>
<?php });
    exit;
}

// --- Logged in: read the counters of the chosen period
$days = in_array((int) ($_GET['days'] ?? 30), [7, 30, 90], true) ? (int) ($_GET['days'] ?? 30) : 30;
$rows = [];
$totals = [];
foreach (GAMES as $slug => $_) $totals[$slug] = ['daily' => [], 'practice' => []];
for ($i = 0; $i < $days; $i++) {
    $date = date('Y-m-d', strtotime("-$i day"));
    $d = Analytics::day($date);
    $row = ['date' => $date, 'players' => count($d['players'] ?? []), 'played' => 0, 'daily_won' => 0];
    foreach ($d['games'] ?? [] as $slug => $modes) {
        foreach ($modes as $mode => $c) {
            $row['played'] += $c['played'] ?? 0;
            if ($mode === 'daily') $row['daily_won'] += $c['won'] ?? 0;
            foreach (['played', 'won', 'lost', 'score_sum'] as $k) {
                $totals[$slug][$mode][$k] = ($totals[$slug][$mode][$k] ?? 0) + ($c[$k] ?? 0);
            }
        }
    }
    $rows[] = $row;
}
$maxPlayers = max(1, ...array_column($rows, 'players'));
$sum = fn (string $k) => array_sum(array_column($rows, $k));
$avg = fn (array $c) => !empty($c['won']) ? Labels::number(round($c['score_sum'] / $c['won'], 1)) : '–';
$rate = fn (array $c) => ($c['won'] ?? 0) + ($c['lost'] ?? 0) ? round(($c['won'] ?? 0) / (($c['won'] ?? 0) + ($c['lost'] ?? 0)) * 100) . '%' : '–';

render_page($page, function () use ($days, $rows, $totals, $maxPlayers, $sum, $avg, $rate) { ?>
  <section class="admin">
    <div class="admin-head">
      <h1>Statistiche</h1>
      <nav>
<?php foreach ([7, 30, 90] as $n): ?>
        <a href="?days=<?= $n ?>" class="<?= $n === $days ? 'active' : '' ?>"><?= $n ?> giorni</a>
<?php endforeach; ?>
        <a href="?logout=1">Esci</a>
      </nav>
    </div>

    <div class="cards">
      <div><b><?= $rows[0]['players'] ?></b><span>giocatori oggi</span></div>
      <div><b><?= $rows[1]['players'] ?? 0 ?></b><span>giocatori ieri</span></div>
      <div><b><?= $sum('played') ?></b><span>partite in <?= $days ?> giorni</span></div>
      <div><b><?= $sum('players') ?></b><span>giocatori-giorno in <?= $days ?> giorni</span></div>
    </div>

    <h2>Giocatori al giorno</h2>
    <div class="bars" role="img" aria-label="Giocatori al giorno">
<?php foreach (array_reverse($rows) as $r): ?>
      <div title="<?= e(date('d/m', strtotime($r['date']))) ?>: <?= $r['players'] ?> giocatori, <?= $r['played'] ?> partite">
        <span style="height:<?= round($r['players'] / $maxPlayers * 100) ?>%"></span>
      </div>
<?php endforeach; ?>
    </div>

    <h2>Per gioco (ultimi <?= $days ?> giorni)</h2>
    <table>
      <thead>
        <tr><th rowspan="2">Gioco</th><th colspan="3">Giornaliero</th><th colspan="2">Allenamento</th></tr>
        <tr><th>Partite</th><th>Risolte</th><th>Media punteggio</th><th>Partite</th><th>Risolte</th></tr>
      </thead>
      <tbody>
<?php foreach ($totals as $slug => $m): ?>
        <tr>
          <td><?= e(game_title($slug)) ?></td>
          <td><?= $m['daily']['played'] ?? 0 ?></td><td><?= $rate($m['daily']) ?></td><td><?= $avg($m['daily']) ?></td>
          <td><?= $m['practice']['played'] ?? 0 ?></td><td><?= $rate($m['practice']) ?></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>

    <h2>Giorno per giorno</h2>
    <table>
      <thead><tr><th>Data</th><th>Giocatori</th><th>Partite</th><th>Giornalieri risolti</th></tr></thead>
      <tbody>
<?php foreach ($rows as $r): ?>
        <tr><td><?= e(date('d/m/Y', strtotime($r['date']))) ?></td><td><?= $r['players'] ?></td><td><?= $r['played'] ?></td><td><?= $r['daily_won'] ?></td></tr>
<?php endforeach; ?>
      </tbody>
    </table>
    <p class="note">«Giocatori» = browser diversi che hanno dato almeno una risposta quel giorno. Lo stesso giocatore in due
       giorni diversi conta due volte («giocatori-giorno»): per rispetto della privacy i giorni non vengono collegati.
       «Media punteggio» = tentativi (punti per Superefficace, errori per Raggruppa) delle partite risolte.</p>
  </section>
<?php });
