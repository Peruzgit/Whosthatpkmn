<?php
require __DIR__ . '/../../src/bootstrap.php';

render_game_page('grid', function () { ?>
      <p id="lastMsg" class="last-msg" aria-live="polite"></p>
      <div id="grid" class="grid" aria-label="<?= e(t('grid.aria')) ?>"></div>

      <dialog id="pick" class="pick">
        <h2 id="pickTitle"></h2>
        <div class="search">
          <input id="guess" type="text" placeholder="<?= e(t('classic.placeholder')) ?>" autocomplete="off" spellcheck="false" aria-label="<?= e(t('game.name_aria')) ?>">
          <ul id="suggestions" role="listbox"></ul>
        </div>
        <form method="dialog"><button><?= e(t('grid.cancel')) ?></button></form>
      </dialog>
<?php }, ['names' => true]);
