<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Fichier;
use Illuminate\Http\Request;

class MatieresController extends Controller
{
    public function index()
    {
        $matieres = Matiere::with(['fichiers' => fn($q) => $q->latest()])
            ->orderBy('nom')
            ->get();

        return view('matieres.index', compact('matieres'));
    }

    public function storeFichier(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'document' => ['required','file','max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png'],
        ]);

        $file = $data['document'];
        $path = $file->store('matieres', 'public'); // storage/app/public/matieres/...

        Fichier::create([
            'user_id'      => auth()->id(),
            'matiere_id'   => $matiere->id,
            'nom_original' => $file->getClientOriginalName(),
            'chemin'       => $path,
            'taille'       => $file->getSize(),
        ]);

        return back()->with('success', 'Fichier ajouté avec succès.');
    }
}
