// Superefficace minigame: one question at a time, answered with one of six multiplier buttons.

const DOT = { 3: "great", 2: "good", 1: "ok", 0: "miss" };

const effective = startGame({
  render(s, { fresh }) {
    const b = s.board, over = s.status !== "playing";

    // progress: one dot per question (daily), coloured by the points it gave
    const total = b.total ?? b.results.length + (over ? 0 : 1);
    $("#progress").innerHTML = Array.from({ length: total }, (_, i) => {
      const r = b.results[i];
      const cls = r === undefined ? (i === b.results.length && !over ? "now" : "") : DOT[r];
      return `<span class="dot ${cls}" title="${esc(t("eff.question", { n: i + 1 }))}">${r === undefined ? i + 1 : r}</span>`;
    }).join("");

    // feedback on the question just finished
    const fb = $("#feedback");
    if (b.last && (fresh || over)) {
      const ok = b.last.points > 0;
      fb.className = `feedback ${ok ? "right" : "wrong"}`;
      fb.textContent = ok
        ? t("eff.right", { attack: b.last.attack_label, name: b.last.name, label: b.last.label, points: b.last.points })
        : t("eff.wrong", { attack: b.last.attack_label, name: b.last.name, label: b.last.label });
    } else if (!fresh) {
      fb.className = "feedback"; fb.textContent = "";
    }

    $("#question").hidden = over;
    if (over) return;
    const q = b.question;
    const atk = $("#attack");
    atk.textContent = q.attack_label;
    atk.style.background = TYPE_COLORS[q.attack];
    $("#target").src = spriteUrl(q.pokemon);
    $("#targetName").textContent = q.name;
    $("#answers").innerHTML = b.answers.map(a => {
      const wrong = b.wrong.includes(a.value);
      return `<button type="button" data-v="${a.value}" class="${wrong ? "wrong" : ""}" ${wrong ? "disabled" : ""}>${esc(a.label)}</button>`;
    }).join("");
    $("#answers").querySelectorAll("button:not([disabled])").forEach(btn =>
      btn.onclick = () => effective.answer({ value: btn.dataset.v }));
    if (fresh) { const c = $("#question"); c.classList.remove("next"); void c.offsetWidth; c.classList.add("next"); }
  },

  statusText(s) {
    const b = s.board;
    if (s.status !== "playing") return "";
    return b.total ? t("eff.status_daily", { n: b.number, total: b.total, points: b.points })
                   : t("eff.status_practice", { n: b.number, points: b.points });
  },
  resultTitle(s) {
    const p = s.solution.points;
    return s.board.total ? t(p >= 27 ? "eff.master" : p >= 18 ? "eff.great" : "eff.over") : t("eff.over");
  },
  resultLine(s) {
    const p = s.solution.points, n = s.solution.questions;
    return s.board.total ? t("eff.line_daily", { p, max: s.board.total * 3 }) : tn("eff.line_practice", n, { p });
  },
  answerSound(before, s) {
    if (s.status !== "playing") return "win";
    if (s.board.results.length > before.board.results.length) return s.board.last.points > 0 ? "right" : "wrong";
    return "wrong";
  },
  shareScore: s => t("eff.share", { p: s.solution.points, max: (s.board.total ?? 0) * 3 }),
  shareLines(s) {
    const em = { 3: "🟩", 2: "🟨", 1: "🟧", 0: "🟥" };
    return [s.board.results.map(r => em[r]).join("")];
  },
});
