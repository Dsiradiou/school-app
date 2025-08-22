<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = ['nom','code'];

    public function notes()   { return $this->hasMany(Note::class); }
    public function fichiers(){ return $this->hasMany(Fichier::class); }
}
