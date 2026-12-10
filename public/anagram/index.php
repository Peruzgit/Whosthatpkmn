<?php
require __DIR__ . '/../../src/bootstrap.php';

// No 'names' here: suggesting names while typing would solve the anagram for the player.
render_game_page('anagram', function () { ?>
      <div class="tiles-wrap">
        <div id="tiles" class="tiles" aria-label="<?= e(t('anagram.letters_aria')) ?>"></div>
        <button type="button" id="shuffle" class="small"><?= e(t('anagram.shuffle')) ?></button>
      </div>
      <form class="answer" id="answerForm" autocomplete="off">
        <input id="guess" type="text" placeholder="<?= e(t('anagram.placeholder')) ?>" spellcheck="false" aria-label="<?= e(t('game.name_aria')) ?>">
        <button type="submit"><?= e(t('anagram.try')) ?></button>
      </form>
      <ul id="tried" class="tried"></ul>
<?php });
