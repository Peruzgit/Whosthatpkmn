<?php
/**
 * Read-only access to data/pokemon.json.
 * Each Pokémon: id, name, types[], gen, color, height (m), weight (kg), legendary, prev, stage, family.
 */
final class Pokedex
{
    private static ?array $byId = null;

    /** @return array<int, array> all Pokémon, keyed by id */
    public static function all(): array
    {
        if (self::$byId === null) {
            $list = json_decode(file_get_contents(ROOT_DIR . '/data/pokemon.json'), true);
            self::$byId = array_column($list, null, 'id');
        }
        return self::$byId;
    }

    public static function get(int $id): ?array
    {
        return self::all()[$id] ?? null;
    }

    /** Find a Pokémon from what the player sent: an id, or a name typed by hand ("mr mime", "Farfetchd"). */
    public static function find(mixed $value): ?array
    {
        if (is_int($value) || ctype_digit((string) $value)) {
            return self::get((int) $value);
        }
        $wanted = self::norm((string) $value);
        foreach (self::all() as $p) {
            if (self::norm($p['name']) === $wanted) return $p;
        }
        return null;
    }

    /** Lowercase, no accents, no spaces or punctuation: "Mr. Mime" -> "mrmime". */
    public static function norm(string $s): string
    {
        $s = mb_strtolower(str_replace(['é', 'É'], 'e', $s));
        return preg_replace('/[^a-z0-9♀♂]/u', '', $s);
    }

    /** Only id and name: the list the browser needs for suggestions (reveals nothing about the answer). */
    public static function names(): array
    {
        return array_values(array_map(fn ($p) => [$p['id'], $p['name']], self::all()));
    }
}
