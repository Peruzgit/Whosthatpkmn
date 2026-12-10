// Classic minigame: draws the guesses the server has compared with the secret Pokémon.

const ARROW = { up: "▲", down: "▼" };

const gens = generationFilter();

const classic = startGame({
  render(s, { fresh }) {
    const rows = s.board.rows.slice().reverse();          // newest guess on top
    $("#rows").innerHTML = rows.map((r, i) => {
      const anim = fresh && i === 0;
      const delay = n => anim ? ` style="animation-delay:${n * 0.12}s"` : ` style="animation:none"`;
      return `<div class="row">
        <div class="cell poke"${delay(0)} title="${esc(r.name)}"><img src="${spriteUrl(r.id)}" alt="${esc(r.name)}"></div>
        ${r.cells.map((c, n) => `<div class="cell ${c.cls}"${delay(n + 1)}>${esc(c.text)}${c.arrow ? `<span class="arrow">${ARROW[c.arrow]}</span>` : ""}</div>`).join("")}
      </div>`;
    }).join("");
    $("#searchBox").hidden = s.status !== "playing";
    if (s.status === "playing") $("#guess").focus();
  },

  shareLines(s) {
    const em = { ok: "🟩", part: "🟨", no: "🟥" };
    return s.board.rows.map(r => r.cells.map(c => em[c.cls]).join(""));
  },

  practiceOptions: gens,
});

autocomplete($("#guess"), $("#suggestions"), {
  exclude: () => classic.state()?.board.rows.map(r => r.id) ?? [],
  onPick: id => classic.answer({ value: id }),
});
