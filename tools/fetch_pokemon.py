# Rebuilds the game data from PokeAPI (https://pokeapi.co), Gen I–V only.
#
#   python3 tools/fetch_pokemon.py
#
# Writes:
#   data/pokemon.json          one Pokémon per line (server-side only, never sent whole to the browser)
#   public/assets/sprites/N.png Black/White sprites (public: needed to draw guesses and suggestions)
#
# Run it again only if you want to change which data is stored.
import json, os, sys, urllib.request
from concurrent.futures import ThreadPoolExecutor

ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..")
LAST_ID = 649            # Genesect: last Pokémon of Gen V
API = "https://pokeapi.co/api/v2/"
SPRITE = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/versions/generation-v/black-white/{}.png"


def download(url):
    for attempt in range(4):
        try:
            req = urllib.request.Request(url, headers={"User-Agent": "pkdle-data-builder"})
            return urllib.request.urlopen(req, timeout=30).read()
        except Exception as e:
            err = e
    raise err


def id_from_url(url):
    return int(url.rstrip("/").split("/")[-1])


def one(i):
    species = json.loads(download(f"{API}pokemon-species/{i}"))
    pokemon = json.loads(download(f"{API}pokemon/{i}"))

    types = [t["type"]["name"] for t in sorted(pokemon["types"], key=lambda t: t["slot"])]
    # Use the Gen V typing where it changed later (e.g. Clefairy was Normal before Fairy existed).
    for past in pokemon.get("past_types", []):
        if id_from_url(past["generation"]["url"]) >= 5:
            types = [t["type"]["name"] for t in sorted(past["types"], key=lambda t: t["slot"])]
            break

    prev = species["evolves_from_species"]
    return {
        "id": i,
        "name": next(n["name"] for n in species["names"] if n["language"]["name"] == "en"),
        "types": types,
        "gen": id_from_url(species["generation"]["url"]),
        "color": species["color"]["name"],
        "height": pokemon["height"] / 10,      # metres
        "weight": pokemon["weight"] / 10,      # kg
        "legendary": species["is_legendary"] or species["is_mythical"],
        "baby": species["is_baby"],
        # gender_rate: -1 = no gender, 0 = always male, 8 = always female (in eighths of female)
        "gender": {-1: "none", 0: "male", 8: "female"}.get(species["gender_rate"], "both"),
        "shape": species["shape"]["name"] if species["shape"] else None,
        "prev": id_from_url(prev["url"]) if prev else None,   # evolves from
        "chain": species["evolution_chain"]["url"],
    }


def evolution_method(details):
    """How a Pokémon is reached from the previous one. The first entry is the original method."""
    if not details:
        return None
    d = details[0]
    trigger = d["trigger"]["name"]
    if trigger == "use-item" and d["item"] and d["item"]["name"].endswith("-stone"):
        return "stone"
    if trigger == "trade":
        return "trade"
    if d.get("min_happiness"):
        return "friendship"
    if d.get("location"):
        return "place"
    if trigger == "level-up":
        return "level"
    return "other"


def main():
    with ThreadPoolExecutor(16) as ex:
        data = list(ex.map(one, range(1, LAST_ID + 1)))

    # stage = position in the evolution line (1 = base form, babies included)
    # family = id of the first Pokémon of the line, so Pichu/Pikachu/Raichu all share family 172
    by_id = {d["id"]: d for d in data}
    for d in data:
        stage, cur = 1, d
        while cur["prev"]:
            stage += 1
            cur = by_id[cur["prev"]]
        d["stage"], d["family"] = stage, cur["id"]

    # evolution method ("evo"), read from the evolution chains (one request per chain)
    def chain_methods(url):
        found = {}
        def walk(node):
            for child in node["evolves_to"]:
                cid = id_from_url(child["species"]["url"])
                if cid <= LAST_ID:
                    found[cid] = evolution_method(child["evolution_details"])
                walk(child)
        walk(json.loads(download(url))["chain"])
        return found

    with ThreadPoolExecutor(16) as ex:
        for found in ex.map(chain_methods, sorted({d["chain"] for d in data})):
            for cid, method in found.items():
                by_id[cid]["evo"] = method
    for d in data:
        d.setdefault("evo", None)
        del d["chain"]

    out = os.path.join(ROOT, "data", "pokemon.json")
    with open(out, "w") as f:
        f.write("[\n" + ",\n".join(json.dumps(d, ensure_ascii=False, separators=(",", ":")) for d in data) + "\n]\n")
    print(f"{len(data)} Pokémon -> {out}")

    sprites = os.path.join(ROOT, "public", "assets", "sprites")
    os.makedirs(sprites, exist_ok=True)

    def save_sprite(i):
        path = os.path.join(sprites, f"{i}.png")
        if not os.path.exists(path):
            with open(path, "wb") as f:
                f.write(download(SPRITE.format(i)))

    with ThreadPoolExecutor(16) as ex:
        list(ex.map(save_sprite, range(1, LAST_ID + 1)))
    print(f"sprites -> {sprites}")


if __name__ == "__main__":
    main()
