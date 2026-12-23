<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de dépôt - Modération</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('layouts.navbar')

    <div class="container pb-5">
        <h2 class="fw-bold mb-4">Demandes de dépôt</h2>

        @if (session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if ($depots->isEmpty())
            <div class="alert alert-info">Aucune demande de dépôt en attente.</div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Utilisateur</th>
                                <th>Email</th>
                                <th>Livre demandé</th>
                                <th>Date</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($depots as $depot)
                                @php
                                    $demandeur = $depot->utilisateur ?? $depot->deposant ?? null;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $demandeur ? ($demandeur->prenom . ' ' . $demandeur->nom) : 'Utilisateur #' . $depot->id_deposant }}
                                    </td>
                                    <td class="text-muted">{{ $demandeur->email ?? '—' }}</td>
                                    <td>{{ $depot->livre->titre ?? 'Livre sans titre' }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($depot->date_depot)->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('moderation.show', $depot->id_livre) }}" class="btn btn-sm btn-primary">
                                            Voir la demande
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="{{ asset('js/app-alerts.js') }}"></script>
</body>
</html>