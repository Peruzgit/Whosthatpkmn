<?php
/** Guess the secret Pokémon: each guess is compared with it attribute by attribute. */
final class ClassicGame extends GuessGame
{
    protected function view(array $round): array
    {
        $target = $this->target($round);
        $rows = [];
        foreach ($this->guessList($round) as $g) {
            $rows[] = $g + ['cells' => self::compare(Pokedex::get($g['id']), $target)];
        }
        return ['rows' => $rows];
    }

    protected function hints(): array
    {
        return [
            ['after' => 3, 'label' => t('hint.initial')],
            ['after' => 6, 'label' => t('hint.name_length')],
            ['after' => 9, 'label' => t('hint.silhouette')],
        ];
    }

    protected function hint(array $round, int $i): array
    {
        $name = $this->target($round)['name'];
        return match ($i) {
            0 => ['text' => t('hint.starts_with', ['letter' => mb_substr($name, 0, 1)])],
            1 => ['text' => t('hint.letters', ['n' => mb_strlen(Pokedex::norm($name))])],
            2 => ['picture' => 'silhouette'],
        };
    }

    public function picture(array $round, string $kind): ?int
    {
        if ($kind === 'silhouette' && $this->hintShown($round, 2)) return $round['puzzle']['target'];
        return parent::picture($round, $kind);
    }

    /**
     * One coloured cell per attribute: ok (green), part (yellow: type in the other slot), no (red).
     * "arrow" says whether the secret value is higher (up) or lower (down).
     */
    private static function compare(array $g, array $t): array
    {
        $type = function (int $i) use ($g, $t) {
            $v = $g['types'][$i] ?? null;
            $cls = $v === ($t['types'][$i] ?? null) ? 'ok' : ($v && in_array($v, $t['types']) ? 'part' : 'no');
            return ['cls' => $cls, 'text' => Labels::type($v)];
        };
        $num = function (string $key, callable $fmt) use ($g, $t) {
            $a = $g[$key]; $b = $t[$key];
            return ['cls' => $a == $b ? 'ok' : 'no', 'text' => $fmt($a), 'arrow' => $a == $b ? null : ($b > $a ? 'up' : 'down')];
        };
        return [
            $type(0),
            $type(1),
            $num('gen', fn ($v) => Labels::ROMAN[$v]),
            ['cls' => $g['color'] === $t['color'] ? 'ok' : 'no', 'text' => Labels::color($g['color'])],
            $num('stage', fn ($v) => (string) $v),
            $num('height', fn ($v) => Labels::number($v) . ' m'),
            $num('weight', fn ($v) => Labels::number($v) . ' kg'),
        ];
    }
}
