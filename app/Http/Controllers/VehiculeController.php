<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vehicule::with(['client', 'reparations'])
            ->withCount('reparations');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('immatriculation', 'like', "%{$search}%")
                  ->orWhere('marque', 'like', "%{$search}%")
                  ->orWhere('modele', 'like', "%{$search}%")
                  ->orWhere('numero_chassis', 'like', "%{$search}%");
            });
        }

        // Filtre par marque
        if ($request->filled('marque')) {
            $query->where('marque', $request->input('marque'));
        }

        // Filtre par énergie
        if ($request->filled('energie')) {
            $query->where('energie', $request->input('energie'));
        }

        // Tri par défaut
        $query->orderBy('created_at', 'desc');

        $vehicules = $query->paginate(12);

        // Récupérer les marques distinctes pour le filtre
        $marques = Vehicule::distinct()->pluck('marque')->sort();

        // Calculer les statistiques
        $stats = [
            'total' => Vehicule::count(),
            'voitures' => Vehicule::where('type_vehicule', 'voiture')->orWhere('type_vehicule', 'Voiture')->count(),
            'km_moyen' => (int) Vehicule::avg('kilometrage'),
            'en_reparation' => Vehicule::whereHas('reparations', function($q) {
                $q->where('statut', 'en_cours');
            })->count(),
            'recent_vehicules' => Vehicule::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('vehicules.index', compact('vehicules', 'marques', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('nom')->orderBy('prenom')->get();
        return view('vehicules.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:50|unique:vehicules,immatriculation',
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'couleur' => 'nullable|string|max:50',
            'energie' => 'nullable|string|max:50|in:essence,diesel,electrique,hybride,gpl',
            'client_id' => 'required|exists:clients,id',
            'boite' => 'nullable|string|max:50|in:manuelle,automatique',
            'numero_chassis' => 'nullable|string|max:100|unique:vehicules,numero_chassis',
            'type_vehicule' => 'nullable|string|max:100',
            'puissance_fiscale' => 'nullable|integer|min:0|max:50',
            'carrosserie' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
        ], [
            'immatriculation.required' => 'L\'immatriculation est obligatoire',
            'immatriculation.unique' => 'Cette immatriculation est déjà utilisée',
            'immatriculation.max' => 'L\'immatriculation ne peut pas dépasser 50 caractères',

            'marque.required' => 'La marque est obligatoire',
            'marque.max' => 'La marque ne peut pas dépasser 100 caractères',

            'modele.required' => 'Le modèle est obligatoire',
            'modele.max' => 'Le modèle ne peut pas dépasser 100 caractères',

            'annee.integer' => 'L\'année doit être un nombre entier',
            'annee.min' => 'L\'année doit être supérieure ou égale à 1900',
            'annee.max' => 'L\'année ne peut pas être dans le futur',

            'kilometrage.integer' => 'Le kilométrage doit être un nombre entier',
            'kilometrage.min' => 'Le kilométrage ne peut pas être négatif',

            'couleur.max' => 'La couleur ne peut pas dépasser 50 caractères',

            'energie.max' => 'L\'énergie ne peut pas dépasser 50 caractères',
            'energie.in' => 'Le type d\'énergie doit être parmi : essence, diesel, électrique, hybride, gpl',

            'client_id.required' => 'Le client est obligatoire',
            'client_id.exists' => 'Le client sélectionné n\'existe pas',

            'boite.max' => 'La boîte de vitesses ne peut pas dépasser 50 caractères',
            'boite.in' => 'La boîte de vitesses doit être manuelle ou automatique',

            'numero_chassis.max' => 'Le numéro de chassis ne peut pas dépasser 100 caractères',
            'numero_chassis.unique' => 'Ce numéro de chassis est déjà utilisé',

            'type_vehicule.max' => 'Le type de véhicule ne peut pas dépasser 100 caractères',

            'puissance_fiscale.integer' => 'La puissance fiscale doit être un nombre entier',
            'puissance_fiscale.min' => 'La puissance fiscale ne peut pas être négative',
            'puissance_fiscale.max' => 'La puissance fiscale ne peut pas dépasser 50 CV',

            'carrosserie.max' => 'La carrosserie ne peut pas dépasser 100 caractères',
        ]);

        Vehicule::create($validated);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicule $vehicule)
    {
        $vehicule->load(['client', 'reparations' => function($query) {
            $query->orderBy('date', 'desc')->limit(10);
        }, 'reparations.technicien']);
        
        // Get the count without modifying the model
        $reparations_count = $vehicule->reparations()->count();
        
        return view('vehicules.show', compact('vehicule', 'reparations_count'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicule $vehicule)
    {
        $clients = Client::orderBy('nom')->orderBy('prenom')->get();
        return view('vehicules.edit', compact('vehicule', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicule $vehicule)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:50|unique:vehicules,immatriculation,' . $vehicule->id,
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'couleur' => 'nullable|string|max:50',
            'energie' => 'nullable|string|max:50|in:essence,diesel,electrique,hybride,gpl',
            'client_id' => 'required|exists:clients,id',
            'boite' => 'nullable|string|max:50|in:manuelle,automatique',
            'numero_chassis' => 'nullable|string|max:100|unique:vehicules,numero_chassis,' . $vehicule->id,
            'type_vehicule' => 'nullable|string|max:100',
            'puissance_fiscale' => 'nullable|integer|min:0|max:50',
            'carrosserie' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
        ], [
            'immatriculation.required' => 'L\'immatriculation est obligatoire',
            'immatriculation.unique' => 'Cette immatriculation est déjà utilisée',
            'immatriculation.max' => 'L\'immatriculation ne peut pas dépasser 50 caractères',

            'marque.required' => 'La marque est obligatoire',
            'marque.max' => 'La marque ne peut pas dépasser 100 caractères',

            'modele.required' => 'Le modèle est obligatoire',
            'modele.max' => 'Le modèle ne peut pas dépasser 100 caractères',

            'annee.integer' => 'L\'année doit être un nombre entier',
            'annee.min' => 'L\'année doit être supérieure ou égale à 1900',
            'annee.max' => 'L\'année ne peut pas être dans le futur',

            'kilometrage.integer' => 'Le kilométrage doit être un nombre entier',
            'kilometrage.min' => 'Le kilométrage ne peut pas être négatif',

            'couleur.max' => 'La couleur ne peut pas dépasser 50 caractères',

            'energie.max' => 'L\'énergie ne peut pas dépasser 50 caractères',
            'energie.in' => 'Le type d\'énergie doit être parmi : essence, diesel, électrique, hybride, gpl',

            'client_id.required' => 'Le client est obligatoire',
            'client_id.exists' => 'Le client sélectionné n\'existe pas',

            'boite.max' => 'La boîte de vitesses ne peut pas dépasser 50 caractères',
            'boite.in' => 'La boîte de vitesses doit être manuelle ou automatique',

            'numero_chassis.max' => 'Le numéro de chassis ne peut pas dépasser 100 caractères',
            'numero_chassis.unique' => 'Ce numéro de chassis est déjà utilisé',

            'type_vehicule.max' => 'Le type de véhicule ne peut pas dépasser 100 caractères',

            'puissance_fiscale.integer' => 'La puissance fiscale doit être un nombre entier',
            'puissance_fiscale.min' => 'La puissance fiscale ne peut pas être négative',
            'puissance_fiscale.max' => 'La puissance fiscale ne peut pas dépasser 50 CV',

            'carrosserie.max' => 'La carrosserie ne peut pas dépasser 100 caractères',
        ]);

        $vehicule->update($validated);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicule $vehicule)
    {
        // Vérifier s'il y a des réparations associées
        if ($vehicule->reparations()->exists()) {
            return redirect()->route('vehicules.index')
                ->with('error', 'Impossible de supprimer ce véhicule car il a des réparations associées.');
        }

        $vehicule->delete();

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule supprimé avec succès.');
    }
}