@extends('template.layout')

@section('content')
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Nouvelle réparation</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reparations.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>Véhicule <span class="text-danger">*</span></label>
                    <select name="vehicule_id" class="form-control" required>
                        <option value="">-- Sélectionner un véhicule --</option>
                        @foreach($vehicules as $vehicule)
                        <option value="{{ $vehicule->id }}" {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                            {{ $vehicule->marque }} {{ $vehicule->modele }} ({{ $vehicule->immatriculation }})
                        </option>
                        @endforeach
                    </select>
                    @error('vehicule_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Technicien <span class="text-danger">*</span></label>
                    <select name="technicien_id" class="form-control" required>
                        <option value="">-- Sélectionner un technicien --</option>
                        @foreach($techniciens as $technicien)
                        <option value="{{ $technicien->id }}" {{ old('technicien_id') == $technicien->id ? 'selected' : '' }}>
                            {{ $technicien->nom }} {{ $technicien->prenom }}
                        </option>
                        @endforeach
                    </select>
                    @error('technicien_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Durée estimée (heures) <span class="text-danger">*</span></label>
                    <input type="number" name="durée" class="form-control" 
                           value="{{ old('durée') }}" required min="1" step="0.5">
                    @error('durée')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Statut <span class="text-danger">*</span></label>
                    <select name="statut" class="form-control" required>
                        <option value="">-- Sélectionner un statut --</option>
                        @foreach(\App\Models\Reparation::STATUTS as $statut)
                        <option value="{{ $statut }}" {{ old('statut', 'en_attente') == $statut ? 'selected' : '' }}>
                            @php
                                // Afficher un libellé lisible
                                $libelles = [
                                    'en_attente' => 'En attente',
                                    'en_cours' => 'En cours',
                                    'termine' => 'Terminé',
                                    'annule' => 'Annulé'
                                ];
                            @endphp
                            {{ $libelles[$statut] ?? $statut }}
                        </option>
                        @endforeach
                    </select>
                    @error('statut')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Description de la réparation</label>
                    <textarea name="objet_reparation" class="form-control" rows="3" 
                              placeholder="Décrivez la réparation à effectuer...">{{ old('objet_reparation') }}</textarea>
                    @error('objet_reparation')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pièces utilisées</label>
                    <div id="pieces-container">
                        @if(old('pieces'))
                            @foreach(old('pieces') as $index => $piece)
                                <div class="piece-item mb-2 row">
                                    <div class="col-md-6">
                                        <select name="pieces[{{ $index }}][id]" class="form-control">
                                            <option value="">-- Sélectionner une pièce --</option>
                                            @foreach($pieces as $pieceItem)
                                            <option value="{{ $pieceItem->id }}" 
                                                {{ $piece['id'] == $pieceItem->id ? 'selected' : '' }}>
                                                {{ $pieceItem->nom }} ({{ $pieceItem->référence }}) - 
                                                Stock: {{ $pieceItem->stock }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="pieces[{{ $index }}][quantité]" 
                                               class="form-control" min="1" 
                                               value="{{ $piece['quantité'] ?? 1 }}" 
                                               placeholder="Quantité">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removePieceField(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="piece-item mb-2 row">
                                <div class="col-md-6">
                                    <select name="pieces[0][id]" class="form-control">
                                        <option value="">-- Sélectionner une pièce --</option>
                                        @foreach($pieces as $piece)
                                        <option value="{{ $piece->id }}">
                                            {{ $piece->nom }} ({{ $piece->référence }}) - 
                                            Stock: {{ $piece->stock }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="pieces[0][quantité]" 
                                           class="form-control" min="1" value="1" 
                                           placeholder="Quantité">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="removePieceField(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addPieceField()">
                        <i class="fas fa-plus"></i> Ajouter une pièce
                    </button>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Créer la réparation
                    </button>
                    <a href="{{ route('reparations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let pieceCounter = {{ old('pieces') ? count(old('pieces')) : 1 }};

function addPieceField() {
    const container = document.getElementById('pieces-container');
    const index = pieceCounter++;
    
    const newField = document.createElement('div');
    newField.className = 'piece-item mb-2 row';
    newField.innerHTML = `
        <div class="col-md-6">
            <select name="pieces[${index}][id]" class="form-control">
                <option value="">-- Sélectionner une pièce --</option>
                @foreach($pieces as $piece)
                <option value="{{ $piece->id }}">
                    {{ $piece->nom }} ({{ $piece->référence }}) - 
                    Stock: {{ $piece->stock }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" name="pieces[${index}][quantité]" 
                   class="form-control" min="1" value="1" 
                   placeholder="Quantité">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-sm btn-danger" onclick="removePieceField(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    
    container.appendChild(newField);
}

function removePieceField(button) {
    const item = button.closest('.piece-item');
    if (document.querySelectorAll('.piece-item').length > 1) {
        item.remove();
    }
}
</script>
@endsection