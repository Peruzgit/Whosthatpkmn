// Anagram minigame: letter tiles, the name typed by hand (no suggestions), wrong guesses below.

const gensA = generationFilter();
let order = null;            // the order the tiles are shown in (the player can shuffle them)

function drawTiles() {
  const s = anagram.state();
  if (!s) return;
  const letters = s.board.letters;
  if (!order || order.length !== letters.length) order = letters.map((_, i) => i);

  // letters already typed switch tiles off, one tile per typed letter
  const typed = norm($("#guess").value).toUpperCase().split("");
  const used = new Set();
  for (const ch of typed) {
    const i = order.find(i => letters[i] === ch && !used.has(i));
    if (i !== undefined) used.add(i);
  }
  const over = s.status !== "playing";
  $("#tiles").innerHTML = order.map(i =>
    `<span class="tile${used.has(i) && !over ? " used" : ""}">${esc(letters[i])}</span>`).join("");
  $("#tiles").classList.toggle("solved", s.status === "won");
}

const anagram = startGame({
  render(s, { fresh }) {
    if (!fresh) order = null;                    // new round or mode: original shuffled order
    $("#guess").value = "";
    drawTiles();

    const over = s.status !== "playing";
    if (over && s.solution) {                    // show the solution on the tiles
      $("#tiles").innerHTML = norm(s.solution.name).toUpperCase().split("")
        .map((ch, i) => `<span class="tile" style="animation-delay:${i * 0.06}s">${esc(ch)}</span>`).join("");
      $("#tiles").classList.add(s.status === "won" ? "solved" : "failed");
    } else {
      $("#tiles").classList.remove("solved", "failed");
    }

    const wrong = s.board.guesses.filter(g => !s.solution || g.id !== s.solution.id).reverse();
    $("#tried").innerHTML = wrong.map((g, i) =>
      `<li class="${fresh && i === 0 && !over ? "new" : ""}"><img src="${spriteUrl(g.id)}" alt="">${esc(g.name)}</li>`).join("");
    if (fresh && !over) { const t = $("#tiles"); t.classList.remove("shake"); void t.offsetWidth; t.classList.add("shake"); }

    $("#answerForm").hidden = over;
    $("#shuffle").hidden = over;
    if (!over) $("#guess").focus();
  },

  shareLines(s) {
    const n = s.board.guesses.length;
    return [("🟥".repeat(s.status === "won" ? n - 1 : n) + (s.status === "won" ? "🟩" : "")).match(/.{1,20}/gu)?.join("\n") ?? ""];
  },

  practiceOptions: gensA,
});

$("#guess").addEventListener("input", drawTiles);
$("#answerForm").addEventListener("submit", e => {
  e.preventDefault();
  const v = $("#guess").value.trim();
  if (v) anagram.answer({ value: v });
});
$("#shuffle").onclick = () => {
  if (!order) return;
  for (let i = order.length - 1; i > 0; i--) {   // Fisher–Yates shuffle
    const j = Math.floor(Math.random() * (i + 1));
    [order[i], order[j]] = [order[j], order[i]];
  }
  drawTiles();
};
