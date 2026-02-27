<div class="form-group">
    <label for="code">Code *</label>
    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" 
           value="{{ old('code', $competence->code ?? '') }}" required>
    @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nom">Nom *</label>
    <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
           value="{{ old('nom', $competence->nom ?? '') }}" required>
    @error('nom')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="categorie">Catégorie</label>
    <input type="text" name="categorie" id="categorie" class="form-control @error('categorie') is-invalid @enderror"
           value="{{ old('categorie', $competence->categorie ?? '') }}">
    @error('categorie')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
              rows="3">{{ old('description', $competence->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="ordre">Ordre *</label>
    <input type="number" name="ordre" id="ordre" class="form-control @error('ordre') is-invalid @enderror"
           value="{{ old('ordre', $competence->ordre ?? 0) }}" required>
    @error('ordre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group form-check">
    <input type="checkbox" name="active" id="active" class="form-check-input"
           {{ old('active', $competence->active ?? false) ? 'checked' : '' }}>
    <label class="form-check-label" for="active">Active</label>
    @error('active')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>