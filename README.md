# Who's That Pokémon?

Sito di minigiochi sui Pokémon delle generazioni I–V (#1–649), nello stile di Pokédle.
Ogni gioco ha una sfida **giornaliera**, uguale per tutti, e una modalità **allenamento** rigiocabile.

Giochi: Classico · Silhouette · Anagramma · Superefficace · Griglia · Raggruppa.
Lingue: italiano, inglese, francese, tedesco, spagnolo, portoghese.

Tecnologie: **PHP 8** senza framework e senza database, **JavaScript** semplice nel browser, **ddev** per lavorare in locale.

---

## 1. Avviare il sito in locale

```bash
cd ~/lorenzo/pkdle
ddev start        # avvia (Docker deve essere acceso)
ddev launch       # apre https://pkdle.ddev.site nel browser
ddev stop         # ferma
```

Altri comandi utili:

```bash
ddev exec php -l src/Game.php           # controlla la sintassi di un file PHP
ddev exec node --check public/assets/js/common.js   # controlla la sintassi di un file JS
ddev logs                               # errori del server (utile se una pagina è bianca)
```

Dopo aver modificato CSS o JS **non serve svuotare la cache**: ogni file ha nell'indirizzo un numero di versione
(`?v=...`) che cambia da solo quando salvi.

---

## 2. Come è organizzato

```
pkdle/
├── public/                 ← L'UNICA cartella visibile da internet
│   ├── index.php             home con le statistiche
│   ├── classic/ silhouette/ anagram/ effective/ grid/ groups/
│   │     └── index.php       la pagina di ogni gioco (solo l'HTML del tabellone)
│   ├── api/
│   │   ├── game.php          il browser chiede, il server risponde (tentativi, suggerimenti…)
│   │   ├── picture.php       silhouette e artwork, generate dal server
│   │   └── reset.php         azzera le statistiche del giocatore
│   └── assets/
│       ├── css/  base.css (tutto il sito) · game.css (comune ai giochi) · <gioco>.css
│       ├── js/   common.js (motore comune) · settings.js · audio.js · <gioco>.js
│       ├── img/  logo.png · background.webp · flags/<lingua>.svg
│       └── sprites/1..649.png
│
├── src/                    ← codice PHP, NON raggiungibile dal browser
│   ├── config.php            nome del sito, Ko-fi, lingue, elenco dei giochi
│   ├── bootstrap.php         avvio: sessione, lingua, funzioni t(), e(), asset(), render_page()
│   ├── Game.php              regole comuni a tutti i giochi (errori, suggerimenti, punteggio)
│   ├── Play.php              partita giornaliera / allenamento del giocatore
│   ├── Stats.php             serie, media, record, grafico
│   ├── Pokedex.php           lettura dei dati e ricerca per nome
│   ├── Picture.php           silhouette e zoom
│   ├── TypeChart.php         tabella dei tipi (gen. II–V)
│   ├── Labels.php            nomi di tipi e colori nella lingua giusta, numeri
│   ├── games/<Nome>Game.php  le regole di ogni gioco
│   ├── layout/               header.php · footer.php · game.php (parti comuni delle pagine)
│   └── lang/<lingua>.php     tutti i testi del sito
│
├── data/                   ← dati, NON raggiungibili dal browser
│   ├── pokemon.json          i 649 Pokémon
│   └── artwork/1..649.webp   artwork ufficiali (per la Silhouette)
│
├── storage/                ← creato e scritto dal server, NON raggiungibile
│   ├── secret.key            chiave segreta del Pokémon del giorno (NON condividerla)
│   └── sessions/             un file per giocatore (partite e statistiche)
│
└── tools/                  script per rigenerare i dati (si usano a mano)
```

### Perché PHP e JavaScript insieme
- **PHP (server)** conosce la soluzione, controlla le risposte, decide quando sbloccare i suggerimenti e salva le statistiche.
  Il browser non riceve mai la risposta prima della fine della partita, quindi non si può imbrogliare.
- **JavaScript (browser)** disegna e anima: suggerimenti dei nomi mentre scrivi, caselle, zoom, musica.

Il browser parla con il server solo tramite `public/api/game.php`, mandando JSON del tipo
`{"game":"classic","mode":"daily","action":"answer","value":"Pikachu"}`.
Azioni possibili: `state`, `answer`, `reveal` (scopri un suggerimento), `giveup`, `new` (solo allenamento).

### Il Pokémon del giorno
Si calcola con `data + nome del gioco + secret.key`: è uguale per tutti e cambia a mezzanotte (ora italiana,
vedi `date_default_timezone_set` in `config.php`).
⚠️ Se cambi o cancelli `storage/secret.key`, cambiano le sfide di oggi per tutti. Quando pubblichi il sito, il server
ne crea una nuova da solo: è normale che online le sfide siano diverse da quelle in locale.

### Giocatori e statistiche
Ogni giocatore ha un cookie `wtp` (dura 1 anno) che collega il browser al suo file in `storage/sessions/`.
Il file si crea solo quando qualcuno gioca davvero, non a ogni visita.
- Cancellare i file in `storage/sessions/` **azzera partite e statistiche** dei giocatori: non farlo per fare pulizia.
- Il cookie `lang` ricorda la lingua scelta.
- Le impostazioni (musica, volume, animazioni, daltonici) stanno nel browser (`localStorage`), non sul server.

---

## 3. Operazioni comuni

### Cambiare un testo
Tutti i testi stanno in `src/lang/<lingua>.php`. Cerca la frase, cambiala, **in tutte le lingue**.
- Nel PHP si usa `t('chiave')`; con una parte variabile `t('hint.letters', ['n' => 7])` → «Il nome ha 7 lettere».
- Nel JavaScript è uguale: `t("tries", { n: 3 })`. Il browser riceve solo le chiavi che iniziano con `js.`.
- Le chiavi che finiscono con `_1` sono il singolare, quelle con `_n` il plurale.
- Le regole dei giochi (`help.<gioco>`) sono HTML: cambia il testo, non i tag.
- Se una chiave manca, al posto del testo compare la chiave stessa (es. `game.daily`): così te ne accorgi.

### Aggiungere una lingua (es. polacco)
1. Copia `src/lang/en.php` in `src/lang/pl.php` e traduci i testi (non le chiavi, non le parti `{...}`).
2. Aggiungi `'pl' => 'Polski'` in `LANGUAGES` dentro `src/config.php`.
3. Metti la bandiera in `public/assets/img/flags/pl.svg`.

Finché il file non esiste, la lingua non compare nel menu.
Nota: l'Anagramma funziona solo con lettere latine (nomi inglesi).

### Spegnere temporaneamente un gioco
In `src/config.php` metti `'enabled' => false`: sparisce dal menu e in home appare "In arrivo".

### Aggiungere un nuovo minigioco
1. **Regole**: `src/games/<Nome>Game.php`.
   - Se c'è un Pokémon segreto da indovinare, estendi `GuessGame` (vedi `SilhouetteGame.php`, è il più corto).
   - Altrimenti estendi `Game` (vedi `EffectiveGame.php`).
   - Metodi principali: `create()` prepara la partita, `answer()` controlla una risposta (restituisce un messaggio
     d'errore o `null`), `view()` cosa vede il giocatore, `solution()` cosa mostrare alla fine, `hints()`/`hint()` i suggerimenti.
2. **Pagina**: `public/<slug>/index.php` (copia quella di un altro gioco e cambia l'HTML del tabellone).
3. **Grafica**: `public/assets/css/<slug>.css` e `public/assets/js/<slug>.js` (copia `silhouette.js` come base).
4. **Elenco**: aggiungi il gioco in `GAMES` in `src/config.php`.
5. **Testi**: in **ogni** `src/lang/*.php` aggiungi `games.<slug>.title`, `games.<slug>.desc`, `help.<slug>` e i messaggi nuovi.

Menu, home, statistiche, giornaliero/allenamento e suggerimenti cliccabili funzionano da soli.

### Rendere un gioco più facile o difficile
Tutto è nella classe del gioco in `src/games/`:
- **Suggerimenti**: in `hints()`, `'after' => 3` vuol dire "si sblocca dopo 3 errori".
- **Silhouette**: la scala dello zoom è `ZOOM = [4.0, 3.2, …]` (un valore per errore).
- **Superefficace**: numero di domande e punti (`POINTS`).
- **Raggruppa**: errori consentiti in `maxErrors()`, categorie in `categories()`.
- **Griglia**: criteri in `criteria()`, soluzioni minime per casella in `MIN_SOLUTIONS`.

### Cambiare logo o sfondo
Sostituisci `public/assets/img/logo.png` (meglio PNG trasparente) o `background.webp` con un file con lo stesso nome.
Il logo viene mostrato largo al massimo 340 px: un'immagine larga 700–800 px basta ed è molto più leggera.
L'originale ad alta risoluzione è in `tools/logo-originale.png` (non pubblico). Per rimpicciolirne uno nuovo:
`ddev exec 'cd /var/www/html/public/assets/img && magick logo.png -trim +repage -resize 800x -strip logo.png'`
Se cambi le proporzioni, aggiorna anche `width`/`height` in `src/layout/header.php` (evita che la pagina "salti" mentre carica).

### Icona e anteprima nei social
- Icona della scheda: `public/assets/img/favicon.svg` (+ `favicon-32.png` e `apple-touch-icon.png` per telefoni e vecchi browser).
- Immagine dell'anteprima quando si condivide il link (WhatsApp, Telegram, Discord…): `og-image.jpg`, 1200×630.
  Le anteprime vengono salvate in cache dalle app: dopo averla cambiata possono servire giorni per vederla aggiornata.
- Il testo dell'anteprima è `site.description` in `src/lang/*.php`.

### Pagina "non trovata" (404)
`public/404.php`. In locale la mostra `public/index.php` per ogni indirizzo sconosciuto; sull'hosting Apache la
richiama `public/.htaccess` (`ErrorDocument 404`).

### Rigenerare i dati dei Pokémon
Serve solo se vuoi aggiungere informazioni nuove ai Pokémon.
```bash
python3 tools/fetch_pokemon.py          # data/pokemon.json + sprite (scarica da PokeAPI, qualche minuto)
ddev exec bash tools/fetch_artwork.sh   # artwork per la Silhouette (usa ImageMagick nel container)
```

---

## 4. Pubblicazione (hosting)

Sull'hosting (InfinityFree o altri con Apache) tutto il progetto sta dentro `htdocs/`.
Il file `.htaccess` nella cartella principale manda ogni indirizzo dentro `public/`: il visitatore vede `/classic/`,
il server legge `public/classic/`. `src/`, `data/`, `storage/` restano irraggiungibili (in più hanno il loro `.htaccess`).
In locale ddev usa nginx con `public/` come radice e ignora quel file.

### Ogni volta che vuoi aggiornare il sito online
Da PowerShell scrivi `wsl` per entrare in Linux, poi:
```bash
cd ~/lorenzo/pkdle
git add . && git commit -m "cosa hai cambiato" && git push    # 1. salva su GitHub
bash tools/build_deploy.sh                                     # 2. prepara build/htdocs
python3 tools/upload_ftp.py                                    # 3. carica SOLO i file cambiati (chiede la password FTP)
```
- `upload_ftp.py` ricorda cosa ha già caricato (`build/uploaded.json`); con `--all` ricarica tutto.
- Host e utente FTP stanno in `deploy.ini` (non va su git); la password la chiede ogni volta.
- Non cancella mai nulla sul server: `storage/` (giocatori, chiave delle sfide, statistiche) resta al sicuro.
- In alternativa puoi caricare `build/htdocs` con FileZilla, sempre senza cancellare `storage/`.

### Requisiti
- **PHP 8.2 o superiore** (usa `Random\Randomizer`), con **GD con supporto WebP** (per la Silhouette).
- La cartella `storage/` deve essere scrivibile dal server (sugli hosting condivisi lo è già).

### Controlli dopo ogni pubblicazione
- La home, un gioco e `/privacy/` si aprono; `/classic` senza barra finale porta a `/classic/`.
- Questi indirizzi devono dare **errore** (403 o 404), mai il contenuto:
  `/data/pokemon.json`, `/storage/secret.key`, `/src/config.php`.
- Una risposta in un gioco funziona e la Silhouette mostra l'immagine.

## Statistiche del sito (/admin/)
Pagina privata con giocatori e partite al giorno, per gioco. I dati sono in `storage/analytics/` (un file al giorno,
solo conteggi anonimi) e li scrive `src/Analytics.php`.
- Impostare o cambiare la password: `ddev exec php tools/admin_password.php` → crea `storage/admin.hash`,
  che va caricato sul server (lo fanno `build_deploy.sh` + `upload_ftp.py`).
- La pagina non è collegata da nessuna parte e i motori di ricerca non la indicizzano.

## 5. Privacy, cookie e diritti

- Cookie usati: `wtp` (sessione di gioco) e `lang` (lingua). Sono **tecnici**, quindi **non serve il banner** dei consensi.
- Il sito non carica nulla da siti esterni (niente font, script o immagini di terzi). Ko-fi è solo un link.
- **Se aggiungi** statistiche di visita (Google Analytics…), pubblicità o contenuti incorporati (YouTube…),
  diventa obbligatorio il banner dei consensi.
- La pagina **Privacy e cookie** è `public/privacy/index.php`; il testo è `privacy.body` in `src/lang/*.php`.
  Se la cambi (es. aggiungi un servizio esterno), aggiornala **in tutte le lingue** e cambia la data `PRIVACY_UPDATED`.
- Pokémon e i suoi nomi e immagini sono di Nintendo, Game Freak e The Pokémon Company: il sito è un fan game non ufficiale.
  La musica è originale (generata in `audio.js`), non quella dei giochi.

---

## 6. Se qualcosa non va

| Problema | Dove guardare |
|---|---|
| Pagina bianca o errore 500 | `ddev logs`, poi `ddev exec php -l <file>` sul file modificato |
| Un gioco non risponde | Strumenti per sviluppatori del browser (F12) → scheda *Console* (errori JS) e *Rete* (risposte di `api/game.php`) |
| Compare una chiave tipo `game.daily` al posto del testo | Manca in `src/lang/<lingua>.php` |
| Il giornaliero si può rifare | Il cookie `wtp` è stato cancellato, o è stato cancellato il file in `storage/sessions/` |
| Le sfide di oggi sono cambiate | È cambiata `storage/secret.key` |
| CSS/JS nuovi non si vedono | Ricarica con Ctrl+F5; controlla che il file sia incluso con `asset()` |
