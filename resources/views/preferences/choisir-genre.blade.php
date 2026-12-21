<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir mes genres préférés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/choisir-genre.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    @include('layouts.navbar')

    @php
        $emojis = [
            'Policier'        => '🕵️',
            'Science-fiction' => '🚀',
            'Aventure'        => '🧭',
            'Fantastique'     => '🐉',
            'Histoire'        => '🏛️',
            'Poésie'          => '🪶',
            'Philosophie'     => '🤔',
            'Jeunesse'        => '🧸',
            'Roman'           => '📖',
            'Autre'           => '✨',
        ];
        $preselected = old('genres', $selectedGenres ?? $genresChoisis ?? []);
    @endphp

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold mb-2">Choisissez vos genres préférés</h2>
                            <p class="text-muted small mb-0">
                                Cliquez sur les cartes pour sélectionner jusqu'à 5 genres et personnaliser vos recommandations.
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 text-center" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form id="form-choisir-genre" method="POST" action="{{ route('preferences.genres.save') }}">
                            @csrf

                            @if ($genres->isEmpty())
                                <p class="text-muted text-center mb-0">Aucun genre disponible pour le moment.</p>
                            @else
                                <div class="text-center mb-4">
                                    <span id="genre-counter" class="badge rounded-pill bg-secondary fs-6 px-3 py-2">
                                        0 / 5 genres sélectionnés
                                    </span>
                                </div>

                                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3 mb-4">
                                    @foreach ($genres as $genre)
                                        @php
                                            $emoji = $emojis[$genre->libelle] ?? '📚';
                                        @endphp
                                        <div class="col">
                                            <input
                                                type="checkbox"
                                                class="btn-check"
                                                name="genres[]"
                                                id="genre_{{ $genre->id_genre }}"
                                                value="{{ $genre->id_genre }}"
                                                autocomplete="off"
                                                @checked(in_array($genre->id_genre, $preselected))
                                            >
                                            <label class="card h-100 rounded-3 genre-card text-center p-3" for="genre_{{ $genre->id_genre }}">
                                                <span class="genre-check-badge">✓</span>
                                                <div class="card-body p-1 d-flex flex-column align-items-center justify-content-center">
                                                    <div class="genre-emoji mb-2">{{ $emoji }}</div>
                                                    <span class="fw-semibold text-dark small">{{ $genre->libelle }}</span>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="d-grid col-md-6 mx-auto">
                                    <button type="submit" id="btn-valider-genres" class="btn btn-primary btn-lg rounded-3">
                                        Valider et accéder aux livres
                                    </button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
    <script src="{{ asset('js/choisir-genre.js') }}"></script>
</body>
</html>