"""Étape 1 : API Gutendex -> data/livres_gutendex.csv"""
import csv
import time
from pathlib import Path

import requests

from genres_mapping import trouver_genres

NB_LIVRES = 200
CSV = Path(__file__).parent / "data" / "livres_gutendex.csv"
COLONNES = ["gutenberg_id", "title", "authors", "genres", "summary",
            "download_url", "cover_url", "download_count"]


def convertir(livre):
    formats = livre.get("formats", {})
    lien = formats.get("application/epub+zip")
    if not lien:
        return None
    auteurs = "|".join(
        f"{a['name']}~{a.get('birth_year') or ''}~{a.get('death_year') or ''}" for a in livre["authors"])
    return {
        "gutenberg_id": livre["id"],
        "title": livre["title"][:500],
        "authors": auteurs,
        "genres": "|".join(trouver_genres(livre.get("subjects", []), livre.get("bookshelves", []))),
        "summary": " ".join(livre.get("summaries", []))[:2000],
        "download_url": lien,
        "cover_url": formats.get("image/jpeg", ""),
        "download_count": livre.get("download_count", 0),
    }


def lire_page(url, essais=5):
    """Réessaie si Gutendex est lent ; retourne None après plusieurs échecs."""
    for essai in range(1, essais + 1):
        try:
            reponse = requests.get(url, timeout=120)
            reponse.raise_for_status()
            return reponse.json()
        except requests.RequestException as erreur:
            print(f"Essai {essai}/{essais} échoué : {type(erreur).__name__}")
            if essai < essais:
                time.sleep(10)
    return None


def main():
    url = "https://gutendex.com/books/?languages=en&copyright=false"
    lignes = []
    while url and len(lignes) < NB_LIVRES:
        page = lire_page(url)
        if page is None:
            print("Arrêt : on garde les livres déjà lus.")
            break
        lignes += [ligne for livre in page["results"] if (ligne := convertir(livre))]
        url = page["next"]
        print(f"{len(lignes)} livres lus")
    if not lignes:
        print("Aucun livre reçu, réessayez plus tard.")
        raise SystemExit(1)
    CSV.parent.mkdir(parents=True, exist_ok=True)
    with CSV.open("w", newline="", encoding="utf-8") as fichier:
        ecrivain = csv.DictWriter(fichier, fieldnames=COLONNES)
        ecrivain.writeheader()
        ecrivain.writerows(lignes[:NB_LIVRES])
    print("CSV créé :", CSV)


if __name__ == "__main__":
    main()