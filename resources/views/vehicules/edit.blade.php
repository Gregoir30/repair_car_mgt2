{{-- resources/views/vehicules/edit.blade.php --}}
@extends('template.layout')

@section('title')
    Éditer un Véhicule
@endsection

@section('action')
    {{ route('vehicules.update', $vehicule->id) }}
@endsection

{{-- @method('post') --}}
@method('PUT')

@section('content')

    <form action="{{ route('vehicules.update', $vehicule->id) }}" method="put">

        <div class="row">
            {{-- Immatriculation --}}
            <div class="col-md-6 mb-3">
                <label for="immatriculation" class="form-label required">Immatriculation</label>
                <input type="text" class="form-control @error('immatriculation') is-invalid @enderror" id="immatriculation"
                    name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                    placeholder="Ex: AB-123-CD" required>
                @error('immatriculation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Format: AA-123-BB</small>
            </div>

            {{-- Client --}}
            <div class="col-md-6 mb-3">
                <label for="client_id" class="form-label required">Client</label>
                <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id"
                    required>
                    <option value="">Sélectionnez un client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $vehicule->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->nom }} {{ $client->prenom }}
                            @if($client->entreprise)
                                - {{ $client->entreprise }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Marque --}}
            <div class="col-md-6 mb-3">
                <label for="marque" class="form-label required">Marque</label>
                <input type="text" class="form-control @error('marque') is-invalid @enderror" id="marque" name="marque"
                    value="{{ old('marque', $vehicule->marque) }}" placeholder="Ex: Renault, Peugeot, Volkswagen..."
                    required>
                @error('marque')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Modèle --}}
            <div class="col-md-6 mb-3">
                <label for="modele" class="form-label required">Modèle</label>
                <input type="text" class="form-control @error('modele') is-invalid @enderror" id="modele" name="modele"
                    value="{{ old('modele', $vehicule->modele) }}" placeholder="Ex: Clio, 308, Golf..." required>
                @error('modele')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Année --}}
            <div class="col-md-4 mb-3">
                <label for="annee" class="form-label">Année</label>
                <input type="number" class="form-control @error('annee') is-invalid @enderror" id="annee" name="annee"
                    value="{{ old('annee', $vehicule->annee) }}" min="1900" max="{{ date('Y') + 1 }}"
                    placeholder="Ex: 2020">
                @error('annee')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kilométrage --}}
            <div class="col-md-4 mb-3">
                <label for="kilometrage" class="form-label">Kilométrage</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('kilometrage') is-invalid @enderror" id="kilometrage"
                        name="kilometrage" value="{{ old('kilometrage', $vehicule->kilometrage) }}" min="0" step="1000"
                        placeholder="Ex: 50000">
                    <span class="input-group-text">km</span>
                </div>
                @error('kilometrage')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Couleur --}}
            <div class="col-md-4 mb-3">
                <label for="couleur" class="form-label">Couleur</label>
                <input type="text" class="form-control @error('couleur') is-invalid @enderror" id="couleur" name="couleur"
                    value="{{ old('couleur', $vehicule->couleur) }}" placeholder="Ex: Blanc, Noir, Gris...">
                @error('couleur')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Énergie --}}
            <div class="col-md-6 mb-3">
                <label for="energie" class="form-label">Énergie</label>
                <select class="form-select @error('energie') is-invalid @enderror" id="energie" name="energie">
                    <option value="">Sélectionnez un type d'énergie</option>
                    @foreach (['essence', 'diesel', 'electrique', 'hybride', 'gpl', 'autre'] as $energie)
                        <option value="{{ $energie }}" {{ old('energie', $vehicule->energie) == $energie ? 'selected' : '' }}>
                            {{ ucfirst($energie) }}
                        </option>
                    @endforeach
                </select>
                @error('energie')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boîte de vitesse --}}
            <div class="col-md-6 mb-3">
                <label for="boite" class="form-label">Boîte de vitesse</label>
                <select class="form-select @error('boite') is-invalid @enderror" id="boite" name="boite">
                    <option value="">Sélectionnez un type de boîte</option>
                    @foreach (['manuelle', 'automatique', 'robotisee', 'cvt'] as $boite)
                        <option value="{{ $boite }}" {{ old('boite', $vehicule->boite) == $boite ? 'selected' : '' }}>
                            {{ ucfirst($boite) }}
                        </option>
                    @endforeach
                </select>
                @error('boite')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Numéro de châssis (VIN) --}}
            <div class="col-md-6 mb-3">
                <label for="numero_chassis" class="form-label">Numéro de châssis (VIN)</label>
                <input type="text" class="form-control @error('numero_chassis') is-invalid @enderror" id="numero_chassis"
                    name="numero_chassis" value="{{ old('numero_chassis', $vehicule->numero_chassis) }}"
                    placeholder="17 caractères">
                @error('numero_chassis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Numéro d'identification du véhicule (17 caractères)</small>
            </div>

            {{-- Type de véhicule --}}
            <div class="col-md-6 mb-3">
                <label for="type_vehicule" class="form-label">Type de véhicule</label>
                <select class="form-select @error('type_vehicule') is-invalid @enderror" id="type_vehicule"
                    name="type_vehicule">
                    <option value="">Sélectionnez un type</option>
                    @foreach (['citadine', 'berline', 'break', 'suv', 'utilitaire', 'monospace', 'coupe', 'cabriolet', 'autre'] as $type)
                        <option value="{{ $type }}" {{ old('type_vehicule', $vehicule->type_vehicule) == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('type_vehicule')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Puissance fiscale --}}
            <div class="col-md-4 mb-3">
                <label for="puissance_fiscale" class="form-label">Puissance fiscale</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('puissance_fiscale') is-invalid @enderror"
                        id="puissance_fiscale" name="puissance_fiscale"
                        value="{{ old('puissance_fiscale', $vehicule->puissance_fiscale) }}" min="1" max="50"
                        placeholder="Ex: 6">
                    <span class="input-group-text">CV</span>
                </div>
                @error('puissance_fiscale')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Carrosserie --}}
            <div class="col-md-4 mb-3">
                <label for="carrosserie" class="form-label">Carrosserie</label>
                <input type="text" class="form-control @error('carrosserie') is-invalid @enderror" id="carrosserie"
                    name="carrosserie" value="{{ old('carrosserie', $vehicule->carrosserie) }}"
                    placeholder="Ex: Cabriolet, Berline, Coupe..." required>
                @error('carrosserie')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Date de mise en circulation --}}
            <div class="col-md-4 mb-3">
                <label for="date_mise_circulation" class="form-label">Date mise en circulation</label>
                <input type="date" class="form-control @error('date_mise_circulation') is-invalid @enderror"
                    id="date_mise_circulation" name="date_mise_circulation"
                    value="{{ old('date_mise_circulation', $vehicule->date_mise_circulation) }}">
                @error('date_mise_circulation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Dernier contrôle technique --}}
            <div class="col-md-4 mb-3">
                <label for="date_dernier_ct" class="form-label">Dernier contrôle technique</label>
                <input type="date" class="form-control @error('date_dernier_ct') is-invalid @enderror" id="date_dernier_ct"
                    name="date_dernier_ct" value="{{ old('date_dernier_ct', $vehicule->date_dernier_ct) }}">
                @error('date_dernier_ct')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Observations --}}
            <div class="col-12 mb-4">
                <label for="observations" class="form-label">Observations</label>
                <textarea class="form-control @error('observations') is-invalid @enderror" id="observations"
                    name="observations" rows="3"
                    placeholder="Dégâts existants, modifications particulières, équipements spéciaux...">{{ $vehicule->observations }}</textarea>

                @error('observations')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            {{-- Boutons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('vehicules.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>

            </div>
            <div class="d-flex justify-content-between mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i> Soumettre
    </button>
</div>


    </form>

    {{-- @dd($vehicule->observations) --}}
@endsection