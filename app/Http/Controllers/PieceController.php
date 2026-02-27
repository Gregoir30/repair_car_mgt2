<?php

namespace App\Http\Controllers;

use App\Models\Piece;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Add this line

class PieceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Calculate statistics
        $totalValue = Piece::sum(DB::raw('prix * quantite'));
        $lowStockCount = Piece::whereColumn('quantite', '<', 'stock_min')->count();
        $outOfStockCount = Piece::where('quantite', 0)->count();
        
        $categories = Piece::categories();
        $pieces = Piece::paginate(10);
        
        return view('pieces.index', compact(
            'pieces', 
            'categories', 
            'totalValue', 
            'lowStockCount', 
            'outOfStockCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pieces.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $piece = Piece::create($request->all());
        return redirect()->route('pieces.index')
            ->with('success', 'Piece created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Piece $piece)
    {
        //
        $piece = Piece::find($piece->id);
        return view('pieces.show', compact('piece'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Piece $piece)
    {
        //
        $piece = Piece::find($piece->id);
        return view('pieces.edit', compact('piece'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Piece $piece)
    {
        //
        $piece->update($request->all());
        return redirect()->route('pieces.index')
            ->with('success', 'Piece updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Piece $piece)
    {
        //
        $piece->delete();
        return redirect()->route('pieces.index')
            ->with('success', 'Piece deleted successfully.');
    }

    /**
     * Show the form for adjusting stock.
     */
    public function adjustStock(Piece $piece)
    {
        return view('pieces.adjust-stock', compact('piece'));
    }

    /**
     * Process the stock adjustment.
     */
    public function adjustStockPost(Request $request, Piece $piece)
    {
        // Add your validation and stock adjustment logic here
        // Example:
        $validated = $request->validate([
            'adjustment_type' => 'required|in:add,remove',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);
    
        if ($validated['adjustment_type'] === 'add') {
            $piece->quantite += $validated['quantity'];
        } else {
            $piece->quantite -= $validated['quantity'];
            if ($piece->quantite < 0) $piece->quantite = 0;
        }
    
        $piece->save();
    
        return redirect()->route('pieces.show', $piece)
            ->with('success', 'Stock ajusté avec succès.');
    }
}