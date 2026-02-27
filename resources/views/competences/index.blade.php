@extends('template.layout')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Gestion des Compétences')

@section('styles')
<style>
    .competence-card:hover { 
        transform: translateY(-2px); 
        transition: transform 0.2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
    }
    .status-active { 
        background-color: #d1fae5; 
        color: #065f46; 
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .status-inactive { 
        background-color: #f3f4f6; 
        color: #6b7280;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .category-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        display: inline-block;
        margin-top: 0.25rem;
    }
    .category-technique { background-color: #e0e7ff; color: #3730a3; }
    .category-savoir { background-color: #fef3c7; color: #92400e; }
    .category-metier { background-color: #d1fae5; color: #065f46; }
    
    /* Styles pour la pagination Bootstrap 5 */
    .pagination {
        margin-bottom: 0;
        gap: 0.25rem;
    }
    
    .pagination .page-item .page-link {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        color: #495057;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
        font-weight: 500;
    }
    
    .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #0d6efd;
    }
    
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    
    /* Amélioration de l'affichage sur mobile */
    @media (max-width: 768px) {
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .pagination .page-item .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        .pagination-info {
            text-align: center !important;
            margin-bottom: 1rem;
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
                            <h1 class="h3 mb-0">Référentiel des Compétences</h1>
                            <p class="text-muted mb-0">Gérez les compétences techniques de votre équipe</p>
                        </div>
                        
                        <a href="{{ route('competences.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Nouvelle Compétence
                        </a>
                    </div>
                    
                    {{-- Statistiques --}}
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 border-primary border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Total Compétences</h5>
                                            <h2 class="mb-0">{{ $competences->total() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-graduation-cap fa-2x text-primary opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Actives</h5>
                                            <h2 class="mb-0">{{ $competences->where('active', true)->count() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x text-success opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Inactives</h5>
                                            <h2 class="mb-0">{{ $competences->where('active', false)->count() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-ban fa-2x text-warning opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Catégories</h5>
                                            <h2 class="mb-0">{{ $competences->pluck('categorie')->unique()->filter()->count() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-tags fa-2x text-info opacity-50"></i>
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
                    <form method="GET" action="{{ route('competences.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Recherche</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="Code, nom, description..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="categorie" class="form-label">Catégorie</label>
                            @php
                                $categories = $competences->pluck('categorie')->unique()->filter()->sort()->values();
                            @endphp
                            <select class="form-select" id="categorie" name="categorie">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie }}" {{ request('categorie') == $categorie ? 'selected' : '' }}>
                                        {{ $categorie }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="active" class="form-label">Statut</label>
                            <select class="form-select" id="active" name="active">
                                <option value="">Tous les statuts</option>
                                <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Actives</option>
                                <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inactives</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filtrer
                                </button>
                                <a href="{{ route('competences.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des compétences --}}
    <div class="row">
        @forelse($competences as $competence)
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card competence-card h-100 shadow-sm border-start border-4
                @if($competence->active) border-success @else border-secondary @endif">
                
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-graduation-cap text-primary me-2"></i>
                            {{ $competence->nom }}
                        </h5>
                        <span class="badge bg-light text-dark">
                            {{ $competence->code }}
                        </span>
                    </div>
                    @if($competence->categorie)
                    <small class="text-muted mt-1 d-block">
                        <span class="category-badge 
                            @if(str_contains(strtolower($competence->categorie), 'technique')) category-technique
                            @elseif(str_contains(strtolower($competence->categorie), 'savoir')) category-savoir
                            @elseif(str_contains(strtolower($competence->categorie), 'metier')) category-metier
                            @endif">
                            {{ $competence->categorie }}
                        </span>
                    </small>
                    @endif
                </div>
                
                <div class="card-body">
                    {{-- Description --}}
                    @if($competence->description)
                    <div class="mb-3">
                        <p class="card-text text-muted small">
                            {{ Str::limit($competence->description, 120) }}
                        </p>
                    </div>
                    @endif
                    
                    {{-- Informations détaillées --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-sort-numeric-down text-muted me-2"></i>
                                <strong>Ordre:</strong>
                            </div>
                            <span class="badge bg-info">{{ $competence->ordre }}</span>
                        </div>
                    </div>
                    
                    {{-- Statut --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Statut:</span>
                            <span class="status-{{ $competence->active ? 'active' : 'inactive' }}">
                                {{ $competence->active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    
                    {{-- Actions --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            <i class="fas fa-history me-1"></i>
                            @if($competence->updated_at)
                                Modifié: {{ $competence->updated_at->format('d/m/Y') }}
                            @endif
                        </div>
                        
                        <div class="btn-group">
                            <a href="{{ route('competences.show', $competence) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Voir détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('competences.edit', $competence) }}"
                               class="btn btn-sm btn-outline-warning"
                               title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $competence->id }}"
                                    title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Modal de suppression --}}
            <div class="modal fade" id="deleteModal{{ $competence->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer la compétence <strong>"{{ $competence->nom }}"</strong> ?</p>
                            <p class="text-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                Cette action est irréversible.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="{{ route('competences.destroy', $competence) }}" method="POST">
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
                    <i class="fas fa-graduation-cap fa-4x text-muted mb-3"></i>
                    <h4>Aucune compétence trouvée</h4>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['search', 'categorie', 'active']))
                            Aucune compétence ne correspond à vos critères de recherche.
                        @else
                            Aucune compétence n'a été définie pour le moment.
                        @endif
                    </p>
                    <a href="{{ route('competences.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> Créer votre première compétence
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($competences->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="mb-3 mb-md-0 pagination-info">
                    <p class="mb-0 text-muted">
                        Affichage de <strong>{{ $competences->firstItem() }}</strong> 
                        à <strong>{{ $competences->lastItem() }}</strong> 
                        sur <strong>{{ $competences->total() }}</strong> compétences
                    </p>
                </div>
                <div>
                    <nav aria-label="Navigation des pages">
                        {{ $competences->withQueryString()->links('pagination::bootstrap-5') }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Auto-submit des filtres
    document.addEventListener('DOMContentLoaded', function() {
        const categorieSelect = document.getElementById('categorie');
        const activeSelect = document.getElementById('active');
        
        if (categorieSelect) {
            categorieSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        if (activeSelect) {
            activeSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        // Amélioration de l'accessibilité de la pagination
        const paginationLinks = document.querySelectorAll('.pagination .page-link');
        paginationLinks.forEach(link => {
            link.addEventListener('focus', function() {
                this.parentElement.classList.add('focus');
            });
            
            link.addEventListener('blur', function() {
                this.parentElement.classList.remove('focus');
            });
        });
    });
</script>
@endsection