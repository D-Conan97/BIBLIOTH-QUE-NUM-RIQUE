<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du dépôt #{{ $depot->id_livre }} - Modération</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('layouts.navbar')

    <div class="container pb-5" style="max-width: 900px;">
        <a href="{{ route('moderation.index') }}" class="btn btn-outline-secondary btn-sm mb-3">← Retour à la liste</a>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @php
            $demandeur = $depot->utilisateur ?? $depot->deposant ?? null;
            $livre = $depot->livre;
            $coverRaw = $depot->cover_url ?? null;
            $coverSrc = null;
            if (!empty($coverRaw)) {
                $coverSrc = \Illuminate\Support\Str::startsWith($coverRaw, ['http://', 'https://', '/storage/'])
                    ? $coverRaw
                    : asset('storage/' . ltrim($coverRaw, '/'));
            }
        @endphp

        <div class="card border-0 shadow-sm p-4">
            <div class="row g-4 mb-3">
                <div class="col-md-3 text-center">
                    @if ($coverSrc)
                        <img src="{{ $coverSrc }}"
                             alt="Couverture de {{ $livre->titre ?? 'Livre déposé' }}"
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 240px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center"
                             style="height: 220px;">
                            <span class="small fw-semibold">Aucune couverture</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-warning text-dark mb-2">En attente</span>
                            <h2 class="fw-bold mb-1">{{ $livre->titre ?? 'Livre sans titre' }}</h2>
                            <p class="text-muted mb-0">
                                Déposé par :
                                <strong>{{ $demandeur ? ($demandeur->prenom . ' ' . $demandeur->nom) : 'Utilisateur #' . $depot->id_deposant }}</strong>
                                @if (!empty($demandeur?->email))
                                    ({{ $demandeur->email }})
                                @endif
                            </p>
                        </div>
                        <span class="badge bg-secondary">{{ strtoupper($livre->langue ?? 'FR') }}</span>
                    </div>

                    <div class="row g-3 small">
                        <div class="col-md-4"><strong>Année :</strong> {{ $livre->annee_publication ?? '—' }}</div>
                        <div class="col-md-4"><strong>Format :</strong> {{ $livre->format ?? 'PDF' }}</div>
                        <div class="col-md-4">
                            <strong>Auteur(s) :</strong>
                            {{ $livre?->auteurs?->pluck('nom')->join(', ') ?: 'Non précisé' }}
                        </div>
                        <div class="col-12">
                            <strong>Genre(s) :</strong>
                            {{ $livre?->genres?->pluck('libelle')->join(', ') ?: 'Non précisé' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-semibold">Résumé</h6>
                <p class="text-muted mb-0">{{ $livre->resume ?? 'Aucun résumé fourni.' }}</p>
            </div>

            @if (!empty($livre?->fichier_url))
                <div class="mb-4">
                    <a href="{{ route('moderation.pdf', $depot->id_livre) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                        Ouvrir / vérifier le fichier du livre
                    </a>
                </div>
            @endif

            <hr>

            <div class="row g-3">
                <div class="col-md-5">
                    <form action="{{ route('moderation.accepter', $depot->id_livre) }}" method="POST"
                          data-confirm="Accepter et publier ce livre dans le catalogue ?">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Accepter et publier</button>
                    </form>
                </div>
                <div class="col-md-7">
                    <form action="{{ route('moderation.refuser', $depot->id_livre) }}" method="POST"
                          class="d-flex gap-2 form-refus-depot"
                          data-confirm="Confirmer le refus de ce dépôt ?">
                        @csrf
                        <input type="text" name="motif_refus" class="form-control"
                               placeholder="Message / motif de refus (obligatoire)..." required>
                        <button type="submit" class="btn btn-danger">Refuser</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app-alerts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
</body>
</html>