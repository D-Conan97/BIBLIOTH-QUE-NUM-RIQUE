<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Bibliothèque Numérique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="card-title text-center fw-bold mb-2">Créer un compte</h2>
                        <p class="text-muted text-center small mb-4">Rejoignez la bibliothèque numérique</p>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2" role="alert">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label fw-medium">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom"
                                           value="{{ old('prenom') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label fw-medium">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom"
                                           value="{{ old('nom') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-medium">Adresse e-mail</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="nom@exemple.com" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-medium">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="••••••••" required>
                            </div>

                            <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-medium">Confirmer le mot de passe</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                placeholder="••••••••" required>
                            <div id="password-match-feedback" class="form-text"></div>
                        </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">S'inscrire</button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <p class="text-center mb-0 small">
                            Déjà un compte ? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Se connecter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>