@php
    $isAdminNav = auth()->check() && auth()->user()->administrateur()->exists();
    $liens = [['Catalogue', 'livres.index', ['livres.index', 'livres.show']]];

    if (auth()->check()) {
        array_push($liens,
            ['Tableau de bord', 'dashboard', ['dashboard']],
            ['Ma bibliothèque', 'bibliotheque.index', ['bibliotheque.*']],
            ['Recommandations', 'recommandations.index', ['recommandations.*']],
            ['Mes genres', 'preferences.genres', ['preferences.*']],
            $isAdminNav
                ? ['Modération', 'moderation.index', ['moderation.*']]
                : ['Déposer un livre', 'livres.create', ['livres.create']]
        );
    }
@endphp

<style>
    #mainNav { transition: padding .2s, box-shadow .2s; }
    #mainNav.scrolled { padding-top: .2rem; padding-bottom: .2rem; box-shadow: 0 4px 14px rgba(0,0,0,.35); }
    #mainNav .navbar-nav .nav-link { border-bottom: 2px solid transparent; transition: color .2s, border-color .2s; }
    #mainNav .navbar-nav .nav-link:hover,
    #mainNav .navbar-nav .nav-link.active { color: #fff; border-bottom-color: #ffc107; }
</style>

<nav id="mainNav" class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ auth()->check() ? route('dashboard') : route('livres.index') }}">Bibliothèque</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                @foreach ($liens as [$texte, $routeLien, $motifs])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs(...$motifs) ? 'active' : '' }}"
                           href="{{ route($routeLien) }}">{{ $texte }}</a>
                    </li>
                @endforeach
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                @auth
                    <li class="nav-item dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->prenom }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Mon tableau de bord</a></li>
                            <li><a class="dropdown-item" href="{{ route('preferences.genres') }}">Mes genres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Inscription</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<script>
    (function () {
        const nav = document.getElementById('mainNav');
        const update = () => nav.classList.toggle('scrolled', window.scrollY > 20);
        window.addEventListener('scroll', update, { passive: true });
        update();
    })();
</script>