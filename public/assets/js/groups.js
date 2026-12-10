// Raggruppa minigame: select 4 tiles, send them, found groups appear on top with their name.

let selected = new Set(), tileOrder = null;

function drawTiles() {
  const s = groups.state(), over = s.status !== "playing";
  const tiles = s.board.tiles;
  if (!tileOrder || tileOrder.length !== tiles.length) tileOrder = tiles.map(t => t.id);
  const byId = Object.fromEntries(tiles.map(t => [t.id, t]));
  $("#tiles").innerHTML = tileOrder.filter(id => byId[id]).map(id => {
    const t = byId[id];
    return `<button type="button" class="tile${selected.has(id) ? " sel" : ""}" data-id="${id}" aria-pressed="${selected.has(id)}"
      ${over ? "disabled" : ""}><img src="${spriteUrl(id)}" alt=""><span>${esc(t.name)}</span></button>`;
  }).join("");
  $("#tiles").querySelectorAll(".tile").forEach(b => b.onclick = () => toggle(+b.dataset.id));
  $("#send").disabled = selected.size !== 4;
  $("#clear").disabled = selected.size === 0;
}

function toggle(id) {
  if (selected.has(id)) selected.delete(id);
  else if (selected.size < 4) selected.add(id);
  Sound.play("click");
  drawTiles();
}

const groups = startGame({
  render(s, { fresh }) {
    const b = s.board, over = s.status !== "playing";

    // groups found (and, at the end, the missed ones)
    $("#found").innerHTML = b.groups.map((g, i) => `
      <div class="group lv${g.level}${g.found ? "" : " missed"}${fresh && b.last?.ok && i === b.groups.length - 1 ? " new" : ""}">
        <b>${esc(g.label)}</b>
        <span>${g.members.map(m => `<img src="${spriteUrl(m.id)}" alt="" title="${esc(m.name)}">`).join("")}</span>
        <small>${g.members.map(m => esc(m.name)).join(", ")}</small>
      </div>`).join("");

    // after an answer: keep the selection if wrong (to change one), clear it if right
    if (!fresh || b.last?.ok || over) selected = new Set();
    if (!fresh) tileOrder = null;
    drawTiles();
    if (fresh && b.last && !b.last.ok) {
      $("#tiles").querySelectorAll(".tile.sel").forEach(t => { t.classList.remove("shake"); void t.offsetWidth; t.classList.add("shake"); });
    }

    const fb = $("#feedback");
    if (fresh && b.last) {
      fb.className = `feedback ${b.last.ok ? "right" : "wrong"}`;
      fb.textContent = t(b.last.ok ? "groups.found" : b.last.one_away ? "groups.one_away" : "groups.not_group");
    } else { fb.className = "feedback"; fb.textContent = ""; }

    const left = s.max_errors - s.errors;
    $("#lives").innerHTML = `${esc(t("groups.lives"))} ${Array.from({ length: s.max_errors }, (_, i) => `<i class="${i < left ? "on" : ""}"></i>`).join("")}`;
    $("#controls").hidden = over;
  },

  statusText: () => "",
  resultTitle: s => s.status === "won" ? t(s.errors === 0 ? "groups.perfect" : "groups.all_found") : t("lost"),
  resultLine: s => s.status === "won"
    ? (s.errors === 0 ? t("groups.no_errors") : tn("groups.errors", s.errors))
    : t("groups.lost_line", { n: s.solution.found }),
  shareScore: s => s.status === "won" ? t("groups.share", { n: s.errors }) : `${s.solution.found}/4`,
  shareLines: s => (s.board.history || []).map(row => row.map(l => ["🟨", "🟩", "🟦", "🟪"][l - 1]).join("")),
  answerSound(before, s) {
    if (s.status === "won") return "win";
    if (s.status === "lost") return "lose";
    return s.board.last?.ok ? "right" : "wrong";
  },
});

$("#send").onclick = () => { if (selected.size === 4) groups.answer({ ids: [...selected] }); };
$("#clear").onclick = () => { selected = new Set(); drawTiles(); };
$("#mix").onclick = () => {
  if (!tileOrder) return;
  for (let i = tileOrder.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [tileOrder[i], tileOrder[j]] = [tileOrder[j], tileOrder[i]];
  }
  drawTiles();
};
