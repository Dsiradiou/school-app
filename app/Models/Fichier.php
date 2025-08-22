<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fichier extends Model
{
    protected $fillable = ['user_id','matiere_id','nom_original','chemin','taille'];

    public function matiere(){ return $this->belongsTo(Matiere::class); }
    public function user()   { return $this->belongsTo(User::class); }
}
