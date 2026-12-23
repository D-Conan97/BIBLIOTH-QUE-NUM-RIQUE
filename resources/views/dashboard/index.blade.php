<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Bibliothèque Numérique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    <div class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Tableau de bord</h2>
                <p class="text-muted mb-0">
                    Bonjour {{ auth()->user()->prenom }} —
                    {{ $isAdmin ? 'Vue administration du catalogue' : 'Suivi de votre espace personnel' }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary">Catalogue</a>
                @if ($isAdmin)
                    <a href="{{ route('moderation.index') }}" class="btn btn-warning fw-semibold">Modération</a>
                @else
                    <a href="{{ route('livres.create') }}" class="btn btn-primary">Déposer un livre</a>
                @endif
            </div>
        </div>

        @if ($isAdmin)
            {{-- KPIs Admin --}}
            <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total livres</div>
                            <div class="fs-2 fw-bold">{{ $stats['total_livres'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Importés (Gutendex)</div>
                            <div class="fs-2 fw-bold text-primary">{{ $stats['livres_importes'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Dépôts en attente</div>
                            <div class="fs-2 fw-bold text-warning">{{ $stats['depots_en_attente'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Utilisateurs</div>
                            <div class="fs-2 fw-bold text-success">{{ $stats['total_utilisateurs'] }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dépôts récents --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold py-3">Derniers dépôts d'utilisateurs</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Titre</th>
                                <th>Déposant</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($depotsRecents as $depot)
                                <tr>
                                    <td class="fw-semibold">{{ $depot->titre }}</td>
                                    <td>{{ $depot->prenom }} {{ $depot->nom }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($depot->date_depot)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($depot->statut_depot === 'accepte')
                                            <span class="badge bg-success">Accepté</span>
                                        @elseif ($depot->statut_depot === 'refuse')
                                            <span class="badge bg-danger">Refusé</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('moderation.index') }}" class="btn btn-sm btn-outline-primary">Gérer</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucun dépôt enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            {{-- KPIs Lecteur --}}
            <div class="row row-cols-2 row-cols-md-3 g-3 mb-4">
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">À lire</div>
                            <div class="fs-2 fw-bold">{{ $stats['a_lire'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">En cours / Lus</div>
                            <div class="fs-2 fw-bold text-primary">{{ $stats['en_cours'] }} / {{ $stats['lu'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Favoris</div>
                            <div class="fs-2 fw-bold text-danger">{{ $stats['favoris'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Recommandations</div>
                            <div class="fs-2 fw-bold text-success">{{ $stats['recommandations'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Mes dépôts</div>
                            <div class="fs-2 fw-bold">{{ $stats['mes_depots'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 shadow-sm h-100 d-flex justify-content-center">
                        <div class="card-body d-flex flex-column justify-content-center gap-2">
                            <a href="{{ route('bibliotheque.index') }}" class="btn btn-sm btn-outline-primary">Ma bibliothèque</a>
                            <a href="{{ route('recommandations.index') }}" class="btn btn-sm btn-outline-success">Voir recommandations</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Historique des dépôts personnels --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold py-3">Mes derniers dépôts</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Titre</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Message</th>
                                <th class="text-end">Fiche</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mesDepots as $depot)
                                <tr>
                                    <td class="fw-semibold">{{ $depot->titre }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($depot->date_depot)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($depot->statut_depot === 'accepte')
                                            <span class="badge bg-success">Accepté</span>
                                        @elseif ($depot->statut_depot === 'refuse')
                                            <span class="badge bg-danger">Refusé</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($depot->statut_depot === 'accepte')
                                            <span class="text-success small">Livre déposé avec succès</span>
                                        @elseif ($depot->statut_depot === 'refuse')
                                            <span class="text-danger small">{{ $depot->motif_refus ?: 'Dépôt refusé par l’administrateur.' }}</span>
                                        @else
                                            <span class="text-muted small">En attente de modération du dépôt</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
    <a href="{{ route('livres.show', $depot->id_livre) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
    <a href="{{ route('livres.edit', $depot->id_livre) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Vous n'avez pas encore déposé de livre.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>