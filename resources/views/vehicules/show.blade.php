@extends('template.layout')

@section('content')
    <div class="container">
        <h2>Vehicle Details</h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $vehicule->marque }} {{ $vehicule->modele }}</h5>
                <p class="card-text">
                    Year: {{ $vehicule->annee }}<br>
                    Created: {{ $vehicule->created_at->format('Y-m-d') }}
                </p>

                <p>
                    <strong>Marque:</strong> {{ $vehicule->marque }}
                </p>
                <p>
                    <strong>Modèle:</strong> {{ $vehicule->modele }}
                </p>
                <p>
                    <strong>Année:</strong> {{ $vehicule->annee }}
                </p>
                <p>
                    <strong>Kilometrage:</strong> {{ $vehicule->kilometrage }}
                </p>
                <p>
                    <strong>Carrosserie:</strong> {{ $vehicule->carrosserie }}
                </p>
                <p>
                    <strong>Energie:</strong> {{ $vehicule->energie }}
                </p>
                <p>
                    <strong>Boite:</strong> {{ $vehicule->boite }}
                </p>
                <p>
                    <strong>Immatriculation:</strong> {{ $vehicule->immatriculation }}
                </p>
                <p>
                    <strong>Client:</strong>
                    @if($vehicule->client)
                        {{ $vehicule->client->nom }}
                    @else
                        Aucun client associé
                    @endif
                </p>
                <p>
                    <strong>Couleur:</strong> {{ $vehicule->couleur }}
                </p>
                <p>
                    <strong>Type de véhicule:</strong> {{ $vehicule->type_vehicule }}
                </p>
                <a href="{{ route('vehicules.index') }}" class="btn btn-primary">Back</a>
                <a href="{{ route('vehicules.edit', $vehicule->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
@endsection