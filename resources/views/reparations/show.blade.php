@extends('template.layout')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            Détails de la réparation #{{ $reparation->id }}
        </h3>

        <a href="{{ route('reparations.index') }}" class="btn btn-secondary">
            ← Retour à la liste
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Infos principales --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">Véhicule</h6>
                    <p class="fw-semibold">
                        {{ $reparation->vehicule->immatriculation ?? '—' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted">Technicien</h6>
                    <p class="fw-semibold">
                        {{ $reparation->technicien->nom ?? 'Non assigné' }}
                    </p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <h6 class="text-muted">Pièce utilisée</h6>
                    <p>
                        {{ $reparation->piece->nom ?? '—' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Date</h6>
                    <p>
                        {{ \Carbon\Carbon::parse($reparation->date)->format('d/m/Y') }}
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Statut</h6>
                    @php
                        $badges = [
                            'en_attente' => 'secondary',
                            'en_cours'   => 'warning',
                            'termine'    => 'success',
                            'annule'     => 'danger',
                        ];
                    @endphp

                    <span class="badge bg-{{ $badges[$reparation->statut] ?? 'dark' }}">
                        {{ ucfirst(str_replace('_', ' ', $reparation->statut)) }}
                    </span>
                </div>
            </div>

            {{-- Coûts --}}
            <hr>

            <div class="row mb-4">
                <div class="col-md-4">
                    <h6 class="text-muted">Durée main-d’œuvre</h6>
                    <p>
                        {{ $reparation->duree_main_oeuvre ?? 0 }} h
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Coût main-d’œuvre</h6>
                    <p>
                        {{ number_format($reparation->cout_main_oeuvre ?? 0, 0, ',', ' ') }} FCFA
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Coût total</h6>
                    <p class="fw-bold text-success">
                        {{ number_format($reparation->cout_total, 0, ',', ' ') }} FCFA
                    </p>
                </div>
            </div>

            {{-- Objet / description --}}
            <hr>

            <div>
                <h6 class="text-muted">Objet de la réparation</h6>
                <p class="border rounded p-3 bg-light">
                    {{ $reparation->objet_reparation }}
                </p>
            </div>

            {{-- Actions --}}
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('reparations.edit', $reparation) }}"
                   class="btn btn-warning me-2">
                    Modifier
                </a>

                <form action="{{ route('reparations.destroy', $reparation) }}"
                      method="POST"
                      onsubmit="return confirm('Supprimer cette réparation ?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Supprimer
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
