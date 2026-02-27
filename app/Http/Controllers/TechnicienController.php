<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use App\Models\Reparation;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Technicien::withCount('reparations');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('specialite', 'like', "%$search%");
            });
        }

        if ($request->filled('specialite')) {
            $query->where('specialite', $request->specialite);
        }

        $techniciens = $query->orderBy('nom')->paginate(15);

        $specialitesCount = Technicien::select('specialite')->distinct()->count();
        $actifsCount = Technicien::where('actif', true)->count();
        $enReparationCount = Reparation::where('statut', 'en_cours')
            ->distinct('technicien_id')
            ->count('technicien_id');

        return view('techniciens.index', compact(
            'techniciens',
            'specialitesCount',
            'actifsCount',
            'enReparationCount'
        ));
    }

    public function show(Technicien $technicien)
    {
        $technicien->loadCount('reparations');

        $reparationsRecentes = $technicien->reparations()
            ->with('vehicule')
            ->latest()
            ->limit(10)
            ->get();

        $stats = $technicien->reparations()
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('techniciens.show', [
            'technicien' => $technicien,
            'reparationsRecentes' => $reparationsRecentes,
            'reparationsEnCours' => $stats['en_cours'] ?? 0,
            'reparationsTerminees' => $stats['termine'] ?? 0,
            'reparationsAnnulees' => $stats['annule'] ?? 0,
        ]);
    }

    public function create()
    {
        return view('techniciens.add');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['actif'] = $request->boolean('actif');
        $data['disponible'] = $request->boolean('disponible');

        $technicien = Technicien::create($data);

        return redirect()->route('techniciens.show', $technicien)
            ->with('success', 'Technicien créé avec succès.');
    }

    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $data = $this->validateData($request, $technicien->id);
        $data['actif'] = $request->boolean('actif');
        $data['disponible'] = $request->boolean('disponible');

        $technicien->update($data);

        return redirect()->route('techniciens.show', $technicien)
            ->with('success', 'Technicien mis à jour avec succès.');
    }

    public function destroy(Technicien $technicien)
    {
        if ($technicien->reparations()->exists()) {
            $technicien->reparations()->update([
                'technicien_id' => null
            ]);
        }

        $technicien->delete();

        return redirect()->route('techniciens.index')
            ->with('success', 'Technicien supprimé avec succès.');
    }

    protected function validateData(Request $request, $technicienId = null)
    {
        return $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:techniciens,email,' . $technicienId,
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'required|string|max:100',
            'experience' => 'nullable|integer|min:0|max:50',
            'note' => 'nullable|integer|min:1|max:5',
            'commentaires' => 'nullable|string',
        ]);
    }
}
