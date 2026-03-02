<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Enseignant;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matieres = Matiere::withCount('etudiants', 'enseignants')->paginate(10);
        return view('matieres.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $enseignants = Enseignant::all();
        return view('matieres.create', compact('enseignants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|unique:matieres',
            'coefficient' => 'required|integer|min:1',
            'enseignants' => 'array',
        ]);

        $matiere = Matiere::create($validated);

        if ($request->has('enseignants')) {
            $matiere->enseignants()->sync($request->enseignants);
        }

        return redirect()->route('matieres.index')->with('success', 'Matière créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matiere = Matiere::with('enseignants', 'etudiants')->findOrFail($id);
        $nbEtudiants = $matiere->etudiants->count();
        return view('matieres.show', compact('matiere', 'nbEtudiants'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matiere = Matiere::with('enseignants')->findOrFail($id);
        $enseignants = Enseignant::all();
        return view('matieres.edit', compact('matiere', 'enseignants'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $matiere = Matiere::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|unique:matieres,nom,' . $id,
            'coefficient' => 'required|integer|min:1',
            'enseignants' => 'array',
        ]);

        $matiere->update($validated);

        if ($request->has('enseignants')) {
            $matiere->enseignants()->sync($request->enseignants);
        } else {
            $matiere->enseignants()->sync([]);
        }

        return redirect()->route('matieres.index')->with('success', 'Matière mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matiere = Matiere::findOrFail($id);
        $matiere->delete();
        return redirect()->route('matieres.index')->with('success', 'Matière supprimée.');
    }
}
