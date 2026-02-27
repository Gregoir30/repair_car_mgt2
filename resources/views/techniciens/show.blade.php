{{-- resources/views/techniciens/show.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <i class="fas fa-user-cog me-2"></i>Fiche Technicien : {{ $technicien->prenom }} {{ $technicien->nom }}
@endsection

@section('admin-actions')
    <div class="btn-group">
        <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <button type="button" class="btn btn-sm btn-outline-danger" 
                data-bs-toggle="modal" data-bs-target="#deleteModal">
            <i class="fas fa-trash"></i> Supprimer
        </button>
    </div>
@endsection

@section('card-content')
    <div class="row">
        {{-- Informations personnelles --}}
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations Personnelles</h5>
                </div>
                <div class="card-body text-center">
                    <div class="avatar mb-3 bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px; font-size: 40px;">
                        {{ substr($technicien->prenom, 0, 1) }}{{ substr($technicien->nom, 0, 1) }}
                    </div>
                    
                    <h4>{{ $technicien->prenom }} {{ $technicien->nom }}</h4>
                    
                    <div class="mt-4">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted text-start">ID:</td>
                                <td class="text-end fw-bold">#{{ str_pad($technicien->id, 4, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            @if($technicien->email)
                            <tr>
                                <td class="text-muted text-start"><i class="fas fa-envelope"></i></td>
                                <td class="text-end">{{ $technicien->email }}</td>
                            </tr>
                            @endif
                            @if($technicien->telephone)
                            <tr>
                                <td class="text-muted text-start"><i class="fas fa-phone"></i></td>
                                <td class="text-end">{{ $technicien->telephone }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="text-muted text-start">Statut:</td>
                                <td class="text-end">
                                    @if($technicien->actif)
                                    <span class="badge bg-success">Actif</span>
                                    @else
                                    <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-start">Disponibilité:</td>
                                <td class="text-end">
                                    @if($technicien->disponible)
                                    <span class="badge bg-success">Disponible</span>
                                    @else
                                    <span class="badge bg-warning">Occupé</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-start">Date d'ajout:</td>
                                <td class="text-end">{{ $technicien->created_at->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Spécialité et compétences --}}
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Spécialité & Compétences</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Spécialité principale</h6>
                        <div class="alert alert-info">
                            <h5 class="mb-0"><i class="fas fa-star me-2"></i>{{ $technicien->specialite }}</h5>
                        </div>
                    </div>
                    
                    @if($technicien->competences && is_array($technicien->competences))
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Compétences</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($technicien->competences as $competence)
                            <span class="badge bg-secondary">{{ $competence }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    @if($technicien->experience)
                    <div>
                        <h6 class="text-muted mb-2">Expérience</h6>
                        <div class="p-3 bg-light rounded">
                            {{ $technicien->experience }} années d'expérience
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Statistiques --}}
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-4 fw-bold text-primary">
                            {{ $technicien->reparations_count ?? 0 }}
                        </div>
                        <small class="text-muted">Réparations effectuées</small>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">En cours:</td>
                                <td class="text-end">
                                    <span class="badge bg-warning">{{ $reparationsEnCours ?? 0 }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Terminées:</td>
                                <td class="text-end">
                                    <span class="badge bg-success">{{ $reparationsTerminees ?? 0 }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Annulées:</td>
                                <td class="text-end">
                                    <span class="badge bg-danger">{{ $reparationsAnnulees ?? 0 }}</span>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td class="text-muted">Taux de réussite:</td>
                                <td class="text-end fw-bold">
                                    @php
                                        $total = $technicien->reparations_count ?? 1;
                                        $terminees = $reparationsTerminees ?? 0;
                                        $taux = $total > 0 ? ($terminees / $total * 100) : 0;
                                    @endphp
                                    {{ number_format($taux, 1) }}%
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    @if($technicien->note)
                    <div class="mt-4">
                        <h6 class="text-muted mb-2">Note/Évaluation</h6>
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <div class="text-warning me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $technicien->note)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="fw-bold">{{ $technicien->note }}/5</span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Réparations récentes --}}
        @if($reparationsRecentes && $reparationsRecentes->count() > 0)
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Réparations Récentes</h5>
                    <a href="{{ route('reparations.index', ['technicien_id' => $technicien->id]) }}" 
                       class="btn btn-sm btn-outline-primary">
                        Voir toutes les réparations
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Véhicule</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Date début</th>
                                    <th>Date fin</th>
                                    <th class="text-end">Coût</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparationsRecentes as $reparation)
                                <tr>
                                    <td>
                                        <a href="{{ route('reparations.show', $reparation) }}" class="text-decoration-none">
                                            #{{ str_pad($reparation->id, 5, '0', STR_PAD_LEFT) }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($reparation->vehicule)
                                            {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                            <br><small class="text-muted">{{ $reparation->vehicule->immatriculation }}</small>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($reparation->description, 50) }}</td>
                                    <td>
                                        @switch($reparation->statut)
                                            @case('en_cours')
                                                <span class="badge bg-warning">En cours</span>
                                                @break
                                            @case('termine')
                                                <span class="badge bg-success">Terminé</span>
                                                @break
                                            @case('annule')
                                                <span class="badge bg-danger">Annulé</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $reparation->statut }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($reparation->date_debut)
                                            {{ $reparation->date_debut->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($reparation->date_fin)
                                            {{ $reparation->date_fin->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($reparation->cout_total ?? 0, 2) }} FCFA
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        {{-- Notes et commentaires --}}
        @if($technicien->commentaires)
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes & Commentaires</h5>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded">
                        {{ nl2br(e($technicien->commentaires)) }}
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection

@section('card-footer')
    <div class="d-flex justify-content-between">
        <a href="{{ route('techniciens.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
        
        <div class="btn-group">
            <a href="javascript:window.print()" class="btn btn-outline-info">
                <i class="fas fa-print"></i> Imprimer
            </a>
            <a href="{{ route('reparations.create', ['technicien_id' => $technicien->id]) }}" 
               class="btn btn-success">
                <i class="fas fa-wrench"></i> Nouvelle réparation
            </a>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .avatar {
        font-weight: bold;
    }
</style>
@endsection

{{-- Modal de suppression --}}
@admin
@section('modals')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le technicien <strong>{{ $technicien->prenom }} {{ $technicien->nom }}</strong> ?</p>
                @if($technicien->reparations_count > 0)
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Attention :</strong> Ce technicien a {{ $technicien->reparations_count }} réparation(s) associée(s). 
                    La suppression est déconseillée.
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
@endsection
@endadmin