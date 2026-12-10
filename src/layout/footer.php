<?php /** @var array $page */ ?>
</main>
<footer class="site">
  <p><?= e(t('site.footer')) ?></p>
  <p class="links">
    <a href="<?= e(KOFI_URL) ?>" class="kofi" target="_blank" rel="noopener">☕ <?= e(t('site.kofi')) ?></a>
    <a href="/privacy/" class="privacy-link"><?= e(t('footer.privacy')) ?></a>
  </p>
</footer>

<dialog id="settings" class="settings">
  <h2><?= e(t('settings.title')) ?></h2>
  <div class="setting">
    <label for="setMusic"><?= e(t('settings.music')) ?></label>
    <input type="checkbox" id="setMusic" class="switch">
    <input type="range" id="setMusicVol" min="0" max="100" aria-label="<?= e(t('settings.music_vol')) ?>">
  </div>
  <div class="setting">
    <label for="setSfx"><?= e(t('settings.sfx')) ?></label>
    <input type="checkbox" id="setSfx" class="switch">
    <input type="range" id="setSfxVol" min="0" max="100" aria-label="<?= e(t('settings.sfx_vol')) ?>">
  </div>
  <div class="setting">
    <label for="setAnim"><?= e(t('settings.anim')) ?></label>
    <input type="checkbox" id="setAnim" class="switch">
  </div>
  <div class="setting">
    <label for="setCb"><?= e(t('settings.cb')) ?> <small><?= e(t('settings.cb_note')) ?></small></label>
    <input type="checkbox" id="setCb" class="switch">
  </div>
  <div class="setting">
    <span><?= e(t('settings.stats')) ?></span>
    <button type="button" id="resetStats" class="small"><?= e(t('settings.reset')) ?></button>
  </div>
  <p class="note"><?= e(t('settings.note')) ?></p>
  <form method="dialog"><button><?= e(t('settings.close')) ?></button></form>
</dialog>

<script>
const LANG = <?= json_encode(LANG) ?>;
const KOFI_URL = <?= json_encode(KOFI_URL) ?>;
const I18N = <?= json_encode(js_texts(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
<?php if ($page['names']): ?>
const POKEMON_NAMES = <?= json_encode(Pokedex::names(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
<?php endif; ?>
</script>
<script src="<?= asset('js/audio.js') ?>"></script>
<script src="<?= asset('js/settings.js') ?>"></script>
<script src="<?= asset('js/common.js') ?>"></script>
<?php foreach ($page['js'] as $js): ?>
<script src="<?= asset($js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
