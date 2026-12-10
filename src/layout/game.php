<?php
/**
 * Frame shared by every minigame page. Variables from render_game_page():
 *   $slug  the game, $board prints the game's own HTML.
 * The JavaScript in assets/js/common.js fills #status, #result and #hints from the API.
 */
?>
<section id="game" data-game="<?= e($slug) ?>" data-mode="daily">
  <div class="toolbar">
    <button type="button" data-mode="daily" class="mode active"><?= e(t('game.daily')) ?></button>
    <button type="button" data-mode="practice" class="mode"><?= e(t('game.practice')) ?></button>
    <button type="button" id="helpBtn" class="ghost" aria-label="<?= e(t('game.help_aria')) ?>">?</button>
  </div>

  <div class="practice-bar only-practice">
    <div id="practiceOptions"></div>
    <button type="button" id="newRound" class="small"><?= e(t('game.new_round')) ?></button>
  </div>

  <section class="hints" aria-label="<?= e(t('game.hints')) ?>">
    <h2><?= e(t('game.hints')) ?></h2>
    <div id="hints"></div>
  </section>

  <p id="status" class="status" aria-live="polite"></p>
  <div id="result" class="result" hidden></div>

  <div id="board"><?php $board(); ?></div>

  <div class="game-foot">
    <button type="button" id="giveUp" class="small ghost-text"><?= e(t('game.give_up')) ?></button>
  </div>
</section>

<dialog id="help">
  <h2><?= e(t('help.title')) ?></h2>
  <?= t("help.$slug") /* HTML written by us in src/lang/*.php */ ?>
  <form method="dialog"><button><?= e(t('game.got_it')) ?></button></form>
</dialog>
