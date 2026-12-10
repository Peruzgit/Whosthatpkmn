<?php
use Random\Randomizer;

/**
 * 3×3 grid: every cell wants a Pokémon that matches both its row and its column
 * ("Fire type" × "Generation I" → Charmander, Vulpix, ...). A Pokémon can be used only once.
 * Tries are unlimited; the score is how many tries were needed (9 = perfect).
 *
 * puzzle = ['rows' => 3 criterion keys, 'cols' => 3 criterion keys, 'cells' => 9 ids or null, 'last' => ...]
 * Only the keys are stored ("type:fire", "gen:1"): the tests are rebuilt by criteria().
 */
final class GridGame extends Game
{
    private const MIN_SOLUTIONS = 3;          // every cell of a new grid has at least this many answers

    /** All the possible criteria: key => ['label', 'kind', 'test' => fn(Pokémon): bool, 'type'?]. */
    public static function criteria(): array
    {
        static $c = null;
        if ($c !== null) return $c;

        // Pokémon that something evolves from (= they have an evolution)
        $hasNext = array_flip(array_filter(array_column(Pokedex::all(), 'prev')));

        $c = [];
        foreach (TypeChart::types() as $t) {
            $c["type:$t"] = ['label' => t('crit.type', ['type' => Labels::type($t)]), 'kind' => 'type', 'type' => $t, 'test' => fn ($p) => in_array($t, $p['types'])];
        }
        foreach (Labels::ROMAN as $g => $roman) {
            $c["gen:$g"] = ['label' => t('crit.gen', ['gen' => $roman]), 'kind' => 'gen', 'test' => fn ($p) => $p['gen'] === $g];
        }
        foreach (Labels::COLORS as $col) {
            $c["color:$col"] = ['label' => t('crit.color', ['color' => Labels::color($col)]), 'kind' => 'color', 'test' => fn ($p) => $p['color'] === $col];
        }
        $c += [
            'stage:1'   => ['label' => t('crit.stage1'), 'kind' => 'stage', 'test' => fn ($p) => $p['stage'] === 1 && isset($hasNext[$p['id']])],
            'stage:2'   => ['label' => t('crit.stage2'), 'kind' => 'stage', 'test' => fn ($p) => $p['stage'] === 2],
            'stage:3'   => ['label' => t('crit.stage3'), 'kind' => 'stage', 'test' => fn ($p) => $p['stage'] === 3],
            'final'     => ['label' => t('crit.final'), 'kind' => 'stage', 'test' => fn ($p) => $p['prev'] && !isset($hasNext[$p['id']])],
            'noevo'     => ['label' => t('crit.noevo'), 'kind' => 'stage', 'test' => fn ($p) => !$p['prev'] && !isset($hasNext[$p['id']])],
            'legendary' => ['label' => t('crit.legendary'), 'kind' => 'legend', 'test' => fn ($p) => $p['legendary']],
            'mono'      => ['label' => t('crit.mono'), 'kind' => 'count', 'test' => fn ($p) => count($p['types']) === 1],
            'dual'      => ['label' => t('crit.dual'), 'kind' => 'count', 'test' => fn ($p) => count($p['types']) === 2],
            'heavy'     => ['label' => t('crit.heavy100'), 'kind' => 'weight', 'test' => fn ($p) => $p['weight'] >= 100],
            'light'     => ['label' => t('crit.light5'), 'kind' => 'weight', 'test' => fn ($p) => $p['weight'] < 5],
            'tall'      => ['label' => t('crit.tall2'), 'kind' => 'height', 'test' => fn ($p) => $p['height'] >= 2],
            'small'     => ['label' => t('crit.small50'), 'kind' => 'height', 'test' => fn ($p) => $p['height'] < 0.5],
        ];
        return $c;
    }

    /** How often each kind of criterion is picked: types are the heart of the game. */
    private const KIND_WEIGHTS = ['type' => 6, 'gen' => 2, 'color' => 2, 'stage' => 2, 'legend' => 1, 'count' => 1, 'weight' => 1, 'height' => 1];

    protected function create(Randomizer $rng, array $options): array
    {
        $crit = self::criteria();
        $byKind = [];
        foreach ($crit as $key => $c) $byKind[$c['kind']][] = $key;
        $bag = [];
        foreach (self::KIND_WEIGHTS as $kind => $w) $bag = array_merge($bag, array_fill(0, $w, $kind));
        $pick = function () use ($rng, $bag, $byKind) {
            $kind = $bag[$rng->getInt(0, count($bag) - 1)];
            return $byKind[$kind][$rng->getInt(0, count($byKind[$kind]) - 1)];
        };

        // Try random grids until one has enough answers in every cell.
        for ($attempt = 0; $attempt < 5000; $attempt++) {
            $six = [];
            while (count($six) < 6) {
                $k = $pick();
                if (!in_array($k, $six)) $six[] = $k;
            }
            [$rows, $cols] = [array_slice($six, 0, 3), array_slice($six, 3)];
            if (!self::varied($rows) || !self::varied($cols)) continue;
            // the same kind (except types) on a row and a column would often give empty cells
            $kinds = fn ($keys) => array_diff(array_map(fn ($k) => $crit[$k]['kind'], $keys), ['type']);
            if (array_intersect($kinds($rows), $kinds($cols))) continue;

            $ok = true;
            foreach ($rows as $r) foreach ($cols as $c) {
                if (count(self::solutions($r, $c)) < self::MIN_SOLUTIONS) { $ok = false; break 2; }
            }
            if ($ok) return ['rows' => $rows, 'cols' => $cols, 'cells' => array_fill(0, 9, null), 'last' => null];
        }
        throw new RuntimeException('No grid found');
    }

