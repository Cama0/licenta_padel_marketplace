<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PadelRacket;
use Illuminate\Http\Request;

class PadelRacketController extends Controller
{
    // Public: listare rachete active (pentru formularul buyback)
    public function index(Request $request)
    {
        $query = PadelRacket::with('brand')->active();

        if ($request->has('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        return response()->json($query->orderBy('model')->get());
    }

    public function show(PadelRacket $padelRacket)
    {
        return response()->json($padelRacket->load('brand'));
    }

    // Admin: creare rachetă
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model' => 'required|string|max:255',
            'base_buyback_price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $racket = PadelRacket::create($validated);

        return response()->json($racket->load('brand'), 201);
    }

    // Admin: actualizare
    public function update(Request $request, PadelRacket $padelRacket)
    {
        $validated = $request->validate([
            'brand_id' => 'sometimes|required|exists:brands,id',
            'model' => 'sometimes|required|string|max:255',
            'base_buyback_price' => 'sometimes|required|numeric|min:0',
            'image_url' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $padelRacket->update($validated);

        return response()->json($padelRacket->load('brand'));
    }

    // Admin: ștergere
    public function destroy(PadelRacket $padelRacket)
    {
        $padelRacket->delete();

        return response()->json(['message' => 'Rachetă ștearsă cu succes.']);
    }

    // Admin: listare toate (inclusiv inactive)
    public function adminIndex()
    {
        return response()->json(PadelRacket::with('brand')->orderBy('model')->get());
    }
}
