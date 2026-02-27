@extends('template.layout')

@section('title', 'Gestion des Véhicules')

@section('styles')
<style>
    .vehicule-card:hover { 
        transform: translateY(-2px); 
        transition: transform 0.2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
    }
    .energy-icon {
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-right: 8px;
    }
    .energy-essence { background-color: #fef3c7; color: #92400e; }
    .energy-diesel { background-color: #d1fae5; color: #065f46; }
    .energy-electrique { background-color: #e0e7ff; color: #3730a3; }
    .energy-hybride { background-color: #fce7f3; color: #9d174d; }
    .energy-gpl { background-color: #fef3c7; color: #92400e; }
    
    /* Styles pour la pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem 0;
    }
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #495057;
        border: 1px solid #dee2e6;
        background-color: #fff;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
    .page-link:hover {
        color: #0d6efd;
        background-color: #e9ecef;
        border-color: #dee2e6;
        text-decoration: none;
    }
    .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }
    .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
        opacity: 0.6;
    }
    .page-item:first-child .page-link {
        border-top-left-radius: 0.375rem;
        border-bottom-left-radius: 0.375rem;
    }
    .page-item:last-child .page-link {
        border-top-right-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }
    
    /* Styles responsifs */
    @media (max-width: 768px) {
        .page-link {
            padding: 0.375rem 0.5rem;
            font-size: 0.8rem;
        }
        .pagination-wrapper {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    {{-- En-tête avec statistiques --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-0">Parc Automobile</h1>
                            <p class="text-muted mb-0">Gérez votre flotte de véhicules</p>
                        </div>
                        
                        <a href="{{ route('vehicules.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Nouveau Véhicule
                        </a>
                    </div>
                    
                    {{-- Statistiques --}}
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 border-primary border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Total Véhicules</h5>
                                            <h2 class="mb-0">{{ $stats['total'] ?? $vehicules->count() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-car fa-2x text-primary opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-success bg-opacity-10 border-success border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Voitures</h5>
                                            <h2 class="mb-0">{{ $stats['voitures'] ?? '--' }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-car-side fa-2x text-success opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-info bg-opacity-10 border-info border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Kilométrage Moyen</h5>
                                            <h2 class="mb-0">{{ number_format($stats['km_moyen'] ?? 0, 0, ',', ' ') }} km</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-tachometer-alt fa-2x text-info opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-warning bg-opacity-10 border-warning border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">En Réparation</h5>
                                            <h2 class="mb-0">{{ $stats['en_reparation'] ?? 0 }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-tools fa-2x text-warning opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres et recherche --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('vehicules.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Recherche</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="Immatriculation, marque, modèle..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="marque" class="form-label">Marque</label>
                            <select class="form-select" id="marque" name="marque">
                                <option value="">Toutes les marques</option>
                                @foreach($marques as $marque)
                                    <option value="{{ $marque }}" {{ request('marque') == $marque ? 'selected' : '' }}>
                                        {{ $marque }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="energie" class="form-label">Énergie</label>
                            <select class="form-select" id="energie" name="energie">
                                <option value="">Toutes les énergies</option>
                                <option value="essence" {{ request('energie') == 'essence' ? 'selected' : '' }}>Essence</option>
                                <option value="diesel" {{ request('energie') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="electrique" {{ request('energie') == 'electrique' ? 'selected' : '' }}>Électrique</option>
                                <option value="hybride" {{ request('energie') == 'hybride' ? 'selected' : '' }}>Hybride</option>
                                <option value="gpl" {{ request('energie') == 'gpl' ? 'selected' : '' }}>GPL</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filtrer
                                </button>
                                <a href="{{ route('vehicules.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des véhicules --}}
    <div class="row">
        @forelse($vehicules as $vehicule)
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card vehicule-card h-100 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-truncate">
                            <i class="fas fa-car text-primary me-2"></i>
                            {{ $vehicule->marque }} {{ $vehicule->modele }}
                        </h5>
                        <span class="badge bg-light text-dark">
                            {{ $vehicule->immatriculation }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    {{-- Informations principales --}}
                    <div class="mb-3">
                        <div class="row mb-2">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar text-muted me-2"></i>
                                    <strong>Année:</strong>
                                </div>
                                <div class="ps-4 mt-1">
                                    {{ $vehicule->annee ?? '--' }}
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-road text-muted me-2"></i>
                                    <strong>Kilométrage:</strong>
                                </div>
                                <div class="ps-4 mt-1">
                                    {{ number_format($vehicule->kilometrage ?? 0, 0, ',', ' ') }} km
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-palette text-muted me-2"></i>
                                    <strong>Couleur:</strong>
                                </div>
                                <div class="ps-4 mt-1">
                                    @if($vehicule->couleur)
                                    <span class="badge" style="background-color: {{ strtolower($vehicule->couleur) }}; color: #000;">
                                        {{ $vehicule->couleur }}
                                    </span>
                                    @else
                                    --
                                    @endif
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-gas-pump text-muted me-2"></i>
                                    <strong>Énergie:</strong>
                                </div>
                                <div class="ps-4 mt-1">
                                    @if($vehicule->energie)
                                    <span class="d-flex align-items-center">
                                        <span class="energy-icon energy-{{ $vehicule->energie }}">
                                            <i class="fas fa-bolt"></i>
                                        </span>
                                        {{ ucfirst($vehicule->energie) }}
                                    </span>
                                    @else
                                    --
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Caractéristiques techniques --}}
                    @if($vehicule->type_vehicule || $vehicule->boite || $vehicule->puissance_fiscale)
                    <div class="mb-3 bg-light p-3 rounded">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-cogs me-1"></i> Caractéristiques
                        </h6>
                        <div class="row small">
                            @if($vehicule->type_vehicule)
                            <div class="col-6 mb-1">
                                <span class="text-muted">Type:</span>
                                <div>{{ $vehicule->type_vehicule }}</div>
                            </div>
                            @endif
                            @if($vehicule->boite)
                            <div class="col-6 mb-1">
                                <span class="text-muted">Boîte:</span>
                                <div>{{ ucfirst($vehicule->boite) }}</div>
                            </div>
                            @endif
                            @if($vehicule->puissance_fiscale)
                            <div class="col-6 mb-1">
                                <span class="text-muted">Puissance:</span>
                                <div>{{ $vehicule->puissance_fiscale }} CV</div>
                            </div>
                            @endif
                            @if($vehicule->numero_chassis)
                            <div class="col-12 mt-2">
                                <span class="text-muted">N° Chassis:</span>
                                <div class="font-monospace small">{{ $vehicule->numero_chassis }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    {{-- Client associé --}}
                    @if($vehicule->client)
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user text-muted me-2"></i>
                            <strong class="me-2">Propriétaire:</strong>
                        </div>
                        <div class="ps-4">
                            <div class="d-flex justify-content-between">
                                <span>{{ $vehicule->client->nom ?? '' }} {{ $vehicule->client->prenom ?? '' }}</span>
                                @if($vehicule->client->telephone ?? false)
                                <small class="text-muted">
                                    <i class="fas fa-phone me-1"></i>{{ $vehicule->client->telephone }}
                                </small>
                                @endif
                            </div>
                            @if($vehicule->client->email ?? false)
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $vehicule->client->email }}
                            </small>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    {{-- Actions --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('vehicules.show', $vehicule) }}" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-1"></i> Détails
                        </a>
                        
                        <div class="btn-group">
                            <a href="{{ route('reparations.create', ['vehicule_id' => $vehicule->id]) }}"
                               class="btn btn-sm btn-outline-success"
                               title="Nouvelle réparation">
                                <i class="fas fa-tools"></i>
                            </a>
                            <a href="{{ route('vehicules.edit', $vehicule) }}"
                               class="btn btn-sm btn-outline-warning"
                               title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $vehicule->id }}"
                                    title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white py-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        @if($vehicule->created_at)
                        Ajouté le {{ $vehicule->created_at->format('d/m/Y') }}
                        @endif
                        @php
                            $reparationsCount = $vehicule->reparations_count ?? ($vehicule->reparations ? $vehicule->reparations->count() : 0);
                        @endphp
                        @if($reparationsCount > 0)
                        • {{ $reparationsCount }} réparation{{ $reparationsCount > 1 ? 's' : '' }}
                        @endif
                    </small>
                </div>
            </div>
            
            {{-- Modal de suppression --}}
            <div class="modal fade" id="deleteModal{{ $vehicule->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer le véhicule <strong>{{ $vehicule->immatriculation }}</strong> ?</p>
                            <p class="text-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                Toutes les réparations associées seront également supprimées.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-car fa-4x text-muted mb-3"></i>
                    <h4>Aucun véhicule trouvé</h4>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['search', 'marque', 'energie']))
                            Aucun véhicule ne correspond à vos critères de recherche.
                        @else
                            Aucun véhicule n'a été enregistré pour le moment.
                        @endif
                    </p>
                    <a href="{{ route('vehicules.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> Ajouter un véhicule
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($vehicules->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div class="text-muted mb-2 mb-md-0">
                            Affichage de {{ $vehicules->firstItem() }} à {{ $vehicules->lastItem() }} 
                            sur {{ $vehicules->total() }} véhicules
                        </div>
                        <div class="pagination-wrapper">
                            {{ $vehicules->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('script')
<scripts>
    // Auto-submit des filtres
    document.addEventListener('DOMContentLoaded', function() {
        const marqueSelect = document.getElementById('marque');
        const energieSelect = document.getElementById('energie');
        
        if (marqueSelect) {
            marqueSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        if (energieSelect) {
            energieSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });
</scripts>
@endsection