    /** At most 2 criteria of the same kind on one side, so a grid is not only types. */
    private static function varied(array $keys): bool
    {
        $kinds = array_count_values(array_map(fn ($k) => self::criteria()[$k]['kind'], $keys));
        return max($kinds) <= 2;
    }

    /** Ids of the Pokémon that match both criteria. */
    private static function solutions(string $row, string $col): array
    {
        $a = self::criteria()[$row]['test'];
        $b = self::criteria()[$col]['test'];
        return array_values(array_map(fn ($p) => $p['id'], array_filter(Pokedex::all(), fn ($p) => $a($p) && $b($p))));
    }

    private static function cellCriteria(array $pz, int $cell): array
    {
        return [$pz['rows'][intdiv($cell, 3)], $pz['cols'][$cell % 3]];
    }

    public function answer(array &$round, array $input): ?string
    {
        $pz = &$round['puzzle'];
        $cell = $input['cell'] ?? null;
        if (!is_int($cell) || $cell < 0 || $cell > 8) return t('err.pick_cell');
        if ($pz['cells'][$cell] !== null) return t('err.cell_full');
        $p = Pokedex::find($input['value'] ?? '');
        if (!$p) return t('err.not_found');
        if (in_array($p['id'], $pz['cells'], true)) return t('err.in_grid', ['name' => $p['name']]);

        $round['tries']++;
        $crit = self::criteria();
        $fails = array_values(array_filter(self::cellCriteria($pz, $cell), fn ($k) => !$crit[$k]['test']($p)));
        $pz['last'] = ['cell' => $cell, 'id' => $p['id'], 'name' => $p['name'],
                       'ok' => !$fails, 'fails' => array_map(fn ($k) => $crit[$k]['label'], $fails)];
        if ($fails) {
            $this->wrong($round);
        } else {
            $pz['cells'][$cell] = $p['id'];
            if (!in_array(null, $pz['cells'], true)) $round['status'] = 'won';
        }
        return null;
    }

    protected function view(array $round): array
    {
        $pz = $round['puzzle'];
        $crit = self::criteria();
        $head = fn ($k) => ['label' => $crit[$k]['label'], 'type' => $crit[$k]['type'] ?? null];
        $over = $round['status'] !== 'playing';

        $cells = [];
        foreach ($pz['cells'] as $i => $id) {
            $cell = $id ? ['id' => $id, 'name' => Pokedex::get($id)['name']] : [];
            if (!$id && ($over || $this->hintShown($round, 0))) $cell['count'] = count($this->freeSolutions($pz, $i));
            if (!$id && !$over && $this->hintShown($round, 1)) $cell['initial'] = mb_substr(Pokedex::get($this->freeSolutions($pz, $i)[0] ?? 1)['name'], 0, 1);
            if (!$id && $over && ($ex = $this->freeSolutions($pz, $i))) $cell['example'] = ['id' => $ex[0], 'name' => Pokedex::get($ex[0])['name']];
            $cells[] = (object) $cell;          // object: an empty cell becomes {} in JSON, not []
        }
        return [
            'rows'  => array_map($head, $pz['rows']),
            'cols'  => array_map($head, $pz['cols']),
            'cells' => $cells,
            'last'  => $pz['last'],
        ];
    }

    /** Answers of a cell that are not already used elsewhere in the grid. */
    private function freeSolutions(array $pz, int $cell): array
    {
        [$r, $c] = self::cellCriteria($pz, $cell);
        return array_values(array_diff(self::solutions($r, $c), array_filter($pz['cells'])));
    }

    protected function solution(array $round): array
    {
        return ['filled' => count(array_filter($round['puzzle']['cells']))];
    }

    protected function hints(): array
    {
        return [
            ['after' => 2, 'label' => t('hint.counts')],
            ['after' => 4, 'label' => t('hint.initials')],
            ['after' => 6, 'label' => t('hint.one_solution')],
        ];
    }

    protected function hint(array $round, int $i): array
    {
        $pz = $round['puzzle'];
        if ($i === 0) return ['text' => t('hint.counts_text')];
        if ($i === 1) return ['text' => t('hint.initials_text')];

        // the empty cell with the fewest answers, and one of them
        $best = null;
        foreach ($pz['cells'] as $cell => $id) {
            if ($id) continue;
            $sol = $this->freeSolutions($pz, $cell);
            if ($sol && ($best === null || count($sol) < count($best[1]))) $best = [$cell, $sol];
        }
        if (!$best) return ['text' => t('hint.no_empty')];
        [$r, $c] = self::cellCriteria($pz, $best[0]);
        $crit = self::criteria();
        return ['text' => t('hint.goes_in', ['name' => Pokedex::get($best[1][0])['name'], 'row' => $crit[$r]['label'], 'col' => $crit[$c]['label']])];
    }

    public function scoreBucket(int $score): string
    {
        return $score >= 20 ? '20+' : ($score >= 16 ? '16–19' : (string) $score);
    }

    public function scoreBuckets(): array
    {
        return ['9', '10', '11', '12', '13', '14', '15', '16–19', '20+'];
    }
}
