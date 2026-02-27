{{-- resources/views/techniciens/edit.blade.php --}}
@extends('template.card-layout')

@section('card-title')
    <i class="fas fa-user-edit me-2"></i>Modifier le Technicien: {{ $technicien->prenom }} {{ $technicien->nom }}
@endsection

@section('card-header')
    <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
@endsection

@section('card-content')
    <form action="{{ route('techniciens.update', $technicien) }}" method="POST" id="technicienForm">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Informations personnelles --}}
            <div class="col-md-6 mb-3">
                <label for="nom" class="form-label required">Nom</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom"
                    value="{{ old('nom', $technicien->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="prenom" class="form-label required">Prénom</label>
                <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" name="prenom"
                    value="{{ old('prenom', $technicien->prenom) }}" required>
                @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Contact --}}
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ old('email', $technicien->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="tel" class="form-control @error('telephone') is-invalid @enderror" id="telephone"
                    name="telephone" value="{{ old('telephone', $technicien->telephone) }}">
                @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Spécialité --}}
            <div class="col-md-6 mb-3">
                <label for="specialite" class="form-label required">Spécialité</label>
                <select class="form-select @error('specialite') is-invalid @enderror" id="specialite" name="specialite"
                    required>
                    <option value="">Sélectionnez une spécialité</option>
                    <option value="moteur" {{ old('specialite', $technicien->specialite) == 'moteur' ? 'selected' : '' }}>
                        Moteur</option>
                    <option value="electronique" {{ old('specialite', $technicien->specialite) == 'electronique' ? 'selected' : '' }}>Électronique</option>
                    <option value="freinage" {{ old('specialite', $technicien->specialite) == 'freinage' ? 'selected' : '' }}>
                        Freinage</option>
                    <option value="climatisation" {{ old('specialite', $technicien->specialite) == 'climatisation' ? 'selected' : '' }}>Climatisation</option>
                    <option value="carrosserie" {{ old('specialite', $technicien->specialite) == 'carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                    <option value="suspension" {{ old('specialite', $technicien->specialite) == 'suspension' ? 'selected' : '' }}>Suspension</option>
                    <option value="transmission" {{ old('specialite', $technicien->specialite) == 'transmission' ? 'selected' : '' }}>Transmission</option>
                    <option value="autre" {{ old('specialite', $technicien->specialite) == 'autre' ? 'selected' : '' }}>Autre
                    </option>
                </select>
                @error('specialite')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="experience" class="form-label">Années d'expérience</label>
                <input type="number" class="form-control @error('experience') is-invalid @enderror" id="experience"
                    name="experience" value="{{ old('experience', $technicien->experience) }}" min="0" max="50">
                @error('experience')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Statut --}}
            <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="actif" name="actif" value="1" {{ old('actif', $technicien->actif) ? 'checked' : '' }}>
                    <label class="form-check-label" for="actif">Technicien actif</label>
                </div>
                <small class="form-text text-muted">
                    Un technicien inactif n'apparaîtra pas dans les listes de sélection.
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="disponible" name="disponible"
                        value="1" {{ old('disponible', $technicien->disponible) ? 'checked' : '' }}>
                    <label class="form-check-label" for="disponible">Disponible immédiatement</label>
                </div>
            </div>

            {{-- Compétences --}}
            <div class="col-12 mb-3">
                <label class="form-label">Compétences (optionnel)</label>
                <div class="row g-2">
                    @php
                        $competences = [
                            'Diagnostic',
                            'Réparation moteur',
                            'Freinage',
                            'Suspension',
                            'Climatisation',
                            'Électricité',
                            'Carrosserie',
                            'Peinture',
                            'Contrôle technique',
                            'Entretien préventif'
                        ];
                        // FIX: Handle competences as array, not collection
                        $technicienCompetences = is_array($technicien->competences) ? $technicien->competences : [];
                        
                    @endphp
                    @foreach($competences as $competence)
                        <div class="col-md-3 col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="competences[]" value="{{ $competence }}"
                                    id="competence_{{ Str::slug($competence) }}" {{ in_array($competence, old('competences', $technicienCompetences)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="competence_{{ Str::slug($competence) }}">
                                    {{ $competence }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Note --}}
            <div class="col-md-6 mb-3">
                <label for="note" class="form-label">Note/Évaluation (1-5)</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('note') is-invalid @enderror" id="note" name="note"
                        value="{{ old('note', $technicien->note) }}" min="1" max="5" step="0.5">
                    <span class="input-group-text">/5</span>
                </div>
                @error('note')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Évaluation du technicien (optionnel)</small>
            </div>

            {{-- Commentaires --}}
            <div class="col-12 mb-4">
                <label for="commentaires" class="form-label">Commentaires (optionnel)</label>
                <textarea class="form-control @error('commentaires') is-invalid @enderror" id="commentaires"
                    name="commentaires" rows="3"
                    placeholder="Notes sur le technicien, formations suivies, remarques particulières...">{{ old('commentaires', $technicien->commentaires) }}</textarea>
                @error('commentaires')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Aperçu --}}
        <div class="card bg-light mb-4">
            <div class="card-body">
                <h6><i class="fas fa-eye me-2"></i>Aperçu du technicien</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="p-3">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; font-size: 20px;">
                                    <span id="avatarPreview">NN</span>
                                </div>
                                <div>
                                    <h5 id="nomPreview" class="mb-0">Nom Prénom</h5>
                                    <span class="badge bg-success" id="statutPreview">Actif</span>
                                </div>
                            </div>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted">Spécialité:</td>
                                    <td id="specialitePreview" class="fw-bold">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Expérience:</td>
                                    <td id="experiencePreview">0 ans</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Note:</td>
                                    <td>
                                        <span id="notePreview" class="text-warning">
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            <h6><i class="fas fa-lightbulb me-2"></i>Information</h6>
                            <p class="mb-0 small">
                                Les modifications seront appliquées immédiatement.
                                Vous pourrez modifier ces informations à tout moment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-outline-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nomInput = document.getElementById('nom');
            const prenomInput = document.getElementById('prenom');
            const specialiteSelect = document.getElementById('specialite');
            const experienceInput = document.getElementById('experience');
            const noteInput = document.getElementById('note');
            const actifCheckbox = document.getElementById('actif');

            const avatarPreview = document.getElementById('avatarPreview');
            const nomPreview = document.getElementById('nomPreview');
            const specialitePreview = document.getElementById('specialitePreview');
            const experiencePreview = document.getElementById('experiencePreview');
            const notePreview = document.getElementById('notePreview');
            const statutPreview = document.getElementById('statutPreview');

            function updatePreview() {
                // Avatar
                const nomInitial = nomInput.value ? nomInput.value.charAt(0) : 'N';
                const prenomInitial = prenomInput.value ? prenomInput.value.charAt(0) : 'P';
                avatarPreview.textContent = prenomInitial + nomInitial;

                // Nom complet
                const nomComplet = (prenomInput.value || 'Prénom') + ' ' + (nomInput.value || 'Nom');
                nomPreview.textContent = nomComplet;

                // Spécialité
                specialitePreview.textContent = specialiteSelect.value ?
                    specialiteSelect.options[specialiteSelect.selectedIndex].text : '-';

                // Expérience
                const experience = experienceInput.value || 0;
                experiencePreview.textContent = experience + ' an' + (experience > 1 ? 's' : '');

                // Note
                const note = parseFloat(noteInput.value) || 0;
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= note) {
                        starsHtml += '<i class="fas fa-star"></i>';
                    } else if (i - 0.5 <= note) {
                        starsHtml += '<i class="fas fa-star-half-alt"></i>';
                    } else {
                        starsHtml += '<i class="far fa-star"></i>';
                    }
                }
                notePreview.innerHTML = starsHtml;

                // Statut
                statutPreview.textContent = actifCheckbox.checked ? 'Actif' : 'Inactif';
                statutPreview.className = actifCheckbox.checked ?
                    'badge bg-success' : 'badge bg-secondary';
            }

            // Écouter les changements
            [nomInput, prenomInput, specialiteSelect, experienceInput, noteInput, actifCheckbox]
                .forEach(element => {
                    element.addEventListener('input', updatePreview);
                    element.addEventListener('change', updatePreview);
                });

            // Initialiser l’aperçu au chargement de la page
            updatePreview();
        });
    </script>
@endsection