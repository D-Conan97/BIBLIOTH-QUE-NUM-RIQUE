<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modération des dépôts - Bibliothèque Numérique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    <div class="container pb-5">
        <h2 class="fw-bold mb-4">Modération des livres déposés</h2>

        @if (session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if ($depots->isEmpty())
            <div class="alert alert-info">Aucun livre en attente de modération.</div>
        @else
            <div class="row row-cols-1 row-cols-md-2 g-4">
                @foreach ($depots as $depot)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="height: 150px;">
                                <span class="fw-semibold">Dépôt utilisateur #{{ $depot->id_livre }}</span>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-warning text-dark">En attente</span>
                                    <span class="badge bg-secondary">{{ strtoupper($depot->livre->langue ?? 'FR') }}</span>
                                </div>

                                <h5 class="card-title fw-bold">{{ $depot->livre->titre }}</h5>
                                <p class="small text-muted mb-2">
                                    <strong>Déposé par :</strong> {{ $depot->utilisateur->prenom }} {{ $depot->utilisateur->nom }}
                                </p>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($depot->livre->resume ?? 'Aucun résumé.', 140) }}
                                </p>

                                <hr>

                                <div class="d-flex flex-column gap-2">
                                    <form action="{{ route('moderation.accepter', $depot->id_livre) }}" method="POST"
                                          data-confirm="Accepter et publier ce livre dans le catalogue ?">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100">Accepter et publier</button>
                                    </form>

                                    <form action="{{ route('moderation.refuser', $depot->id_livre) }}" method="POST"
                                          class="d-flex gap-2 form-refus-depot"
                                          data-confirm="Confirmer le refus de ce dépôt ?">
                                        @csrf
                                        <input type="text" name="motif_refus" class="form-control form-control-sm"
                                               placeholder="Motif du refus (obligatoire)..." required>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Refuser</button>
                                    </form>
                                </div>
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