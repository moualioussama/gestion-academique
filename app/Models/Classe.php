<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classe extends Model
{
    use SoftDeletes;

    protected $fillable = ['nom', 'niveau'];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }
}
