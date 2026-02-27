<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Vehicule;
use App\Models\Reparation;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::withCount(['vehicules', 'reparations']);
        
        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('actif', $request->status == 'actif');
        }
        
        // Tri
        $sort = $request->sort ?? 'nom_asc';
        switch($sort) {
            case 'nom_desc':
                $query->orderBy('nom', 'desc');
                break;
            case 'date_desc':
                $query->orderBy('created_at', 'desc');
                break;
            case 'date_asc':
                $query->orderBy('created_at', 'asc');
                break;
            default: // nom_asc
                $query->orderBy('nom', 'asc');
        }
        
        $clients = $query->paginate(15)->withQueryString();
        
        // Statistiques
        $stats = [
            'total' => Client::count(),
            'actifs' => Client::where('actif', true)->count(),
            'inactifs' => Client::where('actif', false)->count(),
            'vehicules' => Vehicule::count(),
            'reparations' => Reparation::count(),
        ];
        
        return view('clients.index', compact('clients', 'stats'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        Client::create(array_merge($validated, ['actif' => $request->has('actif')]));

        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        // Charger les relations nécessaires
        $client->load(['vehicules', 'reparations' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);
        
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        $client->update(array_merge($validated, ['actif' => $request->has('actif')]));

        return redirect()->route('clients.index')
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        // Vérifier si le client a des données associées
        if ($client->vehicules()->exists()) {
            return redirect()->route('clients.index')
                ->with('error', 'Impossible de supprimer ce client car il a des véhicules associés.');
        }
        
        if ($client->reparations()->exists()) {
            return redirect()->route('clients.index')
                ->with('error', 'Impossible de supprimer ce client car il a des réparations associées.');
        }
        
        $client->delete();
        
        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }
    
    /**
     * Méthode pour désactiver un client (soft delete alternative)
     */
    public function toggleStatus(Client $client)
    {
        $client->update(['actif' => !$client->actif]);
        
        $status = $client->actif ? 'activé' : 'désactivé';
        
        return redirect()->route('clients.index')
            ->with('success', "Client {$status} avec succès.");
    }
}