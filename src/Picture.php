<?php
/**
 * Pictures of the secret Pokémon, made from the official artwork in data/artwork (360×360, private).
 *
 * Zoom works with a "view": the square of the artwork that is shown, as [x, y, side] in pixels.
 * The view always stays on the body of the Pokémon, and each wider view contains the narrower
 * one, so the browser can animate the zoom out from one to the next.
 */
final class Picture
{
    public const SIZE = 360;          // side of the artwork files and of the pictures sent

    /** The artwork in colour. */
    public static function artwork(int $id): GdImage
    {
        $img = imagecreatefromwebp(ROOT_DIR . "/data/artwork/$id.webp");
        imagealphablending($img, false);
        imagesavealpha($img, true);
        return $img;
    }

    /** Black silhouette: visible pixels become dark, transparent ones stay transparent (soft edges kept). */
    public static function silhouette(int $id): GdImage
    {
        $img = self::artwork($id);
        for ($y = 0; $y < self::SIZE; $y++) {
            for ($x = 0; $x < self::SIZE; $x++) {
                $alpha = (imagecolorat($img, $x, $y) >> 24) & 0x7F;      // 0 = opaque, 127 = transparent
                imagesetpixel($img, $x, $y, imagecolorallocatealpha($img, 16, 18, 26, $alpha));
            }
        }
        return $img;
    }

    /**
     * The square to show for a zoom level (1 = whole picture, 4 = a quarter as wide).
     * It is centred on a point of the outline chosen from $seed (same point for the whole round)
     * and pushed back inside the body's bounding box, so it never shows mostly empty space.
     */
    public static function view(int $id, float $zoom, string $seed): array
    {
        if ($zoom <= 1) return [0, 0, self::SIZE];
        [$edge, $box] = self::shape($id);
        $side = (int) round(self::SIZE / $zoom);
        [$cx, $cy] = $edge[hexdec(substr(md5($seed), 0, 8)) % count($edge)];

        $fit = function (int $c, int $lo, int $hi) use ($side): int {
            if ($side >= $hi - $lo) return (int) round(($lo + $hi - $side) / 2);   // body smaller than the view: centre it
            return max($lo, min($hi - $side, $c - intdiv($side, 2)));
        };
        $x = max(0, min(self::SIZE - $side, $fit($cx, $box[0], $box[2])));
        $y = max(0, min(self::SIZE - $side, $fit($cy, $box[1], $box[3])));
        return [$x, $y, $side];
    }

    /** Cut the view out of the picture and enlarge it smoothly to SIZE pixels. */
    public static function crop(GdImage $img, array $view): GdImage
    {
        [$x, $y, $side] = $view;
        $out = imagecreatetruecolor(self::SIZE, self::SIZE);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $img, 0, 0, $x, $y, self::SIZE, self::SIZE, $side, $side);
        return $out;
    }

    public static function send(GdImage $img): never
    {
        header('Content-Type: image/png');
        imagepng($img);
        exit;
    }

    /** Outline points and bounding box [x1, y1, x2, y2] of the body (checked every 3 pixels: fast enough). */
    private static function shape(int $id): array
    {
        $img = self::artwork($id);
        $solid = fn ($x, $y) => $x >= 0 && $y >= 0 && $x < self::SIZE && $y < self::SIZE
            && ((imagecolorat($img, $x, $y) >> 24) & 0x7F) < 64;
        $edge = [];
        $box = [self::SIZE, self::SIZE, 0, 0];
        for ($y = 0; $y < self::SIZE; $y += 3) {
            for ($x = 0; $x < self::SIZE; $x += 3) {
                if (!$solid($x, $y)) continue;
                $box = [min($box[0], $x), min($box[1], $y), max($box[2], $x + 1), max($box[3], $y + 1)];
                if (!($solid($x - 3, $y) && $solid($x + 3, $y) && $solid($x, $y - 3) && $solid($x, $y + 3))) {
                    $edge[] = [$x, $y];
                }
            }
        }
        return [$edge ?: [[self::SIZE >> 1, self::SIZE >> 1]], $box];
    }
}
