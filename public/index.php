<?php
require __DIR__ . '/../src/bootstrap.php';

// On ddev (nginx) every unknown address ends up here: show "page not found" instead of the home page.
if (!in_array(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'), ['/', '/index.php'], true)) {
    require __DIR__ . '/404.php';
    exit;
}

// Today's progress for every playable game (read from the player's session).
$cards = [];
$done = 0;
foreach (GAMES as $slug => $g) {
    if (!$g['enabled']) { $cards[] = ['slug' => $slug, 'g' => $g, 'enabled' => false]; continue; }
    $round = Play::peekDaily($slug);
    $status = $round['status'] ?? 'new';
    if (in_array($status, ['won', 'lost'])) $done++;
    $cards[] = [
        'slug' => $slug, 'g' => $g, 'enabled' => true, 'status' => $status,
        'tries' => $round['tries'] ?? 0,
        'daily' => Stats::get(Play::game($slug), 'daily'),
    ];
}
$playable = count(array_filter($cards, fn ($c) => $c['enabled']));

render_page(['css' => ['css/home.css']], function () use ($cards, $done, $playable) { ?>
  <section class="today">
    <h2><?= e(t('home.today')) ?></h2>
    <div class="meter" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $playable ?>" aria-valuenow="<?= $done ?>">
      <span style="width:<?= $playable ? round($done / $playable * 100) : 0 ?>%"></span>
    </div>
    <p><?= e(t('home.done', ['done' => $done, 'total' => $playable])) ?><?= $done === $playable && $playable ? e(t('home.all_done')) : '' ?></p>
  </section>

  <section class="game-list">
<?php foreach ($cards as $c): $g = $c['g']; ?>
<?php if (!$c['enabled']): ?>
    <div class="game-card soon">
      <h3><?= e(game_title($c['slug'])) ?></h3>
      <p><?= e(t("games.{$c['slug']}.desc")) ?></p>
      <span class="badge"><?= e(t('home.soon')) ?></span>
    </div>
<?php else:
    $d = $c['daily'];
    $badge = match ($c['status']) {
        'won'  => ['done', $c['tries'] === 1 ? t('home.badge_won_1') : t('home.badge_won_n', ['n' => $c['tries']])],
        'lost' => ['lost', t('home.badge_lost')],
        'playing' => $c['tries'] ? ['doing', t('home.badge_doing')] : ['todo', t('home.badge_todo')],
        default => ['todo', t('home.badge_todo')],
    }; ?>
    <a class="game-card" href="/<?= e($c['slug']) ?>/">
      <h3><?= e(game_title($c['slug'])) ?></h3>
      <p><?= e(t("games.{$c['slug']}.desc")) ?></p>
      <span class="badge <?= $badge[0] ?>"><?= e($badge[1]) ?></span>
      <dl class="mini-stats">
        <div><dt><?= e(t('home.streak')) ?></dt><dd><?= $d['streak'] ?></dd></div>
        <div><dt><?= e(t('home.best_streak')) ?></dt><dd><?= $d['best_streak'] ?></dd></div>
        <div><dt><?= e(t('home.average')) ?></dt><dd><?= $d['average'] === null ? '–' : e(Labels::number($d['average'])) ?></dd></div>
        <div><dt><?= e(t('home.record')) ?></dt><dd><?= $d['best'] ?? '–' ?></dd></div>
      </dl>
    </a>
<?php endif; ?>
<?php endforeach; ?>
  </section>
<?php });
