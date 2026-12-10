<?php
/**
 * Player statistics, kept in the session: $_SESSION['stats'][<game>][<mode>].
 *
 * Since every daily puzzle can be solved sooner or later, what matters is HOW WELL it was solved:
 *   streak, best_streak  days in a row with the daily puzzle solved (giving up breaks it)
 *   solved               rounds solved
 *   total                sum of the scores of the solved rounds (to compute the average)
 *   best                 best score (fewest tries, or most points, depending on the game)
 *   dist                 how many rounds were solved with each score: ['1' => 0, '2' => 3, ...]
 *   last_solved          date of the last solved daily puzzle (for the streak)
 */
final class Stats
{
    private const EMPTY = [
        'streak' => 0, 'best_streak' => 0, 'solved' => 0, 'total' => 0,
        'best' => null, 'dist' => [], 'last_solved' => null,
    ];

    /** Called once, when a round ends. */
    public static function record(Game $game, string $mode, array &$round): void
    {
        if (!empty($round['recorded'])) return;
        $round['recorded'] = true;

        $s = &$_SESSION['stats'][$game->slug][$mode];
        $s = ($s ?? []) + self::EMPTY;

        if ($round['status'] !== 'won') {
            if ($mode === 'daily') $s['streak'] = 0;
            return;
        }

        $score = $game->score($round);
        $s['solved']++;
        $s['total'] += $score;
        $better = $game->lowerScoreIsBetter() ? $score < $s['best'] : $score > $s['best'];
        if ($s['best'] === null || $better) $s['best'] = $score;
        $bucket = $game->scoreBucket($score);
        $s['dist'][$bucket] = ($s['dist'][$bucket] ?? 0) + 1;

        if ($mode === 'daily') {
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $s['streak'] = $s['last_solved'] === $yesterday ? $s['streak'] + 1 : 1;
            $s['best_streak'] = max($s['best_streak'], $s['streak']);
            $s['last_solved'] = date('Y-m-d');
        }
    }

    /** Statistics ready to show: with the average and the chart columns in order. */
    public static function get(Game $game, string $mode): array
    {
        $s = ($_SESSION['stats'][$game->slug][$mode] ?? []) + self::EMPTY;

        // the streak is still alive only if the last solved puzzle was today or yesterday
        if (!in_array($s['last_solved'], [date('Y-m-d'), date('Y-m-d', strtotime('-1 day'))], true)) {
            $s['streak'] = 0;
        }
        $s['average'] = $s['solved'] ? round($s['total'] / $s['solved'], 1) : null;
        $s['label'] = $game->scoreLabel();
        $s['chart'] = array_map(fn ($b) => ['label' => $b, 'count' => $s['dist'][$b] ?? 0], $game->scoreBuckets());
        unset($s['dist'], $s['total']);
        return $s;
    }
}
