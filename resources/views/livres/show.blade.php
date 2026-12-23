<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $livre->titre }} - Détail du livre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    <div class="container pb-5">
        <div class="mb-3">
            <a href="{{ route('livres.index') }}" class="text-decoration-none">&larr; Retour au catalogue</a>
        </div>

        @if (session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        @php
                            $depotCover = $livre->livreDepose?->cover_url ?? $livre->depot?->cover_url ?? null;
                            $depotCoverSrc = null;

                            if (!empty($depotCover)) {
                                $depotCoverSrc = \Illuminate\Support\Str::startsWith($depotCover, ['http://', 'https://', '/storage/'])
                                    ? $depotCover
                                    : asset('storage/' . ltrim($depotCover, '/'));
                            }
                        @endphp

                        @if ($livre->livreImporte)
                            @php
                                $idGutenberg = $livre->livreImporte->id_archive;
                            @endphp
                            <img src="https://www.gutenberg.org/cache/epub/{{ $idGutenberg }}/pg{{ $idGutenberg }}.cover.medium.jpg"
                                 alt="Couverture de {{ $livre->titre }}"
                                 class="img-fluid rounded shadow-sm js-book-cover"
                                 style="max-height: 360px; object-fit: cover;">
                        @elseif ($depotCoverSrc)
                            <img src="{{ $depotCoverSrc }}"
                                 alt="Couverture de {{ $livre->titre }}"
                                 class="img-fluid rounded shadow-sm js-book-cover"
                                 style="max-height: 360px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center"
                                 style="height: 320px;">
                                <span class="fs-5 fw-semibold">Livre déposé</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-8">
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'FR') }}</span>
                            <span class="badge bg-light text-dark border">
                                {{ $livre->livreImporte ? 'GUTENDEX' : 'UTILISATEUR' }}
                            </span>
                            @if ($livre->annee_publication)
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $livre->annee_publication }}</span>
                            @endif
                        </div>

                        <h1 class="fw-bold mb-3">{{ $livre->titre }}</h1>

                        <p class="mb-2">
                            <strong>Auteur(s) :</strong> {{ $livre->auteurs->pluck('nom')->join(', ') ?: 'Aucun auteur renseigné.' }}
                        </p>

                        <div class="mb-3">
                            <strong>Genre(s) :</strong>
                            @forelse ($livre->genres as $genre)
                                <span class="badge bg-primary-subtle text-primary me-1">{{ $genre->libelle }}</span>
                            @empty
                                <span class="text-muted">Aucun genre associé.</span>
                            @endforelse
                        </div>

                        <p class="small text-muted mb-3">
                            <strong>Format :</strong> {{ $livre->format ?? '-' }}
                        </p>

                        <h5 class="fw-semibold mt-4">Résumé</h5>
                        <p class="text-muted">{{ $livre->resume ?: 'Aucun résumé disponible.' }}</p>

                        <hr class="my-4">

                        @auth
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <form action="{{ route('livres.favori', $livre->id_livre) }}" method="POST"
                                      @if($estFavori) data-confirm="Retirer ce livre de vos favoris ?" @endif>
                                    @csrf
                                    <button type="submit" class="btn {{ $estFavori ? 'btn-danger' : 'btn-outline-danger' }}">
                                        {{ $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                                    </button>
                                </form>

                                <form action="{{ route('livres.lecture', $livre->id_livre) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <select name="statut_lecture" class="form-select" style="width: auto;">
                                        <option value="a_lire" @selected($statutLecture === 'a_lire')>À lire</option>
                                        <option value="en_cours" @selected($statutLecture === 'en_cours')>En cours</option>
                                        <option value="lu" @selected($statutLecture === 'lu')>Lu</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Enregistrer statut</button>
                                </form>

                                <form action="{{ route('livres.telecharger', $livre->id_livre) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Télécharger</button>
                                </form>

                                @if ($livre->livreDepose && (int) $livre->livreDepose->id_deposant === (int) auth()->user()->id_user)
                                    <form action="{{ route('livres.depot.destroy', $livre->id_livre) }}"
                                          method="POST"
                                          data-confirm="Retirer définitivement ce livre déposé ?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Retirer mon dépôt</button>
                                    </form>
                                @endif
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app-alerts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
</body>
</html>