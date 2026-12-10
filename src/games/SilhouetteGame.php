<?php
/** Name the Pokémon from its black silhouette, which starts zoomed in on a part of the body. */
final class SilhouetteGame extends GuessGame
{
    /** Zoom for 0, 1, 2... errors: from 4× down to the whole silhouette after 7 errors. */
    private const ZOOM = [4.0, 3.2, 2.6, 2.1, 1.7, 1.4, 1.15, 1.0];

    public function zoom(array $round): float
    {
        return self::ZOOM[min($round['errors'], count(self::ZOOM) - 1)];
    }

    protected function view(array $round): array
    {
        return [
            // the silhouette comes from api/picture.php: its address does not contain the id.
            // "&z=" changes after each error, so the browser asks for the less zoomed picture.
            'picture' => $this->pictureUrl($round, 'silhouette') . '&z=' . $round['errors'],
            // which square of the whole picture is shown (as fractions): the browser uses it
            // to animate the zoom out from the previous square to this one
            'view'    => array_map(
                fn ($v) => round($v / Picture::SIZE, 4),
                Picture::view($round['puzzle']['target'], $this->zoom($round), $round['id'])
            ),
            'artwork' => $round['status'] !== 'playing' ? $this->pictureUrl($round, 'artwork') : null,
            'guesses' => $this->guessList($round),
        ];
    }

    protected function hints(): array
    {
        return [
            ['after' => 3, 'label' => t('hint.type')],
            ['after' => 5, 'label' => t('hint.generation')],
            ['after' => 7, 'label' => t('hint.initial')],
        ];
    }

    protected function hint(array $round, int $i): array
    {
        $t = $this->target($round);
        return match ($i) {
            0 => ['text' => implode(' / ', array_map(fn ($ty) => Labels::type($ty), $t['types']))],
            1 => ['text' => t('crit.gen', ['gen' => Labels::ROMAN[$t['gen']]])],
            2 => ['text' => t('hint.starts_with', ['letter' => mb_substr($t['name'], 0, 1)])],
        };
    }

    public function picture(array $round, string $kind): ?int
    {
        if ($kind === 'silhouette') return $round['puzzle']['target'];   // always: it is the game itself
        return parent::picture($round, $kind);
    }
}
