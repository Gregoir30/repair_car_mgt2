@extends('template.layout')

@section('title', 'Détails du Client - ' . $client->nom . ' ' . $client->prenom)

@section('styles')
<style>
    .client-profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.5rem 0.5rem 0 0;
        padding: 2rem;
    }
    
    .client-avatar-large {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 600;
        border: 4px solid rgba(255, 255, 255, 0.3);
    }
    
    .info-card {
        background: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        height: 100%;
        transition: transform 0.2s ease;
    }
    
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .info-card .card-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .info-card.email .card-icon {
        background-color: #e0f2fe;
        color: #0369a1;
    }
    
    .info-card.phone .card-icon {
        background-color: #dcfce7;
        color: #15803d;
    }
    
    .info-card.address .card-icon {
        background-color: #fef3c7;
        color: #d97706;
    }
    
    .info-card.status .card-icon {
        background-color: #f3e8ff;
        color: #7c3aed;
    }
    
    .info-card.date .card-icon {
        background-color: #fce7f3;
        color: #be185d;
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .status-active {
        background-color: #d1fae5;
        color: #065f46;
    }
    
    .status-inactive {
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    .vehicle-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        transition: all 0.2s ease;
    }
    
    .vehicle-card:hover {
        border-color: #667eea;
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.1);
    }
    
    .reparation-badge {
        background-color: #fef3c7;
        color: #d97706;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .empty-state {
        text-align: center;
        padding: 2rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        border: 2px dashed #e5e7eb;
    }
    
    .empty-state i {
        font-size: 2rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }
    
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #667eea;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -2.2rem;
        top: 0.5rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #667eea;
        border: 2px solid white;
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    {{-- En-tête du profil --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="client-profile-header">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <div class="client-avatar-large">
                            {{ strtoupper(substr($client->prenom, 0, 1) . substr($client->nom, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h1 class="display-6 mb-2">{{ $client->prenom }} {{ $client->nom }}</h1>
                        <p class="mb-0 opacity-75">
                            Client #{{ $client->id }} • 
                            <span class="status-badge status-{{ $client->actif ? 'active' : 'inactive' }}">
                                <i class="fas fa-{{ $client->actif ? 'check-circle' : 'ban' }}"></i>
                                {{ $client->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-2 text-md-end">
                        <div class="btn-group">
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-light">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <button type="button" 
                                    class="btn btn-light" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i>Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations principales --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="info-card email">
                <div class="card-icon">
                    <i class="fas fa-envelope fa-lg"></i>
                </div>
                <h6 class="text-muted mb-1">Email</h6>
                <p class="mb-0">{{ $client->email ?? 'Non renseigné' }}</p>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="info-card phone">
                <div class="card-icon">
                    <i class="fas fa-phone fa-lg"></i>
                </div>
                <h6 class="text-muted mb-1">Téléphone</h6>
                <p class="mb-0">{{ $client->telephone ?? 'Non renseigné' }}</p>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="info-card address">
                <div class="card-icon">
                    <i class="fas fa-map-marker-alt fa-lg"></i>
                </div>
                <h6 class="text-muted mb-1">Adresse</h6>
                <p class="mb-0">{{ $client->adresse ?? 'Non renseigné' }}</p>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="info-card date">
                <div class="card-icon">
                    <i class="fas fa-calendar-plus fa-lg"></i>
                </div>
                <h6 class="text-muted mb-1">Date d'inscription</h6>
                <p class="mb-0">{{ $client->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Véhicules et réparations --}}
    <div class="row">
        {{-- Véhicules --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-car text-primary me-2"></i>
                        Véhicules ({{ $client->vehicules->count() }})
                    </h5>
                    @if($client->actif)
                    <a href="#" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Ajouter
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    @if($client->vehicules->count() > 0)
                        @foreach($client->vehicules as $vehicule)
                        <div class="vehicle-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">{{ $vehicule->marque }} {{ $vehicule->modele }}</h6>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-hashtag me-1"></i>{{ $vehicule->immatriculation }} • 
                                        <i class="fas fa-calendar me-1"></i>{{ $vehicule->annee }}
                                    </p>
                                </div>
                                <span class="badge bg-info">{{ $vehicule->type }}</span>
                            </div>
                            @if($vehicule->reparations->count() > 0)
                            <div class="mt-2">
                                <span class="reparation-badge">
                                    <i class="fas fa-tools me-1"></i>
                                    {{ $vehicule->reparations->count() }} réparation(s)
                                </span>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    @else
                    <div class="empty-state">
                        <i class="fas fa-car"></i>
                        <h6 class="mt-2 mb-1">Aucun véhicule</h6>
                        <p class="text-muted small">Ce client n'a pas encore de véhicule enregistré.</p>
                        @if($client->actif)
                        <a href="#" class="btn btn-sm btn-primary mt-2">
                            <i class="fas fa-plus me-1"></i>Ajouter un véhicule
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Historique des réparations --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tools text-warning me-2"></i>
                        Dernières réparations ({{ $client->reparations->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($client->reparations->count() > 0)
                    <div class="timeline">
                        @foreach($client->reparations->take(5) as $reparation)
                        <div class="timeline-item">
                            <h6 class="mb-1">{{ $reparation->description }}</h6>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $reparation->created_at->format('d/m/Y') }}
                            </p>
                            @if($reparation->vehicule)
                            <p class="small mb-0">
                                <i class="fas fa-car me-1"></i>
                                {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                <span class="text-muted">({{ $reparation->vehicule->immatriculation }})</span>
                            </p>
                            @endif
                            <div class="mt-1">
                                <span class="badge bg-{{ $reparation->statut == 'terminé' ? 'success' : 'warning' }}">
                                    {{ ucfirst($reparation->statut) }}
                                </span>
                                @if($reparation->montant)
                                <span class="badge bg-info ms-2">
                                    {{ number_format($reparation->montant, 2, ',', ' ') }} €
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($client->reparations->count() > 5)
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            Voir toutes les réparations ({{ $client->reparations->count() }})
                        </a>
                    </div>
                    @endif
                    
                    @else
                    <div class="empty-state">
                        <i class="fas fa-tools"></i>
                        <h6 class="mt-2 mb-1">Aucune réparation</h6>
                        <p class="text-muted small">Ce client n'a pas encore de réparation enregistrée.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bouton retour --}}
    <div class="row">
        <div class="col-12">
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
            </a>
        </div>
    </div>
</div>

{{-- Modal de suppression --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le client <strong>{{ $client->prenom }} {{ $client->nom }}</strong> ?</p>
                
                @if($client->vehicules->count() > 0)
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Attention :</strong> Ce client a {{ $client->vehicules->count() }} véhicule(s) associé(s).
                    La suppression est impossible.
                </div>
                @elseif($client->reparations->count() > 0)
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Attention :</strong> Ce client a {{ $client->reparations->count() }} réparation(s) associée(s).
                    La suppression est impossible.
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle"></i>
                    Cette action est irréversible.
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                @if($client->vehicules->count() == 0 && $client->reparations->count() == 0)
                <form action="{{ route('clients.destroy', $client) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
                @else
                <button type="button" class="btn btn-danger" disabled>Supprimer</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation avant suppression
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            // Logique supplémentaire si nécessaire
        });
    }
    
    // Animation des cartes d'information
    const infoCards = document.querySelectorAll('.info-card');
    infoCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endsection