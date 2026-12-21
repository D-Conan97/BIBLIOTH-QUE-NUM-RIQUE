"""Déduit les genres à partir des sujets et étagères de Gutendex."""
MOTS_CLES = {
    "Policier": ["detective", "mystery", "crime"],
    "Science-fiction": ["science fiction", "science-fiction"],
    "Aventure": ["adventure"],
    "Fantastique": ["fantasy", "horror", "gothic", "ghost"],
    "Histoire": ["history", "historical"],
    "Poésie": ["poetry", "poems"],
    "Philosophie": ["philosophy", "ethics"],
    "Jeunesse": ["children", "juvenile", "fairy tales"],
    "Roman": ["fiction", "novel"],
}


def trouver_genres(sujets, etageres):
    texte = " ".join(sujets + etageres).lower()
    genres = [genre for genre, mots in MOTS_CLES.items() if any(m in texte for m in mots)]
    return genres or ["Autre"]
