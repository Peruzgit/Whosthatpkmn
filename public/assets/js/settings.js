// Player settings: music, sound effects, animations, colour-blind colours.
// Saved in this browser (localStorage): they are preferences, not game data.

const Settings = (() => {
  const KEY = "wtp-settings";
  const DEFAULTS = { music: false, musicVol: 50, sfx: true, sfxVol: 60, anim: true, cb: false };
  let s = { ...DEFAULTS };
  try { s = { ...DEFAULTS, ...JSON.parse(localStorage.getItem(KEY) || "{}") }; } catch { /* storage blocked: defaults */ }

  function apply() {
    document.documentElement.classList.toggle("no-anim", !s.anim);
    document.documentElement.classList.toggle("cb", s.cb);
    Sound.setMusic(s.music, s.musicVol / 100);
    Sound.setSfx(s.sfx, s.sfxVol / 100);
  }
  function save() {
    try { localStorage.setItem(KEY, JSON.stringify(s)); } catch { /* not saved, still applied */ }
    apply();
  }

  // the dialog (in src/layout/footer.php)
  const $id = id => document.getElementById(id);
  const fields = { setMusic: "music", setSfx: "sfx", setAnim: "anim", setCb: "cb" };
  function fill() {
    for (const [id, key] of Object.entries(fields)) $id(id).checked = s[key];
    $id("setMusicVol").value = s.musicVol; $id("setMusicVol").disabled = !s.music;
    $id("setSfxVol").value = s.sfxVol; $id("setSfxVol").disabled = !s.sfx;
  }
  for (const [id, key] of Object.entries(fields)) {
    $id(id).addEventListener("change", e => { s[key] = e.target.checked; save(); fill(); });
  }
  $id("setMusicVol").addEventListener("input", e => { s.musicVol = +e.target.value; save(); });
  $id("setSfxVol").addEventListener("input", e => { s.sfxVol = +e.target.value; save(); });
  $id("setSfxVol").addEventListener("change", () => Sound.play("right"));    // let the player hear the level
  $id("settingsBtn").addEventListener("click", () => { fill(); $id("settings").showModal(); });
  $id("resetStats").addEventListener("click", async () => {
    if (!confirm(t("reset_confirm"))) return;
    await fetch("/api/reset.php", { method: "POST" });
    location.reload();
  });

  // Language menu (the flag in the header). The choice goes in a cookie, so that
  // the server writes the next pages in that language, then the page reloads.
  const langBtn = $id("langBtn"), langList = $id("langList");
  const openLangs = open => {
    langList.hidden = !open;
    langBtn.setAttribute("aria-expanded", open);
    if (open) langList.querySelector("[aria-current]")?.focus();
  };
  langBtn.addEventListener("click", e => { e.stopPropagation(); openLangs(langList.hidden); });
  document.addEventListener("click", e => { if (!e.target.closest(".lang-menu")) openLangs(false); });
  document.addEventListener("keydown", e => { if (e.key === "Escape" && !langList.hidden) { openLangs(false); langBtn.focus(); } });
  langList.querySelectorAll("[data-lang]").forEach(b => b.addEventListener("click", () => {
    document.cookie = `lang=${b.dataset.lang}; path=/; max-age=31536000; samesite=lax`;
    location.reload();
  }));

  apply();
  return { get: key => s[key] };
})();
