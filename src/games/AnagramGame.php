<?php
use Random\Randomizer;

/** Unscramble the letters of the secret Pokémon's name. */
final class AnagramGame extends GuessGame
{
    /** Only names made of letters: no Porygon2, no Nidoran♀/♂. "Mr. Mime" becomes MRMIME. */
    protected function allowed(array $p): bool
    {
        return (bool) preg_match('/^[a-z]+$/', Pokedex::norm($p['name']));
    }

    protected function create(Randomizer $rng, array $options): array
    {
        $puzzle = parent::create($rng, $options);
        $word = strtoupper(Pokedex::norm(Pokedex::get($puzzle['target'])['name']));
        $letters = str_split($word);
        // shuffle until the letters are not in the original order (Ho-Oh "HOOH" needs a few tries)
        for ($i = 0; $i < 20; $i++) {
            $letters = $rng->shuffleArray($letters);
            if (implode('', $letters) !== $word) break;
        }
        return $puzzle + ['letters' => $letters];
    }

    public function answer(array &$round, array $input): ?string
    {
        // here the player types the name: a number is not a name
        if (ctype_digit(trim((string) ($input['value'] ?? '')))) return t('err.type_name');
        return parent::answer($round, $input);
    }

    protected function view(array $round): array
    {
        return ['letters' => $round['puzzle']['letters'], 'guesses' => $this->guessList($round)];
    }

    protected function hints(): array
    {
        return [
            ['after' => 2, 'label' => t('hint.type')],
            ['after' => 4, 'label' => t('hint.initial')],
            ['after' => 6, 'label' => t('hint.silhouette')],
        ];
    }

    protected function hint(array $round, int $i): array
    {
        $t = $this->target($round);
        return match ($i) {
            0 => ['text' => implode(' / ', array_map(fn ($ty) => Labels::type($ty), $t['types']))],
            1 => ['text' => t('hint.starts_with', ['letter' => mb_substr($t['name'], 0, 1)])],
            2 => ['picture' => 'silhouette'],
        };
    }

    public function picture(array $round, string $kind): ?int
    {
        if ($kind === 'silhouette' && $this->hintShown($round, 2)) return $round['puzzle']['target'];
        return parent::picture($round, $kind);
    }
}
