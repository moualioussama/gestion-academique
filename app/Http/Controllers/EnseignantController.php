<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Matiere;
use Illuminate\Http\Request;

class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enseignants = Enseignant::withCount('matieres')->paginate(10);
        return view('enseignants.index', compact('enseignants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        return view('enseignants.create', compact('matieres'));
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
            'matieres' => 'array',
        ]);

        $enseignant = Enseignant::create($validated);

        if ($request->has('matieres')) {
            $enseignant->matieres()->sync($request->matieres);
        }

        return redirect()->route('enseignants.index')->with('success', 'Enseignant créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $enseignant = Enseignant::with('matieres.etudiants')->findOrFail($id);
        return view('enseignants.show', compact('enseignant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $enseignant = Enseignant::with('matieres')->findOrFail($id);
        $matieres = Matiere::all();
        return view('enseignants.edit', compact('enseignant', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $enseignant = Enseignant::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:enseignants,email,' . $id,
            'specialite' => 'required',
            'matieres' => 'array',
        ]);

        $enseignant->update($validated);

        if ($request->has('matieres')) {
            $enseignant->matieres()->sync($request->matieres);
        } else {
            $enseignant->matieres()->sync([]);
        }

        return redirect()->route('enseignants.index')->with('success', 'Enseignant mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enseignant = Enseignant::findOrFail($id);
        $enseignant->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé.');
    }

    /**
     * Afficher les matières de l'enseignant connecté
     */
    public function mesMatieres()
    {
        $user = auth()->user();
        $enseignant = $user->enseignant;

        if (!$enseignant) {
            return redirect()->route('dashboard')->with('error', 'Profil enseignant non trouvé.');
        }

        $enseignant->load('matieres.etudiants');
        return view('enseignants.mes-matieres', compact('enseignant'));
    }
}
