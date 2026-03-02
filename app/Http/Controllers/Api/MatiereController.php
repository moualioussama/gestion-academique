<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Matiere::withCount('etudiants', 'enseignants')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|unique:matieres',
            'coefficient' => 'required|integer|min:1',
        ]);

        $matiere = Matiere::create($validated);
        return response()->json($matiere, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matiere = Matiere::with('enseignants', 'etudiants')->findOrFail($id);
        return response()->json($matiere);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $matiere = Matiere::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required|unique:matieres,nom,' . $id,
            'coefficient' => 'sometimes|required|integer|min:1',
        ]);

        $matiere->update($validated);
        return response()->json($matiere);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matiere = Matiere::findOrFail($id);
        $matiere->delete();
        return response()->json(['message' => 'Matière supprimée avec succès']);
    }
}
