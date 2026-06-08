<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('catalogue.index') }}" title="Accueil">
            <img src="/mini-logo.png" alt="Mediateq" height="30">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCatalogue" aria-controls="navbarCatalogue" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCatalogue">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('catalogue.index', 'catalogue.recherche', 'catalogue.rechercheAvancee') ? 'active' : '' }}"
                        href="{{ route('catalogue.index') }}" data-bs-toggle="dropdown">
                        Recherche catalogue
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('catalogue.index') }}">Recherche simple</a></li>
                        <li><a class="dropdown-item" href="{{ route('catalogue.rechercheAvancee') }}">Recherche avancée</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalogue.nouveautes') ? 'active' : '' }}"
                        href="{{ route('catalogue.nouveautes') }}">Nouveautés</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalogue.faq') ? 'active' : '' }}"
                        href="{{ route('catalogue.faq') }}">FAQ</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                @guest
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Connexion</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Inscription</a>
                </li>
                @endguest
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        @if(auth()->user()->est_abonne() == true) Dossier abonné
                        @else Dossier Utilisateur
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">

                        @if(auth()->user()->est_abonne() == true)
                        <li><a class="dropdown-item" href="{{route('emprunts.mes-emprunts')}}">Emprunts en cours</a></li>
                        <li><a class="dropdown-item" href="#">Réservations</a></li>
                        <li><a class="dropdown-item" href="#">Frais</a></li>

                        <hr class="dropdown-divider">
                        <li><a class="dropdown-item" href="#">Mes listes</a></li>
                        <li><a class="dropdown-item" href="#">Historique des emprunts</a></li>
                        <li><a class="dropdown-item" href="#">Historique de recherche</a></li>
                        @else
                        <li><a class="dropdown-item" href="{{ route('become.subscriber') }}">S'abonné à la Mediateq</a></li>
                        @endif
                        <hr class="dropdown-divider">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mon dossier</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Déconnexion</button>
                    </form>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>