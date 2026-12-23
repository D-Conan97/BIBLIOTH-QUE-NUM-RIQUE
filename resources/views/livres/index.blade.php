<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue &amp; Lecture - Bibliothèque Numérique</title>
    <link href="{{ asset('css/catalogue.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    <div class="container pb-5">
        @if (session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('livres.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="q" class="form-label small fw-medium">Recherche</label>
                        <input type="text" class="form-control" id="q" name="q"
                               placeholder="Titre ou résumé..." value="{{ request('q') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="genre" class="form-label small fw-medium">Genre</label>
                        <select class="form-select" id="genre" name="genre">
                            <option value="0">Tous les genres</option>
                            @foreach ($genres as $g)
                                <option value="{{ $g->id_genre }}" @selected((int) request('genre') === (int) $g->id_genre)>
                                    {{ $g->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="langue" class="form-label small fw-medium">Langue</label>
                        <select class="form-select" id="langue" name="langue">
                            <option value="">Toutes</option>
                            <option value="en" @selected(request('langue') === 'en')>EN</option>
                            <option value="fr" @selected(request('langue') === 'fr')>FR</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Filtrer</button>
                            <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary btn-sm">Réinitialiser</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($livres->isEmpty())
            <div class="alert alert-info">Aucun livre ne correspond à vos critères pour le moment.</div>
        @else
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($livres as $livre)
                    @php
                        $depotCover = $livre->livreDepose?->cover_url ?? $livre->depot?->cover_url ?? null;
                        $depotCoverSrc = null;

                        if (!empty($depotCover)) {
                            $depotCoverSrc = \Illuminate\Support\Str::startsWith($depotCover, ['http://', 'https://', '/storage/'])
                                ? $depotCover
                                : asset('storage/' . ltrim($depotCover, '/'));
                        }
                    @endphp

                    <div class="col">
                        <div class="card livre-card h-100 border-0">
                            @if ($livre->livreImporte)
                                <img src="https://www.gutenberg.org/cache/epub/{{ $livre->livreImporte->id_archive }}/pg{{ $livre->livreImporte->id_archive }}.cover.medium.jpg"
                                     class="card-img-top"
                                     alt="{{ $livre->titre }}"
                                     style="height: 220px; object-fit: cover;">
                            @elseif ($depotCoverSrc)
                                <img src="{{ $depotCoverSrc }}"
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
                                    <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'EN') }}</span>
                                    <span class="badge bg-light text-dark border">
                                        {{ $livre->livreImporte ? 'GUTENDEX' : 'UTILISATEUR' }}
                                    </span>
                                </div>
                                <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($livre->resume ?? 'Aucun résumé disponible.', 140) }}
                                </p>
                                <a href="{{ route('livres.show', $livre->id_livre) }}" class="btn btn-outline-primary btn-sm mt-2">
                                    Voir le livre
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $livres->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
    <script src="{{ asset('js/catalogue-filters.js') }}"></script>
    <script src="{{ asset('js/app-alerts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>