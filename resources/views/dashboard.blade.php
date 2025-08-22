@extends('base')

@section('title', 'Accueil')

@section('navbar')
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Accueil</a>

    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-muted">Connecté : {{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">Déconnexion</button>
      </form>
    </div>
  </div>
</nav>
@endsection

@section('content')
<div class="py-4">
  <div class="row g-4">
    <div class="col-md-4">
      <a href="{{ route('notes.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Notes de l'élève</h5>
            <p class="card-text text-muted">Consulter tes notes par matière.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('compta.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Statut comptabilité</h5>
            <p class="card-text text-muted">Voir si tu es à jour de tes paiements.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('matieres.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Matières & fichiers</h5>
            <p class="card-text text-muted">Lister les matières et déposer/voir des fichiers.</p>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
@endsection
