<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['user_id','matiere_id','valeur','coefficient'];

    public function matiere(){ return $this->belongsTo(Matiere::class); }
    public function user()   { return $this->belongsTo(User::class); }
}
