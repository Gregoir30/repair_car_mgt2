{{-- resources/views/competences/edit.blade.php --}}
@extends('template.form')

@section('title')
    Éditer une Compétence
@endsection

@section('action')
    {{ route('competences.update', $competence->id) }}
@endsection

@section('method')
    post
@endsection

@section('fields')
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6">
            {{-- Code --}}
            <div class="form-group mb-3">
                <label for="code" class="required">Code</label>
                <input type="text" value="{{ old('code', $competence->code) }}" 
                       class="form-control @error('code') is-invalid @enderror" 
                       id="code" name="code" required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nom --}}
            <div class="form-group mb-3">
                <label for="nom" class="required">Nom</label>
                <input type="text" value="{{ old('nom', $competence->nom) }}" 
                       class="form-control @error('nom') is-invalid @enderror" 
                       id="nom" name="nom" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Catégorie --}}
            <div class="form-group mb-3">
                <label for="categorie" class="required">Catégorie</label>
                <input type="text" value="{{ old('categorie', $competence->categorie) }}" 
                       class="form-control @error('categorie') is-invalid @enderror" 
                       id="categorie" name="categorie" required>
                @error('categorie')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="form-group mb-3">
                <label for="description" class="required">Description</label>
                <input type="text" value="{{ old('description', $competence->description) }}" 
                       class="form-control @error('description') is-invalid @enderror" 
                       id="description" name="description" required>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ordre --}}
            <div class="form-group mb-3">
                <label for="ordre" class="required">Ordre</label>
                <input type="number" value="{{ old('ordre', $competence->ordre) }}" 
                       class="form-control @error('ordre') is-invalid @enderror" 
                       id="ordre" name="ordre" required>
                @error('ordre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actif --}}
            <div class="form-group mb-3">
                <label class="required">Actif</label>
                <div>
                    <label class="me-3">
                        <input type="radio" name="active" value="1" 
                               {{ old('active', $competence->active) == 1 ? 'checked' : '' }}> Oui
                    </label>
                    <label>
                        <input type="radio" name="active" value="0" 
                               {{ old('active', $competence->active) == 0 ? 'checked' : '' }}> Non
                    </label>
                </div>
                @error('active')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bouton de soumission --}}
            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('competences.index') }}" class="btn btn-secondary">
                    Annuler
                </a>
            </div>

        </div>
    </div>
@endsection

@push('styles')
<style>
    .required:after {
        content: " *";
        color: #dc3545;
    }
</style>
@endpush

@push('scripts')
<!-- scripts personnalisés si nécessaire -->
@endpush
