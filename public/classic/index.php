<?php
require __DIR__ . '/../../src/bootstrap.php';

render_game_page('classic', function () { ?>
      <div class="search" id="searchBox">
        <input id="guess" type="text" placeholder="<?= e(t('classic.placeholder')) ?>" autocomplete="off" spellcheck="false" aria-label="<?= e(t('game.name_aria')) ?>">
        <ul id="suggestions" role="listbox"></ul>
      </div>
      <div class="board">
        <div class="row head">
<?php foreach (['pokemon', 'type1', 'type2', 'gen', 'color', 'stage', 'height', 'weight'] as $col): ?>
          <div><?= e(t("classic.col.$col")) ?></div>
<?php endforeach; ?>
        </div>
        <div id="rows"></div>
      </div>
<?php }, ['names' => true]);
