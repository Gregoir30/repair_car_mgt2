<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use App\Models\Technicien;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Competence::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('categorie', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->input('categorie'));
        }

        // Filtre par statut
        if ($request->filled('active')) {
            $query->where('active', $request->input('active'));
        }

        // Tri par défaut (ordre puis nom)
        $query->orderBy('ordre')->orderBy('nom');

        $competences = $query->paginate(12);

        // Récupérer les catégories distinctes pour le filtre
        $categories = Competence::select('categorie')
            ->whereNotNull('categorie')
            ->where('categorie', '!=', '')
            ->distinct()
            ->orderBy('categorie')
            ->pluck('categorie');

        // Calculer les statistiques
        $stats = [
            'total' => Competence::count(),
            'actives' => Competence::where('active', true)->count(),
            'inactives' => Competence::where('active', false)->count(),
            'categories' => $categories->count(),
            'recent_competences' => Competence::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('competences.index', compact('competences', 'categories', 'stats'));
    }

    public function create()
    {
        // Récupérer le prochain ordre disponible
        $nextOrder = Competence::max('ordre') + 1;
        return view('competences.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:competences|max:50',
            'nom' => 'required|max:100',
            'categorie' => 'nullable|max:50',
            'description' => 'nullable',
            'ordre' => 'required|integer|min:1',
            'active' => 'boolean'
        ], [
            'code.required' => 'Le code est obligatoire',
            'code.unique' => 'Ce code est déjà utilisé',
            'code.max' => 'Le code ne peut pas dépasser 50 caractères',
            'nom.required' => 'Le nom est obligatoire',
            'nom.max' => 'Le nom ne peut pas dépasser 100 caractères',
            'categorie.max' => 'La catégorie ne peut pas dépasser 50 caractères',
            'ordre.required' => 'L\'ordre est obligatoire',
            'ordre.integer' => 'L\'ordre doit être un entier',
            'ordre.min' => 'L\'ordre doit être au minimum 1',
        ]);

        // Par défaut, une nouvelle compétence est active
        $validated['active'] = $request->has('active') ? true : false;

        Competence::create($validated);
        
        return redirect()->route('competences.index')
            ->with('success', 'Compétence créée avec succès');
    }

    public function show(Competence $competence)
    {
        // Optionnel: charger les relations si besoin
        $competence->load('techniciens');
        return view('competences.show', compact('competence'));
    }

    public function edit(Competence $competence)
    {
        return view('competences.edit', compact('competence'));
    }

    public function update(Request $request, Competence $competence)
    {
        $validated = $request->validate([
            'code' => 'required|max:50|unique:competences,code,'.$competence->id,
            'nom' => 'required|max:100',
            'categorie' => 'nullable|max:50',
            'description' => 'nullable',
            'ordre' => 'required|integer|min:1',
            'active' => 'boolean'
        ], [
            'code.required' => 'Le code est obligatoire',
            'code.unique' => 'Ce code est déjà utilisé',
            'code.max' => 'Le code ne peut pas dépasser 50 caractères',
            'nom.required' => 'Le nom est obligatoire',
            'nom.max' => 'Le nom ne peut pas dépasser 100 caractères',
            'categorie.max' => 'La catégorie ne peut pas dépasser 50 caractères',
            'ordre.required' => 'L\'ordre est obligatoire',
            'ordre.integer' => 'L\'ordre doit être un entier',
            'ordre.min' => 'L\'ordre doit être au minimum 1',
        ]);

        // Gérer le champ boolean
        $validated['active'] = $request->has('active') ? true : false;

        $competence->update($validated);
        
        return redirect()->route('competences.index')
            ->with('success', 'Compétence mise à jour avec succès');
    }

    public function destroy(Competence $competence)
    {
        // Vérifier si des techniciens sont associés à cette compétence (si la relation existe)
        if (method_exists($competence, 'techniciens') && $competence->techniciens()->exists()) {
            return redirect()->route('competences.index')
                ->with('error', 'Impossible de supprimer cette compétence car des techniciens y sont associés.');
        }

        $competence->delete();
        
        return redirect()->route('competences.index')
            ->with('success', 'Compétence supprimée avec succès');
    }
}