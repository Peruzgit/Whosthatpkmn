<?php
use Random\Randomizer;

/**
 * 16 Pokémon, 4 hidden groups of 4 (like the "Connections" puzzle).
 * The player selects 4 Pokémon and sends them: if they are a group, the group and its name are shown.
 * 4 wrong guesses and the round is lost. The score is the number of wrong guesses (0 = perfect).
 *
 * Every group has a difficulty from 1 (easy, yellow) to 4 (tricky, purple); a puzzle has one of each.
 * The 16 Pokémon are chosen so that each one fits ONLY its own group among the four: there is
 * always exactly one way to split them.
 *
 * puzzle = [
 *   'groups'  => [['key' => 'type:fire', 'ids' => [4 ids]], ...]  (index = difficulty - 1)
 *   'order'   => the 16 ids in the order they are shown
 *   'solved'  => indexes of the groups found, in the order they were found
 *   'guesses' => every guess sent (4 sorted ids), to share the result and refuse repeats
 * ]
 */
final class GroupsGame extends Game
{
    // Lists not in PokeAPI, written by hand (Generations I–V).
    private const STARTERS = [1, 2, 3, 4, 5, 6, 7, 8, 9, 152, 153, 154, 155, 156, 157, 158, 159, 160, 252, 253, 254, 255, 256, 257, 258, 259, 260,
        387, 388, 389, 390, 391, 392, 393, 394, 395, 495, 496, 497, 498, 499, 500, 501, 502, 503];
    private const FOSSILS = [138, 139, 140, 141, 142, 345, 346, 347, 348, 408, 409, 410, 411, 564, 565, 566, 567];
    private const PSEUDO = [147, 148, 149, 246, 247, 248, 371, 372, 373, 374, 375, 376, 443, 444, 445, 633, 634, 635];
    private const EEVEE = [133, 134, 135, 136, 196, 197, 470, 471];

    /** key => ['label', 'level' 1–4, 'test' => fn(Pokémon): bool]. */
    public static function categories(): array
    {
        static $c = null;
        if ($c !== null) return $c;
        $in = fn (array $list) => fn ($p) => in_array($p['id'], $list);

        $c = [];
        foreach (TypeChart::types() as $t) {
            $c["type:$t"] = ['label' => t('crit.type', ['type' => Labels::type($t)]), 'level' => 1, 'test' => fn ($p) => in_array($t, $p['types'])];
        }
        foreach (Labels::ROMAN as $g => $roman) {
            $c["gen:$g"] = ['label' => t('crit.gen', ['gen' => $roman]), 'level' => 1, 'test' => fn ($p) => $p['gen'] === $g];
        }
        foreach (Labels::COLORS as $col) {
            $c["color:$col"] = ['label' => t('crit.color', ['color' => Labels::color($col)]), 'level' => 2, 'test' => fn ($p) => $p['color'] === $col];
        }
        foreach (['B', 'C', 'D', 'G', 'M', 'P', 'S', 'T'] as $l) {
            $c["initial:$l"] = ['label' => t('crit.initial', ['letter' => $l]), 'level' => 2, 'test' => fn ($p) => $p['name'][0] === $l];
        }
        $c += [
            'starter'    => ['label' => t('crit.starter'), 'level' => 2, 'test' => $in(self::STARTERS)],
            'eevee'      => ['label' => t('crit.eevee'), 'level' => 2, 'test' => $in(self::EEVEE)],
            'legendary'  => ['label' => t('crit.legendaries'), 'level' => 2, 'test' => fn ($p) => $p['legendary']],
            'wings'      => ['label' => t('crit.wings'), 'level' => 3, 'test' => fn ($p) => in_array($p['shape'], ['wings', 'bug-wings'])],
            'quadruped'  => ['label' => t('crit.quadruped'), 'level' => 3, 'test' => fn ($p) => $p['shape'] === 'quadruped'],
            'nolimbs'    => ['label' => t('crit.nolimbs'), 'level' => 3, 'test' => fn ($p) => in_array($p['shape'], ['fish', 'squiggle', 'ball'])],
            'baby'       => ['label' => t('crit.baby'), 'level' => 3, 'test' => fn ($p) => $p['baby']],
            'fossil'     => ['label' => t('crit.fossil'), 'level' => 3, 'test' => $in(self::FOSSILS)],
            'stone'      => ['label' => t('crit.stone'), 'level' => 3, 'test' => fn ($p) => $p['evo'] === 'stone'],
            'heavy'      => ['label' => t('crit.heavy200'), 'level' => 3, 'test' => fn ($p) => $p['weight'] >= 200],
            'trade'      => ['label' => t('crit.trade'), 'level' => 4, 'test' => fn ($p) => $p['evo'] === 'trade'],
            'friendship' => ['label' => t('crit.friendship'), 'level' => 4, 'test' => fn ($p) => $p['evo'] === 'friendship'],
            'genderless' => ['label' => t('crit.genderless'), 'level' => 4, 'test' => fn ($p) => $p['gender'] === 'none' && !$p['legendary']],
            'female'     => ['label' => t('crit.female'), 'level' => 4, 'test' => fn ($p) => $p['gender'] === 'female'],
            'male'       => ['label' => t('crit.male'), 'level' => 4, 'test' => fn ($p) => $p['gender'] === 'male'],
            'pseudo'     => ['label' => t('crit.pseudo'), 'level' => 4, 'test' => $in(self::PSEUDO)],
            'tiny'       => ['label' => t('crit.tiny'), 'level' => 4, 'test' => fn ($p) => $p['height'] <= 0.3],
        ];
        return $c;
    }

