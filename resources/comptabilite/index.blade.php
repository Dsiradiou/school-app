@extends('base')

@section('title', 'Comptabilité')

@section('navbar')
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Accueil</a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-muted">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn btn-outline-danger btn-sm">Déconnexion</button>
      </form>
    </div>
  </div>
</nav>
@endsection

@section('content')
<div class="py-4">
  <h3 class="mb-3">Statut de mes paiements</h3>

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card shadow-sm"><div class="card-body">
        <div class="small text-muted">Montant total dû</div>
        <div class="fs-4 fw-semibold">{{ number_format($totalDu, 2, ',', ' ') }} MAD</div>
        <div class="small text-muted">Année : {{ $frais->annee ?? '—' }}</div>
      </div></div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm"><div class="card-body">
        <div class="small text-muted">Total payé</div>
        <div class="fs-4 fw-semibold">{{ number_format($totalPaye, 2, ',', ' ') }} MAD</div>
      </div></div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm"><div class="card-body">
        <div class="small text-muted">Reste à payer</div>
        <div class="fs-4 fw-semibold">{{ number_format($reste, 2, ',', ' ') }} MAD</div>
        <span class="badge {{ $aJour ? 'bg-success' : 'bg-warning text-dark' }} mt-2">
          {{ $aJour ? 'À jour' : 'En retard' }}
        </span>
      </div></div>
    </div>
  </div>
</div>
@endsection
