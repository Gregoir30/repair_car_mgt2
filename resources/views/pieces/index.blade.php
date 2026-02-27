{{-- resources/views/pieces/index.blade.php --}}
@extends('template.layout')

@section('title', 'Liste des Pièces')

@section('styles')
<style>
    .stock-low { border-left: 4px solid #ffc107 !important; }
    .stock-out { border-left: 4px solid #dc3545 !important; }
    .stock-ok { border-left: 4px solid #28a745 !important; }
    .piece-card:hover { 
        transform: translateY(-3px); 
        transition: transform 0.2s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
    }
    
    /* Styles pour la pagination Bootstrap 5 */
    .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        margin-bottom: 0;
    }
    
    .pagination .page-item {
        margin: 0 2px;
    }
    
    .pagination .page-link {
        position: relative;
        display: block;
        color: #0d6efd;
        text-decoration: none;
        background-color: #fff;
        border: 1px solid #dee2e6;
        padding: 0.375rem 0.75rem;
        transition: all 0.2s ease;
        border-radius: 0.375rem;
        font-size: 0.875rem;
    }
    
    .pagination .page-link:hover {
        z-index: 2;
        color: #0a58ca;
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    
    .pagination .page-link:focus {
        z-index: 3;
        color: #0a58ca;
        background-color: #f8f9fa;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .pagination .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
        font-weight: 500;
    }
    
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
        opacity: 0.7;
    }
    
    /* Responsive pagination */
    @media (max-width: 576px) {
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .pagination .page-item {
            margin: 2px;
        }
        
        .pagination .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        .pagination-info {
            text-align: center;
            margin-bottom: 1rem;
        }
    }
    
    /* Badge styles */
    .stock-status-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .stock-status-in { background-color: #d1fae5; color: #065f46; }
    .stock-status-low { background-color: #fef3c7; color: #92400e; }
    .stock-status-out { background-color: #fee2e2; color: #991b1b; }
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
                        <h1 class="h3 mb-0">Inventaire des Pièces</h1>
                        
                        @admin
                        <div class="btn-group">
                            <a href="{{ route('pieces.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> Nouvelle Pièce
                            </a>
                           
                            @if(auth()->user()->is_admin)
                            <a href="{{ route('pieces.dashboard') }}" class="btn btn-outline-info">
                                <i class="fas fa-chart-bar"></i> Dashboard
                            </a>
                            @endif
                        </div>
                        @endadmin
                    </div>
                    
                    {{-- Statistiques --}}
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 border-primary border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Total Pièces</h5>
                                            <h2 class="mb-0">{{ $pieces->total() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-boxes fa-2x text-primary opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Valeur Stock</h5>
                                            <h2 class="mb-0">{{ number_format($totalValue, 2, ',', ' ') }} FCFA</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-euro-sign fa-2x text-success opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Stock Faible</h5>
                                            <h2 class="mb-0">{{ $lowStockCount }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-exclamation-triangle fa-2x text-warning opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-danger bg-opacity-10 border-danger border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Rupture Stock</h5>
                                            <h2 class="mb-0">{{ $outOfStockCount }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-times-circle fa-2x text-danger opacity-50"></i>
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
                    <form method="GET" action="{{ route('pieces.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Recherche</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="Nom, référence, fournisseur..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="categorie" class="form-label">Catégorie</label>
                            <select class="form-select" id="categorie" name="categorie">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" {{ request('categorie') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="stock_status" class="form-label">Statut Stock</label>
                            <select class="form-select" id="stock_status" name="stock_status">
                                <option value="">Tous</option>
                                <option value="in" {{ request('stock_status') == 'in' ? 'selected' : '' }}>En stock</option>
                                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stock faible</option>
                                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Rupture</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>
                                <a href="{{ route('pieces.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des pièces --}}
    <div class="row">
        @if($pieces->count() > 0)
            @foreach($pieces as $piece)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card piece-card h-100 shadow-sm border-start border-4 
                    @if($piece->quantite == 0) border-danger stock-out
                    @elseif($piece->quantite <= $piece->stock_min) border-warning stock-low
                    @else border-success stock-ok @endif">
                    
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 text-truncate" title="{{ $piece->nom }}">
                                {{ $piece->nom }}
                            </h5>
                            <span class="stock-status-badge 
                                @if($piece->quantite == 0) stock-status-out
                                @elseif($piece->quantite <= $piece->stock_min) stock-status-low
                                @else stock-status-in @endif">
                                {{ $piece->quantite }} en stock
                            </span>
                        </div>
                        @if($piece->reference)
                        <small class="text-muted">Ref: {{ $piece->reference }}</small>
                        @endif
                    </div>
                    
                    <div class="card-body">
                        @if($piece->description)
                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($piece->description, 80) }}
                        </p>
                        @endif
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Prix unitaire:</span>
                                <span class="fw-bold">{{ number_format($piece->prix, 2, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Valeur stock:</span>
                                <span class="fw-bold text-primary">{{ number_format($piece->prix * $piece->quantite, 2, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Catégorie:</span>
                                <span class="badge bg-secondary">{{ $piece->categorie_nom ?? 'Non classé' }}</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('pieces.show', $piece) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Détails
                            </a>
                            
                            @admin
                            <div class="btn-group">
                                <a href="{{ route('pieces.edit', $piece) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $piece->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            @endadmin
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white py-2">
                        <small class="text-muted">
                            <i class="fas fa-map-marker-alt"></i> {{ $piece->localisation ?: 'Non localisé' }}
                            @if($piece->fournisseur)
                            • <i class="fas fa-truck"></i> {{ Str::limit($piece->fournisseur, 15) }}
                            @endif
                        </small>
                    </div>
                </div>
                
                {{-- Modal de suppression --}}
                @admin
                <div class="modal fade" id="deleteModal{{ $piece->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirmer la suppression</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Êtes-vous sûr de vouloir supprimer la pièce <strong>"{{ $piece->nom }}"</strong> ?</p>
                                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Cette action est irréversible.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <form action="{{ route('pieces.destroy', $piece) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endadmin
            </div>
            @endforeach
            
            {{-- Pagination --}}
            <div class="col-12 mt-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="mb-3 mb-md-0 pagination-info">
                        <p class="mb-0 text-muted">
                            Affichage de <strong>{{ $pieces->firstItem() }}</strong> 
                            à <strong>{{ $pieces->lastItem() }}</strong> 
                            sur <strong>{{ $pieces->total() }}</strong> pièces
                        </p>
                    </div>
                    <div>
                        <nav aria-label="Navigation des pages">
                            {{ $pieces->withQueryString()->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            </div>
            
        @else
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h4>Aucune pièce trouvée</h4>
                        <p class="text-muted mb-4">
                            @if(request()->hasAny(['search', 'categorie', 'stock_status']))
                                Aucune pièce ne correspond à vos critères de recherche.
                            @else
                                Aucune pièce n'a été ajoutée pour le moment.
                            @endif
                        </p>
                        @admin
                        <a href="{{ route('pieces.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Ajouter votre première pièce
                        </a>
                        @endadmin
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-submit des filtres quand les selects changent
    document.addEventListener('DOMContentLoaded', function() {
        const categorieSelect = document.getElementById('categorie');
        const stockStatusSelect = document.getElementById('stock_status');
        
        if (categorieSelect) {
            categorieSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        if (stockStatusSelect) {
            stockStatusSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        // Animation des cartes
        const cards = document.querySelectorAll('.piece-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            });
        });
    });
</script>
@endsection