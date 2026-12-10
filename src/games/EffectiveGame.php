<?php
use Random\Engine\Secure;
use Random\Randomizer;

/**
 * "How effective is a move of type X against this Pokémon?" Answers: ×0 ×¼ ×½ ×1 ×2 ×4.
 *
 * Every question gives up to 3 tries: right at the 1st try = 3 points, 2nd = 2, 3rd = 1.
 *   daily     10 questions, the same for everyone (max 30 points)
 *   practice  questions without end, until a question is missed 3 times
 *
 * Unlike the other games there is no secret Pokémon: the secret is the multiplier of the current
 * question. $round['errors'] counts the errors on the CURRENT question, so the hints (Pokémon types,
 * then the multiplier of each type) start again locked at every question.
 *
 * puzzle = [
 *   'mode'      => 'daily' | 'practice',
 *   'questions' => [['attack' => 'fire', 'pokemon' => 208, 'answer' => 4.0], ...],
 *   'current'   => index of the question being played,
 *   'wrong'     => answers already tried on the current question,
 *   'points'    => total,
 *   'results'   => points of each finished question: [3, 0, 2, ...],
 * ]
 */
final class EffectiveGame extends Game
{
    public const DAILY_QUESTIONS = 10;
    public const ANSWERS = [0, 0.25, 0.5, 1, 2, 4];
    private const POINTS = [3, 2, 1];                     // points at the 1st, 2nd, 3rd try

    // How often each answer should come out: plain ×1 is boring, ×¼ and ×0 are rarer in the games.
    private const WEIGHTS = ['0' => 1, '0.25' => 1, '0.5' => 2, '1' => 1, '2' => 2, '4' => 1];

    protected function create(Randomizer $rng, array $options): array
    {
        $mode = $options['mode'] ?? 'practice';
        $count = $mode === 'daily' ? self::DAILY_QUESTIONS : 3;      // practice adds more while playing
        $questions = [];
        while (count($questions) < $count) {
            $q = self::question($rng);
            if (!in_array($q['pokemon'], array_column($questions, 'pokemon'))) $questions[] = $q;
        }
        return ['mode' => $mode, 'questions' => $questions, 'current' => 0, 'wrong' => [], 'points' => 0, 'results' => []];
    }

    /** A random question: first the answer (with WEIGHTS), then a type and a Pokémon that give it. */
    private static function question(Randomizer $rng): array
    {
        $bag = [];
        foreach (self::WEIGHTS as $answer => $w) $bag = array_merge($bag, array_fill(0, $w, (float) $answer));
        $wanted = $bag[$rng->getInt(0, count($bag) - 1)];

        $all = array_values(Pokedex::all());
        $types = TypeChart::types();
        for ($i = 0; $i < 5000; $i++) {
            $p = $all[$rng->getInt(0, count($all) - 1)];
            $t = $types[$rng->getInt(0, count($types) - 1)];
            if (TypeChart::against($t, $p['types']) == $wanted) {
                return ['attack' => $t, 'pokemon' => $p['id'], 'answer' => $wanted];
            }
        }
        return ['attack' => 'fire', 'pokemon' => 1, 'answer' => 2.0];    // never reached in practice
    }

    public function answer(array &$round, array $input): ?string
    {
        if (!is_numeric($input['value'] ?? null)) return t('err.invalid_answer');
        $given = (float) $input['value'];
        if (!in_array($given, self::ANSWERS)) return t('err.invalid_answer');
        $pz = &$round['puzzle'];
        if (in_array($given, $pz['wrong'])) return t('err.answer_tried');

        $q = $pz['questions'][$pz['current']];
        $round['tries']++;
        if ($given == $q['answer']) {
            $this->finishQuestion($round, self::POINTS[count($pz['wrong'])]);
        } else {
            $pz['wrong'][] = $given;
            $round['errors']++;
            if (count($pz['wrong']) >= count(self::POINTS)) $this->finishQuestion($round, 0);
        }
        return null;
    }

