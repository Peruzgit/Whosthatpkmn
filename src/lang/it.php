<?php
// Italian texts. Every key must also exist in en.php.
// {name} parts are filled in by t('key', ['name' => ...]).
// Keys starting with "js." are sent to the browser (see js_texts() in src/bootstrap.php).
return [
    'site.tagline' => 'Minigiochi sui Pokémon · Generazioni I–V',
    'site.footer'  => 'Fan game non ufficiale · Dati da PokeAPI · Pokémon è un marchio di Nintendo, Game Freak e The Pokémon Company',
    'site.kofi'    => 'Offrimi un caffè su Ko-fi',
    'nav.home'     => 'Home',
    'nav.aria'     => 'Minigiochi',
    'header.language' => 'Lingua',
    'header.kofi'     => 'Supportami',

    'settings.button'    => 'Impostazioni',
    'settings.title'     => 'Impostazioni',
    'settings.music'     => 'Musica di sottofondo',
    'settings.music_vol' => 'Volume della musica',
    'settings.sfx'       => 'Effetti sonori',
    'settings.sfx_vol'   => 'Volume degli effetti',
    'settings.anim'      => 'Animazioni',
    'settings.cb'        => 'Colori per daltonici',
    'settings.cb_note'   => '(blu e arancione al posto di verde e rosso)',
    'settings.stats'     => 'Statistiche',
    'settings.reset'     => 'Azzera le statistiche',
    'settings.note'      => 'La musica è un brano originale in stile 8-bit. Le impostazioni restano salvate in questo browser.',
    'settings.close'     => 'Chiudi',

    'games.classic.title'    => 'Classico',
    'games.classic.desc'     => 'Indovina il Pokémon dagli indizi: tipi, generazione, colore, stadio, altezza e peso.',
    'games.silhouette.title' => 'Silhouette',
    'games.silhouette.desc'  => "Chi si nasconde dietro l'ombra?",
    'games.anagram.title'    => 'Anagramma',
    'games.anagram.desc'     => 'Rimetti in ordine le lettere del nome.',
    'games.effective.title'  => 'Superefficace',
    'games.effective.desc'   => 'Quanto fa male quella mossa? Metti alla prova la tabella dei tipi.',
    'games.grid.title'       => 'Griglia',
    'games.grid.desc'        => 'Riempi la griglia 3×3 con Pokémon che rispettano riga e colonna.',
    'games.groups.title'     => 'Raggruppa',
    'games.groups.desc'      => '16 Pokémon, 4 gruppi nascosti: trova cosa hanno in comune.',

    'game.daily'     => 'Giornaliero',
    'game.practice'  => 'Allenamento',
    'game.help_aria' => 'Come si gioca',
    'game.new_round' => 'Nuova partita',
    'game.give_up'   => 'Mi arrendo',
    'game.hints'     => 'Suggerimenti',
    'game.got_it'    => 'Ho capito',
    'game.name_aria' => 'Nome del Pokémon',

    'home.today'        => 'Le sfide di oggi',
    'home.done'         => '{done} di {total} completate',
    'home.all_done'     => ' — complimenti!',
    'home.soon'         => 'In arrivo',
    'home.badge_won_1'  => 'Oggi: risolto in 1 tentativo',
    'home.badge_won_n'  => 'Oggi: risolto in {n} tentativi',
    'home.badge_lost'   => 'Oggi: non risolto',
    'home.badge_doing'  => 'Oggi: in corso',
    'home.badge_todo'   => 'Oggi: da giocare',
    'home.streak'       => 'Serie',
    'home.best_streak'  => 'Serie migliore',
    'home.average'      => 'Media',
    'home.record'       => 'Record',

    // ---- game pages ----
    'classic.placeholder' => 'Scrivi il nome di un Pokémon…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Tipo 1', 'classic.col.type2' => 'Tipo 2', 'classic.col.gen' => 'Gen.',
    'classic.col.color' => 'Colore', 'classic.col.stage' => 'Stadio', 'classic.col.height' => 'Altezza', 'classic.col.weight' => 'Peso',
    'silhouette.placeholder' => 'Chi è quel Pokémon?',
    'silhouette.alt'         => 'Silhouette del Pokémon misterioso',
    'anagram.placeholder'    => 'Scrivi il nome…',
    'anagram.try'            => 'Prova',
    'anagram.shuffle'        => 'Mescola',
    'anagram.letters_aria'   => 'Lettere da riordinare',
    'effective.move'         => 'Una mossa di tipo',
    'effective.versus'       => 'contro',
    'effective.answers_aria' => 'Efficacia',
    'grid.aria'              => 'Griglia 3 per 3',
    'grid.cancel'            => 'Annulla',
    'groups.aria'            => 'Pokémon da raggruppare',
    'groups.mix'             => 'Mescola',
    'groups.clear'           => 'Deseleziona',
    'groups.send'            => 'Invia',

    'help.title' => 'Come si gioca',
    'help.classic' => <<<'HTML'
        <p>Indovina il Pokémon segreto (dal n. 1 al n. 649). Dopo ogni tentativo ogni casella si colora:</p>
        <ul>
          <li><b class="chip ok">Verde</b> valore corretto</li>
          <li><b class="chip part">Giallo</b> tipo presente ma nell'altra posizione</li>
          <li><b class="chip no">Rosso</b> valore sbagliato</li>
          <li>▲ / ▼ il valore del Pokémon segreto è più alto / più basso</li>
        </ul>
        <p>Dopo 3, 6 e 9 errori si sbloccano dei suggerimenti: li scopri solo se ci clicchi sopra.</p>
        <p>I tipi sono quelli di Pokémon Nero e Bianco (niente tipo Folletto). Lo stadio evolutivo conta anche le forme baby (es. Clefairy = stadio 2).</p>
        <p><b>Giornaliero</b>: stesso Pokémon per tutti, cambia a mezzanotte. <b>Allenamento</b>: partite illimitate, puoi scegliere le generazioni.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Indovina il Pokémon dalla sua silhouette (dal n. 1 al n. 649). Si parte da un dettaglio ingrandito: a ogni errore l'inquadratura si allarga. I tentativi sono illimitati.</p>
        <p>Dopo 3, 5 e 7 errori si sbloccano dei suggerimenti: tipo, generazione e iniziale. Li scopri solo se ci clicchi sopra.</p>
        <p><b>Giornaliero</b>: stessa silhouette per tutti, cambia a mezzanotte. <b>Allenamento</b>: partite illimitate, puoi scegliere le generazioni.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>Le lettere del nome di un Pokémon (dal n. 1 al n. 649) sono state mescolate: rimettile in ordine e scrivi il nome. Mentre scrivi, le lettere usate si spengono.</p>
        <p>Spazi, punti e trattini non contano: <b>Mr. Mime</b> diventa MRMIME. Non ci sono Pokémon con numeri o simboli nel nome.</p>
        <p>Dopo 2, 4 e 6 errori si sbloccano dei suggerimenti: tipo, iniziale e silhouette. Li scopri solo se ci clicchi sopra.</p>
        <p><b>Giornaliero</b>: stesso anagramma per tutti, cambia a mezzanotte. <b>Allenamento</b>: partite illimitate, puoi scegliere le generazioni.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>Per ogni domanda scegli quanto è efficace la mossa contro il Pokémon: <b>×0</b> (nessun effetto), <b>×¼</b>, <b>×½</b> (poco efficace), <b>×1</b>, <b>×2</b> o <b>×4</b> (superefficace).</p>
        <p>Se il Pokémon ha due tipi, i moltiplicatori si moltiplicano: Fuoco contro Erba/Acciaio = ×2 × ×2 = ×4.</p>
        <p>Hai 3 tentativi per domanda: <b>3 punti</b> se rispondi giusto al primo, 2 al secondo, 1 al terzo. Dopo ogni errore si sblocca un suggerimento sulla domanda.</p>
        <p>Vale la tabella dei tipi della quinta generazione: niente tipo Folletto, e Acciaio resiste anche a Spettro e Buio.</p>
        <p><b>Giornaliero</b>: 10 domande uguali per tutti (massimo 30 punti). <b>Allenamento</b>: domande senza fine, finché non sbagli una domanda per 3 volte.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Riempi le 9 caselle: ognuna vuole un Pokémon (dal n. 1 al n. 649) che rispetti sia la sua <b>riga</b> sia la sua <b>colonna</b>. Per esempio <i>Tipo Fuoco</i> × <i>Generazione I</i>: Charmander, Vulpix, Ponyta…</p>
        <p>Ogni Pokémon si può usare una volta sola. I tentativi sono illimitati: il punteggio è quanti ne usi (9 = perfetto).</p>
        <p>Alcuni criteri: <b>Forma base</b> = primo stadio di una linea che si evolve; <b>Ultima evoluzione</b> = evoluto e non si evolve più; <b>Non si evolve</b> = nessuna evoluzione. Le forme baby contano come forma base. Tipi, pesi e altezze sono quelli della quinta generazione.</p>
        <p>Dopo 2, 4 e 6 errori si sbloccano dei suggerimenti: quante soluzioni ha ogni casella, le iniziali, una soluzione.</p>
        <p><b>Giornaliero</b>: stessa griglia per tutti, cambia a mezzanotte. <b>Allenamento</b>: griglie illimitate.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>Ci sono 16 Pokémon divisi in <b>4 gruppi nascosti</b> da 4: trova cosa li accomuna. Seleziona 4 Pokémon e premi <b>Invia</b>; se formano un gruppo, compare il suo nome.</p>
        <p>I gruppi vanno dal più facile al più difficile:
          <span class="lv lv1">giallo</span> <span class="lv lv2">verde</span> <span class="lv lv3">blu</span> <span class="lv lv4">viola</span>.
          Alcuni sono semplici (stesso tipo, stessa generazione), altri più furbi: si evolvono con una pietra o con uno scambio, sono starter, fossili, baby, solo femmine…</p>
        <p>Ogni Pokémon appartiene a un solo gruppo. Se ne azzecchi 3 su 4 te lo diciamo. Hai <b>4 errori</b>: dopo ogni errore si sblocca il nome di un gruppo, dal più difficile.</p>
        <p>Valgono i dati della quinta generazione. <b>Giornaliero</b>: stesso puzzle per tutti. <b>Allenamento</b>: puzzle illimitati.</p>
        HTML,

    // ---- server messages ----
    'err.unknown_game'   => 'Gioco o modalità sconosciuti.',
    'err.round_over'     => 'La partita è finita.',
    'err.practice_only'  => 'Solo in allenamento.',
    'err.unknown_action' => 'Azione sconosciuta.',
    'err.hint_missing'   => 'Suggerimento inesistente.',
    'err.hint_locked'    => 'Questo suggerimento è ancora bloccato.',
    'err.not_found'      => 'Pokémon non trovato.',
    'err.already_tried'  => 'Lo hai già provato.',
    'err.type_name'      => 'Scrivi il nome del Pokémon.',
    'err.invalid_answer' => 'Risposta non valida.',
    'err.answer_tried'   => 'Hai già provato questa risposta.',
    'err.pick_cell'      => 'Scegli una casella.',
    'err.cell_full'      => 'Questa casella è già piena.',
    'err.in_grid'        => '{name} è già nella griglia: ogni Pokémon si usa una volta sola.',
    'err.select4'        => 'Seleziona 4 Pokémon.',
    'err.only_free'      => 'Seleziona solo Pokémon ancora in gioco.',
    'err.combo_tried'    => 'Hai già provato questa combinazione.',

    'hint.initial'        => 'Iniziale',
    'hint.name_length'    => 'Lunghezza del nome',
    'hint.silhouette'     => 'Silhouette',
    'hint.type'           => 'Tipo',
    'hint.generation'     => 'Generazione',
    'hint.pokemon_types'  => 'Tipi del Pokémon',
    'hint.per_type'       => 'Efficacia su ogni tipo',
    'hint.counts'         => 'Quante soluzioni',
    'hint.initials'       => 'Iniziali',
    'hint.one_solution'   => 'Una soluzione',
    'hint.group1'         => 'Un gruppo',
    'hint.group2'         => 'Un altro gruppo',
    'hint.group3'         => 'Un terzo gruppo',
    'hint.starts_with'    => 'Il nome inizia con «{letter}»',
    'hint.letters'        => 'Il nome ha {n} lettere',
    'hint.attack_on'      => '{attack} su {type} {mult}',
    'hint.counts_text'    => 'Ogni casella vuota mostra quante risposte valide ha',
    'hint.initials_text'  => "Ogni casella vuota mostra l'iniziale di una risposta",
    'hint.goes_in'        => '«{name}» va in {row} × {col}',
    'hint.no_empty'       => 'Nessuna casella vuota',

    'score.tries'  => 'tentativi',
    'score.points' => 'punti',
    'score.errors' => 'errori',

    'type.normal' => 'Normale', 'type.fire' => 'Fuoco', 'type.water' => 'Acqua', 'type.grass' => 'Erba', 'type.electric' => 'Elettro',
    'type.ice' => 'Ghiaccio', 'type.fighting' => 'Lotta', 'type.poison' => 'Veleno', 'type.ground' => 'Terra', 'type.flying' => 'Volante',
    'type.psychic' => 'Psico', 'type.bug' => 'Coleottero', 'type.rock' => 'Roccia', 'type.ghost' => 'Spettro', 'type.dragon' => 'Drago',
    'type.dark' => 'Buio', 'type.steel' => 'Acciaio', 'type.none' => 'Nessuno',
    'color.black' => 'Nero', 'color.blue' => 'Blu', 'color.brown' => 'Marrone', 'color.gray' => 'Grigio', 'color.green' => 'Verde',
    'color.pink' => 'Rosa', 'color.purple' => 'Viola', 'color.red' => 'Rosso', 'color.white' => 'Bianco', 'color.yellow' => 'Giallo',

    // criteria of Grid and Raggruppa
    'crit.type'       => 'Tipo {type}',
    'crit.gen'        => 'Generazione {gen}',
    'crit.color'      => 'Colore {color}',
    'crit.initial'    => 'Il nome inizia con {letter}',
    'crit.stage1'     => 'Forma base',
    'crit.stage2'     => 'Stadio 2',
    'crit.stage3'     => 'Stadio 3',
    'crit.final'      => 'Ultima evoluzione',
    'crit.noevo'      => 'Non si evolve',
    'crit.legendary'  => 'Leggendario o mitico',
    'crit.legendaries'=> 'Leggendari e mitici',
    'crit.mono'       => 'Un solo tipo',
    'crit.dual'       => 'Due tipi',
    'crit.heavy100'   => 'Pesa 100 kg o più',
    'crit.light5'     => 'Pesa meno di 5 kg',
    'crit.tall2'      => 'Alto 2 m o più',
    'crit.small50'    => 'Alto meno di 50 cm',
    'crit.starter'    => 'Starter e loro evoluzioni',
    'crit.eevee'      => 'Eevee e le sue evoluzioni',
    'crit.wings'      => 'Hanno le ali',
    'crit.quadruped'  => 'Camminano a quattro zampe',
    'crit.nolimbs'    => 'Senza braccia né gambe',
    'crit.baby'       => 'Pokémon baby',
    'crit.fossil'     => 'Rinati da un fossile',
    'crit.stone'      => 'Si evolvono con una pietra',
    'crit.heavy200'   => 'Pesano 200 kg o più',
    'crit.trade'      => 'Si evolvono con uno scambio',
    'crit.friendship' => "Si evolvono con l'affetto",
    'crit.genderless' => 'Senza sesso',
    'crit.female'     => 'Solo femmine',
    'crit.male'       => 'Solo maschi',
    'crit.pseudo'     => 'Linee degli pseudo-leggendari',
    'crit.tiny'       => 'Alti 30 cm o meno',

    // ---- browser texts ----
    'js.connection_error' => 'Errore di connessione.',
    'js.tries'            => 'Tentativi: {n}',
    'js.errors'           => 'Errori: {e}/{max}',
    'js.unlock_1'         => 'Si sblocca dopo 1 errore',
    'js.unlock_n'         => 'Si sblocca dopo {n} errori',
    'js.left_1'           => 'manca 1',
    'js.left_n'           => 'mancano {n}',
    'js.click_reveal'     => 'Clicca per scoprirlo',
    'js.was_won'          => 'Era {name}!',
    'js.was_lost'         => 'Era {name}…',
    'js.won'              => "Ce l'hai fatta!",
    'js.lost'             => 'Peccato!',
    'js.solved_1'         => 'Risolto in 1 tentativo.',
    'js.solved_n'         => 'Risolto in {n} tentativi.',
    'js.not_this_time'    => 'Questa volta non è andata.',
    'js.copy_result'      => 'Copia risultato',
    'js.play_again'       => 'Gioca ancora',
    'js.next_in'          => 'Nuova sfida tra {time}',
    'js.streak'           => 'Serie',
    'js.best_streak'      => 'Serie migliore',
    'js.games'            => 'Partite',
    'js.average'          => 'Media {label}',
    'js.record'           => 'Record',
    'js.chart_title'      => 'Partite per numero di {label}',
    'js.copied'           => 'Copiato!',
    'js.copy_failed'      => 'Copia non riuscita',
    'js.share_tries'      => '{n} tentativi',
    'js.giveup_confirm'   => 'Vuoi davvero arrenderti? La soluzione verrà mostrata.',
    'js.generations'      => 'Generazioni:',
    'js.reset_confirm'    => 'Azzerare tutte le statistiche (serie, medie, record) di tutti i giochi?',
    'js.kofi'             => 'Ti piace il sito? Offrimi un caffè',

    'js.eff.status_daily'    => 'Domanda {n} di {total} · {points} punti',
    'js.eff.status_practice' => 'Domanda {n} · {points} punti',
    'js.eff.right'           => 'Giusto! {attack} contro {name}: {label} (+{points})',
    'js.eff.wrong'           => 'Era {label}: {attack} contro {name}',
    'js.eff.master'          => 'Maestro dei tipi!',
    'js.eff.great'           => 'Ottimo lavoro!',
    'js.eff.over'            => 'Partita finita',
    'js.eff.line_daily'      => 'Hai fatto {p} punti su {max}.',
    'js.eff.line_practice_1' => '{p} punti in 1 domanda.',
    'js.eff.line_practice_n' => '{p} punti in {n} domande.',
    'js.eff.share'           => '{p}/{max} punti',
    'js.eff.question'        => 'Domanda {n}',

    'js.grid.right'       => '{name}: giusto!',
    'js.grid.wrong'       => '{name} non va bene: non è {fails}.',
    'js.grid.nor'         => ' né ',
    'js.grid.perfect'     => 'Griglia perfetta!',
    'js.grid.completed'   => 'Griglia completata!',
    'js.grid.done_in'     => 'Completata in {n} tentativi.',
    'js.grid.done_perfect'=> 'Completata in 9 tentativi, senza errori.',
    'js.grid.lost_line'   => 'Hai riempito {n} caselle su 9. Nelle altre trovi un esempio di risposta.',
    'js.grid.possible'    => '{n} possibili',
    'js.grid.solutions_1' => '1 soluzione',
    'js.grid.solutions_n' => '{n} soluzioni',
    'js.grid.cell_aria'   => '{row} e {col}',

    'js.groups.found'     => 'Gruppo trovato!',
    'js.groups.one_away'  => 'Ne manca uno!',
    'js.groups.not_group' => 'Non è un gruppo.',
    'js.groups.lives'     => 'Errori rimasti:',
    'js.groups.perfect'   => 'Perfetto!',
    'js.groups.all_found' => 'Tutti i gruppi trovati!',
    'js.groups.no_errors' => 'Nessun errore.',
    'js.groups.errors_1'  => 'Con 1 errore.',
    'js.groups.errors_n'  => 'Con {n} errori.',
    'js.groups.lost_line' => 'Hai trovato {n} gruppi su 4.',
    'js.groups.share'     => '{n} errori',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => 'Indovina il Pokémon del giorno! Sei minigiochi gratuiti sui Pokémon delle generazioni I–V: classico, silhouette, anagramma, superefficace, griglia e raggruppa.',
    'footer.privacy'   => 'Privacy e cookie',
    'privacy.title'    => 'Privacy e cookie',
    'privacy.updated'  => 'Ultimo aggiornamento: {date}',
    'privacy.body'     => <<<'HTML'
      <p>Questo sito è un fan game non ufficiale e gratuito. Non ti chiediamo di registrarti, né il tuo nome o la tua email.
         Qui trovi, in modo semplice, quali dati usa e perché.</p>

      <h2>Cookie</h2>
      <p>Usiamo solo <strong>cookie tecnici</strong>, necessari al funzionamento del sito. Non usiamo cookie di profilazione,
         di statistica o di pubblicità, quindi non ti chiediamo il consenso.</p>
      <table>
        <tr><th>Nome</th><th>A cosa serve</th><th>Durata</th></tr>
        <tr><td><code>wtp</code></td><td>Un codice casuale che collega il tuo browser alle tue partite e statistiche. Viene creato solo quando giochi.</td><td>1 anno</td></tr>
        <tr><td><code>lang</code></td><td>Ricorda la lingua che hai scelto dal menu delle bandiere.</td><td>1 anno</td></tr>
      </table>
      <p>Le impostazioni (musica, volume, animazioni, colori) restano nel tuo browser (<em>localStorage</em>) e non vengono mai inviate al server.</p>

      <h2>Dati salvati sul server</h2>
      <p>Per far funzionare sfide giornaliere, serie e record, il server salva le tue partite e statistiche in un file
         collegato solo al codice casuale del cookie <code>wtp</code>. Questo file non contiene dati che ti identificano.
         Viene cancellato automaticamente dopo un anno in cui non giochi.</p>
      <p>Come ogni sito, il servizio di hosting registra nei suoi log tecnici l'indirizzo IP, il browser e le pagine visitate,
         per sicurezza e per il funzionamento del server. Questi log sono gestiti dall'hosting secondo la sua informativa.
         Alcuni hosting possono impostare anche un loro cookie tecnico di protezione dai bot.</p>

      <p>Contiamo anche, in forma anonima, quante partite si giocano ogni giorno in ogni gioco, per capire quali giochi piacciono di più. Questi conteggi non contengono dati personali né indirizzi IP e non permettono di riconoscere un giocatore da un giorno all'altro.</p>

      <h2>Servizi esterni</h2>
      <p>Le pagine non caricano nulla da altri siti: niente font, script, pubblicità o strumenti di analisi di terzi.
         Il pulsante <strong>Ko-fi</strong> è un semplice link: solo se lo clicchi apri il sito di Ko-fi, che ha la sua informativa.</p>

      <h2>I tuoi diritti</h2>
      <ul>
        <li>Puoi azzerare in qualsiasi momento le tue statistiche dalle <strong>Impostazioni → Azzera le statistiche</strong>.</li>
        <li>Puoi cancellare i cookie dalle impostazioni del browser: perderai partite e statistiche.</li>
        <li>Hai i diritti previsti dal Regolamento europeo (GDPR) e puoi rivolgerti all'autorità per la protezione dei dati
            del tuo Paese (in Italia, il Garante per la protezione dei dati personali).</li>
        <li>Per qualsiasi domanda puoi scriverci tramite la nostra pagina <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a>.</li>
      </ul>

      <h2>Marchi</h2>
      <p>Pokémon e tutti i nomi e le immagini collegati sono marchi di Nintendo, Game Freak e The Pokémon Company.
         Questo sito non è affiliato né approvato da loro. I dati dei Pokémon vengono da PokeAPI. La musica è un brano originale.</p>
      HTML,
    'notfound.title'   => 'Pagina non trovata',
    'notfound.text'    => 'Questo Pokémon è scappato! La pagina che cerchi non esiste o è stata spostata.',
    'notfound.home'    => 'Torna alla home',
];
