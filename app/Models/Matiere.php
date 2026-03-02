<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matiere extends Model
{
    use SoftDeletes;

    protected $fillable = ['nom', 'coefficient'];

    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'etudiant_matiere')->withPivot('note');
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'enseignement_matiere');
    }
}
