{{-- resources/views/competences/show.blade.php --}}
@extends('template.card-layout')

@section('title', 'Détails de la Compétence')

@section('styles')
<style>
    .competence-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .competence-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
    }
    
    .competence-title {
        flex: 1;
    }
    
    .competence-title h1 {
        font-size: 1.8rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    
    .competence-code {
        font-size: 1rem;
        color: #718096;
        font-weight: 500;
    }
    
    .detail-section {
        margin-bottom: 2rem;
    }
    
    .detail-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .detail-section-title i {
        color: #667eea;
    }
    
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    
    .detail-item {
        background: #f8f9fa;
        padding: 1.25rem;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }
    
    .detail-label {
        font-size: 0.85rem;
        color: #718096;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .detail-label i {
        font-size: 0.9rem;
        color: #667eea;
    }
    
    .detail-value {
        font-size: 1.1rem;
        color: #2d3748;
        font-weight: 500;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .description-box {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        line-height: 1.6;
        color: #4a5568;
        border-left: 4px solid #48bb78;
    }
    
    .techniciens-list {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .technicien-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .technicien-badge:hover {
        background: #3730a3;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #a0aec0;
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .empty-state h4 {
        color: #718096;
        margin-bottom: 0.5rem;
    }
    
    @media (max-width: 768px) {
        .competence-header {
            flex-direction: column;
            text-align: center;
        }
        
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .techniciens-list {
            justify-content: center;
        }
    }
</style>
@endsection

@section('card-title')
<div class="competence-header">
    <div class="competence-icon">
        <i class="fas fa-graduation-cap"></i>
    </div>
    <div class="competence-title">
        <h1>{{ $competence->nom }}</h1>
        <div class="competence-code">{{ $competence->code }}</div>
    </div>
</div>
@endsection

@section('admin-actions')
<div class="btn-group">
    <a href="{{ route('competences.edit', $competence) }}" class="btn btn-outline-primary">
        <i class="fas fa-edit me-1"></i> Modifier
    </a>
    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
        <i class="fas fa-trash me-1"></i> Supprimer
    </button>
</div>
@endsection

@section('content')
<div class="detail-section">
    <h3 class="detail-section-title">
        <i class="fas fa-info-circle"></i>
        Informations générales
    </h3>
    
    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-tag"></i>
                Catégorie
            </div>
            <div class="detail-value">
                {{ $competence->categorie ?? 'Non spécifiée' }}
            </div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-sort-numeric-down"></i>
                Ordre d'affichage
            </div>
            <div class="detail-value">
                {{ $competence->ordre }}
            </div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-power-off"></i>
                Statut
            </div>
            <div class="status-badge status-{{ $competence->active ? 'active' : 'inactive' }}">
                <i class="fas fa-{{ $competence->active ? 'check-circle' : 'ban' }}"></i>
                {{ $competence->active ? 'Active' : 'Inactive' }}
            </div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">
                <i class="fas fa-calendar-alt"></i>
                Dernière modification
            </div>
            <div class="detail-value">
                {{ $competence->updated_at ? $competence->updated_at->format('d/m/Y H:i') : 'Non modifiée' }}
            </div>
        </div>
    </div>
</div>

@if($competence->description)
<div class="detail-section">
    <h3 class="detail-section-title">
        <i class="fas fa-align-left"></i>
        Description
    </h3>
    <div class="description-box">
        {{ $competence->description }}
    </div>
</div>
@endif

@if($competence->techniciens && $competence->techniciens->count() > 0)
<div class="detail-section">
    <h3 class="detail-section-title">
        <i class="fas fa-users"></i>
        Techniciens possédant cette compétence
        <span class="badge bg-primary ms-2">{{ $competence->techniciens->count() }}</span>
    </h3>
    
    <div class="techniciens-list">
        @foreach($competence->techniciens as $technicien)
            <a href="{{ route('techniciens.show', $technicien) }}" class="technicien-badge">
                <i class="fas fa-user-cog"></i>
                {{ $technicien->prenom }} {{ $technicien->nom }}
            </a>
        @endforeach
    </div>
</div>
@else
<div class="detail-section">
    <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <h4>Aucun technicien</h4>
        <p class="mb-0">Aucun technicien ne possède cette compétence pour le moment.</p>
    </div>
</div>
@endif

@endsection

@section('modals')
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer la compétence <strong>"{{ $competence->nom }}"</strong> ?</p>
                
                @if($competence->techniciens && $competence->techniciens->count() > 0)
                <div class="alert alert-danger">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Attention :</strong> Cette compétence est associée à 
                            <strong>{{ $competence->techniciens->count() }}</strong> technicien(s).
                            <br>
                            <small class="d-block mt-1">La suppression est déconseillée. Considérez plutôt la désactivation.</small>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Annuler
                </button>
                <form action="{{ route('competences.destroy', $competence) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation supplémentaire pour la suppression avec techniciens associés
    const deleteForm = document.querySelector('#deleteModal form');
    if (deleteForm && {{ $competence->techniciens && $competence->techniciens->count() > 0 ? 'true' : 'false' }}) {
        deleteForm.addEventListener('submit', function(e) {
            if (!confirm('⚠️ Cette compétence est utilisée par des techniciens. Confirmez-vous vraiment la suppression ?')) {
                e.preventDefault();
            }
        });
    }
    
    // Animation des badges techniciens
    const technicienBadges = document.querySelectorAll('.technicien-badge');
    technicienBadges.forEach(badge => {
        badge.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        badge.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endsection