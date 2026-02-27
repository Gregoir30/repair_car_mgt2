{{-- resources/views/techniciens/index.blade.php --}}
@extends('template.layout')

@section('title', 'Gestion des Techniciens')

@section('content')
<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">
            <i class="fas fa-user-cog me-2"></i>Gestion des Techniciens
        </h1>
        
        @if(auth()->check() && auth()->user()->isAdmin())
        <div class="btn-group">
            <a href="{{ route('techniciens.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Nouveau Technicien
            </a>
        </div>
        @endif
    </div>
    
    {{-- Filtres et recherche --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('techniciens.index') }}" class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Recherche</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Nom, prénom, email, spécialité..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label for="specialite" class="form-label">Spécialité</label>
                    <select class="form-select" id="specialite" name="specialite">
                        <option value="">Toutes les spécialités</option>
                        <option value="moteur" {{ request('specialite') == 'moteur' ? 'selected' : '' }}>Moteur</option>
                        <option value="electronique" {{ request('specialite') == 'electronique' ? 'selected' : '' }}>Électronique</option>
                        <option value="freinage" {{ request('specialite') == 'freinage' ? 'selected' : '' }}>Freinage</option>
                        <option value="climatisation" {{ request('specialite') == 'climatisation' ? 'selected' : '' }}>Climatisation</option>
                        <option value="carrosserie" {{ request('specialite') == 'carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                        <option value="autre" {{ request('specialite') == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <div class="btn-group w-100">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                        <a href="{{ route('techniciens.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    {{-- Statistiques --}}
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-1">Total Techniciens</h5>
                            <h2 class="mb-0">{{ $techniciens->total() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-1">Spécialités</h5>
                            <h2 class="mb-0">{{ $specialitesCount ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tools fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-1">Actifs</h5>
                            <h2 class="mb-0">{{ $actifsCount ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-1">En réparation</h5>
                            <h2 class="mb-0">{{ $enReparationCount ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-wrench fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Liste des techniciens --}}
    <div class="card shadow-sm">
        <div class="card-body">
            @if($techniciens->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nom & Prénom</th>
                                <th>Contact</th>
                                <th>Spécialité</th>
                                <th>Statut</th>
                                <th>Réparations</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($techniciens as $technicien)
                            <tr>
                                <td class="fw-bold">#{{ str_pad($technicien->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            {{ substr($technicien->prenom ?? '', 0, 1) }}{{ substr($technicien->nom ?? '', 0, 1) }}
                                        </div>
                                        <div>
                                            <strong>{{ $technicien->prenom ?? '' }} {{ $technicien->nom ?? '' }}</strong>
                                            @if($technicien->disponible ?? false)
                                            <span class="badge bg-success ms-2">Disponible</span>
                                            @else
                                            <span class="badge bg-secondary ms-2">Occupé</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($technicien->email)
                                    <div><i class="fas fa-envelope text-muted me-2"></i>{{ $technicien->email }}</div>
                                    @endif
                                    @if($technicien->telephone)
                                    <div><i class="fas fa-phone text-muted me-2"></i>{{ $technicien->telephone }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $technicien->specialite ?? 'Non spécifiée' }}</span>
                                </td>
                                <td>
                                    @if($technicien->actif)
                                    <span class="badge bg-success">Actif</span>
                                    @else
                                    <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $reparationsCount = $technicien->reparations_count ?? 0;
                                    @endphp
                                    <span class="badge bg-primary">{{ $reparationsCount }}</span>
                                    réparations
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="{{ route('techniciens.show', $technicien) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(auth()->check() && auth()->user()->isAdmin())
                                        <a href="{{ route('techniciens.edit', $technicien) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $technicien->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            
                            {{-- Modal de suppression --}}
                            @if(auth()->check() && auth()->user()->isAdmin())
                            <div class="modal fade" id="deleteModal{{ $technicien->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirmer la suppression</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Êtes-vous sûr de vouloir supprimer le technicien <strong>{{ $technicien->prenom }} {{ $technicien->nom }}</strong> ?</p>
                                            @php
                                                $reparationsCount = $technicien->reparations_count ?? 0;
                                            @endphp
                                            @if($reparationsCount > 0)
                                            <div class="alert alert-warning">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Attention : Ce technicien a {{ $reparationsCount }} réparation(s) associée(s).
                                            </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Affichage de {{ $techniciens->firstItem() }} à {{ $techniciens->lastItem() }} sur {{ $techniciens->total() }} techniciens
                    </div>
                    <div>
                        {{ $techniciens->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4>Aucun technicien trouvé</h4>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['search', 'specialite']))
                            Aucun technicien ne correspond à vos critères de recherche.
                        @else
                            Aucun technicien n'a été enregistré pour le moment.
                        @endif
                    </p>
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('techniciens.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Ajouter un technicien
                    </a>
                    @endif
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
        const specialiteSelect = document.getElementById('specialite');
        if (specialiteSelect) {
            specialiteSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
        
        // Initialiser les tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection

@section('styles')
<style>
    .avatar {
        font-weight: bold;
        font-size: 14px;
    }
    .table th {
        font-weight: 600;
        color: #495057;
    }
    .badge {
        font-size: 0.85em;
        font-weight: 500;
    }
    .card .card-title {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    .card h2 {
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    /* Styles pour la pagination Bootstrap 5 */
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #495057;
        border-color: #dee2e6;
        padding: 0.5rem 0.75rem;
    }
    .page-link:hover {
        color: #0d6efd;
        background-color: #e9ecef;
        border-color: #dee2e6;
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
    }
    
    /* Styles spécifiques pour les écrans mobiles */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.9rem;
        }
        .btn-group .btn-sm {
            padding: 0.25rem 0.5rem;
        }
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        .page-link {
            padding: 0.375rem 0.5rem;
            font-size: 0.875rem;
        }
    }
</style>
@endsection