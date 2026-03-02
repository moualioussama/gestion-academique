<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Etudiant::with('classe', 'matieres');

        // Recherche multi-critères
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('prenom', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        // Tri dynamique
        if ($request->filled('sort')) {
            $query->orderBy($request->sort);
        }

        $etudiants = $query->paginate(5);
        $classes = Classe::all();

        return view('etudiants.index', compact('etudiants', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('etudiants.create', compact('classes', 'matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:etudiants',
            'age' => 'required|integer',
            'classe_id' => 'required|exists:classes,id',
            'matieres' => 'array',
        ]);

        $etudiant = Etudiant::create($validated);

        // Attacher les matières avec notes éventuelles
        if ($request->has('matieres')) {
            $pivotData = [];
            foreach ($request->matieres as $matiereId) {
                $pivotData[$matiereId] = ['note' => $request->input('note_' . $matiereId)];
            }
            $etudiant->matieres()->sync($pivotData);
        }

        return redirect()->route('etudiants.index')->with('success', 'Étudiant créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Etudiant::with('classe', 'matieres')->findOrFail($id);
        return view('etudiants.show', compact('etudiant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $etudiant = Etudiant::with('matieres')->findOrFail($id);
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('etudiants.edit', compact('etudiant', 'classes', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:etudiants,email,' . $id,
            'age' => 'required|integer',
            'classe_id' => 'required|exists:classes,id',
            'matieres' => 'array',
        ]);

        $etudiant->update($validated);

        if ($request->has('matieres')) {
            $pivotData = [];
            foreach ($request->matieres as $matiereId) {
                $pivotData[$matiereId] = ['note' => $request->input('note_' . $matiereId)];
            }
            $etudiant->matieres()->sync($pivotData);
        } else {
            $etudiant->matieres()->sync([]);
        }

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete(); // soft delete si activé
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé.');
    }

    /**
     * Afficher les notes de l'étudiant connecté
     */
    public function mesNotes()
    {
        $user = auth()->user();
        $etudiant = $user->etudiant;

        if (!$etudiant) {
            return redirect()->route('dashboard')->with('error', 'Profil étudiant non trouvé.');
        }

        $etudiant->load('classe', 'matieres');
        return view('etudiants.mes-notes', compact('etudiant'));
    }
}
