{{-- add piece --}}
@extends('template.form')
@section('title')
    Ajouter une Pièce
@endsection

@section('action')
    {{ route('pieces.store') }}
@endsection




{{-- resources/views/pieces/create.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <i class="fas fa-plus-circle me-2"></i>Ajouter une Nouvelle Pièce
@endsection

@section('card-header')
    <a href="{{ route('pieces.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
@endsection

@section('card-content')
    <form action="{{ route('pieces.store') }}" method="POST" id="pieceForm">
        @csrf
        
        <div class="row">
            {{-- Nom et Référence --}}
            <div class="col-md-6 mb-3">
                <label for="nom" class="form-label required">Nom de la pièce</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                       id="nom" name="nom" value="{{ old('nom') }}" required
                       placeholder="Ex: Piston, Disque de frein, Bougie...">
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Nom descriptif de la pièce</small>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="reference" class="form-label">Référence / Code</label>
                <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                       id="reference" name="reference" value="{{ old('reference') }}"
                       placeholder="Ex: REF-1234, 56789-ABC...">
                @error('reference')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Code unique de référence (optionnel)</small>
            </div>
            
            {{-- Catégorie et Fournisseur --}}
            <div class="col-md-6 mb-3">
                <label for="categorie" class="form-label required">Catégorie</label>
                <select class="form-select @error('categorie') is-invalid @enderror" 
                        id="categorie" name="categorie" required>
                    <option value="">Sélectionnez une catégorie</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('categorie') == $key ? 'selected' : '' }}>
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
                       id="fournisseur" name="fournisseur" value="{{ old('fournisseur') }}"
                       placeholder="Ex: Bosch, Valeo, Gates...">
                @error('fournisseur')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Quantité et Prix --}}
            <div class="col-md-6 mb-3">
                <label for="quantite" class="form-label required">Quantité initiale</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                           id="quantite" name="quantite" value="{{ old('quantite', 0) }}" 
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
                           id="prix" name="prix" value="{{ old('prix', 0) }}" 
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
                           id="stock_min" name="stock_min" value="{{ old('stock_min', 5) }}" 
                           min="1">
                    <span class="input-group-text">unités</span>
                </div>
                @error('stock_min')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">
                    Vous recevrez une alerte quand le stock sera inférieur à cette valeur
                </small>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="localisation" class="form-label">Localisation</label>
                <input type="text" class="form-control @error('localisation') is-invalid @enderror" 
                       id="localisation" name="localisation" value="{{ old('localisation') }}"
                       placeholder="Ex: Rayon A, Étagère 3, Boîte 12...">
                @error('localisation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Où trouver la pièce dans l'entrepôt</small>
            </div>
            
            {{-- Description --}}
            <div class="col-12 mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="4"
                          placeholder="Description détaillée de la pièce, caractéristiques techniques, compatibilités...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">
                    Caractéristiques, spécifications, notes importantes (optionnel)
                </small>
            </div>
        </div>
        
        {{-- Calcul du coût total --}}
        <div class="card bg-light mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-calculator me-2"></i>Calcul du coût</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td>Quantité:</td>
                                    <td class="text-end"><span id="displayQuantite">0</span> unités</td>
                                </tr>
                                <tr>
                                    <td>Prix unitaire:</td>
                                    <td class="text-end"><span id="displayPrix">0.00</span> FCFA</td>
                                </tr>
                                <tr class="border-top">
                                    <td><strong>Valeur du stock:</strong></td>
                                    <td class="text-end"><strong><span id="displayTotal">0.00</span> FCFA</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            <h6><i class="fas fa-lightbulb me-2"></i>Conseil</h6>
                            <p class="mb-0 small">
                                Assurez-vous que les informations sont exactes avant de sauvegarder.
                                Vous pourrez toujours les modifier ultérieurement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('pieces.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Créer la pièce
            </button>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantiteInput = document.getElementById('quantite');
        const prixInput = document.getElementById('prix');
        const displayQuantite = document.getElementById('displayQuantite');
        const displayPrix = document.getElementById('displayPrix');
        const displayTotal = document.getElementById('displayTotal');
        
        function updateCalcul() {
            const quantite = parseFloat(quantiteInput.value) || 0;
            const prix = parseFloat(prixInput.value) || 0;
            const total = quantite * prix;
            
            displayQuantite.textContent = quantite.toLocaleString('fr-FR');
            displayPrix.textContent = prix.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            displayTotal.textContent = total.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        quantiteInput.addEventListener('input', updateCalcul);
        prixInput.addEventListener('input', updateCalcul);
        
        // Initialiser le calcul
        updateCalcul();
        
        // Validation du formulaire
        document.getElementById('pieceForm').addEventListener('submit', function(e) {
            const quantite = parseFloat(quantiteInput.value);
            const prix = parseFloat(prixInput.value);
            
            if (quantite < 0) {
                e.preventDefault();
                alert('La quantité ne peut pas être négative.');
                quantiteInput.focus();
                return;
            }
            
            if (prix < 0) {
                e.preventDefault();
                alert('Le prix ne peut pas être négatif.');
                prixInput.focus();
                return;
            }
            
            if (quantite === 0 && !confirm('La quantité est à 0. Voulez-vous continuer ?')) {
                e.preventDefault();
                return;
            }
        });
    });
</script>
@endsection

@section('styles')
<style>
    .required:after {
        content: " *";
        color: #dc3545;
    }
</style>
@endsection