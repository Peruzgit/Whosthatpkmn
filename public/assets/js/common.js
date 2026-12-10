// Shared code for every minigame page.
// The browser never knows the answer: it sends what the player does to /api/game.php
// and draws what the server sends back.

const $ = s => document.querySelector(s);

/** Text in the page's language (I18N comes from PHP, see src/layout/footer.php): t("tries", { n: 3 }). */
const t = (key, vars = {}) => (I18N[key] ?? key).replace(/\{(\w+)\}/g, (_, k) => vars[k] ?? "");
/** Singular or plural: tn("solved", 1) uses "solved_1", tn("solved", 5) uses "solved_n". */
const tn = (key, n, vars = {}) => t(`${key}_${n === 1 ? 1 : "n"}`, { n, ...vars });
const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]);
// Colours of the type badges (the usual colours of the types).
const TYPE_COLORS = {
  normal: "#a8a77a", fire: "#ee8130", water: "#6390f0", electric: "#f7d02c", grass: "#7ac74c", ice: "#96d9d6",
  fighting: "#c22e28", poison: "#a33ea1", ground: "#e2bf65", flying: "#a98ff3", psychic: "#f95587", bug: "#a6b91a",
  rock: "#b6a136", ghost: "#735797", dragon: "#6f35fc", dark: "#705746", steel: "#b7b7ce",
};

const spriteUrl = id => `/assets/sprites/${id}.png`;
const norm = s => s.toLowerCase().normalize("NFD").replace(/[̀-ͯ]/g, "").replace(/[^a-z0-9♀♂]/g, "");

/** Send a request to the game API and return its JSON answer. */
async function api(body) {
  const res = await fetch("/api/game.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(body),
  });
  return res.json();
}

/**
 * Runs a minigame page (see src/layout/game.php for the HTML it uses).
 * `game` is an object written by each minigame:
 *   render(state, { fresh })  draw #board; fresh = true right after a new answer
 *   shareLines(state)         optional: emoji lines for the shared daily result
 *   practiceOptions()         optional: options sent when a new practice round starts
 * Optional texts, for games that do not count tries (e.g. points):
 *   statusText(state)         the line above the board while playing
 *   resultTitle(state), resultLine(state)   title and sentence at the end of the round
 *   shareScore(state)         the result in the shared text ("3 tentativi", "24/30 punti")
 *   answerSound(before, after) which sound an answer makes: "right" | "wrong" | "win" | "lose"
 * Returns { answer(payload), state() }.
 */
