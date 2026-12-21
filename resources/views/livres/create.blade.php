<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Déposer un livre</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    @include('layouts.navbar')

    <div class="container my-5" style="max-width: 820px;">
        <h1 class="mb-4 fw-bold">Déposer un livre</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="js-errors" class="alert alert-warning d-none"></div>

        <form id="form-depot-livre"
              action="{{ route('livres.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="card border-0 shadow-sm p-4">
            @csrf

            <div class="mb-3">
                <label for="titre" class="form-label">Titre *</label>
                <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre') }}" required>
            </div>

            <div class="mb-3">
                <label for="resume" class="form-label">Résumé</label>
                <textarea name="resume" id="resume" class="form-control" rows="3">{{ old('resume') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="langue" class="form-label">Langue</label>
                    <input type="text" name="langue" id="langue" class="form-control" value="{{ old('langue', 'fr') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="annee_publication" class="form-label">Année de publication</label>
                    <input type="number" name="annee_publication" id="annee_publication" class="form-control" value="{{ old('annee_publication') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="format" class="form-label">Format</label>
                    <input type="text" name="format" id="format" class="form-control" value="{{ old('format', 'PDF') }}" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fichier_pdf" class="form-label">Fichier PDF *</label>
                    <input type="file" name="fichier_pdf" id="fichier_pdf" class="form-control" accept="application/pdf,.pdf" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="cover" class="form-label">Couverture (JPG / PNG / WEBP)</label>
                    <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="genres" class="form-label">Genres existants</label>
                    <select name="genres[]" id="genres" class="form-select" multiple>
                        @foreach ($genres as $genre)
                            <option value="{{ $genre->id_genre }}" @selected(collect(old('genres', []))->contains($genre->id_genre))>
                                {{ $genre->libelle }}
                            </option>
                        @endforeach
                    </select>
                    <label for="nouveau_genre" class="form-label mt-2">Ou écrire un nouveau genre</label>
                    <input type="text" name="nouveau_genre" id="nouveau_genre" class="form-control"
                           placeholder="Ex. Développement personnel" value="{{ old('nouveau_genre') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Auteur du livre *</label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="utiliser_mon_nom" id="utiliser_mon_nom" value="1"
                               @checked(old('utiliser_mon_nom', true))>
                        <label class="form-check-label" for="utiliser_mon_nom">
                            Utiliser mon nom ({{ auth()->user()->prenom }} {{ auth()->user()->nom }})
                        </label>
                    </div>
                    <label for="auteur_libre" class="form-label">Ou saisir un autre nom d'auteur</label>
                    <input type="text" name="auteur_libre" id="auteur_libre" class="form-control"
                           placeholder="Ex. Victor Hugo" value="{{ old('auteur_libre') }}">
                </div>
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary">Déposer le livre</button>
                <a href="{{ route('livres.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/depot-validation.js') }}"></script>
</body>
</html>