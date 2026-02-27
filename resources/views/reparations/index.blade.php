@extends('template.layout')

@section('title', 'Gestion des Réparations')

@section('styles')
<style>
    .badge-en_attente { background-color: #6c757d; color: white; }
    .badge-en_cours { background-color: #ffc107; color: #000; }
    .badge-termine { background-color: #198754; color: white; }
    .badge-annule { background-color: #dc3545; color: white; }
    
    .table-actions {
        min-width: 150px;
    }
    
    .status-icon {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    
    .icon-en_attente { background-color: #6c757d; }
    .icon-en_cours { background-color: #ffc107; }
    .icon-termine { background-color: #198754; }
    .icon-annule { background-color: #dc3545; }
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
                            <h1 class="h3 mb-0">Gestion des Réparations</h1>
                            <p class="text-muted mb-0">Suivi et gestion des interventions sur véhicules</p>
                        </div>
                        
                        <a href="{{ route('reparations.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Nouvelle Réparation
                        </a>
                    </div>
                    
                    {{-- Statistiques --}}
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 border-primary border-start border-4">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title text-muted mb-1">Total Réparations</h5>
                                            <h2 class="mb-0">{{ $reparations->total() }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-tools fa-2x text-primary opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Terminées</h5>
                                            <h2 class="mb-0">{{ $stats['termine'] ?? 0 }}</h2>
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
                                            <h5 class="card-title text-muted mb-1">En cours</h5>
                                            <h2 class="mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-spinner fa-2x text-warning opacity-50"></i>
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
                                            <h5 class="card-title text-muted mb-1">Coût total</h5>
                                            <h2 class="mb-0">{{ number_format($stats['cout_total'] ?? 0, 0, ',', ' ') }} FCFA</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-coins fa-2x text-info opacity-50"></i>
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
                    <form method="GET" action="{{ route('reparations.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="ID, description..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select class="form-select" id="statut" name="statut">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="termine" {{ request('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                                <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="technicien_id" class="form-label">Technicien</label>
                            <select class="form-select" id="technicien_id" name="technicien_id">
                                <option value="">Tous les techniciens</option>
                                @foreach($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}" {{ request('technicien_id') == $technicien->id ? 'selected' : '' }}>
                                        {{ $technicien->prenom }} {{ $technicien->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="vehicule_id" class="form-label">Véhicule</label>
                            <select class="form-select" id="vehicule_id" name="vehicule_id">
                                <option value="">Tous les véhicules</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}" {{ request('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                        {{ $vehicule->immatriculation }} ({{ $vehicule->marque }} {{ $vehicule->modele }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="date_debut" class="form-label">Date début</label>
                            <input type="date" class="form-control" id="date_debut" name="date_debut" 
                                   value="{{ request('date_debut') }}">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="date_fin" class="form-label">Date fin</label>
                            <input type="date" class="form-control" id="date_fin" name="date_fin" 
                                   value="{{ request('date_fin') }}">
                        </div>
                        
                        <div class="col-12">
                            <div class="btn-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Appliquer les filtres
                                </button>
                                <a href="{{ route('reparations.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des réparations --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Véhicule</th>
                                    <th>Client</th>
                                    <th>Technicien</th>
                                    <th>Pièce/Description</th>
                                    <th>Date</th>
                                    <th>Coût total</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reparations as $reparation)
                                    <tr>
                                        <td class="fw-bold">#{{ str_pad($reparation->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        
                                        <td>
                                            @if($reparation->vehicule)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-car text-muted me-2"></i>
                                                    <div>
                                                        <div class="fw-bold">{{ $reparation->vehicule->immatriculation }}</div>
                                                        <small class="text-muted">
                                                            {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                                        </small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if($reparation->vehicule && $reparation->vehicule->client)
                                                <div>
                                                    <div>{{ $reparation->vehicule->client->nom }} {{ $reparation->vehicule->client->prenom }}</div>
                                                    @if($reparation->vehicule->client->telephone)
                                                        <small class="text-muted">
                                                            <i class="fas fa-phone me-1"></i>{{ $reparation->vehicule->client->telephone }}
                                                        </small>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if($reparation->technicien)
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 32px; height: 32px; font-size: 12px;">
                                                        {{ substr($reparation->technicien->prenom ?? '', 0, 1) }}{{ substr($reparation->technicien->nom ?? '', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div>{{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}</div>
                                                        @if($reparation->technicien->specialite)
                                                            <small class="text-muted">{{ $reparation->technicien->specialite }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted badge bg-light text-dark">Non assigné</span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            <div>
                                                @if($reparation->piece)
                                                    <div class="fw-bold">{{ $reparation->piece->nom }}</div>
                                                @endif
                                                @if($reparation->description)
                                                    <small class="text-muted">{{ Str::limit($reparation->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div>
                                                <div>{{ \Carbon\Carbon::parse($reparation->date)->format('d/m/Y') }}</div>
                                                @if($reparation->date_fin_prevue)
                                                    <small class="text-muted">
                                                        Fin: {{ \Carbon\Carbon::parse($reparation->date_fin_prevue)->format('d/m/Y') }}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <strong class="{{ $reparation->cout_total > 100000 ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($reparation->cout_total, 0, ',', ' ') }} FCFA
                                            </strong>
                                            @if($reparation->cout_piece || $reparation->cout_main_oeuvre)
                                                <div class="small text-muted">
                                                    @if($reparation->cout_piece)
                                                        <div>Pièces: {{ number_format($reparation->cout_piece, 0, ',', ' ') }} FCFA</div>
                                                    @endif
                                                    @if($reparation->cout_main_oeuvre)
                                                        <div>MO: {{ number_format($reparation->cout_main_oeuvre, 0, ',', ' ') }} FCFA</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @php
                                                $badges = [
                                                    'en_attente' => ['class' => 'secondary', 'icon' => 'clock'],
                                                    'en_cours'   => ['class' => 'warning', 'icon' => 'spinner'],
                                                    'termine'    => ['class' => 'success', 'icon' => 'check-circle'],
                                                    'annule'     => ['class' => 'danger', 'icon' => 'times-circle'],
                                                ];
                                                $statutInfo = $badges[$reparation->statut] ?? ['class' => 'dark', 'icon' => 'question-circle'];
                                            @endphp
                                            
                                            <span class="badge bg-{{ $statutInfo['class'] }} d-flex align-items-center" style="width: fit-content;">
                                                <i class="fas fa-{{ $statutInfo['icon'] }} me-1"></i>
                                                {{ ucfirst(str_replace('_', ' ', $reparation->statut)) }}
                                            </span>
                                            
                                            @if($reparation->urgence)
                                                <div class="mt-1">
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Urgent
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center table-actions">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('reparations.show', $reparation) }}"
                                                   class="btn btn-outline-info" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <a href="{{ route('reparations.edit', $reparation) }}"
                                                   class="btn btn-outline-warning"
                                                   data-bs-toggle="tooltip" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal{{ $reparation->id }}"
                                                        data-bs-toggle="tooltip" 
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    {{-- Modal de suppression --}}
                                    <div class="modal fade" id="deleteModal{{ $reparation->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirmer la suppression</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir supprimer la réparation <strong>#{{ str_pad($reparation->id, 4, '0', STR_PAD_LEFT) }}</strong> ?</p>
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        Cette action est irréversible.
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <form action="{{ route('reparations.destroy', $reparation) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fas fa-tools fa-4x text-muted mb-3"></i>
                                            <h4>Aucune réparation trouvée</h4>
                                            <p class="text-muted mb-4">
                                                @if(request()->hasAny(['search', 'statut', 'technicien_id', 'vehicule_id']))
                                                    Aucune réparation ne correspond à vos critères de recherche.
                                                @else
                                                    Aucune réparation n'a été enregistrée pour le moment.
                                                @endif
                                            </p>
                                            <a href="{{ route('reparations.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus-circle me-2"></i> Créer une réparation
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Pagination --}}
                    @if($reparations->hasPages())
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-3 border-top">
                        <div class="text-muted mb-2 mb-md-0">
                            Affichage de {{ $reparations->firstItem() }} à {{ $reparations->lastItem() }} 
                            sur {{ $reparations->total() }} réparations
                        </div>
                        <div>
                            {{ $reparations->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit des filtres
        const statutSelect = document.getElementById('statut');
        const technicienSelect = document.getElementById('technicien_id');
        const vehiculeSelect = document.getElementById('vehicule_id');
        
        [statutSelect, technicienSelect, vehiculeSelect].forEach(select => {
            if (select) {
                select.addEventListener('change', function() {
                    this.form.submit();
                });
            }
        });
        
        // Date range validation
        const dateDebut = document.getElementById('date_debut');
        const dateFin = document.getElementById('date_fin');
        
        if (dateDebut && dateFin) {
            dateDebut.addEventListener('change', function() {
                if (dateFin.value && this.value > dateFin.value) {
                    dateFin.value = this.value;
                }
            });
            
            dateFin.addEventListener('change', function() {
                if (dateDebut.value && this.value < dateDebut.value) {
                    dateDebut.value = this.value;
                }
            });
        }
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection