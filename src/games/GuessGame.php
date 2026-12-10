<?php
use Random\Randomizer;

/**
 * Base for the games where there is one secret Pokémon to name (Classic, Silhouette, Anagram).
 * It picks the secret, checks the answers and reveals the solution; each game adds what is
 * shown to the player (view) and its hints.
 *
 * puzzle = ['target' => id of the secret Pokémon, 'guesses' => ids already tried]
 */
abstract class GuessGame extends Game
{
    protected function create(Randomizer $rng, array $options): array
    {
        $pool = $this->pool($options);
        return ['target' => $pool[$rng->getInt(0, count($pool) - 1)]['id'], 'guesses' => []];
    }

    /** The Pokémon that can be the secret: the generations chosen in practice ($options['gens']), if allowed(). */
    protected function pool(array $options): array
    {
        $all = [1, 2, 3, 4, 5];
        $gens = array_intersect(array_map('intval', (array) ($options['gens'] ?? $all)), $all) ?: $all;
        return array_values(array_filter(Pokedex::all(), fn ($p) => in_array($p['gen'], $gens) && $this->allowed($p)));
    }

    /** A game can leave some Pokémon out of the secrets (e.g. names with symbols in the Anagram). */
    protected function allowed(array $p): bool { return true; }

    public function answer(array &$round, array $input): ?string
    {
        $p = Pokedex::find($input['value'] ?? '');
        if (!$p) return t('err.not_found');
        if (in_array($p['id'], $round['puzzle']['guesses'])) return t('err.already_tried');

        $round['puzzle']['guesses'][] = $p['id'];
        $round['tries']++;
        if ($p['id'] === $round['puzzle']['target']) {
            $round['status'] = 'won';
        } else {
            $this->wrong($round);
        }
        return null;
    }

    protected function solution(array $round): array
    {
        $p = $this->target($round);
        return ['id' => $p['id'], 'name' => $p['name']];
    }

    public function picture(array $round, string $kind): ?int
    {
        // the colour artwork, once the round is over
        if ($kind === 'artwork' && $round['status'] !== 'playing') return $round['puzzle']['target'];
        return null;
    }

    /** The secret Pokémon (for hints: never send it to the browser while playing). */
    protected function target(array $round): array
    {
        return Pokedex::get($round['puzzle']['target']);
    }

    /** The guesses so far as [id, name] pairs, oldest first. */
    protected function guessList(array $round): array
    {
        return array_map(fn ($id) => ['id' => $id, 'name' => Pokedex::get($id)['name']], $round['puzzle']['guesses']);
    }
}
