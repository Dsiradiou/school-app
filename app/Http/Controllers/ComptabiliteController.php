<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\FraisScolaire;

class ComptabiliteController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $frais = FraisScolaire::where('user_id', $userId)
            ->orderByDesc('annee')->first();

        $totalDu   = $frais?->montant_total ?? 0;
        $totalPaye = Paiement::where('user_id', $userId)->sum('montant');
        $reste     = max($totalDu - $totalPaye, 0);
        $aJour     = $reste <= 0;

        return view('comptabilite.index', compact('totalDu', 'totalPaye', 'reste', 'aJour', 'frais'));
    }
}
