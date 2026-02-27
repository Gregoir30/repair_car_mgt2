{{-- resources/views/pieces/dashboard.blade.php --}}
@extends('template.layout')

@section('title', 'Tableau de bord - Gestion des Pièces')

@section('content')
<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">
            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
        </h1>
        <div class="btn-group">
            <a href="{{ route('pieces.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-list"></i> Liste complète
            </a>
            <a href="{{ route('pieces.export') }}" class="btn btn-outline-secondary">
                <i class="fas fa-file-export"></i> Exporter
            </a>
        </div>
    </div>
    
    {{-- Cartes de statistiques --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1">Total Pièces</h6>
                            <h2 class="mb-0">{{ $stats['total_pieces'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-boxes fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1">Valeur Totale Stock</h6>
                            <h2 class="mb-0">{{ number_format($stats['total_value'], 2) }} FCFA</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-euro-sign fa-2x text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1">Stock Faible</h6>
                            <h2 class="mb-0">{{ $stats['low_stock'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1">Rupture Stock</h6>
                            <h2 class="mb-0">{{ $stats['out_of_stock'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x text-danger opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        {{-- Distribution par catégorie --}}
        <div class="col-xl-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Distribution par Catégorie
                    </h5>
                </div>
                <div class="card-body">
                    @if($categoriesStats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Catégorie</th>
                                        <th class="text-end">Nombre</th>
                                        <th class="text-end">Pourcentage</th>
                                        <th style="width: 30%">Graphique</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = $stats['total_pieces']; @endphp
                                    @foreach($categoriesStats as $category => $count)
                                    @php 
                                        $percentage = $total > 0 ? ($count / $total * 100) : 0;
                                        $colors = ['primary', 'success', 'info', 'warning', 'danger', 'secondary'];
                                        $color = $colors[$loop->index % count($colors)];
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $color }} me-2">{{ $loop->iteration }}</span>
                                            {{ \App\Models\Piece::categories()[$category] ?? $category }}
                                        </td>
                                        <td class="text-end">{{ $count }}</td>
                                        <td class="text-end">{{ number_format($percentage, 1) }}%</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-{{ $color }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $percentage }}%"
                                                     aria-valuenow="{{ $percentage }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune donnée de catégorie disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Pièces avec stock faible --}}
        <div class="col-xl-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>Pièces avec Stock Faible
                    </h5>
                </div>
                <div class="card-body">
                    @if($lowStockPieces->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Pièce</th>
                                        <th class="text-end">Stock Actuel</th>
                                        <th class="text-end">Stock Min</th>
                                        <th class="text-end">Manquant</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockPieces as $piece)
                                    @php $missing = $piece->stock_min - $piece->quantite; @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('pieces.show', $piece) }}" class="text-decoration-none">
                                                {{ $piece->nom }}
                                            </a>
                                            @if($piece->reference)
                                            <br><small class="text-muted">{{ $piece->reference }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-{{ $piece->stock_status_class }}">
                                                {{ $piece->quantite }}
                                            </span>
                                        </td>
                                        <td class="text-end">{{ $piece->stock_min }}</td>
                                        <td class="text-end">
                                            <span class="fw-bold {{ $missing > 0 ? 'text-danger' : 'text-success' }}">
                                                {{ $missing > 0 ? $missing : 'OK' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('pieces.adjust-stock', $piece) }}" 
                                               class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-plus"></i> Réapprovisionner
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <p class="text-success fw-bold">Excellent !</p>
                            <p class="text-muted">Aucune pièce n'est en stock faible pour le moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Dernières pièces ajoutées --}}
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Dernières Pièces Ajoutées
                    </h5>
                </div>
                <div class="card-body">
                    @if($stats['recent_additions']->count() > 0)
                        <div class="row">
                            @foreach($stats['recent_additions'] as $piece)
                            <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="mb-2">
                                            <span class="badge bg-{{ $piece->stock_status_class }} fs-6">
                                                {{ $piece->quantite }}
                                            </span>
                                        </div>
                                        <h6 class="card-title mb-1">{{ $piece->nom }}</h6>
                                        @if($piece->reference)
                                        <small class="text-muted d-block">{{ $piece->reference }}</small>
                                        @endif
                                        <small class="text-muted">
                                            {{ $piece->created_at->diffForHumans() }}
                                        </small>
                                        <div class="mt-2">
                                            <a href="{{ route('pieces.show', $piece) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune pièce n'a été ajoutée récemment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Actions rapides --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('pieces.create') }}" class="btn btn-primary w-100 h-100 py-3">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                                Nouvelle Pièce
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('pieces.index', ['stock_status' => 'low']) }}" 
                               class="btn btn-warning w-100 h-100 py-3">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                                Stock Faible
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('pieces.index', ['stock_status' => 'out']) }}" 
                               class="btn btn-danger w-100 h-100 py-3">
                                <i class="fas fa-times-circle fa-2x mb-2"></i><br>
                                Rupture Stock
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('pieces.export') }}" 
                               class="btn btn-info w-100 h-100 py-3">
                                <i class="fas fa-file-export fa-2x mb-2"></i><br>
                                Exporter CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection