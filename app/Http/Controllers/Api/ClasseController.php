<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Classe::withCount('etudiants')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|unique:classes',
            'niveau' => 'required',
        ]);

        $classe = Classe::create($validated);
        return response()->json($classe, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $classe = Classe::with('etudiants.matieres')->withCount('etudiants')->findOrFail($id);
        return response()->json($classe);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $classe = Classe::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required|unique:classes,nom,' . $id,
            'niveau' => 'sometimes|required',
        ]);

        $classe->update($validated);
        return response()->json($classe);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $classe = Classe::findOrFail($id);
        $classe->delete();
        return response()->json(['message' => 'Classe supprimée avec succès']);
    }
}
