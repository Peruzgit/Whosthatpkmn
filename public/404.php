<?php
// "Page not found". Shown by public/index.php for unknown addresses (nginx/ddev)
// and by Apache through "ErrorDocument 404" in public/.htaccess (hosting).
require_once __DIR__ . '/../src/bootstrap.php';

render_page(['title' => t('notfound.title'), 'status' => 404], function () { ?>
  <section class="notfound">
    <p class="big">404</p>
    <img src="<?= asset('sprites/' . random_int(1, 649) . '.png') ?>" alt="" width="96" height="96">
    <h1><?= e(t('notfound.title')) ?></h1>
    <p><?= e(t('notfound.text')) ?></p>
    <a class="btn" href="/"><?= e(t('notfound.home')) ?></a>
  </section>
<?php });
