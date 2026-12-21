<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommandations - Bibliothèque Numérique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    <div class="container pb-5">
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Recommandations pour vous</h2>
            <p class="text-muted small">Basées sur vos genres préférés, vos lectures et vos favoris.</p>
        </div>

        @if ($recommandations->isEmpty())
            <div class="alert alert-info">
                Aucune recommandation disponible pour le moment. Essayez d'ajouter des genres préférés ou d'explorer le catalogue.
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($recommandations as $livre)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            @if (!empty($livre->id_archive))
                                <img src="https://www.gutenberg.org/cache/epub/{{ $livre->id_archive }}/pg{{ $livre->id_archive }}.cover.medium.jpg"
                                     class="card-img-top"
                                     alt="{{ $livre->titre }}"
                                     style="height: 220px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="height: 220px;">
                                    <span class="fw-semibold">Livre déposé</span>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-success">{{ $livre->type_critere ?? 'Recommandé' }}</span>
                                    <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'EN') }}</span>
                                </div>
                                <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
                                <p class="small text-muted mb-2">
                                    <strong>Auteur(s) :</strong> {{ !empty($livre->auteurs_noms) ? implode(', ', $livre->auteurs_noms) : 'Inconnu' }}
                                </p>
                                <div class="mb-2">
                                    @foreach (array_slice($livre->genres_labels ?? [], 0, 3) as $genreLabel)
                                        <span class="badge bg-primary-subtle text-primary">{{ $genreLabel }}</span>
                                    @endforeach
                                </div>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($livre->resume ?? 'Aucun résumé disponible.', 110) }}
                                </p>
                                <a href="{{ route('livres.show', $livre->id_livre) }}" class="btn btn-outline-primary btn-sm mt-2">Voir le livre</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <script src="{{ asset('js/app-alerts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
</body>
</html>