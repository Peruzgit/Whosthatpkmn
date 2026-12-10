// Grid minigame: click an empty cell, pick a Pokémon in the dialog, the server checks it.

let pickCell = null;

const head = h => h.type
  ? `<span class="crit type" style="background:${TYPE_COLORS[h.type]}">${esc(h.label)}</span>`
  : `<span class="crit">${esc(h.label)}</span>`;

const grid = startGame({
  render(s, { fresh }) {
    const b = s.board, over = s.status !== "playing";
    let html = `<div class="corner"></div>` + b.cols.map(c => `<div class="col-head">${head(c)}</div>`).join("");
    b.rows.forEach((r, ri) => {
      html += `<div class="row-head">${head(r)}</div>`;
      for (let ci = 0; ci < 3; ci++) {
        const i = ri * 3 + ci, c = b.cells[i];
        const flash = fresh && b.last && b.last.cell === i ? (b.last.ok ? " good" : " bad") : "";
        if (c.id) {
          html += `<div class="cell filled${flash}"><img src="${spriteUrl(c.id)}" alt=""><span>${esc(c.name)}</span></div>`;
        } else if (over) {
          html += `<div class="cell missed">${c.example ? `<img src="${spriteUrl(c.example.id)}" alt=""><span>${esc(c.example.name)}</span>` : ""}
            ${c.count !== undefined ? `<small>${esc(t("grid.possible", { n: c.count }))}</small>` : ""}</div>`;
        } else {
          const extra = [c.initial ? `<b>${esc(c.initial)}…</b>` : "", c.count !== undefined ? `<small>${esc(tn("grid.solutions", c.count))}</small>` : ""].join("");
          html += `<button type="button" class="cell empty${flash}" data-cell="${i}"
            aria-label="${esc(t("grid.cell_aria", { row: r.label, col: b.cols[ci].label }))}">${extra || "<span class=plus>+</span>"}</button>`;
        }
      }
    });
    $("#grid").innerHTML = html;
    $("#grid").querySelectorAll("button.cell").forEach(btn => btn.onclick = () => openPick(+btn.dataset.cell));

    // message about the last answer
    const m = $("#lastMsg"), l = b.last;
    if (fresh && l) {
      m.className = `last-msg ${l.ok ? "right" : "wrong"}`;
      m.textContent = l.ok ? t("grid.right", { name: l.name }) : t("grid.wrong", { name: l.name, fails: l.fails.join(t("grid.nor")) });
    } else if (!fresh) { m.className = "last-msg"; m.textContent = ""; }
  },

  resultTitle: s => s.status === "won" ? t(s.tries === 9 ? "grid.perfect" : "grid.completed") : t("lost"),
  resultLine: s => s.status === "won"
    ? (s.tries === 9 ? t("grid.done_perfect") : t("grid.done_in", { n: s.tries }))
    : t("grid.lost_line", { n: s.solution.filled }),
  shareScore: s => s.status === "won" ? t("share_tries", { n: s.tries }) : `${s.solution.filled}/9`,
  shareLines(s) {
    const c = s.board.cells.map(x => x.id ? "🟩" : "⬛");
    return [c.slice(0, 3).join(""), c.slice(3, 6).join(""), c.slice(6).join("")];
  },
});

function openPick(cell) {
  const b = grid.state().board;
  pickCell = cell;
  $("#pickTitle").innerHTML = `${head(b.rows[Math.floor(cell / 3)])} <span class="x">×</span> ${head(b.cols[cell % 3])}`;
  $("#guess").value = "";
  $("#suggestions").innerHTML = "";
  $("#pick").showModal();
  $("#guess").focus();
}

autocomplete($("#guess"), $("#suggestions"), {
  exclude: () => grid.state()?.board.cells.filter(c => c.id).map(c => c.id) ?? [],
  onPick: id => { $("#pick").close(); grid.answer({ cell: pickCell, value: id }); },
});
