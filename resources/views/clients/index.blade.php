@extends('template.layout')

@section('title', 'Liste des Clients')

@section('styles')
<style>
    .client-card:hover { 
        transform: translateY(-3px); 
        transition: transform 0.2s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
    }
    
    .client-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0 auto;
    }
    
    .status-active { 
        background-color: #d1fae5; 
        color: #065f46; 
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .status-inactive { 
        background-color: #f3f4f6; 
        color: #6b7280;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .vehicles-count {
        background-color: #e0e7ff;
        color: #3730a3;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .contact-info {
        font-size: 0.85rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }
    
    /* Table styles */
    .table-custom {
        background: white;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .table-custom th {
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .table-custom td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #f1f5f9;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-custom tbody tr:hover {
        background-color: #f8fafc;
    }
    
    /* Pagination styles */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
        padding: 1rem;
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    @media (max-width: 768px) {
        .pagination-container {
            flex-direction: column;
            gap: 1rem;
        }
        
        .table-responsive {
            border-radius: 0.5rem;
            overflow: hidden;
        }
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .empty-state i {
        font-size: 3rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }
    
    .btn-group-custom .btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h1 class="h3 mb-1">Gestion des Clients</h1>
                            <p class="text-muted mb-0">Consultez et gérez votre portefeuille clients</p>
                        </div>
                        
                        <a href="{{ route('clients.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Nouveau Client
                        </a>
                    </div>
                    
                    {{-- Statistiques --}}
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 border-primary border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Total Clients</h5>
                                            <h2 class="mb-0">{{ $stats['total'] ?? $clients->total() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-users fa-2x text-primary opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Clients Actifs</h5>
                                            <h2 class="mb-0">{{ $stats['actifs'] ?? 0 }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-user-check fa-2x text-success opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Véhicules</h5>
                                            <h2 class="mb-0">{{ $stats['vehicules'] ?? 0 }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-car fa-2x text-info opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Réparations</h5>
                                            <h2 class="mb-0">{{ $stats['reparations'] ?? 0 }}</h2>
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
                    <form method="GET" action="{{ route('clients.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Recherche</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="Nom, prénom, email, téléphone..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tous les statuts</option>
                                <option value="actif" {{ request('status') == 'actif' ? 'selected' : '' }}>Actifs</option>
                                <option value="inactif" {{ request('status') == 'inactif' ? 'selected' : '' }}>Inactifs</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="sort" class="form-label">Trier par</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="nom_asc" {{ request('sort') == 'nom_asc' ? 'selected' : '' }}>Nom (A-Z)</option>
                                <option value="nom_desc" {{ request('sort') == 'nom_desc' ? 'selected' : '' }}>Nom (Z-A)</option>
                                <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Plus récent</option>
                                <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Plus ancien</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i>Filtrer
                                </button>
                                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des clients --}}
    <div class="row">
        <div class="col-12">
            @if($clients->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">Client</th>
                                    <th>Coordonnées</th>
                                    <th>Informations</th>
                                    <th>Activité</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clients as $client)
                                <tr>
                                    {{-- Avatar et Nom --}}
                                    <td class="text-center">
                                        <div class="client-avatar mb-2">
                                            {{ strtoupper(substr($client->prenom, 0, 1) . substr($client->nom, 0, 1)) }}
                                        </div>
                                        <div class="fw-bold">{{ $client->prenom }} {{ $client->nom }}</div>
                                        <small class="text-muted">ID: {{ $client->id }}</small>
                                    </td>
                                    
                                    {{-- Coordonnées --}}
                                    <td>
                                        <div class="contact-info">
                                            <i class="fas fa-envelope"></i>
                                            {{ $client->email ?? 'Non renseigné' }}
                                        </div>
                                        <div class="contact-info">
                                            <i class="fas fa-phone"></i>
                                            {{ $client->telephone ?? 'Non renseigné' }}
                                        </div>
                                        @if($client->adresse)
                                        <div class="contact-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ Str::limit($client->adresse, 30) }}
                                        </div>
                                        @endif
                                    </td>
                                    
                                    {{-- Informations --}}
                                    <td>
                                        <div class="mb-2">
                                            <span class="status-{{ $client->actif ? 'active' : 'inactive' }}">
                                                <i class="fas fa-{{ $client->actif ? 'check-circle' : 'ban' }}"></i>
                                                {{ $client->actif ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </div>
                                        @if($client->vehicules_count > 0)
                                        <div class="vehicles-count">
                                            <i class="fas fa-car"></i>
                                            {{ $client->vehicules_count }} véhicule(s)
                                        </div>
                                        @endif
                                    </td>
                                    
                                    {{-- Activité --}}
                                    <td>
                                        <div class="text-muted small">
                                            <i class="fas fa-calendar-plus me-1"></i>
                                            Inscrit le {{ $client->created_at->format('d/m/Y') }}
                                        </div>
                                        @if($client->reparations_count > 0)
                                        <div class="text-muted small">
                                            <i class="fas fa-tools me-1"></i>
                                            {{ $client->reparations_count }} réparation(s)
                                        </div>
                                        @endif
                                    </td>
                                    
                                    {{-- Actions --}}
                                    <td class="text-center">
                                        <div class="btn-group btn-group-custom">
                                            <a href="{{ route('clients.show', $client) }}" 
                                               class="btn btn-outline-primary btn-sm"
                                               title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('clients.edit', $client) }}" 
                                               class="btn btn-outline-warning btn-sm"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            {{-- Bouton toggle status (si la route existe) --}}
                                            @if(Route::has('clients.toggle-status'))
                                            <form action="{{ route('clients.toggle-status', $client) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-outline-{{ $client->actif ? 'secondary' : 'success' }} btn-sm"
                                                        title="{{ $client->actif ? 'Désactiver' : 'Activer' }}">
                                                    <i class="fas fa-{{ $client->actif ? 'ban' : 'check' }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                            
                                            {{-- Bouton suppression --}}
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $client->id }}"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                {{-- Modal de suppression --}}
                                <div class="modal fade" id="deleteModal{{ $client->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Confirmer la suppression</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Êtes-vous sûr de vouloir supprimer le client <strong>{{ $client->prenom }} {{ $client->nom }}</strong> ?</p>
                                                
                                                @if($client->vehicules_count > 0)
                                                <div class="alert alert-danger">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Attention :</strong> Ce client a {{ $client->vehicules_count }} véhicule(s) associé(s).
                                                    La suppression est impossible.
                                                </div>
                                                @elseif($client->reparations_count > 0)
                                                <div class="alert alert-danger">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Attention :</strong> Ce client a {{ $client->reparations_count }} réparation(s) associée(s).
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
                                                @if($client->vehicules_count == 0 && $client->reparations_count == 0)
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            {{-- Pagination --}}
            <div class="pagination-container">
                <div class="text-muted">
                    Affichage de <strong>{{ $clients->firstItem() }}</strong> 
                    à <strong>{{ $clients->lastItem() }}</strong> 
                    sur <strong>{{ $clients->total() }}</strong> clients
                </div>
                <div>
                    {{ $clients->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
            
            @else
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h4 class="mb-3">Aucun client trouvé</h4>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'status']))
                        Aucun client ne correspond à vos critères de recherche.
                    @else
                        Aucun client n'a été ajouté pour le moment.
                    @endif
                </p>
                <a href="{{ route('clients.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Ajouter votre premier client
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit des filtres
    const statusSelect = document.getElementById('status');
    const sortSelect = document.getElementById('sort');
    
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
    
    // Animation des lignes du tableau
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8fafc';
            this.style.transform = 'scale(1.005)';
            this.style.transition = 'all 0.2s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
            this.style.transform = 'scale(1)';
        });
    });
    
    // Confirmation avant activation/désactivation
    document.querySelectorAll('[data-confirm-toggle]').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('data-confirm-toggle'))) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection