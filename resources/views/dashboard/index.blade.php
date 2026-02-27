@extends('template.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Tableau de Bord</h1>
            <p class="text-muted">Vue d'ensemble de votre système de gestion automobile</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Utilisateurs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['users'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Clients</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['clients'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Véhicules</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['vehicules'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-car fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Techniciens</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['techniciens'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Réparations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['reparations'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wrench fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Pièces</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pieces'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cog fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Compétences</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['competences'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Véhicules Récents</h6>
                </div>
                <div class="card-body">
                    @if($recentVehicules->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentVehicules as $vehicule)
                                <a href="{{ route('vehicules.show', $vehicule) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $vehicule->marque }} {{ $vehicule->modele }}</h6>
                                        <small>{{ $vehicule->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $vehicule->immatriculation }}</p>
                                    <small>Client: {{ $vehicule->client->nom ?? 'N/A' }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Aucun véhicule enregistré</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Réparations Récents</h6>
                </div>
                <div class="card-body">
                    @if($recentReparations->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentReparations as $reparation)
                                <a href="{{ route('reparations.show', $reparation) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $reparation->description }}</h6>
                                        <small>{{ $reparation->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">Statut: {{ $reparation->statut }}</p>
                                    <small>Technicien: {{ $reparation->technicien->nom ?? 'N/A' }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Aucune réparation enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Clients Récents</h6>
                </div>
                <div class="card-body">
                    @if($recentClients->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentClients as $client)
                                <a href="{{ route('clients.show', $client) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $client->nom }} {{ $client->prenom }}</h6>
                                        <small>{{ $client->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $client->email }}</p>
                                    <small>Téléphone: {{ $client->telephone }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Aucun client enregistré</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-dark">Accès Rapide</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('vehicules.index') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-car fa-2x mb-2"></i><br>
                                Véhicules
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('clients.index') }}" class="btn btn-outline-success btn-block">
                                <i class="fas fa-user-tie fa-2x mb-2"></i><br>
                                Clients
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('techniciens.index') }}" class="btn btn-outline-warning btn-block">
                                <i class="fas fa-tools fa-2x mb-2"></i><br>
                                Techniciens
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('reparations.index') }}" class="btn btn-outline-danger btn-block">
                                <i class="fas fa-wrench fa-2x mb-2"></i><br>
                                Réparations
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('pieces.index') }}" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-cog fa-2x mb-2"></i><br>
                                Pièces
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('competences.index') }}" class="btn btn-outline-dark btn-block">
                                <i class="fas fa-graduation-cap fa-2x mb-2"></i><br>
                                Compétences
                            </a>
                        </div>
                        <div class="col-md-2 col-4 mb-3">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-dark btn-block">
                                <i class="fas fa-user fa-2x mb-2"></i><br>
                                Utilisateurs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection