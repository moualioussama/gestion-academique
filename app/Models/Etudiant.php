<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Etudiant extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'nom', 'prenom', 'email', 'age', 'classe_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'etudiant_matiere')->withPivot('note');
    }

    public function moyenne()
    {
        return $this->matieres()->avg('note');
    }

    public function scopeAdmis($query)
    {
        return $query->whereHas('matieres', function ($q) {
            $q->havingRaw('AVG(note) >= 10');
        });
    }
}
