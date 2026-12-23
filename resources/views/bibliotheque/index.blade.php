<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque - Bibliothèque Numérique</title>
    <link href="{{ asset('css/catalogue.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('layouts.navbar')
    <div class="container pb-5">
        <h2 class="fw-bold mb-4">Ma bibliothèque</h2>
        @if (session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        @php
            $resolveCover = function ($livre) {
                $raw = $livre->cover_url ?? $livre->livreDepose?->cover_url ?? null;
                if (empty($raw)) {
                    return null;
                }
                return \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/storage/'])
                    ? $raw
                    : asset('storage/' . ltrim($raw, '/'));
            };
        @endphp

        {{-- Section Liste de lecture --}}
        <h4 class="fw-semibold mb-3">Ma liste de lecture</h4>
        @if ($listeLecture->isEmpty())
            <div class="alert alert-info mb-5">Aucun livre dans votre liste de lecture pour le moment.</div>
        @else
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                @foreach ($listeLecture as $livre)
                    @php $coverSrc = $resolveCover($livre); @endphp
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            @if (!empty($livre->id_archive))
                                <img src="https://www.gutenberg.org/cache/epub/{{ $livre->id_archive }}/pg{{ $livre->id_archive }}.cover.medium.jpg"
                                     class="card-img-top"
                                     alt="{{ $livre->titre }}"
                                     style="height: 220px; object-fit: cover;">
                            @elseif ($coverSrc)
                                <img src="{{ $coverSrc }}"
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
                                    <span class="badge bg-primary text-uppercase">{{ str_replace('_', ' ', $livre->statut_lecture ?? '') }}</span>
                                    <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'EN') }}</span>
                                </div>
                                <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($livre->resume ?? 'Aucun résumé disponible.', 110) }}
                                </p>
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('livres.show', $livre->id_livre) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Voir le livre</a>
                                    <form action="{{ route('bibliotheque.lecture.destroy', $livre->id_livre) }}" method="POST" data-confirm="Retirer ce livre de votre liste de lecture ?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Retirer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Section Favoris --}}
        <h4 class="fw-semibold mb-3">Mes favoris</h4>
        @if ($favoris->isEmpty())
            <div class="alert alert-info">Aucun livre dans vos favoris pour le moment.</div>
        @else
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($favoris as $livre)
                    @php $coverSrc = $resolveCover($livre); @endphp
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            @if (!empty($livre->id_archive))
                                <img src="https://www.gutenberg.org/cache/epub/{{ $livre->id_archive }}/pg{{ $livre->id_archive }}.cover.medium.jpg"
                                     class="card-img-top"
                                     alt="{{ $livre->titre }}"
                                     style="height: 220px; object-fit: cover;">
                            @elseif ($coverSrc)
                                <img src="{{ $coverSrc }}"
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
                                    <span class="badge bg-danger">Favori</span>
                                    <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'EN') }}</span>
                                </div>
                                <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($livre->resume ?? 'Aucun résumé disponible.', 110) }}
                                </p>
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('livres.show', $livre->id_livre) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Voir le livre</a>
                            <form action="{{ route('bibliotheque.favori.destroy', $livre->id_livre) }}"
                                method="POST"
                                data-confirm="Retirer ce livre de vos favoris ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Retirer</button>
                            </form>
                                
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
    <script src="{{ asset('js/app-alerts.js') }}"></script>
</body>
</html>