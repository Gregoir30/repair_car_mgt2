<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use App\Models\Piece;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reparations = Reparation::with(['vehicule', 'technicien', 'piece'])
            ->latest()
            ->paginate(10);

        $techniciens = Technicien::all();
        $vehicules = Vehicule::all();
        $stats = [
            'termine' => Reparation::where('statut', 'termine')->count(),
            'en_cours' => Reparation::where('statut', 'en_cours')->count(),
            'cout_total' => Reparation::sum('cout_total'),
        ];

        return view('reparations.index', compact('reparations', 'techniciens', 'vehicules', 'stats'));
    }   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reparations.create', [
            'vehicules'   => Vehicule::all(),
            'techniciens' => Technicien::all(),
            'pieces'      => Piece::all(),
            'statuts'     => Reparation::STATUTS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicule_id'        => ['required', 'exists:vehicules,id'],
            'technicien_id'      => ['nullable', 'exists:techniciens,id'],
            'piece_id'           => ['nullable', 'exists:pieces,id'],
            'date'               => ['nullable', 'date'],
            'duree_main_oeuvre'  => ['nullable', 'integer', 'min:0'],
            'cout_main_oeuvre'   => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'objet_reparation'   => ['required', 'string'],
            'statut'             => ['nullable', 'in:' . implode(',', Reparation::STATUTS)],
        ]);

        $reparation = Reparation::create($data);

        // Calcul automatique du coût total
        $reparation->cout_total = $reparation->calculerCoutTotal();
        $reparation->save();

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reparation $reparation)
    {
        $reparation->load(['vehicule', 'technicien', 'piece']);

        return view('reparations.show', compact('reparation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reparation $reparation)
    {
        return view('reparations.edit', [
            'reparation'  => $reparation,
            'vehicules'   => Vehicule::all(),
            'techniciens' => Technicien::all(),
            'pieces'      => Piece::all(),
            'statuts'     => Reparation::STATUTS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reparation $reparation)
    {
        $data = $request->validate([
            'vehicule_id'        => ['required', 'exists:vehicules,id'],
            'technicien_id'      => ['nullable', 'exists:techniciens,id'],
            'piece_id'           => ['nullable', 'exists:pieces,id'],
            'date'               => ['required', 'date'],
            'duree_main_oeuvre'  => ['nullable', 'integer', 'min:0'],
            'cout_main_oeuvre'   => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'objet_reparation'   => ['required', 'string'],
            'statut'             => ['required', 'in:' . implode(',', Reparation::STATUTS)],
        ]);

        $reparation->update($data);

        // Recalcul du coût total après modification
        $reparation->cout_total = $reparation->calculerCoutTotal();
        $reparation->save();

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reparation $reparation)
    {
        $reparation->delete();

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation supprimée avec succès.');
    }
}