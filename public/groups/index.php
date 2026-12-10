<?php
require __DIR__ . '/../../src/bootstrap.php';

render_game_page('groups', function () { ?>
      <div id="found" class="found"></div>
      <p id="feedback" class="feedback" aria-live="polite"></p>
      <div id="tiles" class="tiles" role="group" aria-label="<?= e(t('groups.aria')) ?>"></div>
      <div class="controls" id="controls">
        <span id="lives" class="lives"></span>
        <button type="button" id="mix" class="small"><?= e(t('groups.mix')) ?></button>
        <button type="button" id="clear" class="small"><?= e(t('groups.clear')) ?></button>
        <button type="button" id="send" class="send"><?= e(t('groups.send')) ?></button>
      </div>
<?php });
