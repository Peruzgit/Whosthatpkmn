<?php
// German texts: same keys as it.php.
return [
    'site.tagline' => 'Pokémon-Minispiele · Generationen I–V',
    'site.footer'  => 'Inoffizielles Fanspiel · Daten von PokeAPI · Pokémon ist eine Marke von Nintendo, Game Freak und The Pokémon Company',
    'site.kofi'    => 'Spendier mir einen Kaffee auf Ko-fi',
    'nav.home'     => 'Startseite',
    'nav.aria'     => 'Minispiele',
    'header.language' => 'Sprache',
    'header.kofi'     => 'Unterstütze mich',

    'settings.button'    => 'Einstellungen',
    'settings.title'     => 'Einstellungen',
    'settings.music'     => 'Hintergrundmusik',
    'settings.music_vol' => 'Musiklautstärke',
    'settings.sfx'       => 'Soundeffekte',
    'settings.sfx_vol'   => 'Effektlautstärke',
    'settings.anim'      => 'Animationen',
    'settings.cb'        => 'Farben für Farbenblinde',
    'settings.cb_note'   => '(Blau und Orange statt Grün und Rot)',
    'settings.stats'     => 'Statistiken',
    'settings.reset'     => 'Statistiken zurücksetzen',
    'settings.note'      => 'Die Musik ist ein eigenes Stück im 8-Bit-Stil. Die Einstellungen werden in diesem Browser gespeichert.',
    'settings.close'     => 'Schließen',

    'games.classic.title'    => 'Klassisch',
    'games.classic.desc'     => 'Errate das Pokémon anhand von Hinweisen: Typen, Generation, Farbe, Stufe, Größe und Gewicht.',
    'games.silhouette.title' => 'Silhouette',
    'games.silhouette.desc'  => 'Wer versteckt sich hinter dem Schatten?',
    'games.anagram.title'    => 'Anagramm',
    'games.anagram.desc'     => 'Bring die Buchstaben des Namens wieder in die richtige Reihenfolge.',
    'games.effective.title'  => 'Sehr effektiv',
    'games.effective.desc'   => 'Wie viel Schaden macht die Attacke? Teste dein Typenwissen.',
    'games.grid.title'       => 'Raster',
    'games.grid.desc'        => 'Füll das 3×3-Raster mit Pokémon, die zu Zeile und Spalte passen.',
    'games.groups.title'     => 'Gruppen',
    'games.groups.desc'      => '16 Pokémon, 4 versteckte Gruppen: Finde heraus, was sie gemeinsam haben.',

    'game.daily'     => 'Täglich',
    'game.practice'  => 'Training',
    'game.help_aria' => 'So wird gespielt',
    'game.new_round' => 'Neues Spiel',
    'game.give_up'   => 'Aufgeben',
    'game.hints'     => 'Hinweise',
    'game.got_it'    => 'Verstanden',
    'game.name_aria' => 'Name des Pokémon',

    'home.today'        => 'Heutige Herausforderungen',
    'home.done'         => '{done} von {total} geschafft',
    'home.all_done'     => ' – super gemacht!',
    'home.soon'         => 'Demnächst',
    'home.badge_won_1'  => 'Heute: gelöst mit 1 Versuch',
    'home.badge_won_n'  => 'Heute: gelöst mit {n} Versuchen',
    'home.badge_lost'   => 'Heute: nicht gelöst',
    'home.badge_doing'  => 'Heute: läuft noch',
    'home.badge_todo'   => 'Heute: noch offen',
    'home.streak'       => 'Serie',
    'home.best_streak'  => 'Beste Serie',
    'home.average'      => 'Durchschnitt',
    'home.record'       => 'Rekord',

    'classic.placeholder' => 'Gib einen Pokémon-Namen ein…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Typ 1', 'classic.col.type2' => 'Typ 2', 'classic.col.gen' => 'Gen.',
    'classic.col.color' => 'Farbe', 'classic.col.stage' => 'Stufe', 'classic.col.height' => 'Größe', 'classic.col.weight' => 'Gewicht',
    'silhouette.placeholder' => 'Wer ist das Pokémon?',
    'silhouette.alt'         => 'Silhouette des gesuchten Pokémon',
    'anagram.placeholder'    => 'Gib den Namen ein…',
    'anagram.try'            => 'Raten',
    'anagram.shuffle'        => 'Mischen',
    'anagram.letters_aria'   => 'Buchstaben zum Ordnen',
    'effective.move'         => 'Eine Attacke vom Typ',
    'effective.versus'       => 'gegen',
    'effective.answers_aria' => 'Effektivität',
    'grid.aria'              => '3×3-Raster',
    'grid.cancel'            => 'Abbrechen',
    'groups.aria'            => 'Pokémon zum Gruppieren',
    'groups.mix'             => 'Mischen',
    'groups.clear'           => 'Auswahl aufheben',
    'groups.send'            => 'Abschicken',

    'help.title' => 'So wird gespielt',
    'help.classic' => <<<'HTML'
        <p>Errate das geheime Pokémon (Nr. 1 bis Nr. 649). Nach jedem Versuch bekommt jedes Feld eine Farbe:</p>
        <ul>
          <li><b class="chip ok">Grün</b> richtiger Wert</li>
          <li><b class="chip part">Gelb</b> der Typ stimmt, steht aber an der anderen Stelle</li>
          <li><b class="chip no">Rot</b> falscher Wert</li>
          <li>▲ / ▼ der Wert des geheimen Pokémon ist höher / niedriger</li>
        </ul>
        <p>Nach 3, 6 und 9 Fehlern werden Hinweise freigeschaltet: Du siehst sie nur, wenn du sie anklickst.</p>
        <p>Die Typen sind die aus Pokémon Schwarze und Weiße Edition (kein Feen-Typ). Bei der Entwicklungsstufe zählen auch Baby-Pokémon mit (z. B. Piepi = Stufe 2).</p>
        <p><b>Täglich</b>: dasselbe Pokémon für alle, es wechselt um Mitternacht (italienische Zeit). <b>Training</b>: unbegrenzt viele Spiele, du kannst die Generationen auswählen.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Errate das Pokémon anhand seiner Silhouette (Nr. 1 bis Nr. 649). Zu Beginn siehst du nur einen vergrößerten Ausschnitt: Nach jedem Fehler wird die Ansicht größer. Du hast unbegrenzt viele Versuche.</p>
        <p>Nach 3, 5 und 7 Fehlern werden Hinweise freigeschaltet: Typ, Generation und Anfangsbuchstabe. Du siehst sie nur, wenn du sie anklickst.</p>
        <p><b>Täglich</b>: dieselbe Silhouette für alle, sie wechselt um Mitternacht (italienische Zeit). <b>Training</b>: unbegrenzt viele Spiele, du kannst die Generationen auswählen.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>Die Buchstaben eines Pokémon-Namens (Nr. 1 bis Nr. 649) wurden durcheinandergewürfelt: Bring sie wieder in die richtige Reihenfolge und gib den Namen ein. Beim Tippen werden die verwendeten Buchstaben ausgegraut.</p>
        <p>Leerzeichen, Punkte und Bindestriche zählen nicht: <b>Porygon-Z</b> wird zu PORYGONZ. Es gibt keine Pokémon mit Ziffern oder Sonderzeichen im Namen.</p>
        <p>Nach 2, 4 und 6 Fehlern werden Hinweise freigeschaltet: Typ, Anfangsbuchstabe und Silhouette. Du siehst sie nur, wenn du sie anklickst.</p>
        <p><b>Täglich</b>: dasselbe Anagramm für alle, es wechselt um Mitternacht (italienische Zeit). <b>Training</b>: unbegrenzt viele Spiele, du kannst die Generationen auswählen.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>Wähle bei jeder Frage, wie effektiv die Attacke gegen das Pokémon ist: <b>×0</b> (keine Wirkung), <b>×¼</b>, <b>×½</b> (nicht sehr effektiv), <b>×1</b>, <b>×2</b> oder <b>×4</b> (sehr effektiv).</p>
        <p>Hat das Pokémon zwei Typen, werden die Faktoren multipliziert: Feuer gegen Pflanze/Stahl = ×2 × ×2 = ×4.</p>
        <p>Du hast 3 Versuche pro Frage: <b>3 Punkte</b>, wenn du beim ersten richtig liegst, 2 beim zweiten, 1 beim dritten. Nach jedem Fehler wird ein Hinweis zur Frage freigeschaltet.</p>
        <p>Es gilt die Typentabelle der 5. Generation: kein Feen-Typ, und Stahl widersteht auch Geist und Unlicht.</p>
        <p><b>Täglich</b>: 10 Fragen, für alle gleich (höchstens 30 Punkte). <b>Training</b>: endlos viele Fragen, bis du eine Frage 3-mal falsch beantwortest.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Füll die 9 Felder: Jedes braucht ein Pokémon (Nr. 1 bis Nr. 649), das sowohl zu seiner <b>Zeile</b> als auch zu seiner <b>Spalte</b> passt. Zum Beispiel <i>Typ Feuer</i> × <i>Generation I</i>: Glumanda, Vulpix, Ponita…</p>
        <p>Jedes Pokémon darf nur einmal verwendet werden. Du hast unbegrenzt viele Versuche: Deine Punktzahl ist die Anzahl der Versuche (9 = perfekt).</p>
        <p>Einige Kriterien: <b>Basisform</b> = erste Stufe einer Entwicklungsreihe; <b>Letzte Entwicklung</b> = entwickelt und entwickelt sich nicht weiter; <b>Entwickelt sich nicht</b> = gar keine Entwicklungen. Baby-Pokémon zählen als Basisform. Typen, Gewichte und Größen sind die der 5. Generation.</p>
        <p>Nach 2, 4 und 6 Fehlern werden Hinweise freigeschaltet: wie viele Lösungen jedes Feld hat, Anfangsbuchstaben, eine Lösung.</p>
        <p><b>Täglich</b>: dasselbe Raster für alle, es wechselt um Mitternacht (italienische Zeit). <b>Training</b>: unbegrenzt viele Raster.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>16 Pokémon sind auf <b>4 versteckte Gruppen</b> zu je 4 verteilt: Finde heraus, was sie gemeinsam haben. Wähle 4 Pokémon aus und drück auf <b>Abschicken</b>; bilden sie eine Gruppe, erscheint ihr Name.</p>
        <p>Die Gruppen reichen von leicht bis knifflig:
          <span class="lv lv1">gelb</span> <span class="lv lv2">grün</span> <span class="lv lv3">blau</span> <span class="lv lv4">lila</span>.
          Manche sind einfach (gleicher Typ, gleiche Generation), andere kniffliger: Sie entwickeln sich durch einen Stein oder durch Tausch, sind Starter, Fossilien, Babys, nur weiblich…</p>
        <p>Jedes Pokémon gehört zu genau einer Gruppe. Hast du 3 von 4 richtig, sagen wir es dir. Du hast <b>4 Fehler</b>: Nach jedem wird der Name einer Gruppe freigeschaltet, die schwierigste zuerst.</p>
        <p>Daten der 5. Generation. <b>Täglich</b>: dasselbe Rätsel für alle. <b>Training</b>: unbegrenzt viele Rätsel.</p>
        HTML,

    'err.unknown_game'   => 'Unbekanntes Spiel oder unbekannter Modus.',
    'err.round_over'     => 'Das Spiel ist vorbei.',
    'err.practice_only'  => 'Nur im Trainingsmodus.',
    'err.unknown_action' => 'Unbekannte Aktion.',
    'err.hint_missing'   => 'Diesen Hinweis gibt es nicht.',
    'err.hint_locked'    => 'Dieser Hinweis ist noch gesperrt.',
    'err.not_found'      => 'Pokémon nicht gefunden.',
    'err.already_tried'  => 'Das hast du schon versucht.',
    'err.type_name'      => 'Gib den Namen des Pokémon ein.',
    'err.invalid_answer' => 'Ungültige Antwort.',
    'err.answer_tried'   => 'Diese Antwort hast du schon versucht.',
    'err.pick_cell'      => 'Wähle ein Feld.',
    'err.cell_full'      => 'Dieses Feld ist schon belegt.',
    'err.in_grid'        => '{name} ist schon im Raster: Jedes Pokémon darf nur einmal verwendet werden.',
    'err.select4'        => 'Wähle 4 Pokémon aus.',
    'err.only_free'      => 'Wähle nur Pokémon, die noch im Spiel sind.',
    'err.combo_tried'    => 'Diese Kombination hast du schon versucht.',

    'hint.initial'        => 'Anfangsbuchstabe',
    'hint.name_length'    => 'Länge des Namens',
    'hint.silhouette'     => 'Silhouette',
    'hint.type'           => 'Typ',
    'hint.generation'     => 'Generation',
    'hint.pokemon_types'  => 'Typen des Pokémon',
    'hint.per_type'       => 'Wirkung auf jeden Typ',
    'hint.counts'         => 'Anzahl der Lösungen',
    'hint.initials'       => 'Anfangsbuchstaben',
    'hint.one_solution'   => 'Eine Lösung',
    'hint.group1'         => 'Eine Gruppe',
    'hint.group2'         => 'Noch eine Gruppe',
    'hint.group3'         => 'Eine dritte Gruppe',
    'hint.starts_with'    => 'Der Name beginnt mit „{letter}“',
    'hint.letters'        => 'Der Name hat {n} Buchstaben',
    'hint.attack_on'      => '{attack} gegen {type} {mult}',
    'hint.counts_text'    => 'Jedes leere Feld zeigt, wie viele gültige Lösungen es hat',
    'hint.initials_text'  => 'Jedes leere Feld zeigt den Anfangsbuchstaben einer Lösung',
    'hint.goes_in'        => '„{name}“ gehört in {row} × {col}',
    'hint.no_empty'       => 'Keine leeren Felder',

    'score.tries'  => 'Versuche',
    'score.points' => 'Punkte',
    'score.errors' => 'Fehler',

    'type.normal' => 'Normal', 'type.fire' => 'Feuer', 'type.water' => 'Wasser', 'type.grass' => 'Pflanze', 'type.electric' => 'Elektro',
    'type.ice' => 'Eis', 'type.fighting' => 'Kampf', 'type.poison' => 'Gift', 'type.ground' => 'Boden', 'type.flying' => 'Flug',
    'type.psychic' => 'Psycho', 'type.bug' => 'Käfer', 'type.rock' => 'Gestein', 'type.ghost' => 'Geist', 'type.dragon' => 'Drache',
    'type.dark' => 'Unlicht', 'type.steel' => 'Stahl', 'type.none' => 'Keiner',
    'color.black' => 'Schwarz', 'color.blue' => 'Blau', 'color.brown' => 'Braun', 'color.gray' => 'Grau', 'color.green' => 'Grün',
    'color.pink' => 'Rosa', 'color.purple' => 'Lila', 'color.red' => 'Rot', 'color.white' => 'Weiß', 'color.yellow' => 'Gelb',

    'crit.type'       => 'Typ {type}',
    'crit.gen'        => 'Generation {gen}',
    'crit.color'      => 'Farbe: {color}',
    'crit.initial'    => 'Name beginnt mit {letter}',
    'crit.stage1'     => 'Basisform',
    'crit.stage2'     => 'Stufe 2',
    'crit.stage3'     => 'Stufe 3',
    'crit.final'      => 'Letzte Entwicklung',
    'crit.noevo'      => 'Entwickelt sich nicht',
    'crit.legendary'  => 'Legendär oder mysteriös',
    'crit.legendaries'=> 'Legendär und mysteriös',
    'crit.mono'       => 'Ein Typ',
    'crit.dual'       => 'Zwei Typen',
    'crit.heavy100'   => 'Wiegt 100 kg oder mehr',
    'crit.light5'     => 'Wiegt weniger als 5 kg',
    'crit.tall2'      => '2 m groß oder größer',
    'crit.small50'    => 'Kleiner als 50 cm',
    'crit.starter'    => 'Starter und ihre Entwicklungen',
    'crit.eevee'      => 'Evoli und seine Entwicklungen',
    'crit.wings'      => 'Haben Flügel',
    'crit.quadruped'  => 'Laufen auf vier Beinen',
    'crit.nolimbs'    => 'Keine Arme und keine Beine',
    'crit.baby'       => 'Baby-Pokémon',
    'crit.fossil'     => 'Aus einem Fossil wiederbelebt',
    'crit.stone'      => 'Entwickeln sich durch einen Stein',
    'crit.heavy200'   => 'Wiegen 200 kg oder mehr',
    'crit.trade'      => 'Entwickeln sich durch Tausch',
    'crit.friendship' => 'Entwickeln sich durch Freundschaft',
    'crit.genderless' => 'Geschlechtslos',
    'crit.female'     => 'Nur weiblich',
    'crit.male'       => 'Nur männlich',
    'crit.pseudo'     => 'Pseudo-legendäre Reihen',
    'crit.tiny'       => '30 cm groß oder kleiner',

    'js.connection_error' => 'Verbindungsfehler.',
    'js.tries'            => 'Versuche: {n}',
    'js.errors'           => 'Fehler: {e}/{max}',
    'js.unlock_1'         => 'Wird nach 1 Fehler freigeschaltet',
    'js.unlock_n'         => 'Wird nach {n} Fehlern freigeschaltet',
    'js.left_1'           => 'Noch 1',
    'js.left_n'           => 'Noch {n}',
    'js.click_reveal'     => 'Zum Aufdecken klicken',
    'js.was_won'          => 'Es war {name}!',
    'js.was_lost'         => 'Es war {name}…',
    'js.won'              => 'Geschafft!',
    'js.lost'             => 'Schade!',
    'js.solved_1'         => 'Gelöst mit 1 Versuch.',
    'js.solved_n'         => 'Gelöst mit {n} Versuchen.',
    'js.not_this_time'    => 'Diesmal nicht.',
    'js.copy_result'      => 'Ergebnis kopieren',
    'js.play_again'       => 'Nochmal spielen',
    'js.next_in'          => 'Nächste Herausforderung in {time}',
    'js.streak'           => 'Serie',
    'js.best_streak'      => 'Beste Serie',
    'js.games'            => 'Spiele',
    'js.average'          => 'Durchschnitt {label}',
    'js.record'           => 'Rekord',
    'js.chart_title'      => 'Spiele nach Anzahl der {label}',
    'js.copied'           => 'Kopiert!',
    'js.copy_failed'      => 'Kopieren fehlgeschlagen',
    'js.share_tries'      => '{n} Versuche',
    'js.giveup_confirm'   => 'Willst du wirklich aufgeben? Die Lösung wird angezeigt.',
    'js.generations'      => 'Generationen:',
    'js.reset_confirm'    => 'Alle Statistiken (Serien, Durchschnitte, Rekorde) aller Spiele zurücksetzen?',
    'js.kofi'             => 'Gefällt dir die Seite? Spendier mir einen Kaffee',

    'js.eff.status_daily'    => 'Frage {n} von {total} · {points} Punkte',
    'js.eff.status_practice' => 'Frage {n} · {points} Punkte',
    'js.eff.right'           => 'Richtig! {attack} gegen {name}: {label} (+{points})',
    'js.eff.wrong'           => 'Es war {label}: {attack} gegen {name}',
    'js.eff.master'          => 'Typen-Meister!',
    'js.eff.great'           => 'Super gemacht!',
    'js.eff.over'            => 'Spiel vorbei',
    'js.eff.line_daily'      => 'Du hast {p} von {max} Punkten erreicht.',
    'js.eff.line_practice_1' => '{p} Punkte in 1 Frage.',
    'js.eff.line_practice_n' => '{p} Punkte in {n} Fragen.',
    'js.eff.share'           => '{p}/{max} Punkte',
    'js.eff.question'        => 'Frage {n}',

    'js.grid.right'       => '{name}: richtig!',
    'js.grid.wrong'       => '{name} passt nicht: nicht {fails}.',
    'js.grid.nor'         => ' und nicht ',
    'js.grid.perfect'     => 'Perfektes Raster!',
    'js.grid.completed'   => 'Raster vollständig!',
    'js.grid.done_in'     => 'Geschafft mit {n} Versuchen.',
    'js.grid.done_perfect'=> 'Geschafft mit 9 Versuchen, ohne Fehler.',
    'js.grid.lost_line'   => 'Du hast {n} von 9 Feldern gefüllt. Die anderen zeigen eine Beispiellösung.',
    'js.grid.possible'    => '{n} möglich',
    'js.grid.solutions_1' => '1 Lösung',
    'js.grid.solutions_n' => '{n} Lösungen',
    'js.grid.cell_aria'   => '{row} und {col}',

    'js.groups.found'     => 'Gruppe gefunden!',
    'js.groups.one_away'  => 'Einer fehlt!',
    'js.groups.not_group' => 'Keine Gruppe.',
    'js.groups.lives'     => 'Verbleibende Fehler:',
    'js.groups.perfect'   => 'Perfekt!',
    'js.groups.all_found' => 'Alle Gruppen gefunden!',
    'js.groups.no_errors' => 'Ohne Fehler.',
    'js.groups.errors_1'  => 'Mit 1 Fehler.',
    'js.groups.errors_n'  => 'Mit {n} Fehlern.',
    'js.groups.lost_line' => 'Du hast {n} von 4 Gruppen gefunden.',
    'js.groups.share'     => '{n} Fehler',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => 'Errate das Pokémon des Tages! Sechs kostenlose Minispiele rund um Pokémon der Generationen I–V: Klassisch, Silhouette, Anagramm, Sehr effektiv, Raster und Gruppen.',
    'footer.privacy'   => 'Datenschutz & Cookies',
    'privacy.title'    => 'Datenschutz & Cookies',
    'privacy.updated'  => 'Zuletzt aktualisiert: {date}',
    'privacy.body'     => <<<'HTML'
      <p>Diese Website ist ein inoffizielles, kostenloses Fanspiel. Wir verlangen nie, dass du dich registrierst, und fragen weder nach deinem Namen noch nach deiner E-Mail-Adresse.
         Hier steht in einfachen Worten, welche Daten sie verwendet und warum.</p>

      <h2>Cookies</h2>
      <p>Wir verwenden nur <strong>technische Cookies</strong>, die für den Betrieb der Website nötig sind. Wir setzen keine Profiling-, Analyse-
         oder Werbe-Cookies ein, deshalb bitten wir dich nicht um deine Einwilligung.</p>
      <table>
        <tr><th>Name</th><th>Wofür es dient</th><th>Dauer</th></tr>
        <tr><td><code>wtp</code></td><td>Ein zufälliger Code, der deinen Browser mit deinen Spielen und Statistiken verknüpft. Er wird nur erstellt, wenn du spielst.</td><td>1 Jahr</td></tr>
        <tr><td><code>lang</code></td><td>Merkt sich die Sprache, die du im Flaggenmenü gewählt hast.</td><td>1 Jahr</td></tr>
      </table>
      <p>Deine Einstellungen (Musik, Lautstärke, Animationen, Farben) bleiben in deinem Browser (<em>localStorage</em>) und werden nie an den Server gesendet.</p>

      <h2>Auf dem Server gespeicherte Daten</h2>
      <p>Für die täglichen Herausforderungen, Serien und Rekorde speichert der Server deine Spiele und Statistiken in einer Datei, die nur mit
         dem zufälligen Code des Cookies <code>wtp</code> verknüpft ist. Diese Datei enthält nichts, was dich identifiziert.
         Sie wird nach einem Jahr ohne Spielen automatisch gelöscht.</p>
      <p>Wie bei jeder Website speichert der Hosting-Anbieter IP-Adresse, Browser und besuchte Seiten in seinen technischen Protokollen,
         aus Sicherheitsgründen und für den Serverbetrieb. Diese Protokolle verarbeitet der Anbieter nach seiner eigenen Datenschutzerklärung.
         Manche Anbieter setzen außerdem ein eigenes technisches Cookie zum Schutz vor Bots.</p>

      <p>Außerdem zählen wir anonym, wie viele Runden pro Tag in jedem Spiel gespielt werden, um zu sehen, welche Spiele am beliebtesten sind. Diese Zähler enthalten keine personenbezogenen Daten und keine IP-Adressen und erlauben es nicht, einen Spieler von einem Tag zum nächsten wiederzuerkennen.</p>

      <h2>Externe Dienste</h2>
      <p>Die Seiten laden nichts von anderen Websites: keine Schriftarten, Skripte, Werbung oder Analysedienste von Dritten.
         Der <strong>Ko-fi</strong>-Button ist ein einfacher Link: Nur wenn du darauf klickst, öffnest du die Website von Ko-fi, für die deren eigene Richtlinien gelten.</p>

      <h2>Deine Rechte</h2>
      <ul>
        <li>Du kannst deine Statistiken jederzeit unter <strong>Einstellungen → Statistiken zurücksetzen</strong> zurücksetzen.</li>
        <li>Du kannst die Cookies in den Einstellungen deines Browsers löschen: Dabei gehen deine Spiele und Statistiken verloren.</li>
        <li>Du hast die Rechte aus der EU-Datenschutz-Grundverordnung (DSGVO) und kannst dich an die Datenschutzbehörde
            deines Landes wenden.</li>
        <li>Bei Fragen kannst du uns über unsere <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a>-Seite schreiben.</li>
      </ul>

      <h2>Marken</h2>
      <p>Pokémon sowie alle zugehörigen Namen und Bilder sind Marken von Nintendo, Game Freak und The Pokémon Company.
         Diese Website ist weder mit ihnen verbunden noch von ihnen unterstützt. Die Pokémon-Daten stammen von PokeAPI. Die Musik ist ein Originalstück.</p>
      HTML,
    'notfound.title'   => 'Seite nicht gefunden',
    'notfound.text'    => 'Dieses Pokémon ist geflohen! Die gesuchte Seite existiert nicht oder wurde verschoben.',
    'notfound.home'    => 'Zurück zur Startseite',
];
