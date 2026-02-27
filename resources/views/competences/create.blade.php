{{-- resources/views/vehicules/create.blade.php --}}
@extends('template.form')

@section('title')
    Ajouter une Compétence
    
@endsection

@section('action')
    {{ route('competences.store') }}
@endsection

@section('method')
    post
@endsection

@section('fields')
    @csrf

    {{-- @include('competences._form') --}}

    <div class="row">
        <div class="col-md-6">
            {{-- Code --}}
            <div class="form-group">
                <label for="code" class="required">Code</label>
                <input type="text" class="form-control" id="code" name="code" required>
            </div>
            {{-- Nom --}}
            <div class="form-group">
                <label for="nom" class="required">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            {{-- Categorie --}}
            <div class="form-group">
                <label for="categorie" class="required">Catégorie</label>
                <input type="text" class="form-control" id="categorie" name="categorie" required>
            </div>
            {{-- Description --}}
            <div class="form-group">
                <label for="description" class="required">Description</label>
                <input type="text" class="form-control" id="description" name="description" required>
            </div>
            {{-- Ordre --}}
            <div class="form-group">
                <label for="ordre" class="required">Ordre</label>
                <input type="number" class="form-control" id="ordre" name="ordre" required>
            </div>
            <div class="form-group">
    <label class="required d-block">Actif</label>

    <div class="form-check form-check-inline">
        <input
            class="form-check-input"
            type="radio"
            name="active"
            id="active_yes"
            value="1"
            {{ old('active', 1) == 1 ? 'checked' : '' }}
            required
        >
        <label class="form-check-label" for="active_yes">Oui</label>
    </div>

    <div class="form-check form-check-inline">
        <input
            class="form-check-input"
            type="radio"
            name="active"
            id="active_no"
            value="0"
            {{ old('active') === '0' ? 'checked' : '' }}
            required
        >
        <label class="form-check-label" for="active_no">Non</label>
    </div>

    @error('active')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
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
