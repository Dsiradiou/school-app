<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FraisScolaire extends Model
{
    protected $fillable = ['user_id','annee','montant_total'];

    public function user(){ return $this->belongsTo(User::class); }
}
