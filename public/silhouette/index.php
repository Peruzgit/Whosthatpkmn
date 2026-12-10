<?php
require __DIR__ . '/../../src/bootstrap.php';

render_game_page('silhouette', function () { ?>
      <div class="stage">
        <img id="shadow" alt="<?= e(t('silhouette.alt')) ?>" width="360" height="360">
      </div>
      <div class="search" id="searchBox">
        <input id="guess" type="text" placeholder="<?= e(t('silhouette.placeholder')) ?>" autocomplete="off" spellcheck="false" aria-label="<?= e(t('game.name_aria')) ?>">
        <ul id="suggestions" role="listbox"></ul>
      </div>
      <ul id="tried" class="tried"></ul>
<?php }, ['names' => true]);
