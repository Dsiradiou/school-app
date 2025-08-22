<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user(); // helper auth()
        return view('dashboard', compact('user'));
    }
}
