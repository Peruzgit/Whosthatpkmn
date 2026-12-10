<?php
require __DIR__ . '/../../src/bootstrap.php';

render_game_page('effective', function () { ?>
      <div id="progress" class="progress"></div>
      <p id="feedback" class="feedback" aria-live="polite"></p>
      <div id="question" class="question">
        <p class="move"><?= e(t('effective.move')) ?> <span id="attack" class="type"></span></p>
        <p class="versus"><?= e(t('effective.versus')) ?></p>
        <div class="target">
          <img id="target" alt="" width="96" height="96">
          <b id="targetName"></b>
        </div>
        <div id="answers" class="answers" role="group" aria-label="<?= e(t('effective.answers_aria')) ?>"></div>
      </div>
<?php });
