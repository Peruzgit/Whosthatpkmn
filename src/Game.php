<?php
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Base class of every minigame. A "round" is one puzzle being played; it is an array stored
 * in the player's session, so the browser only ever sees what view() returns.
 *
 * Every round has these common keys, managed here and in Play:
 *   status  'playing' | 'won' | 'lost'
 *   tries   answers given
 *   errors  wrong answers (they unlock the hints)
 *   puzzle  the game's own data (the secret lives here)
 */
abstract class Game
{
    /** 'daily' or 'practice': set by publicState(), used to build picture addresses. */
    protected string $mode = 'daily';

    public function __construct(public readonly string $slug) {}

    // ---- What each game must write -------------------------------------------------------

    /**
     * Build a new puzzle. $rng gives the same numbers for everyone on the same day in daily mode.
     * $options['mode'] is 'daily' or 'practice'; in practice it may also hold the player's choices.
     */
    abstract protected function create(Randomizer $rng, array $options): array;

    /**
     * Check one answer and update $round: tries, errors, status, puzzle.
     * Return an error message if the input is not valid (it is then not counted), else null.
     */
    abstract public function answer(array &$round, array $input): ?string;

    /** What the browser may see while playing. Never put the solution here. */
    abstract protected function view(array $round): array;

    /** The solution, sent only when the round is over. */
    abstract protected function solution(array $round): array;

    // ---- What a game may change ----------------------------------------------------------

    /** Hints as [['after' => wrong answers needed, 'label' => title], ...]. */
    protected function hints(): array { return []; }

    /** Content of hint number $i: ['text' => '...'] or ['picture' => 'silhouette']. */
    protected function hint(array $round, int $i): array { return []; }

    /** Wrong answers allowed before losing (null = unlimited). */
    public function maxErrors(): ?int { return null; }

    /** Id of the Pokémon whose picture may be served for $kind ('silhouette' or 'artwork'), or null. */
    public function picture(array $round, string $kind): ?int { return null; }

    /** How much the picture of the secret is enlarged (1 = whole picture). */
    public function zoom(array $round): float { return 1.0; }

    /**
     * The number kept in the statistics when a round is won, what it is called,
     * and whether a lower one is better (tries) or a higher one (points).
     */
    public function score(array $round): int { return $round['tries']; }
    public function scoreLabel(): string { return t('score.tries'); }
    public function lowerScoreIsBetter(): bool { return true; }

    /** Column of the score chart: 1, 2, ... 9, and "10+" for everything above. */
    public function scoreBucket(int $score): string { return $score >= 10 ? '10+' : (string) $score; }
    public function scoreBuckets(): array { return ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10+']; }

    // ---- Shared logic --------------------------------------------------------------------

    public function newRound(int $seed, array $options = []): array
    {
        $rng = new Randomizer(new Mt19937($seed));
        return [
            'id'     => bin2hex(random_bytes(4)),
            'status' => 'playing', 'tries' => 0, 'errors' => 0,
            'puzzle' => $this->create($rng, $options),
        ];
    }

    /** Everything the browser receives about a round. */
    public function publicState(array $round, string $mode): array
    {
        $this->mode = $mode;
        $hints = [];
        foreach ($this->hints() as $i => $h) {
            // open: unlocked by enough errors. shown: the player clicked it (content is sent only then).
            $hint = ['label' => $h['label'], 'after' => $h['after'],
                     'open' => $this->hintUnlocked($round, $i), 'shown' => $this->hintShown($round, $i)];
            if ($hint['shown']) {
                $hint += $this->hint($round, $i);
                if (isset($hint['picture'])) $hint['picture'] = $this->pictureUrl($round, $hint['picture']);
            }
            $hints[] = $hint;
        }
        $over = $round['status'] !== 'playing';
        return [
            'game'       => $this->slug,
            'mode'       => $mode,
            'status'     => $round['status'],
            'tries'      => $round['tries'],
            'errors'     => $round['errors'],
            'max_errors' => $this->maxErrors(),
            'hints'      => $hints,
            'board'      => $this->view($round),
            'solution'   => $over ? $this->solution($round) : null,
        ];
    }

    /** Address of a picture of the secret Pokémon: the id is not in it, the server looks it up. */
    protected function pictureUrl(array $round, string $kind): string
    {
        // "r" changes with every round, so the browser does not reuse yesterday's picture from its cache.
        return "/api/picture.php?game={$this->slug}&mode={$this->mode}&kind=$kind&r={$round['id']}";
    }

    /** The player clicks an unlocked hint to see it. Returns an error message, or null. */
    public function reveal(array &$round, int $i): ?string
    {
        if (!isset($this->hints()[$i])) return t('err.hint_missing');
        if (!$this->hintUnlocked($round, $i)) return t('err.hint_locked');
        $round['revealed'][$i] = true;
        return null;
    }

    protected function hintUnlocked(array $round, int $i): bool
    {
        return $round['status'] !== 'playing' || $round['errors'] >= $this->hints()[$i]['after'];
    }

    /** Hints are shown once clicked, and all of them when the round is over. */
    protected function hintShown(array $round, int $i): bool
    {
        return $round['status'] !== 'playing' || !empty($round['revealed'][$i]);
    }

    /** Helper for games: one wrong answer, and the round is lost if there are no errors left. */
    protected function wrong(array &$round): void
    {
        $round['errors']++;
        $max = $this->maxErrors();
        if ($max !== null && $round['errors'] >= $max) $round['status'] = 'lost';
    }
}
