<?php
/**
 * Keeps each player's rounds in the session: one daily and one practice round per game.
 *   $_SESSION['rounds'][<game>]['daily']    today's puzzle (same for everyone, changes at midnight)
 *   $_SESSION['rounds'][<game>]['practice'] a random puzzle, replaced when the player asks for a new one
 */
final class Play
{
    public const MODES = ['daily', 'practice'];

    public static function game(string $slug): ?Game
    {
        $cfg = GAMES[$slug] ?? null;
        if (!$cfg || !$cfg['enabled']) return null;
        return new $cfg['class']($slug);
    }

    /** The current round, created if missing (or if the daily one is from another day). */
    public static function &round(Game $game, string $mode): array
    {
        $today = date('Y-m-d');
        $slot = &$_SESSION['rounds'][$game->slug][$mode];
        if ($mode === 'daily' && ($slot['day'] ?? null) !== $today) {
            $slot = $game->newRound(self::dailySeed($game->slug, $today), ['mode' => 'daily']) + ['day' => $today];
        } elseif ($mode === 'practice' && !$slot) {
            $slot = $game->newRound(random_int(0, PHP_INT_MAX), ['mode' => 'practice']);
        }
        return $slot;
    }

    /** Today's daily round if the player has already opened it, without creating it. */
    public static function peekDaily(string $slug): ?array
    {
        $r = $_SESSION['rounds'][$slug]['daily'] ?? null;
        return ($r && $r['day'] === date('Y-m-d')) ? $r : null;
    }

    public static function newPractice(Game $game, array $options): void
    {
        $_SESSION['rounds'][$game->slug]['practice'] = $game->newRound(random_int(0, PHP_INT_MAX), ['mode' => 'practice'] + $options);
    }

    /**
     * The daily seed comes from the date and a secret kept on the server:
     * knowing the date is not enough to compute today's answer.
     */
    private static function dailySeed(string $slug, string $day): int
    {
        return hexdec(substr(hash('sha256', self::secret() . "|$slug|$day"), 0, 12));
    }

    private static function secret(): string
    {
        $file = ROOT_DIR . '/storage/secret.key';
        if (!is_file($file)) file_put_contents($file, bin2hex(random_bytes(32)));
        return trim(file_get_contents($file));
    }
}
