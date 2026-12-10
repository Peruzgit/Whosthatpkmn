<?php
// English texts: same keys as it.php.
return [
    'site.tagline' => 'Pokémon minigames · Generations I–V',
    'site.footer'  => 'Unofficial fan game · Data from PokeAPI · Pokémon is a trademark of Nintendo, Game Freak and The Pokémon Company',
    'site.kofi'    => 'Buy me a coffee on Ko-fi',
    'nav.home'     => 'Home',
    'nav.aria'     => 'Minigames',
    'header.language' => 'Language',
    'header.kofi'     => 'Support me',

    'settings.button'    => 'Settings',
    'settings.title'     => 'Settings',
    'settings.music'     => 'Background music',
    'settings.music_vol' => 'Music volume',
    'settings.sfx'       => 'Sound effects',
    'settings.sfx_vol'   => 'Effects volume',
    'settings.anim'      => 'Animations',
    'settings.cb'        => 'Colour-blind colours',
    'settings.cb_note'   => '(blue and orange instead of green and red)',
    'settings.stats'     => 'Statistics',
    'settings.reset'     => 'Reset statistics',
    'settings.note'      => 'The music is an original 8-bit style piece. Settings are saved in this browser.',
    'settings.close'     => 'Close',

    'games.classic.title'    => 'Classic',
    'games.classic.desc'     => 'Guess the Pokémon from clues: types, generation, colour, stage, height and weight.',
    'games.silhouette.title' => 'Silhouette',
    'games.silhouette.desc'  => 'Who is hiding behind the shadow?',
    'games.anagram.title'    => 'Anagram',
    'games.anagram.desc'     => 'Put the letters of the name back in order.',
    'games.effective.title'  => 'Super effective',
    'games.effective.desc'   => 'How much does that move hurt? Test your type chart.',
    'games.grid.title'       => 'Grid',
    'games.grid.desc'        => 'Fill the 3×3 grid with Pokémon that match both row and column.',
    'games.groups.title'     => 'Groups',
    'games.groups.desc'      => '16 Pokémon, 4 hidden groups: find what they have in common.',

    'game.daily'     => 'Daily',
    'game.practice'  => 'Practice',
    'game.help_aria' => 'How to play',
    'game.new_round' => 'New game',
    'game.give_up'   => 'Give up',
    'game.hints'     => 'Hints',
    'game.got_it'    => 'Got it',
    'game.name_aria' => 'Pokémon name',

    'home.today'        => "Today's challenges",
    'home.done'         => '{done} of {total} completed',
    'home.all_done'     => ' — well done!',
    'home.soon'         => 'Coming soon',
    'home.badge_won_1'  => 'Today: solved in 1 try',
    'home.badge_won_n'  => 'Today: solved in {n} tries',
    'home.badge_lost'   => 'Today: not solved',
    'home.badge_doing'  => 'Today: in progress',
    'home.badge_todo'   => 'Today: to play',
    'home.streak'       => 'Streak',
    'home.best_streak'  => 'Best streak',
    'home.average'      => 'Average',
    'home.record'       => 'Record',

    'classic.placeholder' => 'Type a Pokémon name…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Type 1', 'classic.col.type2' => 'Type 2', 'classic.col.gen' => 'Gen.',
    'classic.col.color' => 'Colour', 'classic.col.stage' => 'Stage', 'classic.col.height' => 'Height', 'classic.col.weight' => 'Weight',
    'silhouette.placeholder' => "Who's that Pokémon?",
    'silhouette.alt'         => 'Silhouette of the mystery Pokémon',
    'anagram.placeholder'    => 'Type the name…',
    'anagram.try'            => 'Try',
    'anagram.shuffle'        => 'Shuffle',
    'anagram.letters_aria'   => 'Letters to unscramble',
    'effective.move'         => 'A move of type',
    'effective.versus'       => 'against',
    'effective.answers_aria' => 'Effectiveness',
    'grid.aria'              => '3 by 3 grid',
    'grid.cancel'            => 'Cancel',
    'groups.aria'            => 'Pokémon to group',
    'groups.mix'             => 'Shuffle',
    'groups.clear'           => 'Deselect',
    'groups.send'            => 'Submit',

    'help.title' => 'How to play',
    'help.classic' => <<<'HTML'
        <p>Guess the secret Pokémon (no. 1 to no. 649). After each guess every box gets a colour:</p>
        <ul>
          <li><b class="chip ok">Green</b> correct value</li>
          <li><b class="chip part">Yellow</b> the type is there, but in the other slot</li>
          <li><b class="chip no">Red</b> wrong value</li>
          <li>▲ / ▼ the secret Pokémon's value is higher / lower</li>
        </ul>
        <p>After 3, 6 and 9 mistakes some hints unlock: you see them only if you click them.</p>
        <p>Types are the ones of Pokémon Black and White (no Fairy type). The evolution stage counts baby forms too (e.g. Clefairy = stage 2).</p>
        <p><b>Daily</b>: the same Pokémon for everyone, it changes at midnight (Italian time). <b>Practice</b>: unlimited games, you can choose the generations.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Guess the Pokémon from its silhouette (no. 1 to no. 649). It starts zoomed in on a detail: after each mistake the view gets wider. Tries are unlimited.</p>
        <p>After 3, 5 and 7 mistakes some hints unlock: type, generation and first letter. You see them only if you click them.</p>
        <p><b>Daily</b>: the same silhouette for everyone, it changes at midnight (Italian time). <b>Practice</b>: unlimited games, you can choose the generations.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>The letters of a Pokémon's name (no. 1 to no. 649) have been shuffled: put them back in order and type the name. While you type, the letters you used switch off.</p>
        <p>Spaces, dots and dashes do not count: <b>Mr. Mime</b> becomes MRMIME. There are no Pokémon with numbers or symbols in their name.</p>
        <p>After 2, 4 and 6 mistakes some hints unlock: type, first letter and silhouette. You see them only if you click them.</p>
        <p><b>Daily</b>: the same anagram for everyone, it changes at midnight (Italian time). <b>Practice</b>: unlimited games, you can choose the generations.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>For every question choose how effective the move is against the Pokémon: <b>×0</b> (no effect), <b>×¼</b>, <b>×½</b> (not very effective), <b>×1</b>, <b>×2</b> or <b>×4</b> (super effective).</p>
        <p>If the Pokémon has two types, the multipliers are multiplied: Fire against Grass/Steel = ×2 × ×2 = ×4.</p>
        <p>You have 3 tries per question: <b>3 points</b> if you are right at the first one, 2 at the second, 1 at the third. After each mistake a hint about the question unlocks.</p>
        <p>The type chart is the one of Generation V: no Fairy type, and Steel also resists Ghost and Dark.</p>
        <p><b>Daily</b>: 10 questions, the same for everyone (30 points at most). <b>Practice</b>: endless questions, until you miss one question 3 times.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Fill the 9 boxes: each one wants a Pokémon (no. 1 to no. 649) that matches both its <b>row</b> and its <b>column</b>. For example <i>Fire type</i> × <i>Generation I</i>: Charmander, Vulpix, Ponyta…</p>
        <p>Every Pokémon can be used only once. Tries are unlimited: the score is how many you use (9 = perfect).</p>
        <p>Some criteria: <b>Base form</b> = first stage of a line that evolves; <b>Final evolution</b> = evolved and does not evolve further; <b>Does not evolve</b> = no evolutions at all. Baby forms count as base forms. Types, weights and heights are the ones of Generation V.</p>
        <p>After 2, 4 and 6 mistakes some hints unlock: how many answers each box has, first letters, one answer.</p>
        <p><b>Daily</b>: the same grid for everyone, it changes at midnight (Italian time). <b>Practice</b>: unlimited grids.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>There are 16 Pokémon split into <b>4 hidden groups</b> of 4: find what they have in common. Select 4 Pokémon and press <b>Submit</b>; if they are a group, its name appears.</p>
        <p>Groups go from easiest to trickiest:
          <span class="lv lv1">yellow</span> <span class="lv lv2">green</span> <span class="lv lv3">blue</span> <span class="lv lv4">purple</span>.
          Some are simple (same type, same generation), others are trickier: they evolve with a stone or by trading, they are starters, fossils, babies, female only…</p>
        <p>Every Pokémon belongs to one group only. If you get 3 out of 4 right, we tell you. You have <b>4 mistakes</b>: after each one the name of a group unlocks, the hardest first.</p>
        <p>Generation V data. <b>Daily</b>: the same puzzle for everyone. <b>Practice</b>: unlimited puzzles.</p>
        HTML,

    'err.unknown_game'   => 'Unknown game or mode.',
    'err.round_over'     => 'The game is over.',
    'err.practice_only'  => 'Practice mode only.',
    'err.unknown_action' => 'Unknown action.',
    'err.hint_missing'   => 'This hint does not exist.',
    'err.hint_locked'    => 'This hint is still locked.',
    'err.not_found'      => 'Pokémon not found.',
    'err.already_tried'  => 'You already tried it.',
    'err.type_name'      => "Type the Pokémon's name.",
    'err.invalid_answer' => 'Invalid answer.',
    'err.answer_tried'   => 'You already tried this answer.',
    'err.pick_cell'      => 'Choose a box.',
    'err.cell_full'      => 'This box is already filled.',
    'err.in_grid'        => '{name} is already in the grid: every Pokémon can be used only once.',
    'err.select4'        => 'Select 4 Pokémon.',
    'err.only_free'      => 'Select only Pokémon still in play.',
    'err.combo_tried'    => 'You already tried this combination.',

    'hint.initial'        => 'First letter',
    'hint.name_length'    => 'Name length',
    'hint.silhouette'     => 'Silhouette',
    'hint.type'           => 'Type',
    'hint.generation'     => 'Generation',
    'hint.pokemon_types'  => "Pokémon's types",
    'hint.per_type'       => 'Effect on each type',
    'hint.counts'         => 'How many answers',
    'hint.initials'       => 'First letters',
    'hint.one_solution'   => 'One answer',
    'hint.group1'         => 'A group',
    'hint.group2'         => 'Another group',
    'hint.group3'         => 'A third group',
    'hint.starts_with'    => 'The name starts with “{letter}”',
    'hint.letters'        => 'The name has {n} letters',
    'hint.attack_on'      => '{attack} on {type} {mult}',
    'hint.counts_text'    => 'Every empty box shows how many valid answers it has',
    'hint.initials_text'  => 'Every empty box shows the first letter of an answer',
    'hint.goes_in'        => '“{name}” goes in {row} × {col}',
    'hint.no_empty'       => 'No empty boxes',

    'score.tries'  => 'tries',
    'score.points' => 'points',
    'score.errors' => 'mistakes',

    'type.normal' => 'Normal', 'type.fire' => 'Fire', 'type.water' => 'Water', 'type.grass' => 'Grass', 'type.electric' => 'Electric',
    'type.ice' => 'Ice', 'type.fighting' => 'Fighting', 'type.poison' => 'Poison', 'type.ground' => 'Ground', 'type.flying' => 'Flying',
    'type.psychic' => 'Psychic', 'type.bug' => 'Bug', 'type.rock' => 'Rock', 'type.ghost' => 'Ghost', 'type.dragon' => 'Dragon',
    'type.dark' => 'Dark', 'type.steel' => 'Steel', 'type.none' => 'None',
    'color.black' => 'Black', 'color.blue' => 'Blue', 'color.brown' => 'Brown', 'color.gray' => 'Grey', 'color.green' => 'Green',
    'color.pink' => 'Pink', 'color.purple' => 'Purple', 'color.red' => 'Red', 'color.white' => 'White', 'color.yellow' => 'Yellow',

    'crit.type'       => '{type} type',
    'crit.gen'        => 'Generation {gen}',
    'crit.color'      => 'Colour: {color}',
    'crit.initial'    => 'Name starts with {letter}',
    'crit.stage1'     => 'Base form',
    'crit.stage2'     => 'Stage 2',
    'crit.stage3'     => 'Stage 3',
    'crit.final'      => 'Final evolution',
    'crit.noevo'      => 'Does not evolve',
    'crit.legendary'  => 'Legendary or mythical',
    'crit.legendaries'=> 'Legendary and mythical',
    'crit.mono'       => 'Single type',
    'crit.dual'       => 'Two types',
    'crit.heavy100'   => 'Weighs 100 kg or more',
    'crit.light5'     => 'Weighs less than 5 kg',
    'crit.tall2'      => '2 m tall or more',
    'crit.small50'    => 'Shorter than 50 cm',
    'crit.starter'    => 'Starters and their evolutions',
    'crit.eevee'      => 'Eevee and its evolutions',
    'crit.wings'      => 'They have wings',
    'crit.quadruped'  => 'They walk on four legs',
    'crit.nolimbs'    => 'No arms and no legs',
    'crit.baby'       => 'Baby Pokémon',
    'crit.fossil'     => 'Revived from a fossil',
    'crit.stone'      => 'Evolve with a stone',
    'crit.heavy200'   => 'Weigh 200 kg or more',
    'crit.trade'      => 'Evolve by trading',
    'crit.friendship' => 'Evolve with friendship',
    'crit.genderless' => 'Genderless',
    'crit.female'     => 'Female only',
    'crit.male'       => 'Male only',
    'crit.pseudo'     => 'Pseudo-legendary lines',
    'crit.tiny'       => '30 cm tall or less',

    'js.connection_error' => 'Connection error.',
    'js.tries'            => 'Tries: {n}',
    'js.errors'           => 'Mistakes: {e}/{max}',
    'js.unlock_1'         => 'Unlocks after 1 mistake',
    'js.unlock_n'         => 'Unlocks after {n} mistakes',
    'js.left_1'           => '1 to go',
    'js.left_n'           => '{n} to go',
    'js.click_reveal'     => 'Click to reveal',
    'js.was_won'          => 'It was {name}!',
    'js.was_lost'         => 'It was {name}…',
    'js.won'              => 'You did it!',
    'js.lost'             => 'Too bad!',
    'js.solved_1'         => 'Solved in 1 try.',
    'js.solved_n'         => 'Solved in {n} tries.',
    'js.not_this_time'    => 'Not this time.',
    'js.copy_result'      => 'Copy result',
    'js.play_again'       => 'Play again',
    'js.next_in'          => 'Next challenge in {time}',
    'js.streak'           => 'Streak',
    'js.best_streak'      => 'Best streak',
    'js.games'            => 'Games',
    'js.average'          => 'Average {label}',
    'js.record'           => 'Record',
    'js.chart_title'      => 'Games by number of {label}',
    'js.copied'           => 'Copied!',
    'js.copy_failed'      => 'Could not copy',
    'js.share_tries'      => '{n} tries',
    'js.giveup_confirm'   => 'Do you really want to give up? The answer will be shown.',
    'js.generations'      => 'Generations:',
    'js.reset_confirm'    => 'Reset all statistics (streaks, averages, records) of every game?',
    'js.kofi'             => 'Enjoying the site? Buy me a coffee',

    'js.eff.status_daily'    => 'Question {n} of {total} · {points} points',
    'js.eff.status_practice' => 'Question {n} · {points} points',
    'js.eff.right'           => 'Right! {attack} against {name}: {label} (+{points})',
    'js.eff.wrong'           => 'It was {label}: {attack} against {name}',
    'js.eff.master'          => 'Type master!',
    'js.eff.great'           => 'Great job!',
    'js.eff.over'            => 'Game over',
    'js.eff.line_daily'      => 'You scored {p} points out of {max}.',
    'js.eff.line_practice_1' => '{p} points in 1 question.',
    'js.eff.line_practice_n' => '{p} points in {n} questions.',
    'js.eff.share'           => '{p}/{max} points',
    'js.eff.question'        => 'Question {n}',

    'js.grid.right'       => '{name}: correct!',
    'js.grid.wrong'       => '{name} does not fit: it is not {fails}.',
    'js.grid.nor'         => ' nor ',
    'js.grid.perfect'     => 'Perfect grid!',
    'js.grid.completed'   => 'Grid completed!',
    'js.grid.done_in'     => 'Completed in {n} tries.',
    'js.grid.done_perfect'=> 'Completed in 9 tries, no mistakes.',
    'js.grid.lost_line'   => 'You filled {n} boxes out of 9. The others show an example answer.',
    'js.grid.possible'    => '{n} possible',
    'js.grid.solutions_1' => '1 answer',
    'js.grid.solutions_n' => '{n} answers',
    'js.grid.cell_aria'   => '{row} and {col}',

    'js.groups.found'     => 'Group found!',
    'js.groups.one_away'  => 'One away!',
    'js.groups.not_group' => 'Not a group.',
    'js.groups.lives'     => 'Mistakes left:',
    'js.groups.perfect'   => 'Perfect!',
    'js.groups.all_found' => 'All groups found!',
    'js.groups.no_errors' => 'No mistakes.',
    'js.groups.errors_1'  => 'With 1 mistake.',
    'js.groups.errors_n'  => 'With {n} mistakes.',
    'js.groups.lost_line' => 'You found {n} groups out of 4.',
    'js.groups.share'     => '{n} mistakes',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => 'Guess the Pokémon of the day! Six free minigames about Pokémon from generations I–V: classic, silhouette, anagram, super effective, grid and groups.',
    'footer.privacy'   => 'Privacy & cookies',
    'privacy.title'    => 'Privacy & cookies',
    'privacy.updated'  => 'Last updated: {date}',
    'privacy.body'     => <<<'HTML'
      <p>This site is an unofficial, free fan game. We never ask you to sign up, nor for your name or email.
         Here is, in plain words, which data it uses and why.</p>

      <h2>Cookies</h2>
      <p>We only use <strong>technical cookies</strong>, needed for the site to work. We use no profiling, analytics
         or advertising cookies, so we do not ask for your consent.</p>
      <table>
        <tr><th>Name</th><th>What it is for</th><th>Duration</th></tr>
        <tr><td><code>wtp</code></td><td>A random code that links your browser to your games and stats. It is only created when you play.</td><td>1 year</td></tr>
        <tr><td><code>lang</code></td><td>Remembers the language you picked from the flag menu.</td><td>1 year</td></tr>
      </table>
      <p>Your settings (music, volume, animations, colours) stay in your browser (<em>localStorage</em>) and are never sent to the server.</p>

      <h2>Data stored on the server</h2>
      <p>To run daily challenges, streaks and records, the server stores your games and stats in a file linked only to
         the random code of the <code>wtp</code> cookie. This file contains nothing that identifies you.
         It is deleted automatically after one year without playing.</p>
      <p>Like any website, the hosting service records the IP address, browser and pages visited in its technical logs,
         for security and to run the server. These logs are handled by the host under its own privacy policy.
         Some hosts may also set their own technical cookie to protect against bots.</p>

      <p>We also count, anonymously, how many rounds are played each day in each game, to see which games people like most. These counts contain no personal data or IP addresses and do not allow a player to be recognised from one day to the next.</p>

      <h2>External services</h2>
      <p>The pages load nothing from other sites: no third-party fonts, scripts, ads or analytics.
         The <strong>Ko-fi</strong> button is a plain link: only if you click it do you open Ko-fi's site, which has its own policy.</p>

      <h2>Your rights</h2>
      <ul>
        <li>You can reset your stats at any time from <strong>Settings → Reset statistics</strong>.</li>
        <li>You can delete the cookies from your browser settings: you will lose your games and stats.</li>
        <li>You have the rights given by the EU General Data Protection Regulation (GDPR) and can contact the data
            protection authority of your country.</li>
        <li>For any question you can write to us through our <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a> page.</li>
      </ul>

      <h2>Trademarks</h2>
      <p>Pokémon and all related names and images are trademarks of Nintendo, Game Freak and The Pokémon Company.
         This site is not affiliated with or endorsed by them. Pokémon data comes from PokeAPI. The music is an original track.</p>
      HTML,
    'notfound.title'   => 'Page not found',
    'notfound.text'    => 'This Pokémon ran away! The page you are looking for does not exist or has moved.',
    'notfound.home'    => 'Back to home',
];
