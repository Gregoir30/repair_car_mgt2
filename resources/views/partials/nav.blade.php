<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        {{-- Logo --}}
        <a class="navbar-brand" href="{{ route('welcome') }}">
            <i class="fas fa-car"></i> Garage
        </a>

        {{-- Bouton mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vehicules.index') }}">
                            Véhicules
                        </a>
                    </li>
                @endauth

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('techniciens.index') }}">
                        Techniciens
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reparations.index') }}">
                        Réparations
                    </a>
                </li>
            </ul>

            {{-- Auth actions --}}
            <div class="d-flex gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-light">
                        Inscription
                    </a>
                @endguest

                @auth
                    <a href="{{ route('reparations.create') }}" class="btn btn-light">
                        <i class="fas fa-plus"></i> Nouvelle réparation
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light">
                            Déconnexion
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>


