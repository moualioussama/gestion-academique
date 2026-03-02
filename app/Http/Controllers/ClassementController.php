<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;

class ClassementController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('matieres')
            ->get()
            ->map(function ($e) {
                $e->moyenne = $e->moyenne();
                return $e;
            })
            ->sortByDesc('moyenne');

        return view('classement', compact('etudiants'));
    }
}