function startGame(game) {
  const root = $("#game"), slug = root.dataset.game;
  let mode = "daily", state = null, timer = null;

  async function call(action, extra = {}) {
    const s = await api({ game: slug, mode, action, ...extra });
    if (!s.status) { setStatus(s.error || t("connection_error")); return; }
    const before = state;
    state = s;
    const fresh = action === "answer" && !s.error;
    if (fresh) Sound.play(answerSound(before, s));
    if (action === "reveal" && !s.error) Sound.play("click");
    game.render(s, { fresh });
    drawHints(action === "reveal" ? extra.hint : null);
    drawResult(fresh);
    setStatus(s.error, !!s.error);
    return s;
  }

  function answerSound(before, s) {
    if (game.answerSound) return game.answerSound(before, s);
    if (s.status === "won") return "win";
    if (s.status === "lost") return "lose";
    return s.errors > (before?.errors ?? 0) ? "wrong" : "right";
  }

  function setStatus(error, isError = false) {
    const s = state, el = $("#status");
    el.classList.toggle("error", isError);
    if (isError) { el.textContent = error; return; }
    if (game.statusText && s) { el.textContent = game.statusText(s); return; }
    if (!s || !s.tries) { el.textContent = ""; return; }
    let text = t("tries", { n: s.tries });
    if (s.max_errors) text += " · " + t("errors", { e: s.errors, max: s.max_errors });
    el.textContent = text;
  }

  // Hints: locked (not enough errors) -> unlocked (click to see) -> shown.
  // The content arrives from the server only after the click.
  function drawHints(justShown) {
    const box = $("#hints");
    if (!state.hints.length) { box.closest(".hints").hidden = true; return; }
    box.innerHTML = state.hints.map((h, i) => {
      if (!h.open) {
        const left = h.after - state.errors;
        return `<div class="hint locked"><b>${esc(h.label)}</b>
          <span>${esc(tn("unlock", h.after))} (${esc(tn("left", left))})</span></div>`;
      }
      if (!h.shown) {
        return `<button type="button" class="hint ready" data-hint="${i}"><b>${esc(h.label)}</b><span>${esc(t("click_reveal"))}</span></button>`;
      }
      const body = h.picture ? `<img src="${esc(h.picture)}" alt="${esc(h.label)}">` : `<span>${esc(h.text)}</span>`;
      return `<div class="hint shown${i === justShown ? " new" : ""}"><b>${esc(h.label)}</b>${body}</div>`;
    }).join("");
    box.querySelectorAll(".hint.ready").forEach(b => b.onclick = () => call("reveal", { hint: +b.dataset.hint }));
  }

  function drawResult(fresh) {
    const box = $("#result"), s = state, over = s.status !== "playing";
    box.hidden = !over;
    $("#giveUp").hidden = over;
    clearInterval(timer);
    if (!over) return;

    const won = s.status === "won";
    const pic = s.solution?.id ? `<img src="${spriteUrl(s.solution.id)}" alt="">` : "";
    const title = game.resultTitle ? esc(game.resultTitle(s))
      : esc(s.solution?.name ? t(won ? "was_won" : "was_lost", { name: s.solution.name }) : t(won ? "won" : "lost"));
    const line = game.resultLine ? esc(game.resultLine(s))
      : esc(won ? tn("solved", s.tries) : t("not_this_time"));
    box.className = `result ${won ? "won" : "lost"}`;
    box.innerHTML = `${pic}<h2>${title}</h2><p>${line}</p>${statsHtml(s.stats, mode, won ? s.bucket : null)}
      <div class="actions">${mode === "daily"
        ? `<button type="button" id="share">${esc(t("copy_result"))}</button>`
        : `<button type="button" id="again">${esc(t("play_again"))}</button>`}</div>
      ${mode === "daily" ? `<p class="next" id="next"></p>` : ""}
      <p class="kofi-line"><a href="${esc(KOFI_URL)}" target="_blank" rel="noopener">☕ ${esc(t("kofi"))}</a></p>`;
    // wait for the board's flip animation before showing the result
    box.style.animationDelay = fresh ? "1s" : "0s";

    if (mode === "daily") {
      $("#share").onclick = share;
      let left = s.next_daily_in;
      const tick = () => {
        if (left <= 0) { clearInterval(timer); return call("state"); }
        $("#next").textContent = t("next_in", { time: [left / 3600, left / 60 % 60, left % 60].map(n => String(n | 0).padStart(2, "0")).join(":") });
        left--;
      };
      tick(); timer = setInterval(tick, 1000);
    } else {
      $("#again").onclick = newRound;
    }
  }

  /** Streak, average, record and a chart of how many rounds were solved with each score. */
  function statsHtml(st, mode, bucket) {
    const nums = [
      ...(mode === "daily" ? [[t("streak"), st.streak], [t("best_streak"), st.best_streak]] : [[t("games"), st.solved]]),
      [t("average", { label: st.label }), st.average === null ? "–" : st.average.toLocaleString(LANG)],
      [t("record"), st.best ?? "–"],
    ];
    const max = Math.max(1, ...st.chart.map(c => c.count));
    return `<div class="stats">
      <dl>${nums.map(([k, v]) => `<div><dd>${esc(v)}</dd><dt>${esc(k)}</dt></div>`).join("")}</dl>
      <p class="chart-title">${esc(t("chart_title", { label: st.label }))}</p>
      <div class="chart">${st.chart.map(c => `
        <div class="bar${c.label === bucket ? " now" : ""}"><span class="k">${esc(c.label)}</span>
          <span class="v" style="width:${Math.max(c.count / max * 100, c.count ? 8 : 0)}%">${c.count || ""}</span></div>`).join("")}
      </div></div>`;
  }

  function share() {
    const date = new Date().toLocaleDateString(LANG);
    const head = `${document.title.split(" · ")[1] || "Who's That Pokémon?"} — ${document.title.split(" · ")[0]} ${date}`;
    const lines = game.shareLines ? game.shareLines(state) : [];
    const res = game.shareScore ? game.shareScore(state) : state.status === "won" ? t("share_tries", { n: state.tries }) : "X";
    const url = `${location.origin}/${$("#game").dataset.game}/`;   // so whoever receives it knows where to play
    const text = [`${head}: ${res}`, ...lines, url].join("\n");
    navigator.clipboard.writeText(text)
      .then(() => { $("#share").textContent = t("copied"); })
      .catch(() => { $("#share").textContent = t("copy_failed"); });
  }

  function newRound() {
    return call("new", { options: game.practiceOptions ? game.practiceOptions() : {} });
  }

  // toolbar: daily / practice / help
  document.querySelectorAll("button.mode").forEach(b => b.onclick = () => {
    document.querySelectorAll("button.mode").forEach(x => x.classList.toggle("active", x === b));
    mode = b.dataset.mode;
    root.dataset.mode = mode;
    call("state");
  });
  $("#newRound").onclick = newRound;
  $("#giveUp").onclick = () => { if (confirm(t("giveup_confirm"))) call("giveup"); };
  $("#helpBtn").onclick = () => $("#help").showModal();

  call("state");
  return { answer: payload => call("answer", payload), state: () => state };
}

