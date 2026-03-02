<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Enseignant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEtudiants = Etudiant::count();
        $totalClasses = Classe::count();
        $totalMatieres = Matiere::count();
        $totalEnseignants = Enseignant::count();

        // Moyenne générale de l'établissement
        $moyenneGenerale = DB::table('etudiant_matiere')->avg('note');

        // Classe avec la meilleure moyenne
        $meilleureClasse = Classe::with('etudiants.matieres')
            ->get()
            ->map(function ($classe) {
                $moyenne = $classe->etudiants->flatMap->matieres->avg('pivot.note');
                $classe->moyenne = $moyenne;
                return $classe;
            })
            ->sortByDesc('moyenne')
            ->first();

        // Statistiques pour meilleur étudiant
        $meilleureEtudiant = Etudiant::with('matieres')
            ->get()
            ->map(function ($etudiant) {
                $etudiant->moyenne = $etudiant->moyenne();
                return $etudiant;
            })
            ->sortByDesc('moyenne')
            ->first();

        // Nombre d'étudiants admis
        $etudientsAdmis = Etudiant::with('matieres')
            ->get()
            ->filter(function ($etudiant) {
                return $etudiant->moyenne() >= 10;
            })
            ->count();

        return view('dashboard', compact(
            'totalEtudiants', 'totalClasses', 'totalMatieres', 'totalEnseignants',
            'moyenneGenerale', 'meilleureClasse', 'meilleureEtudiant', 'etudientsAdmis'
        ));
    }
}
