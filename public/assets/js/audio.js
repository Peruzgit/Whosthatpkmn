// Music and sound effects, synthesised in the browser with the Web Audio API (no audio files).
// The background music is an original 8-bit style piece written for this site.
//
//   Sound.setMusic(on, volume 0–1)   Sound.setSfx(on, volume 0–1)
//   Sound.play("right" | "wrong" | "win" | "lose" | "click")
//
// Browsers only allow sound after the player has clicked or typed on the page,
// so the music starts at the first interaction.

const Sound = (() => {
  let ctx = null, musicGain, sfxGain, musicOn = false, sfxOn = true, musicVol = .5, sfxVol = .6;
  let timer = null, nextStep = 0, nextTime = 0;

  // ---- the piece: 16 bars, 8 steps (eighth notes) per bar, 150 bpm ---------------------------
  const BPM = 150, STEP = 60 / BPM / 2;
  const CHORDS = ["C", "Am", "F", "G", "C", "Em", "F", "G", "Am", "F", "C", "G", "Am", "F", "G", "G"];
  const TONES = { C: ["C", "E", "G"], Am: ["A", "C", "E"], F: ["F", "A", "C"], G: ["G", "B", "D"], Em: ["E", "G", "B"] };
  // melody of the first 8 bars ("-" holds the previous note, "." is silence)
  const TUNE_A = [
    "E5 G5 C6 - B5 G5 E5 G5", "A5 - C6 A5 E5 - . E5", "F5 A5 C6 - D6 C6 A5 F5", "G5 - B5 - D6 - B5 G5",
    "E5 G5 C6 - E6 D6 C6 G5", "B5 - G5 E5 B4 - . B4", "C5 F5 A5 C6 - A5 F5 A5", "B5 - D6 - G5 - . .",
  ];
  // second half: a calmer answer to the first
  const TUNE_B = [
    "C6 - B5 A5 E5 - A5 B5", "C6 - A5 F5 C5 - F5 A5", "G5 - E5 G5 C6 - E6 -", "D6 - B5 G5 D5 - G5 B5",
    "A5 - E5 A5 C6 - B5 A5", "F5 - A5 C6 F6 - E6 C6", "D6 - B5 - G5 - B5 D6", "G6 - - - . . . .",
  ];
  const MELODY = [...TUNE_A, ...TUNE_B].join(" ").split(" ");
  const STEPS = MELODY.length;                               // 128 steps ≈ 25 seconds

  const NOTE = { C: 0, D: 2, E: 4, F: 5, G: 7, A: 9, B: 11 };
  const freq = n => 440 * 2 ** ((NOTE[n[0]] + 12 * (+n.slice(-1) + 1) - 69) / 12);

  function ensure() {
    if (ctx) return ctx;
    ctx = new (window.AudioContext || window.webkitAudioContext)();
    musicGain = ctx.createGain(); musicGain.connect(ctx.destination);
    sfxGain = ctx.createGain(); sfxGain.connect(ctx.destination);
    applyVolumes();
    return ctx;
  }
  function applyVolumes() {
    if (!ctx) return;
    musicGain.gain.value = musicOn ? (musicVol ** 2) * .35 : 0;
    sfxGain.gain.value = sfxOn ? (sfxVol ** 2) * .6 : 0;
  }

  /** One note: oscillator + short volume envelope. */
  function tone(out, type, f, t, len, vol) {
    const o = ctx.createOscillator(), g = ctx.createGain();
    o.type = type; o.frequency.value = f;
    g.gain.setValueAtTime(0, t);
    g.gain.linearRampToValueAtTime(vol, t + .01);
    g.gain.exponentialRampToValueAtTime(.001, t + len);
    o.connect(g); g.connect(out);
    o.start(t); o.stop(t + len + .02);
  }
  function hat(t) {
    const len = .04, buf = ctx.createBuffer(1, ctx.sampleRate * len, ctx.sampleRate), d = buf.getChannelData(0);
    for (let i = 0; i < d.length; i++) d[i] = (Math.random() * 2 - 1) * (1 - i / d.length);
    const s = ctx.createBufferSource(), g = ctx.createGain(), hp = ctx.createBiquadFilter();
    hp.type = "highpass"; hp.frequency.value = 7000; g.gain.value = .08;
    s.buffer = buf; s.connect(hp); hp.connect(g); g.connect(musicGain); s.start(t);
  }

  /** Everything that sounds on one step of the piece. */
  function playStep(step, t) {
    const bar = Math.floor(step / 8), beat = step % 8, chord = TONES[CHORDS[bar]];
    // lead: the note lasts until the next one (counting the "-")
    const n = MELODY[step];
    if (n !== "-" && n !== ".") {
      let len = 1; while (MELODY[(step + len) % STEPS] === "-") len++;
      tone(musicGain, "square", freq(n), t, len * STEP * .95, .13);
    }
    // bass: root and fifth, on every beat
    if (beat % 2 === 0) {
      const root = chord[0], fifth = chord[2];
      tone(musicGain, "triangle", freq((beat % 4 === 0 ? root : fifth) + (beat % 4 === 0 ? "2" : "3")), t, STEP * 1.8, .35);
    }
    // soft arpeggio of the chord on every eighth, in the second half
    if (bar >= 8) tone(musicGain, "square", freq(chord[beat % 3] + "4"), t, STEP * .6, .04);
    if (beat % 2 === 1) hat(t);
  }

  /**
   * Plays a little ahead of time (standard Web Audio scheduling). The position in the piece comes
   * from the clock, so after changing page the music goes on from about the same point.
   */
  function schedule() {
    while (nextTime < ctx.currentTime + .25) {
      playStep(nextStep, nextTime);
      nextStep = (nextStep + 1) % STEPS;
      nextTime += STEP;
    }
  }
  function startMusic() {
    if (timer || !musicOn) return;
    ensure();
    if (ctx.state !== "running") return;                   // waits for the first click
    nextStep = Math.floor(Date.now() / 1000 / STEP) % STEPS;
    nextTime = ctx.currentTime + .05;
    timer = setInterval(schedule, 50);
  }
  function stopMusic() { clearInterval(timer); timer = null; }

  // ---- sound effects ---------------------------------------------------------------------------
  const EFFECTS = {
    click: t => tone(sfxGain, "square", 880, t, .05, .1),
    right: t => { tone(sfxGain, "square", freq("E6"), t, .09, .18); tone(sfxGain, "square", freq("A6"), t + .08, .16, .18); },
    wrong: t => { tone(sfxGain, "sawtooth", 196, t, .14, .16); tone(sfxGain, "sawtooth", 147, t + .12, .22, .16); },
    win:   t => ["C5", "E5", "G5", "C6", "G5", "C6"].forEach((n, i) => tone(sfxGain, "square", freq(n), t + i * .09, i === 5 ? .5 : .12, .16)),
    lose:  t => ["G4", "E4", "C4"].forEach((n, i) => tone(sfxGain, "triangle", freq(n), t + i * .18, .3, .4)),
  };
  function play(name) {
    if (!sfxOn || !EFFECTS[name]) return;
    ensure();
    if (ctx.state === "running") EFFECTS[name](ctx.currentTime + .01);
  }

  // first interaction on the page: now the browser allows sound
  const unlock = () => {
    if (!musicOn && !sfxOn) return;
    ensure().resume().then(startMusic);
  };
  ["pointerdown", "keydown"].forEach(ev => addEventListener(ev, unlock, { capture: true }));

  return {
    setMusic(on, vol) {
      musicOn = on; musicVol = vol; applyVolumes();
      if (on) { if (ctx) ctx.resume().then(startMusic); } else stopMusic();
    },
    setSfx(on, vol) { sfxOn = on; sfxVol = vol; applyVolumes(); },
    play,
  };
})();
