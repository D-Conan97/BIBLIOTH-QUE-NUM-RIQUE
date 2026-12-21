<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('livres.index') }}">BiblioNum</a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('livres.index') }}">Catalogue</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('bibliotheque.index') }}">Ma bibliothèque</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('recommandations.index') }}">Recommandations</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('preferences.genres') }}">Mes genres</a></li>
                    @if (Auth::user()->administrateur()->exists())
                        <li class="nav-item"><a class="nav-link text-warning" href="{{ route('moderation.index') }}">Modération</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('livres.create') }}">Déposer un livre</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-2">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">{{ Auth::user()->prenom }}</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Inscription</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>