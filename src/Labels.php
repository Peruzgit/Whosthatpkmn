<?php
/** Names in the current language for the values stored in English in data/pokemon.json. */
final class Labels
{
    public const COLORS = ['black', 'blue', 'brown', 'gray', 'green', 'pink', 'purple', 'red', 'white', 'yellow'];
    public const ROMAN = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V'];

    public static function type(?string $t): string { return t('type.' . ($t ?? 'none')); }
    public static function color(string $c): string { return t("color.$c"); }

    /** 1.5 -> "1.5" in English, "1,5" in the other languages; no useless ",0". */
    public static function number(float $n): string
    {
        [$dec, $thousands] = LANG === 'en' ? ['.', ','] : [',', '.'];
        return rtrim(rtrim(number_format($n, 1, $dec, $thousands), '0'), $dec);
    }
}
