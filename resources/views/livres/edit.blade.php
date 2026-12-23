<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un livre</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container my-5">
    <h1 class="mb-4">Modifier : {{ $livre->titre }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('livres.update', $livre->id_livre) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($livre->livreDepose)
            <div class="mb-3">
                <label for="cover" class="form-label">Nouvelle couverture (JPG, PNG ou WEBP)</label>
                @if ($livre->livreDepose->cover_url)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . preg_replace('#^/?storage/#', '', $livre->livreDepose->cover_url)) }}"
                             alt="Couverture actuelle" class="img-thumbnail" style="max-height: 180px;">
                    </div>
                @endif
                <input type="file" name="cover" id="cover" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">Laissez vide pour garder l’image actuelle.</div>
            </div>
        @endif

        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre', $livre->titre) }}" required>
        </div>

        <div class="mb-3">
            <label for="resume" class="form-label">Résumé</label>
            <textarea name="resume" id="resume" class="form-control" rows="3">{{ old('resume', $livre->resume) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="langue" class="form-label">Langue</label>
                <input type="text" name="langue" id="langue" class="form-control" value="{{ old('langue', $livre->langue) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label for="annee_publication" class="form-label">Année de publication</label>
                <input type="number" name="annee_publication" id="annee_publication" class="form-control" value="{{ old('annee_publication', $livre->annee_publication) }}">
            </div>
            @if (auth()->user()->administrateur()->exists())
            <div class="col-md-4 mb-3">
                <label for="format" class="form-label">Format</label>
                <input type="text" name="format" id="format" class="form-control" value="{{ old('format', $livre->format) }}">
            </div>
            @endif
        </div>

        @if (auth()->user()->administrateur()->exists())
        <div class="mb-3">
            <label for="fichier_url" class="form-label">URL du fichier</label>
            <input type="text" name="fichier_url" id="fichier_url" class="form-control" value="{{ old('fichier_url', $livre->fichier_url) }}">
        </div>
        @endif

        @php
            $selectedGenres = old('genres', $livre->genres->pluck('id_genre')->all());
            $selectedAuteurs = old('auteurs', $livre->auteurs->pluck('id_auteur')->all());
        @endphp

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="genres" class="form-label">Genres</label>
                <select name="genres[]" id="genres" class="form-select" multiple>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id_genre }}" @selected(in_array($genre->id_genre, $selectedGenres))>
                            {{ $genre->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="auteurs" class="form-label">Auteurs</label>
                <select name="auteurs[]" id="auteurs" class="form-select" multiple>
                    @foreach ($auteurs as $auteur)
                        <option value="{{ $auteur->id_auteur }}" @selected(in_array($auteur->id_auteur, $selectedAuteurs))>
                            {{ $auteur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('livres.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</body>
</html>