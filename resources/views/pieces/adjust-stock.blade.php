{{-- resources/views/pieces/adjust-stock.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <i class="fas fa-exchange-alt me-2"></i>Ajustement du Stock : {{ $piece->nom }}
@endsection

@section('card-header')
    <a href="{{ route('pieces.show', $piece) }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
@endsection

@section('card-content')
    <form action="{{ route('pieces.adjust-stock.post', $piece) }}" method="POST">
        @csrf
        
        {{-- État actuel du stock --}}
        <div class="card bg-light mb-4">
            <div class="card-body">
                <h6><i class="fas fa-box me-2"></i>État actuel du stock</h6>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="display-5 fw-bold text-{{ $piece->stock_status_class }}">
                            {{ $piece->quantite }}
                        </div>
                        <small class="text-muted">Stock actuel</small>
                    </div>
                    <div class="col-4">
                        <div class="display-5 fw-bold">
                            {{ $piece->stock_min }}
                        </div>
                        <small class="text-muted">Stock minimum</small>
                    </div>
                    <div class="col-4">
                        <div class="display-5 fw-bold text-primary">
                            {{ $piece->valeur_stock_formate }}
                        </div>
                        <small class="text-muted">Valeur du stock</small>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Type d'opération --}}
        <div class="mb-4">
            <label class="form-label required">Type d'opération</label>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-check card h-100">
                        <input class="form-check-input" type="radio" name="operation" 
                               id="operation_add" value="add" checked>
                        <label class="form-check-label card-body text-center" for="operation_add">
                            <i class="fas fa-plus-circle fa-3x text-success mb-2"></i>
                            <h5>Ajout</h5>
                            <p class="small text-muted mb-0">Ajouter des unités au stock</p>
                        </label>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-check card h-100">
                        <input class="form-check-input" type="radio" name="operation" 
                               id="operation_remove" value="remove">
                        <label class="form-check-label card-body text-center" for="operation_remove">
                            <i class="fas fa-minus-circle fa-3x text-danger mb-2"></i>
                            <h5>Retrait</h5>
                            <p class="small text-muted mb-0">Retirer des unités du stock</p>
                        </label>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-check card h-100">
                        <input class="form-check-input" type="radio" name="operation" 
                               id="operation_set" value="set">
                        <label class="form-check-label card-body text-center" for="operation_set">
                            <i class="fas fa-equals fa-3x text-primary mb-2"></i>
                            <h5>Définition</h5>
                            <p class="small text-muted mb-0">Définir le stock à une valeur précise</p>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Quantité --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="quantity" class="form-label required">Quantité</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                           id="quantity" name="quantity" value="{{ old('quantity', 1) }}" 
                           min="1" required>
                    <span class="input-group-text">unités</span>
                </div>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                
                {{-- Aperçu du résultat --}}
                <div class="mt-3 p-3 bg-light rounded">
                    <h6>Aperçu du résultat</h6>
                    <div class="d-flex justify-content-between">
                        <span>Stock actuel:</span>
                        <span class="fw-bold">{{ $piece->quantite }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Nouveau stock:</span>
                        <span id="resultQuantity" class="fw-bold text-primary">{{ $piece->quantite + 1 }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Variation:</span>
                        <span id="variation" class="fw-bold text-success">+1</span>
                    </div>
                </div>
            </div>
            
            {{-- Raison et notes --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="reason" class="form-label">Raison de l'ajustement</label>
                    <select class="form-select @error('reason') is-invalid @enderror" 
                            id="reason" name="reason">
                        <option value="">Sélectionnez une raison</option>
                        <option value="achat">Nouvel achat</option>
                        <option value="retour_client">Retour client</option>
                        <option value="inventaire">Correction d'inventaire</option>
                        <option value="vente">Vente à un client</option>
                        <option value="utilisation_interne">Utilisation interne</option>
                        <option value="perte">Perte/Casse</option>
                        <option value="autre">Autre raison</option>
                    </select>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="note" class="form-label">Notes (optionnel)</label>
                    <textarea class="form-control @error('note') is-invalid @enderror" 
                              id="note" name="note" rows="3"
                              placeholder="Ex: Numéro de commande, nom du client, observations...">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        
        {{-- Résumé --}}
        <div class="alert alert-info mb-4">
            <h6><i class="fas fa-info-circle me-2"></i>Information</h6>
            <p class="mb-0">
                Cet ajustement sera enregistré dans l'historique de la pièce avec votre nom.
                Utilisez la fonction "Modifier" pour changer d'autres informations comme le prix ou la catégorie.
            </p>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('pieces.show', $piece) }}" class="btn btn-outline-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check"></i> Confirmer l'ajustement
            </button>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantity');
        const operationRadios = document.querySelectorAll('input[name="operation"]');
        const resultQuantity = document.getElementById('resultQuantity');
        const variation = document.getElementById('variation');
        
        const currentStock = {{ $piece->quantite }};
        
        function updatePreview() {
            const quantity = parseInt(quantityInput.value) || 1;
            const operation = document.querySelector('input[name="operation"]:checked').value;
            
            let newStock, variationValue;
            
            switch(operation) {
                case 'add':
                    newStock = currentStock + quantity;
                    variationValue = '+' + quantity;
                    variation.className = 'fw-bold text-success';
                    break;
                case 'remove':
                    newStock = currentStock - quantity;
                    variationValue = '-' + quantity;
                    variation.className = 'fw-bold text-danger';
                    break;
                case 'set':
                    newStock = quantity;
                    variationValue = (quantity - currentStock) > 0 ? 
                        '+' + (quantity - currentStock) : (quantity - currentStock);
                    variation.className = variationValue >= 0 ? 
                        'fw-bold text-success' : 'fw-bold text-danger';
                    break;
            }
            
            resultQuantity.textContent = newStock;
            variation.textContent = variationValue;
            
            // Avertissement si stock devient faible
            const stockMin = {{ $piece->stock_min }};
            if (newStock < stockMin && newStock > 0) {
                resultQuantity.className = 'fw-bold text-warning';
            } else if (newStock === 0) {
                resultQuantity.className = 'fw-bold text-danger';
            } else {
                resultQuantity.className = 'fw-bold text-primary';
            }
        }
        
        quantityInput.addEventListener('input', updatePreview);
        operationRadios.forEach(radio => {
            radio.addEventListener('change', updatePreview);
        });
        
        // Initialiser l'aperçu
        updatePreview();
        
        // Validation pour le retrait
        document.querySelector('form').addEventListener('submit', function(e) {
            const operation = document.querySelector('input[name="operation"]:checked').value;
            const quantity = parseInt(quantityInput.value) || 0;
            
            if (operation === 'remove' && quantity > currentStock) {
                e.preventDefault();
                alert('Erreur : Vous ne pouvez pas retirer plus d\'unités que le stock disponible (' + currentStock + ').');
                quantityInput.focus();
                return;
            }
            
            if (quantity <= 0) {
                e.preventDefault();
                alert('La quantité doit être supérieure à 0.');
                quantityInput.focus();
                return;
            }
        });
    });
</script>
@endsection