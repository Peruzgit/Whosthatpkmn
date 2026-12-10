#!/usr/bin/env bash
# Downloads the official artwork of Pokémon 1–649 into data/artwork/<id>.webp (360 px).
# They are used for the silhouettes and stay on the server (data/ is not reachable from the web).
# Needs ImageMagick: run it inside ddev with   ddev exec bash tools/fetch_artwork.sh
set -euo pipefail
cd "$(dirname "$0")/.."
URL=https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork
TMP=$(mktemp -d)
mkdir -p data/artwork
seq 1 649 | xargs -P 16 -I{} sh -c "[ -f data/artwork/{}.webp ] || curl -sf -o $TMP/{}.png $URL/{}.png"
for f in "$TMP"/*.png; do
  [ -e "$f" ] || continue
  id=$(basename "$f" .png)
  magick "$f" -trim +repage -resize 340x340 -gravity center -background none -extent 360x360 -quality 85 "data/artwork/$id.webp"
done
rm -rf "$TMP"
echo "$(ls data/artwork | wc -l) artwork in data/artwork"
