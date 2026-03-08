@extends('layouts.app')

@section('content')

<h3>Liste des Emploiyer</h3>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<form method="GET" action="{{ route('employer.index') }}" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="nom" value="{{ request('nom') }}" class="form-control" placeholder="Rechercher par nom">
        </div>
     
        <div class="col-md-3">
            <select name="statut" class="form-select">
                <option value="">Tous les statuts</option>
                <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="{{ route('employer.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

<table class="table table-striped">
    <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Poste</th>
        <th>Salaire</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

@foreach($employers as $e)
<tr>
    <td>{{ $e->nom_complet }}</td>
    <td>{{ $e->email }}</td>
    <td>{{ $e->poste }}</td>
    <td>{{ $e->salaire }}</td>
    <td>
        @if($e->statut == 'actif')
            <span class="badge bg-success">Actif</span>
        @else
            <span class="badge bg-danger">Inactif</span>
        @endif
    </td>
    <td>
        <form action="{{ route('employer.destroy',$e) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Supprimer</button>
        </form>

        <form action="{{ route('employer.toggleStatut', $e) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            <button class="btn btn-warning btn-sm">Changer statut</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection