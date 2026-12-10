<?php
require __DIR__ . '/../../src/bootstrap.php';

// Date of the last change to this page's texts: update it when you change "privacy.body".
const PRIVACY_UPDATED = '2026-12-10';

render_page(['title' => t('privacy.title')], function () { ?>
  <article class="page">
    <h1><?= e(t('privacy.title')) ?></h1>
<?php
    // "10 dicembre 2026" in the page's language; the intl extension is missing on some hosts, then "10/12/2026".
    $date = class_exists('IntlDateFormatter')
        ? (new IntlDateFormatter(LANG, IntlDateFormatter::LONG, IntlDateFormatter::NONE))->format(new DateTime(PRIVACY_UPDATED))
        : date('d/m/Y', strtotime(PRIVACY_UPDATED));
?>
    <p class="updated"><?= e(t('privacy.updated', ['date' => $date])) ?></p>
    <?= t('privacy.body') /* HTML written by us in src/lang/*.php */ ?>
  </article>
<?php });
