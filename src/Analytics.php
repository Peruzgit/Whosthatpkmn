<?php
/**
 * Site statistics for the owner (page /admin/): how much each game is played, day by day.
 *
 * One file per day in storage/analytics/YYYY-MM-DD.json. It contains only counters and, to count
 * the different players of the day, a short code derived from the session that changes every day:
 * no IP address, no personal data, nothing that links two days of the same player.
 *
 * Any problem here (disk full, permissions…) is ignored: the game must keep working.
 */
final class Analytics
{
    private const DIR = ROOT_DIR . '/storage/analytics';

    /** First answer of a round: the round counts as "played". */
    public static function played(Game $game, string $mode): void
    {
        $player = substr(hash('sha256', date('Y-m-d') . '|' . session_id()), 0, 12);
        self::update(function (array &$d) use ($game, $mode, $player) {
            $d['players'][$player] = 1;
            $g = &$d['games'][$game->slug][$mode];
            $g['played'] = ($g['played'] ?? 0) + 1;
        });
    }

    /** End of a round: solved or not, and with which score. */
    public static function finished(Game $game, string $mode, array $round): void
    {
        $won = $round['status'] === 'won';
        $score = $won ? $game->score($round) : 0;
        self::update(function (array &$d) use ($game, $mode, $won, $score) {
            $g = &$d['games'][$game->slug][$mode];
            $key = $won ? 'won' : 'lost';
            $g[$key] = ($g[$key] ?? 0) + 1;
            if ($won) $g['score_sum'] = ($g['score_sum'] ?? 0) + $score;
        });
    }

    /** The counters of one day (empty array if nobody played). */
    public static function day(string $date): array
    {
        $file = self::DIR . "/$date.json";
        return is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }

    private static function update(callable $change): void
    {
        try {
            if (!is_dir(self::DIR)) @mkdir(self::DIR, 0775, true);
            $fh = @fopen(self::DIR . '/' . date('Y-m-d') . '.json', 'c+');
            if (!$fh) return;
            flock($fh, LOCK_EX);                 // two players at the same moment: one waits for the other
            $data = json_decode(stream_get_contents($fh) ?: '[]', true) ?: [];
            $change($data);
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, json_encode($data));
            fflush($fh);
            flock($fh, LOCK_UN);
            fclose($fh);
        } catch (Throwable) {
            // statistics are not worth breaking a game for
        }
    }
}
