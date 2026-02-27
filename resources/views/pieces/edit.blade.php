{{-- resources/views/pieces/edit.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <i class="fas fa-edit me-2"></i>Modifier la Pièce : {{ $piece->nom }}
@endsection

@section('card-header')
    <a href="{{ route('pieces.show', $piece) }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
@endsection

@section('card-content')
    <form action="{{ route('pieces.update', $piece) }}" method="POST" id="editPieceForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            {{-- Nom et Référence --}}
            <div class="col-md-6 mb-3">
                <label for="nom" class="form-label required">Nom de la pièce</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                       id="nom" name="nom" value="{{ old('nom', $piece->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="reference" class="form-label">Référence / Code</label>
                <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                       id="reference" name="reference" value="{{ old('reference', $piece->reference) }}">
                @error('reference')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Catégorie et Fournisseur --}}
            <div class="col-md-6 mb-3">
                <label for="categorie" class="form-label required">Catégorie</label>
                <select class="form-select @error('categorie') is-invalid @enderror" 
                        id="categorie" name="categorie" required>
                    <option value="">Sélectionnez une catégorie</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('categorie', $piece->categorie) == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('categorie')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="fournisseur" class="form-label">Fournisseur</label>
                <input type="text" class="form-control @error('fournisseur') is-invalid @enderror" 
                       id="fournisseur" name="fournisseur" value="{{ old('fournisseur', $piece->fournisseur) }}">
                @error('fournisseur')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Quantité et Prix --}}
            <div class="col-md-6 mb-3">
                <label for="quantite" class="form-label required">Quantité en stock</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                           id="quantite" name="quantite" value="{{ old('quantite', $piece->quantite) }}" 
                           min="0" required>
                    <span class="input-group-text">unités</span>
                </div>
                @error('quantite')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="prix" class="form-label required">Prix unitaire (HT)</label>
                <div class="input-group">
                    <input type="number" step="0.01" class="form-control @error('prix') is-invalid @enderror" 
                           id="prix" name="prix" value="{{ old('prix', $piece->prix) }}" 
                           min="0" required>
                    <span class="input-group-text">FCFA</span>
                </div>
                @error('prix')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Stock minimum et Localisation --}}
            <div class="col-md-6 mb-3">
                <label for="stock_min" class="form-label">Stock minimum d'alerte</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('stock_min') is-invalid @enderror" 
                           id="stock_min" name="stock_min" value="{{ old('stock_min', $piece->stock_min) }}" 
                           min="1">
                    <span class="input-group-text">unités</span>
                </div>
                @error('stock_min')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">
                    Alerte lorsque le stock est inférieur à cette valeur
                </small>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="localisation" class="form-label">Localisation</label>
                <input type="text" class="form-control @error('localisation') is-invalid @enderror" 
                       id="localisation" name="localisation" value="{{ old('localisation', $piece->localisation) }}">
                @error('localisation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Description --}}
            <div class="col-12 mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="4">{{ old('description', $piece->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        {{-- Statistiques de mise à jour --}}
        <div class="card bg-light mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-chart-bar me-2"></i>Impact des modifications</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td>Ancienne quantité:</td>
                                    <td class="text-end">{{ $piece->quantite }} unités</td>
                                </tr>
                                <tr>
                                    <td>Nouvelle quantité:</td>
                                    <td class="text-end"><span id="newQuantity">{{ $piece->quantite }}</span> unités</td>
                                </tr>
                                <tr>
                                    <td>Variation:</td>
                                    <td class="text-end"><span id="quantityChange" class="fw-bold">0</span> unités</td>
                                </tr>
                                <tr class="border-top">
                                    <td>Nouvelle valeur stock:</td>
                                    <td class="text-end"><strong><span id="newValue">0.00</span> FCFA</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Attention</h6>
                            <p class="mb-0 small">
                                Les modifications seront enregistrées dans l'historique.
                                Utilisez plutôt "Ajuster le stock" pour les entrées/sorties régulières.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <div>
                <a href="{{ route('pieces.show', $piece) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <a href="{{ route('pieces.adjust-stock', $piece) }}" class="btn btn-outline-success">
                    <i class="fas fa-exchange-alt"></i> Ajuster Stock
                </a>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Sauvegarder
                </button>
                <button type="button" class="btn btn-outline-danger" 
                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </div>
        </div>
    </form>
    
    {{-- Modal de suppression --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer la pièce <strong>"{{ $piece->nom }}"</strong> ?</p>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Cette action est irréversible !</strong><br>
                        Toutes les données associées à cette pièce seront perdues.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('pieces.destroy', $piece) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantiteInput = document.getElementById('quantite');
        const prixInput = document.getElementById('prix');
        const newQuantitySpan = document.getElementById('newQuantity');
        const quantityChangeSpan = document.getElementById('quantityChange');
        const newValueSpan = document.getElementById('newValue');
        
        const originalQuantity = {{ $piece->quantite }};
        const originalPrice = {{ $piece->prix }};
        
        function updateStats() {
            const newQuantity = parseFloat(quantiteInput.value) || 0;
            const newPrice = parseFloat(prixInput.value) || 0;
            const quantityChange = newQuantity - originalQuantity;
            const newValue = newQuantity * newPrice;
            
            newQuantitySpan.textContent = newQuantity.toLocaleString('fr-FR');
            quantityChangeSpan.textContent = quantityChange > 0 ? 
                `+${quantityChange}` : quantityChange;
            
            // Colorer la variation
            if (quantityChange > 0) {
                quantityChangeSpan.className = 'fw-bold text-success';
            } else if (quantityChange < 0) {
                quantityChangeSpan.className = 'fw-bold text-danger';
            } else {
                quantityChangeSpan.className = 'fw-bold text-muted';
            }
            
            newValueSpan.textContent = newValue.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        quantiteInput.addEventListener('input', updateStats);
        prixInput.addEventListener('input', updateStats);
        
        // Initialiser les statistiques
        updateStats();
        
        // Validation
        document.getElementById('editPieceForm').addEventListener('submit', function(e) {
            const newQuantity = parseFloat(quantiteInput.value);
            
            if (newQuantity < 0) {
                e.preventDefault();
                alert('La quantité ne peut pas être négative.');
                quantiteInput.focus();
                return;
            }
            
            if (newQuantity === 0 && !confirm('La quantité est à 0. Voulez-vous continuer ?')) {
                e.preventDefault();
                return;
            }
        });
    });
</script>
@endsection