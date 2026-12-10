<?php
// Site-wide settings and the list of minigames.
// To add a minigame:
//   1. write its rules in src/games/<Name>Game.php (a class that extends Game)
//   2. create the page public/<slug>/index.php and its css/js in public/assets
//   3. add an entry below, and its title/description in src/lang/*.php ("games.<slug>.title")

const SITE_NAME = "Who's That Pokémon?";
const KOFI_URL = 'https://ko-fi.com/peruz';
// Languages, each with its name in that language. Texts in src/lang/<code>.php, flag in public/assets/img/flags/<code>.svg.
// A language whose file does not exist yet is simply not offered.
const LANGUAGES = ['it' => 'Italiano', 'en' => 'English', 'fr' => 'Français', 'de' => 'Deutsch', 'es' => 'Español', 'pt' => 'Português'];

// The day changes at midnight Italian time for everyone.
date_default_timezone_set('Europe/Rome');

const GAMES = [
    'classic' => [
        'class'   => 'ClassicGame',
        'enabled' => true,
    ],
    'silhouette' => [
        'class'   => 'SilhouetteGame',
        'enabled' => true,
    ],
    'anagram' => [
        'class'   => 'AnagramGame',
        'enabled' => true,
    ],
    'effective' => [
        'class'   => 'EffectiveGame',
        'enabled' => true,
    ],
    'grid' => [
        'class'   => 'GridGame',
        'enabled' => true,
    ],
    'groups' => [
        'class'   => 'GroupsGame',
        'enabled' => true,
    ],
];