    public function maxErrors(): ?int { return 4; }

    protected function create(Randomizer $rng, array $options): array
    {
        $cats = self::categories();
        $byLevel = [];
        foreach ($cats as $key => $c) $byLevel[$c['level']][] = $key;
        $all = array_values(Pokedex::all());

        for ($attempt = 0; $attempt < 5000; $attempt++) {
            // one category per difficulty level
            $keys = array_map(fn ($lv) => $byLevel[$lv][$rng->getInt(0, count($byLevel[$lv]) - 1)], [1, 2, 3, 4]);
            $groups = [];
            foreach ($keys as $i => $key) {
                // Pokémon that fit this category and none of the other three
                $only = array_filter($all, function ($p) use ($keys, $key, $cats) {
                    foreach ($keys as $k) {
                        if ($cats[$k]['test']($p) !== ($k === $key)) return false;
                    }
                    return true;
                });
                if (count($only) < 4) continue 2;
                // 4 of them at random (pickArrayKeys picks keys: the keys here are the ids)
                $groups[] = ['key' => $key, 'ids' => $rng->pickArrayKeys(array_flip(array_column($only, 'id')), 4)];
            }
            $order = $rng->shuffleArray(array_merge(...array_column($groups, 'ids')));
            return ['groups' => $groups, 'order' => $order, 'solved' => [], 'guesses' => [], 'last' => null];
        }
        throw new RuntimeException('No puzzle found');
    }

    public function answer(array &$round, array $input): ?string
    {
        $pz = &$round['puzzle'];
        $ids = array_values(array_unique(array_map('intval', (array) ($input['ids'] ?? []))));
        if (count($ids) !== 4) return t('err.select4');
        $solvedIds = array_merge([], ...array_map(fn ($g) => $pz['groups'][$g]['ids'], $pz['solved']));
        $free = array_diff($pz['order'], $solvedIds);
        if (array_diff($ids, $free)) return t('err.only_free');
        sort($ids);
        if (in_array($ids, $pz['guesses'], true)) return t('err.combo_tried');

        $pz['guesses'][] = $ids;
        $round['tries']++;
        $best = 0;
        foreach ($pz['groups'] as $g => $group) {
            if (in_array($g, $pz['solved'])) continue;
            $common = count(array_intersect($ids, $group['ids']));
            if ($common === 4) {
                $pz['solved'][] = $g;
                $pz['last'] = ['ok' => true, 'group' => $g];
                if (count($pz['solved']) === 4) $round['status'] = 'won';
                return null;
            }
            $best = max($best, $common);
        }
        $pz['last'] = ['ok' => false, 'one_away' => $best === 3];
        $this->wrong($round);
        return null;
    }

    protected function view(array $round): array
    {
        $pz = $round['puzzle'];
        $over = $round['status'] !== 'playing';
        $show = fn ($g) => [
            'level' => $g + 1,
            'label' => self::categories()[$pz['groups'][$g]['key']]['label'],
            'members' => array_map(fn ($id) => ['id' => $id, 'name' => Pokedex::get($id)['name']], $pz['groups'][$g]['ids']),
        ];
        // groups found, then (at the end) the ones that were missed
        $shown = $pz['solved'];
        if ($over) $shown = array_merge($shown, array_diff([0, 1, 2, 3], $shown));
        $inGroups = array_merge([], ...array_map(fn ($g) => $pz['groups'][$g]['ids'], $shown));

        // level of the group of each Pokémon: lets the browser colour the guesses in the shared result
        $levelOf = [];
        foreach ($pz['groups'] as $g => $group) foreach ($group['ids'] as $id) $levelOf[$id] = $g + 1;

        return [
            'groups'  => array_map(fn ($g) => $show($g) + ['found' => in_array($g, $pz['solved'])], $shown),
            'tiles'   => array_values(array_map(fn ($id) => ['id' => $id, 'name' => Pokedex::get($id)['name']],
                            array_filter($pz['order'], fn ($id) => !in_array($id, $inGroups)))),
            'last'    => $pz['last'],
            'history' => $over ? array_map(fn ($ids) => array_map(fn ($id) => $levelOf[$id], $ids), $pz['guesses']) : null,
        ];
    }

    protected function solution(array $round): array
    {
        return ['found' => count($round['puzzle']['solved'])];
    }

    protected function hints(): array
    {
        return [
            ['after' => 1, 'label' => t('hint.group1')],
            ['after' => 2, 'label' => t('hint.group2')],
            ['after' => 3, 'label' => t('hint.group3')],
        ];
    }

    /** Hint i gives the name of a group, the hardest first (always the same group for the same hint). */
    protected function hint(array $round, int $i): array
    {
        $g = 3 - $i;
        return ['text' => '«' . self::categories()[$round['puzzle']['groups'][$g]['key']]['label'] . '»'];
    }

    public function score(array $round): int { return $round['errors']; }
    public function scoreLabel(): string { return t('score.errors'); }
    public function scoreBucket(int $score): string { return (string) $score; }
    public function scoreBuckets(): array { return ['0', '1', '2', '3']; }
}
