@extends('base')

@section('title', 'Notes')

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
  <h3 class="mb-3">Mes notes</h3>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Matière</th>
          <th>Note</th>
          <th>Coefficient</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($notes as $note)
          <tr>
            <td>{{ $note->matiere->nom }}</td>
            <td>{{ number_format($note->valeur, 2) }}</td>
            <td>{{ $note->coefficient ?? '-' }}</td>
            <td>{{ $note->created_at->format('d/m/Y') }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted">Aucune note pour l’instant.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
