<?php
// French texts: same keys as it.php.
return [
    'site.tagline' => 'Mini-jeux Pokémon · Générations I–V',
    'site.footer'  => 'Jeu de fan non officiel · Données de PokeAPI · Pokémon est une marque de Nintendo, Game Freak et The Pokémon Company',
    'site.kofi'    => 'Offre-moi un café sur Ko-fi',
    'nav.home'     => 'Accueil',
    'nav.aria'     => 'Mini-jeux',
    'header.language' => 'Langue',
    'header.kofi'     => 'Me soutenir',

    'settings.button'    => 'Paramètres',
    'settings.title'     => 'Paramètres',
    'settings.music'     => 'Musique de fond',
    'settings.music_vol' => 'Volume de la musique',
    'settings.sfx'       => 'Effets sonores',
    'settings.sfx_vol'   => 'Volume des effets',
    'settings.anim'      => 'Animations',
    'settings.cb'        => 'Couleurs pour daltoniens',
    'settings.cb_note'   => '(bleu et orange au lieu de vert et rouge)',
    'settings.stats'     => 'Statistiques',
    'settings.reset'     => 'Réinitialiser les statistiques',
    'settings.note'      => 'La musique est une composition originale de style 8 bits. Les paramètres sont enregistrés dans ce navigateur.',
    'settings.close'     => 'Fermer',

    'games.classic.title'    => 'Classique',
    'games.classic.desc'     => 'Devine le Pokémon grâce aux indices : types, génération, couleur, stade, taille et poids.',
    'games.silhouette.title' => 'Silhouette',
    'games.silhouette.desc'  => 'Qui se cache derrière l\'ombre ?',
    'games.anagram.title'    => 'Anagramme',
    'games.anagram.desc'     => 'Remets les lettres du nom dans l\'ordre.',
    'games.effective.title'  => 'Super efficace',
    'games.effective.desc'   => 'Combien fait mal cette attaque ? Teste ta table des types.',
    'games.grid.title'       => 'Grille',
    'games.grid.desc'        => 'Remplis la grille 3×3 avec des Pokémon qui correspondent à la ligne et à la colonne.',
    'games.groups.title'     => 'Groupes',
    'games.groups.desc'      => '16 Pokémon, 4 groupes cachés : trouve ce qu\'ils ont en commun.',

    'game.daily'     => 'Du jour',
    'game.practice'  => 'Entraînement',
    'game.help_aria' => 'Comment jouer',
    'game.new_round' => 'Nouvelle partie',
    'game.give_up'   => 'Abandonner',
    'game.hints'     => 'Indices',
    'game.got_it'    => 'Compris',
    'game.name_aria' => 'Nom du Pokémon',

    'home.today'        => 'Défis du jour',
    'home.done'         => '{done} sur {total} terminés',
    'home.all_done'     => ' — bravo !',
    'home.soon'         => 'Bientôt disponible',
    'home.badge_won_1'  => 'Aujourd\'hui : trouvé en 1 essai',
    'home.badge_won_n'  => 'Aujourd\'hui : trouvé en {n} essais',
    'home.badge_lost'   => 'Aujourd\'hui : pas trouvé',
    'home.badge_doing'  => 'Aujourd\'hui : en cours',
    'home.badge_todo'   => 'Aujourd\'hui : à jouer',
    'home.streak'       => 'Série',
    'home.best_streak'  => 'Meilleure série',
    'home.average'      => 'Moyenne',
    'home.record'       => 'Record',

    'classic.placeholder' => 'Tape le nom d\'un Pokémon…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Type 1', 'classic.col.type2' => 'Type 2', 'classic.col.gen' => 'Gén.',
    'classic.col.color' => 'Couleur', 'classic.col.stage' => 'Stade', 'classic.col.height' => 'Taille', 'classic.col.weight' => 'Poids',
    'silhouette.placeholder' => 'Quel est ce Pokémon ?',
    'silhouette.alt'         => 'Silhouette du Pokémon mystère',
    'anagram.placeholder'    => 'Tape le nom…',
    'anagram.try'            => 'Essayer',
    'anagram.shuffle'        => 'Mélanger',
    'anagram.letters_aria'   => 'Lettres à remettre en ordre',
    'effective.move'         => 'Une attaque de type',
    'effective.versus'       => 'contre',
    'effective.answers_aria' => 'Efficacité',
    'grid.aria'              => 'Grille 3 sur 3',
    'grid.cancel'            => 'Annuler',
    'groups.aria'            => 'Pokémon à regrouper',
    'groups.mix'             => 'Mélanger',
    'groups.clear'           => 'Désélectionner',
    'groups.send'            => 'Valider',

    'help.title' => 'Comment jouer',
    'help.classic' => <<<'HTML'
        <p>Devine le Pokémon secret (du n° 1 au n° 649). Après chaque proposition, chaque case prend une couleur :</p>
        <ul>
          <li><b class="chip ok">Vert</b> valeur correcte</li>
          <li><b class="chip part">Jaune</b> le type est présent, mais dans l'autre case</li>
          <li><b class="chip no">Rouge</b> valeur incorrecte</li>
          <li>▲ / ▼ la valeur du Pokémon secret est plus haute / plus basse</li>
        </ul>
        <p>Après 3, 6 et 9 erreurs, des indices se débloquent : tu ne les vois que si tu cliques dessus.</p>
        <p>Les types sont ceux de Pokémon Noir et Blanc (pas de type Fée). Le stade d'évolution compte aussi les bébés (ex. Mélofée = stade 2).</p>
        <p><b>Du jour</b> : le même Pokémon pour tout le monde, il change à minuit (heure italienne). <b>Entraînement</b> : parties illimitées, tu peux choisir les générations.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Devine le Pokémon d'après sa silhouette (du n° 1 au n° 649). Au début, l'image est zoomée sur un détail : après chaque erreur, la vue s'élargit. Les essais sont illimités.</p>
        <p>Après 3, 5 et 7 erreurs, des indices se débloquent : type, génération et première lettre. Tu ne les vois que si tu cliques dessus.</p>
        <p><b>Du jour</b> : la même silhouette pour tout le monde, elle change à minuit (heure italienne). <b>Entraînement</b> : parties illimitées, tu peux choisir les générations.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>Les lettres du nom d'un Pokémon (du n° 1 au n° 649) ont été mélangées : remets-les dans l'ordre et tape le nom. Pendant que tu tapes, les lettres utilisées s'éteignent.</p>
        <p>Les espaces, points et tirets ne comptent pas : <b>M. Mime</b> devient MMIME. Aucun Pokémon n'a de chiffres ou de symboles dans son nom.</p>
        <p>Après 2, 4 et 6 erreurs, des indices se débloquent : type, première lettre et silhouette. Tu ne les vois que si tu cliques dessus.</p>
        <p><b>Du jour</b> : la même anagramme pour tout le monde, elle change à minuit (heure italienne). <b>Entraînement</b> : parties illimitées, tu peux choisir les générations.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>Pour chaque question, choisis l'efficacité de l'attaque contre le Pokémon : <b>×0</b> (aucun effet), <b>×¼</b>, <b>×½</b> (pas très efficace), <b>×1</b>, <b>×2</b> ou <b>×4</b> (super efficace).</p>
        <p>Si le Pokémon a deux types, les multiplicateurs se multiplient : Feu contre Plante/Acier = ×2 × ×2 = ×4.</p>
        <p>Tu as 3 essais par question : <b>3 points</b> si tu trouves au premier, 2 au deuxième, 1 au troisième. Après chaque erreur, un indice sur la question se débloque.</p>
        <p>La table des types est celle de la Génération V : pas de type Fée, et Acier résiste aussi à Spectre et Ténèbres.</p>
        <p><b>Du jour</b> : 10 questions, les mêmes pour tout le monde (30 points maximum). <b>Entraînement</b> : questions à l'infini, jusqu'à ce que tu rates une question 3 fois.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Remplis les 9 cases : chacune attend un Pokémon (du n° 1 au n° 649) qui correspond à la fois à sa <b>ligne</b> et à sa <b>colonne</b>. Par exemple <i>Type Feu</i> × <i>Génération I</i> : Salamèche, Goupix, Ponyta…</p>
        <p>Chaque Pokémon ne peut être utilisé qu'une fois. Les essais sont illimités : le score est le nombre d'essais utilisés (9 = parfait).</p>
        <p>Quelques critères : <b>Forme de base</b> = premier stade d'une lignée qui évolue ; <b>Évolution finale</b> = a évolué et n'évolue plus ; <b>N'évolue pas</b> = aucune évolution. Les bébés comptent comme formes de base. Types, poids et tailles sont ceux de la Génération V.</p>
        <p>Après 2, 4 et 6 erreurs, des indices se débloquent : nombre de réponses par case, premières lettres, une réponse.</p>
        <p><b>Du jour</b> : la même grille pour tout le monde, elle change à minuit (heure italienne). <b>Entraînement</b> : grilles illimitées.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>Il y a 16 Pokémon répartis en <b>4 groupes cachés</b> de 4 : trouve ce qu'ils ont en commun. Sélectionne 4 Pokémon et appuie sur <b>Valider</b> ; s'ils forment un groupe, son nom apparaît.</p>
        <p>Les groupes vont du plus facile au plus retors :
          <span class="lv lv1">jaune</span> <span class="lv lv2">vert</span> <span class="lv lv3">bleu</span> <span class="lv lv4">violet</span>.
          Certains sont simples (même type, même génération), d'autres plus subtils : ils évoluent avec une pierre ou par échange, ce sont des starters, des fossiles, des bébés, uniquement femelles…</p>
        <p>Chaque Pokémon appartient à un seul groupe. Si tu en as 3 sur 4, on te le dit. Tu as droit à <b>4 erreurs</b> : après chacune, le nom d'un groupe se débloque, le plus difficile d'abord.</p>
        <p>Données de la Génération V. <b>Du jour</b> : le même puzzle pour tout le monde. <b>Entraînement</b> : puzzles illimités.</p>
        HTML,

    'err.unknown_game'   => 'Jeu ou mode inconnu.',
    'err.round_over'     => 'La partie est terminée.',
    'err.practice_only'  => 'Uniquement en mode Entraînement.',
    'err.unknown_action' => 'Action inconnue.',
    'err.hint_missing'   => 'Cet indice n\'existe pas.',
    'err.hint_locked'    => 'Cet indice est encore verrouillé.',
    'err.not_found'      => 'Pokémon introuvable.',
    'err.already_tried'  => 'Tu l\'as déjà essayé.',
    'err.type_name'      => 'Tape le nom du Pokémon.',
    'err.invalid_answer' => 'Réponse non valide.',
    'err.answer_tried'   => 'Tu as déjà essayé cette réponse.',
    'err.pick_cell'      => 'Choisis une case.',
    'err.cell_full'      => 'Cette case est déjà remplie.',
    'err.in_grid'        => '{name} est déjà dans la grille : chaque Pokémon ne peut être utilisé qu\'une fois.',
    'err.select4'        => 'Sélectionne 4 Pokémon.',
    'err.only_free'      => 'Sélectionne uniquement des Pokémon encore en jeu.',
    'err.combo_tried'    => 'Tu as déjà essayé cette combinaison.',

    'hint.initial'        => 'Première lettre',
    'hint.name_length'    => 'Longueur du nom',
    'hint.silhouette'     => 'Silhouette',
    'hint.type'           => 'Type',
    'hint.generation'     => 'Génération',
    'hint.pokemon_types'  => 'Types du Pokémon',
    'hint.per_type'       => 'Effet sur chaque type',
    'hint.counts'         => 'Nombre de réponses',
    'hint.initials'       => 'Premières lettres',
    'hint.one_solution'   => 'Une réponse',
    'hint.group1'         => 'Un groupe',
    'hint.group2'         => 'Un autre groupe',
    'hint.group3'         => 'Un troisième groupe',
    'hint.starts_with'    => 'Le nom commence par « {letter} »',
    'hint.letters'        => 'Le nom a {n} lettres',
    'hint.attack_on'      => '{attack} sur {type} {mult}',
    'hint.counts_text'    => 'Chaque case vide indique son nombre de réponses valides',
    'hint.initials_text'  => 'Chaque case vide indique la première lettre d\'une réponse',
    'hint.goes_in'        => '« {name} » va en {row} × {col}',
    'hint.no_empty'       => 'Aucune case vide',

    'score.tries'  => 'essais',
    'score.points' => 'points',
    'score.errors' => 'erreurs',

    'type.normal' => 'Normal', 'type.fire' => 'Feu', 'type.water' => 'Eau', 'type.grass' => 'Plante', 'type.electric' => 'Électrik',
    'type.ice' => 'Glace', 'type.fighting' => 'Combat', 'type.poison' => 'Poison', 'type.ground' => 'Sol', 'type.flying' => 'Vol',
    'type.psychic' => 'Psy', 'type.bug' => 'Insecte', 'type.rock' => 'Roche', 'type.ghost' => 'Spectre', 'type.dragon' => 'Dragon',
    'type.dark' => 'Ténèbres', 'type.steel' => 'Acier', 'type.none' => 'Aucun',
    'color.black' => 'Noir', 'color.blue' => 'Bleu', 'color.brown' => 'Marron', 'color.gray' => 'Gris', 'color.green' => 'Vert',
    'color.pink' => 'Rose', 'color.purple' => 'Violet', 'color.red' => 'Rouge', 'color.white' => 'Blanc', 'color.yellow' => 'Jaune',

    'crit.type'       => 'Type {type}',
    'crit.gen'        => 'Génération {gen}',
    'crit.color'      => 'Couleur : {color}',
    'crit.initial'    => 'Le nom commence par {letter}',
    'crit.stage1'     => 'Forme de base',
    'crit.stage2'     => 'Stade 2',
    'crit.stage3'     => 'Stade 3',
    'crit.final'      => 'Évolution finale',
    'crit.noevo'      => 'N\'évolue pas',
    'crit.legendary'  => 'Légendaire ou fabuleux',
    'crit.legendaries'=> 'Légendaires et fabuleux',
    'crit.mono'       => 'Un seul type',
    'crit.dual'       => 'Deux types',
    'crit.heavy100'   => 'Pèse 100 kg ou plus',
    'crit.light5'     => 'Pèse moins de 5 kg',
    'crit.tall2'      => 'Mesure 2 m ou plus',
    'crit.small50'    => 'Mesure moins de 50 cm',
    'crit.starter'    => 'Starters et leurs évolutions',
    'crit.eevee'      => 'Évoli et ses évolutions',
    'crit.wings'      => 'Ils ont des ailes',
    'crit.quadruped'  => 'Ils marchent à quatre pattes',
    'crit.nolimbs'    => 'Ni bras ni jambes',
    'crit.baby'       => 'Bébés Pokémon',
    'crit.fossil'     => 'Ressuscités d\'un fossile',
    'crit.stone'      => 'Évoluent avec une pierre',
    'crit.heavy200'   => 'Pèsent 200 kg ou plus',
    'crit.trade'      => 'Évoluent par échange',
    'crit.friendship' => 'Évoluent par amitié',
    'crit.genderless' => 'Asexués',
    'crit.female'     => 'Uniquement femelles',
    'crit.male'       => 'Uniquement mâles',
    'crit.pseudo'     => 'Lignées pseudo-légendaires',
    'crit.tiny'       => 'Mesurent 30 cm ou moins',

    'js.connection_error' => 'Erreur de connexion.',
    'js.tries'            => 'Essais : {n}',
    'js.errors'           => 'Erreurs : {e}/{max}',
    'js.unlock_1'         => 'Se débloque après 1 erreur',
    'js.unlock_n'         => 'Se débloque après {n} erreurs',
    'js.left_1'           => 'Encore 1',
    'js.left_n'           => 'Encore {n}',
    'js.click_reveal'     => 'Clique pour révéler',
    'js.was_won'          => 'C\'était {name} !',
    'js.was_lost'         => 'C\'était {name}…',
    'js.won'              => 'Bravo, tu as réussi !',
    'js.lost'             => 'Dommage !',
    'js.solved_1'         => 'Trouvé en 1 essai.',
    'js.solved_n'         => 'Trouvé en {n} essais.',
    'js.not_this_time'    => 'Pas cette fois.',
    'js.copy_result'      => 'Copier le résultat',
    'js.play_again'       => 'Rejouer',
    'js.next_in'          => 'Prochain défi dans {time}',
    'js.streak'           => 'Série',
    'js.best_streak'      => 'Meilleure série',
    'js.games'            => 'Parties',
    'js.average'          => 'Moyenne ({label})',
    'js.record'           => 'Record',
    'js.chart_title'      => 'Parties par nombre de {label}',
    'js.copied'           => 'Copié !',
    'js.copy_failed'      => 'Impossible de copier',
    'js.share_tries'      => '{n} essais',
    'js.giveup_confirm'   => 'Tu veux vraiment abandonner ? La réponse sera affichée.',
    'js.generations'      => 'Générations :',
    'js.reset_confirm'    => 'Réinitialiser toutes les statistiques (séries, moyennes, records) de tous les jeux ?',
    'js.kofi'             => 'Le site te plaît ? Offre-moi un café',

    'js.eff.status_daily'    => 'Question {n} sur {total} · {points} points',
    'js.eff.status_practice' => 'Question {n} · {points} points',
    'js.eff.right'           => 'Exact ! {attack} contre {name} : {label} (+{points})',
    'js.eff.wrong'           => 'C\'était {label} : {attack} contre {name}',
    'js.eff.master'          => 'Maître des types !',
    'js.eff.great'           => 'Beau travail !',
    'js.eff.over'            => 'Partie terminée',
    'js.eff.line_daily'      => 'Tu as marqué {p} points sur {max}.',
    'js.eff.line_practice_1' => '{p} points en 1 question.',
    'js.eff.line_practice_n' => '{p} points en {n} questions.',
    'js.eff.share'           => '{p}/{max} points',
    'js.eff.question'        => 'Question {n}',

    'js.grid.right'       => '{name} : correct !',
    'js.grid.wrong'       => '{name} ne va pas : il n\'est pas {fails}.',
    'js.grid.nor'         => ' ni ',
    'js.grid.perfect'     => 'Grille parfaite !',
    'js.grid.completed'   => 'Grille terminée !',
    'js.grid.done_in'     => 'Terminée en {n} essais.',
    'js.grid.done_perfect'=> 'Terminée en 9 essais, sans erreur.',
    'js.grid.lost_line'   => 'Tu as rempli {n} cases sur 9. Les autres montrent un exemple de réponse.',
    'js.grid.possible'    => '{n} possibles',
    'js.grid.solutions_1' => '1 réponse',
    'js.grid.solutions_n' => '{n} réponses',
    'js.grid.cell_aria'   => '{row} et {col}',

    'js.groups.found'     => 'Groupe trouvé !',
    'js.groups.one_away'  => 'Plus qu\'un !',
    'js.groups.not_group' => 'Ce n\'est pas un groupe.',
    'js.groups.lives'     => 'Erreurs restantes :',
    'js.groups.perfect'   => 'Parfait !',
    'js.groups.all_found' => 'Tous les groupes trouvés !',
    'js.groups.no_errors' => 'Sans erreur.',
    'js.groups.errors_1'  => 'Avec 1 erreur.',
    'js.groups.errors_n'  => 'Avec {n} erreurs.',
    'js.groups.lost_line' => 'Tu as trouvé {n} groupes sur 4.',
    'js.groups.share'     => '{n} erreurs',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => 'Devine le Pokémon du jour ! Six mini-jeux gratuits sur les Pokémon des générations I à V : classique, silhouette, anagramme, super efficace, grille et groupes.',
    'footer.privacy'   => 'Confidentialité et cookies',
    'privacy.title'    => 'Confidentialité et cookies',
    'privacy.updated'  => 'Dernière mise à jour : {date}',
    'privacy.body'     => <<<'HTML'
      <p>Ce site est un jeu de fan non officiel et gratuit. Nous ne te demandons jamais de t'inscrire, ni ton nom, ni ton e-mail.
         Voici, en termes simples, quelles données il utilise et pourquoi.</p>

      <h2>Cookies</h2>
      <p>Nous utilisons uniquement des <strong>cookies techniques</strong>, nécessaires au fonctionnement du site. Nous n'utilisons aucun cookie de profilage,
         de mesure d'audience ou publicitaire, c'est pourquoi nous ne te demandons pas ton consentement.</p>
      <table>
        <tr><th>Nom</th><th>À quoi il sert</th><th>Durée</th></tr>
        <tr><td><code>wtp</code></td><td>Un code aléatoire qui relie ton navigateur à tes parties et à tes statistiques. Il n'est créé que lorsque tu joues.</td><td>1 an</td></tr>
        <tr><td><code>lang</code></td><td>Mémorise la langue que tu as choisie dans le menu des drapeaux.</td><td>1 an</td></tr>
      </table>
      <p>Tes réglages (musique, volume, animations, couleurs) restent dans ton navigateur (<em>localStorage</em>) et ne sont jamais envoyés au serveur.</p>

      <h2>Données enregistrées sur le serveur</h2>
      <p>Pour faire fonctionner les défis du jour, les séries et les records, le serveur enregistre tes parties et tes statistiques dans un fichier lié uniquement
         au code aléatoire du cookie <code>wtp</code>. Ce fichier ne contient rien qui permette de t'identifier.
         Il est supprimé automatiquement après un an sans jouer.</p>
      <p>Comme tout site web, l'hébergeur enregistre l'adresse IP, le navigateur et les pages visitées dans ses journaux techniques,
         pour la sécurité et le fonctionnement du serveur. Ces journaux sont gérés par l'hébergeur selon sa propre politique de confidentialité.
         Certains hébergeurs peuvent aussi déposer leur propre cookie technique pour se protéger des robots.</p>

      <p>Nous comptons aussi, de façon anonyme, combien de parties sont jouées chaque jour dans chaque jeu, pour savoir quels jeux plaisent le plus. Ces compteurs ne contiennent aucune donnée personnelle ni adresse IP et ne permettent pas de reconnaître un joueur d'un jour à l'autre.</p>

      <h2>Services externes</h2>
      <p>Les pages ne chargent rien depuis d'autres sites : ni polices, ni scripts, ni publicités, ni statistiques de tiers.
         Le bouton <strong>Ko-fi</strong> est un simple lien : c'est seulement si tu cliques dessus que tu ouvres le site de Ko-fi, qui a sa propre politique.</p>

      <h2>Tes droits</h2>
      <ul>
        <li>Tu peux réinitialiser tes statistiques à tout moment depuis <strong>Paramètres → Réinitialiser les statistiques</strong>.</li>
        <li>Tu peux supprimer les cookies depuis les réglages de ton navigateur : tu perdras tes parties et tes statistiques.</li>
        <li>Tu disposes des droits prévus par le Règlement général sur la protection des données de l'UE (RGPD) et tu peux contacter l'autorité
            de protection des données de ton pays.</li>
        <li>Pour toute question, tu peux nous écrire via notre page <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a>.</li>
      </ul>

      <h2>Marques</h2>
      <p>Pokémon ainsi que tous les noms et images associés sont des marques de Nintendo, Game Freak et The Pokémon Company.
         Ce site n'est ni affilié à ces sociétés ni approuvé par elles. Les données Pokémon proviennent de PokeAPI. La musique est un morceau original.</p>
      HTML,
    'notfound.title'   => 'Page introuvable',
    'notfound.text'    => 'Ce Pokémon s\'est enfui ! La page que tu cherches n\'existe pas ou a été déplacée.',
    'notfound.home'    => 'Retour à l\'accueil',
];
