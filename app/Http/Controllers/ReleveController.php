<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Barryvdh\DomPDF\Facade\Pdf;

class ReleveController extends Controller
{
    public function generate($id)
    {
        $etudiant = Etudiant::with('classe', 'matieres')->findOrFail($id);

        $data = [
            'etudiant' => $etudiant,
            'matieres' => $etudiant->matieres,
            'moyenne' => $etudiant->moyenne(),
            'mention' => $this->getMention($etudiant->moyenne())
        ];

        $pdf = Pdf::loadView('pdf.releve', $data);
        return $pdf->download('releve_'.$etudiant->nom.'.pdf');
    }

    private function getMention($moyenne)
    {
        if ($moyenne >= 16) return 'Très bien';
        if ($moyenne >= 14) return 'Bien';
        if ($moyenne >= 12) return 'Assez bien';
        if ($moyenne >= 10) return 'Passable';
        return 'Insuffisant';
    }
}
