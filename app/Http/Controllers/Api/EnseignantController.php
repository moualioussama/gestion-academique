<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enseignant;
use Illuminate\Http\Request;

class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Enseignant::withCount('matieres')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:enseignants',
            'specialite' => 'required',
        ]);

        $enseignant = Enseignant::create($validated);
        return response()->json($enseignant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $enseignant = Enseignant::with('matieres.etudiants')->findOrFail($id);
        return response()->json($enseignant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $enseignant = Enseignant::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required',
            'email' => 'sometimes|required|email|unique:enseignants,email,' . $id,
            'specialite' => 'sometimes|required',
        ]);

        $enseignant->update($validated);
        return response()->json($enseignant);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enseignant = Enseignant::findOrFail($id);
        $enseignant->delete();
        return response()->json(['message' => 'Enseignant supprimé avec succès']);
    }
}