    /** Close the current question with its points and move to the next one (or end the round). */
    private function finishQuestion(array &$round, int $points): void
    {
        $pz = &$round['puzzle'];
        $pz['points'] += $points;
        $pz['results'][] = $points;
        $pz['last'] = $pz['questions'][$pz['current']] + ['points' => $points];
        $pz['current']++;
        $pz['wrong'] = [];
        $round['errors'] = 0;                    // hints of the next question start locked
        unset($round['revealed']);

        if ($pz['mode'] === 'daily') {
            if ($pz['current'] >= self::DAILY_QUESTIONS) $round['status'] = 'won';
        } elseif ($points === 0) {
            $round['status'] = 'won';            // practice ends at the first missed question: the score is kept
        } elseif ($pz['current'] >= count($pz['questions'])) {
            $pz['questions'][] = self::question(new Randomizer(new Secure()));
        }
    }

    protected function view(array $round): array
    {
        $pz = $round['puzzle'];
        $q = $pz['questions'][$pz['current']] ?? null;
        $last = $pz['last'] ?? null;
        $show = fn ($q) => [
            'attack' => $q['attack'], 'attack_label' => Labels::type($q['attack']),
            'pokemon' => $q['pokemon'], 'name' => Pokedex::get($q['pokemon'])['name'],
        ];
        return [
            'question' => $round['status'] === 'playing' && $q ? $show($q) : null,
            'number'   => $pz['current'] + 1,
            'total'    => $pz['mode'] === 'daily' ? self::DAILY_QUESTIONS : null,
            'wrong'    => $pz['wrong'],
            'points'   => $pz['points'],
            'results'  => $pz['results'],
            // the question just finished, with its answer: shown as feedback
            'last'     => $last ? $show($last) + ['answer' => $last['answer'], 'label' => TypeChart::label($last['answer']), 'points' => $last['points']] : null,
            'answers'  => array_map(fn ($a) => ['value' => $a, 'label' => TypeChart::label($a)], self::ANSWERS),
        ];
    }

    protected function solution(array $round): array
    {
        return ['points' => $round['puzzle']['points'], 'questions' => count($round['puzzle']['results'])];
    }

    protected function hints(): array
    {
        return [
            ['after' => 1, 'label' => t('hint.pokemon_types')],
            ['after' => 2, 'label' => t('hint.per_type')],
        ];
    }

    protected function hint(array $round, int $i): array
    {
        $pz = $round['puzzle'];
        $q = $pz['questions'][$pz['current']] ?? $pz['last'] ?? null;
        if (!$q) return ['text' => '–'];
        $types = Pokedex::get($q['pokemon'])['types'];
        if ($i === 0) return ['text' => implode(' / ', array_map(fn ($t) => Labels::type($t), $types))];
        return ['text' => implode(' · ', array_map(
            fn ($t) => t('hint.attack_on', ['attack' => Labels::type($q['attack']), 'type' => Labels::type($t),
                                             'mult' => TypeChart::label(TypeChart::single($q['attack'], $t))]),
            $types
        ))];
    }

    /** Hints are about the current question: they are not all opened at the end like in the other games. */
    protected function hintUnlocked(array $round, int $i): bool
    {
        return $round['status'] === 'playing' && $round['errors'] >= $this->hints()[$i]['after'];
    }

    protected function hintShown(array $round, int $i): bool
    {
        return $this->hintUnlocked($round, $i) && !empty($round['revealed'][$i]);
    }

    public function score(array $round): int { return $round['puzzle']['points']; }
    public function scoreLabel(): string { return t('score.points'); }
    public function lowerScoreIsBetter(): bool { return false; }

    public function scoreBucket(int $score): string
    {
        foreach ([[0, 9, '0–9'], [10, 14, '10–14'], [15, 19, '15–19'], [20, 24, '20–24'], [25, 29, '25–29']] as [$lo, $hi, $b]) {
            if ($score >= $lo && $score <= $hi) return $b;
        }
        return '30+';
    }

    public function scoreBuckets(): array { return ['0–9', '10–14', '15–19', '20–24', '25–29', '30+']; }
}