/** Generation checkboxes for practice mode, put in #practiceOptions. Returns a function giving the chosen ones. */
function generationFilter() {
  $("#practiceOptions").innerHTML = `<span class="gens">${esc(t("generations"))}
    ${["I", "II", "III", "IV", "V"].map((g, i) => `<label><input type="checkbox" value="${i + 1}" checked> ${g}</label>`).join("")}</span>`;
  return () => ({ gens: [...document.querySelectorAll("#practiceOptions input:checked")].map(i => +i.value) });
}

/**
 * Name suggestions under a text field, from POKEMON_NAMES ([id, name] pairs printed by PHP).
 *   exclude()   ids not to suggest (already tried)
 *   onPick(id)  called when the player picks a name (click, or Enter on the highlighted one)
 */
function autocomplete(input, list, { exclude = () => [], onPick }) {
  let matches = [], sel = 0;

  function show() {
    const q = norm(input.value), skip = new Set(exclude());
    if (!q) { list.innerHTML = ""; matches = []; return; }
    const ok = POKEMON_NAMES.filter(([id]) => !skip.has(id));
    matches = ok.filter(([, n]) => norm(n).startsWith(q))
      .concat(ok.filter(([, n]) => !norm(n).startsWith(q) && norm(n).includes(q)))
      .slice(0, 30);
    sel = 0;
    list.innerHTML = matches.map(([id, name], i) =>
      `<li data-id="${id}" class="${i === 0 ? "sel" : ""}"><img src="${spriteUrl(id)}" alt="" loading="lazy">${esc(name)}</li>`).join("");
  }
  function pick(id) {
    input.value = ""; list.innerHTML = ""; matches = [];
    onPick(id);
  }
  input.addEventListener("input", show);
  input.addEventListener("keydown", e => {
    const items = list.children;
    if ((e.key === "ArrowDown" || e.key === "ArrowUp") && items.length) {
      e.preventDefault();
      items[sel].classList.remove("sel");
      sel = (sel + (e.key === "ArrowDown" ? 1 : -1) + items.length) % items.length;
      items[sel].classList.add("sel");
      items[sel].scrollIntoView({ block: "nearest" });
    } else if (e.key === "Enter" && matches[sel]) {
      e.preventDefault();
      pick(matches[sel][0]);
    } else if (e.key === "Escape") {
      list.innerHTML = "";
    }
  });
  list.addEventListener("mousedown", e => {
    const li = e.target.closest("li");
    if (li) { e.preventDefault(); pick(+li.dataset.id); }
  });
}
