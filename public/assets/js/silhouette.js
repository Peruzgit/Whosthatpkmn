// Silhouette minigame. The server sends the zoomed silhouette and which square of the whole
// picture it shows ("view"); after an error the new, wider picture is first enlarged so that it
// looks exactly like the previous one, then shrunk to normal: that is the zoom-out animation.

const gensS = generationFilter();
let lastView = null, lastRound = null;

async function showPicture(img, src, view, animate) {
  if (img.getAttribute("src") === src) return;
  const pre = new Image();
  pre.src = src;
  try { await pre.decode(); } catch { /* show it anyway */ }

  img.style.transition = "none";
  if (animate && lastView && view) {
    // the previous square, measured inside the new one
    const [nx, ny, ns] = view, [ox, oy, os] = lastView;
    const k = ns / os;
    img.style.transform = `scale(${k}) translate(${-(ox - nx) / ns * 100}%, ${-(oy - ny) / ns * 100}%)`;
  } else {
    img.style.transform = "none";
  }
  img.src = src;
  void img.offsetWidth;                                     // apply the starting point before animating
  img.style.transition = "";
  img.style.transform = "none";
  lastView = view;
}

const silhouette = startGame({
  render(s, { fresh }) {
    const over = s.status !== "playing";
    const img = $("#shadow"), stage = $(".stage");
    const sameRound = lastRound === s.board.picture.split("&z=")[0];
    lastRound = s.board.picture.split("&z=")[0];
    if (!sameRound) lastView = null;

    if (over) {
      showPicture(img, s.board.artwork, [0, 0, 1], sameRound && fresh);
    } else {
      showPicture(img, s.board.picture, s.board.view, sameRound && fresh);
      if (fresh) { stage.classList.remove("shake"); void stage.offsetWidth; stage.classList.add("shake"); }
    }
    stage.classList.toggle("revealed", over);

    const wrong = s.board.guesses.filter(g => !s.solution || g.id !== s.solution.id).reverse();
    $("#tried").innerHTML = wrong.map((g, i) =>
      `<li class="${fresh && i === 0 && !over ? "new" : ""}"><img src="${spriteUrl(g.id)}" alt="">${esc(g.name)}</li>`).join("");

    $("#searchBox").hidden = over;
    if (!over) $("#guess").focus();
  },

  shareLines(s) {
    const n = s.board.guesses.length;
    return [("🟥".repeat(s.status === "won" ? n - 1 : n) + (s.status === "won" ? "🟩" : "")).match(/.{1,20}/gu)?.join("\n") ?? ""];
  },

  practiceOptions: gensS,
});

autocomplete($("#guess"), $("#suggestions"), {
  exclude: () => silhouette.state()?.board.guesses.map(g => g.id) ?? [],
  onPick: id => silhouette.answer({ value: id }),
});
