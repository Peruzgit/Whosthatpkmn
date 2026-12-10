<?php
/**
 * Type effectiveness as in Generations II–V (no Fairy type; Steel also resists Ghost and Dark).
 * Only the multipliers different from ×1 are listed: attacking type => [defending type => multiplier].
 */
final class TypeChart
{
    private const CHART = [
        'normal'   => ['rock' => .5, 'ghost' => 0, 'steel' => .5],
        'fire'     => ['fire' => .5, 'water' => .5, 'grass' => 2, 'ice' => 2, 'bug' => 2, 'rock' => .5, 'dragon' => .5, 'steel' => 2],
        'water'    => ['fire' => 2, 'water' => .5, 'grass' => .5, 'ground' => 2, 'rock' => 2, 'dragon' => .5],
        'electric' => ['water' => 2, 'electric' => .5, 'grass' => .5, 'ground' => 0, 'flying' => 2, 'dragon' => .5],
        'grass'    => ['fire' => .5, 'water' => 2, 'grass' => .5, 'poison' => .5, 'ground' => 2, 'flying' => .5, 'bug' => .5, 'rock' => 2, 'dragon' => .5, 'steel' => .5],
        'ice'      => ['fire' => .5, 'water' => .5, 'grass' => 2, 'ice' => .5, 'ground' => 2, 'flying' => 2, 'dragon' => 2, 'steel' => .5],
        'fighting' => ['normal' => 2, 'ice' => 2, 'poison' => .5, 'flying' => .5, 'psychic' => .5, 'bug' => .5, 'rock' => 2, 'ghost' => 0, 'dark' => 2, 'steel' => 2],
        'poison'   => ['grass' => 2, 'poison' => .5, 'ground' => .5, 'rock' => .5, 'ghost' => .5, 'steel' => 0],
        'ground'   => ['fire' => 2, 'electric' => 2, 'grass' => .5, 'poison' => 2, 'flying' => 0, 'bug' => .5, 'rock' => 2, 'steel' => 2],
        'flying'   => ['electric' => .5, 'grass' => 2, 'fighting' => 2, 'bug' => 2, 'rock' => .5, 'steel' => .5],
        'psychic'  => ['fighting' => 2, 'poison' => 2, 'psychic' => .5, 'dark' => 0, 'steel' => .5],
        'bug'      => ['fire' => .5, 'grass' => 2, 'fighting' => .5, 'poison' => .5, 'flying' => .5, 'psychic' => 2, 'ghost' => .5, 'dark' => 2, 'steel' => .5],
        'rock'     => ['fire' => 2, 'ice' => 2, 'fighting' => .5, 'ground' => .5, 'flying' => 2, 'bug' => 2, 'steel' => .5],
        'ghost'    => ['normal' => 0, 'psychic' => 2, 'ghost' => 2, 'dark' => .5, 'steel' => .5],
        'dragon'   => ['dragon' => 2, 'steel' => .5],
        'dark'     => ['fighting' => .5, 'psychic' => 2, 'ghost' => 2, 'dark' => .5, 'steel' => .5],
        'steel'    => ['fire' => .5, 'water' => .5, 'electric' => .5, 'ice' => 2, 'rock' => 2, 'steel' => .5],
    ];

    /** @return string[] the 17 types */
    public static function types(): array
    {
        return array_keys(self::CHART);
    }

    /** Multiplier of an attacking type against one defending type. */
    public static function single(string $attack, string $defend): float
    {
        return self::CHART[$attack][$defend] ?? 1.0;
    }

    /** Multiplier against a Pokémon: the multipliers of its types multiplied together (×2 × ×2 = ×4). */
    public static function against(string $attack, array $types): float
    {
        return array_product(array_map(fn ($t) => self::single($attack, $t), $types));
    }

    /** "×½", "×4"... */
    public static function label(float $m): string
    {
        return '×' . match ($m) { 0.25 => '¼', 0.5 => '½', default => (string) (int) $m };
    }
}
