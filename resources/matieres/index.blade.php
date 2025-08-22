@extends('base')

@section('title', 'Matières & fichiers')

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
  <h3 class="mb-4">Matières & fichiers partagés</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @forelse($matieres as $matiere)
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">
            {{ $matiere->nom }}
            @if($matiere->code) <span class="text-muted">({{ $matiere->code }})</span>@endif
          </h5>
        </div>

        <form class="row g-2" method="POST" action="{{ route('matieres.fichiers.store', $matiere) }}" enctype="multipart/form-data">
          @csrf
          <div class="col-md-8">
            <input type="file" name="document" class="form-control" required>
            @error('document') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
          <div class="col-md-4 d-grid">
            <button class="btn btn-primary">Ajouter le fichier</button>
          </div>
        </form>

        <hr>

        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Taille</th>
                <th>Ajouté le</th>
                <th>Télécharger</th>
              </tr>
            </thead>
            <tbody>
            @forelse($matiere->fichiers as $f)
              <tr>
                <td>{{ $f->nom_original }}</td>
                <td>{{ number_format(($f->taille ?? 0)/1024, 1, ',', ' ') }} Ko</td>
                <td>{{ $f->created_at->format('d/m/Y H:i') }}</td>
                <td><a class="btn btn-outline-secondary btn-sm" href="{{ asset('storage/'.$f->chemin) }}" target="_blank">Ouvrir</a></td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-muted">Aucun fichier pour cette matière.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @empty
    <div class="alert alert-info">Aucune matière définie pour le moment.</div>
  @endforelse
</div>
@endsection
