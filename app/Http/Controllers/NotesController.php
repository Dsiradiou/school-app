<?php

namespace App\Http\Controllers;

use App\Models\Note;

class NotesController extends Controller
{
    public function index()
    {
        $notes = Note::with('matiere')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return view('notes.index', compact('notes'));
    }
}
