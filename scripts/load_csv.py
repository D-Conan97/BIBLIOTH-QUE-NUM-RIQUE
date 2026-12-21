"""Étape 2 : CSV -> base MySQL BIBLIO_REC (sans doublons)."""
import csv
import mysql.connector
from fetch_gutendex import CSV

DB_CONFIG = {
    "host": "127.0.0.1",
    "port": 3306,
    "user": "root",
    "password": "",
    "database": "BIBLIO_REC",
}


def un(cur, sql, valeurs):
    cur.execute(sql, valeurs)
    ligne = cur.fetchone()
    return ligne[0] if ligne else None


def get_or_create_auteur(cur, texte):
    nom = texte.rsplit("~", 2)[0].strip()[:150]
    if not nom:
        nom = "Unknown author"
    trouve = un(cur, "SELECT id_auteur FROM AUTEUR WHERE nom = %s AND id_user IS NULL LIMIT 1", (nom,))
    if trouve:
        return trouve
    cur.execute("INSERT INTO AUTEUR (nom, id_user) VALUES (%s, NULL)", (nom,))
    return cur.lastrowid


def get_or_create_genre(cur, libelle):
    libelle = libelle.strip()[:100]
    trouve = un(cur, "SELECT id_genre FROM GENRE WHERE libelle = %s LIMIT 1", (libelle,))
    if trouve:
        return trouve
    cur.execute("INSERT INTO GENRE (libelle) VALUES (%s)", (libelle,))
    return cur.lastrowid


def importer(cur, ligne):
    gutenberg_id = str(ligne["gutenberg_id"]).strip()
    existe = un(cur, "SELECT id_livre FROM LIVRE_IMPORTE WHERE id_archive = %s", (gutenberg_id,))
    if existe:
        return

    url_source = f"https://www.gutenberg.org/ebooks/{gutenberg_id}"

    cur.execute(
        """
        INSERT INTO LIVRE (titre, resume, langue, annee_publication, format, fichier_url, date_ajout)
        VALUES (%s, %s, 'en', NULL, 'EPUB', %s, NOW())
        """,
        (ligne["title"][:255], ligne["summary"] or None, ligne["download_url"]),
    )
    id_livre = cur.lastrowid

    cur.execute(
        """
        INSERT INTO LIVRE_IMPORTE (id_livre, id_archive, url_source, date_import)
        VALUES (%s, %s, %s, NOW())
        """,
        (id_livre, gutenberg_id, url_source),
    )

    for genre in filter(None, ligne["genres"].split("|")):
        id_genre = get_or_create_genre(cur, genre)
        cur.execute("INSERT IGNORE INTO CLASSER (id_livre, id_genre) VALUES (%s, %s)", (id_livre, id_genre))

    auteurs = list(filter(None, ligne["authors"].split("|"))) or ["Unknown author~~"]
    for auteur in auteurs:
        id_auteur = get_or_create_auteur(cur, auteur)
        cur.execute("INSERT IGNORE INTO ECRIRE (id_livre, id_auteur) VALUES (%s, %s)", (id_livre, id_auteur))


def main():
    base = mysql.connector.connect(**DB_CONFIG)
    cur = base.cursor(buffered=True)
    with CSV.open(encoding="utf-8") as fichier:
        for ligne in csv.DictReader(fichier):
            importer(cur, ligne)
            base.commit()
    cur.close()
    base.close()
    print("Importation terminée dans BIBLIO_REC !")


if __name__ == "__main__":
    main()