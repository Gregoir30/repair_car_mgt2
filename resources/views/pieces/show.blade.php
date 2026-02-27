
{{-- resources/views/pieces/show.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <span class="badge bg-{{ $piece->stock_status_class }} me-2">{{ $piece->quantite }}</span>
    {{ $piece->nom }}
@endsection

@section('admin-actions')
    <div class="btn-group">
        <a href="{{ route('pieces.edit', $piece) }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('pieces.adjust-stock', $piece) }}" class="btn btn-sm btn-outline-success">
            <i class="fas fa-exchange-alt"></i> Ajuster Stock
        </a>
        <button type="button" class="btn btn-sm btn-outline-danger" 
                data-bs-toggle="modal" data-bs-target="#deleteModal">
            <i class="fas fa-trash"></i> Supprimer
        </button>
    </div>
@endsection

@section('card-content')
    <div class="row">
        {{-- Informations générales --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations Générales</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%" class="text-muted">Nom:</th>
                            <td class="fw-bold">{{ $piece->nom }}</td>
                        </tr>
                        @if($piece->reference)
                        <tr>
                            <th class="text-muted">Référence:</th>
                            <td><code>{{ $piece->reference }}</code></td>
                        </tr>
                        @endif
                        <tr>
                            <th class="text-muted">Catégorie:</th>
                            <td>
                                <span class="badge bg-secondary">{{ $piece->categorie_nom }}</span>
                            </td>
                        </tr>
                        @if($piece->fournisseur)
                        <tr>
                            <th class="text-muted">Fournisseur:</th>
                            <td>{{ $piece->fournisseur }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="text-muted">Localisation:</th>
                            <td>
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                {{ $piece->localisation ?: 'Non spécifiée' }}
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Date d'ajout:</th>
                            <td>
                                <i class="far fa-calendar text-muted"></i>
                                {{ $piece->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @if($piece->updated_at != $piece->created_at)
                        <tr>
                            <th class="text-muted">Dernière modification:</th>
                            <td>
                                <i class="far fa-calendar-check text-muted"></i>
                                {{ $piece->updated_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- Stock et Prix --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Stock et Prix</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-6 border-end">
                            <div class="display-4 fw-bold text-{{ $piece->stock_status_class }}">
                                {{ $piece->quantite }}
                            </div>
                            <small class="text-muted">Quantité en stock</small>
                        </div>
                        <div class="col-6">
                            <div class="display-4 fw-bold text-primary">
                                {{ $piece->prix_formate }}
                            </div>
                            <small class="text-muted">Prix unitaire</small>
                        </div>
                    </div>
                    
                    <div class="progress mb-3" style="height: 20px;">
                        @php
                            $max = max($piece->quantite * 2, $piece->stock_min * 3);
                            $percent = min(100, ($piece->quantite / $max) * 100);
                        @endphp
                        <div class="progress-bar bg-{{ $piece->stock_status_class }}" 
                             role="progressbar" 
                             style="width: {{ $percent }}%"
                             aria-valuenow="{{ $piece->quantite }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $max }}">
                            {{ $piece->quantite }} unités
                        </div>
                    </div>
                    
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th class="text-muted">Stock minimum:</th>
                            <td>{{ $piece->stock_min }} unités</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Valeur du stock:</th>
                            <td class="fw-bold text-primary fs-5">{{ $piece->valeur_stock_formate }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Statut:</th>
                            <td>
                                <span class="badge bg-{{ $piece->stock_status_class }}">
                                    <i class="fas fa-{{ $piece->quantite == 0 ? 'times-circle' : ($piece->quantite <= $piece->stock_min ? 'exclamation-triangle' : 'check-circle') }}"></i>
                                    {{ $piece->stock_status_text }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($piece->description)
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Description</h5>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded">
                        {{ nl2br(e($piece->description)) }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Historique --}}
        @if(isset($activities) && $activities->count() > 0)
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Historique Récent</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($activities as $activity)
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-{{ $activity->description == 'Pièce créée' ? 'success' : 'info' }}"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">{{ $activity->description }}</h6>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                                <small class="text-muted">
                                    Par {{ $activity->causer->name ?? 'Système' }}
                                    @if($activity->properties && isset($activity->properties['quantity_change']))
                                        @if($activity->properties['quantity_change'] > 0)
                                            <span class="text-success">
                                                (+{{ $activity->properties['quantity_change'] }} unités)
                                            </span>
                                        @elseif($activity->properties['quantity_change'] < 0)
                                            <span class="text-danger">
                                                ({{ $activity->properties['quantity_change'] }} unités)
                                            </span>
                                        @endif
                                    @endif
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection

@section('card-footer')
    <div class="d-flex justify-content-between">
        <a href="{{ route('pieces.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
        
        <div class="btn-group">
            <a href="javascript:window.print()" class="btn btn-outline-info">
                <i class="fas fa-print"></i> Imprimer
            </a>
            <button type="button" class="btn btn-outline-success" 
                    onclick="copyToClipboard('{{ route('pieces.show', $piece) }}')">
                <i class="fas fa-link"></i> Copier le lien
            </button>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
    }
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    .timeline-content {
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .timeline-item:last-child .timeline-content {
        border-bottom: none;
    }
</style>
@endsection

@section('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Lien copié dans le presse-papier !');
        }, function(err) {
            console.error('Erreur lors de la copie: ', err);
        });
    }
</script>
@endsection