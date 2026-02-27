@extends('template.layout')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            Modifier la réparation #{{ $reparation->id }}
        </h3>

        <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('reparations.update', $reparation) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Véhicule --}}
                <div class="mb-3">
                    <label class="form-label required">Véhicule</label>
                    <select name="vehicule_id" class="form-select @error('vehicule_id') is-invalid @enderror">
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}"
                                {{ old('vehicule_id', $reparation->vehicule_id) == $vehicule->id ? 'selected' : '' }}>
                                {{ $vehicule->immatriculation }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicule_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Technicien --}}
                <div class="mb-3">
                    <label class="form-label">Technicien</label>
                    <select name="technicien_id" class="form-select">
                        <option value="">-- Non assigné --</option>
                        @foreach($techniciens as $technicien)
                            <option value="{{ $technicien->id }}"
                                {{ old('technicien_id', $reparation->technicien_id) == $technicien->id ? 'selected' : '' }}>
                                {{ $technicien->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pièce --}}
                <div class="mb-3">
                    <label class="form-label">Pièce</label>
                    <select name="piece_id" class="form-select">
                        <option value="">-- Aucune --</option>
                        @foreach($pieces as $piece)
                            <option value="{{ $piece->id }}"
                                {{ old('piece_id', $reparation->piece_id) == $piece->id ? 'selected' : '' }}>
                                {{ $piece->nom }} ({{ number_format($piece->prix, 0, ',', ' ') }} FCFA)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date --}}
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input
                        type="date"
                        name="date"
                        class="form-control @error('date') is-invalid @enderror"
                        value="{{ old('date', $reparation->date) }}"
                    >
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

             {{--  --}}
                <div class="mb-3">
                    <label class="form-label">Durée main-d’œuvre (heures)</label>
                    <input
                        type="number"
                        name="duree_main_oeuvre"
                        class="form-control"
                        min="0"
                        value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}"
                    >
                </div>

                {{-- Coût main-d’œuvre --}}
                <div class="mb-3">
                    <label class="form-label">Coût main-d’œuvre (FCFA)</label>
                    <input
                        type="number"
                        name="cout_main_oeuvre"
                        class="form-control"
                        min="0"
                        value="{{ old('cout_main_oeuvre', $reparation->cout_main_oeuvre) }}"
                    >
                </div>

                {{-- Statut --}}
                <div class="mb-3">
                    <label class="form-label required">Statut</label>
                    <select name="statut" class="form-select">
                        @foreach($statuts as $statut)
                            <option value="{{ $statut }}"
                                {{ old('statut', $reparation->statut) === $statut ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $statut)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Objet --}}
                <div class="mb-4">
                    <label class="form-label required">Objet de la réparation</label>
                    <textarea
                        name="objet_reparation"
                        rows="4"
                        class="form-control @error('objet_reparation') is-invalid @enderror"
                    >{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>

                    @error('objet_reparation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end">
                    <button class="btn btn-success">
                        Enregistrer les modifications
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
